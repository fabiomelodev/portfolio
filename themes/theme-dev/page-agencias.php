<?php

/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Theme Dev
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php while (have_posts()) : the_post(); ?>

            <!-- about -->
            <section class="relative bg-black pt-40 lg:pt-48">

                <div class="w-full h-full top-0 left-0 absolute z-10" style="background-image: linear-gradient(to right, #000 50%, transparent)"></div>

                <div class="w-1/2 h-full top-0 right-0 absolute" style="background-image: linear-gradient(to bottom, #9d73f6, #f0acda)"></div>

                <div class="w-1/2 h-52 bottom-0 right-0 absolute" style="background-image: linear-gradient(to top, #000, transparent)"></div>

                <div class="container relative grid lg:grid-cols-2 gap-4 z-10">

                    <div class="hidden lg:flex justify-end pr-10">
                        <div class="w-[500px] h-[500px] shadow-lg rounded-full relative">
                            <img
                                class="w-full h-full object-cover"
                                src="<?php echo get_template_directory_uri() ?>/resources/images/about-image.png"
                                alt="Sobre - Fabio Melo Dev">

                            <img
                                class="w-28 h-28 bottom-0 left-0 absolute"
                                src="<?php echo get_template_directory_uri() ?>/resources/images/about-detail-image.png"
                                alt="Sobre - Fabio Melo Dev">
                        </div>
                    </div>

                    <div>
                        <h1
                            class="text-[80px] lg:text-[134px] font-bold text-white mb-12 lg:mb-20 lg:-translate-x-32"
                            style="line-height:100%">
                            Área para <br>
                            agências
                        </h1>
                    </div>
                </div>
            </section>
            <!-- end about -->

            <!-- marketing -->
            <section class="bg-black py-12">

                <div class="container lg:px-14">

                    <div class="w-full">

                        <h3 class="text-4xl lg:text-5xl font-bold text-center uppercase text-white mb-10">
                            Você é dono de <br />
                            agência de marketing digital?
                        </h3>

                        <p class="text-lg font-normal text-center text-white mb-4">
                            Tem recebido demanda de desenvolvimento de sites e não tem programador de confiança?

                            <br />
                            <br />

                            Contrate meu serviço de desenvolvimento de sites. Disponibilizo ambiente <br />
                            para homologação e suporte via Whatsapp e e-mail. Não se limite o crescimento <br />
                            da sua empresa por falta de um profissional de um programador.
                        </p>

                        <div class="grid lg:grid-cols-3 gap-y-8 lg:gap-y-0 mt-20 lg:px-32">

                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M392.8 1.2c-17-4.9-34.7 5-39.6 22l-128 448c-4.9 17 5 34.7 22 39.6s34.7-5 39.6-22l128-448c4.9-17-5-34.7-22-39.6zm80.6 120.1c-12.5 12.5-12.5 32.8 0 45.3L562.7 256l-89.4 89.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l112-112c12.5-12.5 12.5-32.8 0-45.3l-112-112c-12.5-12.5-32.8-12.5-45.3 0zm-306.7 0c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3l112 112c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256l89.4-89.4c12.5-12.5 12.5-32.8 0-45.3z" />
                                </svg>

                                <p
                                    class="text-lg font-medium text-center text-white mt-6"
                                    style="line-height:100%">
                                    Desenvolvimento <br />
                                    profissional
                                </p>
                            </div>

                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M352 256c0 22.2-1.2 43.6-3.3 64H163.3c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64H348.7c2.2 20.4 3.3 41.8 3.3 64zm28.8-64H503.9c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64H380.8c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32H376.7c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0H167.7c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0H18.6C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192H131.2c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64H8.1C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6H344.3c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352H135.3zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6H493.4z" />
                                </svg>

                                <p
                                    class="text-lg font-medium text-center text-white mt-6"
                                    style="line-height:100%">
                                    Ambiente para <br />
                                    homologação
                                </p>
                            </div>

                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M96 0C60.7 0 32 28.7 32 64V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H96zM208 288h64c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16H144c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80zm-32-96a64 64 0 1 1 128 0 64 64 0 1 1 -128 0zM512 80c0-8.8-7.2-16-16-16s-16 7.2-16 16v64c0 8.8 7.2 16 16 16s16-7.2 16-16V80zM496 192c-8.8 0-16 7.2-16 16v64c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm16 144c0-8.8-7.2-16-16-16s-16 7.2-16 16v64c0 8.8 7.2 16 16 16s16-7.2 16-16V336z" />
                                </svg>

                                <p
                                    class="text-lg font-medium text-center text-white mt-6"
                                    style="line-height:100%">
                                    Suporte via <br />
                                    Whatsapp e email
                                </p>
                            </div>
                        </div>

                        <div class="w-80 h-0.5 bg-white my-20 mx-auto"></div>

                        <?php if (get_field('general_mostrar_planos', 'option') == 'Sim') : ?>
                            <h3 class="text-2xl lg:text-4xl font-bold text-center uppercase text-white">
                                Conheça meus planos
                            </h3>

                            <div class="grid lg:grid-cols-3 gap-4 mt-10 lg:mt-32 lg:px-10">

                                <?php
                                $plans = [
                                    [
                                        'title' => 'Plano faixa roxa',
                                        'value' => '400,00',
                                        'text'  => 'Olá, quero conhecer melhor o plano faixa roxa',
                                        'belt'  => 'roxa',
                                        'items' => [
                                            [
                                                'title'       => '20 horas mensal',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Site em Wordpress',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Conteúdos dinâmico',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Tutorial do painel de controle',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Ambiente em homologação',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Suporte via Whatsapp e E-mail',
                                                'description' => 'Suporte por 8x5'
                                            ]
                                        ]
                                    ],

                                    [
                                        'title' => 'Plano faixa preta',
                                        'value' => '800,00',
                                        'text'  => 'Olá, quero conhecer melhor o plano faixa preta',
                                        'belt'  => 'preta',
                                        'items' => [
                                            [
                                                'title'       => '40 horas mensal',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Site em Wordpress',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Conteúdos dinâmico',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Tutorial do painel de controle',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Ambiente em homologação',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Suporte via Whatsapp e E-mail',
                                                'description' => 'Suporte por 8x5'
                                            ]
                                        ]
                                    ],

                                    [
                                        'title' => 'Plano faixa marrom',
                                        'value' => '600,00',
                                        'text'  => 'Olá, quero conhecer melhor o plano faixa marrom',
                                        'belt'  => 'marrom',
                                        'items' => [
                                            [
                                                'title'       => '30 horas mensal',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Site em Wordpress',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Conteúdos dinâmico',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Tutorial do painel de controle',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Ambiente em homologação',
                                                'description' => ''
                                            ],

                                            [
                                                'title'       => 'Suporte via Whatsapp e E-mail',
                                                'description' => 'Suporte por 8x5'
                                            ]
                                        ]
                                    ],
                                ]
                                ?>

                                <?php
                                $args = array(
                                    'posts_per_page' => 3,
                                    'post_type'      => 'plans',
                                    'order'          => 'ASC'
                                );

                                $plans = new WP_Query($args);

                                $key = 0;

                                if ($plans->have_posts()) :
                                    while ($plans->have_posts()) : $plans->the_post();
                                        $key++;
                                ?>
                                        <div class="lg:even:scale-[1.2] border-2 border-white rounded-3xl overflow-hidden relative even:bg-purple-900 even:z-10 py-6 px-6 last:pl-10 first:pr-10">

                                            <!--
													$backgrounds = [
														'roxa'   => '#A00CDD',
														'marrom' => '#5C380B',
														'preta'  => '#000000'
													];
												-->

                                            <div class="w-[100px] top-3 -right-7 rotate-45 absolute"
                                                style="background-color: <?php echo get_field('cor') ?>">
                                                <p class="text-xs font-bold text-center uppercase text-white">
                                                    <?php echo get_field('faixa') ?>
                                                </p>
                                            </div>

                                            <h3 class="text-2xl font-bold text-center uppercase text-white mb-6">
                                                <?php the_title() ?>
                                            </h3>

                                            <ul>
                                                <?php foreach (get_field('itens') as $item) : ?>
                                                    <li
                                                        class="border-b last:border-0 border-white font-normal text-white py-3"
                                                        style="line-height:100%">
                                                        <?php echo $item['item']; ?> <br />
                                                        <?php if ($item['descricao'] != '') : ?>
                                                            <span class="text-xs font-bold">
                                                                <?php echo $item['descricao']; ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>

                                            <div class="mt-4 mb-8">
                                                <p class="text-4xl font-bold text-center text-white">
                                                    R$ <?php echo get_field('valor') ?>
                                                </p>
                                            </div>

                                            <div class="flex justify-center mt-4">
                                                <a
                                                    class="transition hover:scale-90 rounded-full inline-flex justify-center items-center font-semibold text-center py-4 px-8 <?php echo $key % 2 == 0 ? 'text-purple-900 bg-white' : 'text-white bg-purple-900 hover:bg-purple-800'; ?>"
                                                    href="https://wa.me/5511999975915?text=<?php echo get_field('whatsapp_mensagem') ?>"
                                                    target="_blank"
                                                    rel="noreferrer noopener">
                                                    Saber mais
                                                </a>
                                            </div>
                                        </div>
                                <?php
                                    endwhile;
                                endif;

                                wp_reset_query();
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            <!-- end marketing -->
        <?php endwhile; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php

get_footer();
