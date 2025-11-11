<?php
function theme_files(){
    /*$handle (строка, обязательный) — уникальное имя для стиля, которое используется как идентификатор.
     $src (строка или false, обязательный) — полный URL стиля или относительный путь от корневой директории WordPress
     $deps (массив, необязательный) — идентификаторы стилей, от которых зависит данный стиль
     $ver (строка, bool или null, необязательный) — версия стиля. Если не указано, будет использоваться версия WordPress
     $media (строка, необязательный) — тип медиа, для которого предназначен стиль. Может быть: 'all', 'print', 'screen'*/
        wp_register_style('theme_reset', get_template_directory_uri() . '/css/reset.css', array(), filemtime(get_template_directory() . '/css/reset.css'));
        wp_register_style('theme_main', get_template_directory_uri() . '/css/main.css', array(), filemtime(get_template_directory() . '/css/main.css'));

    wp_register_script('theme_script', get_template_directory_uri() . '/js/main.js', array(), filemtime(get_template_directory() . '/js/main.js'));


wp_enqueue_style('theme_reset');

wp_enqueue_style('theme_main');

wp_enqueue_script('theme_script');



}


add_action ('wp_enqueue_scripts','theme_files',1);

function custom_excerpt_length($length)
{
    return 20;
}
add_filter('excerpt_length', 'custom_excerpt_length', 999);

/*$hook (строка) — имя действия, 

$function_to_add (вызываемый) — имя функции

$priority (целое число, необязательно) — приоритет выполнения функции.

$accepted_args (целое число, необязательно) — количество аргументов, которые принимает функция

wp_enqueue_scripts — хук действия в WordPress, который позволяет контролировать загрузку скриптов
 и стилей на страницы сайта.*/