<?php get_header(); ?>

    <main class="innerWrap">
        <div class="profileTop">
            <h1><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Logo_sub.png" alt="ロゴ画像"></h1>
            <p>ご訪問頂きありがとうございます。</p>
        </div>

        <h2 class="heading">profile</h2>
        <div class="profileAbout">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/69.png" alt="プロフィール画像">
            <div class="profileText">
                <h3>rikako ohkoba</h3>
                <p>事務経験を経て、業務効率化に携わることを目指して、現在Web制作からスタート中です。
                事務職にて培った経験と現在勉強中のスキルを併せて、Web制作に携わっていきたいです。</p>
            </div>
        </div>

        <div class="profileDetail">

        <?php 
        $skill_text = SCF::get('skill-text');

        // is_array...カスタムフィールドが空欄の時にエラーにならないように必要
        if(is_array($skill_text) && !empty($skill_text)) :
            // 配列の件数を半分にする（小数は切り上げ）
            // ceilの戻り値が3.0なのでint型に変換
        $split_count = (int) ceil(count($skill_text) / 2);

            $skill_array = array_chunk($skill_text, $split_count);
                // var_dump($skill_array);
                
    ?>

            <div class="profileLeft">

                
                <?php foreach($skill_array[0] as $field): ?>
                <h3><?php echo $field['text-heading']; ?></h3>
                <p><?php echo $field['text-description']; ?></p>

                    <?php endforeach; ?>              

            </div>


            <div class="profileRight">

                    <?php if (isset($skill_array[1])) : ?>
                        <?php foreach($skill_array[1] as $field): ?>
                <h3><?php echo $field['text-heading']; ?></h3>
                <p><?php echo $field['text-description']; ?></p>

                        <?php endforeach; ?>
                    <?php endif; ?>                
            </div>

        <?php endif; ?>        
        </div>
    </main>
    
    
    <?php get_footer(); ?>