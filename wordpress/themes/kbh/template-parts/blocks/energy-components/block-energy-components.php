<?php
$blockRootClasses = 'block-students-stats';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$courses_selection = get_field('courses_selection');

// Initialize buffers for summer and remaining courses
$summer_courses_html = '';
$remaining_courses_html = '';
$modalIndex = 1;
?>

<section class="curriculum bg-dark-skin">
  <div class="container">
    <div class="title-block">
      <?php if (!empty($sub_heading)) : ?>
        <span class="heading-label text-dusty-blue"><?php echo esc_html($sub_heading); ?></span>
      <?php endif; ?>

      <?php if (!empty($heading)) : ?>
        <h3 class="text-dark"><?php echo esc_html($heading); ?></h3>
      <?php endif; ?>

      <?php if (!empty($description)) : ?>
        <p class="text-dark"><?php echo esc_html($description); ?></p>
      <?php endif; ?>
    </div>

    <div class="curriculum__all-courses">
      <div class="row gy-4">

        <?php
        if ($courses_selection) {
          foreach ($courses_selection as $index => $course) {
            $type = $course['course_type'];
            $title = $course['title'];
            $desc = $course['description'];
            $image_id = $course['image'];
            $image = wp_get_attachment_image($image_id, 'full', false, ['alt' => esc_attr($title)]);
            $parent_id = ($type === 'summer') ? '#requiredCourses' : '#remainingCourses';
            $total_courses = count($courses_selection);
            

            ob_start(); // Start buffering output
            ?>
            <div class="accordion-item">
              <div class="accordion-header d-flex align-items-center justify-content-between">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#course<?php echo $index; ?>" aria-expanded="false"
                  aria-controls="course<?php echo $index; ?>" data-bs-parent="<?php echo $parent_id; ?>">
                  <?php echo esc_html($title); ?>
                </button>
                <a class="btn btn-reset btn--modal" data-bs-toggle="modal" data-bs-target="#modal<?php echo $modalIndex; ?>">
                 <?php get_template_part('template-parts/svgs/svg-icon', 'plus'); ?>
                </a>
              </div>
              <div id="course<?php echo $index; ?>" data-bs-parent="<?php echo $parent_id; ?>" class="accordion-collapse collapse">
                <?php if ($image) : ?>
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <?php echo $image; ?>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Modal -->
         <div class="modal fade course-modal" id="modal<?php echo $modalIndex; ?>" data-index="<?php echo $modalIndex; ?>" tabindex="-1" aria-hidden="true" role="dialog">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-cream">
                  <div class="modal-header">
                    <a href="#" class="btn btn-outline-slate-blue text-uppercase" data-bs-dismiss="modal">BACK TO ALL Curriculum</a>
                    <?php
                        $is_last = ($modalIndex === $total_courses);
                        $next_btn_class = 'btn btn-next-course';
                        if ($is_last) {
                          $next_btn_class .= ' disabled';
                        }
                      ?>
                    <a href="#" 
                        class="<?php echo esc_attr($next_btn_class); ?>" 
                        data-current="<?php echo $modalIndex; ?>">
                        NEXT
                        <div class="icon-wrapper adjust-icon">
                          <?php get_template_part('template-parts/svgs/svg-icon-arrow', 'right'); ?>
                        </div>
                      </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="content-block">
                      <?php if ($title) : ?>
                      <h3><?php echo esc_html($title); ?></h3>
                      <?php endif; ?>
                      <span class="heading-label"><?php echo $type === 'summer' ? 'Required Summer Course' : 'Remaining Course'; ?></span>
                      <?php if($desc) : ?>
                      <div class="text-dark"><?php echo $desc; ?></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php
            $course_html = ob_get_clean();

            if ($type === 'summer') {
              $summer_courses_html .= $course_html;
            } elseif ($type === 'remaining') {
              $remaining_courses_html .= $course_html;
            }

            $modalIndex++;
          }
        }
        ?>

        <!-- Summer Courses Column -->
        <div class="col-lg-6">
          <div class="courses-summary">
            <p class="copy-sm"><?php echo __('Required Summer Courses:', 'kbh'); ?></p>
          </div>
          <div class="accordion" id="requiredCourses">
            <?php echo $summer_courses_html; ?>
          </div>
        </div>

        <!-- Remaining Courses Column -->
        <div class="col-lg-6">
          <div class="courses-summary remaining-courses-summary">
            <p class="copy-sm"><?php echo __('Remaining Courses (Pick 2):', 'kbh'); ?></p>
          </div>
          <div class="accordion remaining-courses-accordion" id="remainingCourses">
            <?php echo $remaining_courses_html; ?>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
