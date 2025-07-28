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

document.addEventListener('DOMContentLoaded', function () {
  const canvas = document.getElementById('myChart');
  if (!canvas || typeof chartLabels === 'undefined' || typeof chartData === 'undefined' || typeof chartColors === 'undefined') {
    return;
  }

  const ctx = canvas.getContext('2d');
  const centerLabel = document.getElementById('chartCenterLabel');
  const defaultMutedColor = '#E3EAEF';
  const activeIndex = 1;
  let defaultLabel = chartData[activeIndex] + '%';

  let backgroundColors = chartData.map((_, i) => i === activeIndex ? chartColors[i] : defaultMutedColor);

  const myChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: chartLabels,
      datasets: [{
        data: chartData,
        backgroundColor: backgroundColors,
        hoverOffset: 10,
        borderWidth: 4
      }]
    },
    options: {
      cutout: '70%',
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          enabled: false
        }
      },
      onHover: (event, chartElements) => {
        const dataset = myChart.data.datasets[0];
        if (chartElements.length) {
          const index = chartElements[0].index;
          centerLabel.textContent = `${dataset.data[index]}%`;
          dataset.backgroundColor = chartData.map((_, i) => i === index ? chartColors[i] : defaultMutedColor);
          myChart.update();

          document.querySelectorAll('.legend-item').forEach((el, i) => {
            el.classList.toggle('active', i === index);
          });
        } else {
          dataset.backgroundColor = chartData.map((_, i) => i === activeIndex ? chartColors[i] : defaultMutedColor);
          centerLabel.textContent = defaultLabel;
          document.querySelectorAll('.legend-item').forEach(el => el.classList.remove('active'));
          // document.querySelectorAll('.legend-item')[activeIndex] ? .classList.add('active');
          const defaultLegendItem = document.querySelectorAll('.legend-item')[activeIndex];
          if (defaultLegendItem) {
            defaultLegendItem.classList.add('active');
          }
          myChart.update();
        }
      }

    }
  });

  document.querySelectorAll('.legend-item').forEach((el, i) => {
    el.classList.toggle('active', i === activeIndex);
  });

  canvas.addEventListener('mouseleave', () => {
    const dataset = myChart.data.datasets[0];
    dataset.backgroundColor = chartData.map((_, i) => i === activeIndex ? chartColors[i] : defaultMutedColor);
    centerLabel.textContent = defaultLabel;
    document.querySelectorAll('.legend-item').forEach(el => el.classList.remove('active'));
    const defaultLegendItem = document.querySelectorAll('.legend-item')[activeIndex];
    if (defaultLegendItem) {
      defaultLegendItem.classList.add('active');
    }
    // document.querySelectorAll('.legend-item')[activeIndex] ? .classList.add('active');
    myChart.update();
  });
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

