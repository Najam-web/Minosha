<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

?>

<!-- banner section -->
        <section class="blogmain-section about-banner disab">
            <div class="container">
              <div class="bg-lable">
              <h2 class="blog-heading">Product Category</h2>
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / Product Category</p>
            </div>
            </div>
        </section>
<section class="strip-section dis-shop">
            <div class="container">
              <div class="bg-lable-full"> 
                <p><?php woocommerce_breadcrumb(); ?></p>
              </div>
            </div>
        </section>


<section class="equal-h sec-padd">
          <div class="container">
              <div class="row">
	<?php
//show category description
$term_object = get_queried_object();
?>
<div class="woocommerce-category-description">
    <h1 class="c_heading text-uppercase mb-5"><?php echo $term_object->name; ?></h1>
    <p class="category-desc"><?php echo $term_object->description; ?></p>
</div>
				  <?php if( is_product_category( array( 40 ) ) ): ?>
<div class="col-md-3">
	<?php if ( is_active_sidebar( 'productionproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
 <?php dynamic_sidebar( 'productionproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				  <?php if( is_product_category( array( 27 ) ) ): ?>
<div class="col-md-3">
	
	<?php if ( is_active_sidebar( 'productionproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
 <?php dynamic_sidebar( 'productionproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				   <?php if( is_product_category( array( 21 ) ) ): ?>
<div class="col-md-3">
	
	
	<?php if ( is_active_sidebar( 'filter3' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'filter3' ); ?>
    </div>
<?php endif; ?>
	
	
				  </div>
				  <?php endif; ?>
				  <?php if( is_product_category( array( 24 ) ) ): ?>
<div class="col-md-3">
	
	
		<?php if ( is_active_sidebar( 'laserproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'laserproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				     <?php if( is_product_category( array( 23 ) ) ): ?>
<div class="col-md-3">
	
	
	<?php if ( is_active_sidebar( 'filter3' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'filter3' ); ?>
    </div>
<?php endif; ?>
	
	
				  </div>
				  <?php endif; ?>
				  <?php if( is_product_category( array( 22 ) ) ): ?>
<div class="col-md-3">
	
	
	<?php if ( is_active_sidebar( 'filter3' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'filter3' ); ?>
    </div>
<?php endif; ?>
	
	
				  </div>
				  <?php endif; ?>
				  <?php if( is_product_category( array( 26 ) ) ): ?>
<div class="col-md-3">
	<?php if ( is_active_sidebar( 'digitalproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'digitalproductfilter' ); ?>
    </div>
<?php endif; ?>
	

	
				  </div>
				  <?php endif; ?>
				    <?php if( is_product_category( array( 42 ) ) ): ?>
<div class="col-md-3">
	
	<?php if ( is_active_sidebar( 'wideproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'wideproductfilter' ); ?>
    </div>
<?php endif; ?>

	
				  </div>
				  <?php endif; ?>
				   <?php if( is_product_category( array( 179 ) ) ): ?>
<div class="col-md-3">
	
		<?php if ( is_active_sidebar( 'wideproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'wideproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				  <?php if( is_product_category( array( 180 ) ) ): ?>
<div class="col-md-3">
	
	<?php if ( is_active_sidebar( 'wideproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'wideproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				     <?php if( is_product_category( array( 140 ) ) ): ?>
<div class="col-md-3">
	
	<?php if ( is_active_sidebar( 'laserproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'laserproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				     <?php if( is_product_category( array( 139 ) ) ): ?>
<div class="col-md-3">
	
		<?php if ( is_active_sidebar( 'laserproductfilter' ) ) : ?>
    <div id="secondary" class="widget-area" role="complementary">
    <?php dynamic_sidebar( 'laserproductfilter' ); ?>
    </div>
<?php endif; ?>
	
				  </div>
				  <?php endif; ?>
				  <?php if( is_product_category( array( 40,21,23,22,24,26,42,27,139,140,179,180) ) ): ?>
				  <div class="col-md-9">
					  <?php else: ?>
					  <div class="col-md-12">
					  <?php endif; ?>
					  <div class="row">
						
				  
<?php
if ( woocommerce_product_loop() ) {

	/**
	 * Hook: woocommerce_before_shop_loop.
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 * @hooked woocommerce_result_count - 20
	 * @hooked woocommerce_catalog_ordering - 30
	 */
	do_action( 'woocommerce_before_shop_loop' );

	woocommerce_product_loop_start();

	if ( wc_get_loop_prop( 'total' ) ) {
		while ( have_posts() ) {
			the_post();

			/**
			 * Hook: woocommerce_shop_loop.
			 */
			do_action( 'woocommerce_shop_loop' );

			wc_get_template_part( 'content', 'product' );
		}
	}

	woocommerce_product_loop_end();

	/**
	 * Hook: woocommerce_after_shop_loop.
	 *
	 * @hooked woocommerce_pagination - 10
	 */
	do_action( 'woocommerce_after_shop_loop' );
} else {
	/**
	 * Hook: woocommerce_no_products_found.
	 *
	 * @hooked wc_no_products_found - 10
	 */
	do_action( 'woocommerce_no_products_found' );
}

/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );
?>
<?php if( is_product_category( array( 26 ) ) ): ?>
<div class="text-center col-md-8  mt-5"><a href="https://www.minosha.in/wp-content/uploads/2025/07/Minosha-Brochure-MIL-Series-DD-2500-3500-1.pdf" target="_blank" class="btn-style2 minosha-btn">Download Brochure</a></div>
 <?php endif; ?>
				  </div>
			  </div>
			 
			  </div>
			
	</div>
</section>

				  <?php

get_footer( 'shop' );
				  ?>