import Swiper, {
  Autoplay,
  Pagination
} from "swiper";

Swiper.use([Pagination, Autoplay]);

document.addEventListener("DOMContentLoaded", function () {
  var swiper = new Swiper(".explore-kbh .swiper", {
    slidesPerView: 'auto',
    spaceBetween: 0,
    loop: true,
    speed: 500,
    grabCursor: true,
    slidesOffsetBefore: 0,
    centeredSlides: true,
    breakpoints: {
      992: {
        spaceBetween: 0,
        centeredSlides: false,
      }
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const testimonialsSwiper = new Swiper(".testimonials .swiper", {
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 0,
    grabCursor: true,
    loop: true,
    speed: 900,
    autoplay: {
      delay: 5000,
      disableOnInteraction: false, // Optional: keeps autoplay running even after user interaction
    },

    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  });
});


document.addEventListener("DOMContentLoaded", function () {
  let swiperInstance;

  function initSwiper() {
    const swiperContainer = document.querySelector(".get-connected .swiper");

    if (!swiperContainer) {
      // If no swiper container found, destroy instance if exists and exit
      if (swiperInstance) {
        swiperInstance.destroy(true, true);
        swiperInstance = null;
      }
      return;
    }

    if (window.innerWidth < 992 && !swiperInstance) {
      swiperInstance = new Swiper(swiperContainer, {
        slidesPerView: 1.3,
        spaceBetween: 21,
        loop: true,
        pagination: {
          el: ".get-connected .swiper-pagination",
          clickable: true,
        },
        navigation: {
          nextEl: ".get-connected .swiper-button-next",
          prevEl: ".get-connected .swiper-button-prev",
        },
      });
    } else if (window.innerWidth >= 992 && swiperInstance) {
      swiperInstance.destroy(true, true);
      swiperInstance = null;
    }
  }

  initSwiper();

  window.addEventListener("resize", () => {
    clearTimeout(window.swiperResizeTimeout);
    window.swiperResizeTimeout = setTimeout(initSwiper, 200);
  });
});


document.addEventListener("DOMContentLoaded", function () {
  const studentsSwiper = new Swiper(".about-students .swiper", {
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 10,
    grabCursor: true,
    loop: true,
    speed: 400,
    autoplay: {
      delay: 2000,
      disableOnInteraction: false, 
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,

    },
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const studentsSwiperN = new Swiper(".image-carousel .swiper", {
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 10,
    grabCursor: true,
    loop: true,
    speed: 400,

    pagination: {
      el: '.swiper-pagination',
      clickable: true,

    },
  });
});
