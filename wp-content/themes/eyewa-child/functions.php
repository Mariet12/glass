<?php
if (!defined('ABSPATH')) { exit; }

add_action('after_setup_theme', function(){
	register_nav_menus([
		'primary' => __('القائمة الرئيسية', 'eyewa-child'),
	]);
});

add_action('widgets_init', function(){
	register_sidebar([
		'name' => __('تذييل 1', 'eyewa-child'),
		'id' => 'footer-1',
		'before_widget' => '<section class="widget">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title">',
		'after_title' => '</h2>',
	]);
	register_sidebar([
		'name' => __('تذييل 2', 'eyewa-child'),
		'id' => 'footer-2',
		'before_widget' => '<section class="widget">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title">',
		'after_title' => '</h2>',
	]);
	register_sidebar([
		'name' => __('تذييل 3', 'eyewa-child'),
		'id' => 'footer-3',
		'before_widget' => '<section class="widget">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title">',
		'after_title' => '</h2>',
	]);
});

add_action('wp_enqueue_scripts', function(){
	// خطوط Google (Tajawal للعربي)
	wp_enqueue_style('google-fonts-tajawal', 'https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700&display=swap', [], null);
	
	$parent = 'storefront-style';
	if (wp_style_is($parent, 'registered') || wp_style_is($parent, 'enqueued')) {
		wp_enqueue_style($parent);
	}
	wp_enqueue_style('eyewa-child-style', get_stylesheet_uri(), [$parent, 'google-fonts-tajawal'], '0.2.0');
	wp_enqueue_script('eyewa-child-theme', get_stylesheet_directory_uri().'/assets/js/theme.js', [], '0.2.0', true);
});
