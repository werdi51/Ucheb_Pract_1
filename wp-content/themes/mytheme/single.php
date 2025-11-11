<?php get_header(); ?>
<main class="main_post">
    <section class="post_item">
        <?php if (have_posts()) :while (have_posts()): the_post();?>
         <div class="post_item_context">

        <!--Заголовок -->
        <h1 class="blog_item_title"><?php the_title(); ?>

        </h1>
        <!-- Контент -->
         <div class="post_page">
            <?php the_content();?>
        </div>
        <!--Информация о посте -->
        <p>Опубликовано <?php the_time('F jS, Y');?></p>
        <p>Автор: <?php the_author(); ?></p>
    </div>
        <?php endwhile; endif;?>
    </section>
   
</main>
<?php get_footer();?>

<!--have_posts() проверяет, имеются ли посты, доступные для вывода на текущей странице.
Если посты найдены, начинается обработка и вывод записей.

цикл while, который повторяется столько раз, сколько имеется найденных записей.

the_post() устанавливает текущую запись (пост или страницу) в качестве активной.

endwhile; endif  завершается цикл-


the_title() — функция в PHP для WordPress,
 которая выводит заголовок текущей записи или страницы

 the_content() — функция в PHP для WordPress,
  которая выводит содержимое текущего поста

F: Название месяца прописью (например, January).
jS: День месяца с английским суффиксом
Y: Год в четырёхзначном формате (например, 2023).

the_author   выводит имя автора текущего поста.
-->