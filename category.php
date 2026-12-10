<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - category archive: every child page of this section.
 */
include __DIR__ . '/header.inc.php';
$cl_slug = cl_slug();
$cl_stories = cl_posts($cl_slug, 0);
cl_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <?php if (function_exists('get_page_content')): ?>
        <div class="section-note prose"><?php get_page_content(); ?></div>
        <?php endif; ?>
        <?php if ($cl_stories): ?>
        <div class="stories stories--archive">
            <?php foreach ($cl_stories as $story): echo cl_story_card($story); endforeach; ?>
        </div>
        <?php else: ?>
        <p class="empty"><?php echo cl_e(cl_str('empty', 'Nothing here yet. The first story is being written.')); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php echo cl_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
