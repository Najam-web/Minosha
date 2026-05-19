<?php
/**
 * Twenty Twenty functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

/**
 * Table of Contents:
 * Theme Support
 * Required Files
 * Register Styles
 * Register Scripts
 * Register Menus
 * Custom Logo
 * WP Body Open
 * Register Sidebars
 * Enqueue Block Editor Assets
 * Enqueue Classic Editor Styles
 * Block Editor Settings
 */

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 *
 * @since Twenty Twenty 1.0
 */
/* Register Title*/

function minosha_filter_wp_title( $title, $sep ) {

    global $paged, $page;

 

    if ( is_feed() )

        return $title;

 

    // Add the site name.

    $title .= get_bloginfo( 'name' );

 

    // Add the site description for the home/front page.

    $site_description = get_bloginfo( 'description', 'display' );

    if ( $site_description && ( is_home() || is_front_page() ) )

        $title = "$title $sep $site_description";

 

    // Add a page number if necessary.

    if ( $paged >= 2 || $page >= 2 )

        $title = "$title $sep " . sprintf( __( 'Page %s', 'twentytwelve' ), max( $paged, $page ) );

 

    return $title;

}

add_filter( 'wp_title', 'minosha_filter_wp_title', 10, 2 );

/* functions file Resolve6

     * Loads the Options Panel

     *

     * If you're loading from a child theme use stylesheet_directory

     * instead of template_directory

     */



     define('OPTIONS_FRAMEWORK_DIRECTORY', get_template_directory_uri() . '/inc/');

     require_once dirname(__FILE__) . '/inc/options-framework.php';



     /*

      * Helper function to return the theme option value. If no value has been saved, it returns $default.

      * Needed because options are saved as serialized strings.

      *

      * This code allows the theme to work without errors if the Options Framework plugin has been disabled.

      */



     if (!function_exists('of_get_option')) { 

        function of_get_option($name, $default = false) {

             $optionsframework_settings = get_option('optionsframework');

             // Gets the unique option id

             $option_name = $optionsframework_settings['id'];

             if (get_option($option_name)) {

             $options = get_option($option_name);

             }

             if (isset($options[$name])) {

             return $options[$name];

             } else {

             return $default;

             }

          } 

     }

/* Register menu bar*/

     function register_menus(){
        register_nav_menus(array(
          'primary-menu' => 'Primary Menu',
          'footer-menu' => 'Footer Menu',
         ));

     }
     add_action('init', 'register_menus');


/*Register featured images*/

      if ( function_exists( 'add_theme_support' ) ) {

        add_theme_support( 'post-thumbnails' );

      }

      function add_class_on_a_tag($classes, $item, $args)
{
    if (isset($args->add_a_class)) {
        $classes['class'] = $args->add_a_class;
    }
return $classes;
}

add_filter('nav_menu_link_attributes', 'add_class_on_a_tag', 1, 3);

function add_link_atts($atts)
{

    $atts['class'] = "nav-link";

    return $atts;

}

add_filter('nav_menu_link_attributes', 'add_link_atts');

function add_additional_class_on_li($classes, $item, $args) {
    if(isset($args->add_li_class)) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'add_additional_class_on_li', 1, 3);
add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);

