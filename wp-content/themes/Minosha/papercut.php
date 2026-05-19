<?php
   /**
   * Template Name: paper cut
   */
   ?>  
<?php get_header(); ?>


 <section class="strip-section">
      <div class="container">
        <div class="bg-lable-full">
			<?php if (is_page(7058) ){?>
          <p class="device"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/device-management/">Device Management</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7174) ){?>
			 <p class="device-mq"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/device-management/">Device Management</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7211) ){?>
			<p class="cost"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/cost-management-and-security/">Cost Management And Security</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7240) ){?>
			<p class="cost-mq"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/cost-management-and-security/">Cost Management And Security</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7212) ){?>
			<p class="mobile"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/mobile-print-and-capture/">Mobile Print And Capture</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7241) ){?>
			<p class="mobile-mq"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/mobile-print-and-capture/">Mobile Print And Capture</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7213) ){?>
			<p class="scan"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/scan-and-distribution/">Scan And Distribution</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7242) ){?>
			<p class="scan-mq"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/scan-and-distribution/">Scan And Distribution</a> / <?php single_post_title(); ?></p>
			<?php }elseif (is_page(7210) ){?>
			<p class="cloud"><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>solutions/">Solution</a> / <a href="<?php echo esc_url(site_url('/'))?>solution/cloud-solutions/">Cloud Solutions</a> / <?php single_post_title(); ?></p>
			<?php }?>
        </div>
      </div>
    </section>
    <!-- end banner section -->
    <section class="sec-padd">
      <div class="container">
        <div class="row gy-3">
            <div class="col-md-12"><h2 class="c_heading text-uppercase mb-5"><?php single_post_title(); ?></h2></div>
          <div class="col-md-7">
            <!--<h2 class="c_heading text-uppercase mb-5"><?php single_post_title(); ?></h2>-->
            <!--<div class="download-brochure">-->
            <!--  <a target="_blank" href="#" rel="noopener">Download Brochure<i class="fa fa-cloud-arrow-down"></i></a>-->
            <!--</div>-->
			  <?php the_field('left_content'); ?>
          </div>
          <div class="col-md-5 position-relative">
			  <?php 
                $image1 = get_field('paper_right_image');?>
            <img class="w-100 detailspage-img mt-2" src="<?php echo esc_url($image1['url']); ?>" />
            <div class="download-brochure download-brochure-img"> 
                      <a target="_blank" href="<?php the_field('brochure'); ?>" class="dropdown__link hint--top" aria-label="Download Brochure" rel="noopener"><i class="fa fa-cloud-arrow-down"></i></a>
                    </div>
          </div>
        </div>
        <div class="row gy-4 mt-4">
          <div class="flex-box flex3-box">
			              <?php if( have_rows('paper_cut_boxes') ): ?>
    <?php while( have_rows('paper_cut_boxes') ): the_row(); 
        $bimage = get_sub_field('box_image');
       $bcontent = get_sub_field('box_title');
        ?>
			  
			   <div class="flex-item">
              <img src="<?php echo $bimage; ?>" />
              <h4><?php echo $bcontent; ?></h4>
            </div>
   
    <?php endwhile; ?>
<?php endif; ?>

          </div>
        </div>

        <div class="row mt-5">
          <div class="col-md-12">
			  <?php the_field('pappercut_bottom_content'); ?>
          
          </div>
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