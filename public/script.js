var swiper = new Swiper(".home-swiper", {
      spaceBetween: 30,
      centeredSlides: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
     
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
  
     




    });


    //================= ABOUT=============

    document.getElementById('learnMoreBtn').addEventListener('click', function(e) {
  e.preventDefault();
  document.querySelector('#more-details').scrollIntoView({ behavior: 'smooth' });
});

    //================= SHOP=============
   

  var swiper = new Swiper(".shop-swiper", {
    slidesPerView: 1,
    spaceBetween: 10,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      924: {
        slidesPerView: 3,
        spaceBetween: 40,
      },
      1200: {
        slidesPerView: 4,
        spaceBetween: 50,
      },
    },
  });

// Initialize AOS animations
AOS.init({
  duration: 1200,
  once: true
});
