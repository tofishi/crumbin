const letters = document.querySelectorAll("#brand span");
const logoContainer = document.getElementById("mainLogo");
const intro = document.getElementById("intro");
const cookie = document.querySelector(".cookie");

cookie.addEventListener("animationend", () => {
  // Smoothly move the entire logo container to the center
  logoContainer.style.transform = "translate(-50%, -50%) scale(1)";

  // Slide cookie slightly left (so text is nicely centered overall)
  cookie.style.transition = "transform 1s ease";
  cookie.style.transform = "translateX(-30px)"; // adjust if needed

  // Show letters one by one
  letters.forEach((letter, i) => {
    letter.style.animation = `letterAppear 0.3s ease forwards`;
    letter.style.animationDelay = `${i * 0.15}s`;
  });
});

// //
// const letters = document.querySelectorAll("#brand span");
// const logoContainer = document.getElementById("mainLogo");
// const intro = document.getElementById("intro");
// const cookie= document.querySelector(".cookie")
// // Step 2: Letters appear one by one
// setTimeout(() => {
//   letters.forEach((letter, i) => {
//     letter.style.animation = `letterAppear 0.1s ease forwards`;
//     letter.style.animationDelay = `${i * 0.1}s`;
    
//   });
//   cookie.style.transform="translateX(-100%)";
// }, 2000);

// Step 3: Move logo + text to top smoothly
setTimeout(() => {
  logoContainer.classList.add("move-navbar");
}, 4000);

// Step 4: Remove peach background with fade-out
setTimeout(() => {
  intro.style.transition = "background 1s ease";
  intro.style.background = "transparent";
  document.body.style.background = "white";
  document.body.style.overflow = "auto";
}, 4000);
// video functionality

// const video = document.getElementById("myVideo");

// video.pause();

// video.addEventListener("click", () => {
//   if (video.paused) {
//     video.play();
//   } else {
//     video.pause();
//   }
// });

// banner section
const bannerVideo = document.querySelector(".crumbin_banner--wrapper");

setTimeout(() => {
  bannerVideo.classList.remove("hidden");
}, 4500);
// to show navbar
const header = document.querySelector(".crumbin_header--wrapper");

// Scroll par header show karo
window.addEventListener("scroll", () => {
  if (window.scrollY >= window.innerHeight) {
    header.style.display = "inline"; // show
  } else {
    header.style.display = "none";
  }
});
// hovering effect
const img1 = document.querySelector(".define-image-1");
const img2 = document.querySelector(".define-images-2");

// Hovering on img1
img1.addEventListener("mouseenter", () => {
  img1.style.transform = "translateY(100px)";
  img2.style.transform = "translateY(-100px)";
});
img1.addEventListener("mouseleave", () => {
  img1.style.transform = "translateY(0)";
  img2.style.transform = "translateY(0)";
});

// Hovering on img2
img2.addEventListener("mouseenter", () => {
  img2.style.transform = "translateY(-100px)";
  img1.style.transform = "translateY(100px)";
});
img2.addEventListener("mouseleave", () => {
  img2.style.transform = "translateY(0)";
  img1.style.transform = "translateY(0)";
});
// responsive navbar

let navBar = document.querySelector("#bar");
let navUl = document.querySelector(".navbar-crumbin ul");

navBar.addEventListener("click", () => {
  navUl.classList.toggle("open");
});

// slider controller
const nextBtn = document.querySelector(".first-arrow");
const prevBtn = document.querySelector(".second-arrow");
let swiper = document.querySelector(".mySwiper").swiper;

nextBtn.addEventListener("click", () => {
  swiper.slidePrev();
});

prevBtn.addEventListener("click", () => {
  swiper.slideNext();
}); 
// swiper.on('slideChange', function () {
