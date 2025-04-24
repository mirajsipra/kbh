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
              <div class="accordion-header d-flex align-items-center justify-content-between">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionOne" aria-expanded="false"
                  aria-controls="coursesAccordionOne">
                    Real Estate Law
                  </button>
                  <a type="button" class="btn btn-reset btn--modal" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <line x1="6.65" y1="13.2998" x2="6.65" y2="-0.000195488" stroke="#122A3C" stroke-width="0.7"/>
                      <line x1="3.0598e-08" y1="6.65" x2="14" y2="6.65" stroke="#122A3C" stroke-width="0.7"/>
                    </svg>
                  </a>
              </div>
              <div id="coursesAccordionOne" class="accordion-collapse collapse" data-bs-parent="#requiredCourses">
                <div class="accordion-body">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/curriculum-accordions--image.png" alt="">

                  </div>
                </div>
              </div>
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-cream">
              <div class="modal-header">
                <a href="#" class="btn btn-outline-slate-blue text-uppercase" data-bs-dismiss="modal">BACK TO ALL Curriculum</a>
                <a href="#" class="btn btn-next " data-person-id="476" data-block-id="person_block_6808eb320d798">
                  NEXT
                  <div class="icon-wrapper adjust-icon">
                    <svg xmlns=" http://www.w3.org/2000/svg" width="15" height="8" viewBox="0 0 15 8" fill="none">
                      <path d="M14.3536 4.35355C14.5488 4.15829 14.5488 3.84171 14.3536 3.64645L11.1716 0.464466C10.9763 0.269204 10.6597 0.269204 10.4645 0.464466C10.2692 0.659728 10.2692 0.976311 10.4645 1.17157L13.2929 4L10.4645 6.82843C10.2692 7.02369 10.2692 7.34027 10.4645 7.53553C10.6597 7.7308 10.9763 7.7308 11.1716 7.53553L14.3536 4.35355ZM0 4.5H14V3.5H0L0 4.5Z" fill="currentColor"></path>
                    </svg>   
                  </div>
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="content-block">
                  <h3>Real Estate Law</h3>
                  <span class="heading-label">Required Summer Course</span>
                  <p class="text-dark">This course covers key real estate laws, including property rights, contracts, mortgages, easements, brokers, and foreclosure. Students will explore how these legal principles impact property transactions and ownership.</p>
                </div>
              </div> <!-- modal-body -->
            </div>
          </div>
        </div>
            <div class="accordion-item">
              <div class="accordion-header">
                <button class="accordion-button bg-transparent text-dark collapsed" type="button"
                  data-bs-toggle="collapse" data-bs-target="#coursesAccordionTwo" aria-expanded="false"
                  aria-controls="coursesAccordionTwo"><span>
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
                  aria-controls="coursesAccordionThree"><span>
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
                  aria-controls="coursesAccordionFour"><span>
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
                  aria-controls="coursesAccordionFive"><span>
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
                  aria-controls="remainingCoursesAccordionOne"><span>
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
                  aria-controls="remainingCoursesAccordionTwo"><span>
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
                  aria-controls="remainingCoursesAccordionThree"><span>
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
                  aria-controls="remainingCoursesAccordionFour"><span>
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
                  aria-controls="remainingCoursesAccordionFive"><span>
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
                  aria-controls="remainingCoursesAccordionSix"><span>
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