<section class="-mt-1 lg:mt-0" style="background-image: linear-gradient(to bottom, #000, #07042d, #000)">

    <div class="container grid lg:grid-cols-2 test:grid-rows-2 gap-4">

        <div class="col-span-2">
            <h2 class="text-[80px] lg:text-[140px] font-bold text-white mb-12 lg:mb-20" style="line-height:80%">
                Blog
            </h2>
        </div>

        <div class="flex items-end pb-8">
            <a
                class="transition hover:scale-90 rounded-full inline-flex justify-center items-center font-semibold text-center text-white py-4 px-8 bg-purple-800 hover:bg-purple-900"
                href="<?php echo get_home_url(null, '/blog') ?>">
                Ver todos
            </a>
        </div>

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