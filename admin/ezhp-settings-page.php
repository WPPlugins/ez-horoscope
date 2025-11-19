<?php
// Exit if accessed directly
if (! defined('ABSPATH')) {
    exit;
}

// -------------------------------
// Settings Page with Tabs
// -------------------------------
function ezhp_settings_page()
{
?>
    <div class="wrap">
        <h1><?php esc_html_e('EZ Horoscope Settings', 'ez-horoscope'); ?></h1>

        <h2 class="nav-tab-wrapper">
            <a href="#ezhp-tab-horoscope" class="nav-tab nav-tab-active"><?php esc_html_e('Horoscope', 'ez-horoscope'); ?></a>
            <a href="#ezhp-tab-voice" class="nav-tab"><?php esc_html_e('Voice Agents', 'ez-horoscope'); ?></a>
        </h2>

        <!-- TAB 1: Horoscope Settings -->
        <div id="ezhp-tab-horoscope" class="ezhp-tab-content" style="display:block;">
            <p>
                <strong><span style="background-color: #fff59d; padding: 2px 4px;">
                        These settings are for the legacy shortcodes. Use the EZ Horoscope Blocks for up-to-date features and functionality.
                    </span></strong>

                <br>For documentation, visit:
                <a href="https://ezhoroscope.com/documentation/" target="_blank" rel="noopener">https://ezhoroscope.com/documentation/</a>
                <br>For video tutorials, visit our youtube channel:
                <a href="https://www.youtube.com/@ezhoroscope" target="_blank" rel="noopener">https://www.youtube.com/@ezhoroscope</a>
            </p>

            <form method="post" action="options.php">
                <?php
                // Verify nonce for horoscope settings form
                if (isset($_POST['_wpnonce']) && ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'ezhp_horoscope_settings_group-options')) {
                    wp_die(esc_html__('Security check failed. Please try again.', 'ez-horoscope'));
                }
                settings_fields('ezhp_horoscope_settings_group');
                do_settings_sections('ez-horoscope-settings');
                submit_button();
                ?>
            </form>
        </div>

        <!-- TAB 2: Voice Agent Settings -->
        <div id="ezhp-tab-voice" class="ezhp-tab-content" style="display:none;">
            <h2><?php esc_html_e('AI Voice Agents', 'ez-horoscope'); ?></h2>

            <p style="max-width:800px;">
                <?php esc_html_e('Brilyi Voice Agents allow you to embed an interactive AI assistant directly on your horoscope pages. These agents can speak with visitors, answer questions, share horoscope insights, and engage users in real time — all powered by the Brilyi AI platform.  To try it out without a Brilyi account, generate a shortcode for the Astrology Demonstration Agent below and paste that shortcode in one of your pages.', 'ez-horoscope'); ?>
            </p>
            <p style="max-width:800px;">
                <?php esc_html_e('To begin, go to the Brilyi Dashboard and register for an account. Once signed in, select a subscription plan for your organization, create your first agent, then generate an API key in your Organization Settings. Copy that key and paste it into the field below. Then click Save Voice Agent Settings.', 'ez-horoscope'); ?>
            </p>
            <p style="max-width:800px;">
                <?php esc_html_e('After saving your API key, click “Load Agents” to sync your available agents from Brilyi. Then choose an agent and click “Generate Shortcode” to insert your voice widget anywhere on your WordPress pages or posts.', 'ez-horoscope'); ?>
            </p>

            <!-- Optional: button to open Brilyi in a new tab -->
            <p>
                <a class="button button-secondary" href="https://dashboard.brilyi.com" target="_blank" rel="noopener">
                    <?php esc_html_e('Open Brilyi Platform', 'ez-horoscope'); ?>
                </a>
            </p>

            <?php
            $settings_updated = isset($_GET['settings-updated']) ? sanitize_text_field(wp_unslash($_GET['settings-updated'])) : '';
            if ($settings_updated) :
            ?>
                <div id="message" class="updated notice is-dismissible">
                    <p><?php esc_html_e('Voice Agent settings saved successfully.', 'ez-horoscope'); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="options.php">
                <?php
                // Verify nonce for voice agent settings form
                if (isset($_POST['_wpnonce']) && ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'ezhp_voice_settings_group-options')) {
                    wp_die(esc_html__('Security check failed. Please try again.', 'ez-horoscope'));
                }
                settings_fields('ezhp_voice_settings_group');
                do_settings_sections('ezhp-voice-settings');

                $agent_id   = get_option('ezhp_voice_agent_id', '');
                $last4      = get_option('ezhp_voice_api_key_last4', '');
                ?>


                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php esc_html_e('Actions', 'ez-horoscope'); ?></th>
                        <td>
                            <button type="button" class="button" id="ezhp_load_agents"><?php esc_html_e('Load Agents', 'ez-horoscope'); ?></button>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="ezhp_agent_dropdown"><?php esc_html_e('Select Agent', 'ez-horoscope'); ?></label>
                        </th>
                        <td>
                            <select id="ezhp_agent_dropdown" name="ezhp_voice_agent_id" style="width: 400px;" disabled>
                                <!-- Always include demo agent -->
                                <option value="03A262CA-8DAA-4620-A9B2-90A133EDA393"
                                    <?php selected($agent_id, '03A262CA-8DAA-4620-A9B2-90A133EDA393'); ?>>
                                    <?php esc_html_e('Astrology Demonstration Agent', 'ez-horoscope'); ?>
                                </option>

                                <?php if ($agent_id && $agent_id !== '03A262CA-8DAA-4620-A9B2-90A133EDA393') : ?>
                                    <option value="<?php echo esc_attr($agent_id); ?>" selected>
                                        <?php echo esc_html($agent_id); ?>
                                    </option>
                                <?php endif; ?>
                            </select>
                            <p class="description"><?php esc_html_e('Choose the Voice Agent to use from your Brilyi account.', 'ez-horoscope'); ?></p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><?php esc_html_e('Shortcode', 'ez-horoscope'); ?></th>
                        <td>
                            <button type="button" class="button button-primary" id="ezhp_generate_shortcode">
                                <?php esc_html_e('Generate Shortcode', 'ez-horoscope'); ?>
                            </button>
                            <div id="ezhp_shortcode_result" style="margin-top:8px;"></div>
                        </td>
                    </tr>
                </table>


                <?php submit_button(__('Save Voice Agent Settings', 'ez-horoscope')); ?>
            </form>



        </div>

    </div>

    <script>
        (function($) {
            const storageKey = 'ezhp-active-tab';

            function showTab(tabId) {
                $('.nav-tab-wrapper a').removeClass('nav-tab-active');
                $('.ezhp-tab-content').hide();
                $('.nav-tab-wrapper a[href="' + tabId + '"]').addClass('nav-tab-active');
                $(tabId).show();
            }

            // On click: save active tab
            $('.nav-tab-wrapper a').on('click', function(e) {
                e.preventDefault();
                const tabId = $(this).attr('href');
                localStorage.setItem(storageKey, tabId);
                showTab(tabId);
            });

            // On page load: restore last tab
            const savedTab = localStorage.getItem(storageKey);
            if (savedTab && $(savedTab).length) {
                showTab(savedTab);
            } else {
                showTab('#ezhp-tab-horoscope'); // default to Horoscope if nothing saved
            }
        })(jQuery);
    </script>

<?php
}
