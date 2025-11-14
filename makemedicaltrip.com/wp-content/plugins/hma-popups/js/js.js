jQuery(document).ready(function () {
    /**********************/
    jQuery(window).load(function () {
        var showhmaebookpopup = getCookie('showhmaebookpopup');
        if (jQuery(window).width() <= 767 && showhmaebookpopup !== 'no') {
            setTimeout(function () {
                jQuery('.hma_popup').slideDown();
            }, 5000);
        } else {
            var max_scrolled = 0;
            jQuery(document).scroll(function (e) {
                max_scrolled = jQuery(window).scrollTop();
            });
            jQuery(document).mouseout(function (event) {
                var pageY = event.pageY;
                if (pageY < max_scrolled && showhmaebookpopup !== 'no') {/*mouse move upword*/
                    jQuery('.hma_popup').slideDown();
                }
            });
        }
    });

    /***********************/
    jQuery(document).on('click', '.hma_close_popup', function () {
        document.cookie = "showhmaebookpopup=no";
        jQuery('.hma_popup').slideUp().remove();
    });
    /*************************/
    jQuery(document).on('submit', '.hma_popup_right .wpcf7-form', function (e) {
        //var name = jQuery('input[name="your-name"]').val();
        var email = jQuery('.hma_popup_right .wpcf7-form input[name="your-email"]').val();
        var country = jQuery('.hma_popup_right .wpcf7-form select[name="your-country"]').val();
        /* if (name == '' || typeof name == 'undefined') {
         e.preventDefault();
         } else */if (email == '' || typeof email == 'undefined') {
            e.preventDefault();
        } else if (country == '' || typeof country == 'undefined') {
            e.preventDefault();
        } else {
            document.cookie = "showhmaebookpopup=no";
            setTimeout(function(){
              jQuery('.hma_popup').slideUp().remove();
            },10000)
        }
    })
});
function getCookie(name) {
    var value = "; " + document.cookie;
    var parts = value.split("; " + name + "=");
    if (parts.length == 2)
        return parts.pop().split(";").shift();
}