<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$cl_config = cl_config();
$cl_contact = $cl_config['contact'];
$cl_cats = cl_categories();
$cl_latest = cl_posts('', 4);
?>
<aside class="side">
    <div class="side__block">
        <p class="side__title"><?php echo cl_e(cl_str('about', 'About the magazine')); ?></p>
        <p class="side__text"><?php echo cl_e(isset($cl_config['footer_note']) ? $cl_config['footer_note'] : ''); ?></p>
        <?php if (!empty($cl_contact['email'])): ?>
        <a class="side__mail" href="mailto:<?php echo cl_e($cl_contact['email']); ?>"><?php echo cl_e($cl_contact['email']); ?></a>
        <?php endif; ?>
    </div>

    <?php if ($cl_cats): ?>
    <div class="side__block">
        <p class="side__title"><?php echo cl_e(cl_str('topics', 'Topics')); ?></p>
        <ul class="side-topics">
            <?php foreach ($cl_cats as $cat): ?>
            <li><a href="<?php echo cl_e(cl_url_for_slug($cat['slug'])); ?>"><?php echo cl_e($cat['name']); ?><span><?php echo (int) count(cl_posts($cat['slug'], 0)); ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if ($cl_latest): ?>
    <div class="side__block">
        <p class="side__title"><?php echo cl_e(cl_str('latest', 'Latest')); ?></p>
        <ul class="side-latest">
            <?php foreach (array_slice($cl_latest, 0, 3) as $story): ?>
            <li>
                <?php if ($story['url'] !== '' && $story['url'] !== '#'): ?><a href="<?php echo cl_e($story['url']); ?>"><?php else: ?><span><?php endif; ?>
                <?php echo cl_e($story['title']); ?>
                <?php if ($story['date'] !== ''): ?><em><?php echo cl_e(cl_post_date($story['date'])); ?></em><?php endif; ?>
                <?php if ($story['url'] !== '' && $story['url'] !== '#'): ?></a><?php else: ?></span><?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</aside>
