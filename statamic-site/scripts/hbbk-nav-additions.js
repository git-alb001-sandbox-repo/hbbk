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