/**
 * ═══════════════════════════════════════════════════════════════════
 * MERP Modern Sidebar - Unified JavaScript
 * Shared across all modules
 * ═══════════════════════════════════════════════════════════════════
 */

(function() {
    'use strict';

    // Prevent duplicate initialization
    if (window.__MERP_SIDEBAR_INITIALIZED__) return;
    window.__MERP_SIDEBAR_INITIALIZED__ = true;

    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const desktopToggle = document.getElementById('sidebarToggle');
        const mobileToggle = document.getElementById('mobileMenuToggle');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const sidebarMenu = sidebar?.querySelector('.sidebar-menu');

        if (!sidebar) return;

        // ============================================
        // Desktop Sidebar Toggle
        // ============================================
        
        // Load saved state from localStorage (Desktop only)
        if (window.innerWidth > 991) {
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
            }
        }
        
        // Desktop Toggle Handler
        if (desktopToggle) {
            desktopToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                
                // Save state to localStorage
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            });
        }
        
        // ============================================
        // Mobile Sidebar Toggle
        // ============================================
        
        // Open Mobile Sidebar
        if (mobileToggle) {
            mobileToggle.addEventListener('click', function() {
                sidebar.classList.add('show');
                setTimeout(() => mobileOverlay?.classList.add('active'), 10);
            });
        }
        
        // Close Mobile Sidebar
        function closeMobileSidebar() {
            mobileOverlay?.classList.remove('active');
            setTimeout(() => sidebar.classList.remove('show'), 300);
        }
        
        // Close via overlay
        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', closeMobileSidebar);
        }
        
        // Close on nav link click (mobile)
        sidebar.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 991) closeMobileSidebar();
            });
        });
        
        // ESC to close mobile sidebar
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                closeMobileSidebar();
            }
        });
        
        // Handle resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                if (window.innerWidth > 991) {
                    sidebar.classList.remove('show');
                    mobileOverlay?.classList.remove('active');
                } else {
                    sidebar.classList.remove('collapsed');
                }
            }, 250);
        });
        
        // ============================================
        // Scroll Indicators
        // ============================================
        
        function updateScrollIndicators() {
            if (!sidebarMenu) return;
            
            const scrollTop = sidebarMenu.scrollTop;
            const scrollHeight = sidebarMenu.scrollHeight;
            const clientHeight = sidebarMenu.clientHeight;
            const scrollBottom = scrollHeight - scrollTop - clientHeight;
            
            // Show top indicator if scrolled down
            if (scrollTop > 10) {
                sidebarMenu.classList.add('has-scroll-top');
            } else {
                sidebarMenu.classList.remove('has-scroll-top');
            }
            
            // Show bottom indicator if can scroll down
            if (scrollBottom > 10) {
                sidebarMenu.classList.add('has-scroll-bottom');
            } else {
                sidebarMenu.classList.remove('has-scroll-bottom');
            }
        }
        
        // Update on scroll
        if (sidebarMenu) {
            sidebarMenu.addEventListener('scroll', updateScrollIndicators);
            
            // Initial check
            updateScrollIndicators();
            
            // Recheck on content change or resize
            window.addEventListener('resize', updateScrollIndicators);
            
            // Watch for DOM changes
            const resizeObserver = new ResizeObserver(updateScrollIndicators);
            resizeObserver.observe(sidebarMenu);
        }
    });
})();

