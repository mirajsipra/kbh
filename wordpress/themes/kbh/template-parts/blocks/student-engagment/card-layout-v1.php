<?php
$card = $args['card'];

$title = esc_html($card['title']);
$description = wp_kses_post($card['description']);
$button = $card['button'];
$image = $card['image'];
$tagline = esc_html($card['tagline']);
$id = $card['id'];
$card_id = ($id) ? 'id="' . $id . '"' : '' ;
?>
<div class="student-engagement__block" <?php echo $card_id; ?>>
    <div class="student-engagement__block__inner">
        <div class="content-block">

            <?php if ($title): ?>
                <h6 class="text-charcoal-blue font-bold mb-3 pb-1"><?php echo $title; ?></h6>
            <?php endif; ?>

            <?php if ($description): ?>
                <p><?php echo $description; ?></p>
            <?php endif; ?>

            <?php if ($tagline): ?>
                <span class="text-uppercase text-muted mb-2"><?php echo $tagline; ?></span>
            <?php endif; ?>

            <?php if ($button): ?>
                <div class="btn-wrapper mt-auto">
                    <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-outline-secondary text-dark"
                        target="<?php echo esc_attr($button['target']); ?>" rel="noopener noreferrer">
                        <?php echo esc_html($button['title']); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <?php if ($image): ?>
            <div class="image-wrapper">
                <?php echo wp_get_attachment_image($image, 'full', false, ['class' => 'image-full']); ?>
            </div>
        <?php endif; ?>
    </div>
</div>