// nav.js – hbbk-bodensee.org
//
// Änderungen 08.12.2026 (Logo-Swap-Einbau):
//   1. Logo-Swap-Block VOR den Lightbox-Abschnitt gezogen (die Lightbox-Zuordnung
//      stürzte auf Seiten ohne Lightbox-Markup mit einem TypeError ab und hat
//      dadurch alles dahinter in dieser Datei stillgelegt).
//   2. Lightbox-Event-Listener existenzgesichert (null-Checks).
//   3. LOGO_SWAP_PUSH_CONTENT: optionaler Schalter, der den Seiteninhalt per
//      Body-Padding unter den fixeden Header schiebt. Beim Aktivieren am
//      Startseiten-Hero das mt-12 entfernen, sonst doppelter Abstand.

// Navigations-Menü.

document.addEventListener("DOMContentLoaded", function() {
    const hamburgerBtn = document.getElementById("hamburger-btn");
    const closeMenuBtn = document.getElementById("close-icon");
    const mobileMenu = document.getElementById("mobile-menu");
    const hamburgerIcon = document.getElementById("hamburger-icon");
    const closeIcon = document.getElementById("close-icon");
    const header = document.querySelector("header");

    hamburgerBtn.addEventListener("click", () => {
        mobileMenu.classList.remove("menu-closed");
        mobileMenu.classList.add("menu-open");
        hamburgerIcon.classList.add("hidden");
        closeIcon.classList.remove("hidden");
        mobileMenu.style.top = header.offsetHeight + "px";
    });

    closeIcon.addEventListener("click", (event) => {
        event.stopPropagation();
        mobileMenu.classList.remove("menu-open");
        mobileMenu.classList.add("menu-closed");
        hamburgerIcon.classList.remove("hidden");
        closeIcon.classList.add("hidden");
        mobileMenu.style.top = header.offsetHeight + "px";
    });

    // Add click event listeners for all links in the mobile menu
    document.querySelectorAll("#mobile-menu a").forEach(link => {
        link.addEventListener("click", () => {
            mobileMenu.classList.remove("menu-open");
            mobileMenu.classList.add("menu-closed");
            hamburgerIcon.classList.remove("hidden");
            closeIcon.classList.add("hidden");
            // Optional: adjust menu position if needed
            mobileMenu.style.top = header.offsetHeight + "px";
        });
    });
});

// Logo-Swap: ganz oben (scrollY <= 5 px) das große Logo in halber Größe,
// beim Scrollen nach unten das kleine Logo. Umschalten per CSS-Klasse
// 'at-top' am Wrapper .logo-swap (siehe Stylesheet).

// Wenn true, wird der Seiteninhalt per Body-Padding unter den (fixed) Header
// geschoben, damit der größere Header oben nichts verdeckt. Dann am
// Startseiten-Hero das mt-12 entfernen, sonst doppelter Abstand.
const LOGO_SWAP_PUSH_CONTENT = false;

document.addEventListener('DOMContentLoaded', () => {
    const logo = document.querySelector('.logo-swap');
    if (!logo) return;
    const header = document.querySelector('header');

    const update = () => {
        logo.classList.toggle('at-top', window.scrollY <= 5);
        if (LOGO_SWAP_PUSH_CONTENT && header) {
            document.body.style.paddingTop = header.offsetHeight + 'px';
        }
    };

    window.addEventListener('scroll', update, { passive: true });
    update(); // korrekter Zustand direkt beim Laden (auch bei Anker-Links)
});

// Für die Touren-Gallery.

// Funktion: Vollbild in der Lightbox öffnen (mit gerundeten Ecken)
function openFullImage(imageSrc) {
    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.getElementById("lightbox-img");

    lightboxImg.src = imageSrc;
    lightboxImg.classList.add("rounded-lg"); // Gerundete Ecken hinzufügen
    lightbox.classList.remove("hidden");
    lightbox.classList.add("flex");
    document.body.style.overflow = "hidden";
}

// Funktion: Lightbox schließen
function closeLightbox() {
    const lightbox = document.getElementById("lightbox");
    lightbox.classList.add("hidden");
    lightbox.classList.remove("flex");
    document.body.style.overflow = "auto";
}

// Event-Listener nur zuordnen, wenn die Lightbox auf dieser Seite existiert
// (verhindert den TypeError auf allen Seiten ohne Lightbox-Markup).
const lb = document.getElementById("lightbox");
if (lb) {
    // Event-Listener für Schließen-Button
    document.getElementById("close-lightbox").addEventListener("click", closeLightbox);

    // Event-Listener für Klick außerhalb des Bildes (optional)
    lb.addEventListener("click", (event) => {
        if (event.target === event.currentTarget) {
            closeLightbox();
        }
    });
}

// Event-Listener für ESC-Taste (nur wirksam, wenn die Lightbox offen ist)
document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    const lbEsc = document.getElementById("lightbox");
    if (lbEsc && !lbEsc.classList.contains("hidden")) {
        closeLightbox();
    }
});