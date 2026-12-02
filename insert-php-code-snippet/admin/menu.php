<?php
if ( ! defined( 'ABSPATH' ) )
	 exit;

	 // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check of the current admin page slug to decide whether to start output buffering; no state is changed.
	 $xyz_ips_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	 if ( $xyz_ips_page === 'insert-php-code-snippet-manage' ) {
	     ob_start();
	 }
	 
if ( $xyz_ips_page === 'insert-php-code-snippet-suggest-features' ) {
	ob_start();
}
add_action('admin_menu', 'xyz_ips_menu');

function xyz_ips_menu(){
	
	add_menu_page('insert-php-code-snippet', 'Insert PHP Code Snippet', 'manage_options', 'insert-php-code-snippet-manage','xyz_ips_snippets',plugins_url('images/logo.png',XYZ_INSERT_PHP_PLUGIN_FILE));

	add_submenu_page('insert-php-code-snippet-manage', 'PHPCode Snippets', 'PHPCode Snippets', 'manage_options', 'insert-php-code-snippet-manage','xyz_ips_snippets');
	add_submenu_page('insert-php-code-snippet-manage', 'PHPCode Snippets - Manage settings', 'Settings', 'manage_options', 'insert-php-code-snippet-settings' ,'xyz_ips_settings');	
	add_submenu_page('insert-php-code-snippet-manage', 'PHPCode Snippets - About', 'About', 'manage_options', 'insert-php-code-snippet-about' ,'xyz_ips_about');
	add_submenu_page('insert-php-code-snippet-manage', 'PHPCode Snippets - Suggest Feature', 'Suggest a Feature', 'manage_options', 'insert-php-code-snippet-suggest-features' ,'xyz_ips_suggest_feature');
}

function xyz_ips_snippets(){
	$formflag = 0;
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing between admin sub-views; each destination performs its own nonce/capability checks before changing state.
	$xyz_ips_action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '';
	if ( $xyz_ips_action === 'snippet-delete' )
	{
		include(dirname( __FILE__ ) . '/snippet-delete.php');
		$formflag=1;
	}
	if ( $xyz_ips_action === 'snippet-edit' )
	{
		require( dirname( __FILE__ ) . '/header.php' );
		include(dirname( __FILE__ ) . '/snippet-edit.php');
		require( dirname( __FILE__ ) . '/footer.php' );
		$formflag=1;
	}
	if ( $xyz_ips_action === 'snippet-add' )
	{	
		require( dirname( __FILE__ ) . '/header.php' );
		require( dirname( __FILE__ ) . '/snippet-add.php' );
		require( dirname( __FILE__ ) . '/footer.php' );
		$formflag=1;
	}
	if ( $xyz_ips_action === 'snippet-status' )
	{
		require( dirname( __FILE__ ) . '/snippet-status.php' );
		$formflag=1;
	}
	if($formflag == 0){
		require( dirname( __FILE__ ) . '/header.php' );
		require( dirname( __FILE__ ) . '/snippets.php' );
		require( dirname( __FILE__ ) . '/footer.php' );
	}
}

function xyz_ips_settings()
{
	require( dirname( __FILE__ ) . '/header.php' );
	require( dirname( __FILE__ ) . '/settings.php' );
	require( dirname( __FILE__ ) . '/footer.php' );
	
}

function xyz_ips_about(){
	require( dirname( __FILE__ ) . '/header.php' );
	require( dirname( __FILE__ ) . '/about.php' );
	require( dirname( __FILE__ ) . '/footer.php' );
}
	
function xyz_ips_suggest_feature(){
	require( dirname( __FILE__ ) . '/header.php' );
	require( dirname( __FILE__ ) . '/suggest_feature.php' );
	require( dirname( __FILE__ ) . '/footer.php' );
}

function xyz_ips_add_style_script(){

	wp_enqueue_script('jquery');
	$current_version = xyz_ips_plugin_get_version();
	$notice_path = dirname( XYZ_INSERT_PHP_PLUGIN_FILE ) . '/js/notice.js';
	$style_path = dirname( XYZ_INSERT_PHP_PLUGIN_FILE ) . '/css/xyz_ips_styles.css';
	$notice_ver = $current_version . '.' . ( file_exists( $notice_path ) ? filemtime( $notice_path ) : '0' );
	$style_ver = $current_version . '.' . ( file_exists( $style_path ) ? filemtime( $style_path ) : '0' );
	// Register and enqueue script with versioning
	wp_register_script( 'xyz_ips_notice_script', plugins_url ('js/notice.js' , XYZ_INSERT_PHP_PLUGIN_FILE ),array('jquery'),$notice_ver,true);
	wp_enqueue_script( 'xyz_ips_notice_script' );
	
	// Register stylesheets
	wp_register_style('xyz_ips_font_awesome', plugins_url('css/font-awesome.min.css', XYZ_INSERT_PHP_PLUGIN_FILE), array(), '4.7.0');
	wp_enqueue_style('xyz_ips_font_awesome');
	wp_register_style('xyz_ips_style', plugins_url('css/xyz_ips_styles.css', XYZ_INSERT_PHP_PLUGIN_FILE), array('xyz_ips_font_awesome'), $style_ver);
	wp_enqueue_style('xyz_ips_style');
}
add_action('admin_enqueue_scripts', 'xyz_ips_add_style_script');

?>
