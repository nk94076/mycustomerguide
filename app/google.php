<?php
declare(strict_types=1);

/**
 * Google Search Console + GA4 Data API using a service account (no OAuth popup, no libraries).
 * Setup (admin → Google connect):
 *   1. Google Cloud → create project → enable "Google Search Console API" + "Google Analytics Data API"
 *   2. Create a service account → Keys → Add key → JSON → paste the JSON in admin
 *   3. Add the service account email as a user in Search Console (Restricted is enough)
 *      and in GA4 (Admin → Property access management → Viewer)
 */

const GOOGLE_SCOPES = 'https://www.googleapis.com/auth/webmasters.readonly https://www.googleapis.com/auth/analytics.readonly';

function google_sa(): ?array
{
    $json = json_decode((string)setting('google_sa_json'), true);
    return (is_array($json) && !empty($json['client_email']) && !empty($json['private_key'])) ? $json : null;
}

function google_connected(): bool
{
    return google_sa() !== null && (setting('gsc_property') !== '' || setting('ga4_property_id') !== '');
}

function b64url(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

/** Signs a JWT with the service-account key and swaps it for a 1-hour access token (cached). */
function google_access_token(): string
{
    $cached = json_decode((string)setting('google_token_cache'), true);
    if (is_array($cached) && ($cached['exp'] ?? 0) > time() + 120) {
        return $cached['token'];
    }
    $sa = google_sa();
    if (!$sa) throw new RuntimeException('Service account JSON is missing or invalid.');
    if (!function_exists('openssl_sign')) throw new RuntimeException('PHP openssl extension is required.');

    $now = time();
    $header = b64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $claims = b64url(json_encode([
        'iss'   => $sa['client_email'],
        'scope' => GOOGLE_SCOPES,
        'aud'   => $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token',
        'iat'   => $now,
        'exp'   => $now + 3600,
    ]));
    $key = openssl_pkey_get_private($sa['private_key']);
    if (!$key) throw new RuntimeException('Could not read the private key in the JSON.');
    openssl_sign("$header.$claims", $sig, $key, OPENSSL_ALGO_SHA256);
    $jwt = "$header.$claims." . b64url($sig);

    $res = http_json('POST', $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token', null, [
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion'  => $jwt,
    ]);
    if (empty($res['access_token'])) {
        throw new RuntimeException('Google rejected the key: ' . ($res['error_description'] ?? $res['error'] ?? 'unknown error'));
    }
    save_setting('google_token_cache', json_encode(['token' => $res['access_token'], 'exp' => $now + (int)($res['expires_in'] ?? 3600)]));
    return $res['access_token'];
}

/** Small cURL wrapper. $json = JSON body, $form = form-encoded body. */
function http_json(string $method, string $url, ?array $json = null, ?array $form = null, ?string $bearer = null): array
{
    $ch = curl_init($url);
    $headers = ['Accept: application/json'];
    if ($bearer) $headers[] = 'Authorization: Bearer ' . $bearer;
    if ($json !== null) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json));
    } elseif ($form !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($form));
    }
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_CONNECTTIMEOUT => 8,
    ]);
    $body = curl_exec($ch);
    $err = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($body === false) throw new RuntimeException('Network error: ' . $err);
    $data = json_decode((string)$body, true) ?: [];
    // API calls (with a bearer token) throw on errors; the token call returns the error for a clearer message.
    if ($bearer && $code >= 400) {
        $msg = is_array($data['error'] ?? null) ? ($data['error']['message'] ?? 'unknown') : ($data['error'] ?? substr((string)$body, 0, 200));
        throw new RuntimeException("Google API error ($code): $msg");
    }
    return $data;
}

/* ---------- Search Console ---------- */

