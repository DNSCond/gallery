<?php use function Helpers\Getters\readJSON;
use function Helpers\htmlspecialchars12;

$host = 'https://antrequest.nl/';
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
header('cache-control: public, max-age=' . ($maxage = 86400));
header('content-type: application/rss+xml');
//header('content-type: application/xml');
header('content-disposition: inline');
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<rss version="2.0"><channel>';
echo "<title>Favicond's Character Gallery Change Feed</title><language>en-us</language>\n";
echo "<docs>https://www.rssboard.org/rss-specification</docs><generator>Favicond-RSS/0.1.1</generator>";
echo "<description>Favicond's Character Gallery Change Feed</description><link>$host</link>\n";
echo'<!-- plain RSS may behave weirdly while im updating CharacterUpdate -->';
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');
if ($json) {
    $genformat = 'D, d M Y H:i:s \\G\\M\\T';
    $gentime = gmdate($genformat, $json['gentime']);
    echo "<lastBuildDate>$gentime</lastBuildDate>";
    echo "<!-- ttl is minutes--><ttl>" . floor($maxage / 60) . "</ttl>\n";
    $dtformat = 'D, d M Y H:i:s \\G\\M\\T';
    usort($json['data'], fn($le, $ri) => $ri['ctime-s'] - $le['ctime-s']);
    foreach ($json['data'] as $item) {
        $name = htmlspecialchars12($item['name']);
        $gmdate = gmdate($dtformat, $item['ctime-s']);
        if (array_key_exists('bodyHTML', $item)) continue;
        if (array_key_exists('charurl', $item)) {
            /** @noinspection HtmlExtraClosingTag */
            echo "\n<item><title>$name</title>";
            echo "<link>{$host}gallery/universe/{$item['charurl']}</link>";
        } elseif (array_key_exists('titleurl', $item)) {
            /** @noinspection HtmlExtraClosingTag */
            echo "\n<item><title>$name</title>";
            echo "<link>{$host}gallery/comics/_{$item['titleurl']}</link>";
        } else continue;
        echo ($item['ctime-s'] ? "<pubDate>$gmdate</pubDate>" : '') . "</item>";
    }
}
echo "\n\n</channel></rss>";
