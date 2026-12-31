    <link rel="stylesheet" href="/css/styles.css">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="/favicon.ico" sizes="any" />
    <link rel="icon" href="/icon.svg" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    <link rel="manifest" href="/manifest.webmanifest" />
  
    <!-- Matomo -->
    <script>
    var _paq = window._paq = window._paq || [];
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    (function() {
        var u="https://hbbk.matomo.cloud/";
        _paq.push(['setTrackerUrl', u+'matomo.php']);
        _paq.push(['setSiteId', '1']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src='https://cdn.matomo.cloud/hbbk.matomo.cloud/matomo.js'; s.parentNode.insertBefore(g,s);
    })();
    </script>
    <!-- End Matomo Code -->

	<!-- Reservierungs-Mails erstellen -->
	<script>
	function sendMail(kind, subject, eventcode, anker) {
		const to = "info@hbbk-bodensee.org";
		let body;
		backlink = "https://hbbk-bodensee.org/events#" + anker;
		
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


		const mailtoLink =
			"mailto:" + to +
			"?subject=" + encodeURIComponent(subject) +
			"&body=" + encodeURIComponent(body);

		const a = document.createElement("a");
		
		a.href = mailtoLink;
		a.style.display = "none";

		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
	}
	</script>
	<!-- Ende Reservierungs-Mails -->
	