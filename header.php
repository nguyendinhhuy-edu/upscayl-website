<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Chuyển đến nội dung', 'upscayl-theme' ); ?></a>

<header id="site-header" role="banner">
    <div class="container">
        <div class="header-inner">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <div class="logo-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>
            </a>

            <!-- Navigation Desktop -->
            <nav id="main-nav" role="navigation" aria-label="<?php esc_attr_e( 'Menu chính', 'upscayl-theme' ); ?>">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => function() {
                        echo '<a href="' . esc_url( home_url( '/' ) ) . '#cloud">Cloud</a>';
                        echo '<a href="' . esc_url( home_url( '/' ) ) . '#pricing">Pricing</a>';
                        echo '<a href="' . esc_url( home_url( '/docs/' ) ) . '">Docs</a>';
                        echo '<a href="' . esc_url( home_url( '/blog/' ) ) . '">Blog</a>';
                    },
                    'items_wrap'     => '%3$s',
                    'depth'          => 1,
                    'walker'         => class_exists( 'Upscayl_Nav_Walker' ) ? new Upscayl_Nav_Walker() : '',
                ] );
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <a href="<?php echo esc_url( home_url( '/login/' ) ); ?>" class="btn btn-secondary btn-sm">
                    <?php esc_html_e( 'Đăng nhập', 'upscayl-theme' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/#download' ) ); ?>" class="btn btn-primary btn-sm">
                    <?php esc_html_e( 'Bắt đầu miễn phí', 'upscayl-theme' ); ?>
                </a>
                <button class="mobile-menu-toggle" aria-controls="main-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Mở menu', 'upscayl-theme' ); ?>">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 12h18M3 6h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>
</header>

<main id="main-content" tabindex="-1">
