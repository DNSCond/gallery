<?php use function Helpers\Getters\isPresent;
use function Helpers\htmlspecialchars12;
use function Helpers\Getters\readJSON;
use function ANTHeader\create_head3;

$charId = null;
$uniSlugName = null;
if (array_key_exists('uni', $_GET)) {
    if (preg_match('/^([a-zA-Z0-9\\-]+)$/iD', "{$_GET['uni']}")) {
        $uniSlugName = "{$_GET['uni']}";
    }
} else $uniSlugName = 'main';
if (array_key_exists('char', $_GET)) {
    if (preg_match('/^([a-zA-Z0-9\\-]+)$/iD', "{$_GET['char']}")) {
        $charId = "{$_GET['char']}";
    }
}
require_once __DIR__ . '/require.php';
require_once __DIR__ . '/imageTag.php';
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/header3/head3.php";
$aiAlways = array_key_exists('withai', $_GET) && "{$_GET['withai']}";
$data = ($unidata = readJSON(__DIR__ . '/imgdata/.assets.json'))['chardata'];
if (!isPresent($data, [$uniSlugName, $charId, 'main.json'])) {
    if (array_key_exists($charId, $unidata['rev_map'])) {
        http_response_code(307);
        header("Location: /gallery/universe/{$unidata['rev_map'][$charId]}/$charId");
        exit;
    }
    http_response_code(404);
    require_once "{$_SERVER['DOCUMENT_ROOT']}/require/404document.php";
    exit;
}

function matchUniverses(string $universe): string
{
    global $unidata;
    $Favi_verse = $unidata;
    if (array_key_exists($universe, $Favi_verse["unidata"])) {
        return $Favi_verse["unidata"][$universe]["humanName"];
    } else return $universe;
}

$chardata = $data[$uniSlugName][$charId];
$datachar = $chardata['main.json'];
$uniName = matchUniverses($uniname = $datachar['UniverseId']);
$name = htmlspecialchars12($nameUnescaped = $datachar['name'] ?? $charId);
header('cache-control: public, max-age=600, stale-while-revalidate=86400, stale-if-error=432000');

$si = $aiAlways ? "-ai" : '';
$desc = "$name\x20is a character of the $uniName Universe on ANTRequest.nl.";
$unicanonical = "/gallery/universe$si/$uniSlugName/";

$backColor = null;
$borderColor = null;
$characterData = $datachar;
if (array_key_exists('primaryColor', $characterData) || array_key_exists('secondaryColor', $characterData)) {
    if (!array_key_exists('secondaryColor', $characterData)) $characterData['secondaryColor'] = '#0073a6';
    if (!array_key_exists('primaryColor', $characterData)) $characterData['primaryColor'] = '#00a8f3';
    $primaryColor = $characterData['primaryColor'];
    $secondaryColor = $characterData['secondaryColor'];
    if (preg_match('/^#?([a-f0-9]{6});#?([a-f0-9]{6});$/iD',
            "$primaryColor;$secondaryColor;", $matches)) {
        $borderColor = "#$matches[1]";
        $backColor = "#$matches[2]";
    }
}

