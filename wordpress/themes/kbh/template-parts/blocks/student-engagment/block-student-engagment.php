<?php
$tabs = get_field('tabs');
$blockRootClasses = 'block-title-with-description';

if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . esc_attr($block['align']);
}

require get_template_directory() . '/inc/block-start.php';
?>

<?php if ($tabs): ?>
<section class="student-engagement">
  <div class="container">
    <div class="student-engagement__tabs">

      <!-- Tabs Navigation -->
      <ul class="nav nav-pills justify-content-center mb-3" id="engagementTabs" role="tablist">
        <?php foreach ($tabs as $index => $tab): 
          $tab_title = esc_html($tab['tab_title']);
          $is_active = ($index === 0) ? 'active' : '';
        ?>
        <li class="nav-item" role="presentation">
          <button class="nav-link <?php echo $is_active; ?>"
                  id="engagementTab__<?php echo $index + 1; ?>"
                  data-bs-toggle="pill"
                  data-bs-target="#engagementTabContent__<?php echo $index + 1; ?>"
                  type="button" role="tab"
                  aria-controls="engagementTabContent__<?php echo $index + 1; ?>"
                  aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>">
            <?php echo $tab_title; ?>
          </button>
        </li>
        <?php endforeach; ?>
      </ul>

      <!-- Tabs Content -->
      <div class="tab-content" id="engagementTabsContent">
        <?php foreach ($tabs as $index => $tab): 
          $is_active = ($index === 0) ? 'show active' : '';
          $sidebar_links = $tab['sidebar_links'];
          $layout = $tab['layout'];
          $hide_sidebar = $tab['hide_sidebar'];
          $content_cards = $tab['content_card'];

          $full_width_class = $hide_sidebar ? 'col-lg-12' : 'col-lg-9';
          $content_wrapper_class = $hide_sidebar ? 'row' : 'student-engagement-content';
        ?>
        <div class="tab-pane fade <?php echo $is_active; ?>"
             id="engagementTabContent__<?php echo $index + 1; ?>"
             role="tabpanel"
             aria-labelledby="engagementTab__<?php echo $index + 1; ?>"
             tabindex="0">
          
          <div class="row gy-4">

            <!-- Sidebar -->
            <?php if ($sidebar_links): ?>
            <div class="col-lg-3">
              <aside class="side-bar">
                <div class="side-bar__inner">
                  <ul class="list-reset">
                    <?php foreach ($sidebar_links as $i => $link_item): 
                      $link = $link_item['link'];
                      if (!$link) continue;

                      $title = esc_html($link['title']);
                      $url = esc_url($link['url']);
                      $target = !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener noreferrer"' : '';
                      $current_class = ($i === 0) ? 'current-item' : '';
                    ?>
                    <li>
                      <a href="<?php echo $url; ?>"<?php echo $target; ?> class="<?php echo $current_class; ?>" scroll>
                        <?php echo $title; ?>
                      </a>
                    </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </aside>
            </div>
            <?php endif; ?>

            <!-- Content Cards -->
            <div class="<?php echo $full_width_class; ?>">
              <div class="<?php echo $content_wrapper_class; ?>">
                <?php if ($content_cards): ?>
                  <?php foreach ($content_cards as $card_index => $card): ?>
                    <?php get_template_part('template-parts/blocks/student-engagment/card', $layout, ['card' => $card]); ?>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>

          </div>
        </div>
        <?php endforeach; ?>
      </div>

    </div>

    <!-- Back to Top -->
    <div class="back-to-top-wrapper text-center">
      <a href="#" class="back-to-top text-uppercase text-black">
        Back to top
        <?php get_template_part('template-parts/svgs/svg-icon', 'arrow-top'); ?>
      </a>
    </div>

  </div>
</section>
<?php endif; ?>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
