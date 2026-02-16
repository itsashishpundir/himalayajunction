<?php
if (!defined('ABSPATH')) exit;

function himalayanmart_customizer_header_footer($wp_customize) {

	require_once get_template_directory() . '/inc/customizer/class-radio-image-control.php';

	$wp_customize->add_section('himalayanmart_header_footer', array(
		'title'       => __('Header & Footer Layout', 'himalayanmart'),
		'priority'    => 30,
		'description' => __('Choose different header and footer layouts.', 'himalayanmart'),
	));

	// Header Layout Setting
	$wp_customize->add_setting('himalayanmart_header_layout', array(
		'default'           => 'layout-1',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	));

	// Footer Layout Setting
	$wp_customize->add_setting('himalayanmart_footer_layout', array(
		'default'           => 'layout-1',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	));

	$img_base = get_template_directory_uri() . '/assets/img/customizer/';

	$wp_customize->add_control(new HimalayanMart_Radio_Image_Control(
		$wp_customize,
		'himalayanmart_header_layout',
		array(
			'label'       => __('Header Layout', 'himalayanmart'),
			'section'     => 'himalayanmart_header_footer',
			'description' => __('Choose a header design preset.', 'himalayanmart'),
			'choices'     => array(
				'layout-1' => array('label' => 'Layout 1', 'image' => $img_base . 'header-1.png'),
				'layout-2' => array('label' => 'Layout 2', 'image' => $img_base . 'header-2.png'),
				'layout-3' => array('label' => 'Layout 3', 'image' => $img_base . 'header-3.png'),
				'layout-4' => array('label' => 'Layout 4', 'image' => $img_base . 'header-4.png'),
				'layout-5' => array('label' => 'Layout 5', 'image' => $img_base . 'header-5.png'),
			),
		)
	));

	$wp_customize->add_control(new HimalayanMart_Radio_Image_Control(
		$wp_customize,
		'himalayanmart_footer_layout',
		array(
			'label'       => __('Footer Layout', 'himalayanmart'),
			'section'     => 'himalayanmart_header_footer',
			'description' => __('Choose a footer design preset.', 'himalayanmart'),
			'choices'     => array(
				'layout-1' => array('label' => 'Layout 1', 'image' => $img_base . 'footer-1.png'),
				'layout-2' => array('label' => 'Layout 2', 'image' => $img_base . 'footer-2.png'),
				'layout-3' => array('label' => 'Layout 3', 'image' => $img_base . 'footer-3.png'),
				'layout-4' => array('label' => 'Layout 4', 'image' => $img_base . 'footer-4.png'),
				'layout-5' => array('label' => 'Layout 5', 'image' => $img_base . 'footer-5.png'),
			),
		)
	));

	// Phone
	$wp_customize->add_setting('himalayanmart_phone', array(
		'default'           => '+91 98765 43210',
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control('himalayanmart_phone', array(
		'type'    => 'text',
		'section' => 'himalayanmart_header_footer',
		'label'   => __('Header Phone', 'himalayanmart'),
	));

	// Email
	$wp_customize->add_setting('himalayanmart_email', array(
		'default'           => 'support@example.com',
		'sanitize_callback' => 'sanitize_email',
	));
	$wp_customize->add_control('himalayanmart_email', array(
		'type'    => 'text',
		'section' => 'himalayanmart_header_footer',
		'label'   => __('Header Email', 'himalayanmart'),
	));
}
add_action('customize_register', 'himalayanmart_customizer_header_footer');
