<p><time datetime="<?php the_time('Y-m-d'); ?>">
        <?php the_time(get_option('date_format')); ?></time></p>

    <?php if (has_post_thumbnail()): ?>
        <?php the_post_thumbnail('thumbnail'); ?>
    <?php else: ?>
    <img src="images/Dammy Works 2.png" alt="制作のサムネイル2">
    <?php endif; ?>