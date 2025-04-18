<?php
$blockRootClasses = 'block-hero';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$heading = get_field('heading');
$description = get_field('description');
$hide_button = get_field('hide_button');
$source_type = get_field('type');
$video_type = get_field('video_type');
$image = get_field('image');
$video_url = get_field('url');
$upload_video = get_field('upload_video');
$content_color = get_field('content_color');
$content_aligment = get_field('content_aligment');
$navigation_possition = (get_field('show_navigation_on_top')) ? 'has-navigation' : '' ;

?>

<section class="hero">
  <div class="hero-media">
  <?php
    if ($source_type === 'video' && $video_type && ($video_type === 'upload' ? $upload_video : $video_url)) {
        $src = $video_type === 'upload' ? $upload_video : $video_url;
        echo '<video playsinline webkit-playsinline loop muted autoplay src="' . esc_url($src) . '"></video>';
    } elseif ($source_type === 'image' && $image) {
        echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
    }
  ?>
  </div>
  <div class="hero-caption <?php echo $navigation_possition; ?>">
    <div class="container">
      <?php
      if (have_rows('navigation')) {
        echo '<div class="hero-navigation"><ul class="list-reset">';
        while (have_rows('navigation')) {
          the_row();

          $link = get_sub_field('link');
          $active = (get_sub_field('active')) ? 'active' : '' ;

          if ($link) {
            $target = ($link['target']) ? 'target="_blank"' : '' ;
            echo '<li><a href="' . $link['url'] . ' ' . $target . '" class="nav-link ' . $active . '">' . $link['title'] . '</a></li>';
          }
        }
        echo '</ul></div>';
      } 
      ?>
       
      <div class="content-block <?php echo $content_color . ' ' . $content_aligment; ?>">
        <?php
          if ($heading) {
            echo '<h1 class="mb-lg-5 mb-4">' . $heading . '</h1>';
          }
          if ($description) {
            echo '<p class="copy-lg mb-lg-5 mb-4">' . $description . '</hp>';
          }
        ?>

      <?php if (!$hide_button) : ?>
        <div class="cta-wrapper">
          <a href="#" class="text-primary">Explore
            <span class="icon-wrap">
             <?php get_template_part('template-parts/svgs/svg-icon','arrow-down'); ?>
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
