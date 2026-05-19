<?php
   /**
   * Template Name: About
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
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?>
              </p>
            </div>
            </div>
        </section>
        <!-- end banner section -->
        <section class="blog-section sec-padd">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-md-12">
<!--            <h2 class="gray-heading"><?php //the_field('about_main_heading'); ?></h2> -->
            <h4 class="c_heading text-uppercase mb-5"><?php the_field('about_sub_heading'); ?></h4>
               <?php the_field('about_us_content'); ?>
              </div>
            </div>
            </div>
                </section>
        
        <section class="about_sec sec-padd">
          <div class="container">
              <div class="row gy-4">
				  <?php if( have_rows('about_boxes') ): ?>
    <?php while( have_rows('about_boxes') ): the_row(); 
        $image = get_sub_field('box_image');
				   $title = get_sub_field('box_heading');
				   $content = get_sub_field('box_content');
				  $url = get_sub_field('box_url'); ?>
               <div class="col-md-4 col-sm-6">
                   <article class="about_article ">
                      <div class="about-div p-4">
                      <h4 class="mb-4"><?php echo $title; ?></h4>
                        <p class="mt-2 mb-4"><?php echo $content; ?></p>
                        <div class="mb-2"> 
							<?php if( get_sub_field('box_url') ) { ?>
                          <a class="btn-style2" href="<?php echo $url; ?>">Read More <i class="fa-solid fa-angle-right"></i></a>
							<?php } ?>
                        </div>
                    </div>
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