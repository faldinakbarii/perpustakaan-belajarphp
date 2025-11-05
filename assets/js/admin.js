        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function logout() {
            if(confirm('Apakah Anda yakin ingin logout?')) {
                window.location.href = '../auth/login.php';
            }
        }

        // Close sidebar when clicking on menu item on mobile
        if (window.innerWidth <= 768) {
            document.querySelectorAll('.menu-link').forEach(link => {
                link.addEventListener('click', () => {
                    toggleSidebar();
                });
            });
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('active');
                document.getElementById('overlay').classList.remove('active');
            }
        });