$main = false;
$aiMode = $aiAlways ? "\x20(Ai)" : '';
if ($aiAlways) {
    $main = imageTag($nameUnescaped, $chardata['main-ai'], ['webp', 'png',
            'jpg', 'jpeg'], 'Main Ai Appearance', ['introImage border'], null);
    if ($main === false) {
        http_response_code(307);
        header("Location:/gallery/universe/$uniSlugName/$charId");
        exit;
    }
}
$nightLightOverride = array_key_exists('night', $_GET) && "{$_GET['night']}";
create_head3($title = "{$datachar['name']}$aiMode (ANT's Character Gallery)", [
        'base' => '/gallery/', 'nightLightOverride' => $nightLightOverride, 'bread' => [
                array('text' => 'Favicond\'s Character Gallery', 'href' => 'https://ANTRequest.nl'),
                array('text' => matchUniverses($uniSlugName), 'href' => $unicanonical),
                array('text' => $datachar['name'], 'href' => "$unicanonical$charId"),
        ], 'borderColor' => $borderColor, 'backColor' => $backColor, 'class' => ['larger'],
        'stylelinks' => ['statics/cssx.css', 'statics/ddDL-table.css',
                'statics/characterPage.css', 'statics/ShadowBoxedHover.css'],
        'canonical' => "$unicanonical$charId",
]) ?>
<main>
    <div class=divs>
        <h1><?= "&quot;$name&quot;$aiMode";
            if ($main === false) $main = imageTag($nameUnescaped,
                    $chardata['main-see'], ['avif', 'webp'],
                    'Main Appearance', ['introImage border'],
                    highPriority: true) ?></h1>
        <div><?= "$main<!-- Main Appearance -->";
            require_once 'dataDescriptionList.php';
            $matchUniverses = matchUniverses($uniname);
            $datachar['charId'] = "$uniSlugName/$charId";
            $datachar['UniverseId'] = new HTMLSafeEscaped("<data value=$uniname>$matchUniverses</data>");
            $registerDate =
            $LastModified =
            $creationDate = INF;
            if (array_key_exists('creationDate', $datachar)) {
                $creationDate = strtotime("{$datachar['creationDate']}");
                $datachar['creationDate'] = toHTMLDatetime($creationDate);
                /*if (array_key_exists('LastModified', $datachar)) {
                    $LastModified = strtotime("{$datachar['LastModified']}");
                    $datachar['LastModified'] = toHTMLDatetime($LastModified);
                } else {
                    $LastModified = $creationDate;
                    $datachar['LastModified'] = $datachar['creationDate'];
                }*/
                unset($datachar['LastModified']);
                if (array_key_exists('registerDate', $datachar)) {
                    $registerDate = strtotime("{$datachar['registerDate']}");
                    $datachar['registerDate'] = toHTMLDatetime($registerDate);
                } else {
                    $registerDate = $creationDate;
                    $datachar['registerDate'] = $datachar['creationDate'];
                }
            }
            function toHTMLDatetime(int $time): HTMLSafeEscaped
            {
                if ($time === 0) return new HTMLSafeEscaped("<span>Unknown</span>");
                $date = date('D Y-M-d', $time);
                $datetime = gmdate('Y-m-d\\TH:i:s\\Z', $time);
                return new HTMLSafeEscaped("<time datetime='"
                        . "$datetime' is=relative-time>$date</time>");
            } ?></div>
    </div>
    <script type=module src=statics/png-conv.js></script>
    <div class=divs>
        <div class=border-set2><?= dataDescriptionList($datachar, array(), [
                    'registerDate' => '/#what-is-registerDate',
                    'creationDate' => '/#what-is-creationDate',
                    'LastModified' => '/#what-is-LastModified',
                    'FavicondId' => '/#what-is-FavicondId',
                    'UniverseId' => '/#what-is-UniverseId',
            ]);
            $item = $chardata;
            require_once 'jsonHTML.php';
            if (!is_null($chardata['htdesc'])) {
                $htdesc = readJSON(__DIR__ . "/imgdata/{$chardata['htdesc']}");
                if (is_array($htdesc)) {
                    if (array_key_exists('class', $htdesc[1])) {
                        $htdesc[1]['class'] = "{$htdesc[1]['class']} character-profile";
                    } else $htdesc[1]['class'] = "character-profile";
                    $characterInfo = mkHTMLFromJSON($htdesc);
                } else $characterInfo = '';
            } else $characterInfo = '';

            function galleryListing(array $hashes, string $alt, bool $ai): string
            {
                $aiAlways = $ai;
                global $nameUnescaped;
                $classArray = ['store-img', 'store-big'];
                $pngButton = "<div class='altText line-height-1'><button class=png>create png</button></div>";
                $formats = $aiAlways ? ['webp', 'png', 'jpg', 'jpeg'] : ['avif', 'webp'];
                $img = imageTag($nameUnescaped, $hashes, $formats,
                        $alt, $classArray, $aiAlways ? null : 'webp');
                if ($img) return "<div class=store-div>$img<div class=altText>$alt</div>$pngButton</div>";
                return '';
            }


            ?></div>
    </div>
    <div><?= $characterInfo ? "<DIV class=divs>\n$characterInfo\n\x20\x20\x20\x20</DIV>" : '';
        if (is_array($chardata['changelog'])) {
            echo '<DIV class=divs><h2>Changelog</h2>';
            echo '<TABLE><tHEAD><TR><TH SCOPE=col>when<TH SCOPE=col>by<TH SCOPE=col>what<tBODY>';
            usort($chardata['changelog'], fn($le, $ri) => $ri['datetime'] - $le['datetime']);
            foreach ($chardata['changelog'] as $changeLogEntry) {
                $time = $changeLogEntry['datetime'];
                $dt = gmdate('Y-m-d\\TH:i:s', $time);
                $htmlTime = gmdate('Y-M-d H:i', $time);
                $author = match ($changeLogEntry['user']) {
                    "antboiy" => '<a referrerpolicy=no-referrer Href=https://www.reddit.com/u/antboiy>u/antboiy</a>',
                    "dnscond" => '<a referrerpolicy=no-referrer Href=https://github.com/DNSCond/>DNSCond</a>',
                    default => 'ANTRequest',
                };
                echo "<TR><Td><Time DateTime={$dt}Z>$htmlTime\x20UTC</TiME><TD>$author<tD>" .
                        '<DiV>' . htmlspecialchars12($changeLogEntry['body']) . '</DiV>';
            }
            echo '</table></DIV>';
        } ?></div>
    <div class=divs><?= "<h2 id=gallery>Gallery</h2><div class='margin-right border'>";
        echo galleryListing($item["main-see"], 'Main Appearance', false);
        echo galleryListing($item['main-ai'], 'Main Ai Appearance', true);
        foreach ($item['asset2'] as $asset) echo galleryListing($asset, 'An Appearance', false);
        foreach ($item['assetAi'] as $asset) echo galleryListing($asset, 'An Ai Appearance', true);
        echo '</div>' ?></div>
</main>
