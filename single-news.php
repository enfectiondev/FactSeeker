<?php 
/** 
* 
*
* @package base_theme
**/ 
get_header();
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<main class = "Single-news-page">
    <section class="single-page-content">
        <div class="container">
            <?php
            $post_type = get_field('select_type');
            ?>

            <div class="news-title">
                <h1 class="text-uppercase fw-semibold"><?php the_title(); ?></h1>
            </div>

            <div class="short-paragraph">
                <p class="m-0"><?php the_field('news-par'); ?></p>
            </div>

            <div class="publish-details d-flex mb-3">
                <div class="publisher-name">
                    <p class = "m-0">by Anonymous  |</p>
                </div>
                <div class="publish-date">
                    <p class = "mb-0 ms-1"> <?php echo get_the_date('F j, Y');?></p>
                </div>
            </div>

            <?php
            if ($post_type === 'Content') {
                $thumbnail_image = get_field('news-img');
                if (!empty($thumbnail_image)) {
                    echo '<div class="content-thumbnail-img mt-3 mb-3"><img src="' . esc_url($thumbnail_image['url']) . '" alt="' . esc_attr($thumbnail_image['alt']) . '"></div>';
                }
            } else if ($post_type === 'Video') {
                // Load value.
                $iframe = get_field('news-video');

                // Use preg_match to find iframe src.
                preg_match('/src="(.+?)"/', $iframe, $matches);
                $src = $matches[1];

                // Add extra parameters to src and replace HTML.
                $params = array(
                    'controls'  => 0,
                    'hd'        => 1,
                    'autohide'  => 1
                );
                $new_src = add_query_arg($params, $src);
                $iframe = str_replace($src, $new_src, $iframe);

                // Add extra attributes to iframe HTML.
                $attributes = 'frameborder="0"';
                $iframe = str_replace('></iframe>', ' ' . $attributes . '></iframe>', $iframe);

                // Display customized HTML.
                echo '<div class="video-container">' . $iframe . '</div>';
            }
            ?>

            <div class="news-main-paragraph">
                <?php the_field('news_main_content'); ?>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();