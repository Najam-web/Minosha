<?php get_header(); ?>
    
        <!-- about section -->
        <section class="blog-description sec-padd mt-5">
          <div class="container">
    <img src="<?php the_post_thumbnail_url(); ?>" alt=""  class="w-100">
                      
          <div class="mt-4">
    <h2><?php the_title(); ?></h2>
          <?php the_content(); ?>
          </div>
            </div> 
            
        </section>
        <!-- end about section -->
      <!-- article slider section -->
      <section id="slider-section" class="blog-description mb-4 mb-md-5">
        <div class="container">
          <div class="text-center">
            <h2 class="position-relative d-inline heading-border">Latest Updates</h2>
          </div>
          <div class="swiper mySwiper space-gap">
            <div class="swiper-wrapper">
              		 <?php 

                      $args = array( 'post_type' => 'blog', 'posts_per_page' => -1 ,'order' => 'ASC');
                      $loop = new WP_Query( $args );
            if($loop->have_posts()):
         
             while ( $loop->have_posts() ) : $loop->the_post(); 
         
           ?> 
                  <div class="swiper-slide">
                  
                     <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium', [ 'alt' => esc_html ( get_the_title() ) ] ); ?>
                </a>
               </div>

                            <?php 
              
               
               endwhile;
               
               endif;
               
               ?>
            <?php wp_reset_query();?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
           </div>
          </div>
      </section>
      <!-- end article slider section -->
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