<?php
/**
 * Template Name: Job Board
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package kbh
 */

get_header(); ?>

<section class="job-board">
  <div class="container">
    <div class="job-board__tabs">
      <ul class="nav nav-pills justify-content-center mb-4" id="jobBoardTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="jobBoardTab__1" data-bs-toggle="pill"
            data-bs-target="#jobBoardTabContent__1" type="button" role="tab" aria-controls="jobBoardTabContent__1"
            aria-selected="true">All</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="jobBoardTab__2" data-bs-toggle="pill" data-bs-target="#jobBoardTabContent__2"
            type="button" role="tab" aria-controls="jobBoardTabContent__2" aria-selected="false">CAREERS</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="jobBoardTab__3" data-bs-toggle="pill" data-bs-target="#jobBoardTabContent__3"
            type="button" role="tab" aria-controls="jobBoardTabContent__3" aria-selected="false">INTERNSHIPS</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="jobBoardTab__4" data-bs-toggle="pill" data-bs-target="#jobBoardTabContent__4"
            type="button" role="tab" aria-controls="jobBoardTabContent__4" aria-selected="false">Tag title 3
            here</button>
        </li>
      </ul>
      <div class="tab-content" id="jobBoardTabsContent">
        <div class="tab-pane fade show active" id="jobBoardTabContent__1" role="tabpanel"
          aria-labelledby="jobBoardTab__1" tabindex="0">
          <div class="job-board__tab-pane-inner">
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Trading Analyst</h6>
                    <p class="name mb-2">Tenaska Power Services Co.</p>
                    <p class="designation">Las Colinas, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Natural Gas Scheduler</h6>
                    <p class="name mb-2">Mobius Risk Group</p>
                    <p class="designation">Houston, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Internship</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Summer Land Interns</h6>
                    <p class="name mb-2">Texhoma Land Consultants</p>
                    <p class="designation">Fort Worth, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="jobBoardTabContent__2" role="tabpanel" aria-labelledby="jobBoardTab__2"
          tabindex="0">
          <div class="job-board__tab-pane-inner">
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Trading Analyst</h6>
                    <p class="name mb-2">Tenaska Power Services Co.</p>
                    <p class="designation">Las Colinas, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Natural Gas Scheduler</h6>
                    <p class="name mb-2">Mobius Risk Group</p>
                    <p class="designation">Houston, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Internship</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Summer Land Interns</h6>
                    <p class="name mb-2">Texhoma Land Consultants</p>
                    <p class="designation">Fort Worth, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="jobBoardTabContent__3" role="tabpanel" aria-labelledby="jobBoardTab__3"
          tabindex="0">
          <div class="job-board__tab-pane-inner">
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Trading Analyst</h6>
                    <p class="name mb-2">Tenaska Power Services Co.</p>
                    <p class="designation">Las Colinas, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Natural Gas Scheduler</h6>
                    <p class="name mb-2">Mobius Risk Group</p>
                    <p class="designation">Houston, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Internship</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Summer Land Interns</h6>
                    <p class="name mb-2">Texhoma Land Consultants</p>
                    <p class="designation">Fort Worth, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="jobBoardTabContent__4" role="tabpanel" aria-labelledby="jobBoardTab__4" tabindex="0">
          <div class="job-board__tab-pane-inner">
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Trading Analyst</h6>
                    <p class="name mb-2">Tenaska Power Services Co.</p>
                    <p class="designation">Las Colinas, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Career</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Natural Gas Scheduler</h6>
                    <p class="name mb-2">Mobius Risk Group</p>
                    <p class="designation">Houston, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-content__block">
              <div class="category-tag">
                <div class="icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <g clip-path="url(#clip0_48_1514)">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.15452 2.80548C8.47996 2.13092 7.38556 2.13092 6.711 2.80548C6.03644 3.48004 6.03644 4.57444 6.711 5.249C7.38556 5.92356 8.47996 5.92356 9.15452 5.249C9.82908 4.57444 9.82908 3.48004 9.15452 2.80548ZM7.3446 3.43908C7.66972 3.11396 8.1958 3.11396 8.52092 3.43908C8.84604 3.7642 8.84604 4.29028 8.52092 4.6154C8.1958 4.94052 7.66972 4.94052 7.3446 4.6154C7.01948 4.29028 7.01948 3.7642 7.3446 3.43908Z"
                        fill="black" />
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.11872 0.816322C5.35936 0.575682 5.68576 0.440002 6.02624 0.440002H10.2362C10.9453 0.440002 11.52 1.01472 11.52 1.72384V5.93376C11.52 6.27424 11.3843 6.60064 11.1437 6.84128L6.40128 11.5837C5.89952 12.0854 5.08672 12.0854 4.58496 11.5837L0.37632 7.37376C-0.12544 6.872 -0.12544 6.0592 0.37632 5.55744L5.11872 0.816322ZM6.02624 1.336C5.92384 1.336 5.82528 1.37696 5.75232 1.44992L1.00992 6.19104C0.85888 6.34208 0.85888 6.58912 1.00992 6.74016L5.21984 10.9501C5.37088 11.1011 5.61792 11.1011 5.76896 10.9501L10.5114 6.20768C10.5843 6.13472 10.6253 6.03616 10.6253 5.93376V1.72384C10.6253 1.51008 10.4512 1.336 10.2374 1.336H6.02752H6.02624Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_48_1514">
                        <rect width="11.52" height="11.52" fill="white" transform="translate(0 0.439941)" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <span class="font-normal">Internship</span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="text-block-wrapper">
                    <h6 class="font-bold mb-3">Summer Land Interns</h6>
                    <p class="name mb-2">Texhoma Land Consultants</p>
                    <p class="designation">Fort Worth, TX</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cta-wrapper">
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-outline-black">VIEW JOB POSTING</a>
                    </div>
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
<div class="spacer"></div>
<?php get_footer(); ?>
