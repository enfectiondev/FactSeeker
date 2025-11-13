<?php 
/** 
* Template Name: Explore Fact-checking Template
*
* @package base_theme
**/ 
get_header();
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>
<!-- this is explore fact checking page -->
<main class ="explore-fact-checking">
  <!-- main-section -->
  <section class="main-section pt-4 pb-4">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-6 ps-0">
            <div class="main-content-wrapper">
                <div class="main-content-title">
                    <h1 class ="text-dark text-uppercase fw-bold mb-0">explore</h1>
                    <h1 class ="text-dark text-uppercase fw-bold">fact-checking</h1>
                </div>
                <div class="main-content-description">
                    <p class="main-content-par pe-5">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-6">
          <div class="explore-img">
          <img class="img-fluid" src="http://localhost/FactSeeker/wp-content/uploads/2023/08/ex-fact-img.jpg"
            alt="">
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- training post section -->
  <section class="training-post-section pt-4 pb-4">
    <div class="container">
        <div class="training-title border-bottom ps-0">
           <p class ="training fw-bold mb-0">Training</p>
        </div>
        <div class="row row-cols-1 row-cols-md-3 g-4 pt-4 post-collection">
             <?php
             $args = array(
            'post_type' => 'explore_fact_check', // Your custom post type slug
            'posts_per_page' => -1, // Display all posts, you can adjust this value
            'tax_query' => array(
                  array(
                   'taxonomy' => 'explore_post', // Your custom taxonomy slug
                   'field' => 'slug',
                   'terms' => 'training', // Slug of the 'training' category
                  ),
                ),
              );

            $training_posts = new WP_Query($args);

            if ($training_posts->have_posts()) :
              while ($training_posts->have_posts()) :
                $training_posts->the_post();
              ?>
                <div class="col">
                  <div class="card post-card">
                    <div class="card-img ps-3 pb-2 pe-3 pt-3">
                        <?php
                          $image = get_field('post_image');
                          if (!empty($image)) :
                        ?>
                             <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                        <?php endif; ?>
                    </div>
                    <div class="card-body ps-3 pe-3 d-flex flex-column">
                        <h5 class="card-title text-uppercase fw-bold"><?php the_title(); ?></h5>
                        <?php
                        // Limit the display of post description to a certain number of words
                        $post_description = get_field('post_description');
                        $trimmed_description = wp_trim_words($post_description, 20); // Adjust the number of words
                        echo '<p>' . esc_html($trimmed_description) . '</p>';
                        ?>
                        <a href="<?php the_permalink(); ?>" class="btn p-0 fw-bold mt-auto btn-learnmore">Learn more</a>
                    </div>
                  </div>
                </div>
              <?php
               endwhile;
               wp_reset_postdata();
               else :
               echo '<p>No training posts found.</p>';
               endif;
              ?>
        </div>
    </div>  
  <section>
  
  <!-- tips & Advices section -->
  <section class = "tips-and-advices-section pt-5">
    <div class="container">
    <div class="section-titles d-flex justify-content-between border-bottom">
      <div class="tip-and-advices">
        <p class ="fw-bold mb-0">Tips & Advices</p>
      </div>
      <div class="fact-checking-studies">
        <p class ="fw-bold mb-0">Fact Checking Studies</p>
      </div>
    </div> 
    <div class="tips-advice-post-collection">
      <div class="row row-cols-1 row-cols-md-3 g-4 pt-4 advice-collection">
      <?php
             $args = array(
            'post_type' => 'explore_fact_check', // Your custom post type slug
            'posts_per_page' => -1, // Display all posts, you can adjust this value
            'tax_query' => array(
                  array(
                   'taxonomy' => 'explore_post', // Your custom taxonomy slug
                   'field' => 'slug',
                   'terms' => 'tips-and-advices', // Slug of the 'training' category
                  ),
                ),
              );

            $training_posts = new WP_Query($args);

            if ($training_posts->have_posts()) :
              while ($training_posts->have_posts()) :
                $training_posts->the_post();
              ?>
                <div class="col">
                  <div class="card advice-card">
                    <div class="card-img ps-3 pb-2 pe-3 pt-3">
                        <?php
                          $image = get_field('post_image');
                          if (!empty($image)) :
                        ?>
                             <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                        <?php endif; ?>
                    </div>
                    <div class="card-body ps-3 pe-3 d-flex flex-column">
                        <h5 class="card-title text-uppercase fw-bold"><?php the_title(); ?></h5>
                        <?php
                        // Limit the display of post description to a certain number of words
                        $post_description = get_field('post_description');
                        $trimmed_description = wp_trim_words($post_description, 20); // Adjust the number of words
                        echo '<p>' . esc_html($trimmed_description) . '</p>';
                        ?>
                        <a href="<?php the_permalink(); ?>" class="btn p-0 fw-bold mt-auto btn-lernmore">Learn more</a>
                    </div>
                  </div>
                </div>
              <?php
               endwhile;
               wp_reset_postdata();
               else :
               echo '<p>No tips and advice posts found.</p>';
               endif;
              ?>
      </div>
    </div>
    </div>
  </section>
</main>
<?php
get_footer();