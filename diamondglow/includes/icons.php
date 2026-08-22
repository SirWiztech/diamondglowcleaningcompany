<?php
/**
 * Diamond Glow — custom icon set.
 * A small, hand-built line-icon system (1.6px stroke, round joins) kept
 * consistent across the whole site instead of pulling in a generic
 * icon-font/clip-art library.
 */

function dg_icon(string $name, string $class = ''): string
{
    $icons = [
        'diamond' => '<path d="M6 4h12l4 6-10 10L2 10z"/><path d="M2 10h20M6 4l2 6 4-6M18 4l-2 6-4-6M8 10l4 10 4-10"/>',
        'phone' => '<path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.5.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4.9c0-.6.4-1 1-1h3.4c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.5.1.4 0 .8-.2 1z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.2"/><path d="M4 6.5l8 6.5 8-6.5"/>',
        'pin' => '<path d="M12 22s7-6.6 7-12A7 7 0 1 0 5 10c0 5.4 7 12 7 12z"/><circle cx="12" cy="10" r="2.3"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="16" rx="2.2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'shield' => '<path d="M12 3l7 3v6c0 5-3 8-7 9-4-1-7-4-7-9V6z"/><path d="M9 12l2 2 4-4.5"/>',
        'badge' => '<circle cx="12" cy="12" r="8.5"/><path d="M8.7 12.2l2.2 2.2 4.4-4.6"/>',
        'spray' => '<path d="M9 8V5.5a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1V8"/><path d="M8 8h6l1.5 3.5V20a1.5 1.5 0 0 1-1.5 1.5H8.5A1.5 1.5 0 0 1 7 20v-8.5z"/><path d="M17 6h3M18.5 4.2v3.6M15.5 9.5l2-1.2"/>',
        'key' => '<circle cx="8" cy="15" r="4"/><path d="M11 12.3L19 4.3M16.5 6.8l2.2 2.2M14 9.3l2 2"/>',
        'building' => '<rect x="4" y="3" width="11" height="18" rx="1"/><path d="M8 7h3M8 11h3M8 15h3M15 11h5v10H15"/>',
        'sofa' => '<path d="M5 12V8.5A1.5 1.5 0 0 1 6.5 7h11A1.5 1.5 0 0 1 19 8.5V12"/><path d="M4 12h16v4.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 16.5z"/><path d="M5 18v2M19 18v2"/>',
        'window' => '<rect x="4" y="4" width="16" height="16" rx="1.5"/><path d="M12 4v16M4 12h16"/>',
        'sparkle' => '<path d="M12 3l1.6 4.7L18 9l-4.4 1.6L12 15l-1.6-4.4L6 9l4.4-1.3z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
        'whatsapp' => '<path d="M7 17.2L4.5 19l1-3.3A7.5 7.5 0 1 1 8.7 18z"/><path d="M9 10.3c0 3 2.7 5.6 5.7 5.6.9 0 1-.7 1-1.2 0-.4-.2-.5-.5-.7l-1.5-.8c-.3-.1-.5-.1-.7.1l-.5.6c-1-.5-1.9-1.4-2.4-2.4l.6-.5c.2-.2.2-.4.1-.7l-.8-1.5c-.2-.3-.3-.5-.7-.5-.5 0-1.3.1-1.3 1.0z"/>',
        'facebook' => '<circle cx="12" cy="12" r="9"/><path d="M13.8 8.4h1.6V6h-1.9c-1.7 0-2.8 1-2.8 2.7V11H9v2.4h1.7V19h2.5v-5.6h1.8l.3-2.4h-2.1V9c0-.5.3-.6.6-.6z"/>',
        'star' => '<path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6L3.4 9.3l6-.7z"/>',
        'check' => '<path d="M4 12.5l5 5L20 6.5"/>',
        'chevron' => '<path d="M9 6l6 6-6 6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/><circle cx="17" cy="9" r="2.4"/><path d="M15.5 14.6c2.4.4 4 2.2 4 5.4"/>',
        'leaf' => '<path d="M5 19c8 0 14-6 14-14-8 0-14 6-14 14z"/><path d="M5 19c2-4 6-8 10-10"/>',
    ];
    $paths = $icons[$name] ?? $icons['check'];
    $cls = $class ? ' class="' . htmlspecialchars($class, ENT_QUOTES) . '"' : '';
    return '<svg' . $cls . ' viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $paths . '</svg>';
}
