<?php
require_once __DIR__ . '/content/ContentRepository.php';

header('Content-Type: application/xml; charset=UTF-8');

$urls = [['/', null], ['/blog/', null], ['/resume/', null]];
foreach (['posts', 'medias'] as $type) {
    foreach (ContentRepository::entries($type) as $entry) {
        $urls[] = [ContentRepository::path($entry), date('Y-m-d', strtotime($entry['date']))];
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as [$path, $lastmod]) { ?>
    <url>
        <loc><?= htmlspecialchars(ContentRepository::SITE_URL . $path, ENT_XML1) ?></loc>
        <?php if ($lastmod) { ?><lastmod><?= $lastmod ?></lastmod><?php } ?>
    </url>
<?php } ?>
</urlset>
