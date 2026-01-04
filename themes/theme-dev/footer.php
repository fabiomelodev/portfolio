<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Evoluta
 */

?>

</div><!-- #content -->

</div><!-- #page -->

<section
    class="relative bg-black -mt-1 lg:mt-0 <?php echo $_SERVER['REQUEST_URI'] == '/contato/' ? 'pt-32 lg:pt-48' : 'py-24' ?>"
    style="background-image: linear-gradient(to bottom, #000, #76094a, #000)">

    <div class="bottom-0 left-0 absolute">
        <img
            src="<?php echo get_template_directory_uri() ?>/resources/images/contact-detail.png"
            alt="Contact Detail - Fabio Melo Dev">
    </div>

    <div class="container relative flex flex-wrap justify-center">

        <div class="w-full flex justify-center">
            <h2
                class="text-[80px] lg:text-[140px] font-bold text-white mb-12 lg:mb-20"
                style="line-height:80%">
                Entre em <br>
                contato
            </h2>
        </div>

        <div class="w-full lg:w-6/12">
            <?php echo do_shortcode('[contact-form-7 id="b0c3ff3" title="Contato"]'); ?>
        </div>
    </div>
</section>

<!-- footer -->
<footer class="relative bg-black pt-28">

    <div class="top-0 left-12 absolute">
        <img
            src="<?php echo get_template_directory_uri() ?>/resources/images/footer-x.png"
            alt="Footer Detail - Fabio Melo Dev">
    </div>

    <div class="container flex flex-wrap">

        <div class="w-full lg:w-7/12">
            <h2
                class="text-[80px] lg:text-[140px] font-bold text-white mb-12 lg:mb-20"
                style="line-height:80%">
                Me siga
            </h2>

            <div>
                <img
                    src="<?php echo get_template_directory_uri() ?>/resources/images/footer-line.png"
                    alt="Footer Detail - Fabio Melo Dev">
            </div>
        </div>

        <div class="w-full lg:w-5/12 flex justify-center lg:justify-end lg:items-end mt-6 lg:mt-0">

            <div class="grid grid-cols-2 gap-8 lg:pl-32">

                <?php if (get_field('general_facebook', 'option')) : ?>
                    <a
                        class="w-16 h-16 hover:scale-90 transition rounded-full flex justify-center items-center bg-purple-500 hover:bg-purple-600"
                        href="<?php echo get_field('general_facebook', 'option'); ?>"
                        target="_blank"
                        rel="noreferrer noopener'"
                        title="facebook">
                        <span class="text-[0px]">facebook</span>

                        <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"></path>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (get_field('general_instagram', 'option')) : ?>
                    <a
                        class="w-16 h-16 hover:scale-90 transition rounded-full flex justify-center items-center bg-purple-500 hover:bg-purple-600"
                        href="<?php echo get_field('general_instagram', 'option'); ?>"
                        target="_blank"
                        rel="noreferrer noopener'"
                        title="instagram">
                        <span class="text-[0px]">instagram</span>

                        <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (get_field('general_linkedin', 'option')) : ?>
                    <a
                        class="w-16 h-16 hover:scale-90 transition rounded-full flex justify-center items-center bg-purple-500 hover:bg-purple-600"
                        href="<?php echo get_field('general_linkedin', 'option'); ?>"
                        target="_blank"
                        rel="noreferrer noopener'"
                        title="linkedin">
                        <span class="text-[0px]">linkedin</span>

                        <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"></path>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (get_field('general_whatsapp', 'option')) : ?>
                    <a
                        class="w-16 h-16 hover:scale-90 transition rounded-full flex justify-center items-center bg-purple-500 hover:bg-purple-600"
                        href="<?php echo get_field('general_whatsapp', 'option'); ?>"
                        target="_blank"
                        rel="noreferrer noopener'"
                        title="whatsapp">
                        <span class="text-[0px]">whatsapp</span>

                        <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="w-full flex flex-wrap border-t border-purple-500 mt-20 pt-8 pb-4">

            <div class="w-full lg:w-4/12">
                <a
                    class="text-3xl font-medium text-white"
                    href="<?php echo get_home_url(null, '/'); ?>">
                    Fabio Melo Dev
                </a>
            </div>

            <div class="w-full lg:w-8/12 flex lg:justify-end mt-8 lg:mt-0">

                <ul class="lg:flex">
                    <li class="mb-6 lg:mb-0 lg:mx-6">
                        <a
                            class="text-lg font-normal hover:underline text-white"
                            href="<?php echo get_home_url(null, '/') ?>">
                            Home
                        </a>
                    </li>

                    <li class="mb-6 lg:mb-0 lg:mx-6">
                        <a
                            class="text-lg font-normal hover:underline text-white"
                            href="<?php echo get_home_url(null, '/cases') ?>">
                            Cases
                        </a>
                    </li>

                    <li class="mb-6 lg:mb-0 lg:mx-6">
                        <a
                            class="text-lg font-normal hover:underline text-white"
                            href="<?php echo get_home_url(null, '/blog') ?>">
                            Blog
                        </a>
                    </li>

                    <li class="mb-6 lg:mb-0 lg:mx-6">
                        <a
                            class="text-lg font-normal hover:underline text-white"
                            href="<?php echo get_home_url(null, '/contato') ?>">
                            Contato
                        </a>
                    </li>
                </ul>
            </div>

            <div class="w-full mt-12">
                <p class="text-sm font-semibold text-center text-white">
                    © <?php echo date('Y'); ?> <a class="hover:underline" href="<?php echo get_home_url(null, '/') ?>">Fabio Melo Dev</a>. Todos os direitos reservados
                </p>
            </div>
        </div>
    </div>
