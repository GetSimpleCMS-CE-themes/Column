<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$slug = cl_slug();
$current = null;
foreach (cl_pages_all() as $page) {
    if ($page['slug'] === $slug) {
        $current = $page;
        break;
    }
}
$parent = $current ? $current['parent'] : '';
$category = $parent !== '' ? cl_category_name($parent) : '';
?>
<article class="article">
    <?php if ($category !== '' || ($current && $current['date'] !== '')): ?>
    <p class="article-meta">
        <?php if ($category !== ''): ?><span class="article-meta__kicker"><?php echo cl_e($category); ?></span><?php endif; ?>
        <?php if ($current && $current['date'] !== ''): ?><time datetime="<?php echo cl_e(date('Y-m-d', strtotime($current['date']))); ?>"><?php echo cl_e(cl_post_date($current['date'])); ?></time><?php endif; ?>
    </p>
    <?php endif; ?>
    <div class="prose"><?php get_page_content(); ?></div>
</article>

<?php if ($parent !== ''):
    $related = cl_posts($parent, 4, $slug);
    $related = array_slice($related, 0, 3);
    if ($related): ?>
<aside class="related">
    <h2 class="related__title"><?php echo cl_e(cl_str('related', 'More in this section')); ?></h2>
    <div class="related__grid">
        <?php foreach ($related as $story): echo cl_story_card($story); endforeach; ?>
    </div>
</aside>
<?php endif; endif; ?>
