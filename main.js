window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (window.scrollY > 50) {
        header.style.background = '#14213D;';
    } else {
        header.style.background = 'transparent';
    }
});