<?php
$blockRootClasses = 'block-persons';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';

$contact_info = get_field('contact_info'); // Repeater field
?>

<?php if ($contact_info): ?>
<section class="contact-us">
  <div class="container">
    <div class="row gy-5">
      <?php foreach ($contact_info as $info): ?>
        <div class="col-md-12 col-lg-12">
          <div class="form-block">
            <?php if (!empty($info['heading'])): ?>
              <h6 class="text-dark font-demi mb-3"><?php echo esc_html($info['heading']); ?></h6>
            <?php endif; ?>

            <?php if ($info['info_type'] === 'form' && !empty($info['contact_form'])): ?>
              <div class="contact-us__form">
                <?php echo do_shortcode('[contact-form-7 id="' . esc_attr($info['contact_form']) . '"]'); ?>
              </div>
            <?php elseif ($info['info_type'] === 'description' && !empty($info['description'])): ?>
              <p class="text-light"><?php echo esc_html($info['description']); ?></p>
              <?php if (!empty($info['button']) && !empty($info['button']['url'])): ?>
              <div class="btn-wrapper mt-3">
                <a href="<?php echo esc_url($info['button']['url']); ?>"
                   class="btn btn-dark"
                   <?php if (!empty($info['button']['target'])) echo 'target="_blank"'; ?>>
                   <?php echo esc_html($info['button']['title']); ?>
                </a>
              </div>
            <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
