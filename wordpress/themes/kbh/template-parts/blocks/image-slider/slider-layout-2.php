<section class="explore-kbh explore-kbh__alt <?php the_field('section_padding'); ?>">
  <div class="container P-0">
    <div class="row">
      <div class="content-block">
        <div class="content-block__inner">
          <?php if ($sub_heading = get_field('sub_heading')): ?>
            <span class="heading-label"><?php echo esc_html($sub_heading); ?></span>
          <?php endif; ?>

          <?php if ($heading = get_field('heading')): ?>
            <h3 class="text-dark font-bold mb-4 pb-2"><?php echo esc_html($heading); ?></h3>
          <?php endif; ?>

          <?php if ($description = get_field('description')): ?>
            <p class="copy-lg text-dark font-light"><?php echo esc_html($description); ?></p>
          <?php endif; ?>

          <?php if (have_rows('slider') && count(get_field('slider')) > 1): ?>
            <div class="swiper-pagination"></div>
          <?php endif; ?>
        </div>
      </div>

      <?php if (have_rows('slider')): ?>
        <div class="explore-kbh__swiper-block">
          <div class="swiper">
            <div class="swiper-wrapper">
              <?php while (have_rows('slider')): the_row(); 
                $image_id = get_sub_field('image');
                $title = get_sub_field('title');
                $content = get_sub_field('content');
                $button = get_sub_field('button');
              ?>
              <div class="swiper-slide">
                <div class="swiper-slide__inner">
                  <div class="image-wrapper">
                    <div class="image-ratio image-ratio--square">
                       <?php echo wp_get_attachment_image($image_id, 'full', false, ['alt' => esc_attr($title)]); ?>
                    </div>
                    <div class="image-caption">
                      <div class="caption-title">
                        <?php if ($title): ?>
                          <h6 class="text-white font-bold"><?php echo esc_html($title); ?></h6>
                        <?php endif; ?>
                      </div>
                      <div class="caption-text-wrapper">
                        <?php if ($content): ?>
                          <p class="text-white"><?php echo $content; ?></p>
                        <?php endif; ?>
                        <?php if (!empty($button['title']) && !empty($button['url'])): ?>
                          <div class="caption-btn">
                            <a 
                              href="<?php echo esc_url($button['url']); ?>" 
                              class="btn btn-primary"
                              <?php echo !empty($button['target']) && $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                            >
                              <?php echo esc_html($button['title']); ?>
                            </a>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            </div>

            <?php if (count(get_field('slider')) > 1): ?>
              <div class="swiper-pagination"></div>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
