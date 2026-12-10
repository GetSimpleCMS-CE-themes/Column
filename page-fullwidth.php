<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - full width page for tables, maps and grids.
 */
include __DIR__ . '/header.inc.php';
cl_part('page-head');
?>
<section class="section section--page">
    <div class="shell shell--wide"><?php cl_part('article'); ?></div>
</section>
<?php echo cl_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
