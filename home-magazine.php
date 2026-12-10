<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Column - "magazine" home page layout.
 */
include __DIR__ . '/header.inc.php';
cl_render_sections(cl_home_variant('magazine'));
include __DIR__ . '/footer.inc.php';
