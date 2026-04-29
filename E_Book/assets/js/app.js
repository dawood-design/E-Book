/**
 * E-Book Application Script
 * Logic: Implements reveal-on-scroll animations and interactive UI behaviors.
 */
document.addEventListener('DOMContentLoaded', () => {
    
    // Logic: Intersection Observer for Reveal-on-Scroll animations
    const revealCallback = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                // Once it's revealed, we don't need to observe it anymore
                observer.unobserve(entry.target);
            }
        });
    };

    const revealObserver = new IntersectionObserver(revealCallback, {
        threshold: 0.1 // Reveal when 10% of element is visible
    });

    const elementsToReveal = document.querySelectorAll('.fade-up, .fade-left, .fade-right, .zoom-in');
    elementsToReveal.forEach(el => revealObserver.observe(el));

    // Logic: Mouse Parallax for Hero Book Covers
    const heroSection = document.querySelector('.hero-section');
    const heroBooks = document.querySelectorAll('.hero-book-parallax');

    if (heroSection) {
        heroSection.addEventListener('mousemove', (e) => {
            const { clientX, clientY } = e;
            const xPos = (clientX / window.innerWidth - 0.5) * 30;
            const yPos = (clientY / window.innerHeight - 0.5) * 30;

            heroBooks.forEach(book => {
                book.style.transform = `perspective(1000px) rotateY(-10deg) translate(${xPos}px, ${yPos}px)`;
            });
        });
    }

    // Logic: Hyper-Animated Checkout Modal
    const modal = document.getElementById('checkoutModal');
    const loadingBar = document.getElementById('modalLoadingBar');
    const modalTitle = document.getElementById('modalProductTitle');

    window.showCheckout = (productName) => {
        if (!modal) return;
        
        modalTitle.innerText = `${productName}`;
        modal.style.display = 'flex';
        setTimeout(() => modal.classList.add('active'), 10);
        
        // Start Progress Bar
        loadingBar.style.width = '0%';
        setTimeout(() => {
            loadingBar.style.transition = 'width 2s ease-in-out';
            loadingBar.style.width = '100%';
        }, 100);
    };

    window.hideCheckout = () => {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.style.display = 'none';
            loadingBar.style.transition = 'none';
            loadingBar.style.width = '0%';
        }, 600);
    };
});
