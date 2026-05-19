<?php
/**
 * Template Name: Home
 */
?>

<?php get_header(); ?>

<!-- Preload First Banner -->
<?php
if( have_rows('slider_section_image') ):

    the_row();

    $first_image = get_sub_field('slider_image');

    if($first_image):
?>

<link
    rel="preload"
    as="image"
    href="<?php echo esc_url($first_image['url']); ?>">

<?php
    endif;

    reset_rows();

endif;
?>

<!-- Banner Section -->
<section id="banner-section">

    <div class="container-fluid p-0">

        <?php if( have_rows('slider_section_image') ): ?>

        <div class="swiper banner-slider">

            <div class="pause-effect"></div>

            <div class="swiper-wrapper">

                <?php
                $count = 0;

                while( have_rows('slider_section_image') ):
                    the_row();

                    $image = get_sub_field('slider_image');

                    if(!empty($image)):
                ?>

                <div class="swiper-slide">

                    <?php if($count == 0): ?>

                        <!-- First Banner -->
                        <img
                            src="<?php echo esc_url($image['url']); ?>"
                            alt="<?php echo esc_attr($image['alt']); ?>"
                            fetchpriority="high"
                            loading="eager"
                            decoding="async"
                            width="1920"
                            height="700"
                            style="width:100%;height:auto;display:block;">

                    <?php else: ?>

                        <!-- Other Banners -->
                        <img
                            src="<?php echo esc_url($image['url']); ?>"
                            alt="<?php echo esc_attr($image['alt']); ?>"
                            loading="lazy"
                            decoding="async"
                            width="1920"
                            height="700"
                            style="width:100%;height:auto;display:block;">

                    <?php endif; ?>

                </div>

                <?php
                    endif;

                    $count++;

                endwhile;
                ?>

            </div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>

            <!-- Pause Button -->
            <div class="swiper-play">
                <button class="swiper-button">

                    <i
                        onclick="myFunctionadd(this)"
                        class="fa-solid slider-icon fa-pause">
                    </i>

                </button>
            </div>

            <!-- Arrows -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

        </div>

        <?php endif; ?>

    </div>

</section>

<!-- About Section -->
<section class="content-section sec-padd">

    <div class="container">

        <div class="text-center">
            <h2 class="position-relative d-inline heading-border">
                <?php the_field('about_main_heading'); ?>
            </h2>
        </div>

        <div class="row mt-5">
            <?php the_field('about_content'); ?>
        </div>

    </div>

</section>

<!-- Testimonials -->
<section class="sec-padd-b client-test mt-5">

    <div class="container">

        <div class="text-center">
            <h2 class="position-relative d-inline heading-border">
                Client Testimonials
            </h2>
        </div>

        <div class="swiper mySwiper space-gap">

            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <img
                        src="https://www.minosha.in/wp-content/uploads/2025/01/chetan-dua.webp"
                        loading="lazy"
                        width="600"
                        height="400"
                        alt="Client Testimonial">
                </div>

                <div class="swiper-slide">
                    <img
                        src="https://www.minosha.in/wp-content/uploads/2026/03/web-client-testimonials.webp"
                        loading="lazy"
                        width="600"
                        height="400"
                        alt="Client Testimonial">
                </div>

                <div class="swiper-slide">
                    <img
                        src="https://www.minosha.in/wp-content/uploads/2024/12/Ravi-Kumar-Ahluwalia-Contracts.webp"
                        loading="lazy"
                        width="600"
                        height="400"
                        alt="Client Testimonial">
                </div>

                <div class="swiper-slide">
                    <img
                        src="https://www.minosha.in/wp-content/uploads/2024/09/Ajit-Gandhi-scaled.webp"
                        loading="lazy"
                        width="600"
                        height="400"
                        alt="Client Testimonial">
                </div>

            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

        </div>

    </div>

</section>

<!-- Latest Updates -->
<section id="slider-section" class="mt-5">

    <div class="container">

        <div class="text-center">

            <h2 class="position-relative d-inline heading-border">
                Latest Updates
            </h2>

        </div>

        <div class="swiper mySwiper space-gap">

            <div class="swiper-wrapper">

                <?php

                $args = array(
                    'post_type'      => 'blog',
                    'posts_per_page' => 8,
                    'order'          => 'DESC'
                );

                $loop = new WP_Query($args);

                if($loop->have_posts()):

                    while($loop->have_posts()):

                        $loop->the_post();
                ?>

                <div class="swiper-slide">

                    <a href="<?php the_permalink(); ?>">

                        <?php
                        the_post_thumbnail(
                            'medium_large',
                            array(
                                'loading' => 'lazy',
                                'alt'     => esc_attr(get_the_title())
                            )
                        );
                        ?>

                    </a>

                </div>

                <?php
                    endwhile;

                endif;

                wp_reset_postdata();
                ?>

            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

        </div>

    </div>

</section>

<!-- Custom CSS -->
<style>

.client-test .row{
    margin-top:3rem;
}

@media (max-width:767px){

    .client-test{
        padding:0;
        padding-bottom:0 !important;
        margin-bottom:-3rem;
    }

}

#banner-section img,
.client-test img,
#slider-section img{
    max-width:100%;
    height:auto;
    display:block;
}

</style>

<?php get_footer(); ?>