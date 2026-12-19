<?php use function Helpers\Getters\readJSON;
use function Helpers\htmlspecialchars12;

$host = 'https://antrequest.nl/';
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
header('content-type: application/rss+xml');
header('content-disposition: inline');
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<rss version="2.0" xmlns:antboiy="https://antrequest.nl/gallery/"><channel>';
echo "<title>Favicond's Character Gallery Change Feed</title><language>en-us</language>\n";
echo "<docs>https://www.rssboard.org/rss-specification</docs><generator>Favicond-RSS/0.1.0</generator>";
echo "<description>Favicond's Character Gallery Change Feed</description><link>$host</link>\n";
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');
if ($json) {
    $dtformat = 'D, d M Y H:i:00 \\G\\M\\T';
    foreach ($json['chars'] as $item) {
        $name = htmlspecialchars12($item['name']);
        $gmdate = gmdate($dtformat, $item['creationdtime-s']);
        /** @noinspection HtmlExtraClosingTag */
        echo "\n<item antboiy:type='gallery-char'><title>&quot;$name&quot; New Character Released</title>";
        echo "<link>{$host}gallery/universe/{$item['charurl']}</link>";
        echo ($item['creationdtime-s'] ? "<pubDate>$gmdate</pubDate>" : '') . "</item>";
    }
    echo "\n";
    foreach ($json['toons'] as $item) {
        $name = htmlspecialchars12($item['name']);
        if (array_key_exists('ctime-s', $item)) {
            $gmdate = gmdate($dtformat, $item['ctime-s']);
        } else $gmdate = 'Error';
        /** @noinspection HtmlExtraClosingTag */
        echo "\n<item antboiy:type='comics'><title>&quot;$name&quot; New Chapter Released</title>";
        echo "<link>{$host}gallery/comics/_{$item['id']}</link>";
        echo ($item['ctime-s'] ? "<pubDate>$gmdate</pubDate>" : '') . "</item>";
    }
}
echo "\n\n</channel></rss>";
