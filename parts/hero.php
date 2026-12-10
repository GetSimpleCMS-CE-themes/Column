<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$layout = isset($layout) ? (string) $layout : 'stack';
$layout = in_array($layout, ['stack', 'center'], true) ? $layout : 'stack';
$story  = isset($story) && is_array($story) ? $story : [];
$buttons = isset($buttons) && is_array($buttons) ? $buttons : [];
?>
<section class="hero hero--<?php echo cl_e($layout); ?>">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="hero__intro" data-reveal>
            <?php if (!empty($eyebrow)): ?><p class="kicker"><?php echo cl_e($eyebrow); ?></p><?php endif; ?>
            <h1 class="hero__title"><?php echo cl_e(isset($title) ? $title : ''); ?></h1>
            <?php if (!empty($lead)): ?><p class="hero__lead"><?php echo cl_e($lead); ?></p><?php endif; ?>
            <?php echo cl_buttons_html($buttons); ?>
        </div>

        <?php if ($story): $card = cl_story($story); ?>
        <article class="feature" data-reveal>
            <a class="feature__media" href="<?php echo cl_e($card['url'] !== '' && $card['url'] !== '#' ? $card['url'] : '#stories'); ?>">
                <?php if ($card['image'] !== ''): ?>
                <img src="<?php echo cl_e(cl_media_url($card['image'])); ?>" alt="" width="1400" height="900" fetchpriority="high">
                <?php endif; ?>
            </a>
            <div class="feature__body">
                <p class="feature__meta">
                    <?php if ($card['category'] !== ''): ?><span class="feature__kicker"><?php echo cl_e($card['category']); ?></span><?php endif; ?>
                    <?php if ($card['date'] !== ''): ?><time datetime="<?php echo cl_e(date('Y-m-d', strtotime($card['date']))); ?>"><?php echo cl_e(cl_post_date($card['date'])); ?></time><?php endif; ?>
                    <?php if ($card['reading'] > 0): ?><span><?php echo (int) $card['reading']; ?> <?php echo cl_e(cl_str('min_read', 'min read')); ?></span><?php endif; ?>
                </p>
                <h2 class="feature__title"><?php echo cl_e($card['title']); ?></h2>
                <?php if ($card['excerpt'] !== ''): ?><p class="feature__text"><?php echo cl_e($card['excerpt']); ?></p><?php endif; ?>
                <a class="feature__more" href="<?php echo cl_e($card['url'] !== '' && $card['url'] !== '#' ? $card['url'] : '#stories'); ?>"><?php echo cl_e(cl_str('read_more', 'Read the story')); ?><?php echo cl_icon('arrow'); ?></a>
            </div>
        </article>
        <?php endif; ?>
    </div>
</section>
