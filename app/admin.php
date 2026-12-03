<?php
declare(strict_types=1);

/* ================= Helpers ================= */

function admin_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = !empty($_SESSION['uid']) ? row('SELECT id, name, email, bio FROM users WHERE id = ?', [$_SESSION['uid']]) : null;
    }
    return $user;
}

function require_admin(): array
{
    $u = admin_user();
    if (!$u) {
        redirect('/admin/?a=login');
    }
    return $u;
}

function aurl(string $action, array $params = []): string
{
    return '/admin/?' . http_build_query(['a' => $action] + $params);
}

function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['flash'] = [$msg, $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function admin_view(string $name, array $data = []): void
{
    $data['user'] = admin_user();
    extract($data, EXTR_SKIP);
    require APP . '/views/admin/layout_top.php';
    require APP . '/views/admin/' . $name . '.php';
    require APP . '/views/admin/layout_bottom.php';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function input(string $key, string $default = ''): string
{
    return trim((string)($_POST[$key] ?? $default));
}

/* ================= Router ================= */

function admin_route(string $action): void
{
    ensure_schema();
    $public = ['login'];
    if (!in_array($action, $public, true)) {
        require_admin();
    }
    if (is_post()) {
        verify_csrf();
    }

    switch ($action) {
        case 'login':       admin_login(); break;
        case 'logout':      admin_logout(); break;
        case 'dashboard':   admin_dashboard(); break;
        case 'posts':       admin_posts(); break;
        case 'edit':        admin_edit(); break;
        case 'delete':      admin_delete(); break;
        case 'categories':  admin_categories(); break;
        case 'comments':    admin_comments(); break;
        case 'messages':    admin_messages(); break;
        case 'subscribers': admin_subscribers(); break;
        case 'upload':      admin_upload(); break;
        case 'profile':     admin_profile(); break;
        case 'settings':    admin_settings(); break;
        case 'link_search': admin_link_search(); break;
        case 'remove_demo': admin_remove_demo(); break;
        default:
            http_response_code(404);
            admin_view('notfound');
    }
}

/* ================= Auth ================= */

function admin_login(): void
{
    if (admin_user()) {
        redirect(aurl('dashboard'));
    }
    $error = '';
    $email = '';
    if (is_post()) {
        $email = input('email');
        $attempts = $_SESSION['login_attempts'] ?? [];
        $attempts = array_filter($attempts, fn($t) => $t > time() - 900);
        if (count($attempts) >= 5) {
            $error = 'Too many failed attempts. Please wait 15 minutes.';
        } else {
            $u = row('SELECT * FROM users WHERE email = ?', [$email]);
            if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['uid'] = (int)$u['id'];
                unset($_SESSION['login_attempts']);
                if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
                    q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $u['id']]);
                }
                redirect(aurl('dashboard'));
            }
            usleep(400000);
            $attempts[] = time();
            $error = 'Wrong email or password.';
        }
        $_SESSION['login_attempts'] = $attempts;
    }
    require APP . '/views/admin/login.php';
}

function admin_logout(): void
{
    if (!is_post()) {
        redirect(aurl('dashboard'));
    }
    $_SESSION = [];
    session_destroy();
    redirect('/admin/?a=login');
}

/* ================= Dashboard ================= */

