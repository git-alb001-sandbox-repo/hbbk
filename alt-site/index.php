<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hbbk - Humanistisches Bildungs- und Begegnungszentrum Konstanz</title>    
    <?php include __DIR__ . '/inc/head.php';?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" defer></script>
</head>
<body class="bg-white">
    <?php include __DIR__ . '/inc/header.php';?>

    <div class="mt-12 image-container">        
		<img src="img/hbbk-hero-4.jpg" class="hero-image w-full">
    </div>
    
    <main class="flex flex-col items-center">
    
<!--
    <div class="container mx-auto pl-4 w-full flex justify-center mt-10">
            <img src="img/hbbk-logo.svg" alt="hbbk-Logo" title="hbbk-Logo" class="max-w-lg flex-shrink-0">
        </div>
-->
        
        <div class="container mx-auto max-w-6xl px-4 text-center text-xl gbs-petrol">
            
            <span id="a-angebot"></span>
            <span>&nbsp;</span>
            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-sm mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Unser Angebot</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>
                                    
            <div class="text-justify text-gray-500">
                Das hbbk richtet sich an alle Menschen, die sich mit weltanschaulichen Fragen beschäftigen möchten. Wir fördern Humanismus, kritisches Denken, wissenschaftliches Arbeiten, Philosophie sowie die Idee einer offenen Gesellschaft. Gleichzeitig setzen wir uns kritisch mit Esoterik, Religion, Verschwörungsideologien, Sekten, religiösem Extremismus und Okkultismus auseinander. Unsere Arbeit basiert auf dem Prinzip der drei Bs:<br><br>Beratung, Bildung und Begegnung.
            </div>

            <ul class="list-none m-0 p-0 text-justify mt-10">
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Beratung</span>
                        <p class="-ms-8 sm:ms-0 mt-2 mb-3 text-gray-500">
                            Haben Sie ein persönliches Anliegen und wünschen sich ein vertrauliches Gespräch?
                            Dann bieten wir Ihnen gerne einen individuellen Beratungstermin im hbbk an. Unsere Gespräche basieren auf einem klärungs- und lösungsorientierten Beratungsansatz. Wenn Sie einen Termin vereinbaren möchten, nehmen Sie bitte Kontakt mit uns auf.
                        </p>
                        <p class="-ms-8 sm:ms-0">
                            <a href="/beratung" class="our-buttons">
                                Weiter zu Beratung ...
                            </a>
                        </p>
                    </div>
                </li>
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Bildung</span>
                        <p class="-ms-8 sm:ms-0 mt-2 mb-3 text-gray-500">
                            Im hbbk Forum bieten wir eine Vielzahl interaktiver Vorträge und Workshops an, stellen Arbeitsplätze sowie unsere Bibliothek für Interessierte zur Verfügung und entwickeln Angebote für Bildungseinrichtungen. Sie sind herzlich eingeladen, uns zu besuchen. Unsere Bildungsangebote sind kostenfrei. Da wir ausschließlich ehrenamtlich arbeiten, freuen wir uns über Spenden.
                        </p>
                        <p class="-ms-8 sm:ms-0">
                            <a href="/bildung" class="our-buttons ">
                                Weiter zu Bildung ...
                            </a>
                        </p>
                    </div>
                </li>
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Begegnung</span>                        
                        <p class="-ms-8 sm:ms-0 mt-2 mb-3 text-gray-500">
                            Das hbbk möchte ein Safe Space sein, in dem Sie Gleichgesinnte finden, sich austauschen und vernetzen können.
                        </p>
                        <p class="-ms-8 sm:ms-0">
                            <a href="/begegnung" class="our-buttons">
                                Weiter zu Begegnung ...
                            </a>
                        </p>
                    </div>
                </li>
            </ul>

