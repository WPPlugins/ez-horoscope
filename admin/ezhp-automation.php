<?php
// Exit if accessed directly
if (! defined('ABSPATH')) {
    exit;
}

// Register AJAX handlers
add_action('wp_ajax_ezhp_create_pages', 'ezhp_ajax_create_pages');

/**
 * AJAX handler for creating pages
 */
function ezhp_ajax_create_pages()
{
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'ezhp_automation_nonce')) {
        wp_send_json_error(array('message' => __('Security check failed.', 'ez-horoscope')));
    }

    // Check user capabilities
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => __('You do not have permission to perform this action.', 'ez-horoscope')));
    }

    // Get and validate pages data
    if (!isset($_POST['pages']) || !is_array($_POST['pages'])) {
        wp_send_json_error(array('message' => __('No pages data received.', 'ez-horoscope')));
    }

    // Sanitize the pages array - each element is sanitized by ezhp_sanitize_page_data
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each array element is sanitized via ezhp_sanitize_page_data callback
    $ezhp_pages_data = array_map('ezhp_sanitize_page_data', wp_unslash($_POST['pages']));
    $ezhp_results = array();
    $ezhp_created_count = 0;
    $ezhp_skipped_count = 0;
    $ezhp_error_count = 0;

    // First pass: collect all slugs for the horoscope-summaries block links
    $ezhp_sign_slugs = array();
    foreach ($ezhp_pages_data as $ezhp_page) {
        if (!empty($ezhp_page['sign']) && !empty($ezhp_page['slug'])) {
            $ezhp_sign_slugs[$ezhp_page['sign']] = $ezhp_page['slug'];
        }
    }

    // Second pass: create pages
    foreach ($ezhp_pages_data as $ezhp_page) {
        // Skip if not marked for creation
        if (empty($ezhp_page['create'])) {
            continue;
        }

        // Validate required fields
        if (empty($ezhp_page['slug'])) {
            $ezhp_results[] = array(
                'title'   => $ezhp_page['title'],
                'status'  => 'error',
                'message' => __('Slug is required.', 'ez-horoscope'),
            );
            $ezhp_error_count++;
            continue;
        }

        if (empty($ezhp_page['title'])) {
            $ezhp_results[] = array(
                'title'   => $ezhp_page['slug'],
                'status'  => 'error',
                'message' => __('Title is required.', 'ez-horoscope'),
            );
            $ezhp_error_count++;
            continue;
        }

        // Generate unique slug if needed
        $ezhp_final_slug = ezhp_get_unique_slug($ezhp_page['slug']);

        // Build the block content
        $ezhp_block_content = ezhp_build_block_content($ezhp_page['block'], $ezhp_page['sign'], $ezhp_sign_slugs);

        // Create the page
        $ezhp_post_data = array(
            'post_title'   => sanitize_text_field($ezhp_page['title']),
            'post_name'    => $ezhp_final_slug,
            'post_content' => $ezhp_block_content,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        );

        $ezhp_post_id = wp_insert_post($ezhp_post_data, true);

        if (is_wp_error($ezhp_post_id)) {
            $ezhp_results[] = array(
                'title'   => $ezhp_page['title'],
                'status'  => 'error',
                'message' => $ezhp_post_id->get_error_message(),
            );
            $ezhp_error_count++;
        } else {
            $ezhp_results[] = array(
                'title'   => $ezhp_page['title'],
                'slug'    => $ezhp_final_slug,
                'status'  => 'created',
                'message' => __('Page created successfully.', 'ez-horoscope'),
                'url'     => get_permalink($ezhp_post_id),
                'edit'    => get_edit_post_link($ezhp_post_id, 'raw'),
            );
            $ezhp_created_count++;
        }
    }

    wp_send_json_success(array(
        'results' => $ezhp_results,
        'summary' => array(
            'created' => $ezhp_created_count,
            'skipped' => $ezhp_skipped_count,
            'errors'  => $ezhp_error_count,
        ),
    ));
}

/**
 * Sanitize page data array
 *
 * @param array $ezhp_page_data Raw page data.
 * @return array Sanitized page data.
 */
function ezhp_sanitize_page_data($ezhp_page_data)
{
    return array(
        'create' => !empty($ezhp_page_data['create']),
        'title'  => isset($ezhp_page_data['title']) ? sanitize_text_field($ezhp_page_data['title']) : '',
        'slug'   => isset($ezhp_page_data['slug']) ? sanitize_title($ezhp_page_data['slug']) : '',
        'block'  => isset($ezhp_page_data['block']) ? sanitize_text_field($ezhp_page_data['block']) : '',
        'sign'   => isset($ezhp_page_data['sign']) ? sanitize_text_field($ezhp_page_data['sign']) : '',
    );
}

/**
 * Get a unique slug, appending -2, -3, etc. if needed
 *
 * @param string $ezhp_slug Desired slug.
 * @return string Unique slug.
 */
function ezhp_get_unique_slug($ezhp_slug)
{
    $ezhp_original_slug = $ezhp_slug;
    $ezhp_counter = 1;

    while (ezhp_slug_exists($ezhp_slug)) {
        $ezhp_counter++;
        $ezhp_slug = $ezhp_original_slug . '-' . $ezhp_counter;
    }

    return $ezhp_slug;
}

/**
 * Check if a slug already exists
 *
 * @param string $ezhp_slug Slug to check.
 * @return bool True if exists, false otherwise.
 */
