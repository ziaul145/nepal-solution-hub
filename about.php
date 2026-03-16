<?php include 'includes/header.php'; ?>

<main class="about-page">
    <section class="about-hero">
        <div class="container">
            <span class="badge">Who We Are</span>
            <h1>Pioneering the <span class="text-gradient">Digital Frontier</span></h1>
            <p class="lead-text">Based in Kathmandu, IT Hub Solution is a collective of creative minds and technical
                experts dedicated to transforming complex challenges into elegant digital experiences.</p>
        </div>
    </section>

    <section class="mission-vision container">
        <div class="mv-card mission">
            <div class="mv-icon-wrap"><i class="fa-solid fa-rocket"></i></div>
            <h3>Our Mission</h3>
            <p>To empower businesses by delivering high-quality, scalable digital products that drive growth and set new
                industry standards.</p>
        </div>

        <div class="mv-card vision">
            <div class="mv-icon-wrap"><i class="fa-solid fa-eye"></i></div>
            <h3>Our Vision</h3>
            <p>To become a global leader in IT solutions, recognized for our commitment to innovation, design
                excellence, and client success.</p>
        </div>
    </section>

    <section class="about-stats container" id="stats-section">
        <div class="stat-item">
            <h2 class="text-gradient"><span class="stat-number" data-target="50">0</span>+</h2>
            <p>Projects Delivered</p>
        </div>
        <div class="stat-item">
            <h2 class="text-gradient"><span class="stat-number" data-target="20">0</span>+</h2>
            <p>Happy Clients</p>
        </div>
        <div class="stat-item">
            <h2 class="text-gradient"><span class="stat-number" data-target="5">0</span>+</h2>
            <p>Years Experience</p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<style>
    /* --- About Page Specific Styling --- */

    .about-page {
        padding-bottom: 100px;
    }

    .about-hero {
        padding: 180px 0 80px;
        text-align: center;
    }

    .lead-text {
        font-size: 1.25rem;
        color: var(--text-muted);
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.8;
    }

    /* Mission & Vision Grid */
    .mission-vision {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-top: 50px;
    }

    .mv-card {
        background: var(--glass);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 40px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        bbox-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
    }

    .mv-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(5, 7, 10, 0.9) 0%, rgba(0, 127, 255, 0.05) 100%);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 1;
        pointer-events: none;
    }

    body.light-mode .mv-card::after {
        background: linear-gradient(to top, rgba(240, 242, 245, 0.9) 0%, rgba(0, 127, 255, 0.05) 100%);
    }

    .mv-card>* {
        position: relative;
        z-index: 2;
    }

    .mv-card:hover {
        transform: translateY(-8px);
        border-color: var(--primary);
        box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 6px -1px, rgba(0, 0, 0, 0.06) 0px 2px 4px -1px;
    }

    .mv-card:hover::after {
        opacity: 1;
    }

    .mv-icon-wrap {
        font-size: 1.2rem;
        margin-bottom: 25px;
        background: rgba(0, 127, 255, 0.1);
        color: var(--primary);
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        border: 1px solid rgba(0, 127, 255, 0.2);
        transition: all 0.3s ease;
    }

    .mv-card:hover .mv-icon-wrap {
        background: var(--accent);
        color: #fff;
        transform: scale(1.1);
        border-color: var(--accent);
        box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 6px -1px, rgba(0, 0, 0, 0.06) 0px 2px 4px -1px;
    }

    .mv-card h3 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 15px;
        color: var(--text-main);
    }

    .mv-card p {
        font-size: 1.15rem;
        color: var(--text-muted);
        line-height: 1.7;
        margin: 0;
    }

    /* Stats Section */
    .about-stats {
        display: flex;
        justify-content: space-around;
        align-items: center;
        margin-top: 100px;
        padding: 60px;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 30px;
        text-align: center;
    }

    .stat-item h2 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 5px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .stat-number {
        display: inline-block;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .stat-number.counting {
        transform: scale(1.1);
    }

    .stat-item p {
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .mission-vision {
            grid-template-columns: 1fr;
        }

        .about-stats {
            flex-direction: column;
            gap: 40px;
        }

        .about-hero h1 {
            font-size: 2.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.stat-number');
        const duration = 1500; // Animation duration in milliseconds (1.5 seconds)

        const animateCounter = (counter) => {
            const target = +counter.getAttribute('data-target');
            const startTime = performance.now();
            counter.classList.add('counting');

            const updateCount = (currentTime) => {
                const elapsedTime = currentTime - startTime;
                const progress = Math.min(elapsedTime / duration, 1);
                
                // Optional: easeOutQuart for smoother deceleration at the end
                const easeOutProgress = 1 - Math.pow(1 - progress, 4);
                
                const currentCount = Math.floor(target * easeOutProgress);
                counter.innerText = currentCount;

                if (progress < 1) {
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target;
                    counter.classList.remove('counting');
                }
            };
            
            requestAnimationFrame(updateCount);
        };

        const observerOptions = {
            threshold: 0.5, // Trigger when 50% is visible
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    // Stop observing once animated
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            observer.observe(counter);
        });
    });
</script>