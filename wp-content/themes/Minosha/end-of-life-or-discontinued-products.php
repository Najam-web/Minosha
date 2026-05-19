<?php
   /**
   * Template Name: End of Life
   */
   ?>  
<?php get_header(); ?>
 <!-- banner section -->
  <?php 
                $image1 = get_field('inner_banner');?>
        <section class="blogmain-section environment-banner" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable big-label">
              <h2 class="blog-heading">Support</h2>
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?></p>
              </p>
            </div>
            </div>
        </section>
        
        
        <section class="blog-section sec-padd">
          <div class="container">
            <h2 class="c_heading mb-5"><?php single_post_title(); ?>
            </h2>
              <div class="container">
   <?php


// *Repeater
// bootstrap_accordion_repeater
// *Sub-Fields
// accordion_header
// accordion_content

// check if the repeater field has rows of data
if( have_rows('discontinued_products') ):
	$i = 1; // Set the increment variable
	
	echo '<div class="accordion product-accordion" id="Products">';
 	
 	// loop through the rows of data for the tab header
    while ( have_rows('discontinued_products') ) : the_row();
		
		$header = get_sub_field('model_name');
		$content = get_sub_field('model_content');

	?>
<div class="accordion-item">
                    <h2 class="accordion-header" id="heading<?php echo $i;?>">
                      <button class="accordion-button <?php if ($i!=1) { echo 'collapsed'; } ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $i;?>" aria-expanded="true" aria-controls="collapse<?php echo $i;?>"> <?php echo $header; ?></button>
                    </h2>
                    <div id="collapse<?php echo $i;?>" class="accordion-collapse collapse <?php if ($i==1) { echo 'show'; } ?>" aria-labelledby="heading<?php echo $i;?>" data-bs-parent="#Products">
                      <div class="accordion-body">
                      <?php echo $content; ?>
                      </div>
                    </div>
                  </div>
	
	<?php $i++; // Increment the increment variable
		
	endwhile; //End the loop 
	
	echo '</div>';

else :

    // no rows found
    echo 'There is No Model';

endif;
?>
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