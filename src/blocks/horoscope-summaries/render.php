<?php
/**
 * EZ Horoscope Summaries Block - Server-side Render
 */
defined('ABSPATH') || exit;

/*
|--------------------------------------------------------------------------
| Allowed HTML Tags for wp_kses (includes inline styles)
|--------------------------------------------------------------------------
*/
$ezhp_allowed_html = [
    'div'     => [
        'class'    => true,
        'style'    => true,
        'id'       => true,
        'data-bg'  => true,
        'data-pos' => true,
    ],
    'section' => [
        'class' => true,
        'style' => true,
    ],
    'img'     => [
        'src'   => true,
        'alt'   => true,
        'style' => true,
        'class' => true,
    ],
    'p'       => [
        'class' => true,
        'style' => true,
        'id'    => true,
    ],
    'a'       => [
        'href'   => true,
        'class'  => true,
        'target' => true,
        'rel'    => true,
    ],
    'span'    => [
        'class' => true,
        'style' => true,
    ],
    'strong'  => [
        'class' => true,
    ],
    'b'       => [
        'class' => true,
    ],
    'em'      => [
        'class' => true,
    ],
    'i'       => [
        'class' => true,
    ],
    'br'      => [],
    'h1'      => [
        'class' => true,
        'style' => true,
    ],
    'h2'      => [
        'class' => true,
        'style' => true,
    ],
    'h3'      => [
        'class' => true,
        'style' => true,
    ],
    'h4'      => [
        'class' => true,
        'style' => true,
    ],
    'ul'      => [
        'class' => true,
    ],
    'ol'      => [
        'class' => true,
    ],
    'li'      => [
        'class' => true,
    ],
];

/*
|--------------------------------------------------------------------------
| "More..." Translations (45 languages)
|--------------------------------------------------------------------------
*/
$ezhp_more_translations = [
    'en' => 'More...',
    'fr' => 'Plus...',
    'it' => 'Altro...',
    'de' => 'Mehr...',
    'es' => 'Más...',
    'ar' => 'المزيد...',
    'bn' => 'আরও...',
    'cs' => 'Více...',
    'da' => 'Mere...',
    'el' => 'Περισσότερα...',
    'et' => 'Rohkem...',
    'eu' => 'Gehiago...',
    'fa' => 'بیشتر...',
    'fi' => 'Lisää...',
    'he' => 'עוד...',
    'hi' => 'और...',
    'hu' => 'Továbbiak...',
    'id' => 'Selengkapnya...',
    'ja' => '続きを読む...',
    'ko' => '더 보기...',
    'lt' => 'Daugiau...',
    'lv' => 'Vairāk...',
    'ms' => 'Lagi...',
    'nb' => 'Mer...',
    'nl' => 'Meer...',
    'pl' => 'Więcej...',
    'pt' => 'Mais...',
    'ro' => 'Mai mult...',
    'ru' => 'Подробнее...',
    'sq' => 'Më shumë...',
    'sv' => 'Mer...',
    'th' => 'เพิ่มเติม...',
    'tl' => 'Higit pa...',
    'tr' => 'Daha fazla...',
    'uk' => 'Детальніше...',
    'ur' => 'مزید...',
    'eo' => 'Pli...',
    'ga' => 'Tuilleadh...',
    'gl' => 'Máis...',
    'az' => 'Daha çox...',
    'bg' => 'Още...',
    'ca' => 'Més...',
    'sk' => 'Viac...',
    'sl' => 'Več...',
    'zh' => '更多...',
];

/*
|--------------------------------------------------------------------------
| Sanitize Inputs
|--------------------------------------------------------------------------
*/
$ezhp_language = sanitize_text_field($attributes['language'] ?? 'en');
$ezhp_api_key  = sanitize_text_field(get_option('ezhp_horoscope_activation_guid', ''));

// Get the translated "More..." text
$ezhp_more_text = $ezhp_more_translations[$ezhp_language] ?? $ezhp_more_translations['en'];

// 12 zodiac images
$ezhp_images = [
    'Aries'       => isset($attributes['imageAries']) ? esc_url($attributes['imageAries']) : '',
    'Taurus'      => isset($attributes['imageTaurus']) ? esc_url($attributes['imageTaurus']) : '',
    'Gemini'      => isset($attributes['imageGemini']) ? esc_url($attributes['imageGemini']) : '',
    'Cancer'      => isset($attributes['imageCancer']) ? esc_url($attributes['imageCancer']) : '',
    'Leo'         => isset($attributes['imageLeo']) ? esc_url($attributes['imageLeo']) : '',
    'Virgo'       => isset($attributes['imageVirgo']) ? esc_url($attributes['imageVirgo']) : '',
    'Libra'       => isset($attributes['imageLibra']) ? esc_url($attributes['imageLibra']) : '',
    'Scorpio'     => isset($attributes['imageScorpio']) ? esc_url($attributes['imageScorpio']) : '',
    'Sagittarius' => isset($attributes['imageSagittarius']) ? esc_url($attributes['imageSagittarius']) : '',
    'Capricorn'   => isset($attributes['imageCapricorn']) ? esc_url($attributes['imageCapricorn']) : '',
    'Aquarius'    => isset($attributes['imageAquarius']) ? esc_url($attributes['imageAquarius']) : '',
    'Pisces'      => isset($attributes['imagePisces']) ? esc_url($attributes['imagePisces']) : '',
];

