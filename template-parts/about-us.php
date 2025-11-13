<?php

/** 
 * Template Name: About Us Template
 *
 * @package base_theme
 **/
get_header();
// Exit if accessed directly.
defined('ABSPATH') || exit;
?>

<main class="about-us-page pb-5">
    <!-- breadcrumb section -->
    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="breadcrumb-content">
                        <div class="breadcrumb-title-wrapper">
                            <h1 class="text-uppercase fw-bold mb-0"><?php the_field('about-us-title-1'); ?></h1>
                            <h1 class="text-uppercase fw-bold"><?php the_field('about-us-title-2'); ?></h1>
                        </div>
                        <div class="breadcrumb-par">
                            <p class="fw-semibold"><?php the_field('about-us-par'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="breadcrumb-image p-5">
                        <?php
                        $image = get_field('breadcrumb-image');
                        if (!empty($image)) : ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="img-fluid" />
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- factseeker staff -->
    <section class="factseeker-staff">
        <div class="container">
            <div class="staff-container">
                <?php
                 if (have_rows('staff')) :
                ?>
                <div class="owl-carousel owl-theme staff-carousel">
                    <?php while (have_rows('staff')) : the_row(); ?>
                    <div class="item">
                    <div class="wrapper">
                      <div class="wrapper-img ps-3 pb-2 pe-3 pt-3">
                         <img src="<?php the_sub_field('member_image'); ?>" alt="image">
                      </div>
                      <div class="card-body ps-3 pb-2 pe-3 pt-3 staff-details">
                        <p class=" card-title text-center fw-bolder member-name m-0"><?php the_sub_field('member_name'); ?></p>
                        <p class=" card-text mb-0 text-center member-position"><?php the_sub_field('member_designation'); ?></p>
                      </div>
                    </div>
                  </div>
                    <?php endwhile; ?> 
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- our supporters -->
    <section class="supporters-section pb-5 pt-3">
        <div class="container">
            <div class="supporters-content border-bottom">
                <div class="supporters-title">
                    <h1 class="text-uppercase fw-normal mb-0 fw-bolder"><?php the_field('supporter-title'); ?></h1>
                </div>
                <div class="supporters-description pb-5 pt-4 ">
                    <p class="fw-semibold mb-2"><?php the_field('our_supporters'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- slpi and fact seeker -->
    <section class="slpi-and-factseeker pb-5 ">
        <div class="container">
            <div class="slpi-content border-bottom pb-5">
                <div class="slpi-content-title">
                    <h2 class="text-uppercase fw-bold"><?php the_field('slpi-content-title'); ?></h1>
                </div>
                <div class="slpi-content-par pt-2">
                    <p class="fw-semibold mb-0"><?php the_field('slpi-content-par'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- goals and objectives -->
    <section class="goals-and-objectives pb-5">
        <div class="container">
            <div class="goals-and-objective-content border-bottom pb-5">
                <div class="objective-title">
                    <h2 class="text-uppercase fw-bold"><?php the_field('title-goals-and-objective'); ?></h1>
                </div>
                <div class="objective-par pt-2">
                    <p class="fw-semibold mb-0"><?php the_field('goals-and-objective-par'); ?></p>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
