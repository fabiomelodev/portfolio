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

			<!-- banner -->
			<section class="relative bg-black pt-32 lg:pt-60 pb-32 lg:pb-0">

				<div class="w-full h-full top-0 left-0 absolute z-10" style="background-image: linear-gradient(to right, #000 50%, transparent)"></div>

				<div class="w-1/2 h-full top-0 right-0 absolute" style="background-image: linear-gradient(to bottom, #130bbf, #c320df, #f0acda, #9d73f6)"></div>

				<div class="container relative flex flex-wrap z-10">

					<div class="w-full lg:w-8/12 pl-4 lg:pl-24">

						<h4 class="text-5xl font-light uppercase text-white mb-6">
							full-stack web developer
						</h4>

						<h1 class="text-[80px] lg:text-[140px] font-bold text-white mb-12" style="line-height:100%">
							Blog
						</h1>

						<p class="text-sm font-medium uppercase text-white -mt-6 lg:-mt-10">
							8 postagens publicado
						</p>
					</div>

					<div class="w-full lg:w-4/12 flex flex-col justify-between items-start pt-16 lg:pt-0 pl-4">

						<?php echo get_template_part('template-parts/content', 'banner-social-media'); ?>

						<?php if (get_field('general_curriculum', 'option')) : ?>
							<a class="transition hover:scale-90 rounded-full inline-flex justify-center items-center font-semibold text-center text-white py-4 px-8 bg-purple-900 hover:bg-purple-800" href="<?php echo get_field('general_curriculum', 'option') ?>">
								<span class="mr-2">
									<svg class="w-4 h-4 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
										<path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32V274.7l-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7V32zM64 352c-35.3 0-64 28.7-64 64v32c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V416c0-35.3-28.7-64-64-64H346.5l-45.3 45.3c-25 25-65.5 25-90.5 0L165.5 352H64zm368 56a24 24 0 1 1 0 48 24 24 0 1 1 0-48z"></path>
									</svg>
								</span>

								Baixe meu curriculo
							</a>
						<?php endif; ?>
					</div>
				</div>
			</section>
			<!-- end banner -->

			<!-- blog -->
			<section class="relative bg-black lg:pt-48" id="blog">

				<div class="w-full h-full top-0 left-0 absolute z-10" style="background-image: linear-gradient(to right, #000 50%, transparent)"></div>

				<div class="w-1/2 h-full top-0 right-0 absolute" style="background-image: linear-gradient(to bottom, #9d73f6, #f0acda)"></div>

				<div class="w-1/2 h-52 bottom-0 right-0 absolute" style="background-image: linear-gradient(to top, #000, transparent)"></div>

				<div class="container relative grid grid-cols-2 grid-rows-2 gap-4 z-10">

					<!-- loop -->
					<?php
					$args = array(
						'posts_per_page' => 4,
						'post_type'      => 'post',
						'category_name'  => 'blog',
						'order'          => 'DESC'
					);

					$blog = new WP_Query($args);

					if ($blog->have_posts()) :
						while ($blog->have_posts()) : $blog->the_post();
					?>
							<a
								class="col-span-2 lg:col-span-1 row-span-2 pb-12"
								href="<?php the_permalink() ?>">
								<div class="w-full h-[250px] shadow-lg rounded-3xl overflow-hidden bg-[#581c87] mb-6">
									<?php
									the_post_thumbnail('post_thumbnail', array(
										'class' => 'w-full h-full object-cover',
										'alt'   => get_the_title() . ' - Fabio Melo DEV'
									));
									?>
								</div>

								<div>
									<h4 class="text-4xl font-bold text-white mb-6">
										<?php the_title() ?>
									</h4>

									<p class="text-lg font-light text-white mb-6">
										<?php echo $post->post_excerpt; ?>
									</p>

									<p class="text-2xl font-medium hover:underline text-purple-500">
										Ler mais >>
									</p>
								</div>
							</a>
					<?php
						endwhile;
					endif;

					wp_reset_query();
					?>
					<!-- end loop -->
				</div>
			</section>
			<!-- end blog -->
		<?php endwhile; ?>

	</main><!-- #main -->
</div><!-- #primary -->

<?php

get_footer();
