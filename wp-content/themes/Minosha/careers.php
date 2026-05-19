<?php
   /**
   * Template Name: careers
   */
   ?>  
<?php get_header(); ?>
 <!-- banner section -->
  <section class="blogmain-section career-banner">
            <div class="container">
              <div class="bg-lable">
              <h2 class="blog-heading"><?php single_post_title(); ?></h2>
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> /<?php single_post_title(); ?>
            </div>
            </div>
        </section>
  
        <!-- end banner section -->

        <!-- about section -->
        <section class="blog-section sec-padd">
          <div class="container">
            <h2 class="c_heading">Apply Now</h2>
  <?php echo do_shortcode('[contact-form-7 id="5128" title="Career Form"]'); ?>
            </div>
            </div> 
        </section>
     
       
 
<?php get_footer(); ?>