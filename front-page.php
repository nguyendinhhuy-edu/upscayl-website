<?php
/**
 * Template: Trang chủ (Front Page)
 * Dùng template này cho trang chủ. Nếu dùng UX Builder (Flatsome),
 * mọi section đều có thể kéo thả và chỉnh sửa trực tiếp.
 */
get_header();

// Nếu UX Builder đang hoạt động và trang có nội dung builder → hiển thị nội dung builder
if ( function_exists( 'flatsome_ux_builder_content' ) && flatsome_ux_builder_content() ) {
    the_content();
    get_footer();
    return;
}

// Lấy các options từ Customizer
$hero_badge    = get_theme_mod( 'upscayl_hero_badge',    'AI mã nguồn mở · Hoàn toàn miễn phí' );
$hero_title    = get_theme_mod( 'upscayl_hero_title',    'Nâng cấp ảnh của bạn với sức mạnh <span class="gradient-text">AI</span>' );
$hero_subtitle = get_theme_mod( 'upscayl_hero_subtitle', 'Từ khoa học viễn tưởng đến thực tế — Upscayl giúp bạn tăng độ phân giải ảnh lên đến 16x, ngay trên thiết bị của bạn.' );
$hero_btn1     = get_theme_mod( 'upscayl_hero_btn1',     'Tải về miễn phí' );
$hero_btn1_url = get_theme_mod( 'upscayl_hero_btn1_url', '#download' );
$hero_btn2     = get_theme_mod( 'upscayl_hero_btn2',     'Dùng trên Cloud' );
$hero_btn2_url = get_theme_mod( 'upscayl_hero_btn2_url', '#cloud' );
$stat1_v       = get_theme_mod( 'upscayl_hero_stat1_v',  '10M+' );
$stat1_l       = get_theme_mod( 'upscayl_hero_stat1_l',  'Lượt tải' );
$stat2_v       = get_theme_mod( 'upscayl_hero_stat2_v',  '4.9★' );
$stat2_l       = get_theme_mod( 'upscayl_hero_stat2_l',  'Đánh giá' );
$stat3_v       = get_theme_mod( 'upscayl_hero_stat3_v',  '100%' );
$stat3_l       = get_theme_mod( 'upscayl_hero_stat3_l',  'Miễn phí' );
$cta_title     = get_theme_mod( 'upscayl_cta_title',     'Sẵn sàng nâng cấp ảnh của bạn?' );
$cta_text      = get_theme_mod( 'upscayl_cta_text',      'Tham gia cùng hàng triệu người dùng đang sử dụng Upscayl mỗi ngày. Hoàn toàn miễn phí.' );
$cta_btn1      = get_theme_mod( 'upscayl_cta_btn1',      'Tải Desktop App' );
$cta_btn2      = get_theme_mod( 'upscayl_cta_btn2',      'Dùng Cloud' );
?>

<!-- ==========================================
     HERO SECTION
     ========================================== -->
