<?php
/**
 * Template Name: Test Page
 *
 * @package base_theme
 **/
get_header();
// Exit if accessed directly.
defined('ABSPATH') || exit;
?>

<div class="page-content product-archive">
    <div class="container">
        <div class="row">
            <div class="col-4">
                <!-- Product card -->
                <div class="card product-card h-100">
                    <div class="card-img-wrap ratio-1x1">
                        <img class="card-img img-fluid" src="http://dev.keells.com/wp-content/uploads/2023/05/product-placeholder.jpg"
                            alt="<?php echo get_the_title(); ?>">
                    </div>
                    <div class="card-body">
                        <p class="card-title product-name">Cabbage 1</p>
                        <div class="btn-wrap">
                            <button type="button" class="btn inquire modal-trigger-btn" data-bs-toggle="modal"
                                data-bs-target="#myModal" data-product-name="Product1">Inquire</button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title">Contact Form</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php echo do_shortcode('[contact-form-7 id="315" title="Product Inquiry"]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <!-- Product card -->
                <div class="card">
                    <img src="http://dev.keells.com/wp-content/uploads/2023/05/product-placeholder.jpg"
                        class="card-img-top" alt="Product Image">
                    <div class="card-body">
                        <h5 class="card-title product-name">Cabbage 1</h5>
                        <button class="btn btn-primary modal-trigger-btn" data-bs-toggle="modal"
                            data-bs-target="#myModal">Open Modal</button>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title">Contact Form</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php echo do_shortcode('[contact-form-7 id="315" title="Product Inquiry"]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <!-- Product card -->
                <div class="card">
                    <img src="http://dev.keells.com/wp-content/uploads/2023/05/product-placeholder.jpg"
                        class="card-img-top" alt="Product Image">
                    <div class="card-body">
                        <h5 class="card-title product-name">Cabbage 2</h5>
                        <button class="btn btn-primary modal-trigger-btn" data-bs-toggle="modal"
                            data-bs-target="#myModal">Open Modal</button>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title">Contact Form</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php echo do_shortcode('[contact-form-7 id="315" title="Product Inquiry"]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php
get_footer();