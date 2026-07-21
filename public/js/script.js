// --- Navbar Scroll & Transparency Transition ---
const navbar = document.getElementById("navbar");
window.addEventListener("scroll", () => {
    if (window.scrollY > 20) {
        navbar.classList.add("bg-white", "shadow-md");
        navbar.classList.remove("bg-white/80", "backdrop-blur-md", "py-2");
    } else {
        navbar.classList.add("bg-white/80", "backdrop-blur-md", "py-2");
        navbar.classList.remove("bg-white", "shadow-md");
    }
});

// --- Mobile Menu Toggle ---
const menuBtn = document.getElementById("menu-btn");
const mobileMenu = document.getElementById("mobile-menu");
const menuIcon = menuBtn.querySelector("i");

menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
    // Toggle icon bars to X
    if (mobileMenu.classList.contains("hidden")) {
        menuIcon.className = "fa-solid fa-bars text-2xl";
    } else {
        menuIcon.className = "fa-solid fa-xmark text-2xl";
    }
});

// Close mobile menu on link click
const mobileLinks = document.querySelectorAll(".mobile-nav-link");
mobileLinks.forEach((link) => {
    link.addEventListener("click", () => {
        mobileMenu.classList.add("hidden");
        menuIcon.className = "fa-solid fa-bars text-2xl";
    });
});

// --- Active Link Highlight on Scroll ---
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
    let current = "";
    sections.forEach((section) => {
        const sectionTop = section.offsetTop - 120;
        const sectionHeight = section.clientHeight;
        if (window.pageYOffset >= sectionTop) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach((link) => {
        link.classList.remove("active-nav");
        if (link.getAttribute("href").substring(1) === current) {
            link.classList.add("active-nav");
        }
    });
});

// modal
function openModal(id, nama, merk, harga) {
    document.getElementById("kendaraan_id").value = id;

    document.getElementById("modalNama").value = nama;
    document.getElementById("modalMerk").value = merk;

    document.getElementById("tanggal_pinjam").value = "";
    document.getElementById("tanggal_kembali").value = "";

    document.getElementById("pinjamModal").classList.remove("hidden");
    document.getElementById("pinjamModal").classList.add("flex");
}

function closeModal() {
    document.getElementById("pinjamModal").classList.remove("flex");
    document.getElementById("pinjamModal").classList.add("hidden");
}
