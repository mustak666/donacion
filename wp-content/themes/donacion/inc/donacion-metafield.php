<?php


function donacion_metabox( $meta_boxes ) {
    $meta_boxes[] = array(
        'metabox_id'       => 'donacion_headers',
        'title'    => esc_html__( 'Donacion Headers', 'donacion' ),
        'post_type'=> 'page',
        'context'  => 'normal',
        'priority' => 'core',
        'fields'   => array(
            array(

                'label'           => esc_html__('Select A Header', 'donacion'),
                'id'              => "header_items_page",
                'type'            => 'select',
                'options'         => array(
                    'header_blank' => 'Header Blank',
                    'header_1' => 'Header 01',
                    'header_2' => 'Header 02',
                    'header_3' => 'Header 03',
                ),
                'default' => '',
                'multiple' => false,
            ),
            array(  
                'label'     => esc_html__( 'Header BG', 'donacion' ),
                'id'        => "header_bg",
                'type'      => 'colorpicker',
                'default'   => '',
                'conditional' => array()
            ),
        ),
    );

    $meta_boxes[] = array(
        'metabox_id'       => 'donacion_footers',
        'title'    => esc_html__( 'Donacion Footer', 'donacion' ),
        'post_type'=> 'page',
        'context'  => 'normal',
        'priority' => 'core',
        'fields'   => array(
            array(
                    'label'           => esc_html__('Select A Footer', 'donacion'),
                    'id'              => "footer_items_page",
                    'type'            => 'select',
                    'options'         => array(
                    'footer_blank' => 'Footer Blank',
                    'footer_1' => 'Footer 01',
                    'footer_2' => 'Footer 02',
                    'footer_3' => 'Footer 03',
                ),
                'default' => '',
                'multiple' => false,
            ),
        ),
    );

    $meta_boxes[] = array(
        'metabox_id'       => 'donacion_video',
        'title'    => esc_html__( 'Donacion Video', 'donacion' ),
        'post_type'=> 'post',
        'context'  => 'normal',
        'priority' => 'core',
        'fields'   => array(
            array(
                'label' => esc_html__( 'Video URL', 'donacion' ),
                'id'    => "video_url",
                'type'  => 'text',
                'placeholder' => esc_html__( 'Paste Your Video URL here', 'donacion' ),
                'conditional' => array()
            ),
        ),
        'post_format' => 'video' // if u want to bind with post formats
    );

    $meta_boxes[] = array(
        'metabox_id'       => 'donacion_audio',
        'title'    => esc_html__( 'Donacion Audio', 'donacion' ),
        'post_type'=> 'post',
        'context'  => 'normal',
        'priority' => 'core',
        'fields'   => array(
            array(
                'label' => esc_html__( 'Audio URL', 'donacion' ),
                'id'    => "audio_url",
                'type'  => 'text',
                'placeholder' => esc_html__( 'Paste Your Audio URL here', 'donacion' ),
                'conditional' => array()
            ),
        ),
        'post_format' => 'audio' // if u want to bind with post formats
    );

    $meta_boxes[] = array(
        'metabox_id'       => 'donacion_breadcrumb',
        'title'    => esc_html__( 'Donacion Breadcrumb', 'donacion' ),
        'post_type'=> 'page',
        'context'  => 'normal',
        'priority' => 'core',
        'fields'   => array(
                    array(  
                        'label'     => esc_html__( 'Breadcrumb Bg By Page', 'donacion' ),
                        'id'        => "breadcrumb_bg_page",
                        'type'      => 'image', // specify the type field
                        'default'   => '',
                        'conditional' => array()
                    ),
                    array(
                        'label' => 'Breadcrumb Menu On/Off By Page',
                        'id'    => "breadcrumb_menu_switch_by_page",
                        'type'  => 'switch', // specify the type field
                        'placeholder' => '',
                        'default' => 'on', // do not remove default key
                    ),
        ),
    );

    $meta_boxes[] = array(
        'metabox_id'       => 'donacion_causes',
        'title'    => esc_html__( 'Donacion Causes', 'donacion' ),
        'post_type'=> 'causes',
        'context'  => 'normal',
        'priority' => 'core',
        'fields'   => array(
            array(
                'label' => esc_html__( 'Causes Goal', 'donacion' ),
                'id'    => "causes_goal",
                'type'  => 'text',
                'placeholder' => esc_html__( 50000, 'donacion' ),
                'conditional' => array()
            ),
            array(
                'label' => esc_html__( 'Causes Raised', 'donacion' ),
                'id'    => "causes_raised",
                'type'  => 'text',
                'placeholder' => esc_html__( 40000, 'donacion' ),
                'conditional' => array()
            ),
        ),
    );

    return $meta_boxes;
}


add_filter( 'tp_meta_boxes', 'donacion_metabox' );