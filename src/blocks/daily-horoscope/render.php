<?php

defined( 'ABSPATH' ) || exit;
// Track block usage (first render only)
if ( function_exists( 'ezhp_track_block_usage' ) ) {
    ezhp_track_block_usage( 'daily-horoscope', $attributes );
}
// 🔹 Sanitize inputs
$ezhp_sign = sanitize_text_field( $attributes['sign'] ?? 'aries' );
$ezhp_language = sanitize_text_field( $attributes['language'] ?? 'en' );
$ezhp_api_key = sanitize_text_field( get_option( 'ezhp_horoscope_activation_guid', '' ) );
// 🔹 Build cache key — include hero attributes to bust cache when changed
$ezhp_cache_key = 'ezhp_daily_' . md5( $ezhp_sign . '_' . $ezhp_language . '_' . ($attributes['heroImageUrl'] ?? '') . '_' . ($attributes['heroImageDisplayMode'] ?? '') . '_' . ($attributes['heroImageAlignment'] ?? '') . '_' . ($attributes['heroImageTextWrap'] ?? '') . '_' . ($attributes['heroImageOverlayOpacity'] ?? '') . '_' . ($attributes['heroImageOverlayColor'] ?? '') . '_' . ($attributes['heroImageMaxWidth'] ?? '') . '_' . ($attributes['suppressHeading'] ?? '') . '_' . ($attributes['suppressPromotionalContent'] ?? '') );
// 🔹 Try cached data first (after key built with all hero settings)
$ezhp_cached = get_transient( $ezhp_cache_key );
if ( $ezhp_cached && !str_contains( $ezhp_cached, 'error' ) ) {
    echo wp_kses_post( $ezhp_cached );
    return;
}
// 🔹 Build API URL
$ezhp_api_url = sprintf(
    'https://api.ezhoroscope.com/api/Horoscope/western-daily?zodiacSign=%s&apikey=%s&language=%s',
    rawurlencode( $ezhp_sign ),
    rawurlencode( $ezhp_api_key ),
    rawurlencode( $ezhp_language )
);
// 🔹 Fetch API data
$ezhp_response = wp_remote_get( $ezhp_api_url, [
    'timeout' => 20,
    'headers' => [
        'Accept' => 'application/json',
    ],
] );
if ( is_wp_error( $ezhp_response ) ) {
    echo '<div class="ez-horoscope-block-error">' . esc_html__( 'Unable to retrieve horoscope at this time.', 'ez-horoscope' ) . '</div>';
    return;
}
$ezhp_body = wp_remote_retrieve_body( $ezhp_response );
$ezhp_data = json_decode( $ezhp_body, true );
// 🔹 Graceful fallback if API response invalid
if ( empty( $ezhp_data ) || !isset( $ezhp_data['horoscopeText'] ) ) {
    echo '<div class="ez-horoscope-block-error">' . esc_html__( 'No horoscope data available for today.', 'ez-horoscope' ) . '</div>';
    return;
}
// ─────────────────────────────
// HERO IMAGE CONFIG
// ─────────────────────────────
$ezhp_hero_url = $attributes['heroImageUrl'] ?? '';
$ezhp_hero_mode = $attributes['heroImageDisplayMode'] ?? 'background';
$ezhp_hero_align = $attributes['heroImageAlignment'] ?? 'center';
$ezhp_hero_wrap = $attributes['heroImageTextWrap'] ?? 'none';
$ezhp_hero_overlay = $attributes['heroImageOverlay'] ?? 'none';
$ezhp_hero_alt = esc_attr( $attributes['heroImageAlt'] ?? '' );
$ezhp_html = $ezhp_data['horoscopeText'];
if ( isset( $ezhp_data['horoscopeText'] ) ) {
    if ( $ezhp_hero_mode === 'background' ) {
        // Build background CSS
        $ezhp_style = "background-image:url('" . esc_url( $ezhp_hero_url ) . "');";
        $ezhp_style .= "background-size:cover;background-repeat:no-repeat;background-position:" . esc_attr( $ezhp_hero_align ) . ";";
        $ezhp_style .= "display:block;min-height:300px;position:relative;";
        // Inject style into .ez-hero
        $ezhp_html = preg_replace(
            '/(<section[^>]*class="[^"]*\\bez-hero\\b[^"]*"[^>]*)(>)/is',
            '$1 style="' . $ezhp_style . '"$2',
            $ezhp_html,
            1
        );
        // Overlay logic
        $ezhp_overlay_opacity = ( isset( $attributes['heroImageOverlayOpacity'] ) ? floatval( $attributes['heroImageOverlayOpacity'] ) : 50 );
        $ezhp_overlay_opacity = max( 0, min( 100, $ezhp_overlay_opacity ) );
        if ( $ezhp_overlay_opacity > 0 ) {
            $ezhp_opacity_css = $ezhp_overlay_opacity / 100;
            $ezhp_overlay_color = ( ($attributes['heroImageOverlayColor'] ?? 'black') === 'white' ? '255,255,255' : '0,0,0' );
            $ezhp_overlay_class = ( ($attributes['heroImageOverlayColor'] ?? 'black') === 'white' ? 'ez-hero-overlay light' : 'ez-hero-overlay dark' );
            $ezhp_overlay_style = sprintf( 'background-color:rgba(%s,%.2f);opacity:1;position:absolute;top:0;left:0;right:0;bottom:0;pointer-events:none;', $ezhp_overlay_color, $ezhp_opacity_css );
            $ezhp_overlay_html = '<div class="' . esc_attr( $ezhp_overlay_class ) . '" style="' . esc_attr( $ezhp_overlay_style ) . '"></div>';
            // Insert overlay before content
            $ezhp_html = preg_replace(
                '/(<div\\s+class="ez-hero-content">)/i',
                $ezhp_overlay_html . '$1',
                $ezhp_html,
                1
            );
        }
    } elseif ( $ezhp_hero_mode === 'inline' ) {
        // Determine float/margin
        $ezhp_float_style = match ($ezhp_hero_wrap) {
            'left' => 'float:left;margin:0 1rem 1rem 0;',
            'right' => 'float:right;margin:0 0 1rem 1rem;',
            default => 'display:block;margin:0 auto 1rem auto;',
        };
        $ezhp_hero_max_width = $attributes['heroImageMaxWidth'] ?? '40%';
        $ezhp_inline_html = '<div class="ez-daily-inline-image" style="position:relative;">';
        $ezhp_inline_html .= '<img src="' . esc_url( $ezhp_hero_url ) . '" alt="' . $ezhp_hero_alt . '" ';
        $ezhp_inline_html .= 'style="' . esc_attr( $ezhp_float_style ) . 'max-width:' . esc_attr( $ezhp_hero_max_width ) . ';border-radius:8px;">';
        $ezhp_inline_html .= '<div class="ez-hero-overlay" style="position:absolute;inset:0;';
        $ezhp_inline_html .= 'background-color:rgba(' . (( ($attributes['heroImageOverlayColor'] ?? 'black') === 'white' ? '255,255,255' : '0,0,0' )) . ',' . ($attributes['heroImageOverlayOpacity'] ?? 50) / 100 . ');border-radius:8px;pointer-events:none;"></div>';
        $ezhp_inline_html .= '</div>';
        // ✅ Add marker class so CSS disables flex when inline mode active
        $ezhp_html = preg_replace(
            '/(<section[^>]*class="[^"]*\\bez-hero\\b[^"]*"[^>]*)(>)/i',
            '$1 has-inline-image$2',
            $ezhp_html,
            1
        );
        // Inject inline image after the <div class="ez-hero-text">
        $ezhp_html = preg_replace(
            '/(<div\\s+class="ez-hero-text">)/i',
            '$1' . $ezhp_inline_html,
            $ezhp_html,
            1
        );
    }
}
// ─────────────────────────────
// H1 suppression
// ─────────────────────────────
if ( !empty( $attributes['suppressHeading'] ) && $attributes['suppressHeading'] ) {
    $ezhp_html = preg_replace( '/<h1\\b[^>]*>.*?<\\/h1>/is', '', $ezhp_html );
}
// ─────────────────────────────
// Wrap & output safely
// ─────────────────────────────
$ezhp_output = '<div class="ez-horoscope-block">';
$ezhp_output .= $ezhp_html;
$ezhp_output .= '</div>';
// 🔹 Only cache successful, non-error responses
if ( !empty( $ezhp_html ) && !str_contains( $ezhp_html, 'error' ) ) {
    set_transient( $ezhp_cache_key, $ezhp_output, HOUR_IN_SECONDS );
}
echo wp_kses_post( $ezhp_output );