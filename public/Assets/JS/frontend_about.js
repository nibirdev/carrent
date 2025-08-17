
//About Us Section with Reveal on Scroll
document.addEventListener("DOMContentLoaded", () => {
    const aboutSection = document.querySelector(".cab-about-section");

    function revealOnScroll() {
        const triggerPoint = window.innerHeight * 0.85;
        if (aboutSection.getBoundingClientRect().top < triggerPoint) {
            aboutSection.classList.add("visible");
        }
    }

    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
});



//Ridek Taxi Company Section with Carousel
document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector(".ridek-cards");
    const cards = document.querySelectorAll(".ridek-card");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    let index = 0;
    const cardWidth = cards[0].offsetWidth + 20; // 20 for margin

    function updateCarousel() {
        track.style.transform = `translateX(-${index * cardWidth}px)`;
    }

    nextBtn.addEventListener("click", () => {
        if (index < cards.length - 1) {
            index++;
            updateCarousel();
        }
    });

    prevBtn.addEventListener("click", () => {
        if (index > 0) {
            index--;
            updateCarousel();
        }
    });
});



//About Our Company Section
document.addEventListener("DOMContentLoaded", () => {
    const aboutSection = document.querySelector(".about-section");

    const revealOnScroll = () => {
        const sectionTop = aboutSection.getBoundingClientRect().top;
        const triggerPoint = window.innerHeight * 0.85;

        if (sectionTop < triggerPoint) {
            aboutSection.classList.add("visible");
        }
    };

    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
});


//Testimonials Section 
document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".testimonial-section");
    const track = document.querySelector(".testimonial-track");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const cards = document.querySelectorAll(".testimonial-card");

    let index = 0;
    let cardWidth = cards[0].offsetWidth + 20; // card + gap

    // Adjust cardWidth on window resize for responsiveness
    window.addEventListener("resize", () => {
        cardWidth = cards[0].offsetWidth + 20;
        updateCarousel();
    });

    function updateCarousel() {
        track.style.transform = `translateX(-${index * cardWidth}px)`;
    }

    // Looping carousel
    prevBtn.addEventListener("click", () => {
        index = (index - 1 + cards.length) % cards.length;
        updateCarousel();
    });

    nextBtn.addEventListener("click", () => {
        index = (index + 1) % cards.length;
        updateCarousel();
    });

    // Auto-slide every 4 seconds
    let autoSlide = setInterval(() => {
        index = (index + 1) % cards.length;
        updateCarousel();
    }, 4000);

    // Pause autoplay on hover
    section.addEventListener("mouseenter", () => clearInterval(autoSlide));
    section.addEventListener("mouseleave", () => {
        autoSlide = setInterval(() => {
            index = (index + 1) % cards.length;
            updateCarousel();
        }, 4000);
    });

    // Reveal animation on scroll
    function revealOnScroll() {
        const triggerPoint = window.innerHeight * 0.85;
        if (section.getBoundingClientRect().top < triggerPoint) {
            section.classList.add("visible");
        }
    }

    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
});



//Our Expert Drivers Section
document.addEventListener("DOMContentLoaded", () => {
    const driverCards = document.querySelectorAll(".driver-card");

    const revealOnScroll = () => {
        const triggerBottom = window.innerHeight * 0.85;

        driverCards.forEach((card, index) => {
            const cardTop = card.getBoundingClientRect().top;

            if (cardTop < triggerBottom) {
                setTimeout(() => {
                    card.classList.add("visible");
                }, index * 150); // stagger animation
            }
        });
    };

    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
});

