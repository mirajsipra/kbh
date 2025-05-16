<?php
$blockRootClasses = 'block-treks-content';
if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$heading = get_field('heading');
$image = get_field('image');
$description = get_field('description');
$overlap_section = get_field('overlap_section') ? 'has-negative-margin' : '';
?>
<section class="terks-image-with-content <?php echo esc_attr($overlap_section); ?>">
    <div class="container">

        <?php if (!empty($image)): ?>
            <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                    <?php echo wp_get_attachment_image($image, 'full', false, ['alt' => $heading]); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="description-block text-center mt-4 pt-2">
            <?php if (!empty($heading)): ?>
                <h6 class="mb-2 font-demi"><?php echo esc_html($heading); ?></h6>
            <?php endif; ?>
            <?php if (!empty($description)): ?>
                <p class="copy-xl text-dark"><?php echo wp_kses_post($description); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>