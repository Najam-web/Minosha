<?php
   /**
   * Template Name: Commingsoon
    
   */
   ?>  
<?php get_header(); ?>
        <section class="sec-padd">
          <div class="container" style="text-align: center;">
           <img src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2023/01/comingsoon-coming-soon-img.png">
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