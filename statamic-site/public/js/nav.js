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

// Reservierungs-Mails erstellen (aus inc/head.php der Altsite).
function sendMail(kind, subject, eventcode, anker) {
    const to = "info@hbbk-bodensee.org";
    let body;
    const backlink = "https://hbbk-bodensee.org/events#" + anker;

    if (kind === "Reservierung") {
        body =
            "Zur Reservierung bitte\n\n" +
            "- diese Mail mit Ihrem Namen und der gewünschten Anzahl Plätze ergänzen und absenden,\n" +
            "- den Eintrittspreis auf das unten angegebene Konto überweisen,\n" +
            "- Verwendungszweck: Ihr Name und der Veranstaltungscode '" + eventcode + "'.\n\n" +
            "Ihr Name: _____________\n" +
            "Anzahl Plätze: ______\n\n\n" +
            "Eintrittspreise: siehe " + backlink + "\n\n\n" +
            "BITTE BEACHTEN SIE:\n\n" +
            "Die Reservierung wird nur gültig durch rechtzeitige Überweisung des Eintrittspreises.\n" +
            "Sie verfällt, wenn 3 Tage vor der Veranstaltung kein Eingang des korrekten Betrags festgestellt wird.\n" +
            "In diesem Fall können Sie nur an der Abendkasse und ohne Reservierung bezahlen.\n\n\n" +
            "GBS-Bodensee e. V.\n" +
            "Volksbank Überlingen\n" +
            "DE12 6906 1800 0047 2737 06\n";
    } else if (kind === "Voranmeldung") {
        body =
            "Zur Voranmeldung bitte\n\n" +
            "- diese Mail mit Ihrem Namen und der gewünschten Anzahl Plätze ergänzen und absenden,\n\n" +
            "Ihr Name: _____________\n" +
            "Anzahl Plätze: ______\n\n\n" +
            "Eintrittspreise: diese Veranstaltung ist für Sie kostenfrei. Spenden zu unserer Kostendeckung sind willkommen.\n\n" +
            "Link zur Veranstaltung: " + backlink;
    } else {
        body =
            "Ups, hier ist etwas schiefgelaufen. Senden Sie diese Mail gerne dennoch ab, dann beheben wir den Fehler umgehend - danke!\n\n" +
            "Eventcode: '" + eventcode + "'\n\n" +
            "Link: " + backlink;
    }

    const mailtoLink = "mailto:" + to +
        "?subject=" + encodeURIComponent(subject) +
        "&body=" + encodeURIComponent(body);
    const a = document.createElement("a");
    a.href = mailtoLink;
    a.style.display = "none";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

// Event-Karten aufklappen; die frühere Tab-Logik entfällt bewusst.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.event-card').forEach(card => {
        const moreLessLink = card.querySelector('.more-less-btn');
        const eventDescription = card.querySelector('.event-description');
        if (!moreLessLink || !eventDescription) return;

        moreLessLink.addEventListener('click', event => {
            event.preventDefault();
            if (eventDescription.classList.contains('expanded')) {
                eventDescription.classList.remove('expanded');
                moreLessLink.innerHTML = '&#9660; Mehr ... ';
                eventDescription.style.maxHeight = '0px';
            } else {
                eventDescription.classList.add('expanded');
                eventDescription.style.maxHeight = eventDescription.scrollHeight + 'px';
                moreLessLink.innerHTML = '&#9650; Weniger';
            }
        });
    });
});

// Erfolgs-/Fehler-Toasts des Kontaktformulars auf der Startseite.
document.addEventListener('DOMContentLoaded', () => {
    if (window.location.pathname !== '/' && window.location.pathname !== '/index' && window.location.pathname !== '/index.php') return;
    const params = new URLSearchParams(window.location.search);
    if (!params.has('success') && !params.has('error')) return;

    const success = params.has('success');
    const notification = document.createElement('div');
    notification.className = `fixed top-15 right-4 ${success ? 'bg-green-500' : 'bg-red-500'} text-white p-4 rounded shadow-lg transform transition duration-500 translate-x-full opacity-0`;
    notification.textContent = success
        ? 'Vielen Dank, Ihre Nachricht wurde gesendet!'
        : 'Beim Senden der Nachricht ist ein Fehler aufgetreten. Bitte versuchen Sie es später noch einmal.';
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.classList.remove('translate-x-full');
        notification.classList.remove('opacity-0');
    }, 100);
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        notification.classList.add('opacity-0');
        setTimeout(() => notification.remove(), 500);
    }, 4000);
});