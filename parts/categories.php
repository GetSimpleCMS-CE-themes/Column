<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$categories = cl_categories();
if (!$categories) { return; }
?>
<section class="section section--surface" id="<?php echo cl_e($anchor); ?>">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <?php echo cl_section_head(get_defined_vars()); ?>
        <div class="topics">
            <?php foreach ($categories as $cat):
                $count = count(cl_posts($cat['slug'], 0));
            ?>
            <a class="topic" href="<?php echo cl_e(cl_url_for_slug($cat['slug'])); ?>">
                <span class="topic__name"><?php echo cl_e($cat['name']); ?></span>
                <?php if ($cat['text'] !== ''): ?><span class="topic__text"><?php echo cl_e($cat['text']); ?></span><?php endif; ?>
                <span class="topic__count"><?php echo (int) $count; ?> <?php echo cl_e($count === 1 ? 'story' : 'stories'); ?></span>
                <?php echo cl_icon('arrow', 'topic__arrow'); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
