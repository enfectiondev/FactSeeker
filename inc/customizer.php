<?php
/**
 * base_theme Theme Customizer
 *
 * @package base_theme
 */

//Theme Options

// Set up the WordPress Theme logo feature.
 add_theme_support( 'custom-logo' );

// Add support for responsive embedded content.
add_theme_support( 'responsive-embeds' );

//Enable support for Post Thumbnails on posts and pages.
add_theme_support( 'post-thumbnails' );

//Enable Menu
add_theme_support( 'menus' );

//Enable Tag
add_theme_support( 'title-tag' );

// remove default editor
add_filter( 'use_block_editor_for_post', '__return_false' );

/**
 * Filters wp_title to print a neat <title> tag based on what is being viewed.
 *
 * @param string $title Default title text for current view.
 * @param string $sep   Optional separator.
 * @return string The filtered title.
 */
function theme_title( $title, $sep ) {
    if ( is_feed() ) {
        return $title;
    }
     
    global $page, $paged;
 
    // Add the blog name
    $title .= get_bloginfo( 'name', 'display' );
 
    // Add the blog description for the home/front page.
    $site_description = get_bloginfo( 'description', 'display' );
    if ( $site_description && ( is_home() || is_front_page() ) ) {
        $title .= " $sep $site_description";
    }
 
    // Add a page number if necessary:
    if ( ( $paged >= 2 || $page >= 2 ) && ! is_404() ) {
        $title .= " $sep " . sprintf( __( 'Page %s', '_s' ), max( $paged, $page ) );
    }
    return $title;
}
add_filter( 'wp_title', 'theme_title', 10, 2 );


/**
* Register Custom Navigation Walker
**/
function register_navwalker(){
	require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';
}
add_action( 'after_setup_theme', 'register_navwalker' );

add_filter( 'nav_menu_link_attributes', 'prefix_bs5_dropdown_data_attribute', 20, 3 );
/**
 * Use namespaced data attribute for Bootstrap's dropdown toggles.
 *
 * @param array    $atts HTML attributes applied to the item's `<a>` element.
 * @param WP_Post  $item The current menu item.
 * @param stdClass $args An object of wp_nav_menu() arguments.
 * @return array
 */
function prefix_bs5_dropdown_data_attribute( $atts, $item, $args ) {
    if ( is_a( $args->walker, 'WP_Bootstrap_Navwalker' ) ) {
        if ( array_key_exists( 'data-toggle', $atts ) ) {
            unset( $atts['data-toggle'] );
            $atts['data-bs-toggle'] = 'dropdown';
        }
    }
    return $atts;
}

// add post type





// Add Menu locations
register_nav_menus( array(
    'primary' => __( 'Primary Menu', 'base_theme'),
) );


//acf option page
if( function_exists('acf_add_options_page') ) {
	acf_add_options_page(array(
		'page_title' 	=> 'Fact Seeker Theme Setings',
		'menu_title'	=> 'Fact Seeker Theme Setings',
		'menu_slug' 	=> 'theme-general-settings',
		'capability'	=> 'edit_posts',
        'icon_url' =>   false,
		'position'      => 3,
		'redirect'		=> true
	));

    acf_add_options_sub_page(array(
		'page_title' 	=> 'Logos',
		'menu_title'	=> 'Logos',
		'parent_slug'	=> 'theme-general-settings',
	));
	
	// acf_add_options_sub_page(array(
	// 	'page_title' 	=> 'Mobile Menus',
	// 	'menu_title'	=> 'Mobile Menus',
	// 	'parent_slug'	=> 'theme-general-settings',
	// ));	

    acf_add_options_sub_page(array(
		'page_title' 	=> 'Footer',
		'menu_title'	=> 'Footer',
		'parent_slug'	=> 'theme-general-settings',
	));	
}

// Change Login logo Icon
function my_login_logo() { ?>
<style type="text/css">
#login h1 a,
.login h1 a {
    background-image: url(<?php echo get_stylesheet_directory_uri();
    ?>/assets/images/welcome-logo.png);
    height: 65px;
    width: 100%;
    background-size: 160px 66px;
    background-repeat: no-repeat;
}
</style>
<?php }  
add_action( 'login_enqueue_scripts', 'my_login_logo' );


//Remove defult post edior
add_action( 'admin_menu', 'remove_default_post_type' );

function remove_default_post_type() {
    remove_menu_page( 'edit.php' );
}









//Add Product Filter function
// Enqueue custom JavaScript file
function enqueue_custom_scripts() {
  wp_enqueue_script('theme', get_template_directory_uri() . '/theme.js', array('jquery'), '1.0', true);

  // Localize script with Ajax URL
  wp_localize_script('theme', 'ajaxurl', admin_url('admin-ajax.php'));
}
add_action('wp_enqueue_scripts', 'enqueue_custom_scripts');

// Ajax action to filter products
function filter_products() {
  // Retrieve the selected taxonomy value
  $taxonomy = $_POST['taxonomy'];

  // Check if the selected taxonomy is "all"
  if ($taxonomy === 'all') {
      // Query all products
      $args = array(
          'post_type'      => 'news',
          'posts_per_page' => -1,
      );
  } else {
      // Query products based on the selected taxonomy
      $args = array(
          'post_type'      => 'news',
          'posts_per_page' => -1,
          'tax_query'      => array(
              array(
                  'taxonomy' => 'newsposts',
                  'field'    => 'slug',
                  'terms'    => $taxonomy
              )
          )
      );
  }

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
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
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
                    <a href="<?php the_permalink(); ?>" class="btn p-0 fw-bold mt-2 btn-seemore text-uppercase">see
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
</div>
<?php
      }
  } else {
      echo 'No products found.';
  }
  wp_reset_postdata();

  wp_die();
}

add_action('wp_ajax_filter_products', 'filter_products'); // For logged-in users
add_action('wp_ajax_nopriv_filter_products', 'filter_products'); // For non-logged-in users


//Homepage Filter post count function
function update_subcategory_counts() {
    $parent_category = $_POST['category'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];

    $parent_term = get_term_by('slug', $parent_category, 'newsposts');

    $subcategories = get_terms(array(
        'taxonomy' => 'newsposts',
        'hide_empty' => false,
        'parent' => $parent_term->term_id, // Retrieve subcategories of the selected parent category
    ));

    $countData = array();

    foreach ($subcategories as $subcategory) {
        $args = array(
            'post_type' => 'news',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'newsposts',
                    'field' => 'slug',
                    'terms' => $subcategory->slug,
                ),
            ),
            'date_query' => array(
                array(
                    'after' => $startDate,
                    'before' => $endDate,
                ),
            ),
        );

        $query = new WP_Query($args);
        $post_count = $query->found_posts;

        // Store count data in the array
        $countData[] = array(
            'subcategoryName' => $subcategory->name,
            'postCount' => $post_count,
        );
    }

    echo json_encode($countData);
    wp_die();
}

add_action('wp_ajax_update_subcategory_counts', 'update_subcategory_counts');
add_action('wp_ajax_nopriv_update_subcategory_counts', 'update_subcategory_counts'); // For non-logged-in users














  
  