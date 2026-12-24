<?php get_header(); ?>

    <main>
        <div class="hero">
            <h1><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Logo.png" alt="ロゴ画像"></h1>
        </div>

        <div class="mainContents innerWrap">
            <div class="works">
                <h2 class="heading">pickup works</h2>
                <div class="worksDetail">
                    <a href="worksDetail.html">
                        <?php 
                        $pickup_post = SCF::get('pickup-works');
                        var_dump($pickup_post); //投稿IDが入っている

                        $post_id = 0; // 投稿ID未取得の場合


                        // 配列で、かつ中身が空じゃないなら、先頭の1件を整数（ID）として取り出す
                        if(is_array($pickup_post) && ! empty($pickup_post)) {
                        $post_id = (int) reset($pickup_post);
                        }
                        ?>
                    </a>
                    
                    
                </div>
                
                <a href="worksDetail.html">
                        <p class="detailLink">この作品について</p>
                    </a>

                <a href="<?php echo esc_url(home_url('/')); ?>works/"><p class="mainButton">more works</p></a>
            </div>

            <div class="mainRight">
                <div class="profile">
                    <h2 class="heading">profile</h2>
                    <figure>
                        
                        <img src="images/69.png" alt="プロフィール画像">
                        
                        <figcaption>Web制作を勉強中です。</figcaption>
                    </figure>
                    <a href="<?php echo esc_url(home_url('/')); ?>profile/"><p class="mainButton">about me</p></a>
                </div>
                <div class="contact">
                    <h2 class="heading">contact...</h2>
                    <a href="<?php echo esc_url(home_url('/')); ?>contact/"><p class="accentButton">ご連絡はこちらから</p></a>
                </div>
            </div>
        </div>

        <div class="snsArea">
            <h2 class="snsHeading">sns</h2>
            <a href="#">
                <p>GitHub</p>
            </a>
        </div>

    </main>
    
    
    <?php get_footer(); ?>