// 12 zodiac links
$ezhp_links = [
    'Aries'       => isset($attributes['linkAries']) ? esc_url($attributes['linkAries']) : '',
    'Taurus'      => isset($attributes['linkTaurus']) ? esc_url($attributes['linkTaurus']) : '',
    'Gemini'      => isset($attributes['linkGemini']) ? esc_url($attributes['linkGemini']) : '',
    'Cancer'      => isset($attributes['linkCancer']) ? esc_url($attributes['linkCancer']) : '',
    'Leo'         => isset($attributes['linkLeo']) ? esc_url($attributes['linkLeo']) : '',
    'Virgo'       => isset($attributes['linkVirgo']) ? esc_url($attributes['linkVirgo']) : '',
    'Libra'       => isset($attributes['linkLibra']) ? esc_url($attributes['linkLibra']) : '',
    'Scorpio'     => isset($attributes['linkScorpio']) ? esc_url($attributes['linkScorpio']) : '',
    'Sagittarius' => isset($attributes['linkSagittarius']) ? esc_url($attributes['linkSagittarius']) : '',
    'Capricorn'   => isset($attributes['linkCapricorn']) ? esc_url($attributes['linkCapricorn']) : '',
    'Aquarius'    => isset($attributes['linkAquarius']) ? esc_url($attributes['linkAquarius']) : '',
    'Pisces'      => isset($attributes['linkPisces']) ? esc_url($attributes['linkPisces']) : '',
];

// Global hero settings
$ezhp_hero_mode    = sanitize_text_field($attributes['heroImageDisplayMode'] ?? 'inline');
$ezhp_hero_wrap    = sanitize_text_field($attributes['heroImageTextWrap'] ?? 'none');
$ezhp_hero_align   = sanitize_text_field($attributes['heroImageAlignment'] ?? 'center');
$ezhp_hero_opacity = floatval($attributes['heroImageOverlayOpacity'] ?? 50);
$ezhp_hero_color   = sanitize_text_field($attributes['heroImageOverlayColor'] ?? 'black');
$ezhp_hero_max     = sanitize_text_field($attributes['heroImageMaxWidth'] ?? '40%');

