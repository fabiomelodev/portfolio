<section class="relative bg-black pt-24 lg:pt-48">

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

        <div class="lg:pr-32">
            <h2 class="text-[80px] lg:text-[140px] font-bold text-white mb-12 lg:mb-20 lg:-translate-x-32" style="line-height:80%">
                Sobre <br>
                mim
            </h2>

            <span class="block text-lg font-light text-white mb-10">
                <?php echo get_field('sobre') ?>
            </span>

            <a
                class="transition hover:scale-90 rounded-full inline-flex justify-center items-center font-semibold text-center text-white py-4 px-8 bg-purple-900 hover:bg-purple-800"
                href="<?php echo get_field('general_whatsapp', 'option') ?>">
                Entre em contato
            </a>
        </div>
    </div>
</section>