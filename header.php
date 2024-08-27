<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css"/>
<!--    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>-->
    <?php wp_head(); ?>
    <title><?php the_title(); ?></title>
</head>

<header>
    <header class="header sticky-top">
        <div class="container container_xxl">
            <nav class="navbar navbar-expand-xl d-flex justify-content-between py-0">
                <a class="navbar-brand py-0" href="<?php echo bloginfo( 'url' ); ?>">
                    <?php
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    $image = wp_get_attachment_image_src( $custom_logo_id, 'full');
                    ?>
                    <img class="header_logo" src="<?php echo $image[0]; ?>"
                         alt="logo">
                </a>
                <div class="header_backDrop"></div>
                <div class="header_navContent" id="header_navContent">
                    <button class="navbar-toggler fs_28 py-2 menu_toggleBtn d-xl-none ms-auto" type="button">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <?php
                    $menu_name = 'primary-menu';
                    $menu_items = wp_get_nav_menu_items('Principal');
                    ?>
                    <ul class="navbar-nav">
                        <?php if (!empty($menu_items)): ?>
                            <?php foreach ($menu_items as $index => $item): ?>
                                <li class="nav-item<?php echo ($index === count($menu_items) - 1) ? ' last-item' : ''; ?>">
                                    <?php if ($index === count($menu_items) - 1): ?>
                                        <a class="btn btn_primary btn-danger rounded-pill" href="<?php echo esc_url($item->url); ?>">
                                            <?php echo esc_html($item->title); ?>
                                        </a>
                                    <?php else: ?>
                                        <a class="nav-link" href="<?php echo esc_url($item->url); ?>">
                                            <?php echo esc_html($item->title); ?>
                                        </a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>

<!--                        --><?php //foreach ($menu_items as $item): ?>
<!--                            <li class="nav-item">-->
<!--                                <a class="nav-link" href="--><?php //echo esc_url($item->url); ?><!--">-->
<!--                                    --><?php //echo esc_html($item->title); ?>
<!--                                </a>-->
<!--                            </li>-->
<!--                        --><?php //endforeach; ?>
                    </ul>
                </div>
                <button class="navbar-toggler fs_28 py-2 menu_toggleBtn" type="button">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </nav>
        </div>
    </header>

    <body <?php body_class(); ?> >
