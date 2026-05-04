document.addEventListener("DOMContentLoaded", function () {
  new Swiper(".swiper", {
    direction: "horizontal",
    loop: false,
    speed: 800,

    spaceBetween: 40,

    watchOverflow: false,
    slidesOffsetBefore: 60,
    slidesOffsetAfter: 60,

    freeMode: true,
    mousewheel: {
      forceToAxis: true,
      releaseOnEdges: true,
    },

    breakpoints: {
      320: { slidesPerView: 1 },
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },

    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },

    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });
});

const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
  let current = "";

  sections.forEach(section => {
    const sectionTop = section.offsetTop - 200;
    const sectionHeight = section.clientHeight;

    if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
      current = section.getAttribute("class");
    }
  });

  navLinks.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href") === "#" + current) {
      link.classList.add("active");
    }
  });
});
