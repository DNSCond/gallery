<?= '<!DOCTYPE html><HTML lang=en><META charset=UTF-8><title>RSS.html</title>';
echo '<STYLE>body{font-family:monospace,monospace}li{margin:0.5em}</STYLE>';
echo '<LINK rel=canonical href=https://antrequest.nl/gallery/rss.html.php>';
echo '<LINK rel=alternate href=https://antrequest.nl/gallery/rss.php>';

use function Helpers\Getters\readJSON;
use function Helpers\htmlspecialchars12;

$host = 'https://antrequest.nl/';
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');

echo "\n<h1>RSS.html</h1>";
if ($json) {
    echo '<noSCRIPT>entries will appear in a semirandom order without javascript</noSCRIPT>';
    echo 'last updated at ' . mktimeTag($json['gentime']);
    echo '<TABLE><tHEAD><TR><TH SCOPE=row>Href<TH SCOPE=row>published At<TH SCOPE=row>type<tBODY>';
    foreach ($json['chars'] as $item) {
        $name = htmlspecialchars12($item['name']);
        echo "\n<TR><td><a href={$host}gallery/universe/{$item['charurl']}>&quot;$name&quot; New Character Released</a>";
        echo '<TD>' . ($item['creationdtime-s'] ? mktimeTag($item['creationdtime-s']) : 'Unknown');
        echo '<TD>Character';
    }
    echo "\n";
    foreach ($json['toons'] as $item) {
        $name = htmlspecialchars12($item['name']);
        echo "\n<TR><td><a href={$host}gallery/comics/_{$item['id']}>&quot;$name&quot; New Chapter Released</a>";
        echo '<TD>' . ($item['ctime-s'] ? mktimeTag($item['ctime-s']) : 'Unknown');
        echo '<TD>Comic';
    }
    /** @noinspection HtmlUnknownTarget */
    echo "\n\n</table><SCRIPT src=/gallery/statics/rtime.js></SCRIPT>";
}
function mktimeTag(int $unixSeconds): string
{
    $whatwg = 'Y-m-d\\TH:i:s\\Z';
    $displayfromat = 'D M, d M Y H:i:00 \\U\\T\\C';
    $htmltime = gmdate($whatwg, $unixSeconds);
    $displaytime = gmdate($displayfromat, $unixSeconds);
    return "<time datetime=$htmltime is=r-time>$displaytime</time>";
}
