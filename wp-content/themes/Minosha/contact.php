<?php
   /**
   * Template Name: Contact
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
        <!-- about section -->
        <section class="blog-section bg-gray sec-padd">
          <div class="container">
            <h2 class="c_heading"><?php the_field('cp_main_heading'); ?></h2>
<div class="col-md-10 m-auto">
            <div class="contact-info mt-5">
                     <div class="row">
                      <div class="col-md-6">
						  <?php the_field('address_1'); ?>
                      </div>
                      <div class="col-md-6">
						  <?php the_field('address_2'); ?>
                      </div>
                    </div>
               </div>
            </div>
            </div>
            </div> 
        </section>
     
        <section class="sec-padd">
          <div class="container">
            <div class="row g-4 g-md-5">
            <div class="col-md-5">
              <p class="contact-warn"><?php the_field('sub_content'); ?></p>
                <div class="text-center pt-2">
               
          <div class="contact-li">
                <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                  <button class="nav-link active" id="v-pills-Customer-tab" data-bs-toggle="pill" data-bs-target="#v-pills-Customer" type="button" role="tab" aria-controls="v-pills-Customer" aria-selected="true"><?php the_field('form_1'); ?></button>
                 <button class="nav-link" id="v-pills-Employee-tab" data-bs-toggle="pill" data-bs-target="#v-pills-Employee" type="button" role="tab" aria-controls="v-pills-Employee" aria-selected="false"><?php the_field('form_2'); ?></button>
                  <!-- <button class="nav-link" id="v-pills-Subscribe-tab" data-bs-toggle="pill" data-bs-target="#v-pills-Subscribe" type="button" role="tab" aria-controls="v-pills-Subscribe" aria-selected="false"><?php the_field('form_3'); ?></button>-->
                </div>
                </div>
              </div>
            </div>
    <div class="col-md-7">
            <div class="tab-content contact-custom-form" id="v-pills-tabContent">
              <div class="tab-pane fade show active" id="v-pills-Customer" role="tabpanel" aria-labelledby="v-pills-Customer-tab">
               <?php echo do_shortcode(get_field('form_for_1')); ?>
               
                </div>
             <div class="tab-pane fade" id="v-pills-Employee" role="tabpanel" aria-labelledby="v-pills-Employee-tab">
                <?php echo do_shortcode(get_field('form_for_2')); ?>
              </div>
              <!-- <div class="tab-pane fade" id="v-pills-Subscribe" role="tabpanel" aria-labelledby="v-pills-Subscribe-tab">
              <?php //echo do_shortcode(get_field('form_for_3')); ?>
              </div>-->
             
            </div>

          </div>
            
</div></div>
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