<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hbbk - Humanistisches Bildungs- und Begegnungszentrum Konstanz</title>    
    <?php include __DIR__ . '/inc/head.php';?>
</head>
<body class="bg-white">
    <?php include __DIR__ . '/inc/header.php';?>

    <main class="flex flex-col items-center">        

        <div class="container mx-auto max-w-8xl px-4 text-center text-xl gbs-petrol">

            <!-- Lightbox-Overlay -->
            <div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center">
              <div class="relative max-w-4xl max-h-screen mx-auto p-4">
                <img id="lightbox-img" src="" alt="Großes Bild" class="max-w-full max-h-screen">
                <button id="close-lightbox" class="absolute top-4 right-4 text-white text-2xl">&times;</button>
              </div>
            </div>

            <div class="text-left mt-10 max-w-8xl mx-0">
                <span class="text-xl font-semibold gbs-petrol">
                    &nbsp;
                </span>
            </div>
            <div class="text-left mt-10 max-w-8xl mx-0">
                <span class="text-xl font-semibold gbs-petrol">
                    Stellenausschreibungen
                </span>
            </div>
            <div class="text-left mt-10 max-w-8xl mx-0">
                <span class="text-base font-normal gbs-petrol">
                    Derzeit sind folgende ehrenamtliche Stellen offen:<br>
                    <br>
                    <ul class="ulchecked">
                        <li class="lichecked"><b><a href="rsc/261021 Stellenausschreibung Social-Media.odt" alt="Social-Media-Stelle">Social Media</a></b> gestalten statt nur scrollen!<br></li>
                        <li class="lichecked"><b><a href="rsc/261021 Stellenausschreibung Video.odt" alt="Video-Stelle">Videos</a></b> gestalten, die etwas bewegen!<br></li>
                    </ul>
                </span>
            </div>

        </div>

    </main>

    <?php include __DIR__ . '/inc/footer.php';?>
    <script src="/js/nav.js"></script>

</body>
</html>
