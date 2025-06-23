<?php
$blockRootClasses = 'block-hero';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$show_content = get_field('show_content');
$heading = get_field('heading');
$description = get_field('description');
$show_button = get_field('show_button');
$show_mobile_menu = get_field('show_mobile_menu');

$source_type = get_field('type');
$video_type = get_field('video_type');
$image = get_field('image');
$video_url = get_field('url');
$upload_video = get_field('upload_video');
$content_color = get_field('content_color');
$content_aligment = get_field('content_aligment');
$navigation_possition = (get_field('show_navigation_on_top')) ? 'has-navigation' : '';
$has_video = ($source_type == 'video') ? 'has-video' : '';

?>

<section class="hero">
  <div class="hero-media <?php echo esc_attr($has_video); ?>">
    <?php
    if ($source_type === 'video' && $video_type && ($video_type === 'upload' ? $upload_video : $video_url)) {
      $src = $video_type === 'upload' ? $upload_video : $video_url;
      echo '<video playsinline webkit-playsinline loop muted autoplay src="' . esc_url($src) . '"></video>';
    } elseif ($source_type === 'image' && $image) {
      $alt_text = $heading ? $heading : get_the_title();
      echo wp_get_attachment_image($image, 'full', false, ['alt' => esc_attr($alt_text)]);
    }
    ?>
  </div>

  <div class="hero-caption <?php echo $navigation_possition; ?>">
    <div class="container">
      <div class="content-block <?php echo $content_color . ' ' . $content_aligment; ?>">
        <?php
        if ($show_content) {
          if ($heading) {
            echo '<h1 class="mb-lg-5 mb-4">' . $heading . '</h1>';
          }
          if ($description) {
            echo '<p class="copy-lg mb-lg-5 mb-4">' . $description . '</hp>';
          }
        }


        $select_menu = get_field('select_menu');
        $mobile_menu = get_field('mobile_menu');
        $current_url = home_url(add_query_arg([], $_SERVER['REQUEST_URI']));

        if ($show_mobile_menu && $mobile_menu) {

          if ($select_menu) {
            render_custom_menu($select_menu, $current_url, 'hero-navigation d-none d-lg-block');
          }

          render_custom_menu($mobile_menu, $current_url, 'hero-navigation d-lg-none');

        } elseif ($select_menu) {
          render_custom_menu($select_menu, $current_url, 'hero-navigation');
        }

        ?>

        <?php if ($show_button): ?>
          <div class="cta-wrapper">
            <a smooth href="#exploreKBH" class="text-yellow"><?php echo __('Explore', 'kbh'); ?>
              <span class="icon-wrap">
                <?php get_template_part('template-parts/svgs/svg-icon', 'arrow-down'); ?>
              </span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php
require get_template_directory() . '/inc/block-end.php';
?>