<?php
   /**
   * Template Name: Equipment Recycling Program
   */
   ?>  
<?php get_header(); ?>

 <!-- banner section -->
  <?php 
                $image1 = get_field('inner_banner');?>
        <section class="blogmain-section environment-banner" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable big-label">
               <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>enviroment/">Enviroment</a> / <?php single_post_title(); ?></p>
              </p>
            </div>
            </div>
        </section>
        <!-- end banner section -->
        <!-- about section -->
        <section class="blog-section sec-padd">
          <div class="container">
			  <h2 class="c_heading">Register your Used Ricoh Equipment for recycling</h2>
          <?php echo do_shortcode('[contact-form-7 id="5304" title="Cartridge Recycling Form"]'); ?>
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