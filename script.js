

// Sticky Navbar
window.addEventListener('scroll', function() {
    const nav = document.querySelector('.navbar');
    if (window.scrollY > 10) {
        nav.style.boxShadow = "0 2px 10px rgba(0,0,0,0.3)";
        nav.style.position = "sticky";
        nav.style.top = 0;
    } else {
        nav.style.boxShadow = "none";
    }
});