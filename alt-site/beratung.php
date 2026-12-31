<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hbbk - Beratung</title>    
    <?php include __DIR__ . '/inc/head.php';?>
</head>
<body class="bg-white">
    <?php include __DIR__ . '/inc/header.php';?>

    <div class="mt-12">        
        <img src="img/beratung-hero.webp" class="hero-image w-full">
    </div>
    
    <main class="flex flex-col items-center mb-36">
        
        <div class="container mx-auto max-w-6xl px-4 text-center text-xl gbs-petrol">

            <div class="text-left mt-5">
                <a href="/#a-angebot">&leftarrow; Zurück zur Übersicht</a>
            </div>
                        
            <div class="relative flex items-center mt-10 md:mt-30 mb-16 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Unser Beratungsangebot</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>


            <div class="text-gray-600 text-left md:text-justify p-1 md:px-10">
                <p class="drop-cap">
                    Haben Sie ein persönliches Anliegen und wünschen sich ein vertrauliches Gespräch?
                    Dann bieten wir Ihnen gerne einen individuellen Beratungstermin im hbbk an. Unsere Gespräche basieren auf einem klärungs- und lösungsorientierten Beratungsansatz. Wenn Sie einen Termin vereinbaren möchten, nutzen Sie bitte unser Kontaktformular.
                </p>                
            </div>
            
            
            <ul class="list-none mt-10 p-0 text-left md:text-justify md:px-10">
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Erstgespräch:</span>
                        <p class="-ms-8 sm:ms-0 mt-2 text-gray-500">
                            In einem persönlichen Erstgespräch klären wir gemeinsam Ihr Anliegen und definieren konkrete Beratungsziele. Dabei prüfen wir, ob wir die richtige Anlaufstelle für Sie sind – und verweisen Sie bei Bedarf an eine passende Einrichtung weiter.
                        </p>
                    </div>
                </li>
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Weitere Beratungstermine:</span>
                        <p class="-ms-8 sm:ms-0 mt-2 text-gray-500">
                            In manchen Fällen genügt bereits ein Erstgespräch, um Ihr Anliegen zu klären. Sollte weiterer Unterstützungsbedarf bestehen, vereinbaren wir gerne weitere, individuell auf Ihre Bedürfnisse zugeschnittene Termine.
                        </p>
                    </div>
                </li>
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Abgrenzung zur Psychotherapie:</span>
                        <p class="-ms-8 sm:ms-0 mt-2 text-gray-500">
                            Unser Beratungsangebot richtet sich in der Regel auf klar abgegrenzte, konkrete Fragestellungen, die in einer überschaubaren Anzahl an Terminen bearbeitet werden können. Psychotherapie hingegen ist eine medizinische Behandlung psychischer Störungen und erfordert eine längerfristige Zusammenarbeit mit einer approbierten Psychotherapeutin oder einem Psychotherapeuten. Sollten sich im Verlauf der Beratung Hinweise auf eine psychische Erkrankung zeigen, unterstützen wir Sie gerne bei der Vermittlung an eine geeignete Stelle.
                        </p>
                    </div>
                </li>
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Schweigepflicht:</span>
                        <p class="-ms-8 sm:ms-0 mt-2 text-gray-500">
                            Unsere Beratungen sind vertraulich und unterliegen der Schweigepflicht. Das bedeutet, dass keine Informationen, die Sie uns anvertrauen, ohne Ihre ausdrückliche Zustimmung an Dritte weitergegeben werden dürfen.
                        </p>
                    </div>
                </li>
                <li class="flex items-start mb-10">
                    <img src="img/hbbk-arrow.svg" class="mr-2 flex-shrink-0 w-7 h-7">
                    <div>
                        <span class="leading-tight text-2xl">Kosten:</span>
                        <p class="-ms-8 sm:ms-0 mt-2 text-gray-500">
                            Unser Beratungsangebot ist für Sie kostenfrei. Das hbbk wird im Jahr 2025 durch das Bürgerbudget der Stadt Konstanz gefördert. Da wir ausschließlich ehrenamtlich arbeiten, sind wir zur Deckung unserer laufenden Kosten auf Spenden angewiesen.
                        </p>
                        <p class="-ms-8 sm:ms-0 mt-10 text-center">
                            <strong>Bitte unterstützen Sie unsere Vereinsarbeit mit einer Spende! Danke.</strong>
                        </p>
                        <div class="mt-5 flex justify-center">
                            <a href="https://www.paypal.com/donate/?hosted_button_id=3PVYRE2YCXN8N" target="_blank"><img alt="" src="img/spendenbutton.png" width="81" height="81" class=""></a>   
                        </div>
                    </div>
                </li>
            </ul


        </div>
    </main>

    <?php include __DIR__ . '/inc/footer.php';?>
    <script src="/js/nav.js"></script>

</body>
</html>
