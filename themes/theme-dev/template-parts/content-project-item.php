<div class="project-item">

    <div class="project-item-col">
        <div class="project-item-image">
            <?php if ($args['thumbnail_url']) : ?>
                <img
                    class="project-item-thumbnail"
                    src="<?php echo $args['thumbnail_url']; ?>"
                    alt="<?php echo $title . ' - ' . get_bloginfo(); ?>" />
            <?php else: ?>
                <div class="w-full h-full bg-[#581c87]"></div>
            <?php endif; ?>
        </div>

        <?php if (get_field('link')): ?>
            <a class="transition hover:scale-90 rounded-lg relative inline-flex justify-center items-center gap-2 text-sm font-semibold text-center text-white bg-purple-800 hover:bg-purple-900 -mt-8 ml-6 py-2 px-4 z-50" href="<?php echo get_field('link'); ?>" target="_blank" rel="noopener noreferrer">
                <svg class="w-4 h-4 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path d="M320 96C239.2 96 174.5 132.8 127.4 176.6C80.6 220.1 49.3 272 34.4 307.7C31.1 315.6 31.1 324.4 34.4 332.3C49.3 368 80.6 420 127.4 463.4C174.5 507.1 239.2 544 320 544C400.8 544 465.5 507.2 512.6 463.4C559.4 419.9 590.7 368 605.6 332.3C608.9 324.4 608.9 315.6 605.6 307.7C590.7 272 559.4 220 512.6 176.6C465.5 132.9 400.8 96 320 96zM176 320C176 240.5 240.5 176 320 176C399.5 176 464 240.5 464 320C464 399.5 399.5 464 320 464C240.5 464 176 399.5 176 320zM320 256C320 291.3 291.3 320 256 320C244.5 320 233.7 317 224.3 311.6C223.3 322.5 224.2 333.7 227.2 344.8C240.9 396 293.6 426.4 344.8 412.7C396 399 426.4 346.3 412.7 295.1C400.5 249.4 357.2 220.3 311.6 224.3C316.9 233.6 320 244.4 320 256z" />
                </svg>

                Visitar
            </a>
        <?php endif; ?>
    </div>

    <div class="project-item-col">
        <div class="project-item-content">
            <h3 class="project-item-title">
                <?php echo $args['title']; ?>
            </h3>

            <div class="project-item-tag">
                <?php foreach ($args['tags'] as $tag) : ?>
                    <div class="project-item-tag-item">
                        <p class="project-item-tag-title">
                            <?php echo $tag->name; ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($args['publication_date']) : ?>
                <p class="project-item-date">
                    <?php echo get_date_format($args['publication_date']); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>