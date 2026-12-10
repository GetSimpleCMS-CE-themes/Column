<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - contact page: details, map and the page content.
 */
include __DIR__ . '/header.inc.php';
$cl_config = cl_config();
$cl_contact = $cl_config['contact'];
cl_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo cl_e(cl_container_class()); ?>">
        <div class="contact-grid">
            <div>
                <div class="contact-cards">
                    <?php if (!empty($cl_contact['email'])): ?>
                    <div class="contact-card">
                        <p class="contact-card__label"><?php echo cl_e(cl_str('email_label', 'Email')); ?></p>
                        <p class="contact-card__value"><a href="mailto:<?php echo cl_e($cl_contact['email']); ?>"><?php echo cl_e($cl_contact['email']); ?></a></p>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($cl_contact['phone'])): ?>
                    <div class="contact-card">
                        <p class="contact-card__label"><?php echo cl_e(cl_str('call_label', 'Phone')); ?></p>
                        <p class="contact-card__value"><a href="tel:<?php echo cl_e(preg_replace('/[^0-9+]/', '', $cl_contact['phone'])); ?>"><?php echo cl_e($cl_contact['phone']); ?></a></p>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($cl_contact['address'])): ?>
                    <div class="contact-card">
                        <p class="contact-card__label"><?php echo cl_e(cl_str('address_label', 'Office')); ?></p>
                        <p class="contact-card__value"><?php echo cl_e($cl_contact['address']); ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($cl_contact['hours'])): ?>
                    <div class="contact-card">
                        <p class="contact-card__label"><?php echo cl_e(cl_str('hours_label', 'Hours')); ?></p>
                        <p class="contact-card__value"><?php echo cl_e($cl_contact['hours']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="prose" style="margin-top: 1.8rem"><?php get_page_content(); ?></div>
            </div>
            <?php if (!empty($cl_contact['map'])): ?>
            <div class="contact-map">
                <iframe src="<?php echo cl_e($cl_contact['map']); ?>" title="<?php echo cl_e(cl_str('map', 'Map')); ?>" loading="lazy"></iframe>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.inc.php';