document.addEventListener('DOMContentLoaded', function () {
  const nextAnchors = document.querySelectorAll('.btn-next');
  if (!nextAnchors.length) return;

  nextAnchors.forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();

      const currentId = this.getAttribute('data-person-id');
      const blockId = this.getAttribute('data-block-id');
      const personIds = window['personIds_' + blockId];

      // Make sure personIds exists and is an array
      if (!Array.isArray(personIds)) return;

      const currentIndex = personIds.indexOf(parseInt(currentId));
      if (currentIndex === -1) return;

      const nextIndex = (currentIndex + 1) % personIds.length;
      const nextId = personIds[nextIndex];

      const currentModalEl = document.getElementById(blockId + '_' + currentId);
      const nextModalEl = document.getElementById(blockId + '_' + nextId);

      if (!currentModalEl || !nextModalEl) return;

      // Close current modal
      const currentModal = bootstrap.Modal.getInstance(currentModalEl);
      if (currentModal) currentModal.hide();

      // Open next modal
      const nextModal = new bootstrap.Modal(nextModalEl);
      nextModal.show();

      // Check if the next person is the last person
      const isLastPerson = nextIndex === personIds.length - 1;

      // Disable the anchor tag if it's the last person
      if (isLastPerson) {
        this.setAttribute('aria-disabled', 'true');
        this.style.pointerEvents = 'none';
        this.classList.add('disabled');
        this.setAttribute('tabindex', '-1');
      } else {
        this.removeAttribute('aria-disabled');
        this.style.pointerEvents = '';
        this.classList.remove('disabled');
        this.removeAttribute('tabindex');
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const nextButtons = document.querySelectorAll('.btn-next-course');
  if (!nextButtons.length) return;
  nextButtons.forEach(button => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const currentIndex = parseInt(this.getAttribute('data-current'), 10);
      const currentModal = document.querySelector(`#modal${currentIndex}`);
      const nextModal = document.querySelector(`#modal${currentIndex + 1}`);

      if (nextModal) {
        const bsCurrentModal = bootstrap.Modal.getInstance(currentModal);
        bsCurrentModal.hide();

        // Show next modal
        const nextBsModal = new bootstrap.Modal(nextModal);
        nextBsModal.show();
      }
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const navLinks = document.querySelectorAll("aside.side-bar a");
  const sections = [...navLinks]
    .map(link => document.querySelector(link.getAttribute("href")))
    .filter(Boolean); // Remove nulls if any

  navLinks.forEach(link => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const targetSection = document.querySelector(this.getAttribute("href"));
      if (!targetSection) return;

      window.scrollTo({
        top: targetSection.offsetTop - 100,
        behavior: "smooth"
      });

      // Immediately update the class
      navLinks.forEach(link => link.classList.remove("current-item"));
      this.classList.add("current-item");
    });
  });

  function onScroll() {
    let scrollPos = window.scrollY + 150;
    sections.forEach((section, i) => {
      if (
        section.offsetTop <= scrollPos &&
        section.offsetTop + section.offsetHeight > scrollPos
      ) {
        navLinks.forEach(link => link.classList.remove("current-item"));
        navLinks[i].classList.add("current-item");
      }
    });
  }

  window.addEventListener("scroll", onScroll);
  window.addEventListener("load", onScroll);
  onScroll();

});

