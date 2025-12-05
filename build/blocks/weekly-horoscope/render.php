<?php
defined('ABSPATH') || exit;

// Track block usage (first render only)
if (function_exists('ezhp_track_block_usage')) {
    ezhp_track_block_usage('weekly-horoscope', $attributes);
}

$ezhp_sign = sanitize_text_field($attributes['sign'] ?? 'aries');
$ezhp_language = sanitize_text_field($attributes['language'] ?? 'en');
$ezhp_api_key  = sanitize_text_field(get_option('ezhp_horoscope_activation_guid', ''));

// RTL language detection
$ezhp_rtl_languages = ['ar', 'he', 'fa', 'ur', 'ps', 'sd', 'yi', 'ku', 'dv', 'ug', 'arc', 'azb', 'ckb', 'mzn', 'pnb', 'ks', 'glk', 'bal', 'bqi', 'luz', 'gbz', 'khw', 'lrc', 'prd', 'sdh', 'skr'];
$ezhp_lang_base = strtolower(explode('-', $ezhp_language)[0]); // Handle variants like ar-SA, he-IL
$ezhp_is_rtl = in_array($ezhp_lang_base, $ezhp_rtl_languages, true);

$ezhp_api_url = sprintf(
    'https://api.ezhoroscope.com/api/Horoscope/western-weekly?zodiacSign=%s&apikey=%s&language=%s',
    rawurlencode($ezhp_sign),
    rawurlencode($ezhp_api_key),
    rawurlencode($ezhp_language)
);

// Build unique transient key (include sign, language, and heading toggle)
$ezhp_cache_key = 'ezhp_weekly_' . md5(
    $ezhp_sign . '_' .
    $ezhp_language . '_' .
    ($attributes['suppressHeading'] ?? '')
);

// Try to load cached data first
$ezhp_cached_body = get_transient($ezhp_cache_key);

if (false === $ezhp_cached_body) {
    // Fetch fresh data from API
    $ezhp_response = wp_remote_get($ezhp_api_url, [
        'timeout' => 20,
        'headers' => ['Accept' => 'application/json'],
    ]);

    if (is_wp_error($ezhp_response)) {
        return '<div class="ez-horoscope-block-error">' .
            esc_html__('Unable to retrieve horoscope at this time. Please contact EZ Horoscope support if this problem persists.', 'ez-horoscope') .
            '</div>';
    }

    $ezhp_body = wp_remote_retrieve_body($ezhp_response);

    // Only cache if body doesn't contain "error"
    if (stripos($ezhp_body, 'error') === false && ! empty($ezhp_body)) {
        set_transient($ezhp_cache_key, $ezhp_body, HOUR_IN_SECONDS);
    }
} else {
    // Use cached response
    $ezhp_body = $ezhp_cached_body;
}


if (is_wp_error($ezhp_response)) {
    return '<div class="ez-horoscope-block-error">' .
        esc_html__('Unable to retrieve horoscope at this time.', 'ez-horoscope') .
        '</div>';
}

// Ensure $ezhp_body exists and is decoded properly
if (empty($ezhp_body)) {
    return '<div class="ez-horoscope-block-error">' .
        esc_html__('Empty response from horoscope API.', 'ez-horoscope') .
        '</div>';
}

$ezhp_data = json_decode($ezhp_body, true);

// Validate decoded structure
if (! is_array($ezhp_data) || ! isset($ezhp_data['horoscopeText']) || empty($ezhp_data['horoscopeText'])) {
    // Delete bad cache so next request fetches fresh data
    delete_transient($ezhp_cache_key);

    return '<div class="ez-horoscope-block-error">' .
        esc_html__('Unable to decode horoscope data. Retrying later.', 'ez-horoscope') .
        '</div>';
}

