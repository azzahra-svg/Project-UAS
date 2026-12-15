const kolomCari = document.getElementById("cariMenu");

if (kolomCari) {

    kolomCari.addEventListener("input", function () {
        const kata = this.value.toLowerCase().trim();
        const daftarProduk = document.querySelectorAll(
            "#daftarMenu .menu-card"
        );
        daftarProduk.forEach(function (kartu) {

            const isiKartu = kartu.textContent.toLowerCase();
            if (isiKartu.includes(kata)) {
                kartu.style.display = "";
            } else {
                kartu.style.display = "none";
            }
        });
    });
}

const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("nav-menu");

hamburger.addEventListener("click", function () {

    navMenu.classList.toggle("menu-hidden");
    const menuTerbuka = !navMenu.classList.contains("menu-hidden");
    hamburger.setAttribute("aria-expanded", menuTerbuka);

});
const navLinks = document.querySelectorAll(".nav-menu a");

navLinks.forEach(function(link) {
    link.addEventListener("click", function() {
        navMenu.classList.add("menu-hidden");
        hamburger.setAttribute("aria-expanded", "false");
    });
});

