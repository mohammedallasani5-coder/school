document.addEventListener('DOMContentLoaded', () => {
    // تفعيل القائمة في الهاتف
    const mobileMenuBtn = document.createElement('button');
    mobileMenuBtn.innerHTML = '☰';
    mobileMenuBtn.className = 'mobile-menu-btn';
    mobileMenuBtn.style.cssText = `
        display: none;
        background: none;
        border: none;
        font-size: 2rem;
        color: var(--primary-color);
        cursor: pointer;
    `;
    
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelector('.nav-links');
    
    // Add button only if mobile view might differ
    if (window.innerWidth <= 768) {
        mobileMenuBtn.style.display = 'block';
        navbar.insertBefore(mobileMenuBtn, navLinks);
    }

    mobileMenuBtn.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });

    // التقويم البسيط
    const calendarEl = document.getElementById('calendar-widget');
    if (calendarEl) {
        renderCalendar(calendarEl);
    }
});

function renderCalendar(element) {
    const today = new Date();
    const dateString = today.toLocaleDateString('ar-EG', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    element.innerHTML = `
        <div style="text-align: center;">
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">التقويم الأكاديمي</h3>
            <div style="font-size: 1.2rem; font-weight: bold; padding: 20px; background: #f0f7fa; border-radius: 10px;">
                ${dateString}
            </div>
            <p style="margin-top: 10px; color: #666;">لا توجد أحداث قريبة (تجريبي)</p>
        </div>
    `;
}
