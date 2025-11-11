<?php get_header();?>
<main class="main_page">
    <section class="page_item">
        <?php while (have_posts()) : the_post(); ?>
            <div class="page_item_content" id="post-<?php the_ID();?>" <?php post_class();?>>
        <h1 class="page_item_title"><?php the_title();?></h1>
        
        <div class="content_page">
            <?php the_content();?>
        </div>
    </div>
        <?php endwhile ?>
    </section>
    
</main>

<?php get_footer(); ?>
<!--while (have_posts())  Запускается цикл, проверяющий наличие записей. Если записи существуют, выполнение кода внутри цикла продолжается.

the_post()  Функция WordPress, загружающая глобальные переменные текущего поста. Эти переменные позволяют
 получать дступ к данным поста (заголовок, контент, метаданные и др.) для дальнейшего вывода.

 endwhile  Завершение цикла
 
 id присваивает уникальный идентификатор каждому посту или странице.
 
 Функция post_class() автоматически формирует набор классов, основанных на типе поста, статусе публикации, категории и других факторах.
 
 the_title() — функция в PHP для WordPress, которая выводит заголовок текущей записи или страницы.
 
 the_content() — функция в PHP для WordPress, которая выводит содержимое текущего поста
 
 -->
