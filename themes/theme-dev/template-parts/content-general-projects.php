<section class="bg-black -mt-1 lg:mt-0 py-48" style="background-image: linear-gradient(to bottom, #000, #130bbf, #000, #c320df, transparent)">

    <div class="container lg:px-32">

        <div class="w-full mb-10">
            <h2 class="text-[80px] lg:text-[140px] font-bold text-white mb-12 lg:mb-20 lg:text-right" style="line-height:80%">
                Cases
            </h2>
        </div>

        <!-- loop -->
        <?php
        $args = array(
            'posts_per_page' => 4,
            'post_type'      => 'post',
            'category_name'  => 'projeto',
            'order'          => 'DESC'
        );

        $projects = new WP_Query($args);

        if ($projects->have_posts()) :
            while ($projects->have_posts()) : $projects->the_post();
                $link = get_permalink();
                $thumbnail_url = get_the_post_thumbnail_url();
                $title = get_the_title();
                $tags = get_the_tags(get_the_ID());
                $publication_date = get_field('data_de_publicacao');

                echo get_template_part('template-parts/content', 'project-item', get_project_item_setting($link, $thumbnail_url, $title, $tags, $publication_date));
            endwhile;
        endif;

        wp_reset_query();
        ?>
        <!-- end loop -->

        <div class="flex justify-center">
            <a class="transition hover:scale-90 rounded-full inline-flex justify-center items-center font-semibold text-center text-white py-4 px-8 bg-purple-800 hover:bg-purple-900" href="<?php echo get_home_url(null, 'cases'); ?>">
                Ver todos
            </a>
        </div>
    </div>
</section>