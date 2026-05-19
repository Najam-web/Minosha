<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
 $slide_id = get_the_title();
?>

 <?php if( is_product_category( array( 40,21,23,24,22,26,42,27,139,140,179,180 ) ) ): ?>
			  <div class="col-lg-4 col-sm-6 mb-4 cpp <?php echo "product-" . $slide_id;?>">
 
					  <?php else: ?>
					  
 <div class="col-lg-3 col-sm-6 mb-4 cpp <?php echo "product-" . $slide_id;?>">
					  <?php endif; ?>

                   <article class="blog_article  position-relative">
                    <div class="blog-div p-4 text-center">
                      	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item.
	 *
	 * @hooked woocommerce_template_loop_product_link_open - 10
	 */
	do_action( 'woocommerce_before_shop_loop_item' );

	/**
	 * Hook: woocommerce_before_shop_loop_item_title.
	 *
	 * @hooked woocommerce_show_product_loop_sale_flash - 10
	 * @hooked woocommerce_template_loop_product_thumbnail - 10
	 */
	do_action( 'woocommerce_before_shop_loop_item_title' );

	/**
	 * Hook: woocommerce_shop_loop_item_title.
	 *
	 * @hooked woocommerce_template_loop_product_title - 10
	 */
	do_action( 'woocommerce_shop_loop_item_title' );

	/**
	 * Hook: woocommerce_after_shop_loop_item_title.
	 *
	 * @hooked woocommerce_template_loop_rating - 5
	 * @hooked woocommerce_template_loop_price - 10
	 */
	do_action( 'woocommerce_after_shop_loop_item_title' );
	?>

						<?php if( have_rows('point') ): ?>
    <ul class="point">
    <?php while( have_rows('point') ): the_row(); 
        ?>
        <li><?php the_sub_field('point_li'); ?></li>
    <?php endwhile; ?>
    </ul>
<?php endif; ?>
						<div class="read-comp">
						
<?php
	/**
	 * Hook: woocommerce_after_shop_loop_item.
	 *
	 * @hooked woocommerce_template_loop_product_link_close - 5
	 * @hooked woocommerce_template_loop_add_to_cart - 10
	 */
	do_action( 'woocommerce_after_shop_loop_item' );
	?>
								
						</div>
                    </div>
                   
                   </article>
                </div>