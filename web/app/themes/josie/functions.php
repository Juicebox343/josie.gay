<?php
/**
 * Josie Dot Gay functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */


 $roots_includes = array(
	'/config/body-class.php',
	'/config/connections.php'
  );
  
  foreach($roots_includes as $file){
	if(!$filepath = locate_template($file)) {
	  trigger_error("Error locating `$file` for inclusion!", E_USER_ERROR);
	}
  
	require_once $filepath;
  }
  unset($file, $filepath);

// Adds theme support for post formats.
if ( ! function_exists( 'josie_dot_gay_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function josie_dot_gay_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'josie_dot_gay_post_format_setup' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'josie_dot_gay_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function josie_dot_gay_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'josie_dot_gay_editor_style' );

// Enqueues style.css on the front.
if ( ! function_exists( 'josie_dot_gay_enqueue_styles' ) ) :
	/**
	 * Enqueues style.css on the front.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function josie_dot_gay_enqueue_styles() {
		wp_enqueue_style(
			'josie_dot_gay-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'josie_dot_gay_enqueue_styles' );

// Registers custom block styles.
if ( ! function_exists( 'josie_dot_gay_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function josie_dot_gay_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'josie_dot_gay' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'josie_dot_gay_block_styles' );

// Registers pattern categories.
if ( ! function_exists( 'josie_dot_gay_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function josie_dot_gay_pattern_categories() {

		register_block_pattern_category(
			'josie_dot_gay_page',
			array(
				'label'       => __( 'Pages', 'josie_dot_gay' ),
				'description' => __( 'A collection of full page layouts.', 'josie_dot_gay' ),
			)
		);

		register_block_pattern_category(
			'josie_dot_gay_post-format',
			array(
				'label'       => __( 'Post formats', 'josie_dot_gay' ),
				'description' => __( 'A collection of post format patterns.', 'josie_dot_gay' ),
			)
		);
	}
endif;
add_action( 'init', 'josie_dot_gay_pattern_categories' );

// Registers block binding sources.
if ( ! function_exists( 'josie_dot_gay_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function josie_dot_gay_register_block_bindings() {
		register_block_bindings_source(
			'josie_dot_gay/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'josie_dot_gay' ),
				'get_value_callback' => 'josie_dot_gay_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'josie_dot_gay_register_block_bindings' );

// Registers block binding callback function for the post format name.
if ( ! function_exists( 'josie_dot_gay_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function josie_dot_gay_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;
