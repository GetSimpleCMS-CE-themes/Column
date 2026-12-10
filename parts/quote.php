<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
if (empty($quote)) { return; }
?>
<section class="section section--quote" id="<?php echo cl_e($anchor); ?>">
    <div class="shell shell--narrow">
        <figure class="bigquote" data-reveal>
            <span class="bigquote__mark"><?php echo cl_icon('quote'); ?></span>
            <blockquote class="bigquote__text"><?php echo cl_e($quote); ?></blockquote>
            <?php if (!empty($name)): ?>
            <figcaption class="bigquote__who"><?php echo cl_e($name); ?><?php if (!empty($role)): ?><span><?php echo cl_e($role); ?></span><?php endif; ?></figcaption>
            <?php endif; ?>
        </figure>
    </div>
</section>
