<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('cc_job_icon_svg')) {
    /**
     * Render crisp job class icon SVG matching Figma GrowthHub / Town Hall icons.
     * Supports: shifter, fighter, sniper, sage, catalyst (case-insensitive) + clean fallback for positions.
     */
    function cc_job_icon_svg($job, $size = 16, $color = '#FFFFFF')
    {
        $key = strtolower(trim((string) $job));
        $s = max(10, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');

        switch ($key) {
            case 'shifter':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
                    . '<path d="M13.6 1.5L4.8 13.6c-.4.5 0 1.2.6 1.2h5.3l-1.3 7.4c-.1.7.7 1.1 1.2.6l8.6-12.2c.4-.5 0-1.2-.6-1.2h-5.2l1.4-7.3c.1-.7-.7-1.1-1.2-.6z"/>'
                    . '</svg>';

            case 'fighter':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                    . '<path d="M14.8 15.8L4 5V3h2l10.8 10.8"/>'
                    . '<path d="M13.5 18.5l5-5"/>'
                    . '<path d="M16 16l4 4"/>'
                    . '<path d="M19 21l2-2"/>'
                    . '<path d="M9.2 15.8L20 5V3h-2L7.2 13.8"/>'
                    . '<path d="M10.5 18.5l-5-5"/>'
                    . '<path d="M8 16l-4 4"/>'
                    . '<path d="M5 21l-2-2"/>'
                    . '</svg>';

            case 'sniper':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" aria-hidden="true">'
                    . '<circle cx="12" cy="12" r="7.5"/>'
                    . '<circle cx="12" cy="12" r="2.6" fill="' . $c . '" stroke="none"/>'
                    . '<line x1="12" y1="1.8" x2="12" y2="5.6"/>'
                    . '<line x1="12" y1="18.4" x2="12" y2="22.2"/>'
                    . '<line x1="1.8" y1="12" x2="5.6" y2="12"/>'
                    . '<line x1="18.4" y1="12" x2="22.2" y2="12"/>'
                    . '</svg>';

            case 'sage':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
                    . '<path d="M2.5 5.2C5.4 4.4 8.6 4.9 11.4 6.6v12.8C8.6 17.8 5.4 17.3 2.5 18.1V5.2zm19 0c-2.9-.8-6.1-.3-8.9 1.4v12.8c2.8-1.6 6-2.1 8.9-1.3V5.2z"/>'
                    . '</svg>';

            case 'catalyst':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                    . '<line x1="9" y1="3" x2="15" y2="3"/>'
                    . '<path d="M10 3v5.4L5 17.6A2.2 2.2 0 0 0 6.9 21h10.2a2.2 2.2 0 0 0 1.9-3.4L14 8.4V3"/>'
                    . '<path d="M7.6 15h8.8" stroke-opacity="0.85"/>'
                    . '</svg>';

            case 'crown':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
                    . '<path d="M3 18h18v2H3v-2zm0-2l1.8-9.2L9.5 11l2.5-6 2.5 6 4.7-4.2L21 16H3z"/>'
                    . '</svg>';

            case 'shield':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
                    . '<path d="M12 2L4 5v6.2c0 5.1 3.4 9.7 8 10.8 4.6-1.1 8-5.7 8-10.8V5l-8-3z"/>'
                    . '</svg>';

            case 'rocket':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                    . '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/>'
                    . '<path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>'
                    . '<path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/>'
                    . '<path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>'
                    . '</svg>';

            case 'compass':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                    . '<circle cx="12" cy="12" r="9.5"/>'
                    . '<polygon points="16.2 7.8 14.1 14.1 7.8 16.2 9.9 9.9 16.2 7.8" fill="' . $c . '" stroke="none"/>'
                    . '</svg>';

            case 'trophy':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                    . '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>'
                    . '<path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>'
                    . '<path d="M6 4h12v6a6 6 0 0 1-12 0V4z"/>'
                    . '<path d="M12 16v4"/>'
                    . '<path d="M8 20h8"/>'
                    . '</svg>';

            case 'flame':
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
                    . '<path d="M12.3 2.2c2.2 3.4 5.7 5.8 5.7 10.6a6 6 0 1 1-12 0c0-2.5 1-4.7 2.5-6.4.2 1.8 1.2 2.9 2.2 3 .1-2.8.6-5.2 1.6-7.2z"/>'
                    . '</svg>';

            case 'star':
            default:
                return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
                    . '<path d="M12 2.5l2.7 5.5 6.1.9-4.4 4.3 1 6.1L12 16.4l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 2.5z"/>'
                    . '</svg>';
        }
    }
}

if (!function_exists('cc_icon_people_svg')) {
    /**
     * Crisp 3-person group silhouette (center leader + 2 flanking people with full torsos).
     */
    function cc_icon_people_svg($size = 28, $color = '#D50200')
    {
        $w = max(14, (int) $size);
        $h = (int) round($w * 0.78);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $w . '" height="' . $h . '" viewBox="0 0 36 28" fill="' . $c . '" aria-hidden="true">'
            . '<circle cx="18" cy="6.8" r="4.1"/>'
            . '<path d="M11.6 25.5v-5.2c0-3.3 2.9-5.6 6.4-5.6s6.4 2.3 6.4 5.6v5.2c0 .6-.4 1-1 1H12.6c-.6 0-1-.4-1-1z"/>'
            . '<circle cx="7.4" cy="9.4" r="3.2"/>'
            . '<path d="M2.2 24.2v-4c0-2.5 2.1-4.3 4.8-4.3 1.4 0 2.6.4 3.5 1.1-.8 1.1-1.2 2.4-1.2 3.9v4.3H3.2c-.6 0-1-.4-1-1z"/>'
            . '<circle cx="28.6" cy="9.4" r="3.2"/>'
            . '<path d="M26.7 25.2v-4.3c0-1.5-.4-2.8-1.2-3.9.9-.7 2.1-1.1 3.5-1.1 2.7 0 4.8 1.8 4.8 4.3v4c0 .6-.4 1-1 1h-6.1z"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_people_two_svg')) {
    /**
     * Crisp 2-person silhouette (matches Figma 9B Say Hi green circle).
     */
    function cc_icon_people_two_svg($size = 24, $color = '#FFFFFF')
    {
        $s = max(12, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
            . '<circle cx="9.5" cy="7.5" r="3.6"/>'
            . '<path d="M3 20v-1.8c0-3 2.8-5.2 6.5-5.2s6.5 2.2 6.5 5.2V20H3z"/>'
            . '<circle cx="16.8" cy="8.8" r="2.7"/>'
            . '<path d="M16.2 13.5c2.7.4 4.8 2 4.8 4.5V20h-3.6v-1.8c0-1.9-.6-3.5-1.8-4.7h.6z"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_handshake_svg')) {
    /**
     * Crisp clasped handshake SVG (matches Figma 6A Rapid Connect diamond).
     */
    function cc_icon_handshake_svg($size = 26, $color = '#FFFFFF')
    {
        $w = max(14, (int) $size);
        $h = (int) round($w * 0.85);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $w . '" height="' . $h . '" viewBox="0 0 28 24" fill="none" stroke="' . $c . '" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<path d="M2 8.5L6.2 4.5l4.4 3.2h4.2l4.4-3.2L26 8.5"/>'
            . '<path d="M2 13.5l3.2 2.4 3.5-2.8"/>'
            . '<path d="M26 13.5l-3.4 2.6"/>'
            . '<path d="M10.4 7.7l-2.6 2.6a1.6 1.6 0 0 0 2.3 2.3l2.2-2.2 4.8 4.2a1.4 1.4 0 0 1-1.9 2.1l-3.3-2.9"/>'
            . '<path d="M15.4 17.2l-1.3 1.3a1.4 1.4 0 0 1-2-2l1-1"/>'
            . '<path d="M13 18.8l-1 1a1.4 1.4 0 0 1-2-2l.9-.9"/>'
            . '<path d="M10.7 19.6l-.8.8a1.3 1.3 0 0 1-1.9-1.8l.9-.9"/>'
            . '<path d="M17.2 15.6l2.3-1.8a2 2 0 0 0 .4-2.8L17.4 7.7"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_target_dart_svg')) {
    /**
     * Concentric target with dart arrow in center (matches Figma 9A bottom banner).
     */
    function cc_icon_target_dart_svg($size = 32, $color = '#BD0306')
    {
        $s = max(16, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 28 28" fill="none" aria-hidden="true">'
            . '<circle cx="12.5" cy="15.5" r="9.5" stroke="' . $c . '" stroke-width="2.2"/>'
            . '<circle cx="12.5" cy="15.5" r="5.5" stroke="' . $c . '" stroke-width="2.2"/>'
            . '<circle cx="12.5" cy="15.5" r="2.2" fill="' . $c . '"/>'
            . '<line x1="13.5" y1="14.5" x2="23.5" y2="4.5" stroke="' . $c . '" stroke-width="2.2" stroke-linecap="round"/>'
            . '<polygon points="21.2,3.5 24.5,3.5 24.5,6.8 22.3,7.8 20.2,5.7" fill="' . $c . '"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_network_nodes_svg')) {
    /**
     * Top-down 3-node branching network icon (matches Figma 6B Network Expansion).
     */
    function cc_icon_network_nodes_svg($size = 24, $color = '#D50200')
    {
        $s = max(14, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<circle cx="12" cy="5.5" r="2.6"/>'
            . '<circle cx="5.5" cy="18" r="2.6"/>'
            . '<circle cx="18.5" cy="18" r="2.6"/>'
            . '<line x1="10.7" y1="7.8" x2="6.8" y2="15.6"/>'
            . '<line x1="13.3" y1="7.8" x2="17.2" y2="15.6"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_dumbbell_svg')) {
    /**
     * Crisp horizontal dumbbell icon (matches Figma 5 Workout).
     */
    function cc_icon_dumbbell_svg($size = 34, $color = '#D50200')
    {
        $w = max(16, (int) $size);
        $h = (int) round($w * 0.65);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $w . '" height="' . $h . '" viewBox="0 0 34 22" fill="' . $c . '" aria-hidden="true">'
            . '<rect x="1.5" y="6" width="3.5" height="10" rx="1.5"/>'
            . '<rect x="6" y="3" width="4.5" height="16" rx="1.8"/>'
            . '<rect x="10.5" y="9" width="13" height="4" rx="1"/>'
            . '<rect x="23.5" y="3" width="4.5" height="16" rx="1.8"/>'
            . '<rect x="29" y="6" width="3.5" height="10" rx="1.5"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_open_book_svg')) {
    /**
     * Crisp outlined open book icon (matches Figma 5 Learn / Read a book).
     */
    function cc_icon_open_book_svg($size = 34, $color = '#D50200')
    {
        $s = max(16, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 28 28" fill="none" stroke="' . $c . '" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<path d="M3 6.5c0 0 3.5-1.2 11 1.5 7.5-2.7 11-1.5 11-1.5v15s-3.5-1.2-11 1.5c-7.5-2.7-11-1.5-11-1.5v-15z"/>'
            . '<line x1="14" y1="8" x2="14" y2="23"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_meditation_svg')) {
    /**
     * Crisp seated lotus meditation icon (matches Figma 5 Meditation).
     */
    function cc_icon_meditation_svg($size = 34, $color = '#D50200')
    {
        $s = max(16, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 28 28" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<circle cx="14" cy="6.2" r="2.6"/>'
            . '<path d="M14 10.5c-2.6 0-4.2 1.8-5.5 4.2l-2.8 1.5a1.4 1.4 0 0 0 .7 2.6h4.2"/>'
            . '<path d="M14 10.5c2.6 0 4.2 1.8 5.5 4.2l2.8 1.5a1.4 1.4 0 0 1-.7 2.6h-4.2"/>'
            . '<path d="M6.2 21.8c0-1.9 2.4-3.1 7.8-3.1s7.8 1.2 7.8 3.1c0 1.4-1.5 2.2-3.8 2.2H10c-2.3 0-3.8-.8-3.8-2.2z"/>'
            . '<path d="M14 10.5v8.2"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_leaf_svg')) {
    /**
     * Crisp green leaf icon (matches Figma 5 My Habits & 6B Green Acts).
     */
    function cc_icon_leaf_svg($size = 36, $color = '#059203')
    {
        $s = max(14, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
            . '<path d="M19.5 3.5C12.2 3.8 6.5 6.8 5.2 12.6c-.4 1.8-.2 3.5.5 5l-2 2.4a1 1 0 1 0 1.5 1.3l2-2.2c1.5.7 3.3.9 5.2.5 5.9-1.3 8.8-7.2 8.4-14.8a1.2 1.2 0 0 0-1.3-1.3zm-3.2 4.8c-3.8 1.8-6.6 4.8-8.4 8.4-.3.5-1 .1-.8-.4 1.6-4.2 4.6-7.4 8.7-9 .6-.2 1 .7.5 1z"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_flame_svg')) {
    function cc_icon_flame_svg($size = 24, $color = '#D50200')
    {
        $s = max(14, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
            . '<path d="M12.3 2.2c2.2 3.4 5.7 5.8 5.7 10.6a6 6 0 1 1-12 0c0-2.5 1-4.7 2.5-6.4.2 1.8 1.2 2.9 2.2 3 .1-2.8.6-5.2 1.6-7.2zm-.3 15.8a2.7 2.7 0 0 0 2.7-2.8c0-1.6-1.1-2.9-2.2-4-.4 1.2-1.1 2-1.8 2.2-.8.3-1.4 1-1.4 1.9A2.7 2.7 0 0 0 12 18z"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_heart_bubble_svg')) {
    function cc_icon_heart_bubble_svg($size = 24, $color = '#D50200')
    {
        $s = max(14, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
            . '<path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-5.2L12 21.2 9.2 18H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm8 11.4l3.1-3a2.1 2.1 0 0 0-3.1-2.8 2.1 2.1 0 0 0-3.1 2.8l3.1 3z"/>'
            . '</svg>';
    }
}

if (!function_exists('cc_icon_shield_check_svg')) {
    function cc_icon_shield_check_svg($size = 34, $color = '#BD0306')
    {
        $s = max(16, (int) $size);
        $c = htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8');
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="' . $c . '" aria-hidden="true">'
            . '<path d="M12 2L4 5v6.2c0 5.1 3.4 9.7 8 10.8 4.6-1.1 8-5.7 8-10.8V5l-8-3zm-1.1 13.7l-3.4-3.4 1.4-1.4 2 2 4.5-4.5 1.4 1.4-5.9 5.9z"/>'
            . '</svg>';
    }
}