function ezhp_slug_exists($ezhp_slug)
{
    $ezhp_existing = get_page_by_path($ezhp_slug, OBJECT, 'page');
    return !empty($ezhp_existing);
}

/**
 * Build block content for a page
 *
 * @param string $ezhp_block_type Block type name.
 * @param string $ezhp_sign Zodiac sign (if applicable).
 * @param array  $ezhp_sign_slugs Array of sign => slug mappings for links.
 * @return string Block content.
 */
function ezhp_build_block_content($ezhp_block_type, $ezhp_sign, $ezhp_sign_slugs)
{
    switch ($ezhp_block_type) {
        case 'horoscope-summaries':
            $ezhp_attributes = array('language' => 'en');
            
            // Add link attributes for each zodiac sign
            $ezhp_signs = array(
                'aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo',
                'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'
            );
            
            foreach ($ezhp_signs as $ezhp_sign_name) {
                $ezhp_link_key = 'link' . ucfirst($ezhp_sign_name);
                if (isset($ezhp_sign_slugs[$ezhp_sign_name])) {
                    $ezhp_attributes[$ezhp_link_key] = '/' . $ezhp_sign_slugs[$ezhp_sign_name] . '/';
                }
            }
            
            return '<!-- wp:ezhoroscope/horoscope-summaries ' . wp_json_encode($ezhp_attributes) . ' /-->';

        case 'daily-horoscope':
            $ezhp_attributes = array(
                'sign'     => $ezhp_sign,
                'language' => 'en',
            );
            return '<!-- wp:ezhoroscope/daily-horoscope ' . wp_json_encode($ezhp_attributes) . ' /-->';

       
        case 'chinese-horoscope':
            $ezhp_attributes = array('language' => 'en');
            return '<!-- wp:heading {"level":1} -->' . "\n" .
                   '<h1 class="wp-block-heading">' . esc_html__('Chinese Horoscope', 'ez-horoscope') . '</h1>' . "\n" .
                   '<!-- /wp:heading -->' . "\n\n" .
                   '<!-- wp:ezhoroscope/chinese-horoscope ' . wp_json_encode($ezhp_attributes) . ' /-->';

        case 'numerology':
            $ezhp_attributes = array('language' => 'en');
            return '<!-- wp:heading {"level":1} -->' . "\n" .
                   '<h1 class="wp-block-heading">' . esc_html__('Numerology', 'ez-horoscope') . '</h1>' . "\n" .
                   '<!-- /wp:heading -->' . "\n\n" .
                   '<!-- wp:ezhoroscope/numerology ' . wp_json_encode($ezhp_attributes) . ' /-->';

        case 'tarot-3card-spread':
            $ezhp_attributes = array('language' => 'en');
            return '<!-- wp:heading {"level":1} -->' . "\n" .
                   '<h1 class="wp-block-heading">' . esc_html__('Tarot Reading', 'ez-horoscope') . '</h1>' . "\n" .
                   '<!-- /wp:heading -->' . "\n\n" .
                   '<!-- wp:ezhoroscope/tarot-3card-spread ' . wp_json_encode($ezhp_attributes) . ' /-->';

        case 'zodiac-compatibility':
            $ezhp_attributes = array('language' => 'en');
            return '<!-- wp:heading {"level":1} -->' . "\n" .
                   '<h1 class="wp-block-heading">' . esc_html__('Zodiac Compatibility', 'ez-horoscope') . '</h1>' . "\n" .
                   '<!-- /wp:heading -->' . "\n\n" .
                   '<!-- wp:ezhoroscope/zodiac-compatibility ' . wp_json_encode($ezhp_attributes) . ' /-->';

        default:
            return '';
    }

 
}

   /**
 * Get existing pages that match our automation slugs
 *
 * @param array $ezhp_slugs Array of slugs to check.
 * @return array Array of existing pages with slug as key and page data as value.
 */
function ezhp_get_existing_automation_pages($ezhp_slugs)
{
    $ezhp_existing_pages = array();

    foreach ($ezhp_slugs as $ezhp_slug) {
        $ezhp_page = get_page_by_path($ezhp_slug, OBJECT, 'page');
        
        if ($ezhp_page) {
            $ezhp_existing_pages[$ezhp_slug] = array(
                'id'    => $ezhp_page->ID,
                'title' => $ezhp_page->post_title,
                'slug'  => $ezhp_page->post_name,
                'url'   => get_permalink($ezhp_page->ID),
                'edit'  => get_edit_post_link($ezhp_page->ID, 'raw'),
            );
        }
    }

    return $ezhp_existing_pages;
}

/**
 * Get all default automation slugs
 *
 * @return array Array of default slugs.
 */
function ezhp_get_default_automation_slugs()
{
    return array(
        'daily-horoscope',
        'aries-daily-horoscope',
        'taurus-daily-horoscope',
        'gemini-daily-horoscope',
        'cancer-daily-horoscope',
        'leo-daily-horoscope',
        'virgo-daily-horoscope',
        'libra-daily-horoscope',
        'scorpio-daily-horoscope',
        'sagittarius-daily-horoscope',
        'capricorn-daily-horoscope',
        'aquarius-daily-horoscope',
        'pisces-daily-horoscope',
        'chinese-horoscope',
        'numerology',
        'tarot-reading',
        'zodiac-compatibility',
    );
}