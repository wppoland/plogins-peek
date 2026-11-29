<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package plogins-peek-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Peek Pro',
    'url'        => 'https://plogins.com/plogins-peek-pro/pricing/',
    'campaign'   => 'plogins-peek',
    'locales'    => ['pl', 'de', 'es'],
    'sellable'   => true,
    'price_from' => 19,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'All Peek PRO roadmap features ship in the current release.',
        'pl' => 'Wszystkie funkcje PRO z roadmapy Peek są dostępne w bieżącym wydaniu.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Recently viewed', 'desc' => 'Peek > Recently Viewed: product count, columns, heading and auto-insert. [peek_recently_viewed] shortcode anywhere.'],
            'pl' => ['title' => 'Ostatnio oglądane', 'desc' => 'Peek > Recently Viewed: liczba produktów, kolumny, nagłówek, automatyczne wstawianie. Shortcode [peek_recently_viewed] w dowolnym miejscu.'],
        ],
        [
            'en' => ['title' => 'Related carousel', 'desc' => 'At the end of the quick-view modal: related products as a horizontal scroll-snap carousel with prev/next.'],
            'pl' => ['title' => 'Karuzela powiązanych', 'desc' => 'Na końcu modalu: produkty powiązane jako pozioma, przewijana karuzela z przyciskami poprzedni i następny.'],
        ],
        [
            'en' => ['title' => 'Variation swatches', 'desc' => 'Peek Settings: colour chips, variation thumbnails or label buttons instead of dropdowns inside the modal.'],
            'pl' => ['title' => 'Próbki wariantów', 'desc' => 'Ekran "Peek Settings": próbki kolorów, miniatury wariantów lub przyciski z etykietą zamiast list rozwijanych w modalu.'],
        ],
        [
            'en' => ['title' => 'Custom modal sections', 'desc' => 'Peek Settings: extra content blocks before or after add-to-cart, or at the bottom of the modal summary. Post-safe HTML, so no scripts or iframes.'],
            'pl' => ['title' => 'Własne sekcje modalu', 'desc' => 'Ekran "Peek Settings": dodatkowe bloki treści przed przyciskiem dodania do koszyka, po nim albo na dole podsumowania modalu. HTML jak w treści wpisu, więc bez skryptów i iframe\'ów.'],
        ],
        [
            'en' => ['title' => 'Quick-view analytics', 'desc' => 'Peek > Quick View Analytics: modal opens, add-to-cart from the modal and conversions with revenue per product.'],
            'pl' => ['title' => 'Analityka podglądów', 'desc' => 'Peek > Quick View Analytics: otwarcia modalu, dodania do koszyka i konwersje z przychodem dla każdego produktu.'],
        ],
    ],
];
