<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_icon', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#febf01">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
    new WOW().init({
        mobile: false
    });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/jquery.fancybox.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.30" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link
        href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap"
        rel="stylesheet">

    <?php wp_head(); ?>

    <style>
    <?php echo get_field('textarea_css', 'option');
    ?>
    </style>
</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>

    <header>
        <div class="container">
            <div class="row">
                <div class="col-md-12 navigation-section">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>">
                            <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
                        </a>
                        <div class="header-right-section">
                            <div class="header-right-content">
                                <div class="header-office-number header-right-number">
                                    <h2><?php the_field("office_text", "options"); ?></h2>
                                    <a href="tel:<?php the_field("office_number", "options"); ?>">
                                        <?php the_field("office_number", "options"); ?>
                                    </a>
                                </div>
                                <div class="header-residential-number header-right-number">
                                    <h2><?php the_field("residential_text", "options"); ?></h2>
                                    <a href="tel:<?php the_field("residential_number", "options"); ?>">
                                        <?php the_field("residential_number", "options"); ?>
                                    </a>
                                </div>
                                <div class="header-button">
                                    <?php
                                            $link = get_field('header_button', 'option');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                    <div class="home-button">
                                        <a href="<?php echo esc_url($link_url); ?>"
                                            target="<?php echo esc_attr($link_target); ?>">
                                            <?php echo esc_html($link_title); ?>
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>


    <div class="common-section">
        <div class="container">
            <div class="common-section-shadow">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <?php $option = get_field('option_button');

                $banner = get_field('header_banner');
                if ($banner == "" || $banner == null || $banner == false) {
                    $banner = get_field('default_banner', "option");
                }
                ?>
                <?php if ($option == "Image") { ?>
                <div class="header-banner">
                    <img src="<?php echo $banner ?>" />
                    <div class="header-banner-description">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-11 header-banner-content">
                                    <?php if (!empty(get_field('header_title'))) : ?>
                                    <h1><?php the_field("header_title"); ?></h1>
                                    <?php endif; ?>

                                    <?php if (!empty(get_field('header_content'))) : ?>
                                    <?php the_field("header_content"); ?>
                                    <?php endif; ?>

                                    <div class="header-button">
                                        <?php
                                            $link = get_field('header_section_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                        <div class="home-button">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }
                if ($option == "Video") { ?>
                <div class="header-banner-video">
                    <video autoplay muted loop playsinline preload="auto" id="myVideo"
                        poster="<?php the_field("header_video"); ?>">
                        <source src="<?php the_field("header_video"); ?>" type="video/mp4">
                    </video>
                    <div class="header-banner-description">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-11 header-banner-content">
                                    <?php if (!empty(get_field('header_title'))) : ?>
                                    <h1><?php the_field("header_title"); ?></h1>
                                    <?php endif; ?>

                                    <?php if (!empty(get_field('header_content'))) : ?>
                                    <?php the_field("header_content"); ?>
                                    <?php endif; ?>

                                    <div class="header-button">
                                        <?php
                                            $link = get_field('header_section_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                        <div class="home-button">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }

       if ($option == "Slider") { ?>
                <div class="header-slider">
                    <?php if (have_rows('header_slider_repeater')) : ?>
                    <?php while (have_rows('header_slider_repeater')) : the_row(); ?>

                    <div class="header-banner">
                        <img src="<?php the_sub_field('header_slider_repeater_image'); ?>" alt="" />

                        <div class="header-banner-description">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-11 header-banner-content">

                                        <?php if (!empty(get_field('header_title'))) : ?>
                                        <h1><?php the_field("header_title"); ?></h1>
                                        <?php endif; ?>

                                        <?php if (!empty(get_field('header_content'))) : ?>
                                        <?php the_field("header_content"); ?>
                                        <?php endif; ?>

                                        <div class="header-button">
                                            <?php
                                            $link = get_field('header_section_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                            <div class="home-button">
                                                <a href="<?php echo esc_url($link_url); ?>"
                                                    target="<?php echo esc_attr($link_target); ?>">
                                                    <?php echo esc_html($link_title); ?>
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <?php } 

                if ($option == "Hide") { ?>
                <?php } ?>
                <?php endwhile;
        endif; ?>

            </div>
        </div>
    </div>