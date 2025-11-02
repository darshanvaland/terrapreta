document.addEventListener("DOMContentLoaded", () => {
  const el = document.querySelector(".animate-text");

  // split only text nodes into span.word
  const splitText = node => {
    if (node.nodeType === 3) {
      node.replaceWith(...node.nodeValue.split(/(\s+)/).map(w =>
        /^\s+$/.test(w) ? document.createTextNode(w) :
        Object.assign(document.createElement("span"), { className: "word", textContent: w })
      ));
    } else if (node.nodeType === 1) {
      [...node.childNodes].forEach(splitText);
    }
  };

  splitText(el);
  el.classList.add("split-done");

  // animate words on scroll
  const trigger = el => {
    [...el.querySelectorAll(".word")].forEach((w,i) =>
      w.style.animationDelay = (i * 0.1) + "s"
    );
    el.classList.add("animate");
  };

  new IntersectionObserver((entries, obs) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        trigger(e.target);
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.2 }).observe(el);
});

// Spotlight slider 
new Swiper(".products-carousel", {
    slidesPerView: 1.2,
    spaceBetween: 13,
    centeredSlides: false, 
    speed: 900,
    loop: true, 
     autoplay: {
        delay: 2500, 
        disableOnInteraction: false
    },
    // navigation: {
    //     prevEl: ".products-carousel .swiper-left",
    //     nextEl: ".products-carousel .swiper-right"
    // },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    breakpoints: {
        100: {
            slidesPerView: 1
        },
        640: {
            slidesPerView: 2.3
        },
        1024: {
            slidesPerView: 3.2
        }
    }
});


var heroSlider = new Swiper(".banner-slider", {
  slidesPerView: 1,
  loop: true,
  effect: "fade",   // fade effect
  speed: 1000,      // transition speed
  autoplay: {
    delay: 3000, // 3 second ke baad next slide
    disableOnInteraction: false,
  },
  fadeEffect: {
    crossFade: true, // smooth fade transition
  },
});

// background images list (jitne slides utne hi background)
const bgImages = [
  "url(public/front/images/hero_prosolu.png)",
   "url(public/front/images/hero_terrapure.png)",
   "url(public/front/images/hero_liquid.png)",
  "url(public/front/images/hero_bionativ.png)",

];

// jab slide change ho
heroSlider.on("slideChange", function () {
  let index = heroSlider.realIndex; // current slide index
  document.querySelector(".hero_banner_bg").style.backgroundImage = bgImages[index];
});


// header part js

//product slider
$(document).ready(function(){
  $(".product-slider").owlCarousel({
    loop:true,
    margin:20,
    nav:false,
    dots:false,
    autoplay:true,
    autoplayTimeout:3000,
    responsive:{
        0:{ items:1 },
        576:{ items:2 },
        992:{ items:3 },
        1200:{ items:4 }
    }
  });
});


// =============== Loader Script ===============
//  const path = document.querySelector('path');
//         const loader = document.getElementById('page-loader');

//         path.addEventListener('animationend', (e) => {
//             if (e.animationName === 'fillUp') {
//                 // Hide loader
//                 loader.classList.add('hidden');
//             }
//         });

const path = document.querySelector('path');
const loader = document.getElementById('page-loader');

// Hide loader function
function hideLoader() {
  if (!loader.classList.contains('hidden')) {
    loader.classList.add('hidden');
  }
}

// Animation end listener
path.addEventListener('animationend', (e) => {
  if (e.animationName === 'fillUp') {
    hideLoader();
  }
});

// Fallback timeout (3s total animation time + buffer)
setTimeout(hideLoader, 3500);

    
    
document.querySelectorAll(".mega_menu_wrapper").forEach(wrapper => {
  wrapper.querySelectorAll(".title_24").forEach(title => {
    title.addEventListener("mouseenter", function () {
      // Remove active from titles & submenus inside this wrapper only
      wrapper.querySelectorAll(".title_24").forEach(t => t.classList.remove("active"));
      wrapper.querySelectorAll(".submenu").forEach(ul => ul.classList.remove("active"));

      // Add active to hovered title and its submenu
      this.classList.add("active");
      const targetId = this.getAttribute("data-target");
      const submenu = wrapper.querySelector(`#${targetId}`);
      if (submenu) submenu.classList.add("active");
    });
  });
});

// Show button after scrolling down X px
  document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('backToTop');
    if (!btn) return;

    const showAfter = 200; // px scrolled before showing

    function toggle() {
      if (window.scrollY > showAfter) btn.classList.add('visible');
      else btn.classList.remove('visible');
    }

    // initial check
    toggle();

    // listeners
    window.addEventListener('scroll', toggle, { passive: true });
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });
  
  
// ------------------------- product slider ----------------------------

new Swiper(".prod-det_slide", {
    slidesPerView: 1,
    spaceBetween: 13,
    centeredSlides: false, 
    speed: 900,
    loop: true, 
    autoplay: {
        delay: 2500, 
        disableOnInteraction: false
    },
    // No navigation arrows
    // No pagination dots
});









