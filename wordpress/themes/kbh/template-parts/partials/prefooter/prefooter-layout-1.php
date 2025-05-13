<?php
$padding = (get_field('padding_top')) ? 'increase-padding' : '' ;
?>
<section class="our-newsletter <?php echo $padding; ?>">
  <div class="container">
    <div class="our-newsletter__inner">
      <?php if( $title = get_field('title', 'option')): ?>
      <div class="title-block">
        <div class="icon-wrapper">
         <?php get_template_part('template-parts/svgs/svg-icon', 'sunbrust-v2'); ?>
        </div>
        <h2><?php echo $title; ?></h2>
      </div>
      <?php endif; ?>
      <?php if ($newsletter = get_field('select_newsletter', 'option')) : ?>
      <div class="newsletter">
        <p class="copy-xl"><?php echo get_field('newsletter_heading', 'option'); ?></p>
        <div class="newsletter-form">
         <?php echo do_shortcode('[contact-form-7 id="' . $newsletter . '"]'); ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>