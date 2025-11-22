<?php
/**

 * Template Name: Home Template

 **/
get_header();
?>

<!-- Main Content -->
<section class="section position-relative content-section" id="content">

    <?php if (have_rows('gallery_items')): ?>
        <section class="section position-relative gallery-v4-wrapper section-wrapper gellery-section" id="gallery_v4">
            <div class="container">
                <div class="gallery-v4-grid">
                    <div class="gallery-v4-grid-sizer"></div>
                    <?php while (have_rows('gallery_items')):
                        the_row();

                        $image = get_sub_field('image');
                        $caption = get_sub_field('caption');
                        $wide = get_sub_field('wide');
                        ?>
                        <div
                            class="gallery-v4-grid-item <?php echo ($wide ? 'gallery-v4-grid-item--width2' : ''); ?> gallery-hover animation_0">

                            <a data-fancybox="gallery" data-caption="<?php echo $caption; ?>" href="<?php echo $image; ?>">

                                <div class="img">
                                    <img alt="<?php echo $caption; ?>" class="img-fluid lazyload"
                                        data-original="<?php echo $image; ?>" data-sizes="auto" data-src="<?php echo $image; ?>"
                                        data-srcset="<?php echo $image; ?> 200w, <?php echo $image; ?> 400w, <?php echo $image; ?> 800w"
                                        src="<?php bloginfo('template_url') ?>/assets/images/gallery-placeholder.png" />
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section position-relative insta-section mt-5">
        <div class="container-fluid">
            <div class="row">

                <div class="d-flex flex-column flex-grow-1 col-6 col-md-4 col-xl col-xxl p-0">
                    <div class="insta-box-wrapper h-100 border border-dark">
                        <div class="insta-icon mb-2"><svg class="svg-icon icon-instagram">
                                <use xlink:href="#icon-instagram"></use>
                            </svg></div>
                        <p class="insta-link-text mb-2"><a href="<?php echo get_field('instagram_link', 13); ?>"
                                target="_blank"><?php echo get_field('insta_text'); ?></a></p>
                        <p class="insta-id-text mb-0"><?php echo get_field('insta_id_text'); ?></p>
                    </div>
                </div>

                <?php
                if (have_rows('insta_images')):
                    while (have_rows('insta_images')):
                        the_row();
                        $instagram_image = get_sub_field('instagram_image');
                        ?>
                        <div class="d-flex flex-column flex-grow-1 col-6 col-md-4 col-xl col-xxl p-0">
                            <div class="insta-box-wrapper h-100">
                                <a href="<?php echo get_field('instagram_link', 13); ?>" target="_blank" class="d-block w-100">
                                    <img alt="" class="img-fluid img-cover lazyload"
                                        data-original="<?php echo $instagram_image; ?>" data-sizes="auto"
                                        data-src="<?php echo $instagram_image; ?>"
                                        data-srcset="<?php echo $instagram_image; ?> 200w, <?php echo $instagram_image; ?> 400w, <?php echo $instagram_image; ?> 800w"
                                        src="<?php bloginfo('template_url') ?>/assets/images/gallery-placeholder.png"
                                        width="400" height="400">
                                </a>
                            </div>
                        </div>
                        <?php
                    endwhile;
                else:
                endif;
                ?>
            </div>
        </div>
    </section>
</section>

<?php
get_footer();
?>