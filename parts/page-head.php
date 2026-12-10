<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$slug = cl_slug();
$parent = '';
foreach (cl_pages_all() as $page) {
    if ($page['slug'] === $slug) {
        $parent = $page['parent'];
        break;
    }
}
$category = $parent !== '' ? cl_category_name($parent) : '';
?>
<header class="page-head">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <?php echo cl_breadcrumbs(); ?>
        <?php if ($category !== ''): ?><p class="kicker"><?php echo cl_e($category); ?></p><?php endif; ?>
        <h1 class="page-head__title"><?php echo cl_e(return_page_title(false)); ?></h1>
        <?php if (!empty($lead)): ?><p class="page-head__lead"><?php echo cl_e($lead); ?></p><?php endif; ?>
    </div>
</header>