function admin_dashboard(): void
{
    admin_view('dashboard', [
        'title' => 'Dashboard',
        'stats' => [
            'reviews'     => (int)val("SELECT COUNT(*) FROM posts WHERE type = 'review'"),
            'articles'    => (int)val("SELECT COUNT(*) FROM posts WHERE type = 'article'"),
            'pending'     => (int)val("SELECT COUNT(*) FROM comments WHERE status = 'pending'"),
            'messages'    => (int)val('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
            'subscribers' => (int)val('SELECT COUNT(*) FROM subscribers'),
            'views'       => (int)val('SELECT COALESCE(SUM(views),0) FROM posts'),
        ],
        'recent'  => rows("SELECT id, title, type, status, slug, views, updated_at FROM posts WHERE type <> 'page' ORDER BY updated_at DESC LIMIT 8"),
        'popular' => rows("SELECT id, title, slug, views FROM posts WHERE status = 'published' AND type <> 'page' ORDER BY views DESC LIMIT 5"),
        'pendingComments' => rows("SELECT c.*, p.title AS post_title FROM comments c JOIN posts p ON p.id = c.post_id WHERE c.status = 'pending' ORDER BY c.created_at DESC LIMIT 5"),
    ]);
}

/* ================= Posts ================= */

function admin_posts(): void
{
    $type = in_array($_GET['type'] ?? '', ['review', 'article', 'page'], true) ? $_GET['type'] : '';
    $status = in_array($_GET['status'] ?? '', ['draft', 'published'], true) ? $_GET['status'] : '';
    $s = trim((string)($_GET['s'] ?? ''));
    $where = ['1=1'];
    $params = [];
    if ($type) { $where[] = 'p.type = ?'; $params[] = $type; }
    if ($status) { $where[] = 'p.status = ?'; $params[] = $status; }
    if ($s !== '') { $where[] = '(p.title LIKE ? OR p.product_name LIKE ?)'; $params[] = "%$s%"; $params[] = "%$s%"; }
    $per = 25;
    $page = current_page();
    $w = implode(' AND ', $where);
    $total = (int)val("SELECT COUNT(*) FROM posts p WHERE $w", $params);
    $list = rows("SELECT p.id, p.title, p.slug, p.type, p.status, p.featured, p.rating, p.views, p.published_at, p.updated_at, c.name AS category_name,
                    (SELECT COUNT(*) FROM comments cm WHERE cm.post_id = p.id AND cm.status = 'approved') AS comment_count
                  FROM posts p LEFT JOIN categories c ON c.id = p.category_id
                  WHERE $w ORDER BY p.updated_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), $params);

    admin_view('posts', [
        'title' => 'Posts',
        'list' => $list, 'type' => $type, 'status' => $status, 's' => $s, 'total' => $total,
        'pagination' => pagination($total, $per, $page, aurl('posts', array_filter(['type' => $type, 'status' => $status, 's' => $s]))),
    ]);
}

function admin_edit(): void
{
    $user = require_admin();
    $id = (int)($_GET['id'] ?? 0);
    $post = $id ? row('SELECT * FROM posts WHERE id = ?', [$id]) : null;
    if ($id && !$post) {
        flash('Post not found.', 'error');
        redirect(aurl('posts'));
    }
    $errors = [];

    if (is_post()) {
        $d = [
            'type'             => in_array(input('type'), ['review', 'article', 'page'], true) ? input('type') : 'article',
            'title'            => mb_substr(input('title'), 0, 255),
            'slug'             => input('slug'),
            'excerpt'          => input('excerpt'),
            'content'          => (string)($_POST['content'] ?? ''),
            'image'            => input('image'),
            'category_id'      => (int)input('category_id') ?: null,
            'status'           => input('status') === 'published' ? 'published' : 'draft',
            'featured'         => isset($_POST['featured']) ? 1 : 0,
            'product_name'     => input('product_name') ?: null,
            'rating'           => input('rating') !== '' ? max(0, min(5, round((float)input('rating'), 1))) : null,
            'price'            => input('price') ?: null,
            'affiliate_url'    => input('affiliate_url') ?: null,
            'affiliate_label'  => input('affiliate_label') ?: null,
            'pros'             => input('pros') ?: null,
            'cons'             => input('cons') ?: null,
            'specs'            => input('specs') ?: null,
            'verdict'          => input('verdict') ?: null,
            'offers'           => input('offers') ?: null,
            'faqs'             => input('faqs') ?: null,
            'how_tested'       => input('how_tested') ?: null,
            'image_alt'        => mb_substr(input('image_alt'), 0, 255) ?: null,
            'meta_title'       => input('meta_title') ?: null,
            'meta_description' => input('meta_description') ?: null,
            'published_at'     => input('published_at'),
        ];

        if ($d['title'] === '') $errors[] = 'Title is required.';
        if ($d['affiliate_url'] && !preg_match('~^https?://~i', $d['affiliate_url'])) $errors[] = 'Affiliate link must start with http:// or https://';
        if ($d['type'] === 'page') { $d['category_id'] = null; }

        if (!empty($_FILES['image_file']['name'])) {
            try {
                $d['image'] = save_upload($_FILES['image_file']);
            } catch (RuntimeException $ex) {
                $errors[] = $ex->getMessage();
            }
        }
        if (isset($_POST['remove_image'])) $d['image'] = '';

        $d['slug'] = unique_slug('posts', slugify($d['slug'] !== '' ? $d['slug'] : $d['title']), $id ?: null);
        $reserved = ['admin', 'category', 'categories', 'reviews', 'blog', 'search', 'feed', 'sitemap-xml', 'subscribe', 'assets', 'uploads', 'install'];
        if (in_array($d['slug'], $reserved, true)) $errors[] = 'That URL slug is reserved. Please choose another.';

        $ts = $d['published_at'] !== '' ? strtotime($d['published_at']) : false;
        if ($d['status'] === 'published') {
            $d['published_at'] = date('Y-m-d H:i:s', $ts ?: time());
        } else {
            $d['published_at'] = $ts ? date('Y-m-d H:i:s', $ts) : null;
        }

        if (!$errors) {
            $d['image'] = $d['image'] ?: null;
            if ($id) {
                $sets = implode(', ', array_map(fn($k) => "`$k` = ?", array_keys($d)));
                q("UPDATE posts SET $sets WHERE id = ?", [...array_values($d), $id]);
                flash('Saved ✓');
            } else {
                $d['author_id'] = $user['id'];
                $cols = implode(', ', array_map(fn($k) => "`$k`", array_keys($d)));
                $marks = implode(', ', array_fill(0, count($d), '?'));
                q("INSERT INTO posts ($cols) VALUES ($marks)", array_values($d));
                $id = (int)db()->lastInsertId();
                flash('Created ✓');
            }
            if ($d['status'] === 'published' && strtotime($d['published_at']) <= time()) {
                ping_indexnow([abs_url($d['slug'] . '/')]);
            }
            redirect(aurl('edit', ['id' => $id]));
        }
        $post = array_merge($post ?? [], $d, ['id' => $id]);
    }

    $post = $post ?? ['type' => in_array($_GET['type'] ?? '', ['review', 'article', 'page'], true) ? $_GET['type'] : 'review', 'status' => 'draft'];
    admin_view('edit', [
        'title'      => $id ? 'Edit post' : 'New post',
        'post'       => $post,
        'errors'     => $errors,
        'categories' => rows('SELECT id, name, icon FROM categories ORDER BY sort_order, name'),
    ]);
}

