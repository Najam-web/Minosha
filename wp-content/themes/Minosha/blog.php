<?php
   /**
   * Template Name: Blog
   */
   ?>  
<?php get_header(); ?>
<style>
   
    .cat-content4 {
    display: none;
    }
    .noContent {
    display: none!important;
}
</style>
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

        <!-- about section -->
        <section class="blog-section sec-padd">
          <div class="container">
              <div class="row">
                  
                <?php 
   
                      $args = array( 'post_type' => 'blog', 'posts_per_page' => -1 ,'order' => 'DESC');
                      $loop = new WP_Query( $args );
            if($loop->have_posts()):
         
             while ( $loop->have_posts() ) : $loop->the_post(); 
         
           ?> 

              <div class="col-lg-4 col-sm-6 mb-4 mb-md-5 cat-content4">
                  <a href="<?php the_permalink(); ?>"> <article class="blog_article">
                    <div class="blog-div p-4">
                      <img src="<?php the_post_thumbnail_url(); ?>" alt="" width="100%">
						<h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
						
						<?php echo substr(strip_tags($post->post_content), 0, 53);?>...
                        
                         <div class="">
                         <p class="date-blog">Posted on <span><?php echo get_the_date('M j, Y'); ?></span> | by <span>Minosha Print Solutions</span> </p>
                         </div>
                    </div>
                    <div class="text-center read-more"> 
                      <a href="<?php the_permalink(); ?>">Read More</a>
                    </div>
                   </article></a>
                </div>
            <?php  endwhile; endif; ?>
            <?php wp_reset_query();?>

              </div>
			   
              <div class="row">
				  <div class="load-more col-md-4 offset-md-4">
					  <a href="#" class="all-blog" id="loadMore4"><span>See All</span></a>
                
            </div>
             
              </div>
            </div> 
            
        </section>
        <!-- end about section -->
      <script>

                jQuery(document).ready(function(){
  jQuery(".cat-content4").slice(0, 3).show();
  jQuery("#loadMore4").on("click", function(e){
    e.preventDefault();
    jQuery(".cat-content4:hidden").slice(0, 3).slideDown();
    if(jQuery(".cat-content4:hidden").length == 0) {
      jQuery("#loadMore4").text("X").addClass("noContent");
    }
  });
})
  

</script>
<?php get_footer(); ?>