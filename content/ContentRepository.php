<?php

/**
 * Single access point for blog content and the project catalog.
 *
 * Posts and media entries are markdown files in blog/posts and blog/medias with a
 * small frontmatter block (title, date, img, imgClasses, categories, summary).
 * Files without frontmatter are treated as drafts and are not listed.
 * Entries are addressed by slug (the filename without extension), never by a
 * client-supplied filesystem path.
 */
final class ContentRepository
{
    private const TYPES = ['posts', 'medias'];
    private const SLUG_PATTERN = '/^[A-Za-z0-9_-]+$/';
    public const SITE_URL = 'https://umer936.com';
    public const DEFAULT_OG_IMAGE = '/images/og-image.png';

    public static function projects(): array
    {
        static $projects = null;

        return $projects ??= (require __DIR__ . '/content_catalog.php')['projects'];
    }

    public static function isValidType(string $type): bool
    {
        return in_array($type, self::TYPES, true);
    }

    /**
     * Splits "---\nkey: value\n---\nbody" into [meta, body]. Meta is null without frontmatter.
     *
     * @return array{0: ?array<string,string>, 1: string}
     */
    private static function parse(string $source): array
    {
        $source = ltrim($source, "\xEF\xBB\xBF");
        if (!preg_match('/\A---\r?\n(.*?)\r?\n---\r?\n?(.*)\z/s', $source, $m)) {
            return [null, $source];
        }

        $meta = [];
        foreach (preg_split('/\r?\n/', $m[1]) as $line) {
            if (preg_match('/^([A-Za-z]+):\s*(.*)$/', $line, $kv)) {
                $meta[$kv[1]] = trim($kv[2]);
            }
        }

        return [$meta, $m[2]];
    }

    private static function directory(string $type): string
    {
        return dirname(__DIR__) . '/blog/' . $type;
    }

    /** @return array<string, array> entries keyed by slug, in no particular order */
    private static function load(string $type): array
    {
        static $cache = [];
        if (isset($cache[$type])) {
            return $cache[$type];
        }

        $entries = [];
        foreach (glob(self::directory($type) . '/*.md') ?: [] as $file) {
            $slug = pathinfo($file, PATHINFO_FILENAME);
            [$meta] = self::parse(file_get_contents($file));
            if ($meta === null || !preg_match(self::SLUG_PATTERN, $slug)) {
                continue;
            }

            $entries[$slug] = [
                'title' => $meta['title'] ?? $slug,
                'date' => $meta['date'] ?? '01/01/1970',
                'img' => $meta['img'] ?? '',
                'imgClasses' => $meta['imgClasses'] ?? '',
                'categories' => array_values(array_filter(array_map('trim', explode(',', $meta['categories'] ?? '')))),
                'smallText' => $meta['summary'] ?? '',
                'url' => basename($file),
                'slug' => $slug,
                'type' => $type,
            ];
        }

        return $cache[$type] = $entries;
    }

    /** Newest first, keyed by title. */
    public static function sortedEntries(string $type): array
    {
        $entries = array_values(self::entries($type));
        usort($entries, static fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));

        return array_column($entries, null, 'title');
    }

    /** @return array<string, array> keyed by slug */
    public static function entries(string $type): array
    {
        return self::isValidType($type) ? self::load($type) : [];
    }

    public static function find(string $type, string $slug): ?array
    {
        return self::entries($type)[$slug] ?? null;
    }

    public static function path(array $entry): string
    {
        return '/blog/' . $entry['type'] . '/' . rawurlencode($entry['slug']);
    }

    public static function renderHtml(array $entry): ?string
    {
        $file = self::directory($entry['type']) . '/' . $entry['url'];
        if (!is_readable($file)) {
            return null;
        }

        require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

        [, $markdown] = self::parse(file_get_contents($file));
        $html = (new Parsedown())->text($markdown);

        // Relative "./x" assets resolve against the entry's directory, not the page URL.
        $html = preg_replace('/(<img\b[^>]*\bsrc=")\.\//i', '$1/blog/' . $entry['type'] . '/', $html);
        // Responsive + lazy-loaded images.
        $html = preg_replace('/<img\b(?![^>]*\bloading=)/i', '<img loading="lazy" decoding="async" class="img-fluid"', $html);

        return $html;
    }

    /** Absolute URL for any site-relative or catalog-relative image reference. */
    public static function absoluteUrl(string $src): string
    {
        if (preg_match('#^https?://#i', $src)) {
            return $src;
        }
        // Frontmatter images like "./medias/images/x.jpg" are relative to /blog/.
        if (strncmp($src, './', 2) === 0) {
            $src = '/blog/' . substr($src, 2);
        }

        return self::SITE_URL . '/' . ltrim($src, '/');
    }

    /** Social-preview image: raster image if available, else the site default. */
    public static function socialImage(array $entry): string
    {
        $img = $entry['img'] ?? '';
        $ext = strtolower(pathinfo(parse_url($img, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));

        if ($img !== '' && in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return self::absoluteUrl($img);
        }

        return self::SITE_URL . self::DEFAULT_OG_IMAGE;
    }
}
