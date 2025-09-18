document.addEventListener('DOMContentLoaded', () => {
  // Navbar scroll effect
  var navbar = document.getElementById('mainNav');
  var hero = document.querySelector('.hero');
  var heroHeight = hero ? hero.offsetHeight : 0;

  function onScroll() {
    if (window.scrollY > heroHeight - navbar.offsetHeight) {
      navbar.classList.add('navbar-scrolled');
    } else {
      navbar.classList.remove('navbar-scrolled');
    }
  }

  window.addEventListener('scroll', onScroll);
  onScroll();

  // Swiper slider untuk Testimonial
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,    // default HP tampil 1
    spaceBetween: 20,
    centeredSlides: true,
    centerInsufficientSlides: true,
    loop: true, // enable loop
    navigation: {
      nextEl: ".mySwiper .swiper-button-next",
      prevEl: ".mySwiper .swiper-button-prev",
    },
    breakpoints: {
      768: {
        slidesPerView: 2, // tablet tampil 2
        centeredSlides: false,
        loop: true
      },
      992: {
        slidesPerView: 3, // desktop tampil 3
        spaceBetween: 30,
        centeredSlides: false,
        loop: true
      }
    }
  });

  // Swiper slider untuk Brosur
  var brosurSwiper = new Swiper(".brosurSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    centeredSlides: true,
    centerInsufficientSlides: true,
    loop: true, // enable loop
    navigation: {
      nextEl: ".brosurSwiper .swiper-button-next",
      prevEl: ".brosurSwiper .swiper-button-prev",
    },
    breakpoints: {
      768: {
        slidesPerView: 2, // tablet & desktop tampil 2
        centeredSlides: false,
        loop: true
      }
    }
  });

  // Swiper untuk Project
  var projectSwiper = new Swiper(".projectSwiper", {
    slidesPerView: 1, // default mobile
    spaceBetween: 20,
    centeredSlides: true,
    centerInsufficientSlides: true,
    loop: false,
    navigation: {
      nextEl: ".projectSwiper .swiper-button-next",
      prevEl: ".projectSwiper .swiper-button-prev",
    },
    pagination: {
      el: ".projectSwiper .swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 2, // tablet tampil 2
        centeredSlides: false,
      },
      992: {
        slidesPerView: 3, // desktop tampil 3
        centeredSlides: false,
      }
    }
  });
  
  // Swiper untuk Gallery di Project Detail
  var gallerySwiper = new Swiper(".gallerySwiper", {
    slidesPerView: 1,
    spaceBetween: 10,
    loop: true, // enable loop
    navigation: {
      nextEl: ".gallerySwiper .swiper-button-next",
      prevEl: ".gallerySwiper .swiper-button-prev",
    },
    pagination: {
      el: ".gallerySwiper .swiper-pagination",
      clickable: true,
    }
  });

  // Brosur Show Handler (same as denah)
  document.addEventListener('click', function(e) {
    if (e.target.closest('.brosur-show-btn')) {
      e.preventDefault();
      const btn = e.target.closest('.brosur-show-btn');
      const imageSrc = btn.getAttribute('data-brosur-src');
      const caption = btn.getAttribute('data-caption') || 'Brosur';
      
      if (imageSrc && typeof showBrosurOverlay === 'function') {
        showBrosurOverlay(imageSrc, caption);
      }
    }
  });

});
