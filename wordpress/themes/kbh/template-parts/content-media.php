<?php
/**
 * Template part for displaying single media posts.
 *
 * @package kbh
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('pt-0'); ?> role="article" itemscope itemtype="https://schema.org/Article">
  <section class="generic-content">
    <div class="container-fluid">
      <nav class="btn-wrapper breadcrumb" aria-label="Breadcrumb">
        <a href="/media" class="btn text-uppercase text-dark">
          <?php get_template_part('template-parts/svgs/svg-icon-arrow', 'left'); ?>
          <?php esc_html_e('Back to All Media', 'kbh'); ?>
        </a>
      </nav>

      <?php
        $video_type = get_field('video_type'); 
        $upload_video = get_field('upload_video'); 
        $youtube_video_url = get_field('youtube_video_url'); 
      ?>

      <div class="media-wrapper">
        <div class="image-ratio image-ratio--16-9">
          <?php if ($video_type === 'upload' && $upload_video) : ?>
            <video autoplay playsinline muted controls class="w-100" preload="metadata">
              <source src="<?php echo esc_url($upload_video); ?>" type="video/mp4">
              <?php esc_html_e('Your browser does not support the video tag.', 'kbh'); ?>
            </video>
          <?php elseif ($video_type === 'youtube' && $youtube_video_url) : ?>
            <iframe 
              src="https://www.youtube.com/embed/<?php echo esc_attr(get_youtube_id($youtube_video_url)); ?>" 
              title="<?php esc_attr_e('YouTube video', 'kbh'); ?>" 
              frameborder="0" 
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
              allowfullscreen>
            </iframe>
          <?php elseif (has_post_thumbnail()) : ?>
            <?php
              the_post_thumbnail('full', [
                'alt' => get_the_title(),
                'class' => 'img-fluid',
                'loading' => 'lazy',
                'decoding' => 'async',
              ]);
            ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="generic-content__inner">
      <header class="title-block">
        <h1 class="text-black font-demi" itemprop="headline"><?php the_title(); ?></h1>
        <div class="text-with-link">
          <p class="text-black"><?php echo esc_html(strip_tags(get_the_excerpt())); ?></p>
          <div class="btn-wrapper">
            <button class="btn btn-primary" id="shareMediaBtn" aria-label="<?php esc_attr_e('Share this article', 'kbh'); ?>">
              <?php esc_html_e('Share Article', 'kbh'); ?>
            </button>
          </div>
          <div id="shareOptions" style="display: none;">
            <ul>
              <li><a href="#" id="shareFacebook"
                  target="_blank"><?php get_template_part('template-parts/svgs/svg-icon', 'facebook'); ?></a></li>
              <li><a href="#" id="shareLinkedIn"
                  target="_blank"><?php get_template_part('template-parts/svgs/svg-icon', 'linkedin-share'); ?></a></li>
              <li><a href="#" id="shareWhatsApp"
                  target="_blank"><?php get_template_part('template-parts/svgs/svg-icon', 'whatsapp'); ?></a></li>
              <li><a href="#" id="shareEmail"
                  target="_blank"><?php get_template_part('template-parts/svgs/svg-icon', 'email-share'); ?></a></li>
            </ul>
          </div>
        </div>
      </header>

      <div class="media-content-detail" itemprop="articleBody">
        <?php the_content(); ?>
      </div>

      <?php
        $call_to_action = get_field('media_archive_call_to_action', 'option');
        if (!empty($call_to_action)) :
          $title = $call_to_action['title'];
          $button = $call_to_action['button'];
      ?>
        <aside class="generic-CTA" aria-label="<?php esc_attr_e('Call to Action', 'kbh'); ?>">
          <div class="generic-CTA__inner">
            <?php if ($title) : ?>
              <h3 class="text-black font-demi"><?php echo esc_html($title); ?></h3>
            <?php endif; ?>

            <?php if ($button) :
              $target_attr = $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : '';
            ?>
              <div class="cta-btn-wrapper text-center">
                <a 
                  href="<?php echo esc_url($button['url']); ?>" 
                  class="text-uppercase btn btn-primary" 
                  <?php echo $target_attr; ?>
                >
                  <?php echo esc_html($button['title']); ?>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </aside>
      <?php endif; ?>
    </div>
  </section>
</article>
