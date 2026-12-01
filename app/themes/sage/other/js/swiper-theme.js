document.addEventListener("DOMContentLoaded", function() {
  // Инкапуляция переменной swiper

  const mainSlider = () => {
    const swiper = new Swiper(".banner__slider", {
      loop: true,
      spaceBetween: 0,
      slidesPerView: 1,
      grabCursor: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
      },
      navigation: {
        prevEl: '.swiper-button-prev',
        nextEl: '.swiper-button-next',
      },
      breakpoints: {
        0: {
          spaceBetween: 10,
          slidesPerView: 1,
        },
      },
      speed: 1000,
    });
  }
  mainSlider();

  const gallerySlider = () => {
    const swiper = new Swiper(".front-page__gallery-main", {
      loop: true,
      spaceBetween: 10,
      slidesPerView: 4,
      grabCursor: true,
      centeredSlides: false,
      pagination: {
        el: ".swiper-pagination",
        type: "progressbar",
      },
      breakpoints: {
        0: {
          spaceBetween: 10,
          slidesPerView: 1,
        },
        560: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        769: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        989: {
          spaceBetween: 10,
          //slidesPerView: 2.5,
          slidesPerView: 3,
        },
        1220: {
          spaceBetween: 10,
          slidesPerView: 4,
        },
      },
      speed: 1000,
    });
  }
  gallerySlider();

  const galleryTravelsSlider = () => {
    const swiper = new Swiper(".travels-page__gallery-main", {
      loop: true,
      spaceBetween: 10,
      slidesPerView: 4,
      grabCursor: true,
      centeredSlides: false,
      pagination: {
        el: ".swiper-pagination1",
        type: "progressbar",
      },
      breakpoints: {
        0: {
          spaceBetween: 10,
          slidesPerView: 1,
        },
        560: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        769: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        989: {
          spaceBetween: 10,
          //slidesPerView: 2.5,
          slidesPerView: 3,
        },
        1220: {
          spaceBetween: 10,
          slidesPerView: 4,
        },
      },
      speed: 1000,
    });
  }
  galleryTravelsSlider();

  const galleryCollaborationsSliderX4 = () => {
    const swiper = new Swiper(".collaborations-page__main-item-galleryx4", {
      loop: true,
      spaceBetween: 10,
      slidesPerView: 4,
      grabCursor: true,
      centeredSlides: false,
      pagination: {
        el: ".swiper-pagination2",
        type: "progressbar",
      },
      breakpoints: {
        0: {
          spaceBetween: 10,
          slidesPerView: 1,
        },
        560: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        769: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        989: {
          spaceBetween: 10,
          //slidesPerView: 2.5,
          slidesPerView: 3,
        },
        1220: {
          spaceBetween: 10,
          slidesPerView: 4,
        },
      },
      speed: 1000,
    });
  }
  galleryCollaborationsSliderX4();

  const galleryCollaborationsSliderX3 = () => {
    const swiper = new Swiper(".collaborations-page__main-item-galleryx3", {
      loop: true,
      spaceBetween: 10,
      slidesPerView: 3,
      grabCursor: true,
      centeredSlides: false,
      pagination: {
        el: ".swiper-pagination3",
        type: "progressbar",
      },
      breakpoints: {
        0: {
          spaceBetween: 10,
          slidesPerView: 1,
        },
        560: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        769: {
          spaceBetween: 10,
          slidesPerView: 2,
        },
        989: {
          spaceBetween: 10,
          //slidesPerView: 2.5,
          slidesPerView: 3,
        },
        1220: {
          spaceBetween: 10,
          slidesPerView: 3,
        },
      },
      speed: 1000,
    });
  }
  galleryCollaborationsSliderX3();
});
