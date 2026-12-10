<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section" id="<?php echo cl_e($anchor); ?>">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <?php echo cl_section_head(get_defined_vars()); ?>
        <ol class="picks">
            <?php $i = 0; foreach ($items as $item): if (empty($item['title'])) { continue; } $i++; $story = cl_story($item); ?>
            <li class="pick" data-reveal>
                <span class="pick__num"><?php echo cl_e(str_pad((string) $i, 2, '0', STR_PAD_LEFT)); ?></span>
                <?php if ($story['image'] !== ''): ?>
                <span class="pick__media"><img src="<?php echo cl_e(cl_media_url($story['image'])); ?>" alt="" loading="lazy" width="400" height="300"></span>
                <?php endif; ?>
                <span class="pick__body">
                    <?php if ($story['category'] !== ''): ?><span class="pick__kicker"><?php echo cl_e($story['category']); ?></span><?php endif; ?>
                    <span class="pick__title"><?php echo cl_e($story['title']); ?></span>
                    <?php if ($story['date'] !== ''): ?><time class="pick__date"><?php echo cl_e(cl_post_date($story['date'])); ?></time><?php endif; ?>
                </span>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