</footer>
<!-- end footer -->

<!-- tab bottom -->
<div class="w-full h-14 bottom-0 left-0 border-t border-black fixed flex lg:hidden justify-center items-center bg-white z-50">

    <ul class="tab-menu">
        <?php
        $links = [
            [
                'title' => 'Início',
                'icon'  => 'home',
                'link'  => ''
            ],

            // [
            //     'title' => 'Agências',
            //     'icon'  => 'marketing',
            //     'link'  => 'agencias'
            // ],

            [
                'title' => 'Cases',
                'icon'  => 'projects',
                'link'  => 'cases'
            ],

            [
                'title' => 'Blog',
                'icon'  => 'blog',
                'link'  => 'blog'
            ],

            [
                'title' => 'Contato',
                'icon'  => 'contact',
                'link'  => 'contato'
            ]
        ];
        ?>

        <?php foreach ($links as $link) : ?>
            <li class="<?php echo $wp->request == $link['link'] ? 'is-active' : '' ?> mx-4">
                <a
                    class="flex flex-col justify items-center text-xs font-medium text-center text-black mt-1"
                    href="<?php echo get_home_url(null, $link['link']); ?>">
                    <?php
                    $icons = [
                        'home'      => '<svg class="w-5 h-5 fill-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M575.8 255.5c0 18-15 32.1-32 32.1h-32l.7 160.2c0 2.7-.2 5.4-.5 8.1V472c0 22.1-17.9 40-40 40H456c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1H416 392c-22.1 0-40-17.9-40-40V448 384c0-17.7-14.3-32-32-32H256c-17.7 0-32 14.3-32 32v64 24c0 22.1-17.9 40-40 40H160 128.1c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2H104c-22.1 0-40-17.9-40-40V360c0-.9 0-1.9 .1-2.8V287.6H32c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg>',
                        'marketing' => '<svg class="w-5 h-5 fill-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M48 0C21.5 0 0 21.5 0 48V464c0 26.5 21.5 48 48 48h96V432c0-26.5 21.5-48 48-48s48 21.5 48 48v80h96c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48H48zM64 240c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16V240zm112-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H176c-8.8 0-16-7.2-16-16V240c0-8.8 7.2-16 16-16zm80 16c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H272c-8.8 0-16-7.2-16-16V240zM80 96h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16V112c0-8.8 7.2-16 16-16zm80 16c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H176c-8.8 0-16-7.2-16-16V112zM272 96h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H272c-8.8 0-16-7.2-16-16V112c0-8.8 7.2-16 16-16z"/></svg>',
                        'projects'  => '<svg class="w-5 h-5 fill-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M176 56V96H336V56c0-4.4-3.6-8-8-8H184c-4.4 0-8 3.6-8 8zM128 96V56c0-30.9 25.1-56 56-56H328c30.9 0 56 25.1 56 56V96v32V480H128V128 96zM64 96H96V480H64c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64zM448 480H416V96h32c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64z"/></svg>',
                        'blog'      => '<svg class="w-5 h-5 fill-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M446.6 222.7c-1.8-8-6.8-15.4-12.5-18.5-1.8-1-13-2.2-25-2.7-20.1-.9-22.3-1.3-28.7-5-10.1-5.9-12.8-12.3-12.9-29.5-.1-33-13.8-63.7-40.9-91.3-19.3-19.7-40.9-33-65.5-40.5-5.9-1.8-19.1-2.4-63.3-2.9-69.4-.8-84.8 .6-108.4 10C45.9 59.5 14.7 96.1 3.3 142.9 1.2 151.7 .7 165.8 .2 246.8c-.6 101.5 .1 116.4 6.4 136.5 15.6 49.6 59.9 86.3 104.4 94.3 14.8 2.7 197.3 3.3 216 .8 32.5-4.4 58-17.5 81.9-41.9 17.3-17.7 28.1-36.8 35.2-62.1 4.9-17.6 4.5-142.8 2.5-151.7zm-322.1-63.6c7.8-7.9 10-8.2 58.8-8.2 43.9 0 45.4 .1 51.8 3.4 9.3 4.7 13.4 11.3 13.4 21.9 0 9.5-3.8 16.2-12.3 21.6-4.6 2.9-7.3 3.1-50.3 3.3-26.5 .2-47.7-.4-50.8-1.2-16.6-4.7-22.8-28.5-10.6-40.8zm191.8 199.8l-14.9 2.4-77.5 .9c-68.1 .8-87.3-.4-90.9-2-7.1-3.1-13.8-11.7-14.9-19.4-1.1-7.3 2.6-17.3 8.2-22.4 7.1-6.4 10.2-6.6 97.3-6.7 89.6-.1 89.1-.1 97.6 7.8 12.1 11.3 9.5 31.2-4.9 39.4z"/></svg>',
                        'contact'   => '<svg class="w-5 h-5 fill-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M96 0C60.7 0 32 28.7 32 64V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H96zM208 288h64c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16H144c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80zm-32-96a64 64 0 1 1 128 0 64 64 0 1 1 -128 0zM512 80c0-8.8-7.2-16-16-16s-16 7.2-16 16v64c0 8.8 7.2 16 16 16s16-7.2 16-16V80zM496 192c-8.8 0-16 7.2-16 16v64c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm16 144c0-8.8-7.2-16-16-16s-16 7.2-16 16v64c0 8.8 7.2 16 16 16s16-7.2 16-16V336z"/></svg>'
                    ];

                    echo $icons[$link['icon']];

                    echo $link['title'];
                    ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<!-- end tab bottom -->


<?php wp_footer(); ?>

</body>

</html>