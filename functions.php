<?php 

// 管理画面｜アイキャッチ画像の設定領域を表示させる設定
function featured_img(){
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme' , 'featured_img');



// 管理画面｜投稿の名前変更
function change_menu_label(){
    global $menu;
    global $submenu;
    $name = '作品';
    $menu[5][0] = $name;
    $submenu['edit.php'][5][0] = $name . '一覧';
    $submenu['edit.php'][10][0] = '新しい' . $name;
}


add_action('admin_menu' , 'change_menu_label');

?>