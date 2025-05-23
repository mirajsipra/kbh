<?php
$padding = (get_field('padding_top')) ? 'increase-padding' : '' ;

?>
<section class="our-newsletter our-newsletter__alt <?php echo $padding; ?>">
  <div class="container">
    <div class="our-newsletter__inner">
      <?php get_template_part('template-parts/partials/social-profiles'); ?>
      <?php if ($newsletter = get_field('select_newsletter', 'option')) : ?>
      <div class="newsletter">
        <p class="copy-xl"><?php _e('Join the Newsletter', 'kbh');  ?></p>

        <div class="newsletter-form">
        <?php echo do_shortcode('[contact-form-7 id="' . $newsletter . '"]'); ?>
      </div>
      <?php endif; ?>
      </div>
    </div>
  </div>
</section>