function admin_delete(): void
{
    if (is_post()) {
        q('DELETE FROM posts WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
        flash('Post deleted.');
    }
    redirect(aurl('posts'));
}

function admin_upload(): void
{
    header('Content-Type: application/json');
    if (!is_post() || empty($_FILES['file'])) {
        http_response_code(400);
        echo json_encode(['error' => 'No file']);
        return;
    }
    try {
        echo json_encode(['url' => save_upload($_FILES['file'])]);
    } catch (RuntimeException $ex) {
        http_response_code(422);
        echo json_encode(['error' => $ex->getMessage()]);
    }
}

/* ================= Categories ================= */

function admin_categories(): void
{
    $editId = (int)($_GET['id'] ?? 0);
    $errors = [];
    if (is_post()) {
        if (($_POST['do'] ?? '') === 'delete') {
            q('DELETE FROM categories WHERE id = ?', [(int)$_POST['id']]);
            flash('Category deleted. Its posts are now uncategorized.');
            redirect(aurl('categories'));
        }
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'name'        => mb_substr(input('name'), 0, 100),
            'description' => input('description') ?: null,
            'icon'        => mb_substr(input('icon') ?: '📦', 0, 8),
            'color'       => preg_match('/^#[0-9a-f]{6}$/i', input('color')) ? input('color') : '#4f46e5',
            'sort_order'  => (int)input('sort_order'),
        ];
        if ($d['name'] === '') $errors[] = 'Name is required.';
        $d['slug'] = unique_slug('categories', slugify(input('slug') ?: $d['name']), $id ?: null);
        if (!$errors) {
            if ($id) {
                q('UPDATE categories SET name=?, description=?, icon=?, color=?, sort_order=?, slug=? WHERE id=?', [...array_values($d), $id]);
            } else {
                q('INSERT INTO categories (name, description, icon, color, sort_order, slug) VALUES (?,?,?,?,?,?)', array_values($d));
            }
            flash('Category saved ✓');
            redirect(aurl('categories'));
        }
        $editId = $id;
    }
    admin_view('categories', [
        'title'  => 'Categories',
        'list'   => rows('SELECT c.*, (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id) AS cnt FROM categories c ORDER BY sort_order, name'),
        'edit'   => $editId ? row('SELECT * FROM categories WHERE id = ?', [$editId]) : null,
        'errors' => $errors,
    ]);
}

/* ================= Comments ================= */

