<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - footer
 */
$cl_config  = cl_config();
$cl_contact = $cl_config['contact'];
$cl_brand   = $cl_config['brand'];
$cl_social  = cl_option('social', []);
$cl_social  = is_array($cl_social) ? $cl_social : [];
$cl_year    = date('Y');
$cl_items   = array_slice(cl_menu_tree(), 0, 6);
$cl_cats    = cl_categories();
?>
</main>

<footer class="site-foot">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="site-foot__top">
            <div class="site-foot__brand">
                <?php echo cl_brand_html('brand brand--foot'); ?>
                <?php if (!empty($cl_config['footer_note'])): ?>
                <p class="site-foot__note"><?php echo cl_e($cl_config['footer_note']); ?></p>
                <?php endif; ?>
                <?php if ($cl_social): ?>
                <ul class="socials">
                    <?php foreach ($cl_social as $item): ?>
                    <li><a href="<?php echo cl_e($item['url']); ?>" rel="noopener noreferrer" target="_blank"><?php echo cl_e($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>

            <?php if ($cl_cats): ?>
            <div class="site-foot__col">
                <p class="site-foot__label"><?php echo cl_e(cl_str('topics', 'Topics')); ?></p>
                <ul class="site-foot__list">
                    <?php foreach ($cl_cats as $cat): ?>
                    <li><a href="<?php echo cl_e(cl_url_for_slug($cat['slug'])); ?>"><?php echo cl_e($cat['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="site-foot__col">
                <p class="site-foot__label"><?php echo cl_e(cl_str('footer_menu', 'The magazine')); ?></p>
                <ul class="site-foot__list">
                    <?php foreach ($cl_items as $item): ?>
                    <li><a href="<?php echo cl_e($item['url']); ?>"><?php echo cl_e($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="site-foot__col site-foot__col--letter">
                <p class="site-foot__label"><?php echo cl_e(cl_str('footer_start', 'The weekly letter')); ?></p>
                <p class="site-foot__cta-text"><?php echo cl_e(cl_str('footer_cta', 'One story, every Thursday. No noise, no list building.')); ?></p>
                <?php echo cl_button(cl_str('subscribe', 'Subscribe'), '#letter', 'primary'); ?>
                <?php if (!empty($cl_contact['email'])): ?>
                <a class="site-foot__mail" href="mailto:<?php echo cl_e($cl_contact['email']); ?>"><?php echo cl_e($cl_contact['email']); ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="site-foot__bottom">
            <p>&copy; <?php echo cl_e($cl_year); ?> <?php echo cl_e($cl_brand['name']); ?></p>
            <p class="site-foot__credit"><?php echo cl_e(cl_str('theme_by', 'Column theme for GetSimple CMS CE')); ?> &middot; <?php echo cl_e(cl_str('photos_by', 'Demo photos from Pexels')); ?></p>
        </div>
    </div>
</footer>

<button class="to-top" type="button" data-to-top aria-label="<?php echo cl_e(cl_str('back_to_top', 'Back to top')); ?>"><?php echo cl_icon('arrow-up'); ?></button>

<script src="<?php echo cl_e(cl_theme_file('js/theme.js')); ?>" defer></script>
<?php if (function_exists('exec_action')) { exec_action('theme-footer'); } ?>
</body>
</html>
