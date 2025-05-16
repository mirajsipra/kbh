<?php 
$sponsors = get_field('events_single_sponsors', 'option'); 
?>

<?php if (!empty($sponsors)) : ?>
<section class="our-sponsors bg-dark">
  <div class="container">
    <div class="title-block">
      <h6 class="text-white"><?php echo esc_html__('Our Sponsors', 'kbh'); ?></h6>
    </div>
    <div class="row">
      <?php foreach ($sponsors as $sponsor) : ?>
        <?php if ($sponsor) : ?>
          <div class="col-lg-3 py-3">
            <div class="our-sponsors__block">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <?php echo wp_get_attachment_image($sponsor, 'full'); ?>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
