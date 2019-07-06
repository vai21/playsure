<?php
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] != "on") {
	$url = "https://". $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
	header("Location: $url");
}
?>
<!DOCTYPE HTML>
<!--
	Phantom by HTML5 UP
	html5up.net | @ajlkn
	Free for personal and commercial use under the CCA 3.0 license (html5up.net/license)
-->
<html>
	<head>
		<title>Playsure</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="stylesheet" href="assets/css/main.css" />
		<!--[if lte IE 9]><link rel="stylesheet" href="assets/css/ie9.css" /><![endif]-->
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
		<!-- <link rel="shortcut icon" type="image/png" href="https://playsure.co/wp-content/uploads/2018/09/cropped-playsure-1-32x32.jpg"/> -->
	</head>
	<body>
		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Header -->
					<header id="header">
						<div class="inner">

							<!-- Logo -->
								<a href="/" class="logo">
									<!-- <span class="symbol"><img src="https://playsure.co/wp-content/uploads/2018/09/cropped-playsure-1-32x32.jpg" alt="" /></span> -->
									<span class="symbol">CO.</span>
									<span class="title">Playsure</span>
								</a>

							<!-- Nav -->
								<nav>
									<ul>
										<li><a href="#menu">Menu</a></li>
									</ul>
								</nav>

						</div>
					</header>

				<!-- Menu -->
					<nav id="menu">
						<h2>Menu</h2>
						<ul>
							<li><a href="/">Home</a></li>
							<!-- <li><a href="/portofolio/">Portofolio</a></li> -->
						</ul>
					</nav>

				<!-- Main -->
					<div id="main">
						<div class="inner">
							<header>
								<h1>Membuat Website & Aplikasi mobile sesuai keinginan anda</h1>
								<p>Kami adalah penyedia jasa pembuatan aplikasi website atau aplikasi mobile android dan iOS, berpengalaman dalam membuat berbagai macam projek. Berikut projek yang masih berjalan: Bukaka Mega Investama, POST, Getpark, Up In Smoke. Konsultasikan
								pembuatan website dan aplikasi mobile anda kepada kami <a href="#footer">disini</a>.</p>
							</header>
							<section class="tiles">
								<article class="style1">
									<span class="image">
										<img src="assets/images/prima.PNG" alt="" />
									</span>
									<a href="http://primaadjusterindo.com">
										<h2>Prima Adjusterindo</h2>
										<div class="content">
											<p>Konsultan asuransi di Jakarta.</p>
										</div>
									</a>
								</article>
								<article class="style2">
									<span class="image">
										<img src="assets/images/bmi.png" alt="" />
									</span>
									<a href="http://bukakamegainvestama.com">
										<h2>Bukaka Mega Investama</h2>
										<div class="content">
											<p>Website Company Profile Bukaka Mega Investama.</p>
										</div>
									</a>
								</article>
								<article class="style3">
									<span class="image">
										<img src="assets/images/upinsmoke.png" alt="" />
									</span>
									<a href="http://upinsmokeindo.com">
										<h2>Up In Smoke</h2>
										<div class="content">
											<p>Website restoran Up In Smoke Jakarta.</p>
										</div>
									</a>
								</article>
								<article class="style4">
									<span class="image">
										<img src="assets/images/aman.png" alt="" />
									</span>
									<a href="https://itunes.apple.com/us/app/aman/id1059647262?mt=8">
										<h2>Aman</h2>
										<div class="content">
											<p>Aplikasi pemanggil nomor darurat.</p>
										</div>
									</a>
								</article>
								<article class="style5">
									<span class="image">
										<img src="assets/images/ptkmh.png" alt="" />
									</span>
									<a href="http://ptkmh.com">
										<h2>PT. Kerinci Merangin Hidro</h2>
										<div class="content">
											<p>Website perusahaan PT. Kerinci Merangin Hidro.</p>
										</div>
									</a>
								</article>
							</section>
						</div>
					</div>

				<!-- Footer -->
					<footer id="footer">
						<div class="inner">
							<section>
								<h2>Follow</h2>
								<ul class="icons">
									<li><a href="http://github.com/vai21" class="icon style2 fa-github"><span class="label">GitHub</span></a></li>
									<li><a href="mailto:faisal@playsure.co" class="icon style2 fa-envelope-o"><span class="label">Faisal Email</span></a></li>
									<li><a href="mailto:aldo@playsure.co" class="icon style2 fa-envelope-o"><span class="label">Aldo Email</span></a></li>
								</ul>
							</section>
							<ul class="copyright">
								<li>&copy; Playsure.co. All rights reserved</li><li>Design: <a href="/">playsure.co & html5up</a></li>
							</ul>
						</div>
					</footer>

			</div>

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/skel.min.js"></script>
			<script src="assets/js/util.js"></script>
			<!--[if lte IE 8]><script src="assets/js/ie/respond.min.js"></script><![endif]-->
			<script src="assets/js/main.js"></script>
			<script>
			// Select all links with hashes
			$('a[href*="#"]')
			// Remove links that don't actually link to anything
			.not('[href="#"]')
			.not('[href="#0"]')
			.click(function(event) {
				// On-page links
				if (
				location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') 
				&& 
				location.hostname == this.hostname
				) {
				// Figure out element to scroll to
				var target = $(this.hash);
				target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
				// Does a scroll target exist?
				if (target.length) {
					// Only prevent default if animation is actually gonna happen
					event.preventDefault();
					$('html, body').animate({
					scrollTop: target.offset().top
					}, 1000, function() {
					// Callback after animation
					// Must change focus!
					var $target = $(target);
					$target.focus();
					if ($target.is(":focus")) { // Checking if the target was focused
						return false;
					} else {
						$target.attr('tabindex','-1'); // Adding tabindex for elements not focusable
						$target.focus(); // Set focus again
					};
					});
				}
				}
			});
			</script>

	</body>
</html>