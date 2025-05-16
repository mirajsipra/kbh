<?php
$blockRootClasses = 'block-students-stats';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$type = get_field('type');
$sub_heading = get_field('sub_heading');
$description = get_field('description');
?>

<section class="programs bg-dusty-blue">
  <div class="container">
    <!-- Type Accordions -->
    <?php if ($type === 'accordions'): ?>
      <div class="programs-accordions">
        <div class="text-wrapper text-center text-white">
          <?php if ($sub_heading): ?>
            <h6 class="font-bold"> <?php echo esc_html($sub_heading); ?></h6>
          <?php endif; ?>

          <?php if ($description): ?>
            <p class="copy-lg"><?php echo $description; ?></p>
          <?php endif; ?>
        </div>

        <?php if (have_rows('accordions')): ?>
          <div class="accordion-wrapper">
            <div class="accordion" id="programs_accordion">
              <?php
              $index = 0;
              while (have_rows('accordions')):
                the_row();
                $heading = get_sub_field('heading');
                $description = get_sub_field('description');
                $collapse_id = 'collapse_' . $index;
                $is_first = (0 === $index);
                $active = ($is_first) ? ' active' : '';
                // Classes & attributes for “first‑open” logic
                $btn_class = $is_first ? 'accordion-button' : 'accordion-button collapsed';
                $aria_expanded = $is_first ? 'true' : 'false';
                $body_class = $is_first ? 'accordion-collapse collapse show' : 'accordion-collapse collapse';
                ?>
                <div class="accordion-item <?php echo esc_attr($active); ?>">
                  <h2 class="accordion-header" id="heading_<?php echo esc_attr($index); ?>">
                    <button class="<?php echo esc_attr($btn_class); ?>" type="button" data-bs-toggle="collapse"
                      data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                      aria-expanded="<?php echo esc_attr($aria_expanded); ?>"
                      aria-controls="<?php echo esc_attr($collapse_id); ?>">
                      <?php echo esc_html($heading); ?>
                    </button>
                  </h2>

                  <div id="<?php echo esc_attr($collapse_id); ?>" class="<?php echo esc_attr($body_class); ?>"
                    aria-labelledby="heading_<?php echo esc_attr($index); ?>" data-bs-parent="#programs_accordion">
                    <div class="accordion-body">
                      <p><?php echo esc_html($description); ?></p>
                    </div>
                  </div>
                </div>
                <?php
                $index++;
              endwhile;
              ?>
            </div>
          </div>
        <?php endif; ?>

      </div>
    <?php endif; ?>

    <?php if ($type === 'content-with-image'): ?>
      <!-- Type Content With Image -->
       <?php
       $group = get_field('content_with_image');
        $sub_heading      = $group['sub_heading'];
        $heading          = $group['heading'];
        $description      = $group['description'];
        $list             = $group['list'];
        $button           = $group['button'];
        $image            = $group['image'];
        $list            = $group['list'];
        ?>
      <div class="programs-content-with-image">
        <div class="row flex-lg-row-reverse">
          <div class="col-lg-6">
            <div class="image-wrapper">
              
              <?php if (!empty($image)): ?>
                 <div class="image-ratio image-ratio--square">
              <?php echo wp_get_attachment_image($image , 'full', false, ['alt' => $heading]); ?>
              </div>
            <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="content-block text-white">
                <?php if (!empty($sub_heading)): ?>
                <p class="d-block copy-sm text-white mb-4 pb-2"><?php echo esc_html($sub_heading); ?></span>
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
    <?php endif; ?>

    <?php if ($type === 'content'): ?>
      <!-- Type Content -->
      <div class="programs-content">
  <?php if (have_rows('content')) : ?>
    <?php while (have_rows('content')) : the_row(); 
      $heading = get_sub_field('heading');
      $content_heading_1 = get_sub_field('content_heading_1');
      $content_heading_2 = get_sub_field('content_heading_2');
      $content_block_1 = get_sub_field('content_block_1');
      $content_block_2 = get_sub_field('content_block_2');
    ?>
      <div class="programs-content__wrapper text-white">
        <?php if ($heading) : ?>
          <h6 class="font-demi"><?php echo esc_html($heading); ?></h6>
        <?php endif; ?>

        <div class="row">
          <div class="col-md-6">
            <div class="content-field">
              <?php if ($content_heading_1) : ?>
                <h6 class="font-demi"><?php echo esc_html($content_heading_1); ?></h6>
              <?php endif; ?>
              <?php if ($content_block_1) : ?>
                <p class="copy-lg"><?php echo $content_block_1; ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-6">
            <div class="content-field">
              <?php if ($content_heading_2) : ?>
                <h6 class="font-demi"><?php echo esc_html($content_heading_2); ?></h6>
              <?php endif; ?>
              <?php if ($content_block_2) : ?>
                <p class="copy-lg"><?php echo $content_block_2; ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>

    <?php endif; ?>
  </div>
</section>
<?php require get_template_directory() . '/inc/block-end.php'; ?>