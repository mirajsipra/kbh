<?php 
$single      = get_field('events_single', 'option');
$sub_title_p = $single['sub_title_p'] ?? '';
$title_p     = $single['title_p'] ?? '';
$description_p = $single['description_p'] ?? '';
$image_1     = $single['image_1'] ?? '';
$image_2     = $single['image_2'] ?? '';
$image_3     = $single['image_3'] ?? '';

$start_date   = get_field('start_date');
$end_date     = get_field('end_date');
$location     = get_field('location');
$register_url = get_field('register_url');
?>

<section class="sponsorship bg-dark-skin">
  <div class="container">
    <div class="row gx-5 gy-4">
      
      <div class="col-lg-5">
        <div class="sponsorship__text-block mb-5 pb-5">
          <?php if ($sub_title_p): ?>
            <span class="heading-label"><?php echo esc_html($sub_title_p); ?></span>
          <?php endif; ?>

          <?php if ($title_p): ?>
            <h3 class="text-dark"><?php echo esc_html($title_p); ?></h3>
          <?php endif; ?>

          <?php if ($description_p): ?>
            <p class="text-dark"><?php echo esc_html($description_p); ?></p>
          <?php endif; ?>
        </div>

        <?php if ($image_1): ?>
          <div class="sponsorship__gallery-image gallery-image-1">
            <div class="image-ratio image-ratio--square">
              <?php echo wp_get_attachment_image($image_1, 'full'); ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="col-lg-7">
        <div class="images-group">
          <?php if ($image_2): ?>
            <div class="sponsorship__gallery-image gallery-image-2">
              <div class="image-ratio image-ratio--square">
                <?php echo wp_get_attachment_image($image_2, 'full'); ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($image_3): ?>
            <div class="sponsorship__gallery-image gallery-image-3">
              <div class="image-ratio image-ratio--square">
                <?php echo wp_get_attachment_image($image_3, 'full'); ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>

    <div class="reservation text-center">
      <h3 class="text-dark">Attend the <?php the_title(); ?></h3>
      <ul class="list-reset">
        <?php if ($start_date): ?>
          <li>
            <p class="font-bold">
              <?php echo esc_html(get_formatted_event_date($start_date, $end_date)); ?>
            </p>
          </li>
        <?php endif; ?>

        <?php if ($location): ?>
          <li>
            <p class="font-medium"><?php echo esc_html($location); ?></p>
          </li>
        <?php endif; ?>
      </ul>

      <?php if (!empty($register_url)): ?>
        <div class="btn-wrapper">
          <a href="<?php echo esc_url($register_url); ?>" class="btn btn-outline-primary text-uppercase">
            <?php echo esc_html__('Register', 'kbh'); ?>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