function special_nav_class ($classes, $item) {
  if (in_array('current-menu-item', $classes) ){
    $classes[] = 'active ';
  }
  return $classes;
}

 // Register Custom Post Type

    function custom_post_type() {
  

        $labels = array(
        
        'name'                  => _x( 'Service', 'Post Type General Name', 'mino' ),
        
        'singular_name'         => _x( 'Service', 'Post Type Singular Name', 'mino' ),
        
        'menu_name'             => __( 'Services', 'mino' ),
        
        'name_admin_bar'        => __( 'Service', 'mino' ),
        
        'archives'              => __( 'Item Archives', 'mino' ),
        
        'parent_item_colon'     => __( 'Parent Service:', 'mino' ),
        
        'all_items'             => __( 'All Service', 'mino' ),
        
        //'add_new_item'          => __( 'Add New Service', 'mino' ),
        
        'add_new'               => __( 'Add Service', 'mino' ),
        
        'new_item'              => __( 'New Service', 'mino' ),
        
        'edit_item'             => __( 'Edit Service', 'mino' ),
        
        'update_item'           => __( 'Update Service', 'mino' ),
        
        'view_item'             => __( 'View Service', 'mino' ),
        
        'search_items'          => __( 'Search Service', 'mino' ),
        
        'not_found'             => __( 'Not found', 'mino' ),
        
        'not_found_in_trash'    => __( 'Not found in Trash', 'mino' ),
        
        'featured_image'        => __( 'Featured Image', 'mino' ),
        
        'set_featured_image'    => __( 'Set featured image', 'mino' ),
        
        'remove_featured_image' => __( 'Remove featured image', 'mino' ),
        
        'use_featured_image'    => __( 'Use as featured image', 'mino' ),
        
        'insert_into_item'      => __( 'Insert into item', 'mino' ),
        
        'uploaded_to_this_item' => __( 'Uploaded to this item', 'mino' ),
        
        'items_list'            => __( 'Items list', 'mino' ),
        
        'items_list_navigation' => __( 'Items list navigation', 'mino' ),
        
        'filter_items_list'     => __( 'Filter items list', 'mino' ),
        
        );
        
        $args = array(
        
        'label'                 => __( 'Services', 'mino' ),
        
        'description'           => __( 'Post Type Description', 'mino' ),
        
        'labels'                => $labels,
        
        'supports'              => array( 'title','thumbnail','editor','page-attributes'),
        
        //'taxonomies'            => array( 'category', 'post_tag' ),
        
        'hierarchical'          => false,
        
        'public'                => true,
        
        'show_ui'               => true,
        
        'show_in_menu'          => true,
        
        'menu_position'         => 8,
        
        'menu_icon'             => 'dashicons-welcome-write-blog',
        
        'show_in_admin_bar'     => true,
        
        'show_in_nav_menus'     => true,
        
        'can_export'            => true,
        
        'has_archive'           => true,    
        
        'exclude_from_search'   => false,
        
        'publicly_queryable'    => true,
        
        'capability_type'       => 'page',
        
        );
        
        register_post_type( 'service', $args );


         $labels = array(
        
        'name'                  => _x( 'Solutions', 'Post Type General Name', 'mino' ),
        
        'singular_name'         => _x( 'Solutions', 'Post Type Singular Name', 'mino' ),
        
        'menu_name'             => __( 'Solutions', 'mino' ),
        
        'name_admin_bar'        => __( 'Solutions', 'mino' ),
        
        'archives'              => __( 'Item Archives', 'mino' ),
        
        'parent_item_colon'     => __( 'Parent Solutions:', 'mino' ),
        
        'all_items'             => __( 'All Solutions', 'mino' ),
        
        //'add_new_item'          => __( 'Add New Solution', 'mino' ),
        
        'add_new'               => __( 'Add Solution', 'mino' ),
        
        'new_item'              => __( 'New Solution', 'mino' ),
        
        'edit_item'             => __( 'Edit Solution', 'mino' ),
        
        'update_item'           => __( 'Update Solution', 'mino' ),
        
        'view_item'             => __( 'View Solution', 'mino' ),
        
        'search_items'          => __( 'Search Solution', 'mino' ),
        
        'not_found'             => __( 'Not found', 'mino' ),
        
        'not_found_in_trash'    => __( 'Not found in Trash', 'mino' ),
        
        'featured_image'        => __( 'Featured Image', 'mino' ),
        
        'set_featured_image'    => __( 'Set featured image', 'mino' ),
        
        'remove_featured_image' => __( 'Remove featured image', 'mino' ),
        
        'use_featured_image'    => __( 'Use as featured image', 'mino' ),
        
        'insert_into_item'      => __( 'Insert into item', 'mino' ),
        
        'uploaded_to_this_item' => __( 'Uploaded to this item', 'mino' ),
        
        'items_list'            => __( 'Items list', 'mino' ),
        
        'items_list_navigation' => __( 'Items list navigation', 'mino' ),
        
        'filter_items_list'     => __( 'Filter items list', 'mino' ),
        
        );
        
        $args = array(
        
        'label'                 => __( 'Solution', 'mino' ),
        
        'description'           => __( 'Post Type Description', 'mino' ),
        
        'labels'                => $labels,
        
        'supports'              => array( 'title','thumbnail','editor'),
        
        //'taxonomies'            => array( 'category', 'post_tag' ),
        
        'hierarchical'          => true,
        
        'public'                => true,
        
        'show_ui'               => true,
        
        'show_in_menu'          => true,
        
        'menu_position'         => 8,
        
        'menu_icon'             => 'dashicons-welcome-write-blog',
        
        'show_in_admin_bar'     => true,
        
        'show_in_nav_menus'     => true,
        
        'can_export'            => true,
        
        'has_archive'           => true,    
        
        'exclude_from_search'   => false,
        
        'publicly_queryable'    => true,
        
        'capability_type'       => 'page',
        
        );
        
        register_post_type( 'solution', $args );
        
        
        $labels = array(
        
        'name'                  => _x( 'Blogs', 'Post Type General Name', 'mino' ),
        
        'singular_name'         => _x( 'Blogs', 'Post Type Singular Name', 'mino' ),
        
        'menu_name'             => __( 'Blogs', 'mino' ),
        
        'name_admin_bar'        => __( 'Blogs', 'mino' ),
        
        'archives'              => __( 'Item Archives', 'mino' ),
        
        'parent_item_colon'     => __( 'Parent Blog:', 'mino' ),
        
        'all_items'             => __( 'All Blogs', 'mino' ),
        
        //'add_new_item'          => __( 'Add New Solution', 'mino' ),
        
        'add_new'               => __( 'Add Blog', 'mino' ),
        
        'new_item'              => __( 'New Blog', 'mino' ),
        
        'edit_item'             => __( 'Edit Blog', 'mino' ),
        
        'update_item'           => __( 'Update Blog', 'mino' ),
        
        'view_item'             => __( 'View Blog', 'mino' ),
        
        'search_items'          => __( 'Search Blog', 'mino' ),
        
        'not_found'             => __( 'Not found', 'mino' ),
        
        'not_found_in_trash'    => __( 'Not found in Trash', 'mino' ),
        
        'featured_image'        => __( 'Featured Image', 'mino' ),
        
        'set_featured_image'    => __( 'Set featured image', 'mino' ),
        
        'remove_featured_image' => __( 'Remove featured image', 'mino' ),
        
        'use_featured_image'    => __( 'Use as featured image', 'mino' ),
        
        'insert_into_item'      => __( 'Insert into item', 'mino' ),
        
        'uploaded_to_this_item' => __( 'Uploaded to this item', 'mino' ),
        
        'items_list'            => __( 'Items list', 'mino' ),
        
        'items_list_navigation' => __( 'Items list navigation', 'mino' ),
        
        'filter_items_list'     => __( 'Filter items list', 'mino' ),
        
        );
        
        $args = array(
        
        'label'                 => __( 'Blogs', 'mino' ),
        
        'description'           => __( 'Post Type Description', 'mino' ),
        
        'labels'                => $labels,
        
        'supports'              => array( 'title','thumbnail','editor'),
        
        //'taxonomies'            => array( 'category', 'post_tag' ),
        
        'hierarchical'          => true,
        
        'public'                => true,
        
        'show_ui'               => true,
        
        'show_in_menu'          => true,
        
        'menu_position'         => 8,
        
        'menu_icon'             => 'dashicons-welcome-write-blog',
        
        'show_in_admin_bar'     => true,
        
        'show_in_nav_menus'     => true,
        
        'can_export'            => true,
        
        'has_archive'           => true,    
        
        'exclude_from_search'   => false,
        
        'publicly_queryable'    => true,
        
        'capability_type'       => 'page',
        
        );
        
        register_post_type( 'blog', $args );
        
        

  }
        
        add_action('init', 'custom_post_type', 0 );