document.addEventListener("DOMContentLoaded", function () {
  const backToTopLink = document.querySelector('.back-to-top');
  const sectionTop = document.querySelector('.student-engagement');

  if (backToTopLink && sectionTop) {
    backToTopLink.addEventListener('click', function (e) {
      e.preventDefault();

      const sectionTopOffset = sectionTop.getBoundingClientRect().top + window.pageYOffset;

      const offset = 150;

      window.scrollTo({
        top: sectionTopOffset - offset,
        behavior: 'smooth'
      });
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const accordionItems = document.querySelectorAll('.accordion-item');

  accordionItems.forEach((item) => {
    const button = item.querySelector('.accordion-button');
    const collapseElement = item.querySelector('.accordion-collapse');

    if (!button) return; // Skip if button doesn't exist

    button.addEventListener('click', () => {
      // Remove 'active' from all items to keep only one active
      accordionItems.forEach(i => i.classList.remove('active'));
      // Add 'active' to the clicked one
      item.classList.add('active');
    });

    // Add only if collapseElement exists
    if (collapseElement) {
      collapseElement.addEventListener('hidden.bs.collapse', function () {
        item.classList.remove('active');
      });
    }
  });
});



document.addEventListener("DOMContentLoaded", function () {
  const section = document.querySelector(".stats-main-wrapper");

  if (!section) return;

  const counters = section.querySelectorAll(".stats-block h2");
  let hasAnimated = false;

  function animateCount(el, target) {
    let count = 0;
    const duration = 2000;
    const steps = 200;
    const step = Math.ceil(target / steps);
    const delay = duration / steps;

    function update() {
      count += step;
      if (count > target) count = target;
      el.childNodes[0].nodeValue = count;

      if (count < target) {
        setTimeout(update, delay);
      }
    }

    update();
  }

  function onScroll() {
    const rect = section.getBoundingClientRect();
    const triggerPoint = window.innerHeight * 0.8;

    if (!hasAnimated && rect.top < triggerPoint) {
      hasAnimated = true;
      counters.forEach(counter => {
        const target = +counter.getAttribute("data-target");
        animateCount(counter, target);
      });
      window.removeEventListener("scroll", onScroll);
    }
  }

  window.addEventListener("scroll", onScroll);
});

window.addEventListener('load', function () {
  const toggleContent = document.getElementById('toggleContent');
  const toggleBtn = document.getElementById('toggleBtn');

  if (toggleContent && toggleBtn) {
    toggleContent.style.height = '50px';

    toggleBtn.addEventListener('click', () => {
      const isExpanded = toggleContent.classList.toggle('expanded');

      if (isExpanded) {
        toggleContent.style.height = toggleContent.scrollHeight + 'px';
        toggleBtn.textContent = 'View Less Details';
      } else {
        // Collapse to 50px
        toggleContent.style.height = '50px';
        toggleBtn.textContent = 'View All Details';
      }
    });

    toggleContent.addEventListener('transitionend', () => {
      if (toggleContent.classList.contains('expanded')) {
        toggleContent.style.height = toggleContent.scrollHeight + 'px';
      }
    });
  }
});



document.addEventListener("DOMContentLoaded", function () {
  const accordionButtons = document.querySelectorAll(".curriculum .accordion-button");

  accordionButtons.forEach(function (btn) {
    // Prevent default collapse behavior
    btn.addEventListener("click", function (e) {
      e.preventDefault();

      // Get modal ID from data-bs-target
      const modalId = btn.getAttribute("data-bs-target");
      if (modalId) {
        const modal = document.querySelector(modalId.replace('#course', '#modal'));
        if (modal) {
          const bootstrapModal = new bootstrap.Modal(modal);
          bootstrapModal.show();
        }
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const triggerTabList = document.querySelectorAll('#nav-tab button');
  const parentSection = document.querySelector('section.upcoming-events'); // Adjust selector if needed

  function updateParentClass(tabId) {
    if (!parentSection) return;

    parentSection.classList.remove('upcoming-event', 'past-event');

    if (tabId === 'upcoming-tab') {
      parentSection.classList.add('upcoming-event');
    } else if (tabId === 'past-tab') {
      parentSection.classList.add('past-event');
    }
  }

  // Restore tab from localStorage
  const savedTab = localStorage.getItem('activeEventsTab');
  if (savedTab) {
    const triggerEl = document.querySelector(`#${savedTab}`);
    if (triggerEl) {
      new bootstrap.Tab(triggerEl).show();
      updateParentClass(savedTab);
    }
  } else {
    updateParentClass('upcoming-tab'); // Default
  }

  // Save tab on click and update class
  triggerTabList.forEach(function (triggerEl) {
    triggerEl.addEventListener('click', function (e) {
      const tabId = e.target.id;
      localStorage.setItem('activeEventsTab', tabId);
      updateParentClass(tabId);
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const shareBtn = document.getElementById('shareMediaBtn');
  const shareOptions = document.getElementById('shareOptions');


  if (shareBtn && shareOptions) {
    const eventUrl = window.location.href;
    const eventTitle = document.title;

    shareBtn.addEventListener('click', function (e) {
      e.preventDefault();
      shareOptions.style.display = shareOptions.style.display === 'none' ? 'block' : 'none';
    });
  }

  const shareFacebook = document.getElementById('shareFacebook');
  const shareLinkedIn = document.getElementById('shareLinkedIn');
  const shareWhatsApp = document.getElementById('shareWhatsApp');
  const shareEmail = document.getElementById('shareEmail');
  const shareInstagram = document.getElementById('shareInstagram');

  if (shareFacebook) {
    shareFacebook.href = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`;
  }

  if (shareLinkedIn) {
    shareLinkedIn.href = `https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(window.location.href)}&title=${encodeURIComponent(document.title)}`;
  }

  if (shareWhatsApp) {
    shareWhatsApp.href = `https://wa.me/?text=${encodeURIComponent(document.title + ' ' + window.location.href)}`;
  }

  if (shareEmail) {
    shareEmail.href = `mailto:?subject=${encodeURIComponent(document.title)}&body=${encodeURIComponent('Check out this event: ' + window.location.href)}`;
  }

});

document.addEventListener("DOMContentLoaded", function () {
  const targets = document.querySelectorAll(".about-content__inner, .our-newsletter__inner");

  if (targets.length > 0) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.setAttribute("data-visible", "true");
            observer.unobserve(entry.target); // Only trigger once per element
          }
        });
      }, {
        threshold: 0.3
      }
    );
    targets.forEach((target) => observer.observe(target));
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const links = document.querySelectorAll(".hero-navigation .nav-link");

  links.forEach(link => {
    link.addEventListener("click", function () {
      sessionStorage.setItem("scrollToLink", this.href);
    });
  });
});

document.addEventListener("click", function (e) {
  const target = e.target.closest("a");
  if (!target) return;

  if (
    target.classList.contains("nav-link") ||
    target.classList.contains("dropdown-item") ||
    target.classList.contains("navigation-link")
  ) {
    sessionStorage.setItem("scrollToLink", target.href);
  }
});

 

window.addEventListener("DOMContentLoaded", function () {
  const savedHref = sessionStorage.getItem("scrollToLink");
  if (!savedHref || window.innerWidth > 768) return;

  const nav = document.querySelector(".hero-navigation ul");
  const links = document.querySelectorAll(".hero-navigation .nav-link");

  links.forEach(link => {
    if (link.href === savedHref) {
      const navRect = nav.getBoundingClientRect();
      const linkRect = link.getBoundingClientRect();
      const offset = linkRect.left - navRect.left - (nav.clientWidth / 2) + (link.offsetWidth / 2);
      nav.scrollLeft += offset;

      sessionStorage.removeItem("scrollToLink");
    }
  });
});

window.addEventListener("DOMContentLoaded", function () {
  const savedHref = sessionStorage.getItem("scrollToLink");
  if (!savedHref || window.innerWidth > 768) return;

  const nav = document.querySelector(".navigation-menu ul");
  const links = document.querySelectorAll(".navigation-menu .navigation-link");

  links.forEach(link => {
    if (link.href === savedHref) {
      const navRect = nav.getBoundingClientRect();
      const linkRect = link.getBoundingClientRect();
      const offset = linkRect.left - navRect.left - (nav.clientWidth / 2) + (link.offsetWidth / 2);
      nav.scrollLeft += offset;

      sessionStorage.removeItem("scrollToLink");
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const query = new URLSearchParams(window.location.search);
  const tabSlug = Array.from(query.keys())[0]; // e.g., "associate-advisory-council"

  if (tabSlug) {
    const targetId = `#council-${tabSlug}`;
    const tabTrigger = document.querySelector(`[data-bs-target="${targetId}"], a[href="${targetId}"]`);

    if (tabTrigger) {
      const tab = new bootstrap.Tab(tabTrigger);
      tab.show();
    }
  }

  // On tab click, update URL query (remove # hash)
  document.querySelectorAll('.nav-tabs .nav-link').forEach(link => {
    link.addEventListener('shown.bs.tab', function (e) {
      const target = e.target.getAttribute('data-bs-target') || e.target.getAttribute('href');

      if (target) {
        const cleanSlug = target.replace('#council-', '');
        const newUrl = `${window.location.pathname}?${cleanSlug}`;
        history.replaceState(null, '', newUrl);
      } else {
        console.warn('Missing tab target:', e.target);
      }
    });
  });
});
