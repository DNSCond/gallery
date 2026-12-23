<?= "<!DOCTYPE html><HTML lang=en><META charset=UTF-8><title>RSS.html (ANTRequest.nl)</title>";
echo "\n\x3cscript src=/require/header3/domContentLoadedPromise.js>\x3c/script>\n";
echo "<LINK rel=canonical href=https://antrequest.nl/gallery/rss.html.php>\n";
echo "<base href=/><STYLE>body{font-family:monospace,monospace}</STYLE>\n";
echo "<meta name=viewport content='width=device-width,initial-scale=1'>\n";
echo "<LINK rel=alternate href=https://antrequest.nl/gallery/rss.php>\n";
echo "<META name=generator content=Favicond-RSShtml/0.1.0>\n";

use function Helpers\Getters\readJSON;
use function Helpers\htmlspecialchars12;
use function Helpers\normalize_newlines;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');

echo "<h1><A href=/>RSS.html</a></h1>";
ob_start(fn(string $string): string => normalize_newlines($string));
if ($json) echo 'last updated at ' . mktimeTag($json['gentime']) . "\n" ?>
    <a href='<?= "/gallery/rss.php" ?>'>Actual RSS</a>
    <DETAiLS>
        <SUMmary>How to Read This</SUMmary>
        <dl>
            <dt>Href
            <DD>The Clickable URL
            <dt>published At
            <DD>When the item is published.
            <dt>type
            <DD>either "Comic" for a new episode release or "Character" for a new character release.
        </dl>
    </DETAiLS>
    <SCRIPT type=module>
        await domContentLoadedPromise;
        document.querySelectorAll('time').forEach(each => {
            each.textContent = new Date(each?.dateTime).toString().slice(4, 21);
        });
    </SCRIPT><?= "\n";
ob_end_flush();
if ($json) {
    echo '<TABLE><tHEAD><TR><TH SCOPE=col>Href<TH SCOPE=col>published At<TH SCOPE=col>by<TH SCOPE=col>type<tBODY>';
    foreach ($json['data'] as $item) {
        echo "\n<TR>";
        $name = htmlspecialchars12($item['name']);
        $timeAt = $item['ctime-s'] ? mktimeTag($item['ctime-s']) : 'Unknown';
        if (array_key_exists('charurl', $item)) {
            echo "<td><a href=/gallery/universe/{$item['charurl']}>$name</a>";
            $type = 'Character';
        } elseif (array_key_exists('titleurl', $item)) {
            echo "<td><a href=/gallery/comics/_{$item['titleurl']}>$name</a>";
            $type = 'Comic';
        } else $type = 'Error';
        $author = match ($item['by']) {
            "antboiy" => '<a referrerpolicy=no-referrer Href=https://www.reddit.com/user/antboiy>u/antboiy</a>',
            "dnscond" => '<a referrerpolicy=no-referrer Href=https://github.com/DNSCond/>DNSCond</a>',
            default => 'ANTRequest',
        };
        echo "<tD>$timeAt<TD>$author<Td>$type";
    }
    echo "\n</table>";
}
// <SCRIPT src=/gallery/statics/rtime.js></SCRIPT>
function mktimeTag(int $unixSeconds): string
{
    $whatwg = 'Y-m-d\\TH:i:s\\Z';
    $displayfromat = 'M d Y H:i \\U\\T\\C';
    //$displayfromat = 'Y M d H:i \\U\\T\\C';
    //$displayfromat = 'M d Y H:i \\U\\T\\C';
    //$displayfromat = 'd-M-Y H:i:s \\U\\T\\C';
    $htmltime = gmdate($whatwg, $unixSeconds);
    $displaytime = gmdate($displayfromat, $unixSeconds);
    return "<Time DateTime=$htmltime>$displaytime</Time>";
}
