<?php
/**
 * Line icons (Lucide, ISC licence), drawn from one inline sprite so the page
 * needs no icon font. icon('download') prints <svg class="i">…</svg>.
 * scripts/app.js uses the same sprite through its own icon() helper.
 */
function icon_paths()
{
    return [
        'upload' => '<path d="M12 3v12"/> <path d="m17 8-5-5-5 5"/> <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>',
        'download' => '<path d="M12 15V3"/> <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/> <path d="m7 10 5 5 5-5"/>',
        'plus' => '<path d="M5 12h14"/> <path d="M12 5v14"/>',
        'trash' => '<path d="M10 11v6"/> <path d="M14 11v6"/> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/> <path d="M3 6h18"/> <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'x' => '<path d="M18 6 6 18"/> <path d="m6 6 12 12"/>',
        'alert' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/> <path d="M12 9v4"/> <path d="M12 17h.01"/>',
        'ok' => '<circle cx="12" cy="12" r="10"/> <path d="m16 9-5.5 5.5L8 12"/>',
        'no' => '<circle cx="12" cy="12" r="10"/> <path d="m15 9-6 6"/> <path d="m9 9 6 6"/>',
        'skip' => '<circle cx="12" cy="12" r="10"/> <path d="M8 12h8"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'zoom-in' => '<circle cx="11" cy="11" r="8"/> <line x1="21" x2="16.65" y1="21" y2="16.65"/> <line x1="11" x2="11" y1="8" y2="14"/> <line x1="8" x2="14" y1="11" y2="11"/>',
        'zoom-out' => '<circle cx="11" cy="11" r="8"/> <line x1="21" x2="16.65" y1="21" y2="16.65"/> <line x1="8" x2="14" y1="11" y2="11"/>',
        'fit' => '<path d="M3 7V5a2 2 0 0 1 2-2h2"/> <path d="M17 3h2a2 2 0 0 1 2 2v2"/> <path d="M21 17v2a2 2 0 0 1-2 2h-2"/> <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>',
        'lock' => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/> <path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'arrow-up' => '<path d="m5 12 7-7 7 7"/> <path d="M12 19V5"/>',
        'arrow-down' => '<path d="M12 5v14"/> <path d="m19 12-7 7-7-7"/>',
        'arrow-right' => '<path d="M5 12h14"/> <path d="m12 5 7 7-7 7"/>',
        'split' => '<path d="m9 7-5 5 5 5"/> <path d="m15 7 5 5-5 5"/>',
    ];
}

function icon_sprite()
{
    $out = '<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">';
    foreach (icon_paths() as $name => $paths) {
        $out .= '<symbol id="i-' . $name . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">' . $paths . '</symbol>';
    }
    return $out . '</svg>';
}

function icon($name, $class = '')
{
    return '<svg class="i' . ($class !== '' ? ' ' . $class : '') . '" aria-hidden="true" focusable="false"><use href="#i-' . $name . '"></use></svg>';
}
