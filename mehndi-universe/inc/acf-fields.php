<?php
/**
 * Programmatically register ACF Field Groups
 * Compatible with Free ACF plugin.
 *
 * @package Mehndi_Universe
 */

if ( function_exists( 'acf_add_local_field_group' ) ) {

	/**
	 * Group 1: Design Settings
	 */
	acf_add_local_field_group( array(
		'key' => 'group_design_settings',
		'title' => 'Design Settings',
		'fields' => array(
			// TAB 1: Design Details
			array(
				'key' => 'field_tab_details',
				'label' => 'Design Details',
				'name' => '',
				'type' => 'tab',
				'placement' => 'top',
				'endpoint' => 0,
			),
			array(
				'key' => 'field_design_style',
				'label' => 'Design Style',
				'name' => 'design_style',
				'type' => 'taxonomy',
				'taxonomy' => 'design_category',
				'field_type' => 'select',
				'allow_null' => 0,
				'add_term' => 0,
				'save_terms' => 1,
				'load_terms' => 1,
				'return_format' => 'object',
				'multiple' => 0,
			),
			array(
				'key' => 'field_hand_position',
				'label' => 'Hand Position',
				'name' => 'hand_position',
				'type' => 'select',
				'choices' => array(
					'Front Hand' => 'Front Hand',
					'Back Hand' => 'Back Hand',
					'Full Hand' => 'Full Hand',
					'Finger' => 'Finger',
					'Arm' => 'Arm',
					'Feet' => 'Feet',
				),
				'allow_null' => 0,
				'multiple' => 0,
				'ui' => 1,
				'ajax' => 0,
				'return_format' => 'value',
			),
			array(
				'key' => 'field_difficulty_level',
				'label' => 'Difficulty Level',
				'name' => 'difficulty_level',
				'type' => 'button_group',
				'choices' => array(
					'Beginner' => 'Beginner',
					'Intermediate' => 'Intermediate',
					'Advanced' => 'Advanced',
				),
				'allow_null' => 0,
				'default_value' => 'Beginner',
				'layout' => 'horizontal',
				'return_format' => 'value',
			),
			array(
				'key' => 'field_application_time',
				'label' => 'Application Time',
				'name' => 'application_time',
				'type' => 'text',
				'instructions' => 'e.g., "Under 20 min" or "2-3 Hours"',
			),
			array(
				'key' => 'field_is_featured',
				'label' => 'Is Featured?',
				'name' => 'is_featured',
				'type' => 'true_false',
				'instructions' => 'Marks designs for homepage feature blocks.',
				'message' => 'Yes, feature this design',
				'default_value' => 0,
				'ui' => 1,
			),

			// TAB 2: Content
			array(
				'key' => 'field_tab_content',
				'label' => 'Content',
				'name' => '',
				'type' => 'tab',
				'placement' => 'top',
				'endpoint' => 0,
			),
			array(
				'key' => 'field_design_description',
				'label' => 'Design Description',
				'name' => 'design_description',
				'type' => 'textarea',
				'instructions' => '100–150 words. Important for SEO.',
				'required' => 1,
				'rows' => 4,
			),
			array(
				'key' => 'field_pattern_elements',
				'label' => 'Pattern Elements',
				'name' => 'pattern_elements',
				'type' => 'text',
				'instructions' => 'Comma-separated motifs like "peacock, butterfly, dots".',
			),
			array(
				'key' => 'field_suitable_occasions',
				'label' => 'Suitable Occasions',
				'name' => 'suitable_occasions',
				'type' => 'text',
				'instructions' => 'e.g., "wedding, party, festival".',
			),
			array(
				'key' => 'field_inspiration_region',
				'label' => 'Inspiration Region',
				'name' => 'inspiration_region',
				'type' => 'text',
				'instructions' => 'e.g., "Arabic, Indian, Pakistani, Moroccan".',
			),

			// TAB 3: SEO AND METADATA
			array(
				'key' => 'field_tab_seo',
				'label' => 'SEO and Metadata',
				'name' => '',
				'type' => 'tab',
				'placement' => 'top',
				'endpoint' => 0,
			),
			array(
				'key' => 'field_seo_title',
				'label' => 'SEO Title',
				'name' => 'seo_title',
				'type' => 'text',
				'instructions' => 'Max 60 characters; include design style + hand position.',
				'maxlength' => 60,
			),
			array(
				'key' => 'field_seo_meta_description',
				'label' => 'SEO Meta Description',
				'name' => 'seo_meta_description',
				'type' => 'textarea',
				'instructions' => 'Max 155 characters; include occasion + difficulty naturally.',
				'maxlength' => 155,
				'rows' => 3,
			),
			array(
				'key' => 'field_image_alt_text',
				'label' => 'Image Alt Text',
				'name' => 'image_alt_text',
				'type' => 'text',
				'instructions' => 'Unique and descriptive; formula: "[Style] mehndi design with [motif] on [position]". Will be applied to all images.',
			),
			array(
				'key' => 'field_canonical_url_override',
				'label' => 'Canonical URL Override',
				'name' => 'canonical_url_override',
				'type' => 'url',
				'instructions' => 'Only for variant designs; leave blank in most cases.',
			),
			array(
				'key' => 'field_schema_keywords',
				'label' => 'Schema Keywords',
				'name' => 'schema_keywords',
				'type' => 'text',
				'instructions' => 'Comma-separated; used in JSON-LD ImageObject keywords.',
			),

			// TAB 4: DESIGN IMAGES
			array(
				'key' => 'field_tab_images',
				'label' => 'Design Images',
				'name' => '',
				'type' => 'tab',
				'placement' => 'top',
				'endpoint' => 0,
			),
			array(
				'key' => 'field_mobile_image_one',
				'label' => 'Mobile Image One',
				'name' => 'mobile_image_one',
				'type' => 'image',
				'instructions' => 'Secondary image for details view.',
				'return_format' => 'id',
				'preview_size' => 'medium',
				'library' => 'all',
			),
			array(
				'key' => 'field_mobile_image_two',
				'label' => 'Mobile Image Two',
				'name' => 'mobile_image_two',
				'type' => 'image',
				'instructions' => 'Tertiary image for details view.',
				'return_format' => 'id',
				'preview_size' => 'medium',
				'library' => 'all',
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'mehndi-designs',
				),
			),
		),
		'menu_order' => 0,
		'position' => 'normal',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen' => '',
		'active' => true,
		'description' => '',
	));

	/**
	 * Group 2: Home Page Settings (No Repeaters)
	 */
	acf_add_local_field_group( array(
		'key' => 'group_home_settings',
		'title' => 'Home Page Settings',
		'fields' => array(
			array(
				'key' => 'field_home_hero_title',
				'label' => 'Hero Title',
				'name' => 'home_hero_title',
				'type' => 'text',
			),
			array(
				'key' => 'field_home_hero_intro',
				'label' => 'Hero Intro Text',
				'name' => 'home_hero_intro',
				'type' => 'textarea',
				'rows' => 3,
			),
			
			// Section Titles
			array(
				'key' => 'field_tab_titles',
				'label' => 'Section Titles',
				'name' => '',
				'type' => 'tab',
			),
			array(
				'key' => 'field_home_featured_title',
				'label' => 'Featured Designs Title',
				'name' => 'home_featured_title',
				'type' => 'text',
				'default_value' => 'Featured Designs',
			),
			array(
				'key' => 'field_home_latest_title',
				'label' => 'Latest Designs Title',
				'name' => 'home_latest_title',
				'type' => 'text',
				'default_value' => 'Latest Designs',
			),
			array(
				'key' => 'field_home_categories_title',
				'label' => 'Categories Title',
				'name' => 'home_categories_title',
				'type' => 'text',
				'default_value' => 'Explore by Style',
			),
			
			// FAQs (Individual fields instead of repeater)
			array(
				'key' => 'field_tab_faqs',
				'label' => 'FAQs',
				'name' => '',
				'type' => 'tab',
			),
			array(
				'key' => 'field_faq_1_q',
				'label' => 'FAQ 1 Question',
				'name' => 'faq_1_q',
				'type' => 'text',
			),
			array(
				'key' => 'field_faq_1_a',
				'label' => 'FAQ 1 Answer',
				'name' => 'faq_1_a',
				'type' => 'textarea',
				'rows' => 3,
			),
			array(
				'key' => 'field_faq_2_q',
				'label' => 'FAQ 2 Question',
				'name' => 'faq_2_q',
				'type' => 'text',
			),
			array(
				'key' => 'field_faq_2_a',
				'label' => 'FAQ 2 Answer',
				'name' => 'faq_2_a',
				'type' => 'textarea',
				'rows' => 3,
			),
			array(
				'key' => 'field_faq_3_q',
				'label' => 'FAQ 3 Question',
				'name' => 'faq_3_q',
				'type' => 'text',
			),
			array(
				'key' => 'field_faq_3_a',
				'label' => 'FAQ 3 Answer',
				'name' => 'faq_3_a',
				'type' => 'textarea',
				'rows' => 3,
			),
			array(
				'key' => 'field_faq_4_q',
				'label' => 'FAQ 4 Question',
				'name' => 'faq_4_q',
				'type' => 'text',
			),
			array(
				'key' => 'field_faq_4_a',
				'label' => 'FAQ 4 Answer',
				'name' => 'faq_4_a',
				'type' => 'textarea',
				'rows' => 3,
			),

			// Why Choose Us
			array(
				'key' => 'field_tab_why_us',
				'label' => 'Why Choose Us',
				'name' => '',
				'type' => 'tab',
			),
			array(
				'key' => 'field_why_1_title',
				'label' => 'Reason 1 Title',
				'name' => 'why_1_title',
				'type' => 'text',
			),
			array(
				'key' => 'field_why_1_desc',
				'label' => 'Reason 1 Description',
				'name' => 'why_1_desc',
				'type' => 'textarea',
				'rows' => 2,
			),
			array(
				'key' => 'field_why_2_title',
				'label' => 'Reason 2 Title',
				'name' => 'why_2_title',
				'type' => 'text',
			),
			array(
				'key' => 'field_why_2_desc',
				'label' => 'Reason 2 Description',
				'name' => 'why_2_desc',
				'type' => 'textarea',
				'rows' => 2,
			),
			array(
				'key' => 'field_why_3_title',
				'label' => 'Reason 3 Title',
				'name' => 'why_3_title',
				'type' => 'text',
			),
			array(
				'key' => 'field_why_3_desc',
				'label' => 'Reason 3 Description',
				'name' => 'why_3_desc',
				'type' => 'textarea',
				'rows' => 2,
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'page_template',
					'operator' => '==',
					'value' => 'front-page.php',
				),
			),
		),
	));

	/**
	 * Group 3: Contact Details (Global/Options usually, but sticking to Page for Free ACF)
	 */
	acf_add_local_field_group( array(
		'key' => 'group_contact_settings',
		'title' => 'Contact Page Details',
		'fields' => array(
			array(
				'key' => 'field_contact_email',
				'label' => 'Email Address',
				'name' => 'contact_email',
				'type' => 'email',
			),
			array(
				'key' => 'field_contact_phone',
				'label' => 'Phone Number',
				'name' => 'contact_phone',
				'type' => 'text',
			),
			array(
				'key' => 'field_contact_address',
				'label' => 'Address',
				'name' => 'contact_address',
				'type' => 'textarea',
				'rows' => 3,
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'page_template',
					'operator' => '==',
					'value' => 'page-contact-us.php',
				),
			),
		),
	));

	/**
	 * Group 4: Category Settings
	 */
	acf_add_local_field_group( array(
		'key' => 'group_category_settings',
		'title' => 'Category Settings',
		'fields' => array(
			array(
				'key' => 'field_category_icon',
				'label' => 'Category Icon (SVG/Image)',
				'name' => 'category_icon',
				'type' => 'image',
				'instructions' => 'Upload a beautiful SVG icon or image for this category.',
				'return_format' => 'id',
				'preview_size' => 'thumbnail',
				'library' => 'all',
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'taxonomy',
					'operator' => '==',
					'value' => 'design_category',
				),
			),
		),
	));

}
