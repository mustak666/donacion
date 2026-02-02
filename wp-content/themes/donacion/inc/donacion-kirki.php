<?php
// panel 
new \Kirki\Panel(
	'donacion_panel',
	[
		'priority'    => 10,
		'title'       => esc_html__( 'Donacion', 'donacion' ),
		'description' => esc_html__( 'Donacion Description.', 'donacion' ),
	]
);

// header info 
function donacion_header_info(){
    new \Kirki\Section(
        'donacion_header_info',
        [
            'title'       => esc_html__( 'Donacion Header Top Info', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Header Info Description', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_heder_top_bar',
            'label'       => esc_html__( 'Switch Header Top Bar', 'donacion' ),
            'description' => esc_html__( 'On/Off Your Header Top Bar', 'donacion' ),
            'section'     => 'donacion_header_info',
            'default'     => 'on',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'donasion_header_email',
            'label'       => esc_html__( 'Header Email', 'donacion' ),
            'section'     => 'donacion_header_info',
            'default'     => esc_html__( 'admin@domain.com', 'donacion' ),
            'active_callback' => [
                [
                    'setting'  => 'switch_heder_top_bar',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );

    new \Kirki\Field\Textarea(
        [
            'settings'    => 'donasion_header_phone',
            'label'       => esc_html__( 'Header Phone', 'donacion' ),
            'section'     => 'donacion_header_info',
            'default'     => esc_html__( '088889797697', 'donacion' ),
            'active_callback' => [
                [
                    'setting'  => 'switch_heder_top_bar',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );

    new \Kirki\Field\Textarea(
        [
            'settings'    => 'donasion_header_location',
            'label'       => esc_html__( 'Header Location', 'donacion' ),
            'section'     => 'donacion_header_info',
            'default'     => esc_html__( 'street 222, South Africa', 'donacion' ),
            'active_callback' => [
                [
                    'setting'  => 'switch_heder_top_bar',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
}
donacion_header_info();

// header main 
function donacion_header_main(){
    new \Kirki\Section(
        'donacion_header_main',
        [
            'title'       => esc_html__( 'Donacion Header', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Header Info Description', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );

    new \Kirki\Field\Slider(
        [
            'settings'    => 'header_resize',
            'label'       => esc_html__( 'Header Resize', 'donacion' ),
            'section'     => 'donacion_header_main',
            'default'     => 1478,
            'choices'     => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
        ]
    );

    new \Kirki\Field\Select(
        [
            'settings'    => 'header_select_global',
            'label'       => esc_html__( 'Select A Header Global', 'donacion' ),
            'section'     => 'donacion_header_main',
            'default'     => 'header_gb_1',
            'choices'     => [
                'header_gb_1' => esc_html__( 'Header Global 01', 'donacion' ),
                'header_gb_2' => esc_html__( 'Header Global 02', 'donacion' ),
                'header_gb_3' => esc_html__( 'Header Global 03', 'donacion' ),
            ],
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings'    => 'donasion_header_btn_text',
            'label'       => esc_html__( 'Header Btn Text', 'donacion' ),
            'section'     => 'donacion_header_main',
            'default'     => esc_html__( 'Make Donation', 'donacion' ),
            'active_callback' => [
                [
                    'setting'  => 'header_right_switch',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'donasion_header_btn_url',
            'label'       => esc_html__( 'Header Btn URL', 'donacion' ),
            'section'     => 'donacion_header_main',
            'default'     => esc_html__( '#', 'donacion' ),
            'active_callback' => [
                [
                    'setting'  => 'header_right_switch',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'header_right_switch',
            'label'       => esc_html__( 'Switch Header Right', 'donacion' ),
            'description' => esc_html__( 'On Off Your Header Right Part', 'donacion' ),
            'section'     => 'donacion_header_main',
            'default'     => 'off',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'header_bar_show_xl',
            'label'       => esc_html__( 'Header Bar Show XL', 'donacion' ),
            'description' => esc_html__( 'On Off Your Header Bar in XL Device', 'donacion' ),
            'section'     => 'donacion_header_main',
            'default'     => 'off',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
}
donacion_header_main();

// header logo 
function header_logos(){
    new \Kirki\Section(
        'donacion_header_logo',
        [
            'title'       => esc_html__( 'Donacion Logos', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Logo Description', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );
    new \Kirki\Field\Image(
        [
            'settings'    => 'header_logo_main',
            'label'       => esc_html__( 'Header Logo', 'donacion' ),
            'description' => esc_html__( 'The saved value will be the URL.', 'donacion' ),
            'section'     => 'donacion_header_logo',
            'default'     => get_template_directory_uri() . '/assets/img/logo/logo.png',
        ]
    );
    new \Kirki\Field\Image(
        [
            'settings'    => 'header_logo_vartical',
            'label'       => esc_html__( 'Header Logo Vartical', 'donacion' ),
            'description' => esc_html__( 'The saved value will be the URL.', 'donacion' ),
            'section'     => 'donacion_header_logo',
            'default'     => get_template_directory_uri() . '/assets/img/logo/logo-vertical.png',
        ]
    );
}
header_logos();

// socials 
function donacion_socials(){
    new \Kirki\Section(
        'donacion_social',
        [
            'title'       => esc_html__( 'Donacion Social', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Social Info Description', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'facbook_url',
            'label'       => esc_html__( 'Facbook URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'google_url',
            'label'       => esc_html__( 'Google URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );

    new \Kirki\Field\Textarea(
        [
            'settings'    => 'twitter_url',
            'label'       => esc_html__( 'Twitter URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'pinterest_url',
            'label'       => esc_html__( 'Pinterest URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'instragram_url',
            'label'       => esc_html__( 'Instragram URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'linkedin_url',
            'label'       => esc_html__( 'Linkedin URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'youtube_url',
            'label'       => esc_html__( 'Youtube URL', 'donacion' ),
            'section'     => 'donacion_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
}
donacion_socials();

// offcanvas 
function donacion_offcanvas(){
    new \Kirki\Section(
        'donacion_offcanvas',
        [
            'title'       => esc_html__( 'Donacion Offcanvas', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Offcanvas Description', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );

    // offcanvas logo 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_logo',
            'label'       => esc_html__( 'Switch Logo', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'priority'     => 1,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Image(
        [
            'settings'    => 'header_offcanvas_logo',
            'label'       => esc_html__( 'Offcanvas Logo', 'donacion' ),
            'description' => esc_html__( 'The saved value will be the URL.', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'priority'     => 1,
            'default'     => get_template_directory_uri() . '/assets/img/logo/logo.png',
            'active_callback' => [
                [
                    'setting'  => 'switch_offcanvas_logo',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
    // offcanvas logo 
    // offcanvas content 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_content',
            'label'       => esc_html__( 'Switch Content', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'priority'     => 2,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'offcanvas_title',
            'label'       => esc_html__( 'Offcanvas Title', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'priority'     => 2,
            'default'     => esc_html__( 'About Us','donacion'),
            'active_callback' => [
                [
                    'setting'  => 'switch_offcanvas_content',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'offcanvas_des',
            'label'       => esc_html__( 'Offcanvas Discription', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'priority'     => 2,
            'default'     => esc_html__( 'But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and will give you a complete account of the system and expound the actual teachings of the great explore', 'donacion' ),
            'active_callback' => [
                [
                    'setting'  => 'switch_offcanvas_content',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
    // offcanvas content 

    // offcanvas map 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_map',
            'label'       => esc_html__( 'Switch Map', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'priority'     => 3,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'offcanvas_map_url',
            'label'       => esc_html__( 'Offcanvas Map URL', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'priority'     => 3,
            'default'     => esc_html__( 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d29176.030811137334!2d90.3883827!3d23.924917699999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1605272373598!5m2!1sen!2sbd','donacion'),
            'active_callback' => [
                [
                    'setting'  => 'switch_offcanvas_map',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
    // offcanvas map 

    // offcanvas gallery 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_gallery',
            'label'       => esc_html__( 'Switch Gallery', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'priority'     => 4,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Repeater(
        [
            'settings'     => 'donacion_gallery_list',
            'label'        => esc_html__( 'Gallery List', 'donacion' ),
            'section'      => 'donacion_offcanvas',
            'priority'     => 4,
            'row_label'    => [
                'type'  => 'field',
                'value' => esc_html__( 'Offcanvas Gallery Items', 'donacion' ),
                'field' => 'gallery_items',
            ],
            'fields'       => [
                'gallery_items'   => [
                    'type'        => 'image',
                    'label'       => esc_html__( 'Gallery', 'donacion' ),
                    'description' => esc_html__( 'Uplode Your Gallery Image Here', 'donacion' ),
                ],

            ],
            'active_callback' => [
                [
                    'setting'  => 'switch_offcanvas_gallery',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
  // offcanvas gallery 

  // offcanvas Info 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_info',
            'label'       => esc_html__( 'Switch Offcanvas Info', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
             'priority'     => 5,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Repeater(
        [
            'settings'     => 'offcanvas_info_list',
            'label'        => esc_html__( 'Offcanvas Info List', 'donacion' ),
            'section'      => 'donacion_offcanvas',
            'priority'     => 5,
            'row_label'    => [
                'type'  => 'field',
                'value' => esc_html__( 'Offcanvas Info Items', 'donacion' ),
                'field' => array('offcanvas_info_icon','offcanvas_info_text','offcanvas_info_url'),
            ],
            'fields'       => [
                'offcanvas_info_icon'   => [
                    'type'        => 'textarea',
                    'label'       => esc_html__( 'Offcanvas Info Icon', 'donacion' ),
                    'description' => esc_html__( 'Peast Your Favicon And Fontawesome Icon Here', 'donacion' ),
                ],
                'offcanvas_info_url'   => [
                    'type'        => 'textarea',
                    'label'       => esc_html__( 'Offcanvas Info URl', 'donacion' ),
                    'description' => esc_html__( 'phone & mail', 'donacion' ),
                ],
                'offcanvas_info_text'   => [
                    'type'        => 'textarea',
                    'label'       => esc_html__( 'Offcanvas Info Text', 'donacion' ),
                    'description' => esc_html__( 'Type Your Text Here', 'donacion' ),
                ],

            ],
            'active_callback' => [
                [
                    'setting'  => 'switch_offcanvas_info',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ]
    );
  // offcanvas Info 


    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_form',
            'label'       => esc_html__( 'Switch Form', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_menu',
            'label'       => esc_html__( 'Switch Menu', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'switch_offcanvas_social',
            'label'       => esc_html__( 'Switch Offcanvas Social', 'donacion' ),
            'description' => esc_html__( 'On Off Control', 'donacion' ),
            'section'     => 'donacion_offcanvas',
            'default'     => 'on',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );
}
donacion_offcanvas();

// offcanvas social 
function donacion_offcanvas_socials(){
    new \Kirki\Section(
        'donacion_offcanvas_social',
        [
            'title'       => esc_html__( 'Donacion Offcanvas Social', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Offcanvas Social Info Description', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_facbook_url',
            'label'       => esc_html__( 'Facbook URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_google_url',
            'label'       => esc_html__( 'Google URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );

    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_twitter_url',
            'label'       => esc_html__( 'Twitter URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_pinterest_url',
            'label'       => esc_html__( 'Pinterest URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_instragram_url',
            'label'       => esc_html__( 'Instragram URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_linkedin_url',
            'label'       => esc_html__( 'Linkedin URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );
    new \Kirki\Field\Textarea(
        [
            'settings'    => 'off_youtube_url',
            'label'       => esc_html__( 'Youtube URL', 'donacion' ),
            'section'     => 'donacion_offcanvas_social',
            'default'     => esc_html__( '#', 'donacion' ),
        ]
    );

}
donacion_offcanvas_socials();


function donacion_footer_main(){
    new \Kirki\Section(
        'donacion_footer',
        [
            'title'       => esc_html__( 'Donacion Footer', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Footer', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );

    new \Kirki\Field\Select(
        [
            'settings'    => 'footer_select_global',
            'label'       => esc_html__( 'Select A Footer Global', 'donacion' ),
            'section'     => 'donacion_footer',
            'default'     => 'footer_gb_1',
            'choices'     => [
                'footer_gb_1' => esc_html__( 'Footer Global 01', 'donacion' ),
                'footer_gb_2' => esc_html__( 'Footer Global 02', 'donacion' ),
                'footer_gb_3' => esc_html__( 'Footer Global 03', 'donacion' ),
            ],
        ]
    );
    
    new \Kirki\Field\Image(
        [
            'settings'    => 'footer_bg_image',
            'label'       => esc_html__( 'Footer BG Image', 'donacion' ),
            'description' => esc_html__( 'The saved value will be the URL.', 'donacion' ),
            'section'     => 'donacion_footer',
            'default'     => get_template_directory_uri() . '/assets/img/footer/footer_bg.jpg',
            'active_callback' => [
                [
                    'setting'  => 'footer_select_global',
                    'operator' => '===',
                    'value'    => 'footer_gb_2',
                ],
            ],
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings'    => 'footer_bg_color',
            'label'       => __( 'Footer BG Color', 'donacion' ),
            'description' => esc_html__( 'Select Your Color Here', 'donacion' ),
            'section'     => 'donacion_footer',
            'default'     => '#111c2d',
            'active_callback' => [
                [
                    'setting'  => 'footer_select_global',
                    'operator' => '!=',
                    'value'    => 'footer_gb_2',
                ],
            ],
        ]
    );

    new \Kirki\Field\Repeater(
        [
            'settings' => 'footer_cta_items',
            'label'    => esc_html__( 'Footer CTA Items', 'donacion' ),
            'section'  => 'donacion_footer',
            'fields'   => [
                'footer_cta_bg'   => [
                    'type'        => 'color',
                    'label'       => esc_html__( 'Footer CTA Bg', 'donacion' ),
                    'description' => esc_html__( 'Select Your Bg Color', 'donacion' ),
                    'default'     => '#0b1523',
                ],
                'footer_cta_thumb'    => [
                    'type'        => 'image',
                    'label'       => esc_html__( 'Footer CTA Thumb', 'donacion' ),
                    'description' => esc_html__( 'Select Your CTA Thumb', 'donacion' ),
                    'default'     => get_template_directory_uri().'/assets/img/footer/fcta2_1.png',
                ],
                'footer_cta_title'    => [
                    'type'        => 'text',
                    'label'       => esc_html__( 'Footer CTA Title', 'donacion' ),
                    'description' => esc_html__( 'Type Your CTA Title', 'donacion' ),
                    'default'     => esc_html__( 'Help & Support Now', 'donacion' ),
                ],
                'footer_cta_content'    => [
                    'type'        => 'textarea',
                    'label'       => esc_html__( 'Footer CTA Content', 'donacion' ),
                    'description' => esc_html__( 'Type Your CTA Content', 'donacion' ),
                    'default'     => esc_html__( 'Might as well say Would you Could be you be mine? ', 'donacion' ),
                ],
                'footer_cta_btn'    => [
                    'type'        => 'text',
                    'label'       => esc_html__( 'Footer CTA Btn', 'donacion' ),
                    'description' => esc_html__( 'Type Your Btn text hear', 'donacion' ),
                    'default'     => esc_html__( 'Donate', 'donacion' ),
                ],
                'footer_cta_btn_url'    => [
                    'type'        => 'textarea',
                    'label'       => esc_html__( 'Footer CTA Btn URL', 'donacion' ),
                    'description' => esc_html__( 'Type Your Btn URl hear', 'donacion' ),
                    'default'     => esc_html__( '#', 'donacion' ),
                ],
            ],
            'active_callback' => [
                [
                    'setting'  => 'footer_select_global',
                    'operator' => '===',
                    'value'    => 'footer_gb_1',
                ],
            ],
        ]
    ); 
    new \Kirki\Field\Text(
        [
            'settings'    => 'footer_copyright',
            'label'       => esc_html__( 'Footer Copyrights', 'donacion' ),
            'section'     => 'donacion_footer',
            'default'     => esc_html__( 'Copyright © 2021 All Rights Reserved by ThemePure', 'donacion' ),
        ]
    );
}
donacion_footer_main();

function donacion_breadcrumb_global(){
    new \Kirki\Section(
        'donacion_breadcrumb',
        [
            'title'       => esc_html__( 'Donacion Breadcrumb', 'donacion' ),
            'description' => esc_html__( 'This is Donasion Breadcrumb', 'donacion' ),
            'panel'       => 'donacion_panel',
            'priority'    => 160,
        ]
    );
    new \Kirki\Field\Image(
        [
            'settings'    => 'breadcrumb_bg',
            'label'       => esc_html__( 'Donacion Breadcrumb BG', 'donacion' ),
            'description' => esc_html__( 'The saved value will be the URL.', 'donacion' ),
            'section'     => 'donacion_breadcrumb',
            'default'     => get_template_directory_uri() . '/assets/img/bg/breadcrumb_bg_4.jpg',
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'breadcrumb_switch',
            'label'       => esc_html__( 'Breadcrumb On/Off', 'donacion' ),
            'description' => esc_html__( 'Breadcrumb switch control', 'donacion' ),
            'section'     => 'donacion_breadcrumb',
            'default'     => 'on',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'donacion' ),
                'off' => esc_html__( 'Disable', 'donacion' ),
            ],
        ]
    );

}
donacion_breadcrumb_global();