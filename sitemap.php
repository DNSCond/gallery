<?php use function Helpers\Getters\readJSON;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
header('content-type: application/xml');
/** @noinspection HttpUrlsUsage */
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns:antboiy="https://antrequest.nl/gallery/"' .
    ' xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
$host = 'https://antrequest.nl/';
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');
echo "<!-- for more information visit our rss feed -->";
echo "\n<url><loc>$host</loc></url><url><loc>{$host}dollmaker3/</loc></url>";
if ($json) {
    foreach ($json['data'] as $item) {
        if (array_key_exists('charurl', $item)) {
            echo "\n<url><loc>{$host}gallery/universe/{$item['charurl']}</loc></url>";
        } elseif (array_key_exists('titleurl', $item)) {
            echo "\n<url><loc>{$host}gallery/comics/_{$item['titleurl']}</loc></url>";
        }
    }
}
echo "\n\n</urlset>";
