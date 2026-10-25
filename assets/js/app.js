document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const appShell = document.querySelector('.app-shell');

    if (sidebarToggle && appShell) {
        sidebarToggle.addEventListener('click', function () {
            appShell.classList.toggle('sidebar-collapsed');
        });
    }
});
