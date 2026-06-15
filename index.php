<?php
/**
 * Template: Index (Blog / Archive fallback)
 */
get_header();
?>

<div class="container" style="padding-top:100px;padding-bottom:60px">
    <div style="max-width:800px;margin:0 auto">
        <?php if ( have_posts() ) : ?>
            <h1 style="font-size:32px;margin-bottom:32px"><?php esc_html_e( 'Blog', 'upscayl-theme' ); ?></h1>
            <div style="display:grid;gap:24px">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'feature-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'upscayl-thumb', [ 'style' => 'border-radius:8px;margin-bottom:16px;width:100%' ] ); ?></a>
                        <?php endif; ?>
                        <h2 style="font-size:20px;margin-bottom:8px">
                            <a href="<?php the_permalink(); ?>" style="color:var(--upscayl-text)"><?php the_title(); ?></a>
                        </h2>
                        <div style="font-size:13px;color:var(--upscayl-text-muted);margin-bottom:10px">
                            <?php echo get_the_date(); ?> — <?php the_author(); ?>
                        </div>
                        <p style="font-size:15px"><?php the_excerpt(); ?></p>
                        <a href="<?php the_permalink(); ?>" class="btn btn-ghost btn-sm" style="margin-top:8px"><?php esc_html_e( 'Đọc tiếp →', 'upscayl-theme' ); ?></a>
                    </article>
                <?php endwhile; ?>
            </div>
            <div style="margin-top:40px;text-align:center">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e( 'Chưa có bài viết nào.', 'upscayl-theme' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
