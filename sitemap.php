<?php use function Helpers\Getters\readJSON;
use function Helpers\htmlspecialchars12;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
header('content-type: text/xml');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns:antboiy="https://antrequest.nl/gallery/">';
$host = 'https://antrequest.nl/';
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');
echo "\n<url><loc antboiy:type='host'>$host</loc></url><url><loc antboiy:type='dollmaker3'>{$host}dollmaker3/</loc></url>";
if ($json) {
    $dtformat = 'D M, Y-m-d\\TH:i (\\U\\T\\C)';
    foreach ($json['chars'] as $item) {
        $gmdate = gmdate($dtformat, $item['creationdtime-s']);
        $name = htmlspecialchars12($item['name']);
        $data = "antboiy:name='$name'";
        if ($item['creationdtime-s']) $data .= "\x20antboiy:creationtime='$gmdate'";
        if (array_key_exists('lastmod-s', $item)) {
            $gmdate = gmdate($dtformat, $item['lastmod-s']);
            if ($item['lastmod-s']) $data .= "\x20antboiy:lastmod='$gmdate'";
        }
        echo "\n<url $data><loc antboiy:type='gallery-char'>{$host}gallery/universe/{$item['charurl']}</loc></url>";
    }
    echo "\n";
    foreach ($json['toons'] as $item) {
        $name = htmlspecialchars12($item['name']);
        $data = "antboiy:name='$name'";
        if (array_key_exists('ctime-s', $item)) {
            $gmdate = gmdate($dtformat, $item['ctime-s']);
            $data .= "\x20antboiy:ctime='$gmdate'";
        }
        echo "\n<url $data><loc antboiy:type='comics'>{$host}gallery/comics/_{$item['id']}</loc></url>";
    }
}
echo "\n\n</urlset>";
