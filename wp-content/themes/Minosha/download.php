<?php
   /**
   * Template Name: Download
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
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?></p>
            </div>
            </div>
        </section>
        <section class="sec-padd mb-5">
          <div class="container">
            <h4 class="mb-md-4 mb-4">
              Download Drivers
            </h4>
             <div class="row gy-4">               
                        <?php if( have_rows('download_drivers') ): ?>
    <?php while( have_rows('download_drivers') ): the_row(); 
        $image = get_sub_field('driver_image');
       $title = get_sub_field('driver_title');
        $url = get_sub_field('driver_link');
        ?>
         <div class="col-md-4">
                        <article class="download-card">
                           <a target="_blank" href="<?php echo $url; ?>" class="download-img-list">  <img src="<?php echo $image; ?>"> </a>
                           <a target="_blank" href="<?php echo $url; ?>" class="download-btn"><?php echo $title; ?><span><i class="fa-sharp fa-solid fa-chevron-down"></i></span>
                           </a>
                        </article>
                       </div>
    <?php endwhile; ?>
<?php endif; ?>
                </div>
                <h4 class="mb-md-4 mb-4 pt-5">
                  Download Manuals
                </h4>
                 <div class="row gy-4">               
                           <?php if( have_rows('download_manuals') ): ?>
    <?php while( have_rows('download_manuals') ): the_row(); 
        $image = get_sub_field('manuals_image');
       $title = get_sub_field('manuals_title');
        $url = get_sub_field('manuals_link');
        ?>
         <div class="col-md-4">
                        <article class="download-card">
                          <a target="_blank" href="<?php echo $url; ?>" class="download-img-list">  <img src="<?php echo $image; ?>"> </a>
                           <a target="_blank" href="<?php echo $url; ?>" class="download-btn"><?php echo $title; ?><span><i class="fa-sharp fa-solid fa-chevron-down"></i></span>
                           </a>
                        </article>
                       </div>
    <?php endwhile; ?>
<?php endif; ?>
                    </div>

                    <!--<h4 class="mb-md-4 mb-4 pt-5">
                      Download Brochures
                    </h4>-->
                     <div class="row gy-4">               
                             <?php if( have_rows('download_brochure') ): ?>
    <?php while( have_rows('download_brochure') ): the_row(); 
        $image = get_sub_field('brochure_image');
       $title = get_sub_field('brochure_title');
        $url = get_sub_field('brochure_link');
        ?>
         <div class="col-md-4">
                        <article class="download-card">
                         <a target="_blank" href="<?php echo $url; ?>" class="download-img-list">   <img src="<?php echo $image; ?>"> </a>
                           <a target="_blank" href="<?php echo $url; ?>" class="download-btn"><?php echo $title; ?><span><i class="fa-sharp fa-solid fa-chevron-down"></i></span>
                           </a>
                        </article>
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
        