import Swiper, {
  Pagination
} from "swiper";

Swiper.use([Pagination]);

document.addEventListener("DOMContentLoaded", function () {
  var swiper = new Swiper(".explore-kbh .swiper", {
    slidesPerView: 'auto',
    loop: true,
    speed: 500,
    grabCursor: true,
    pagination: {
      el: ".content-block .swiper-pagination",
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

    pagination: {
      el: '.swiper-pagination',
      clickable: true,

    },
  });
});


document.addEventListener("DOMContentLoaded", function () {
  let swiperInstance;

  function initSwiper() {
    if (window.innerWidth < 992 && !swiperInstance) {
      swiperInstance = new Swiper(".get-connected .swiper", {
        slidesPerView: 1.3,
        spaceBetween: 21,
        loop: true,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });
    } else if (window.innerWidth >= 992 && swiperInstance) {
      swiperInstance.destroy(true, true);
      swiperInstance = null;
    }
  }

  initSwiper();

  window.addEventListener("resize", initSwiper);
});

document.addEventListener("DOMContentLoaded", function () {
  const studentsSwiper = new Swiper(".about-students .swiper", {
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

document.addEventListener("DOMContentLoaded", function () {
  const accordionButtons = document.querySelectorAll(".achievements__accordions-block .accordion-button");

  accordionButtons.forEach(button => {
    button.addEventListener("click", function () {
      // Remove "active" class from all accordion items
      document.querySelectorAll(".accordion-item").forEach(item => {
        item.classList.remove("active");
      });

      // Add "active" class to the clicked item's parent if it's expanded
      const accordionItem = this.closest(".accordion-item");
      if (this.getAttribute("aria-expanded") === "true") {
        accordionItem.classList.add("active");
      }
    });
  });
});




// document.addEventListener("DOMContentLoaded", function () {
//   const testimonialsSwiper = new Swiper(".get-connected .swiper", {
//     // modules: [Navigation, Pagination],
//     slidesPerView: "auto",
//     centeredSlides: true,
//     spaceBetween: 21,
//     grabCursor: true,
//     loop: true,
//     speed: 900,

//     pagination: {
//       el: '.swiper-pagination',
//       clickable: true,

//     },
//   });
// });

// document.addEventListener("DOMContentLoaded", function () {
//   const galleryFullSwiper = new Swiper(".content-with-gallery__swiper .swiper", {
//     modules: [Navigation, Autoplay, EffectFade], // Include EffectFade module
//     slidesPerView: 1,
//     spaceBetween: 0,
//     loop: true,
//     effect: "fade",
//     fadeEffect: {
//       crossFade: true
//     },
//     autoplay: {
//       delay: 3000,
//       disableOnInteraction: false,
//     },
//     allowTouchMove: false,
//     simulateTouch: false,
//     touchStartPreventDefault: false,
//     mousewheel: {
//       invert: false,
//       forceToAxis: true,
//     },
//     breakpoints: {
//       992: {
//         slidesPerView: 1,
//         spaceBetween: 0,
//       },
//     },
//     navigation: {
//       nextEl: ".swiper-button-next",
//       prevEl: ".swiper-button-prev",
//     },
//   });
// });


// document.addEventListener("DOMContentLoaded", function () {
//   const testimonialsSwiperCarousel = new Swiper(".testimonials-carousel", {
//     modules: [Navigation],
//     slidesPerView: "auto",
//     centeredSlides: true,
//     loop: true,
//     speed: 600,
//     navigation: {
//       nextEl: ".swiper-button-next",
//       prevEl: ".swiper-button-prev",
//     },
//   });
// });

// // var gallerySwiper = new Swiper(".residence-gallery__swiper", {
// //   modules: [Thumbs],
// //   slidesPerView: 1,
// //   spaceBetween: 0,
// //   thumbs: {
// //     swiper: gallerySwiperThumbs,
// //   },
// // });

// // var infusingGallerySwiper = new Swiper(".infusing-life__swiper", {
// //   modules: [Navigation],
// //   slidesPerView: auto,
// //   spaceBetween: 17,
// //   grabCursor: true,
// //   navigation: {
// //     nextEl: ".swiper-btn__next",
// //     prevEl: ".swiper-btn__previous",
// //   },
// // });
// // 
