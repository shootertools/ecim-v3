<?php if ( ! defined('ABSPATH') ) { exit; } 
$footer_config = ecim_sk_get_footer_config();
?>
<footer class="site-footer">
    <div class="container">
        <small><?php echo esc_html($footer_config['text']); ?></small>
        <?php if($footer_config['link'] && $footer_config['link_text']): ?>
            <small style="margin-left: 1rem;">
                <a href="<?php echo esc_url($footer_config['link']); ?>" target="_blank" rel="noopener">
                    <?php echo esc_html($footer_config['link_text']); ?>
                </a>
            </small>
        <?php endif; ?>
    </div>
</footer>
<?php wp_footer(); ?></body></html>
