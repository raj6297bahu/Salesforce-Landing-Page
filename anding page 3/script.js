// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar background change on scroll
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = 'none';
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.platform-card, .pricing-card, .customers-text, .customers-visual, .hero-content, .hero-visual');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// Chart line animations
function animateChartLines() {
    const chartLines = document.querySelectorAll('.chart-line');
    chartLines.forEach((line, index) => {
        setTimeout(() => {
            line.style.height = line.style.height;
            line.style.opacity = '1';
        }, index * 200);
    });
}

// Animate chart when it comes into view
const chartObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateChartLines();
            chartObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

// Observe chart area
const chartArea = document.querySelector('.chart-area');
if (chartArea) {
    chartObserver.observe(chartArea);
}

// Counter animation for stats
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start);
        }
    }, 16);
}

// Animate stats when they come into view
const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const statNumbers = entry.target.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const text = stat.textContent;
                const number = parseInt(text.replace(/\D/g, ''));
                if (number) {
                    animateCounter(stat, number);
                }
            });
            statsObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

// Observe customer stats
const customerStats = document.querySelector('.customer-stats');
if (customerStats) {
    statsObserver.observe(customerStats);
}

// App navigation interactions
document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
        // Remove active class from all items
        document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
        // Add active class to clicked item
        item.classList.add('active');
        
        // Update app content based on navigation
        updateAppContent(item.textContent.toLowerCase());
    });
});

function updateAppContent(navName) {
    const metricCards = document.querySelectorAll('.metric-card');
    const chartLines = document.querySelectorAll('.chart-line');
    
    // Different data for different navigation items
    const data = {
        dashboard: {
            metrics: [
                { value: '$2.4M', label: 'Revenue' },
                { value: '1,247', label: 'Leads' }
            ],
            chartHeights: [60, 80, 45, 90, 70]
        },
        leads: {
            metrics: [
                { value: '892', label: 'New Leads' },
                { value: '156', label: 'Qualified' }
            ],
            chartHeights: [75, 65, 85, 70, 90]
        },
        deals: {
            metrics: [
                { value: '$1.8M', label: 'Pipeline' },
                { value: '45', label: 'Active Deals' }
            ],
            chartHeights: [50, 70, 60, 85, 75]
        }
    };
    
    if (data[navName]) {
        // Update metric cards
        metricCards.forEach((card, index) => {
            const value = card.querySelector('.metric-value');
            const label = card.querySelector('.metric-label');
            
            setTimeout(() => {
                value.textContent = data[navName].metrics[index].value;
                label.textContent = data[navName].metrics[index].label;
            }, 300 + index * 100);
        });
        
        // Update chart lines
        chartLines.forEach((line, index) => {
            setTimeout(() => {
                line.style.height = `${data[navName].chartHeights[index]}%`;
            }, 500 + index * 100);
        });
    }
}

// Button hover effects
document.querySelectorAll('.btn-primary, .btn-secondary, .btn-outline, .btn-text').forEach(button => {
    button.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-1px)';
    });
    
    button.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Gradient orb interactions
const orbs = document.querySelectorAll('.gradient-orb');
orbs.forEach((orb, index) => {
    orb.addEventListener('mouseenter', () => {
        orb.style.transform = 'scale(1.2) rotate(45deg)';
        orb.style.background = 'linear-gradient(135deg, rgba(1, 118, 211, 0.2), rgba(0, 86, 179, 0.2))';
    });
    
    orb.addEventListener('mouseleave', () => {
        orb.style.transform = '';
        orb.style.background = '';
    });
});

// Platform card interactions
document.querySelectorAll('.platform-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        const icon = card.querySelector('.card-icon');
        icon.style.transform = 'scale(1.1) rotate(5deg)';
    });
    
    card.addEventListener('mouseleave', () => {
        const icon = card.querySelector('.card-icon');
        icon.style.transform = 'scale(1) rotate(0deg)';
    });
});

// Pricing card interactions
document.querySelectorAll('.pricing-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        if (!card.classList.contains('featured')) {
            card.style.transform = 'translateY(-4px)';
        }
    });
    
    card.addEventListener('mouseleave', () => {
        if (!card.classList.contains('featured')) {
            card.style.transform = 'translateY(0)';
        }
    });
});

