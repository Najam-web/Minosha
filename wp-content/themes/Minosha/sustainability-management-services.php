<?php
   /**
   * Template Name: Sustainability Management Services
     Template post Type: Service
   */
   ?>  
<?php get_header(); ?> 

        <!-- banner section -->
 <?php 
                $image1 = get_field('inner_banner');?>
                    
        <section class="blogmain-section" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable">
             <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>/services">Services</a> / <?php single_post_title(); ?></p>
            </div>
            </div>
        </section>
        <!-- end banner section --><section class="sec-padd">
          <div class="container">
            <div class="row gy-4 m-revse-column">
              <div class="col-md-7">
                <h2 class="c_heading mb-5"><?php single_post_title(); ?></h2>
                <?php the_field('sustain_top_content'); ?>
             </div>
              <div class="col-md-5">
                   <?php 
                $image1 = get_field('top_images');?>
              <img class="mt-2" style="width:100%" src="<?php echo esc_url($image1['url']); ?>">
              </div>
             </div>
            </div>
                </section>
        <section class="pb-4">
          <div class="container">
                <h4 class="mb-4"><?php the_field('suatain_main_heading'); ?></h4>
                      <div class="services-sec">               
                        <?php
   // Check value exists.
   if( have_rows('sustainability_swapping_section') ):
     // Loop through rows.
       while ( have_rows('sustainability_swapping_section') ) : the_row();
          ?>
<?php
   if( get_row_layout() == 'imageleft-contentright'):  
      $miniimage = get_sub_field('image');
      $testimocontent = get_sub_field('right-content');
     ?>
     <div class="row gy-4 align-items-center">
                 <div class="col-md-6">
                 <img style="width:100%" src="<?php echo $miniimage; ?>">
                 </div>
                 <div class="col-md-6">
                   <?php echo $testimocontent; ?>
                </div>
                </div>
          <?php
   elseif( get_row_layout() == 'contentleft-imageright'):  
      $miniimage = get_sub_field('right-image');
      $testimocontent = get_sub_field('left-content');
     ?>
       <div class="row gy-4 align-items-center">
                  <div class="col-md-6">
                    <?php echo $testimocontent; ?>
                 </div>
                 <div class="col-md-6">
                  <img style="width:100%" src="<?php echo $miniimage; ?>">
                  </div>
                 </div>
    <?php
   // Do something...
   endif;
   ?> 
    <?php
   // End loop.
   endwhile;
   // Do something...
   endif;
   ?> 
                </div>
            </div> 
        </section>

<?php get_footer(); ?>