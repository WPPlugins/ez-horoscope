<?php
/**
 * REST API endpoint for Birth Chart generation
 *
 * @package EZHoroscope
 */

defined('ABSPATH') || exit;

add_action('rest_api_init', function () {
    register_rest_route('ezhp/v1', '/birth-chart', [
        'methods'             => 'POST',
        'callback'            => 'ezhp_rest_birth_chart',
        'permission_callback' => '__return_true',
    ]);
});

// Add no-cache headers to birth chart responses
add_filter('rest_post_dispatch', function ($response, $server, $request) {
    if ($request->get_route() === '/ezhp/v1/birth-chart') {
        $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', '0');
    }
    return $response;
}, 10, 3);

/**
 * Turn a browser request into the payload the API expects.
 *
 * @param mixed $ezhp_body Decoded JSON body.
 * @return array Payload, or an array with an 'error' message.
 */
if ( ! function_exists( 'ezhp_birth_chart_payload' ) ) {
function ezhp_birth_chart_payload( $ezhp_body ) {

    $ezhp_body = is_array( $ezhp_body ) ? $ezhp_body : [];

    $ezhp_location = isset($ezhp_body['location']) ? sanitize_text_field($ezhp_body['location']) : '';
    $ezhp_datetime = isset($ezhp_body['birthDateTimeLocal']) ? sanitize_text_field($ezhp_body['birthDateTimeLocal']) : '';
    $ezhp_language = isset($ezhp_body['language']) ? sanitize_text_field($ezhp_body['language']) : 'en';
    $ezhp_house_system = isset($ezhp_body['houseSystem']) ? sanitize_text_field($ezhp_body['houseSystem']) : 'placidus';
    $ezhp_include_transits = isset($ezhp_body['includeTransits']) ? (bool) $ezhp_body['includeTransits'] : true;
    $ezhp_transit_datetime = isset($ezhp_body['transitDateTime']) ? sanitize_text_field($ezhp_body['transitDateTime']) : '';
    $ezhp_style    = isset($ezhp_body['styleSettings']) && is_array($ezhp_body['styleSettings']) ? $ezhp_body['styleSettings'] : [];

    if (empty($ezhp_location)) {
        return [
            'error' => 'Location is required.',
        ];
    }

    if (empty($ezhp_datetime)) {
        return [
            'error' => 'Birth date and time is required.',
        ];
    }

    // Format datetime for API - DO NOT append 'Z' as this is LOCAL time
    // The API will convert to UTC based on the location's timezone
    // Input: 2025-11-26T16:52 -> Output: 2025-11-26T16:52:00
    $ezhp_datetime_formatted = $ezhp_datetime;
    if (strlen($ezhp_datetime) === 16) {
        // datetime-local format without seconds - just add seconds
        $ezhp_datetime_formatted = $ezhp_datetime . ':00';
    } elseif (strlen($ezhp_datetime) === 19) {
        // Has seconds already, use as-is
        $ezhp_datetime_formatted = $ezhp_datetime;
    } elseif (substr($ezhp_datetime, -1) === 'Z') {
        // Strip the Z suffix if present - we want local time, not UTC
        $ezhp_datetime_formatted = substr($ezhp_datetime, 0, -1);
        // Also strip milliseconds if present (e.g., .000Z -> remove .000)
        if (preg_match('/\.\d{3}$/', $ezhp_datetime_formatted)) {
            $ezhp_datetime_formatted = substr($ezhp_datetime_formatted, 0, -4);
        }
    }
    // Do NOT append 'Z' - the time is local to the birth location

    // Build the payload for the external API
    $ezhp_payload = [
        'location'           => $ezhp_location,
        'birthDateTimeLocal' => $ezhp_datetime_formatted,
        'language'           => $ezhp_language,
        'houseSystem'        => $ezhp_house_system,
        'includeTransits'    => $ezhp_include_transits,
        'styleSettings'      => ezhp_sanitize_style_settings($ezhp_style),
    ];

    // Only include transitDateTime if provided
    if (!empty($ezhp_transit_datetime)) {
        $ezhp_payload['transitDateTime'] = $ezhp_transit_datetime;
    }

    return $ezhp_payload;
}
}

/**
 * Send a payload to one of the birth chart API endpoints.
 *
 * @param string $ezhp_endpoint Endpoint name.
 * @param array  $ezhp_payload  Payload from ezhp_birth_chart_payload().
 * @param string $ezhp_type     Expected content type.
 * @return array 'body' with the raw response, or 'error' with a message.
 */
