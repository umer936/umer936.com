<?php
// Returns the rendered markdown fragment (used by the modal on /blog/).
// Expects $contentType ('posts' | 'medias') to be set by the including index.php.
require_once __DIR__ . '/../content/ContentRepository.php';
$entry = ContentRepository::find($contentType ?? '', (string) ($_GET['slug'] ?? ''));
$html = $entry ? ContentRepository::renderHtml($entry) : null;
if ($html === null) {
    http_response_code(404);
    exit('Post not found');
}
echo $html;
