<?php get_header(); ?>

    <main class="innerWrap">

        <h1><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Logo_sub.png" alt="ロゴ画像"></h1>

        <div class="contactHeading">
            <h2 class="heading">contact</h2>
            <p class="headingText">ご連絡ありがとうございます。</p>
        </div>


        <form action="">
          <label for="name">お名前</label>
            <input type="text" name="name" id="name">

          <label for="email">ご連絡先(メールアドレス)</label>
             <input type="email" name="email" id="email">
             
          <label for="contacttext">ご連絡内容</label>
            <textarea name="contacttext" id="contacttext"></textarea>

          <div><input class="accentButton" type="submit" value="Send"></div>

        </form>

        <div class="snsArea contactSNS">
            <h2 class="snsHeading">SNSはこちら</h2>
            <a href="#">
                <p>GitHub</p>
            </a>
        </div>
        
        </main>
    
        <?php get_footer(); ?>