if ( ! function_exists( 'ezhp_birth_chart_api_request' ) ) {
function ezhp_birth_chart_api_request( $ezhp_endpoint, $ezhp_payload, $ezhp_type ) {

    $ezhp_api_key = sanitize_text_field(get_option('ezhp_horoscope_activation_guid', ''));

    $ezhp_api_url = 'https://api.ezhoroscope.com/astrology/birth-chart-image/' . $ezhp_endpoint . '?apikey=' . rawurlencode($ezhp_api_key);

    // Debug logging (enable WP_DEBUG and WP_DEBUG_LOG in wp-config.php to see)
    if (defined('WP_DEBUG') && WP_DEBUG) {
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
        error_log('EZHP Birth Chart - Payload: ' . wp_json_encode($ezhp_payload));
    }

    // A busy API can take about 27 seconds to answer
    $ezhp_response = wp_remote_post($ezhp_api_url, [
        'timeout' => 35,
        'headers' => [
            'Content-Type' => 'application/json',
            'Accept'       => $ezhp_type . ', application/json',
        ],
        'body'    => wp_json_encode($ezhp_payload),
    ]);

    if (is_wp_error($ezhp_response)) {
        return [ 'error' => 'Error contacting API.' ];
    }

    $ezhp_status_code = (int) wp_remote_retrieve_response_code($ezhp_response);
    $ezhp_response_body = wp_remote_retrieve_body($ezhp_response);

    if ($ezhp_status_code < 200 || $ezhp_status_code >= 300) {
        $ezhp_error_data = json_decode($ezhp_response_body, true);
        $ezhp_error_msg  = is_array($ezhp_error_data) && isset($ezhp_error_data['error']) && is_string($ezhp_error_data['error'])
            ? sanitize_text_field($ezhp_error_data['error'])
            : '';
        if ('' === $ezhp_error_msg) {
            $ezhp_error_msg = 400 === $ezhp_status_code ? 'Invalid request.' : 'API returned status code: ' . $ezhp_status_code;
        }
        return [ 'error' => $ezhp_error_msg ];
    }

    if (false === strpos((string) wp_remote_retrieve_header($ezhp_response, 'content-type'), $ezhp_type)) {
        return [ 'error' => 'Unexpected response from API.' ];
    }

    return [ 'body' => $ezhp_response_body ];
}
}

/**
 * Handle birth chart API request
 *
 * @param WP_REST_Request $ezhp_request The REST request object.
 * @return array Response with image and table data, or error.
 */
function ezhp_rest_birth_chart( WP_REST_Request $ezhp_request ) {

    $ezhp_payload = ezhp_birth_chart_payload($ezhp_request->get_json_params());
    if (isset($ezhp_payload['error'])) {
        return $ezhp_payload;
    }

    $ezhp_result = ezhp_birth_chart_api_request('by-location-styled-json', $ezhp_payload, 'application/json');
    if (isset($ezhp_result['error'])) {
        return $ezhp_result;
    }

    $ezhp_data = ezhp_birth_chart_sanitize_response(json_decode($ezhp_result['body'], true));

    return $ezhp_data ? $ezhp_data : [ 'error' => 'Unexpected response from API.' ];
}

/**
 * Get a sanitized string from an API array.
 *
 * @param mixed  $ezhp_source Array to read.
 * @param string $ezhp_key    Key to read.
 * @return string Sanitized text, or an empty string.
 */
if ( ! function_exists( 'ezhp_birth_chart_text' ) ) {
function ezhp_birth_chart_text( $ezhp_source, $ezhp_key ) {
    return is_array($ezhp_source) && isset($ezhp_source[$ezhp_key]) && is_scalar($ezhp_source[$ezhp_key])
        ? sanitize_text_field((string) $ezhp_source[$ezhp_key])
        : '';
}
}

/**
 * Validate the API response and keep only known, sanitized fields.
 *
 * @param mixed $ezhp_data Decoded API response.
 * @return array|null Clean data, or null if the response cannot be used.
 */
