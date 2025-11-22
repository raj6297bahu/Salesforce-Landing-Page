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
        navbar.style.background = 'rgba(10, 10, 10, 0.98)';
        navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.3)';
    } else {
        navbar.style.background = 'rgba(10, 10, 10, 0.95)';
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
    const animatedElements = document.querySelectorAll('.solution-card, .enterprise-text, .enterprise-visual, .hero-content, .hero-visual');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// Chart bar animations
function animateChartBars() {
    const chartBars = document.querySelectorAll('.chart-bar');
    chartBars.forEach((bar, index) => {
        setTimeout(() => {
            bar.style.height = bar.style.height;
            bar.style.opacity = '1';
        }, index * 200);
    });
}

// Animate chart when it comes into view
const chartObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateChartBars();
            chartObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

// Observe chart container
const chartContainer = document.querySelector('.chart-container');
if (chartContainer) {
    chartObserver.observe(chartContainer);
}

// Counter animation for metrics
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

// Animate metrics when they come into view
const metricsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const metricNumbers = entry.target.querySelectorAll('.metric-number');
            metricNumbers.forEach(metric => {
                const text = metric.textContent;
                const number = parseInt(text.replace(/\D/g, ''));
                if (number) {
                    animateCounter(metric, number);
                }
            });
            metricsObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

// Observe hero metrics
const heroMetrics = document.querySelector('.hero-metrics');
if (heroMetrics) {
    metricsObserver.observe(heroMetrics);
}

// Dashboard tab interactions
document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', () => {
        // Remove active class from all tabs
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        // Add active class to clicked tab
        tab.classList.add('active');
        
        // Update chart data based on tab
        updateChartData(tab.textContent.toLowerCase());
    });
});

function updateChartData(tabName) {
    const chartBars = document.querySelectorAll('.chart-bar');
    const dataPoints = document.querySelectorAll('.data-point');
    
    // Different data for different tabs
    const data = {
        sales: {
            bars: [60, 80, 45, 90, 70],
            points: [
                { label: 'Revenue', value: '$2.4M' },
                { label: 'Leads', value: '1,247' }
            ]
        },
        service: {
            bars: [75, 65, 85, 70, 90],
            points: [
                { label: 'Cases', value: '892' },
                { label: 'Satisfaction', value: '98%' }
            ]
        },
        marketing: {
            bars: [50, 70, 60, 85, 75],
            points: [
                { label: 'Campaigns', value: '156' },
                { label: 'Engagement', value: '24.5%' }
            ]
        }
    };
    
    if (data[tabName]) {
        // Update chart bars
        chartBars.forEach((bar, index) => {
            setTimeout(() => {
                bar.style.height = `${data[tabName].bars[index]}%`;
            }, index * 100);
        });
        
        // Update data points
        dataPoints.forEach((point, index) => {
            const label = point.querySelector('.point-label');
            const value = point.querySelector('.point-value');
            
            setTimeout(() => {
                label.textContent = data[tabName].points[index].label;
                value.textContent = data[tabName].points[index].value;
            }, 500 + index * 100);
        });
    }
}

// Button hover effects
document.querySelectorAll('.btn-primary, .btn-secondary, .btn-outline, .btn-ghost').forEach(button => {
    button.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
    });
    
    button.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Geometric shapes animation enhancement
const shapes = document.querySelectorAll('.shape');
shapes.forEach((shape, index) => {
    shape.addEventListener('mouseenter', () => {
        shape.style.transform = 'scale(1.2) rotate(45deg)';
        shape.style.background = 'linear-gradient(135deg, rgba(1, 118, 211, 0.2), rgba(0, 86, 179, 0.2))';
    });
    
    shape.addEventListener('mouseleave', () => {
        shape.style.transform = '';
        shape.style.background = '';
    });
});

// Parallax effect for hero section
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');
    if (hero) {
        const rate = scrolled * -0.3;
        hero.style.transform = `translateY(${rate}px)`;
    }
});

// Solution card interactions
document.querySelectorAll('.solution-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        const icon = card.querySelector('.solution-icon');
        icon.style.transform = 'scale(1.1) rotate(5deg)';
    });
    
    card.addEventListener('mouseleave', () => {
        const icon = card.querySelector('.solution-icon');
        icon.style.transform = 'scale(1) rotate(0deg)';
    });
});

// Security badge animation
const securityBadge = document.querySelector('.security-badge');
if (securityBadge) {
    const badgeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                securityBadge.style.animation = 'pulse 2s ease-in-out infinite';
            }
        });
    }, { threshold: 0.5 });
    
    badgeObserver.observe(securityBadge);
}

// Add pulse animation to CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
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
            <li><a href="#solutions">Solutions</a></li>
            <li><a href="#enterprise">Enterprise</a></li>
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
                background: rgba(10, 10, 10, 0.95);
                backdrop-filter: blur(20px);
                transform: translateY(-100%);
                transition: transform 0.3s ease;
                z-index: 999;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
                color: #a0aec0;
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
            console.log('Enterprise button clicked - ready for API integration');
            alert('This will connect to Salesforce Enterprise backend API when implemented');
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
        height: 3px;
        background: linear-gradient(90deg, #0176d3, #00d4ff);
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