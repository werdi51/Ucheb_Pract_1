<?php get_header()?>

<main class="main">

    <section class="content">

        <?php if (have_posts()) :while (have_posts()) : the_post();?>

            <div class="content_item">
                <div class="item">
            <!-- Заголовок -->
                <h2 class="content_item_title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

            <!-- Информация поста -->
                <p>Опубликовано <?php the_time('F jS,Y'); ?></p>
                <p>Автор: <?php the_author(); ?>.</p>
                <p>Категория: <?php the_category(', '); ?></p>
            <!-- Контент -->
                <?php the_excerpt(); ?>
                </div>
            </div>

        <?php endwhile; else :?>
            <p>Записи отсутствуют</p>
        <?php endif; ?>
    </section>

    
    <section class="categories">
        <!-- Заголовок -->
            <h2 class="categories_title">Категории</h2>
        <!-- Список рубрик -->
         <ul class="categories_list">
            <?php
                $args=array(
                    'orderby'=>'name',// по имени
                    'order'=>'ASC',//по возрастанию
                    'hide_empty'=>0 // показ пустых рубрик
                );
                $categories=get_categories($args);
                 foreach ($categories as $category) {
                    echo '<li><a href="' . get_category_link($category->term_id) . '">' . $category->name .  '</a></li>' ;
                }
            ?>
         </ul>

    </section>
</main>

<?php get_footer()?>


    <!--have_posts() проверяет, имеются ли посты, доступные для вывода на текущей странице.

    while, который повторяется столько раз, сколько имеется найденных записей.

    the_post() устанавливает текущую запись (пост или страницу) в качестве активной.


    the_permalink()   постоянный адрес страницы или записи, к которой относится ссылка.

    the_title()  эта PHP-функция выводит название текущего поста или страницы.
     
    
    the_category()   вывод списка категорий записей.
    Первый аргумент — строка-разделитель между категориями.
    Второй аргумент — шаблон формата ссылок
    
    
    
    -->