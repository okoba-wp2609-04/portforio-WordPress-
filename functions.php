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
    $submenu['edit.php'][10][0] = '新しく' . $name . 'を追加する';
}

function change_object_label(){
    global $wp_post_types;
    $name = '作品';
    $labels = &$wp_post_types['post'] -> labels;
    // var_dump($labels);
    $labels -> name = $name . '一覧';
    $labels -> view_item = '追加した' . $name . 'を表示';
    $labels -> add_new_item = $name . 'の新規追加';
    $labels -> search_items = $name . 'を検索';
    $labels -> item_trashed = '作品投稿をゴミ箱に移動しました。';
    // var_dump($labels);

}

add_action('init' , 'change_object_label');
add_action('admin_menu' , 'change_menu_label');

?>