add_action('init', 'create_post_taxonomies', 0);

// create two taxonomies, genres and writers for the post type "book"
function create_post_taxonomies()
{
    // Add new taxonomy, make it hierarchical (like categories)
    $labels = array(
        'name' => _x('Blog Category', 'taxonomy general name', 'mino') ,
        'singular_name' => _x('Blog Category', 'taxonomy singular name', 'mino') ,
        'search_items' => __('Search Blog Category', 'mino') ,
        'all_items' => __('All Blog Category', 'mino') ,
        'parent_item' => __('Parent Blog Category', 'mino') ,
        'parent_item_colon' => __('Parent Blog Category:', 'mino') ,
        'edit_item' => __('Edit Blog Category', 'mino') ,
        'update_item' => __('Update Blog Category', 'mino') ,
        'add_new_item' => __('Add New Blog Category', 'mino') ,
        'new_item_name' => __('New Blog Category Name', 'mino') ,
        'menu_name' => __('Blog Category', 'mino') ,
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array(
            'slug' => 'blogs'
        ) ,
    );

    register_taxonomy('blog-category', array(
        'post'
    ) , $args);

}

add_action( 'after_setup_theme', 'woocommerce_support' );
function woocommerce_support() {
   add_theme_support( 'woocommerce' );
}   

add_filter( 'wc_add_to_cart_message', 'remove_add_to_cart_message' );

function remove_add_to_cart_message() {
    return;
}