// Check if any images use background mode (for conditional script output)
$ezhp_has_bg_images = false;
if ($ezhp_hero_mode === 'background') {
    foreach ($ezhp_images as $ezhp_img) {
        if (!empty($ezhp_img)) {
            $ezhp_has_bg_images = true;
            break;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Build Cache Key
|--------------------------------------------------------------------------
*/
$ezhp_cache_parts = [
    $ezhp_language,
    $ezhp_hero_mode,
    $ezhp_hero_wrap,
    $ezhp_hero_align,
    (string) $ezhp_hero_opacity,
    $ezhp_hero_color,
    $ezhp_hero_max,
];

foreach ($ezhp_images as $ezhp_img) {
    $ezhp_cache_parts[] = $ezhp_img;
}

foreach ($ezhp_links as $ezhp_link) {
    $ezhp_cache_parts[] = $ezhp_link;
}

$ezhp_cache_key = 'ezhp_summaries_' . md5(implode('|', $ezhp_cache_parts));

// Check cache
$ezhp_maybe_cached = get_transient($ezhp_cache_key);
if ($ezhp_maybe_cached !== false && !empty($ezhp_maybe_cached) && strpos($ezhp_maybe_cached, 'error') === false) {
    echo wp_kses($ezhp_maybe_cached, $ezhp_allowed_html);
    
    // Output background image script if needed
    if ($ezhp_has_bg_images) {
        ezhp_output_bg_script();
    }
    return;
}

/*
|--------------------------------------------------------------------------
| Fetch API Data
|--------------------------------------------------------------------------
*/
$ezhp_api_url = sprintf(
    'https://api.ezhoroscope.com/api/HoroscopeSummaries/%s?apikey=%s',
    rawurlencode($ezhp_language),
    rawurlencode($ezhp_api_key)
);

$ezhp_response = wp_remote_get($ezhp_api_url, [
    'timeout' => 20,
    'headers' => ['Accept' => 'application/json'],
]);

if (is_wp_error($ezhp_response)) {
    echo wp_kses('<div class="ez-horoscope-block-error">Unable to load horoscope summaries.</div>', $ezhp_allowed_html);
    return;
}

$ezhp_body = wp_remote_retrieve_body($ezhp_response);
$ezhp_data = json_decode($ezhp_body, true);

if (empty($ezhp_data) || !is_array($ezhp_data)) {
    echo wp_kses('<div class="ez-horoscope-block-error">No horoscope summaries available.</div>', $ezhp_allowed_html);
    return;
}

/*
|--------------------------------------------------------------------------
| Build Output
|--------------------------------------------------------------------------
*/
$ezhp_output = '<div class="ez-horoscope-block ez-horoscope-summaries">';

foreach ($ezhp_data as $ezhp_item) {
    if (empty($ezhp_item['zodiacSign']) || empty($ezhp_item['horoscopeText'])) {
        continue;
    }

    $ezhp_sign     = sanitize_text_field($ezhp_item['zodiacSign']);
    $ezhp_text     = wp_kses($ezhp_item['horoscopeText'], $ezhp_allowed_html);
    $ezhp_img_url  = $ezhp_images[$ezhp_sign] ?? '';
    $ezhp_link_url = $ezhp_links[$ezhp_sign] ?? '';

    $ezhp_output .= '<div class="ezhp-summary-item">';
    $ezhp_output .= '<section class="ez-hero">';
    
    // Background mode - use data attribute for JS to apply
    if (!empty($ezhp_img_url) && $ezhp_hero_mode === 'background') {
        $ezhp_rgb = ($ezhp_hero_color === 'white') ? '255,255,255' : '0,0,0';
        $ezhp_op  = max(0, min(100, $ezhp_hero_opacity)) / 100;
        
        $ezhp_output .= '<div class="ez-hero-bg-wrapper" data-bg="' . esc_attr($ezhp_img_url) . '" data-pos="' . esc_attr($ezhp_hero_align) . '">';
        $ezhp_output .= '<div class="ez-hero-overlay" style="position:absolute;inset:0;background-color:rgba(' . esc_attr($ezhp_rgb) . ',' . esc_attr($ezhp_op) . ');pointer-events:none;"></div>';
    }
    
    $ezhp_output .= '<div class="ez-hero-content">';
    $ezhp_output .= '<div class="ez-hero-text">';
    
    // Inline image
    if (!empty($ezhp_img_url) && $ezhp_hero_mode === 'inline') {
        $ezhp_float = 'display:block;margin:0 auto 1rem;';
        if ($ezhp_hero_wrap === 'left') {
            $ezhp_float = 'float:left;margin:0 1rem 1rem 0;';
        } elseif ($ezhp_hero_wrap === 'right') {
            $ezhp_float = 'float:right;margin:0 0 1rem 1rem;';
        }
        
        $ezhp_output .= '<div class="ez-daily-inline-image" style="max-width:' . esc_attr($ezhp_hero_max) . ';">';
        $ezhp_output .= '<img src="' . esc_url($ezhp_img_url) . '" alt="" style="' . esc_attr($ezhp_float) . 'border-radius:8px;max-width:100%;">';
        $ezhp_output .= '</div>';
    }
    
    // Horoscope text
    $ezhp_output .= $ezhp_text;
    
    // "More..." link (if defined)
    if (!empty($ezhp_link_url)) {
        $ezhp_output .= '<p class="ezhp-more-link"><a href="' . esc_url($ezhp_link_url) . '">' . esc_html($ezhp_more_text) . '</a></p>';
    }
    
    $ezhp_output .= '</div></div>';
    
    if (!empty($ezhp_img_url) && $ezhp_hero_mode === 'background') {
        $ezhp_output .= '</div>'; // close bg-wrapper
    }
    
    $ezhp_output .= '</section>';
    $ezhp_output .= '</div>';
}

$ezhp_output .= '</div>';

/*
|--------------------------------------------------------------------------
| Cache and Output
|--------------------------------------------------------------------------
*/
if (!empty($ezhp_output)) {
    set_transient($ezhp_cache_key, $ezhp_output, HOUR_IN_SECONDS);
}

echo wp_kses($ezhp_output, $ezhp_allowed_html);

// Output background image script if needed
if ($ezhp_has_bg_images) {
    ezhp_output_bg_script();
}

/*
|--------------------------------------------------------------------------
| Helper: Output Background Image Script
|--------------------------------------------------------------------------
*/
if (!function_exists('ezhp_output_bg_script')) {
    /**
     * Outputs the JavaScript for applying background images from data attributes.
     * This is a static script with no user input, so it's safe to output directly.
     */
    function ezhp_output_bg_script() {
        ?>
        <script>
        (function(){
            document.querySelectorAll(".ez-hero-bg-wrapper[data-bg]").forEach(function(ezhp_el){
                var ezhp_url = ezhp_el.getAttribute("data-bg");
                var ezhp_pos = ezhp_el.getAttribute("data-pos") || "center";
                if(ezhp_url){
                    ezhp_el.style.backgroundImage = "url(" + ezhp_url + ")";
                    ezhp_el.style.backgroundSize = "cover";
                    ezhp_el.style.backgroundPosition = ezhp_pos;
                    ezhp_el.style.minHeight = "300px";
                    ezhp_el.style.position = "relative";
                }
            });
        })();
        </script>
        <?php
    }
}