function gsc_query(int $days, array $dimensions, int $limit = 25): array
{
    $site = setting('gsc_property');
    if ($site === '') return [];
    // Search Console data lags ~2 days.
    $end = date('Y-m-d', strtotime('-2 days'));
    $start = date('Y-m-d', strtotime('-' . ($days + 1) . ' days'));
    $res = http_json('POST', 'https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($site) . '/searchAnalytics/query', [
        'startDate'  => $start,
        'endDate'    => $end,
        'dimensions' => $dimensions,
        'rowLimit'   => $limit,
    ], null, google_access_token());
    return $res['rows'] ?? [];
}

/* ---------- GA4 ---------- */

function ga4_report(int $days, array $dimensions, array $metrics, int $limit = 10): array
{
    $prop = preg_replace('~\D~', '', setting('ga4_property_id'));
    if ($prop === '') return [];
    $res = http_json('POST', "https://analyticsdata.googleapis.com/v1beta/properties/$prop:runReport", [
        'dateRanges' => [['startDate' => $days . 'daysAgo', 'endDate' => 'today']],
        'dimensions' => array_map(fn($d) => ['name' => $d], $dimensions),
        'metrics'    => array_map(fn($m) => ['name' => $m], $metrics),
        'limit'      => $limit,
        'orderBys'   => [['metric' => ['metricName' => $metrics[0]], 'desc' => true]],
    ], null, google_access_token());
    $out = [];
    foreach ($res['rows'] ?? [] as $r) {
        $row = [];
        foreach ($dimensions as $i => $d) $row[$d] = $r['dimensionValues'][$i]['value'] ?? '';
        foreach ($metrics as $i => $m) $row[$m] = (float)($r['metricValues'][$i]['value'] ?? 0);
        $out[] = $row;
    }
    return $out;
}

/* ---------- Combined, cached for 6 hours ---------- */

function google_dashboard_data(int $days, bool $force = false): array
{
    $days = in_array($days, [7, 30, 90], true) ? $days : 28;
    $cacheKey = 'google_cache_' . $days;
    $cached = json_decode((string)setting($cacheKey), true);
    if (!$force && is_array($cached) && ($cached['at'] ?? 0) > time() - 6 * 3600) {
        return $cached;
    }
    $data = ['at' => time(), 'days' => $days, 'error' => null, 'gsc' => null, 'ga' => null];
    try {
        if (setting('gsc_property') !== '') {
            $totals = gsc_query($days, ['date'], 500);
            $data['gsc'] = [
                'clicks'      => array_sum(array_column($totals, 'clicks')),
                'impressions' => array_sum(array_column($totals, 'impressions')),
                'queries'     => array_map(fn($r) => ['q' => $r['keys'][0], 'clicks' => $r['clicks'], 'impr' => $r['impressions'], 'ctr' => $r['ctr'], 'pos' => $r['position']], gsc_query($days, ['query'], 25)),
                'pages'       => array_map(fn($r) => ['page' => $r['keys'][0], 'clicks' => $r['clicks'], 'impr' => $r['impressions'], 'pos' => $r['position']], gsc_query($days, ['page'], 15)),
            ];
            $data['gsc']['ctr'] = $data['gsc']['impressions'] ? $data['gsc']['clicks'] / $data['gsc']['impressions'] : 0;
            $pos = array_column($totals, 'position');
            $data['gsc']['position'] = $pos ? array_sum($pos) / count($pos) : 0;
        }
        if (setting('ga4_property_id') !== '') {
            $totals = ga4_report($days, [], ['activeUsers', 'sessions', 'screenPageViews', 'averageSessionDuration'], 1);
            $data['ga'] = [
                'totals'    => $totals[0] ?? [],
                'channels'  => ga4_report($days, ['sessionDefaultChannelGroup'], ['sessions', 'activeUsers'], 10),
                'countries' => ga4_report($days, ['country'], ['activeUsers'], 10),
                'cities'    => ga4_report($days, ['city'], ['activeUsers'], 10),
            ];
        }
    } catch (Throwable $ex) {
        $data['error'] = $ex->getMessage();
        if (is_array($cached)) {               // keep showing the last good data
            $cached['error'] = $data['error'];
            return $cached;
        }
    }
    save_setting($cacheKey, json_encode($data));
    return $data;
}
