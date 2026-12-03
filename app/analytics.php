<?php
declare(strict_types=1);

/**
 * Privacy-friendly, cookie-less visitor analytics.
 * Pages send a tiny beacon to /t after loading, so it keeps working behind Varnish/page caches
 * and ignores most bots (they don't run JavaScript). Visitors are counted with a daily-rotating
 * hash of IP + browser — no cookies, no raw IPs stored.
 */

const BOT_PATTERN = '~bot|crawl|spider|slurp|headless|lighthouse|pagespeed|preview|monitor|curl|wget|python|httpclient|facebookexternalhit|embedly|quora link|vkshare|whatsapp/~i';

function track_hit(): void
{
    header('Content-Type: text/plain');
    header('Cache-Control: no-store');
    http_response_code(204);

    $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || preg_match(BOT_PATTERN, $ua)) return;

    // Don't count logged-in admin/editors browsing their own site.
    if (!empty($_COOKIE['mcg_admin'])) {
        start_session();
        if (!empty($_SESSION['uid'])) return;
    }

    $raw = file_get_contents('php://input', false, null, 0, 4096) ?: '';
    $d = json_decode($raw, true);
    if (!is_array($d)) return;

    $path = '/' . ltrim(mb_substr((string)($d['p'] ?? '/'), 0, 250), '/');
    if (str_starts_with($path, '/admin') || str_starts_with($path, '/t')) return;
    parse_str(ltrim((string)($d['q'] ?? ''), '?'), $qs);
    $ref = mb_substr((string)($d['r'] ?? ''), 0, 500);

    $ip = client_ip();
    $day = date('Y-m-d');
    $visitor = substr(hash('sha256', app_secret() . '|' . $day . '|' . $ip . '|' . $ua), 0, 16);

    $ownHost = strtolower((string)parse_url(site('url'), PHP_URL_HOST));
    $refHost = strtolower(preg_replace('~^www\.~', '', (string)parse_url($ref, PHP_URL_HOST)));
    $internal = $refHost !== '' && ($refHost === preg_replace('~^www\.~', '', $ownHost) || $refHost === strtolower((string)($_SERVER['HTTP_HOST'] ?? '')));

    $utm = [
        'source'   => mb_substr(trim((string)($qs['utm_source'] ?? '')), 0, 100) ?: null,
        'medium'   => mb_substr(trim((string)($qs['utm_medium'] ?? '')), 0, 100) ?: null,
        'campaign' => mb_substr(trim((string)($qs['utm_campaign'] ?? '')), 0, 150) ?: null,
    ];
    if (!empty($qs['gclid']) && !$utm['medium']) { $utm['source'] = $utm['source'] ?: 'google'; $utm['medium'] = 'cpc'; }
    if (!empty($qs['fbclid']) && !$utm['source']) { $utm['source'] = 'facebook'; }

    // A "visit" starts when someone arrives from outside (or is new today).
    $seenToday = (bool)val('SELECT 1 FROM pageviews WHERE visitor = ? AND day = ? LIMIT 1', [$visitor, $day]);
    $isNewVisit = !$internal || !$seenToday;

    if ($internal) {
        // Internal navigation: inherit the channel of this visitor's latest entry today.
        $last = row('SELECT channel, source FROM pageviews WHERE visitor = ? AND day = ? ORDER BY id DESC LIMIT 1', [$visitor, $day]);
        [$channel, $source] = $last ? [$last['channel'], $last['source']] : ['Direct', null];
        $refHost = null;
    } else {
        [$channel, $source] = classify_source($refHost, $utm);
    }

    [$device, $browser, $os] = parse_ua($ua);
    $country = strtoupper(substr((string)($_SERVER['HTTP_CF_IPCOUNTRY'] ?? $_SERVER['GEOIP_COUNTRY_CODE'] ?? ''), 0, 2)) ?: null;

    $slug = trim($path, '/');
    $postId = ($slug !== '' && !str_contains($slug, '/')) ? (val('SELECT id FROM posts WHERE slug = ?', [$slug]) ?: null) : null;

    q('INSERT INTO pageviews (day, ts, path, post_id, visitor, is_new_visit, channel, source, referrer_host, utm_source, utm_medium, utm_campaign, device, browser, os, country)
       VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
        $day, $path, $postId, $visitor, $isNewVisit ? 1 : 0, $channel, $source, $refHost ?: null,
        $utm['source'], $utm['medium'], $utm['campaign'], $device, $browser, $os, $country,
    ]);

    // Light housekeeping: keep 13 months of raw data.
    if (random_int(1, 500) === 1) {
        q('DELETE FROM pageviews WHERE day < (CURDATE() - INTERVAL 400 DAY)');
    }
}