if ( ! function_exists( 'ezhp_birth_chart_sanitize_response' ) ) {
function ezhp_birth_chart_sanitize_response( $ezhp_data ) {

    // The image must be a real base64 PNG
    $ezhp_prefix = 'data:image/png;base64,';
    if (!is_array($ezhp_data) || !isset($ezhp_data['image']) || !is_string($ezhp_data['image']) || 0 !== strpos($ezhp_data['image'], $ezhp_prefix)) {
        return null;
    }
    // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
    $ezhp_png = base64_decode(substr($ezhp_data['image'], strlen($ezhp_prefix)), true);
    if (false === $ezhp_png || 0 !== strpos($ezhp_png, "\x89PNG\r\n\x1a\n")) {
        return null;
    }

    $ezhp_width  = isset($ezhp_data['imageWidth']) && is_numeric($ezhp_data['imageWidth']) ? (int) $ezhp_data['imageWidth'] : 0;
    $ezhp_height = isset($ezhp_data['imageHeight']) && is_numeric($ezhp_data['imageHeight']) ? (int) $ezhp_data['imageHeight'] : 0;
    if ($ezhp_width < 1 || $ezhp_width > 10000 || $ezhp_height < 1 || $ezhp_height > 10000) {
        return null;
    }

    $ezhp_tables = isset($ezhp_data['tables']) && is_array($ezhp_data['tables']) ? $ezhp_data['tables'] : [];

    // Text and true/false fields allowed in each table's rows
    $ezhp_fields = [
        'planets' => [ [ 'key', 'glyph', 'name', 'signGlyph', 'sign', 'degree' ], [ 'retrograde' ] ],
        'houses'  => [ [ 'label', 'signGlyph', 'sign', 'degree' ], [ 'isAngle' ] ],
        'aspects' => [ [ 'glyph', 'aspect', 'p1Glyph', 'p1', 'p2Glyph', 'p2', 'orb' ], [] ],
    ];

    $ezhp_clean_tables = [ 'title' => ezhp_birth_chart_text($ezhp_tables, 'title') ];
    foreach ($ezhp_fields as $ezhp_name => $ezhp_types) {
        $ezhp_table = isset($ezhp_tables[$ezhp_name]) && is_array($ezhp_tables[$ezhp_name]) ? $ezhp_tables[$ezhp_name] : [];
        $ezhp_rows  = isset($ezhp_table['rows']) && is_array($ezhp_table['rows']) ? array_slice($ezhp_table['rows'], 0, 300) : [];
        $ezhp_clean_rows = [];
        foreach ($ezhp_rows as $ezhp_row) {
            if (!is_array($ezhp_row)) {
                continue;
            }
            $ezhp_clean_row = [];
            foreach ($ezhp_types[0] as $ezhp_field) {
                $ezhp_clean_row[$ezhp_field] = ezhp_birth_chart_text($ezhp_row, $ezhp_field);
            }
            foreach ($ezhp_types[1] as $ezhp_field) {
                $ezhp_clean_row[$ezhp_field] = isset($ezhp_row[$ezhp_field]) && true === $ezhp_row[$ezhp_field];
            }
            $ezhp_clean_rows[] = $ezhp_clean_row;
        }
        $ezhp_clean_tables[$ezhp_name] = [
            'title' => ezhp_birth_chart_text($ezhp_table, 'title'),
            'rows'  => $ezhp_clean_rows,
        ];
    }
    $ezhp_clean_tables['houses']['system'] = ezhp_birth_chart_text($ezhp_tables['houses'] ?? [], 'system');
    $ezhp_clean_tables['aspects']['none']  = ezhp_birth_chart_text($ezhp_tables['aspects'] ?? [], 'none');

    $ezhp_language = ezhp_birth_chart_text($ezhp_data, 'language');
    $ezhp_birth    = $ezhp_data['birth'] ?? [];
    $ezhp_local    = ezhp_birth_chart_text($ezhp_birth, 'local');
    $ezhp_offset   = ezhp_birth_chart_text($ezhp_birth, 'utcOffset');

    return [
        'language'    => preg_match('/^[A-Za-z]{2,3}(-[A-Za-z0-9]{2,8})*$/', $ezhp_language) ? $ezhp_language : 'en',
        'direction'   => 'rtl' === ezhp_birth_chart_text($ezhp_data, 'direction') ? 'rtl' : 'ltr',
        'image'       => $ezhp_data['image'],
        'imageWidth'  => $ezhp_width,
        'imageHeight' => $ezhp_height,
        'place'       => [ 'name' => ezhp_birth_chart_text($ezhp_data['place'] ?? [], 'name') ],
        'birth'       => [
            'local'     => preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}$/', $ezhp_local) ? $ezhp_local : '',
            'utcOffset' => preg_match('/^[+-]\d{2}:\d{2}(:\d{2})?$/', $ezhp_offset) ? $ezhp_offset : '',
        ],
        'tables'      => $ezhp_clean_tables,
    ];
}
}

/**
 * Sanitize style settings array
 *
 * @param array $ezhp_style The style settings array.
 * @return array Sanitized style settings.
 */
