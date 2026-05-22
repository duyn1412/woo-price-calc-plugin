<?php
// Add custom Theme Functions here

/**
 * Override matchMedia to disable reduce motion check in Flatsome JS.
 * Hooking into wp_head ensures this runs before flatsome.js is executed.
 */
function flatsome_child_remove_reduce_motion()
{
    ?>
    <script type="text/javascript">
        (function () {
            var originalMatchMedia = window.matchMedia;
            window.matchMedia = function (query) {
                if (query === '(prefers-reduced-motion: reduce)') {
                    return {
                        matches: false,
                        media: query,
                        onchange: null,
                        addListener: function () { },
                        removeListener: function () { },
                        addEventListener: function () { },
                        removeEventListener: function () { },
                        dispatchEvent: function () { return false; }
                    };
                }
                return originalMatchMedia ? originalMatchMedia.call(window, query) : { matches: false };
            };
        })();
    </script>
    <?php
}
add_action('wp_head', 'flatsome_child_remove_reduce_motion', 1);