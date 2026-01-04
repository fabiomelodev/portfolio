<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Evolutap
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body <?php body_class(); ?>>

    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', ''); ?></a>

        <!-- <header class="relative bg-purple-800 py-4" x-data="{ open: false }">

            <div class="container">

                <nav class="flex justify-between">

                    <div>
                        <php if (get_theme_mod('wp_bootstrap_starter_logo')) : ?>
                            <a href="<php echo esc_url(home_url('/')); ?>">
                                <img src="<php echo esc_url(get_theme_mod('wp_bootstrap_starter_logo')); ?>" alt="<php echo esc_url(get_theme_mod('wp_bootstrap_starter_logo')); ?>">
                            </a>
                        <php else : ?>
                            <a class="site-title" href="<php echo esc_url(home_url('/')); ?>"><php esc_url(bloginfo('name')); ?></a>
                        <php endif; ?>
                    </div>

                    <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#main-nav" aria-controls="" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="l-navbar__hamburger"></span>
                    </button>

                    <button class="w-8 h-8 top-1/2 right-4 -translate-y-1/2 absolute flex lg:hidden justify-center items-center" x-on:click="open = true">
                        <svg class="w-6 h-6 fill-white" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512">
                            <path d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z" />
                        </svg>
                    </button>

                    <div class="hidden lg:block">

                        <php
                        wp_nav_menu(array(
                            'theme_location'  => 'primary',
                            'container'       => 'div',
                            'container_id'    => 'main-nav',
                            'container_class' => 'flex-1 flex justify-end',
                            'menu_id'         => false,
                            'menu_class'      => 'w-full flex justify-end',
                            'depth'           => 3,
                            'fallback_cb'     => 'wp_bootstrap_navwalker::fallback',
                            'walker'          => new wp_bootstrap_navwalker()
                        ));
                        ?>
                    </div>

                    <div class="w-full h-screen top-0 right-0 absolute lg:hidden bg-purple-500/80 pt-24" x-cloak x-show="open" x-transition:enter="transition duration-500" x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition duration-500" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full">

                        <button class="w-12 h-12 top-2 right-2 absolute flex justify-center items-center text-xl bg-white" x-on:click="open = false">
                            <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
                                <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                            </svg>
                        </button>

                        <php
                        wp_nav_menu(array(
                            'theme_location'  => 'primary',
                            'container'       => 'div',
                            'container_id'    => 'main-nav',
                            'container_class' => 'flex-1 flex justify-end',
                            'menu_id'         => false,
                            'menu_class'      => 'w-full flex flex-col lg:flex-row justify-end',
                            'depth'           => 3,
                            'fallback_cb'     => 'wp_bootstrap_navwalker::fallback',
                            'walker'          => new wp_bootstrap_navwalker()
                        ));
                        ?>
                    </div>
                </nav>
            </div>
        </header> -->

        <header class="w-full top-0 left-0 absolute z-50 p-4" x-data="{ mobileMenu: false }" x-init="function() {
    if(window.screen.width > 991) {
        mobileMenu = true;
    } else {
        mobileMenu = false;
    }
}">

            <div class="w-12 h-12 rounded-full hidden justify-center items-center bg-purple-900 p-3" x-on:click="mobileMenu = true">
                <svg class="w-6 h-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                    <path d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z"></path>
                </svg>
            </div>

            <nav class="container">

                <div class="w-full h-screen lg:h-[unset] top-0 left-0 border border-[#2e2351] lg:rounded-full overflow-hidden absolute lg:relative flex bg-black/90 lg:bg-black/50" x-show="mobileMenu" x-transition:enter="transition duration-500" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition duration-500" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">

                    <div class="w-12 h-12 top-4 left-4 rounded-full absolute flex lg:hidden justify-center items-center bg-purple-900 p-3" x-on:click="mobileMenu = false">
                        <svg class="w-6 h-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"></path>
                        </svg>
                    </div>

                    <div class="w-2/12 hidden lg:flex items-center pl-6">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <!-- <php if(get_theme_mod('wp_bootstrap_starter_logo')) : ?> -->
                            <img
                                class="w-full h-full object-cover"
                                src="<?php echo get_template_directory_uri() ?>/resources/images/logo.jpg"
                                alt="Logo - Fabio Melo Dev">
                            <!-- <php endif; ?> -->
                        </a>
                    </div>

                    <div class="w-full lg:w-8/12 flex justify-center lg:justify-start items-center lg:pl-8">

                        <ul class="lg:flex">
                            <li>
                                <a class="nav-link <?php echo $_SERVER['REQUEST_URI'] == '/' ? 'is-active' : '' ?>" href="<?php echo get_home_url(null, '/'); ?>">
                                    Home
                                </a>
                            </li>

                            <li>
                                <a class="nav-link <?php echo $_SERVER['REQUEST_URI'] == '/cases/' ? 'is-active' : '' ?>" href="<?php echo get_home_url(null, '/cases'); ?>">
                                    Cases
                                </a>
                            </li>

                            <li>
                                <a class="nav-link <?php echo $_SERVER['REQUEST_URI'] == '/blog/' ? 'is-active' : '' ?>" href="<?php echo get_home_url(null, '/blog'); ?>">
                                    Blog
                                </a>
                            </li>

                            <li>
                                <a class="nav-link <?php echo $_SERVER['REQUEST_URI'] == '/contato/' ? 'is-active' : '' ?>" href="<?php echo get_home_url(null, '/contato'); ?>">
                                    Contato
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="w-2/12 hidden lg:flex justify-end py-2 pr-2">
                        <a
                            class="transition hover:scale-90 rounded-full inline-flex justify-center items-center font-semibold text-center text-white py-4 px-8 w-56 bg-purple-900 hover:bg-purple-800"
                            href="<?php echo get_field('general_whatsapp', 'option') ?>"
                            target="_blank"
                            rel="noreferrer noopener">
                            <svg class="w-6 h-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
                            </svg>

                            <span class="ml-2">
                                Whatsapp
                            </span>
                        </a>
                    </div>
                </div>
            </nav>
        </header>

        <div> <!-- #content -->