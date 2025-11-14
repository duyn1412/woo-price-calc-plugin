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

    <div class="sabai-row">
        <?php
        while (have_posts()) : the_post();

            global $post;
            $post_id = $post->ID;
            ?>
            <div class="col-sm-3">
                <div class="directory-photos">
                    <a href="" rel="prettyPhoto">
                        <img title="<?php the_title() ?>" src="<?php echo get_the_post_thumbnail_url() ?>" alt="<?php the_title() ?>"></a>
                </div>
                <div class="text-center contact-form-btn">
                    <button data-post_id="<?php echo get_post_meta($post_id, 'email_dir', true); ?>" class="hma_dr_contact_model_opener">
                        INQUIRE NOW
                    </button>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="directory-info clearfix">
                    <div class="directory-location">
                        <span class="googlemaps-address">
                            <?php
                            $categories = get_the_terms($post_id, "clinic-country");
                            $country_name = $categories[0]->name;
                            $address_dir = get_post_meta($post_id, 'address_dir', true);
                            $city_dir = get_post_meta($post_id, 'city_dir', true);
                            $state_dir = get_post_meta($post_id, 'state_dir', true);
                            $zip_dir = get_post_meta($post_id, 'zip_dir', true);
                            $adress = $address_dir . ' ' . $city_dir . ' ' . $state_dir . ' ' . $zip_dir . ' ' . $country_name;
                            ?>
                            <i class="fa fa-map-marker fa-fw"></i> <?php echo get_post_meta($post_id, 'address_dir', true) ?></span>
                    </div>
                    <div class="directory-contact">
                        <?php
                        if (get_post_meta($post_id, 'telephone_dir', true) !== '') {
                            ?>
                            <div class="directory-contact-tel" itemprop="telephone">
                                <i class="fa fa-phone fa-fw"></i>
                                <span class="">
                                    <?php echo get_post_meta($post_id, 'telephone_dir', true); ?>
                                </span>
                            </div>
                            <?php
                        }
                        if (get_post_meta($post_id, 'mobile_dir', true) !== '') {
                            ?>
                            <div class="directory-contact-tel" itemprop="telephone">
                                <i class="fa fa-mobile fa-fw"></i>
                                <span class="">
                                    <?php echo get_post_meta($post_id, 'mobile_dir', true); ?>
                                </span>
                            </div>
                            <?php
                        }
                        ?>
                        <ul class="list-inline">
                            <?php
                            if (get_post_meta($post_id, 'email_dir', true) !== '') {
                                ?>
                                <li class="list-inline-item">
                                    <a href="mailto:<?= get_post_meta($post_id, 'email_dir', true) ?>" target="blank"><i class="fa fa-envelope"></i></a>
                                </li>
                                <?php
                            }
                            if (get_post_meta($post_id, 'website_dir', true) !== '') {
                                ?>
                                <li class="list-inline-item"><a href="<?= get_post_meta($post_id, 'website_dir', true) ?>" target="blank"><i class="fa fa-globe"></i></a></li>
                                <?php
                            }
                            if (get_post_meta($post_id, 'twitter_dir', true) !== '') {
                                ?>
                                <li class="list-inline-item"><a href="<?= get_post_meta($post_id, 'twitter_dir', true) ?>" target="blank"><i class="fa fa-twitter"></i></a></li>
                                <?php
                            }
                            if (get_post_meta($post_id, 'facebook_url_dir', true) !== '') {
                                ?>
                                <li class="list-inline-item"><a href="<?= get_post_meta($post_id, 'facebook_url_dir', true) ?>" target="blank"><i class="fa fa-facebook"></i></a></li>
                                <?php
                            }
                            if (get_post_meta($post_id, 'linkedIn_url_dir', true) !== '') {
                                ?>
                                <li class="list-inline-item"><a href="<?= get_post_meta($post_id, 'linkedIn_url_dir', true) ?>" target="blank"><i class="fa fa-linkedin"></i></a></li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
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
                    <iframe style="width: 100%;" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="<?php echo esc_url($map_url); ?>" allowfullscreen></iframe>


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
                                            <?php echo get_post_meta($post_id, 'address_dir', true); ?>
                                        </span></div>
                                    <div class="telephone contact-font">
                                        <i class="fa fa-phone fa-fw"></i>
                                        <span class="">
                                            <?php echo get_post_meta($post_id, 'telephone_dir', true); ?>
                                        </span></div>
                                    <div class="telephone contact-font">
                                        <i class="fa fa-mobile fa-fw"></i>
                                        <span class="">
                                            <?php echo get_post_meta($post_id, 'mobile_dir', true); ?>
                                        </span></div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <?php
            $achivements = get_post_meta($post_id, 'achivements', true);

            if (!empty($achivements)) {
                ?>
                <div class="col-sm-2">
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
                <?php
            }
            ?>


        <?php endwhile; // End of the loop.
        ?>
    </div>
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
        <div id="inline-nav">
            <ul class="nav nav-tabs nav-justified">
                <li class="active">
                    <a data-toggle="tab" id="inline-content-map-trigger" href="#inline-content-overview" class="">Overview</a>
                </li>
                <li class="">
                    <a data-toggle="tab" id="inline-content-photos-trigger" href="#inline-content-treatments" class="">Services Offered</a>
                </li>
                <?php
                $directory_type = get_the_terms($post_id, 'directory-type');
                $services_offered = [];
                foreach ($directory_type as $term) {
                    if ($term->parent != '0') {
                        $services_offered[] = $term;
                    }
                }
                if (!empty($services_offered)) {
                    ?>
                    <li class="">
                        <a data-toggle="tab" id="inline-content-photos-trigger" href="#inline-content-facilities" class="">Treatments</a>
                    </li>
                    <?php
                }
                ?>

                <li class="">
                    <a data-toggle="tab" id="inline-content-reviews-trigger" href="#inline-content-reviews" class="">Reviews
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
                        ?>(<?php echo count($comments); ?>)
                    </a>
                </li>
                <li class="">
                    <a data-toggle="tab" id="inline-content-photos-trigger" href="#compare_cost" class="">Compare Cost</a>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="sabai-inline-content">
            <div class="tab-pane fade in active" id="inline-content-overview">

                <div class="col-md-12" style="float: left;">
                    <div class="directory-body" itemprop="description">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade " id="inline-content-treatments">
                <div class="sabai-directory-listing-photos" style="position: relative;height: 306.111px;">
                    <div class="sabai-directory-listing-photos" style="position: relative;height: 306.111px;">
                        <ul class="row">
                            <?php
                            $category = get_the_terms($post_id, 'directory-facilities');
                            foreach ($category as $cat) {
                                ?>
                                <li class="col-sm-4"><?php echo $cat->name; ?></li>
                                <?php
                            }
                            foreach (get_post_meta($post_id, 'additional_services_offered', true) as $additional_services_offered) {
                                ?>
                                <li class="col-sm-4"><?php echo $additional_services_offered; ?></li>
                                <?php
                            }
                            ?>

                        </ul>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="inline-content-facilities">
                <div class="sabai-directory-listing-photos" style="position: relative; height: 306.111px;">
                    <ul class="row">
                        <?php
                        foreach ($services_offered as $cat) {
                            ?>
                            <div class="">
                                <li class="col-sm-4"><?php echo $cat->name; ?></li>

                            </div>
                            <?php
                        }
                        $additional_services_offered = get_post_meta($post_id, 'additional_services_offered', true);

                        foreach ($additional_services_offered as $additional_service_offered) {
                            $additional_service_offered = trim($additional_service_offered);
                            if ($additional_service_offered !== '') {
                                echo '<li class="col-sm-4">' . $additional_service_offered . '</li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>


            <div class="tab-pane fade" id="inline-content-reviews">
                <div class="sabai-navigation sabai-clearfix">
                    <div class="sabai-pull-right" style="display: none;">
                        <div class="sabai-btn-group"><a href="" class="sabai-btn sabai-btn-default sabai-btn-sm sabai-btn sabai-btn-sm sabai-btn-primary sabai-directory-btn-review">
                                <i class="fa fa-pencil"></i> Write a Review</a></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <h3>All reviews</h3>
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
            <div class="tab-pane fade in" id="compare_cost">
                <div class="sabai-directory-listing-photos">
                    <?php echo do_shortcode('[hma_step_form_comparison]') ?>
                </div>
            </div>


        </div>
    </div>
</div>

<?php
echo do_shortcode("[hma_model_for_contact]");
get_footer();