// Inject hero image configuration before processing headings.
$ezhp_hero_url      = $attributes['heroImageUrl'] ?? '';
$ezhp_hero_mode     = $attributes['heroImageDisplayMode'] ?? 'background';
$ezhp_hero_align    = $attributes['heroImageAlignment'] ?? 'center';
$ezhp_hero_wrap     = $attributes['heroImageTextWrap'] ?? 'none';
$ezhp_hero_overlay  = $attributes['heroImageOverlay'] ?? 'none';
$ezhp_hero_alt      = esc_attr($attributes['heroImageAlt'] ?? '');

// If the API response contains the .ez-hero section and a hero image is set, inject style or image
if (!empty($ezhp_hero_url) && isset($ezhp_data['horoscopeText'])) {

    $ezhp_html = $ezhp_data['horoscopeText'];

    // Handle weekly horoscope layout (<section class="eztype-flexbox-section">)
    if (strpos($ezhp_html, 'eztype-flexbox-section') !== false) {

        if ($ezhp_hero_mode === 'background' && !empty($ezhp_hero_url)) {

            // Remove any existing eztype-flexbox-background div (replace it dynamically)
            $ezhp_html = preg_replace(
                '/<div[^>]*class="eztype-flexbox-background[^>]*>.*?<\/div>/is',
                '',
                $ezhp_html
            );

            // Build the inline background style safely
            $ezhp_bg_url   = esc_url($ezhp_hero_url);
            $ezhp_bg_align = esc_attr($ezhp_hero_align);
            $ezhp_style    = "background-image: url('{$ezhp_bg_url}'); "
                . "background-size: cover; background-repeat: no-repeat; "
                . "background-position: {$ezhp_bg_align}; display:block; position:relative;";

            // Inject style attribute into .eztype-flexbox-item (id may appear before or after class)
            $ezhp_html = preg_replace_callback(
                '/<div([^>]*\bclass="[^"]*eztype-flexbox-item[^"]*"[^>]*\bid="weekly-week-ahead"[^>]*)>/i',
                function ($ezhp_match) use ($ezhp_style) {
                    if (strpos($ezhp_match[1], 'style=') !== false) {
                        // Append to existing style attribute (no esc_attr – already sanitized)
                        return '<div' . preg_replace(
                            '/style="([^"]*)"/i',
                            'style="$1 ' . $ezhp_style . '"',
                            $ezhp_match[1]
                        ) . '>';
                    } else {
                        // Insert new style attribute (no esc_attr – already sanitized)
                        return '<div' . $ezhp_match[1] . ' style="' . $ezhp_style . '">';
                    }
                },
                $ezhp_html,
                1
            );


            // Add overlay div
            $ezhp_overlay_opacity = isset($attributes['heroImageOverlayOpacity'])
                ? floatval($attributes['heroImageOverlayOpacity'])
                : 50;
            $ezhp_overlay_opacity = max(0, min(100, $ezhp_overlay_opacity));

            if ($ezhp_overlay_opacity > 0) {
                $ezhp_opacity_css   = $ezhp_overlay_opacity / 100;
                $ezhp_overlay_color = (isset($attributes['heroImageOverlayColor']) && $attributes['heroImageOverlayColor'] === 'white')
                    ? '255,255,255'
                    : '0,0,0';
                $ezhp_overlay_class = ($attributes['heroImageOverlayColor'] === 'white')
                    ? 'ez-weekly-overlay light'
                    : 'ez-weekly-overlay dark';
                $ezhp_overlay_style = sprintf(
                    '--ezhp-overlay-opacity: %.2f; background-color: rgba(%s, var(--ezhp-overlay-opacity)); opacity:1;',
                    $ezhp_opacity_css,
                    $ezhp_overlay_color
                );


                $ezhp_overlay_html = '<div class="' . esc_attr($ezhp_overlay_class) . '" data-opacity="' . intval($ezhp_overlay_opacity) . '" style="' . esc_attr($ezhp_overlay_style) . '"></div>';


                // Insert overlay immediately *before* the content container
                $ezhp_html = preg_replace(
                    '/(<div[^>]*class="eztype-flexbox-content"[^>]*>)/i',
                    $ezhp_overlay_html . '$1',
                    $ezhp_html,
                    1
                );
            }
        } elseif ($ezhp_hero_mode === 'inline' && !empty($ezhp_hero_url)) {
            // Determine float and margin style based on wrap setting
            // RTL-aware: swap left/right for RTL languages
            $ezhp_float_style = '';
            if ($ezhp_hero_wrap === 'left') {
                $ezhp_float_style = $ezhp_is_rtl
                    ? 'float:right;margin:0 0 1rem 1rem;'
                    : 'float:left;margin:0 1rem 1rem 0;';
            } elseif ($ezhp_hero_wrap === 'right') {
                $ezhp_float_style = $ezhp_is_rtl
                    ? 'float:left;margin:0 1rem 1rem 0;'
                    : 'float:right;margin:0 0 1rem 1rem;';
            } else {
                $ezhp_float_style = 'display:block;margin:0 auto 1rem auto;';
            }

            // Apply max-width from attribute
            $ezhp_hero_max_width = $attributes['heroImageMaxWidth'] ?? '40%';

            // Build the image container and overlay
            $ezhp_inline_html  = '<div class="ez-weekly-inline-image" style="position:relative;">';
            $ezhp_inline_html .= '<img src="' . esc_url($ezhp_hero_url) . '" alt="' . $ezhp_hero_alt . '" ';
            $ezhp_inline_html .= 'style="' . esc_attr($ezhp_float_style) . 'max-width:' . esc_attr($ezhp_hero_max_width) . ';border-radius:8px;">';
            $ezhp_inline_html .= '<div class="ez-weekly-overlay" style="position:absolute;inset:0;';
            $ezhp_inline_html .= 'background-color:rgba(' . (($attributes['heroImageOverlayColor'] === 'white') ? '255,255,255' : '0,0,0') . ',';
            $ezhp_inline_html .= (($attributes['heroImageOverlayOpacity'] ?? 50) / 100) . ');border-radius:8px;pointer-events:none;"></div>';
            $ezhp_inline_html .= '</div>';

            // Insert inline image inside the content area before first paragraph
            $ezhp_html = preg_replace(
                '/(<div[^>]*class="eztype-flexbox-content"[^>]*>)/i',
                '$1' . $ezhp_inline_html,
                $ezhp_html,
                1
            );
        }
    }


    if ($ezhp_hero_mode === 'background') {
        // Build background CSS
        $ezhp_style  = "background-image:url('" . esc_url($ezhp_hero_url) . "');";
        $ezhp_style .= "background-size:cover;background-repeat:no-repeat;background-position:" . esc_attr($ezhp_hero_align) . ";";
        $ezhp_style .= "display:block;min-height:300px;";

        // Inject inline background CSS into existing <section class="ez-hero">
        $ezhp_html = preg_replace(
            '/(<section[^>]*class="ez-hero"[^>]*)(>)/is',
            '$1 style="' . $ezhp_style . '"$2',
            $ezhp_html,
            1
        );

        // Optional overlay div
        // Add overlay div – identical logic to daily version
        $ezhp_overlay_opacity = isset($attributes['heroImageOverlayOpacity'])
            ? floatval($attributes['heroImageOverlayOpacity'])
            : 50;

        $ezhp_overlay_opacity = max(0, min(100, $ezhp_overlay_opacity));
        if ($ezhp_overlay_opacity > 0) {
            $ezhp_opacity_css = $ezhp_overlay_opacity / 100;

            // Determine overlay tint (black or white)
            $ezhp_overlay_color = (isset($attributes['heroImageOverlayColor']) && $attributes['heroImageOverlayColor'] === 'white')
                ? '255,255,255'
                : '0,0,0';

            // Build complete overlay style (color + opacity)
            $ezhp_overlay_class = ($attributes['heroImageOverlayColor'] === 'white') ? 'ez-weekly-overlay light' : 'ez-weekly-overlay dark';
            $ezhp_overlay_style = sprintf('background-color:rgba(%s,%.2f); opacity:1;', $ezhp_overlay_color, $ezhp_opacity_css);

            // Ensure overlay fills hero area fully
            $ezhp_overlay_style .= ' position:absolute; top:0; left:0; right:0; bottom:0; pointer-events:none;';

            // Build overlay div
            $ezhp_overlay_html = '<div class="' . esc_attr($ezhp_overlay_class) . '" style="' . $ezhp_overlay_style . '"></div>';


            // Inject overlay div before the content container, same pattern as daily
            $ezhp_html = preg_replace(
                '/(<div\s+class="eztype-flexbox-content">)/i',
                $ezhp_overlay_html . '$1',
                $ezhp_html,
                1
            );
        }
    } elseif ($ezhp_hero_mode === 'inline') {
        // Insert inline image into .ez-hero-content
        // RTL-aware: swap left/right for RTL languages
        $ezhp_float_style = '';
        if ($ezhp_hero_wrap === 'left') {
            $ezhp_float_style = $ezhp_is_rtl
                ? 'float:right;margin:0 0 1rem 1rem;'
                : 'float:left;margin:0 1rem 1rem 0;';
        } elseif ($ezhp_hero_wrap === 'right') {
            $ezhp_float_style = $ezhp_is_rtl
                ? 'float:left;margin:0 1rem 1rem 0;'
                : 'float:right;margin:0 0 1rem 1rem;';
        } else {
            $ezhp_float_style = 'display:block;margin:0 auto 1rem auto;';
        }

        $ezhp_hero_max_width = $attributes['heroImageMaxWidth'] ?? '40%';
        $ezhp_img_tag = '<img src="' . esc_url($ezhp_hero_url) . '" alt="' . $ezhp_hero_alt . '" style="' . esc_attr($ezhp_float_style) . 'max-width:' . esc_attr($ezhp_hero_max_width) . ';border-radius:6px;">';

        $ezhp_html = preg_replace(
            '/(<div\s+class="ez-hero-text">)/i',
            '$1' . $ezhp_img_tag,
            $ezhp_html,
            1
        );
    }

    $ezhp_data['horoscopeText'] = $ezhp_html;
}



