<?php
$blockRootClasses = 'block-accordions';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$description = get_field('description');
?>

<section class="accordions">
<div class="container">
    <div class="programs-accordions">
        <div class="text-wrapper text-center">
          <?php if ($sub_heading): ?>
            <h6> <?php echo esc_html($sub_heading); ?></h6>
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
</div>
</section>


      <?php require get_template_directory() . '/inc/block-end.php'; ?>