<!-- besser raus (AW 261127)
            <blockquote class="bg-gray-100 border-l-8 light-green pl-4 md:pl-6 italic text-left pt-1 pb-4 rounded-tl-3xl rounded-br-3xl relative mt-20">
                <p class="relative text-lg text-gray-700 mt-5 pe-2 md:pe-4">
                    <span class="absolute -top-2 -left-4 text-6xl opacity-50">&ldquo;</span>
                    <span class="ms-5 text-lg">                    
                        Das hbbk hat den Anspruch, Menschen mit negativen ideologischen, religiösen oder esoterischen Erfahrungen aufzufangen, sie mit hilfreichen Fähigkeiten und Kompetenzen auszustatten und dabei wissenschaftsfeindliche, anti-aufklärerische sowie demokratieschädigende Strukturen durch konsequente Aufklärung zu schwächen.                    
                        Wir möchten Menschen dazu ermutigen, sich kritisch und eigenverantwortlich mit ihrer Umwelt auseinanderzusetzen und unterstützen die freie und persönliche Entwicklung unter Achtung der individuellen Bedürfnisse.</u>
                    <span class="absolute -bottom-6 text-6xl opacity-50">&rdquo;</span>
                </span>                
            </blockquote>
-->      
        </div>

        <div class="container mx-auto max-w-6xl px-4 text-center text-xl gbs-petrol">
            <span id="a-aktuelles"></span>
            <span>&nbsp;</span>
            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs--petrol">Events und Meldungen</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>
        </div>            

        <div class="container max-w-6xl grid grid-cols-2 md:grid-cols-4 gap-8 p-4">

            <a href="/events#diskussion-2027-01-07">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/Diskussionsnachmittag.png" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">Diskussionsnachmittag im Begegnungscafé</p>
                        <p class="aktuelles-subtitle text-gray-500">Thema diesmal: "Das Grundgesetz, Entstehung und Entwicklung"</p>
                    </div>
                </div>
            </a>
            <a href="/events#vortrag-2027-01-26">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/SKEPKON2026_Lennart_Neuhaus-177.jpg" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">Entwicklungspsychologie des Basiswissens</p>
                        <p class="aktuelles-subtitle text-gray-500">Warum pseudo&shy;wissen&shy;schaft&shy;liches Denken bereits im Kinder&shy;garten beginnt</p>
                    </div>
                </div>
            </a>
            <a href="/events#vortrag-2027-02-23">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/Anke-Hoeffler.JPG" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">Die unterschätzte Gewalt</p>
                        <p class="aktuelles-subtitle text-gray-500">Was die Daten über Krieg, Alltag und Familie verraten<br>
                        Prof. Dr. Anke Hoeffler</p>
                    </div>
                </div>
            </a>
            <a href="/events#film-2027-03-16">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/STERBEN-1q" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">Sterben ohne Gott</p>
                        <p class="aktuelles-subtitle text-gray-500">Film und Gespräch, u.a. mit Regisseur Moritz Terwesten</p>
                    </div>
                </div>
            </a>
<!--            <a href="/events#vortrag-2027-03-18">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/Jouanna Hassoun.jpeg" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">Israel und Palästina</p>
                        <p class="aktuelles-subtitle text-gray-500">Wie bleiben wir menschlich, wenn die Welt sich spaltet?<br>
                        Jouanna Hassoun<br>
                        <b>Konzil</b> (Speichersaal)</p>
                    </div>
                </div>
            </a>
-->
<!--            <a href="/events#vortrag-2027-04-13">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/Blessing-Barth.jpg" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">KI-Systeme und Kritisches Denken</p>
                        <p class="aktuelles-subtitle text-gray-500">Plausibel ist nicht dasselbe wie wahr</p>
                    </div>
                </div>
            </a>
-->
<!--            <a href="/events#vortrag-2027-06-01">
                <div class="cursor-pointer hover:scale-105 transition-transform">
                    <img src="/img/Volker Sommer mit Affe q.jpg" alt="Vortrag" class="w-full aspect-square object-cover shadow-md rounded">
                    <div class="p-4 text-left">
                        <p class="aktuelles-title">Der kultivierte Schimpanse</p>
                        <p class="aktuelles-subtitle text-gray-500">Zur Evolution des Wir-Gefühls.<br>Vortrag von Prof. Dr. Volker Sommer</p>
                    </div>
                </div>
            </a>
-->        </div>

        <div class="container mx-auto pl-4 w-full flex justify-center pl-0 mt-1">
            <a href="/mitglied-werden">
