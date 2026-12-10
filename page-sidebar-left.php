<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - article with a sidebar on the left.
 */
include __DIR__ . '/header.inc.php';
cl_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="with-side with-side--left">
            <div class="with-side__main"><?php cl_part('article'); ?></div>
            <div class="with-side__side"><?php cl_part('sidebar'); ?></div>
        </div>
    </div>
</section>
<?php echo cl_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
