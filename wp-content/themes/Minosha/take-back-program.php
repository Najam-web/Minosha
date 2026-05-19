<?php
   /**
   * Template Name: E-Waste Management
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
            height: 100%;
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
 
.table-bordered{
    border:1px solid #000;
    font-weight:bold;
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
	td.c {
    vertical-align: middle;
}
	td {
    vertical-align: middle;
}
.cl-blue{
    color:#95c0e1;
}
</style>
<section class="strip-section1 blogmain-section" style="background-image: url(https://www.minosha.in/wp-content/uploads/2026/04/E-banner.png);">
      <div class="container">
        <div class="bg-lable">
      <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?></p>
        </div>
      </div>
    </section>
<section class="sec-padd e_waste" >
          <div class="container">
            <div class="row gy-3">
            <div class="col-md-12">
              <?php the_field('ewaste_top_content'); ?>
            </div>
          </div>
              
			  <section class="about_sec1 sec-padd">
<div class="row gy-4 justify-content-center">
	 <h2 class="c_heading text-uppercase1 mb-5" style="padding:0px;">Do’s and Don’ts</h2>
<div class="col-md-6 col-sm-6">
<article class="about_article ">
<div class="about-div p-4">
<?php the_field('ewaste_do’s'); ?>
	</div>
</article>
</div>
<div class="col-md-6 col-sm-6">
<article class="about_article ">
<div class="about-div p-4">
 <?php the_field('ewaste_dont’s'); ?>
	</div>
</article>
</div>
</div>
</section>
             <div class="row gy-4 mt-4">
                <div class="row">
                    
                    <div class="col-md-12 benifit-1">
                       <?php the_field('benefit_section_content'); ?>
                    </div>
                    
                    <div>  
                    </div>
                </div>
                </div>  
			   
			  <main class="form_e sec-padd">
				  <h2 class="c_heading text-uppercase1 mb-5" style="padding:0px;">Customer Enquiry Form </h2>
				  <p class="enquiry-subtitle">
                Please fill in the details below and our team will get in touch with you.
            </p>
				  <?php echo do_shortcode('[contact-form-7 id="187685a" title="E-Waste Managment Form"]'); ?>
              	</main>
			  
         </div> 
                </section>
<div id="enquiryModal" class="custom-modal">
    <div class="custom-modal-dialog modal-lg modal-dialog-scrollable e-waste-modal" style="overflow-y: auto;width:800px">
        
        <div class="custom-modal-header">
            <h3>Customer Enquiry </h3>
            <span class="close-btn">&times;</span>
        </div>

<!--         <div class="custom-modal-body">
			<div class="form_e max-w-100" style="max-width:100%">
				 <?php //echo do_shortcode('[contact-form-7 id="187685a" title="E-Waste Managment Form"]'); ?>
			</div>
           
        </div> -->

    </div>
</div>
<style>
.custom-modal {
    display: none;
    position: fixed;
    z-index: 99999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
}

.custom-modal-dialog {
    background: #fff;
    width: 600px;
    max-width: 90%;
    margin: 60px auto;
    border-radius: 6px;
    overflow: hidden;
    animation: fadeInDown 0.3s ease;
}

.custom-modal-header {
    background: #f5f5f5;
    padding: 15px 20px;
    position: relative;
    border-bottom: 1px solid #ddd;
}

.custom-modal-header h3 {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
}

.close-btn {
    position: absolute;
    right: 15px;
    top: 12px;
    background: #e74c3c;
    color: #fff;
    font-size: 20px;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 4px;
}

.custom-modal-body {
    padding: 20px;
}

/* Animation */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<script>
// jQuery(document).ready(function($){

//     // AUTO OPEN
//     setTimeout(function(){
//         $('#enquiryModal').fadeIn();
//     }, 800);

//     // CLOSE BUTTON
//     $('.close-btn').click(function(){
//         $('#enquiryModal').fadeOut();
//     });

//     // OUTSIDE CLICK CLOSE
//     $('#enquiryModal').click(function(e){
//         if(e.target === this){
//             $(this).fadeOut();
//         }
//     });

// });
</script>
<script>
jQuery(document).ready(function($){
    $('.section-title > p').addClass('section-title');
});
</script>
<?php get_footer(); ?>