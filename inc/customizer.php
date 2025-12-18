<?php
/**
 * Business Incubator Theme Customizer
 *
 * @package Business Incubator
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function business_incubator_customize_register( $wp_customize ) {

	function business_incubator_sanitize_dropdown_pages( $page_id, $setting ) {
  		$page_id = absint( $page_id );
  		return ( 'publish' == get_post_status( $page_id ) ? $page_id : $setting->default );
	}

	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';

	wp_enqueue_style('business-incubator-customize-controls', trailingslashit(esc_url(get_template_directory_uri())).'/css/customize-controls.css');

	// Enable / Disable Logo
	$wp_customize->add_setting('business_incubator_logo_enable',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control( 'business_incubator_logo_enable', array(
		'settings' => 'business_incubator_logo_enable',
		'section'   => 'title_tagline',
		'label'     => __('Enable Logo','business-incubator'),
		'type'      => 'checkbox'
	));

	//Logo
    $wp_customize->add_setting('business_incubator_logo_width', array(
        'default' => 200,
        'transport' => 'refresh',
        'sanitize_callback' => 'business_incubator_sanitize_integer'
    ));
    $wp_customize->add_control(new Business_Incubator_Slider_Custom_Control($wp_customize, 'business_incubator_logo_width', array(
    	'label'          => __( 'Logo Width', 'business-incubator'),
        'section' => 'title_tagline',
        'settings' => 'business_incubator_logo_width',
        'input_attrs' => array(
            'step' => 1,
            'min' => 0,
            'max' => 300,
        ),
    )));

	// color site title
	$wp_customize->add_setting('business_incubator_sitetitle_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));

	$wp_customize->add_control( 'business_incubator_sitetitle_color', array(
	   'settings' => 'business_incubator_sitetitle_color',
	   'section'   => 'title_tagline',
	   'label' => __('Site Title Color', 'business-incubator'),
	   'type'      => 'color'
	));

	$wp_customize->add_setting('business_incubator_title_enable',array(
		'default' => true,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control( 'business_incubator_title_enable', array(
	   'settings' => 'business_incubator_title_enable',
	   'section'   => 'title_tagline',
	   'label'     => __('Enable Site Title','business-incubator'),
	   'type'      => 'checkbox'
	));

	// color site tagline
	$wp_customize->add_setting('business_incubator_sitetagline_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_sitetagline_color', array(
	   'settings' => 'business_incubator_sitetagline_color',
	   'section'   => 'title_tagline',
	   'label' => __('Site Tagline Color', 'business-incubator'),
	   'type'      => 'color'
	));

	$wp_customize->add_setting('business_incubator_tagline_enable',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control( 'business_incubator_tagline_enable', array(
	   'settings' => 'business_incubator_tagline_enable',
	   'section'   => 'title_tagline',
	   'label'     => __('Enable Site Tagline','business-incubator'),
	   'type'      => 'checkbox'
	));

	// woocommerce section
	$wp_customize->add_section('business_incubator_woocommerce_page_settings', array(
		'title'    => __('WooCommerce Page Settings', 'business-incubator'),
		'priority' => null,
		'panel'    => 'woocommerce',
	));

	$wp_customize->add_setting('business_incubator_shop_page_sidebar',array(
		'default' => false,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
	 ));
	 $wp_customize->add_control('business_incubator_shop_page_sidebar',array(
		'type' => 'checkbox',
		'label' => __(' Check To Enable Shop page sidebar','business-incubator'),
		'section' => 'business_incubator_woocommerce_page_settings',
	 ));

    // shop page sidebar alignment
    $wp_customize->add_setting('business_incubator_shop_page_sidebar_position', array(
		'default'           => 'Right Sidebar',
		'sanitize_callback' => 'business_incubator_sanitize_choices',
	));
	$wp_customize->add_control('business_incubator_shop_page_sidebar_position',array(
		'type'           => 'radio',
		'label'          => __('Shop Page Sidebar', 'business-incubator'),
		'section'        => 'business_incubator_woocommerce_page_settings',
		'choices'        => array(
			'Left Sidebar'  => __('Left Sidebar', 'business-incubator'),
			'Right Sidebar' => __('Right Sidebar', 'business-incubator'),
		),
	));	 

	$wp_customize->add_setting('business_incubator_wooproducts_nav',array(
		'default' => 'Yes',
		'sanitize_callback'	=> 'business_incubator_sanitize_choices'
	 ));
	 $wp_customize->add_control('business_incubator_wooproducts_nav',array(
		'type' => 'select',
		'label' => __('Shop Page Products Navigation','business-incubator'),
		'choices' => array(
			 'Yes' => __('Yes','business-incubator'),
			 'No' => __('No','business-incubator'),
		 ),
		'section' => 'business_incubator_woocommerce_page_settings',
	 ));

	 $wp_customize->add_setting( 'business_incubator_single_page_sidebar',array(
		'default' => false,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
    ) );
    $wp_customize->add_control('business_incubator_single_page_sidebar',array(
    	'type' => 'checkbox',
       	'label' => __('Check To Enable Single Product Page Sidebar','business-incubator'),
		'section' => 'business_incubator_woocommerce_page_settings'
    ));

	// single product page sidebar alignment
    $wp_customize->add_setting('business_incubator_single_product_page_layout', array(
		'default'           => 'Right Sidebar',
		'sanitize_callback' => 'business_incubator_sanitize_choices',
	));
	$wp_customize->add_control('business_incubator_single_product_page_layout',array(
		'type'           => 'radio',
		'label'          => __('Single product Page Sidebar', 'business-incubator'),
		'section'        => 'business_incubator_woocommerce_page_settings',
		'choices'        => array(
			'Left Sidebar'  => __('Left Sidebar', 'business-incubator'),
			'Right Sidebar' => __('Right Sidebar', 'business-incubator'),
		),
	));

	$wp_customize->add_setting('business_incubator_related_product_enable',array(
		'default' => true,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
	));
	$wp_customize->add_control('business_incubator_related_product_enable',array(
		'type' => 'checkbox',
		'label' => __('Check To Enable Related product','business-incubator'),
		'section' => 'business_incubator_woocommerce_page_settings',
	));

	$wp_customize->add_setting( 'business_incubator_woo_product_img_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'business_incubator_sanitize_integer'
    ) );
    $wp_customize->add_control(new Business_Incubator_Slider_Custom_Control( $wp_customize, 'business_incubator_woo_product_img_border_radius',array(
		'label'	=> esc_html__('Woo Product Img Border Radius','business-incubator'),
		'section'=> 'business_incubator_woocommerce_page_settings',
		'settings'=>'business_incubator_woo_product_img_border_radius',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 100,
        ),
	)));

	// Add a setting for number of products per row
    $wp_customize->add_setting('business_incubator_products_per_row', array(
	    'default'   => '4',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'business_incubator_sanitize_integer'  
    ));

   	$wp_customize->add_control('business_incubator_products_per_row', array(
	   'label'    => __('Products Per Row', 'business-incubator'),
	   'section'  => 'business_incubator_woocommerce_page_settings',
	   'settings' => 'business_incubator_products_per_row',
	   'type'     => 'select',
	   'choices'  => array(
			'2' => '2',
			'3' => '3',
			'4' => '4',
	  ),
   	) );
   
   	// Add a setting for the number of products per page
	$wp_customize->add_setting('business_incubator_products_per_page', array(
		'default'   => '8',
		'transport' => 'refresh',
		'sanitize_callback' => 'business_incubator_sanitize_integer'
	));

	$wp_customize->add_control('business_incubator_products_per_page', array(
		'label'    => __('Products Per Page', 'business-incubator'),
		'section'  => 'business_incubator_woocommerce_page_settings',
		'settings' => 'business_incubator_products_per_page',
		'type'     => 'number',
		'input_attrs' => array(
			'min'  => 1,
			'step' => 1,
		),
	));

	//Theme Options
	$wp_customize->add_panel( 'business_incubator_panel_area', array(
		'priority' => 10,
		'capability' => 'edit_theme_options',
		'title' => __( 'Theme Options Panel', 'business-incubator' ),
	) );

	//Site Layout Section
	$wp_customize->add_section('business_incubator_site_layoutsec',array(
		'title'	=> __('Manage Site Layout Section ','business-incubator'),
		'description' => __('<p class="sec-title">Manage Site Layout Section</p>','business-incubator'),
		'priority'	=> 1,
		'panel' => 'business_incubator_panel_area',
	));

	$wp_customize->add_setting('business_incubator_preloader',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control( 'business_incubator_preloader', array(
	   'section'   => 'business_incubator_site_layoutsec',
	   'label'	=> __('Check to Show preloader','business-incubator'),
	   'type'      => 'checkbox'
 	));	

	$wp_customize->add_setting('business_incubator_box_layout',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control( 'business_incubator_box_layout', array(
	   'section'   => 'business_incubator_site_layoutsec',
	   'label'	=> __('Check to Show Box Layout','business-incubator'),
	   'type'      => 'checkbox'
 	));

	$wp_customize->add_setting( 'business_incubator_site_layoutsec_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_site_layoutsec_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_site_layoutsec'
	));

	//Global Color
	$wp_customize->add_section('business_incubator_global_color', array(
		'title'    => __('Manage Global Color Section', 'business-incubator'),
		'panel'    => 'business_incubator_panel_area',
	));

	$wp_customize->add_setting('business_incubator_first_color', array(
		'default'           => '#00AEEF',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'business_incubator_first_color', array(
		'label'    => __('Theme Color', 'business-incubator'),
		'section'  => 'business_incubator_global_color',
		'settings' => 'business_incubator_first_color',
	)));

	$wp_customize->add_setting('business_incubator_second_color', array(
		'default'           => '#0F1840',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'business_incubator_second_color', array(
		'label'    => __('Theme Color', 'business-incubator'),
		'section'  => 'business_incubator_global_color',
		'settings' => 'business_incubator_second_color',
	)));

	$wp_customize->add_setting( 'business_incubator_global_color_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_global_color_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_global_color'
	));
	
	// Header Section
	$wp_customize->add_section('business_incubator_topbar_section',array(
	    'title' => __('Manage Header Section','business-incubator'),
	    'description' => __('<p class="sec-title">Manage Header Section</p>', 'business-incubator'),
	    'priority'  => null,
	    'panel' => 'business_incubator_panel_area',
	));	

	$wp_customize->add_setting('business_incubator_enable_topbar',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_enable_topbar', array(
	   'settings' => 'business_incubator_enable_topbar',
	   'section'   => 'business_incubator_topbar_section',
	   'label'     => __('Check To Enable This Section','business-incubator'),
	   'type'      => 'checkbox'
	));

 	$wp_customize->add_setting('business_incubator_phone_number',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_phone_number',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_phone_number', array(
	   'settings' => 'business_incubator_phone_number',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Add Phone Number', 'business-incubator'),
	   'type'      => 'text'
	));

 	$wp_customize->add_setting('business_incubator_email_address',array(
		'default' => '',
		'sanitize_callback' => 'sanitize_email',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_email_address', array(
	   'settings' => 'business_incubator_email_address',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Add Email Address', 'business-incubator'),
	   'type'      => 'text'
	));

	$wp_customize->add_setting('business_incubator_instagram_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_instagram_link', array(
	   'settings' => 'business_incubator_instagram_link',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Instagram Link', 'business-incubator'),
	   'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_fb_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_fb_link', array(
	   'settings' => 'business_incubator_fb_link',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Facebook Link', 'business-incubator'),
	   'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_linkedin_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_linkedin_link', array(
	   'settings' => 'business_incubator_linkedin_link',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Linkedin Link', 'business-incubator'),
	   'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_twitter_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_twitter_link', array(
	   'settings' => 'business_incubator_twitter_link',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Twitter Link', 'business-incubator'),
	   'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_header_btn_text',array(
		'default' => '',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_header_btn_text', array(
	   'settings' => 'business_incubator_header_btn_text',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Add Button Text', 'business-incubator'),
	   'type'      => 'text'
	));

	$wp_customize->add_setting('business_incubator_header_btn_url',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_header_btn_url', array(
	   'settings' => 'business_incubator_header_btn_url',
	   'section'   => 'business_incubator_topbar_section',
	   'label' => __('Add Button URL', 'business-incubator'),
	   'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_stickyheader',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control( 'business_incubator_stickyheader', array(
	   'section'   => 'business_incubator_topbar_section',
	   'label'	=> __('Check To Show Sticky Header','business-incubator'),
	   'type'      => 'checkbox'
 	));

	 $wp_customize->add_setting( 'business_incubator_topbar_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_topbar_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_topbar_section'
	));

	// Banner Section
	$wp_customize->add_section('business_incubator_banner_section',array(
	    'title' => __('Manage Banner Section','business-incubator'),
	    'priority'  => null,
	    'description'	=> __('<p class="sec-title">Manage Banner Section</p> Select Page from the Dropdowns for banner, Also use the given a transparent image.','business-incubator'),
	    'panel' => 'business_incubator_panel_area',
	));	

	$wp_customize->add_setting('business_incubator_banner',array(
		'default' => false,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_banner', array(
	   'settings' => 'business_incubator_banner',
	   'section'   => 'business_incubator_banner_section',
	   'label'     => __('Check To Enable This Section','business-incubator'),
	   'type'      => 'checkbox'
	));

	// Page Dropdown
	$wp_customize->add_setting('business_incubator_banner_pageboxes', array(
	    'default'           => '0',
	    'capability'        => 'edit_theme_options',
	    'sanitize_callback' => 'business_incubator_sanitize_dropdown_pages',
	));
	$wp_customize->add_control('business_incubator_banner_pageboxes', array(
	    'type'     => 'dropdown-pages',
	    'label'    => __('Select Page to display Banner', 'business-incubator'),
	    'section'  => 'business_incubator_banner_section',
	));

	// Button Text
	$wp_customize->add_setting('business_incubator_button_text', array(
	    'default'           => 'Our Service',
	    'sanitize_callback' => 'sanitize_text_field',
	    'capability'        => 'edit_theme_options',
	));
	$wp_customize->add_control('business_incubator_button_text', array(
	    'settings' => 'business_incubator_button_text',
	    'section'  => 'business_incubator_banner_section',
	    'label'    => __('Add Banner Button Text', 'business-incubator'),
	    'type'     => 'text',
	));

	// Button Link
	$wp_customize->add_setting('business_incubator_button_link_banner', array(
	    'default'           => '',
	    'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control('business_incubator_button_link_banner', array(
	    'label'    => __('Add Banner Button Link', 'business-incubator'),
	    'section'  => 'business_incubator_banner_section',
	    'type'     => 'url',
	));

	$wp_customize->add_setting( 'business_incubator_banner_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_banner_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_banner_section'
	));

	// Startup Section
	$wp_customize->add_section('business_incubator_startup_section', array(
	    'title'       => __('Manage Startup Section', 'business-incubator'),
	    'description' => __('<p class="sec-title">Manage Startup Section</p>', 'business-incubator'),
	    'priority'    => null,
	    'panel'       => 'business_incubator_panel_area',
	));

	$wp_customize->add_setting('business_incubator_disabled_startup_section', array(
	    'default'           => false,
	    'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	    'capability'        => 'edit_theme_options',
	));
	$wp_customize->add_control('business_incubator_disabled_startup_section', array(
	    'settings' => 'business_incubator_disabled_startup_section',
	    'section'  => 'business_incubator_startup_section',
	    'label'    => __('Check To Enable Section', 'business-incubator'),
	    'type'     => 'checkbox',
	));

	$wp_customize->add_setting('business_incubator_startup_sec_text', array(
	    'default'           => '',
	    'sanitize_callback' => 'sanitize_text_field',
	    'capability'        => 'edit_theme_options',
	));
	$wp_customize->add_control('business_incubator_startup_sec_text', array(
	    'settings' => 'business_incubator_startup_sec_text',
	    'section'  => 'business_incubator_startup_section',
	    'label'    => __('Add Startup Section Sub-title', 'business-incubator'),
	    'type'     => 'text',
	));

	$wp_customize->add_setting('business_incubator_startup_sec_title', array(
	    'default'           => '',
	    'sanitize_callback' => 'sanitize_text_field',
	    'capability'        => 'edit_theme_options',
	));
	$wp_customize->add_control('business_incubator_startup_sec_title', array(
	    'settings' => 'business_incubator_startup_sec_title',
	    'section'  => 'business_incubator_startup_section',
	    'label'    => __('Add Startup Section Title', 'business-incubator'),
	    'type'     => 'text',
	));

	$business_incubator_args = array('numberposts' => -1);
	$business_incubator_post_list = get_posts($business_incubator_args);
	$business_incubator_i = 0;
	$business_incubator_pst[]='Select';
	foreach($business_incubator_post_list as $business_incubator_post){
		$business_incubator_pst[$business_incubator_post->ID] = $business_incubator_post->post_title;
	}

	for ( $business_incubator_i = 1; $business_incubator_i <= 3; $business_incubator_i++ ) {
		$wp_customize->add_setting('business_incubator_select_post'.$business_incubator_i,array(
			'sanitize_callback' => 'business_incubator_sanitize_choices',
		));
		$wp_customize->add_control('business_incubator_select_post'.$business_incubator_i,array(
			'type'    => 'select',
			'choices' => $business_incubator_pst,
			'label' => __('Select Post','business-incubator'),
			'section' => 'business_incubator_startup_section',
		));

		$wp_customize->add_setting('business_incubator_select_startup_icon'.$business_incubator_i,array(
            'default'=> '',
            'sanitize_callback' => 'sanitize_text_field'
        ));
            $wp_customize->add_control('business_incubator_select_startup_icon'.$business_incubator_i,array(
            'label' => __('Icon ','business-incubator').$business_incubator_i,
            'description' => __('Fontawesome Icon (e.g., fa-solid fa-landmark)','business-incubator'),
            'section'=> 'business_incubator_startup_section',
            'type'=> 'text'
        ));
	}

	$wp_customize->add_setting( 'business_incubator_startup_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_startup_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_startup_section'
	));

	//Blog post
	$wp_customize->add_section('business_incubator_blog_post_settings',array(
        'title' => __('Manage Post Section', 'business-incubator'),
        'priority' => null,
        'panel' => 'business_incubator_panel_area'
    ) );

	$wp_customize->add_setting('business_incubator_metafields_date', array(
	    'default' => true,
	    'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control('business_incubator_metafields_date', array(
	    'settings' => 'business_incubator_metafields_date', 
	    'section'   => 'business_incubator_blog_post_settings',
	    'label'     => __('Check to Enable Date', 'business-incubator'),
	    'type'      => 'checkbox',
	));

	$wp_customize->add_setting('business_incubator_metafields_comments', array(
		'default' => true,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));	
	$wp_customize->add_control('business_incubator_metafields_comments', array(
		'settings' => 'business_incubator_metafields_comments',
		'section'  => 'business_incubator_blog_post_settings',
		'label'    => __('Check to Enable Comments', 'business-incubator'),
		'type'     => 'checkbox',
	));

	$wp_customize->add_setting('business_incubator_metafields_author', array(
		'default' => true,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control('business_incubator_metafields_author', array(
		'settings' => 'business_incubator_metafields_author',
		'section'  => 'business_incubator_blog_post_settings',
		'label'    => __('Check to Enable Author', 'business-incubator'),
		'type'     => 'checkbox',
	));		

	$wp_customize->add_setting('business_incubator_metafields_time', array(
		'default' => true,
		'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control('business_incubator_metafields_time', array(
		'settings' => 'business_incubator_metafields_time',
		'section'  => 'business_incubator_blog_post_settings',
		'label'    => __('Check to Enable Time', 'business-incubator'),
		'type'     => 'checkbox',
	));	

	$wp_customize->add_setting('business_incubator_metabox_seperator',array(
		'default' => '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_metabox_seperator',array(
		'type' => 'text',
		'label' => __('Metabox Seperator','business-incubator'),
		'description' => __('Ex: "/", "|", "-", ...','business-incubator'),
		'section' => 'business_incubator_blog_post_settings'
	)); 

    // Add Settings and Controls for Post Layout
	$wp_customize->add_setting('business_incubator_sidebar_post_layout',array(
		'default' => 'right',
		'sanitize_callback' => 'business_incubator_sanitize_choices'
	));
	$wp_customize->add_control('business_incubator_sidebar_post_layout',array(
		'type' => 'radio',
		'label'     => __('Theme Post Sidebar Position', 'business-incubator'),
		'description'   => __('This option work for blog page, archive page and search page.', 'business-incubator'),
		'section' => 'business_incubator_blog_post_settings',
		'choices' => array(
			'full' => __('Full','business-incubator'),
			'left' => __('Left','business-incubator'),
			'right' => __('Right','business-incubator'),
			'three-column' => __('Three Columns','business-incubator'),
			'four-column' => __('Four Columns','business-incubator'),
			'grid' => __('Grid Layout','business-incubator')
     ),
	) );

	$wp_customize->add_setting('business_incubator_blog_post_description_option',array(
    	'default'   => 'Excerpt Content', 
        'sanitize_callback' => 'business_incubator_sanitize_choices'
	));
	$wp_customize->add_control('business_incubator_blog_post_description_option',array(
        'type' => 'radio',
        'label' => __('Post Description Length','business-incubator'),
        'section' => 'business_incubator_blog_post_settings',
        'choices' => array(
            'No Content' => __('No Content','business-incubator'),
            'Excerpt Content' => __('Excerpt Content','business-incubator'),
            'Full Content' => __('Full Content','business-incubator'),
        ),
	) );

	$wp_customize->add_setting('business_incubator_blog_post_thumb',array(
        'sanitize_callback' => 'business_incubator_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('business_incubator_blog_post_thumb',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Show / Hide Blog Post Thumbnail', 'business-incubator'),
        'section'     => 'business_incubator_blog_post_settings',
    ));

    $wp_customize->add_setting( 'business_incubator_blog_post_page_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'business_incubator_sanitize_integer'
    ) );
    $wp_customize->add_control(new Business_Incubator_Slider_Custom_Control( $wp_customize, 'business_incubator_blog_post_page_image_box_shadow',array(
		'label'	=> esc_html__('Blog Page Image Box Shadow','business-incubator'),
		'section'=> 'business_incubator_blog_post_settings',
		'settings'=>'business_incubator_blog_post_page_image_box_shadow',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 100,
        ),
	)));

	$wp_customize->add_setting( 'business_incubator_blog_post_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_blog_post_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_blog_post_settings'
	));

	//Single Post Settings
	$wp_customize->add_section('business_incubator_single_post_settings',array(
		'title' => __('Manage Single Post Section', 'business-incubator'),
		'priority' => null,
		'panel' => 'business_incubator_panel_area'
	));

	$wp_customize->add_setting( 'business_incubator_single_page_breadcrumb',array(
		'default' => true,
        'sanitize_callback'	=> 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control('business_incubator_single_page_breadcrumb',array(
       'section' => 'business_incubator_single_post_settings',
	   'label' => __( 'Check To Enable Breadcrumb','business-incubator' ),
	   'type' => 'checkbox'
    ));	

	$wp_customize->add_setting('business_incubator_single_post_date',array(
		'default' => true,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
	));
	$wp_customize->add_control('business_incubator_single_post_date',array(
		'type' => 'checkbox',
		'label' => __('Enable / Disable Date ','business-incubator'),
		'section' => 'business_incubator_single_post_settings'
	));	

	$wp_customize->add_setting('business_incubator_single_post_author',array(
		'default' => true,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
	));
	$wp_customize->add_control('business_incubator_single_post_author',array(
		'type' => 'checkbox',
		'label' => __('Enable / Disable Author','business-incubator'),
		'section' => 'business_incubator_single_post_settings'
	));

	$wp_customize->add_setting('business_incubator_single_post_comment',array(
		'default' => true,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
	));
	$wp_customize->add_control('business_incubator_single_post_comment',array(
		'type' => 'checkbox',
		'label' => __('Enable / Disable Comments','business-incubator'),
		'section' => 'business_incubator_single_post_settings'
	));	

	$wp_customize->add_setting('business_incubator_single_post_time',array(
		'default' => true,
		'sanitize_callback'	=> 'business_incubator_sanitize_checkbox'
	));
	$wp_customize->add_control('business_incubator_single_post_time',array(
		'type' => 'checkbox',
		'label' => __('Enable / Disable Time','business-incubator'),
		'section' => 'business_incubator_single_post_settings'
	));	

	$wp_customize->add_setting('business_incubator_single_post_metabox_seperator',array(
		'default' => '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_single_post_metabox_seperator',array(
		'type' => 'text',
		'label' => __('Metabox Seperator','business-incubator'),
		'description' => __('Ex: "/", "|", "-", ...','business-incubator'),
		'section' => 'business_incubator_single_post_settings'
	)); 

	$wp_customize->add_setting('business_incubator_sidebar_single_post_layout',array(
    	'default' => 'right',
    	 'sanitize_callback' => 'business_incubator_sanitize_choices'
	));
	$wp_customize->add_control('business_incubator_sidebar_single_post_layout',array(
   		'type' => 'radio',
    	'label'     => __('Single post sidebar layout', 'business-incubator'),
     	'section' => 'business_incubator_single_post_settings',
     	'choices' => array(
			'full' => __('Full','business-incubator'),
			'left' => __('Left','business-incubator'),
			'right' => __('Right','business-incubator'),
     ),
	));

	$wp_customize->add_setting( 'business_incubator_single_post_page_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'business_incubator_sanitize_integer'
    ) );
    $wp_customize->add_control(new Business_Incubator_Slider_Custom_Control( $wp_customize, 'business_incubator_single_post_page_image_box_shadow',array(
		'label'	=> esc_html__('Single Post Image Box Shadow','business-incubator'),
		'section'=> 'business_incubator_single_post_settings',
		'settings'=>'business_incubator_single_post_page_image_box_shadow',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 100,
        ),
	)));

	$wp_customize->add_setting( 'business_incubator_single_post_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_single_post_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_single_post_settings'
	));

	//Page Settings
	$wp_customize->add_section('business_incubator_page_settings',array(
		'title' => __('Manage Page Section', 'business-incubator'),
		'priority' => null,
		'panel' => 'business_incubator_panel_area'
	));

	// Add Settings and Controls for Page Layout
	$wp_customize->add_setting('business_incubator_sidebar_page_layout',array(
		'default' => 'full',
			'sanitize_callback' => 'business_incubator_sanitize_choices'
	));
	$wp_customize->add_control('business_incubator_sidebar_page_layout',array(
		'type' => 'radio',
		'label'     => __('Theme Page Sidebar Position', 'business-incubator'),
		'section' => 'business_incubator_page_settings',
		'choices' => array(
			'left' => __('Left','business-incubator'),
			'right' => __('Right','business-incubator'),
			'full' => __('No Sidebar','business-incubator')
		),
	));	

	$wp_customize->add_setting( 'business_incubator_page_layout_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_page_layout_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_page_settings'
	));

	// 404 Page Settings
	$wp_customize->add_section('business_incubator_page_not_found', array(
		'title'	=> __('Manage 404 Page Section','business-incubator'),
		'priority'	=> null,
		'panel' => 'business_incubator_panel_area',
	));
	
	$wp_customize->add_setting('business_incubator_page_not_found_heading',array(
		'default'=> __('404 Not Found','business-incubator'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_page_not_found_heading',array(
		'label'	=> __('404 Heading','business-incubator'),
		'section'=> 'business_incubator_page_not_found',
		'type'=> 'text'
	));

	$wp_customize->add_setting('business_incubator_page_not_found_content',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('business_incubator_page_not_found_content',array(
		'label'	=> __('404 Text','business-incubator'),
		'input_attrs' => array(
			'placeholder' => __( 'Looks like you have taken a wrong turn.....Don\'t worry... it happens to the best of us.', 'business-incubator' ),
		),
		'section'=> 'business_incubator_page_not_found',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'business_incubator_page_not_found_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_page_not_found_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_page_not_found'
	));

	// Footer Section
	$wp_customize->add_section('business_incubator_footer', array(
		'title'	=> __('Manage Footer Section','business-incubator'),
		'description'	=> __('<p class="sec-title">Manage Footer Section</p>','business-incubator'),
		'priority'	=> null,
		'panel' => 'business_incubator_panel_area',
	));

	$wp_customize->add_setting('business_incubator_footer_widget', array(
	    'default' => true,
	    'sanitize_callback' => 'business_incubator_sanitize_checkbox',
	));
	$wp_customize->add_control('business_incubator_footer_widget', array(
	    'settings' => 'business_incubator_footer_widget',
	    'section'   => 'business_incubator_footer',
	    'label'     => __('Check to Enable Footer Widget', 'business-incubator'),
	    'type'      => 'checkbox',
	));

	//  footer bg color
	$wp_customize->add_setting('business_incubator_footerbg_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footerbg_color', array(
		'settings' => 'business_incubator_footerbg_color',
		'section'   => 'business_incubator_footer',
		'label' => __('Footer Background Color', 'business-incubator'),
		'type'      => 'color'
	));

	$wp_customize->add_setting('business_incubator_footer_bg_image',array(
        'default'   => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'business_incubator_footer_bg_image',array(
        'label' => __('Footer Background Image','business-incubator'),
        'section' => 'business_incubator_footer',
    )));

	$wp_customize->add_setting('business_incubator_footer_img_position',array(
		'default' => 'center center',
		'transport' => 'refresh',
		'sanitize_callback' => 'business_incubator_sanitize_choices'
	));
	$wp_customize->add_control('business_incubator_footer_img_position',array(
		'type' => 'select',
		'label' => __('Footer Image Position','business-incubator'),
		'section' => 'business_incubator_footer',
		'choices' 	=> array(
			'center center'   => esc_html__( 'Center', 'business-incubator' ),
			'center top'   => esc_html__( 'Top', 'business-incubator' ),
			'left center'   => esc_html__( 'Left', 'business-incubator' ),
			'right center'   => esc_html__( 'Right', 'business-incubator' ),
			'center bottom'   => esc_html__( 'Bottom', 'business-incubator' ),
		),
	));	

	$wp_customize->add_setting('business_incubator_footer_widget_areas',array(
		'default'           => 4,
		'sanitize_callback' => 'business_incubator_sanitize_choices',
	));
	$wp_customize->add_control('business_incubator_footer_widget_areas',array(
		'type'        => 'radio',
		'section' => 'business_incubator_footer',
		'label'       => __('Footer widget area', 'business-incubator'),
		'choices' => array(
		   '1'     => __('One', 'business-incubator'),
		   '2'     => __('Two', 'business-incubator'),
		   '3'     => __('Three', 'business-incubator'),
		   '4'     => __('Four', 'business-incubator')
		),
	));

	$wp_customize->add_setting('business_incubator_copyright_line',array(
		'default' => '',
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control( 'business_incubator_copyright_line', array(
	   'section' 	=> 'business_incubator_footer',
	   'label'	 	=> __('Copyright Line','business-incubator'),
	   'type'    	=> 'text',
	   'priority' 	=> null,
    ));

	$wp_customize->add_setting('business_incubator_copyright_link',array(
    	'default' => '',
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control( 'business_incubator_copyright_link', array(
	   'section' 	=> 'business_incubator_footer',
	   'label'	 	=> __('Copyright Link','business-incubator'),
	   'type'    	=> 'text',
	   'priority' 	=> null,
    ));

	//  footer coypright color
	$wp_customize->add_setting('business_incubator_footercoypright_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footercoypright_color', array(
	   'settings' => 'business_incubator_footercoypright_color',
	   'section'   => 'business_incubator_footer',
	   'label' => __('Coypright Color', 'business-incubator'),
	   'type'      => 'color'
	));

	//  footer title color
	$wp_customize->add_setting('business_incubator_footertitle_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footertitle_color', array(
	   'settings' => 'business_incubator_footertitle_color',
	   'section'   => 'business_incubator_footer',
	   'label' => __('Title Color', 'business-incubator'),
	   'type'      => 'color'
	));

	//  footer description color
	$wp_customize->add_setting('business_incubator_footerdescription_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footerdescription_color', array(
	   'settings' => 'business_incubator_footerdescription_color',
	   'section'   => 'business_incubator_footer',
	   'label' => __('Description Color', 'business-incubator'),
	   'type'      => 'color'
	));

	//  footer list color
	$wp_customize->add_setting('business_incubator_footerlist_color',array(
		'default' => '',
		'sanitize_callback' => 'business_incubator_sanitize_hex_color',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footerlist_color', array(
	   'settings' => 'business_incubator_footerlist_color',
	   'section'   => 'business_incubator_footer',
	   'label' => __('List Color', 'business-incubator'),
	   'type'      => 'color'
	));

	$wp_customize->add_setting('business_incubator_scroll_hide', array(
        'default' => true,
        'sanitize_callback' => 'business_incubator_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'business_incubator_scroll_hide',array(
        'label'          => __( 'Check To Show Scroll To Top', 'business-incubator' ),
        'section'        => 'business_incubator_footer',
        'settings'       => 'business_incubator_scroll_hide',
        'type'           => 'checkbox',
    )));

	$wp_customize->add_setting('business_incubator_scroll_position',array(
        'default' => 'Right',
        'sanitize_callback' => 'business_incubator_sanitize_choices'
    ));
    $wp_customize->add_control('business_incubator_scroll_position',array(
        'type' => 'radio',
        'section' => 'business_incubator_footer',
        'label'	 	=> __('Scroll To Top Positions','business-incubator'),
        'choices' => array(
            'Right' => __('Right','business-incubator'),
            'Left' => __('Left','business-incubator'),
            'Center' => __('Center','business-incubator')
        ),
    ) );

	$wp_customize->add_setting('business_incubator_scroll_text',array(
		'default'	=> __('TOP','business-incubator'),
		'sanitize_callback'	=> 'sanitize_text_field',
	));	
	$wp_customize->add_control('business_incubator_scroll_text',array(
		'label'	=> __('Scroll To Top Button Text','business-incubator'),
		'section'	=> 'business_incubator_footer',
		'type'		=> 'text'
	));

	$wp_customize->add_setting( 'business_incubator_scroll_top_shape', array(
		'default'           => 'circle',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	
	$wp_customize->add_control( 'business_incubator_scroll_top_shape', array(
		'label'    => __( 'Scroll to Top Button Shape', 'business-incubator' ),
		'section'  => 'business_incubator_footer',
		'settings' => 'business_incubator_scroll_top_shape',
		'type'     => 'radio',
		'choices'  => array(
			'box'        => __( 'Box', 'business-incubator' ),
			'curved' => __( 'Curved', 'business-incubator'),
			'circle'     => __( 'Circle', 'business-incubator' ),
		),
	) );

	$wp_customize->add_setting( 'business_incubator_footer_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_footer_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_footer'
	));
    
	// Footer Social Section
	$wp_customize->add_section('business_incubator_footer_social_icons', array(
		'title'	=> __('Manage Footer Social Section','business-incubator'),
		'description'	=> __('<p class="sec-title">Manage Footer Social Section</p>','business-incubator'),
		'priority'	=> null,
		'panel' => 'business_incubator_panel_area',
	));

	$wp_customize->add_setting('business_incubator_footer_facebook_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footer_facebook_link', array(
		'settings' => 'business_incubator_footer_facebook_link',
		'section'   => 'business_incubator_footer_social_icons',
		'label' => __('Facebook Link', 'business-incubator'),
		'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_footer_instagram_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footer_instagram_link', array(
		'settings' => 'business_incubator_footer_instagram_link',
		'section'   => 'business_incubator_footer_social_icons',
		'label' => __('Instagram Link', 'business-incubator'),
		'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_footer_pinterest_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footer_pinterest_link', array(
		'settings' => 'business_incubator_footer_pinterest_link',
		'section'   => 'business_incubator_footer_social_icons',
		'label' => __('Pinterest Link', 'business-incubator'),
		'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_footer_twitter_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footer_twitter_link', array(
		'settings' => 'business_incubator_footer_twitter_link',
		'section'   => 'business_incubator_footer_social_icons',
		'label' => __('Twitter Link', 'business-incubator'),
		'type'      => 'url'
	));

	$wp_customize->add_setting('business_incubator_footer_youtube_link',array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'business_incubator_footer_youtube_link', array(
		'settings' => 'business_incubator_footer_youtube_link',
		'section'   => 'business_incubator_footer_social_icons',
		'label' => __('Youtube Link', 'business-incubator'),
		'type'      => 'url'
	));

	$wp_customize->add_setting( 'business_incubator_footer_social_icons_settings_upgraded_features',array(
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('business_incubator_footer_social_icons_settings_upgraded_features', array(
		'type'=> 'hidden',
		'description' => "<span class='customizer-upgraded-features'>Unlock Premium Customization Features:
		<a target='_blank' href='". esc_url(BUSINESS_INCUBATOR_PREMIUM_PAGE) ." '>Upgrade to Pro</a></span>",
		'section' => 'business_incubator_footer_social_icons'
	));

	// Google Fonts
	$wp_customize->add_section( 'business_incubator_google_fonts_section', array(
		'title'       => __( 'Google Fonts', 'business-incubator' ),
		'priority'    => 24,
	) );

	$font_choices = array(
		'' => 'No Fonts',
		'Kaushan Script:' => 'Kaushan Script',
		'Emilys Candy:' => 'Emilys Candy',
		'Poppins:0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900' => 'Poppins',
		'Source Sans Pro:400,700,400italic,700italic' => 'Source Sans Pro',
		'Open Sans:400italic,700italic,400,700' => 'Open Sans',
		'Oswald:400,700' => 'Oswald',
		'Playfair Display:400,700,400italic' => 'Playfair Display',
		'Montserrat:400,700' => 'Montserrat',
		'Raleway:400,700' => 'Raleway',
		'Droid Sans:400,700' => 'Droid Sans',
		'Lato:400,700,400italic,700italic' => 'Lato',
		'Arvo:400,700,400italic,700italic' => 'Arvo',
		'Lora:400,700,400italic,700italic' => 'Lora',
		'Merriweather:400,300italic,300,400italic,700,700italic' => 'Merriweather',
		'Oxygen:400,300,700' => 'Oxygen',
		'PT Serif:400,700' => 'PT Serif',
		'PT Sans:400,700,400italic,700italic' => 'PT Sans',
		'PT Sans Narrow:400,700' => 'PT Sans Narrow',
		'Cabin:400,700,400italic' => 'Cabin',
		'Fjalla One:400' => 'Fjalla One',
		'Francois One:400' => 'Francois One',
		'Josefin Sans:400,300,600,700' => 'Josefin Sans',
		'Libre Baskerville:400,400italic,700' => 'Libre Baskerville',
		'Arimo:400,700,400italic,700italic' => 'Arimo',
		'Ubuntu:400,700,400italic,700italic' => 'Ubuntu',
		'Bitter:400,700,400italic' => 'Bitter',
		'Droid Serif:400,700,400italic,700italic' => 'Droid Serif',
		'Roboto:400,400italic,700,700italic' => 'Roboto',
		'Open Sans Condensed:700,300italic,300' => 'Open Sans Condensed',
		'Roboto Condensed:400italic,700italic,400,700' => 'Roboto Condensed',
		'Roboto Slab:400,700' => 'Roboto Slab',
		'Yanone Kaffeesatz:400,700' => 'Yanone Kaffeesatz',
		'Rokkitt:400' => 'Rokkitt',
	);

	$wp_customize->add_setting( 'business_incubator_headings_fonts', array(
		'sanitize_callback' => 'business_incubator_sanitize_fonts',
	));
	$wp_customize->add_control( 'business_incubator_headings_fonts', array(
		'type' => 'select',
		'description' => __('Select your desired font for the headings.', 'business-incubator'),
		'section' => 'business_incubator_google_fonts_section',
		'choices' => $font_choices
	));

	$wp_customize->add_setting( 'business_incubator_body_fonts', array(
		'sanitize_callback' => 'business_incubator_sanitize_fonts'
	));
	$wp_customize->add_control( 'business_incubator_body_fonts', array(
		'type' => 'select',
		'description' => __( 'Select your desired font for the body.', 'business-incubator' ),
		'section' => 'business_incubator_google_fonts_section',
		'choices' => $font_choices
	));
  
}
add_action( 'customize_register', 'business_incubator_customize_register' );

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function business_incubator_customize_preview_js() {
	wp_enqueue_script( 'business_incubator_customizer', esc_url(get_template_directory_uri()) . '/js/customize-preview.js', array( 'customize-preview' ), '20161510', true );
}
add_action( 'customize_preview_init', 'business_incubator_customize_preview_js' );