function admin_comments(): void
{
    if (is_post()) {
        $ids = array_map('intval', (array)($_POST['ids'] ?? []));
        $do = $_POST['do'] ?? '';
        if ($ids) {
            $in = implode(',', $ids);
            if (in_array($do, ['approved', 'pending', 'spam'], true)) {
                q("UPDATE comments SET status = ? WHERE id IN ($in)", [$do]);
            } elseif ($do === 'delete') {
                q("DELETE FROM comments WHERE id IN ($in)");
            }
            flash(count($ids) . ' comment(s) updated.');
        }
        redirect(aurl('comments', ['status' => $_GET['status'] ?? 'pending']));
    }
    $status = in_array($_GET['status'] ?? '', ['pending', 'approved', 'spam'], true) ? $_GET['status'] : 'pending';
    admin_view('comments', [
        'title'  => 'Comments & reader reviews',
        'status' => $status,
        'counts' => array_column(rows('SELECT status, COUNT(*) AS n FROM comments GROUP BY status'), 'n', 'status'),
        'list'   => rows('SELECT c.*, p.title AS post_title, p.slug AS post_slug FROM comments c JOIN posts p ON p.id = c.post_id WHERE c.status = ? ORDER BY c.created_at DESC LIMIT 200', [$status]),
    ]);
}

/* ================= Messages & subscribers ================= */

function admin_messages(): void
{
    if (is_post()) {
        $id = (int)($_POST['id'] ?? 0);
        if (($_POST['do'] ?? '') === 'delete') {
            q('DELETE FROM messages WHERE id = ?', [$id]);
        } else {
            q('UPDATE messages SET is_read = 1 - is_read WHERE id = ?', [$id]);
        }
        redirect(aurl('messages'));
    }
    admin_view('messages', [
        'title' => 'Contact messages',
        'list'  => rows('SELECT * FROM messages ORDER BY created_at DESC LIMIT 200'),
    ]);
}

function admin_subscribers(): void
{
    if (($_GET['export'] ?? '') === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="subscribers-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['email', 'subscribed_at']);
        foreach (rows('SELECT email, created_at FROM subscribers ORDER BY created_at DESC') as $r) {
            fputcsv($out, [$r['email'], $r['created_at']]);
        }
        exit;
    }
    if (is_post() && ($_POST['do'] ?? '') === 'delete') {
        q('DELETE FROM subscribers WHERE id = ?', [(int)$_POST['id']]);
        redirect(aurl('subscribers'));
    }
    admin_view('subscribers', [
        'title' => 'Newsletter subscribers',
        'list'  => rows('SELECT * FROM subscribers ORDER BY created_at DESC LIMIT 500'),
        'total' => (int)val('SELECT COUNT(*) FROM subscribers'),
    ]);
}

/* ================= Profile ================= */

function admin_profile(): void
{
    $user = require_admin();
    $errors = [];
    if (is_post()) {
        $name = mb_substr(input('name'), 0, 100);
        $email = input('email');
        $bio = input('bio');
        $extra = [
            'job_title' => mb_substr(input('job_title'), 0, 150) ?: null,
            'expertise' => input('expertise') ?: null,
            'social'    => implode("\n", array_filter(lines(input('social')), fn($u) => preg_match('~^https?://~i', $u))) ?: null,
            'slug'      => unique_slug('users', slugify(input('slug') ?: $name), (int)$user['id']),
        ];
        if (!empty($_FILES['avatar_file']['name'])) {
            try {
                $extra['avatar'] = save_upload($_FILES['avatar_file'], 600);
            } catch (RuntimeException $ex) {
                $errors[] = $ex->getMessage();
            }
        }
        if (isset($_POST['remove_avatar'])) $extra['avatar'] = null;
        if ($name === '') $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (row('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $user['id']])) $errors[] = 'Another user already has that email.';
        $newPass = (string)($_POST['new_password'] ?? '');
        if ($newPass !== '') {
            $current = (string)val('SELECT password_hash FROM users WHERE id = ?', [$user['id']]);
            if (!password_verify((string)($_POST['current_password'] ?? ''), $current)) $errors[] = 'Current password is wrong.';
            if (strlen($newPass) < 8) $errors[] = 'New password must be at least 8 characters.';
        }
        if (!$errors) {
            q('UPDATE users SET name = ?, email = ?, bio = ? WHERE id = ?', [$name, $email, $bio ?: null, $user['id']]);
            $sets = implode(', ', array_map(fn($k) => "`$k` = ?", array_keys($extra)));
            q("UPDATE users SET $sets WHERE id = ?", [...array_values($extra), $user['id']]);
            if ($newPass !== '') {
                q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($newPass, PASSWORD_DEFAULT), $user['id']]);
            }
            flash('Profile updated ✓');
            redirect(aurl('profile'));
        }
    }
    admin_view('profile', ['title' => 'Author profile', 'errors' => $errors, 'me' => row('SELECT * FROM users WHERE id = ?', [$user['id']])]);
}

/* ================= Settings ================= */

