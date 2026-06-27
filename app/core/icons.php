<?php
/**
 * 3D Icon engine.
 * --------------------------------------------------------------------
 * We NEVER use flat icons. Every icon is rendered with depth:
 * a clay-style gradient tile, a gloss highlight and a soft drop shadow,
 * mirroring the aesthetic of https://3dicons.co (CC0 license).
 *
 * Two render modes (set ICON_SOURCE in config/config.php):
 *   'svg'  -> inline dimensional SVG (default, zero dependencies)
 *   'pack' -> <img> from ICON_BASE_URL using the official 3dicons.co
 *             PNG pack. Filenames here match the names below, so the
 *             official pack is a drop-in replacement.
 */

/** Gradient palette per icon (light stop, deep stop). Defaults to couture gold. */
function icon_palette(string $name): array
{
    static $map = [
        'heart'       => ['#ff9bb0', '#e23e57'],
        'leaf'        => ['#8fe3a6', '#3fae6b'],
        'lock'        => ['#ffd793', '#dca233'],
        'truck'       => ['#9ad2ff', '#3f7fe0'],
        'shield'      => ['#a6d2ff', '#4f74e0'],
        'mail'        => ['#a6dcff', '#4f8fe0'],
        'check'       => ['#a6e6ad', '#43a86b'],
        'warning'     => ['#ffd793', '#e08a32'],
        'star'        => ['#ffe6a0', '#e0a832'],
        'sparkle'     => ['#ffe6a0', '#e0a832'],
        'gift'        => ['#ffb6cb', '#e2567f'],
        'credit-card' => ['#c2b0ff', '#6f57e0'],
        'wallet'      => ['#c2b0ff', '#6f57e0'],
        'camera'      => ['#b7c0cf', '#5b6577'],
        'send'        => ['#9ad2ff', '#3f7fe0'],
        'refresh'     => ['#a6e6ad', '#43a86b'],
        'eye'         => ['#a6dcff', '#4f8fe0'],
        'trash'       => ['#ffb0a6', '#d9543f'],
        'users'       => ['#c2b0ff', '#6f57e0'],
        'chart'       => ['#a6e6c9', '#37a87f'],
        'bell'        => ['#ffd793', '#dca233'],
        'logout'      => ['#ffb0a6', '#d9543f'],
    ];
    return $map[$name] ?? ['#e7c98f', '#b8965a']; // couture gold
}

