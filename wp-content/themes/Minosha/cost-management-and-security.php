<?php
   /**
   * Template Name: Cost Management and Security
     Template post Type: Solution
   */
   ?>  
<?php get_header(); ?>

        <!-- banner section -->
 <?php 
                $image1 = get_field('inner_banner');?>
                    
        <section class="blogmain-section" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable">
                                        <p><a href="<?php echo esc_url(site_url('/'))?>">Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <?php single_post_title(); ?></p>

            </div>
            </div>
        </section>
        <!-- end banner section -->
     <section class="sec-padd">
          <div class="container">
            <h2 class="c_heading text-uppercase mb-5"><?php single_post_title(); ?></h2>
            <?php the_field('top_device_management_content'); ?>
              <div class="row gy-4 mt-4">
                <div class="flex-box flex3-box">
               			   <?php if( have_rows('flex_box') ): ?>
    <?php while( have_rows('flex_box') ): the_row(); 
       $deviceimg = get_sub_field('flex_box_image');
        $devicetitle = get_sub_field('flex_box_title');
        ?>
					       
           <div class="flex-item">
            <img src="<?php echo $deviceimg; ?>">
            <h4><?php echo $devicetitle; ?></h4>
         </div>
        
    <?php endwhile; ?>
<?php endif; ?> 
                </div>
              </div>
            <div class="col-md-12 mx-auto">
            <div class="row gy-4 mt-4">
            
              <?php if( have_rows('boxes_cop') ): ?>
    <?php while( have_rows('boxes_cop') ): the_row(); 
       $devicetitle = get_sub_field('device_Boxes_title');
        $devicecont = get_sub_field('device_box_content');
				$deviceurl = get_sub_field('device_Boxes_url');
        ?>
        <div class="col-md-6 col-lg-4"> 
                  <div class="service_card cloud-div"> 
                    <a class="service-link" href="<?php echo $deviceurl; ?>"></a>
                     <h4 class="f-bold"> <?php echo $devicetitle; ?></h4>
                      <p class="text-white"><?php echo $devicecont; ?></p>
                  </div> 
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