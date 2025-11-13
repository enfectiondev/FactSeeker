<?php 
/** 
* Template Name: Home Template
*
* @package base_theme
**/ 
get_header();
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<main class="home-template">
    <!-- feature posts -->
    <section class="category-section pt-3 pt-md-5 pb-5 ">
        <div class="container">
            <div class="row hero-section">
                <div class="select-lnguage">
                    <div class="language-title">
                        <h4 class="text-uppercase fw-bolder text-center">select your language</h4>
                    </div>
                    <ul class="list-unstyled language-set">
                        <li>
                            <a href="#" id="changeColorButton">
                                <div class="language">
                                    <p class="m-0 text-center">English</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="changeColorButton">
                                <div class="language">
                                    <p class="m-0 text-center">Sinhala</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#" id="changeColorButton">
                                <div class="language">
                                    <p class="m-0 text-center">Tamil</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-12 col-md-8 col-lg-8 feature-post">
                    <?php
                      $featured_args = array(
                      'post_type' => 'news',
                      'meta_query' => array(
                       array(
                         'key' => 'feature-image',
                         'value' => '1', // True value
                         'compare' => '=',
                         ),
                        ),
                      'posts_per_page' => -1, // Get all posts with feature image
                      'orderby' => 'date',    // Order by date
                      'order' => 'DESC',      // Show most recent posts first
                      );

                      $featured_posts = new WP_Query($featured_args);

                      if ($featured_posts->have_posts()) :
                      $most_recent_featured_post = null;

                      while ($featured_posts->have_posts()) : $featured_posts->the_post();
                      $post_date = get_the_date();

                      if (!$most_recent_featured_post || strtotime($post_date) > strtotime($most_recent_featured_post->post_date)) {
                      $most_recent_featured_post = $post;
                     }
                     endwhile;

                     if ($most_recent_featured_post) :
                      $news_image = get_field('news-img', $most_recent_featured_post);
                      $news_par = get_field('news-par', $most_recent_featured_post);
                      $post_date = get_the_date('', $most_recent_featured_post);

                 
                    ?>
                    <div class="featured-post">
                        <?php if (!empty($news_image)) : ?>
                        <img src="<?php echo esc_url($news_image['url']); ?>"
                            alt="<?php echo esc_attr($news_image['alt']); ?>">
                        <?php endif; ?>
                        <div class="featured-content ps-5 pe-5">
                            <div class="btn-article d-flex justify-content-start">
                                <a class="article-right text-black text-uppercase text-center"
                                    href="<?php the_permalink(); ?>">
                                    <p class="fw-light m-0">Article</p>
                                </a>
                            </div>
                            <h2 class="fw-bold"><?php echo get_the_title($most_recent_featured_post); ?></h2>
                            <p class="fw-semibold"><?php echo esc_html($news_par); ?></p>
                            <p class="post-date"><?php echo esc_html($post_date); ?></p>
                        </div>
                    </div>
                    <?php
                    endif;
                    endif;
                    wp_reset_postdata();
                    ?>
                </div>
                <div class="col-12 col-md-4 col-lg-4">
                    <div class="right-content border-start">
                        <?php
          $latest_args = array(
            'post_type' => 'news',
            'posts_per_page' => 4,
            'orderby' => 'date',
            'order' => 'DESC',
            'meta_query' => array(
              'relation' => 'AND',
              array(
                'key' => 'select_type',
                'value' => 'content', // Only show content posts
                'compare' => '=', // Match exact value
              ),
              array(
                'key' => 'feature-image',
                'value' => '1',
                'compare' => '!=', // Exclude posts with feature image
              ),
            ),
          );

          $latest_posts = new WP_Query($latest_args);

          if ($latest_posts->have_posts()) :
            while ($latest_posts->have_posts()) : $latest_posts->the_post();
              $news_image = get_field('news-img');
              $news_par   = get_field('news-par');
              $post_date  = get_the_date();
          ?>
                        <div class="item p-2 border-bottom">
                            <div class="card border-0 bg-transparent">
                                <div class="row no-gutters">
                                    <div class="col-12 col-md-6 col-lg-6 left-column">
                                        <div class="card-body right-column-body ps-1 pe-1">
                                            <div class="btn-right-article d-flex justify-content-start">
                                                <a class="article-right text-black text-uppercase text-center"
                                                    href="<?php the_permalink(); ?>">Article</a>
                                            </div>
                                            <p class="card-text pt-2 fw-bold"><?php the_title(); ?></p>
                                            <p class="card-text post-date"><?php echo esc_html($post_date); ?></p>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <?php if (!empty($news_image)) : ?>
                                        <img src="<?php echo esc_url($news_image['url']); ?>"
                                            alt="<?php echo esc_attr($news_image['alt']); ?>" class="card-img">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- uncover the truth -->
    <section class="total-posts pt-4 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 col-lg-8">
                    <div class="title-truth pt-4 pb-4">
                        <h2 class="text-uppercase m-0 fw-bolder">Uncover the Truth:</h2>
                        <p class="text-uppercase m-0 fw-semibold">Your Ultimate Fact Checking Resource</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-4">
                    <div class="post-count">
                        <h1 class="total-posts m-0 fw-bolder"><?php echo wp_count_posts('news')->publish; ?></h1>
                        <p class="text-uppercase m-0">total fact checks</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- fact-check-filter -->
    <section class="fact-check-filter pt-4">
        <!-- select category -->
        <div class="category-select">
            <div class="container">
                <form id="filter-form">
                    <div class="input-wrapper">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 align-items-center">
                            <div class="col">
                                <select class="form-select" id="filter-category" aria-label="Default select example">
                                    <option selected>Select category</option>
                                        <?php
                                        $categories = get_terms(array(
                                            'taxonomy' => 'newsposts',
                                            'hide_empty' => false,
                                            'parent' => 0, // Only retrieve parent categories
                                        ));

                                        foreach ($categories as $category) {
                                            echo '<option value="' . esc_attr($category->slug) . '">' . esc_html($category->name) . '</option>';
                                        }
                                        ?>
                                </select>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <input type="date" name="filter-first-range" id="filter-first-range" value="">
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <input type="date" name="filter-second-range" id="filter-second-range" value="">
                                </div>
                            </div>
                            <div class="col">
                                <div class="submit-column">
                                    <button type="submit" class="btn count-filter-submit" disabled>Submit</button>
                                </div>
                            </div>

                        </div>
                        <div class="validation-msgs">
                            <div class="formm-validation-msg text-warning"></div>
                            <div class="formm-validation-msgs text-warning"></div>
                            <div class="server-error-msgs text-warning"></div>
                        </div>
                </form>
            </div>

        </div>
        </div>

        <!-- select result -->
        <div class="category-result">
            <div class="container h-100">
                <div class="result-wrapper">
                    <div class="row result-row">

                        <div class="col-12 col-lg-9 col-xl-8">
                            <div class="filter-counts">
                                <div class="items h-100">
                                    <div class="col-item total-count">
                                        <div class=" taxonomy-post-count">
                                            <div class="total-taxonomy-post-count">
                                                <h1 class="m-0 fw-bolder all-count total-count-uniq">0</h1>
                                                <p class="text-uppercase fw-semibold total-post-title mb-0">Total post
                                                </p>
                                                <div class="selected-date-range"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-item">
                                        <div class="row-item">
                                            <div class="factual-category d-flex justify-content-between ">
                                                <div class="factual m-2 ">
                                                    <div
                                                        class="factual-post-count factual-all-wrapper category-wrapper-partially-factual-all">
                                                        <h2 class="m-0 factual-all-count count-Factual-uniq">0
                                                        </h2>
                                                        <div
                                                            class="wrapper factual-wrapper d-flex align-items-start mb-3">
                                                            <p
                                                                class="text-uppercase impresion-title fw-semibold factual-all-title category-name-partially-factual-all">
                                                                Fact checked
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="factual-image impresion-img m-4">
                                                    <img
                                                        src="http://localhost/FactSeeker/wp-content/uploads/2023/08/Group-96.jpg">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row-item">
                                            <div class="partially-fatual-category d-flex justify-content-between">
                                                <div class="partially-factual m-2">
                                                    <div class="partially-fatual-post">
                                                        <h2 class="m-0 count-Partially-factual-uniq">0
                                                        </h2>
                                                        <div
                                                            class="wrapper partially-factual-wrapper d-flex align-items-start mb-3">
                                                            <p class="text-uppercase impresion-title fw-semibold">
                                                                Partially <br>
                                                                Factual</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="partially-fatual-image impresion-img m-4">
                                                    <img
                                                        src="http://localhost/FactSeeker/wp-content/uploads/2023/08/Group-98.jpg">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-item">
                                        <div class="row-item">
                                            <div class="misleading-category d-flex justify-content-between">
                                                <div class="misleading">
                                                    <div class="misleading-post-count">
                                                        <h2 class="m-0 count-Misleading-uniq">0
                                                        </h2>
                                                        <div
                                                            class="wrapper miseleading-wrapper d-flex align-items-start mb-3">
                                                            <p class="text-uppercase impresion-title fw-semibold">
                                                                Misleading</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="miseleading-image impresion-img">
                                                    <img
                                                        src="http://localhost/FactSeeker/wp-content/uploads/2023/08/Group-100.jpg">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row-item">
                                            <div class="false-category d-flex justify-content-between">
                                                <div class="false m-2">
                                                    <div class="false-post-count">
                                                        <h2 class="m-0 count-False-uniq">0</h2>
                                                        <div
                                                            class="wrapper false-wrapper d-flex align-items-start mb-3">
                                                            <p class="text-uppercase impresion-title fw-semibold">False
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="false-image impresion-img m-2">
                                                    <img src="http://localhost/FactSeeker/wp-content/uploads/2023/08/Group-102-1.jpg"
                                                        class="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3 col-xl-4">
                            <div class="for-more-details">
                                <p class="text-uppercase text-white">FOR MORE DETAILS,<br>SEE EXPLORE FACT-CHECKING</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="main-product-filter" class="read-grated-articles pt-3 pt-md-5 pb-3 pb-md-5">
        <div class="container" id="filtered-content-container">
            <div class="left-filter">
                <div class="content-wrap">
                    <p class="title text-uppercase fw-semibold m-0">Select to read graded articles</p>
                    <ul class="category-wrap" id="left-filter">
                        <!-- Load sub categories -->
                        <ul class="sub-taxonomies d-flex d-md-inline-block"></ul>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="right-filter-container col-12 col-md-12 col-lg-12">
                    <div class="filters">
                        <div class="right-filter">
                            <div class="newsposts-taxonomy-filter">
                                <div class="newsposts-categories border-bottom d-flex">
                                    <div class="dont-miss">
                                        <p class="text-uppercase fw-bold m-0">Don't miss</p>
                                    </div>
                                    <div class="all-categories">
                                        <ul class="list-unstyled d-flex" id="right-filter">
                                            <?php
                                                // Retrieve all product categories
                                                $categories = get_terms('newsposts', array('parent' => 0));

                                                // Loop through each category and display as clickable taxonomy filters
                                                foreach ($categories as $category) {
                                                    echo '<li class="list-group-item border border-0 taxonomy-filter-item" data-taxonomy="' . $category->slug . '">';
                                                    
                                                    // Display the category image if available
                                                    $category_image_url = z_taxonomy_image_url($category->term_id);
                                                    if ($category_image_url) {
                                                        echo '<img src="' . $category_image_url . '" alt="' . $category->name . '" />';
                                                    } else {
                                                        echo $category->name;
                                                    }
                                                    
                                                    echo '</li>';

                                                    // Retrieve sub-categories for the current parent category
                                                    $subCategories = get_terms('newsposts', array('parent' => $category->term_id, 'orderby' => 'name', 'order' => 'ASC'));

                                                    // Define the custom order for sub-categories
                                                    $custom_order = array('Factual', 'Partially factual', 'Misleading', 'False');

                                                    // Sort sub-categories based on custom order
                                                    usort($subCategories, function($a, $b) use ($custom_order) {
                                                        $a_index = array_search($a->name, $custom_order);
                                                        $b_index = array_search($b->name, $custom_order);
                                                        return $a_index - $b_index;
                                                    });

                                                    foreach ($subCategories as $subCategory) {
                                                        echo '<li class="list-group-item border border-0 sub-taxonomy-filter-item" data-taxonomy="' . $subCategory->slug . '" data-parent="' . $category->slug . '">';
                                                        
                                                        // Display the sub-category image if available
                                                        $sub_category_image_url = z_taxonomy_image_url($subCategory->term_id);
                                                        if ($sub_category_image_url) {
                                                            echo '<img src="' . $sub_category_image_url . '" alt="' . $subCategory->name . '" />';
                                                        } else {
                                                            echo $subCategory->name;
                                                        }
                                                        
                                                        echo '</li>';
                                                    }
                                                }
                                                ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="post-results">
                                    <div class="row row-cols-1 row-cols-md-4 g-4 pt-4" id="product-list">
                                        <?php
                                      // Query all products
                                      $args = array(
                                          'post_type'      => 'news',
                                          'posts_per_page' => -1,
                                      );
                                      $products = new WP_Query($args);

                                      // Loop through products and display them
                                      if ($products->have_posts()) {
                                      while ($products->have_posts()) {
                                          $products->the_post();
                                          ?>




                                        <div class="col media-item">
                                            <div class="card news-card h-100">
                                                <div class="card-img ps-3 pb-2 pe-3 pt-3">
                                                    <?php
                                                $image = get_field('news-img');
                                                if (!empty($image)) :
                                                  ?>
                                                    <img src="<?php echo esc_url($image['url']); ?>"
                                                        alt="<?php echo esc_attr($image['alt']); ?>" />
                                                    <?php endif; ?>
                                                </div>
                                                <div class="card-body ps-3 pe-3 d-flex flex-column">
                                                    <p class="card-title text-uppercase fw-bold"><?php the_title(); ?>
                                                    </p>
                                                    <div class="date-section">
                                                        <p><?php echo get_the_date('F j, Y'); ?></p>
                                                    </div>
                                                    <p class="news-par">
                                                        <?php echo wp_trim_words(get_field('news-par'), 20); ?></p>
                                                    <div class="last-section d-flex justify-content-between">
                                                        <div class="seemore d-flex wrapper">
                                                            <a href="<?php the_permalink(); ?>"
                                                                class="btn p-0 fw-bold mt-2 btn-seemore text-uppercase">see
                                                                more</a>
                                                            <div class="side-arrow">
                                                                <i class="ri-arrow-right-s-line"></i>
                                                            </div>
                                                        </div>
                                                        <div class="impression-image ps-2 pe-2">
                                                            <?php
                                                            $impression_image = get_field('fact-image');
                                                            if (!empty($impression_image)) :
                                                              ?>
                                                            <img src="<?php echo esc_url($impression_image['url']); ?>"
                                                                alt="<?php echo esc_attr($impression_image['alt']); ?>" />
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>





                                        <?php
                                                    }
                                                } else {
                                                    echo 'No news found.';
                                                }

                                                // Reset the post data
                                                wp_reset_postdata();
                                                ?>

                                    </div>


                                    <!-- pagination -->
                                    <div id="pagination-container">
                                        <?php
                            $total_pages = $products->max_num_pages;
                            if ($total_pages > 1) {
                                echo '<ul class="pagination">';
                                for ($i = 1; $i <= $total_pages; $i++) {
                                    echo '<li class="page-item"><a class="page-link" data-page="' . $i . '">' . $i . '</a></li>';
                                }
                                echo '</ul>';
                            }
                            ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- video section -->
    <section class="video-section pt-3 pt-md-5 pb-5">
        <div class="container">
            <div class="video-title">
                <p class="m-0 fw-bold ps-3 pe-3">Videos</p>
            </div>
            <div class="video-content border-top border-bottom">
                <div class="owl-carousel owl-theme video-carousel">
                    <?php
                $args = array(
                    'post_type' => 'news',
                    'posts_per_page' => -1, // Display all posts
                );

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();

                        // Check if the ACF oEmbed field 'news-video' has a video URL
                        $news_video = get_field('news-video');

                        // Check if the 'news-img' field (thumbnail image) exists
                        $thumbnail_image = get_field('news-img');

                        if ($news_video) {
                ?>
                    <div class="item">
                        <div class="card h-100 video-card">
                            <div class="video-thmbnail ps-3 pb-2 pe-3 pt-3">
                                <!-- Display the thumbnail image if available -->
                                <?php if (!empty($thumbnail_image)) : ?>
                                <img src="<?php echo esc_url($thumbnail_image['url']); ?>"
                                    alt="<?php echo esc_attr($thumbnail_image['alt']); ?>" class="card-img-top">
                                <?php endif; ?>
                                <div class="video-icon">
                                    <i class="ri-play-circle-line"></i>
                                </div>
                            </div>
                            <div class="card-body ps-3 pb-2 pe-3 pt-3 video-body">
                                <p class="card-title video-content-title fw-bold"><?php the_title(); ?></p>
                                <div class="date-section">
                                    <p><?php echo get_the_date('F j, Y'); ?></p>
                                </div>
                                <div class="last-section d-flex justify-content-between">
                                    <div class="seemore d-flex wrapper">
                                        <a href="<?php the_permalink(); ?>"
                                            class="btn p-0 fw-bold mt-2 btn-seemore text-uppercase">see more</a>
                                        <div class="side-arrow">
                                            <i class="ri-arrow-right-s-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
                </div>
            </div>
        </div>
    </section>

    <!-- about us -->
    <section class="about-us-section pt-5 pb-5">
        <div class="container">
            <div class="about-us-title">
                <h1 class="fw-bolder text-center">About us</h1>
            </div>
            <div class="main-paragraph">
                <p class="text-center fw-light">We are an independent fact-checking team affiliated with the Sri Lanka
                    Press Institute(SLPI). The objective and long-term goal of the FactSeeker is to provide the public
                    with reliable and verified content in the attempt of debunking mis/disinformation. The unit, with
                    the SLPI, is committed to contributing to improved media literacy in Sri Lanka.</p>
            </div>
            <div class="row pt-5 pb-5 card-section">
                <div class="col-12 col-md-3 col-lg-3 stay-update">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">
                                <h3 class="fw-bolder text-uppercase text-center">STAY UPDATED WITH OUR NEWSLETTER</h3>
                            </div>
                        </div>
                    </div>
                    <div class="subscribe">
                        <a href="">
                            <p class="text-center text-uppercase m-0">subscribe now</p>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3  training">
                    <div class="card">
                        <div class="card-main-image">
                            <img src="http://localhost/FactSeeker/wp-content/uploads/2023/08/training-group-2.jpg">
                        </div>
                        <div class="card-body">
                            <div class="card-title">
                                <p class="text-uppercase fw-bold m-0 text-center">training</p>
                            </div>
                            <div class="common-btn">
                                <a href="http://localhost/FactSeeker/?page_id=21">
                                    <p class="text-uppercase fw-light text-center m-0">explore</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3 tips-advices">
                    <div class="card">
                        <div class="card-main-image">
                            <img src="http://localhost/FactSeeker/wp-content/uploads/2023/08/tips.png">
                        </div>
                        <div class="card-body">
                            <div class="card-title">
                                <p class="text-uppercase fw-bold m-0 text-center">Tips & advices </p>
                            </div>
                            <div class="common-btn">
                                <a href="http://localhost/FactSeeker/?page_id=21">
                                    <p class="text-uppercase fw-light text-center m-0">explore</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3 fact-checking-studies">
                    <div class="card">
                        <div class="card-main-image">
                            <img src="http://localhost/FactSeeker/wp-content/uploads/2023/08/fact-checking.jpg">
                        </div>
                        <div class="card-body">
                            <div class="card-title">
                                <p class="text-uppercase fw-bold m-0 text-center">fact checking studies</p>
                            </div>
                            <div class="common-btn">
                                <a href="">
                                    <p class="text-uppercase fw-light text-center m-0">explore</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="social-btn-group pt-5 pb-5">
                <div class="stay-tuned-title ">
                    <h1 class="fw-bolder text-center">Stay Tuned For More Updates</h1>
                </div>
                <div class="social-icon-set pb-4">
                    <ul class="list-unstyled">
                        <li>
                            <div class="icon-class m-0">
                                <i class="ri-facebook-circle-line"></i>
                            </div>
                            <div class="media-text">
                                <p class="m-0 fw-semibold text-center">Fb Handle</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-class m-0">
                                <i class="ri-instagram-line"></i>
                            </div>
                            <div class="media-text">
                                <p class="m-0 fw-semibold text-center">IG Handle</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-class m-0">
                                <i class="ri-twitter-line"></i>
                            </div>
                            <div class="media-text">
                                <p class="m-0 fw-semibold text-center">Twitter Handle</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</main>
<?php
get_footer();