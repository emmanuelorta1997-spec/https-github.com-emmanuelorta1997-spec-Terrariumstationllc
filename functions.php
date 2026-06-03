<?php
/**
 * Astra Child Theme functions and definitions
 */

function terrarium_station_enqueue_styles() {
    // Parent theme styles
    wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), '1.0.0', 'all' );

    // Custom Fonts
    wp_enqueue_style( 'zodiak-fonts', 'https://api.fontshare.com/v2/css?f[]=zodiak@400,500,600,700&display=swap' );
    wp_enqueue_style( 'work-sans-fonts', 'https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;500;600;700&display=swap' );
}
add_action( 'wp_enqueue_scripts', 'terrarium_station_enqueue_styles' );

/**
 * Dark Mode Logic
 */
function terrarium_station_dark_mode_script() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.querySelector('[data-theme-toggle]');
        if (!toggle) return;
        
        const currentTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-theme', currentTheme);

        toggle.addEventListener('click', () => {
            const newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'terrarium_station_dark_mode_script' );

/**
 * WooCommerce: Add Scientific Name & Custom Tabs
 */
// Insert Scientific Name under Title
add_action( 'woocommerce_single_product_summary', 'ts_display_scientific_name', 7 );
function ts_display_scientific_name() {
    global $product;
    $scientific_name = $product->get_attribute( 'scientific-name' );
    if ( $scientific_name ) {
        echo '<p class="product-card__scientific" style="font-style: italic; color: var(--color-text-muted);">' . esc_html( $scientific_name ) . '</p>';
    }
}

// Custom Care Guide Tabs
add_filter( 'woocommerce_product_tabs', 'ts_custom_product_tabs' );
function ts_custom_product_tabs( $tabs ) {
    $tabs['care_guide'] = array(
        'title'    => __( 'Care Guide', 'woocommerce' ),
        'priority' => 20,
        'callback' => 'ts_care_guide_tab_content'
    );
    return $tabs;
}

function ts_care_guide_tab_content() {
    global $product;
    echo '<h3>Habitat Requirements</h3>' . wpautop( get_post_meta( get_the_ID(), '_habitat_info', true ) );
    echo '<h3>Diet</h3>' . wpautop( get_post_meta( get_the_ID(), '_diet_info', true ) );
}
