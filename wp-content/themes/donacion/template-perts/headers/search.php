



<!-- Fullscreen search -->
<div class="search-wrap">
    <div class="search-inner">
        <i class="fas fa-times search-close" id="search-close"></i>
        <div class="search-cell">
            <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <div class="search-field-holder">
                    <label class="screen-reader-text">
                        <?php echo esc_html__( 'Search for:', 'donacion' ); ?>
                    </label>
                    <input type="search"
                           value="<?php echo esc_attr( get_search_query() ); ?>"
                           name="s"
                           id="s"
                           class="main-search-input"
                           placeholder="<?php echo esc_attr__( 'Search Your Keyword...', 'donacion' ); ?>" />
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end fullscreen search -->
