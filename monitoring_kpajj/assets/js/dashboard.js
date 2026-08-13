document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");
    const overlay = document.querySelector(".overlay");

    // Tombol hamburger
    menuToggle.addEventListener("click", function () {
        sidebar.classList.toggle("show");
        overlay.classList.toggle("show");
    });

    // Klik overlay untuk menutup sidebar
    overlay.addEventListener("click", function () {
        sidebar.classList.remove("show");
        overlay.classList.remove("show");
    });

    // Tutup sidebar saat memilih menu (mobile)
    document.querySelectorAll(".sidebar a").forEach(function (menu) {
        menu.addEventListener("click", function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove("show");
                overlay.classList.remove("show");
            }
        });
    });

    // Jika ukuran layar berubah ke desktop
    window.addEventListener("resize", function () {
        if (window.innerWidth > 768) {
            sidebar.classList.remove("show");
            overlay.classList.remove("show");
        }
    });

});