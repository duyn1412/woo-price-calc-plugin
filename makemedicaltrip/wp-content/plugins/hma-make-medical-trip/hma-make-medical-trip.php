<?php
/*
  Plugin Name: Make Medical Trip
  Plugin URI:
  Description:
  Author: HafizM.Ashfaq
  Author URI: https://www.upwork.com/o/profiles/users/_~01d1a9715366592371/
  Version: 0.0.1
 */

include_once 'include/hafiz_shb.php';

class HMA_MMT {

    function __construct() {
        session_start();
        add_action('init', array($this, 'hma_init'));
        add_shortcode('hma_step_form_comparison', array($this, 'hma_step_form_comparison'));
        add_shortcode('hma_homepage_bannar', array($this, 'hma_homepage_bannar'));
        add_shortcode('hma_homepage_form', array($this, 'hma_homepage_form'));
        add_shortcode('hma_first_form', array($this, 'hma_first_form'));
        add_shortcode('hma_add_directory', array($this, 'hma_add_directory'));
        add_shortcode('hma_model_for_contact', array($this, 'hma_model_for_contact'));
        add_shortcode('display_avg_rating_stars', array($this, 'hma_display_avg_rating_stars'));
        add_shortcode('directory_archive', array($this, 'hma_directory_achive_view'));
        add_action('wp_head', array($this, 'hma_wp_head'));
        add_action('wp_footer', array($this, 'hma_wp_footer'));
        add_action('wp_enqueue_scripts', array($this, 'hma_wp_enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'hma_admin_enqueue_scripts'));
        add_filter('style_loader_src', array($this, 'hma_style_script_loader_src'), 9999, 2);
        add_filter('script_loader_src', array($this, 'hma_style_script_loader_src'), 9999, 2);
        add_action('save_post', array($this, 'hma_save_post'));
        add_action('add_meta_boxes', array($this, 'hma_add_meta_boxes'));
        /* add_filter('archive_template', array($this, 'get_custom_post_type_template')); */
        add_filter('single_template', array($this, 'your_cpt_custom_template'), 99);

        add_action('admin_menu', array($this, 'hma_admin_menu'));
        $this->hma_ajax_action_hooks();
        $this->hma_category_meta_hooks();
        $this->hma_category_costom_columns();
        
        // Payment processing hooks
        add_action('woocommerce_payment_complete', array($this, 'hma_process_directory_after_payment'));
        add_action('woocommerce_order_status_completed', array($this, 'hma_process_directory_after_payment'));
    }

    function hma_init() {
        @ini_set('upload_max_size', '120M');
        @ini_set('post_max_size', '120M');
        @ini_set('max_execution_time', '300');
        $this->hma_cpt();
    }

    function hma_wp_head() {

    }

    function hma_style_script_loader_src($src, $handle) {
        $handles_with_version = ['style']; // <-- Adjust to your needs!
        if (strpos($src, '?ver='))
            $src = remove_query_arg('ver', $src);
        return $src;
    }

    function hma_wp_enqueue_scripts() {

        echo '<div class="hma_ajax_wait"></div>';
        echo '<script> var ajax_url = "' . admin_url('admin-ajax.php') . '";</script>';
        $version = date('YmdHis'); 
        wp_enqueue_script('bootstrap-datepicker.min.js', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js', array('jquery'), '1.8.0', '');
        wp_enqueue_script('hma_mmt_js', plugin_dir_url(__FILE__) . 'js/js.js', array('jquery'),  $version , '');
        wp_enqueue_style('bootstrap-datepicker.min.css', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.min.css', '', '1.8.0', '');
        // Enqueue Font Awesome locally
        $font_awesome_path = plugin_dir_path(__FILE__) . 'css/font-awesome.min.css';
        if (file_exists($font_awesome_path)) {
            $font_awesome_url = plugins_url('css/font-awesome.min.css', __FILE__);
            wp_enqueue_style('hma-font-awesome', $font_awesome_url, array(), '4.7.0');
        } else {
            // Fallback to CDN if local file doesn't exist
            wp_enqueue_style('hma-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', array(), '4.7.0');
        }
        wp_enqueue_style('hma_mmt_css', plugin_dir_url(__FILE__) . 'css/style.css', array('hma-font-awesome'), '0.12', '');
    }

    function hma_admin_enqueue_scripts() {
        wp_enqueue_media(); // open wp media box
        wp_enqueue_script('jquery-ui.min.js', plugin_dir_url(__FILE__) . 'js/jquery-ui.min.js', array('jquery'));
        wp_enqueue_script('jquery.dataTables.min.js', plugin_dir_url(__FILE__) . 'js/jquery.dataTables.min.js', array('jquery'));
        wp_enqueue_script('bootstrap.min.js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'));

        // Enqueue Font Awesome locally
        $font_awesome_path = plugin_dir_path(__FILE__) . 'css/font-awesome.min.css';
        if (file_exists($font_awesome_path)) {
            $font_awesome_url = plugins_url('css/font-awesome.min.css', __FILE__);
            wp_enqueue_style('hma-font-awesome', $font_awesome_url, array(), '4.7.0');
        } else {
            // Fallback to CDN if local file doesn't exist
            wp_enqueue_style('hma-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', array(), '4.7.0');
        }
        wp_enqueue_style('bootstrap.min.css', plugin_dir_url(__FILE__) . 'css/bootstrap.min.css');
        wp_enqueue_style('jquery-ui.min.css', plugin_dir_url(__FILE__) . 'css/jquery-ui.min.css');
        wp_enqueue_style('jquery.dataTables.min.css', plugin_dir_url(__FILE__) . 'css/jquery.dataTables.min.css');
    }

    function hma_ajax_action_hooks() {
        $ajax_actions = [
            'hma_procedure_action',
            'cost_form_action',
            'xb_add_galary_image_action',
            'previous_page_action',
            'hma_remove_document_action',
            'hma_homepage_custom_form',
            'hma_contact_to_dir_form_action',
            'hma_form_for_add_clinic',
            'hma_form_for_add_clinic_with_payment',
            'xb_add_clinic_image',
            'column_procedure_country_cost_action',
            'column_disble_term_action',
            'column_description_action',
            'column_procedure_action',
            'hma_create_map_action',
        ];
        foreach ($ajax_actions as $action) {
            add_action('wp_ajax_' . $action, array($this, $action));
            add_action('wp_ajax_nopriv_' . $action, array($this, $action));
        }
    }

    function hma_homepage_custom_form() {

        // set_transient('value_of_custom_form', $_POST);
        $_SESSION['value_of_custom_form_session'] = $_POST;
        // print_r($_SESSION['value_of_custom_form_session']['procedure_type'] );

        echo json_encode(['redirect' => site_url('/free-quote/')]);
        wp_die();
    }

    function hma_category_meta_hooks() {
        $categories = [
            'procedure-type' => 'procedure_type',
            'most-important-thing' => 'most_important_thing',
            'time-frame' => 'time_frame',
        ];
        foreach ($categories as $category => $function) {
            add_action($category . '_add_form_fields', array($this, 'hma_' . $function . '_add_form_fields'), 10, 2);
            add_action($category . '_edit_form_fields', array($this, 'hma_' . $function . '_edit_form_fields'));
            add_action('edited_' . $category, array($this, 'hma_' . $function . '_created_edited_save'), 10, 2);
            add_action('create_' . $category, array($this, 'hma_' . $function . '_created_edited_save'), 10, 2);
        }
    }

    /**
     * Log form submission data
     * @param int $post_id The post ID created
     * @param array $form_data The form data submitted
     */
    function hma_log_clinic_form_submission($post_id, $form_data) {
        $log_entry = array(
            'timestamp' => current_time('mysql'),
            'post_id' => $post_id,
            'ip_address' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown',
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'unknown',
            'form_data' => $form_data,
            'url' => isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'unknown',
        );
        
        // Get existing logs
        $logs = get_option('hma_clinic_form_logs', array());
        
        // Add new log entry
        $logs[] = $log_entry;
        
        // Keep only last 1000 entries to prevent database bloat
        if (count($logs) > 1000) {
            $logs = array_slice($logs, -1000);
        }
        
        // Save logs
        update_option('hma_clinic_form_logs', $logs);
        
        // Also log to WordPress debug log if WP_DEBUG is enabled
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('HMA Clinic Form Submission - Post ID: ' . $post_id . ' | Title: ' . (isset($form_data['post_title']) ? $form_data['post_title'] : 'N/A') . ' | IP: ' . $log_entry['ip_address']);
        }
    }

    function hma_form_for_add_clinic() {
        if (isset($_POST['wp_nonce']) && $_POST['wp_nonce'] == wp_create_nonce('h@fizadd_clinicForm')) {
            // Prepare form data for logging (sanitize sensitive data)
            $form_data_for_log = array(
                'post_title' => isset($_POST['post_title']) ? sanitize_text_field($_POST['post_title']) : '',
                'post_content' => isset($_POST['post_content']) ? wp_kses_post($_POST['post_content']) : '',
                'meta' => isset($_POST['meta']) ? $_POST['meta'] : array(),
                'term' => isset($_POST['term']) ? $_POST['term'] : array(),
                'comment_count' => isset($_POST['comment']['cmnt_name']) && is_array($_POST['comment']['cmnt_name']) ? count($_POST['comment']['cmnt_name']) : 0,
                'has_featured_image' => isset($_POST['clinic_photo_id']) ? true : false,
            );
            
            $post_id = wp_insert_post([
                'post_content' => isset($_POST['post_content']) ? $_POST['post_content'] : '',
                'post_title' => isset($_POST['post_title']) ? $_POST['post_title'] : '',
                'post_type' => 'medical-tourism',
                'post_status' => 'draft',
            ]);
            
            // Log form submission
            if ($post_id && !is_wp_error($post_id)) {
                $this->hma_log_clinic_form_submission($post_id, $form_data_for_log);
            }
            if (isset($_POST['clinic_photo_id'])) {
            set_post_thumbnail($post_id, $_POST['clinic_photo_id']);
            }
            if (isset($_POST['meta']) && is_array($_POST['meta'])) {
            foreach ($_POST['meta'] as $meta_key => $value) {
                update_post_meta($post_id, $meta_key, $value);
            }
            }
            if (isset($_POST['term']) && is_array($_POST['term'])) {
            foreach ($_POST['term'] as $taxonomy => $term_id) {
                if (is_array($term_id) === TRUE) {
                    $termn_ids = [];
                    foreach ($term_id as $inner_term_id) {
                        $termn_ids[] = (int) $inner_term_id;
                    }
                    wp_set_object_terms($post_id, $termn_ids, $taxonomy);
                } else {
                    $term_id = (int) $term_id;
                    wp_set_object_terms($post_id, $term_id, $taxonomy);
                }
                }
            }

            if (isset($_POST['comment']['cmnt_name']) && is_array($_POST['comment']['cmnt_name'])) {
            foreach ($_POST['comment']['cmnt_name'] as $index => $cmnt_name) {
                $data = array(
                    'comment_post_ID' => $post_id,
                    'comment_author' => $cmnt_name,
                        'comment_author_email' => isset($_POST['comment']['cmnt_email'][$index]) ? $_POST['comment']['cmnt_email'][$index] : '',
                        'comment_content' => isset($_POST['comment']['comment_content'][$index]) ? $_POST['comment']['comment_content'][$index] : '',
                );

                $comment_id = wp_insert_comment($data);
                    if ($comment_id && isset($_POST['comment']['rating'][$index])) {
                update_comment_meta($comment_id, 'rating', $_POST['comment']['rating'][$index]);
                    }
                }
            }

            // Build detailed email message
            ob_start();
            ?>
            <h2>New Directory Request</h2>
            <p><strong>Edit Link:</strong> <a href="<?php echo admin_url('post.php?post=' . $post_id . '&action=edit'); ?>">View/Edit Request</a></p>
            
            <h3>Company Information</h3>
            <table style="width: 100%; border-collapse: collapse;" border="1" cellpadding="10">
                <tr>
                    <td style="background: #f5f5f5;"><strong>Company Name</strong></td>
                    <td><?php echo isset($_POST['post_title']) ? esc_html($_POST['post_title']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>First Name</strong></td>
                    <td><?php echo isset($_POST['meta']['first_name']) ? esc_html($_POST['meta']['first_name']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Last Name</strong></td>
                    <td><?php echo isset($_POST['meta']['last_name']) ? esc_html($_POST['meta']['last_name']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Address</strong></td>
                    <td><?php echo isset($_POST['meta']['address_dir']) ? esc_html($_POST['meta']['address_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>City</strong></td>
                    <td><?php echo isset($_POST['meta']['city_dir']) ? esc_html($_POST['meta']['city_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>State</strong></td>
                    <td><?php echo isset($_POST['meta']['state_dir']) ? esc_html($_POST['meta']['state_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>ZIP/Post Code</strong></td>
                    <td><?php echo isset($_POST['meta']['zip_dir']) ? esc_html($_POST['meta']['zip_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Country</strong></td>
                    <td><?php 
                    if (isset($_POST['term']['clinic-country'])) {
                        $country_term = get_term_by('id', $_POST['term']['clinic-country'], 'clinic-country');
                        echo $country_term ? esc_html($country_term->name) : 'N/A';
                    } else {
                        echo 'N/A';
                    }
                    ?></td>
                </tr>
            </table>
            
            <h3>Contact Information</h3>
            <table style="width: 100%; border-collapse: collapse;" border="1" cellpadding="10">
                <tr>
                    <td style="background: #f5f5f5;"><strong>Telephone</strong></td>
                    <td><?php echo isset($_POST['meta']['telephone_dir']) ? esc_html($_POST['meta']['telephone_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Mobile</strong></td>
                    <td><?php echo isset($_POST['meta']['mobile_dir']) ? esc_html($_POST['meta']['mobile_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Email</strong></td>
                    <td><?php echo isset($_POST['meta']['email_dir']) ? esc_html($_POST['meta']['email_dir']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Website</strong></td>
                    <td><?php echo isset($_POST['meta']['website_dir']) ? esc_html($_POST['meta']['website_dir']) : 'N/A'; ?></td>
                </tr>
            </table>
            
            <h3>Business Information</h3>
            <table style="width: 100%; border-collapse: collapse;" border="1" cellpadding="10">
                <tr>
                    <td style="background: #f5f5f5;"><strong>Directory Type</strong></td>
                    <td>
                        <?php 
                        if (isset($_POST['term']['directory-type']) && is_array($_POST['term']['directory-type'])) {
                            $dir_types = array();
                            foreach ($_POST['term']['directory-type'] as $dir_type_id) {
                                $dir_term = get_term_by('id', $dir_type_id, 'directory-type');
                                if ($dir_term) {
                                    $dir_types[] = $dir_term->name;
                                }
                            }
                            echo !empty($dir_types) ? esc_html(implode(', ', $dir_types)) : 'N/A';
                        } else {
                            echo 'N/A';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>Services Offered</strong></td>
                    <td>
                        <?php 
                        if (isset($_POST['term']['directory-facilities']) && is_array($_POST['term']['directory-facilities'])) {
                            $facilities = array();
                            foreach ($_POST['term']['directory-facilities'] as $facility_id) {
                                $facility_term = get_term_by('id', $facility_id, 'directory-facilities');
                                if ($facility_term) {
                                    $facilities[] = $facility_term->name;
                                }
                            }
                            echo !empty($facilities) ? esc_html(implode(', ', $facilities)) : 'N/A';
                        } else {
                            echo 'N/A';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td style="background: #f5f5f5;"><strong>About Us</strong></td>
                    <td><?php echo isset($_POST['post_content']) ? wp_kses_post($_POST['post_content']) : 'N/A'; ?></td>
                </tr>
            </table>
            
            <?php if (isset($_POST['comment']['cmnt_name']) && is_array($_POST['comment']['cmnt_name']) && !empty($_POST['comment']['cmnt_name'])) : ?>
            <h3>Testimonials (<?php echo count($_POST['comment']['cmnt_name']); ?>)</h3>
            <table style="width: 100%; border-collapse: collapse;" border="1" cellpadding="10">
                <thead>
                    <tr style="background: #f5f5f5;">
                        <th>Name</th>
                        <th>Email</th>
                        <th>Comment</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_POST['comment']['cmnt_name'] as $index => $cmnt_name) : ?>
                    <tr>
                        <td><?php echo esc_html($cmnt_name); ?></td>
                        <td><?php echo isset($_POST['comment']['cmnt_email'][$index]) ? esc_html($_POST['comment']['cmnt_email'][$index]) : ''; ?></td>
                        <td><?php echo isset($_POST['comment']['comment_content'][$index]) ? esc_html($_POST['comment']['comment_content'][$index]) : ''; ?></td>
                        <td><?php echo isset($_POST['comment']['rating'][$index]) ? esc_html($_POST['comment']['rating'][$index]) : ''; ?>/5</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
            
            <p style="margin-top: 20px; padding: 10px; background: #f0f0f0; border-left: 4px solid #0073aa;">
                <strong>Action Required:</strong> Please review this directory request and approve or reject it. 
                <a href="<?php echo admin_url('post.php?post=' . $post_id . '&action=edit'); ?>">Click here to edit</a>
            </p>
            <?php
            $message = ob_get_clean();
            
            $this->hma_wp_mail(get_bloginfo('admin_email'), 'New Directory Request - ' . (isset($_POST['post_title']) ? $_POST['post_title'] : 'Unnamed'), $message);
            echo json_encode([
                'error' => 'no',
            ]);
            wp_die();
        }
    }

    /**
     * Handle directory submission with payment processing
     * This replaces hma_form_for_add_clinic when payment is enabled
     */
    function hma_form_for_add_clinic_with_payment() {
        if (!isset($_POST['wp_nonce']) || $_POST['wp_nonce'] != wp_create_nonce('h@fizadd_clinicForm')) {
            echo json_encode(['error' => 'yes', 'message' => 'Invalid security token']);
            wp_die();
        }
        
        // Store form data in session for processing after payment
        $_SESSION['pending_directory_submission'] = $_POST;
        $_SESSION['pending_directory_submission_time'] = time();
        
        // Get selected tier
        $tier_index = isset($_POST['listing_tier']) ? (int) $_POST['listing_tier'] : 0;
        $pricing_tiers = get_option('hma_listing_pricing_tiers', array());
        $selected_tier = isset($pricing_tiers[$tier_index]) ? $pricing_tiers[$tier_index] : null;
        
        if (!$selected_tier) {
            echo json_encode(['error' => 'yes', 'message' => 'Invalid pricing tier selected']);
            wp_die();
        }
        
        // Get payment gateway
        $payment_gateway = get_option('hma_payment_gateway', 'woocommerce');
        
        switch ($payment_gateway) {
            case 'woocommerce':
                $result = $this->hma_create_woocommerce_order($selected_tier, $_POST);
                break;
            case 'stripe':
                $result = $this->hma_create_stripe_checkout($selected_tier, $_POST);
                break;
            case 'paypal':
                $result = $this->hma_create_paypal_checkout($selected_tier, $_POST);
                break;
            default:
                $result = ['error' => 'yes', 'message' => 'Invalid payment gateway'];
        }
        
        echo json_encode($result);
        wp_die();
    }

    /**
     * Create WooCommerce order for directory listing
     */
    function hma_create_woocommerce_order($tier, $form_data) {
        if (!class_exists('WooCommerce')) {
            return ['error' => 'yes', 'message' => 'WooCommerce is not installed. Please contact site administrator.'];
        }
        
        // Create or get the directory listing product
        $product_id = $this->hma_get_or_create_directory_product($tier);
        
        if (!$product_id) {
            return ['error' => 'yes', 'message' => 'Failed to create product'];
        }
        
        // Create order
        $order = wc_create_order();
        $order->add_product(wc_get_product($product_id), 1);
        
        // Add customer details
        $order->set_billing_first_name(isset($form_data['meta']['first_name']) ? $form_data['meta']['first_name'] : '');
        $order->set_billing_last_name(isset($form_data['meta']['last_name']) ? $form_data['meta']['last_name'] : '');
        $order->set_billing_email(isset($form_data['meta']['email_dir']) ? $form_data['meta']['email_dir'] : '');
        $order->set_billing_phone(isset($form_data['meta']['telephone_dir']) ? $form_data['meta']['telephone_dir'] : '');
        $order->set_billing_address_1(isset($form_data['meta']['address_dir']) ? $form_data['meta']['address_dir'] : '');
        $order->set_billing_city(isset($form_data['meta']['city_dir']) ? $form_data['meta']['city_dir'] : '');
        $order->set_billing_state(isset($form_data['meta']['state_dir']) ? $form_data['meta']['state_dir'] : '');
        $order->set_billing_postcode(isset($form_data['meta']['zip_dir']) ? $form_data['meta']['zip_dir'] : '');
        
        // Set country if available
        if (isset($form_data['term']['clinic-country'])) {
            $country_term = get_term_by('id', $form_data['term']['clinic-country'], 'clinic-country');
            if ($country_term) {
                // Try to convert country name to country code (you may need a mapping function)
                $order->set_billing_country($country_term->name);
            }
        }
        
        // Store form data in order meta for processing after payment
        $order->update_meta_data('_hma_directory_form_data', $form_data);
        $order->update_meta_data('_hma_listing_tier', $tier);
        
        $order->calculate_totals();
        $order->save();
        
        // Return checkout URL
        return [
            'error' => 'no',
            'payment_type' => 'woocommerce',
            'redirect_url' => $order->get_checkout_payment_url()
        ];
    }

    /**
     * Get or create WooCommerce product for directory listing
     */
    function hma_get_or_create_directory_product($tier) {
        $product_name = 'Directory Listing - ' . $tier['name'];
        
        // Check if product already exists
        $existing_products = get_posts(array(
            'post_type' => 'product',
            'meta_query' => array(
                array(
                    'key' => '_hma_directory_tier',
                    'value' => $tier['name'],
                )
            ),
            'posts_per_page' => 1,
        ));
        
        if (!empty($existing_products)) {
            $product_id = $existing_products[0]->ID;
            // Update price if changed
            $product = wc_get_product($product_id);
            $product->set_price($tier['price']);
            $product->set_regular_price($tier['price']);
            $product->save();
            return $product_id;
        }
        
        // Create new product
        $product = new WC_Product_Simple();
        $product->set_name($product_name);
        $product->set_status('publish');
        $product->set_catalog_visibility('hidden'); // Hide from shop
        $product->set_price($tier['price']);
        $product->set_regular_price($tier['price']);
        $product->set_virtual(true); // It's a virtual product
        $product->set_sold_individually(true);
        $product->set_description('Directory listing for ' . $tier['duration'] . ' months with the following features: ' . $tier['features']);
        
        $product_id = $product->save();
        
        // Store tier info
        update_post_meta($product_id, '_hma_directory_tier', $tier['name']);
        update_post_meta($product_id, '_hma_tier_duration', $tier['duration']);
        
        return $product_id;
    }

    /**
     * Create Stripe checkout session
     */
    function hma_create_stripe_checkout($tier, $form_data) {
        $stripe_secret_key = get_option('hma_stripe_secret_key', '');
        
        if (empty($stripe_secret_key)) {
            return ['error' => 'yes', 'message' => 'Stripe is not configured. Please contact site administrator.'];
        }
        
        // Store form data for processing after payment
        $session_id = uniqid('hma_stripe_');
        set_transient('hma_pending_directory_' . $session_id, $form_data, 3600); // 1 hour
        
        // Prepare Stripe session
        require_once(ABSPATH . 'wp-content/plugins/hma-make-medical-trip/includes/stripe-php/init.php');
        \Stripe\Stripe::setApiKey($stripe_secret_key);
        
        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Directory Listing - ' . $tier['name'],
                            'description' => $tier['features'],
                        ],
                        'unit_amount' => $tier['price'] * 100, // Stripe uses cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => add_query_arg('session_id', $session_id, home_url('/directory-payment-success/')),
                'cancel_url' => home_url('/add-directory/?payment=cancelled'),
                'metadata' => [
                    'session_id' => $session_id,
                    'tier_name' => $tier['name'],
                ]
            ]);
            
            return [
                'error' => 'no',
                'payment_type' => 'stripe',
                'redirect_url' => $session->url
            ];
        } catch (Exception $e) {
            return ['error' => 'yes', 'message' => 'Stripe error: ' . $e->getMessage()];
        }
    }

    /**
     * Create PayPal checkout
     */
    function hma_create_paypal_checkout($tier, $form_data) {
        $paypal_client_id = get_option('hma_paypal_client_id', '');
        
        if (empty($paypal_client_id)) {
            return ['error' => 'yes', 'message' => 'PayPal is not configured. Please contact site administrator.'];
        }
        
        // Store form data for processing after payment
        $session_id = uniqid('hma_paypal_');
        set_transient('hma_pending_directory_' . $session_id, $form_data, 3600); // 1 hour
        
        return [
            'error' => 'no',
            'payment_type' => 'paypal',
            'session_id' => $session_id,
            'paypal_client_id' => $paypal_client_id,
            'tier' => $tier
        ];
    }

    /**
     * Process directory listing after successful payment
     * @param int $order_id The WooCommerce order ID
     */
    function hma_process_directory_after_payment($order_id) {
        $order = wc_get_order($order_id);
        
        // Check if this order is for directory listing
        $form_data = $order->get_meta('_hma_directory_form_data');
        $tier = $order->get_meta('_hma_listing_tier');
        
        if (empty($form_data) || empty($tier)) {
            return; // Not a directory listing order
        }
        
        // Check if already processed
        $processed = $order->get_meta('_hma_directory_processed');
        if ($processed) {
            return; // Already processed
        }
        
        // Create the directory post
        $post_id = wp_insert_post([
            'post_content' => isset($form_data['post_content']) ? $form_data['post_content'] : '',
            'post_title' => isset($form_data['post_title']) ? $form_data['post_title'] : '',
            'post_type' => 'medical-tourism',
            'post_status' => 'publish', // Auto-publish since payment is complete
        ]);
        
        if (is_wp_error($post_id) || !$post_id) {
            error_log('HMA Directory: Failed to create post after payment. Order ID: ' . $order_id);
            return;
        }
        
        // Set featured image
        if (isset($form_data['clinic_photo_id'])) {
            set_post_thumbnail($post_id, $form_data['clinic_photo_id']);
        }
        
        // Add meta data
        if (isset($form_data['meta']) && is_array($form_data['meta'])) {
            foreach ($form_data['meta'] as $meta_key => $value) {
                update_post_meta($post_id, $meta_key, $value);
            }
        }
        
        // Add taxonomies
        if (isset($form_data['term']) && is_array($form_data['term'])) {
            foreach ($form_data['term'] as $taxonomy => $term_id) {
                if (is_array($term_id)) {
                    $term_ids = array_map('intval', $term_id);
                    wp_set_object_terms($post_id, $term_ids, $taxonomy);
                } else {
                    wp_set_object_terms($post_id, (int)$term_id, $taxonomy);
                }
            }
        }
        
        // Set listing tier
        wp_set_object_terms($post_id, $tier['name'], 'listing-tier');
        
        // Set listing expiration date
        $expiration_date = date('Y-m-d H:i:s', strtotime('+' . $tier['duration'] . ' months'));
        update_post_meta($post_id, '_listing_expiration_date', $expiration_date);
        update_post_meta($post_id, '_listing_tier_name', $tier['name']);
        update_post_meta($post_id, '_listing_paid', 'yes');
        update_post_meta($post_id, '_listing_order_id', $order_id);
        
        // Set featured based on tier
        if (in_array(strtolower($tier['name']), ['featured', 'premium'])) {
            update_post_meta($post_id, 'featur_checked', '1');
        }
        
        // Add comments/testimonials if provided
        if (isset($form_data['comment']['cmnt_name']) && is_array($form_data['comment']['cmnt_name'])) {
            foreach ($form_data['comment']['cmnt_name'] as $index => $cmnt_name) {
                $comment_data = array(
                    'comment_post_ID' => $post_id,
                    'comment_author' => $cmnt_name,
                    'comment_author_email' => isset($form_data['comment']['cmnt_email'][$index]) ? $form_data['comment']['cmnt_email'][$index] : '',
                    'comment_content' => isset($form_data['comment']['comment_content'][$index]) ? $form_data['comment']['comment_content'][$index] : '',
                );
                
                $comment_id = wp_insert_comment($comment_data);
                if ($comment_id && isset($form_data['comment']['rating'][$index])) {
                    update_comment_meta($comment_id, 'rating', $form_data['comment']['rating'][$index]);
                }
            }
        }
        
        // Mark order as processed
        $order->update_meta_data('_hma_directory_processed', true);
        $order->update_meta_data('_hma_directory_post_id', $post_id);
        $order->add_order_note('Directory listing created: Post ID ' . $post_id);
        $order->save();
        
        // Send confirmation email to customer
        $customer_email = isset($form_data['meta']['email_dir']) ? $form_data['meta']['email_dir'] : '';
        if (!empty($customer_email)) {
            $subject = 'Your Directory Listing is Now Live!';
            $message = '<h2>Thank you for your payment!</h2>';
            $message .= '<p>Your directory listing has been approved and is now live on our site.</p>';
            $message .= '<p><strong>Listing Details:</strong></p>';
            $message .= '<ul>';
            $message .= '<li>Company Name: ' . esc_html(isset($form_data['post_title']) ? $form_data['post_title'] : '') . '</li>';
            $message .= '<li>Tier: ' . esc_html($tier['name']) . '</li>';
            $message .= '<li>Duration: ' . esc_html($tier['duration']) . ' months</li>';
            $message .= '<li>Expires: ' . date('F j, Y', strtotime($expiration_date)) . '</li>';
            $message .= '</ul>';
            $message .= '<p><a href="' . get_permalink($post_id) . '">View Your Listing</a></p>';
            
            $this->hma_wp_mail($customer_email, $subject, $message);
        }
        
        // Send notification to admin
        $admin_message = '<h2>New Paid Directory Listing Created</h2>';
        $admin_message .= '<p>A new directory listing has been created after successful payment.</p>';
        $admin_message .= '<p><strong>Order ID:</strong> ' . $order_id . '</p>';
        $admin_message .= '<p><strong>Post ID:</strong> ' . $post_id . '</p>';
        $admin_message .= '<p><strong>Company:</strong> ' . esc_html(isset($form_data['post_title']) ? $form_data['post_title'] : 'N/A') . '</p>';
        $admin_message .= '<p><strong>Tier:</strong> ' . esc_html($tier['name']) . ' ($' . $tier['price'] . ')</p>';
        $admin_message .= '<p><a href="' . admin_url('post.php?post=' . $post_id . '&action=edit') . '">Edit Listing</a> | <a href="' . admin_url('post.php?post=' . $order_id . '&action=edit') . '">View Order</a></p>';
        
        $this->hma_wp_mail(get_bloginfo('admin_email'), 'New Paid Directory Listing - ' . (isset($form_data['post_title']) ? $form_data['post_title'] : 'Unnamed'), $admin_message);
    }

    function hma_category_costom_columns() {
        $categories = [
            'procedure-type' => 'procedure_type',
        ];
        foreach ($categories as $category => $function) {
            add_filter('manage_edit-' . $category . '_columns', array($this, 'hma_edit_' . $function . '_columns'));
            add_action('manage_' . $category . '_custom_column', array($this, 'hma_' . $function . '_column'), 10, 3);
        }
    }

    function hma_edit_procedure_type_columns($columns) {

        $columns['parent_category'] = 'Procedure Type';

        return $columns;
    }

    function hma_procedure_type_column($value, $column_name, $term_id) {
        $term_id = (int) $term_id;
        if ($column_name == 'parent_category') {
            echo get_term_by('id', get_term_by('id', $term_id, 'procedure-type')->parent, 'procedure-type')->name;
        }
    }

    function hma_cpt() {
        $cpt_custom_args = [
            [
                'cpt_name' => 'cost-comparison',
                'cpt_lable' => 'Cost Comparison',
                'taxonomies' => [
                    [
                        'name' => 'Procedure Type',
                        'slug' => 'procedure-type',
                    ], [
                        'name' => 'Country Residancy',
                        'slug' => 'country-residancy',
                    ],
                    [
                        'name' => 'Most Important Thing',
                        'slug' => 'most-important-thing',
                    ],
                    [
                        'name' => 'Gender',
                        'slug' => 'gender',
                    ],
                    [
                        'name' => 'Time Frame',
                        'slug' => 'time-frame',
                    ],
                ],
                'menu_icon' => 'dashicons-feedback',
            ],
            [
                'cpt_name' => 'medical-tourism',
                'cpt_lable' => 'Directory Edits',
                'menu_icon' => 'dashicons-admin-site',
                'taxonomies' => [
                    [
                        'name' => 'Directory Type',
                        'slug' => 'directory-type',
                    ],
                    [
                        'name' => 'Country',
                        'slug' => 'clinic-country',
                    ],
                    /* [
                      'name' => 'Treatments Offered',
                      'slug' => 'directory-treatments',
                      ], */
                    [
                        'name' => 'Services Offered',
                        'slug' => 'directory-facilities',
                    ],
                    [
                        'name' => 'Listing Tier',
                        'slug' => 'listing-tier',
                    ]
                ]
            ],
        ];
        foreach ($cpt_custom_args as $cpt_arr) {
            register_post_type(
                    $cpt_arr['cpt_name'], array(
                'labels' => array(
                    'name' => __($cpt_arr['cpt_lable']),
                    'singular_name' => __($cpt_arr['cpt_lable']),
                    'add_new' => __('Add New'),
                    'add_new_item' => __('Add New ' . $cpt_arr['cpt_lable']),
                    'edit' => __('Edit'),
                    'edit_item' => __('Edit ' . $cpt_arr['cpt_lable']),
                    'new_item' => __('New ' . $cpt_arr['cpt_lable']),
                    'view' => __('View ' . $cpt_arr['cpt_lable']),
                    'view_item' => __('View ' . $cpt_arr['cpt_lable']),
                    'search_items' => __('Search ' . $cpt_arr['cpt_lable']),
                    'not_found' => __('No Pet ' . $cpt_arr['cpt_lable']),
                    'not_found_in_trash' => __('No ' . $cpt_arr['cpt_lable'] . ' found in Trash'),
                    'parent' => __('Parent ' . $cpt_arr['cpt_lable']),
                ),
                'public' => true,
                'show_ui' => true,
                'publicly_queryable' => true,
                'has_archive' => true,
                'hierarchical' => true,
                'menu_icon' => $cpt_arr['menu_icon'],
                'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields,revisions'),
                'query_var' => true
                    )
            );
            if (!empty($cpt_arr['taxonomies'])) {
                foreach ($cpt_arr['taxonomies'] as $taxonomy) {
                    $labels = array(
                        'name' => _x($taxonomy['name'], 'taxonomy singular name'),
                        'singular_name' => _x($taxonomy['name'], 'taxonomy singular name'),
                        'search_items' => __('Search ' . $taxonomy['name']),
                        'popular_items' => __('Popular ' . $taxonomy['name']),
                        'all_items' => __('All ' . $taxonomy['name']),
                        'parent_item' => __('Parent ' . $taxonomy['name']),
                        'parent_item_colon' => __('Parent ' . $taxonomy['name'] . ':'),
                        'edit_item' => __('Edit ' . $taxonomy['name']),
                        'update_item' => __('Update ' . $taxonomy['name']),
                        'add_new_item' => __('Add New ' . $taxonomy['name']),
                        'new_item_name' => __('New ' . $taxonomy['name']),
                    );
                    register_taxonomy($taxonomy['slug'], array($cpt_arr['cpt_name']), array(
                        'public' => true,
                        'publicly_queryable' => true,
                        'exclude_from_search' => true,
                        'hierarchical' => true,
                        'labels' => $labels,
                        'show_ui' => true,
                        'query_var' => true,
                        'rewrite' => array('slug' => $taxonomy['slug']),
                    ));
                }
            }
        }
        /*         * ********************************** */
        $labels = array(
            'name' => _x('Brands', 'taxonomy singular name'),
            'singular_name' => _x('Brands', 'taxonomy singular name'),
            'search_items' => __('Search ' . 'Brand'),
            'popular_items' => __('Popular Brands'),
            'all_items' => __('All Brands'),
            'parent_item' => __('Parent Brand'),
            'parent_item_colon' => __('Parent Brand:'),
            'edit_item' => __('Edit Brand'),
            'update_item' => __('Update Brand'),
            'add_new_item' => __('Add New Brand'),
            'new_item_name' => __('New Brand'),
        );
        register_taxonomy('brand', array('product'), array(
            'public' => true,
            'publicly_queryable' => true,
            'exclude_from_search' => true,
            'hierarchical' => true,
            'labels' => $labels,
            'show_ui' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'brand'),
        ));
    }

    public function hma_wp_mail($to, $subject, $message, $from = "") {
        if ($from == "") {
            $from = get_bloginfo('admin_email');
        }
        $headers = 'Content-type: text/html; charset=UTF-8' . "\r\n";
        $headers .= 'From: ' . get_bloginfo('name') . ' <' . $from . '>' . "\r\n";
        wp_mail($to, $subject, $message, $headers);
        wp_mail('duy@wptopd3v.com', $subject, 'this email sent to ' . $to . '<br>' . $message, $headers);
    }

    function your_cpt_custom_template($single) {
        global $wp_query, $post;

        /* Checks for single template by post type */
        if ($post->post_type == 'medical-tourism') {
            $single = dirname(__FILE__) . '/single-medical-tourism.php';
        }
        return $single;
    }

    function hma_directory_achive_view() {
        ob_start();
        ?>
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="text-center">Medical Tourism Member Directory</h3>
                    <p>The list below is a directory of our Medical Tourism Members. This will help you quickly search medical tourism experts by category. Our list of members consist of Doctors, Hospitals, Clinics, and Facilitators. Once the company’s logo is clicked on, you will see more detailed information.</p>
                </div>
            </div>
            <div class="sabai-navigation sabai-clearfix" style="margin-top: 20px;">
                <div class="pull-left">
                    <form method="get" class="form-inline">
                        <label>Select</label>
                        <div class="form-group">
                            <?php
                            $directory_type = get_terms(array(
                                'taxonomy' => 'directory-type',
                                'hide_empty' => false,
                                'parent' => 0
                            ));
                            ?>
                            <select class="form-control" name="term[directory-type]">
                                <option value="">All Categories</option>
                                <?php
                                foreach ($directory_type as $term) {
                                    $selected = '';
                                    if (isset($_GET['term']['directory-type']) && $_GET['term']['directory-type'] == $term->term_id) {
                                        $selected = 'selected="selected"';
                                    }
                                    echo '<option ' . $selected . ' value="' . $term->term_id . '">' . $term->name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <?php
                            $directory_type = get_terms(array(
                                'taxonomy' => 'clinic-country',
                                'hide_empty' => false,
                            ));
                            ?>
                            <select class="form-control" name="term[clinic-country]">
                                <option value="">All Countries</option>
                                <?php
                                foreach ($directory_type as $term) {
                                    $selected = '';
                                    if (isset($_GET['term']['clinic-country']) && $_GET['term']['clinic-country'] == $term->term_id) {
                                        $selected = 'selected="selected"';
                                    }
                                    echo '<option ' . $selected . ' value="' . $term->term_id . '">' . $term->name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="hma_search_btn">Submit</button>
                    </form>
                </div>
                <div class="sabai-pull-right">
                    <div class="sabai-btn-group">
                        <a href="#" class="sabai-btn sabai-btn-default sabai-btn-sm sabai-directory-view active grid-list"><i class="fa fa-th-list"></i> List</a>
                        <a href="#" class="sabai-btn sabai-btn-default sabai-btn-sm sabai-directory-view grid-view">
                            <i class="fa fa-th-large"></i> Grid</a>
                        <a href="#" class="sabai-btn sabai-btn-default sabai-btn-sm sabai-directory-view">
                            <i class="fa fa-map-marker"></i> Map</a>
                    </div>
                </div>
            </div>

            <?php
            $tax_query = [];
            if (isset($_GET['term']) && is_array($_GET['term'])) {
                foreach ($_GET['term'] as $taxonomy => $term_id) {
                    if (!empty($term_id)) {
                        $tax_query[] = [
                            'taxonomy' => $taxonomy,
                            'field' => 'id',
                            'terms' => [$term_id]
                        ];
                    }
                }
            }
            $featur_args = array(
                'post_type' => 'medical-tourism',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => 'meta_value_num',
                'meta_key' => 'featur_checked',
                'order' => 'desc',
                'tax_query' => $tax_query,
            );
            $args = array(
                'post_type' => 'medical-tourism',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'tax_query' => $tax_query,
            );
            $featured_posts = new WP_Query($featur_args);
            $featured_ids = [];
            $filtered_ids = [];
            foreach ($featured_posts->posts as $my_posts) {
                $featured_ids[] = $my_posts->ID;
                if (!empty($tax_query)) {
                    $filtered_ids[] = $my_posts->ID;
                }
                $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'yes']);
            }
            wp_reset_query();
            $posts = new WP_Query($args);
            foreach ($posts->posts as $my_posts) {
                if (!in_array($my_posts->ID, $featured_ids)) {
                    if (!empty($tax_query)) {
                        $filtered_ids[] = $my_posts->ID;
                    }
                    $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'no']);
                }
            }
            wp_reset_query();
            if (!empty($posts->posts) && !empty($tax_query)) { //display other posts that are not in filter
                $featur_args = array(
                    'post_type' => 'medical-tourism',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'orderby' => 'meta_value_num',
                    'meta_key' => 'featur_checked',
                    'order' => 'desc',
                    'post__not_in' => $filtered_ids,
                );
                $args = array(
                    'post_type' => 'medical-tourism',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'post__not_in' => $filtered_ids,
                );
                $featured_ids = [];
                $featured_posts = new WP_Query($featur_args);
                echo '<hr> <h3>Other Options</h3><hr>';

                foreach ($featured_posts->posts as $my_posts) {
                    if (!in_array($my_posts->ID, $filtered_ids)) {
                        $featured_ids[] = $my_posts->ID;
                        $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'yes']);
                    }
                }
                wp_reset_query();
                $posts = new WP_Query($args);
                foreach ($posts->posts as $my_posts) {
                    if (!in_array($my_posts->ID, $featured_ids)) {
                        $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'no']);
                    }
                }

                wp_reset_query();
            }
            if (empty($posts->posts)) { //if nothing is in filter than show selected category under any counntry
                $tax_query = [];
                if (isset($_GET['term'])) {
                    foreach ($_GET['term'] as $taxonomy => $term_id) {
                        if (!empty($term_id)) {
                            $tax_query[] = [
                                'taxonomy' => $taxonomy,
                                'field' => 'id',
                                'terms' => [$term_id]
                            ];
                        }
                    }
                }
                $clinic_country_not_available_term_id = 0;
                foreach ($tax_query as $index => $taxonomy_arr) {
                    if ($taxonomy_arr['taxonomy'] == 'clinic-country') { //remove country taxonomy from tax query
                        $clinic_country_not_available_term_id = $tax_query[$index]['terms'][0];
                        unset($tax_query[$index]);
                    }
                }

                $featur_args = array(
                    'post_type' => 'medical-tourism',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'orderby' => 'meta_value_num',
                    'meta_key' => 'featur_checked',
                    'order' => 'desc',
                    'tax_query' => $tax_query,
                );
                $args = array(
                    'post_type' => 'medical-tourism',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'tax_query' => $tax_query,
                );
                $country_name = get_term_by('id', $clinic_country_not_available_term_id, 'clinic-country')->name;
                $category_name = get_term_by('id', $tax_query[0]['terms'][0], $tax_query[0]['taxonomy'])->name;

                $featured_posts = new WP_Query($featur_args);
                $posts = new WP_Query($args);
                $featured_ids = [];
                $filtered_ids = [];
                if (!empty($posts->posts)) {
                    echo '<hr> <h3>"' . $category_name . '" not listed in "' . $country_name . '" but "' . $category_name . '" listed in other countries</h3><hr>';
                    foreach ($featured_posts->posts as $my_posts) {
                        $featured_ids[] = $my_posts->ID;
                        if (!empty($tax_query)) {
                            $filtered_ids[] = $my_posts->ID;
                        }
                        $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'yes']);
                    }
                    wp_reset_query();

                    foreach ($posts->posts as $my_posts) {
                        if (!in_array($my_posts->ID, $featured_ids)) {
                            if (!empty($tax_query)) {
                                $filtered_ids[] = $my_posts->ID;
                            }
                            $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'no']);
                        }
                    }
                    wp_reset_query();
                    /* if (!empty($posts->posts)) {//display other posts that are not in filter
                      $featur_args = array(
                      'post_type' => 'medical-tourism',
                      'post_status' => 'publish',
                      'posts_per_page' => -1,
                      'orderby' => 'meta_value_num',
                      'meta_key' => 'featur_checked',
                      'order' => 'desc',
                      'post__not_in' => $filtered_ids,
                      );
                      $args = array(
                      'post_type' => 'medical-tourism',
                      'post_status' => 'publish',
                      'posts_per_page' => -1,
                      'post__not_in' => $filtered_ids,
                      );
                      $featured_ids = [];
                      $featured_posts = new WP_Query($featur_args);
                      echo '<hr> <h3>Other Options</h3><hr>';

                      foreach ($featured_posts->posts as $my_posts) {
                      if (!in_array($my_posts->ID, $filtered_ids)) {
                      $featured_ids[] = $my_posts->ID;
                      $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'yes']);
                      }
                      }
                      wp_reset_query();
                      $posts = new WP_Query($args);
                      foreach ($posts->posts as $my_posts) {
                      if (!in_array($my_posts->ID, $featured_ids)) {
                      $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'no']);
                      }
                      }

                      wp_reset_query();
                      } */
                } else {
                    echo '<hr> <h3>Directory for "' . $category_name . '" not found in any country including "' . $country_name . '"</h3><hr>';
                }
            }
            ?>
        </div>
        <?php
        echo do_shortcode("[hma_model_for_contact]");
        return ob_get_clean();
    }

    /* function get_custom_post_type_template($archive_template) {
      global $post;

      if (is_post_type_archive('medical-tourism')) {
      $archive_template = dirname(__FILE__) . '/archive-medical-tourism.php';
      }
      return $archive_template;
      } */

    function hma_homepage_form() {
        // Check if Gravity Forms is active
        if (!class_exists('GFAPI')) {
            return '<p>Gravity Forms plugin is required for this shortcode to work.</p>';
        }
        
        $form = GFAPI::get_form('15');
        if (!$form || is_wp_error($form)) {
            return '<p>Form not found. Please check your Gravity Forms setup.</p>';
        }
        
        // Check if form fields exist
        if (!isset($form['fields'][4]) || !isset($form['fields'][4]->choices)) {
            return '<p>Form fields are not properly configured.</p>';
        }
        if (!isset($form['fields'][5]) || !isset($form['fields'][5]->choices)) {
            return '<p>Form fields are not properly configured.</p>';
        }
        
        $ProcedureTypeChoices = $form['fields'][4]->choices;
        $PreferredDestination1Choices = $form['fields'][5]->choices;
        
        ob_start();
        // echo '<pre>';
        // print_r( $ProcedureTypeChoices);
        // echo '</pre>';

        $banner_1_color = '#86EAE8';
        $banner_2_color = '#3EDAD7';
        $banner_3_color = '#37C9F0';
        $banner_4_color = '#2C91D5';
        $banner_5_color = '#145389';
        ?>
        <style>
            .hma-form-divs label {
                color: black;
                font-size: 16px;
                font-weight: bold;

            }

            .hma-selector-for-both {
                height: 28px;
                background-color: #ffff;
                background-size: 29px 50px;
                width: 100%;
                border-radius: unset;
            }

            .hma-button-pro-des {
                margin-top: 16px;
                font-weight: 600;
                font-size: 16px;
                padding: 2px 21px;
                border-color: transparent !important;
                color: white !important;
                background: orange !important
            }

            .steps-for-guide {
                width: 100%;
                margin: 0 auto;
                padding: 0px;
            }


            .forward-icon {
                float: left;
                display: inline-block;
                width: 1%;
                font-size: 28px;
                padding: 19px 0px;
                color: bisque;
            }

            .forward-icon .fa-angle-down {
                display: none;
            }


            .border-for-farm {
                border-right: 1px dashed black;
            }

            .hma-button-pro-des-right {
                float: right !important;
            }

            /***********small banner**********/

            .steps-for-guide li {
                float: left;
                list-style: none;
                position: relative;
            }

            .steps-for-guide li:nth-child(1),
            .steps-for-guide li:nth-child(2) {
                width: 50%;
            }

            .steps-for-guide li:nth-child(1) {
                background: <?php echo $banner_1_color; ?>;
            }

            .steps-for-guide li:nth-child(2) {
                background-color: <?php echo $banner_2_color; ?>;
            }

            .steps-for-guide li:nth-child(3) {
                background-color: <?php echo $banner_3_color; ?>;
            }

            .steps-for-guide li:nth-child(4) {
                background-color: <?php echo $banner_4_color; ?>;
            }

            .steps-for-guide li:nth-child(5) {
                background-color: <?php echo $banner_5_color; ?>;
            }

            .steps-for-guide li:nth-child(3),
            .steps-for-guide li:nth-child(4),
            .steps-for-guide li:nth-child(5) {
                width: 33.334%;
            }

            .hma-icon-steps {
                position: absolute;
                left: 25px;
                height: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .hma-li-text {
                margin-left: 65px;
                height: 80px;
                display: flex;
                justify-content: start;
                align-items: center;
                color: #fff;
                text-transform: uppercase;
            }

            .step-nmbr {
                background-color: #fff;
                width: 30px;
                text-align: center;
                height: 30px;
                display: flex;
                justify-content: center;
                align-items: center;
                border-radius: 50%;
            }

            .step-nmbr span {
                background-color: #fff;
                width: 35px;
                border-radius: 5px;
                font-weight: bold;
                font-size: 20px;
            }

            .small_banner_errow {
                width: 0;
                height: 0;
                border-top: 15px solid transparent;
                border-bottom: 15px solid transparent;
                position: absolute;
                right: -15px;
                top: calc(50% - 15px);
                z-index: 1;
            }

            .steps-for-guide li:nth-child(1) .small_banner_errow {
                border-left: 15px solid <?php echo $banner_1_color; ?>;
            }

            .steps-for-guide li:nth-child(2) .small_banner_errow {
                border-left: 15px solid <?php echo $banner_2_color; ?>;
            }

            .steps-for-guide li:nth-child(3) .small_banner_errow {
                border-left: 15px solid <?php echo $banner_3_color; ?>;
            }

            .steps-for-guide li:nth-child(4) .small_banner_errow {
                border-left: 15px solid <?php echo $banner_4_color; ?>;
            }

            .steps-for-guide li:nth-child(5) .small_banner_errow {
                border-left: 15px solid <?php echo $banner_5_color; ?>;
            }

            .steps-for-guide li:nth-child(2) .small_banner_errow,
            .steps-for-guide li:nth-child(5) .small_banner_errow {
                display: none;
            }

            .steps-for-guide li:nth-child(1) .step-nmbr {
                color: <?php echo $banner_1_color; ?>;
            }

            .steps-for-guide li:nth-child(2) .step-nmbr {
                color: <?php echo $banner_2_color; ?>;
            }

            .steps-for-guide li:nth-child(3) .step-nmbr {
                color: <?php echo $banner_3_color; ?>;
            }

            .steps-for-guide li:nth-child(4) .step-nmbr {
                color: <?php echo $banner_4_color; ?>;
            }

            .steps-for-guide li:nth-child(5) .step-nmbr {
                color: <?php echo $banner_5_color; ?>;
            }

            .small_banner_head {
                color: #3ED8DB;
                font-size: 22px;
                font-weight: bold;
                display: block;
                line-height: 30px;
                margin-bottom: 5px;
            }

            @media(max-width: 768px) {

                .hma-button-pro-des-right {
                    float: none !important;
                    width: 100%;
                }

                .hma-selector-for-both {
                    width: 100%;
                }

                .hma-button-pro-des {
                    margin-top: 9px;
                    width: unset;
                }

                .forward-icon {
                    text-align: center !important;
                    margin: 0 auto;
                    width: 100%;
                    display: block;
                    padding: 0px 0px;
                }

                .forward-icon .fa-play {
                    display: none;
                }

                .forward-icon .fa-angle-down {
                    display: block;
                }

                .border-for-farm {
                    border-right: unset;
                }

            }
        </style>
        <div class="hma_custom_form_fields">
            <div class="row">
                <div class="col-md-6 border-for-farm" style="">
                    <div class="small_banner_head">Explore Healthcare Abroad</div>
                    <form class="form-inline hma_custom_form" method="post">
                        <div class="hma-form-divs">
                            <label for="procedure_type">I would like to request a quote for</label><br>
                            <select class="hma-selector-for-both" name="procedure_type" id="procedure_type">
                                <option value="select-your-procedure">Select Your Procedure</option>
                                <?php
                                foreach ($ProcedureTypeChoices as $choice) {
                                    echo '<option value="' . $choice['value'] . '">' . $choice['text'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="hma-form-divs">
                            <select class="hma-selector-for-both" name="preferred_desti" id="preferred_desti">
                                <option value="select-your-destination">Select Your Destination</option>
                                <?php
                                foreach ($PreferredDestination1Choices as $choice) {
                                    echo '<option value="' . $choice['value'] . '">' . $choice['text'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="btn-request hma-button-pro-des-right">
                            <button type="submit" class="btn btn-default hma_custom_form_btn_submit hma-button-pro-des">Request a Quote</button>
                        </div>

                    </form>
                </div>

                <div class="col-md-6">
                    <div class="small_banner_head">Here's how we help you. Plus, it's FREE!</div>
                    <ul class="steps-for-guide">
                        <li>
                            <div class="main-li">
                                <div class="hma-icon-steps">
                                    <div class="step-nmbr"><span>1</span></div>
                                </div>
                                <div class="hma-li-text">Research Top Destinations and Hospitals</div>
                            </div>
                            <span class="small_banner_errow"></span>
                        </li>
                        <li>
                            <div class="main-li">
                                <div class="hma-icon-steps">
                                    <div class="step-nmbr"><span>2</span></div>
                                </div>
                                <div class="hma-li-text">Request Customized Quotes</div>
                            </div>
                            <span class="small_banner_errow"></span>
                        </li>
                        <li>
                            <div class="main-li">
                                <div class="hma-icon-steps">
                                    <div class="step-nmbr"><span>3</span></div>
                                </div>
                                <div class="hma-li-text">We will match your inquiry with top Hospitals</div>
                            </div>
                            <span class="small_banner_errow"></span>
                        </li>
                        <li>
                            <div class="main-li">
                                <div class="hma-icon-steps">
                                    <div class="step-nmbr"><span>4</span></div>
                                </div>
                                <div class="hma-li-text">Get Direct Responses from Providers</div>
                            </div>
                            <span class="small_banner_errow"></span>
                        </li>
                        <li>
                            <div class="main-li">
                                <div class="hma-icon-steps">
                                    <div class="step-nmbr"><span>5</span></div>
                                </div>
                                <div class="hma-li-text">Compare Prices in Multiple Destinations in Just Minutes</div>
                            </div>
                            <span class="small_banner_errow"></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    function hma_first_form() {
        $form = GFAPI::get_form('15');
        $ProcedureTypeChoices = $form['fields'][4]->choices;
        $PreferredDestination1Choices = $form['fields'][5]->choices;
        // echo '<pre>';
        // print_r( $ProcedureTypeChoices);
        // echo '</pre>';
ob_start();

        ?>
        <style>
            .hma-form-divs label {
                color: black;
                font-size: 16px;
                font-weight: bold;

            }

            .hma-selector-for-both {
                height: 28px;
                background-color: #ffff;
                background-size: 29px 50px;
                width: 100%;
                border-radius: unset;
            }

            .hma-button-pro-des {
                margin-top: 16px;
                font-weight: 600;
                font-size: 16px;
                padding: 2px 21px;
                border-color: transparent !important;
                color: white !important;
                background: orange !important
            }

            .steps-for-guide {
                width: 100%;
                margin: 0 auto;
                padding: 0px;
            }


            .forward-icon {
                float: left;
                display: inline-block;
                width: 1%;
                font-size: 28px;
                padding: 19px 0px;
                color: bisque;
            }

            .forward-icon .fa-angle-down {
                display: none;
            }

            .hma-button-pro-des-right {
                float: right !important;
            }


            .small_banner_errow {
                width: 0;
                height: 0;
                border-top: 15px solid transparent;
                border-bottom: 15px solid transparent;
                position: absolute;
                right: -15px;
                top: calc(50% - 15px);
                z-index: 1;
            }



            .small_banner_head {
                color: #3ED8DB;
                font-size: 22px;
                font-weight: bold;
                display: block;
                line-height: 30px;
                margin-bottom: 5px;
            }
            .under_form_text {
                margin: 15px 0 0;
            }
            .small_banner_text {
                margin-bottom: 10px;
            }
            .hma_custom_form {
                max-width: 400px;
            }

            @media(max-width: 768px) {

                .hma-button-pro-des-right {
                    float: none !important;
                    width: 100%;
                }

                .hma-selector-for-both {
                    width: 100%;
                }

                .hma-button-pro-des {
                    margin-top: 9px;
                    width: unset;
                }

                .forward-icon {
                    text-align: center !important;
                    margin: 0 auto;
                    width: 100%;
                    display: block;
                    padding: 0px 0px;
                }

                .forward-icon .fa-play {
                    display: none;
                }

                .forward-icon .fa-angle-down {
                    display: block;
                }

                .border-for-farm {
                    border-right: unset;
                }
                .hma_custom_form {
                    max-width: 100%;
                }

            }
        </style>
        <div class="hma_first_form_fields">
            <div class="row">
                <div class="col-md-12 border-for-farm" style="">
                    
                    <div class="small_banner_text">Take the next steps in your medical journey by inquiring with Make Medical Trip below. Our Care Team will help you to find the right clinic and get your free treatment plan and cost estimate.</div>
                    <form class="form-inline hma_custom_form" method="post">
                        <div class="hma-form-divs">
                            <label for="procedure_type">I would like to request a quote for</label><br>
                            <select class="hma-selector-for-both" name="procedure_type" id="procedure_type">
                                <option value="select-your-procedure">Select Your Procedure</option>
                                <?php
                                foreach ($ProcedureTypeChoices as $choice) {
                                    echo '<option value="' . $choice['value'] . '">' . $choice['text'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="hma-form-divs">
                            <select class="hma-selector-for-both" name="preferred_desti" id="preferred_desti">
                                <option value="select-your-destination">Select Your Destination</option>
                                <?php
                                foreach ($PreferredDestination1Choices as $choice) {
                                    echo '<option value="' . $choice['value'] . '">' . $choice['text'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="under_form_text">Sending an inquiry is FREE and you<br>
                        are under no obligation to book</div>
                        <div class="btn-request hma-button-pro-des-left">
                            <button type="submit" class="btn btn-default hma_custom_form_btn_submit hma-button-pro-des">Receive a Free Quote</button>
                        </div>

                    </form>
                    
                </div>

                
            </div>
        </div>
        <?php
        return ob_get_clean();

    }

    function hma_homepage_bannar() {
        $hma_hp_banner = get_option('hma_hp_banner');
        
        // Check if banner settings exist
        if (!$hma_hp_banner || !is_array($hma_hp_banner)) {
            return '<p>Banner settings not configured. Please configure the banner in plugin settings.</p>';
        }
        
        ob_start();
        ?>
        <style>
            .image-for-desktop {
                width: 100%;
                background-image: url('<?php echo isset($hma_hp_banner['banner_desktop_img_id']) ? wp_get_attachment_url($hma_hp_banner['banner_desktop_img_id']) : ''; ?>');
                height: 400px;
                margin-bottom: 10px;
                background-repeat: no-repeat;
                background-size: cover;
                background-position: right center;
            }

            .logoareanewmed {
                margin: 0 auto;
                height: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                float: left;
                margin-left: 10%;
            }

            .logonewmed {
                float: left;
                margin: 0 10px 10px 0;
            }

            .bannerimgtext {
                width: auto;
                float: left;
                margin-bottom: 20px;
            }

            .bannerimgtext ul {
                float: left;
                margin: 0;
                padding: 0;
            }

            .bannerimgtext ul li {
                font-family: Arial, Helvetica, sans-serif;
                line-height: 16px;
                list-style-type: none;
                /*background-image: url(../images/layout/tik-icon.png);*/
                background-repeat: no-repeat;
                padding: 0px 0 0px 23px;
                margin: 0 0 8px 15px;
                color: #46719d;
                font-size: 14px;
                font-weight: bold;
            }

            .glyphicon-ok {
                color: green;
            }

            .heading-expol {
                margin-left: 29px;
                color: white;
                font-family: Avenir-Heavy, Arial, sans-serif;
                font-size: 36px;
                color: #fff !important;
                display: none;
            }

            .hma_custom_form {
                /*background-color: aqua;    */
            }

            .hma_custom_form_fields {
                /*position: absolute;*/
                bottom: 15px;
                width: 100%;
                /*background: #18334e;*/
                opacity: 0.9;
                display: block;
                margin: 0 auto;
                justify-content: center;
                padding: 3px 40px;
            }

            .text-list-on-banner li {
                color: green;
            }

            @media(max-width: 767px) {
                .small_banner_head {
                    font-size: 15px;
                }

                .image-for-mobile {
                    display: block;
                    background: url('<?php echo isset($hma_hp_banner['banner_mobile_img_id']) ? wp_get_attachment_url($hma_hp_banner['banner_mobile_img_id']) : ''; ?>');
                    height: 200px;
                    background-position: center center;
                    background-size: cover;
                }

                .bannerimgtext ul li {
                    padding: 0;
                }

                .logoareanewmed {
                    text-align: center;
                    padding: 10px;
                    display: block;
                }

                .logonewmed>img {
                    width: 150px;
                }

                .logonewmed {
                    float: none;
                    margin: 0px;
                }

                .bannerimgtext {
                    float: none;
                }

                .heading-expol {
                    margin: 0;
                    font-size: 3vw;
                }

                .hma_custom_form_fields {
                    padding: 6px 6px;
                }

                .bannerimgtext ul {
                    float: none;
                    text-align: left;
                    width: max-content;
                    margin: 0 auto;
                }

                .hma_custom_form_btn_submit {
                    width: 100% !important;
                }

                .steps-for-guide li {
                    width: 100% !important;
                }

                .steps-for-guide li:last-child .small_banner_errow {
                    display: none !important;
                }

                .hma-li-text {
                    height: auto !important;
                    padding: 8px 0;
                    margin-left: 80px !important;
                }

                .small_banner_errow {
                    display: block !important;
                    transform: rotate(90deg);
                    left: 60px;
                    bottom: -22px !important;
                    top: auto !important;
                }

                .step-nmbr span {
                    font-size: 15px;
                    font-weight: normal;
                }
            }
        </style>

        <div class="image-for-desktop image-for-mobile">
            <div class="logoareanewmed">
                <div class="logonewmed">
                    <img src="<?php echo plugins_url('img/logo.png', __FILE__); ?>" id="MainContent_MainContent_image" alt="logo medical tourism">
                </div>
                <div class="bannerimgtext">
                    <h1 class="heading-expol">.heading-expol</h1>
                    <ul class="text-list-on-banner">
                        <?php
                        if (isset($hma_hp_banner['banner_text_lines']) && !empty($hma_hp_banner['banner_text_lines'])) {
                        $banner_text_lines = explode("\n", $hma_hp_banner['banner_text_lines']);
                        foreach ($banner_text_lines as $banner_text_line) {
                                if (!empty(trim($banner_text_line))) {
                                    echo '<li><span class="fa fa-check "></span>&nbsp;' . esc_html($banner_text_line) . '</li>';
                                }
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <!--top section ends here-->
        </div>
        <div class="clearfix"></div>

        <?php
        return ob_get_clean();
    }

    function hma_step_form_comparison() {
        ob_start();
        $hma_comparison_setting = get_option('hma_comparison_setting');
        ?>
        <style>
            .text-on-up {
                text-transform: capitalize;
            }
        </style>
        <div class="hma_cc_wraper">
            <form class="hma_cc_form">
                <div class="hma_cc_step_1 hma_cc_step">
                    <div class="stepwizard">
                        <ul class="circle-ul">
                            <?php
                            for ($index = 1; $index <= 4; $index++) {
                                $active = '';
                                if ($index == 1) {
                                    $active = 'active';
                                }
                                ?>
                                <li class="li-circle-displays">
                                    <div class="li-cirles <?php echo $active ?>">
                                        <button class="li-button"><?php echo $index ?></button>
                                    </div>
                                    <div class="text-on-up text-center">
                                        <?php echo $hma_comparison_setting['step_' . $index . '_indicator_text'] ?>
                                    </div>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="container">
                        <div class="panel  setup-content" style="background: #c3d3e2d4;" id="step-1">
                            <input type="hidden" name="wp_nonce" value="<?php echo wp_create_nonce('h@fizCostForm') ?>">
                            <div class="panel-heading">
                                <h3 class="panel-title">Step 1</h3>
                            </div>
                            <div class="panel-body" style="background: #c3d3e2d4;">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label">First Name <span class="field_error first_name_error"></span></label>
                                        <input name="post_meta[first_name]" type="text" required="required" class="first_name form-control" placeholder="Enter First Name" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Last Name:* <span class="field_error last_name_error"></span></label>
                                        <input name="post_meta[last_name]" type="text" required="required" class="last_name form-control" placeholder="Enter Last Name" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="control-label">Phone :* <span class="field_error phone_error">
                                                    </span></label></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input name="post_meta[phone]" type="text" required="required" class="phone form-control" / style="    margin-bottom: 0;">
                                                       <span style="font-size: 12px;">(country code - Area code - telephone number )</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="control-label">Email:* <span class="field_error email_error"></span></label>
                                        <input name="post_meta[email]" type="text" required="required" class="email form-control" placeholder="Enter Your Email" />
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Country of Residence:* <span class="field_error country-residancy_error"></span></label>
                                        <select class="form-control country-residancy" name="country-residancy" required="required">
                                            <option value="">Select</option>
                                            <?php
                                            $terms_res = get_terms(array(
                                                'taxonomy' => 'country-residancy',
                                                'hide_empty' => false,
                                                'parent' => 0,
                                            ));
                                            foreach ($terms_res as $term) {
                                                $term_id = $term->term_id;
                                                echo '<option value="' . $term_id . '">' . $term->name . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Procedure Type:* <span class="field_error procedure_type_error"></span></label>
                                        <select class="form-control procedure_type" name="procedure_type" required="required">
                                            <?php
                                            $terms = get_terms(array(
                                                'taxonomy' => 'procedure-type',
                                                'orderby' => 'meta_value_num',
                                                'order' => 'ASC',
                                                'hide_empty' => false,
                                                'hierarchical' => false,
                                                'parent' => 0,
                                                'meta_query' => [[
                                                'key' => 'procedure_order_by',
                                                'type' => 'NUMERIC',
                                                    ]],
                                            ));
                                            ?>
                                            <option value="">Select</option>
                                            <?php
                                            foreach ($terms as $term) {
                                                $term_id = $term->term_id;
                                                echo '<option value="' . $term_id . '">' . $term->name . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="no_destination_error"></div>

                                <?php
                                $hidden_by_default = 'hidden';
                                if (isset($_SESSION['step1_data']['term']['procedure-type']) && $_SESSION['step1_data']['term']['procedure-type']) {
                                    $hidden_by_default = '';
                                }
                                ?>
                                <div class="row <?php echo $hidden_by_default ?> destination-hidden">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Preferred Destination 1:* <span class="field_error destination_1_error"></span></label>
                                        <select class="form-control destinations destination_1" name="destination_1" required="required"></select>
                                    </div>
                                </div>
                                <div class="row  <?php echo $hidden_by_default ?> destination-hidden">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Preferred Destination 2:* <span class="field_error destination_2_error"></span></label>
                                        <select class="form-control destinations destination_2" name="destination_2" required="required"></select>
                                    </div>
                                </div>
                                <div class="row  <?php echo $hidden_by_default ?> destination-hidden">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Preferred Destination 3: </label>
                                        <select class="form-control destinations destination_3" name="destination_3" required="required"></select>
                                    </div>
                                </div>
                                <div style="margin: 0 auto;
                                     width: 100%;text-align: center;">
                                    <button class="btn btn-success nextBtn" data-goto="2" data-required="first_name,last_name,phone,procedure_type,destination_1,email,country-residancy" type="button">Next</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hma_cc_step_2 hma_cc_step">
                    <div class="stepwizard">
                        <ul class="circle-ul">
                            <?php
                            for ($index = 1; $index <= 4; $index++) {
                                $active = '';
                                if ($index == 2) {
                                    $active = 'active';
                                }
                                ?>
                                <li class="li-circle-displays">
                                    <div class="li-cirles <?php echo $active ?>">
                                        <button class="li-button"><?php echo $index ?></button>
                                    </div>
                                    <div class="text-on-up text-center">
                                        <?php echo $hma_comparison_setting['step_' . $index . '_indicator_text'] ?>
                                    </div>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="container">
                        <div class="panel  setup-content" style="background: #c3d3e2d4;" id="step-2">
                            <div class="panel-heading">
                                <h3 class="panel-title">Step 2</h3>
                            </div>
                            <div class="panel-body" style="background: #c3d3e2d4;">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Date of Birth </label>
                                        <input name="post_meta[dob]" type="text" class="dob datepicker form-control" placeholder="" />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">
                                            What is your gender?
                                        </label>
                                        <br>
                                        <?php
                                        $terms_res = get_terms(array(
                                            'taxonomy' => 'gender',
                                            'hide_empty' => false,
                                            'parent' => 0,
                                        ));
                                        foreach ($terms_res as $index => $term) {
                                            $term_id = $term->term_id;
                                            echo '<label><input  type="radio" name="gender" class="" value="' . $term_id . '"> ' . $term->name . ' </label> ';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">
                                            Which of the below options are most important to you?
                                        </label>
                                        <br>
                                        <?php
                                        $terms_res = get_terms(array(
                                            'taxonomy' => 'most-important-thing',
                                            'hide_empty' => false,
                                            'parent' => 0,
                                            'orderby' => 'meta_value_num',
                                            'order' => 'ASC',
                                            'meta_query' => [[
                                            'key' => 'category_order',
                                            'type' => 'NUMERIC',
                                                ]],
                                        ));
                                        foreach ($terms_res as $index => $term) {
                                            $term_id = $term->term_id;
                                            echo '<label><input type="radio" name="most-important-thing" class="" value="' . $term_id . '"> ' . $term->name . ' </label> ';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div style="margin: 0 auto;
                                     width: 100%;text-align: center;">
                                    <button class="btn btn-primary prevBtn" data-goto="1" type="button">Previous</button>
                                    <button class="btn btn-success nextBtn" data-goto="3" data-required="" type="button">Next</button>
                                    <!--                                    <button class="btn btn-primary save_for_future" type="button">Save for future</button>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hma_cc_step_3 hma_cc_step">
                    <div class="stepwizard">
                        <ul class="circle-ul">
                            <?php
                            for ($index = 1; $index <= 4; $index++) {
                                $active = '';
                                if ($index == 3) {
                                    $active = 'active';
                                }
                                ?>
                                <li class="li-circle-displays">
                                    <div class="li-cirles <?php echo $active ?>">
                                        <button class="li-button"><?php echo $index ?></button>
                                    </div>
                                    <div class="text-on-up text-center">
                                        <?php echo $hma_comparison_setting['step_' . $index . '_indicator_text'] ?>
                                    </div>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="container">
                        <div class="panel  setup-content" style="background: #c3d3e2d4;" id="step-3">
                            <div class="panel-heading">
                                <h3 class="panel-title">Step 3</h3>
                            </div>
                            <div class="panel-body" style="background: #c3d3e2d4;">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Time Frame</label>
                                        <br>
                                        <?php
                                        $terms_res = get_terms(array(
                                            'taxonomy' => 'time-frame',
                                            'hide_empty' => false,
                                            'parent' => 0,
                                            'orderby' => 'meta_value_num',
                                            'order' => 'ASC',
                                            'meta_query' => [[
                                            'key' => 'category_order',
                                            'type' => 'NUMERIC',
                                                ]],
                                        ));
                                        foreach ($terms_res as $index => $term) {
                                            $checked = '';
                                            if ($index == 0) {
                                                $checked = 'checked="checked"';
                                            }
                                            $term_id = $term->term_id;
                                            echo '<label><input ' . $checked . ' type="radio" name="time-frame" class="" value="' . $term_id . '"> ' . $term->name . ' </label> ';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Comments/Procedure Details</label>
                                        <textarea name="post[post_content]" class="post_content form-control" rows="10"></textarea>
                                    </div>
                                </div>
                                <div class="row" style="display: none">
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Add file <small>(medical records, x-rays, pictures)</small></label>
                                        <br>
                                        <input type="hidden" class="galary_image_id" name="post_meta[galary_image_id]">
                                        <label class="btn btn-primary" style="position: relative"><input type="file" class="add_galary_image" name="add_galary_image[]" multiple="multiple" style="position: absolute;top: 0;left: 0;height: 100%;width: 100%;opacity: 0;">Chose a file</label>

                                    </div>
                                </div>
                                <div class="galary_image_place">
                                </div>
                                <div class="checkbox">
                                    <label><input type="checkbox" checked="checked" value="" class="term-condition">I have read and agree to the <a href="#" class="tNcModal_opner"> terms and conditions</a>
                                        <span class="field_error first_name_error"></span>
                                    </label>
                                </div>
                                <div style="margin: 0 auto;
                                     width: 100%;text-align: center;">
                                    <button class="btn btn-primary prevBtn" data-goto="2" type="button">Previous</button>
                                    <button class="btn btn-success nextBtn hma_cc_form_submit" data-required='' data-goto="4" type="button">SUBMIT YOUR REQUEST</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="hma_cc_step_4 hma_cc_step">
                    <div class="stepwizard">
                        <ul class="circle-ul">
                            <?php
                            for ($index = 1; $index <= 4; $index++) {
                                $active = '';
                                if ($index == 4) {
                                    $active = 'active';
                                }
                                ?>
                                <li class="li-circle-displays">
                                    <div class="li-cirles <?php echo $active ?>">
                                        <button class="li-button"><?php echo $index ?></button>
                                    </div>
                                    <div class="text-on-up text-center">
                                        <?php echo $hma_comparison_setting['step_' . $index . '_indicator_text'] ?>
                                    </div>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="container">
                        <div class="panel  setup-content" style="background: #c3d3e2d4;" id="step-3">
                            <div class="panel-heading">
                                <div class="panel-title" style="padding:40px 0px;text-align: center; ">
                                    <p>The Average Cost of Treatment Abroad</p>
                                </div>
                            </div>
                            <div class="panel-body result_tbl_wrap" style="background: #c3d3e2d4;"></div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <p style="padding: 30px;"><?php echo $hma_comparison_setting['step_4_btootm_text'] ?></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
        <div class="tNcModal">
            <div class="tNcModal_inner">
                <span class="tNcModal_closer"><i class="fa fa-2x fa-remove"></i></span>
                <?php echo get_post_field('post_content', 1965) ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    function cost_comparison_form_settings_view() {
        if (isset($_POST['comparison_setting_save'])) {
            update_option('hma_comparison_setting', $_POST['hma_comparison_setting']);
        }
        $hma_comparison_setting = get_option('hma_comparison_setting');
        ?>
        <div class="wrap">
            <form method="post" class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <h3>Settings</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Step 1 text</label>
                            <input type="text" name="hma_comparison_setting[step_1_indicator_text]" value="<?php echo $hma_comparison_setting['step_1_indicator_text'] ?>" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Step 2 text</label>
                            <input type="text" name="hma_comparison_setting[step_2_indicator_text]" value="<?php echo $hma_comparison_setting['step_2_indicator_text'] ?>" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Step 3 text</label>
                            <input type="text" name="hma_comparison_setting[step_3_indicator_text]" value="<?php echo $hma_comparison_setting['step_3_indicator_text'] ?>" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Step 4 text</label>
                            <input type="text" name="hma_comparison_setting[step_4_indicator_text]" value="<?php echo $hma_comparison_setting['step_4_indicator_text'] ?>" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>4<sup>th</sup> step bottom text</label>
                            <textarea class="form-control" name="hma_comparison_setting[step_4_btootm_text]" rows="5"><?php echo $hma_comparison_setting['step_4_btootm_text'] ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <input type="submit" name="comparison_setting_save" value="Save/Update" class="btn btn-primary">
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php
    }

    function hma_procedure_action() {
        $retun = [];
        $region_id = (int) $_POST['procedure_id'];
        $countris_terms = get_terms(array(
            'taxonomy' => 'procedure-type',
            'hide_empty' => false,
            'parent' => $region_id,
        ));
        if (!empty($countris_terms)) {
            $retun['has_data'] = 'yes';
            $options_html = '<option value="">Select</option>';
            foreach ($countris_terms as $term) {
                $term_id = $term->term_id;
                $options_html .= '<option value="' . $term_id . '">' . $term->name . '</option>';
            }
            if (!empty($region_id)) {
                $retun['options_html'] = $options_html;
            }
        } else {
            $retun['has_data'] = 'no';
        }
        echo json_encode($retun);
        wp_die();
    }

    function hma_wp_footer() {
        $this->hma_auto_populate_gform_15();
        ?>
        <script type="text/javascript">
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'en'
                }, 'top-social');
            }
        </script>
        <script src="http://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
        <?php
    }

    // time-frame
    function hma_time_frame_add_form_fields() {
        ?>
        <div class="form-field text-center">
            <label><?php echo _e('Category Order') ?></label>
            <input type="text" name="category_order">
        </div>
        <?php
    }

    function hma_time_frame_edit_form_fields($term) {
        $term_id = $term->term_id;
        ?>
        <tr class="form-field">
            <th scope="row">
                <label><?php echo _e('Category Order') ?></label>
            </th>
            <td>
                <input type="text" name="category_order" value="<?php echo get_term_meta($term_id, 'category_order', TRUE) ?>">
            </td>
        </tr>
        <?php
    }

    function hma_time_frame_created_edited_save($term_id) {
        if (isset($_POST['category_order']) && $_POST['category_order'] !== '') {
            update_term_meta($term_id, 'category_order', $_POST['category_order']);
        } else {
            delete_term_meta($term_id, 'category_order');
        }
    }

    ////End time-frame
    // most_important_thing
    function hma_most_important_thing_add_form_fields() {
        ?>
        <div class="form-field text-center">
            <label><?php echo _e('Category Order') ?></label>
            <input type="text" name="category_order">
        </div>
        <?php
    }

    function hma_most_important_thing_edit_form_fields($term) {
        $term_id = $term->term_id;
        ?>
        <tr class="form-field">
            <th scope="row">
                <label><?php echo _e('Category Order') ?></label>
            </th>
            <td>
                <input type="text" name="category_order" value="<?php echo get_term_meta($term_id, 'category_order', TRUE) ?>">
            </td>
        </tr>
        <?php
    }

    function hma_most_important_thing_created_edited_save($term_id) {
        if (isset($_POST['category_order']) && $_POST['category_order'] !== '') {
            update_term_meta($term_id, 'category_order', $_POST['category_order']);
        } else {
            delete_term_meta($term_id, 'category_order');
        }
    }

    // End most_important_thing
    // procedure type cost term

    function hma_procedure_type_add_form_fields() {
        ?>
        <div class="form-field text-center">
            <label><?php echo _e('Cost') ?></label>
            <input type="text" name="procedure_country_cost">
        </div>
        <script>
            /*ye script column ke input k ley he*/
            jQuery(document).ready(function () {
                jQuery(document).on('change', '.column_procedure_country_cost', function () {
                    jQuery.ajax({
                        type: "POST",
                        url: '<?php echo admin_url('admin-ajax.php') ?>',
                        data: {
                            procedure_country_cost: jQuery(this).val(),
                            term_id: jQuery(this).data('term_id'),
                            action: 'column_procedure_country_cost_action',
                            beforeSend: function () {
                            },
                        },
                        success: function (response) {

                        }
                    });
                });
                jQuery(document).on('change', '.disble_term', function () {
                    jQuery.ajax({
                        type: "POST",
                        url: '<?php echo admin_url('admin-ajax.php') ?>',
                        data: {
                            value: jQuery(this).val(),
                            term_id: jQuery(this).data('term_id'),
                            action: 'column_disble_term_action',
                            beforeSend: function () {
                            },
                        },
                        success: function (response) {

                        }
                    });
                });
            });
        </script>
        <?php
    }

    function hma_procedure_type_edit_form_fields($term) {
        $term_id = $term->term_id;
        ?>
        <tr class="form-field">
            <th scope="row">
                <label><?php echo _e('Cost') ?></label>
            </th>
            <td>
                <input type="text" name="procedure_country_cost" value="<?php echo get_term_meta($term_id, 'procedure_country_cost', TRUE) ?>">
            </td>
        </tr>
        <?php
    }

    function hma_procedure_type_created_edited_save($term_id) {
        if (isset($_POST['procedure_country_cost']) && $_POST['procedure_country_cost'] !== '') {
            update_term_meta($term_id, 'procedure_country_cost', $_POST['procedure_country_cost']);
        } else {
            delete_term_meta($term_id, 'procedure_country_cost');
        }
    }

    // End of procedure type cost term code




    function cost_form_action() {
        // if ($_POST['wp_nonce'] == wp_create_nonce('h@fizCostForm')) {


        $_POST['post_meta']['documents'] = array_filter(isset($_SESSION['documents']) ? $_SESSION['documents'] : array());
        $_POST['post_meta']['full_form'] = $_POST;

        $post_id = wp_insert_post([
            'post_content' => isset($_POST['post']['post_content']) ? $_POST['post']['post_content'] : '',
            'post_title' => isset($_POST['post_meta']['first_name']) ? $_POST['post_meta']['first_name'] : '',
            'post_type' => 'cost-comparison',
            'post_status' => 'publish',
        ]);
        if (isset($_POST['post_meta']) && is_array($_POST['post_meta'])) {
        foreach ($_POST['post_meta'] as $meta_key => $value) {
            update_post_meta($post_id, $meta_key, $value);
        }
        }
        $gender = isset($_POST['gender']) ? (int) $_POST['gender'] : 0;
        wp_set_object_terms($post_id, $gender, 'gender');

        $country_residancy = isset($_POST['country-residancy']) ? (int) $_POST['country-residancy'] : 0;
        wp_set_object_terms($post_id, $country_residancy, 'country-residancy');

        $procedure_type = isset($_POST['procedure_type']) ? (int) $_POST['procedure_type'] : 0;
        $destination_1 = isset($_POST['destination_1']) ? (int) $_POST['destination_1'] : 0;
        $destination_2 = isset($_POST['destination_2']) ? (int) $_POST['destination_2'] : 0;
        $destination_3 = isset($_POST['destination_3']) ? (int) $_POST['destination_3'] : 0;

        wp_set_object_terms($post_id, [$procedure_type, $destination_1, $destination_2, $destination_3], 'procedure-type', true);
        update_term_meta($destination_1, 'destination', '1');
        update_term_meta($destination_2, 'destination', '2');
        update_term_meta($destination_3, 'destination', '3');

        $most_important_thing = (int) $_POST['most-important-thing'];
        wp_set_object_terms($post_id, $most_important_thing, 'most-important-thing');

        $time_frame = (int) $_POST['time-frame'];
        wp_set_object_terms($post_id, $time_frame, 'time-frame');



        $term_pro = get_term_by('id', $procedure_type, 'procedure-type');
        ob_start();
        ?>
        <h4><span style="font-weight: 500">Procedure type: </span><?php echo $name = $term_pro->name; ?></h4>
        <table class="table table-bordered">
            <?php
            $error = new WP_Error($post_id);
            echo ($error->get_error_message($post_id));
            ?>
            <tr>
                <th>Country</th>
                <th>Results</th>
            </tr>
            <tr>
                <td><?php
                    // print_r($_POST['post_meta']['first_name']);
                    echo get_term($destination_1)->name;
                    ?></td>
                <td>
                    <?php
                    $destination_1_cost = trim(get_term_meta($destination_1, 'procedure_country_cost', true));
                    if ($destination_1_cost !== '') {
                        echo '$' . get_term_meta($destination_1, 'procedure_country_cost', true);
                    } else {
                        echo term_description($destination_1);
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td><?php echo get_term($destination_2)->name ?></td>
                <td>
                    <?php
                    $destination_2_cost = trim(get_term_meta($destination_2, 'procedure_country_cost', true));
                    if ($destination_2_cost !== '') {
                        echo '$' . get_term_meta($destination_2, 'procedure_country_cost', true);
                    } else {
                        echo term_description($destination_2);
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td><?php echo get_term($destination_3)->name ?></td>
                <td>
                    <?php
                    $destination_3_cost = trim(get_term_meta($destination_3, 'procedure_country_cost', true));
                    if ($destination_3_cost !== '') {
                        echo '$' . get_term_meta($destination_3, 'procedure_country_cost', true);
                    } else {
                        echo term_description($destination_3);
                    }
                    ?>
                </td>
            </tr>
        </table>
        <?php
        $table_html = ob_get_clean();

        echo json_encode([
            'error' => 'no',
            'table_html' => $table_html,
        ]);
        // }
        $customer_html = $table_html . '<p>These estimates are merely the average cost of the medical procedure in your desired country, and may be higher or lower depending on the healthcare provider. This estimate also does not included things like flights, hotel, transportation, food or anything outside of the medical treatment. Each healthcare organization has their own unique cost for medical care</p>';
        $email = isset($_POST['post_meta']['email']) ? $_POST['post_meta']['email'] : '';
        if (!empty($email)) {
            $this->hma_wp_mail($email, 'The Average Cost of Treatment Abroad', $customer_html);
        }

        ob_start();
        ?>
        <table style="width: 100%">
            <tr>
                <td>First Name</td>
                <td><?php echo isset($_POST['post_meta']['first_name']) ? esc_html($_POST['post_meta']['first_name']) : '' ?></td>
            </tr>
            <tr>
                <td>Last Name</td>
                <td><?php echo isset($_POST['post_meta']['last_name']) ? esc_html($_POST['post_meta']['last_name']) : '' ?></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><?php echo isset($_POST['post_meta']['phone']) ? esc_html($_POST['post_meta']['phone']) : '' ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?php echo isset($_POST['post_meta']['email']) ? esc_html($_POST['post_meta']['email']) : '' ?></td>
            </tr>
            <tr>
                <td>Country of Residence</td>
                <td><?php echo get_term_by('id', $country_residancy, 'country-residancy')->name; ?></td>
            </tr>
            <tr>
                <td>Procedure Type</td>
                <td><?php echo get_term_by('id', $procedure_type, 'procedure-type')->name; ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table style="width: 100%">
                        <tr>
                            <td>Preferred Destination 1</td>
                            <td><?php echo get_term_by('id', $destination_1, 'procedure-type')->name; ?></td>
                            <td>
                                <?php
                                $destination_1_cost = trim(get_term_meta($destination_1, 'procedure_country_cost', true));
                                if ($destination_1_cost !== '') {
                                    echo '$' . $destination_1_cost;
                                } else {
                                    echo term_description($destination_1);
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <table style="width: 100%">
                        <tr>
                            <td>Preferred Destination 2</td>
                            <td><?php echo get_term_by('id', $destination_2, 'procedure-type')->name; ?></td>
                            <td>
                                <?php
                                $destination_2_cost = trim(get_term_meta($destination_2, 'procedure_country_cost', true));
                                if ($destination_2_cost !== '') {
                                    echo '$' . $destination_2_cost;
                                } else {
                                    echo term_description($destination_2);
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <table style="width: 100%">
                        <tr>
                            <td>Preferred Destination 3</td>
                            <td><?php echo get_term_by('id', $destination_3, 'procedure-type')->name; ?></td>
                            <td>
                                <?php
                                $destination_3_cost = trim(get_term_meta($destination_3, 'procedure_country_cost', true));
                                if ($destination_3_cost !== '') {
                                    echo '$' . $destination_3_cost;
                                } else {
                                    echo term_description($destination_3);
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>DOB</td>
                <td><?php echo isset($_POST['post_meta']['dob']) ? esc_html($_POST['post_meta']['dob']) : '' ?></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td><?php 
                    $gender_term = get_term_by('id', $gender, 'gender');
                    echo $gender_term ? esc_html($gender_term->name) : '';
                ?></td>
            </tr>
            <tr>
                <td> Time Frame</td>
                <td><?php 
                    $time_frame_term = get_term_by('id', $time_frame, 'time-frame');
                    echo $time_frame_term ? esc_html($time_frame_term->name) : '';
                ?></td>
            </tr>
            <tr>
                <td>Comments/Procedure Details</td>
                <td><?php echo isset($_POST['post']['post_content']) ? esc_html($_POST['post']['post_content']) : ''; ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <?php
                    $galary_image_id = isset($_POST['post_meta']['galary_image_id']) ? explode(',', $_POST['post_meta']['galary_image_id']) : array();

                    $attachment_ids = array_filter($galary_image_id);
                    $url_html = '<ul class="document_ul">';
                    foreach ($attachment_ids as $attachment_id) {
                        $url_html .= '<li> <a href="' . wp_get_attachment_url($attachment_id) . '">' . get_the_title($attachment_id) . '</a></li>';
                    }
                    echo $url_html .= '</ul>';
                    ?>
                </td>
            </tr>
        </table>
        <?php
        $admin_html_message = ob_get_clean();

        $this->hma_wp_mail(get_bloginfo('admin_email'), 'New Comparsion Query ', $admin_html_message);
        wp_die();
    }

    function cost_table_after_form_step3_action() {
        if ($_POST['wp_nonce'] == wp_create_nonce('h@fizCostFormStep3')) {
            $post_meta = $_POST['post'];
            $terms = $_POST['term'];
            $post_id = $_POST['ccid'];
            foreach ($post_meta as $meta_key => $value) {
                update_post_meta($post_id, $meta_key, $value);
            }
            foreach ($terms as $taxonomy => $terms_arr) {
                foreach ($terms_arr as $term_id) {
                    $term_id = (int) $term_id;
                    wp_set_object_terms($post_id, $term_id, $taxonomy, true);
                }
            }
            echo json_encode([
                'error' => 'no',
            ]);
        }
        wp_die();
    }

    function xb_add_galary_image_action() {
        $files = $_FILES["add_galary_image"];
        $file_ids = '';
        $return_arr = array();
        foreach ($files['name'] as $key => $value) {
            if ($files['name'][$key]) {
                $file = array(
                    'name' => $files['name'][$key],
                    'type' => $files['type'][$key],
                    'tmp_name' => $files['tmp_name'][$key],
                    'error' => $files['error'][$key],
                    'size' => $files['size'][$key]
                );
                $_FILES = array("my_file_upload" => $file);
                $fiel_id = $this->my_handle_attachment('my_file_upload');
                $file_ids .= $fiel_id . ',';
            }
        }
        if (!isset($_SESSION['documents'])) {
            $_SESSION['documents'] = explode(',', $file_ids);
        } else if (isset($_SESSION['documents'])) {
            $_SESSION['documents'] = array_merge($_SESSION['documents'], explode(',', $file_ids));
        }
        $return_arr['ids'] = $file_ids;
        $return_arr['urls'] = $this->hma_display_document_html($_SESSION['documents']);
        echo json_encode($return_arr);
        wp_die();
    }

    function xb_add_clinic_image() {
        $files = $_FILES["clinic_photo"];
        $file_ids = '';
        $return_arr = array();
        foreach ($files['name'] as $key => $value) {
            if ($files['name'][$key]) {
                $file = array(
                    'name' => $files['name'][$key],
                    'type' => $files['type'][$key],
                    'tmp_name' => $files['tmp_name'][$key],
                    'error' => $files['error'][$key],
                    'size' => $files['size'][$key]
                );
                $_FILES = array("my_file_upload" => $file);
                $fiel_id = $this->my_handle_attachment('my_file_upload');
                $file_ids = $fiel_id;
            }
        }
        $return_arr['ids'] = $file_ids;
        echo json_encode($return_arr);
        wp_die();
    }

    function hma_display_document_html($attachment_ids) {
        $attachment_ids = array_filter($attachment_ids);
        $url_html = '<ul class="document_ul">';
        foreach ($attachment_ids as $attachment_id) {
            $url_html .= '<li style="list-style: none" class="document_' . $attachment_id . '">' . get_the_title($attachment_id) . '<span class="remove_attachment" data-attachmentid="' . $attachment_id . '">x</span></li>';
        }
        $url_html .= '</ul>';
        return $url_html;
    }

    function my_handle_attachment($file_handler, $post_id = 0) {
        require_once(ABSPATH . "wp-admin" . '/includes/image.php');
        require_once(ABSPATH . "wp-admin" . '/includes/file.php');
        require_once(ABSPATH . "wp-admin" . '/includes/media.php');
        $attach_id = media_handle_upload($file_handler, $post_id);
        return $attach_id;
    }

    function previous_page_action() {
        $_SESSION['cc-action'] = $_POST['goto'];
        echo json_encode([
            'error' => 'no',
        ]);
        wp_die();
    }

    function hma_remove_document_action() {
        $attachment_id = (int) $_POST['attachment_id'];
        wp_delete_attachment($attachment_id);
        foreach ($_SESSION['documents'] as $inedx => $id) {
            $id = (int) $id;
            if ($id == $attachment_id) {
                echo 'unset ' . $id;
                unset($_SESSION['documents'][$inedx]);
            }
        }
        wp_die();
    }

    function hma_add_meta_boxes() {
        global $post;
        $post_id = $post->ID;
        add_meta_box('hma-posts-metabox', __('Directory fields'), array($this, 'hma_post_metabox_view'), 'medical-tourism');
    }

    function hma_post_metabox_view($post) {
        $post_id = $post->ID;
        ?>
        <style>
            .form-control {
                width: 100%;
            }
        </style>
        <table class="table table-bordered" style="width: 100%;">
            <tr>
                <td>First Name</td>
                <td colspan="2">
                    <input type="text" name="first_name" id="first_name" class="form-control" value="<?php echo get_post_meta($post_id, 'first_name', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Last Name</td>
                <td colspan="2">
                    <input type="text" name="last_name" id="last_name" class="form-control" value="<?php echo get_post_meta($post_id, 'last_name', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Address</td>
                <td colspan="2">
                    <input type="text" name="address_dir" id="address_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'address_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>City</td>
                <td colspan="2">
                    <input type="text" name="city_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'city_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>State</td>
                <td colspan="2">
                    <input type="text" name="state_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'state_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>ZIP</td>
                <td colspan="2">
                    <input type="text" name="zip_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'zip_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Telephone</td>
                <td colspan="2">
                    <input type="text" name="telephone_dir" id="telephone_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'telephone_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Mobile</td>
                <td colspan="2">
                    <input type="text" name="mobile_dir" id="mobile_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'mobile_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Fax</td>
                <td colspan="2">
                    <input type="text" name="fax_dir" id="fax_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'fax_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Email</td>
                <td colspan="2">
                    <input type="text" name="email_dir" id="email_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'email_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Website</td>
                <td colspan="2">
                    <input type="text" name="website_dir" id="website_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'website_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Twitter</td>
                <td colspan="2">
                    <input type="text" name="twitter_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'twitter_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Facebook URL</td>
                <td colspan="2">
                    <input type="text" name="facebook_url_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'facebook_url_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Google+ URL</td>
                <td colspan="2">
                    <input type="text" name="gplus_url_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'gplus_url_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>LinkedIn</td>
                <td colspan="2">
                    <input type="text" name="linkedIn_url_dir" class="form-control" value="<?php echo get_post_meta($post_id, 'linkedIn_url_dir', true); ?>">
                </td>
            </tr>
            <tr>
                <td>Featured</td>
                <td colspan="2">
                    <?php
                    $checked_fe = get_post_meta($post_id, 'featur_checked', true);
                    ?>
                    <select class="form-control" name="featur_checked">
                        <option value="1" <?php
                        if ($checked_fe == '1') {
                            echo 'selected="selected"';
                        }
                        ?>>Yes</option>
                        <option value="0" <?php
                        if ($checked_fe == '') {
                            echo 'selected="selected"';
                        }
                        ?>>No</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Rating on directory page</td>
                <td colspan="2">
                    <?php
                    $show_rating_on_directory_page = get_post_meta($post_id, 'show_rating_on_directory_page', true);
                    ?>
                    <select class="form-control" name="show_rating_on_directory_page">
                        <option value="1" <?php
                        if ($show_rating_on_directory_page == '1') {
                            echo 'selected="selected"';
                        }
                        ?>>Show</option>
                        <option value="0" <?php
                        if ($show_rating_on_directory_page == '') {
                            echo 'selected="selected"';
                        }
                        ?>>Hide</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Accreditations and Company Achievements</td>
                <td>
                    <table class="table">
                        <tbody class="achivements_tbody">
                            <?php
                            $achivements = get_post_meta($post_id, 'achivements', true);
                            foreach ($achivements as $value) {
                                echo '<tr><td><div class="input-group"><input type="text" name="achivements[]" class="form-control" value="' . $value . '"><a class="hma_remove_tr btn btn-primary"><i class="fa fa-times"></i></a></div></td></tr>';
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><a href="#" class="achivements_addMore btn btn-primary"><i class="fa fa-plus"></i> Add</a></td>
                            </tr>
                        </tfoot>
                    </table>

                </td>
            </tr>
            <tr>
                <td>Additional Services</td>
                <td>
                    <table class="table">
                        <tbody class="additional_services_offered_tbody">
                            <?php
                            $additional_services_offered = get_post_meta($post_id, 'additional_services_offered', true);
                            foreach ($additional_services_offered as $value) {
                                echo '<tr><td><div class="input-group"><input type="text" name="additional_services_offered[]" class="form-control" value="' . $value . '"><button type="button" class="hma_remove_tr btn btn-primary"><i class="fa fa-times"></i></button></div></td></tr>';
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><a href="#" class="additional_services_offered_addMore btn btn-primary"><i class="fa fa-plus"></i> Add</a></td>
                            </tr>
                        </tfoot>
                    </table>

                </td>
            </tr>
        </table>
        <script>
            jQuery(document).on('click', '.achivements_addMore', function (e) {
                e.preventDefault();
                var html = '<tr><td><div class="input-group"><input type="text" name="achivements[]" class="form-control"><a class="hma_remove_tr btn btn-primary"><i class="fa fa-times"></i></a></div></td></tr>';
                jQuery('.achivements_tbody').append(html);
            });
            jQuery(document).on('click', '.additional_services_offered_addMore', function (e) {
                e.preventDefault();
                var html = '<tr><td><div class="input-group"><input type="text" name="additional_services_offered[]" class="form-control"><button type="button" class="hma_remove_tr btn btn-primary"><i class="fa fa-times"></i></button></div></td></tr>';
                jQuery('.additional_services_offered_tbody').append(html);
            });
            jQuery(document).on('click', '.hma_remove_tr', function (e) {
                e.preventDefault();
                if (confirm('do you want to remove?')) {
                    jQuery(this).closest('tr').remove();
                }
            });

            <?php if ($this->hma_is_autocomplete_enabled()) : ?>
            function initMap() {
                var input = document.getElementById('address_dir');
                if (input && typeof google !== 'undefined' && google.maps && google.maps.places) {
                var autocomplete = new google.maps.places.Autocomplete(input);
                autocomplete.addListener('place_changed', function () {
                    var place = autocomplete.getPlace();
                    for (var i = 0; i < place.address_components.length; i++) {
                        var addressType = place.address_components[i].types[0];
                    }
                });
            }
            }
            <?php else : ?>
            function initMap() {
                // Autocomplete disabled - users will manually enter addresses
            }
            <?php endif; ?>
        </script>
        <?php if ($this->hma_is_autocomplete_enabled()) : ?>
        <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo esc_attr($this->hma_get_google_maps_api_key()); ?>&libraries=places&callback=initMap" async defer></script>
        <?php else : ?>
        <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo esc_attr($this->hma_get_google_maps_api_key()); ?>&callback=initMap" async defer></script>
        <?php endif; ?>
        <?php
    }

    function hma_save_post($post_id) {
        $dir_meta = [
            'address_dir',
            'telephone_dir',
            'mobile_dir',
            'city_dir',
            'state_dir',
            'zip_dir',
            'fax_dir',
            'email_dir',
            'website_dir',
            'twitter_dir',
            'facebook_url_dir',
            'gplus_url_dir',
            'linkedIn_url_dir',
            'featur_checked',
            'achivements',
            'additional_services_offered',
            'show_rating_on_directory_page',
        ];
        foreach ($dir_meta as $key) {
            if (isset($_POST[$key]) && !empty($_POST[$key])) {
                update_post_meta($post_id, $key, $_POST[$key]);
            } else {
                delete_post_meta($post_id, $key);
            }
        }
    }

    function hma_auto_populate_gform_15() {
        ?>
        <script>
            var input_15_5 = '<?php echo isset($_SESSION['value_of_custom_form_session']['procedure_type']) ? $_SESSION['value_of_custom_form_session']['procedure_type'] : '' ?>';
            var input_15_7 = '<?php echo isset($_SESSION['value_of_custom_form_session']['preferred_desti']) ? $_SESSION['value_of_custom_form_session']['preferred_desti'] : '' ?>';
            jQuery('#input_15_5 option').each(function () {
                var this_value = jQuery(this).attr('value');
                if (this_value == input_15_5) {
                    jQuery(this).attr('selected', 'selected');
                } else {
                    jQuery(this).removeAttr('selected');
                }
            });
            /************************************/
            jQuery('#input_15_7 option').each(function () {
                var this_value = jQuery(this).attr('value');
                if (this_value == input_15_7) {
                    jQuery(this).attr('selected', 'selected');
                } else {
                    jQuery(this).removeAttr('selected');
                }
            });
        </script>
        <?php
    }

    function hma_contact_to_dir_form_action() {
        if (wp_create_nonce('Hafiz Contact to Dr. Admin') == $_POST['wp_nonce']) {
            ob_start();
            $dir_post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
            $current_post_id = isset($_POST['current_post_id']) ? (int) $_POST['current_post_id'] : 0;
            if (!$current_post_id && $dir_post_id) {
                $current_post_id = $dir_post_id;
            }
            $email_dir = get_post_meta($dir_post_id, 'email_dir', true);
            $dir_name = $current_post_id ? get_post_field('post_title', $current_post_id) : '';
            $intent = isset($_POST['intent']) ? sanitize_text_field($_POST['intent']) : 'information';
            $message_copy = isset($_POST['message']) ? $_POST['message'] : '';
            $country = isset($_POST['country']) ? sanitize_text_field($_POST['country']) : '';
            $treatment = isset($_POST['procedure']) ? sanitize_text_field($_POST['procedure']) : '';

            ?>
            <table style="width: 100%">
                <tr>
                    <td>Contact To</td>
                    <td><?php echo esc_html($dir_name); ?></td>
                </tr>
                <tr>
                    <td>Name</td>
                    <td><?php echo esc_html($_POST['name']); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo esc_html($_POST['email']); ?></td>
                </tr>
                <tr>
                    <td>Phone No.</td>
                    <td><?php echo esc_html($_POST['phone']); ?></td>
                </tr>
                <tr>
                    <td>Country</td>
                    <td><?php echo esc_html($country); ?></td>
                </tr>
                <tr>
                    <td>Treatment</td>
                    <td><?php echo esc_html($treatment); ?></td>
                </tr>
                <tr>
                    <td>Message</td>
                    <td><?php echo $message_copy !== '' ? $message_copy : 'N/A'; ?></td>
                </tr>

            </table>
            <?php
            $message = ob_get_clean();
            $subject = 'New ' . (($intent === 'consultation') ? 'Consultation Request' : 'Information Request') . ' to ' . $dir_name;
            $this->hma_wp_mail(get_bloginfo('admin_email'), $subject, $message);
            if (!empty($email_dir)) {
                $this->hma_wp_mail($email_dir, $subject, $message);
            }
            echo json_encode([
                'error' => 'no',
                'success_msg' => 'We have received your message. ',
            ]);
        }
        wp_die();
    }

    function hma_add_directory() {
        ob_start();
        
        // Check if payment is enabled
        $enable_payment = get_option('hma_enable_payment', '0');
        ?>
        <style>
            .forms-add {
                border: 1px solid black !important;
            }
        </style>

        <form class="form-for-add-clinic" method="post">
            <div class="container">
                <div class="row">
                    <input type="hidden" name="wp_nonce" value="<?php echo wp_create_nonce('h@fizadd_clinicForm') ?>">
                    <input type="hidden" name="payment_enabled" value="<?php echo esc_attr($enable_payment); ?>">
                    
                    <?php if ($enable_payment === '1') : ?>
                    <!-- Pricing Tier Selection -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <h3>Select Your Listing Package</h3>
                            <?php 
                            $pricing_tiers = get_option('hma_listing_pricing_tiers', array());
                            if (empty($pricing_tiers)) {
                                // Default tiers if not set
                                $pricing_tiers = array(
                                    array('name' => 'Basic', 'price' => '99', 'duration' => '12', 'features' => 'Basic listing, Contact information, Logo display'),
                                    array('name' => 'Featured', 'price' => '299', 'duration' => '12', 'features' => 'Featured badge, Priority placement, Enhanced listing, Contact information'),
                                    array('name' => 'Premium', 'price' => '599', 'duration' => '12', 'features' => 'Premium badge, Top placement, Full profile page, Unlimited photos, Priority support'),
                                );
                            }
                            ?>
                            <div class="pricing-tiers" style="display: flex; gap: 20px; margin-bottom: 30px;">
                                <?php foreach ($pricing_tiers as $index => $tier) : ?>
                                <div class="pricing-tier-option" style="flex: 1; border: 2px solid #ddd; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s;" data-tier="<?php echo esc_attr($index); ?>">
                                    <input type="radio" name="listing_tier" value="<?php echo esc_attr($index); ?>" id="tier_<?php echo esc_attr($index); ?>" required style="margin-bottom: 10px;" <?php echo $index === 1 ? 'checked' : ''; ?>>
                                    <label for="tier_<?php echo esc_attr($index); ?>" style="cursor: pointer; width: 100%;">
                                        <h4 style="margin: 10px 0; color: #0073aa;"><?php echo esc_html($tier['name']); ?></h4>
                                        <div class="price" style="font-size: 32px; font-weight: bold; margin: 15px 0;">
                                            $<?php echo esc_html($tier['price']); ?>
                                            <span style="font-size: 14px; font-weight: normal; color: #666;">/ <?php echo esc_html($tier['duration']); ?> months</span>
                                        </div>
                                        <div class="features" style="text-align: left; padding: 15px 0; border-top: 1px solid #eee; margin-top: 15px;">
                                            <?php 
                                            $features = explode(',', $tier['features']);
                                            foreach ($features as $feature) : ?>
                                                <div style="padding: 5px 0;"><i class="fa fa-check" style="color: green;"></i> <?php echo esc_html(trim($feature)); ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" name="tier_price" id="tier_price" value="<?php echo isset($pricing_tiers[1]) ? esc_attr($pricing_tiers[1]['price']) : '99'; ?>">
                            <input type="hidden" name="tier_name" id="tier_name" value="<?php echo isset($pricing_tiers[1]) ? esc_attr($pricing_tiers[1]['name']) : 'Featured'; ?>">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-btn-group">
                            <label>Your First Name</label>
                            <input type="text" name="meta[first_name]" class="form-control forms-add">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-btn-group">
                            <label>Your Last Name <small>(will NOT be posted on the directory)</small></label>
                            <input type="text" name="meta[last_name]" class="form-control forms-add">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Company Name </label>
                            <input type="text" name="post_title" class="form-control forms-add" required="required">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Company Address</label>
                            <input type="text" name="meta[address_dir]" id="address" class="form-control forms-add" required="required">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>City or Town</label>
                            <input type="text" name="meta[city_dir]" class="form-control forms-add hma_create_map" id="city" required="required">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>State / County or Province</label>
                            <input type="text" name="meta[state_dir]" class="form-control forms-add hma_create_map" id="state" required="required">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Post Code / ZIP</label>
                            <input type="text" name="meta[zip_dir]" class="form-control forms-add hma_create_map" id="post_code" required="required">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Country</label>
                            <?php
                            $directory_type = get_terms(array(
                                'taxonomy' => 'clinic-country',
                                'hide_empty' => false,
                            ));
                            ?>
                            <select class="form-control forms-add hma_create_map" id="clinic-country" name="term[clinic-country]" required="required">
                                <option value="">Select Country</option>
                                <?php
                                foreach ($directory_type as $term) {
                                    echo '<option value="' . $term->term_id . '">' . $term->name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php if ($this->hma_is_autocomplete_enabled()) : ?>
                    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo esc_attr($this->hma_get_google_maps_api_key()); ?>&libraries=places&callback=initAddressAutocomplete" async defer></script>
                    <script type="text/javascript">
                        function initAddressAutocomplete() {
                            var addressInput = document.getElementById('address');
                            if (addressInput && typeof google !== 'undefined' && google.maps && google.maps.places) {
                                var autocomplete = new google.maps.places.Autocomplete(addressInput);
                                autocomplete.addListener('place_changed', function () {
                                    var place = autocomplete.getPlace();
                                    // Optionally auto-fill city, state, zip, country from place details
                                    if (place.address_components) {
                                        for (var i = 0; i < place.address_components.length; i++) {
                                            var component = place.address_components[i];
                                            var componentType = component.types[0];
                                            // You can add logic here to auto-fill city, state, zip fields if needed
                                        }
                                    }
                                });
                            }
                        }
                    </script>
                    <?php endif; ?>
                    <script type="text/javascript">
            jQuery(document).ready(function () {


                jQuery(document).on('change', '.hma_create_map', function () {
                    var addrs = jQuery("#address").val();
                    var city = jQuery("#city").val();
                    var state = jQuery("#state").val();
                    var post_code = jQuery("#post_code").val();
                    var country = jQuery("#clinic-country option:selected").text();
                    //                    var data = addrs + city + state + post_code + country;
                    var data = post_code + ' ' + city + ' ' + state + ' ' + country;
                    console.log(data);
                    // Note: GetLocation function was not defined, using AJAX instead (see js.js)
                    return false;
                });
            });


                    </script>
                    <div id="dvMap" class="col-md-12" style="height: 300px;background: lightgray;display: flex;justify-content: center;align-items: center;">
                        <iframe style="width: 100%; height: 100%; position: absolute" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26358273.699566264!2d-113.69779319822715!3d36.250115333227754!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited%20States!5e0!3m2!1sen!2s!4v1578220770558!5m2!1sen!2s" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Telephone Number</label>
                            <input type="text" name="meta[telephone_dir]" class="form-control forms-add" required="required">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" name="meta[mobile_dir]" class="form-control forms-add">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" name="meta[email_dir]" class="form-control forms-add" required="required">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Business URL</label>
                            <input type="text" name="meta[website_dir]" class="form-control forms-add" value="http:// " required="required">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="">Which of the following best describes your company?</label>
                            <?php
                            $directory_type = get_terms(array(
                                'taxonomy' => 'directory-type',
                                'hide_empty' => false,
                                'parent' => 0,
                            ));
                            ?>
                            <select class="form-control forms-add directory-type" name="term[directory-type][]">
                                <?php
                                foreach ($directory_type as $term) {
                                    $child_directory_type = get_terms(array(
                                        'taxonomy' => 'directory-type',
                                        'hide_empty' => false,
                                        'parent' => $term->term_id,
                                    ));
                                    $has_child = 'no';
                                    if (!empty($child_directory_type)) {
                                        $has_child = 'yes';
                                    }
                                    echo '<option data-children="' . $has_child . '" value="' . $term->term_id . '">' . $term->name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">

                            <?php
                            foreach ($directory_type as $cat) {
                                $child_directory_type = get_terms(array(
                                    'taxonomy' => 'directory-type',
                                    'hide_empty' => false,
                                    'parent' => $cat->term_id,
                                ));
                                if (!empty($child_directory_type)) {
                                    ?>
                                    <div class="child_of_directory_type" data-childof="<?php echo $cat->term_id ?>">
                                        <label>Select Treatments You Provide</label>
                                        <ul>
                                            <?php
                                            foreach ($child_directory_type as $cat2) {
                                                ?>
                                                <li style="list-style: none;">
                                                    <label>
                                                        <input type="checkbox" name="term[directory-type][]" value="<?php echo $cat2->term_id ?>"> &nbsp;&nbsp;<?php echo $cat2->name; ?>
                                                    </label>
                                                </li>

                                                <?php
                                            }
                                            ?>
                                        </ul>

                                    </div>
                                    <?php
                                }
                            }
                            ?>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 hma_addi_services_wrap_treament">
                        <div class="form-group">
                            <label>Additional Treatments</label>
                            <table class="treatment_offered_tbl table table-bordered">
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <td><span class="add_more_treament_offered btn btn-primary"><i class="fa fa-plus"></i> Add More Treatments</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Select Services You Provide</label>
                            <ul style="padding: 0px 10px;max-height: 150px;overflow-y: scroll;border: 1px solid #ddd;">
                                <?php
                                $category = get_terms(
                                        array(
                                            'taxonomy' => 'directory-facilities',
                                            'hide_empty' => false,
                                        )
                                );
                                foreach ($category as $cat) {
                                    ?>
                                    <li style="list-style: none;"><label>
                                            <input type="checkbox" name="term[directory-facilities][]" value="<?php echo $cat->term_id ?>">&nbsp;&nbsp;<?php echo $cat->name; ?></label></li>

                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 hma_addi_services_wrap">
                        <div class="form-group">
                            <label>Additional Services</label>
                            <table class="services_offered_tbl table table-bordered ">
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <td><span class="add_more_services_offered btn btn-primary"><i class="fa fa-plus"></i> Add More Services</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Accreditations and Company Achievements</label>
                            <table class="achivements_tbl table table-bordered">
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <td><span class="add_more_achivements btn btn-primary"><i class="fa fa-plus"></i> Add Achievements</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Add Your Company's "About Us" Here</label>
                            <textarea class="form-control forms-add" name="post_content" style="height: 125px;" required="required"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 hidden">
                        <div class="form-group">
                            <label>Testimonials</label>
                            <table class="testimonial_tbl table table-bordered">
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <td><span class="add_more_testimonial btn btn-primary"><i class="fa fa-plus"></i> Add Testimonials</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Choose Your Logo</label>
                            <input type="file" name="clinic_photo[]" multiple="multiple" class="add_clinic_image btn-primary">
                        </div>
                        <input type="hidden" class="clinic_photo_id" name="clinic_photo_id">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <?php if ($enable_payment === '1') : ?>
                                <button type="submit" class="form-for-clinic-submit btn btn-primary btn-lg">PROCEED TO PAYMENT</button>
                                <div> By clicking on "PROCEED TO PAYMENT" button above, you confirm that you have accepted to our <a href="/terms-conditions/" target="blank">Terms of Use</a> and <a href="" target="blank">Privacy Policy</a>.</div>
                            <?php else : ?>
                                <button type="submit" class="form-for-clinic-submit btn btn-primary btn-lg">SUBMIT YOUR REQUEST</button>
                            <div> By clicking on "SUBMIT YOUR REQUEST" button above, you confirm that you have accepted to our <a href="/terms-conditions/" target="blank">Terms of Use</a> and <a href="" target="blank">Privacy Policy</a>.</div>
                            <?php endif; ?>
                            <div class="hma_add_clinic_msg"></div>
                        </div>

                    </div>
                </div>
            </div>
        </form>

        <script>
        jQuery(document).ready(function($) {
            <?php if ($enable_payment === '1') : ?>
            var paymentEnabled = true;
            // Update tier price and name when user selects a tier
            $('input[name="listing_tier"]').on('change', function() {
                var tierIndex = $(this).val();
                var tierData = <?php echo json_encode($pricing_tiers); ?>;
                var selectedTier = tierData[tierIndex];
                
                $('#tier_price').val(selectedTier.price);
                $('#tier_name').val(selectedTier.name);
                
                // Visual feedback
                $('.pricing-tier-option').css({
                    'border-color': '#ddd',
                    'box-shadow': 'none'
                });
                $(this).closest('.pricing-tier-option').css({
                    'border-color': '#0073aa',
                    'box-shadow': '0 0 10px rgba(0,115,170,0.3)'
                });
            });
            
            // Set initial selected tier styling
            $('input[name="listing_tier"]:checked').trigger('change');
            <?php else : ?>
            var paymentEnabled = false;
            <?php endif; ?>
        });
        </script>

        <?php
        return ob_get_clean();
    }

    function hma_model_for_contact() {
        ob_start();
        $form = GFAPI::get_form('15');
        $ProcedureTypeChoices = $form['fields'][4]->choices;

        $modals = array(
            'info' => array(
                'title' => 'Request Treatment Information',
                'subtitle' => 'Receive details, pricing ranges, and next steps.',
                'submit_label' => 'Get Information',
                'intent' => 'information',
            ),
            'consult' => array(
                'title' => 'Request a Consultation',
                'subtitle' => 'Share your details and a representative will follow up.',
                'submit_label' => 'Request Consultation',
                'intent' => 'consultation',
            ),
        );

        ?>
        <style>
            .hma-modal-submit {
                display: inline-block;
                min-width: 180px;
                padding: 12px 20px;
                border-radius: 4px;
                font-size: 15px;
                font-weight: 600;
                line-height: 1.4;
                text-transform: none;
                border: none;
                cursor: pointer;
                transition: all 0.2s ease-in-out;
            }
            .hma-modal-submit--primary {
                background: linear-gradient(135deg, #4a90ff 0%, #2f6adf 100%);
                color: #fff;
                box-shadow: 0 6px 14px rgba(47, 106, 223, 0.35);
                border-bottom: 2px solid #2255b3;
            }
            .hma-modal-submit--primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 18px rgba(47, 106, 223, 0.45);
            }
            .hma-modal-submit--secondary {
                background: linear-gradient(135deg, #32c85a 0%, #28a745 100%);
                color: #fff;
                box-shadow: 0 6px 14px rgba(40, 167, 69, 0.35);
                border-bottom: 2px solid #1f7f39;
            }
            .hma-modal-submit--secondary:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 18px rgba(40, 167, 69, 0.45);
            }
        </style>
        <?php

        foreach ($modals as $key => $modal) :
            $button_class = ($modal['intent'] === 'consultation') ? 'hma-modal-submit hma-modal-submit--secondary' : 'hma-modal-submit hma-modal-submit--primary';
            ?>
            <div class="hma_dr_contact_model hma_dr_contact_model--<?php echo esc_attr($key); ?>" style="display:none;">
                <div class="hma_dr_contact_inner">
                    <div class="hma_dr_contact_body">
                        <div class="modal-header">
                            <button type="button" class="close hma_dr_contact_model_close">×</button>
                            <h4 class="uppercase ls1 text-center" style="margin-bottom: 6px; width: 100%; color: #000"><?php echo esc_html($modal['title']); ?></h4>
                            <p class="text-center" style="margin: 0 0 10px; color: #555;"><?php echo esc_html($modal['subtitle']); ?></p>
                        </div>
                        <div class="modal-body">
                            <form class="hma_contact_to_dir_form" data-intent="<?php echo esc_attr($modal['intent']); ?>">

                                <input type="hidden" name="intent" value="<?php echo esc_attr($modal['intent']); ?>">
                                <input type="hidden" name="post_id" value="" class="post_id">
                                <input type="hidden" name="current_post_id" value="<?php echo get_queried_object_id(); ?>" class="current_post_id">
                                <input type="hidden" name="wp_nonce" value="<?php echo wp_create_nonce('Hafiz Contact to Dr. Admin') ?>">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Your name" name="name" required="required">
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Your email" name="email" required="required">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Your Phone no." name="phone" required="required">
                                </div>
                                <div class="form-group country">
                                    <select class="form-control" name="country" required="required">
                                        <option value="">Your Country</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="American Samoa">American Samoa</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="Brunei">Brunei</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cape Verde</option>
                                        <option value="Cayman Islands">Cayman Islands</option>
                                        <option value="Central African Republic">Central African Republic</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Congo, Democratic Republic of the">Congo, Democratic Republic of the</option>
                                        <option value="Congo, Republic of the">Congo, Republic of the</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="East Timor">East Timor</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Faroe Islands">Faroe Islands</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="French Polynesia">French Polynesia</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Greenland">Greenland</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-Bissau">Guinea-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="North Korea">North Korea</option>
                                        <option value="South Korea">South Korea</option>
                                        <option value="Kosovo">Kosovo</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                        <option value="Laos">Laos</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libya">Libya</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Macedonia">Macedonia</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Marshall Islands</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Micronesia">Micronesia</option>
                                        <option value="Moldova">Moldova</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestine, State of">Palestine, State of</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russia">Russia</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                        <option value="Saint Lucia">Saint Lucia</option>
                                        <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Sint Maarten">Sint Maarten</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Solomon Islands</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Sudan, South">Sudan, South</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Syria">Syria</option>
                                        <option value="Taiwan">Taiwan</option>
                                        <option value="Tajikistan">Tajikistan</option>
                                        <option value="Tanzania">Tanzania</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Vatican City">Vatican City</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Vietnam">Vietnam</option>
                                        <option value="Virgin Islands, British">Virgin Islands, British</option>
                                        <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select class="form-control" name="procedure" required="required">
                                        <option value="">Your Treatment</option>
                                        <?php
                                        foreach ($ProcedureTypeChoices as $choice) {
                                            echo '<option value="' . $choice['value'] . '">' . $choice['text'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" name="message" placeholder="Your Message (optional)" rows="10"></textarea>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="<?php echo esc_attr($button_class); ?>"><?php echo esc_html($modal['submit_label']); ?></button>
                                    <div class="hma_contact_to_dr_msg"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        endforeach;
        return ob_get_clean();
    }

    function hma_display_avg_rating_stars($args) {
        ob_start();
        if (get_post_meta($args['post_id'], 'show_rating_on_directory_page', true) == '1') {
            echo '<div class="rating">';
            $all_comments = get_comments(['post_id' => $args['post_id']]);
            $total_ratings = 0;
            foreach ($all_comments as $comment) {
                $comment_id = $comment->comment_ID;
                $total_ratings = $total_ratings + (int) get_comment_meta($comment_id, 'rating', true);
            }
            if ($total_ratings > 0) {
                $this->hma_print_rating_stars($total_ratings / count($all_comments), count($all_comments));
            }
            echo '</div>';
        }
        return ob_get_clean();
    }

    function hma_print_rating_stars($max_value, $total_comments) {
        ?>

        <ul class="star-rate">
            <?php
            for ($i = 1; $i <= 5; $i++) {
                if ($i <= $max_value) {
                    echo '<li><i class="fa fa-star-yellow fa-star"></i></li>';
                } else {
                    echo '<li><i class="fa fa-star-o"></i></li>';
                }
            }
            echo '<li class="avg_rat">' . number_format($max_value, 1) . ' out of 5 (' . $total_comments . ' reviews)</li>';
            ?>
        </ul>

        <?php
    }

    function column_procedure_country_cost_action() {
        $term_id = (int) $_POST['term_id'];
        if ($_POST['procedure_country_cost'] !== '') {
            update_term_meta($term_id, 'procedure_country_cost', $_POST['procedure_country_cost']);
        } else {
            delete_term_meta($term_id, 'procedure_country_cost');
        }
        wp_die();
    }

    function hma_admin_menu() {
        // Main menu
        add_menu_page(
            __('Medical Tourism'), 
            __('Medical Tourism'), 
            'manage_options', 
            'hma-medical-tourism', 
            array($this, 'hp_banner_settings_view'), 
            'dashicons-admin-site', 
            30
        );
        
        // Submenu pages
        add_submenu_page(
            'hma-medical-tourism',
            __('HP Banner Settings'),
            __('HP Banner Settings'),
            'manage_options',
            'hma-medical-tourism', // Same as parent for first submenu
            array($this, 'hp_banner_settings_view')
        );
        
        // add_submenu_page(
        //     'hma-medical-tourism',
        //     __('Procedures Prices'),
        //     __('Procedures Prices'),
        //     'manage_options',
        //     'hma-procedures-prices',
        //     array($this, 'procedures_prices_view')
        // );
        
        // add_submenu_page(
        //     'hma-medical-tourism',
        //     __('Listing Pricing'),
        //     __('Listing Pricing'),
        //     'manage_options',
        //     'hma-listing-pricing',
        //     array($this, 'hma_listing_pricing_view')
        // );
        
        add_submenu_page(
            'hma-medical-tourism',
            __('API Settings'),
            __('API Settings'),
            'manage_options',
            'hma-api-settings',
            array($this, 'hma_api_settings_view')
        );
        
        add_submenu_page(
            'hma-medical-tourism',
            __('Clinic Form Logs'),
            __('Form Logs'),
            'manage_options',
            'hma-clinic-form-logs',
            array($this, 'hma_clinic_form_logs_view')
        );
        
        // Cost Comparison submenu (under its own post type)
        add_submenu_page(
            'edit.php?post_type=cost-comparison', 
            __('Settings', 'textdomain'), 
            __('Settings', 'textdomain'), 
            'manage_options', 
            'cost-comparison-form-settings', 
            array($this, 'cost_comparison_form_settings_view')
        );
    }
    
    /**
     * Get Google Maps API Key from settings
     * @return string
     */
    function hma_get_google_maps_api_key() {
        $api_key = get_option('hma_google_maps_api_key', '');
        // Fallback to old hardcoded key if not set (for backward compatibility)
        if (empty($api_key)) {
            $api_key = 'AIzaSyA00EMaLKZlW2NDdwBffZlveA79KwbIpp0';
        }
        return $api_key;
    }
    
    /**
     * Check if Google Maps Autocomplete is enabled
     * @return bool
     */
    function hma_is_autocomplete_enabled() {
        $enabled = get_option('hma_enable_autocomplete', '1'); // Default enabled
        return $enabled === '1' || $enabled === 1;
    }

    function hp_banner_settings_view() {
        if (count($_POST) > 0) {
            update_option('hma_hp_banner', $_POST['hma_hp_banner']);
        }
        $hma_hp_banner = get_option('hma_hp_banner');
        ?>
        <style>
            img {
                max-width: 100%;
            }
        </style>
        <div class="wrap">
            <form method="post" class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Banner Image for Desktop</label>
                            <div class="text-center">
                                <span class="button button-primary hma_media_picker" data-idpicker="banner_desktop_img_id" data-imagepicker="banner_desktop_img_picker">Chose Photo</span>
                                <input type="hidden" name="hma_hp_banner[banner_desktop_img_id]" class="banner_desktop_img_id" value="<?php echo $hma_hp_banner['banner_desktop_img_id'] ?>">
                                <div class="banner_desktop_img_picker text-center"><img src="<?php echo wp_get_attachment_url($hma_hp_banner['banner_desktop_img_id']) ?>"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Banner Image for Mobile</label>
                            <div class="text-center">
                                <span class="button button-primary hma_media_picker" data-idpicker="banner_mobile_img_id" data-imagepicker="banner_mobile_img_picker">Chose Photo</span>
                                <input type="hidden" name="hma_hp_banner[banner_mobile_img_id]" class="banner_mobile_img_id" value="<?php echo $hma_hp_banner['banner_mobile_img_id'] ?>">
                                <div class="banner_mobile_img_picker text-center"><img src="<?php echo wp_get_attachment_url($hma_hp_banner['banner_mobile_img_id']) ?>"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Text on banner <small>one text per line</label>
                            <textarea name="hma_hp_banner[banner_text_lines]" class="form-control" rows="10"><?php echo $hma_hp_banner['banner_text_lines'] ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group"><input type="submit" value="Save/Update" class="btn btn-primary"></div>
                    </div>
                </div>
            </form>
        </div>
        <script>
            jQuery(document).ready(function () {
                hma_single_media_selector();

                function hma_single_media_selector() {
                    var media_uploader;
                    jQuery(document).on('click', '.hma_media_picker', function (e) {
                        e.preventDefault();
                        id_picker = jQuery(this).data('idpicker');
                        img_picker = jQuery(this).data('imagepicker');
                        console.log(id_picker);
                        console.log(img_picker);
                        if (media_uploader) {
                            media_uploader.open();
                            return;
                        }
                        media_uploader = wp.media.frames.file_frame = wp.media({
                            title: 'Chose Media',
                            button: {
                                text: 'Insert'
                            },
                            multiple: true
                        });
                        media_uploader.on('select', function () {
                            attachment = media_uploader.state().get('selection').first().toJSON();
                            jQuery('.' + id_picker).val(attachment.id);
                            //jQuery('.'+url_picker).val(attachment.url);
                            jQuery('.' + img_picker).html('<img src="' + attachment.url + '">');
                            setTimeout(function () {
                                jQuery('.media-modal-close').click(); //to close the model
                            }, 100)
                        });
                        media_uploader.open();
                    });
                }
            });
        </script>
        <?php
    }

    function procedures_prices_view() {
        $procedure_type = get_terms(array(
            'taxonomy' => 'procedure-type',
            'orderby' => 'meta_value_num',
            'order' => 'ASC',
            'hide_empty' => false,
            'hierarchical' => false,
            'parent' => 0,
            'meta_query' => [[
            'key' => 'procedure_order_by',
            'type' => 'NUMERIC',
                ]],
        ));
        ?>
        <div class="wrap">
            <div class="hma_tabs">
                <ul>
                    <?php
                    foreach ($procedure_type as $procedure) {
                        echo '<li><a href="#' . $procedure->slug . '">' . $procedure->name . '</a></li>';
                    }
                    ?>
                </ul>
                <?php
                foreach ($procedure_type as $procedure) {
                    ?>
                    <div id="<?php echo $procedure->slug ?>">
                        <div class="input-group">
                            <label>Procedure Name</label>
                            <input type="text" class="change_term" data-field_type="term" data-field_name="name" value="<?php echo $procedure->name ?>" data-term_id="<?php echo $procedure->term_id ?>">
                            <label>Procedure order</label>
                            <input type="number" class="change_term" data-field_type="meta" data-field_name="procedure_order_by" value="<?php echo get_term_meta($procedure->term_id, 'procedure_order_by', true) ?>" data-term_id="<?php echo $procedure->term_id ?>">
                        </div>
                        <table class="hma_datatable">
                            <thead>
                                <tr>
                                    <th>Country</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $procedure_countries = get_terms(array(
                                    'taxonomy' => 'procedure-type',
                                    'hide_empty' => false,
                                    'parent' => $procedure->term_id,
                                ));
                                foreach ($procedure_countries as $procedure_country) {
                                    ?>
                                    <tr>
                                        <td><?php echo $procedure_country->name ?></td>
                                        <td><textarea class="form-control column_description" rows="1" data-term_id="<?php echo $procedure_country->term_id ?>"><?php echo strip_tags(term_description($procedure_country->term_id)); ?></textarea></td>
                                        <td><span style="visibility: hidden"><?php echo get_term_meta($procedure_country->term_id, 'procedure_country_cost', true); ?></span><input type="number" class=" form-control column_procedure_country_cost" value="<?php echo get_term_meta($procedure_country->term_id, 'procedure_country_cost', true); ?>" data-term_id="<?php echo $procedure_country->term_id ?>"></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <script>
            jQuery(document).ready(function () {
                jQuery(".hma_tabs").tabs();
                jQuery('.hma_datatable').DataTable();
                jQuery(document).on('change', '.change_term', function () {
                    jQuery.ajax({
                        type: "POST",
                        url: '<?php echo admin_url('admin-ajax.php') ?>',
                        data: {
                            value: jQuery(this).val(),
                            term_id: jQuery(this).data('term_id'),
                            field_type: jQuery(this).data('field_type'),
                            field_name: jQuery(this).data('field_name'),
                            action: 'column_procedure_action',
                            beforeSend: function () {
                            },
                        },
                        success: function (response) {

                        }
                    });
                })
                /*ye script column ke input k ley he*/

                jQuery(document).on('change', '.column_procedure_country_cost', function () {
                    jQuery.ajax({
                        type: "POST",
                        url: '<?php echo admin_url('admin-ajax.php') ?>',
                        data: {
                            procedure_country_cost: jQuery(this).val(),
                            term_id: jQuery(this).data('term_id'),
                            action: 'column_procedure_country_cost_action',
                            beforeSend: function () {
                            },
                        },
                        success: function (response) {

                        }
                    });
                });

                jQuery(document).on('change', '.column_description', function () {
                    jQuery.ajax({
                        type: "POST",
                        url: '<?php echo admin_url('admin-ajax.php') ?>',
                        data: {
                            description: jQuery(this).val(),
                            term_id: jQuery(this).data('term_id'),
                            action: 'column_description_action',
                            beforeSend: function () {
                            },
                        },
                        success: function (response) {

                        }
                    });
                });

            });
        </script>
        <?php
    }

    function column_procedure_action() {
        $value = $_POST['value'];
        $field_name = $_POST['field_name'];
        $term_id = (int) $_POST['term_id'];
        $field_type = $_POST['field_type'];
        if ($field_type == 'term') {
            wp_update_term($term_id, 'procedure-type', [$field_name => $value]);
        } else if ($field_type == 'meta') {
            update_term_meta($term_id, $field_name, $value);
        }
        wp_die();
    }

    function column_disble_term_action() {
        $term_id = (int) $_POST['term_id'];
        update_term_meta($term_id, 'disble_term', $_POST['value']);
        wp_die();
    }

    function column_description_action() {
        $term_id = (int) $_POST['term_id'];
        $procedure_country_cost = get_term_meta($term_id, 'procedure_country_cost', true);
        wp_update_term($term_id, 'procedure-type', [
            'description' => $_POST['description'],
        ]);
        update_term_meta($term_id, 'procedure_country_cost', $procedure_country_cost);
        wp_die();
    }

    function hma_doctor_directory_loo_item($args) {
        $post_id = $args['post_id'];
        $clinic_country = get_the_terms($post_id, 'clinic-country');
        $business = get_the_terms($post_id, 'directory-type');
        $display_business = [];
        foreach ($business as $busines) {
            if ($busines->parent == 0) {
                $display_business[] = $busines->name;
            }
        }
        $row_bg_color = '';
        $certificate = '';
        if ($args['is_featured'] == 'yes') {
            $row_bg_color = 'background-color:#ffffe0;';
            $certificate = '<i class="fa fa-certificate" style="color: #f89406;"></i>';
        }
        ?>
        <div class="row lists post_<?php echo $post_id ?> featured_<?php echo get_post_meta($post_id, 'featur_checked', true) ?>" style="<?php echo $row_bg_color ?>">
            <div class="col-xs-3 hma-directory-images">
                <div class="hma-directory-photos">
                    <a href="<?php echo get_the_permalink($post_id) ?>" rel=""><img title="<?php echo get_the_title($post_id); ?>" src="<?php echo get_the_post_thumbnail_url($post_id, 'full') ?>" alt=""></a>
                </div>
            </div>
            <div class="col-xs-9 hma-directory-main">
                <div class="hma-directory-title">
                    <a href="<?php echo get_the_permalink($post_id) ?>" title="<?php echo get_the_title($post_id); ?>" class=" "><?php echo $certificate ?><?php echo get_the_title($post_id); ?></a>
                    <span data-post_id="<?php echo $post_id; ?>" class="hma_dr_contact_model_opener pull-right">INQUIRE NOW</span>
                </div>
                <p><i class="fa fa-hospital-o" aria-hidden="true"></i>
                    (<?= implode(', ', $display_business) ?>)
                </p>
                <div class="sabai-directory-info sabai-clearfix">
                    <div class="hma-directory-location">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <?php echo $clinic_country['0']->name; ?>
                    </div>
                    <div class="content">
                        <?php echo wp_trim_words(get_post_field('post_content', $post_id), 55, "..."); ?>
                    </div>
                    <div class="hma-directory-contact">
                        <div class="hma-directory-contact-email">
                            <a href="<?php echo get_the_permalink($post_id); ?>" class="" target="_blank" rel="nofollow external">View Profile >></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function hma_create_map_action() {
        ?>
        <iframe style="width: 100%; height: 100%; position: absolute" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=520&amp;height=400&amp;hl=en&amp;q=<?php echo urlencode($_POST['address']) ?>()&amp;t=&amp;z=12&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
        <?php
        exit();
    }

    function hma_api_settings_view() {
        if (isset($_POST['hma_api_settings_save']) && check_admin_referer('hma_api_settings_nonce')) {
            update_option('hma_google_maps_api_key', sanitize_text_field($_POST['hma_google_maps_api_key']));
            $enable_autocomplete = isset($_POST['hma_enable_autocomplete']) ? '1' : '0';
            update_option('hma_enable_autocomplete', $enable_autocomplete);
            echo '<div class="notice notice-success is-dismissible"><p>Settings saved successfully!</p></div>';
        }
        $google_maps_api_key = get_option('hma_google_maps_api_key', '');
        $enable_autocomplete = get_option('hma_enable_autocomplete', '1');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form method="post" action="">
                <?php wp_nonce_field('hma_api_settings_nonce'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="hma_google_maps_api_key">Google Maps API Key</label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="hma_google_maps_api_key" 
                                   name="hma_google_maps_api_key" 
                                   value="<?php echo esc_attr($google_maps_api_key); ?>" 
                                   class="regular-text" 
                                   placeholder="Enter your Google Maps API Key">
                            <p class="description">
                                Get your API key from <a href="https://console.cloud.google.com/google/maps-apis/credentials" target="_blank">Google Cloud Console</a>.
                                <br>Make sure to enable the following APIs:
                                <ul style="list-style: disc; margin-left: 20px;">
                                    <li>Maps JavaScript API</li>
                                    <li>Places API (required for autocomplete)</li>
                                    <li>Geocoding API (optional, for address lookup)</li>
                                </ul>
                                <strong>Security Tip:</strong> Restrict your API key to specific HTTP referrers in Google Cloud Console to prevent unauthorized use.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="hma_enable_autocomplete">Enable Address Autocomplete</label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" 
                                       id="hma_enable_autocomplete" 
                                       name="hma_enable_autocomplete" 
                                       value="1" 
                                       <?php checked($enable_autocomplete, '1'); ?>>
                                Enable Google Places Autocomplete for address fields
                            </label>
                            <p class="description">
                                When enabled, users will see autocomplete suggestions when typing addresses. 
                                When disabled, users can manually enter addresses without autocomplete suggestions.
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Save Settings', 'primary', 'hma_api_settings_save'); ?>
            </form>
        </div>
        <?php
    }

    function hma_clinic_form_logs_view() {
        // Handle delete action
        if (isset($_GET['action']) && $_GET['action'] == 'delete_logs' && check_admin_referer('hma_delete_logs')) {
            delete_option('hma_clinic_form_logs');
            echo '<div class="notice notice-success is-dismissible"><p>Logs deleted successfully!</p></div>';
        }
        
        // Handle export action
        if (isset($_GET['action']) && $_GET['action'] == 'export_logs' && check_admin_referer('hma_export_logs')) {
            $logs = get_option('hma_clinic_form_logs', array());
            header('Content-Type: application/json');
            header('Content-Disposition: attachment; filename="clinic-form-logs-' . date('Y-m-d') . '.json"');
            echo json_encode($logs, JSON_PRETTY_PRINT);
            exit;
        }
        
        $logs = get_option('hma_clinic_form_logs', array());
        $logs = array_reverse($logs); // Show newest first
        $total_logs = count($logs);
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <p>Total submissions: <strong><?php echo esc_html($total_logs); ?></strong></p>
            
            <div style="margin-bottom: 20px;">
                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=hma-clinic-form-logs&action=export_logs'), 'hma_export_logs')); ?>" class="button">Export Logs (JSON)</a>
                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=hma-clinic-form-logs&action=delete_logs'), 'hma_delete_logs')); ?>" class="button" onclick="return confirm('Are you sure you want to delete all logs? This action cannot be undone.');" style="color: #a00; margin-left: 10px;">Delete All Logs</a>
            </div>
            
            <?php if (empty($logs)) : ?>
                <div class="notice notice-info">
                    <p>No form submissions logged yet.</p>
                </div>
            <?php else : ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th style="width: 150px;">Date & Time</th>
                            <th style="width: 100px;">Post ID</th>
                            <th>Title</th>
                            <th style="width: 150px;">IP Address</th>
                            <th style="width: 200px;">Referrer</th>
                            <th style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $index => $log) : 
                            $post_title = isset($log['form_data']['post_title']) ? esc_html($log['form_data']['post_title']) : 'N/A';
                            $post_id = isset($log['post_id']) ? (int)$log['post_id'] : 0;
                            $edit_link = $post_id > 0 ? admin_url('post.php?post=' . $post_id . '&action=edit') : '#';
                        ?>
                        <tr>
                            <td><?php echo esc_html($log['timestamp']); ?></td>
                            <td>
                                <?php if ($post_id > 0) : ?>
                                    <a href="<?php echo esc_url($edit_link); ?>" target="_blank"><?php echo esc_html($post_id); ?></a>
                                <?php else : ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td><?php echo $post_title; ?></td>
                            <td><?php echo esc_html($log['ip_address']); ?></td>
                            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo esc_attr($log['url']); ?>">
                                <?php echo esc_html($log['url']); ?>
                            </td>
                            <td>
                                <a href="#" class="button button-small view-log-details" data-index="<?php echo esc_attr($index); ?>">View Details</a>
                            </td>
                        </tr>
                        <tr class="log-details-row" id="log-details-<?php echo esc_attr($index); ?>" style="display: none;">
                            <td colspan="6">
                                <div style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin: 10px 0;">
                                    <h4>Full Log Details</h4>
                                    <pre style="background: #fff; padding: 10px; overflow-x: auto; max-height: 400px;"><?php echo esc_html(print_r($log, true)); ?></pre>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $('.view-log-details').on('click', function(e) {
                e.preventDefault();
                var index = $(this).data('index');
                var detailsRow = $('#log-details-' + index);
                if (detailsRow.is(':visible')) {
                    detailsRow.hide();
                    $(this).text('View Details');
                } else {
                    detailsRow.show();
                    $(this).text('Hide Details');
                }
            });
        });
        </script>
        
        <style>
        .log-details-row td {
            border-top: 2px solid #ddd;
        }
        </style>
        <?php
    }

    function hma_listing_pricing_view() {
        if (isset($_POST['hma_pricing_save']) && check_admin_referer('hma_pricing_settings_nonce')) {
            // Save enable/disable payment
            $enable_payment = isset($_POST['hma_enable_payment']) ? '1' : '0';
            update_option('hma_enable_payment', $enable_payment);
            
            // Save tiers
            $tiers = array();
            if (isset($_POST['tier_name']) && is_array($_POST['tier_name'])) {
                foreach ($_POST['tier_name'] as $index => $name) {
                    if (!empty($name)) {
                        $tiers[] = array(
                            'name' => sanitize_text_field($name),
                            'price' => isset($_POST['tier_price'][$index]) ? sanitize_text_field($_POST['tier_price'][$index]) : '0',
                            'duration' => isset($_POST['tier_duration'][$index]) ? sanitize_text_field($_POST['tier_duration'][$index]) : '12',
                            'features' => isset($_POST['tier_features'][$index]) ? sanitize_textarea_field($_POST['tier_features'][$index]) : '',
                        );
                    }
                }
            }
            update_option('hma_listing_pricing_tiers', $tiers);
            
            // Save payment gateway settings
            $payment_gateway = isset($_POST['payment_gateway']) ? sanitize_text_field($_POST['payment_gateway']) : 'woocommerce';
            update_option('hma_payment_gateway', $payment_gateway);
            
            $stripe_publishable_key = isset($_POST['stripe_publishable_key']) ? sanitize_text_field($_POST['stripe_publishable_key']) : '';
            $stripe_secret_key = isset($_POST['stripe_secret_key']) ? sanitize_text_field($_POST['stripe_secret_key']) : '';
            update_option('hma_stripe_publishable_key', $stripe_publishable_key);
            update_option('hma_stripe_secret_key', $stripe_secret_key);
            
            $paypal_client_id = isset($_POST['paypal_client_id']) ? sanitize_text_field($_POST['paypal_client_id']) : '';
            update_option('hma_paypal_client_id', $paypal_client_id);
            
            echo '<div class="notice notice-success is-dismissible"><p>Pricing settings saved successfully!</p></div>';
        }
        
        $tiers = get_option('hma_listing_pricing_tiers', array());
        if (empty($tiers)) {
            // Default tiers
            $tiers = array(
                array('name' => 'Basic', 'price' => '99', 'duration' => '12', 'features' => 'Basic listing, Contact information, Logo display'),
                array('name' => 'Featured', 'price' => '299', 'duration' => '12', 'features' => 'Featured badge, Priority placement, Enhanced listing, Contact information'),
                array('name' => 'Premium', 'price' => '599', 'duration' => '12', 'features' => 'Premium badge, Top placement, Full profile page, Unlimited photos, Priority support'),
            );
        }
        
        $enable_payment = get_option('hma_enable_payment', '0'); // Default disabled
        $payment_gateway = get_option('hma_payment_gateway', 'woocommerce');
        $stripe_publishable_key = get_option('hma_stripe_publishable_key', '');
        $stripe_secret_key = get_option('hma_stripe_secret_key', '');
        $paypal_client_id = get_option('hma_paypal_client_id', '');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form method="post" action="">
                <?php wp_nonce_field('hma_pricing_settings_nonce'); ?>
                
                <h2>Payment Settings</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="hma_enable_payment">Enable Payment for Directory Listings</label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" 
                                       id="hma_enable_payment" 
                                       name="hma_enable_payment" 
                                       value="1" 
                                       <?php checked($enable_payment, '1'); ?>>
                                Require payment for directory listings
                            </label>
                            <p class="description">
                                When enabled, users must pay to submit a directory listing. When disabled, submissions are free (draft status, requires admin approval).
                            </p>
                        </td>
                    </tr>
                </table>
                
                <div id="payment-settings-section" style="<?php echo $enable_payment === '1' ? '' : 'display:none;'; ?>">
                <h2>Payment Gateway</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="payment_gateway">Payment Gateway</label>
                        </th>
                        <td>
                            <select name="payment_gateway" id="payment_gateway" class="regular-text">
                                <option value="woocommerce" <?php selected($payment_gateway, 'woocommerce'); ?>>WooCommerce</option>
                                <option value="stripe" <?php selected($payment_gateway, 'stripe'); ?>>Stripe</option>
                                <option value="paypal" <?php selected($payment_gateway, 'paypal'); ?>>PayPal</option>
                            </select>
                            <p class="description">Select your preferred payment gateway. WooCommerce is recommended if already installed.</p>
                        </td>
                    </tr>
                </table>
                
                <div id="stripe-settings" style="<?php echo $payment_gateway === 'stripe' ? '' : 'display:none;'; ?>">
                    <h3>Stripe Settings</h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="stripe_publishable_key">Stripe Publishable Key</label>
                            </th>
                            <td>
                                <input type="text" id="stripe_publishable_key" name="stripe_publishable_key" value="<?php echo esc_attr($stripe_publishable_key); ?>" class="regular-text">
                                <p class="description">Get this from your <a href="https://dashboard.stripe.com/apikeys" target="_blank">Stripe Dashboard</a></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="stripe_secret_key">Stripe Secret Key</label>
                            </th>
                            <td>
                                <input type="password" id="stripe_secret_key" name="stripe_secret_key" value="<?php echo esc_attr($stripe_secret_key); ?>" class="regular-text">
                                <p class="description">Keep this secret and never share it publicly</p>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div id="paypal-settings" style="<?php echo $payment_gateway === 'paypal' ? '' : 'display:none;'; ?>">
                    <h3>PayPal Settings</h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="paypal_client_id">PayPal Client ID</label>
                            </th>
                            <td>
                                <input type="text" id="paypal_client_id" name="paypal_client_id" value="<?php echo esc_attr($paypal_client_id); ?>" class="regular-text">
                                <p class="description">Get this from your <a href="https://developer.paypal.com/dashboard/" target="_blank">PayPal Developer Dashboard</a></p>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <h2>Listing Pricing Tiers</h2>
                <p>Configure pricing tiers for directory listings. At least one tier is required when payment is enabled.</p>
                
                <table class="wp-list-table widefat fixed striped" id="pricing-tiers-table">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Tier Name</th>
                            <th style="width: 15%;">Price (USD)</th>
                            <th style="width: 15%;">Duration (Months)</th>
                            <th style="width: 40%;">Features (comma-separated)</th>
                            <th style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tiers-tbody">
                        <?php foreach ($tiers as $index => $tier) : ?>
                        <tr class="tier-row">
                            <td><input type="text" name="tier_name[]" value="<?php echo esc_attr($tier['name']); ?>" class="regular-text" required></td>
                            <td><input type="number" name="tier_price[]" value="<?php echo esc_attr($tier['price']); ?>" class="small-text" step="0.01" min="0" required></td>
                            <td><input type="number" name="tier_duration[]" value="<?php echo esc_attr($tier['duration']); ?>" class="small-text" min="1" required></td>
                            <td><textarea name="tier_features[]" rows="3" class="large-text" required><?php echo esc_textarea($tier['features']); ?></textarea></td>
                            <td><button type="button" class="button remove-tier">Remove</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">
                                <button type="button" class="button" id="add-tier">Add New Tier</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                </div>
                
                <?php submit_button('Save Pricing Settings', 'primary', 'hma_pricing_save'); ?>
            </form>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            // Show/hide payment settings section
            $('#hma_enable_payment').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#payment-settings-section').slideDown();
                } else {
                    $('#payment-settings-section').slideUp();
                }
            });
            
            // Show/hide payment gateway settings
            $('#payment_gateway').on('change', function() {
                var selected = $(this).val();
                $('#stripe-settings, #paypal-settings').hide();
                if (selected === 'stripe') {
                    $('#stripe-settings').show();
                } else if (selected === 'paypal') {
                    $('#paypal-settings').show();
                }
            });
            
            // Add new tier
            $('#add-tier').on('click', function() {
                var newRow = '<tr class="tier-row">' +
                    '<td><input type="text" name="tier_name[]" class="regular-text" required></td>' +
                    '<td><input type="number" name="tier_price[]" class="small-text" step="0.01" min="0" required></td>' +
                    '<td><input type="number" name="tier_duration[]" class="small-text" min="1" value="12" required></td>' +
                    '<td><textarea name="tier_features[]" rows="3" class="large-text" required></textarea></td>' +
                    '<td><button type="button" class="button remove-tier">Remove</button></td>' +
                    '</tr>';
                $('#tiers-tbody').append(newRow);
            });
            
            // Remove tier
            $(document).on('click', '.remove-tier', function() {
                if ($('.tier-row').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    alert('You must have at least one pricing tier.');
                }
            });
        });
        </script>
        
        <style>
        .tier-row td {
            vertical-align: top;
            padding: 10px;
        }
        .tier-row input,
        .tier-row textarea {
            width: 100%;
        }
        </style>
        <?php
    }

}

/**
 * Helper function to get Google Maps API Key (can be called from template files)
 * This function checks the API settings from hma_api_settings_view
 * @return string
 */
if (!function_exists('hma_get_google_maps_api_key')) {
    function hma_get_google_maps_api_key() {
        $api_key = get_option('hma_google_maps_api_key', '');
        // Fallback to old hardcoded key if not set (for backward compatibility)
        if (empty($api_key)) {
            $api_key = 'AIzaSyA00EMaLKZlW2NDdwBffZlveA79KwbIpp0';
        }
        return $api_key;
    }
}

/**
 * Helper function to check if Google Maps Autocomplete is enabled (can be called from template files)
 * This function checks the API settings from hma_api_settings_view
 * @return bool
 */
if (!function_exists('hma_is_autocomplete_enabled')) {
    function hma_is_autocomplete_enabled() {
        $enabled = get_option('hma_enable_autocomplete', '1'); // Default enabled
        return $enabled === '1' || $enabled === 1;
    }
}

new HMA_MMT();
