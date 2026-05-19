<?php
   /**
   * Template Name: Product
   */
   ?>  
<?php get_header(); ?>
<!-- banner section -->
        <section class="blogmain-section about-banner">
            <div class="container">
              <div class="bg-lable">
              <h2 class="blog-heading"><?php single_post_title(); ?></h2>
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?></p>
            </div>
            </div>
        </section>
        <!-- end banner section -->
<section class="equal-h sec-padd">
          <div class="container">
              <div class="row" id="product-listingo">
                     <?php  $args = array( 'post_type' => 'product', 'posts_per_page' => 8 ,'order' => 'ASC','offset' => 0,);
                          $loop = new WP_Query( $args );
                          if($loop->have_posts()):
                          while ( $loop->have_posts() ) : $loop->the_post(); 
                            global $post;
$post_id = $post->ID;
                            ?> 
                         

                <div class="col-lg-3 col-sm-4 mb-4 cat-content3">
                   <article class="blog_article  position-relative">
                    <div class="blog-div p-4 text-center">
                      <a class="service-link" href="<?php the_permalink(); ?>"></a>
                     <img src="<?php the_post_thumbnail_url(); ?>">
                      <h4 class="mt-4"><?php the_title(); ?></h4>
                    </div>
                   </article>
                </div>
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