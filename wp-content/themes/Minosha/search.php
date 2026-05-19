 
<?php get_header(); ?>
<!-- banner section -->
        <section class="blogmain-section about-banner">
            <div class="container">
              <div class="bg-lable">
              <h2 class="page-title pt-3 pb-2">Search Result</h2>
            </div>
            </div>
        </section>
        <!-- end banner section -->
  <div class="about_sec gray-bg sec-padd">
        <div class="container">
                           <div class="row justify-content-center">
               <?php
                  $s = get_search_query();
                  $paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
							   
                  $args = array('s' => $s,'paged' => $paged,);
                  // The Query
                  $the_query = new WP_Query($args);
                  if ($the_query->have_posts()) {
                      while ($the_query->have_posts()) {
                          $the_query->the_post();
                  ?>
							   <div style="align-items: flex-start;" class="card my-3 p-4">
                        <h3><?php the_title(); ?></h3>
    			        <a class="arrow-btn mt-4" href="<?php the_permalink(); ?>">Read More  <i class="fa fa-angle-right"></i></a>
                    </div>         
               <?php
                  }
                  } else {
                  ?>
                    <div class="col-md-12">
                    <div class="page-not-found-box">
               <div class="page-not-found-main">
              
          <h5>Sorry, we found 0 posts for your search, Please try searching again.</h5>
        <h4 class="heading-primary">You can click <a href="#">here</a> to send us a message or <a href="#">go back to the homepage</a></h4>
        </div>  
            </div>
        </div>
               <?php } ?>
           
            </div>
        </div>
    </div>

<?php get_footer(); ?>