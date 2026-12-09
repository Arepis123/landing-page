<?php

namespace App\Support;

/**
 * Icons that can be picked in admin. Kept to a fixed list because an unknown
 * icon name would break the page it is shown on.
 */
class Icons
{
    public const OPTIONS = [
        'academic-cap', 'adjustments-horizontal', 'archive-box', 'arrow-path', 'arrows-right-left',
        'banknotes', 'beaker', 'bell-alert', 'bolt', 'book-open', 'briefcase', 'building-office',
        'building-office-2', 'building-storefront', 'calculator', 'calendar-days', 'chart-bar',
        'chart-pie', 'chat-bubble-left-right', 'check-badge', 'circle-stack', 'clipboard-document-check',
        'clipboard-document-list', 'clock', 'cloud-arrow-up', 'code-bracket', 'cog-6-tooth',
        'command-line', 'cpu-chip', 'credit-card', 'cube', 'currency-dollar', 'device-phone-mobile',
        'document-check', 'document-magnifying-glass', 'document-text', 'envelope', 'finger-print',
        'flag', 'folder-open', 'globe-alt', 'home', 'identification', 'inbox-stack', 'key', 'lifebuoy',
        'light-bulb', 'link', 'lock-closed', 'magnifying-glass', 'map', 'map-pin', 'megaphone',
        'paper-airplane', 'presentation-chart-line', 'printer', 'qr-code', 'receipt-percent',
        'rocket-launch', 'scale', 'scissors', 'server-stack', 'shield-check', 'shopping-cart',
        'sparkles', 'squares-2x2', 'star', 'table-cells', 'tag', 'truck', 'user', 'user-group',
        'users', 'wrench-screwdriver',
    ];

    public static function label(string $icon): string
    {
        return str($icon)->replace('-', ' ')->ucfirst()->toString();
    }
}
