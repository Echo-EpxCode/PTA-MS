// =========================================
// SIDEBAR TOGGLE
// =========================================

const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function toggleSidebar() {
    sidebar.classList.toggle('active');
    sidebarOverlay?.classList.toggle('active');
}

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', toggleSidebar);
}

if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', toggleSidebar);
}

// Close the sidebar after selecting a menu item on mobile devices.
const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
sidebarLinks.forEach((link) => {
    link.addEventListener('click', function () {
        if (window.innerWidth <= 991 && sidebar.classList.contains('active')) {
            toggleSidebar();
        }
    });
});

window.addEventListener('resize', function () {
    if (window.innerWidth > 991) {
        sidebar.classList.remove('active');
        sidebarOverlay?.classList.remove('active');
    }
});

// =====================================================
// GLOBAL PAGE LOADER
// =====================================================

const loader = document.getElementById('globalLoader');

window.addEventListener('load', function () {
    if (loader) {
        setTimeout(() => {
            loader.classList.add('loader-hidden');

            setTimeout(() => {
                loader.style.display = 'none';
            }, 300);
        }, 300); // small delay for smooth UX
    }
});

// Show loader when clicking links
document.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', function (e) {
        const href = this.getAttribute('href');

        if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
            if (loader) {
                loader.classList.remove('loader-hidden');
                loader.style.display = 'flex';
            }
        }
    });
});

// =====================================================
// DASHBOARD SKELETON HANDLER
// =====================================================

window.addEventListener('load', function () {
    const skeleton = document.getElementById('tableSkeleton');
    const realTable = document.getElementById('realTable');

    if (skeleton && realTable) {
        setTimeout(() => {
            skeleton.classList.add('d-none');
            realTable.classList.remove('d-none');
        }, 800); // simulate loading delay
    }
});
