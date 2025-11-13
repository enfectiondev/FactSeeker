<?php
/**
 * Template Name: Product Archive Page
 *
 * @package base_theme
 **/
get_header();
// Exit if accessed directly.
defined('ABSPATH') || exit;
?>

<div class="page-content product-archive">
    <div class="hero-section">
        <div class="container">
            <div class="search-form">
                <form>
                    <div class="input-group">
                        <input class="form-control input-search" id="product-search-input" type="search"
                            placeholder="Search by name" aria-label="Search">
                        <div class="btn-wrap">
                            <button class="btn btn-search product-search">Search Product<i
                                    class="ri-search-line"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <section class="products-section">
        <div class="container">
            <div class="row">
                <!-- Display your taxonomy filter UI here -->
                <div class="col-12 col-md-3 col-lg-3 border-line">
                    <div class="filter-col" id="taxonomy-filter">
                        <div class="col-title">
                            <h4 class="h4-tag">
                                Filter by Category
                            </h4>
                        </div>
                        <div class="categories">
                            <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <button type="button" class="btn btn-category taxonomy-filter-item"
                                    data-taxonomy="all">All</button>
                                <?php if( have_rows('category_for_filter') ): ?>
                                <?php while( have_rows('category_for_filter') ): the_row(); ?>
                                <button type="button" class="btn btn-category taxonomy-filter-item"
                                    data-taxonomy="<?php the_sub_field('category_slug'); ?>"><?php the_sub_field('category_name'); ?></button>
                                <?php endwhile; ?>
                                <?php endif; ?>
                                <?php
                                    // Retrieve all product categories
                                    $categories = get_terms('product-category', array('parent' => 0));

                                        // Loop through each category and display as clickable taxonomy filters
                                        foreach ($categories as $category) {
                                        //echo '<button type="button" class="btn btn-category taxonomy-filter-item" data-taxonomy="' . $category->slug . '">' . $category->name . '</button>';

                                            // Retrieve sub-categories for the current parent category
                                            $subCategories = get_terms('product-category', array('parent' => $category->term_id));
                                            foreach ($subCategories as $subCategory) {
                                            echo '<button type="button" class="btn btn-sub-taxonomy sub-taxonomy-filter-item" data-taxonomy="' . $subCategory->slug . '" data-parent="' . $category->slug . '">' . $subCategory->name . '</button>';
                                            }
                                        }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="filter-col-mobile" id="taxonomy-filter">
                        <div class="categories-mobile">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button  collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            Filter by Category
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="btn-group-vertical" role="group"
                                                aria-label="Vertical button group">
                                                <button type="button" class="btn btn-category taxonomy-filter-item"
                                                    data-taxonomy="all">All</button>
                                                <?php
                                                // Retrieve all product categories
                                                $categories = get_terms('product-category', array('parent' => 0));

                                                // Loop through each category and display as clickable taxonomy filters
                                                foreach ($categories as $category) {
                                                    echo '<button type="button" class="btn btn-category taxonomy-filter-item" data-taxonomy="' . $category->slug . '">' . $category->name . '</button>';

                                                    // Retrieve sub-categories for the current parent category
                                                $subCategories = get_terms('product-category', array('parent' => $category->term_id));
                                                    foreach ($subCategories as $subCategory) {
                                                        echo '<button type="button" class="btn btn-sub-taxonomy-mb sub-taxonomy-filter-item" data-taxonomy="' . $subCategory->slug . '" data-parent="' . $category->slug . '">' . $subCategory->name . '</button>';
                                                    }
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
                <div class="col-12 col-md-9 col-lg-9">
                    <div class="product-col">
                        <div class="col-title">
                            <h4 class="h4-tag">
                                Product type
                            </h4>
                        </div>
                        <div class="button-group sub-taxonomies" role="group">
                            <button type="button" class="btn btn-sub-taxonomy"></button>
                        </div>
                        <!-- Display the product list -->
                        <div id="product-list" class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 product-list"
                            style="display: none;">
                            <?php
                                // Query all products
                                $args = array(
                                    'post_type'      => 'products',
                                    'posts_per_page' => -1,
                                    'orderby'=>'title',
                                    'order'=>'DESC'
                                );
                                $products = new WP_Query($args);

                                // Loop through products and display them
                                if ($products->have_posts()) {
                                    while ($products->have_posts()) {
                                        $products->the_post();
                                        // Display product information as desired
                            ?>
                            <!-- <div class="col product-item">
                                <div class="card product-card h-100">
                                    <div class="card-img-wrap ratio-1x1">
                                        <img class="card-img img-fluid" src="<?php echo get_field('image'); ?>"
                                            alt="<?php echo get_the_title(); ?>">
                                    </div>
                                    <div class="card-body">
                                        <p class="card-title product-name"><?php the_title(); ?></p>
                                        <div class="btn-wrap">
                                            <button type="button" class="btn modal-trigger-btn" data-bs-toggle="modal"
                                                data-bs-target="#exampleModal" data-product-id="1">Inquire</button>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <?php 
                            }
                                } else {
                                    echo 'No products found.';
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
    </section>

</div>


<?php
wp_reset_postdata();
get_footer();
?>