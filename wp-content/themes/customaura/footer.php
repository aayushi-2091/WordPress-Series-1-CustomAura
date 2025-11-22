<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-12 mb-4 mb-lg-0 md-mb-0">
                <div class="footer-logo d-block mb-5">
                    <a href="<?php echo home_url(); ?>"><img src="<?php echo get_field('footer_logo', 13); ?>" alt="" class="img-fluid" width="293" height="67"></a>
                </div>

                <div class="footer-social-wrapper d-block">
                    <div class="social-icon d-flex align-items-center gap-3">
                        <a href="<?php echo get_field('facebook_link', 13); ?>" target="_blank"
                            class="d-flex justify-content-center align-items-center facebook">
                            <svg class="svg-icon icon-facebook">
                                <use xlink:href="#icon-facebook"></use>
                            </svg>
                        </a>
                        <a href="<?php echo get_field('instagram_link', 13); ?>" target="_blank"
                            class="d-flex justify-content-center align-items-center">
                            <svg class="svg-icon icon-instagram">
                                <use xlink:href="#icon-instagram"></use>
                            </svg>
                        </a>
                        <a href="<?php echo get_field('twitter_link', 13); ?>" target="_blank"
                            class="d-flex justify-content-center align-items-center">
                            <svg class="svg-icon icon-twitter">
                                <use xlink:href="#icon-twitter"></use>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-12 mb-4 mb-lg-0 md-mb-0">
                <div class="footer-box d-block text-center">
                    <h3>Our Info</h3>

                    <div class="footer-colm d-block mb-3">
                        <h5 class="text-white">Address:</h5>
                        <a href="<?php echo get_field('address_link', 13); ?>" class="text-white"><?php echo get_field('address', 13); ?></a>
                    </div>

                    <div class="footer-colm d-block mb-3">
                        <h5 class="text-white">Email:</h5>
                        <a href="<?php echo get_field('email_link', 13); ?>" class="text-white"><?php echo get_field('email', 13); ?></a>
                    </div>

                    <div class="footer-colm d-block">
                        <h5 class="text-white">Phone:</h5>
                        <a href="<?php echo get_field('phone_number_link', 13); ?>" class="text-white"><?php echo get_field('phone_number', 13); ?></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-12 mb-4 mb-lg-0 md-mb-0">
                <div class="footer-box d-block text-center">
                    <h3>opening hours</h3>

                    <div class="footer-colm d-block mb-3">
                        <h5 class="text-white">Sun - Thurs</h5>
                        <p class="text-white mb-0">12 - 9:30PM</p>
                    </div>

                    <div class="footer-colm d-block">
                        <h5 class="text-white">Fri - Sat</h5>
                        <p class="text-white mb-0">12 - 10PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="d-lg-flex justify-content-between align-items-center footer-bottom-inner">
                        <p class="font-size-14 text-white mb-4 mb-lg-0">© 2025 All Rights Reserved - <a
                                href="<?php echo home_url(); ?>"
                                class="text-white"><?php echo get_field('site_name', 13); ?></a></p>
                        <ul class="list-inline">
                            <li><a href="<?php echo get_field('privacy_link', 13); ?>" target="_blank">Privacy
                                    Policy</a></li>
                            <li><a href="<?php echo get_field('terms_link', 13); ?>" target="_blank">Terms &
                                    Conditons</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>


<a href="#" class="scrollup">Scroll</a>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>

<script>
    const hamburger = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const content = document.getElementById('content');

    function toggleMenu() {
        hamburger.classList.toggle('active');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        content.classList.toggle('blurred');
    }

    hamburger.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
</script>

<!-- Masonry -->
<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
<script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<script>
    $(document).ready(function () {
        // ✅ Initialize Masonry
        var gridGallery = $('#gallery_v4 .gallery-v4-grid').masonry({
            columnWidth: '.gallery-v4-grid-sizer',
            itemSelector: '.gallery-v4-grid-item',
            percentPosition: true,
            fitWidth: true
        });

        // ✅ Layout after images load
        gridGallery.imagesLoaded().progress(function () {
            gridGallery.masonry('layout');
        });

        $(window).on('load', function () {
            gridGallery.masonry('layout');
        });

        // ✅ Debounce resize
        function debounce(func, delay = 200) {
            let timer;
            return function (...args) {
                clearTimeout(timer);
                timer = setTimeout(() => func.apply(this, args), delay);
            };
        }
        $(window).on('resize', debounce(() => gridGallery.masonry('layout'), 300));

        // ✅ Fancybox 5 bind (works with lazyload)
        Fancybox.bind('[data-fancybox="gallery"]', {
            groupAll: true,
            animated: true,
            dragToClose: true,
            showClass: "fancybox-zoomIn",
            hideClass: "fancybox-zoomOut",
            infinite: true,
            Thumbs: {
                type: "modern"
            },
            caption: (fancybox, slide) => {
                const trigger = slide.triggerEl;
                return trigger?.dataset.caption || trigger?.title || '';
            },
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $(window).scroll(function () {
            if ($(this).scrollTop() > 100) {
                $('.scrollup').fadeIn();
            } else {
                $('.scrollup').fadeOut();
            }
        });

        $('.scrollup').click(function () {
            $("html, body").animate({ scrollTop: 0 }, 600);
            return false;
        });
    });
</script>

<script>
    $(".jumper").on("click", function (e) {
        e.preventDefault();
        $("body, html").animate({
            scrollTop: $($(this).attr('href')).offset().top
        }, 600);
    });
</script>

<?php wp_footer(); ?>

</body>

</html>