import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';
import ChartDataLabels from 'chartjs-plugin-datalabels';
window.bootstrap = bootstrap;

import './components/header';
import './components/swiper';


document.addEventListener("DOMContentLoaded", function () {
  const video = document.querySelector(".video-block video");
  const playButton = document.querySelector(".video-caption .btn");

  if (video && playButton) {
    playButton.addEventListener("click", function (event) {
      event.preventDefault();

      if (video.paused) {
        video.play();
        playButton.innerHTML = `<div class="icon-wrapper adjust-icon">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="19" height="22" viewBox="0 0 19 22" fill="none">
                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M3 1h4v20H3zM12 1h4v20h-4z" fill="currentColor"></path>
                                  </svg>
                                </div> PAUSE VIDEO`;
      } else {
        video.pause();
        playButton.innerHTML = `<div class="icon-wrapper adjust-icon">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="19" height="22" viewBox="0 0 19 22" fill="none">
                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M17.7818 12.7743C18.9346 12.1093 18.9346 10.4455 17.7818 9.78057L2.80744 1.14339C1.65544 0.478922 0.216065 1.31035 0.216065 2.64024L0.216064 19.9146C0.216064 21.2445 1.65544 22.0759 2.80744 21.4114L17.7818 12.7743Z" fill="currentColor"></path>
                                  </svg>
                                </div> PLAY VIDEO`;
      }
    });
  }
});
document.addEventListener("DOMContentLoaded", function () {
  const chartEl = document.getElementById('myChart');
  if (chartEl) {
    const ctx = chartEl.getContext('2d');

    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: [
          'College of Liberal Arts', 
          'McCombs School of Business',
          'Cockrell School of Engineering',
          'College of Natural Sciences',
          'Jackson School of Geosciences'
        ],
        datasets: [{
          data: [28, 17, 20, 25, 15],
          backgroundColor: ['#BE3D19', '#1AB584', '#976AD9', '#336991', '#F28915'],
          borderWidth: 0,
          hoverOffset: 10
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '55%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              padding: 20,
              font: { size: 12 },
              usePointStyle: true,
              pointStyle: 'circle'
            }
          },
          tooltip: {
            enabled: false
          }
        }
      }
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const popupTrigger = document.querySelector('.video-popup-trigger');
  const popupOverlay = document.getElementById('video-popup');
  const closeBtn = document.querySelector('.video-popup-close');

  if (popupTrigger && popupOverlay && closeBtn) {
      popupTrigger.addEventListener('click', function (e) {
          e.preventDefault();
          popupOverlay.style.display = 'flex';
      });

      closeBtn.addEventListener('click', function () {
          popupOverlay.style.display = 'none';
          const iframe = popupOverlay.querySelector('iframe');
          iframe.src = iframe.src; // Reset video
      });

      popupOverlay.addEventListener('click', function (e) {
          if (e.target === popupOverlay) {
              popupOverlay.style.display = 'none';
              const iframe = popupOverlay.querySelector('iframe');
              iframe.src = iframe.src;
          }
      });
  }
});


