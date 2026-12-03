<?php
declare(strict_types=1);

/* ---------- Config ---------- */

function config(string $key, $default = null)
{
    $value = $GLOBALS['CONFIG'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Settings saved from the admin panel (settings table). */
function settings_all(bool $reload = false): array
{
    static $all = null;
    if ($all === null || $reload) {
        try {
            $all = array_column(rows('SELECT k, v FROM settings'), 'v', 'k');
        } catch (Throwable $ex) {
            $all = [];
        }
    }
    return $all;
}

function setting(string $key, $default = '')
{
    $v = settings_all()[$key] ?? null;
    return ($v === null || $v === '') ? $default : $v;
}

function save_setting(string $key, string $value): void
{
    q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$key, $value]);
    settings_all(true);
}

/** Site info: admin Settings override config.php (except the URL). */
function site(string $key, $default = '')
{
    if ($key === 'social') {
        $fromDb = [];
        foreach (['facebook', 'instagram', 'twitter', 'youtube', 'linkedin', 'pinterest'] as $net) {
            $fromDb[$net] = setting('social_' . $net, config('site.social.' . $net, ''));
        }
        return $fromDb;
    }
    if ($key !== 'url') {
        $v = setting('site_' . $key, null);
        if ($v !== null) return $v;
    }
    return config('site.' . $key, $default);
}

function ensure_schema(): void
{
    if ((int)setting('schema_version', 0) < SCHEMA_VERSION) {
        run_migrations();
        settings_all(true);
    }
}

/* ---------- Database ---------- */

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config('db');
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $c['host'], (int)($c['port'] ?? 3306), $c['name'], $c['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function row(string $sql, array $params = []): ?array
{
    $r = q($sql, $params)->fetch();
    return $r === false ? null : $r;
}

function rows(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

function val(string $sql, array $params = [])
{
    return q($sql, $params)->fetchColumn();
}

/* ---------- Output ---------- */

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function abs_url(string $path = ''): string
{
    return rtrim(site('url'), '/') . url($path);
}

function asset(string $path): string
{
    $file = PUB . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : 1;
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function post_url(array $p): string
{
    return url($p['slug'] . '/');
}

function category_url(array $c): string
{
    return url('category/' . $c['slug'] . '/');
}

function redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require APP . '/views/' . $name . '.php';
}

function partial(string $name, array $data = []): void
{
    view('partials/' . $name, $data);
}

/* ---------- Text ---------- */

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('~[^\pL\pN]+~u', '-', $text);
    $text = trim((string)$text, '-');
    return $text !== '' ? mb_substr($text, 0, 180) : 'item-' . time();
}

function unique_slug(string $table, string $slug, ?int $ignoreId = null): string
{
    $base = $slug;
    $i = 2;
    while (true) {
        $sql = "SELECT id FROM `$table` WHERE slug = ?" . ($ignoreId ? ' AND id <> ?' : '');
        $params = $ignoreId ? [$slug, $ignoreId] : [$slug];
        if (!row($sql, $params)) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}

function excerpt(string $html, int $len = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));
    return mb_strlen($text) > $len ? rtrim(mb_substr($text, 0, $len - 1)) . '…' : $text;
}

function reading_time(string $html): int
{
    $words = str_word_count(strip_tags($html));
    return max(1, (int)ceil($words / 220));
}

function nice_date(?string $date): string
{
    return $date ? date('j M Y', strtotime($date)) : '';
}

function lines(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$text))));
}

/** "Battery: 30 hours" lines → [['Battery', '30 hours'], ...] */
function spec_pairs(?string $text): array
{
    $out = [];
    foreach (lines($text) as $line) {
        $parts = explode(':', $line, 2);
        $out[] = [trim($parts[0]), trim($parts[1] ?? '')];
    }
    return $out;
}

