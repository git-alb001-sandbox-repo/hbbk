<header class="fixed top-0 left-0 w-full bg-white py-2 px-4 flex items-center justify-between z-10 shadow-md">
	<div class="container mx-auto flex items-center justify-between">
		<div class="flex items-center mr-4">
			<a href="/" class="logo-swap" aria-label="hbbk Startseite">
				<img src="/img/hbbk-logo-cropped.svg" alt="hbbk-Logo" class="logo-big">
				<img src="/img/hbbk-logo.webp" alt="hbbk-Logo" class="logo-small">
			</a>
		</div>
		<div class="flex items-center">
			<a href="https://www.youtube.com/@GBS-Bodensee" target="_blank"><img src="/img/logos/yt_icon_red_digital.png" alt="Youtube" class="hero-image mr-3" style="height:30px;"></a>
			<a href="https://www.facebook.com/GbsKonstanz/" target="_blank"><img src="/img/logos/Facebook_Logo_Primary.png" alt="Facebook" class="hero-image mr-4" style="height:17px;"></a>
			<a href="https://www.instagram.com/gbs.bodensee/" target="_blank"><img src="/img/logos/Instagram_Glyph_Gradient.png" alt="Instagram" class="hero-image mr-4" style="height:17px;"></a>
			<a href="https://twitter.com/#!/gbs_bodensee" target="_blank"><img src="/img/logos/x-logo-black.png" alt="X" class="hero-image mr-8" style="height:15px;"></a>
		</div>
		<div class="hidden md:block">
			<nav>
				<ul class="flex space-x-2 lg:space-x-4">
					<li><a href="/events" 		class="text-teal-800 hover:text-green-400 transition-colors">Events</a></li>
					<li><a href="/#a-leitbild" 	class="text-teal-800 hover:text-green-400 transition-colors">Leitbild</a></li>
					<li><a href="/#a-angebot" 	class="text-teal-800 hover:text-green-400 transition-colors">Angebot</a></li>
					<li><a href="/themen" 		class="text-teal-800 hover:text-green-400 transition-colors">Themen</a></li>
					<li><a href="/touren" 		class="text-teal-800 hover:text-green-400 transition-colors">Touren</a></li>
					<li><a href="/team" 		class="text-teal-800 hover:text-green-400 transition-colors">Team</a></li>                        
					<li><a href="/bibliothek" 	class="text-teal-800 hover:text-green-400 transition-colors">Bibliothek</a></li>                        
					<li><a href="/stellen" 		class="text-teal-800 hover:text-green-400 transition-colors">Stellen</a></li>
					<li><a href="/#a-kontakt" 	class="text-teal-800 hover:text-green-400 transition-colors">Kontakt</a></li>
				</ul>
			</nav>
		</div>
		<div class="md:hidden flex items-center"> 
			<button id="hamburger-btn" class="text-teal-800 hover:text-sky-500 focus:outline-none" aria-label="Toggle Menu">
				<svg id="hamburger-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
					<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
				</svg>
				<svg id="close-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="hidden w-6 h-6">
					<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
				</svg>
			</button>
		</div>
	</div>
</header>

<div id="mobile-menu" class="fixed top-0 right-0 h-full w-64 bg-teal-800 shadow-lg z-20 transform menu-closed transition-transform duration-300 ease-in-out" style="top: 66px;">
	<div class="flex flex-col h-full">
		<div class="px-4 py-6">
			<nav>
				<ul class="flex flex-col space-y-4">
					<li><a href="/events" 		class="text-white hover:text-orange-400	transition-colors text-lg">Events</a></li>
					<li><a href="/#a-leitbild" 	class="text-white hover:text-gray-300	transition-colors text-lg">Leitbild</a></li>
					<li><a href="/#a-angebot" 	class="text-white hover:text-gray-300 	transition-colors text-lg">Angebot</a></li>
					<li><a href="/themen" 		class="text-white hover:text-gray-300 	transition-colors text-lg">Themen</a></li>
					<li><a href="/touren" 		class="text-white hover:text-gray-300 	transition-colors text-lg">Touren</a></li>
					<li><a href="/team" 		class="text-white hover:text-gray-300 	transition-colors text-lg">Team</a></li>                        
					<li><a href="/bibliothek" 	class="text-white hover:text-gray-300 	transition-colors text-lg">Bibliothek</a></li>                        
					<li><a href="/stellen" 		class="text-white hover:text-green-400 	transition-colors text-lg">Stellen</a></li>
					<li><a href="/#a-kontakt" 	class="text-white hover:text-green-400 	transition-colors text-lg">Kontakt</a></li>
				</ul>
			</nav>
		</div>
	</div>
</div>
