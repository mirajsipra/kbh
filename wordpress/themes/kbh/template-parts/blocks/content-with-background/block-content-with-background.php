<?php
$blockRootClasses = 'block-content-with-image';
if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading        = get_field('sub_heading');
$heading            = get_field('heading');
$description        = get_field('description');
$button             = get_field('button');
$background_color   = get_field('background_color');
$heading_color      = get_field('heading_color');
$description_color  = get_field('description_color');

// Combine color classes safely
$color_classes = trim("$background_color $heading_color");
?>

<section class="join-the-council">
    <div class="container">
        <div class="join-the-council__inner <?php echo esc_attr($color_classes); ?>">
            <div class="content-block text-center">
                <?php if (!empty($sub_heading)) : ?>
                    <span class="d-block font-medium mb-3"><?php echo esc_html($sub_heading); ?></span>
                <?php endif; ?>

                <?php if (!empty($heading)) : ?>
                    <h3 class="font-demi mb-3 pb-1"><?php echo esc_html($heading); ?></h3>
                <?php endif; ?>

                <?php if (!empty($description)) : ?>
                    <p class="copy-lg <?php echo esc_attr($description_color); ?>">
                        <?php echo esc_html($description); ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($button) && is_array($button)) :
                    $button_url = esc_url($button['url']);
                    $button_title = esc_html($button['title']);
                    $button_target = !empty($button['target']) ? 'target="' . esc_attr($button['target']) . '"' : '';
                ?>
                    <div class="btn-wrapper">
                        <a href="<?php echo $button_url; ?>" <?php echo $button_target; ?> class="btn btn-primary">
                            <?php echo $button_title; ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
