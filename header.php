<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package base_theme
 */
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <title>
        <?php wp_title( '-', true, 'right' ); ?>
    </title>
    <?php wp_head(); ?>
</head>

<body>
    <div id="page" class="site-main">
        <header class="main-header">
            <div class="inner pt-2 pb-2">
                <nav class="navbar navbar-expand-lg navbar-light ">
                    <div class="container">
                        <div id="site-logo" class="site-logo pt-2">
                            <a href="<?php echo get_home_url(); ?>">
                               <img class="img-fluid" src="<?php the_field('site_logo', 'option'); ?>"alt="<?php bloginfo('name'); ?>">
                            </a>
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                          <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="main-content w-100">
                            <div class="languages pb-2 pb-md-0">
                                <ul class = "d-flex justify-content-center justify-content-md-end list-unstyled mb-0 pt-1">
                                    <li class="nav-item ">
                                      <span class="nav-link text-danger pt-0">English</span>
                                    </li>
                                    <li class="nav-item">
                                      <span class="nav-link text-white ps-2 pe-2 pt-0 ">Sinhala</span>
                                    </li>
                                    <li class="nav-item">
                                      <span class="nav-link text-white pt-0">Tamil</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="collapse navbar-collapse w-100 justify-content-end" id="navbarSupportedContent">
                             <!-- The WordPress Menu goes here -->
                                <?php wp_nav_menu(array(
                                   'theme_location'  => 'primary',
                                   'container'       => 'main-header',
                                   'container_class' => 'navbar',
                                   'container_id'    => 'navbarSupportedContent',
                                   'menu_class'      => 'navbar-nav ms-auto',
                                   'fallback_cb'     => '',
                                   'depth'           => 2, // 1 = no dropdowns, 2 = with dropdowns.
                                   'walker'          => new WP_Bootstrap_Navwalker(),
                                ));?>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </header>