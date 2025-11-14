<?php
/*
  Plugin Name: HMA POPUPS
  Plugin URI:
  Description:
  Author: HafizM.Ashfaq
  Author URI: https://www.upwork.com/o/profiles/users/_~01d1a9715366592371/
  Version: 0.0.1
 */

class HMA_POPUPS {

    function __construct() {
        session_start();
        add_action('wp_head', [$this, 'hma_wp_head']);
        add_action('wp_enqueue_scripts', [$this, 'hma_wp_enqueue_scripts']);
    }

    function hma_wp_enqueue_scripts() {
        $this->hma_add_popup();

        wp_enqueue_script('jquery.cookie.min.js', plugin_dir_url(__FILE__) . 'js/jquery.cookie.min.js', array('jquery'), TRUE);
        wp_enqueue_script('hma_popus_js', plugin_dir_url(__FILE__) . 'js/js.js', array('jquery'), TRUE);
        wp_enqueue_style('hma_popus_css', plugin_dir_url(__FILE__) . 'css/css.css');
    }

    function hma_wp_head() {

    }

    function hma_add_popup() {
        ?>
        <div class="hma_popup" style="display: none">
            <div class="hma_popup_inner">
                <div class="hma_popup_body">
                    <span class="hma_close_popup">X</span>
                    <div class="hma_popup_content">
                        <div class="hma_popup_headeing">Yours FREE</div>
                        <div class="hma_popup_subheading">20 Questions To Ask Your Overseas Doctor or Dentist</div>
                        <div class="hma_popup_left">
                            <img src="https://makemedicaltrip.com/wp-content/uploads/2020/03/Free-MMT-Popup-eBook-.png">
                        </div>
                        <div class="hma_popup_right">
                            <span class="hma_popup_pointer_arrow"></span>
                            <?php echo do_shortcode('[contact-form-7 id="7062" title="Ebook Contact"]') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

}

new HMA_POPUPS();
