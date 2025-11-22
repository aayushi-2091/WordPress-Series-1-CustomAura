<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Archivo:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <!-- LazySizes -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>
    <link rel="stylesheet" href="<?php bloginfo('template_url') ?>/assets/css/style.css" />
    <link rel="stylesheet" href="<?php bloginfo('template_url') ?>/assets/css/media.css" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
    
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="icon-search" viewBox="0 0 512.005 512.005">
            <g>
                <path
                    d="m505.749 475.587-145.6-145.6c28.203-34.837 45.184-79.104 45.184-127.317C405.333 90.926 314.41.003 202.666.003S0 90.925 0 202.669s90.923 202.667 202.667 202.667c48.213 0 92.48-16.981 127.317-45.184l145.6 145.6c4.16 4.16 9.621 6.251 15.083 6.251s10.923-2.091 15.083-6.251c8.341-8.341 8.341-21.824-.001-30.165zM202.667 362.669c-88.235 0-160-71.765-160-160s71.765-160 160-160 160 71.765 160 160-71.766 160-160 160z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-facebook" viewBox="0 0 155.139 155.139">
            <g>
                <path
                    d="M89.584 155.139V84.378h23.742l3.562-27.585H89.584V39.184c0-7.984 2.208-13.425 13.67-13.425l14.595-.006V1.08C115.325.752 106.661 0 96.577 0 75.52 0 61.104 12.853 61.104 36.452v20.341H37.29v27.585h23.814v70.761h28.48z"
                    style="" fill="currentColor" data-original="#010002" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-twitter" viewBox="0 0 1226.37 1226.37">
            <g>
                <path
                    d="M727.348 519.284 1174.075 0h-105.86L680.322 450.887 370.513 0H13.185l468.492 681.821L13.185 1226.37h105.866l409.625-476.152 327.181 476.152h357.328L727.322 519.284zM582.35 687.828l-47.468-67.894-377.686-540.24H319.8l304.797 435.991 47.468 67.894 396.2 566.721H905.661L582.35 687.854z"
                    fill="currentColor" opacity="1" data-original="#000000"></path>
            </g>
        </symbol>

        <symbol id="icon-instagram" viewBox="0 0 409.61 409.61">
            <g>
                <path
                    d="M307.205 0h-204.8C46.09 0 .005 46.085.005 102.4v204.81c0 56.3 46.085 102.4 102.4 102.4h204.8c56.315 0 102.4-46.1 102.4-102.4V102.4c0-56.315-46.085-102.4-102.4-102.4zm68.265 307.21c0 37.632-30.612 68.265-68.265 68.265h-204.8c-37.637 0-68.265-30.633-68.265-68.265V102.4c0-37.642 30.628-68.265 68.265-68.265h204.8c37.653 0 68.265 30.623 68.265 68.265v204.81z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
                <circle cx="315.755" cy="93.865" r="25.6" fill="currentColor" opacity="1" data-original="#000000"
                    class=""></circle>
                <path
                    d="M204.805 102.4c-56.566 0-102.4 45.839-102.4 102.4 0 56.54 45.834 102.41 102.4 102.41 56.55 0 102.4-45.87 102.4-102.41 0-56.561-45.85-102.4-102.4-102.4zm0 170.675c-37.699 0-68.265-30.566-68.265-68.275s30.566-68.265 68.265-68.265 68.265 30.556 68.265 68.265-30.566 68.275-68.265 68.275z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-phone" viewBox="0 0 482.6 482.6">
            <g>
                <path
                    d="M98.339 320.8c47.6 56.9 104.9 101.7 170.3 133.4 24.9 11.8 58.2 25.8 95.3 28.2 2.3.1 4.5.2 6.8.2 24.9 0 44.9-8.6 61.2-26.3.1-.1.3-.3.4-.5 5.8-7 12.4-13.3 19.3-20 4.7-4.5 9.5-9.2 14.1-14 21.3-22.2 21.3-50.4-.2-71.9l-60.1-60.1c-10.2-10.6-22.4-16.2-35.2-16.2-12.8 0-25.1 5.6-35.6 16.1l-35.8 35.8c-3.3-1.9-6.7-3.6-9.9-5.2-4-2-7.7-3.9-11-6-32.6-20.7-62.2-47.7-90.5-82.4-14.3-18.1-23.9-33.3-30.6-48.8 9.4-8.5 18.2-17.4 26.7-26.1 3-3.1 6.1-6.2 9.2-9.3 10.8-10.8 16.6-23.3 16.6-36s-5.7-25.2-16.6-36l-29.8-29.8c-3.5-3.5-6.8-6.9-10.2-10.4-6.6-6.8-13.5-13.8-20.3-20.1-10.3-10.1-22.4-15.4-35.2-15.4-12.7 0-24.9 5.3-35.6 15.5l-37.4 37.4c-13.6 13.6-21.3 30.1-22.9 49.2-1.9 23.9 2.5 49.3 13.9 80 17.5 47.5 43.9 91.6 83.1 138.7zm-72.6-216.6c1.2-13.3 6.3-24.4 15.9-34l37.2-37.2c5.8-5.6 12.2-8.5 18.4-8.5 6.1 0 12.3 2.9 18 8.7 6.7 6.2 13 12.7 19.8 19.6 3.4 3.5 6.9 7 10.4 10.6l29.8 29.8c6.2 6.2 9.4 12.5 9.4 18.7s-3.2 12.5-9.4 18.7c-3.1 3.1-6.2 6.3-9.3 9.4-9.3 9.4-18 18.3-27.6 26.8l-.5.5c-8.3 8.3-7 16.2-5 22.2.1.3.2.5.3.8 7.7 18.5 18.4 36.1 35.1 57.1 30 37 61.6 65.7 96.4 87.8 4.3 2.8 8.9 5 13.2 7.2 4 2 7.7 3.9 11 6 .4.2.7.4 1.1.6 3.3 1.7 6.5 2.5 9.7 2.5 8 0 13.2-5.1 14.9-6.8l37.4-37.4c5.8-5.8 12.1-8.9 18.3-8.9 7.6 0 13.8 4.7 17.7 8.9l60.3 60.2c12 12 11.9 25-.3 37.7-4.2 4.5-8.6 8.8-13.3 13.3-7 6.8-14.3 13.8-20.9 21.7-11.5 12.4-25.2 18.2-42.9 18.2-1.7 0-3.5-.1-5.2-.2-32.8-2.1-63.3-14.9-86.2-25.8-62.2-30.1-116.8-72.8-162.1-127-37.3-44.9-62.4-86.7-79-131.5-10.3-27.5-14.2-49.6-12.6-69.7z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-email" viewBox="0 0 512 512">
            <g>
                <path
                    d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45zm-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106h409.396zM30 384.894V127.125L159.638 256.08 30 384.894zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406H51.321zM482 384.894 352.362 256.08 482 127.125v257.769z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>


        <symbol id="icon-location-new" viewBox="0 0 32 32">
            <g transform="matrix(1.0799999999999996,0,0,1.0799999999999996,-1.2799600219726521,-1.2800400352477936)">
                <path
                    d="M16 2.01c-5.774 0-10.455 4.681-10.455 10.455 0 6.106 6.464 11.844 9.226 14.017a1.987 1.987 0 0 0 2.457 0c2.763-2.174 9.226-7.911 9.226-14.017C26.455 6.69 21.774 2.01 16 2.01zm0 14.32a4.043 4.043 0 1 1 0-8.086 4.043 4.043 0 0 1 0 8.086z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
                <path
                    d="M20.552 26.017a40.162 40.162 0 0 1-2.21 1.88c-.666.522-1.497.811-2.342.811s-1.676-.288-2.341-.811a40.136 40.136 0 0 1-2.211-1.88c-2.446.38-4.078 1.053-4.078 1.824 0 1.187 3.864 2.15 8.63 2.15s8.63-.962 8.63-2.15c0-.771-1.633-1.445-4.078-1.824z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-phone-new" viewBox="0 0 512 512">
            <g>
                <path
                    d="M256 0A256 256 0 0 0 74.98 437.02a256.023 256.023 0 0 0 339.794 19.808 41 41 0 0 0 3.542-61.14l-21.628-21.627 7.815-7.815a28.631 28.631 0 0 0 0-40.459l-55.353-55.353a28.631 28.631 0 0 0-40.46 0l-24.31 24.311c-23.57-17.825-49.3-43.554-67.124-67.123l24.31-24.311a28.63 28.63 0 0 0 0-40.46L186.214 107.5a28.631 28.631 0 0 0-40.459 0l-30.812 30.811A52.492 52.492 0 0 0 100 185.735C116.508 279.187 232.813 395.493 326.266 412a56.937 56.937 0 0 0 9.921.884 52.286 52.286 0 0 0 37.5-15.829l.369-.369 21.628 21.628a9 9 0 0 1-.777 13.421A221.657 221.657 0 0 1 256 480C132.486 480 32 379.514 32 256S132.486 32 256 32s224 100.486 224 224a222.1 222.1 0 0 1-20.681 94.143 16 16 0 0 0 29.03 13.465A256.054 256.054 0 0 0 256 0zm75.832 380.491c-37.755-6.67-84.478-34.835-124.982-75.34s-68.671-87.229-75.341-124.982a20.76 20.76 0 0 1 6.061-19.234l28.414-28.414 50.558 50.559-27.031 27.032a23.5 23.5 0 0 0-2.541 30.321c21.359 30.032 54.566 63.238 84.6 84.6a23.5 23.5 0 0 0 30.321-2.542l27.031-27.031 50.559 50.558-16.731 16.727-11.685 11.685a20.754 20.754 0 0 1-19.233 6.061z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-email-new" viewBox="0 0 100 100">
            <g transform="matrix(1.0899999999999994,0,0,1.0899999999999994,-4.499999999999979,-4.499999999999979)">
                <path
                    d="M87 24H25c-4.4 0-8 3.6-8 8v3c0 1.1.9 2 2 2s2-.9 2-2v-3c0-.4.1-.8.2-1.2L43.6 50 21.2 69.2c-.1-.4-.2-.8-.2-1.2v-3c0-1.1-.9-2-2-2s-2 .9-2 2v3c0 4.4 3.6 8 8 8h62c4.4 0 8-3.6 8-8V32c0-4.4-3.6-8-8-8zm-62.8 4.1c.2-.1.5-.1.8-.1h62c.3 0 .6 0 .8.1L57.3 54.2c-.8.6-1.8.6-2.6 0zM87 72H25c-.3 0-.6 0-.8-.1l22.5-19.3 5.4 4.7c1.1 1 2.5 1.5 3.9 1.5s2.8-.5 3.9-1.5l5.4-4.7 22.5 19.3c-.2.1-.5.1-.8.1zm4-4c0 .4-.1.8-.2 1.2L68.4 50l22.4-19.2c.1.4.2.8.2 1.2zM11 45c0-1.1.9-2 2-2h12c1.1 0 2 .9 2 2s-.9 2-2 2H13c-1.1 0-2-.9-2-2zm14 12H7c-1.1 0-2-.9-2-2s.9-2 2-2h18c1.1 0 2 .9 2 2s-.9 2-2 2z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-location-two" viewBox="0 0 511.999 511.999">
            <g>
                <path
                    d="M409.124 63.426C368.224 22.525 313.843 0 256.001 0S143.777 22.525 102.877 63.426c-40.901 40.902-63.426 95.282-63.426 153.123 0 117.012 110.638 214.337 170.077 266.623 8.26 7.266 15.393 13.541 21.076 18.849 7.12 6.651 16.259 9.977 25.396 9.977 9.139 0 18.276-3.326 25.397-9.977 5.683-5.309 12.816-11.583 21.076-18.849 59.439-52.287 170.077-149.611 170.077-266.623-.001-57.841-22.525-112.221-63.426-153.123zM282.663 460.654c-8.441 7.425-15.73 13.838-21.74 19.451-2.761 2.577-7.085 2.578-9.847 0-6.009-5.615-13.299-12.027-21.74-19.452-55.88-49.155-159.895-140.654-159.895-244.103 0-102.868 83.689-186.557 186.558-186.557 102.868 0 186.557 83.689 186.557 186.557.001 103.449-104.013 194.948-159.893 244.104z"
                    fill="currentColor" opacity="1" data-original="#000000"></path>
                <path
                    d="M256.001 112.938c-52.621 0-95.431 42.809-95.431 95.43s42.81 95.43 95.431 95.43 95.43-42.809 95.43-95.43-42.809-95.43-95.43-95.43zm0 160.867c-36.083 0-65.439-29.356-65.439-65.438s29.356-65.438 65.439-65.438 65.438 29.356 65.438 65.438-29.355 65.438-65.438 65.438z"
                    fill="currentColor" opacity="1" data-original="#000000"></path>
            </g>
        </symbol>


        <symbol id="icon-downarrow" viewBox="0 0 24 24">
            <g transform="matrix(1.4400000000000004,0,0,1.4400000000000004,-5.283970937728876,-5.280000000000008)">
                <path fill="currentColor" fill-rule="evenodd"
                    d="M20.03 7.72a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 0 1 1.06 0Z"
                    clip-rule="evenodd" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-thinarrow" viewBox="0 0 24 24">
            <g>
                <path
                    d="M31 50.979a1.916 1.916 0 0 1-1.049-.28c-.929-.572-1.212-1.814-.653-2.742.047-.082 5.886-9.826 17.032-15.958H3c-1.103 0-2-.897-2-2s.897-2 2-2h43.33c-11.084-6.097-16.989-15.884-17.047-15.982-.547-.934-.244-2.177.689-2.73.946-.561 2.192-.236 2.757.715.909 1.45 9.433 14.449 24.722 18.046C58.366 28.273 59 29.074 59 30s-.63 1.729-1.532 1.948c-15.354 3.61-23.849 16.626-24.767 18.099-.36.577-1.025.919-1.7.932z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>

        <symbol id="icon-scrolldown" viewBox="0 0 50 50">
            <g transform="matrix(1.2200000000000004,0,0,1.2200000000000004,-5.500000000000014,-5.500000000000014)">
                <path
                    d="M25 45a14 14 0 0 0 14-14V19a14 14 0 0 0-28 0v12a14 14 0 0 0 14 14zM13 19a12 12 0 0 1 24 0v12a12 12 0 0 1-24 0z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
                <path
                    d="M24 24.5h.09l.2.21a1 1 0 0 0 1.42 0l.2-.21H26v-.09l5.71-5.7-1.42-1.42-4.29 4.3V11h-2v10.59l-4.29-4.3-1.42 1.42 5.71 5.7z"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>


        <symbol id="icon-youtube" viewBox="0 0 682.667 682">
            <g transform="matrix(1.04,0,0,1.04,7.200025634765609,106.28124019622805)">
                <path
                    d="M626.813 64.035c-7.375-27.418-28.993-49.031-56.407-56.414C520.324-6.082 319.992-6.082 319.992-6.082s-200.324 0-250.406 13.184c-26.887 7.375-49.031 29.52-56.406 56.933C0 114.113 0 217.97 0 217.97s0 104.379 13.18 153.933c7.382 27.414 28.992 49.028 56.41 56.41C120.195 442.02 320 442.02 320 442.02s200.324 0 250.406-13.184c27.418-7.379 49.032-28.992 56.414-56.406 13.176-50.082 13.176-153.934 13.176-153.934s.527-104.383-13.183-154.46zM256.21 313.915V122.022l166.586 95.946zm0 0"
                    fill="currentColor" opacity="1" data-original="#000000" class=""></path>
            </g>
        </symbol>
    </svg>

    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-5">
                    <div class="logo d-block">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
							<?php the_custom_logo(); ?>
						</a>
                    </div>
                </div>

                <div class="col-lg-8 col-7">
                    <div class="d-flex justify-content-end align-items-center top-right-section gap-5">
                        <div class="d-none d-lg-block d-md-block d-xl-block d-xxl-block social-wrapper">
                            <div class="social-icon d-flex align-items-center gap-3">
                                <a href="<?php echo get_field('facebook_link', 13); ?>"
                                    target="_blank" class="d-flex justify-content-center align-items-center facebook">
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
                                <a href="<?php echo get_field('twitter_link', 13); ?>" class="d-flex justify-content-center align-items-center" target="_blank">
                                    <svg class="svg-icon icon-twitter">
                                        <use xlink:href="#icon-twitter"></use>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="d-block d-lg-block d-md-block d-xl-block d-xxl-block btn-wrapper">
                            <a href="<?php echo get_field('book_table_link', 13); ?>"
                                class="btn custom-btn white-custom-btn" target="_blank"><?php echo get_field('book_table_text', 13); ?></a>
                        </div>

                        <div class="hamburger" id="hamburger"> <span></span> <span></span> <span></span> </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
       <?php wp_nav_menu(array('theme_location' => 'main_menu', 'menu_id' => false, 'container' => false)); ?>
    </nav>