/** Adds id="" to <h2> tags and returns [html, toc]. */
function build_toc(string $html): array
{
    $toc = [];
    $used = [];
    $html = preg_replace_callback('~<h2([^>]*)>(.*?)</h2>~is', function ($m) use (&$toc, &$used) {
        $text = trim(strip_tags($m[2]));
        if (preg_match('~id="([^"]+)"~', $m[1], $idm)) {
            $id = $idm[1];
            $attrs = $m[1];
        } else {
            $id = slugify($text);
            while (isset($used[$id])) {
                $id .= '-x';
            }
            $attrs = $m[1] . ' id="' . e($id) . '"';
        }
        $used[$id] = true;
        $toc[] = ['id' => $id, 'text' => $text];
        return '<h2' . $attrs . '>' . $m[2] . '</h2>';
    }, $html);
    return [$html, $toc];
}

/* ---------- Ratings ---------- */

function stars(?float $rating, string $class = ''): string
{
    $rating = max(0, min(5, (float)$rating));
    $pct = $rating / 5 * 100;
    return '<span class="stars ' . e($class) . '" role="img" aria-label="Rated ' . number_format($rating, 1) . ' out of 5">'
        . '<span class="stars-fill" style="width:' . round($pct, 1) . '%"></span></span>';
}

function rating_label(?float $r): string
{
    $r = (float)$r;
    if ($r >= 4.5) return 'Excellent';
    if ($r >= 4.0) return 'Very Good';
    if ($r >= 3.5) return 'Good';
    if ($r >= 2.5) return 'Average';
    return 'Below Average';
}

/* ---------- Data ---------- */

function all_categories(): array
{
    static $cats = null;
    if ($cats === null) {
        $cats = rows("SELECT c.*, (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id AND p.status = 'published' AND p.type <> 'page') AS post_count
                      FROM categories c ORDER BY c.sort_order, c.name");
    }
    return $cats;
}

const POST_SELECT = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon, c.color AS category_color, u.name AS author_name,
                            u.slug AS author_slug, u.avatar AS author_avatar, u.job_title AS author_job, u.bio AS author_bio, u.social AS author_social
                     FROM posts p
                     LEFT JOIN categories c ON c.id = p.category_id
                     LEFT JOIN users u ON u.id = p.author_id";

function published_where(string $alias = 'p'): string
{
    return "$alias.status = 'published' AND $alias.published_at <= NOW()";
}

function page_links(): array
{
    static $pages = null;
    if ($pages === null) {
        $pages = rows("SELECT title, slug FROM posts WHERE type = 'page' AND status = 'published' ORDER BY title");
    }
    return $pages;
}

/* ---------- Pagination ---------- */

function current_page(): int
{
    return max(1, (int)($_GET['page'] ?? 1));
}

function pagination(int $total, int $perPage, int $page, string $baseUrl): string
{
    $pages = (int)ceil($total / $perPage);
    if ($pages <= 1) return '';
    $sep = str_contains($baseUrl, '?') ? '&' : '?';
    $link = fn($n) => $n === 1 ? $baseUrl : $baseUrl . $sep . 'page=' . $n;
    $html = '<nav class="pagination" aria-label="Pagination">';
    if ($page > 1) $html .= '<a href="' . e($link($page - 1)) . '" rel="prev">← Prev</a>';
    for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++) {
        $html .= $i === $page ? '<span class="current">' . $i . '</span>' : '<a href="' . e($link($i)) . '">' . $i . '</a>';
    }
    if ($page < $pages) $html .= '<a href="' . e($link($page + 1)) . '" rel="next">Next →</a>';
    return $html . '</nav>';
}

/* ---------- Security ---------- */

function app_secret(): string
{
    return hash('sha256', 'mcg|' . config('db.pass') . '|' . config('db.name') . '|' . site('url'));
}

/** Stateless form token (no session needed) — valid 3 s … 6 h after render. */
function form_token(): string
{
    $t = time();
    return $t . '.' . hash_hmac('sha256', (string)$t, app_secret());
}

