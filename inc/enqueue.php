<?php
/**
 * Enqueue scripts and styles.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 *
 * @package base_theme
 */

 //Enqueue theme styles
 function base_theme_style(){

     wp_register_style('theme', get_template_directory_uri() . '/css/theme.css', array(), false, 'all');
     wp_enqueue_style('theme');

     wp_register_style('font', get_template_directory_uri() . '/css/font.css', array(), false, 'all');
     wp_enqueue_style('font');

     wp_register_style('remixiconcdn', 'https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css', array(), false, 'all');
     wp_enqueue_style('remixiconcdn');

     wp_register_style('owlcarouselcss', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css', array(), false , 'all');
     wp_enqueue_style('owlcarouselcss');

     wp_register_style('owlcarousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css', array(), false , 'all');
     wp_enqueue_style('owlcarousel');

     wp_register_style('paginationcss', 'https://cdnjs.cloudflare.com/ajax/libs/paginationjs/2.6.0/pagination.css', array(), false, 'all');
     wp_enqueue_style('paginationcss');

    //  wp_register_style('daterangepicker', 'https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css', array(),false, 'all');
    //  wp_enqueue_style('daterangepicker');
 }
 add_action('wp_enqueue_scripts','base_theme_style');


//Enqueue theme scripts
 function base_theme_scripts(){

    wp_enqueue_script('jquery');

     wp_register_script('theme', get_template_directory_uri() . '/js/theme.js','jquery',false,true);
     wp_enqueue_script('theme');

     wp_register_script('pagination', 'https://cdnjs.cloudflare.com/ajax/libs/paginationjs/2.6.0/pagination.js','jquery',false,true);
     wp_enqueue_script('pagination');

     wp_register_script('jquery-ui', 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.0/jquery-ui.min.js','jquery',false,true);
     wp_enqueue_script('jquery-ui');

     wp_register_script('jquery-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js', 'jquery', false , true);
     wp_enqueue_script('jquery-carousel');

     wp_register_script('owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', 'jquery', false , true);
     wp_enqueue_script('owl-carousel');

     wp_register_script('moment-js', 'https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js', array('jquery'), '2.29.1', true);
     wp_enqueue_script('moment-js');

     wp_register_script('pagination', 'https://cdnjs.cloudflare.com/ajax/libs/paginationjs/2.6.0/pagination.js','jquery',false,true);
     wp_enqueue_script('pagination');

    //  wp_register_script('daterangepicker', 'https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js', array('jquery'), true);
    //  wp_enqueue_script('daterangepicker');

    //  wp_register_script('momentjs', 'https://cdn.jsdelivr.net/momentjs/latest/moment.min.js', array('jquery'), true);
    //  wp_enqueue_script('momentjs');





 }
 add_action('wp_enqueue_scripts', 'base_theme_scripts');