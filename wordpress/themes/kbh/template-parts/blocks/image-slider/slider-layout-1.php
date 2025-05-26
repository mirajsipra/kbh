<section class="explore-kbh bg-dusty-blue <?php the_field('section_padding'); ?>" id="exploreKBH">
  <div class="container">
    <div class="row g-0">
      <div class="content-block">
        <div class="content-block__inner">
          <?php if ($heading = get_field('heading')): ?>
            <h3 class="text-white"><?php echo esc_html($heading); ?></h3>
          <?php endif; ?>

          <?php if ($description = get_field('description')): ?>
            <p class="copy-lg text-white"><?php echo esc_html($description); ?></p>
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
                          <p class="text-white font-bold"><?php echo esc_html($title); ?></p>
                        <?php endif; ?>
                      </div>
                      <div class="caption-text-wrapper">
                        <?php if (!empty($button['url']) && !empty($button['title'])): ?>
                          <div class="caption-btn">
                            <a href="<?php echo esc_url($button['url']); ?>" 
                               class="btn btn-primary"
                               <?php if (!empty($button['target']) && $button['target'] === '_blank') echo 'target="_blank" rel="noopener noreferrer"'; ?>>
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
