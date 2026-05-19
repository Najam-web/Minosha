<?php
   /**
   * Template Name: Information Technology Services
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
        <section class="pb-4 sec-padd">
          <div class="container">
            <h2 class="c_heading  mb-5"><?php single_post_title(); ?></h2>
             <?php the_field('info_top_content'); ?>
                      <div class="services-sec">               
                       <?php if( have_rows('information_technology') ): ?>
    <?php while( have_rows('information_technology') ): the_row(); 
        $bimage = get_sub_field('block_image');
       $bcontent = get_sub_field('block_content');
        ?>
        <div class="row gy-4 hide-btn-only">
                  <div class="col-md-6">
                  <img src="<?php echo $bimage; ?>">
                  </div>
                  <div class="col-md-6">
                    <?php echo $bcontent; ?>
                   
                 </div>
                 </div>
      
            
    <?php endwhile; ?>
<?php endif; ?>
                </div>
            </div> 
        </section>
        <script type='text/javascript'>  
 //<![CDATA[  
 $(document).ready(function() {  
  $('img').each(function(){  
   var $img = $(this);  
   var filename = $img.attr('src')  
   $img.attr('title', filename.substring((filename.lastIndexOf('/'))+1, filename.lastIndexOf('.')));  
   $img.attr('alt', filename.substring((filename.lastIndexOf('/'))+1, filename.lastIndexOf('.')));  
  });  
 });  
 //]]>  
 </script>
<?php get_footer(); ?>