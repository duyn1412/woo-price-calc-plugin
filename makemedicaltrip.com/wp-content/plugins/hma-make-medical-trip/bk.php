<?php
            $postID=$_SESSION['ccid'];
            $terms_p=get_the_terms($postID,'procedure-type');
            // print_r($terms_p);

             foreach ($terms_p as $termsp) {
            $child_terms_Id=$termsp->term_id;
            $countris_terms = get_terms(array(
            'taxonomy' => 'procedure-type',
            'hide_empty' => false,
            'parent' => $child_terms_Id,
        ));
            echo "<pre>";
            print_r($countris_terms);
            echo "</pre>";
        foreach ($countris_terms as $term_child) {
            $term_id = $term_child->term_id;
            $term_name = $term_child->name;
          // print_r($term_name);
        }
    }
                                    ?>