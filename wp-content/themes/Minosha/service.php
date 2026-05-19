<?php
   /**
   * Template Name: Service
   */
   ?>  
<?php get_header(); ?>
   <!-- banner section -->
 <?php 
                $image1 = get_field('inner_banner');?>
                    
        <section class="blogmain-section" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable">
              <h2 class="blog-heading"><?php single_post_title(); ?></h2>
              <p><a href="<?php echo esc_url(site_url('/'))?>">Home</a> / <?php single_post_title(); ?></p>
            </div>
            </div>
        </section>
        <!-- end banner section -->

        <!-- end banner section -->
        <section class="sec-padd">
          <div class="container">
            <div class="row gy-4">
            <?php  $args = array( 'post_type' => 'service', 'posts_per_page' => -1 ,'order' => 'ASC','offset' => 0,);
                          $loop = new WP_Query( $args );
                          if($loop->have_posts()):
                          while ( $loop->have_posts() ) : $loop->the_post(); 
                            global $post;
$post_id = $post->ID;
                            ?> 
                            <div class="col-md-6 col-lg-3">
               
                  <div class="service_card center-card">
                    <a class="service-link" href="#service-<?php echo $post_id ?>">  </a>
					   <?php $image = get_field('icon');?>
					  <img src="<?php echo esc_url($image['url']); ?>" alt="">
                     <h5><?php the_title(); ?></h5>
                  </div>
              </div>
                         <?php endwhile; endif; ?>
                        <?php wp_reset_query();?>
            </div>
            </div>
                </section>
        <section class="pb-4">
          <div class="container">
                <h2 class="text-center mb-4">All Services</h2>
                      <div class="services-sec">    	 
      <?php 
           $args = array( 'post_type' => 'service', 'posts_per_page' => -1 ,'order' => 'ASC');
           $loop = new WP_Query( $args );
            if($loop->have_posts()):
               $count = 0;
            while ( $loop->have_posts() ) : $loop->the_post(); 
			global $post;
            $post_id = $post->ID;
           ?> 
               <?php $count++; ?>
               <?php if ($count % 2 == 0) : ?>
				<div  class="row gy-4 align-items-center">
                   <div  class="col-md-6">
                    <h2 class="c_heading"><?php the_title(); ?></h2>
                    <p class="mt-4 mb-4"><?php echo substr(strip_tags($post->post_content), 0, 150);?>...</p>
                    <div class="mb-2"> 
                     <a class="btn-style2" href="<?php the_permalink(); ?>">Learn More <i class="fa-solid fa-angle-right"></i></a>
                   </div>
                 </div>
                 <div class="col-md-6 position-relative">
                  <img src="<?php the_post_thumbnail_url(); ?>">
                  <div id="service-<?php echo $post_id ?>" class="img-middle-scroll"></div>
                  </div>
				</div>
   <?php else : ?>
							   <div  class="row gy-4 align-items-center">
    <div class="col-md-6 position-relative">
        <img src="<?php the_post_thumbnail_url(); ?>">
        <div id="service-<?php echo $post_id ?>" class="img-middle-scroll"></div>
                 </div>
                 <div class="col-md-6">
                   <h2 class="c_heading"><?php the_title(); ?></h2>
                   <p class="mt-4 mb-4"><?php echo substr(strip_tags($post->post_content), 0, 150);?>...</p>
                   <div class="mb-2"> 
                    <a class="btn-style2" href="<?php the_permalink(); ?>">Learn More <i class="fa-solid fa-angle-right"></i></a>
                  </div>
                </div>
						  </div>
  <?php endif; ?>
<?php endwhile; endif; ?>
<?php wp_reset_query();?>
						 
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