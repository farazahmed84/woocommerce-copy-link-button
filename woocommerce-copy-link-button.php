<?php
/**
 * Plugin Name: WooCommerce Copy Link Button
 * Description: Adds a "Copy URL" button below each product on shop pages that copies the product URL to the clipboard.
 * Version:     1.1
 * Author:      Faraz Ahmed
 * Author URI:  https://farazthewebguy.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Add the "Copy URL" button below each product.
 */
function wc_clb_add_copy_link_button() {
    global $product;
    echo '<button class="copy-link-button gem-button gem-button-size-tiny gem-button-style-flat gem-button-text-weight-normal gem-button-no-uppercase" data-product-url="' . esc_url( $product->get_permalink() ) . '" style="margin-top: 5px;">Copy URL</button>';
}
add_action('woocommerce_after_shop_loop_item', 'wc_clb_add_copy_link_button', 10);

/**
 * JavaScript to handle the copy to clipboard functionality.
 */
add_action('wp_footer', 'wc_clb_footer_scripts');
function wc_clb_footer_scripts() {
    ?>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        $('.copy-link-button').click(function() {
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val($(this).data('product-url')).select();
            document.execCommand("copy");
            $temp.remove();
            alert("Link copied");
        });
    });
    </script>
    <?php
}
