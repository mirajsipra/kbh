<?php
$company = get_field('company', get_the_ID());
$location = get_field('location', get_the_ID());
?>

<div class="tab-content__block">


  <div class="row">
    <div class="col-md-6">
      <div class="category-tag">
        <div class="icon-wrapper">
          <?php get_template_part('template-parts/svgs/svg-icon', 'job'); ?>
        </div>
        <?php
        $terms = get_the_terms(get_the_ID(), 'job-type');
        $term_name = $terms && !is_wp_error($terms) ? $terms[0]->name : '';
        ?>
        <span class="font-normal"><?php echo esc_html($term_name); ?></span>
      </div>
      <div class="text-block-wrapper">
        <h6 class="font-bold mb-3"><?php the_title(); ?></h6>
        <?php if ($company): ?>
          <p class="name mb-2"><?php echo esc_html($company); ?></p>
        <?php endif; ?>
        <?php if ($location): ?>
          <p class="designation"><?php echo esc_html($location); ?></p>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-6">
      <div class="cta-wrapper">
        <div class="btn-wrapper">
          <a href="<?php the_permalink(); ?>"
            class="btn btn-outline-primary"><?php _e('VIEW JOB POSTING', 'kbh'); ?></a>
        </div>
      </div>
    </div>
  </div>
</div>