function ezhp_sanitize_style_settings( $ezhp_style ) {

    $ezhp_sanitized = [];

    // Handle backgroundColor specially to allow 'transparent'
    if (isset($ezhp_style['backgroundColor'])) {
        if ($ezhp_style['backgroundColor'] === 'transparent') {
            $ezhp_sanitized['backgroundColor'] = 'transparent';
        } else {
            $ezhp_sanitized['backgroundColor'] = sanitize_hex_color($ezhp_style['backgroundColor']);
        }
    }

    // String color fields (excluding backgroundColor which is handled above)
    $ezhp_color_fields = [
        'circleColor',
        'pointsColor',
        'signsColor',
        'cuspsColor',
        'lineColor',
        'axisFontColor',
        'legendFontColor',
        'legendBorderColor',
        'colorAries',
        'colorTaurus',
        'colorGemini',
        'colorCancer',
        'colorLeo',
        'colorVirgo',
        'colorLibra',
        'colorScorpio',
        'colorSagittarius',
        'colorCapricorn',
        'colorAquarius',
        'colorPisces',
    ];

    foreach ($ezhp_color_fields as $ezhp_field) {
        if (isset($ezhp_style[$ezhp_field])) {
            $ezhp_sanitized[$ezhp_field] = sanitize_hex_color($ezhp_style[$ezhp_field]);
        }
    }

    // Float fields
    $ezhp_float_fields = [
        'symbolScale',
        'pointsStroke',
        'signsStroke',
        'circleStrong',
        'cuspsStroke',
        'axisStroke',
        'indoorCircleRadiusRatio',
        'innerCircleRadiusRatio',
        'rulerRadius',
    ];

    foreach ($ezhp_float_fields as $ezhp_field) {
        if (isset($ezhp_style[$ezhp_field])) {
            $ezhp_sanitized[$ezhp_field] = floatval($ezhp_style[$ezhp_field]);
        }
    }

    // Integer fields
    $ezhp_int_fields = [
        'pointsTextSize',
        'margin',
        'padding',
        'collisionRadius',
        'shiftInDegrees',
    ];

    foreach ($ezhp_int_fields as $ezhp_field) {
        if (isset($ezhp_style[$ezhp_field])) {
            $ezhp_sanitized[$ezhp_field] = intval($ezhp_style[$ezhp_field]);
        }
    }

    // Boolean fields
    $ezhp_bool_fields = [
        'transparentBackground',
        'strokeOnly',
        'addClickArea',
        'showDignitiesText',
        'debug',
    ];

    foreach ($ezhp_bool_fields as $ezhp_field) {
        if (isset($ezhp_style[$ezhp_field])) {
            $ezhp_sanitized[$ezhp_field] = (bool) $ezhp_style[$ezhp_field];
        }
    }

    // Sign colors array (alternative to individual color fields)
    // Build from individual colors if not provided as array
    if (isset($ezhp_style['signColors']) && is_array($ezhp_style['signColors'])) {
        $ezhp_sanitized['signColors'] = [];
        foreach ($ezhp_style['signColors'] as $ezhp_color) {
            $ezhp_sanitized['signColors'][] = sanitize_hex_color($ezhp_color);
        }
    } else {
        // Build signColors array from individual zodiac color fields in zodiac order
        $ezhp_zodiac_order = [
            'colorAries',
            'colorTaurus',
            'colorGemini',
            'colorCancer',
            'colorLeo',
            'colorVirgo',
            'colorLibra',
            'colorScorpio',
            'colorSagittarius',
            'colorCapricorn',
            'colorAquarius',
            'colorPisces',
        ];
        $ezhp_sanitized['signColors'] = [];
        foreach ($ezhp_zodiac_order as $ezhp_zodiac_field) {
            if (isset($ezhp_sanitized[$ezhp_zodiac_field])) {
                $ezhp_sanitized['signColors'][] = $ezhp_sanitized[$ezhp_zodiac_field];
            }
        }
    }

    // Aspect colors (object)
    if (isset($ezhp_style['aspectColors']) && is_array($ezhp_style['aspectColors'])) {
        $ezhp_sanitized['aspectColors'] = [];
        foreach ($ezhp_style['aspectColors'] as $ezhp_key => $ezhp_value) {
            $ezhp_sanitized['aspectColors'][sanitize_text_field($ezhp_key)] = sanitize_hex_color($ezhp_value);
        }
    }

    // Aspect configs (object with color and orbit)
    if (isset($ezhp_style['aspectConfigs']) && is_array($ezhp_style['aspectConfigs'])) {
        $ezhp_sanitized['aspectConfigs'] = [];
        foreach ($ezhp_style['aspectConfigs'] as $ezhp_key => $ezhp_config) {
            if (is_array($ezhp_config)) {
                $ezhp_sanitized['aspectConfigs'][sanitize_text_field($ezhp_key)] = [
                    'color' => isset($ezhp_config['color']) ? sanitize_hex_color($ezhp_config['color']) : '',
                    'orbit' => isset($ezhp_config['orbit']) ? floatval($ezhp_config['orbit']) : 10,
                ];
            }
        }
    }

    return $ezhp_sanitized;
}