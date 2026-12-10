<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - document head, header and navigation.
 *
 * Four layouts: classic bar, centred stack, split around the logo, floating pill.
 */
global $LANG;

$cl_config  = cl_config();
$cl_current = cl_slug();
$cl_items   = cl_menu_tree();
$cl_nav     = (string) cl_option('nav_style', 'classic');
$cl_nav     = in_array($cl_nav, ['classic', 'centered', 'split', 'pill'], true) ? $cl_nav : 'classic';
$cl_mode    = cl_mode();
$cl_light   = cl_palette('light');
$cl_dark    = cl_palette('dark');
$cl_lang    = !empty($LANG) ? str_replace('_', '-', (string) $LANG) : 'en';
$cl_cta     = isset($cl_config['nav_cta']) ? $cl_config['nav_cta'] : [];
$cl_cta_on  = !isset($cl_cta['enabled']) || $cl_cta['enabled'];
$cl_cta_lbl = !empty($cl_cta['label']) ? (string) $cl_cta['label'] : cl_str('contact', 'Contact');
$cl_contact = $cl_config['contact'];
$cl_half    = (int) ceil(count($cl_items) / 2);
$cl_left    = $cl_nav === 'split' ? array_slice($cl_items, 0, $cl_half) : [];
$cl_right   = $cl_nav === 'split' ? array_slice($cl_items, $cl_half) : [];
$cl_body    = 'page-' . ($cl_current !== '' ? $cl_current : 'home') . ' nav-' . $cl_nav;
?>
<!DOCTYPE html>
<html lang="<?php echo cl_e($cl_lang); ?>" data-mode="<?php echo cl_e($cl_mode); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php get_page_clean_title(); ?> &middot; <?php get_site_name(); ?></title>
<script>
document.documentElement.classList.add('js');
(function () {
    try {
        var saved = localStorage.getItem('column-mode');
        var mode = saved === 'light' || saved === 'dark' ? saved : '<?php echo $cl_mode === 'dark' ? 'dark' : 'light'; ?>';
        document.documentElement.setAttribute('data-mode', mode);
    } catch (e) {}
})();
</script>
<link rel="stylesheet" href="<?php echo cl_e(cl_theme_file('css/style.css')); ?>">
<style>
:root {
    --bg: <?php echo cl_e($cl_light['bg']); ?>;
    --surface: <?php echo cl_e($cl_light['surface']); ?>;
    --ink: <?php echo cl_e($cl_light['ink']); ?>;
    --muted: <?php echo cl_e($cl_light['muted']); ?>;
    --accent: <?php echo cl_e($cl_light['accent']); ?>;
    --accent-ink: <?php echo cl_e($cl_light['accent_ink']); ?>;
    --line: <?php echo cl_e($cl_light['line']); ?>;
    --radius: <?php echo (int) $cl_config['theme']['radius']; ?>px;
}
html[data-mode="dark"] {
    --bg: <?php echo cl_e($cl_dark['bg']); ?>;
    --surface: <?php echo cl_e($cl_dark['surface']); ?>;
    --ink: <?php echo cl_e($cl_dark['ink']); ?>;
    --muted: <?php echo cl_e($cl_dark['muted']); ?>;
    --accent: <?php echo cl_e($cl_dark['accent']); ?>;
    --accent-ink: <?php echo cl_e($cl_dark['accent_ink']); ?>;
    --line: <?php echo cl_e($cl_dark['line']); ?>;
}
</style>
<?php if (function_exists('exec_action')) { exec_action('theme-header'); } ?>
</head>
<body class="<?php echo cl_e($cl_body); ?>">
<a class="skip" href="#main"><?php echo cl_e(cl_str('skip', 'Skip to content')); ?></a>

<header class="site-head site-head--<?php echo cl_e($cl_nav); ?>" data-head>
    <div class="site-head__bar">
        <div class="<?php echo cl_e(cl_container_class()); ?> site-head__inner">

            <?php if ($cl_nav === 'split'): ?>
            <nav class="site-nav site-nav--left" aria-label="Main">
                <?php echo cl_nav_list($cl_left, $cl_current, 'nav'); ?>
            </nav>
            <?php echo cl_brand_html('brand'); ?>
            <nav class="site-nav site-nav--right" aria-label="Secondary">
                <?php echo cl_nav_list($cl_right, $cl_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
            <?php elseif ($cl_nav === 'centered'): ?>
            <div class="site-head__lead"><?php echo cl_brand_html('brand'); ?></div>
            <nav class="site-nav site-nav--stack" aria-label="Main">
                <?php echo cl_nav_list($cl_items, $cl_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
            <?php else: ?>
            <div class="site-head__lead"><?php echo cl_brand_html('brand'); ?></div>
            <nav class="site-nav" aria-label="Main">
                <?php echo cl_nav_list($cl_items, $cl_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
            <?php endif; ?>

                <button class="icon-btn mode-toggle" type="button" data-mode-toggle aria-label="<?php echo cl_e(cl_str('light', 'Switch colour mode')); ?>" aria-pressed="false">
                    <span class="mode-toggle__sun"><?php echo cl_icon('sun'); ?></span>
                    <span class="mode-toggle__moon"><?php echo cl_icon('moon'); ?></span>
                </button>
                <?php if ($cl_cta_on): ?>
                <a class="btn btn--primary btn--sm head-cta" href="<?php echo cl_e(cl_contact_url()); ?>"><?php echo cl_e($cl_cta_lbl); ?></a>
                <?php endif; ?>
                <button class="icon-btn burger" type="button" data-drawer-open aria-label="<?php echo cl_e(cl_str('menu', 'Menu')); ?>" aria-expanded="false" aria-controls="site-drawer">
                    <?php echo cl_icon('menu'); ?>
                </button>
            </div>
        </div>
    </div>
</header>

<div class="drawer" id="site-drawer" data-drawer hidden>
    <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php echo cl_e(cl_str('menu', 'Menu')); ?>">
        <div class="drawer__top">
            <?php echo cl_brand_html('brand brand--drawer'); ?>
            <button class="icon-btn" type="button" data-drawer-close aria-label="<?php echo cl_e(cl_str('close', 'Close')); ?>"><?php echo cl_icon('close'); ?></button>
        </div>
        <nav class="drawer__nav" aria-label="Mobile">
            <?php echo cl_nav_list($cl_items, $cl_current, 'nav nav--drawer'); ?>
        </nav>
        <div class="drawer__foot">
            <?php if (!empty($cl_contact['email'])): ?><a href="mailto:<?php echo cl_e($cl_contact['email']); ?>"><?php echo cl_e($cl_contact['email']); ?></a><?php endif; ?>
            <?php if (!empty($cl_contact['phone'])): ?><a href="tel:<?php echo cl_e(preg_replace('/[^0-9+]/', '', $cl_contact['phone'])); ?>"><?php echo cl_e($cl_contact['phone']); ?></a><?php endif; ?>
            <?php if ($cl_cta_on): ?>
            <a class="btn btn--primary" href="<?php echo cl_e(cl_contact_url()); ?>"><?php echo cl_e($cl_cta_lbl); ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<main id="main">
