<?php
   /**
   * Template Name: Communication Services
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
        <!-- end banner section -->
        <section class="sec-padd">
          <div class="container">
            <h2 class="c_heading text-uppercase mb-5"><?php single_post_title(); ?></h2>
			  <?php the_field('comm_service_top_content'); ?>
            
              <div class="row gy-4 justify-content-center mt-4">
                <div class="flex-box comm-flex flex3-box">
					<?php if( have_rows('communication_service_boxes') ): ?>
    
    <?php while( have_rows('communication_service_boxes') ): the_row(); 
        $image = get_sub_field('box_image');
					   $form = get_sub_field('box_title');
        ?>
       <div class="flex-item">
                     <img src="<?php echo $image; ?>">
                     <h4><?php echo $form; ?></h4>
                  </div> 
    <?php endwhile; ?>
   
<?php endif; ?>
                
                </div> 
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