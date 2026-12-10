<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$limit = isset($limit) ? (int) $limit : 6;
$stories = cl_posts('', $limit > 0 ? $limit : 6);
if (!$stories) { return; }
$link = isset($link) && is_array($link) ? $link : [];
?>
<section class="section" id="<?php echo cl_e($anchor); ?>">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="section-top">
            <?php echo cl_section_head(get_defined_vars()); ?>
            <?php if (!empty($link['label'])): ?>
            <a class="lead-link" href="<?php echo cl_e(strpos((string) $link['url'], '#') === 0 ? (string) $link['url'] : cl_url_for_slug((string) $link['url'])); ?>"><?php echo cl_e($link['label']); ?><?php echo cl_icon('arrow'); ?></a>
            <?php endif; ?>
        </div>
        <div class="stories">
            <?php foreach ($stories as $index => $story): ?>
            <?php echo cl_story_card($story, $index === 0 ? 'lead' : ''); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