<!--                <img
                    src="img/Mitglied werden.png"
                    alt="Mitglied werden"
                    title="Mitglied werden"
                    class="w-48 border-1 rounded px-4 cursor-pointer hover:scale-105 transition-transform"
                    style="border-color: #006879; transform: rotate(20deg);"
                >
-->                <img
                    src="img/Mitglied werden.png"
                    alt="Mitglied werden"
                    title="Mitglied werden"
                    class="w-48 border-1 rounded px-4 cursor-pointer hover:scale-105 transition-transform"
                    style="border-color: #006879;"
                >
                <br><br><br>
            </a>
        </div>

        <div class="container mx-auto px-4 flex justify-center text-center text-xl mt-10 gbs-petrol font-bold">
            hbbk-Begegnungscafé
        </div>

        <div class="container mx-auto px-4 justify-center text-center gbs-petrol">
            Einmal wöchentlich: Diskussionsnachmittag <br>
            Donnerstags 17-19 Uhr <b>Achtung: ab 2027 geänderte Zeiten!</b><br>
            <br>
<!--            <i>Bitte die unterschiedlichen &uarr; Uhrzeiten &darr; beachten!</i><br>
            <br>
            Jeden letzten Donnerstag im Monat, 14-16 Uhr: Seniorencafé<br>
            <br>
