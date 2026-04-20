// js/script.js - shared navigation & helpers
document.addEventListener('DOMContentLoaded', () => {
    // mobile toggle
    const toggleBtn = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');
    if(toggleBtn && navLinks){
        toggleBtn.addEventListener('click', () => {
            navLinks.classList.toggle('show');
        });
    }
    // active highlight helper
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.getAttribute('href') === currentPage){
            link.classList.add('active');
        }
    });
    // contact form feedback
    const contactForm = document.getElementById('contactForm');
    if(contactForm){
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            document.getElementById('formFeedback').innerHTML = '<span style="color:green;">✅ Thanks! Our team will reply within 24h.</span>';
            contactForm.reset();
        });
    }
    // Newsletter simulation
    const newsBtn = document.querySelector('.newsletter button');
    if(newsBtn){
        newsBtn.addEventListener('click', () => {
            const input = document.querySelector('.newsletter input');
            if(input.value.includes('@')) alert('Subscribed! Stay tuned for rebates.');
            else alert('Please enter valid email');
        });
    }
});