function woocommerce_template_loop_category_title( $category ) {
	?>
	<h4 class="mt-4">
		<?php
		echo esc_html( $category->name );

		if ( $category->count > 0 ) {
		echo apply_filters( 'woocommerce_subcategory_count_html', ' ', $category ); // WPCS: XSS ok.
		}

	?>
</h4>
	<?php
}

function woocommerce_template_loop_product_title() {
    echo wp_kses_post( '<h4 class="mt-4">' . get_the_title() . '</h4>' );
}

add_filter( 'template_include', function( $template ) {

    if ( ! is_singular() )
        return $template; // not single

    if ( 'solution' !== get_post_type() )
        return $template; // wrong post type

    if ( 0 === get_post()->post_parent )
        return $template; // not a child

    return locate_template( 'single-child-solution.php' );
});


function wpb_widgets_init() {
 
    register_sidebar( array(
        'name' =>__( 'Filter', 'wpb'),
        'id' => 'filter3',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
        'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
	register_sidebar( array(
        'name' =>__( 'Product Filter', 'wpb'),
        'id' => 'productfilter',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
       'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
	register_sidebar( array(
        'name' =>__( 'Digital Duplicators Filter', 'wpb'),
        'id' => 'digitalproductfilter',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
       'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
	register_sidebar( array(
        'name' =>__( 'Wide Format MFPs Filter', 'wpb'),
        'id' => 'wideproductfilter',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
       'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
	register_sidebar( array(
        'name' =>__( 'Production Printers Filter', 'wpb'),
        'id' => 'productionproductfilter',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
       'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
	register_sidebar( array(
        'name' =>__( 'Laser Printer Filter', 'wpb'),
        'id' => 'laserproductfilter',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
       'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
	register_sidebar( array(
        'name' =>__( 'Multi-Function Printers Filter', 'wpb'),
        'id' => 'multiproductfilter',
        'description' => __( 'Appears on the static front page template', 'wpb' ),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
       'before_title' => '<h4 class="filter-title">',
        'after_title' => '</h4>',
    ) );
	
    }
 
add_action( 'widgets_init', 'wpb_widgets_init' );




function modify_shop_product_image ( $img, $product, $size, $attr, $placeholder ) {
    $alt_tag = 'alt=';
    $pos = stripos( $img, 'alt=' ) + strlen( $alt_tag ) + 1;
    return substr_replace($img, $product->get_name(), $pos, 0);
}

add_action( 'woocommerce_product_get_image', 'modify_shop_product_image', 10, 5 );

add_action( 'widgets_init', 'wpb_widgets_init' );

function mu_hide_plugins_network( $plugins ) {
    if( in_array( 'woo-smart-compare/wpc-smart-compare.php', array_keys( $plugins ) ) ) {
        unset( $plugins['woo-smart-compare/wpc-smart-compare.php'] );
    }
    return $plugins;
}add_filter( 'all_plugins', 'mu_hide_plugins_network' );

function hide_acf_pro_from_plugin_list($plugins) {
  // Replace 'advanced-custom-fields-pro' with the correct plugin folder name if needed
  unset($plugins['advanced-custom-fields-pro/acf.php']);
  return $plugins;
}

add_filter('all_plugins', 'hide_acf_pro_from_plugin_list');


add_filter('wpcf7_validate_email*', 'validate_unique_email_subscription', 20, 2);

function validate_unique_email_subscription($result, $tag) {
    $tag_name = $tag['name'];

    if ($tag_name === 'email-4') { // Replace 'email-4' with your email field name
        $email = isset($_POST[$tag_name]) ? sanitize_email($_POST[$tag_name]) : '';

        if (!empty($email) && email_already_subscribed($email)) {
            $result->invalidate($tag, "This email address is already subscribed.");
        }
    }

    return $result;
}

function email_already_subscribed($email) {
    global $wpdb;

    // Check Flamingo inbound messages for the email
    $exists = $wpdb->get_var($wpdb->prepare("
        SELECT COUNT(*) 
        FROM {$wpdb->prefix}postmeta 
        WHERE meta_key = '_field_email-4' AND meta_value = %s
    ", $email));

    return $exists > 0;
}

// Add a custom class to error messages
add_filter('wpcf7_form_response_output', 'add_custom_class_to_error_message', 10, 2);
function add_custom_class_to_error_message($output, $class) {
    $output = str_replace('class="wpcf7-response-output', 'class="wpcf7-response-output custom-error-class', $output);
    return $output;
}

add_action('admin_menu', function() {
    remove_menu_page('edit.php?post_type=acf-field-group');
});
