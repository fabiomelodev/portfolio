<section class="relative bg-black -mt-1 lg:mt-0 py-24 lg:py-32">

    <div class="container grid grid-cols-2 gap-4 lg:px-14">

        <div class="col-span-2">
            <h2 class="text-[80px] lg:text-[140px] font-bold text-white mb-12 lg:mb-20" style="line-height:80%">
                Skills
            </h2>
        </div>

        <?php
        $args = array(
            'posts_per_page' => -1,
            'post_type'      => 'skills',
            'order'          => 'DESC'
        );

        $skills = new WP_Query($args);
        ?>

        <div class="col-span-2 lg:col-span-1">

            <div>
                <h3 class="text-2xl font-bold text-white mb-6">
                    Front End
                </h3>
            </div>

            <!-- loop -->
            <?php
            if ($skills->have_posts()) :
                while ($skills->have_posts()) : $skills->the_post();
                    if (get_field('tipo') == 'Front') :
            ?>
                        <div class="flex flex-col lg:flex-row mb-4 last:mb-0">
                            <div class="w-32 mb-4 lg:mb-0">
                                <p class="text-2xl font-normal text-white">
                                    <?php the_title() ?>
                                </p>
                            </div>

                            <div class="flex-1 flex items-center relative">
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>

                                <div class="w-full h-full top-0 left-0 absolute flex items-center">
                                    <?php for ($i = 0; $i < (int) get_field('level'); $i++) : ?>
                                        <div class="w-4 h-4 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
            <?php
                    endif;
                endwhile;
            endif;
            ?>
            <!-- end loop -->
        </div>

        <div class="col-span-2 lg:col-span-1">

            <div>
                <h3 class="text-2xl font-bold text-white mb-6">
                    Back End
                </h3>
            </div>

            <!-- loop -->
            <?php
            if ($skills->have_posts()) :
                while ($skills->have_posts()) : $skills->the_post();
                    if (get_field('tipo') == 'Back') :
            ?>
                        <div class="flex flex-col lg:flex-row mb-4 last:mb-0">
                            <div class="w-32 mb-4 lg:mb-0">
                                <p class="text-2xl font-normal text-white">
                                    <?php the_title() ?>
                                </p>
                            </div>

                            <div class="flex-1 flex items-center relative">
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                <div class="w-4 h-4 opacity-50 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>

                                <div class="w-full h-full top-0 left-0 absolute flex items-center">
                                    <?php for ($i = 0; $i < (int) get_field('level'); $i++) : ?>
                                        <div class="w-4 h-4 rounded-full bg-[#B11DB1] mr-2 last:mr-0"></div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
            <?php
                    endif;
                endwhile;
            endif;
            ?>
            <!-- end loop -->
        </div>
    </div>
</section>