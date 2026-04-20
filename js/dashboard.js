// js/dashboard.js
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabLinks = document.querySelectorAll('.sidebar-nav a[data-tab]');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const tabId = this.dataset.tab;
            
            // Update active tab link
            tabLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Show active tab content
            tabContents.forEach(content => {
                content.classList.remove('active');
                if (content.id === tabId) {
                    content.classList.add('active');
                }
            });
        });
    });
    
    // Energy production chart
    const ctx = document.getElementById('energyChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Energy Production (kWh)',
                    data: [320, 350, 420, 480, 550, 580, 620, 610, 540, 460, 380, 340],
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Monthly Energy Production'
                    }
                }
            }
        });
    }
    
    // Mobile sidebar toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu');
    const sidebar = document.querySelector('.sidebar');
    
    if (mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
    }
    
    // Load user-specific data
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    if (currentUser) {
        // Load user's projects from localStorage
        const userProjects = JSON.parse(localStorage.getItem(`projects_${currentUser.id}`)) || [];
        if (userProjects.length > 0) {
            // Display user projects
            const projectsList = document.querySelector('.projects-list');
            if (projectsList) {
                projectsList.innerHTML = '';
                userProjects.forEach(project => {
                    const projectCard = document.createElement('div');
                    projectCard.className = 'project-card';
                    projectCard.innerHTML = `
                        <h3>${project.name}</h3>
                        <p>Installed: ${project.installDate}</p>
                        <p>System Size: ${project.size} kW</p>
                        <div class="progress-bar">
                            <div class="progress" style="width: ${project.progress}%"></div>
                        </div>
                        <span>${project.status}</span>
                    `;
                    projectsList.appendChild(projectCard);
                });
            }
        }
    }
});