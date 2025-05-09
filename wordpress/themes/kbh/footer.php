<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package kbh
 */

 $show_on_archive_pages = get_field('show_on_archive_pages', 'option');


 $layout = get_field('select_layout'); 
 if ($layout) {
     get_template_part('template-parts/partials/prefooter/prefooter', $layout);
 } else {
  get_template_part('template-parts/partials/prefooter/prefooter', 'layout-2');
 }


$bg_gradiant = 'bg-gradient__alt'; // Default class

if (is_post_type_archive() || is_singular()) {
    $post_type = get_post_type();
    $field = is_singular() 
        ? "{$post_type}_archive_single_hide_footer_gradiant" 
        : "{$post_type}_archive_hide_footer_gradiant";

    if (get_field($field, 'option')) {
        $bg_gradiant = '';
    }
}
?>

<footer class="site-footer bg-gradient <?php echo esc_attr($bg_gradiant); ?>">
  <div class="container">
    <hr class="border-top">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="footer-logo">
          <a href="index.html" class="d-block">
            <?php get_template_part('template-parts/svgs/svg-icon', 'footer-logo'); ?>
          </a>
        </div>
      </div>
      <?php
          $nav_menu = get_field('nav_menu', 'option');
          if ($nav_menu) {
            $footer_menu_items = wp_get_nav_menu_items($nav_menu);
            if ($footer_menu_items) {
              echo '<div class="col-lg-6"><div class="footer-links">';
              echo '<ul class="list-reset d-flex">';
              foreach ($footer_menu_items as $item) {
                echo '<li><a href="' . esc_url($item->url) . '" class="footer-link">' . esc_html($item->title) . '</a></li>';
              }
              echo '</ul>';
              echo '</div></div>';
            }
          }
          ?>
    </div>

    <div class="copyrights-with-links">
      <div class="row align-items-center">
        <?php if( $copyright = get_field('copyright_text', 'option')) : ?>
        <div class="col-lg-6">
          <div class="copyrights-text">
            <p><?php echo $copyright; ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php
          $quick_links = get_field('quick_links', 'option');
          if ($quick_links) {
            $menu_items = wp_get_nav_menu_items($quick_links);
            if ($menu_items) {
              echo '<div class="col-lg-6">';
              echo '<ul class="list-reset d-flex justify-content-start justify-content-lg-end">';
              foreach ($menu_items as $item) {
                echo '<li><a href="' . esc_url($item->url) . '" class="footer-link">' . esc_html($item->title) . '</a></li>';
              }
              echo '</ul>';
              echo '</div>';
            }
          }
          ?>
      </div>
    </div>
  </div>
</footer>
  <?php wp_footer(); ?>
  <?php the_field('code_before_body_ending_tag', 'option'); ?>
</body>
</html>
