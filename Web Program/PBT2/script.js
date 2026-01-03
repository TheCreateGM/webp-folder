// Form validation for registration form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validate phone number
            const phone = document.getElementById('phone').value;
            const phonePattern = /^[0-9]{10,11}$/;
            
            if (!phonePattern.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number (10-11 digits)');
                return false;
            }
            
            // Validate family members
            const familyMembers = parseInt(document.getElementById('family_members').value);
            if (familyMembers < 1 || familyMembers > 10) {
                e.preventDefault();
                alert('Number of family members must be between 1 and 10');
                return false;
            }
            
            // Validate camping date (must be future date)
            const campingDate = new Date(document.getElementById('camping_date').value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (campingDate < today) {
                e.preventDefault();
                alert('Camping date must be in the future');
                return false;
            }
            
            // Validate photo file
            const photoInput = document.getElementById('photo');
            if (photoInput.files.length > 0) {
                const file = photoInput.files[0];
                const fileSize = file.size / 1024 / 1024; // Convert to MB
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                
                if (!allowedTypes.includes(file.type)) {
                    e.preventDefault();
                    alert('Please upload a valid image file (JPG, PNG, or GIF)');
                    return false;
                }
                
                if (fileSize > 5) {
                    e.preventDefault();
                    alert('Photo size must be less than 5MB');
                    return false;
                }
            }
            
            // Show loading message
            const submitBtn = form.querySelector('.submit-btn');
            submitBtn.textContent = 'Processing...';
            submitBtn.disabled = true;
        });
        
        // Real-time validation feedback
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                const phonePattern = /^[0-9]{10,11}$/;
                if (this.value && !phonePattern.test(this.value)) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = '#27ae60';
                }
            });
        }
        
        // Email validation feedback
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('input', function() {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailPattern.test(this.value)) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = '#27ae60';
                }
            });
        }
    }
});
