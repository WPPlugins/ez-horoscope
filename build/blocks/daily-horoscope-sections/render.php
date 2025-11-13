<?php
defined('ABSPATH') || exit;

// ─────────────────────────────
// Sanitize inputs
// ─────────────────────────────
$ezhp_sign     = sanitize_text_field($attributes['sign'] ?? 'aries');
$ezhp_section  = sanitize_text_field($attributes['section'] ?? 'guidance');
$ezhp_language = sanitize_text_field($attributes['language'] ?? 'en');
$ezhp_api_key  = sanitize_text_field(get_option('ezhp_horoscope_activation_guid', ''));

// ─────────────────────────────
// Build cache key (include all hero settings + section)
// ─────────────────────────────
$ezhp_cache_key = 'ezhp_daily_section_' . md5(
    $ezhp_sign . '_' .
    $ezhp_section . '_' .
    $ezhp_language . '_' .
    ($attributes['heroImageUrl'] ?? '') . '_' .
    ($attributes['heroImageDisplayMode'] ?? '') . '_' .
    ($attributes['heroImageAlignment'] ?? '') . '_' .
    ($attributes['heroImageTextWrap'] ?? '') . '_' .
    ($attributes['heroImageOverlayOpacity'] ?? '') . '_' .
    ($attributes['heroImageOverlayColor'] ?? '') . '_' .
    ($attributes['heroImageMaxWidth'] ?? '')
);

// ─────────────────────────────
// Try cached data first
// ─────────────────────────────
$ezhp_cached = get_transient($ezhp_cache_key);
if ($ezhp_cached && !str_contains($ezhp_cached, 'error')) {
    echo wp_kses_post($ezhp_cached);
    return;
}

// ─────────────────────────────
// Build API URL
// ─────────────────────────────
$ezhp_api_url = sprintf(
    'https://api.ezhoroscope.com/api/Horoscope/western-section?zodiacSign=%s&content=%s&apikey=%s&language=%s',
    rawurlencode($ezhp_sign),
    rawurlencode($ezhp_section),
    rawurlencode($ezhp_api_key),
    rawurlencode($ezhp_language)
);

// ─────────────────────────────
// Fetch API data
// ─────────────────────────────
$ezhp_response = wp_remote_get($ezhp_api_url, [
    'timeout' => 20,
    'headers' => ['Accept' => 'application/json'],
]);

if (is_wp_error($ezhp_response)) {
    echo '<div class="ez-horoscope-block-error">Unable to retrieve horoscope section at this time.</div>';
    return;
}

$ezhp_body = wp_remote_retrieve_body($ezhp_response);
$ezhp_data = json_decode($ezhp_body, true);

// ─────────────────────────────
// Validate API response
// ─────────────────────────────
if (empty($ezhp_data) || empty($ezhp_data['sectionHtml'])) {
    echo '<div class="ez-horoscope-block-error">No horoscope section available.</div>';
    return;
}

$ezhp_html = $ezhp_data['sectionHtml'];

// Remove API internal background
$ezhp_html = preg_replace(
    '/<div\s+class="eztype-flexbox-background[^"]*"[^>]*><\/div>/i',
    '',
    $ezhp_html,
    1
);

// Wrap the section HTML inside our hero wrapper
$ezhp_html = '
<section class="ez-hero">
    <div class="ez-hero-content">
        <div class="ez-hero-text">
            ' . $ezhp_html . '
        </div>
    </div>
</section>
';



// ─────────────────────────────
// HERO IMAGE CONFIG
// ─────────────────────────────
$ezhp_hero_url      = $attributes['heroImageUrl'] ?? '';
$ezhp_hero_mode     = $attributes['heroImageDisplayMode'] ?? 'background';
$ezhp_hero_align    = $attributes['heroImageAlignment'] ?? 'center';
$ezhp_hero_wrap     = $attributes['heroImageTextWrap'] ?? 'none';
$ezhp_hero_alt      = esc_attr($attributes['heroImageAlt'] ?? '');
$ezhp_overlay_opacity = isset($attributes['heroImageOverlayOpacity'])
    ? floatval($attributes['heroImageOverlayOpacity'])
    : 50;