/** Returns [channel, source name]. */
function classify_source(string $host, array $utm): array
{
    $medium = strtolower((string)$utm['medium']);
    $src = strtolower((string)$utm['source']);
    if (preg_match('~^(cpc|ppc|paid|paidsearch|paid_social|paidsocial|display|cpm|ads?)$~', $medium)) {
        return ['Paid', $utm['source'] ? ucfirst($utm['source']) : 'Ads'];
    }
    if ($medium === 'email' || $src === 'newsletter') {
        return ['Email', $utm['source'] ? ucfirst($utm['source']) : 'Email'];
    }

    $match = function (array $map, string $h): ?string {
        foreach ($map as $needle => $name) {
            if ($h === $needle || str_ends_with($h, '.' . $needle) || str_starts_with($h, $needle . '.') || str_contains($h, '.' . $needle . '.')) {
                return $name;
            }
        }
        return null;
    };

    if ($host === '' && $src === '') return ['Direct', null];
    // utm_source=instagram (no referrer) → turn the name into a host-like value for matching.
    $h = $host !== '' ? $host : (str_contains($src, '.') ? $src : $src . '.com');

    $ai = ['chatgpt.com' => 'ChatGPT', 'chat.openai.com' => 'ChatGPT', 'openai.com' => 'ChatGPT', 'perplexity.ai' => 'Perplexity',
        'gemini.google.com' => 'Gemini', 'copilot.microsoft.com' => 'Copilot', 'claude.ai' => 'Claude', 'you.com' => 'You.com', 'meta.ai' => 'Meta AI'];
    if ($n = $match($ai, $h)) return ['AI Assistants', $n];

    $search = ['google' => 'Google', 'bing.com' => 'Bing', 'duckduckgo.com' => 'DuckDuckGo', 'yahoo' => 'Yahoo', 'yandex' => 'Yandex',
        'baidu.com' => 'Baidu', 'ecosia.org' => 'Ecosia', 'search.brave.com' => 'Brave', 'naver.com' => 'Naver'];
    if ($n = $match($search, $h)) return ['Organic Search', $n];

    $social = ['facebook.com' => 'Facebook', 'fb.com' => 'Facebook', 'm.facebook.com' => 'Facebook', 'l.facebook.com' => 'Facebook', 'lm.facebook.com' => 'Facebook',
        'instagram.com' => 'Instagram', 'l.instagram.com' => 'Instagram', 't.co' => 'X / Twitter', 'twitter.com' => 'X / Twitter', 'x.com' => 'X / Twitter',
        'linkedin.com' => 'LinkedIn', 'lnkd.in' => 'LinkedIn', 'pinterest.com' => 'Pinterest', 'pin.it' => 'Pinterest', 'youtube.com' => 'YouTube',
        'youtu.be' => 'YouTube', 'reddit.com' => 'Reddit', 'quora.com' => 'Quora', 'whatsapp.com' => 'WhatsApp', 'wa.me' => 'WhatsApp',
        't.me' => 'Telegram', 'telegram.org' => 'Telegram', 'threads.net' => 'Threads', 'snapchat.com' => 'Snapchat', 'sharechat.com' => 'ShareChat'];
    if ($n = $match($social, $h)) return ['Social', $n];

    if (in_array($medium, ['social', 'social-media', 'sm', 'organic_social'], true)) return ['Social', ucfirst($src) ?: 'Social'];
    if (in_array($medium, ['organic', 'seo'], true)) return ['Organic Search', ucfirst($src) ?: 'Search'];
    return ['Referral', $host !== '' ? $host : ucfirst($src)];
}

