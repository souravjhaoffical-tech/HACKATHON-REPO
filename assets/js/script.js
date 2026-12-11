
document.addEventListener("DOMContentLoaded", function () {

    // Mobile sidebar toggle
    const sidebar = document.querySelector(".sidebar");

    const menuButton = document.querySelector(".menu-toggle");

    if (sidebar && menuButton) {
        menuButton.addEventListener("click", function () {
            sidebar.classList.toggle("sidebar-open");
        });
    }

    // Active navigation link
    const currentPage = window.location.pathname.split("/").pop();

    document.querySelectorAll(".nav-link").forEach(function (link) {
        const linkPage = link.getAttribute("href").split("/").pop();

        if (linkPage === currentPage) {
            link.classList.add("active");
        }
    });

    // Confirmation before logout
    const logoutLink = document.querySelector(".logout-link");

    if (logoutLink) {
        logoutLink.addEventListener("click", function (event) {
            const confirmLogout = confirm("Are you sure you want to logout?");

            if (!confirmLogout) {
                event.preventDefault();
            }
        });
    }

});
