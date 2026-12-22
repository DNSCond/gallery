<?= "<!DOCTYPE html><HTML lang=en><META charset=UTF-8><title>RSS.html (ANTRequest.nl)</title>\n";
echo "\x3cscript src=/require/header3/domContentLoadedPromise.js>\x3c/script>" . chr(10);
echo '<LINK rel=canonical href=https://antrequest.nl/gallery/rss.html.php>' . chr(10);
echo '<base href=/><STYLE>body{font-family:monospace,monospace}</STYLE>' . chr(10);
echo '<meta name=viewport content="width=device-width,initial-scale=1">' . chr(10);
echo '<LINK rel=alternate href=https://antrequest.nl/gallery/rss.php>' . chr(10);
echo "<META name=generator content=Favicond-RSShtml/0.1.0>" . chr(10);

use function Helpers\Getters\readJSON;
use function Helpers\htmlspecialchars12;
use function Helpers\normalize_newlines;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');

echo "<h1><A href=/>RSS.html</a></h1>";
ob_start(fn(string $string): string => normalize_newlines($string));
if ($json) echo 'last updated at ' . mktimeTag($json['gentime']) . chr(10) ?>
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
<SCRIPT>
    domContentLoadedPromise.then(() => {
        document.querySelectorAll('time').forEach(each => {
            each.textContent = new Date(each?.dateTime).toString().slice(4, 21);
        });
    });
</SCRIPT><?= "\n";
ob_end_flush();
if ($json) {
    echo '<TABLE><tHEAD><TR><TH SCOPE=col>Href<TH SCOPE=col>published At<TH SCOPE=col>type<tBODY>';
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
        echo "<TD>$timeAt<TD>$type";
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
} ?>
<!--suppress JSPrimitiveTypeWrapperUsage -->
<SCRIPT type=text/plain>
    function extractHeaders(document) {
        const links = Array(), metas = new Array;
        for (let each of document.head.children) {
            switch (each.tagName) {
                case "META":
                    if (each.hasAttribute('name'))
                        metas.push({name: each.name, content: each.content});
                    break;
                case "LINK":
                    metas.push({rel: each.rel.split(/\s+/), href: each.href});
                    break;
            }
        }
        return {metas, links};
    }

    console.info(JSON.stringify(extractHeaders(document), null, 2));
</SCRIPT>
