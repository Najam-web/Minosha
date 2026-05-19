<?php
   /**
   * Template Name: myq
   */
   ?>  
<?php get_header(); ?>



    <section class="strip-section">
      <div class="container">
        <div class="bg-lable-full">
          <p><a href="<?php echo esc_url(site_url('/'))?>">Home</a> / MyQ</p>
        </div>
      </div>
    </section>
    <!-- end banner section -->
    <section class="sec-padd">
      <div class="container">
        <div class="row gy-3">
          <div class="col-md-7">
            <h2 class="c_heading text-uppercase mb-5">MyQ</h2>
            <div class="download-brochure">
              <a target="_blank" href="#" rel="noopener">Download Brochure<i class="fa fa-cloud-arrow-down"></i></a>
            </div>
            <h5>
              MyQ X Smart lets IT admins
            </h5>
            
            <!--<p>-->
            <!--  A simple software solution that’s designed to cut printing costs and waste while charging printing costs to staff and students. PaperCut offers simple and secure print release.-->
            <!--</p>-->

            <ul class="list_box">
             <li> Sit back while MyQ installs itself automatically</li>
             <li> Manage the devices from one place</li>
             <li> Run automatic detailed reports</li> 
            </ul>
          </div>
          <div class="col-md-5">
            <img class="w-100 heading-img" src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d06.png" />
          </div>
        </div>
        <div class="row gy-4 mt-0">
          <div class="flex-box flex3-box">
            <div class="flex-item">
              <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d12.png" />
              <h4>Use your mobile device to print and authenticate </h4>
            </div>
            <div class="flex-item">
              <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d19.png" />
              <h4>Print remotely with e-mail 
              </h4>
            </div>
          

            <div class="flex-item">
              <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d10.png" />
              <h4>Monitor your fleet and get notifications </h4>
            </div>

            <div class="flex-item">
              <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d3.png" />
              <h4>Receive detailed accounting and reporting data 
              </h4>
            </div>
            <div class="flex-item">
              <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d11.png" />
              <h4>Secure your documents </h4>
            </div>
            <div class="flex-item">
              <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2022/10/d2.png" />
              <h4>Put watermark on your prints 
              </h4>
            </div>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-md-12">
            <h4>How to enjoy advanced MyQ X features</h4>
            <p>
              No matter how large your company is, if it owns SFPs and MFPs (single- and multifunction printers), wishes to monitor printing costs, secure document data and make matters easy for users with driverless and contactless mobile printing, MyQ X Smart is the right choice. And it’s for free! 
            </p> 

            <ul class="list_box">
              <li>
                <b>fully personalized device UI</b><br />
                <!--Accept payment for printing with an online web cashier features that accepts gateways like PayPal-->
              </li>
              <li>
                <b>MyQ X Enterprise Edition</b><br />
                <!--Support your BYOD environment with convenient printing that’s secure and monitored-->
              </li>
              <li>
                <b>
                  MyQ X Ultimate Edition</b><br />
                  <!--Users can access print controls only after entering a passcode or swiping an ID card-->
              </li>
              <!--<li>-->
              <!--  <b>Reduce and monitor printing</b><br />-->
              <!--  PaperCut MF can be integrated with platforms such as Windows and Apple environments for easy management-->

              <!--</li>-->
            </ul>
          </div>
        </div>

   
      </div>
    </section>


<style>
.heading-img{
    margin-top: 0.3rem;
    border: 2px solid #df3055;
}
.flex-box .flex-item{
    border:none;
    padding: 1rem;
}
.strip-section{
        padding: 4rem 0rem 0;
}
    
</style>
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