// Testimonial card animation
const testimonialCard = document.querySelector('.testimonial-card');
if (testimonialCard) {
    const testimonialObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                testimonialCard.style.animation = 'slideIn 0.8s ease-out';
            }
        });
    }, { threshold: 0.5 });
    
    testimonialObserver.observe(testimonialCard);
}

// Add slideIn animation to CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
`;
document.head.appendChild(style);

// Mobile menu functionality
const createMobileMenu = () => {
    const navbar = document.querySelector('.navbar');
    const navContainer = document.querySelector('.nav-container');
    
    // Create mobile menu button
    const mobileMenuBtn = document.createElement('button');
    mobileMenuBtn.className = 'mobile-menu-btn';
    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
    
    // Create mobile menu
    const mobileMenu = document.createElement('div');
    mobileMenu.className = 'mobile-menu';
    mobileMenu.innerHTML = `
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#platform">Platform</a></li>
            <li><a href="#customers">Customers</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    `;
    
    // Add mobile menu styles
    const mobileStyle = document.createElement('style');
    mobileStyle.textContent = `
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
                background: none;
                border: none;
                font-size: 1.5rem;
                color: #0176d3;
                cursor: pointer;
            }
            
            .mobile-menu {
                position: fixed;
                top: 80px;
                left: 0;
                right: 0;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                transform: translateY(-100%);
                transition: transform 0.3s ease;
                z-index: 999;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }
            
            .mobile-menu.active {
                transform: translateY(0);
            }
            
            .mobile-menu ul {
                list-style: none;
                padding: 2rem;
            }
            
            .mobile-menu ul li {
                margin-bottom: 1rem;
            }
            
            .mobile-menu ul li a {
                color: #666;
                text-decoration: none;
                font-weight: 500;
                display: block;
                padding: 0.5rem 0;
                transition: color 0.3s ease;
            }
            
            .mobile-menu ul li a:hover {
                color: #0176d3;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none;
            }
        }
    `;
    
    document.head.appendChild(mobileStyle);
    
    // Add mobile menu to navbar
    navContainer.appendChild(mobileMenuBtn);
    navbar.appendChild(mobileMenu);
    
    // Toggle mobile menu
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
    });
    
    // Close mobile menu when clicking on links
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
        });
    });
};

// Initialize mobile menu
document.addEventListener('DOMContentLoaded', createMobileMenu);

// Form handling for future API integration
document.querySelectorAll('button[class*="btn-primary"]').forEach(button => {
    button.addEventListener('click', (e) => {
        if (button.textContent.includes('Trial') || button.textContent.includes('Started')) {
            e.preventDefault();
            // Here you can add API call to Salesforce backend
            console.log('Minimalist button clicked - ready for API integration');
            alert('This will connect to Salesforce backend API when implemented');
        }
    });
});

// Add loading animation
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});

// Add scroll progress indicator
const createScrollProgress = () => {
    const progressBar = document.createElement('div');
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 2px;
        background: linear-gradient(90deg, #0176d3, #0056b3);
        z-index: 1001;
        transition: width 0.1s ease;
    `;
    document.body.appendChild(progressBar);
    
    window.addEventListener('scroll', () => {
        const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        progressBar.style.width = scrolled + '%';
    });
};

document.addEventListener('DOMContentLoaded', createScrollProgress);

// Add parallax effect for hero section
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');
    if (hero) {
        const rate = scrolled * -0.2;
        hero.style.transform = `translateY(${rate}px)`;
    }
});

// Add typing effect for hero title
function typeWriter(element, text, speed = 100) {
    let i = 0;
    element.innerHTML = '';
    
    function type() {
        if (i < text.length) {
            element.innerHTML += text.charAt(i);
            i++;
            setTimeout(type, speed);
        }
    }
    
    type();
}

// Initialize typing effect when hero comes into view
const heroTitle = document.querySelector('.hero-title');
if (heroTitle) {
    const titleObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const originalText = heroTitle.textContent;
                typeWriter(heroTitle, originalText, 50);
                titleObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    titleObserver.observe(heroTitle);
} 