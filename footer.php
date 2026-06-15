</main><!-- #main-content -->

<footer id="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">

            <!-- Brand Column -->
            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="logo-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" width="18" height="18">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <?php bloginfo( 'name' ); ?>
                </div>
                <p><?php esc_html_e( 'AI mã nguồn mở để nâng cấp ảnh. Hoàn toàn miễn phí và không giới hạn.', 'upscayl-theme' ); ?></p>
                <div class="footer-social" role="list" aria-label="<?php esc_attr_e( 'Mạng xã hội', 'upscayl-theme' ); ?>">
                    <a href="https://github.com/upscayl/upscayl" class="social-btn" role="listitem" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                    </a>
                    <a href="https://twitter.com/upscayl" class="social-btn" role="listitem" target="_blank" rel="noopener noreferrer" aria-label="X / Twitter">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://t.me/upscayl" class="social-btn" role="listitem" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.96 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Footer Nav Columns -->
            <div class="footer-col">
                <h5><?php esc_html_e( 'Sản phẩm', 'upscayl-theme' ); ?></h5>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer-1',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => function() {
                        $links = [
                            'Desktop App' => '/#download',
                            'Cloud'       => '/#cloud',
                            'GitHub'      => 'https://github.com/upscayl/upscayl',
                            'Changelog'   => '/changelog/',
                        ];
                        foreach ( $links as $label => $url ) {
                            echo '<a href="' . esc_url( strpos( $url, 'http' ) === 0 ? $url : home_url( $url ) ) . '">' . esc_html( $label ) . '</a>';
                        }
                    },
                ] );
                ?>
            </div>

            <div class="footer-col">
                <h5><?php esc_html_e( 'Công ty', 'upscayl-theme' ); ?></h5>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer-2',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => function() {
                        $links = [
                            'Giới thiệu' => '/about/',
                            'Blog'        => '/blog/',
                            'Liên hệ'    => '/contact/',
                        ];
                        foreach ( $links as $label => $url ) {
                            echo '<a href="' . esc_url( home_url( $url ) ) . '">' . esc_html( $label ) . '</a>';
                        }
                    },
                ] );
                ?>
            </div>

            <div class="footer-col">
                <h5><?php esc_html_e( 'Hỗ trợ', 'upscayl-theme' ); ?></h5>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer-3',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => function() {
                        $links = [
                            'Tài liệu'   => '/docs/',
                            'Pricing'     => '/pricing/',
                            'Bảo mật'    => '/privacy/',
                            'Điều khoản' => '/terms/',
                        ];
                        foreach ( $links as $label => $url ) {
                            echo '<a href="' . esc_url( home_url( $url ) ) . '">' . esc_html( $label ) . '</a>';
                        }
                    },
                ] );
                ?>
            </div>

        </div><!-- .footer-grid -->

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
                <?php esc_html_e( 'Mã nguồn mở dưới giấy phép AGPL-3.0.', 'upscayl-theme' ); ?>
            </p>
            <div style="display:flex;gap:16px;font-size:13px">
                <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><?php esc_html_e( 'Bảo mật', 'upscayl-theme' ); ?></a>
                <a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Điều khoản', 'upscayl-theme' ); ?></a>
            </div>
        </div>

    </div><!-- .container -->
</footer><!-- #site-footer -->

<?php wp_footer(); ?>
</body>
</html>