<section id="hero" aria-labelledby="hero-heading">
    <div class="container">
        <div class="hero-content">

            <div class="hero-badge reveal">
                <span class="badge badge-purple">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php echo esc_html( $hero_badge ); ?>
                </span>
            </div>

            <h1 id="hero-heading" class="hero-title reveal"><?php echo wp_kses_post( $hero_title ); ?></h1>
            <p class="hero-subtitle reveal"><?php echo esc_html( $hero_subtitle ); ?></p>

            <div class="hero-actions btn-group reveal">
                <a href="<?php echo esc_url( $hero_btn1_url ); ?>" class="btn btn-primary btn-lg" id="download">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php echo esc_html( $hero_btn1 ); ?>
                </a>
                <a href="<?php echo esc_url( $hero_btn2_url ); ?>" class="btn btn-secondary btn-lg">
                    <?php echo esc_html( $hero_btn2 ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            <div class="hero-stats reveal" role="list" aria-label="Số liệu thống kê">
                <div class="hero-stat" role="listitem"><strong><?php echo esc_html( $stat1_v ); ?></strong><span><?php echo esc_html( $stat1_l ); ?></span></div>
                <div class="hero-stat" role="listitem"><strong><?php echo esc_html( $stat2_v ); ?></strong><span><?php echo esc_html( $stat2_l ); ?></span></div>
                <div class="hero-stat" role="listitem"><strong><?php echo esc_html( $stat3_v ); ?></strong><span><?php echo esc_html( $stat3_l ); ?></span></div>
            </div>

            <!-- Before/After Demo -->
            <div class="comparison-wrap reveal" role="img" aria-label="So sánh ảnh trước và sau khi dùng Upscayl">
                <div class="comparison-header">
                    <span class="comparison-label">Trước — Ảnh gốc thấp</span>
                    <span class="comparison-label after">Sau — AI 4x Upscayl ✓</span>
                </div>
                <div class="comparison-body">
                    <div class="comparison-image before" aria-hidden="true">
                        <?php
                        $before_img = get_template_directory_uri() . '/assets/images/demo-before.jpg';
                        if ( file_exists( get_template_directory() . '/assets/images/demo-before.jpg' ) ) :
                            echo '<img src="' . esc_url( $before_img ) . '" alt="Ảnh gốc độ phân giải thấp">';
                        else : ?>
                            <span style="padding:20px;text-align:center">Ảnh gốc<br>(thấp)</span>
                        <?php endif; ?>
                    </div>
                    <div class="comparison-divider" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8 3l-5 9 5 9M16 3l5 9-5 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div class="comparison-image after" aria-hidden="true">
                        <?php
                        $after_img = get_template_directory_uri() . '/assets/images/demo-after.jpg';
                        if ( file_exists( get_template_directory() . '/assets/images/demo-after.jpg' ) ) :
                            echo '<img src="' . esc_url( $after_img ) . '" alt="Ảnh sau khi upscale với AI">';
                        else : ?>
                            <span style="padding:20px;text-align:center">Sau AI<br>(sắc nét)</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================
     PRESS / LOGOS
     ========================================== -->
<section id="press" aria-label="Được tin tưởng bởi báo chí">
    <div class="container">
        <p class="press-label"><?php esc_html_e( 'Được nhắc đến trên các trang báo lớn', 'upscayl-theme' ); ?></p>
        <div class="press-logos">
            <?php
            $press = [ 'Digital Trends', 'Make Use Of', 'Y Combinator', 'GitHub Trending', 'Product Hunt', 'Hacker News' ];
            foreach ( $press as $name ) :
                echo '<span class="press-logo">' . esc_html( $name ) . '</span>';
            endforeach;
            ?>
        </div>
    </div>
</section>

<!-- ==========================================
     PROBLEM / SOLUTION
     ========================================== -->
<section id="problem" class="section" aria-labelledby="problem-heading">
    <div class="container">
        <div class="split-section">
            <div class="split-content reveal">
                <div class="section-label"><?php esc_html_e( 'Vấn đề', 'upscayl-theme' ); ?></div>
                <h2 id="problem-heading"><?php esc_html_e( 'Ảnh thấp không còn là nỗi đau!', 'upscayl-theme' ); ?></h2>
                <p><?php esc_html_e( 'Ảnh mờ, vỡ pixel, thiếu chi tiết... Trước đây bạn cần phần mềm đắt tiền hoặc dịch vụ online tốn phí để xử lý. Với Upscayl, tất cả thay đổi.', 'upscayl-theme' ); ?></p>
                <ul class="feature-list" style="margin:0 0 24px;display:flex;flex-direction:column;gap:10px">
                    <?php
                    $pain_points = [
                        'Phần mềm đắt tiền (Topaz, Adobe...)',
                        'Upload ảnh lên server người khác — mất quyền riêng tư',
                        'Giới hạn số lượng ảnh mỗi tháng',
                        'Kết quả không như kỳ vọng',
                    ];
                    foreach ( $pain_points as $point ) :
                        echo '<li style="display:flex;align-items:center;gap:8px;font-size:15px;color:#6b7280">';
                        echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="#ef4444" stroke-width="2"/><path d="M15 9l-6 6M9 9l6 6" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/></svg>';
                        echo esc_html( $point );
                        echo '</li>';
                    endforeach;
                    ?>
                </ul>
            </div>
            <div class="split-visual reveal">
                <div class="split-visual-placeholder" style="background:#fef2f2;color:#ef4444">
                    <div style="text-align:center;padding:40px">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="margin:0 auto 12px"><rect x="3" y="3" width="18" height="18" rx="3" stroke="#ef4444" stroke-width="1.5"/><path d="M9 9l6 6M15 9l-6 6" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/></svg>
                        <p style="color:#ef4444;font-size:14px;margin:0">Ảnh gốc vỡ pixel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     FEATURES
     ========================================== -->
<section id="features" class="section section-alt" aria-labelledby="features-heading">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php esc_html_e( 'Tính năng', 'upscayl-theme' ); ?></span>
            <h2 id="features-heading"><?php esc_html_e( 'Mọi thứ bạn cần để nâng cấp ảnh', 'upscayl-theme' ); ?></h2>
            <p><?php esc_html_e( 'Upscayl cung cấp đầy đủ công cụ AI để cải thiện chất lượng ảnh, hoàn toàn miễn phí và mã nguồn mở.', 'upscayl-theme' ); ?></p>
        </div>
        <div class="features-grid">
            <?php
            $features = [
                [ 'free-rights', 'Miễn phí mãi mãi',     'Không subscription, không watermark. Dùng thoải mái không giới hạn thời gian và số lượng.' ],
                [ 'zoom-in',     'Tăng tới 16x',          'Nâng độ phân giải lên 2x, 4x, 8x hoặc 16x với AI chính xác cao, giữ nguyên chi tiết.' ],
                [ 'cpu',         'Nhiều mô hình AI',      'Chọn mô hình phù hợp: ảnh chân dung, phong cảnh, hoạt hình, anime, ảnh cũ...' ],
                [ 'stack-2',     'Xử lý hàng loạt',       'Upload nhiều ảnh cùng lúc và xử lý tự động trong nền. Tiết kiệm hàng giờ làm việc.' ],
                [ 'device-desktop', 'Chạy ngoại tuyến',  'Xử lý ngay trên GPU của bạn. Không cần internet, không upload ảnh lên server.' ],
                [ 'settings-2',  'Tùy chỉnh cao',         'Tinh chỉnh thông số, thêm mô hình AI tùy chỉnh, xuất PNG, JPG, WebP, TIFF...' ],
            ];
            foreach ( $features as $f ) :
                echo '<div class="feature-card reveal">';
                echo '<div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>';
                echo '<h3>' . esc_html( $f[1] ) . '</h3>';
                echo '<p>' . esc_html( $f[2] ) . '</p>';
                echo '</div>';
            endforeach;
            ?>
        </div>
    </div>
</section>

<!-- ==========================================
     CLOUD SECTION
     ========================================== -->
<section id="cloud" class="section cloud-section" aria-labelledby="cloud-heading">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php esc_html_e( 'Upscayl Cloud', 'upscayl-theme' ); ?></span>
            <h2 id="cloud-heading" style="color:#fff"><?php esc_html_e( 'Sức mạnh đám mây — không cần cài đặt', 'upscayl-theme' ); ?></h2>
            <p style="color:rgba(255,255,255,0.7)"><?php esc_html_e( 'Dùng Upscayl ngay trên trình duyệt, không cần GPU mạnh. Xử lý nhanh hơn, lưu trữ không giới hạn, truy cập từ mọi thiết bị.', 'upscayl-theme' ); ?></p>
        </div>
        <div class="cloud-features">
            <?php
            $cloud = [
                [ 'Tốc độ vượt trội',        'Server GPU mạnh mẽ xử lý ảnh trong vài giây, nhanh hơn gấp 10x so với CPU.' ],
                [ 'Màu sắc chính xác',        'Giữ nguyên màu sắc gốc, không bị lệch tone hay mất chi tiết trong bóng tối.' ],
                [ 'Lưu trữ không giới hạn',   'Tất cả ảnh được lưu trên Cloud, truy cập mọi lúc mọi nơi, không lo mất dữ liệu.' ],
                [ 'Mọi thiết bị',             'Hoạt động hoàn hảo trên máy tính, tablet và điện thoại mà không cần cài app.' ],
                [ 'Xử lý hàng loạt Cloud',   'Upload hàng trăm ảnh và xử lý song song cùng lúc với hạ tầng cloud.' ],
                [ 'Chia sẻ & Cộng tác',      'Chia sẻ kết quả với khách hàng hoặc đội nhóm chỉ bằng một đường link.' ],
            ];
            foreach ( $cloud as $c ) :
                echo '<div class="cloud-feature-item reveal">';
                echo '<div class="cloud-feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>';
                echo '<h4>' . esc_html( $c[0] ) . '</h4>';
                echo '<p>' . esc_html( $c[1] ) . '</p>';
                echo '</div>';
            endforeach;
            ?>
        </div>
        <div class="cloud-cta reveal">
            <a href="#cloud-signup" class="btn btn-white btn-lg">
                <?php esc_html_e( 'Dùng thử Cloud miễn phí', 'upscayl-theme' ); ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a href="#features" class="btn btn-outline-white btn-lg" style="margin-left:12px">
                <?php esc_html_e( 'Xem Desktop App', 'upscayl-theme' ); ?>
            </a>
        </div>
    </div>
</section>

<!-- ==========================================
     AUDIENCE SECTION
     ========================================== -->
<section id="audience" class="section" aria-labelledby="audience-heading">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php esc_html_e( 'Dành cho ai?', 'upscayl-theme' ); ?></span>
            <h2 id="audience-heading"><?php esc_html_e( 'Upscayl phù hợp với mọi người', 'upscayl-theme' ); ?></h2>
        </div>

        <div class="audience-tabs reveal" role="tablist" aria-label="Đối tượng người dùng">
            <?php
            $audiences = [ 'Nhiếp ảnh gia', 'Nhà thiết kế', 'Doanh nghiệp', 'Nghệ sĩ', 'Lập trình viên' ];
            foreach ( $audiences as $i => $aud ) :
                $active = $i === 0 ? ' active' : '';
                echo '<button class="audience-tab' . $active . '" role="tab" aria-selected="' . ( $i === 0 ? 'true' : 'false' ) . '" data-tab="' . $i . '">' . esc_html( $aud ) . '</button>';
            endforeach;
            ?>
        </div>

        <?php
        $audience_data = [
            [
                'title' => 'Nhiếp ảnh gia & Content Creator',
                'text'  => 'Khôi phục ảnh cũ, nâng cấp ảnh chụp thiếu sáng, chuẩn bị ảnh cho in ấn khổ lớn mà không lo vỡ pixel. Upscayl giúp portfolio của bạn luôn sắc nét và chuyên nghiệp.',
                'icon'  => '📷',
                'bullets' => [ 'Phục hồi ảnh cũ thành ảnh sắc nét', 'Chuẩn bị ảnh in khổ lớn A0, A1', 'Upscale hàng loạt album ảnh' ],
            ],
            [
                'title' => 'Nhà thiết kế đồ họa',
                'text'  => 'Lấy ảnh stock thấp và biến thành tài nguyên sắc nét cho dự án. Xuất file chất lượng cao cho mọi định dạng từ web đến print.',
                'icon'  => '🎨',
                'bullets' => [ 'Tăng resolution ảnh mockup', 'Xuất file PNG 4K cho print', 'Xử lý ảnh logo và icon' ],
            ],
            [
                'title' => 'Doanh nghiệp & Ecommerce',
                'text'  => 'Nâng cấp ảnh sản phẩm hàng loạt. Ảnh sắc nét hơn = tỷ lệ chuyển đổi cao hơn. Xử lý hàng nghìn SKU với batch processing.',
                'icon'  => '🏢',
                'bullets' => [ 'Batch upscale hàng nghìn ảnh sản phẩm', 'Tăng chất lượng ảnh catalog', 'Tích hợp API cho workflow tự động' ],
            ],
            [
                'title' => 'Nghệ sĩ & Illustrator',
                'text'  => 'Upscale tác phẩm nghệ thuật, tranh vẽ số, anime art với mô hình AI chuyên biệt. Giữ nguyên phong cách mà tăng gấp bội độ phân giải.',
                'icon'  => '🎭',
                'bullets' => [ 'Mô hình AI riêng cho anime/art', 'Giữ nguyên đường nét và màu sắc', 'Xuất wallpaper 4K, 8K' ],
            ],
            [
                'title' => 'Lập trình viên & DevOps',
                'text'  => 'REST API đầy đủ để tích hợp Upscayl vào pipeline của bạn. Docker image sẵn sàng, CLI tool mạnh mẽ, tài liệu chi tiết.',
                'icon'  => '💻',
                'bullets' => [ 'REST API để tích hợp vào app', 'Docker & CLI support', 'Mã nguồn mở để tùy biến' ],
            ],
        ];

        foreach ( $audience_data as $i => $aud ) :
            $active = $i === 0 ? ' active' : '';
            echo '<div class="audience-content' . $active . '" role="tabpanel" data-content="' . $i . '">';
            echo '<div class="split-content reveal">';
            echo '<h3>' . esc_html( $aud['title'] ) . '</h3>';
            echo '<p style="font-size:16px;margin:12px 0 20px">' . esc_html( $aud['text'] ) . '</p>';
            echo '<ul style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px">';
            foreach ( $aud['bullets'] as $b ) {
                echo '<li style="display:flex;align-items:center;gap:8px;font-size:15px">';
                echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="#7c3aed" stroke-width="2"/><path d="M8 12l3 3 5-5" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                echo esc_html( $b );
                echo '</li>';
            }
            echo '</ul>';
            echo '<a href="#download" class="btn btn-primary">Bắt đầu ngay miễn phí</a>';
            echo '</div>';
            echo '<div class="split-visual reveal"><div class="split-visual-placeholder" style="font-size:48px">' . esc_html( $aud['icon'] ) . '</div></div>';
            echo '</div>';
        endforeach;
        ?>
    </div>
</section>

<!-- ==========================================
     TESTIMONIALS
     ========================================== -->
<section id="testimonials" class="section section-alt" aria-labelledby="testi-heading">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php esc_html_e( 'Cộng đồng nói gì', 'upscayl-theme' ); ?></span>
            <h2 id="testi-heading"><?php esc_html_e( 'Hàng triệu người tin tưởng Upscayl', 'upscayl-theme' ); ?></h2>
        </div>
        <div class="testimonials-grid">
            <?php
            $testimonials = [
                [ '@mike_dev',     'Developer',          'Upscayl là ứng dụng tốt nhất tôi từng dùng để nâng cấp ảnh. Miễn phí, mã nguồn mở và cho kết quả tốt hơn cả Topaz!' ],
                [ '@sarah_art',    'Digital Artist',     'Chất lượng ảnh sau khi upscale vượt xa mong đợi của tôi. Tôi dùng hàng ngày cho tất cả tác phẩm của mình.' ],
                [ '@techphotos',   'Photographer',       'Tôi đã dùng nhiều phần mềm upscale nhưng Upscayl cho kết quả tốt nhất với giá 0đ. Không thể tin được!' ],
                [ '@lisa_design',  'Graphic Designer',   'Batch processing giúp tôi tiết kiệm hàng giờ làm việc mỗi tuần. UI đơn giản, sử dụng rất dễ dàng.' ],
                [ '@nguyen_photo', 'Nhiếp ảnh gia VN',   'Phục hồi được những bức ảnh cũ của gia đình tôi chụp những năm 90. Cảm ơn Upscayl rất nhiều!' ],
                [ '@game_artist',  'Game Artist',        'Mô hình AI cho anime/art của Upscayl thực sự tuyệt vời. Giữ nguyên phong cách mà sắc nét gấp 4 lần.' ],
            ];
            foreach ( $testimonials as $t ) :
                $initials = strtoupper( substr( ltrim( $t[0], '@' ), 0, 2 ) );
                echo '<div class="testimonial-card reveal">';
                echo '<div class="testimonial-stars">★★★★★</div>';
                echo '<p class="testimonial-text">"' . esc_html( $t[2] ) . '"</p>';
                echo '<div class="testimonial-author">';
                echo '<div class="author-avatar">' . esc_html( $initials ) . '</div>';
                echo '<div><div class="author-name">' . esc_html( $t[0] ) . '</div><div class="author-handle">' . esc_html( $t[1] ) . '</div></div>';
                echo '</div>';
                echo '</div>';
            endforeach;
            ?>
        </div>
    </div>
</section>

<!-- ==========================================
     CTA SECTION
     ========================================== -->
<section id="cta-section" aria-labelledby="cta-heading">
    <div class="container">
        <h2 id="cta-heading" class="reveal"><?php echo esc_html( $cta_title ); ?></h2>
        <p class="reveal"><?php echo esc_html( $cta_text ); ?></p>
        <div class="btn-group reveal" style="justify-content:center">
            <a href="<?php echo esc_url( $hero_btn1_url ); ?>" class="btn btn-white btn-lg">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?php echo esc_html( $cta_btn1 ); ?>
            </a>
            <a href="#cloud" class="btn btn-outline-white btn-lg">
                <?php echo esc_html( $cta_btn2 ); ?>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