/** Emblem markup (white on the tile) for each icon name. */
function icon_emblems(): array
{
    static $e = null;
    if ($e !== null) return $e;

    $e = [
        '_default'     => '<circle cx="32" cy="32" r="9" fill="#fff"/>',
        'search'       => '<circle cx="29" cy="29" r="8" fill="none" stroke="#fff" stroke-width="4"/><line x1="35" y1="35" x2="42" y2="42" stroke="#fff" stroke-width="4" stroke-linecap="round"/>',
        'user'         => '<circle cx="32" cy="27" r="6" fill="#fff"/><path d="M21 43c0-7 5-10 11-10s11 3 11 10z" fill="#fff"/>',
        'shopping-bag' => '<path d="M23 27h18l-1.5 17h-15z" fill="#fff"/><path d="M28 27v-2a4 4 0 0 1 8 0v2" fill="none" stroke="#fff" stroke-width="3"/>',
        'menu'         => '<g stroke="#fff" stroke-width="4" stroke-linecap="round"><line x1="22" y1="26" x2="42" y2="26"/><line x1="22" y1="32" x2="42" y2="32"/><line x1="22" y1="38" x2="42" y2="38"/></g>',
        'chevron-down' => '<path d="M24 28l8 8 8-8" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>',
        'close'        => '<g stroke="#fff" stroke-width="4" stroke-linecap="round"><line x1="25" y1="25" x2="39" y2="39"/><line x1="39" y1="25" x2="25" y2="39"/></g>',
        'check'        => '<path d="M24 33l6 6 12-13" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>',
        'warning'      => '<line x1="32" y1="22" x2="32" y2="34" stroke="#fff" stroke-width="4" stroke-linecap="round"/><circle cx="32" cy="41" r="2.6" fill="#fff"/>',
        'heart'        => '<path d="M32 41c-8-5-12-9-12-14a6 6 0 0 1 12-2 6 6 0 0 1 12 2c0 5-4 9-12 14z" fill="#fff"/>',
        'mail'         => '<rect x="22" y="25" width="20" height="14" rx="2" fill="#fff"/><path d="M22 27l10 7 10-7" fill="none" stroke="{C}" stroke-width="2"/>',
        'camera'       => '<rect x="21" y="27" width="22" height="14" rx="3" fill="#fff"/><circle cx="32" cy="34" r="4" fill="{C}"/><rect x="28" y="23" width="8" height="4" rx="1" fill="#fff"/>',
        'send'         => '<path d="M22 32l20-8-8 20-3-8z" fill="#fff"/>',
        'credit-card'  => '<rect x="20" y="26" width="24" height="13" rx="2" fill="#fff"/><rect x="20" y="29" width="24" height="3" fill="{C}"/>',
        'wallet'       => '<rect x="21" y="26" width="22" height="14" rx="3" fill="#fff"/><circle cx="38" cy="33" r="2.6" fill="{C}"/>',
        'lock'         => '<rect x="24" y="31" width="16" height="12" rx="2" fill="#fff"/><path d="M27 31v-3a5 5 0 0 1 10 0v3" fill="none" stroke="#fff" stroke-width="3"/>',
        'truck'        => '<rect x="20" y="28" width="14" height="10" rx="1" fill="#fff"/><path d="M34 31h6l4 4v3h-10z" fill="#fff"/><circle cx="26" cy="40" r="2.6" fill="{C}"/><circle cx="39" cy="40" r="2.6" fill="{C}"/>',
        'trash'        => '<path d="M25 28h14l-1.5 15h-11z" fill="#fff"/><rect x="23" y="25" width="18" height="3" rx="1.5" fill="#fff"/>',
        'arrow-up'     => '<line x1="32" y1="24" x2="32" y2="40" stroke="#fff" stroke-width="4" stroke-linecap="round"/><path d="M26 30l6-6 6 6" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>',
        'arrow-right'  => '<line x1="24" y1="32" x2="40" y2="32" stroke="#fff" stroke-width="4" stroke-linecap="round"/><path d="M34 26l6 6-6 6" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>',
        'sparkle'      => '<path d="M32 22l3 7 7 3-7 3-3 7-3-7-7-3 7-3z" fill="#fff"/>',
        'tag'          => '<path d="M24 24h9l7 7-9 9-7-7z" fill="#fff"/><circle cx="29.5" cy="29.5" r="2.2" fill="{C}"/>',
        'plus'         => '<g stroke="#fff" stroke-width="4" stroke-linecap="round"><line x1="32" y1="24" x2="32" y2="40"/><line x1="24" y1="32" x2="40" y2="32"/></g>',
        'minus'        => '<line x1="24" y1="32" x2="40" y2="32" stroke="#fff" stroke-width="4" stroke-linecap="round"/>',
        'eye'          => '<path d="M21 32s5-7 11-7 11 7 11 7-5 7-11 7-11-7-11-7z" fill="#fff"/><circle cx="32" cy="32" r="3.2" fill="{C}"/>',
        'star'         => '<path d="M32 23l2.8 6.6 7.2.6-5.4 4.6 1.7 7-6.3-3.8-6.3 3.8 1.7-7-5.4-4.6 7.2-.6z" fill="#fff"/>',
        'leaf'         => '<path d="M41 23c0 11-7 17-17 17 0-11 7-17 17-17z" fill="#fff"/><path d="M27 37c4-4 8-7 11-9" fill="none" stroke="{C}" stroke-width="2"/>',
        'shield'       => '<path d="M32 22l10 4v6c0 7-5 11-10 13-5-2-10-6-10-13v-6z" fill="#fff"/>',
        'refresh'      => '<path d="M41 32a9 9 0 1 1-3-6.8" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round"/><path d="M39 21v6h-6" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>',
        'gift'         => '<rect x="23" y="30" width="18" height="13" rx="1" fill="#fff"/><rect x="22" y="27" width="20" height="4" rx="1" fill="#fff"/><line x1="32" y1="27" x2="32" y2="43" stroke="{C}" stroke-width="2"/>',
        'box'          => '<path d="M32 23l10 5.5v9L32 43l-10-5.5v-9z" fill="#fff"/><path d="M22 28.5l10 5.5 10-5.5" fill="none" stroke="{C}" stroke-width="1.6"/>',
        'package'      => '<path d="M32 23l10 5.5v9L32 43l-10-5.5v-9z" fill="#fff"/><path d="M22 28.5l10 5.5 10-5.5M32 34v9" fill="none" stroke="{C}" stroke-width="1.6"/>',
        'sliders'      => '<g stroke="#fff" stroke-width="3" stroke-linecap="round"><line x1="23" y1="27" x2="41" y2="27"/><line x1="23" y1="32" x2="41" y2="32"/><line x1="23" y1="37" x2="41" y2="37"/></g><g fill="#fff"><circle cx="30" cy="27" r="3"/><circle cx="37" cy="32" r="3"/><circle cx="28" cy="37" r="3"/></g>',
        // apparel / collections
        'dress'        => '<path d="M28 23h8l-1 5 4 5-2 11H27l-2-11 4-5z" fill="#fff"/>',
        'coat'         => '<path d="M26 23l6-2 6 2 3 4-3 3v12H26V30l-3-3z" fill="#fff"/><line x1="32" y1="23" x2="32" y2="42" stroke="{C}" stroke-width="1.6"/>',
        'shirt'        => '<path d="M26 23l-4 4 3 3v12h14V30l3-3-4-4-4 3-4-3z" fill="#fff"/>',
        'trousers'     => '<path d="M27 23h10v19h-4l-1-13-1 13h-4z" fill="#fff"/>',
        'bag'          => '<path d="M25 30h14l1.5 13h-17z" fill="#fff"/><path d="M28 30v-2a4 4 0 0 1 8 0v2" fill="none" stroke="#fff" stroke-width="2.6"/>',
        'shoe'         => '<path d="M23 30c4 0 6 2 9 5l6 3v4H23z" fill="#fff"/>',
        // admin
        'grid'         => '<g fill="#fff"><rect x="24" y="24" width="6.5" height="6.5" rx="1.5"/><rect x="33.5" y="24" width="6.5" height="6.5" rx="1.5"/><rect x="24" y="33.5" width="6.5" height="6.5" rx="1.5"/><rect x="33.5" y="33.5" width="6.5" height="6.5" rx="1.5"/></g>',
        'receipt'      => '<path d="M25 22h14v20l-3-2-2 2-2-2-2 2-2-2-3 2z" fill="#fff"/><g stroke="{C}" stroke-width="1.6"><line x1="28" y1="28" x2="36" y2="28"/><line x1="28" y1="32" x2="36" y2="32"/></g>',
        'users'        => '<circle cx="28" cy="28" r="4.5" fill="#fff"/><circle cx="38" cy="29" r="3.5" fill="#fff"/><path d="M20 41c0-5 4-7 8-7s8 2 8 7z" fill="#fff"/><path d="M36 34c4 0 7 2 7 7h-5" fill="#fff"/>',
        'gear'         => '<circle cx="32" cy="32" r="6" fill="#fff"/><circle cx="32" cy="32" r="2.4" fill="{C}"/><g fill="#fff"><rect x="30.5" y="20" width="3" height="5" rx="1.5"/><rect x="30.5" y="39" width="3" height="5" rx="1.5"/><rect x="20" y="30.5" width="5" height="3" rx="1.5"/><rect x="39" y="30.5" width="5" height="3" rx="1.5"/></g>',
        'logout'       => '<path d="M31 24h-7v16h7" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/><line x1="33" y1="32" x2="42" y2="32" stroke="#fff" stroke-width="3" stroke-linecap="round"/><path d="M38 28l4 4-4 4" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>',
        'edit'         => '<path d="M26 38l1.6-6L37 22l5 5-9.4 9.4z" fill="#fff"/><line x1="35" y1="24" x2="40" y2="29" stroke="{C}" stroke-width="1.6"/>',
        'chart'        => '<g fill="#fff"><rect x="23" y="32" width="4.5" height="9" rx="1"/><rect x="29.5" y="27" width="4.5" height="14" rx="1"/><rect x="36" y="23" width="4.5" height="18" rx="1"/></g>',
        'bell'         => '<path d="M32 22a7 7 0 0 1 7 7c0 6 2 8 2 8H23s2-2 2-8a7 7 0 0 1 7-7z" fill="#fff"/><circle cx="32" cy="41" r="2.4" fill="#fff"/>',
        'folder'       => '<path d="M22 27h8l2 3h10v13H22z" fill="#fff"/>',
        'home'         => '<path d="M32 22l11 9h-3v12h-5v-7h-6v7h-5V31h-3z" fill="#fff"/>',
        'tags'         => '<path d="M24 24h9l7 7-9 9-7-7z" fill="#fff"/><circle cx="29.5" cy="29.5" r="2.2" fill="{C}"/>',
    ];
    // aliases
    $e['settings'] = $e['gear'];
    $e['dashboard'] = $e['grid'];
    $e['cart'] = $e['shopping-bag'];
    $e['orders'] = $e['receipt'];
    return $e;
}

