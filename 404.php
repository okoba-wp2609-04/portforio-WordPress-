<?php get_header(); ?>


    <main class="notfoundMain innerWrap">
        
            <h1><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Logo_sub.png" alt="ロゴ画像"></h1>
        

        <h2 class="heading">ページが見つかりません。</h2>

    <div class="notfoundText">
           
          <p>お探しのページは、削除されたか、名前が変更された可能性があります。<br>
          直接アドレスを入力された場合は、アドレスが正しく入力されているかもう一度ご確認をお願い致します。</p>
          <p>ブラウザの再読込みを行ってもこのページが表示される場合は、恐れ入りますが、<br>
          <a href="<?php echo esc_url(home_url('/')); ?>">トップページ</a>から目的のページをお探しください。</p>

          <a href="<?php echo esc_url(home_url('/')); ?>">
              <p class="homeLink">トップページはこちらから</p>
          </a>
        
      
    </div>

    </main>

    <?php get_footer(); ?>