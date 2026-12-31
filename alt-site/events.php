<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hbbk - Events und Veranstaltungen</title>
    <?php include __DIR__ . '/inc/head.php';?>
</head>
<body class="bg-white">
    <?php include __DIR__ . '/inc/header.php';?>    

    <div class="mt-12">
        <!--div class="hero-overlay"></div-->
        <img src="/img/events-header.jpg" class="hero-image w-full">        
    </div>

    <main class="flex flex-col items-center min-h-screen pb-20 ">
        <div class="container mx-auto px-4 max-w-6xl">        

            <div class="flex justify-center mb-8">
                <button class="tab tab-active mr-4 px-4 py-2 focus:outline-none cursor-pointer" data-tab="future-events">Aktuelle Events</button>
                <button class="tab tab-inactive px-4 py-2 focus:outline-none cursor-pointer" data-tab="past-events">Vergangene Events</button>
                <button class="tab tab-inactive px-4 py-2 focus:outline-none cursor-pointer" data-tab="book-events">Events Buchen</button>
            </div>            

			<?php include __DIR__ . '/inc/future-events.php';?>    
			<?php include __DIR__ . '/inc/past-events.php';?>    
			<?php include __DIR__ . '/inc/book-events.php';?>    

		</div>
    </main>
    
    <?php include __DIR__ . '/inc/footer.php';?>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {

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

            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.tab;

                    tabs.forEach(t => t.classList.remove('tab-active', 'tab-inactive'));
                    tab.classList.add('tab-active');
                    tab.classList.remove('tab-inactive');

                    tabContents.forEach(content => content.classList.remove('active'));
                    document.getElementById(target).classList.add('active');
                });
            });

            const eventCards = document.querySelectorAll('.event-card');
            eventCards.forEach(card => {
                const mehrWenigerLink = card.querySelector('.more-less-btn');
                const eventDescription = card.querySelector('.event-description');

                if (mehrWenigerLink && eventDescription) { // Check if elements exist
                    mehrWenigerLink.addEventListener('click', (event) => {
                        event.preventDefault(); // Prevent default anchor behavior

                        if (eventDescription.classList.contains('expanded')) {
                            eventDescription.classList.remove('expanded');
                            mehrWenigerLink.innerHTML = '&#9660; Mehr ... ';
                            eventDescription.style.maxHeight = '0px'; // Collapse
                        } else {
                            eventDescription.classList.add('expanded');
                            eventDescription.style.maxHeight = eventDescription.scrollHeight + 'px'; // Expand
                            mehrWenigerLink.innerHTML = '&#9650; Weniger';
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
