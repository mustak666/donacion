

<!doctype html>
<html class="<?php echo language_attributes( );?>">
    <head>
        <meta charset="<?php bloginfo( 'charset' );?>">
        <?php if( is_singular() && pings_open(get_queried_object() ) ):?>
        <?php endif;?>
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="manifest" href="site.webmanifest">
        <!-- Place favicon.ico in the root directory -->

    <?php wp_head();?>
    </head>
    <body <?php body_class();?>>
    <?php wp_body_open ();?>


        <!-- slide-bar start -->



        <!-- Main Area Start-->

        <?php donacion_header();donacion_breadcrumb();?>
        <main>