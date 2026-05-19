<?php
   /**
   * Template Name: Cartridge-Recycling
    
   */
   ?>  
<?php get_header(); ?>

 <!-- banner section -->
  <?php 
                $image1 = get_field('inner_banner');?>
        <section class="blogmain-section environment-banner" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable big-label">
              <h2 class="blog-heading"><?php single_post_title(); ?></h2>
				   <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>enviroment/">Enviroment</a> / <?php single_post_title(); ?></p>
              </p>
            </div>
            </div>
        </section>
        <!-- end banner section -->
        <!-- about section -->
        <section class="blog-section sec-padd">
          <div class="container">
          <?php echo do_shortcode('[contact-form-7 id="5304" title="Cartridge Recycling Form"]'); ?>
            </div>
            </div> 
        </section>
     
<?php get_footer(); ?>