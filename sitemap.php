<?php use function Helpers\Getters\readJSON;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
header('content-type: application/xml');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns:antboiy="https://antrequest.nl/gallery/">';
$host = 'https://antrequest.nl/';
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');
echo "<!-- for more information visit our rss feed -->";
echo "\n<url><loc>$host</loc></url><url><loc>{$host}dollmaker3/</loc></url>";
if ($json) {
    $dtformat = 'D M, Y-m-d\\TH:i (\\U\\T\\C)';
    foreach ($json['chars'] as $item) echo "\n<url><loc>{$host}gallery/universe/{$item['charurl']}</loc></url>";
    echo "\n";
    foreach ($json['toons'] as $item) echo "\n<url><loc>{$host}gallery/comics/_{$item['id']}</loc></url>";
}
echo "\n\n</urlset>";
