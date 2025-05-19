<?php
$block_data = get_query_var('block_data');
if (is_array($block_data)) {
    extract($block_data);
}
?>

<section class="about-member <?php echo esc_attr($background_color) . ' ' . esc_attr($section_class); ?>">
  <div class="container">
    <div class="about-member__image-with-content">
      <div class="row <?php echo esc_attr($reverse_column); ?>">
        <div class="col-lg-6">
          <div class="image-wrapper <?php echo esc_attr($overlap_section); ?>">
            <?php if (!empty($image)): ?>
              <?php echo wp_get_attachment_image($image, 'full', false, ['alt' => esc_attr($heading)]); ?>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-wrapper <?php echo $text_color; ?>">
              <?php if (!empty($sub_heading)): ?>
                <p class="heading-label text-uppercase <?php echo $sub_heading_color; ?> mb-3"><?php echo esc_html($sub_heading); ?></p>
              <?php endif; ?>

            <?php if (!empty($heading)): ?>
              <h6 class="<?php echo $text_color; ?>"><?php echo esc_html($heading); ?></h6>
            <?php endif; ?>


            <?php if (!empty($description)): ?>
              <p class="<?php echo $text_color; ?>"><?php echo wp_kses_post($description); ?></p>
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
              <a href="<?php echo esc_url($button['url']); ?>" class="btn <?php the_field('button_type'); ?> mt-4" 
                 <?php echo $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <?php echo esc_html($button['title']); ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>