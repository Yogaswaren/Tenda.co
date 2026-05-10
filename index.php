<?php
require_once 'admin/db.php';
$sql = "SELECT * FROM homepage_images";
$result = $conn->query($sql);
$images = [];
if ($result && $result->num_rows > 0) {
	while ($row = $result->fetch_assoc()) {
		$images[$row['section_name']] = $row['image_path'];
	}
}
// Dynamically assign all database variables to their respective PHP variables
// For example, row with section_name="tenda_rata_img_1" becomes $tenda_rata_img_1
foreach ($images as $key => $path) {
	${$key} = $path;
}

// Initialize previously single variables (just in case they were left in the HTML)
$hero_img = $images['hero_background'] ?? '';
// Since we seeded the DB, the specific vars like $tenda_rata_img_1 will now exist securely.
?>
<!doctype html>
<html lang="en-US">

<!-- Mirrored from sewatendaskb.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 03 Oct 2025 08:28:03 GMT -->

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />
	<style>
		img:is([sizes="auto" i], [sizes^="auto," i]) {
			contain-intrinsic-size: 3000px 1500px
		}
	</style>

	<!-- This site is optimized with the Yoast SEO plugin v22.4 - https://yoast.com/wordpress/plugins/seo/ -->
	<title>Home - Arjun Rental</title>
	<meta name="description"
		content="Sewa Tenda Profesional untuk Acara Anda. Tersedia berbagai jenis tenda untuk pesta, pernikahan, dan acara khusus lainnya. Dapatkan solusi tenda terbaik kami." />
	<link rel="canonical" href="index.html" />
	<meta property="og:locale" content="en_US" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="Home - Arjun rental" />
	<meta property="og:description"
		content="Sewa Tenda Profesional untuk Acara Anda. Tersedia berbagai jenis tenda untuk pesta, pernikahan, dan acara khusus lainnya. Dapatkan solusi tenda terbaik kami." />
	<meta property="og:site_name" content="Sewa Arjun Rental />
	<meta property=" article:modified_time" content="2025-09-20T02:53:55+00:00" />
	<meta property="og:image"
		content="https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy.jpeg" />
	<meta name="twitter:card" content="summary_large_image" />
	<script type="application/ld+json"
		class="yoast-schema-graph">{"@context":"https://schema.org","@graph":[{"@type":"WebPage","@id":"https://sewatendaskb.com/","url":"https://sewatendaskb.com/","name":"Home - Sewa Tenda","isPartOf":{"@id":"https://sewatendaskb.com/#website"},"about":{"@id":"https://sewatendaskb.com/#organization"},"primaryImageOfPage":{"@id":"https://sewatendaskb.com/#primaryimage"},"image":{"@id":"https://sewatendaskb.com/#primaryimage"},"thumbnailUrl":"https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy.jpeg","datePublished":"2023-08-25T05:17:05+00:00","dateModified":"2025-09-20T02:53:55+00:00","description":"Sewa Tenda Profesional untuk Acara Anda. Tersedia berbagai jenis tenda untuk pesta, pernikahan, dan acara khusus lainnya. Dapatkan solusi tenda terbaik kami.","breadcrumb":{"@id":"https://sewatendaskb.com/#breadcrumb"},"inLanguage":"en-US","potentialAction":[{"@type":"ReadAction","target":["https://sewatendaskb.com/"]}]},{"@type":"ImageObject","inLanguage":"en-US","@id":"https://sewatendaskb.com/#primaryimage","url":"https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy.jpeg","contentUrl":"https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy.jpeg","width":1280,"height":720},{"@type":"BreadcrumbList","@id":"https://sewatendaskb.com/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home"}]},{"@type":"WebSite","@id":"https://sewatendaskb.com/#website","url":"https://sewatendaskb.com/","name":"Sewa Tenda","description":"Pusat Penyewaan Tenda Jakarta","publisher":{"@id":"https://sewatendaskb.com/#organization"},"potentialAction":[{"@type":"SearchAction","target":{"@type":"EntryPoint","urlTemplate":"https://sewatendaskb.com/?s={search_term_string}"},"query-input":"required name=search_term_string"}],"inLanguage":"en-US"},{"@type":"Organization","@id":"https://sewatendaskb.com/#organization","name":"Sewa Tenda","url":"https://sewatendaskb.com/","logo":{"@type":"ImageObject","inLanguage":"en-US","@id":"https://sewatendaskb.com/#/schema/logo/image/","url":"https://sewatendaskb.com/wp-content/uploads/2023/08/logo-SKB.png","contentUrl":"https://sewatendaskb.com/wp-content/uploads/2023/08/logo-SKB.png","width":1095,"height":734,"caption":"Sewa Tenda"},"image":{"@id":"https://sewatendaskb.com/#/schema/logo/image/"},"sameAs":["https://instagram.com/sumberkreasibersama"]}]}</script>
	<!-- / Yoast SEO plugin. -->


	<link rel="alternate" type="application/rss+xml" title="Sewa Tenda &raquo; Feed" href="feed/index.html" />
	<link rel="alternate" type="application/rss+xml" title="Sewa Tenda &raquo; Comments Feed"
		href="comments/feed/index.html" />
	<script>
		window._wpemojiSettings = { "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/72x72\/", "ext": ".png", "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/svg\/", "svgExt": ".svg", "source": { "concatemoji": "https:\/\/sewatendaskb.com\/wp-includes\/js\/wp-emoji-release.min.js?ver=6.8.2" } };
		/*! This file is auto-generated */
		!function (s, n) { var o, i, e; function c(e) { try { var t = { supportTests: e, timestamp: (new Date).valueOf() }; sessionStorage.setItem(o, JSON.stringify(t)) } catch (e) { } } function p(e, t, n) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); var t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data), a = (e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0), new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data)); return t.every(function (e, t) { return e === a[t] }) } function u(e, t) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); for (var n = e.getImageData(16, 16, 1, 1), a = 0; a < n.data.length; a++)if (0 !== n.data[a]) return !1; return !0 } function f(e, t, n, a) { switch (t) { case "flag": return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\udde8\ud83c\uddf6", "\ud83c\udde8\u200b\ud83c\uddf6") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f"); case "emoji": return !a(e, "\ud83e\udedf") }return !1 } function g(e, t, n, a) { var r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : s.createElement("canvas"), o = r.getContext("2d", { willReadFrequently: !0 }), i = (o.textBaseline = "top", o.font = "600 32px Arial", {}); return e.forEach(function (e) { i[e] = t(o, e, n, a) }), i } function t(e) { var t = s.createElement("script"); t.src = e, t.defer = !0, s.head.appendChild(t) } "undefined" != typeof Promise && (o = "wpEmojiSettingsSupports", i = ["flag", "emoji"], n.supports = { everything: !0, everythingExceptFlag: !0 }, e = new Promise(function (e) { s.addEventListener("DOMContentLoaded", e, { once: !0 }) }), new Promise(function (t) { var n = function () { try { var e = JSON.parse(sessionStorage.getItem(o)); if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests } catch (e) { } return null }(); if (!n) { if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try { var e = "postMessage(" + g.toString() + "(" + [JSON.stringify(i), f.toString(), p.toString(), u.toString()].join(",") + "));", a = new Blob([e], { type: "text/javascript" }), r = new Worker(URL.createObjectURL(a), { name: "wpTestEmojiSupports" }); return void (r.onmessage = function (e) { c(n = e.data), r.terminate(), t(n) }) } catch (e) { } c(n = g(i, f, p, u)) } t(n) }).then(function (e) { for (var t in e) n.supports[t] = e[t], n.supports.everything = n.supports.everything && n.supports[t], "flag" !== t && (n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && n.supports[t]); n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && !n.supports.flag, n.DOMReady = !1, n.readyCallback = function () { n.DOMReady = !0 } }).then(function () { return e }).then(function () { var e; n.supports.everything || (n.readyCallback(), (e = n.source || {}).concatemoji ? t(e.concatemoji) : e.wpemoji && e.twemoji && (t(e.twemoji), t(e.wpemoji))) })) }((window, document), window._wpemojiSettings);
	</script>
	<link rel='stylesheet' id='elementor-frontend-css'
		href='wp-content/plugins/elementor/assets/css/frontend-lite.mince8e.css?ver=3.20.3' media='all' />
	<link rel='stylesheet' id='elementor-post-25-css'
		href='wp-content/uploads/elementor/css/post-256ea5.css?ver=1712318361' media='all' />
	<style id='wp-emoji-styles-inline-css'>
		img.wp-smiley,
		img.emoji {
			display: inline !important;
			border: none !important;
			box-shadow: none !important;
			height: 1em !important;
			width: 1em !important;
			margin: 0 0.07em !important;
			vertical-align: -0.1em !important;
			background: none !important;
			padding: 0 !important;
		}
	</style>
	<style id='classic-theme-styles-inline-css'>
		/*! This file is auto-generated */
		.wp-block-button__link {
			color: #fff;
			background-color: #32373c;
			border-radius: 9999px;
			box-shadow: none;
			text-decoration: none;
			padding: calc(.667em + 2px) calc(1.333em + 2px);
			font-size: 1.125em
		}

		.wp-block-file__button {
			background: #32373c;
			color: #fff;
			text-decoration: none
		}
	</style>
	<style id='safe-svg-svg-icon-style-inline-css'>
		.safe-svg-cover {
			text-align: center
		}

		.safe-svg-cover .safe-svg-inside {
			display: inline-block;
			max-width: 100%
		}

		.safe-svg-cover svg {
			height: 100%;
			max-height: 100%;
			max-width: 100%;
			width: 100%
		}
	</style>
	<link rel='stylesheet' id='nta-css-popup-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/ff6kymrk/1xzsg.css" media='all' />
	<style id='global-styles-inline-css'>
		:root {
			--wp--preset--aspect-ratio--square: 1;
			--wp--preset--aspect-ratio--4-3: 4/3;
			--wp--preset--aspect-ratio--3-4: 3/4;
			--wp--preset--aspect-ratio--3-2: 3/2;
			--wp--preset--aspect-ratio--2-3: 2/3;
			--wp--preset--aspect-ratio--16-9: 16/9;
			--wp--preset--aspect-ratio--9-16: 9/16;
			--wp--preset--color--black: #000000;
			--wp--preset--color--cyan-bluish-gray: #abb8c3;
			--wp--preset--color--white: #ffffff;
			--wp--preset--color--pale-pink: #f78da7;
			--wp--preset--color--vivid-red: #cf2e2e;
			--wp--preset--color--luminous-vivid-orange: #ff6900;
			--wp--preset--color--luminous-vivid-amber: #fcb900;
			--wp--preset--color--light-green-cyan: #7bdcb5;
			--wp--preset--color--vivid-green-cyan: #00d084;
			--wp--preset--color--pale-cyan-blue: #8ed1fc;
			--wp--preset--color--vivid-cyan-blue: #0693e3;
			--wp--preset--color--vivid-purple: #9b51e0;
			--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
			--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
			--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
			--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
			--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
			--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
			--wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
			--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
			--wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
			--wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
			--wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
			--wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
			--wp--preset--font-size--small: 13px;
			--wp--preset--font-size--medium: 20px;
			--wp--preset--font-size--large: 36px;
			--wp--preset--font-size--x-large: 42px;
			--wp--preset--spacing--20: 0.44rem;
			--wp--preset--spacing--30: 0.67rem;
			--wp--preset--spacing--40: 1rem;
			--wp--preset--spacing--50: 1.5rem;
			--wp--preset--spacing--60: 2.25rem;
			--wp--preset--spacing--70: 3.38rem;
			--wp--preset--spacing--80: 5.06rem;
			--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
			--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
			--wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
		}

		:where(.is-layout-flex) {
			gap: 0.5em;
		}

		:where(.is-layout-grid) {
			gap: 0.5em;
		}

		body .is-layout-flex {
			display: flex;
		}

		.is-layout-flex {
			flex-wrap: wrap;
			align-items: center;
		}

		.is-layout-flex> :is(*, div) {
			margin: 0;
		}

		body .is-layout-grid {
			display: grid;
		}

		.is-layout-grid> :is(*, div) {
			margin: 0;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		.has-black-color {
			color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-color {
			color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-color {
			color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-color {
			color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-color {
			color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-color {
			color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-color {
			color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-color {
			color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-color {
			color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-color {
			color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-color {
			color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-color {
			color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-background-color {
			background-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-background-color {
			background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-background-color {
			background-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-background-color {
			background-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-background-color {
			background-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-background-color {
			background-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-background-color {
			background-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-background-color {
			background-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-background-color {
			background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-background-color {
			background-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-border-color {
			border-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-border-color {
			border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-border-color {
			border-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-border-color {
			border-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-border-color {
			border-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-border-color {
			border-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-border-color {
			border-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-border-color {
			border-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-border-color {
			border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-border-color {
			border-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-vivid-cyan-blue-to-vivid-purple-gradient-background {
			background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
		}

		.has-light-green-cyan-to-vivid-green-cyan-gradient-background {
			background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
		}

		.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-orange-to-vivid-red-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
		}

		.has-very-light-gray-to-cyan-bluish-gray-gradient-background {
			background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
		}

		.has-cool-to-warm-spectrum-gradient-background {
			background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
		}

		.has-blush-light-purple-gradient-background {
			background: var(--wp--preset--gradient--blush-light-purple) !important;
		}

		.has-blush-bordeaux-gradient-background {
			background: var(--wp--preset--gradient--blush-bordeaux) !important;
		}

		.has-luminous-dusk-gradient-background {
			background: var(--wp--preset--gradient--luminous-dusk) !important;
		}

		.has-pale-ocean-gradient-background {
			background: var(--wp--preset--gradient--pale-ocean) !important;
		}

		.has-electric-grass-gradient-background {
			background: var(--wp--preset--gradient--electric-grass) !important;
		}

		.has-midnight-gradient-background {
			background: var(--wp--preset--gradient--midnight) !important;
		}

		.has-small-font-size {
			font-size: var(--wp--preset--font-size--small) !important;
		}

		.has-medium-font-size {
			font-size: var(--wp--preset--font-size--medium) !important;
		}

		.has-large-font-size {
			font-size: var(--wp--preset--font-size--large) !important;
		}

		.has-x-large-font-size {
			font-size: var(--wp--preset--font-size--x-large) !important;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:root :where(.wp-block-pullquote) {
			font-size: 1.5em;
			line-height: 1.6;
		}
	</style>
	<link rel='stylesheet' id='hello-elementor-css' href='wp-content/themes/hello-elementor/style.min41fe.css?ver=3.0.1'
		media='all' />
	<link rel='stylesheet' id='hello-elementor-theme-style-css'
		href='wp-content/themes/hello-elementor/theme.min41fe.css?ver=3.0.1' media='all' />
	<link rel='stylesheet' id='hello-elementor-header-footer-css'
		href='wp-content/themes/hello-elementor/header-footer.min41fe.css?ver=3.0.1' media='all' />
	<link rel='stylesheet' id='elementor-post-6-css'
		href='wp-content/uploads/elementor/css/post-66ea5.css?ver=1712318361' media='all' />
	<link rel='stylesheet' id='elementor-icons-css'
		href='wp-content/plugins/elementor/assets/lib/eicons/css/elementor-icons.mind54b.css?ver=5.29.0' media='all' />
	<link rel='stylesheet' id='swiper-css'
		href='wp-content/plugins/elementor/assets/lib/swiper/v8/css/swiper.min94a4.css?ver=8.4.5' media='all' />
	<link rel='stylesheet' id='elementor-pro-css'
		href='wp-content/plugins/elementor-pro/assets/css/frontend-lite.min7329.css?ver=3.20.2' media='all' />
	<link rel='stylesheet' id='elementor-global-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/8a5qpk9x/1xzsg.css" media='all' />
	<link rel='stylesheet' id='elementor-post-42-css'
		href='wp-content/uploads/elementor/css/post-422b16.css?ver=1758336865' media='all' />
	<link rel='stylesheet' id='elementor-post-8-css'
		href='wp-content/uploads/elementor/css/post-8e300.css?ver=1741943362' media='all' />
	<link rel='stylesheet' id='elementor-icons-ekiticons-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/kwwsh6zn/1xzsg.css" media='all' />
	<link rel='stylesheet' id='ekit-widget-styles-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/f1ud6wqe/1xzsg.css" media='all' />
	<link rel='stylesheet' id='ekit-widget-styles-pro-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/8lwdk5kn/1xzsg.css" media='all' />
	<link rel='stylesheet' id='ekit-responsive-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/89mw2t6j/1xzsg.css" media='all' />
	<link rel='stylesheet' id='google-fonts-1-css'
		href='https://fonts.googleapis.com/css?family=Lato%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7CRoboto%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7CRoboto+Slab%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7CRaleway%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7COpen+Sans%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7CPlayfair+Display%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7CPoppins%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2C400%2C400italic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic&#038;display=swap&#038;ver=6.8.2'
		media='all' />
	<link rel='stylesheet' id='elementor-icons-shared-0-css'
		href='wp-content/plugins/elementor/assets/lib/font-awesome/css/fontawesome.min52d5.css?ver=5.15.3'
		media='all' />
	<link rel='stylesheet' id='elementor-icons-fa-solid-css'
		href='wp-content/plugins/elementor/assets/lib/font-awesome/css/solid.min52d5.css?ver=5.15.3' media='all' />
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<script src="wp-includes/js/jquery/jquery.minf43b.js?ver=3.7.1" id="jquery-core-js"></script>
	<script src="wp-includes/js/jquery/jquery-migrate.min5589.js?ver=3.4.1" id="jquery-migrate-js"></script>
	<link rel="https://api.w.org/" href="wp-json/index.html" />
	<link rel="alternate" title="JSON" type="application/json" href="wp-json/wp/v2/pages/42.json" />
	<link rel="EditURI" type="application/rsd+xml" title="RSD" href="xmlrpc0db0.html?rsd" />
	<meta name="generator" content="WordPress 6.8.2" />
	<link rel='shortlink' href='index.html' />
	<link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed"
		href="wp-json/oembed/1.0/embedb47f.json?url=https%3A%2F%2Fsewatendaskb.com%2F" />
	<link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed"
		href="wp-json/oembed/1.0/embedaf27?url=https%3A%2F%2Fsewatendaskb.com%2F&amp;format=xml" />
	<!-- Google Tag Manager -->
	<script>(function (w, d, s, l, i) {
			w[l] = w[l] || []; w[l].push({
				'gtm.start':
					new Date().getTime(), event: 'gtm.js'
			}); var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
					'../www.googletagmanager.com/gtm5445.html?id=' + i + dl; f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-NQCHHB3M');</script>
	<!-- End Google Tag Manager -->
	<meta name="generator"
		content="Elementor 3.20.3; features: e_optimized_assets_loading, e_optimized_css_loading, additional_custom_breakpoints, block_editor_assets_optimize, e_image_loading_optimization; settings: css_print_method-external, google_font-enabled, font_display-swap">
	<link rel="icon" href="wp-content/uploads/2023/08/logo-SKB-150x150.png" sizes="512x512" />
	<link rel="icon" href="wp-content/uploads/2023/08/logo-SKB.png" sizes="190x190" />
	<link rel="apple-touch-icon" href="wp-content/uploads/2023/08/logo-SKB.png" />
	<meta name="msapplication-TileImage" content="https://wp-content/uploads/2023/08/logo-SKB.png" />
</head>

<body
	class="home wp-singular page-template page-template-elementor_header_footer page page-id-42 wp-custom-logo wp-theme-hello-elementor elementor-default elementor-template-full-width elementor-kit-6 elementor-page elementor-page-42">

	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NQCHHB3M" height="0" width="0"
			style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<a class="skip-link screen-reader-text" href="#content">Skip to content</a>

	<div data-elementor-type="header" data-elementor-id="8" class="elementor elementor-8 elementor-location-header"
		data-elementor-post-type="elementor_library">
		<header
			class="elementor-section elementor-top-section elementor-element elementor-element-567f9c5e elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="567f9c5e" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;sticky&quot;:&quot;top&quot;,&quot;sticky_on&quot;:[&quot;desktop&quot;,&quot;tablet&quot;,&quot;mobile&quot;],&quot;sticky_offset&quot;:0,&quot;sticky_effects_offset&quot;:0}">
			<div class="elementor-container elementor-column-gap-no">
				<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-14788d3f"
					data-id="14788d3f" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-258145fa elementor-widget elementor-widget-theme-site-logo elementor-widget-image"
							data-id="258145fa" data-element_type="widget" data-widget_type="theme-site-logo.default">
							<div class="elementor-widget-container">
								<style>
									/*! elementor - v3.20.0 - 26-03-2024 */
									.elementor-widget-image {
										text-align: center
									}

									.elementor-widget-image a {
										display: inline-block
									}

									.elementor-widget-image a img[src$=".svg"] {
										width: 48px
									}

									.elementor-widget-image img {
										vertical-align: middle;
										display: inline-block
									}
								</style> <a href="index.html">
									<img fetchpriority="high" width="1095" height="734"
										src="wp-content/uploads/2023/08/logo-SKB.png"
										class="attachment-full size-full wp-image-16" alt="logo-SKB"
										sizes="(max-width: 1095px) 100vw, 1095px" /> </a>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-21b4489d"
					data-id="21b4489d" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-ae232dc elementor-align-left elementor-widget-mobile__width-initial elementor-widget elementor-widget-button"
							data-id="ae232dc" data-element_type="widget" data-widget_type="button.default">
							<div class="elementor-widget-container">
								<div class="elementor-button-wrapper">
									<a class="elementor-button elementor-button-link elementor-size-lg" href="">
										<span class="elementor-button-content-wrapper">
											<span class="elementor-button-text"></span>
										</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-6003c8bf"
					data-id="6003c8bf" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-2969055b elementor-nav-menu__align-start elementor-widget-tablet__width-initial elementor-nav-menu--stretch elementor-widget-mobile__width-initial elementor-nav-menu__text-align-center elementor-nav-menu--dropdown-tablet elementor-nav-menu--toggle elementor-nav-menu--burger elementor-widget elementor-widget-nav-menu"
							data-id="2969055b" data-element_type="widget"
							data-settings="{&quot;full_width&quot;:&quot;stretch&quot;,&quot;layout&quot;:&quot;horizontal&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;&lt;i class=\&quot;fas fa-caret-down\&quot;&gt;&lt;\/i&gt;&quot;,&quot;library&quot;:&quot;fa-solid&quot;},&quot;toggle&quot;:&quot;burger&quot;}"
							data-widget_type="nav-menu.default">
							<div class="elementor-widget-container">
								<link rel="stylesheet"
									href="wp-content/plugins/elementor-pro/assets/css/widget-nav-menu.min.css">
								<nav
									class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-horizontal e--pointer-underline e--animation-none">
									<ul id="menu-1-2969055b" class="elementor-nav-menu">
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-42 current_page_item menu-item-362">
											<a href="index.html" aria-current="page"
												class="elementor-item elementor-item-active">Home</a>
										</li>


										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-360">
											<a href="contact/index.html" class="elementor-item">Contact</a>
										</li>
									</ul>
								</nav>
								<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle"
									aria-expanded="false">
									<i aria-hidden="true" role="presentation"
										class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i
										aria-hidden="true" role="presentation"
										class="elementor-menu-toggle__icon--close eicon-close"></i> <span
										class="elementor-screen-only">Menu</span>
								</div>
								<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container"
									aria-hidden="true">
									<ul id="menu-2-2969055b" class="elementor-nav-menu">
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-42 current_page_item menu-item-362">
											<a href="index.html" aria-current="page"
												class="elementor-item elementor-item-active" tabindex="-1">Home</a>
										</li>


										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-360">
											<a href="contact/index.html" class="elementor-item"
												tabindex="-1">Contact</a>
										</li>
									</ul>
								</nav>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>
	</div>
	<div data-elementor-type="wp-page" data-elementor-id="42" class="elementor elementor-42"
		data-elementor-post-type="page">
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-3dd2c85f elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="3dd2c85f" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_bottom&quot;:&quot;mountains&quot;}">
			<div class="elementor-background-overlay"></div>
			<div class="elementor-shape elementor-shape-bottom" data-negative="false">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
					<path class="elementor-shape-fill" opacity="0.33"
						d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z" />
					<path class="elementor-shape-fill" opacity="0.66"
						d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z" />
					<path class="elementor-shape-fill"
						d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z" />
				</svg>
			</div>
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-3b5538a1"
					data-id="3b5538a1" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-44c171d elementor-hidden-desktop elementor-widget elementor-widget-image"
							data-id="44c171d" data-element_type="widget" data-widget_type="image.default">
							<div class="elementor-widget-container">
								<img decoding="async" width="1280" height="720"
									src="<?php echo $hero_img; ?>"
									class="elementor-animation-grow attachment-full size-full wp-image-788" alt=""
									srcset="https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy.jpeg 1280w, https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy-300x169.jpeg 300w, https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy-1024x576.jpeg 1024w, https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy-768x432.jpeg 768w"
									sizes="(max-width: 1280px) 100vw, 1280px" />
							</div>
						</div>
						<div class="elementor-element elementor-element-c6228b7 elementor-widget elementor-widget-elementskit-heading"
							data-id="c6228b7" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h3 class="elementskit-section-subtitle elementskit-gradient-title ">
											# Sumber Kreasi Bersama
										</h3>
										<h2 class="ekit-heading--title elementskit-section-title ">Temukan Sumber Tidak
											Terbatas untuk Kreativitasmu Bersama Kami!</h2>
										<div class='ekit-heading__description'>
											<p>Acaramu takkan pernah sama lagi dengan <strong>Sumber Kreasi
													Bersama</strong> – Mitra Terpercaya dalam Sewa Alat Event! Apakah
												kamu sedang merencanakan pernikahan, acara perusahaan, festival, atau
												pesta spesial lainnya? Kami hadir untuk mewujudkan setiap detail
												impianmu.</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-1ae1392 elementor-section-full_width elementor-hidden-desktop elementor-section-height-default elementor-section-height-default"
							data-id="1ae1392" data-element_type="section">
							<div class="elementor-container elementor-column-gap-no">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-2aa250f"
									data-id="2aa250f" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-ca2f0a8 elementor-widget elementor-widget-elementskit-creative-button"
											data-id="ca2f0a8" data-element_type="widget"
											data-widget_type="elementskit-creative-button.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div class="ekit-btn-wraper">
														<a href="https://wa.me/6281313137867?text=Halo%20Saya%20Ingin%20Bertanya%20Tentang%20Layanan%20Sewa%20Tenda"
															data-text="" class="ekit_creative_button  ">

															<i aria-hidden="true"
																class="ekit_creative_button_icon_before fas fa-phone-square-alt"></i>
															<span class="ekit_creative_button_text">Hubungi Kami</span>


														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-62a3d78e elementor-hidden-tablet elementor-hidden-mobile elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="62a3d78e" data-element_type="section">
							<div class="elementor-container elementor-column-gap-narrow">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-32578188"
									data-id="32578188" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-ea253ad elementor-widget elementor-widget-elementskit-creative-button"
											data-id="ea253ad" data-element_type="widget"
											data-widget_type="elementskit-creative-button.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div class="ekit-btn-wraper">
														<a href="https://wa.me/6281386500020?text=Halo%20Saya%20Ingin%20Bertanya%20Tentang%20Layanan%20Sewa%20Tenda"
															data-text="" class="ekit_creative_button  ">

															<i aria-hidden="true"
																class="ekit_creative_button_icon_before fas fa-phone-square-alt"></i>
															<span class="ekit_creative_button_text">Hubungi Kami</span>


														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-5dee1c92"
					data-id="5dee1c92" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-3b570f18 elementor-hidden-tablet elementor-hidden-mobile elementor-widget elementor-widget-image"
							data-id="3b570f18" data-element_type="widget" data-widget_type="image.default">
							<div class="elementor-widget-container">
								<img decoding="async" width="1280" height="720"
									src="<?php echo $hero_img; ?>"
									class="elementor-animation-grow attachment-full size-full wp-image-788" alt=""
									srcset="https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy.jpeg 1280w, https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy-300x169.jpeg 300w, https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy-1024x576.jpeg 1024w, https://sewatendaskb.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-05-29-at-7.47.13-PM-Copy-768x432.jpeg 768w"
									sizes="(max-width: 1280px) 100vw, 1280px" />
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-3e726de6 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="3e726de6" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-5fead202"
					data-id="5fead202" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-b26c4aa elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="b26c4aa" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-39b023d2"
									data-id="39b023d2" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-475633d7"
									data-id="475633d7" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-7d18bc23 elementor-widget elementor-widget-elementskit-heading"
											data-id="7d18bc23" data-element_type="widget"
											data-widget_type="elementskit-heading.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div
														class="ekit-heading elementskit-section-title-wraper center   ekit_heading_tablet-   ekit_heading_mobile-">
														<h2 class="ekit-heading--title elementskit-section-title ">
															Keunggulan <span>Layanan</span></h2>
														<div class='ekit-heading__description'>
															<p>Kelebihan Utama Memilih Jasa Sumber Kreasi Bersama untuk
																Sewa Tenda, Panggung, dan Sofa.</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-1ce92d48"
									data-id="1ce92d48" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
							</div>
						</section>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-37167357 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="37167357" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-be7d480"
									data-id="be7d480" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-691e0b0c ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="691e0b0c" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<!-- end link opening -->

													<div
														class="elementskit-infobox text-center text- icon-top-align elementor-animation-   ">
														<div class="elementskit-box-header elementor-animation-">
															<div class="elementskit-info-box-icon  ">
																<i aria-hidden="true"
																	class="elementkit-infobox-icon fasicon icon-api_setup"></i>
															</div>
														</div>
														<div class="box-body">
															<h3 class="elementskit-info-box-title">
																Pengalaman Berkelas dengan Kemudahan Pemesanan </h3>
															<p>Kami mengutamakan pengalaman pelanggan yang mulus dari
																awal hingga akhir. Proses pemesanan yang mudah dan
																efisien akan menghemat waktu dan energi kamu. Tim kami
																siap memberikan panduan dan saran yang tepat, memastikan
																bahwa setiap detail terpenuhi sesuai keinginanmu.</p>
														</div>


													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-67f27019"
									data-id="67f27019" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-c5d0750 ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="c5d0750" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<!-- end link opening -->

													<div
														class="elementskit-infobox text-center text- icon-top-align elementor-animation-   ">
														<div class="elementskit-box-header elementor-animation-">
															<div class="elementskit-info-box-icon  ">
																<i aria-hidden="true"
																	class="elementkit-infobox-icon fasicon icon-tools"></i>
															</div>
														</div>
														<div class="box-body">
															<h3 class="elementskit-info-box-title">
																Tim Profesional dan Terpercaya </h3>
															<p>Ketika kamu memilih Sumber Kreasi Bersama, kamu juga
																memilih untuk bekerja dengan tim profesional dan
																terpercaya. Tim kami tidak hanya berpengalaman dalam
																menyediakan peralatan acara, tetapi juga berkomitmen
																untuk memberikan pelayanan yang ramah dan mengutamakan
																kepuasanmu sebagai prioritas utama.</p>
														</div>


													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-4f5fa17 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="4f5fa17" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-297d01a"
									data-id="297d01a" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-a80d099 ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="a80d099" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<!-- end link opening -->

													<div
														class="elementskit-infobox text-center text- icon-top-align elementor-animation-   ">
														<div class="elementskit-box-header elementor-animation-">
															<div class="elementskit-info-box-icon  ">
																<i aria-hidden="true"
																	class="elementkit-infobox-icon icon icon-hours-support"></i>
															</div>
														</div>
														<div class="box-body">
															<h3 class="elementskit-info-box-title">
																Pelayanan 24 Jam yang Siap Mendukung </h3>
															<p>Kapanpun kamu membutuhkan bantuan atau memiliki
																pertanyaan, tim kami siap memberikan pelayanan yang
																cepat dan responsif 24 jam sehari, 7 hari seminggu. Kami
																mengerti bahwa persiapan acara tidak mengenal waktu, dan
																itulah mengapa kami ada di sini setiap saat untuk
																mendukungmu.</p>
														</div>


													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-30fa8d6"
									data-id="30fa8d6" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-d39d649 ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="d39d649" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<!-- end link opening -->

													<div
														class="elementskit-infobox text-center text- icon-top-align elementor-animation-   ">
														<div class="elementskit-box-header elementor-animation-">
															<div class="elementskit-info-box-icon  ">
																<i aria-hidden="true"
																	class="elementkit-infobox-icon icon icon-Safe-house"></i>
															</div>
														</div>
														<div class="box-body">
															<h3 class="elementskit-info-box-title">
																Gudang Sendiri untuk Kelancaran Acara </h3>
															<p>Keunggulan kami tidak hanya terletak pada layanan dan
																kreativitas kami, tetapi juga pada fasilitas kami. Kami
																memiliki gudang sendiri yang lengkap dengan berbagai
																macam alat event dan dekorasi. Ini memastikan kelancaran
																proses pengadaan dan penyediaan alat yang kamu butuhkan,
																tanpa keterlambatan atau hambatan.</p>
														</div>


													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<div class="elementor-element elementor-element-249466d elementor-widget elementor-widget-elementskit-button"
							data-id="249466d" data-element_type="widget" data-widget_type="elementskit-button.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div class="ekit-btn-wraper">
										<a href="https://wa.me/087753125051?text=Halo%20Saya%20Ingin%20Bertanya%20Tentang%20Layanan%20Sewa%20Tenda"
											class="elementskit-btn  whitespace--normal" id="">
											Hubungi Sekarang </a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-7efc398c elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="7efc398c" data-element_type="section" data-settings='{"background_background":"classic"}'
			style="margin-bottom: 10px; padding-bottom: 10px; margin-top: -35px;">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-4cee3d4d"
					data-id="4cee3d4d" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-3ad53c9c elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="3ad53c9c" data-element_type="section" style="margin-bottom: 0; padding-bottom: 0;">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-7f2d945f"
									data-id="7f2d945f" data-element_type="column"></div>

								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-59805c44"
									data-id="59805c44" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-255a2bc5 elementor-widget elementor-widget-elementskit-heading"
											data-id="255a2bc5" data-element_type="widget"
											data-widget_type="elementskit-heading.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div class="ekit-heading elementskit-section-title-wraper center">
														<h2 class="ekit-heading--title elementskit-section-title">
															Layanan <span>Kami</span>
														</h2>
														<div class="ekit-heading__description">
															<p>
																Dengan pengalaman bertahun-tahun, tim kami siap membantu
																merencanakan dan melaksanakan setiap detail acaramu.
															</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-191310f4"
									data-id="191310f4" data-element_type="column"></div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>

		<!-- Bagian video sudah dihapus -->

		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-50e689b elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="50e689b" data-element_type="section" style="margin-top: 0; padding-top: 25px;">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-8bf4180"
					data-id="8bf4180" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-c5ec30c elementor-widget elementor-widget-elementskit-heading"
							data-id="c5ec30c" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div class="ekit-heading elementskit-section-title-wraper text_left">
										<h2 class="ekit-heading--title elementskit-section-title">
											Tenda <span>Rata</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<style>
			/* Naikkan posisi section Layanan Kami */
			section[data-id="7efc398c"] {
				margin-top: -50px !important;
			}

			/* Jaga supaya jarak bawahnya tetap rapi */
			section[data-id="7efc398c"] .ekit-heading__description {
				margin-bottom: 10px !important;
			}

			/* Pastikan jarak antar section berikutnya tetap proporsional */
			section[data-id="50e689b"] {
				margin-top: 10px !important;
			}

			/* CSS tambahan untuk atur jarak keseluruhan */
			.elementskit-section-title-wraper {
				margin-bottom: 0 !important;
				padding-bottom: 0 !important;
			}

			.elementor-section {
				margin-bottom: 0 !important;
			}

			.elementor-section+.elementor-section {
				margin-top: 15px !important;
			}

			.ekit-heading__description p {
				margin-bottom: 5px !important;
			}
		</style>


		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-a95c1da elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="a95c1da" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-0806806"
					data-id="0806806" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-47f4f24 elementor-widget elementor-widget-gallery"
							data-id="47f4f24" data-element_type="widget"
							data-settings="{&quot;gallery_layout&quot;:&quot;justified&quot;,&quot;lazyload&quot;:&quot;yes&quot;,&quot;ideal_row_height&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:200,&quot;sizes&quot;:[]},&quot;ideal_row_height_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:150,&quot;sizes&quot;:[]},&quot;ideal_row_height_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:150,&quot;sizes&quot;:[]},&quot;gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;link_to&quot;:&quot;file&quot;,&quot;overlay_background&quot;:&quot;yes&quot;,&quot;content_hover_animation&quot;:&quot;fade-in&quot;}"
							data-widget_type="gallery.default">
							<div class="elementor-widget-container">
								<style>
									/*! elementor-pro - v3.20.0 - 26-03-2024 */
									.elementor-gallery__container {
										min-height: 1px
									}

									.elementor-gallery-item {
										position: relative;
										overflow: hidden;
										display: block;
										text-decoration: none;
										border: solid var(--image-border-width) var(--image-border-color);
										border-radius: var(--image-border-radius)
									}

									.elementor-gallery-item__content,
									.elementor-gallery-item__overlay {
										height: 100%;
										width: 100%;
										position: absolute;
										top: 0;
										left: 0
									}

									.elementor-gallery-item__overlay {
										mix-blend-mode: var(--overlay-mix-blend-mode);
										transition-duration: var(--overlay-transition-duration);
										transition-property: mix-blend-mode, transform, opacity, background-color
									}

									.elementor-gallery-item__image.e-gallery-image {
										transition-duration: var(--image-transition-duration);
										transition-property: filter, transform
									}

									.elementor-gallery-item__content {
										display: flex;
										flex-direction: column;
										justify-content: var(--content-justify-content, center);
										align-items: center;
										text-align: var(--content-text-align);
										padding: var(--content-padding)
									}

									.elementor-gallery-item__content>div {
										transition-duration: var(--content-transition-duration)
									}

									.elementor-gallery-item__content.elementor-gallery--sequenced-animation>div:nth-child(2) {
										transition-delay: calc(var(--content-transition-delay) / 3)
									}

									.elementor-gallery-item__content.elementor-gallery--sequenced-animation>div:nth-child(3) {
										transition-delay: calc(var(--content-transition-delay) / 3 * 2)
									}

									.elementor-gallery-item__content.elementor-gallery--sequenced-animation>div:nth-child(4) {
										transition-delay: calc(var(--content-transition-delay) / 3 * 3)
									}

									.elementor-gallery-item__description {
										color: var(--description-text-color, #fff);
										width: 100%
									}

									.elementor-gallery-item__title {
										color: var(--title-text-color, #fff);
										font-weight: 700;
										width: 100%
									}

									.elementor-gallery__titles-container {
										display: flex;
										flex-wrap: wrap;
										justify-content: var(--titles-container-justify-content, center);
										margin-bottom: 20px
									}

									.elementor-gallery__titles-container:not(.e--pointer-framed) .elementor-item:after,
									.elementor-gallery__titles-container:not(.e--pointer-framed) .elementor-item:before {
										background-color: var(--galleries-pointer-bg-color-hover)
									}

									.elementor-gallery__titles-container:not(.e--pointer-framed) .elementor-item.elementor-item-active:after,
									.elementor-gallery__titles-container:not(.e--pointer-framed) .elementor-item.elementor-item-active:before {
										background-color: var(--galleries-pointer-bg-color-active)
									}

									.elementor-gallery__titles-container.e--pointer-framed .elementor-item:before {
										border-color: var(--galleries-pointer-bg-color-hover);
										border-width: var(--galleries-pointer-border-width)
									}

									.elementor-gallery__titles-container.e--pointer-framed .elementor-item:after {
										border-color: var(--galleries-pointer-bg-color-hover)
									}

									.elementor-gallery__titles-container.e--pointer-framed .elementor-item.elementor-item-active:after,
									.elementor-gallery__titles-container.e--pointer-framed .elementor-item.elementor-item-active:before {
										border-color: var(--galleries-pointer-bg-color-active)
									}

									.elementor-gallery__titles-container.e--pointer-framed.e--animation-draw .elementor-item:before {
										border-left-width: var(--galleries-pointer-border-width);
										border-bottom-width: var(--galleries-pointer-border-width);
										border-right-width: 0;
										border-top-width: 0
									}

									.elementor-gallery__titles-container.e--pointer-framed.e--animation-draw .elementor-item:after {
										border-left-width: 0;
										border-bottom-width: 0;
										border-right-width: var(--galleries-pointer-border-width);
										border-top-width: var(--galleries-pointer-border-width)
									}

									.elementor-gallery__titles-container.e--pointer-framed.e--animation-corners .elementor-item:before {
										border-left-width: var(--galleries-pointer-border-width);
										border-bottom-width: 0;
										border-right-width: 0;
										border-top-width: var(--galleries-pointer-border-width)
									}

									.elementor-gallery__titles-container.e--pointer-framed.e--animation-corners .elementor-item:after {
										border-left-width: 0;
										border-bottom-width: var(--galleries-pointer-border-width);
										border-right-width: var(--galleries-pointer-border-width);
										border-top-width: 0
									}

									.elementor-gallery__titles-container .e--pointer-double-line .elementor-item:after,
									.elementor-gallery__titles-container .e--pointer-double-line .elementor-item:before,
									.elementor-gallery__titles-container .e--pointer-overline .elementor-item:before,
									.elementor-gallery__titles-container .e--pointer-underline .elementor-item:after {
										height: var(--galleries-pointer-border-width)
									}

									.elementor-gallery-title {
										--space-between: 10px;
										cursor: pointer;
										color: #6d7882;
										font-weight: 500;
										position: relative;
										padding: 7px 14px;
										transition: all .3s
									}

									.elementor-gallery-title--active {
										color: #495157
									}

									.elementor-gallery-title:not(:last-child) {
										margin-right: var(--space-between)
									}

									.elementor-gallery-item__title+.elementor-gallery-item__description {
										margin-top: var(--description-margin-top)
									}

									.e-gallery-item.elementor-gallery-item {
										transition-property: all
									}

									.e-gallery-item.elementor-animated-content .elementor-animated-item--enter-from-bottom,
									.e-gallery-item.elementor-animated-content .elementor-animated-item--enter-from-left,
									.e-gallery-item.elementor-animated-content .elementor-animated-item--enter-from-right,
									.e-gallery-item.elementor-animated-content .elementor-animated-item--enter-from-top,
									.e-gallery-item:focus .elementor-gallery__item-overlay-bg,
									.e-gallery-item:focus .elementor-gallery__item-overlay-content,
									.e-gallery-item:focus .elementor-gallery__item-overlay-content__description,
									.e-gallery-item:focus .elementor-gallery__item-overlay-content__title,
									.e-gallery-item:hover .elementor-gallery__item-overlay-bg,
									.e-gallery-item:hover .elementor-gallery__item-overlay-content,
									.e-gallery-item:hover .elementor-gallery__item-overlay-content__description,
									.e-gallery-item:hover .elementor-gallery__item-overlay-content__title {
										opacity: 1
									}

									a.elementor-item.elementor-gallery-title {
										color: var(--galleries-title-color-normal)
									}

									a.elementor-item.elementor-gallery-title.elementor-item-active,
									a.elementor-item.elementor-gallery-title.highlighted,
									a.elementor-item.elementor-gallery-title:focus,
									a.elementor-item.elementor-gallery-title:hover {
										color: var(--galleries-title-color-hover)
									}

									a.elementor-item.elementor-gallery-title.elementor-item-active {
										color: var(--gallery-title-color-active)
									}

									.e-con-inner>.elementor-widget-gallery,
									.e-con>.elementor-widget-gallery {
										width: var(--container-widget-width);
										--flex-grow: var(--container-widget-flex-grow)
									}
								</style>
								<div class="elementor-gallery__container">
									<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
										href="<?php echo $tenda_rata_img; ?>"
										data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="47f4f24"
										data-elementor-lightbox-title="Tenda Plafon"
										data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NTk0LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDIzMTAwMi1XQTAwMDUuanBnIiwic2xpZGVzaG93IjoiNDdmNGYyNCJ9">
										<div class="e-gallery-image elementor-gallery-item__image"
											data-thumbnail="<?php echo $tenda_rata_img_1; ?>"
											data-width="300" data-height="169" aria-label="" role="img"></div>
										<div class="elementor-gallery-item__overlay"></div>
									</a>
									<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
										href="<?php echo $tenda_rata_img_2; ?>"
										data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="47f4f24"
										data-elementor-lightbox-title="Tenda VIP"
										data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NTk1LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDIzMDkzMC1XQTAwMTkuanBnIiwic2xpZGVzaG93IjoiNDdmNGYyNCJ9">
										<div class="e-gallery-image elementor-gallery-item__image"
											data-thumbnail="https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20230930-WA0019-300x225.jpg"
											data-width="300" data-height="225" aria-label="" role="img"></div>
										<div class="elementor-gallery-item__overlay"></div>
									</a>
									<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
										href="<?php echo $tenda_rata_img_3; ?>"
										data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="47f4f24"
										data-elementor-lightbox-title="Dekorasi Tenda"
										data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NTk4LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL1doYXRzQXBwLUltYWdlLTIwMjMtMDYtMDYtYXQtMTUuNDQuMDYuanBnIiwic2xpZGVzaG93IjoiNDdmNGYyNCJ9">
										<div class="e-gallery-image elementor-gallery-item__image"
											data-thumbnail="<?php echo $tenda_rata_img_3; ?>"
											data-width="300" data-height="169" aria-label="" role="img"></div>
										<div class="elementor-gallery-item__overlay"></div>
									</a>
									<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
										href="<?php echo $tenda_rata_img_4; ?>"
										data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="47f4f24"
										data-elementor-lightbox-title="Sewa Tenda Dekorasi"
										data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NTk3LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDIzMTIwMy1XQTAwMDYuanBnIiwic2xpZGVzaG93IjoiNDdmNGYyNCJ9">
										<div class="e-gallery-image elementor-gallery-item__image"
											data-thumbnail="<?php echo $tenda_rata_img_4; ?>"
											data-width="300" data-height="300" aria-label="" role="img"></div>
										<div class="elementor-gallery-item__overlay"></div>
									</a>
									<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
										href="<?php echo $sofa_putih_img; ?>"
										data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="47f4f24"
										data-elementor-lightbox-title="tenda plafon"
										data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjE2LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDI0MDIxNi1XQTAwMTMuanBnIiwic2xpZGVzaG93IjoiNDdmNGYyNCJ9">
										<div class="e-gallery-image elementor-gallery-item__image"
											data-thumbnail="<?php echo $tenda_rata_img_5; ?>"
											data-width="300" data-height="169" aria-label="" role="img"></div>
										<div class="elementor-gallery-item__overlay"></div>
									</a>
									<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
										href="<?php echo $tenda_rata_img_6; ?>"
										data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="47f4f24"
										data-elementor-lightbox-title="sewa tenda jakarta"
										data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjE3LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDI0MDIxNy1XQTAwMDYuanBnIiwic2xpZGVzaG93IjoiNDdmNGYyNCJ9">
										<div class="e-gallery-image elementor-gallery-item__image"
											data-thumbnail="<?php echo $tenda_rata_img_6; ?>"
											data-width="300" data-height="225" aria-label="" role="img"></div>
										<div class="elementor-gallery-item__overlay"></div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-e3518d7 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="e3518d7" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-1a3df88"
					data-id="1a3df88" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-275879b elementor-widget elementor-widget-elementskit-heading"
							data-id="275879b" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title ">Tenda
											<span>Sarnafil</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-f45a2b9 elementor-section-full_width elementor-section-height-default elementor-section-height-default"
							data-id="f45a2b9" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-90b81e8"
									data-id="90b81e8" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-ad00459 elementor-widget elementor-widget-image"
											data-id="ad00459" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="800" height="600"
													src="<?php echo $tenda_sarnafil_img; ?>"
													class="attachment-large size-large wp-image-138" alt=""
													srcset="https://sewatendaskb.com/<?php echo $tenda_sarnafil_img; ?> 1024w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-04-04-at-11.33.21-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-04-04-at-11.33.21-768x576.jpg 768w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-0c6d926"
									data-id="0c6d926" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-3abcb13 elementor-widget elementor-widget-image"
											data-id="3abcb13" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="768" height="576"
													src="<?php echo $tenda_sarna_img_2; ?>"
													class="attachment-large size-large wp-image-137" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230522_014724914.MP_-768x576-1.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230522_014724914.MP_-768x576-1-300x225.jpg 300w"
													sizes="(max-width: 768px) 100vw, 768px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-33d1900"
									data-id="33d1900" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-c366045 elementor-widget elementor-widget-image"
											data-id="c366045" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="600"
													src="<?php echo $tenda_sarna_img_3; ?>"
													class="attachment-large size-large wp-image-599" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231209-WA0031-1024x768.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231209-WA0031-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231209-WA0031-768x576.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231209-WA0031-1536x1152.jpg 1536w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231209-WA0031.jpg 1600w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-ea91622 elementor-section-full_width elementor-section-height-default elementor-section-height-default"
							data-id="ea91622" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-647e885"
									data-id="647e885" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-d2f759f elementor-widget elementor-widget-image"
											data-id="d2f759f" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="300" height="226"
													src="<?php echo $meja_bulat_img; ?>"
													class="attachment-medium size-medium wp-image-600" alt=""
													srcset="https://sewatendaskb.com/<?php echo $meja_bulat_img; ?> 300w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231029-WA0017-1024x771.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231029-WA0017-768x578.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231029-WA0017-1536x1156.jpg 1536w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231029-WA0017.jpg 1600w"
													sizes="(max-width: 300px) 100vw, 300px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-d0f3f2e"
									data-id="d0f3f2e" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-2a30665 elementor-widget elementor-widget-image"
											data-id="2a30665" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="300" height="225"
													src="<?php echo $tenda_sarna_img_5; ?>"
													class="attachment-medium size-medium wp-image-601" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2024/02/PXL_20230601_233040626.MP_-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2024/02/PXL_20230601_233040626.MP_-1024x768.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2024/02/PXL_20230601_233040626.MP_-768x576.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2024/02/PXL_20230601_233040626.MP_-1536x1152.jpg 1536w, https://sewatendaskb.com/wp-content/uploads/2024/02/PXL_20230601_233040626.MP_-2048x1536.jpg 2048w"
													sizes="(max-width: 300px) 100vw, 300px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-441ea57"
									data-id="441ea57" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-37966ab elementor-widget elementor-widget-image"
											data-id="37966ab" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="300" height="169"
													src="<?php echo $tenda_sarna_img_6; ?>"
													class="attachment-medium size-medium wp-image-602" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231216-WA0026-300x169.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231216-WA0026-1024x576.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231216-WA0026-768x432.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2024/02/IMG-20231216-WA0026.jpg 1280w"
													sizes="(max-width: 300px) 100vw, 300px" />
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-80ef5a2 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="80ef5a2" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9d224e1"
					data-id="9d224e1" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-cfefafa elementor-widget elementor-widget-elementskit-heading"
							data-id="cfefafa" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title ">Tenda
											<span>Dome</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-bf3cd9d elementor-section-full_width elementor-section-height-default elementor-section-height-default"
							data-id="bf3cd9d" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-fcc3bf1"
									data-id="fcc3bf1" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-51fe902 elementor-widget elementor-widget-image"
											data-id="51fe902" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="600"
													src="<?php echo $tenda_dome_img; ?>"
													class="attachment-large size-large wp-image-143" alt=""
													srcset="https://sewatendaskb.com/<?php echo $tenda_dome_img; ?> 1024w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_084602535.MP_-1024x768-1-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_084602535.MP_-1024x768-1-768x576.jpg 768w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-ab75600"
									data-id="ab75600" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-e61b7e3 elementor-widget elementor-widget-image"
											data-id="e61b7e3" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="600"
													src="<?php echo $tenda_dome_img_2; ?>"
													class="attachment-large size-large wp-image-142" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-04-04-at-11.33.215-1.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-04-04-at-11.33.215-1-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-04-04-at-11.33.215-1-768x576.jpg 768w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-f6e9924 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="f6e9924" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-16e8b8c"
					data-id="16e8b8c" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-98bd36f elementor-widget elementor-widget-elementskit-heading"
							data-id="98bd36f" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title ">Tenda
											<span>Roder</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-88a0b27 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="88a0b27" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-fc7a686"
									data-id="fc7a686" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-ceaebc4 elementor-widget elementor-widget-gallery"
											data-id="ceaebc4" data-element_type="widget"
											data-settings="{&quot;gallery_layout&quot;:&quot;justified&quot;,&quot;lazyload&quot;:&quot;yes&quot;,&quot;ideal_row_height&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:200,&quot;sizes&quot;:[]},&quot;ideal_row_height_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:150,&quot;sizes&quot;:[]},&quot;ideal_row_height_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:150,&quot;sizes&quot;:[]},&quot;gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;link_to&quot;:&quot;file&quot;,&quot;overlay_background&quot;:&quot;yes&quot;,&quot;content_hover_animation&quot;:&quot;fade-in&quot;}"
											data-widget_type="gallery.default">
											<div class="elementor-widget-container">
												<div class="elementor-gallery__container">
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_1; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="Roder"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjA0LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDI0MDEyMC1XQTAwMDEtMS5qcGciLCJzbGlkZXNob3ciOiJjZWFlYmM0In0%3D">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_1; ?>"
															data-width="300" data-height="169" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_2; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="sewa roder"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjA1LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL1doYXRzQXBwLUltYWdlLTIwMjMtMDUtMTUtYXQtMDguNDguMjguanBnIiwic2xpZGVzaG93IjoiY2VhZWJjNCJ9">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_2; ?>"
															data-width="300" data-height="225" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_3; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="Roder dekorasi"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjA2LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL1doYXRzQXBwLUltYWdlLTIwMjMtMDYtMDYtYXQtMTUuNDQuMDYxLmpwZyIsInNsaWRlc2hvdyI6ImNlYWViYzQifQ%3D%3D">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_3; ?>"
															data-width="300" data-height="169" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_4; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="sewa tenda roder jadetabek"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjA4LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL0lNRy0yMDI0MDEyMC1XQTAwMDAuanBnIiwic2xpZGVzaG93IjoiY2VhZWJjNCJ9">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_4; ?>"
															data-width="300" data-height="169" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_5; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="tenda roder"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NTM1LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyM1wvMTFcL1BYTF8yMDIzMDYwMl8xNzE5NTI1NDcuTklHSFRfLXNjYWxlZC5qcGciLCJzbGlkZXNob3ciOiJjZWFlYmM0In0%3D">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_5; ?>"
															data-width="300" data-height="225" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_6; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="sewa tenda roder"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjA5LCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL1BYTF8yMDIzMDUyMF8wMTM1NTE5ODYuTVBfLXNjYWxlZC5qcGciLCJzbGlkZXNob3ciOiJjZWFlYmM0In0%3D">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_6; ?>"
															data-width="300" data-height="225" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
													<a class="e-gallery-item elementor-gallery-item elementor-animated-content"
														href="<?php echo $tenda_roder_img_7; ?>"
														data-elementor-open-lightbox="yes"
														data-elementor-lightbox-slideshow="ceaebc4"
														data-elementor-lightbox-title="tenda roder"
														data-e-action-hash="#elementor-action%3Aaction%3Dlightbox%26settings%3DeyJpZCI6NjEwLCJ1cmwiOiJodHRwczpcL1wvc2V3YXRlbmRhc2tiLmNvbVwvd3AtY29udGVudFwvdXBsb2Fkc1wvMjAyNFwvMDJcL1BYTF8yMDIzMDYwMV8yMzI4MzkxNjQuTVBfLXNjYWxlZC5qcGciLCJzbGlkZXNob3ciOiJjZWFlYmM0In0%3D">
														<div class="e-gallery-image elementor-gallery-item__image"
															data-thumbnail="<?php echo $tenda_roder_img_7; ?>"
															data-width="300" data-height="225" aria-label="" role="img">
														</div>
														<div class="elementor-gallery-item__overlay"></div>
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-204140d elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="204140d" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-663aaea"
					data-id="663aaea" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-4fa0a61 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="4fa0a61" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-a3f3431"
									data-id="a3f3431" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-8e320ec"
									data-id="8e320ec" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-76939cb elementor-widget elementor-widget-elementskit-heading"
											data-id="76939cb" data-element_type="widget"
											data-widget_type="elementskit-heading.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div
														class="ekit-heading elementskit-section-title-wraper center   ekit_heading_tablet-   ekit_heading_mobile-">
														<h2 class="ekit-heading--title elementskit-section-title ">
															Produk <span>Kami</span></h2>
														<div class='ekit-heading__description'>
															<p>Kami tidak hanya berhenti di tenda! Dari pencahayaan
																hingga dekorasi meja, kami memiliki semua yang kamu
																butuhkan untuk mengesankan para tamu.</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-f97b080"
									data-id="f97b080" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-60c3040 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="60c3040" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-153a6bd"
					data-id="153a6bd" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-e9397f3 elementor-widget elementor-widget-elementskit-heading"
							data-id="e9397f3" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title ">
											Meja <span>Bulat</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-996b46c elementor-section-full_width elementor-section-height-default elementor-section-height-default"
							data-id="996b46c" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-664cd02"
									data-id="664cd02" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-3b74558 elementor-widget elementor-widget-image"
											data-id="3b74558" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="600"
													src="<?php echo $meja_bulat_img_1; ?>"
													class="attachment-large size-large wp-image-151" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125741389.MP_-2048x1536-1-1024x768.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125741389.MP_-2048x1536-1-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125741389.MP_-2048x1536-1-768x576.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125741389.MP_-2048x1536-1-1536x1152.jpg 1536w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125741389.MP_-2048x1536-1.jpg 2048w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-77d6bbc"
									data-id="77d6bbc" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-281b90c elementor-widget elementor-widget-image"
											data-id="281b90c" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="800"
													src="<?php echo $meja_bulat_img_2; ?>"
													class="attachment-large size-large wp-image-150" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125647954.MP_-scaled-e1685955825682-1024x1024.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125647954.MP_-scaled-e1685955825682-300x300.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125647954.MP_-scaled-e1685955825682-150x150.jpg 150w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125647954.MP_-scaled-e1685955825682-768x768.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125647954.MP_-scaled-e1685955825682-1536x1536.jpg 1536w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125647954.MP_-scaled-e1685955825682.jpg 1920w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-c6fc013"
									data-id="c6fc013" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-e9e8ae2 elementor-widget elementor-widget-image"
											data-id="e9e8ae2" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="600"
													src="<?php echo $meja_bulat_img_3; ?>"
													class="attachment-large size-large wp-image-149" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125851097.MP_-1024x768-1.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125851097.MP_-1024x768-1-300x225.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/08/PXL_20230521_125851097.MP_-1024x768-1-768x576.jpg 768w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-fa82733 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="fa82733" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-4b805dc"
					data-id="4b805dc" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-d108ecc elementor-widget elementor-widget-elementskit-heading"
							data-id="d108ecc" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title ">
											Kursi <span>Plastik</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-80d6dc3 elementor-section-full_width elementor-section-height-default elementor-section-height-default"
							data-id="80d6dc3" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-8c38b7b"
									data-id="8c38b7b" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-10c3423 elementor-widget elementor-widget-image"
											data-id="10c3423" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="800" height="368"
													src="<?php echo $kursi_plastik_img_1; ?>"
													class="attachment-large size-large wp-image-395" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/09/panggung-event-indoor-1024x471.jpg 1024w, https://sewatendaskb.com/wp-content/uploads/2023/09/panggung-event-indoor-300x138.jpg 300w, https://sewatendaskb.com/wp-content/uploads/2023/09/panggung-event-indoor-768x353.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/09/panggung-event-indoor-1536x707.jpg 1536w, https://sewatendaskb.com/wp-content/uploads/2023/09/panggung-event-indoor.jpg 1600w"
													sizes="(max-width: 800px) 100vw, 800px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-e98cb1e"
									data-id="e98cb1e" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-8eab1e8 elementor-widget elementor-widget-image"
											data-id="8eab1e8" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="768" height="576"
													src="<?php echo $kursi_plastik_img_2; ?>"
													class="attachment-large size-large wp-image-120" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-05-12-at-13.15.05-768x576-1.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-05-12-at-13.15.05-768x576-1-300x225.jpg 300w"
													sizes="(max-width: 768px) 100vw, 768px" />
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-a679dac elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="a679dac" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9f07f72"
					data-id="9f07f72" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-b7b6371 elementor-widget elementor-widget-elementskit-heading"
							data-id="b7b6371" data-element_type="widget" data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title "><span>Sofa</span>
										</h2>
									</div>
								</div>
							</div>
						</div>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-ced0a9c elementor-section-full_width elementor-section-height-default elementor-section-height-default"
							data-id="ced0a9c" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-0bbc58e"
									data-id="0bbc58e" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-a5b7f8c elementor-widget elementor-widget-image"
											data-id="a5b7f8c" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="768" height="576"
													src="<?php echo $sofa_img_1; ?>"
													class="attachment-large size-large wp-image-153" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-06-06-at-06.26.51-768x576-1.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-06-06-at-06.26.51-768x576-1-300x225.jpg 300w"
													sizes="(max-width: 768px) 100vw, 768px" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-40c39bd"
									data-id="40c39bd" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-84d508c elementor-widget elementor-widget-image"
											data-id="84d508c" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="768" height="576"
													src="<?php echo $sofa_img_2; ?>"
													class="attachment-large size-large wp-image-154" alt=""
													srcset="https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-05-03-at-16.54.16-768x576-1.jpg 768w, https://sewatendaskb.com/wp-content/uploads/2023/08/WhatsApp-Image-2023-05-03-at-16.54.16-768x576-1-300x225.jpg 300w"
													sizes="(max-width: 768px) 100vw, 768px" />
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-2b5fb752 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="2b5fb752" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-7f62dc7a"
					data-id="7f62dc7a" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-66e80269 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="66e80269" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-4d86e66c"
									data-id="4d86e66c" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-43802996"
									data-id="43802996" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-4cf0c8fb elementor-widget elementor-widget-elementskit-heading"
											data-id="4cf0c8fb" data-element_type="widget"
											data-widget_type="elementskit-heading.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div
														class="ekit-heading elementskit-section-title-wraper center   ekit_heading_tablet-   ekit_heading_mobile-">
														<h2 class="ekit-heading--title elementskit-section-title ">Cara
															<span>Memesan?</span>
														</h2>
														<div class='ekit-heading__description'>
															<p>Cara Memesan Layanan Kami dengan Sumber Kreasi Bersama.
															</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-1eae6158"
									data-id="1eae6158" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
							</div>
						</section>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-179a76dc elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="179a76dc" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-4648744b"
									data-id="4648744b" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-669a845 elementor-widget elementor-widget-image"
											data-id="669a845" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="853" height="565"
													src="wp-content/uploads/2023/08/undraw_booking_re_gw4j.svg"
													class="attachment-full size-full wp-image-117" alt="" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-1f10c8c"
									data-id="1f10c8c" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-6711461d ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="6711461d" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<a href="#" class="ekit_global_links">
														<!-- end link opening -->

														<div
															class="elementskit-infobox text- text-left icon-lef-right-aligin elementor-animation- media  ">
															<div class="elementskit-box-header elementor-animation-">
																<div class="elementskit-info-box-icon  text-center">
																	<i aria-hidden="true"
																		class="elementkit-infobox-icon fasicon icon-edit1"></i>
																</div>
															</div>
															<div class="box-body">
																<h3 class="elementskit-info-box-title">
																	Hubungi Kontak Kami </h3>
																<p>Konsultasikan kebutuhan Anda kepada kami, Kami dengan
																	senang hati merekomendasikan sesuai dengan keinginan
																	Anda.</p>
															</div>


														</div>
													</a>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-1ea4f7d0 ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="1ea4f7d0" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<a href="#" class="ekit_global_links">
														<!-- end link opening -->

														<div
															class="elementskit-infobox text- text-left icon-lef-right-aligin elementor-animation- media  ">
															<div class="elementskit-box-header elementor-animation-">
																<div class="elementskit-info-box-icon  text-center">
																	<i aria-hidden="true"
																		class="elementkit-infobox-icon icon icon-deal"></i>
																</div>
															</div>
															<div class="box-body">
																<h3 class="elementskit-info-box-title">
																	Melakukan Pembayaran </h3>
																<p>Setelah deal harga sesuai kebutuhan Anda. Pembayaran
																	dapat dilakukan.</p>
															</div>


														</div>
													</a>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-7a55c706 ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
											data-id="7a55c706" data-element_type="widget"
											data-widget_type="elementskit-icon-box.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con"> <!-- link opening -->
													<a href="#" class="ekit_global_links">
														<!-- end link opening -->

														<div
															class="elementskit-infobox text- text-left icon-lef-right-aligin elementor-animation- media  ">
															<div class="elementskit-box-header elementor-animation-">
																<div class="elementskit-info-box-icon  text-center">
																	<i aria-hidden="true"
																		class="elementkit-infobox-icon icon icon-customer-support"></i>
																</div>
															</div>
															<div class="box-body">
																<h3 class="elementskit-info-box-title">
																	Proses Instalasi </h3>
																<p>Tim kami akan segera melakukan survey lokasi dan
																	melakukan proses Instalasi.</p>
															</div>


														</div>
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-62de4b6b elementor-section-boxed elementor-section-height-default elementor-section-height-default elementor-invisible"
			data-id="62de4b6b" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeInUp&quot;}">
			<div class="elementor-background-overlay"></div>
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-7e549329"
					data-id="7e549329" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5c917874 elementor-widget elementor-widget-elementskit-funfact"
							data-id="5c917874" data-element_type="widget"
							data-widget_type="elementskit-funfact.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div class="elementskit-funfact text-center    divider_funfact position_top">
										<div class="vertical-bar border_right_side"></div>

										<div class="elementskit-funfact-inner ">

											<div class="funfact-content">
												<div class="number-percentage-wraper">
													<span class="number-percentage" data-value="250"
														data-animation-duration="3500" data-style="static">0</span>
													<span class="super">+</span>
												</div>

												<h3 class="funfact-title">Dipercaya Customer</h3>
											</div>
										</div>
									</div>


								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-3b266ba2"
					data-id="3b266ba2" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-f6ce93a elementor-widget elementor-widget-elementskit-funfact"
							data-id="f6ce93a" data-element_type="widget" data-widget_type="elementskit-funfact.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div class="elementskit-funfact text-center    divider_funfact position_top">
										<div class="vertical-bar border_right_side"></div>

										<div class="elementskit-funfact-inner ">

											<div class="funfact-content">
												<div class="number-percentage-wraper">
													<span class="number-percentage" data-value="400"
														data-animation-duration="3500" data-style="static">0</span>
													<span class="super">+</span>
												</div>

												<h3 class="funfact-title">Pekerjaan Selesai</h3>
											</div>
										</div>
									</div>


								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-71143942"
					data-id="71143942" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-2616f22e elementor-widget elementor-widget-elementskit-funfact"
							data-id="2616f22e" data-element_type="widget"
							data-widget_type="elementskit-funfact.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div class="elementskit-funfact text-center    divider_funfact position_top">
										<div class="vertical-bar border_right_side"></div>

										<div class="elementskit-funfact-inner ">

											<div class="funfact-content">
												<div class="number-percentage-wraper">
													<span class="number-percentage" data-value="5"
														data-animation-duration="1500" data-style="static">0</span>
													<span class="super">+</span>
												</div>

												<h3 class="funfact-title">Pengalaman Bertahun-tahun</h3>
											</div>
										</div>
									</div>


								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-3d805cea elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="3d805cea" data-element_type="section"
			data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-2b882ef3"
					data-id="2b882ef3" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-5bbbdfc5 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="5bbbdfc5" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-47866125"
									data-id="47866125" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-326ba645"
									data-id="326ba645" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-5f92d01a elementor-widget elementor-widget-elementskit-heading"
											data-id="5f92d01a" data-element_type="widget"
											data-widget_type="elementskit-heading.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div
														class="ekit-heading elementskit-section-title-wraper center   ekit_heading_tablet-   ekit_heading_mobile-">
														<h2 class="ekit-heading--title elementskit-section-title ">
															Frequently Asked <span>Questions</span></h2>
														<div class='ekit-heading__description'>
															<p>Berikut adalah beberapa pertanyaan yang sering diajukan
																terkait layanan kami.</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-15aa4a4a"
									data-id="15aa4a4a" data-element_type="column">
									<div class="elementor-widget-wrap">
									</div>
								</div>
							</div>
						</section>
						<section
							class="elementor-section elementor-inner-section elementor-element elementor-element-1be5d8d7 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
							data-id="1be5d8d7" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-475c737d"
									data-id="475c737d" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-6e4ac25 elementor-widget elementor-widget-image"
											data-id="6e4ac25" data-element_type="widget"
											data-widget_type="image.default">
											<div class="elementor-widget-container">
												<img loading="lazy" decoding="async" width="866" height="443"
													src="wp-content/uploads/2023/08/undraw_engineering_team_a7n2.svg"
													class="attachment-full size-full wp-image-118" alt="" />
											</div>
										</div>
									</div>
								</div>
								<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-7d6129b4"
									data-id="7d6129b4" data-element_type="column">
									<div class="elementor-widget-wrap elementor-element-populated">
										<div class="elementor-element elementor-element-3cf0463d elementor-widget elementor-widget-elementskit-accordion"
											data-id="3cf0463d" data-element_type="widget"
											data-widget_type="elementskit-accordion.default">
											<div class="elementor-widget-container">
												<div class="ekit-wid-con">
													<div class="elementskit-accordion accoedion-primary"
														id="accordion-68ce19c05380e">


														<div class="elementskit-card active">
															<div class="elementskit-card-header"
																id="primaryHeading-0-3cf0463d">
																<a href="#collapse-219959468ce19c05380e"
																	class="ekit-accordion--toggler elementskit-btn-link collapsed"
																	data-ekit-toggle="collapse"
																	data-target="#Collapse-219959468ce19c05380e"
																	aria-expanded="true"
																	aria-controls="Collapse-219959468ce19c05380e">

																	<span class="ekit-accordion-title">Bagaimana saya
																		bisa memesan tenda untuk acara saya?</span>


																	<div class="ekit_accordion_icon_group">
																		<div class="ekit_accordion_normal_icon">
																			<!-- Normal Icon -->
																			<i class="icon icon-plus icon-open icon-right"
																				aria-hidden="true"></i>
																		</div>

																		<div class="ekit_accordion_active_icon">
																			<!-- Active Icon -->
																			<i class="icon icon-minus icon-closed icon-right"
																				aria-hidden="true"></i>
																		</div>

																	</div>


																</a>
															</div>

															<div id="Collapse-219959468ce19c05380e"
																class=" show collapse"
																aria-labelledby="primaryHeading-0-3cf0463d"
																data-parent="#accordion-68ce19c05380e">

																<div
																	class="elementskit-card-body ekit-accordion--content">
																	<p>Proses pemesanan tenda sangatlah mudah. Kunjungi
																		situs web kami, pilih jenis tenda yang kamu
																		inginkan, tentukan ukuran dan detail lainnya,
																		lalu konsultasikan dengan admin.</p>
																</div>

															</div>

														</div><!-- .elementskit-card END -->


														<div class="elementskit-card ">
															<div class="elementskit-card-header"
																id="primaryHeading-1-3cf0463d">
																<a href="#collapse-ae2191d68ce19c05380e"
																	class="ekit-accordion--toggler elementskit-btn-link collapsed"
																	data-ekit-toggle="collapse"
																	data-target="#Collapse-ae2191d68ce19c05380e"
																	aria-expanded="false"
																	aria-controls="Collapse-ae2191d68ce19c05380e">

																	<span class="ekit-accordion-title">Apakah harga sewa
																		tenda sudah termasuk pengiriman dan
																		pemasangan?</span>


																	<div class="ekit_accordion_icon_group">
																		<div class="ekit_accordion_normal_icon">
																			<!-- Normal Icon -->
																			<i class="icon icon-plus icon-open icon-right"
																				aria-hidden="true"></i>
																		</div>

																		<div class="ekit_accordion_active_icon">
																			<!-- Active Icon -->
																			<i class="icon icon-minus icon-closed icon-right"
																				aria-hidden="true"></i>
																		</div>

																	</div>


																</a>
															</div>

															<div id="Collapse-ae2191d68ce19c05380e" class=" collapse"
																aria-labelledby="primaryHeading-1-3cf0463d"
																data-parent="#accordion-68ce19c05380e">

																<div
																	class="elementskit-card-body ekit-accordion--content">
																	<p>Ya, harga sewa tenda biasanya sudah termasuk
																		biaya pengiriman dan pemasangan. Namun, biaya
																		tersebut mungkin bervariasi tergantung lokasi
																		acara dan kompleksitas pemasangan. Pastikan
																		untuk membaca informasi terperinci mengenai
																		biaya dan layanan yang termasuk dalam penawaran
																		kami.</p>
																</div>

															</div>

														</div><!-- .elementskit-card END -->


														<div class="elementskit-card ">
															<div class="elementskit-card-header"
																id="primaryHeading-2-3cf0463d">
																<a href="#collapse-18730b268ce19c05380e"
																	class="ekit-accordion--toggler elementskit-btn-link collapsed"
																	data-ekit-toggle="collapse"
																	data-target="#Collapse-18730b268ce19c05380e"
																	aria-expanded="false"
																	aria-controls="Collapse-18730b268ce19c05380e">

																	<span class="ekit-accordion-title">Berapa lama
																		sebelum acara saya sebaiknya memesan
																		tenda?</span>


																	<div class="ekit_accordion_icon_group">
																		<div class="ekit_accordion_normal_icon">
																			<!-- Normal Icon -->
																			<i class="icon icon-plus icon-open icon-right"
																				aria-hidden="true"></i>
																		</div>

																		<div class="ekit_accordion_active_icon">
																			<!-- Active Icon -->
																			<i class="icon icon-minus icon-closed icon-right"
																				aria-hidden="true"></i>
																		</div>

																	</div>


																</a>
															</div>

															<div id="Collapse-18730b268ce19c05380e" class=" collapse"
																aria-labelledby="primaryHeading-2-3cf0463d"
																data-parent="#accordion-68ce19c05380e">

																<div
																	class="elementskit-card-body ekit-accordion--content">
																	<p>Kami merekomendasikan untuk memesan tenda
																		setidaknya beberapa minggu sebelum tanggal
																		acara. Hal ini memberi kami waktu yang cukup
																		untuk melakukan persiapan, pengiriman, dan
																		pemasangan dengan baik. Namun, jika ada
																		kebutuhan mendesak, kami akan berusaha
																		memberikan solusi yang sesuai.</p>
																</div>

															</div>

														</div><!-- .elementskit-card END -->


														<div class="elementskit-card ">
															<div class="elementskit-card-header"
																id="primaryHeading-3-3cf0463d">
																<a href="#collapse-b04fba268ce19c05380e"
																	class="ekit-accordion--toggler elementskit-btn-link collapsed"
																	data-ekit-toggle="collapse"
																	data-target="#Collapse-b04fba268ce19c05380e"
																	aria-expanded="false"
																	aria-controls="Collapse-b04fba268ce19c05380e">

																	<span class="ekit-accordion-title">Apakah saya bisa
																		memilih desain atau tema khusus untuk tenda
																		saya?</span>


																	<div class="ekit_accordion_icon_group">
																		<div class="ekit_accordion_normal_icon">
																			<!-- Normal Icon -->
																			<i class="icon icon-plus icon-open icon-right"
																				aria-hidden="true"></i>
																		</div>

																		<div class="ekit_accordion_active_icon">
																			<!-- Active Icon -->
																			<i class="icon icon-minus icon-closed icon-right"
																				aria-hidden="true"></i>
																		</div>

																	</div>


																</a>
															</div>

															<div id="Collapse-b04fba268ce19c05380e" class=" collapse"
																aria-labelledby="primaryHeading-3-3cf0463d"
																data-parent="#accordion-68ce19c05380e">

																<div
																	class="elementskit-card-body ekit-accordion--content">
																	<p>Tentu saja! Kami sangat mendukung kreativitas dan
																		kesesuaian tema acaramu. Kami memiliki berbagai
																		opsi desain dan tema yang bisa dipilih, dan kami
																		juga bisa bekerja denganmu untuk menghasilkan
																		desain khusus sesuai dengan preferensimu. Jangan
																		ragu untuk berbicara dengan tim kami mengenai
																		visi desainmu.</p>
																</div>

															</div>

														</div><!-- .elementskit-card END -->

													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-64defd6a elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="64defd6a" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-56b152bc"
					data-id="56b152bc" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-39dba76 elementor-widget elementor-widget-menu-anchor"
							data-id="39dba76" data-element_type="widget" data-widget_type="menu-anchor.default">
							<div class="elementor-widget-container">
								<style>
									/*! elementor - v3.20.0 - 26-03-2024 */
									body.elementor-page .elementor-widget-menu-anchor {
										margin-bottom: 0
									}
								</style>
								<div id="clients" class="elementor-menu-anchor"></div>
							</div>
						</div>
						<div class="elementor-element elementor-element-27c6cf48 elementor-widget elementor-widget-elementskit-heading"
							data-id="27c6cf48" data-element_type="widget"
							data-widget_type="elementskit-heading.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div
										class="ekit-heading elementskit-section-title-wraper center   ekit_heading_tablet-   ekit_heading_mobile-">
										<h2 class="ekit-heading--title elementskit-section-title ">Klien
											<span>Kami</span>
										</h2>
										<div class='ekit-heading__description'>
											<p>Mitra Sukses Kami: Bersama Mewujudkan Setiap Acara yang Tak Terlupakan
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-33dd5ef elementor-widget elementor-widget-elementskit-client-logo"
							data-id="33dd5ef" data-element_type="widget"
							data-widget_type="elementskit-client-logo.default">
							<div class="elementor-widget-container">
								<div class="ekit-wid-con">
									<div class="elementskit-clients-slider  simple_logo_image"
										data-config="{&quot;rtl&quot;:false,&quot;arrows&quot;:false,&quot;dots&quot;:false,&quot;autoplay&quot;:true,&quot;speed&quot;:1000,&quot;slidesPerView&quot;:4,&quot;slidesPerGroup&quot;:1,&quot;pauseOnHover&quot;:true,&quot;loop&quot;:false,&quot;breakpoints&quot;:{&quot;320&quot;:{&quot;slidesPerView&quot;:1,&quot;slidesPerGroup&quot;:1,&quot;spaceBetween&quot;:10},&quot;768&quot;:{&quot;slidesPerView&quot;:&quot;3&quot;,&quot;slidesPerGroup&quot;:1,&quot;spaceBetween&quot;:10},&quot;1024&quot;:{&quot;slidesPerView&quot;:4,&quot;slidesPerGroup&quot;:1,&quot;spaceBetween&quot;:15}}}"
										data-direction="">
										<div class="ekit-main-swiper swiper">
											<div class="swiper-wrapper">
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="San marinas">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="150"
																	height="150"
																	src="wp-content/uploads/2023/08/logo-pt-mms-group-indonesia-150x150-1.png"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="Heritage">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="300"
																	height="131"
																	src="wp-content/uploads/2023/08/polluxmallchadstone-logo-grey-300x131-1.png"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher"
															title="Tenesse Hipster">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="150"
																	height="150"
																	src="wp-content/uploads/2023/08/logo-balai-k3-150x150-1.png"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="Sophie">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="150"
																	height="150"
																	src="wp-content/uploads/2023/08/Logo-Baru-PT-KAI-150x150-1.jpg"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="Lumberjacks">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="300"
																	height="246"
																	src="wp-content/uploads/2023/08/logo-daihatsu-300x246-1.png"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher"
															title="Tenesse Hipster">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="300"
																	height="91"
																	src="wp-content/uploads/2023/08/logo-genesia-convex-300x91-1.jpg"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="Sophie">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="150"
																	height="150"
																	src="wp-content/uploads/2023/08/logo-kingland-avenue-150x150-1.jpg"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="List Title">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="150"
																	height="150"
																	src="wp-content/uploads/2023/08/logo-Pt.Tigaraksa-Satria-150x150-1.jpg"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
												<div class="elementskit-client-slider-item swiper-slide log-separator">
													<div class="swiper-slide-inner">
														<div class="single-client image-switcher" title="List Title">

															<div class="content-image">

																<img loading="lazy" decoding="async" width="300"
																	height="150"
																	src="wp-content/uploads/2023/08/logo-pt-asuransi-raksa-pratikara-300x150-1.jpg"
																	class="" alt="" />
															</div>


														</div>
													</div>
												</div>
											</div>


										</div><!-- .elementskit-clients-slider END -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section
			class="elementor-section elementor-top-section elementor-element elementor-element-3fb0924 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
			data-id="3fb0924" data-element_type="section">
			<div class="elementor-container elementor-column-gap-default">
				<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-e8a9048"
					data-id="e8a9048" data-element_type="column">
					<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-3231525 elementor-widget__width-auto elementor-fixed elementor-widget elementor-widget-button"
							data-id="3231525" data-element_type="widget"
							data-settings="{&quot;_position&quot;:&quot;fixed&quot;}" data-widget_type="button.default">
							<div class="elementor-widget-container">
								<div class="elementor-button-wrapper">
									<a class="elementor-button elementor-button-link elementor-size-sm"
										href="https://wa.me/6281386500020?text=Halo%20Saya%20Ingin%20Bertanya%20Tentang%20Layanan%20Sewa%20Tenda">
										<span class="elementor-button-content-wrapper">
											<span class="elementor-button-icon elementor-align-icon-left">

											</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<div class="ekit-template-content-markup ekit-template-content-footer ekit-template-content-theme-support">
		<div data-elementor-type="wp-post" data-elementor-id="25" class="elementor elementor-25"
			data-elementor-post-type="elementskit_template">
			<section
				class="elementor-section elementor-top-section elementor-element elementor-element-690245f0 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
				data-id="690245f0" data-element_type="section" id="xs_footer_13">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-1c340aeb"
						data-id="1c340aeb" data-element_type="column">
						<div class="elementor-widget-wrap elementor-element-populated">
							<div class="elementor-element elementor-element-33e806d elementor-widget elementor-widget-image"
								data-id="33e806d" data-element_type="widget" data-widget_type="image.default">
								<div class="elementor-widget-container">
									<a href="https://wpmet.com/plugin/elementskit/">
										<img width="1095" height="734" src="wp-content/uploads/2023/08/logo.png"
											class="attachment-full size-full wp-image-16" alt="logo-SKB"
											sizes="(max-width: 1095px) 100vw, 1095px" /> </a>
								</div>
							</div>
							<div class="elementor-element elementor-element-417cf20b elementor-widget elementor-widget-text-editor"
								data-id="417cf20b" data-element_type="widget" data-widget_type="text-editor.default">
								<div class="elementor-widget-container">
									<style>
										/*! elementor - v3.20.0 - 26-03-2024 */
										.elementor-widget-text-editor.elementor-drop-cap-view-stacked .elementor-drop-cap {
											background-color: #69727d;
											color: #fff
										}

										.elementor-widget-text-editor.elementor-drop-cap-view-framed .elementor-drop-cap {
											color: #69727d;
											border: 3px solid;
											background-color: transparent
										}

										.elementor-widget-text-editor:not(.elementor-drop-cap-view-default) .elementor-drop-cap {
											margin-top: 8px
										}

										.elementor-widget-text-editor:not(.elementor-drop-cap-view-default) .elementor-drop-cap-letter {
											width: 1em;
											height: 1em
										}

										.elementor-widget-text-editor .elementor-drop-cap {
											float: left;
											text-align: center;
											line-height: 1;
											font-size: 50px
										}

										.elementor-widget-text-editor .elementor-drop-cap-letter {
											display: inline-block
										}
									</style>
									<p>Tingkatkan acaramu dengan sentuhan kreatif dari <strong>Sumber Kreasi
											Bersama</strong>. Kami siap menghadirkan keajaiban bagi setiap momen
										istimewamu.</p>
								</div>
							</div>
							<div class="elementor-element elementor-element-255afb28 elementor-widget elementor-widget-elementskit-social-media"
								data-id="255afb28" data-element_type="widget"
								data-widget_type="elementskit-social-media.default">
								<div class="elementor-widget-container">
									<div class="ekit-wid-con">
										<ul class="ekit_social_media">
											<li class="elementor-repeater-item-da8f4de">
												<a href="#" aria-label="Facebook" class="facebook">

													<i aria-hidden="true" class="icon icon-facebook"></i>
												</a>
											</li>
											<li class="elementor-repeater-item-048c536">
												<a href="cdn-cgi/l/email-protection.html#deadabb3bcbbacb5acbbbfadb7bcbbacadbfb3bff0b7ba9eb9b3bfb7b2f0bdb1b3"
													aria-label="dribbble" class="envelope">

													<i aria-hidden="true" class="fas fa-envelope"></i>
												</a>
											</li>
											<li class="elementor-repeater-item-c8596be">
												<a href="https://www.instagram.com/sumberkreasibersama/"
													aria-label="Instagram" class="1">

													<i aria-hidden="true" class="icon icon-instagram-1"></i>
												</a>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-21d0e495"
						data-id="21d0e495" data-element_type="column">
						<div class="elementor-widget-wrap elementor-element-populated">
							<div class="elementor-element elementor-element-1869892a elementor-widget elementor-widget-heading"
								data-id="1869892a" data-element_type="widget" data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<style>
										/*! elementor - v3.20.0 - 26-03-2024 */
										.elementor-heading-title {
											padding: 0;
											margin: 0;
											line-height: 1
										}

										.elementor-widget-heading .elementor-heading-title[class*=elementor-size-]>a {
											color: inherit;
											font-size: inherit;
											line-height: inherit
										}

										.elementor-widget-heading .elementor-heading-title.elementor-size-small {
											font-size: 15px
										}

										.elementor-widget-heading .elementor-heading-title.elementor-size-medium {
											font-size: 19px
										}

										.elementor-widget-heading .elementor-heading-title.elementor-size-large {
											font-size: 29px
										}

										.elementor-widget-heading .elementor-heading-title.elementor-size-xl {
											font-size: 39px
										}

										.elementor-widget-heading .elementor-heading-title.elementor-size-xxl {
											font-size: 59px
										}
									</style>
									<h2 class="elementor-heading-title elementor-size-default">Useful Links</h2>
								</div>
							</div>
							<section
								class="elementor-section elementor-inner-section elementor-element elementor-element-270ce745 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
								data-id="270ce745" data-element_type="section">
								<div class="elementor-container elementor-column-gap-default">
									<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-2c6efee1"
										data-id="2c6efee1" data-element_type="column">
										<div class="elementor-widget-wrap elementor-element-populated">
											<div class="elementor-element elementor-element-78ab9fdc elementor-widget elementor-widget-elementskit-page-list"
												data-id="78ab9fdc" data-element_type="widget"
												data-widget_type="elementskit-page-list.default">
												<div class="elementor-widget-container">
													<div class="ekit-wid-con">
														<div class="elementor-icon-list-items ">
															<div class="elementor-icon-list-item   ">
																<a class="elementor-repeater-item-01d06f0 ekit_badge_left"
																	href="index.html" target="_blank" rel="nofollow">
																	<div class="ekit_page_list_content">
																		<span class="elementor-icon-list-text">
																			<span
																				class="ekit_page_list_title_title">Home</span>
																		</span>
																	</div>
																</a>
															</div>


														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-1ee8f0bf"
										data-id="1ee8f0bf" data-element_type="column">
										<div class="elementor-widget-wrap elementor-element-populated">
											<div class="elementor-element elementor-element-304a1510 elementor-widget elementor-widget-elementskit-page-list"
												data-id="304a1510" data-element_type="widget"
												data-widget_type="elementskit-page-list.default">
												<div class="elementor-widget-container">
													<div class="ekit-wid-con">
														<div class="elementor-icon-list-items ">

															<div class="elementor-icon-list-item   ">
																<a class="elementor-repeater-item-324f54e ekit_badge_left"
																	href="index.html#clients" target="_blank"
																	rel="nofollow">
																	<div class="ekit_page_list_content">
																		<span class="elementor-icon-list-text">
																			<span
																				class="ekit_page_list_title_title">Clients</span>
																		</span>
																	</div>
																</a>
															</div>
															<div class="elementor-icon-list-item   ">
																<a class="elementor-repeater-item-5245ae1 ekit_badge_left"
																	href="contact/index.html" target="_blank"
																	rel="nofollow">
																	<div class="ekit_page_list_content">
																		<span class="elementor-icon-list-text">
																			<span
																				class="ekit_page_list_title_title">Contact
																				us</span>
																		</span>
																	</div>
																</a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>
					</div>
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-5e1588a2"
						data-id="5e1588a2" data-element_type="column">
						<div class="elementor-widget-wrap elementor-element-populated">
							<div class="elementor-element elementor-element-5739b3f2 elementor-widget elementor-widget-heading"
								data-id="5739b3f2" data-element_type="widget" data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<h2 class="elementor-heading-title elementor-size-default">Address</h2>
								</div>
							</div>
							<div class="elementor-element elementor-element-94cb33e elementor-widget elementor-widget-html"
								data-id="94cb33e" data-element_type="widget" data-widget_type="html.default">
								<div class="elementor-widget-container">
									<iframe
										src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12756.29516718467!2d98.6668043!3d3.5496274!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131004470cb3d%3A0x47555f7235e84662!2sArjun%20Rental%20Tenda!5e0!3m2!1sid!2sid!4v1728196300000!5m2!1sid!2sid"
										width="600" height="220" style="border:0;" allowfullscreen="" loading="lazy"
										referrerpolicy="no-referrer-when-downgrade"></iframe>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section
				class="elementor-section elementor-top-section elementor-element elementor-element-62c3d33b elementor-section-boxed elementor-section-height-default elementor-section-height-default"
				data-id="62c3d33b" data-element_type="section"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-2e4b0dd8"
						data-id="2e4b0dd8" data-element_type="column">
						<div class="elementor-widget-wrap elementor-element-populated">
							<div class="elementor-element elementor-element-2e7e3594 elementor-widget elementor-widget-elementskit-heading"
								data-id="2e7e3594" data-element_type="widget"
								data-widget_type="elementskit-heading.default">
								<div class="elementor-widget-container">
									<div class="ekit-wid-con">
										<div
											class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-text_center">
											<p class="ekit-heading--title elementskit-section-title ">©2023.
												Sewatendaskb.com. All Rights Reserved. Powered by [Sumber Kreasi
												Bersama]</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
	<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
	<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/*"},{"not":{"href_matches":["\/wp-*.php","\/wp-admin\/*","\/wp-content\/uploads\/*","\/wp-content\/*","\/wp-content\/plugins\/*","\/wp-content\/themes\/hello-elementor\/*","\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
	<link rel='stylesheet' id='elementor-gallery-css'
		href='wp-content/plugins/elementor/assets/lib/e-gallery/css/e-gallery.min7359.css?ver=1.2.0' media='all' />
	<link rel='stylesheet' id='odometer-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/4vvv1jt/1xzsg.css" media='all' />
	<link rel='stylesheet' id='elementskit-reset-button-for-pro-form-css-css'
		href="wp-content/cache/speedycache/sewatendaskb.com/assets/1o50awet/1xzsg.css" media='all' />
	<link rel='stylesheet' id='e-animations-css'
		href='wp-content/plugins/elementor/assets/lib/animations/animations.mince8e.css?ver=3.20.3' media='all' />
	<script src="wp-content/plugins/whatsapp-for-wordpress/assets/dist/js/njt-whatsappedb1.js?ver=3.4.4"
		id="nta-wa-libs-js"></script>
	<script id="nta-js-global-js-extra">
		var njt_wa_global = { "ajax_url": "https:\/\/sewatendaskb.com\/wp-admin\/admin-ajax.php", "nonce": "8d7fcfa6ca", "defaultAvatarSVG": "<svg width=\"48px\" height=\"48px\" class=\"nta-whatsapp-default-avatar\" version=\"1.1\" id=\"Layer_1\" xmlns=\"http:\/\/www.w3.org\/2000\/svg\" xmlns:xlink=\"http:\/\/www.w3.org\/1999\/xlink\" x=\"0px\" y=\"0px\"\n            viewBox=\"0 0 512 512\" style=\"enable-background:new 0 0 512 512;\" xml:space=\"preserve\">\n            <path style=\"fill:#EDEDED;\" d=\"M0,512l35.31-128C12.359,344.276,0,300.138,0,254.234C0,114.759,114.759,0,255.117,0\n            S512,114.759,512,254.234S395.476,512,255.117,512c-44.138,0-86.51-14.124-124.469-35.31L0,512z\"\/>\n            <path style=\"fill:#55CD6C;\" d=\"M137.71,430.786l7.945,4.414c32.662,20.303,70.621,32.662,110.345,32.662\n            c115.641,0,211.862-96.221,211.862-213.628S371.641,44.138,255.117,44.138S44.138,137.71,44.138,254.234\n            c0,40.607,11.476,80.331,32.662,113.876l5.297,7.945l-20.303,74.152L137.71,430.786z\"\/>\n            <path style=\"fill:#FEFEFE;\" d=\"M187.145,135.945l-16.772-0.883c-5.297,0-10.593,1.766-14.124,5.297\n            c-7.945,7.062-21.186,20.303-24.717,37.959c-6.179,26.483,3.531,58.262,26.483,90.041s67.09,82.979,144.772,105.048\n            c24.717,7.062,44.138,2.648,60.028-7.062c12.359-7.945,20.303-20.303,22.952-33.545l2.648-12.359\n            c0.883-3.531-0.883-7.945-4.414-9.71l-55.614-25.6c-3.531-1.766-7.945-0.883-10.593,2.648l-22.069,28.248\n            c-1.766,1.766-4.414,2.648-7.062,1.766c-15.007-5.297-65.324-26.483-92.69-79.448c-0.883-2.648-0.883-5.297,0.883-7.062\n            l21.186-23.834c1.766-2.648,2.648-6.179,1.766-8.828l-25.6-57.379C193.324,138.593,190.676,135.945,187.145,135.945\"\/>\n        <\/svg>", "defaultAvatarUrl": "https:\/\/sewatendaskb.com\/wp-content\/plugins\/whatsapp-for-wordpress\/assets\/img\/whatsapp_logo.svg", "timezone": "+07:00", "i18n": { "online": "Online", "offline": "Offline" }, "urlSettings": { "onDesktop": "api", "onMobile": "api", "openInNewTab": "ON" } };
	</script>
	<script src="wp-content/plugins/whatsapp-for-wordpress/assets/js/whatsapp-buttonedb1.js?ver=3.4.4"
		id="nta-js-global-js"></script>
	<script src="wp-content/themes/hello-elementor/assets/js/hello-frontend.min41fe.js?ver=3.0.1"
		id="hello-theme-frontend-js"></script>
	<script src="wp-content/plugins/elementskit-lite/libs/framework/assets/js/frontend-script324d.js?ver=3.1.0"
		id="elementskit-framework-js-frontend-js"></script>
	<script id="elementskit-framework-js-frontend-js-after">
		var elementskit = {
			resturl: 'https://sewatendaskb.com/wp-json/elementskit/v1/',
		}


	</script>
	<script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/widget-scripts324d.js?ver=3.1.0"
		id="ekit-widget-scripts-js"></script>
	<script src="wp-content/plugins/elementor-pro/assets/lib/smartmenus/jquery.smartmenus.min1576.js?ver=1.2.1"
		id="smartmenus-js"></script>
	<script src="wp-content/plugins/elementor/assets/lib/e-gallery/js/e-gallery.min7359.js?ver=1.2.0"
		id="elementor-gallery-js"></script>
	<script src="wp-content/plugins/elementor/assets/lib/waypoints/waypoints.min05da.js?ver=4.0.2"
		id="elementor-waypoints-js"></script>
	<script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/odometer.min324d.js?ver=3.1.0"
		id="odometer-js"></script>
	<script src="wp-content/plugins/elementor-pro/assets/js/webpack-pro.runtime.min7329.js?ver=3.20.2"
		id="elementor-pro-webpack-runtime-js"></script>
	<script src="wp-content/plugins/elementor/assets/js/webpack.runtime.mince8e.js?ver=3.20.3"
		id="elementor-webpack-runtime-js"></script>
	<script src="wp-content/plugins/elementor/assets/js/frontend-modules.mince8e.js?ver=3.20.3"
		id="elementor-frontend-modules-js"></script>
	<script src="wp-includes/js/dist/hooks.min4fdd.js?ver=4d63a3d491d11ffd8ac6" id="wp-hooks-js"></script>
	<script src="wp-includes/js/dist/i18n.minc33c.js?ver=5e580eb46a90c2b997e6" id="wp-i18n-js"></script>
	<script id="wp-i18n-js-after">
		wp.i18n.setLocaleData({ 'text direction\u0004ltr': ['ltr'] });
	</script>
	<script id="elementor-pro-frontend-js-before">
		var ElementorProFrontendConfig = { "ajaxurl": "https:\/\/sewatendaskb.com\/wp-admin\/admin-ajax.php", "nonce": "6baab525df", "urls": { "assets": "https:\/\/sewatendaskb.com\/wp-content\/plugins\/elementor-pro\/assets\/", "rest": "https:\/\/sewatendaskb.com\/wp-json\/" }, "shareButtonsNetworks": { "facebook": { "title": "Facebook", "has_counter": true }, "twitter": { "title": "Twitter" }, "linkedin": { "title": "LinkedIn", "has_counter": true }, "pinterest": { "title": "Pinterest", "has_counter": true }, "reddit": { "title": "Reddit", "has_counter": true }, "vk": { "title": "VK", "has_counter": true }, "odnoklassniki": { "title": "OK", "has_counter": true }, "tumblr": { "title": "Tumblr" }, "digg": { "title": "Digg" }, "skype": { "title": "Skype" }, "stumbleupon": { "title": "StumbleUpon", "has_counter": true }, "mix": { "title": "Mix" }, "telegram": { "title": "Telegram" }, "pocket": { "title": "Pocket", "has_counter": true }, "xing": { "title": "XING", "has_counter": true }, "whatsapp": { "title": "WhatsApp" }, "email": { "title": "Email" }, "print": { "title": "Print" }, "x-twitter": { "title": "X" }, "threads": { "title": "Threads" } }, "facebook_sdk": { "lang": "en_US", "app_id": "" }, "lottie": { "defaultAnimationUrl": "https:\/\/sewatendaskb.com\/wp-content\/plugins\/elementor-pro\/modules\/lottie\/assets\/animations\/default.json" } };
	</script>
	<script src="wp-content/plugins/elementor-pro/assets/js/frontend.min7329.js?ver=3.20.2"
		id="elementor-pro-frontend-js"></script>
	<script src="wp-includes/js/jquery/ui/core.minb37e.js?ver=1.13.3" id="jquery-ui-core-js"></script>
	<script id="elementor-frontend-js-before">
		var elementorFrontendConfig = { "environmentMode": { "edit": false, "wpPreview": false, "isScriptDebug": false }, "i18n": { "shareOnFacebook": "Share on Facebook", "shareOnTwitter": "Share on Twitter", "pinIt": "Pin it", "download": "Download", "downloadImage": "Download image", "fullscreen": "Fullscreen", "zoom": "Zoom", "share": "Share", "playVideo": "Play Video", "previous": "Previous", "next": "Next", "close": "Close", "a11yCarouselWrapperAriaLabel": "Carousel | Horizontal scrolling: Arrow Left & Right", "a11yCarouselPrevSlideMessage": "Previous slide", "a11yCarouselNextSlideMessage": "Next slide", "a11yCarouselFirstSlideMessage": "This is the first slide", "a11yCarouselLastSlideMessage": "This is the last slide", "a11yCarouselPaginationBulletMessage": "Go to slide" }, "is_rtl": false, "breakpoints": { "xs": 0, "sm": 480, "md": 768, "lg": 1025, "xl": 1440, "xxl": 1600 }, "responsive": { "breakpoints": { "mobile": { "label": "Mobile Portrait", "value": 767, "default_value": 767, "direction": "max", "is_enabled": true }, "mobile_extra": { "label": "Mobile Landscape", "value": 880, "default_value": 880, "direction": "max", "is_enabled": false }, "tablet": { "label": "Tablet Portrait", "value": 1024, "default_value": 1024, "direction": "max", "is_enabled": true }, "tablet_extra": { "label": "Tablet Landscape", "value": 1200, "default_value": 1200, "direction": "max", "is_enabled": false }, "laptop": { "label": "Laptop", "value": 1366, "default_value": 1366, "direction": "max", "is_enabled": false }, "widescreen": { "label": "Widescreen", "value": 2400, "default_value": 2400, "direction": "min", "is_enabled": false } } }, "version": "3.20.3", "is_static": false, "experimentalFeatures": { "e_optimized_assets_loading": true, "e_optimized_css_loading": true, "additional_custom_breakpoints": true, "e_swiper_latest": true, "theme_builder_v2": true, "hello-theme-header-footer": true, "block_editor_assets_optimize": true, "ai-layout": true, "landing-pages": true, "e_image_loading_optimization": true, "notes": true, "form-submissions": true }, "urls": { "assets": "https:\/\/sewatendaskb.com\/wp-content\/plugins\/elementor\/assets\/" }, "swiperClass": "swiper", "settings": { "page": [], "editorPreferences": [] }, "kit": { "active_breakpoints": ["viewport_mobile", "viewport_tablet"], "global_image_lightbox": "yes", "lightbox_enable_counter": "yes", "lightbox_enable_fullscreen": "yes", "lightbox_enable_zoom": "yes", "lightbox_enable_share": "yes", "lightbox_title_src": "title", "lightbox_description_src": "description", "hello_header_logo_type": "logo", "hello_header_menu_layout": "horizontal", "hello_footer_logo_type": "logo" }, "post": { "id": 42, "title": "Home%20-%20Sewa%20Tenda", "excerpt": "", "featuredImage": false } };
	</script>
	<script src="wp-content/plugins/elementor/assets/js/frontend.mince8e.js?ver=3.20.3"
		id="elementor-frontend-js"></script>
	<script src="wp-content/plugins/elementor-pro/assets/js/elements-handlers.min7329.js?ver=3.20.2"
		id="pro-elements-handlers-js"></script>
	<script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/animate-circle.min324d.js?ver=3.1.0"
		id="animate-circle-js"></script>
	<script id="elementskit-elementor-js-extra">
		var ekit_config = { "ajaxurl": "https:\/\/sewatendaskb.com\/wp-admin\/admin-ajax.php", "nonce": "99e6b68967" };
	</script>
	<script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/elementor324d.js?ver=3.1.0"
		id="elementskit-elementor-js"></script>
	<script src="wp-content/plugins/elementskit/widgets/init/assets/js/elementor9b70.js?ver=3.3.0"
		id="elementskit-elementor-pro-js"></script>
	<script defer
		src="wp-content/plugins/elementskit/modules/sticky-content/assets/js/elementskit-sticky-content9b70.js?ver=3.3.0"
		id="elementskit-sticky-content-script-init-defer-js"></script>
	<script
		src="wp-content/plugins/elementskit/modules/pro-form-reset-button/assets/js/elementskit-reset-button9b70.js?ver=3.3.0"
		id="elementskit-reset-button-js"></script>
	<script src="wp-content/plugins/elementor-pro/assets/lib/sticky/jquery.sticky.min7329.js?ver=3.20.2"
		id="e-sticky-js"></script>

</body>

<!-- Mirrored from sewatendaskb.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 03 Oct 2025 08:28:40 GMT -->

</html>
<!-- Page Cached by SpeedyCache, took 0.41675209999084 seconds to cache, on 20-09-25 10:04:32 -->