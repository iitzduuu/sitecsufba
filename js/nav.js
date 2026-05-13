let nav = document.getElementById('nav');
let navPos = nav.getBoundingClientRect(); // Get fixed nav positions
let navFloatingContainer = document.getElementById('nav-modal-overlay');
let nextNavSibling = nav.nextElementSibling;
let buttonOpenNav = document.getElementById('open-nav');

buttonOpenNav.onclick = () => {
    navFloatingContainer.style.top = `${navPos.bottom}px`;
    navFloatingContainer.style.animationName = navFloatingContainer.classList.contains('open') ? 'close' : 'open';
    navFloatingContainer.classList.toggle('open');
    document.body.style.overflow = navFloatingContainer.classList.contains('open') ? 'hidden' : 'auto';
}

nextNavSibling.style.paddingTop = `${navPos.bottom + 20}px`; // Add extra padding of fixed navbar


window.onscroll = () => {
    if(window.scrollY < 20) {
        nav.style.boxShadow = 'none';
    } else {
        nav.style.boxShadow = '0px 10px 25px 0px rgba(0, 0, 0, 0.1)';

    }
}


