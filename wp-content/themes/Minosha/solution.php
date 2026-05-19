<?php
   /**
   * Template Name: Solutions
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
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?></p>
            </div>
            </div>
        </section>
        <!-- end banner section -->

        <section class="sec-padd">
          <div class="container">
			  <?php the_field('service_top_content'); ?>
			  <div class="col-md-10 mx-auto">
            <div class="solution-sec mt-5">
				 <?php  $args = array( 'post_type' => 'solution', 'posts_per_page' => 6 ,'order' => 'ASC','offset' => 0,);
                          $loop = new WP_Query( $args );
                          if($loop->have_posts()):
                          while ( $loop->have_posts() ) : $loop->the_post(); 
                            global $post;
$post_id = $post->ID;
                            ?> 
                         

              <div class="solution-card">
                <a class="service-link" href="<?php the_permalink(); ?>"></a>
                <div class="solution-div">
					<?php $image = get_field('solution_icon');?>
					  <img src="<?php echo esc_url($image['url']); ?>" alt="">
                <h5><?php the_title(); ?></h5>
                </div>
             </div>
                         <?php endwhile; endif; ?>
                        <?php wp_reset_query();?>
            </div>
			  </div>
            </div>
                </section>
  
<?php get_footer(); ?>