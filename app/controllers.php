<?php
declare(strict_types=1);

/* ================= Public pages ================= */

function home_page(): void
{
    $pw = published_where();
    $featured = rows(POST_SELECT . " WHERE $pw AND p.type = 'review' AND p.featured = 1 ORDER BY p.published_at DESC LIMIT 5");
    if (!$featured) {
        $featured = rows(POST_SELECT . " WHERE $pw AND p.type = 'review' ORDER BY p.rating DESC, p.published_at DESC LIMIT 5");
    }
    $excludeIds = array_column($featured, 'id') ?: [0];
    $in = implode(',', array_map('intval', $excludeIds));

    $latestReviews = rows(POST_SELECT . " WHERE $pw AND p.type = 'review' AND p.id NOT IN ($in) ORDER BY p.published_at DESC LIMIT 6");
    if (!$latestReviews) {
        // Few posts so far (all featured) — show them here too rather than an empty block.
        $latestReviews = rows(POST_SELECT . " WHERE $pw AND p.type = 'review' ORDER BY p.published_at DESC LIMIT 6");
    }

    view('home', [
        'meta' => [
            'title'       => site('name') . ' — ' . site('tagline'),
            'description' => site('description'),
            'canonical'   => abs_url(),
            'schema'      => [organization_schema(), [
                '@context' => 'https://schema.org',
                '@type'    => 'WebSite',
                'name'     => site('name'),
                'url'      => abs_url(),
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => abs_url('search') . '?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ]],
        ],
        'featured'   => $featured,
        'latestReviews' => $latestReviews,
        'reviewCount' => (int)val("SELECT COUNT(*) FROM posts p WHERE $pw AND p.type = 'review'"),
        'guides'     => rows(POST_SELECT . " WHERE $pw AND p.type = 'article' ORDER BY p.published_at DESC LIMIT 4"),
        'topRated'   => rows(POST_SELECT . " WHERE $pw AND p.type = 'review' AND p.rating IS NOT NULL ORDER BY p.rating DESC, p.views DESC LIMIT 5"),
        'categories' => all_categories(),
    ]);
}

function listing_page(string $type): void
{
    $per = (int)config('per_page', 12);
    $page = current_page();
    $pw = published_where();
    $total = (int)val("SELECT COUNT(*) FROM posts p WHERE $pw AND p.type = ?", [$type]);
    $posts = rows(POST_SELECT . " WHERE $pw AND p.type = ? ORDER BY p.published_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), [$type]);
    $isReview = $type === 'review';
    $base = url($isReview ? 'reviews/' : 'blog/');

    view('listing', [
        'meta' => [
            'title'       => ($isReview ? 'All Product Reviews' : 'Buying Guides & Articles') . ($page > 1 ? " – Page $page" : '') . ' | ' . site('name'),
            'description' => $isReview ? 'In-depth, hands-on product reviews with ratings, pros and cons.' : 'Buying guides, comparisons and tips to help you shop smarter.',
            'canonical'   => abs_url($base) . ($page > 1 ? '?page=' . $page : ''),
        ],
        'heading'    => $isReview ? 'Product Reviews' : 'Buying Guides & Articles',
        'subheading' => $isReview ? 'Tested, rated and compared — so you buy the right thing the first time.' : 'Expert advice, comparisons and how-tos for smarter shopping.',
        'posts'      => $posts,
        'pagination' => pagination($total, $per, $page, $base),
        'total'      => $total,
    ]);
}

function categories_page(): void
{
    view('categories', [
        'meta' => [
            'title'       => 'All Categories | ' . site('name'),
            'description' => 'Browse reviews and buying guides by category.',
            'canonical'   => abs_url('categories/'),
        ],
        'categories' => all_categories(),
    ]);
}

function category_page(string $slug): void
{
    $cat = row('SELECT * FROM categories WHERE slug = ?', [$slug]);
    if (!$cat) {
        not_found();
        return;
    }
    $per = (int)config('per_page', 12);
    $page = current_page();
    $pw = published_where();
    $filter = in_array($_GET['type'] ?? '', ['review', 'article'], true) ? $_GET['type'] : '';
    $typeSql = $filter ? ' AND p.type = ' . db()->quote($filter) : " AND p.type <> 'page'";
    $total = (int)val("SELECT COUNT(*) FROM posts p WHERE $pw AND p.category_id = ?$typeSql", [$cat['id']]);
    $posts = rows(POST_SELECT . " WHERE $pw AND p.category_id = ?$typeSql ORDER BY p.published_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), [$cat['id']]);
    $base = category_url($cat) . ($filter ? '?type=' . $filter : '');

    view('category', [
        'meta' => [
            'title'       => $cat['name'] . ' Reviews & Buying Guides' . ($page > 1 ? " – Page $page" : '') . ' | ' . site('name'),
            'description' => $cat['description'] ?: 'Best ' . $cat['name'] . ' reviews, comparisons and buying guides.',
            'canonical'   => abs_url(category_url($cat)),
            'schema'      => [breadcrumb_schema([['Home', abs_url()], [$cat['name'], abs_url(category_url($cat))]])],
        ],
        'cat'        => $cat,
        'posts'      => $posts,
        'filter'     => $filter,
        'total'      => $total,
        'pagination' => pagination($total, $per, $page, $base),
    ]);
}

function search_page(): void
{
    $term = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 100));
    $posts = [];
    $total = 0;
    $per = (int)config('per_page', 12);
    $page = current_page();
    if ($term !== '') {
        $pw = published_where();
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term) . '%';
        $where = "$pw AND p.type <> 'page' AND (p.title LIKE ? OR p.product_name LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)";
        $params = [$like, $like, $like, $like];
        $total = (int)val("SELECT COUNT(*) FROM posts p WHERE $where", $params);
        $posts = rows(POST_SELECT . " WHERE $where ORDER BY (p.title LIKE ?) DESC, p.published_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), [...$params, $like]);
    }
    view('search', [
        'meta' => [
            'title'  => ($term !== '' ? 'Search: ' . $term : 'Search') . ' | ' . site('name'),
            'description' => 'Search reviews and buying guides.',
            'robots' => 'noindex,follow',
        ],
        'term'       => $term,
        'posts'      => $posts,
        'total'      => $total,
        'pagination' => pagination($total, $per, $page, url('search') . '?q=' . urlencode($term)),
    ]);
}

function single_page(string $slug, string $method): void
{
    $post = row(POST_SELECT . ' WHERE p.slug = ? AND ' . published_where() . ' LIMIT 1', [$slug]);
    if (!$post) {
        not_found();
        return;
    }

    $errors = [];
    $old = [];
    if ($method === 'POST') {
        $form = $_POST['_form'] ?? '';
        if ($form === 'comment' && $post['type'] !== 'page') {
            [$errors, $old] = handle_comment($post);
        } elseif ($form === 'contact' && $post['slug'] === 'contact') {
            [$errors, $old] = handle_contact($post);
        }
    }

    if ($method === 'GET') {
        q('UPDATE posts SET views = views + 1 WHERE id = ?', [$post['id']]);
    }

    [$content, $toc] = build_toc((string)$post['content']);
    $post['content'] = $content;

    $comments = [];
    $userRating = null;
    $related = [];
    if ($post['type'] !== 'page') {
        $comments = rows("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC", [$post['id']]);
        $userRating = row("SELECT AVG(rating) AS avg, COUNT(rating) AS cnt FROM comments WHERE post_id = ? AND status = 'approved' AND rating IS NOT NULL", [$post['id']]);
        $related = rows(POST_SELECT . ' WHERE ' . published_where() . " AND p.type <> 'page' AND p.id <> ? AND p.category_id <=> ? ORDER BY p.published_at DESC LIMIT 3", [$post['id'], $post['category_id']]);
        if (count($related) < 3) {
            $have = array_merge([$post['id']], array_column($related, 'id'));
            $more = rows(POST_SELECT . ' WHERE ' . published_where() . " AND p.type <> 'page' AND p.id NOT IN (" . implode(',', array_map('intval', $have)) . ') ORDER BY p.published_at DESC LIMIT ' . (3 - count($related)));
            $related = array_merge($related, $more);
        }
    }

    $canonical = abs_url(post_url($post));
    $image = $post['image'] ? abs_url($post['image']) : null;
    $schema = [];
    if ($post['type'] !== 'page') {
        $crumbs = [['Home', abs_url()]];
        if ($post['category_slug']) {
            $crumbs[] = [$post['category_name'], abs_url(url('category/' . $post['category_slug'] . '/'))];
        }
        $crumbs[] = [$post['title'], $canonical];
        $schema[] = breadcrumb_schema($crumbs);
        $schema[] = post_schema($post, $canonical, $image, $userRating);
    }

    view('post', [
        'meta' => [
            'title'       => ($post['meta_title'] ?: $post['title']) . ' | ' . site('name'),
            'description' => $post['meta_description'] ?: ($post['excerpt'] ?: excerpt((string)$post['content'])),
            'canonical'   => $canonical,
            'image'       => $image,
            'type'        => $post['type'] === 'page' ? 'website' : 'article',
            'schema'      => $schema,
        ],
        'post'       => $post,
        'toc'        => $toc,
        'comments'   => $comments,
        'userRating' => $userRating,
        'related'    => $related,
        'errors'     => $errors,
        'old'        => $old,
        'ok'         => $_GET['ok'] ?? '',
    ]);
}

function handle_comment(array $post): array
{
    $old = [
        'name'   => trim(mb_substr((string)($_POST['name'] ?? ''), 0, 100)),
        'email'  => trim(mb_substr((string)($_POST['email'] ?? ''), 0, 190)),
        'rating' => (int)($_POST['rating'] ?? 0),
        'body'   => trim(mb_substr((string)($_POST['body'] ?? ''), 0, 3000)),
    ];
    $errors = [];
    if (!check_form_token($_POST['_t'] ?? null) || !empty($_POST['website'])) {
        $errors[] = 'Your session timed out. Please submit the form again.';
    }
    if (mb_strlen($old['name']) < 2) $errors[] = 'Please enter your name.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email (or leave it empty).';
    if (mb_strlen($old['body']) < 10) $errors[] = 'Your review should be at least 10 characters.';
    if (preg_match_all('~https?://~i', $old['body']) > 2) $errors[] = 'Too many links in your comment.';
    $recent = (int)val('SELECT COUNT(*) FROM comments WHERE ip = ? AND created_at > (NOW() - INTERVAL 10 MINUTE)', [client_ip()]);
    if ($recent >= 3) $errors[] = 'You are posting too fast. Please wait a few minutes.';

    if ($errors) {
        return [$errors, $old];
    }

    $status = setting('moderate_comments', config('moderate_comments', true) ? '1' : '0') === '1' ? 'pending' : 'approved';
    q('INSERT INTO comments (post_id, name, email, rating, body, status, ip) VALUES (?,?,?,?,?,?,?)', [
        $post['id'], $old['name'], $old['email'] ?: null,
        ($old['rating'] >= 1 && $old['rating'] <= 5) ? $old['rating'] : null,
        $old['body'], $status, client_ip(),
    ]);
    redirect(post_url($post) . '?ok=' . ($status === 'pending' ? 'comment-pending' : 'comment') . '#comments');
    return [[], []];
}

function handle_contact(array $post): array
{
    $old = [
        'name'    => trim(mb_substr((string)($_POST['name'] ?? ''), 0, 100)),
        'email'   => trim(mb_substr((string)($_POST['email'] ?? ''), 0, 190)),
        'subject' => trim(mb_substr((string)($_POST['subject'] ?? ''), 0, 200)),
        'body'    => trim(mb_substr((string)($_POST['body'] ?? ''), 0, 5000)),
    ];
    $errors = [];
    if (!check_form_token($_POST['_t'] ?? null) || !empty($_POST['website'])) {
        $errors[] = 'Your session timed out. Please submit the form again.';
    }
    if (mb_strlen($old['name']) < 2) $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($old['body']) < 10) $errors[] = 'Please write a message (at least 10 characters).';
    $recent = (int)val('SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > (NOW() - INTERVAL 10 MINUTE)', [client_ip()]);
    if ($recent >= 3) $errors[] = 'Too many messages. Please wait a few minutes.';
    if ($errors) {
        return [$errors, $old];
    }
    q('INSERT INTO messages (name, email, subject, body, ip) VALUES (?,?,?,?,?)',
        [$old['name'], $old['email'], $old['subject'] ?: null, $old['body'], client_ip()]);
    redirect(post_url($post) . '?ok=contact#contact-form');
    return [[], []];
}

function subscribe_action(): void
{
    $email = trim((string)($_POST['email'] ?? ''));
    $back = $_POST['back'] ?? '/';
    if (!is_string($back) || !str_starts_with($back, '/') || str_starts_with($back, '//')) {
        $back = '/';
    }
    $back = strtok($back, '?#') ?: '/';
    if (check_form_token($_POST['_t'] ?? null) && empty($_POST['website']) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        q('INSERT IGNORE INTO subscribers (email) VALUES (?)', [mb_substr($email, 0, 190)]);
        redirect($back . '?ok=subscribed#newsletter');
    }
    redirect($back . '?ok=subscribe-error#newsletter');
}

function author_page(string $slug): void
{
    $author = row('SELECT id, name, slug, bio, job_title, avatar, expertise, social FROM users WHERE slug = ?', [$slug]);
    if (!$author) {
        not_found();
        return;
    }
    $per = (int)config('per_page', 12);
    $page = current_page();
    $pw = published_where();
    $total = (int)val("SELECT COUNT(*) FROM posts p WHERE $pw AND p.type <> 'page' AND p.author_id = ?", [$author['id']]);
    $posts = rows(POST_SELECT . " WHERE $pw AND p.type <> 'page' AND p.author_id = ? ORDER BY p.published_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), [$author['id']]);
    $stats = row("SELECT SUM(type = 'review') AS reviews, SUM(type = 'article') AS guides FROM posts WHERE status = 'published' AND author_id = ?", [$author['id']]);
    $canonical = abs_url(author_url($author['slug']));
    $social = array_values(array_filter(lines($author['social']), fn($u) => preg_match('~^https?://~i', $u)));

    $person = [
        '@context' => 'https://schema.org',
        '@type'    => 'ProfilePage',
        'mainEntity' => array_filter([
            '@type'       => 'Person',
            'name'        => $author['name'],
            'url'         => $canonical,
            'jobTitle'    => $author['job_title'] ?: null,
            'description' => $author['bio'] ? excerpt($author['bio'], 300) : null,
            'image'       => $author['avatar'] ? abs_url($author['avatar']) : null,
            'knowsAbout'  => lines(str_replace(',', "\n", (string)$author['expertise'])) ?: null,
            'sameAs'      => $social ?: null,
            'worksFor'    => ['@type' => 'Organization', 'name' => site('name'), 'url' => abs_url()],
        ]),
    ];

    view('author', [
        'meta' => [
            'title'       => $author['name'] . ($author['job_title'] ? ', ' . $author['job_title'] : '') . ' | ' . site('name'),
            'description' => $author['bio'] ? excerpt($author['bio'], 155) : 'Reviews and buying guides by ' . $author['name'] . '.',
            'canonical'   => $canonical . ($page > 1 ? '?page=' . $page : ''),
            'image'       => $author['avatar'] ? abs_url($author['avatar']) : null,
            'type'        => 'profile',
            'schema'      => [$person, breadcrumb_schema([['Home', abs_url()], [$author['name'], $canonical]])],
        ],
        'author'     => $author,
        'social'     => $social,
        'posts'      => $posts,
        'stats'      => $stats,
        'total'      => $total,
        'pagination' => pagination($total, $per, $page, author_url($author['slug'])),
    ]);
}

function not_found(): void
{
    http_response_code(404);
    view('404', [
        'meta' => ['title' => 'Page not found | ' . site('name'), 'robots' => 'noindex'],
        'popular' => rows(POST_SELECT . ' WHERE ' . published_where() . " AND p.type <> 'page' ORDER BY p.views DESC LIMIT 4"),
    ]);
}

/* ================= Feeds ================= */

function sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $items = rows("SELECT slug, type, updated_at FROM posts WHERE " . published_where('posts') . " ORDER BY published_at DESC");
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $out = fn($loc, $mod = null, $pri = '0.6') => print('  <url><loc>' . e($loc) . '</loc>' . ($mod ? '<lastmod>' . date('Y-m-d', strtotime($mod)) . '</lastmod>' : '') . '<priority>' . $pri . "</priority></url>\n");
    $out(abs_url(), null, '1.0');
    $out(abs_url('reviews/'), null, '0.8');
    $out(abs_url('blog/'), null, '0.8');
    $out(abs_url('categories/'), null, '0.6');
    foreach (all_categories() as $c) {
        $out(abs_url(category_url($c)), null, '0.7');
    }
    foreach (rows("SELECT u.slug FROM users u WHERE u.slug IS NOT NULL AND EXISTS (SELECT 1 FROM posts p WHERE p.author_id = u.id AND p.status = 'published')") as $au) {
        $out(abs_url(author_url($au['slug'])), null, '0.5');
    }
    foreach ($items as $i) {
        $out(abs_url($i['slug'] . '/'), $i['updated_at'], $i['type'] === 'page' ? '0.3' : '0.8');
    }
    echo '</urlset>';
}

function rss_feed(): void
{
    header('Content-Type: application/rss+xml; charset=utf-8');
    $posts = rows(POST_SELECT . ' WHERE ' . published_where() . " AND p.type <> 'page' ORDER BY p.published_at DESC LIMIT 20");
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<rss version="2.0"><channel>';
    echo '<title>' . e(site('name')) . '</title><link>' . e(abs_url()) . '</link><description>' . e(site('description')) . '</description>';
    foreach ($posts as $p) {
        echo '<item><title>' . e($p['title']) . '</title><link>' . e(abs_url(post_url($p))) . '</link>'
            . '<guid>' . e(abs_url(post_url($p))) . '</guid><pubDate>' . date(DATE_RSS, strtotime($p['published_at'])) . '</pubDate>'
            . '<description>' . e($p['excerpt'] ?: excerpt((string)$p['content'], 300)) . '</description></item>';
    }
    echo '</channel></rss>';
}

/* ================= Structured data ================= */

function breadcrumb_schema(array $crumbs): array
{
    $items = [];
    foreach ($crumbs as $i => [$name, $link]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $link];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

function post_schema(array $post, string $canonical, ?string $image, ?array $userRating): array
{
    $author = ['@type' => 'Person', 'name' => $post['author_name'] ?: site('name') . ' Team'];
    if (!empty($post['author_slug'])) $author['url'] = abs_url(author_url($post['author_slug']));
    if (!empty($post['author_job'])) $author['jobTitle'] = $post['author_job'];
    $publisher = ['@type' => 'Organization', 'name' => site('name'), 'url' => abs_url(), 'logo' => ['@type' => 'ImageObject', 'url' => abs_url('assets/img/logo.png')]];

    if ($post['type'] === 'review' && $post['rating'] !== null) {
        $product = [
            '@context' => 'https://schema.org',
            '@type'    => 'Product',
            'name'     => $post['product_name'] ?: $post['title'],
            'description' => $post['excerpt'] ?: excerpt((string)$post['content']),
            'review'   => [
                '@type'        => 'Review',
                'name'         => $post['title'],
                'author'       => $author,
                'publisher'    => $publisher,
                'datePublished'=> date('c', strtotime($post['published_at'])),
                'reviewRating' => ['@type' => 'Rating', 'ratingValue' => (float)$post['rating'], 'bestRating' => 5, 'worstRating' => 1],
                'positiveNotes'=> ['@type' => 'ItemList', 'itemListElement' => array_map(fn($t, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $t], lines($post['pros']), array_keys(lines($post['pros'])))],
                'negativeNotes'=> ['@type' => 'ItemList', 'itemListElement' => array_map(fn($t, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $t], lines($post['cons']), array_keys(lines($post['cons'])))],
            ],
        ];
        if ($image) $product['image'] = $image;
        if ($userRating && (int)$userRating['cnt'] > 0) {
            $product['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => round((float)$userRating['avg'], 1), 'reviewCount' => (int)$userRating['cnt'], 'bestRating' => 5, 'worstRating' => 1];
        }
        return $product;
    }

    $article = [
        '@context'      => 'https://schema.org',
        '@type'         => 'Article',
        'headline'      => $post['title'],
        'description'   => $post['excerpt'] ?: excerpt((string)$post['content']),
        'author'        => $author,
        'publisher'     => $publisher,
        'datePublished' => date('c', strtotime($post['published_at'])),
        'dateModified'  => date('c', strtotime($post['updated_at'])),
        'mainEntityOfPage' => $canonical,
    ];
    if ($image) $article['image'] = $image;
    return $article;
}
