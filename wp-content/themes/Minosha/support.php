<?php
   /**
   * Template Name: Support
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
        <section class="blog-section sec-padd" id="support-page">
          <div class="container">
              <div class="row">
              
                
                <?php if( have_rows('support_boxes') ): ?>
    <?php while( have_rows('support_boxes') ): the_row(); 
        $image = get_sub_field('support_box_image');
        $title = get_sub_field('support_title');
        $content = get_sub_field('support_content');
        $url = get_sub_field('support_button_url');
       
        ?>
            
                <div class="col-lg-6 col-sm-6 mb-4 mb-md-5">
                   <article class="blog_article">
                    <div class="blog-div p-4">
                      <div class="d-flex justify-content-between gap-3">
                      <h4><?php echo $title; ?></h4>
                    <h4><img src="<?php echo $image; ?>"></h4>
                      </div>
                        <p class="mt-4 mb-4 support_p"><?php echo $content; ?></p>
                        <div class="link-a"> 
                          <a href="<?php echo $url; ?>">READ MORE</a>
                        </div>
                    </div>
                   
                   </article>
                </div>
            
    <?php endwhile; ?>
<?php endif; ?>



          
              </div>
            
            </div> 
            
        </section>
<?php get_footer(); ?>