/** Returns [device, browser, os]. */
function parse_ua(string $ua): array
{
    $device = preg_match('~iPad|Tablet|PlayBook|Silk|(Android(?!.*Mobile))~i', $ua) ? 'Tablet'
        : (preg_match('~Mobi|iPhone|iPod|Android.*Mobile|Opera Mini|IEMobile~i', $ua) ? 'Mobile' : 'Desktop');
    $browser = match (true) {
        (bool)preg_match('~SamsungBrowser~i', $ua) => 'Samsung',
        (bool)preg_match('~Edg/~i', $ua)           => 'Edge',
        (bool)preg_match('~OPR/|Opera~i', $ua)     => 'Opera',
        (bool)preg_match('~UCBrowser~i', $ua)      => 'UC Browser',
        (bool)preg_match('~Firefox/~i', $ua)       => 'Firefox',
        (bool)preg_match('~Chrome/|CriOS~i', $ua)  => 'Chrome',
        (bool)preg_match('~Safari/~i', $ua)        => 'Safari',
        default                                    => 'Other',
    };
    $os = match (true) {
        (bool)preg_match('~Android~i', $ua)            => 'Android',
        (bool)preg_match('~iPhone|iPad|iPod~i', $ua)   => 'iOS',
        (bool)preg_match('~Windows~i', $ua)            => 'Windows',
        (bool)preg_match('~Mac OS X|Macintosh~i', $ua) => 'macOS',
        (bool)preg_match('~CrOS~i', $ua)               => 'ChromeOS',
        (bool)preg_match('~Linux~i', $ua)              => 'Linux',
        default                                        => 'Other',
    };
    return [$device, $browser, $os];
}

/* ---------- Reports ---------- */

