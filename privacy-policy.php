<?php get_header(); ?>


  <main class="privacyMain innerWrap">


        <h1><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Logo_sub.png" alt="ロゴ画像"></h1>
        

        <div class="innerWrap">

        <?php if(have_posts()): while(have_posts()): the_post(); ?>
        
            <h2 data-title="Privacy Policy" class="page-title"><?php the_title(); ?></h2>

            <?php the_content(); ?>

              <?php
        endwhile;
      endif; ?>

        </div>

    </main>   
    
    
    <?php get_footer(); ?>