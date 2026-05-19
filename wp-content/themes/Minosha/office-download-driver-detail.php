<?php
   /**
   * Template Name: Office Printing (Download Driver)
   */
   ?>  
<?php get_header(); ?>
  <!-- banner section -->
  <section class="strip-section">
    <div class="container">
      <div class="bg-lable-full">
         <p><a href="<?php echo esc_url(site_url('/'))?>">Home</a> / <a href="<?php echo esc_url(site_url('/'))?>download/">Downloads</a> / <?php single_post_title(); ?></p>
      </div>
    </div>
  </section>
  <!-- end banner section -->
  <section class="sec-padd">
    <div class="container"> 
      <div class="row gy-3">
        <div class="col-md-12">
          <h2 class="c_heading text-uppercase mb-5">Driver for Office Printing
          </h2> 
        </div> 
      </div>  

      <div class="row">
        <div class="col-md-12">
          <h4 class="btn-style2 mb-5">By clicking this, you will be redirected to Ricoh’s site.</h4>

          <form class="contact-form">
            <div class="row">
              <div class="col-md-12">
                <div class="mb-4">
                  <label  class="form-label">Colour Multifunctionals</label>
					  <?php
					  
					  if (have_rows('download_soft')) {
  ?>
   
		<select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
					  ?>
                  
                </div>

                <div class="mb-4">
                  <label  class="form-label">B&W Multifunctionals</label>
                   <?php
            
            if (have_rows('download_soft_copy')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft_copy')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                </div>

                <div class="mb-4">
                  <label class="form-label">B & W Laser Printers</label>
                    <?php
            
            if (have_rows('download_soft_copy2')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft_copy2')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                 
                </div>

                <div class="mb-4">
                  <label  class="form-label">Colour Laser Printers</label>
                  <?php
            
            if (have_rows('download_soft_copy3')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft_copy3')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                </div>

                <div class="mb-4">
                  <label  class="form-label">A4 Colour MFP</label>
                  <?php
            
            if (have_rows('download_soft_copy4')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft_copy4')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                </div>

                <div class="mb-4">
                  <label  class="form-label">A4 Mono MFP</label>
                 <?php
            
            if (have_rows('download_soft_copy5')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft_copy5')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                
                </div>
                <div class="mb-4">
                  <label  class="form-label">Digital Duplicators</label>
                  <?php
            
            if (have_rows('download_soft_copy6')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('download_soft_copy6')) {
          the_row();
          ?><option value="<?php the_sub_field('do_link'); ?>"><?php the_sub_field('d_title'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                </div>
              </div>
            </div>
          </form>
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