function analytics_report(int $days): array
{
    $days = max(1, min(365, $days));
    $from = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
    $prevFrom = date('Y-m-d', strtotime('-' . (2 * $days - 1) . ' days'));
    $p = [$from];

    $totals = row('SELECT COUNT(*) AS views, COUNT(DISTINCT visitor, day) AS visitors, SUM(is_new_visit) AS visits FROM pageviews WHERE day >= ?', $p);
    $prev = row('SELECT COUNT(*) AS views, COUNT(DISTINCT visitor, day) AS visitors FROM pageviews WHERE day >= ? AND day < ?', [$prevFrom, $from]);

    $daily = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $daily[date('Y-m-d', strtotime("-$i days"))] = ['views' => 0, 'visitors' => 0];
    }
    foreach (rows('SELECT day, COUNT(*) AS views, COUNT(DISTINCT visitor) AS visitors FROM pageviews WHERE day >= ? GROUP BY day', $p) as $r) {
        $daily[$r['day']] = ['views' => (int)$r['views'], 'visitors' => (int)$r['visitors']];
    }

    $group = fn(string $col, int $limit = 10, string $where = '') => rows(
        "SELECT $col AS label, COUNT(DISTINCT visitor, day) AS visitors, COUNT(*) AS views FROM pageviews WHERE day >= ? $where GROUP BY $col ORDER BY visitors DESC, views DESC LIMIT $limit", $p);

    return [
        'days'      => $days,
        'totals'    => $totals,
        'prev'      => $prev,
        'daily'     => $daily,
        'live'      => (int)val('SELECT COUNT(DISTINCT visitor) FROM pageviews WHERE ts >= (NOW() - INTERVAL 30 MINUTE)'),
        'today'     => (int)val('SELECT COUNT(DISTINCT visitor) FROM pageviews WHERE day = CURDATE()'),
        'pages'     => rows("SELECT pv.path AS label, COALESCE(MAX(p.title), pv.path) AS title, COUNT(DISTINCT pv.visitor, pv.day) AS visitors, COUNT(*) AS views
                             FROM pageviews pv LEFT JOIN posts p ON p.id = pv.post_id WHERE pv.day >= ? GROUP BY pv.path ORDER BY views DESC LIMIT 15", $p),
        'channels'  => rows("SELECT channel AS label, COUNT(*) AS visits FROM pageviews WHERE day >= ? AND is_new_visit = 1 GROUP BY channel ORDER BY visits DESC", $p),
        'sources'   => rows("SELECT COALESCE(source, 'Direct') AS label, channel, COUNT(*) AS visits FROM pageviews WHERE day >= ? AND is_new_visit = 1 GROUP BY label, channel ORDER BY visits DESC LIMIT 12", $p),
        'referrers' => rows("SELECT referrer_host AS label, COUNT(*) AS visits FROM pageviews WHERE day >= ? AND is_new_visit = 1 AND referrer_host IS NOT NULL GROUP BY referrer_host ORDER BY visits DESC LIMIT 10", $p),
        'campaigns' => rows("SELECT CONCAT(COALESCE(utm_source,'?'), ' / ', COALESCE(utm_medium,'?'), IF(utm_campaign IS NULL, '', CONCAT(' / ', utm_campaign))) AS label, COUNT(*) AS visits
                             FROM pageviews WHERE day >= ? AND is_new_visit = 1 AND (utm_source IS NOT NULL OR utm_campaign IS NOT NULL) GROUP BY label ORDER BY visits DESC LIMIT 10", $p),
        'devices'   => $group('device', 5),
        'browsers'  => $group('browser', 8),
        'os'        => $group('os', 8),
        'countries' => $group('country', 10, 'AND country IS NOT NULL'),
        'entries'   => rows("SELECT path AS label, COUNT(*) AS visits FROM pageviews WHERE day >= ? AND is_new_visit = 1 GROUP BY path ORDER BY visits DESC LIMIT 10", $p),
        'recent'    => rows("SELECT ts, path, channel, source, device, browser FROM pageviews ORDER BY ts DESC, id DESC LIMIT 15"),
    ];
}

/** Simple responsive SVG area chart (no JS library). */
function svg_chart(array $daily): string
{
    $w = 900; $h = 220; $pad = 30;
    $vals = array_column($daily, 'visitors');
    $views = array_column($daily, 'views');
    $max = max(1, max($views ?: [1]));
    $n = max(1, count($vals) - 1);
    $pt = fn($i, $v) => [round($pad + ($w - 2 * $pad) * $i / $n, 1), round($h - $pad - ($h - 2 * $pad) * $v / $max, 1)];
    $line = function (array $series) use ($pt) {
        $out = [];
        foreach (array_values($series) as $i => $v) $out[] = implode(',', $pt($i, $v));
        return implode(' ', $out);
    };
    $first = $pt(0, 0); $last = $pt(count($vals) - 1, 0);
    $svg = '<svg viewBox="0 0 ' . $w . ' ' . $h . '" class="a-chart" role="img" aria-label="Visitors per day">';
    for ($g = 0; $g <= 4; $g++) {
        $y = round($pad + ($h - 2 * $pad) * $g / 4, 1);
        $svg .= '<line x1="' . $pad . '" x2="' . ($w - $pad) . '" y1="' . $y . '" y2="' . $y . '" stroke="#e2e8f0"/>';
        $svg .= '<text x="' . ($pad - 6) . '" y="' . ($y + 4) . '" text-anchor="end" font-size="10" fill="#94a3b8">' . (int)round($max * (4 - $g) / 4) . '</text>';
    }
    $svg .= '<polygon fill="rgba(99,102,241,.12)" points="' . $first[0] . ',' . $first[1] . ' ' . $line($vals) . ' ' . $last[0] . ',' . $last[1] . '"/>';
    $svg .= '<polyline fill="none" stroke="#c7d2fe" stroke-width="2" stroke-dasharray="4 4" points="' . $line($views) . '"/>';
    $svg .= '<polyline fill="none" stroke="#4338ca" stroke-width="2.5" stroke-linejoin="round" points="' . $line($vals) . '"/>';
    $keys = array_keys($daily);
    $step = max(1, (int)ceil(count($keys) / 8));
    foreach ($keys as $i => $day) {
        [$x] = $pt($i, 0);
        $v = $daily[$day];
        $svg .= '<circle cx="' . $x . '" cy="' . $pt($i, $v['visitors'])[1] . '" r="3" fill="#4338ca"><title>' . e(date('j M', strtotime($day))) . ': ' . $v['visitors'] . ' visitors, ' . $v['views'] . ' views</title></circle>';
        if ($i % $step === 0 || $i === count($keys) - 1) {
            $svg .= '<text x="' . $x . '" y="' . ($h - 8) . '" text-anchor="middle" font-size="10" fill="#94a3b8">' . e(date('j M', strtotime($day))) . '</text>';
        }
    }
    return $svg . '</svg>';
}
