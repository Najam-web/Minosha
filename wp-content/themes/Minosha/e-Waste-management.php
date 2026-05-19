<?php
   /**
   * Template Name: Take-back
   */
   ?>  
<?php get_header(); ?>
<style>
    .li-box{
        display:flex;
        margin-bottom:5px;
    }
    .li-box p{
        margin:0px;
        color:#999695;
    }
    .li-box .li-box-icon{
        padding-right:5px;
    } 
    .do-dont-box{
        padding:15px;
        min-height: 365px;
    }
    
.l-1{
    border-top:1px solid #afacac;
    border-left:1px solid #afacac;
    border-bottom:1px solid #afacac;
}
.r-1{
    border:1px solid #afacac;
}
.benifit-1 p{
     color:#999695;
}
.table-bordered{
    border:1px solid #000;
}
.btn-primary{
    background-color:#95c0e1;
    width:200px;
    border:0px;
}
.btn-primary:hover{
    background-color:#95c0e1;
    width:200px;
    border:0px;
}
 
</style>
<section class="strip-section">
      <div class="container">
        <div class="bg-lable-full">
      <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <a href="<?php echo esc_url(site_url('/'))?>about-us/">About Us</a>/ <a href="<?php echo esc_url(site_url('/'))?>environment/">Environment</a> / <?php single_post_title(); ?></p>
        </div>
      </div>
    </section>
<section class="sec-padd">
          <div class="container">
            <div class="row gy-3">
            <div class="col-md-12">
              <?php the_field('tack_top_content'); ?>
              <?php the_field('tack_mid_content'); ?>
            </div>
          </div>
            <div class="row gy-3 mt-3 custom-row-space">
            <div class="col-md-4">
               <div class="row">
                   <div class="col-md-2">
                         <?php 
                $image = get_field('programs_1');?>
                        <img src="<?php echo esc_url($image['url']); ?>"/>
                   </div>
                   <div class="col-md-10">
                      <?php the_field('programs_1_content'); ?>
                   </div>
               </div>
            </div>
            <div class="col-md-4">
             <div class="row">
                   <div class="col-md-2">
                        <?php 
                $image = get_field('programs_2');?>
                        <img src="<?php echo esc_url($image['url']); ?>"/>
                 </div>
                      <div class="col-md-10">
                            <?php the_field('programs_2_content_copy'); ?>
                </div>
               </div>
            </div>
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