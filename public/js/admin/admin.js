document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('sidebarToggle');

    if (!sidebar || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {
        sidebar.classList.toggle('is-open');
    });

    document.addEventListener('click', function (event) {
        const clickedInsideSidebar = sidebar.contains(event.target);
        const clickedToggle = toggle.contains(event.target);

        if (
            window.innerWidth <= 760 &&
            !clickedInsideSidebar &&
            !clickedToggle
        ) {
            sidebar.classList.remove('is-open');
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            sidebar.classList.remove('is-open');
        }
    });
});
