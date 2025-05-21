<?php
$blockRootClasses = 'block-grid-items';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button');
$space = (get_field('reduce_space')) ? 'admission' : '' ;
?>

<section class="our-approach <?php echo $space; ?>">
  <div class="container">
    <?php if ($sub_heading || $heading): ?>
      <div class="title-block">
        <?php if ($sub_heading): ?>
          <span class="heading-label"><?php echo esc_html($sub_heading); ?></span>
        <?php endif; ?>
        <?php if ($heading): ?>
          <h3 class="text-dark"><?php echo $heading; ?></h3>
        <?php endif; ?>
        <?php if ($description) : ?>
        <p class="text-dark copy-lg mt-4"><?php echo $description; ?></p>
        <?php endif; ?>
         
      </div>
    <?php endif; ?>

    <div class="row gy-4">
      <?php if (have_rows('item')): ?>
        <?php while (have_rows('item')): the_row(); 
          $image_id = get_sub_field('image');
          $title = get_sub_field('title');
          $content = get_sub_field('content');
          $item_button = get_sub_field('button');
        ?>
          <div class="<?php the_field('grid_item'); ?> col-md-6">
            <div class="events-card">
              <div class="events-card__inner">
                <?php if ($image_id) : ?>
                <div class="card__image pos-rel">
                  <div class="image-ratio image-ratio--square">
                    <?php 
                      if ($image_id) {
                        echo wp_get_attachment_image($image_id, 'full', false, ['alt' => esc_attr($title)]);
                      }
                    ?>
                  </div>
                </div>
                <?php endif; ?>
                <div class="card-content">
                  <div class="card-content__inner">
                    <?php if ($title): ?>
                      <h6><?php echo esc_html($title); ?></h6>
                    <?php endif; ?>
                    <?php if ($content): ?>
                      <p><?php echo $content; ?></p>
                    <?php endif; ?>
                     <?php if (!empty($item_button) && !empty($item_button['url'])): ?>
                      <div class="button-wrapper text-center">
                        <a href="<?php echo esc_url($item_button['url']); ?>" class="btn btn-outline-primary mt-3" 
                        <?php echo $item_button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <?php echo esc_html($item_button['title']); ?>
                      </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
    <?php if ($button) : ?>
    <div class="btn-wrapper text-center">
      <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-outline-primary" <?php echo $target = ($button['target']) ? 'target="_blank"' : '' ;?>><?php echo esc_html($button['title']); ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
