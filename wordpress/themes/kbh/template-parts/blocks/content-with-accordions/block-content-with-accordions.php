<?php
$blockRootClasses = 'block-content-with-accordions';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button');
$accordions = get_field('accordions'); // ACF repeater field
?>

<section class="achievements">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="title-block">
          <?php if ($sub_heading): ?>
            <span class="heading-label text-uppercase text-slate-blue mb-3"><?php echo esc_html($sub_heading); ?></span>
          <?php endif; ?>
          <?php if ($heading): ?>
            <h6 class="text-dark"><?php echo esc_html($heading); ?></h6>
          <?php endif; ?>
          <?php if ($description): ?>
            <p class="text-dark"><?php echo $description; ?></p>
          <?php endif; ?>
          <?php if (!empty($button) && !empty($button['url'])): ?>
            <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-primary mt-4" 
                <?php echo $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
              <?php echo esc_html($button['title']); ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-6">
        <?php if ($accordions): ?>
          <div class="achievements__accordions-block">
            <div class="accordion" id="achievements-accordion">
              <?php foreach ($accordions as $index => $item): 
                $title = $item['title'];
                $content = $item['content'];
                $button = $item['button']; 
                $collapse_id = 'collapse' . $index;
                $is_first = $index === 0;
              ?>
                <div class="accordion-item <?php echo $is_first ? 'active' : ''; ?>">
                  <div class="accordion-header">
                    <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>" type="button"
                      data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                      aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($collapse_id); ?>">
                      <?php echo esc_html($title); ?>
                    </button>
                  </div>
                  <div id="<?php echo esc_attr($collapse_id); ?>" class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>"
                    data-bs-parent="#achievements-accordion">
                    <div class="accordion-body">
                      <p><?php echo esc_html($content); ?></p>
                      <?php if (!empty($button['url'])): ?>
                        <div class="btn-wrapper">
                          <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-outline-primary text-uppercase" <?php echo $button['target'] ? 'target="_blank"' : ''; ?>>
                            <?php echo esc_html($button['title']); ?>
                          </a>
                        </div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
