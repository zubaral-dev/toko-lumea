// LUMÉA Accessories Application Script

// Carousel functionality
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.slide');
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');
    const dots = document.querySelectorAll('.dot');
    let current = 0;
    const total = slides.length;
    const showSlide = (index) => {
        slides.forEach((slide, i) => {
            slide.classList.toggle('opacity-100', i === index);
            slide.classList.toggle('opacity-0', i !== index);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-amber-800', i === index);
            dot.classList.toggle('bg-white', i !== index);
        });
        current = index;
    };
    const nextSlide = () => showSlide((current + 1) % total);
    const prevSlide = () => showSlide((current - 1 + total) % total);
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            const idx = Number(dot.dataset.index);
            if (!isNaN(idx)) showSlide(idx);
        });
    });
    // Auto play every 5 seconds
    setInterval(nextSlide, 5000);

    // Navbar active link handling for anchor links
    const navLinks = document.querySelectorAll('nav a[data-nav]');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Remove active class from all
            navLinks.forEach(l => l.classList.remove('text-amber-800'));
            // Add active class to clicked
            link.classList.add('text-amber-800');
        });
    });
});

