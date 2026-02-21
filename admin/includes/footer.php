            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const adminContent = document.querySelector('.admin-content');
            
            // For mobile screens (show/hide sidebar)
            if (window.innerWidth <= 991) {
                sidebar.classList.toggle('show');
            } else {
                // For desktop screens (collapse/expand sidebar)
                sidebar.classList.toggle('collapsed');
                adminContent.classList.toggle('expanded');
            }
        });

        // Handle window resize to ensure proper sidebar state
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const adminContent = document.querySelector('.admin-content');
            
            if (window.innerWidth > 991) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html>
