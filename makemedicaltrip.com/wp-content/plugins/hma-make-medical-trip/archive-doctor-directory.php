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
                            echo '<option ' . $selected . ' value="' . $term->term_id . '">' . $term->name .'</option>';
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
                            echo '<option ' . $selected . ' value="' . $term->term_id . '">' . $term->name . ' (' . $term->count . ')' . '</option>';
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
    if (!empty($tax_query)) {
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
        if ($posts->post_count > 0) {
            echo '<hr> <h3>Otehr</h3><hr>';
            foreach ($posts->posts as $my_posts) {
                if (!in_array($my_posts->ID, $filtered_ids)) {
                    $featured_ids[] = $my_posts->ID;
                    
                    $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'yes']);
                }
            }
            $posts = new WP_Query($args);
            foreach ($posts->posts as $my_posts) {
                if (!in_array($my_posts->ID, $featured_ids)) {
                    $this->hma_doctor_directory_loo_item(['post_id' => $my_posts->ID, 'is_featured' => 'no']);
                }
            }
        }
        wp_reset_query();
    }
    ?>
</div>
<?php
echo do_shortcode("[hma_model_for_contact]");
