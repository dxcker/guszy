// BM CARRENTAL CHIANG RAI - JavaScript Functions

// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing mobile menu...');
    
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    console.log('Mobile menu button:', mobileMenuButton);
    console.log('Mobile menu:', mobileMenu);
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function(e) {
            console.log('Mobile menu button clicked!');
            e.preventDefault();
            e.stopPropagation();
            
            // Toggle menu visibility using show class
            mobileMenu.classList.toggle('show');
            
            // Toggle hamburger animation
            mobileMenuButton.classList.toggle('active');
            
            console.log('Menu show:', mobileMenu.classList.contains('show'));
            console.log('Button active:', mobileMenuButton.classList.contains('active'));
            
            // Prevent body scroll when menu is open
            if (mobileMenu.classList.contains('show')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (mobileMenu && mobileMenuButton) {
                if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                    mobileMenu.classList.remove('show');
                    mobileMenuButton.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        });
        
        // Close menu when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('show')) {
                mobileMenu.classList.remove('show');
                mobileMenuButton.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    } else {
        console.error('Mobile menu elements not found!');
    }
    
    // Enhanced Mobile Language Selection
    const thaiButton = document.querySelector('.language-option-thai');
    const englishButton = document.querySelector('.language-option-english');
    
    if (thaiButton && englishButton) {
        // Thai button click handler
        thaiButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from both buttons
            thaiButton.classList.remove('active');
            englishButton.classList.remove('active');
            
            // Add active class to Thai button
            thaiButton.classList.add('active');
            
            // Show success message
            showLanguageChangeMessage('ไทย');
        });
        
        // English button click handler
        englishButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from both buttons
            thaiButton.classList.remove('active');
            englishButton.classList.remove('active');
            
            // Add active class to English button
            englishButton.classList.add('active');
            
            // Show success message
            showLanguageChangeMessage('English');
        });
        
        // Set default active state (Thai)
        thaiButton.classList.add('active');
    }
    
});

// Function to show language change message
function showLanguageChangeMessage(language) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = 'language-notification';
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-check-circle text-amber-400 mr-2"></i>
            <span>เปลี่ยนภาษาเป็น ${language} แล้ว</span>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #1a1a1a;
        border: 1px solid #eab308;
        border-radius: 0.5rem;
        padding: 1rem;
        color: white;
        z-index: 9999;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        box-shadow: 0 4px 20px rgba(234, 179, 8, 0.3);
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Animate out and remove
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 2000);
}

// Form validation and handling
function validateBookingForm() {
    const pickupDate = document.getElementById('pickup-date');
    const dropoffDate = document.getElementById('dropoff-date');
    const carType = document.getElementById('car-type');
    
    if (!pickupDate.value) {
        alert('กรุณาเลือกวันที่รับรถ');
        return false;
    }
    
    if (!dropoffDate.value) {
        alert('กรุณาเลือกวันที่คืนรถ');
        return false;
    }
    
    if (new Date(dropoffDate.value) <= new Date(pickupDate.value)) {
        alert('วันที่คืนรถต้องมากกว่าวันที่รับรถ');
        return false;
    }
    
    if (carType.value === '') {
        alert('กรุณาเลือกประเภทรถ');
        return false;
    }
    
    return true;
}

// Set minimum date to today
function setMinDate() {
    const today = new Date().toISOString().split('T')[0];
    const pickupDate = document.getElementById('pickup-date');
    const dropoffDate = document.getElementById('dropoff-date');
    
    if (pickupDate) {
        pickupDate.min = today;
    }
    if (dropoffDate) {
        dropoffDate.min = today;
    }
}

// Update dropoff date minimum when pickup date changes
function updateDropoffMinDate() {
    const pickupDate = document.getElementById('pickup-date');
    const dropoffDate = document.getElementById('dropoff-date');
    
    if (pickupDate && dropoffDate) {
        pickupDate.addEventListener('change', function() {
            const pickupValue = new Date(pickupDate.value);
            pickupValue.setDate(pickupValue.getDate() + 1);
            dropoffDate.min = pickupValue.toISOString().split('T')[0];
            
            // If dropoff date is before new minimum, clear it
            if (dropoffDate.value && new Date(dropoffDate.value) <= new Date(pickupDate.value)) {
                dropoffDate.value = '';
            }
        });
    }
}

// Initialize all functions when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    setMinDate();
    updateDropoffMinDate();
    
    // Add form validation to booking forms
    const bookingForms = document.querySelectorAll('form[action="#"]');
    bookingForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateBookingForm()) {
                // Here you can add actual form submission logic
                alert('กำลังค้นหารถให้คุณ...');
            }
        });
    });
});

// Smooth scrolling for anchor links
function smoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Initialize smooth scrolling
document.addEventListener('DOMContentLoaded', smoothScroll);

// Contact Menu Functionality
function initContactMenu() {
    const contactMenuBtn = document.getElementById('contact-menu-btn');
    const contactMenu = document.getElementById('contact-menu');
    const chatWithUsBtn = document.getElementById('chat-with-us');
    
    if (contactMenuBtn && contactMenu) {
        contactMenuBtn.addEventListener('click', function() {
            contactMenu.classList.toggle('hidden');
        });
    }
    
    // Close contact menu when clicking outside
    document.addEventListener('click', function(event) {
        if (contactMenu && contactMenuBtn) {
            if (!contactMenu.contains(event.target) && !contactMenuBtn.contains(event.target)) {
                contactMenu.classList.add('hidden');
            }
        }
    });
    
    // Chat with us functionality
    if (chatWithUsBtn) {
        chatWithUsBtn.addEventListener('click', function() {
            // You can add your chat widget integration here
            alert('ระบบแชทจะเปิดใช้งานเร็วๆ นี้ กรุณาติดต่อผ่าน LINE หรือ Facebook Messenger');
            contactMenu.classList.add('hidden');
        });
    }
}

// Initialize contact menu when DOM is loaded
document.addEventListener('DOMContentLoaded', initContactMenu);
