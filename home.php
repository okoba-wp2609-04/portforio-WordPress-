<?php get_header(); ?>

    <main class="innerWrap">

        <h1><img src="images/Logo_sub.png" alt="ロゴ画像"></h1>

        <div class="worksHeading">
            <h2 class="heading">works</h2>
            <p class="headingText">新着順に掲載しています。</p>
        </div>

        <?php if(have_posts()):?>
        
        <!-- 最新の投稿 -->
        <div class="newWorks">

         <?php while(have_posts()): the_post(); ?>

             <?php if ( $wp_query -> current_post === 0 ): ?>

            <a href="<?php the_permalink(); ?>">
                <?php if(has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('full'); ?>
                 <?php else: ?>
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/スクリーンショット 2026-12-01 200554.png" alt="最新の制作のサムネイル">
                <?php endif; ?>
            </a>
            <div class="newworksDetail">
                <p class="newworksDate"><time datetime="<?php the_time('Y-m-d'); ?>">
                    <?php the_time(get_option('date_format')); ?></time></p>

                <h3>
                <?php 
                $args = array(
                    'post_type' => 'post', //カスタム投稿ならスラッグ名に変更
                    'posts_per_page' => 1,
                    'post_status' => 'publish',
                );
                $the_query = new WP_Query($args);

                if($the_query -> have_posts()):
                 while($the_query -> have_posts()): $the_query -> the_post();
                    $post = SCF::get('works-title');

                    if ( ! empty($post) ) {
                        echo esc_html($post);
                    }

                 endwhile;

                wp_reset_postdata();
            
                endif;
                ?>

                </h3>

                                
                <p class="tag">アプリ</p>

                
            </div>
        </div>




        <!-- WorksCardについて -->

                <?php if ( $wp_query->post_count > 1 ): ?>

        <div class="recentlyWorks">

                <?php endif; ?>

             <?php elseif ($wp_query->current_post <= 3): ?>





            <!-- ?php 
                $card = array(
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'offset' => 1,
                    'post_status' => 'publish',
                );

                $second_query = new WP_Query($card);
                
                
                if($second_query -> have_posts()):

                    while($second_query -> have_posts()): $second_query -> the_post();
                ? -->

                <div class="worksCard">


            <?php                
                get_template_part('parts' , 'workscard');

                ?>

                          
                
            </div>

             <?php endif; ?>
         <?php endwhile; ?>
            

            <?php wp_reset_postdata(); ?>

              
         
        

        <?php if ( $wp_query->post_count > 1 ) : ?>        
        </div>
        <?php endif; ?>

        <?php endif; ?>



       

        <a href="#"><p class="accentButton moreButton">さらに見る</p></a>

    </main>

    
    <?php get_footer(); ?>