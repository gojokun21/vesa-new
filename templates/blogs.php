<?php

/*
  * Template name: Blogs Template
  * */

get_header();
?>

    <section class="background-image">
        <div class="header-image">
            <?php if (have_rows('background_image')): ?>
                <?php while (have_rows('background_image')): the_row(); ?>
            <img src="<?php the_sub_field('image'); ?>" alt="Our Services" class="img-fluid">
                <?php endwhile; ?>
            <?php endif; ?>
            <div class="image-text">
                <h1><?php the_title(); ?></h1>
                <p>
                    <?php
                    $referer_url = wp_get_referer();
                    if ($referer_url) {
                        $referer_id = url_to_postid($referer_url);
                        if ($referer_id) {
                            $referer_post = get_post($referer_id);
                            if ($referer_post) {
                                echo esc_html($referer_post->post_title);
                            }
                        }
                    }
                    ?>
                    <svg class="svg-class" width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.3536 4.35355C10.5488 4.15829 10.5488 3.84171 10.3536 3.64645L7.17157 0.464466C6.97631 0.269204 6.65973 0.269204 6.46447 0.464466C6.2692 0.659728 6.2692 0.976311 6.46447 1.17157L9.29289 4L6.46447 6.82843C6.2692 7.02369 6.2692 7.34027 6.46447 7.53553C6.65973 7.7308 6.97631 7.7308 7.17157 7.53553L10.3536 4.35355ZM0 4.5H10V3.5H0V4.5Z"
                              fill="white"/>
                    </svg>
                    <span><?php the_title(); ?></span>
                </p>
            </div>
        </div>
    </section>

    <section class="py_100">
    <div class="container container_xxl">
    <div class="row g_40 mb_60">
<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

$args = array(
    'post_type' => 'post',
    'posts_per_page' => 20,
    'paged' => $paged,
);

$query = new WP_Query($args);

if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
        ?>
        <div class="col-sm-6 col-lg-4">
            <a class="post_card" href="<?php the_permalink(); ?>">
                <?php if (has_post_thumbnail()) : ?>
                    <img class="post_img" src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title_attribute(); ?>">
                <?php else : ?>
                    <img class="post_img" src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/default.jpg" alt="default post">
                <?php endif; ?>
                <h3 class="post_title"><?php the_title(); ?></h3>
                <p class="post_desc"><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                <div class="latest-button">
                    <a href="<?php the_permalink(); ?>" class="btn btn-latest">
                        <svg width="21" height="8" viewBox="0 0 21 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.3536 4.35355C20.5488 4.15829 20.5488 3.84171 20.3536 3.64645L17.1716 0.464466C16.9763 0.269204 16.6597 0.269204 16.4645 0.464466C16.2692 0.659728 16.2692 0.976311 16.4645 1.17157L19.2929 4L16.4645 6.82843C16.2692 7.02369 16.2692 7.34027 16.4645 7.53553C16.6597 7.7308 16.9763 7.7308 17.1716 7.53553L20.3536 4.35355ZM0 4.5H20V3.5H0V4.5Z" fill="#E91315"/>
                        </svg>
                        Read More
                    </a>
                </div>
            </a>
        </div>
    <?php
    endwhile;
    ?>
    </div>
    </div>
    </section>

    <section class="pagination">
        <div class="container container_xxl">
            <?php
            $big = 999999999; // un număr mare pentru a evita conflictele

            $paginate_links = paginate_links(array(
                'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                'format'    => '?paged=%#%',
                'current'   => max(1, get_query_var('paged')),
                'total'     => $query->max_num_pages,
                'type'      => 'array',
                'prev_text' => '<img src="' . get_template_directory_uri() . '/assets/img/back.svg" alt="Săgeată Stânga">',
                'next_text' => '<img src="' . get_template_directory_uri() . '/assets/img/arrowright.svg" alt="Săgeată Dreapta">',
            ));

            if ($paginate_links) :
                echo '<nav aria-label="Pagination">';
                echo '<ul class="pagination justify-content-center margin-bottom-100">';

                foreach ($paginate_links as $link) {
                    $active_class = strpos($link, 'current') !== false ? ' active' : '';
                    echo '<li class="page-item' . $active_class . '">' . str_replace('page-numbers', 'page-link', $link) . '</li>';
                }

                echo '</ul>';
                echo '</nav>';
            endif;

            wp_reset_postdata();
            ?>
        </div>
    </section>

<?php else : ?>
    <p><?php _e('No posts found.'); ?></p>
<?php endif; ?>

<?php get_template_part('template-parts/contact'); ?>

<?php get_footer(); ?>