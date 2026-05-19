<?php
   /**
   * Template Name: Visual Communication (Download Manual)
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
          <h2 class="c_heading text-uppercase mb-5">Manual for Visual Communications</h2> 
        </div> 
      </div>  

      <div class="row">
        <div class="col-md-12">
          <h4 class="btn-style2 mb-5">By clicking this, you will be redirected to Ricoh’s site.</h4>
          <form class="contact-form">
            <div class="row">
              <div class="col-md-12">
                <div class="mb-4">
                  <label  class="form-label">Handy Projectors</label>
					  <?php
					  
					  if (have_rows('hp_soft')) {
  ?>
   
		<select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('hp_soft')) {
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
                  <label  class="form-label">Entry Projectors</label>
					  <?php
					  
					  if (have_rows('ep_soft_copy')) {
  ?>
   
		<select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('ep_soft_copy')) {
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
                  <label  class="form-label">Standard Projectors</label>
					  <?php
					  
					  if (have_rows('sp_soft_copy2')) {
  ?>
   
		<select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('sp_soft_copy2')) {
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
                  <label  class="form-label">Short Throw Projectors</label>
                <?php
            
            if (have_rows('stp_soft_copy')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('stp_soft_copy')) {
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
                  <label  class="form-label">Ultra Short Throw Projectors</label>
                <?php
            
            if (have_rows('ustp_soft_copy2')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('ustp_soft_copy2')) {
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
                  <label class="form-label">High End Projectors</label>
                  <?php
            
            if (have_rows('hep_soft_copy2')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('hep_soft_copy2')) {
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
                  <label class="form-label">Interactive Whiteboard</label>
                  <?php
            
            if (have_rows('iw_soft_copy3')) {
  ?>
   
    <select class="form-control" onchange="window.open(this.value)">
                    <option value="0">–</option>
      <?php 
        while (have_rows('iw_soft_copy3')) {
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
              
 
<?php get_footer(); ?>