$ezhp_overlay_color = ($attributes['heroImageOverlayColor'] ?? 'black') === 'white'
    ? '255,255,255'
    : '0,0,0';

// ─────────────────────────────
// HERO: BACKGROUND MODE
// ─────────────────────────────
if ($ezhp_hero_mode === 'background' && !empty($ezhp_hero_url)) {

    $ezhp_style  = "background-image:url('" . esc_url($ezhp_hero_url) . "');";
    $ezhp_style .= "background-size:cover;background-repeat:no-repeat;background-position:" . esc_attr($ezhp_hero_align) . ";";
    $ezhp_style .= "display:block;min-height:300px;position:relative;";

    // Inject background style
    $ezhp_html = preg_replace(
        '/(<section[^>]*class="[^"]*\bez-hero\b[^"]*"[^>]*)(>)/is',
        '$1 style="' . $ezhp_style . '"$2',
        $ezhp_html,
        1
    );

    // Overlay
    if ($ezhp_overlay_opacity > 0) {
        $ezhp_opacity_css = $ezhp_overlay_opacity / 100;
        $ezhp_overlay_class = ($attributes['heroImageOverlayColor'] ?? 'black') === 'white'
            ? 'ez-hero-overlay light'
            : 'ez-hero-overlay dark';

        $ezhp_overlay_style = sprintf(
            'background-color:rgba(%s,%.2f);opacity:1;position:absolute;top:0;left:0;right:0;bottom:0;pointer-events:none;',
            $ezhp_overlay_color,
            $ezhp_opacity_css
        );

        $ezhp_overlay_html = '<div class="' . esc_attr($ezhp_overlay_class) . '" style="' . esc_attr($ezhp_overlay_style) . '"></div>';

        $ezhp_html = preg_replace(
            '/(<div\s+class="ez-hero-content">)/i',
            $ezhp_overlay_html . '$1',
            $ezhp_html,
            1
        );
    }
}

// ─────────────────────────────
// HERO: INLINE MODE
// ─────────────────────────────
if ($ezhp_hero_mode === 'inline' && !empty($ezhp_hero_url)) {

    $ezhp_float_style = match ($ezhp_hero_wrap) {
        'left'  => 'float:left;margin:0 1rem 1rem 0;',
        'right' => 'float:right;margin:0 0 1rem 1rem;',
        default => 'display:block;margin:0 auto 1rem auto;',
    };

    $ezhp_inline_html  = '<div class="ez-daily-inline-image" style="position:relative;">';
    $ezhp_inline_html .= '<img src="' . esc_url($ezhp_hero_url) . '" alt="' . $ezhp_hero_alt . '" ';
    $ezhp_inline_html .= 'style="' . esc_attr($ezhp_float_style) . 'max-width:' . esc_attr($attributes['heroImageMaxWidth'] ?? '40%') . ';border-radius:8px;">';

    $ezhp_inline_html .= '<div class="ez-hero-overlay" style="position:absolute;inset:0;';
    $ezhp_inline_html .= 'background-color:rgba(' . $ezhp_overlay_color . ',' . ($ezhp_overlay_opacity / 100) . ');';
    $ezhp_inline_html .= 'border-radius:8px;pointer-events:none;"></div>';
    $ezhp_inline_html .= '</div>';

    // Add marker to disable flex layout
    $ezhp_html = preg_replace(
        '/(<section[^>]*class="[^"]*\bez-hero\b[^"]*"[^>]*)(>)/i',
        '$1 has-inline-image$2',
        $ezhp_html,
        1
    );

    // Inject inline image after .ez-hero-text
    $ezhp_html = preg_replace(
        '/(<div\s+class="ez-hero-text">)/i',
        '$1' . $ezhp_inline_html,
        $ezhp_html,
        1
    );
}

// ─────────────────────────────
// Wrap Output
// ─────────────────────────────
$ezhp_output  = '<div class="ez-horoscope-block">';
$ezhp_output .= $ezhp_html;
$ezhp_output .= '</div>';

// Cache if valid
if (!empty($ezhp_html) && !str_contains($ezhp_html, 'error')) {
    set_transient($ezhp_cache_key, $ezhp_output, HOUR_IN_SECONDS);
}

echo wp_kses_post($ezhp_output);