function check_form_token(?string $token): bool
{
    if (!$token || !str_contains($token, '.')) return false;
    [$t, $sig] = explode('.', $token, 2);
    if (!hash_equals(hash_hmac('sha256', $t, app_secret()), $sig)) return false;
    $age = time() - (int)$t;
    return $age >= 3 && $age <= 21600;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('mcg_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    start_session();
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_csrf'] ?? ''))) {
        http_response_code(419);
        exit('Session expired. Go back, refresh the page and try again.');
    }
}

function client_ip(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    // Behind Varnish / a local proxy (CloudPanel) the real visitor IP is in X-Forwarded-For.
    $local = $ip === '' || $ip === '::1' || str_starts_with($ip, '127.') || str_starts_with($ip, '10.') || str_starts_with($ip, '192.168.') || str_starts_with($ip, '172.');
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $ip = (string)$_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif ($local && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = trim(explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
    } elseif ($local && !empty($_SERVER['HTTP_X_REAL_IP'])) {
        $ip = (string)$_SERVER['HTTP_X_REAL_IP'];
    }
    return substr($ip, 0, 45);
}

/* ---------- Uploads ---------- */

/**
 * Saves an uploaded image to public/uploads/YYYY/MM and returns its public path.
 * JPG/PNG/WEBP are resized to $maxWidth and converted to WebP (smaller = faster pages).
 * The extension comes from the detected image type, never from the user's file name.
 */
function save_upload(array $file, int $maxWidth = 1600): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . ($file['error'] ?? '?') . ').');
    }
    if ($file['size'] > 8 * 1024 * 1024) {
        throw new RuntimeException('Image is larger than 8 MB.');
    }
    $info = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($types[$info[2]])) {
        throw new RuntimeException('Only JPG, PNG, WEBP or GIF images are allowed.');
    }
    $dir = '/uploads/' . date('Y/m');
    if (!is_dir(PUB . $dir) && !mkdir(PUB . $dir, 0755, true)) {
        throw new RuntimeException('Cannot create uploads folder. Check permissions of public/uploads.');
    }
    $base = bin2hex(random_bytes(8));

    // Optimise with GD when available (GIFs are kept as-is to preserve animation).
    if ($info[2] !== IMAGETYPE_GIF && function_exists('imagewebp')) {
        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file['tmp_name']),
            IMAGETYPE_PNG  => @imagecreatefrompng($file['tmp_name']),
            IMAGETYPE_WEBP => @imagecreatefromwebp($file['tmp_name']),
            default        => false,
        };
        if ($src) {
            if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
                $orient = (int)(@exif_read_data($file['tmp_name'])['Orientation'] ?? 1);
                $rot = [3 => 180, 6 => -90, 8 => 90][$orient] ?? 0;
                if ($rot) $src = imagerotate($src, $rot, 0);
            }
            $w = imagesx($src);
            $h = imagesy($src);
            if ($w > $maxWidth) {
                $nh = (int)round($h * $maxWidth / $w);
                $dst = imagecreatetruecolor($maxWidth, $nh);
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
                imagedestroy($src);
                $src = $dst;
            } else {
                imagepalettetotruecolor($src);
                imagesavealpha($src, true);
            }
            $path = $dir . '/' . $base . '.webp';
            $ok = imagewebp($src, PUB . $path, 82);
            imagedestroy($src);
            if ($ok) return $path;
        }
    }

    $path = $dir . '/' . $base . '.' . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], PUB . $path)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    return $path;
}

function author_url(?string $slug): ?string
{
    return $slug ? url('author/' . $slug . '/') : null;
}

/** Organization JSON-LD used on the homepage and as publisher. */
function organization_schema(): array
{
    $org = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => site('name'),
        'url'      => abs_url(),
        'logo'     => abs_url('assets/img/logo.png'),
    ];
    if ($email = site('email')) $org['email'] = $email;
    $same = array_values(array_filter(site('social')));
    if ($same) $org['sameAs'] = $same;
    return $org;
}

