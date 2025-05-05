<?php
$card = $args['card'];
$title = esc_html($card['title']);
$description = wp_kses_post($card['description']);
$button = $card['button'];
$tagline = esc_html($card['tagline']);
?>

<div class="col-lg-4">
    <div class="organizations-block">
        <div class="organizations-block__inner">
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
        </div>
    </div>
</div>