<?php
get_header();
?>

<style>
    .sabai-directory-labels {
        margin-bottom: .5em;
        text-align: left;
    }

    .sabai-directory-photos {
        text-align: center;
    }

    .sabai-directory-photos a {
        color: #367bb7;
    }

    .sabai img {
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        max-width: 100% !important;
        box-shadow: none !important;
        vertical-align: middle !important;
        opacity: 1;
    }

    .sabai-entity-bundle-type-directory-listing.sabai-entity-mode-full .sabai-directory-main {
        margin-bottom: 20px;
    }

    .sabai-entity-buttons {
        margin-top: 1em;
    }

    .sabai-btn-toolbar .sabai-btn-group {
        float: left;
    }

    .sabai-btn-toolbar>.sabai-btn-group {
        margin-left: 5px;
    }

    .sabai-directory-labels {
        margin-bottom: .5em;
        text-align: left;
    }

    .sabai-btn-toolbar {
        margin-left: -5px;
    }

    .sabai-btn-toolbar>.sabai-btn-group {
        margin-left: 5px;
    }
    .irectory-info{
        margin-top:30px;
    }

    .sabai-btn-toolbar .sabai-btn-group {
        float: left;
    }

    .sabai-btn-default {
        color: #333 !important;
        background-color: #fff !important;
        border-color: #ccc !important;
    }

    .sabai-btn-sm,
    .sabai-btn-group-sm>.sabai-btn {
        padding: 5px 10px;
        font-size: 12px;
        line-height: 1.5;
        border-radius: 3px;
    }

    .sabai-btn {
        display: inline-block;
        margin-bottom: 0;
        font-weight: normal;
        text-align: center;
        vertical-align: middle;
        cursor: pointer;
        background-image: none !important;
        border: 1px solid transparent;
        white-space: nowrap;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    .sabai-btn-warning {
        color: #fff !important;
        background-color: #f0ad4e !important;
        border-color: #eea236 !important;
    }

    .sabai-dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        display: none;
        float: left;
        min-width: 160px;
        padding: 5px 0 !important;
        margin: 2px 0 0 !important;
        list-style: none;
        font-size: 14px;
        text-align: left;
        background-color: #fff;
        border: 1px solid #ccc;
        border: 1px solid rgba(0, 0, 0, 0.15);
        border-radius: 4px;
        -webkit-box-shadow: 0 6px 12px rgba(0, 0, 0, 0.175);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.175);
        background-clip: padding-box;
    }

    .directory-title {
        font-size: 1.15em;
        font-weight: bold;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: .3em;
    }

    .entity-icon-featured {
        color: #f89406;
    }

    .search {
        padding: 8px 8px 0 8px;
        border-radius: 0 0 4px 4px;
        background-color: #f8f8f8;
        border: 1px solid #e7e7e7;
        margin: 0 !important;
    }

    .search,
    .search input,
    .search select {
        width: 100% !important;
        vertical-align: middle;
        max-width: none !important;
    }

    .reviews-form-fields input[type=text],
    select,
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        margin-top: 6px;
        margin-bottom: 16px;
        resize: vertical;
    }

    .reviews-form-fields input[type=submit] {
        background-color: #0056c6;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .contact-font {
        font: 400 13px Roboto, Arial, sans-serif;
    }

    .contact-form-btn {}

    .hma_dr_contact_model_opener {
        background-color: #438AFE;
        color: #fff;
        border-left-color: transparent;
        border-right-color: transparent;
        border-top-color: transparent;
        border-bottom: 2px solid #3271CC;
    }

    /*star rating*/
    .rating {
        float: left;
    }

    .rating:not(:checked)>input {
        position: absolute;
        /*top:-9999px;*/
        clip: rect(0, 0, 0, 0);
    }

    .rating:not(:checked)>label {
        float: right;
        width: 1em;
        /* padding:0 .1em; */
        overflow: hidden;
        white-space: nowrap;
        cursor: pointer;
        font-size: 300%;
        padding: 3px 0px;
        color: #ddd;
        height: 53px;
    }

    .rating:not(:checked)>label:before {
        content: '★ ';
    }

    .rating>input:checked~label {
        color: orange;

    }

    .rating:not(:checked)>label:hover,
    .rating:not(:checked)>label:hover~label {
        color: orange;

    }

    .rating>input:checked+label:hover,
    .rating>input:checked+label:hover~label,
    .rating>input:checked~label:hover,
    .rating>input:checked~label:hover~label,
    .rating>label:hover~input:checked~label {
        color: orange;

    }

    .rating>label:active {
        position: relative;
        top: 2px;
        left: 2px;
    }

    .name-of-user {
        font-size: 25px;
        /*padding: 16px 0px;*/
    }

    .heading-comnt,
    .img-user-cmnt {
        display: inline-block;
    }


    .head-p-and-para-p {
        width: 100%;
    }

    .profile-section {
        margin-bottom: 40px;
        padding: 20px 0;
    }

    .profile-section h2 {
        color: #333;
        font-size: 24px;
        font-weight: 600;
    }

    .directory-contact-buttons button,
    .directory-contact-buttons a {
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .directory-contact-buttons .contact-btn {
        display: block;
        width: 100%;
        padding: 12px 18px;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
        text-transform: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    .directory-contact-buttons .contact-btn--primary {
        background: linear-gradient(135deg, #4a90ff 0%, #2f6adf 100%);
        color: #fff;
        box-shadow: 0 6px 14px rgba(47, 106, 223, 0.35);
        border-bottom: 2px solid #2255b3;
    }

    .directory-contact-buttons .contact-btn--primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(47, 106, 223, 0.45);
    }

    .directory-contact-buttons .contact-btn--secondary {
        background: linear-gradient(135deg, #32c85a 0%, #28a745 100%);
        color: #fff;
        box-shadow: 0 6px 14px rgba(40, 167, 69, 0.35);
        border-bottom: 2px solid #1f7f39;
    }

    .directory-contact-buttons .contact-btn--secondary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(40, 167, 69, 0.45);
    }

    .directory-contact-buttons .contact-btn + .contact-btn {
        margin-top: 10px;
    }

    .directory-contact-buttons button:hover,
    .directory-contact-buttons a:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    .profile-gallery img {
        transition: transform 0.3s ease;
    }

    .profile-gallery img:hover {
        transform: scale(1.05);
    }

    .directory-overview {
        padding: 15px;
    }

    .directory-overview .directory-body {
        line-height: 1.6;
        color: #555;
    }

    .directory-overview .directory-body::-webkit-scrollbar {
        width: 6px;
    }

    .directory-overview .directory-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .directory-overview .directory-body::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }

    .directory-overview .directory-body::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
<section class="container-wrap main-title alternate-color  main-right-breadcrumb border-bottom">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <div class="breadcrumb-extra">
            <div class="kleo_framework breadcrumb" itemscope="" itemtype="http://data-vocabulary.org/Breadcrumb"><span typeof="v:Breadcrumb"><a rel="v:url" property="v:title" href="https://makemedicaltrip.com" title="Make Medical Trip | Medical Tourism | Find Medical Treatment Abroad">Home</a></span>
                <span class="sep"> </span> <span typeof="v:Breadcrumb"><?php the_title(); ?></span>
            </div>
            <p class="page-info"><em class="muted">Call Us Today!</em> &nbsp;&nbsp;<i class="icon-phone"></i> USA 561-909-7178 &nbsp;&nbsp;&nbsp;&nbsp;<i class="icon-mail-alt"></i> info@makemedicaltrip.com</p>
        </div>
    </div>
</section>
<div class="container">

    <!--    <div class="sabai-directory-labels"><span class="sabai-label sabai-label-default sabai-entity-label-featured" title="This post is featured."><i class="fa fa-certificate"></i> Featured</span></div>-->

    <div class="sabai-row 123">
        <?php
        while (have_posts()) : the_post();

            global $post;
            $post_id = $post->ID;
            $company_name = get_the_title($post_id);
            ?>
            <div class="col-sm-3">
                <div class="directory-photos">
                    <a href="" rel="prettyPhoto">
                        <img title="<?php the_title() ?>" src="<?php echo get_the_post_thumbnail_url() ?>" alt="<?php the_title() ?>"></a>
                </div>
                <div class="text-center contact-form-btn directory-contact-buttons" style="margin-top: 15px;">
                    <button data-post_id="<?php echo esc_attr($post_id); ?>" data-modal-target="info" class="contact-btn contact-btn--primary hma_dr_contact_model_opener">
                        Request Information
                    </button>
                    <button data-post_id="<?php echo esc_attr($post_id); ?>" data-modal-target="consult" class="contact-btn contact-btn--secondary hma_dr_contact_model_opener">
                        <i class="fa fa-calendar"></i> Schedule Consultation
                    </button>
                </div>
            </div>

            <div class="col-9">
                <div class="directory-info clearfix">
                    <div class="directory-overview" style="margin-top: 0;">
                        <h3 style="margin-bottom: 15px; font-size: 20px; font-weight: 600;">About <?php echo esc_html($company_name); ?></h3>
                        <div class="directory-body" itemprop="description" style="max-height: 500px; overflow-y: auto;">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="directory-info clearfix">

                    <?php 
                    // Build address string for map
                    $address_dir = get_post_meta($post_id, 'address_dir', true);
                    $city_dir = get_post_meta($post_id, 'city_dir', true);
                    $state_dir = get_post_meta($post_id, 'state_dir', true);
                    $zip_dir = get_post_meta($post_id, 'zip_dir', true);
                    $categories = get_the_terms($post_id, "clinic-country");
                    $country_name = isset($categories[0]) ? $categories[0]->name : '';
                    $map_address = trim($address_dir . ' ' . $city_dir . ' ' . $state_dir . ' ' . $zip_dir . ' ' . $country_name);
                   // var_dump($map_address);

                    // Check if autocomplete is enabled from settings
                    $autocomplete_enabled = false;
                    if (function_exists('hma_is_autocomplete_enabled')) {
                        $autocomplete_enabled = hma_is_autocomplete_enabled();
                    } else {
                        // Fallback: get directly from option
                        $enable_autocomplete = get_option('hma_enable_autocomplete', '1');
                        $autocomplete_enabled = ($enable_autocomplete === '1' || $enable_autocomplete === 1);
                    }
                    
                    // Only use API if autocomplete is enabled
                    if ($autocomplete_enabled) {
                        // Get Google Maps API key from settings (using helper function from plugin)
                        $google_maps_api_key = '';
                        if (function_exists('hma_get_google_maps_api_key')) {
                            $google_maps_api_key = hma_get_google_maps_api_key();
                        } else {
                            // Fallback: get directly from option
                            $google_maps_api_key = get_option('hma_google_maps_api_key', '');
                            if (empty($google_maps_api_key)) {
                                $google_maps_api_key = 'AIzaSyA00EMaLKZlW2NDdwBffZlveA79KwbIpp0'; // Fallback
                            }
                        }
                        
                        if (!empty($map_address) && !empty($google_maps_api_key)) {
                            // Use Google Maps Embed API with address (requires API key from settings)
                            $map_url = 'https://www.google.com/maps/embed/v1/place?key=' . esc_attr($google_maps_api_key) . '&q=' . urlencode($map_address);
                        } else {
                            // Fallback to basic embed if no address or no API key
                            if (!empty($map_address)) {
                                // Use basic Google Maps embed without API key
                                $map_url = 'https://maps.google.com/maps?width=520&height=400&hl=en&q=' . urlencode($map_address) . '&t=&z=12&ie=UTF8&iwloc=B&output=embed';
                            } else {
                                // Default map if no address
                                $map_url = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26358273.699566264!2d-113.69779319822715!3d36.250115333227754!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited%20States!5e0!3m2!1sen!2s!4v1578220770558!5m2!1sen!2s';
                            }
                        }
                    } else {
                        // Autocomplete disabled - only use basic iframe embed (no API)
                        if (!empty($map_address)) {
                            // Use basic Google Maps embed without API key
                            $map_url = 'https://maps.google.com/maps?width=520&height=400&hl=en&q=' . urlencode($map_address) . '&t=&z=12&ie=UTF8&iwloc=B&output=embed';
                        } else {
                            // Default map if no address
                            $map_url = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26358273.699566264!2d-113.69779319822715!3d36.250115333227754!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited%20States!5e0!3m2!1sen!2s!4v1578220770558!5m2!1sen!2s';
                        }
                    }
                    ?>
                    <iframe style="width: 100%;" height="500" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="<?php echo esc_url($map_url); ?>" allowfullscreen></iframe>


                    <div id="directory-map-directions">
                        <div class="map_content" style="visibility: hidden; height: 0; overflow: hidden">
                            <div style="width: 350px">
                                <div style="display: inline-block;
                                     width: 30%;
                                     float: left;"><img src="<?php echo get_the_post_thumbnail_url($post_id) ?>" width="80"></div>
                                <div style="display: inline-block;
                                     width: 70%;
                                     float: left;">

                                    <div class="title">
                                        <span class="title" style="font-size: 23px;
                                              color: #428bca;
                                              font-weight: 600;">
                                            <?php echo get_the_title($post_id); ?></span>
                                    </div>
                                    <div class="telephone contact-font">
                                        <i class="fa fa-map-marker fa-fw"></i>
                                        <span class="">
                                            Location: <?php echo get_post_meta($post_id, 'city_dir', true); ?>, <?php 
                                            $categories = get_the_terms($post_id, "clinic-country");
                                            if ($categories && !is_wp_error($categories) && isset($categories[0])) {
                                                echo $categories[0]->name;
                                            }
                                            ?>
                                        </span></div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

        <?php endwhile; // End of the loop.
        ?>
    </div>
    
    <?php
    $achivements = get_post_meta($post_id, 'achivements', true);
    if (!empty($achivements)) {
        ?>
        <div class="row" style="margin-top: 20px;">
            <div class="col-sm-12">
                <div class="directory-info clearfix">
                    <div class="directory-location">
                        <h3>Highlights</h3>
                        <ul class="achivements_ul">
                            <?php
                            foreach ($achivements as $value) {
                                $value = trim($value);
                                if ($value !== '') {
                                    echo '<li data-type="meta">' . $value . '</li>';
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    <br>

    <div class="row">
        <div class="col-12">
            <ul class="single_dir_share_ul">
                <li class="share_li">
                    <span class="share_spn btn btn-default"><i class="fa fa-share-alt"></i> Share <i class="fa fa-caret-down"></i></span>
                    <ul class="share_list">
                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo get_the_permalink($post_id) ?>" target="_blank"><i class="fa fa-facebook-square"></i> Facebook</a></li>
                        <li><a href="https://twitter.com/share?url=<?php echo get_the_permalink($post_id) ?>" target="_blank"><i class="fa fa-twitter-square"></i> Twitter</a></li>
                        <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo get_the_permalink($post_id) ?>" target="_blank"><i class="fa fa-linkedin-square"></i> LinkedIn</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div id="inline">
        <div class="profile-content-sections" id="sabai-inline-content">
            <!-- Overview content moved to top section, next to logo -->

            <div class="profile-section" id="inline-content-treatments" style="margin-top: 40px;">
                <h2 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eee;">Services Offered</h2>
                <div class="sabai-directory-listing-photos">
                    <ul class="row">
                        <?php
                        $category = get_the_terms($post_id, 'directory-facilities');
                        if ($category && !is_wp_error($category)) {
                            foreach ($category as $cat) {
                                ?>
                                <li class="col-sm-4" style="list-style: none; padding: 10px 0;"><i class="fa fa-check-circle" style="color: #28a745; margin-right: 8px;"></i><?php echo esc_html($cat->name); ?></li>
                                <?php
                            }
                        }
                        $additional_services = get_post_meta($post_id, 'additional_services_offered', true);
                        if (!empty($additional_services) && is_array($additional_services)) {
                            foreach ($additional_services as $additional_services_offered) {
                                $additional_services_offered = trim($additional_services_offered);
                                if ($additional_services_offered !== '') {
                                    ?>
                                    <li class="col-sm-4" style="list-style: none; padding: 10px 0;"><i class="fa fa-check-circle" style="color: #28a745; margin-right: 8px;"></i><?php echo esc_html($additional_services_offered); ?></li>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <?php
            $directory_type = get_the_terms($post_id, 'directory-type');
            $services_offered = [];
            if ($directory_type && !is_wp_error($directory_type)) {
                foreach ($directory_type as $term) {
                    if ($term->parent != '0') {
                        $services_offered[] = $term;
                    }
                }
            }
            if (!empty($services_offered)) {
                ?>
                <div class="profile-section" id="inline-content-facilities" style="margin-top: 40px;">
                    <h2 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eee;">Treatments</h2>
                    <div class="sabai-directory-listing-photos">
                        <ul class="row">
                            <?php
                            foreach ($services_offered as $cat) {
                                ?>
                                <li class="col-sm-4" style="list-style: none; padding: 10px 0;"><i class="fa fa-check-circle" style="color: #28a745; margin-right: 8px;"></i><?php echo esc_html($cat->name); ?></li>
                                <?php
                            }
                            $additional_services_offered = get_post_meta($post_id, 'additional_services_offered', true);
                            if (!empty($additional_services_offered) && is_array($additional_services_offered)) {
                                foreach ($additional_services_offered as $additional_service_offered) {
                                    $additional_service_offered = trim($additional_service_offered);
                                    if ($additional_service_offered !== '') {
                                        ?>
                                        <li class="col-sm-4" style="list-style: none; padding: 10px 0;"><i class="fa fa-check-circle" style="color: #28a745; margin-right: 8px;"></i><?php echo esc_html($additional_service_offered); ?></li>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                <?php
            }
            ?>

            <div class="profile-section" id="compare_cost" style="margin-top: 40px;">
                <h2 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eee;">Compare Cost</h2>
                <div class="sabai-directory-listing-photos">
                    <?php echo do_shortcode('[hma_step_form_comparison]') ?>
                </div>
            </div>


            <?php
            if (isset($_POST['comment_post'])) {
                $agent = $_SERVER['HTTP_USER_AGENT'];
                $data = array(
                    'comment_post_ID' => $post_id,
                    'comment_author' => $_POST['cmnt_name'],
                    'comment_author_email' => $_POST['cmnt_email'],
                    'comment_author_url' => 'http://www.someiste.com',
                    'comment_content' => $_POST['cmnt_subject'],
                    'comment_author_IP' => '127.3.1.1',
                    'comment_agent' => $agent,
                    'comment_date' => date('Y-m-d H:i:s'),
                    'comment_date_gmt' => date('Y-m-d H:i:s'),
                    'comment_approved' => 1,
                );

                $comment_id = wp_insert_comment($data);
                update_comment_meta($comment_id, 'rating', $_POST['rating']);
            }
            $comments_args = array(
                'post_id' => $post_id,
            );
            $comments = get_comments($comments_args);
            ?>
            <div class="profile-section" id="inline-content-reviews" style="margin-top: 40px;">
                <h2 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eee;">Reviews (<?php echo count($comments); ?>)</h2>
                <div class="row">
                    <div class="col-sm-6">
                        <h3 style="margin-bottom: 20px;">All Reviews</h3>
                        <?php
                        foreach ($comments as $comment) :
                            $star_rate = (int) get_comment_meta($comment->comment_ID, 'rating', true);
                            ?>
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="img-user-cmnt">
                                        <img title="Logo_Nova.png" src="<?php echo get_the_post_thumbnail_url() ?>" alt="" width="100" height="100">
                                    </div>
                                </div>
                                <div class="col-sm-10">
                                    <div class="heading-comnt">
                                        <div class="head-p-and-para-p">
                                            <p class="name-of-user"><?php echo $comment->comment_author ?></p>
                                            <p><?php echo $comment->comment_content ?></p>
                                        </div>
                                        <div class="rating">
                                            <ul class="star-rate">
                                                <?php
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $star_rate) {
                                                        echo '<li><i class="fa fa-2x fa-star-yellow fa-star"></i></li>';
                                                    } else {
                                                        echo '<li><i class="fa fa-2x fa-star-o"></i></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        endforeach;
                        ?>
                    </div>
                    <div class="col-sm-6">
                        <form class="entity-filter-form" method="post">

                            <div class="rating">
                                <input type="radio" name="rating" id="star5" value="5" /><label for="star5" title="Rocks!">5 star</label>
                                <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="Rocks!">4 stars</label>
                                <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="Pretty good">3 stars</label>
                                <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="Pretty good">2 stars</label>
                                <input type="radio" name="rating" id="star1" value="1" /><label for="star1" title="Meh">1 stars</label>
                            </div>
                            <div class="reviews-form-fields" style="padding-top: 62px;">
                                <label for="fname">Name</label>
                                <input type="text" id="name" name="cmnt_name" placeholder="Your name.." required="required">

                                <label for="lname">Email</label>
                                <input type="text" id="lname" name="cmnt_email" placeholder="Your last name.." required="required">
                                <label for="subject">Subject</label>
                                <textarea id="subject" name="cmnt_subject" placeholder="Write something.." required="required" style="height:200px"></textarea>
                                <input type="submit" name="comment_post" value="Submit">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php
            // Add profile images section
            $gallery_images = get_post_meta($post_id, 'gallery_images', true);
            $featured_image = get_the_post_thumbnail_url($post_id);
            if ($featured_image || (!empty($gallery_images) && is_array($gallery_images))) {
                ?>
                <div class="profile-section" id="profile-images" style="margin-top: 40px;">
                    <h2 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eee;">Gallery</h2>
                    <div class="profile-gallery" style="display: flex; flex-wrap: wrap; gap: 15px;">
                        <?php
                        if ($featured_image) {
                            ?>
                            <div style="flex: 0 0 calc(33.333% - 10px); max-width: calc(33.333% - 10px);">
                                <a href="<?php echo esc_url($featured_image); ?>" rel="prettyPhoto[gallery]">
                                    <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px;">
                                </a>
                            </div>
                            <?php
                        }
                        if (!empty($gallery_images) && is_array($gallery_images)) {
                            foreach ($gallery_images as $image_id) {
                                $image_url = wp_get_attachment_image_url($image_id, 'medium');
                                if ($image_url) {
                                    ?>
                                    <div style="flex: 0 0 calc(33.333% - 10px); max-width: calc(33.333% - 10px);">
                                        <a href="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'full')); ?>" rel="prettyPhoto[gallery]">
                                            <img src="<?php echo esc_url($image_url); ?>" alt="Gallery Image" style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px;">
                                        </a>
                                    </div>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
                <?php
            }
            ?>

        </div>
    </div>
</div>

<?php
echo do_shortcode("[hma_model_for_contact]");
get_footer();

