<?php
   /**
   * Template Name: Mobile Solution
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
        <section class="sec-padd">
          <div class="container">
            <h2 class="c_heading text-uppercase mb-5"><?php single_post_title(); ?></h2>
       <?php the_field('mobile_top_content'); ?>
     <div class="col-md-12 mx-auto">
            <div class="row gy-4 mt-4">
                    <?php if( have_rows('mobile_solution_block') ): ?>
    <?php while( have_rows('mobile_solution_block') ): the_row(); 
        $bimage = get_sub_field('block_title');
       $bcontent = get_sub_field('block_content');
				$burl = get_sub_field('block_url');
        ?>
       
       <div class="col-md-6 col-lg-4"> 
          <div class="service_card cloud-div">  
			  <a class="service-link" href="<?php echo $burl; ?>"></a>
             <h4><?php echo $bimage; ?></h4>
              <p class="text-white"><?php echo $bcontent; ?></p>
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