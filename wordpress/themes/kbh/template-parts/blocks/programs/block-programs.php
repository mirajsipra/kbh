<?php
$blockRootClasses = 'block-students-stats';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>

<section class="programs bg-dusty-blue">
  <div class="container">
    <!-- Type Accordions -->
    <div class="programs-accordions">
      <div class="text-wrapper text-center text-white">
        <h6 class="font-bold">
          Energy Industry Nights are open to all students.
        </h6>
        <p class="copy-lg">
          Whether you are exploring career options or looking to expand your
          network in the energy sector, these events offer valuable
          opportunities to connect with the right people.
          <br />
          <br />
          Each Energy Industry Night includes:
        </p>
      </div>
      <div class="accordion-wrapper">
        <div class="accordion" id="programs_accordion">
          <div class="accordion-item">
            <div class="accordion-header">
              <button
                class="accordion-button collapsed"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapse0"
                aria-expanded="false"
                aria-controls="collapse0"
              >
                Panel Discussion
              </button>
            </div>
            <div
              id="collapse0"
              class="accordion-collapse collapse"
              data-bs-parent="#programs_accordion"
            >
              <div class="accordion-body">
                <p>
                  Industry experts discuss career paths and trends specific to
                  different sectors within energy. Panelists share their
                  experiences and insights, offering advice on the skills and
                  opportunities required for success in the field.
                </p>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <button
                class="accordion-button collapsed"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapse1"
                aria-expanded="false"
                aria-controls="collapse1"
              >
                Texas State Treasurer 1990-1993
              </button>
            </div>
            <div
              id="collapse1"
              class="accordion-collapse collapse"
              data-bs-parent="#programs_accordion"
            >
              <div class="accordion-body">
                <p>
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna
                  aliqua.Excepteur sint occaecat cupidatat non proident, sunt in
                  culpa qui officia deserunt mollit anim id est laborum. Ut enim
                  ad minim veniam, quis nostrud exercitation ullamco laboris
                  nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor
                  in reprehenderit in voluptate velit esse cillum dolore eu
                  fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                  proident, sunt in culpa qui officia deserunt mollit anim id
                  est laborum.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Type Content With Image -->
    <div class="programs-content-with-image">
      <div class="row flex-lg-row-reverse">
        <div class="col-lg-6">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
              <img decoding="async" width="483" height="492" src="http://kbh.local/wp-content/uploads/2025/04/oppertunities.png" class="attachment-full size-full" alt="" srcset="
                  http://kbh.local/wp-content/uploads/2025/04/oppertunities.png         483w,
                  http://kbh.local/wp-content/uploads/2025/04/oppertunities-295x300.png">
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-block text-white">
            <span class="d-block copy-sm text-white mb-4 pb-2"
              >Opportunities</span
            >
            <h6 class="mb-2 font-demi">Competition Overview</h6>

            <p>
              The Energy-Finance Case Competition challenges teams of students
              to develop comprehensive solutions to a real-world energy finance
              problem. Participants are asked to analyze financial data,
              consider market dynamics, and propose strategies that address
              current issues in the energy industry—whether it be investment
              opportunities, risk management, or market trends.
              <br />
              <br />
              With a focus on energy finance, the competition has explored
              topics such as:
            </p>
            <ul class="list-reset mt-4">
              <li>Attend exclusive monthly speaker luncheons</li>
              <li>
                Invitation to serve on the Associate Advisory Council for one
                year upon graduation (no donation required for first two years).
                Contingent on student serving on the council for two years and
                attending monthly lunches and the Center’s Symposium
              </li>
              <li>Grow your leadership skills</li>
              <li>Connect with the KBH Center network</li>
              <li>Get priority access to KBH Center events</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Type Content -->
    <div class="programs-content">
      <div class="programs-content__wrapper text-white">
        <h6 class="font-demi">Fall Treks</h6>
        <div class="row">
          <div class="col-md-6">
            <div class="content-field">
              <h6 class="font-demi">Dallas: Energy-Finance Focus</h6>
              <p class="copy-lg">
                Each year in the fall, students visit Dallas to gain insights
                into the intersection of energy and finance. The city’s thriving
                energy sector, particularly in private equity, investment
                banking, and energy trading, offers an unmatched learning
                environment. During this trek, students meet with financial
                leaders, attend panel discussions, and explore the role of
                finance in energy markets. This trek is ideal for students
                interested in the business side of the energy industry,
                particularly energy investments and financial strategy.
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="content-field">
              <h6 class="font-demi">
                Midland: Daniel Energy Partners BBQ Cookoff & Site Visits
              </h6>
              <p class="copy-lg">
                The Midland trek, held in the fall, offers students an exciting
                mix of networking and hands-on experience. Students attend the
                renowned Daniel Energy Partners BBQ Cookoff Event, where they
                connect with professionals from across the energy industry in a
                relaxed, informal setting. Beyond the cookoff, students visit
                operational sites in Midland to gain an understanding of the
                energy production process from exploration to production. This
                trek is designed for those interested in the technical and
                field-side aspects of energy development.
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="programs-content__wrapper text-white">
        <h6 class="font-demi">Fall Treks</h6>
        <div class="row">
          <div class="col-md-6">
            <div class="content-field">
              <h6 class="font-demi">Dallas: Energy-Finance Focus</h6>
              <p class="copy-lg">
                Each year in the fall, students visit Dallas to gain insights
                into the intersection of energy and finance. The city’s thriving
                energy sector, particularly in private equity, investment
                banking, and energy trading, offers an unmatched learning
                environment. During this trek, students meet with financial
                leaders, attend panel discussions, and explore the role of
                finance in energy markets. This trek is ideal for students
                interested in the business side of the energy industry,
                particularly energy investments and financial strategy.
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="content-field">
              <h6 class="font-demi">
                Midland: Daniel Energy Partners BBQ Cookoff & Site Visits
              </h6>
              <p class="copy-lg">
                The Midland trek, held in the fall, offers students an exciting
                mix of networking and hands-on experience. Students attend the
                renowned Daniel Energy Partners BBQ Cookoff Event, where they
                connect with professionals from across the energy industry in a
                relaxed, informal setting. Beyond the cookoff, students visit
                operational sites in Midland to gain an understanding of the
                energy production process from exploration to production. This
                trek is designed for those interested in the technical and
                field-side aspects of energy development.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="terks-image-with-content has-negative-margin">
  <div class="container">
    <div class="image-wrapper">
      <div class="image-ratio image-ratio--square">
        <img src="http://kbh.local/wp-content/uploads/2025/04/54377584192_870c4c1117_k-1.png" class="full" alt="">
      </div>
    </div>
    <div class="description-block text-center mt-4 pt-2">
      <p class="copy-xl text-dark">These student treks are a cornerstone of the KBH Energy Center’s commitment to providing students with practical experiences and valuable industry connections. They are an exciting opportunity to learn directly from leaders in energy, finance, and technology, and to gain an inside look at the dynamic energy sector.</p>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
