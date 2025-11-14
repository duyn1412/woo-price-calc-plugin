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
        wp_enqueue_script('bootstrap-datepicker.min.js', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js', array('jquery'), '1.8.0', '');
        wp_enqueue_script('hma_mmt_js', plugin_dir_url(__FILE__) . 'js/js.js', array('jquery'), '0.143', '');
        wp_enqueue_style('bootstrap-datepicker.min.css', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.min.css', '', '1.8.0', '');
        wp_enqueue_style('hma_mmt_css', plugin_dir_url(__FILE__) . 'css/style.css', '', '0.12', '');
    }

    function hma_admin_enqueue_scripts() {
        wp_enqueue_media(); // open wp media box
        wp_enqueue_script('jquery-ui.min.js', plugin_dir_url(__FILE__) . 'js/jquery-ui.min.js', array('jquery'));
        wp_enqueue_script('jquery.dataTables.min.js', plugin_dir_url(__FILE__) . 'js/jquery.dataTables.min.js', array('jquery'));
        wp_enqueue_script('bootstrap.min.js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'));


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

    function hma_form_for_add_clinic() {
        if ($_POST['wp_nonce'] == wp_create_nonce('h@fizadd_clinicForm')) {
            $post_id = wp_insert_post([
                'post_content' => $_POST['post_content'],
                'post_title' => $_POST['post_title'],
                'post_type' => 'medical-tourism',
                'post_status' => 'draft',
            ]);
            set_post_thumbnail($post_id, $_POST['clinic_photo_id']);
            foreach ($_POST['meta'] as $meta_key => $value) {
                update_post_meta($post_id, $meta_key, $value);
            }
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

            foreach ($_POST['comment']['cmnt_name'] as $index => $cmnt_name) {
                $data = array(
                    'comment_post_ID' => $post_id,
                    'comment_author' => $cmnt_name,
                    'comment_author_email' => $_POST['comment']['cmnt_email'][$index],
                    'comment_content' => $_POST['comment']['comment_content'][$index],
                );

                $comment_id = wp_insert_comment($data);
                update_comment_meta($comment_id, 'rating', $_POST['comment']['rating'][$index]);
            }

            $message = 'Please go to following link to view new directory request <br>' . admin_url('post.php?post=' . $post_id . '&action=edit');
            $this->hma_wp_mail(get_bloginfo('admin_email'), 'New Directory Request', $message);
            echo json_encode([
                'error' => 'no',
            ]);
            wp_die();
        }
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
                'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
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
        wp_mail('hafizm.ashfaq@gmail.com', $subject, 'this email sent to ' . $to . '<br>' . $message, $headers);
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
        $form = GFAPI::get_form('15');
        $ProcedureTypeChoices = $form['fields'][4]->choices;
        $PreferredDestination1Choices = $form['fields'][5]->choices;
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
                justify-content: end;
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
    }

    function hma_homepage_bannar() {
        $hma_hp_banner = get_option('hma_hp_banner');
        ?>
        <style>
            .image-for-desktop {
                width: 100%;
                background-image: url('<?php echo wp_get_attachment_url($hma_hp_banner['banner_desktop_img_id']) ?>');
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
                    background: url('<?php echo wp_get_attachment_url($hma_hp_banner['banner_mobile_img_id']) ?>');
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
                        $banner_text_lines = explode("\n", $hma_hp_banner['banner_text_lines']);
                        foreach ($banner_text_lines as $banner_text_line) {
                            echo '<li><span class="fa fa-check glyphicon-ok"></span>&nbsp;' . $banner_text_line . '</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <!--top section ends here-->
        </div>
        <div class="clearfix"></div>

        <?php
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
                                if ($_SESSION['step1_data']['term']['procedure-type']) {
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


        $_POST['post_meta']['documents'] = array_filter($_SESSION['documents']);
        $_POST['post_meta']['full_form'] = $_POST;

        $post_id = wp_insert_post([
            'post_content' => $_POST['post']['post_content'],
            'post_title' => $_POST['post_meta']['first_name'],
            'post_type' => 'cost-comparison',
            'post_status' => 'publish',
        ]);
        foreach ($_POST['post_meta'] as $meta_key => $value) {
            update_post_meta($post_id, $meta_key, $value);
        }
        $gender = (int) $_POST['gender'];
        wp_set_object_terms($post_id, $gender, 'gender');

        $country_residancy = (int) $_POST['country-residancy'];
        wp_set_object_terms($post_id, $country_residancy, 'country-residancy');

        $procedure_type = (int) $_POST['procedure_type'];
        $destination_1 = (int) $_POST['destination_1'];
        $destination_2 = (int) $_POST['destination_2'];
        $destination_3 = (int) $_POST['destination_3'];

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
        $this->hma_wp_mail($_POST['post_meta']['email'], 'The Average Cost of Treatment Abroad', $customer_html);

        ob_start();
        ?>
        <table style="width: 100%">
            <tr>
                <td>First Name</td>
                <td><?php echo $_POST['post_meta']['first_name'] ?></td>
            </tr>
            <tr>
                <td>Last Name</td>
                <td><?php echo $_POST['post_meta']['last_name'] ?></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><?php echo $_POST['post_meta']['phone'] ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?php echo $_POST['post_meta']['email'] ?></td>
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
                <td><?php echo $_POST['post_meta']['dob'] ?></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td><?php echo get_term_by('id', $gender, 'gender')->name; ?></td>
            </tr>
            <tr>
                <td> Time Frame</td>
                <td><?php echo get_term_by('id', $time_frame, 'time-frame')->name; ?></td>
            </tr>
            <tr>
                <td>Comments/Procedure Details</td>
                <td><?php echo $_POST['post']['post_content']; ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <?php
                    $galary_image_id = explode(',', $_POST['post_meta']['galary_image_id']);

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

            function initMap() {
                var input = document.getElementById('address_dir');
                var autocomplete = new google.maps.places.Autocomplete(input);
                autocomplete.addListener('place_changed', function () {
                    var place = autocomplete.getPlace();
                    for (var i = 0; i < place.address_components.length; i++) {
                        var addressType = place.address_components[i].types[0];
                    }
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA00EMaLKZlW2NDdwBffZlveA79KwbIpp0&libraries=places&callback=initMap" async defer></script>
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
            var input_15_5 = '<?php echo $_SESSION['value_of_custom_form_session']['procedure_type'] ?>';
            var input_15_7 = '<?php echo $_SESSION['value_of_custom_form_session']['preferred_desti'] ?>';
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
            $dir_post_id = $_POST['post_id'];
            $current_post_id = $_POST['current_post_id'];
            $email_dir = get_post_meta($post_id, 'email_dir', true);
            $dir_name = get_post_field('post_title', $current_post_id);
            ?>
            <table style="width: 100%">
                <tr>
                    <td>Contact To</td>
                    <td><?php echo $dir_name ?></td>
                </tr>
                <tr>
                    <td>Name</td>
                    <td><?php echo $_POST['name'] ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo $_POST['email'] ?></td>
                </tr>
                <tr>
                    <td>Phone No.</td>
                    <td><?php echo $_POST['phone'] ?></td>
                </tr>
                <tr>
                    <td>Country</td>
                    <td><?php echo $_POST['country'] ?></td>
                </tr>
                <tr>
                    <td>Treatment</td>
                    <td><?php echo $_POST['procedure'] ?></td>
                </tr>
                <tr>
                    <td>Message</td>
                    <td><?php echo $_POST['message'] ?></td>
                </tr>

            </table>
            <?php
            $message = ob_get_clean();
            $this->hma_wp_mail(get_bloginfo('admin_email'), 'New Contact to ' . $dir_name, $message);
            $this->hma_wp_mail($email_dir, 'New Contact to ' . $dir_name, $message);
            echo json_encode([
                'error' => 'no',
                'success_msg' => 'We have received your message. ',
            ]);
        }
        wp_die();
    }

    function hma_add_directory() {
        ob_start();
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
                    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA00EMaLKZlW2NDdwBffZlveA79KwbIpp0&callback=" async defer></script>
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
                    var address = GetLocation(data);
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
                            <button class=" form-for-clinic-submit">SUBMIT YOUR REQUEST</button>
                            <div> By clicking on "SUBMIT YOUR REQUEST" button above, you confirm that you have accepted to our <a href="/terms-conditions/" target="blank">Terms of Use</a> and <a href="" target="blank">Privacy Policy</a>.</div>
                            <div class="hma_add_clinic_msg"></div>
                        </div>

                    </div>
                </div>
            </div>
        </form>


        <?php
        return ob_get_clean();
    }

    function hma_model_for_contact() {
        ob_start();
        ?>
        <div class="hma_dr_contact_model">
            <div class="hma_dr_contact_inner">
                <div class="hma_dr_contact_body">
                    <div class="modal-header">
                        <button type="button" class="close hma_dr_contact_model_close">×</button>
                        <h4 class="uppercase ls1 text-center" style="margin-bottom: 0; width: 100%; color: #000">Contact Us and Explore Your Healthcare Options!</h4>
                    </div>
                    <div class="modal-body">
                        <?php
                        $form = GFAPI::get_form('15');
                        $ProcedureTypeChoices = $form['fields'][4]->choices;
                        ?>
                        <form class="hma_contact_to_dir_form">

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
                                <textarea class="form-control" name="message" placeholder="Your Message" rows="10" required="required"></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-info">Submit</button>
                                <div class="hma_contact_to_dr_msg"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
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
        add_menu_page(__('HP Banner Settings'), __('HP Banner Settings'), 'manage_options', 'hp-banner-settings', array($this, 'hp_banner_settings_view'), 'dashicons-schedule', 3);
        add_menu_page(__('Procedures Prices'), __('Procedures Prices'), 'manage_options', 'procedures_prices', array($this, 'procedures_prices_view'), 'dashicons-schedule', 4);
        add_submenu_page('edit.php?post_type=cost-comparison', __('Settings', 'textdomain'), __('Settings', 'textdomain'), 'manage_options', 'cost-comparison-form-settings', array($this, 'cost_comparison_form_settings_view'));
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

}

new HMA_MMT();
