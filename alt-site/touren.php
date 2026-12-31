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
                    Nein, ein Alpenverein sind wir nicht.
                </span>
            </div>
            <div class="text-left mt-10 max-w-8xl mx-0">
                <span class="text-base font-normal gbs-petrol">
                    Aber wer Lust und Laune hat, kann sich gerne zu Aktivitäten außerhalb des hbbk zusammenschließen (und hier ein paar Bilder hinterlassen).<br> 
                    Meist verabreden wir uns kurzfristig (das Wetter muss ja passen) über WhatsApp oder E-Mail.<br><br>
                    Wer mitmachen will: Gerne das <a href="https://hbbk-bodensee.org/#a-kontakt"><u>Kontaktformular</u></a> verwenden.
                </span>
            </div>

            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Alp Sigel, Juli 2026</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <div class="gallery grid grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-4 p-4">
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/PXL_20260709_095031016-thumb.jpg" onclick="openFullImage('img/tours/20260709_Alp_Sigel/PXL_20260709_095031016.jpg')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/PXL_20260709_095037002-thumb.jpg" onclick="openFullImage('img/tours/20260709_Alp_Sigel/PXL_20260709_095037002.jpg')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/PXL_20260709_095054334-thumb.jpg" onclick="openFullImage('img/tours/20260709_Alp_Sigel/PXL_20260709_095054334.jpg')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/PXL_20260709_103139239-thumb.jpg" onclick="openFullImage('img/tours/20260709_Alp_Sigel/PXL_20260709_103139239.jpg')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/PXL_20260709_121808787-thumb.jpg" onclick="openFullImage('img/tours/20260709_Alp_Sigel/PXL_20260709_121808787.jpg')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/PXL_20260709_141812537-thumb.jpg" onclick="openFullImage('img/tours/20260709_Alp_Sigel/PXL_20260709_141812537.jpg')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/IMG_7366-thumb.JPG" onclick="openFullImage('img/tours/20260709_Alp_Sigel/IMG_7366.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/IMG_7384-thumb.JPG" onclick="openFullImage('img/tours/20260709_Alp_Sigel/IMG_7384.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/IMG_7391-thumb.JPG" onclick="openFullImage('img/tours/20260709_Alp_Sigel/IMG_7391.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/IMG_7421-thumb.JPG" onclick="openFullImage('img/tours/20260709_Alp_Sigel/IMG_7421.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/20260709_Alp_Sigel/IMG_7430-thumb.JPG" onclick="openFullImage('img/tours/20260709_Alp_Sigel/IMG_7430.JPG')">
                </div>
            </div>

            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Hoher Kasten, Juli 2026</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <div class="gallery grid grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-4 p-4">
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7320-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7320.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7327-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7327.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7328-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7328.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7329-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7329.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7334-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7334.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7340-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7340.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7342-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7342.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202607_Hoher_Kasten/IMG_7347-thumb.JPG" onclick="openFullImage('img/tours/202607_Hoher_Kasten/IMG_7347.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" src="img/tours/202607_Hoher_Kasten/WhatsApp Image 2026-07-04 at 22.55.02-thumb.jpeg" onclick="openFullImage('img/tours/202607_Hoher_Kasten/WhatsApp Image 2026-07-04 at 22.55.02.jpeg')"><br>
                    <div class="w-full">
                        <span class="text-sm md:text-sm lg:text-base block">
                          Diesmal mit Rollstuhlbegleitung
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Ebenalp, Juni 2026</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <div class="gallery grid grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-4 p-4">
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/IMG_7175-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/IMG_7175.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/IMG_7183-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/IMG_7183.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/IMG_7191-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/IMG_7191.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/IMG_7192-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/IMG_7192.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/IMG_7202-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/IMG_7202.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/PXL_20260613_125051801-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/PXL_20260613_125051801.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/PXL_20260613_125324974-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/PXL_20260613_125324974.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202606_Ebenalp/PXL_20260613_125759885-thumb.JPG" onclick="openFullImage('img/tours/202606_Ebenalp/PXL_20260613_125759885.JPG')">
                </div>
            </div>

            <div class="relative flex items-center mt-10 md:mt-30 mb-8 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">SkepKon Regensburg, Mai 2026</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <div class="gallery grid grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-4 p-4">
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202605_SkepKon/SK1-aussen-thumb.JPG" onclick="openFullImage('img/tours/202605_SkepKon/SK1-aussen.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202605_SkepKon/SK2-thumb.JPG" onclick="openFullImage('img/tours/202605_SkepKon/SK2.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202605_SkepKon/SK3-UB-0-thumb.JPG" onclick="openFullImage('img/tours/202605_SkepKon/SK3-UB-0.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202605_SkepKon/SK4-UB1-thumb.JPG" onclick="openFullImage('img/tours/202605_SkepKon/SK4-UB1.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202605_SkepKon/SK5-UB2-thumb.JPG" onclick="openFullImage('img/tours/202605_SkepKon/SK5-UB2.JPG')">
                </div>
                <div class="gallery-item cursor-pointer hover:scale-105 transition-transform">
                    <img class="w-full h-32 object-cover rounded-lg shadow-md" loading="lazy" src="img/tours/202605_SkepKon/SK6-Gruppe-thumb.JPG" onclick="openFullImage('img/tours/202605_SkepKon/SK6-Gruppe.JPG')">
                </div>
            </div>

        </div>

    </main>

    <?php include __DIR__ . '/inc/footer.php';?>
    <script src="/js/nav.js"></script>

</body>
</html>
