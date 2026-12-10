<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
?>
<section class="section section--cta" id="<?php echo cl_e($anchor); ?>">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="cta" data-reveal>
            <?php if (!empty($eyebrow)): ?><p class="kicker"><?php echo cl_e($eyebrow); ?></p><?php endif; ?>
            <?php if (!empty($title)): ?><h2 class="cta__title"><?php echo cl_e($title); ?></h2><?php endif; ?>
            <?php if (!empty($text)): ?><p class="cta__text"><?php echo cl_e($text); ?></p><?php endif; ?>
            <?php echo cl_button(isset($label) && $label !== '' ? $label : cl_str('contact', 'Write to us'), isset($url) ? $url : '', 'primary'); ?>
        </div>
    </div>
</section>
