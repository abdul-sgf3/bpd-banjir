// =============================================
// SCRIPT JS - VALIDASI & INTERAKSI
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // Validasi form
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const required = form.querySelectorAll('[required]');
            let valid = true;
            
            required.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#e74c3c';
                    valid = false;
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            // Validasi email
            const emailFields = form.querySelectorAll('input[type="email"]');
            emailFields.forEach(email => {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (email.value && !emailRegex.test(email.value)) {
                    email.style.borderColor = '#e74c3c';
                    valid = false;
                    alert('Format email tidak valid!');
                }
            });
            
            // Validasi password
            const password = form.querySelector('input[type="password"]');
            const confirmPassword = form.querySelector('input[name="confirm_password"]');
            if (password && confirmPassword && password.value !== confirmPassword.value) {
                alert('Password dan konfirmasi password tidak cocok!');
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
            }
        });
    });
    
    // Auto dismiss alert
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Konfirmasi hapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
});