function render_icon(string $name, int $size, string $class, string $alt): string
{
    static $uid = 0;
    $uid++;

    $emblems = icon_emblems();
    $emblem  = $emblems[$name] ?? $emblems['_default'];
    [$c1, $c2] = icon_palette($name);
    $emblem = strtr($emblem, ['{C}' => $c2]);

    $gid = 'ig' . $uid;
    $fid = 'if' . $uid;

    return <<<SVG
<svg width="$size" height="$size" viewBox="0 0 64 64" class="icon3d $class" role="img" aria-label="$alt" xmlns="http://www.w3.org/2000/svg">
<defs>
<linearGradient id="$gid" x1="0" y1="0" x2="0.3" y2="1">
<stop offset="0" stop-color="$c1"/><stop offset="1" stop-color="$c2"/>
</linearGradient>
<filter id="$fid" x="-30%" y="-20%" width="160%" height="170%">
<feDropShadow dx="0" dy="3" stdDeviation="3.2" flood-color="$c2" flood-opacity="0.5"/>
</filter>
</defs>
<g filter="url(#$fid)">
<rect x="8" y="8" width="48" height="48" rx="16" fill="url(#$gid)"/>
<path d="M14 20c3-7 12-9 19-6-9 0-15 5-16 13-3-3-4-4-3-7z" fill="#ffffff" opacity="0.22"/>
$emblem
</g>
</svg>
SVG;
}
