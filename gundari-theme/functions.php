<?php
/**
 * Gundari Theme Functions
 *
 * @package Gundari
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GUNDARI_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function gundari_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
}
add_action( 'after_setup_theme', 'gundari_setup' );

/**
 * Enqueue scripts and styles.
 */
function gundari_scripts() {
	// Google Fonts
	wp_enqueue_style(
		'gundari-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Inter:wght@300;400;500;600&display=swap',
		array(),
		null
	);

	// Theme stylesheet
	wp_enqueue_style(
		'gundari-style',
		get_stylesheet_uri(),
		array( 'gundari-google-fonts' ),
		GUNDARI_VERSION
	);

	// Main JS
	wp_enqueue_script(
		'gundari-main',
		get_template_directory_uri() . '/js/main.js',
		array(),
		GUNDARI_VERSION,
		true
	);

	// Pass AJAX data to script
	wp_localize_script( 'gundari-main', 'gundariAjax', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'gundari_register_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'gundari_scripts' );

/**
 * Handle registration form AJAX submission.
 */
function gundari_handle_registration() {
	check_ajax_referer( 'gundari_register_nonce', 'nonce' );

	$first_name = sanitize_text_field( wp_unslash( $_POST['firstName'] ?? '' ) );
	$last_name  = sanitize_text_field( wp_unslash( $_POST['lastName'] ?? '' ) );
	$email      = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone      = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$interest   = sanitize_text_field( wp_unslash( $_POST['interest'] ?? '' ) );
	$message    = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please provide a valid email address.' ) );
	}

	// Send notification email to admin
	$to      = get_option( 'admin_email' );
	$subject = 'Gundari Registration: ' . $first_name . ' ' . $last_name;

	$body  = "New registration from Gundari Guntawong Residences:\n\n";
	$body .= "Name: {$first_name} {$last_name}\n";
	$body .= "Email: {$email}\n";
	$body .= "Phone: {$phone}\n";
	$body .= "Interested in: {$interest}\n";
	if ( $message ) {
		$body .= "Message: {$message}\n";
	}

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $email ) {
		$headers[] = 'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $email . '>';
	}

	wp_mail( $to, $subject, $body, $headers );

	wp_send_json_success( array( 'message' => 'Registration received successfully.' ) );
}
add_action( 'wp_ajax_gundari_register', 'gundari_handle_registration' );
add_action( 'wp_ajax_nopriv_gundari_register', 'gundari_handle_registration' );

/**
 * Helper: get theme image URL.
 */
function gundari_image_url( $filename ) {
	return esc_url( get_template_directory_uri() . '/images/' . $filename );
}
