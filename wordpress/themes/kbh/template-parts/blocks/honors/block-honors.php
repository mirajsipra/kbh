<?php
$blockRootClasses = 'block-notes';
if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';
$heading = get_field('heading');
?>

<section class="honors">
    <div class="container">
        <?php if ($heading): ?>
            <div class="title-block text-center">
                <span class="heading-label"><?php echo $heading ?></span>
            </div>
        <?php endif; ?>
        <?php if (have_rows('content')): ?>
            <div class="row gy-3 py-1">
                <?php while (have_rows('content')):
                    the_row(); ?>
                    <?php $text = get_sub_field('text'); ?>
                    <?php if ($text): ?>
                        <div class="col-lg-6">
                            <div class="honors-block">
                                <p class="copy-lg"><?php echo $text ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>





    </div>
</section>

<?php
require get_template_directory() . '/inc/block-end.php';
?>