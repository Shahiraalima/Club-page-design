function initCountdown() {
  const countdownEl = document.getElementById("countdown");
  if (!countdownEl) return;

  const contestTime = parseInt(countdownEl.dataset.contestTime);
  const daysEl = document.getElementById("days");
  const hoursEl = document.getElementById("hours");
  const minutesEl = document.getElementById("minutes");
  const secondsEl = document.getElementById("seconds");

  function updateCountdown() {
    const now = new Date().getTime();
    const distance = contestTime - now;

    if (distance < 0) {
      daysEl.textContent = "00";
      hoursEl.textContent = "00";
      minutesEl.textContent = "00";
      secondsEl.textContent = "00";
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
      (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
    );
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    daysEl.textContent = String(days).padStart(2, "0");
    hoursEl.textContent = String(hours).padStart(2, "0");
    minutesEl.textContent = String(minutes).padStart(2, "0");
    secondsEl.textContent = String(seconds).padStart(2, "0");
  }

  updateCountdown();
  setInterval(updateCountdown, 1000);
}

document.addEventListener("DOMContentLoaded", initCountdown);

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

  sections.forEach((section) => {
    const sectionTop = section.offsetTop - 300;
    const sectionHeight = section.clientHeight;

    if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
      current = section.getAttribute("class");
    }
  });

  navLinks.forEach((link) => {
    link.classList.remove("active");
    if (link.getAttribute("name") === current) {
      link.classList.add("active");
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const navLinksClick = document.querySelectorAll("a.nav-link");
  navLinksClick.forEach(function (link) {
    link.addEventListener("click", function () {
      navLinksClick.forEach((l) => l.classList.remove("active"));
      this.classList.add("active");
    });
  });
});

/* Modal Functions */
function openModal(modalName) {
  const modal = document.getElementById(modalName + "Modal");
  const backdrop = document.getElementById("modalBackdrop");

  if (modal) {
    modal.classList.add("active");
    backdrop.classList.add("active");
    document.body.style.overflow = "hidden";

    const menuCheckbox = document.getElementById("click");
    if (menuCheckbox) {
      menuCheckbox.checked = false;
    }
  }
}

function openEditModal(userId, role) {
  document.getElementById("editUserId").value = userId;
  document.getElementById("editRole").value = role;

  openModal("edit");
}

function openEditLeaderboardModal(entry) {
  document.getElementById("editL_id").value = entry.l_id;
  document.getElementById("editHandle").value = entry.handle;
  document.getElementById("editRating").value = entry.rating || 0;
  document.getElementById("editSolved").value = entry.solved || 0;

  openModal("editLeaderboard");
}

function closeModal(modalName) {
  const modal = document.getElementById(modalName + "Modal");
  const backdrop = document.getElementById("modalBackdrop");

  if (modal) {
    modal.classList.remove("active");
    backdrop.classList.remove("active");
    document.body.style.overflow = "auto";
    resetModalForm(modal);
  }
}

function switchModal(newModalName) {
  const currentModals = document.querySelectorAll(".modal.active");
  const backdrop = document.getElementById("modalBackdrop");

  currentModals.forEach((modal) => {
    const modalId = modal.id.replace("Modal", "");
    closeModal(modalId);
  });

  setTimeout(() => {
    openModal(newModalName);
  }, 100);
}

function resetModalForm(modal) {
  const form = modal.querySelector("form");
  if (form) {
    form.reset();
  }
}

document.addEventListener("DOMContentLoaded", function () {
  const backdrop = document.getElementById("modalBackdrop");
  const modals = document.querySelectorAll(".modal");

  if (backdrop) {
    backdrop.addEventListener("click", function () {
      const activeModals = document.querySelectorAll(".modal.active");
      activeModals.forEach((modal) => {
        const modalId = modal.id.replace("Modal", "");
        closeModal(modalId);
      });
    });
  }

  modals.forEach((modal) => {
    const modalContent = modal.querySelector(".modal-content");
    if (modalContent) {
      modalContent.addEventListener("click", function (event) {
        event.stopPropagation();
      });
    }
  });

  // Close modal with Escape key
  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      const activeModals = document.querySelectorAll(".modal.active");
      activeModals.forEach((modal) => {
        const modalId = modal.id.replace("Modal", "");
        closeModal(modalId);
      });
    }
  });
});

// Profile dropdown toggle
document.addEventListener("click", function (e) {
  const profileBtn = document.getElementById("profileBtn");
  const dropdown = document.getElementById("profileDropdown");
  if (!profileBtn || !dropdown) return;

  // click on profile button toggles dropdown
  if (profileBtn.contains(e.target)) {
    profileBtn.classList.toggle("open");
    const isOpen = profileBtn.classList.contains("open");
    dropdown.setAttribute("aria-hidden", isOpen ? "false" : "true");
    return;
  }

  // click outside closes dropdown
  if (!profileBtn.contains(e.target)) {
    if (profileBtn.classList.contains("open")) {
      profileBtn.classList.remove("open");
      dropdown.setAttribute("aria-hidden", "true");
    }
  }
});
