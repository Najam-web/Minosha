<?php
/**
 * The template for displaying the footer
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 */
?>

<style>
.news_updates{
    background:url("https://www.minosha.in/wp-content/uploads/2025/01/news-bg.webp") center center / cover no-repeat;
}

.news_flex{
    display:flex;
    gap:3rem;
    justify-content:center;
}

.news_flex h2{
    font-weight:600;
    color:#000;
}

.news_flex p{
    font-weight:500;
    color:#000;
}

.news_flex h2 span{
    color:#28ace2;
}

.news_updates form input[type="email"]{
    padding:0.8rem 1rem;
    border-radius:12px;
    font-size:16px;
    border-color:#000;
}

.news_updates form input[type="submit"]{
    color:#fff;
    background:#28ace2;
    padding:0.8rem 1rem;
    border-radius:12px;
    font-size:16px;
}

.c_flexr img{
    height:70px;
}

.news_updates .custom-error-class{
    display:none;
}

.news_updates .sent .custom-error-class{
    width:50%;
    margin:0 auto;
    border-width:1px;
    border-radius:4px;
    padding:0.5rem;
    border:none;
    text-align:left;
    color:#46b450;
    display:block;
}

@media(max-width:767px){

    .news_flex{
        gap:0;
        flex-wrap:wrap;
        justify-content:center;
    }

    .c_flexl,
    .c_flexr{
        width:100%;
        text-align:center;
    }

    .c_flexr img{
        height:60px;
    }

    .news_flex p{
        text-align:center;
    }

    .news_updates form input[type="email"],
    .news_updates form input[type="submit"]{
        padding:0.5rem 0.8rem;
        border-radius:8px;
    }

    .news_updates .sent .custom-error-class{
        width:100%;
    }
}
</style>

<!-- Newsletter -->
<section class="sec-padd news_updates mt-5">

    <div class="container">

        <div class="news_flex mb-4">

            <div class="c_flexl">
                <h2>
                    <span>Stay Informed,</span> Stay Ahead
                </h2>

                <p>
                    <b>Subscribe to our Newsletter</b>
                    for Exclusive Insights and Updates!
                </p>
            </div>

            <div class="c_flexr">
                <img
                    src="https://www.minosha.in/wp-content/uploads/2025/01/Sampark-logo.png"
                    alt="Sampark Logo">
            </div>

        </div>

        <?php
        echo do_shortcode(
            '[contact-form-7 id="72a07a8" title="Newsletter Subscription Form"]'
        );
        ?>

    </div>

</section>

<!-- Footer -->
<footer class="footer-space">

    <section class="footer-section pt-5 pb-5">

        <div class="container">

            <div class="row">

                <div class="col-md-9">

                    <div class="row">

                        <div class="col-md-4 col-sm-6">
                            <?php echo of_get_option('footer_1'); ?>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <?php echo of_get_option('footer_2'); ?>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <?php echo of_get_option('footer_3'); ?>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 col-sm-6">
                            <?php echo of_get_option('footer_4'); ?>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <?php echo of_get_option('footer_5'); ?>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <?php echo of_get_option('footer_6'); ?>
                        </div>

                    </div>

                </div>

                <div class="col-md-3 col-sm-6">

                    <?php echo of_get_option('footer_7'); ?>

                    <ul class="pl-0 mt-4 mb-4">

                        <li>
                            <img
                                src="<?php echo of_get_option('uploader_footer'); ?>"
                                class="footer-logo"
                                alt="Minosha Footer Logo">
                        </li>

                        <ul class="pl-0 footer-social mt-3">

                            <li>
                                <a href="<?php echo of_get_option('face_id'); ?>" target="_blank">
                                    <i class="fa fa-facebook-f"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo of_get_option('twi_id'); ?>" target="_blank">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo of_get_option('utube_id'); ?>" target="_blank">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo of_get_option('lin_id'); ?>" target="_blank">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            </li>

                        </ul>

                    </ul>

                </div>

            </div>

            <div class="text-center mt-3 copyright-p">
                <?php echo of_get_option('copyright_foo'); ?>
            </div>

        </div>

    </section>

</footer>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="<?php echo get_template_directory_uri(); ?>/js/bootstrap.bundle.min.js"></script>

<!-- Swiper -->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?php echo get_template_directory_uri(); ?>/js/custom.js?v=<?php echo time(); ?>"></script>

<!-- Load More 4 -->
<script>
jQuery(document).ready(function(){

    jQuery(".cat-content4").slice(0, 6).show();

    jQuery("#loadMore4").on("click", function(e){

        e.preventDefault();

        jQuery(".cat-content4:hidden")
            .slice(0, 3)
            .slideDown();

        if(jQuery(".cat-content4:hidden").length == 0){

            jQuery("#loadMore4")
                .text("X")
                .addClass("noContent");
        }

    });

});
</script>

<!-- Load More 3 -->
<script>
jQuery(document).ready(function(){

    jQuery(".cat-content3").slice(0, 8).show();

    jQuery("#loadMore3").on("click", function(e){

        e.preventDefault();

        jQuery(".cat-content3:hidden")
            .slice(0, 4)
            .slideDown();

        if(jQuery(".cat-content3:hidden").length == 0){

            jQuery("#loadMore3")
                .text("X")
                .addClass("noContent");
        }

    });

});
</script>

<!-- Allow Only Numbers -->
<script>
jQuery(document).on(
    'keypress',
    '.wpcf7-validates-as-tel',
    function(e){

        let key = e.which;

        if(key < 48 || key > 57){
            e.preventDefault();
        }

    }
);
</script>

<!-- Auto Image Alt -->
<script>
jQuery(document).ready(function(){

    jQuery('img').each(function(){

        let img = jQuery(this);
        let src = img.attr('src');

        if(src){

            let filename = src.substring(
                src.lastIndexOf('/') + 1,
                src.lastIndexOf('.')
            );

            img.attr('title', filename);
            img.attr('alt', filename);
        }

    });

});
</script>

<!-- Modal -->
<script>
document.addEventListener('DOMContentLoaded', function(){

    const modalElement = document.getElementById('modal');

    if(modalElement){

        const modal = new bootstrap.Modal(modalElement);

        function showModal(){

            modal.show();

            setTimeout(function(){

                modalElement.classList.add('modal-slide-out');

                setTimeout(function(){

                    modalElement.classList.remove('modal-slide-out');

                    modal.hide();

                    setTimeout(showModal, 10000);

                }, 1000);

            }, 10000);
        }

        showModal();
    }

});
</script>

<?php wp_footer(); ?>

</body>
</html>