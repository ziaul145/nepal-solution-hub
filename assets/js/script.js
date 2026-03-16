// ========== DARK MODE TOGGLE ==========
const themeToggle = document.getElementById('theme-toggle');
const body = document.body;

// Check for saved user preference
const currentTheme = localStorage.getItem('theme');

// Apply saved theme on page load
if (currentTheme === 'light') {
    body.classList.add('light-mode');
} else if (currentTheme === 'dark' || !currentTheme) {
    body.classList.remove('light-mode');
    localStorage.setItem('theme', 'dark');
}

// Toggle logic
if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        body.classList.toggle('light-mode');
        
        // Save preference
        if (body.classList.contains('light-mode')) {
            localStorage.setItem('theme', 'light');
        } else {
            localStorage.setItem('theme', 'dark');
        }
    });
}

// ========== MOBILE MENU TOGGLE ==========
const mobileMenu = document.getElementById('mobile-menu');
const navMenu = document.getElementById('nav-menu');

if (mobileMenu && navMenu) {
    mobileMenu.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Close menu when clicking a link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });
}

// ========== ACTIVE LINK HIGHLIGHT ==========
const currentLocation = window.location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('.nav-link').forEach(link => {
    const linkHref = link.getAttribute('href');
    if (linkHref === currentLocation) {
        link.classList.add('active');
    } else if (currentLocation === '' && linkHref === 'index.php') {
        link.classList.add('active');
    }
});

// ========== HERO TYPEWRITER EFFECT ==========
const typewriterTextElement = document.getElementById('typewriter-text');
if (typewriterTextElement) {
    const text1 = "Transforming Ideas into ";
    const text2 = "Digital Reality";
    
    let isDeleting = false;
    let charIndex1 = 0;
    let charIndex2 = 0;
    
    function typeEffect() {
        if (!isDeleting) {
            if (charIndex1 < text1.length) {
                charIndex1++;
            } else if (charIndex2 < text2.length) {
                charIndex2++;
            } else {
                setTimeout(() => {
                    isDeleting = true;
                    requestAnimationFrame(typeEffect);
                }, 2500); // Highlight hold time
                return;
            }
        } else {
            if (charIndex2 > 0) {
                charIndex2--;
            } else if (charIndex1 > 0) {
                charIndex1--;
            } else {
                isDeleting = false;
                setTimeout(() => {
                    requestAnimationFrame(typeEffect);
                }, 800); // Rest time before re-type
                return;
            }
        }
        
        const part1 = text1.substring(0, charIndex1);
        const part2 = text2.substring(0, charIndex2);
        
        let html = part1;
        if (part2.length > 0) {
            html += `<span class="text-gradient">${part2}</span>`;
        }
        
        typewriterTextElement.innerHTML = html;
        
        // Randomize speed slightly for realistic typing
        let typeSpeed = isDeleting ? 25 : (Math.random() * 40 + 40); 
        
        // Slight pause before typing important part
        if (charIndex1 === text1.length && charIndex2 === 0 && !isDeleting) {
            typeSpeed = 400; 
        }
        
        setTimeout(() => requestAnimationFrame(typeEffect), typeSpeed);
    }
    
    setTimeout(() => {
        requestAnimationFrame(typeEffect);
    }, 1000);
}