-->            Termine im Einzelnen: siehe <b><a href="/events" class="">Events-Seite</a></b>
        </div>

        <div class="container mx-auto max-w-6xl px-4 text-center text-xl gbs-petrol">
            
            <span id="a-leitbild"></span>
            <span>&nbsp;</span>
            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs--petrol">Leitbild</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>
            
            <div class="text-gray-600 xxdark:text-gray-400 text-left md:text-justify xxmax-w-6xl xxmx-auto bg-orange-100 p-1 md:p-10 shadow-xl md:rounded-tl-3xl rounded-br-3xl">
                <p class="drop-cap">
                    Das Humanistische Bildungs- und Begegnungszentrum Konstanz (hbbk) arbeitet auf den ideellen Grundlagen des Evolutionären Humanismus (EH). 
                    Der EH geht von der Entwicklungsfähigkeit des Menschen aus und seiner Kompetenz, sich bessere Lebensbedingungen zu schaffen. 
                    Dabei orientiert er sich an der Offenen Gesellschaft und tritt konsequent für Freiheit, soziale Gerechtigkeit, Individualität und Selbstbestimmung ein 
                    sowie für die Förderung demokratischer Bestrebungen.
                </p>
                <p class="mt-5">
                    Der EH beruft sich auf die Werte der Aufklärung und die Methodik der kritischen Rationalität und bearbeitet seinen Gegenstand auf der Grundlage (natur-) 
                    wissenschaftlicher Erkenntnisse. Vor diesem Hintergrund betrachtet der EH den Menschen nicht als „Krone der Schöpfung“, sondern als Produkt der Evolution 
                    und somit als Teil der natürlichen Welt.
                </p>
                <p class="mt-5">
                    Als ethische Grundlage gilt das „Prinzip der gleichen Berücksichtigung gleicher Interessen“. Aus diesem Grund sind diskriminierende Ideologien wie Sexismus, 
                    Rassismus, Ethnozentrismus, Speziesismus und sozialdarwinistische Theorien mit dem EH unvereinbar.
                </p>
                <p class="mt-5">
                    Das Besondere am Evolutionären Humanismus ist, dass er als Weltanschauung in der Lage ist, Antworten auf existenzielle menschliche Grundfragen zu geben 
                    („Was ist gerecht?“, „Was passiert vor dem Leben und nach dem Tod?“, „Was ist der Sinn des Lebens?“) und gleichzeitig das Gebot der weltanschaulichen Neutralität 
                    im öffentlichen Raum strikt zu wahren.
                </p>
            </div>

            <span id="a-coop"></span>
            <span>&nbsp;</span>
            <div class="relative flex items-center mt-30 mb-8 max-w-sm mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Kooperationen</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <section class="">
                <div class="text-justify text-gray-500">
                    Wir sind uns unserer Wirkungs- und Verantwortungsgrenzen bewusst und haben deshalb ein Netzwerk unterschiedlicher Stellen aufgebaut, an die wir Ratsuchende verweisen, wenn andere Professionen besser zur Lösung des Problems geeignet erscheinen. Unser Beratungsteam besteht ausschließlich aus psychosozialem Fachpersonal, das aufgrund seiner Ausbildung und beruflichen Expertise qualifiziert ist, Beratungsarbeit zu leisten.
                </div>

                <h2 class="text-xl font-semibold gbs-petrol my-8 text-left">Unsere Kooperationspartner:</h2>
            
                <div class="max-w-7xl mx-auto">                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                        <div class="flex items-center justify-center">
                            <a href="https://www.konstanz.de/start" target="_blank">
                                <img src="img/logos/logo-konstanz.webp" title="Stadt Konstanz" alt="Stadt Konstanz">
                            </a>
                        </div>    
                        <div class="flex items-center justify-center">
                            <a href="https://www.dghs.de/" target="_blank">
                                <img src="img/logos/logo-dghs.webp" title="DGHS" alt="DGHS">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://amnesty-konstanz.de/" target="_blank">
                                <img src="img/logos/amnesty-kn.webp" title="Amnesty International Gruppe Konstanz" alt="Amnesty International Gruppe Konstanz">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://zebra-kino.de/" target="_blank">
                                <img src="img/logos/zebra-kino.webp" title="Zebra-Kino" alt="Zebra-Kino">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://frauenrechte.de/" target="_blank">
                                <img src="img/logos/tdf.webp" title="Terre des femmes" alt="Terre des femmes">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://www.pdh.eu/" target="_blank">
                                <img src="img/logos/pdh.webp" title="PdH" alt="PdH" class="w-60">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://zebra-bw.com/" target="_blank">
                                <img src="img/logos/zebra-bw.png" title="Zentrale Beratungsstelle für Weltanschauungsfragen BW" alt="Zentrale Beratungsstelle für Weltanschauungsfragen BW">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://frei-denken.ch/" target="_blank">
                                <img src="img/logos/freidenker.webp" title="Freidenker Schweiz" alt="Freidenker Schweiz">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://www.pastafari.eu/" target="_blank">
                                <img src="img/logos/Flying_Spaghetti_Monster_icon.svg" title="Kirche des Fliegenden Spaghettimonsters" alt="K.d.FSM">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://www.giordano-bruno-stiftung.de/" target="_blank">
                                <img src="img/logos/gbs-logo-small.webp" title="Giordano Bruno Stiftung" alt="Giordano Bruno Stiftung">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://exmuslim.de/" target="_blank">
                                <img src="img/logos/ZentralratExMuslime.png" title="Zentralrat der Ex-Muslime" alt="Zentralrat der Ex-Muslime">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://kortizes.de/" target="_blank">
                                <img src="img/logos/kortizes.jpg" title="Kortizes" alt="Kortizes">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://hans-albert-institut.de/" target="_blank">
                                <img src="img/logos/HAI.png" title="Hans Albert Institut" alt="Hans Albert Institut">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="http://evokids.de/" target="_blank">
                                <img src="img/logos/evokids.jpg" title="Evokids" alt="Evokids">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://suttner-studienwerk.de/" target="_blank">
                                <img src="img/logos/BvS.png" title="Bertha von Suttner Studienwerk" alt="Bertha von Suttner Studienwerk">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://www.alibri.de/" target="_blank">
                                <img src="img/logos/alibri.jpg" title="Alibri Verlag" alt="Alibri Verlag">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://bag-humanismus.de/" target="_blank">
                                <img src="img/logos/BAhS.png" title="Bundesarbeitsgemeinschaft humanistischer Studierender" alt="Bundesarbeitsgemeinschaft humanistischer Studierender">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://www.stuve-uni-kn.de/" target="_blank">
                                <img src="img/logos/StuVe.png" title="Studierendenvertretung Uni Konstanz" alt="Studierendenvertretung Uni Konstanz">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://konstanz-fuer-demokratie.de/" target="_blank">
                                <img src="img/logos/LogoKNfD.png" title="Konstanz für Demokratie" alt="Konstanz für Demokratie">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://konfessionsfrei.de/" target="_blank">
                                <img src="img/logos/ZKF.jpg" title="Zentralrat der Konfessionsfreien" alt="Zentralrat der Konfessionsfreien">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://weltanschauungsrecht.de/" target="_blank">
                                <img src="img/logos/ifw.png" title="Institut für Weltanschauungsrecht" alt="Institut für Weltanschauungsrecht">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://hpd.de/" target="_blank">
                                <img src="img/logos/hpd.png" title="Humanistischer Pressedienst" alt="Humanistischer Pressedienst">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://www.gwup.org/" target="_blank">
                                <img src="img/logos/GWUP.png" title="GWUP" alt="GWUP">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://fowid.de/" target="_blank">
                                <img src="img/logos/fowid.png" title="Forschungsgruppe Weltanschauungen in Deutschland" alt="Forschungsgruppe Weltanschauungen in Deutschland">
                            </a>
                        </div>
                        <div class="flex items-center justify-center">
                            <a href="https://cafe-mondial.org/" target="_blank">
                                <img src="img/logos/cafe_mondial.png" title="Café Mondial" alt="Café Mondial">
                            </a>
                        </div>
                    </div>
                </div>
            </section>


            <div class="relative flex items-center mt-30 mb-8 max-w-sm mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Ihre Unterstützung</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <section class="">
                <div class="text-justify text-gray-500">
                        Unser Beratungsangebot ist für Sie kostenfrei. Das hbbk wurde im Jahr 2025 durch das Bürgerbudget der Stadt Konstanz gefördert. Da wir ausschließlich ehrenamtlich arbeiten, sind wir zur Deckung unserer laufenden Kosten auf Spenden angewiesen.
                    <div class="mt-3">
                        <strong>Bitte unterstützen Sie unsere Vereinsarbeit mit einer Spende!</strong>
                    </div>
                    <div class="mt-5 flex justify-center">
							<a href="https://www.paypal.com/donate/?hosted_button_id=3PVYRE2YCXN8N" target="_blank"><img alt="" src="img/spendenbutton.png" width="81" height="81"></a> Danke.
                    </div>
                </div>                
            </section>

            <span id="a-kontakt"></span>
            <span>&nbsp;</span>
            <div class="relative flex items-center mt-30 mb-8 max-w-sm mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Kontakt</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>


            <div class="container mx-auto max-w-6xl md:px-4 mb-16 mt-20">
                <div class="bg-white shadow-lg rounded-tl-3xl rounded-br-3xl border-1 border-gray-200 overflow-hidden flex flex-col md:flex-row">
                    <!-- Address Information -->
                    <div class="md:w-1/2 p-4 text-left text-base md:border-r md:border-green-400 md:my-6">
                        <h3 class="text-xl font-semibold mb-4 md:-mt-4">Impressum / Anschrift</h3>
                        <div class="text-gray-700 text-sm">                            
                                <strong>Humanistisches Bildungs- und Begegnungszentrum Konstanz</strong>
                                <br><br>
                                Zähringerplatz 32
                                <br>
                                D - 78464 Konstanz
                                <br><br>
                                Das hbbk ist eine Einrichtung des Vereins <a href="https://gbs-bodensee.de" class="gbs-petrol" target="_blank">GBS-Bodensee e.V.</a>,
                                vertreten durch den Vorstand:
                                <br><br>
                                Erster Vorsitzender: Jürgen Röder<br />
                                Zweiter Vorsitzender: Andreas Leber<br />
                                Dritter Vorsitzender: Alexander Buhl
                                <br><br>
                                Vereinsregister: 702069
                                <br />
                                Registergericht: Amtsgericht Freiburg
                                <br><br>
                                &#69;&#45;&#77;&#97;&#105;&#108;&#58;&#32;&#105;&#110;&#102;&#111;&#64;&#104;&#98;&#98;&#107;&#45;&#98;&#111;&#100;&#101;&#110;&#115;&#101;&#101;&#46;&#111;&#114;&#103;
                                <br><br>
								GBS-Bodensee e. V.<br>
								Volksbank Überlingen<br>
								DE12 6906 1800 0047 2737 06<br>
                                <br><br>
                                Redaktionell verantwortlich:
                                <br>
                                Jürgen Röder
                                <br><br>
                                Verbraucher&shy;streit&shy;beilegung / Universal&shy;schlichtungs&shy;stelle:
                                <br>
                                <p>Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.
                                <br><br>
                                Quelle: <a href="https://www.e-recht24.de">e-recht24.de</a>
                        </div>
                    </div>
                    <!-- Contact Form -->
                    <div class="md:w-1/2 p-6 text-left">
                        <form action="contact-form.php" method="POST" class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium gbs-petrol">Name</label>
                                <input type="text" name="name" id="name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring focus:border-teal-500 xtext-base text-gray-600">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium gbs-petrol">E-Mail Adresse</label>
                                <input type="email" name="email" id="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring focus:border-teal-500 xtext-base text-gray-600">
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium gbs-petrol">Ihre Nachricht</label>
                                <textarea name="message" id="message" required rows="4" class="h-70 mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring focus:border-teal-500 text-base text-gray-600"></textarea>
                            </div>
                            <div class="flex items-center py-4">
                                <input type="checkbox" name="privacy" id="privacy" required class="h-4 w-4 focus:gbs-petrol border-gray-300 rounded">
                                <label for="privacy" class="ml-2 block text-sm gbs-petrol"><a href="pdf/datenschutzerklaerung.pdf"  target="_blank" rel="noopener"><u>Datenschutzerklärung</u></a> gelesen</label>
                            </div>
                            <div class="cf-turnstile" data-sitekey="0x4AAAAAABdiY-shYD4y8rUG" data-theme="light"></div>
                            <div class="flex mt-10">
                                <button type="submit" class="our-buttons">
									<img src="img/hbbk-arrow.svg" class="mr-1 w-5 h-5">Nachricht Absenden
								</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <?php include __DIR__ . '/inc/footer.php';?>
    <script src="/js/nav.js"></script>
    
     <!-- Notification Message (Output only if success parameter is present) -->
    <?php if(isset($_GET['success'])): ?>
        <script>            
            document.addEventListener("DOMContentLoaded", function() {
            // Create the notification element
            let notification = document.createElement("div");
            notification.className = "fixed top-15 right-4 bg-green-500 text-white p-4 rounded shadow-lg transform transition duration-500 translate-x-full opacity-0";
            notification.textContent = "Vielen Dank, Ihre Nachricht wurde gesendet!";
            document.body.appendChild(notification);
            
            // Trigger the slide-in effect after a short delay
            setTimeout(function() {
                notification.classList.remove("translate-x-full");
                notification.classList.remove("opacity-0");
            }, 100);
            
            // Hide the notification after 4 seconds
            setTimeout(function() {
                notification.classList.add("translate-x-full");
                notification.classList.add("opacity-0");
                // Optionally, remove the element after the transition ends
                setTimeout(function() {
                notification.remove();
                }, 500);
            }, 4000);
            });
        </script>
    <?php endif; ?>
    <?php if(isset($_GET['error'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let notification = document.createElement("div");
                notification.className = "fixed top-15 right-4 bg-red-500 text-white p-4 rounded shadow-lg transform transition duration-500 translate-x-full opacity-0";                                
                let errorMessage = "Beim Senden der Nachricht ist ein Fehler aufgetreten. Bitte versuchen Sie es später noch einmal.";                                
                notification.textContent = errorMessage;
                document.body.appendChild(notification);
                setTimeout(function() {
                    notification.classList.remove("translate-x-full");
                    notification.classList.remove("opacity-0");
                }, 100);
                setTimeout(function() {
                    notification.classList.add("translate-x-full");
                    notification.classList.add("opacity-0");
                    setTimeout(function() {
                        notification.remove();
                    }, 500);
                }, 4000);
            });
        </script>
    <?php endif; ?>
</body>
</html>
