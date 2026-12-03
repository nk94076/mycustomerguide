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

function site(string $key, $default = '')
{
    return config('site.' . $key, $default);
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

const POST_SELECT = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon, c.color AS category_color, u.name AS author_name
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
    return substr((string)($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

/* ---------- Uploads ---------- */

/**
 * Saves an uploaded image to public/uploads/YYYY/MM and returns its public path.
 * The extension comes from the detected image type, never from the user's file name.
 */
function save_upload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . ($file['error'] ?? '?') . ').');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Image is larger than 5 MB.');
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
    $name = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], PUB . $dir . '/' . $name)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    return $dir . '/' . $name;
}
