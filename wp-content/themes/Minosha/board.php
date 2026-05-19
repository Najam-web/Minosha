<?php
   /**
   * Template Name: THE BOARD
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
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>about-us/">About Us</a>/ <?php single_post_title(); ?>
              </p>
            </div>
            </div>
        </section>
        <!-- end banner section -->
                          <section class="sec-padd">
          <div class="container">
            <h2 class="c_heading text-uppercase mb-5"><?php single_post_title(); ?></h2>
			  <ul class="board-sec">
			    <?php if( have_rows('board_member') ): ?>
    
    <?php while( have_rows('board_member') ): the_row(); 
        $membertitle = get_sub_field('member_title');
			   $memberdetail = get_sub_field('member_detail');
					  
        ?>
        <li>
                <h5><?php echo $membertitle; ?></h5>
                <?php echo $memberdetail; ?>
              </li>
    <?php endwhile; ?>
   
<?php endif; ?>
			  </ul>
           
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