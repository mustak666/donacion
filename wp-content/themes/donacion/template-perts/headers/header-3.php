


        <!-- Header One Start-->
        <header class="header-area header_area_3" style="width:<?php echo (!empty($header_resize)) ? $header_resize.'%': NULL; ?>">
            <div class="container-fluid">
                <div class="col-xxl-12">
                    <div class="spacial_logo">
                      <?php header_logo_vartical();?>
                        <div class="logo_absicon open-mobile-menu">
                            <i class="fal fa-plus"></i>
                            <i class="far fa-minus"></i>
                        </div>
                    </div>
                    <div class="main-menu menu_3 text-center">
                        <nav id="mobile-menu">
                            <?php header_menu();?>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header One End-->

        <?php get_template_part('template-perts/headers/offcanvas-mobail');?>