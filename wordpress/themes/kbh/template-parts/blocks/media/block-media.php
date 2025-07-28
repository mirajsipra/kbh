<?php
$blockRootClasses = 'block-media';
if (!empty($block['align'])) $blockRootClasses .= ' align' . $block['align'];

require get_template_directory() . '/inc/block-start.php';

$section_class   = get_field('section_class');
$hide_media      = get_field('hide_media');
$hide_video      = get_field('hide_video');
$grid_item       = get_field('grid_item');
$media_per_page  = get_field('media_per_page') ?: '-1';
$source_type     = get_field('source_type');
$featured_media  = get_field('featured_media');
$featured_video  = get_field('featudred_video');
$poster_image    = get_field('poster_image');
$sub_heading     = get_field('sub_heading');
$heading         = get_field('heading');
$button          = get_field('button');
$media = [];

if ($source_type === 'custom' && have_rows('select_media')) {
    while (have_rows('select_media')) {
        the_row();
        $media_item = get_sub_field('media');
        if ($media_item) $media[] = $media_item;
    }
} elseif (in_array($source_type, ['all', 'by-types'])) {
    $args = [
        'post_type'      => 'media',
        'posts_per_page' => $media_per_page,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post__not_in'   => [$featured_media],
    ];
    if ($source_type === 'by-types' && $types = get_field('media_types')) {
        $args['tax_query'] = [[
            'taxonomy' => 'media_types',
            'field'    => 'term_id',
            'terms'    => $types,
        ]];
    }
    $media_query = new WP_Query($args);
    while ($media_query->have_posts()) {
        $media_query->the_post();
        $media[] = get_the_ID();
    }
    wp_reset_postdata();
}
?>

<section class="our-legacy bg-dark-skin <?php echo esc_attr($section_class); ?>">
  <div class="container">
    <div class="our-legacy__inner">

      <?php if ($sub_heading || $heading || $button): ?>
        <div class="title-block text-center">
          <?php if ($sub_heading): ?><span class="heading-label mb-0"><?php echo esc_html($sub_heading); ?></span><?php endif; ?>
          <?php if ($heading): ?><h3 class="text-dark font-bold"><?php echo esc_html($heading); ?></h3><?php endif; ?>
          <?php if ($button): ?>
            <div class="btn-wrapper mt-4">
              <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-md btn-outline-primary text-uppercase" <?php echo $button['target'] ? 'target="_blank"' : ''; ?>>
                <?php echo esc_html($button['title']); ?>
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="legacy__main-block">

        <?php if (!$hide_video && $featured_video): ?>
          <div class="video-block">
            <div class="media-wrapper image-ratio image-ratio--square">
              <video poster="<?php echo esc_url($poster_image); ?>" src="<?php echo esc_url($featured_video); ?>" controls playsinline muted loop></video>
            </div>
            <div class="video-caption">
              <a href="#" class="btn btn-outline-white text-uppercase">
                <div class="icon-wrapper adjust-icon"><?php get_template_part('template-parts/svgs/svg-icon', 'video-play'); ?></div>
                <?php _e('PLAY VIDEO', 'kbh'); ?>
              </a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!$hide_media && $featured_media): ?>
          <?php
            $internal_link = get_permalink($featured_media);
            $external_link = get_field('external_link', $featured_media);
            $permalink     = $external_link ?: $internal_link;
            $is_external   = !empty($external_link);
            $terms         = get_the_terms($featured_media, 'media_types');
            $first_term    = (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;
            $button_labels = ['video' => 'WATCH VIDEO', 'podcast' => 'VIEW EPISODE', 'article' => 'READ ARTICLE'];
            $button_text   = $button_labels[$first_term->slug] ?? 'READ MORE';
          ?>
          <div class="media__tabs-block">
            <div class="tab-content">
              <div class="media__cards-block">
                <div class="image-with-content bg-dark">
                  <div class="row g-0">
                    <div class="col-md-6">
                      <div class="content-block">
                        <?php if ($first_term): ?><div class="card-label"><?php echo esc_html($first_term->name); ?></div><?php endif; ?>
                        <div class="text-wrapper">
                          <h3 class="text-white mb-2"><?php echo esc_html(get_the_title($featured_media)); ?></h3>
                          <p><?php echo wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $featured_media)), 80); ?></p>
                          <div class="btn-wrapper">
                            <a href="<?php echo esc_url($permalink); ?>" class="btn btn-primary text-uppercase" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                              <?php echo esc_html($button_text); ?>
                              <span class="icon-wrap"><?php get_template_part('template-parts/svgs/svg-icon', 'arrow-right-small'); ?></span>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php if (has_post_thumbnail($featured_media)): ?>
                      <div class="col-md-6">
                        <div class="image-block">
                          <div class="image-wrapper">
                            <?php echo wp_get_attachment_image(get_post_thumbnail_id($featured_media), 'full', false, ['class' => 'full', 'alt' => get_the_title($featured_media)]); ?>
                          </div>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!$hide_media && !empty($media)): ?>
          <div class="legacy__cards-block">
            <div class="row gy-4">
              <?php foreach ($media as $post_id):
                $thumbnail     = get_the_post_thumbnail_url($post_id, 'full');
                $title         = get_the_title($post_id);
                $excerpt       = get_the_excerpt($post_id);
                $internal_link = get_permalink($post_id);
                $external_link = get_field('external_link', $post_id);
                $permalink     = $external_link ?: $internal_link;
                $is_external   = !empty($external_link);
                $terms         = get_the_terms($post_id, 'media_types');
                $first_term    = (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;
                $button_labels = ['video' => 'WATCH VIDEO', 'podcast' => 'VIEW EPISODE', 'article' => 'READ ARTICLE'];
                $button_text   = $button_labels[$first_term->slug] ?? 'READ MORE';
              ?>
              <div class="<?php echo esc_attr($grid_item); ?>">
                <div class="events-card">
                  <div class="events-card__inner">
                    <a href="<?php echo esc_url($permalink); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                      <div class="card__image pos-rel">
                        <div class="image-ratio image-ratio--square">
                          <?php if ($thumbnail): ?>
                            <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($title); ?>">
                          <?php endif; ?>
                        </div>
                        <?php if ($first_term): ?>
                          <div class="card-label"><p><?php echo esc_html($first_term->name); ?></p></div>
                        <?php endif; ?>
                      </div>
                    </a>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6 class="text-dark font-normal"><?php echo esc_html($title); ?></h6>
                        <p><?php echo esc_html($excerpt); ?></p>
                        <div class="btn-wrapper mt-auto">
                          <a href="<?php echo esc_url($permalink); ?>" class="text-uppercase" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html($button_text); ?>
                            <span class="icon-wrap adjust-icon ms-2">
                              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9" fill="none">
                                <path d="M9.35355 4.79301C9.54882 4.59774 9.54882 4.28116 9.35355 4.0859L6.17157 0.903919C5.97631 0.708657 5.65973 0.708657 5.46447 0.903919C5.2692 1.09918 5.2692 1.41576 5.46447 1.61103L8.29289 4.43945L5.46447 7.26788C5.2692 7.46314 5.2692 7.77972 5.46447 7.97499C5.65973 8.17025 5.97631 8.17025 6.17157 7.97499L9.35355 4.79301ZM0 4.43945L0 4.93945H9V4.43945V3.93945H0L0 4.43945Z" fill="currentColor"/>
                              </svg>
                            </span>
                          </a>
                        </div>
                      </div>
                    </div>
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

<?php require get_template_directory() . '/inc/block-end.php'; ?>