<?php
/**
 * Header file for the Twenty Twenty WordPress default theme.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?php wp_title( '|', true, 'right' ); ?></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">     
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">
		<?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
        <header id="navbar">
            <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light fixed-top">
                <div class="container">
                  <a class="navbar-brand" href="index.html"><img src="images/logo.png" alt="Minosha-logo"></a>
                  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#Minosha" aria-controls="Minosha" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                  </button>
                  <div class="collapse navbar-collapse justify-content-end" id="Minosha">
                    <ul class="navbar-nav mb-2 align-items-center mb-lg-0">
                      <li class="nav-item dropdown dropdown-mega position-static">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">Products</a>
                        <div class="dropdown-menu">
                          <div class="mega-content px-4 container">
                            <div class="container-fluid">
                              <div class="row">
                                <div class="col-md-3">
                                  <div class="mega-custom">
                                  <a class="mega-icon-menu" href="">
                                    <i class="fa-solid fa-print"></i>  Office Printing
                                  </a>
                                  <ul>
                                   <li> <a href="">  Multifunction Printer Colour  </a></li>
                                   <li> <a href="">  Multifunction Printer Black and White  </a></li>
                                   <li> <a href="">  Printer Colour  </a></li>
                                   <li> <a href="">  Printer Black and White  </a></li>
                                   <li> <a href="">  Digital Duplicators  </a></li> 
                                  </ul>
                                </div>
                                </div>

                             
                                <div class="col-md-3">
                                  <div class="mega-custom">
                                    <a class="mega-icon-menu" href="">
                                      <i class="fa-solid fa-fingerprint"></i>  Commercial and Industrial Print
                                    </a>
                                    <ul>
                                     <li> <a href="">  CAD Wide Format  </a></li>
                                     <li> <a href="">  Continuous Feed  </a></li>
                                     <li> <a href="">  Cut Sheet  </a></li>
                                     <li> <a href="">  Industrial Inkjet  </a></li>
                                     <li> <a href="">  Production Finishers  </a></li> 
                                     <li> <a href="">  Production Printing Software  </a></li> 
                                    </ul>
                                  </div>
                                  
                                </div>
                                <div class="col-md-3">
                                  <div class="mega-custom">
                                    <a class="mega-icon-menu" href="">
                                      <i class="fa-solid fa-hand-point-up"></i>  Software Solutions
                                    </a>
                                    <ul>
                                     <li> <a href="">  Cloud Solutions  </a></li>
                                     <li> <a href="">  Device Management  </a></li>
                                     <li> <a href="">  Document Workflow Management  </a></li>
                                     <li> <a href="">  Cost Management and Security  </a></li>
                                     <li> <a href="">  Mobile Print and Sharing  </a></li> 
                                    </ul>
                                  </div>
                                  
                                </div>
                                <div class="col-md-3">
                                 
                                  <div class="mega-custom">
                                    <a class="mega-icon-menu" href="">
                                      <i class="fa-solid fa-gears"></i>  Workplace Solutions
                                    </a>
                                    <ul>
                                     <li> <a href="">  Projectors  </a></li>
                                     <li> <a href="">  Interactive Whiteboard  </a></li>
                                     <li> <a href="">  Video Surveillance  </a></li>
                                     <li> <a href="">  Facsimiles  </a></li>
                                     
                                    </ul>
                                  </div>
                                </div>
                               
                                 
                              
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>

                      <!-- <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="product.html">Products</a>
                      </li>                                    -->
                      <li class="nav-item">
                        <a class="nav-link" href="services.html">Services</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="solution.html">Solutions</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="support.html">Support</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="downloads.html">Download</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="about.html">About Minosha</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="blog.html">Blog</a>
                      </li>

                        
                       
                      <ul class="nav-item navbar-nav nav-icon-custom">
                      <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fa-solid fa-circle-user"></i></a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="office-location.html"><i class="fa-solid fa-location-dot"></i></a>
                      </li>
                      <li class="nav-item position-relative" >
                        <a class="nav-link location-search" ><i class="fa-solid fa-magnifying-glass"></i> <i class="fa-solid fa-close"></i></a>
                        <div class="togglesearch" id="search-box-div">
                          <input type="text" placeholder="Serach here.."/>
                          <!-- <input type="button" value="Search"/> -->
                      </div>
                      </li>
                    </ul>
                      <li class="nav-item">
                        <a class="nav-link" href="#"><img src="images/Minosha-Tagline.png" alt="Minosha-Tagline"></a>
                      </li>

                    </ul>
                  
                  </div>
                </div>
              </nav>
            </div>
        </header>
        <div class="fixed-right">
            <ul class="fixed-social-icon">
              <li><a href="<?php echo of_get_option('lin_id'); ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
              <li><a href="<?php echo of_get_option('face_id'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
              <li><a href="<?php echo of_get_option('twi_id'); ?>" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
              <li><a href="<?php echo of_get_option('utube_id'); ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
            </ul>
        </div>