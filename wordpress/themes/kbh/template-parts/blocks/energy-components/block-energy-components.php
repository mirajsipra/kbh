<?php
$blockRootClasses = 'block-students-stats';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button'); 
$background_color = get_field('background_color'); 
 
?>
<section class="curriculum bg-dark-skin">
  <div class="container">
    <div class="title-block">
      <span class="heading-label text-dusty-blue">
        The Curriculum
      </span>
      <h3 class="text-dark">Core Components of the Energy Management Minor</h3>
      <p class="text-dark">The Energy Management Minor (EMM) has several components that students are required to take,
        along with
        customizable course selections.</p>
    </div>

    <div class="curriculum__all-courses">
      <div class="row gy-4">
        <div class="col-lg-8">
          <div class="courses-summary">
            <p class="copy-sm">Required Summer Courses:</p>
          </div>
          <div class="accordion" id="requiredCourses">
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionOne" aria-expanded="false"
                  aria-controls="coursesAccordionOne">
                  Real Estate Law
                </button>
              </div>
              <div id="coursesAccordionOne" class="accordion-collapse collapse" data-bs-parent="#requiredCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">

                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionTwo" aria-expanded="false"
                  aria-controls="coursesAccordionTwo">
                  Energy Law & Policy
                </button>
              </div>
              <div id="coursesAccordionTwo" class="accordion-collapse collapse" data-bs-parent="#requiredCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionThree" aria-expanded="false"
                  aria-controls="coursesAccordionThree">
                  Electricity Markets / Systems
                </button>
              </div>
              <div id="coursesAccordionThree" class="accordion-collapse collapse" data-bs-parent="#requiredCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">

                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionFour" aria-expanded="false"
                  aria-controls="coursesAccordionFour">
                  Energy Strategy
                </button>
              </div>
              <div id="coursesAccordionFour" class="accordion-collapse collapse" data-bs-parent="#requiredCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionFive" aria-expanded="false"
                  aria-controls="coursesAccordionFive">
                  Summer Treks & Field Trips
                </button>
              </div>
              <div id="coursesAccordionFive" class="accordion-collapse collapse" data-bs-parent="#requiredCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="courses-summary remaining-courses-summary">
            <p class="copy-sm">Remaining Courses (Pick 2):</p>
          </div>
          <div class="accordion remaining-courses-accordion" id="remainingCourses">
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#remainingCoursesAccordionOne" aria-expanded="false"
                  aria-controls="remainingCoursesAccordionOne">
                  Valuation of Natural Resources
                </button>
              </div>
              <div id="remainingCoursesAccordionOne" class="accordion-collapse collapse" data-bs-parent="#remainingCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">

                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#remainingCoursesAccordionTwo" aria-expanded="false"
                  aria-controls="remainingCoursesAccordionTwo">
                  Oil, Gas and Mineral Law 
                </button>
              </div>
              <div id="remainingCoursesAccordionTwo" class="accordion-collapse collapse" data-bs-parent="#remainingCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#remainingCoursesAccordionThree" aria-expanded="false"
                  aria-controls="remainingCoursesAccordionThree">
                  Non-Technical Exploration & Production
                </button>
              </div>
              <div id="remainingCoursesAccordionThree" class="accordion-collapse collapse" data-bs-parent="#remainingCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">

                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#remainingCoursesAccordionFour" aria-expanded="false"
                  aria-controls="remainingCoursesAccordionFour">
                  Energy Technology & Policy
                </button>
              </div>
              <div id="remainingCoursesAccordionFour" class="accordion-collapse collapse" data-bs-parent="#remainingCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#remainingCoursesAccordionFive" aria-expanded="false"
                  aria-controls="remainingCoursesAccordionFive">
                  Physical Geology
                </button>
              </div>
              <div id="remainingCoursesAccordionFive" class="accordion-collapse collapse" data-bs-parent="#remainingCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#remainingCoursesAccordionSix" aria-expanded="false"
                  aria-controls="remainingCoursesAccordionSix">
                  Physical Geology
                </button>
              </div>
              <div id="remainingCoursesAccordionSix" class="accordion-collapse collapse" data-bs-parent="#remainingCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>