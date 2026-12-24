<?php get_header(); ?>


    <main class="innerWrap">
        <h1 class="heading">WORKS-detail-</h1>

        <div class="detailMain">

            <?php if(have_posts()): while(have_posts()): the_post(); ?>

            <?php if(has_post_thumbnail()): ?>
            <!-- <img src="images/スクリーンショット 2026-12-01 200554.png" alt="作品のサムネイル写真"> -->
             <?php the_post_thumbnail('medium');
                else: ?>
                <p>画像準備中</p>
             <?php endif; ?>

            <?php get_template_part('parts' , 'worksdetail'); ?>

            <?php
                  endwhile;
                endif; ?>

        </div>

        <p class="worksBackBtn">他の制作作品も見る
        <a class="listButton" href="works.html"></a>
        </p>


    </main>

    <?php get_footer(); ?>