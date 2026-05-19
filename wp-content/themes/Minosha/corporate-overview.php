<?php
   /**
   * Template Name: Corporate Overview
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
            <h2 class="c_heading text-uppercase mb-5"> <?php single_post_title(); ?></h2>
           <?php the_field('full_overview',5581); ?>
    <div class="card-group custom-card-g mt-5">
		 <?php if( have_rows('address_card',5581) ): ?>
    
    <?php while( have_rows('address_card',5581) ): the_row(); 
        $carddetail = get_sub_field('card_detail');
        ?>    
		
		<div class="card">
        <?php echo $carddetail; ?>
      </div>
       
    <?php endwhile; ?>
   
<?php endif; ?>
  </div>
  
 
            <div class="col-md-12">
            <!--  <h4 class="mb-md-5 mb-4 mt-5">-->
            <!-- Main Offerings-->
            <!--</h4>-->
          </div>
            <div class="col-md-10 mx-auto">
            <!--<div class="solution-sec mt-5">-->
               
		 <?php if( have_rows('main_offerings') ): ?>
    
    <?php while( have_rows('main_offerings') ): the_row(); 
        $mainofferingimage = get_sub_field('offerings_image');
		 $mainofferingtitle = get_sub_field('offerings_title');
		 $mainofferingurl = get_sub_field('offerings_url');
        ?>    
		   <!--<div class="solution-card">-->
     <!--           <a class="service-link" href="<?php echo $mainofferingurl; ?>"></a>-->
     <!--           <div class="solution-div">-->
     <!--           <img src="<?php echo $mainofferingimage; ?>">-->
     <!--           <h5><?php echo $mainofferingtitle; ?></h5>-->
     <!--           </div>-->
             
     <!--        </div>-->
       
    <?php endwhile; ?>
   
<?php endif; ?>
           
        
            <!--</div>-->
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