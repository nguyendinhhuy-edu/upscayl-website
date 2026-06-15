<?php
/**
 * Upscayl Theme — functions.php
 * Đăng ký scripts, styles, menus, widgets và tích hợp UX Builder (Flatsome)
 */

defined( 'ABSPATH' ) || exit;

define( 'UPSCAYL_VERSION', '1.0.0' );
define( 'UPSCAYL_DIR',     get_template_directory() );
define( 'UPSCAYL_URL',     get_template_directory_uri() );

/* =============================================
   SETUP
   ============================================= */
function upscayl_setup() {
    load_theme_textdomain( 'upscayl-theme', UPSCAYL_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 50,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor-style.css' );

    // Kích thước ảnh tùy chỉnh
    add_image_size( 'upscayl-hero',    1400, 600,  true );
    add_image_size( 'upscayl-feature', 600,  450,  true );
    add_image_size( 'upscayl-thumb',   400,  300,  true );

    // Đăng ký menus
    register_nav_menus( [
        'primary'  => __( 'Menu chính', 'upscayl-theme' ),
        'footer-1' => __( 'Footer - Sản phẩm', 'upscayl-theme' ),
        'footer-2' => __( 'Footer - Công ty', 'upscayl-theme' ),
        'footer-3' => __( 'Footer - Hỗ trợ', 'upscayl-theme' ),
    ] );
}
add_action( 'after_setup_theme', 'upscayl_setup' );

/* =============================================
   SCRIPTS & STYLES
   ============================================= */
function upscayl_assets() {
    // Google Fonts
    wp_enqueue_style(
        'upscayl-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    // Theme styles
    wp_enqueue_style(
        'upscayl-style',
        UPSCAYL_URL . '/style.css',
        [ 'upscayl-fonts' ],
        UPSCAYL_VERSION
    );

    // Main JS
    wp_enqueue_script(
        'upscayl-main',
        UPSCAYL_URL . '/assets/js/main.js',
        [],
        UPSCAYL_VERSION,
        true
    );

    // Localize script với dữ liệu từ WP
    wp_localize_script( 'upscayl-main', 'upscaylData', [
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'upscayl_nonce' ),
        'siteUrl'   => get_site_url(),
        'themeUrl'  => UPSCAYL_URL,
    ] );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'upscayl_assets' );

/* =============================================
   WIDGETS / SIDEBARS
   ============================================= */
function upscayl_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Sidebar phải', 'upscayl-theme' ),
        'id'            => 'sidebar-right',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );

    register_sidebar( [
        'name'          => __( 'Footer Widget 1', 'upscayl-theme' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ] );
}
add_action( 'widgets_init', 'upscayl_widgets_init' );

/* =============================================
   FLATSOME / UX BUILDER INTEGRATION
   ============================================= */

// Đảm bảo UX Builder nhận theme settings đúng
function upscayl_flatsome_compat() {
    if ( ! function_exists( 'flatsome_setup' ) ) return;

    // Cho phép UX Builder chỉnh sửa front-page
    add_filter( 'flatsome_ux_builder_post_types', function( $types ) {
        $types[] = 'page';
        return $types;
    } );
}
add_action( 'after_setup_theme', 'upscayl_flatsome_compat', 20 );

// Shortcodes tùy chỉnh để dùng trong UX Builder
function upscayl_register_shortcodes() {
    add_shortcode( 'upscayl_btn',         'upscayl_btn_shortcode' );
    add_shortcode( 'upscayl_badge',       'upscayl_badge_shortcode' );
    add_shortcode( 'upscayl_stat',        'upscayl_stat_shortcode' );
    add_shortcode( 'upscayl_feature',     'upscayl_feature_shortcode' );
    add_shortcode( 'upscayl_testimonial', 'upscayl_testimonial_shortcode' );
    add_shortcode( 'upscayl_press',       'upscayl_press_shortcode' );
}
add_action( 'init', 'upscayl_register_shortcodes' );

/**
 * [upscayl_btn text="Tải về" url="#" style="primary" size="lg" icon="download"]
 */
function upscayl_btn_shortcode( $atts, $content = '' ) {
    $a = shortcode_atts( [
        'text'   => 'Bắt đầu',
        'url'    => '#',
        'style'  => 'primary',
        'size'   => '',
        'icon'   => '',
        'target' => '_self',
    ], $atts, 'upscayl_btn' );

    $classes = 'btn btn-' . esc_attr( $a['style'] );
    if ( $a['size'] ) $classes .= ' btn-' . esc_attr( $a['size'] );

    $icon_html = $a['icon'] ? '<i class="ti ti-' . esc_attr( $a['icon'] ) . '" aria-hidden="true"></i> ' : '';

    return sprintf(
        '<a href="%s" class="%s" target="%s" rel="noopener">%s%s</a>',
        esc_url( $a['url'] ),
        esc_attr( $classes ),
        esc_attr( $a['target'] ),
        $icon_html,
        esc_html( $a['text'] )
    );
}

/**
 * [upscayl_badge text="Mới · Miễn phí" icon="sparkles"]
 */