// Optionally suppress <h1> heading if requested.
$ezhp_suppress_heading = ! empty($attributes['suppressHeading']) && $attributes['suppressHeading'];

if ($ezhp_suppress_heading && isset($ezhp_data['horoscopeText'])) {
    // Remove heading tags (<h1> or <h2 class="eztype-flexbox-heading">)
    $ezhp_data['horoscopeText'] = preg_replace(
        '/<(h1|h2)\b[^>]*class="[^"]*\beztype-flexbox-heading\b[^"]*"[^>]*>.*?<\/\1>/is',
        '',
        $ezhp_data['horoscopeText']
    );
}

if (isset($ezhp_data['horoscopeText']) && ! empty($ezhp_data['horoscopeText'])) {
    // Skip wp_kses here – rgba() styles are safe and will be preserved.
    $ezhp_horoscope_text = $ezhp_data['horoscopeText'];
} else {
    $ezhp_horoscope_text = esc_html__('No horoscope data available for this week.', 'ez-horoscope');
}

// Build block HTML with RTL support
$ezhp_dir_attr = $ezhp_is_rtl ? ' dir="rtl"' : '';
$ezhp_rtl_class = $ezhp_is_rtl ? ' ez-horoscope-rtl' : '';

$ezhp_output  = '<div class="ez-horoscope-block' . $ezhp_rtl_class . '"' . $ezhp_dir_attr . ' data-language="' . esc_attr($ezhp_language) . '">';
$ezhp_output .= $ezhp_horoscope_text;
$ezhp_output .= '</div>';

// Output safely – PHPCS compliant.
echo wp_kses_post($ezhp_output);