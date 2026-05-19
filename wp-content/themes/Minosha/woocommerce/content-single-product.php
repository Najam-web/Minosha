<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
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

get_header();

?>

<section class="strip-section dis-shop">
            <div class="container">
              <div class="bg-lable-full"> 
                <p><?php woocommerce_breadcrumb(); ?></p>
              </div>
            </div>
        </section>
<section class="sec-padd">
          <div class="container">
          <div class="row gy-4">
					 <div class="col-md-4 position-relative">
              <h2 class="c_heading text-uppercase mb-5"><?php the_title(); ?></h2>
             <?php 
global $product;
if ( empty( $product ) ) {
    return;
}

// Get the main product image
$main_image_id = $product->get_image_id();
$main_image_url = wp_get_attachment_url( $main_image_id );

// Get gallery images
$attachment_ids = $product->get_gallery_image_ids();
?>

<!-- Main Product Image -->
<img id="mainProductImage" src="<?php echo esc_url( $main_image_url ); ?>" alt="Main Product Image" class="main-img" />

<?php if( $product->get_id() == 9213 ): ?>
<!-- Scrollable Product Gallery -->
<div class="woocommerce-product-gallery">
    <div class="scroll-container">
        <?php
        if ( $attachment_ids ) {
            foreach ( $attachment_ids as $attachment_id ) {
                $gallery_image_url = wp_get_attachment_url( $attachment_id );
                echo '<img src="' . esc_url( $gallery_image_url ) . '" class="gallery-img" onclick="changeMainImage(this)" />';
            }
        }
        ?>
    </div>
</div>
<?php endif; ?>


<!-- JavaScript to Change Main Image -->
<script>
function changeMainImage(imgElement) {
    document.getElementById("mainProductImage").src = imgElement.src;
}
</script>

<!-- CSS -->
<style>
.main-img {
    width: 100%;
    max-width: 500px;
    border-radius: 5px;
    margin-bottom: 10px;
}

.woocommerce-product-gallery {
    overflow-x: auto;
    white-space: nowrap;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    display: flex;
    gap: 10px;
}

.gallery-img {
    width: 100px; /* Adjust thumbnail size */
    height: auto;
    border-radius: 5px;
    cursor: pointer;
    transition: transform 0.2s;
}

.gallery-img:hover {
    transform: scale(1.1);
}
</style>

            </div>
    

	<div class="col-md-8">
	    
	    <style>
	    .woocommerce-product-details__short-description {
    display: none;
}
</style>
	    <?php the_field('short_description'); ?>
	    	<?php
		/**
		 * Hook: woocommerce_single_product_summary.
		 *
		 
		 * @hooked woocommerce_template_single_rating - 10
		 * @hooked woocommerce_template_single_price - 10
		 * @hooked woocommerce_template_single_excerpt - 20
		 * @hooked woocommerce_template_single_add_to_cart - 30
		 * @hooked woocommerce_template_single_meta - 40
		 * @hooked woocommerce_template_single_sharing - 50
		 * @hooked WC_Structured_Data::generate_product_data() - 60
		 */
		do_action( 'woocommerce_single_product_summary' );
		?>
		<style>
		   .woosc-btn-9213 {
    display: none!important;
}
		</style>
	    <?php
global $product;

// Check if the product ID is 9213
if ($product->get_id() == 9213) {
    echo '<a href="https://www.minosha.in/wp-content/uploads/2025/04/Minosha-Brochure-IWB-RICOH-A6510-A7510-A8610-All-Web.pdf" 
        target="_blank" 
        class="btn-style2 minosha-btn" 
        style="color: red !important; border: 1px solid red !important; padding: 10px 20px; text-decoration: none; display: inline-block; margin-top: 10px;">
        Download Brochure
    </a>';
}
?>

		<a class="btn-style2 minosha-btn"  data-bs-toggle="modal" data-bs-target="#Product-Enquiry" >Send An Enquiry</a>
		<!-- Download Brochure Link -->
<?php if( get_field('download_broch') ): ?>
    <a href="<?php the_field('download_broch'); ?>" class="btn-style2 minosha-btn red_btn" target="_blank" aria-label="Download Brochure">
        Download Brochure 
    </a>
<?php endif; ?>
		
<!-- 	modal 	 -->
		<div class="modal fade" id="Product-Enquiry" tabindex="-1" aria-labelledby="Product-Enquiry-form" aria-hidden="true">
  <div class="modal-dialog enquiry-minosha">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title heading-1" id="Product-Enquiry-form">Product Enquiry
</h5>
       
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		  <?php echo do_shortcode('[contact-form-7 id="6981" title="Product Enquiry"]'); ?>
      </div>
      
    </div>
  </div>
</div>
		
<!-- 	end modal	 -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    setTimeout(function () {

        var modalEl = document.getElementById('Product-Enquiry');
        if (!modalEl) return;

        var enquiryModal = new bootstrap.Modal(modalEl);
        enquiryModal.show();

    }, 2000); 

});
</script>


	</div>
  </div>
	</div>
</section>
<section class="mb-5 product-details">
               <div class="container">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="Features-tab" data-toggle="tab" href="#Features" role="tab" aria-controls="Features" aria-selected="true">Main Features</a>
                  </li>
                  
                  
                </ul>
                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="Features" role="tabpanel" aria-labelledby="Features-tab">
               <?php the_content(); ?>
                  </div>
                   
                   
                </div>

               </div>
        </section>
<?php

get_footer( 'shop' );
				  ?>