function upscayl_badge_shortcode( $atts ) {
    $a = shortcode_atts( [
        'text'  => 'Badge',
        'icon'  => '',
        'style' => 'purple',
    ], $atts, 'upscayl_badge' );

    $icon_html = $a['icon'] ? '<i class="ti ti-' . esc_attr( $a['icon'] ) . '" aria-hidden="true"></i>' : '';

    return sprintf(
        '<span class="badge badge-%s">%s %s</span>',
        esc_attr( $a['style'] ),
        $icon_html,
        esc_html( $a['text'] )
    );
}

/**
 * [upscayl_stat value="10M+" label="Lượt tải"]
 */
function upscayl_stat_shortcode( $atts ) {
    $a = shortcode_atts( [
        'value' => '0',
        'label' => 'Stat',
    ], $atts, 'upscayl_stat' );

    return sprintf(
        '<div class="hero-stat">
            <strong>%s</strong>
            <span>%s</span>
        </div>',
        esc_html( $a['value'] ),
        esc_html( $a['label'] )
    );
}

/**
 * [upscayl_feature icon="download" title="Miễn phí" text="Không subscription..."]
 */
function upscayl_feature_shortcode( $atts ) {
    $a = shortcode_atts( [
        'icon'  => 'star',
        'title' => 'Tính năng',
        'text'  => '',
    ], $atts, 'upscayl_feature' );

    return sprintf(
        '<div class="feature-card reveal">
            <div class="feature-icon">
                <i class="ti ti-%s" aria-hidden="true"></i>
            </div>
            <h3>%s</h3>
            <p>%s</p>
        </div>',
        esc_attr( $a['icon'] ),
        esc_html( $a['title'] ),
        esc_html( $a['text'] )
    );
}

/**
 * [upscayl_testimonial name="@user" role="Designer" stars="5" text="Tuyệt vời!"]
 */
function upscayl_testimonial_shortcode( $atts ) {
    $a = shortcode_atts( [
        'name'   => '@user',
        'role'   => '',
        'stars'  => '5',
        'text'   => '',
        'avatar' => '',
    ], $atts, 'upscayl_testimonial' );

    $initials = strtoupper( substr( ltrim( $a['name'], '@' ), 0, 2 ) );
    $stars    = str_repeat( '★', (int) $a['stars'] );

    $avatar_html = $a['avatar']
        ? '<img src="' . esc_url( $a['avatar'] ) . '" alt="' . esc_attr( $a['name'] ) . '" class="author-avatar-img">'
        : '<div class="author-avatar">' . esc_html( $initials ) . '</div>';

    return sprintf(
        '<div class="testimonial-card reveal">
            <div class="testimonial-stars">%s</div>
            <p class="testimonial-text">"%s"</p>
            <div class="testimonial-author">
                %s
                <div>
                    <div class="author-name">%s</div>
                    <div class="author-handle">%s</div>
                </div>
            </div>
        </div>',
        esc_html( $stars ),
        esc_html( $a['text'] ),
        $avatar_html,
        esc_html( $a['name'] ),
        esc_html( $a['role'] )
    );
}

/**
 * [upscayl_press names="Digital Trends,Make Use Of,Y Combinator"]
 */
function upscayl_press_shortcode( $atts ) {
    $a = shortcode_atts( [
        'names' => 'Digital Trends,Make Use Of,Y Combinator',
    ], $atts, 'upscayl_press' );

    $items = array_map( 'trim', explode( ',', $a['names'] ) );
    $html  = '<div class="press-logos">';
    foreach ( $items as $item ) {
        $html .= '<span class="press-logo">' . esc_html( $item ) . '</span>';
    }
    $html .= '</div>';
    return $html;
}

/* =============================================
   THEME OPTIONS (Customizer)
   ============================================= */
