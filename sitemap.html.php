<?= '<!DOCTYPE html><HTML lang=en><META charset=UTF-8><LINK rel=alternate href=https://antrequest.nl/sitemap.xml>';
echo '<STYLE>body{font-family:monospace,monospace}li{margin:0.5em}</STYLE><title>Sitemap.html</title>';
echo '<LINK rel=canonical href=https://antrequest.nl/sitemap.html><h1>Sitemap.html</h1><uL>';

use function Helpers\Getters\readJSON;

$host = "https://antrequest.nl";
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
$json = readJSON(__DIR__ . '/imgdata/.sitemap.json');
echo "\n\n<Li><A href=$host>$host/</A><Li>" . mkLink("/dollmaker3/");
if ($json) {
    foreach ($json['data'] as $item) {
        if (array_key_exists('charurl', $item)) {
            echo "\n<Li>" . mkLink("/gallery/universe/{$item['charurl']}");
        } elseif (array_key_exists('titleurl', $item)) {
            echo "\n<Li>" . mkLink("/gallery/comics/_{$item['titleurl']}");
        }
    }
}
echo "\n\n</uL>";
function mkLink(string $href): string
{
    global $host;
    $xref = str_replace('/', '<wBR>/', $href);
    return "<A href=$href>$host$xref</A>";
}
