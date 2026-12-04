<?php
// Standalone, linkable page for a post/media entry: /blog/posts/<slug>, /blog/medias/<slug>
require_once __DIR__ . '/../content/ContentRepository.php';
require_once __DIR__ . '/../content/ContentCategory.php';
require_once __DIR__ . '/../page_elements/collection_helpers.php';

$entry = ContentRepository::find((string) ($_GET['type'] ?? ''), (string) ($_GET['slug'] ?? ''));
$bodyHtml = $entry ? ContentRepository::renderHtml($entry) : null;

if ($bodyHtml === null) {
    http_response_code(404);
    include __DIR__ . '/../404.php';
    exit;
}

$canonicalPath = ContentRepository::path($entry);
$pageTitle = $entry['title'] . ' | Umer Salman';
$pageDescription = $entry['smallText'];
$pageImage = ContentRepository::socialImage($entry);
$pageUrl = ContentRepository::SITE_URL . $canonicalPath;
$pageType = 'article';
$pagePublished = date('c', strtotime($entry['date']));
$pageJsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $entry['title'],
    'description' => $entry['smallText'],
    'datePublished' => $pagePublished,
    'image' => $pageImage,
    'mainEntityOfPage' => $pageUrl,
    'author' => ['@type' => 'Person', 'name' => 'Umer Salman', 'url' => ContentRepository::SITE_URL],
];

include_once '../header.php';
?>
    <article class="container my-4 blog-entry">
        <a class="btn btn-site py-0 mb-3" href="/blog/">&larr; All posts</a>
        <div class="d-flex flex-wrap align-items-center gap-1 mb-3">
            <small class="text-body-secondary me-auto"><?= htmlspecialchars($entry['date']) ?></small>
            <?php renderCollectionCategoryBadges($entry['categories'] ?? [], ContentCategory::$ALL); ?>
        </div>
        <?= $bodyHtml ?>
    </article>
<?php
include_once '../footer.php';