function upscayl_customize_register( $wp_customize ) {

    // Panel: Upscayl Settings
    $wp_customize->add_panel( 'upscayl_panel', [
        'title'    => 'Cài đặt Upscayl',
        'priority' => 10,
    ] );

    // Section: Hero
    $wp_customize->add_section( 'upscayl_hero', [
        'title' => 'Hero Section',
        'panel' => 'upscayl_panel',
    ] );

    $hero_fields = [
        [ 'upscayl_hero_badge',    'Badge text',      'AI mã nguồn mở · Hoàn toàn miễn phí' ],
        [ 'upscayl_hero_title',    'Tiêu đề hero',    'Nâng cấp ảnh của bạn với sức mạnh AI' ],
        [ 'upscayl_hero_subtitle', 'Mô tả hero',      'Từ khoa học viễn tưởng đến thực tế...' ],
        [ 'upscayl_hero_btn1',     'Nút 1 text',      'Tải về miễn phí' ],
        [ 'upscayl_hero_btn1_url', 'Nút 1 URL',       '#download' ],
        [ 'upscayl_hero_btn2',     'Nút 2 text',      'Dùng trên Cloud' ],
        [ 'upscayl_hero_btn2_url', 'Nút 2 URL',       '#cloud' ],
        [ 'upscayl_hero_stat1_v',  'Stat 1 - Số',     '10M+' ],
        [ 'upscayl_hero_stat1_l',  'Stat 1 - Label',  'Lượt tải' ],
        [ 'upscayl_hero_stat2_v',  'Stat 2 - Số',     '4.9★' ],
        [ 'upscayl_hero_stat2_l',  'Stat 2 - Label',  'Đánh giá' ],
        [ 'upscayl_hero_stat3_v',  'Stat 3 - Số',     '100%' ],
        [ 'upscayl_hero_stat3_l',  'Stat 3 - Label',  'Miễn phí' ],
    ];

    foreach ( $hero_fields as $f ) {
        $wp_customize->add_setting( $f[0], [ 'default' => $f[2], 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $f[0], [ 'label' => $f[1], 'section' => 'upscayl_hero', 'type' => 'text' ] );
    }

    // Section: Colors
    $wp_customize->add_section( 'upscayl_colors', [
        'title' => 'Màu sắc thương hiệu',
        'panel' => 'upscayl_panel',
    ] );

    $wp_customize->add_setting( 'upscayl_primary_color', [
        'default'           => '#7c3aed',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'upscayl_primary_color', [
        'label'   => 'Màu chính (Purple)',
        'section' => 'upscayl_colors',
    ] ) );

    // Section: CTA
    $wp_customize->add_section( 'upscayl_cta', [
        'title' => 'CTA Section',
        'panel' => 'upscayl_panel',
    ] );

    $cta_fields = [
        [ 'upscayl_cta_title', 'Tiêu đề CTA', 'Sẵn sàng nâng cấp ảnh của bạn?' ],
        [ 'upscayl_cta_text',  'Mô tả CTA',   'Tham gia cùng hàng triệu người dùng đang sử dụng Upscayl mỗi ngày.' ],
        [ 'upscayl_cta_btn1',  'Nút 1 text',  'Tải Desktop App' ],
        [ 'upscayl_cta_btn2',  'Nút 2 text',  'Dùng Cloud' ],
    ];

    foreach ( $cta_fields as $f ) {
        $wp_customize->add_setting( $f[0], [ 'default' => $f[2], 'sanitize_callback' => 'wp_kses_post' ] );
        $wp_customize->add_control( $f[0], [ 'label' => $f[1], 'section' => 'upscayl_cta', 'type' => 'text' ] );
    }
}
add_action( 'customize_register', 'upscayl_customize_register' );

// Xuất màu chính sang CSS
function upscayl_customizer_css() {
    $color = get_theme_mod( 'upscayl_primary_color', '#7c3aed' );
    echo '<style>:root{--upscayl-purple:' . sanitize_hex_color( $color ) . ';}</style>' . "\n";
}
add_action( 'wp_head', 'upscayl_customizer_css' );

/* =============================================
   ADMIN: Thêm menu tùy chọn
   ============================================= */
function upscayl_admin_menu() {
    add_theme_page(
        'Cài đặt Upscayl',
        'Upscayl Settings',
        'manage_options',
        'upscayl-settings',
        'upscayl_settings_page'
    );
}
add_action( 'admin_menu', 'upscayl_admin_menu' );

function upscayl_settings_page() {
    ?>
    <div class="wrap">
        <h1>⚡ Upscayl Theme Settings</h1>
        <p>Sử dụng <strong>Appearance → Customize</strong> để chỉnh sửa nội dung, hoặc mở trang với <strong>UX Builder</strong> để kéo thả trực quan.</p>
        <div style="background:#f0f6fc;border:1px solid #c3d4e3;border-radius:8px;padding:16px;margin-top:20px;max-width:600px">
            <h3 style="margin:0 0 8px">Hướng dẫn dùng UX Builder</h3>
            <ol style="margin:0;padding-left:20px;line-height:2">
                <li>Cài plugin <strong>Flatsome</strong> (hoặc theme Flatsome làm parent theme)</li>
                <li>Vào <strong>Pages → Trang chủ → Edit</strong></li>
                <li>Nhấn nút <strong>"Edit with UX Builder"</strong> màu xanh</li>
                <li>Kéo thả các block: Row, Column, Heading, Text, Button, Icon Box...</li>
                <li>Dùng shortcode <code>[upscayl_btn]</code> <code>[upscayl_feature]</code> v.v. trong Text block</li>
            </ol>
        </div>
    </div>
    <?php
}

/* =============================================
   BODY CLASS
   ============================================= */
function upscayl_body_classes( $classes ) {
    if ( is_front_page() ) $classes[] = 'is-front-page';
    if ( is_singular() )   $classes[] = 'is-singular';
    return $classes;
}
add_filter( 'body_class', 'upscayl_body_classes' );

/* =============================================
   EXCERPT
   ============================================= */
add_filter( 'excerpt_length', fn() => 30 );
add_filter( 'excerpt_more',   fn() => '...' );

/* =============================================
   SECURITY
   ============================================= */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