/** Lines like "Amazon | https://… | ₹1,299" → [['store'=>…, 'url'=>…, 'price'=>…], …] */
function offer_list(array $post): array
{
    $out = [];
    if (!empty($post['affiliate_url'])) {
        $label = $post['affiliate_label'] ?: 'Check Price';
        $store = preg_match('~on\s+(.+)$~i', $label, $m) ? $m[1] : (parse_url($post['affiliate_url'], PHP_URL_HOST) ?: 'Store');
        $out[] = ['store' => preg_replace('~^www\.~', '', (string)$store), 'url' => $post['affiliate_url'], 'price' => (string)$post['price'], 'label' => $label];
    }
    foreach (lines($post['offers'] ?? '') as $line) {
        $parts = array_map('trim', explode('|', $line));
        if (count($parts) < 2 || !preg_match('~^https?://~i', $parts[1])) continue;
        $out[] = ['store' => $parts[0], 'url' => $parts[1], 'price' => $parts[2] ?? '', 'label' => 'View on ' . $parts[0]];
    }
    return $out;
}

/** "Q: …" / "A: …" blocks → [['q'=>…, 'a'=>…], …] */
function faq_list(?string $text): array
{
    $faqs = [];
    $cur = null;
    foreach (preg_split('/\r?\n/', (string)$text) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        if (preg_match('/^Q[:.]\s*(.+)$/i', $line, $m)) {
            if ($cur && $cur['a'] !== '') $faqs[] = $cur;
            $cur = ['q' => $m[1], 'a' => ''];
        } elseif ($cur) {
            $cur['a'] = trim($cur['a'] . ' ' . preg_replace('/^A[:.]\s*/i', '', $line));
        }
    }
    if ($cur && $cur['a'] !== '') $faqs[] = $cur;
    return $faqs;
}

/* ---------- Editable site content (Admin → Site content) ---------- */

const CONTENT_DEFAULTS = [
    'hero_eyebrow'      => '✔ Independent & unbiased',
    'hero_title'        => 'Buy smarter with *honest reviews* & expert buying guides',
    'hero_text'         => "We research, test and compare products so you don't waste money. Clear ratings, real pros & cons, and the best price — all in one place.",
    'hero_placeholder'  => 'Search e.g. earbuds, air fryer, sunscreen…',
    'trust_3'           => '100% | reader-supported',
    'cat_title'         => 'Shop by category',
    'cat_text'          => "Find reviews and guides for what you're buying.",
    'howwe_title'       => 'How we review',
    'howwe_items'       => "We research specs, prices & real-user feedback\nWe compare against top alternatives\nBrands never pay for ratings\nWe update reviews when prices change",
    'newsletter_title'  => 'Get the best deals & reviews in your inbox',
    'newsletter_text'   => 'One short email a week. New reviews, price drops and buying tips — no spam.',
    'newsletter_on'     => '1',
    'footer_about'      => '',
    'footer_copyright'  => '© {year} {site}. All rights reserved.',
    'menu_header'       => "Home | /\nReviews | /reviews/\nBuying Guides | /blog/\n[categories]\nAbout | /about/\nContact | /contact/",
    'menu_explore'      => "Latest Reviews | /reviews/\nBuying Guides | /blog/\nAll Categories | /categories/\nRSS Feed | /feed",
    'menu_company'      => '',
];

function content(string $key): string
{
    $v = setting('content_' . $key, null);
    return $v !== null ? (string)$v : (CONTENT_DEFAULTS[$key] ?? '');
}

/** "Label | /url" lines → [['label'=>…, 'url'=>…], …]; "[categories]" is kept as a token. */
function menu_items(string $key): array
{
    $items = [];
    foreach (lines(content($key)) as $line) {
        if (strtolower($line) === '[categories]') {
            $items[] = ['token' => 'categories'];
            continue;
        }
        $parts = array_map('trim', explode('|', $line, 2));
        if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
            $items[] = ['label' => $parts[0], 'url' => $parts[1]];
        }
    }
    return $items;
}

/** "*word*" in a title → gradient highlight. Escapes everything else. */
function highlight(string $text): string
{
    return preg_replace('~\*(.+?)\*~u', '<span class="grad">$1</span>', e($text));
}
