<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$config = cl_config();
$email = isset($config['contact']['email']) ? (string) $config['contact']['email'] : '';
$label = !empty($label) ? (string) $label : cl_str('subscribe', 'Subscribe');
$href = $email !== '' ? 'mailto:' . $email . '?subject=' . rawurlencode('Subscribe to the letter') : '#';
?>
<section class="section section--letter" id="<?php echo cl_e($anchor); ?>">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="letter" data-reveal>
            <div class="letter__copy">
                <?php if (!empty($eyebrow)): ?><p class="kicker"><?php echo cl_e($eyebrow); ?></p><?php endif; ?>
                <h2 class="letter__title"><?php echo cl_e(isset($title) ? $title : ''); ?></h2>
                <?php if (!empty($lead)): ?><p class="letter__text"><?php echo cl_e($lead); ?></p><?php endif; ?>
            </div>
            <div class="letter__action">
                <a class="btn btn--primary" href="<?php echo cl_e($href); ?>"><?php echo cl_e($label); ?><?php echo cl_icon('arrow', 'btn__icon'); ?></a>
                <?php if (!empty($note)): ?><p class="letter__note"><?php echo cl_e($note); ?></p><?php endif; ?>
            </div>
        </div>
    </div>
</section>