const SETTING_FIELDS = [
    'site_name', 'site_tagline', 'site_description', 'site_email',
    'ga4_id', 'google_verification', 'bing_verification',
    'social_facebook', 'social_instagram', 'social_twitter', 'social_youtube', 'social_linkedin', 'social_pinterest',
    'moderate_comments', 'indexnow_enabled', 'disclosure_text',
];

function admin_settings(): void
{
    $errors = [];
    if (is_post()) {
        foreach (SETTING_FIELDS as $f) {
            $v = in_array($f, ['moderate_comments', 'indexnow_enabled'], true) ? (isset($_POST[$f]) ? '1' : '0') : input($f);
            if (str_starts_with($f, 'social_') && $v !== '' && !preg_match('~^https?://~i', $v)) {
                $errors[] = 'Social links must start with https:// (' . substr($f, 7) . ')';
                continue;
            }
            if ($f === 'ga4_id' && $v !== '' && !preg_match('/^G-[A-Z0-9]+$/i', $v)) {
                $errors[] = 'GA4 ID looks like G-XXXXXXXXXX';
                continue;
            }
            // People often paste the whole <meta> tag — keep just the content value.
            if (in_array($f, ['google_verification', 'bing_verification'], true) && preg_match('~content="([^"]+)"~', $v, $m)) {
                $v = $m[1];
            }
            save_setting($f, $v);
        }
        if (!$errors) {
            flash('Settings saved ✓');
            redirect(aurl('settings'));
        }
    }
    $vals = [];
    foreach (SETTING_FIELDS as $f) {
        $vals[$f] = setting($f, '');
    }
    // Show config.php values as defaults the first time.
    foreach (['name', 'tagline', 'description', 'email'] as $k) {
        if ($vals['site_' . $k] === '') $vals['site_' . $k] = (string)config('site.' . $k, '');
    }
    if ($vals['ga4_id'] === '') $vals['ga4_id'] = (string)config('ga4_id', '');
    if (setting('moderate_comments', null) === null) $vals['moderate_comments'] = config('moderate_comments', true) ? '1' : '0';
    if (setting('indexnow_enabled', null) === null) $vals['indexnow_enabled'] = '1';

    admin_view('settings', ['title' => 'Site settings & SEO', 'v' => $vals, 'errors' => $errors]);
}

/* ================= Internal link search (editor) ================= */

function admin_link_search(): void
{
    header('Content-Type: application/json');
    $term = trim((string)($_GET['q'] ?? ''));
    $params = [];
    $where = "status = 'published' AND type <> 'page'";
    if ($term !== '') {
        $where .= ' AND (title LIKE ? OR product_name LIKE ?)';
        $params = ["%$term%", "%$term%"];
    }
    $list = rows("SELECT title, slug, type FROM posts WHERE $where ORDER BY published_at DESC LIMIT 12", $params);
    echo json_encode(array_map(fn($r) => ['title' => $r['title'], 'url' => '/' . $r['slug'] . '/', 'type' => $r['type']], $list));
}

/* ================= Demo content ================= */

function demo_slugs(): array
{
    $seed = require ROOT . '/database/seed.php';
    return array_values(array_map(fn($p) => $p['slug'], array_filter($seed['posts'], fn($p) => $p['type'] !== 'page')));
}

function demo_count(): int
{
    $slugs = demo_slugs();
    if (!$slugs) return 0;
    return (int)val('SELECT COUNT(*) FROM posts WHERE slug IN (' . implode(',', array_fill(0, count($slugs), '?')) . ')', $slugs);
}

function admin_remove_demo(): void
{
    if (is_post()) {
        $slugs = demo_slugs();
        $n = q('DELETE FROM posts WHERE slug IN (' . implode(',', array_fill(0, count($slugs), '?')) . ')', $slugs)->rowCount();
        flash("Removed $n demo posts (and their demo comments). Your own posts are untouched.");
    }
    redirect(aurl('dashboard'));
}

/* ================= IndexNow (Bing, Yandex…) ================= */

function ping_indexnow(array $urls): void
{
    $key = setting('indexnow_key');
    $host = parse_url(site('url'), PHP_URL_HOST);
    if (!$key || setting('indexnow_enabled', '1') !== '1' || !$host || in_array($host, ['localhost', '127.0.0.1'], true) || !function_exists('curl_init')) {
        return;
    }
    $ch = curl_init('https://api.indexnow.org/indexnow');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json; charset=utf-8'],
        CURLOPT_POSTFIELDS     => json_encode([
            'host'        => $host,
            'key'         => $key,
            'keyLocation' => abs_url($key . '.txt'),
            'urlList'     => array_values($urls),
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 3,
    ]);
    curl_exec($ch);
    curl_close($ch);
}
