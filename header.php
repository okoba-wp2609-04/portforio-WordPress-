<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title>Portfolio-RikakoOhkoba-</title> -->
    <!-- reset.css -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/reset.css">
    <!-- Googleフォント -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Zen+Kaku+Gothic+New&display=swap"
        rel="stylesheet">
    <!-- style.css -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/style.css">

    <?php wp_head(); ?>

</head>

<body>
    <header class="innerWrap">
        <nav class="pcHeader">
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>">home</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>profile/"
                <?php if(is_page('profile')) echo ' class="is_current"' ?>>profile</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>works/"
                <?php if(is_single() || is_home()) echo ' class="is_current"'; ?>>works</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>contact/"
                <?php if(is_page('contact')) echo ' class="is_current"'; ?>>contact</a></li>
            </ul>
            </nav>

            <img id="hamburgerIcon" src="<?php echo get_stylesheet_directory_uri(); ?>/images/hamburger_main.svg" alt="ハンバーガーメニューのアイコン">
            
            <nav id="hamburger" class="hamburger">
                    <ul class="hamburgerList">
                <li><a href="<?php echo esc_url(home_url('/')); ?>">home</a></li>
                <li><a href="profile.html">profile</a></li>
                <li><a href="works.html">works</a></li>
                <li><a href="contact.html">contact</a></li>
            </ul>

            <img id="cancel" class="cancel" src="<?php echo get_stylesheet_directory_uri(); ?>/images/やや太いバツのアイコン3.svg" alt="閉じるアイコンのボタン">
                    
                </nav>
           

    </header>


    