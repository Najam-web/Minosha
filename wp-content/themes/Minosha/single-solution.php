  
<?php get_header(); ?>
   <!-- banner section -->
 <?php 
                $image1 = get_field('inner_banner');?>
                    
<!--         <section class="blogmain-section" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable">
              <h2 class="blog-heading"><?php single_post_title(); ?></h2>
				  <?php if( get_field('solution_breadcrumb') ): ?>
              <p><a href="<?php the_field('solution_breadcrumb'); ?> > <?php single_post_title(); ?></p>
				  <?php endif; ?>
            </div>
            </div>
        </section> -->
<section class="strip-section">
      <div class="container">
        <div class="bg-lable-full">
            <?php if(is_single( 5721 )|| is_single( 5762 ) ||is_single( 5764 ) || is_single( 5767 )){?>
          <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/device-management/">Device Management</a> / <?php single_post_title(); ?></p>                 
             <?php }elseif(is_single( 5776 )|| is_single( 5778 ) ||is_single( 5779 )){?> 
                       <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/cost-management-and-security/">Cost Management And Security</a> / <?php single_post_title(); ?></p>                 
              <?php }elseif(is_single( 5781 )|| is_single( 5782 ) ||is_single( 5784 )||is_single( 5787 ) ||is_single( 7195 )){?> 
                       <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/mobile-print-and-capture/">Mobile Print And Capture</a> / <?php single_post_title(); ?></p>                 
                                     <?php }elseif(is_single( 5793 )|| is_single( 5800 ) ||is_single( 5802 )||is_single( 5804 )){?> 
                       <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/scan-and-distribution/">Scan And Distribution</a> / <?php single_post_title(); ?></p>                 
                                        <?php }elseif(is_single( 5806 )|| is_single( 5808 ) ||is_single( 7198 )){?> 
                       <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/workflow-process-management/">Workflow & Process Management</a> / <?php single_post_title(); ?></p>                 
                                                     <?php }elseif(is_single( 5789 )|| is_single( 5791 )){?> 
                       <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/cloud-solutions/">Cloud Solutions</a> / <?php single_post_title(); ?></p>                 
                  <?php } ?>
        </div>
      </div>
    </section>
        <!-- end banner section -->

        <section class="sec-padd">
          <div class="container">
            <?php the_content(); ?>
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