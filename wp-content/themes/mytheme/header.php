<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/style.css">
    <?php wp_head()?>
</head>
<body>
<header class="header_section">
<!--Логотип-->
<div class="header_logo">
    <img src="<?php echo get_template_directory_uri();?>/image/logotype.png" alt="logo" class="header_logo">
    <!--Меню навигации-->
        <!--Вывод ссылки на главную-->
        <a href="<?php echo home_url();?>" class="home_link">Главная</a>
</div>
    <!--Вывод остальных пунктов меню-->
    <?php wp_nav_menu(array(
        'theme_location' => 'header-menu',
        'menu_class' => 'header_nav',
    )); ?>
<!--Форма поиска-->
<?php get_search_form();?>
<!--get_search_form() — функция в WordPress, которая выводит HTML-код формы поиска на сайт.-->


</header>

<!--wp_nav_menu() — это встроенная функция WordPress,
 предназначенная для отображения зарегистрированного ранее меню. Принимает 2 параметра:
theme_location: Определяет местоположение меню, указанное при регистрации темы 
menu_class: Задаваемый класс CSS для контейнера, содержащего пункты меню.-->
