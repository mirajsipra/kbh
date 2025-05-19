<?php
$block_data = get_query_var('block_data');
if (is_array($block_data)) {
    extract($block_data);
}
?>

<section class="generic-image-with-content <?php echo esc_attr($background_color) . ' ' . esc_attr($section_class); ?>">
    <div class="container">
        <div class="row <?php echo esc_attr($reverse_column); ?>">
            <div class="col-lg-6">
                <div class="image-wrapper">
                    <div class="image-ratio image-ratio--square">
                    <?php if (!empty($image)): ?>
                        <?php echo wp_get_attachment_image($image, 'full', false, ['alt' => esc_attr($heading)]); ?>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                
                <div class="content-block <?php echo $text_color; ?>"> 
                  <?php if (!empty($sub_heading)): ?>
                    <span class="d-block copy-sm <?php echo $sub_heading_color; ?> mb-4 pb-2"><?php echo $sub_heading; ?></span>
                  <?php endif; ?>
                  <?php if (!empty($heading)): ?>
                     <h6 class="mb-2 font-demi"><?php echo esc_html($heading); ?></h6>
                 <?php endif; ?> 
                 <?php if (!empty($description)): ?>
                    <p><?php echo wp_kses_post($description); ?></p>
                <?php endif; ?>
                <?php
                if (!empty($list)){
                    echo '<ul class="list-reset mt-4">';
                    foreach ($list as $item) {
                        if ($item['text']) {
                          echo '<li>' . $item['text'] . '</li>';
                        }
                    }
                    echo '</ul>';
                } ?>
                <?php if (!empty($tagline)): ?>
                    <div class="tagline mt-3">
                        <span class="text-dusty-blue"><?php echo $tagline; ?></span>
                    </div>    
                  <?php endif; ?>
                <?php if (!empty($button) && !empty($button['url'])): ?>
                <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-primary mt-4" 
                    <?php echo $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                    <?php echo esc_html($button['title']); ?>
                </a>
                <?php endif; ?>
                   
                </div>
            </div>
        </div>
    </div>
</section>