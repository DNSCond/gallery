<?= "<!DOCTYPE html><HTML lang=en><META charset=UTF-8><title>RSS.html (ANTRequest.nl)</title><base href=/>";
echo "<STYLE>body{font-family:sans-serif}time,code{font-family:monospace,monospace}</STYLE>\n";
echo "\n\x3cscript src=/require/header3/domContentLoadedPromise.js>\x3c/script>\n";
echo "<LINK rel=canonical href=https://antrequest.nl/gallery/rss.html.php>\n";
echo "<meta name=viewport content='width=device-width,initial-scale=1'>\n";
echo "<LINK rel=alternate href=https://antrequest.nl/gallery/rss.php>\n";
echo "<META name=generator content=Favicond-RSShtml/0.2.0>\n";

/** @noinspection HtmlUnknownTarget */
echo "<link rel=alternate type=application/rss+xml title='ANTRequest RSS Feed' href=/gallery/rss.php>";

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
            <dt><code>Href</code>
            <DD>The Clickable URL
            <dt><code>published</code>
            <DD>When the item is published.
            <dt><code>type</code>
            <DD>either of the following.
                <DL>
                    <DT>"<code>Comic</code>"
                    <DD>a new comic episode release.
                    <DT>"<code>Character</code>"
                    <DD>a new character release.
                    <DT>"<code>Site Update</code>"
                    <DD>a new Site Update.
                </DL>
            <dt><code>by</code>
            <DD>who made the item
            <dt><code>change</code>
            <DD>what the change is of the item.
        </dl>
    </DETAiLS>
    <SCRIPT type=module>
        await domContentLoadedPromise;
        document.querySelectorAll('time').forEach(each => {
            each.textContent = new Date(each?.dateTime).toString().slice(4, 21);
        });
    </SCRIPT><?= "<!-- (new Date).toISOString() -->\n";
ob_end_flush();
require_once __DIR__ . '/require.php';
if (file_exists('siteupdates.txt')) {
    $siteupdates = 'siteupdates.txt'
                |> file_get_contents(...)
                |> parseSimpleChangelogTextFormat(...)
                |> (fn($x) => array_map(fn($item) => array(
                        'ctime-s' => $item['datetime'],
                        'bodyHTML' => $item['body'],
                        'name' => "Site Update",
                        'by' => $item['user'],
                ), $x));
} else $siteupdates = array();
if ($json) {
    $items = array_merge($json['data'], $siteupdates);
    usort($items, fn($le, $ri) => $ri['ctime-s'] - $le['ctime-s']);
    echo '<TABLE><tHEAD><TR><TH SCOPE=col><code>Href</code><TH SCOPE=col><code>published</code><TH SCOPE' .
            '=col><code>by</code><TH SCOPE=col><code>type</code><TH SCOPE=col><code>Change</code><tBODY>';
    foreach ($items as $item) {
        echo "\n<TR>";
        $notes = 'No Notes';
        $name = htmlspecialchars12($item['name']);
        $timeAt = $item['ctime-s'] ? mktimeTag($item['ctime-s']) : 'Unknown';
        if (array_key_exists('charurl', $item)) {
            echo "<td><a href=/gallery/universe/{$item['charurl']}>$name</a>";
            $type = 'Character';
        } elseif (array_key_exists('titleurl', $item)) {
            echo "<td><a href=/gallery/comics/_{$item['titleurl']}>$name</a>";
            $type = 'Comic';
        } elseif (array_key_exists('bodyHTML', $item)) {
            echo "<td>" . ($type = 'Site Update');
        } else echo "<td>" . ($type = 'Error');
        $author = match ($item['by']) {
            "antboiy" => '<a referrerpolicy=no-referrer Href=https://www.reddit.com/u/antboiy>u/antboiy</a>',
            "dnscond" => '<a referrerpolicy=no-referrer Href=https://github.com/DNSCond/>DNSCond</a>',
            default => 'ANTRequest',
        };
        echo "<tD>$timeAt<TD>$author<Td><code>$type</code>";
        if (array_key_exists('bodyHTML', $item)) {
            echo "<td><DIV>{$item['bodyHTML']}</DIV>";
        } else echo "<TD>$notes";
    }
    echo "\n</table>";
}

function mktimeTag(int $unixSeconds): string
{
    $whatwg = 'Y-m-d\\TH:i:s\\Z';
    $displayfromat = 'M d Y H:i \\U\\T\\C';
    $htmltime = gmdate($whatwg, $unixSeconds);
    $displaytime = gmdate($displayfromat, $unixSeconds);
    return "<Time DateTime=$htmltime>$displaytime</Time>";
}
