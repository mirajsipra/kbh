<?php
$heading = get_field('heading');
$sidebar_links = get_field('sidebar_links');
$heading_council = get_field('heading_council');
$council = get_field('council');
$content_blocks = get_field('content_block');

$blockRootClasses = 'block-title-with-description';
if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . esc_attr($block['align']);
}

require get_template_directory() . '/inc/block-start.php';
?>

<section class="get-involved">
    <div class="container">
        <div class="student-engagement__inner">
            <div class="row">
                <div class="col-lg-3">
                    <aside class="side-bar">
                        <div class="side-bar__inner">
                            <?php if ($heading): ?>
                                <p class="copy-sm text-uppercase text-dark font-extra-bold"><?php echo esc_html($heading); ?></p>
                            <?php endif; ?>

                            <?php if ($sidebar_links): ?>
                                <ul class="list-reset">
                                    <?php foreach ($sidebar_links as $index => $item):
                                        $link = $item['link'];
                                        if (!$link) continue;
                                        $link_title = !empty($link['title']) ? esc_html($link['title']) : '';
                                        $link_url = !empty($link['url']) ? esc_url($link['url']) : '#';
                                        $link_target = !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener noreferrer"' : '';
                                        $row_index = get_row_index();
                                        ?>
                                        <li>
                                            <a href="<?php echo $link_url; ?>"<?php echo $link_target; ?> scroll class="<?php echo ($row_index == '0') ? 'current-item' : ''; ?>"><?php echo $link_title; ?></a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </aside>
                </div>

                <div class="col-lg-9">
                    <div class="get-involved-content" id="advisoryCouncil">
                        <?php if ($council): ?>
                            <div class="get-involved__block bg-bluish-gray">
                                <?php if ($heading_council): ?>
                                    <h5 class="text-charcoal-blue"><?php echo esc_html($heading_council); ?></h5>
                                <?php endif; ?>

                                <?php foreach ($council as $council_item): 
                                    $image = $council_item['image'] ?? '';
                                    $button = $council_item['button'] ?? '';
                                    $title = $council_item['title'] ?? '';
                                    $description = $council_item['description'] ?? '';
                                    ?>
                                    <div class="get-involved__block__inner">
                                        <div class="content-block">
                                            <?php if ($title): ?>
                                                <h6 class="text-charcoal-blue font-bold"><?php echo esc_html($title); ?></h6>
                                            <?php endif; ?>
                                            
                                            <?php if ($description): ?>
                                                <p><?php echo wp_kses_post($description); ?></p>
                                            <?php endif; ?>

                                            <?php if ($button && !empty($button['url'])): ?>
                                                <div class="btn-wrapper mt-auto">
                                                    <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-outline-secondary text-dark"
                                                        <?php echo !empty($button['target']) ? 'target="' . esc_attr($button['target']) . '" rel="noopener noreferrer"' : ''; ?>>
                                                        <?php echo esc_html($button['title']); ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($image): ?>
                                            <div class="image-wrapper">
                                                <div class="image-ratio image-ratio--square">
                                                    <?php echo wp_get_attachment_image($image, 'full', false, ['class' => 'full', 'alt' => esc_attr($title)]); ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="divider"></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($content_blocks): ?>
                            <?php foreach ($content_blocks as $block): 
                                $id = $block['id'] ?? '';
                                $bg_color = !empty($block['background_color']) ? esc_attr($block['background_color']) : '';
                                $image_id = $block['image'] ?? '';
                                $title = $block['title'] ?? '';
                                $title_color = !empty($block['title_color']) ? esc_attr($block['title_color']) : '';
                                $desc = $block['description'] ?? '';
                                $desc_color = !empty($block['description_color']) ? esc_attr($block['description_color']) : '';
                                $button = $block['button'] ?? '';
                                $btn_class = !empty($block['button_type']) ? esc_attr($block['button_type']) : '';
                                ?>
                                <div class="get-involved__block get-involved__block-secondary <?php echo $bg_color; ?>"<?php if ($id) echo ' id="' . esc_attr($id) . '"'; ?>>
                                    <?php if ($title): ?>
                                        <h5 class="<?php echo $title_color; ?>"><?php echo esc_html($title); ?></h5>
                                    <?php endif; ?>

                                    <div class="get-involved__block__inner">
                                        <div class="content-block">
                                            <?php if ($image_id): ?>
                                                <div class="image-wrapper">
                                                    <div class="image-ratio image-ratio--square">
                                                        <?php echo wp_get_attachment_image($image_id, 'full', false, ['class' => 'image-fill']); ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($desc): ?>
                                                <p class="<?php echo $desc_color; ?>"><?php echo wp_kses_post($desc); ?></p>
                                            <?php endif; ?>

                                            <?php if ($button && !empty($button['url'])): ?>
                                                <div class="btn-wrapper mt-auto">
                                                    <a href="<?php echo esc_url($button['url']); ?>" class="btn <?php echo $btn_class; ?>"
                                                       <?php echo !empty($button['target']) ? 'target="' . esc_attr($button['target']) . '" rel="noopener noreferrer"' : ''; ?>>
                                                       <?php echo esc_html($button['title']); ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
