<?php 
session_start();
require 'dashboard/connection.php';
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="facebook-domain-verification" content="1eal7v0ytj5ghaerbk1huoirbvi9h5" />

    <!-- Google Tag Manager -->

    <script>
        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PBHF9SZ');
    </script>

    <!-- End Google Tag Manager -->

    <link href="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/css/cgu.css" rel="stylesheet">
    <link
        href="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/css/cdn.datatables.net_1.13.4_css_jquery.dataTables.css"
        rel="stylesheet" />
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/code.jquery.com_jquery-3.6.0.js"></script>
    <style>
        .celegancepage {

            padding: 13px 4px;

            z-index: 10;

            color: #fff;
            border-radius: 7px 0 0 7px;
            position: absolute;
            top: 140px;
            right: 0;

            z-index: 100;

            background: #830f23;
            writing-mode: vertical-lr;
        }

        .celegancepage a.inner_celegance {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            transform: scale(-1);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .blink {
            color: #fff;
            border-radius: 7px 0 0 7px;
            text-transform: uppercase;
            position: absolute;
            top: 235px;
            right: 0;
            text-decoration: none;
            z-index: 10;
            box-shadow: 0 0 5px #64050596;
        }
    </style>

    <title>Registration &#8211; C V Raman Global University</title>
    <meta name='robots' content='max-image-preview:large' />
    <style>
        img:is([sizes="auto" i], [sizes^="auto," i]) {
            contain-intrinsic-size: 3000px 1500px
        }
    </style>
    <link rel='dns-prefetch' href='//fonts.googleapis.com' />
    <link rel="alternate" type="application/rss+xml" title="C V Raman Global University &raquo; Feed"
        href="https://cgu-odisha.ac.in/feed/" />
    <link rel="alternate" type="application/rss+xml" title="C V Raman Global University &raquo; Comments Feed"
        href="https://cgu-odisha.ac.in/comments/feed/" />
    <script type="text/javascript">
        /* <![CDATA[ */
        window._wpemojiSettings = { "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/15.1.0\/72x72\/", "ext": ".png", "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/15.1.0\/svg\/", "svgExt": ".svg", "source": { "concatemoji": "https:\/\/cgu-odisha.ac.in\/wp-includes\/js\/wp-emoji-release.min.js?ver=6.8.1" } };
        /*! This file is auto-generated */
        !function (i, n) { var o, s, e; function c(e) { try { var t = { supportTests: e, timestamp: (new Date).valueOf() }; sessionStorage.setItem(o, JSON.stringify(t)) } catch (e) { } } function p(e, t, n) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); var t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data), r = (e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0), new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data)); return t.every(function (e, t) { return e === r[t] }) } function u(e, t, n) { switch (t) { case "flag": return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\uddfa\ud83c\uddf3", "\ud83c\uddfa\u200b\ud83c\uddf3") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f"); case "emoji": return !n(e, "\ud83d\udc26\u200d\ud83d\udd25", "\ud83d\udc26\u200b\ud83d\udd25") }return !1 } function f(e, t, n) { var r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : i.createElement("canvas"), a = r.getContext("2d", { willReadFrequently: !0 }), o = (a.textBaseline = "top", a.font = "600 32px Arial", {}); return e.forEach(function (e) { o[e] = t(a, e, n) }), o } function t(e) { var t = i.createElement("script"); t.src = e, t.defer = !0, i.head.appendChild(t) } "undefined" != typeof Promise && (o = "wpEmojiSettingsSupports", s = ["flag", "emoji"], n.supports = { everything: !0, everythingExceptFlag: !0 }, e = new Promise(function (e) { i.addEventListener("DOMContentLoaded", e, { once: !0 }) }), new Promise(function (t) { var n = function () { try { var e = JSON.parse(sessionStorage.getItem(o)); if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests } catch (e) { } return null }(); if (!n) { if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try { var e = "postMessage(" + f.toString() + "(" + [JSON.stringify(s), u.toString(), p.toString()].join(",") + "));", r = new Blob([e], { type: "text/javascript" }), a = new Worker(URL.createObjectURL(r), { name: "wpTestEmojiSupports" }); return void (a.onmessage = function (e) { c(n = e.data), a.terminate(), t(n) }) } catch (e) { } c(n = f(s, u, p)) } t(n) }).then(function (e) { for (var t in e) n.supports[t] = e[t], n.supports.everything = n.supports.everything && n.supports[t], "flag" !== t && (n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && n.supports[t]); n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && !n.supports.flag, n.DOMReady = !1, n.readyCallback = function () { n.DOMReady = !0 } }).then(function () { return e }).then(function () { var e; n.supports.everything || (n.readyCallback(), (e = n.source || {}).concatemoji ? t(e.concatemoji) : e.wpemoji && e.twemoji && (t(e.twemoji), t(e.wpemoji))) })) }((window, document), window._wpemojiSettings);
        /* ]]> */
    </script>
    <style id='wp-emoji-styles-inline-css' type='text/css'>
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
    <style id='classic-theme-styles-inline-css' type='text/css'>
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
    <style id='pdfemb-pdf-embedder-viewer-style-inline-css' type='text/css'>
        .wp-block-pdfemb-pdf-embedder-viewer {
            max-width: none
        }
    </style>
    <style id='global-styles-inline-css' type='text/css'>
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
    <link rel='stylesheet' id='bwg_fonts-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/css/bwg-fonts/fonts.css?ver=0.0.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='sumoselect-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/css/sumoselect.min.css?ver=3.4.6'
        type='text/css' media='all' />
    <link rel='stylesheet' id='mCustomScrollbar-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/css/jquery.mCustomScrollbar.min.css?ver=3.1.5'
        type='text/css' media='all' />
    <link rel='stylesheet' id='bwg_googlefonts-css'
        href='https://fonts.googleapis.com/css?family=Ubuntu&#038;subset=greek,latin,greek-ext,vietnamese,cyrillic-ext,latin-ext,cyrillic'
        type='text/css' media='all' />
    <link rel='stylesheet' id='bwg_frontend-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/css/styles.min.css?ver=1.8.35' type='text/css'
        media='all' />
    <link rel='stylesheet' id='dashicons-css'
        href='https://cgu-odisha.ac.in/wp-includes/css/dashicons.min.css?ver=6.8.1' type='text/css' media='all' />
    <link rel='stylesheet' id='accesspress-parallax-google-fonts-css'
        href='//fonts.googleapis.com/css?family=Roboto%3A400%2C300%2C500%2C700%7COxygen%3A400%2C300%2C700%7CQuicksand%3A400%2C500%2C600%2C700%7CPoppins%3A300%2C400%2C500%2C600&#038;ver=6.8.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='font-awesome-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/lib/font-awesome/css/font-awesome.min.css?ver=4.7.0'
        type='text/css' media='all' />
    <link rel='stylesheet' id='nivo-lightbox-css'
        href='https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/css/nivo-lightbox.css?ver=6.8.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='animate-css'
        href='https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/css/animate.css?ver=6.8.1' type='text/css'
        media='all' />
    <link rel='stylesheet' id='slick-css'
        href='https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/css/slick.css?ver=6.8.1' type='text/css'
        media='all' />
    <link rel='stylesheet' id='accesspress-parallax-woocommerce-css'
        href='https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/woocommerce/ap-parallax-style.css?ver=6.8.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='accesspress-parallax-style-css'
        href='https://cgu-odisha.ac.in/wp-content/themes/cgu-child/style.css?ver=6.8.1' type='text/css' media='all' />
    <style id='accesspress-parallax-style-inline-css' type='text/css'>
        .main-navigation>ul>li.current a,
        .main-navigation li:hover>a,
        .blog-list .blog-excerpt .posted-date,
        .woocommerce p.stars a,
        .product_meta a,
        .woocommerce-MyAccount-navigation a,
        .woocommerce-MyAccount-content a,
        .woocommerce-cart-form__cart-item a,
        .woocommerce-info a,
        body:not(.home) .main-navigation .current_page_item>a,
        body:not(.home) .main-navigation .current-menu-item>a,
        h4.blog-post-title a:hover,
        h4.portfolio-post-title a:hover {
            color: #E66432;
        }

        #main-slider .slick-dots li.slick-active button,
        .slider-caption .caption-description a:hover,
        .btn:hover,
        .testimonial-listing .slick-arrow:hover,
        .blog-list .blog-excerpt span,
        .woocommerce ul.products li.product .onsale,
        .woocommerce span.onsale,
        .woocommerce ul.products li.product .button,
        .parallax-section .wpcf7-form .wpcf7-submit,
        #go-top,
        .posted-on,
        .pagination .nav-links a,
        .pagination .nav-links span,
        .woocommerce nav.woocommerce-pagination ul li a,
        .woocommerce nav.woocommerce-pagination ul li span,
        .woocommerce #respond input#submit.alt,
        .woocommerce a.button.alt,
        .woocommerce button.button.alt,
        .woocommerce input.button.alt,
        .woocommerce #respond input#submit:hover,
        .woocommerce a.button:hover,
        .woocommerce button.button:hover,
        .woocommerce input.button:hover,
        .woocommerce #respond input#submit:hover,
        .woocommerce a.button:hover,
        .woocommerce button.button:hover,
        .woocommerce input.button:hover {
            background: #E66432;
        }

        .woocommerce #respond input#submit.alt:hover,
        .woocommerce a.button.alt:hover,
        .woocommerce button.button.alt:hover,
        .woocommerce input.button.alt:hover {
            background: #cf5a2d;
        }

        #masthead.header-bottom-border,
        #main-slider .slick-dots li.slick-active button,
        .slider-caption .caption-description a:hover,
        .btn:hover,
        .team-image:hover,
        .team-image.slick-current,
        .testimonial-listing .slick-arrow:hover,
        .blog-list .blog-excerpt,
        #secondary h2.widget-title {
            border-color: #E66432;
        }

        #secondary h2.widget-title {
            border-color: #E66432;
        }

        @media screen and (max-width: 1000px) {

            .main-navigation>ul,
            .menu-toggle {
                background-color: #E66432;
            }
        }

        .posted-on:before {
            border-color: transparent transparent #b85028 #b85028;
        }
    </style>
    <link rel='stylesheet' id='accesspress-parallax-responsive-css'
        href='https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/css/responsive.css?ver=6.8.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='wpdreams-asl-basic-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/ajax-search-lite/css/style.basic.css?ver=4.13.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='wpdreams-asl-instance-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/ajax-search-lite/css/style-curvy-blue.css?ver=4.13.1'
        type='text/css' media='all' />
    <link rel='stylesheet' id='tablepress-default-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/tablepress/css/build/default.css?ver=3.1.3' type='text/css'
        media='all' />
    <link rel='stylesheet' id='elementor-icons-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/lib/eicons/css/elementor-icons.min.css?ver=5.43.0'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-frontend-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/css/frontend.min.css?ver=3.30.0'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-5-css'
        href='https://cgu-odisha.ac.in/wp-content/uploads/elementor/css/post-5.css?ver=1751634993' type='text/css'
        media='all' />
    <link rel='stylesheet' id='widget-heading-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/css/widget-heading.min.css?ver=3.30.0'
        type='text/css' media='all' />
    <link rel='stylesheet' id='widget-google_maps-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/css/widget-google_maps.min.css?ver=3.30.0'
        type='text/css' media='all' />
    <link rel='stylesheet' id='widget-image-css'
        href='https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/css/widget-image.min.css?ver=3.30.0'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-2527-css'
        href='https://cgu-odisha.ac.in/wp-content/uploads/elementor/css/post-2527.css?ver=1751635081' type='text/css'
        media='all' />
    <link rel='stylesheet' id='elementor-gf-local-roboto-css'
        href='https://cgu-odisha.ac.in/wp-content/uploads/elementor/google-fonts/css/roboto.css?ver=1751635039'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-robotoslab-css'
        href='https://cgu-odisha.ac.in/wp-content/uploads/elementor/google-fonts/css/robotoslab.css?ver=1751635046'
        type='text/css' media='all' />
    <script type="text/javascript" src="https://cgu-odisha.ac.in/wp-includes/js/jquery/jquery.min.js?ver=3.7.1"
        id="jquery-core-js"></script>
    <script type="text/javascript" src="https://cgu-odisha.ac.in/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1"
        id="jquery-migrate-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/js/jquery.sumoselect.min.js?ver=3.4.6"
        id="sumoselect-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/js/tocca.min.js?ver=2.0.9"
        id="bwg_mobile-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/js/jquery.mCustomScrollbar.concat.min.js?ver=3.1.5"
        id="mCustomScrollbar-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/js/jquery.fullscreen.min.js?ver=0.6.0"
        id="jquery-fullscreen-js"></script>
    <script type="text/javascript" id="bwg_frontend-js-extra">
        /* <![CDATA[ */
        var bwg_objectsL10n = { "bwg_field_required": "field is required.", "bwg_mail_validation": "This is not a valid email address.", "bwg_search_result": "There are no images matching your search.", "bwg_select_tag": "Select Tag", "bwg_order_by": "Order By", "bwg_search": "Search", "bwg_show_ecommerce": "Show Ecommerce", "bwg_hide_ecommerce": "Hide Ecommerce", "bwg_show_comments": "Show Comments", "bwg_hide_comments": "Hide Comments", "bwg_restore": "Restore", "bwg_maximize": "Maximize", "bwg_fullscreen": "Fullscreen", "bwg_exit_fullscreen": "Exit Fullscreen", "bwg_search_tag": "SEARCH...", "bwg_tag_no_match": "No tags found", "bwg_all_tags_selected": "All tags selected", "bwg_tags_selected": "tags selected", "play": "Play", "pause": "Pause", "is_pro": "", "bwg_play": "Play", "bwg_pause": "Pause", "bwg_hide_info": "Hide info", "bwg_show_info": "Show info", "bwg_hide_rating": "Hide rating", "bwg_show_rating": "Show rating", "ok": "Ok", "cancel": "Cancel", "select_all": "Select all", "lazy_load": "0", "lazy_loader": "https:\/\/cgu-odisha.ac.in\/wp-content\/plugins\/photo-gallery\/images\/ajax_loader.png", "front_ajax": "0", "bwg_tag_see_all": "see all tags", "bwg_tag_see_less": "see less tags" };
        /* ]]> */
    </script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/photo-gallery/js/scripts.min.js?ver=1.8.35"
        id="bwg_frontend-js"></script>
    <link rel="https://api.w.org/" href="https://cgu-odisha.ac.in/wp-json/" />
    <link rel="alternate" title="JSON" type="application/json"
        href="https://cgu-odisha.ac.in/wp-json/wp/v2/pages/2527" />
    <link rel="EditURI" type="application/rsd+xml" title="RSD" href="https://cgu-odisha.ac.in/xmlrpc.php?rsd" />
    <meta name="generator" content="WordPress 6.8.1" />
    <link rel="canonical" href="https://cgu-odisha.ac.in/contact-us/" />
    <link rel='shortlink' href='https://cgu-odisha.ac.in/?p=2527' />
    <link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed"
        href="https://cgu-odisha.ac.in/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fcgu-odisha.ac.in%2Fcontact-us%2F" />
    <link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed"
        href="https://cgu-odisha.ac.in/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fcgu-odisha.ac.in%2Fcontact-us%2F&#038;format=xml" />
    <style type='text/css' media='all'></style>
    <script>
    </script>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preload" as="style" href="//fonts.googleapis.com/css?family=Open+Sans&display=swap" />
    <link rel="stylesheet" href="//fonts.googleapis.com/css?family=Open+Sans&display=swap" media="all" />
    <meta name="generator"
        content="Elementor 3.30.0; features: additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap">
    <style>
        .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
        .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
            background-image: none !important;
        }

        @media screen and (max-height: 1024px) {

            .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
            .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
                background-image: none !important;
            }
        }

        @media screen and (max-height: 640px) {

            .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
            .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
                background-image: none !important;
            }
        }
    </style>
    <style>
        div[id*='ajaxsearchlitesettings'].searchsettings .asl_option_inner label {
            font-size: 0px !important;
            color: rgba(0, 0, 0, 0);
        }

        div[id*='ajaxsearchlitesettings'].searchsettings .asl_option_inner label:after {
            font-size: 11px !important;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .asl_w_container {
            width: 100%;
            margin: 0px 0px 0px 0px;
            min-width: 200px;
        }

        div[id*='ajaxsearchlite'].asl_m {
            width: 100%;
        }

        div[id*='ajaxsearchliteres'].wpdreams_asl_results div.resdrg span.highlighted {
            font-weight: bold;
            color: rgba(217, 49, 43, 1);
            background-color: rgba(238, 238, 238, 1);
        }

        div[id*='ajaxsearchliteres'].wpdreams_asl_results .results img.asl_image {
            width: 70px;
            height: 70px;
            object-fit: cover;
        }

        div[id*='ajaxsearchlite'].asl_r .results {
            max-height: none;
        }

        div[id*='ajaxsearchlite'].asl_r {
            position: absolute;
        }

        .asl_m .probox svg {
            fill: rgba(0, 0, 0, 1) !important;
        }

        .asl_m .probox .innericon {
            background-color: rgba(255, 255, 255, 1) !important;
            background-image: none !important;
            -webkit-background-image: none !important;
            -ms-background-image: none !important;
        }

        div.asl_r.asl_w.vertical .results .item::after {
            display: block;
            position: absolute;
            bottom: 0;
            content: '';
            height: 1px;
            width: 100%;
            background: #D8D8D8;
        }

        div.asl_r.asl_w.vertical .results .item.asl_last_item::after {
            display: none;
        }
    </style>
    <link rel="icon" href="https://cgu-odisha.ac.in/wp-content/uploads/2025/03/cropped-CGU-LOGO-32x32.png"
        sizes="32x32" />
    <link rel="icon" href="https://cgu-odisha.ac.in/wp-content/uploads/2025/03/cropped-CGU-LOGO-192x192.png"
        sizes="192x192" />
    <link rel="apple-touch-icon"
        href="https://cgu-odisha.ac.in/wp-content/uploads/2025/03/cropped-CGU-LOGO-180x180.png" />
    <meta name="msapplication-TileImage"
        content="https://cgu-odisha.ac.in/wp-content/uploads/2025/03/cropped-CGU-LOGO-270x270.png" />
    <style type="text/css">
        /** Thursday 10th April 2025 05:12:44 UTC (core) **/
        /** THIS FILE IS AUTOMATICALLY GENERATED - DO NOT MAKE MANUAL EDITS! **/
        /** Custom CSS should be added to Mega Menu > Menu Themes > Custom Styling **/
        .mega-menu-last-modified-1744261964 {
            content: 'Thursday 10th April 2025 05:12:44 UTC';
        }

        #mega-menu-wrap-primary,
        #mega-menu-wrap-primary #mega-menu-primary,
        #mega-menu-wrap-primary #mega-menu-primary ul.mega-sub-menu,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-row,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-column,
        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary span.mega-menu-badge {
            transition: none;
            border-radius: 0;
            box-shadow: none;
            background: none;
            border: 0;
            bottom: auto;
            box-sizing: border-box;
            clip: auto;
            color: #666;
            display: block;
            float: none;
            font-family: inherit;
            font-size: 14px;
            height: auto;
            left: auto;
            line-height: 1.7;
            list-style-type: none;
            margin: 0;
            min-height: auto;
            max-height: none;
            min-width: auto;
            max-width: none;
            opacity: 1;
            outline: none;
            overflow: visible;
            padding: 0;
            position: relative;
            pointer-events: auto;
            right: auto;
            text-align: left;
            text-decoration: none;
            text-indent: 0;
            text-transform: none;
            transform: none;
            top: auto;
            vertical-align: baseline;
            visibility: inherit;
            width: auto;
            word-wrap: break-word;
            white-space: normal;
        }

        #mega-menu-wrap-primary:before,
        #mega-menu-wrap-primary #mega-menu-primary:before,
        #mega-menu-wrap-primary #mega-menu-primary ul.mega-sub-menu:before,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item:before,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-row:before,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-column:before,
        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link:before,
        #mega-menu-wrap-primary #mega-menu-primary span.mega-menu-badge:before,
        #mega-menu-wrap-primary:after,
        #mega-menu-wrap-primary #mega-menu-primary:after,
        #mega-menu-wrap-primary #mega-menu-primary ul.mega-sub-menu:after,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item:after,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-row:after,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-column:after,
        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link:after,
        #mega-menu-wrap-primary #mega-menu-primary span.mega-menu-badge:after {
            display: none;
        }

        #mega-menu-wrap-primary {
            border-radius: 0;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary {
                background: rgba(34, 34, 34, 0);
            }
        }

        #mega-menu-wrap-primary.mega-keyboard-navigation .mega-menu-toggle:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation .mega-toggle-block:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation .mega-toggle-block a:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation .mega-toggle-block .mega-search input[type=text]:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation .mega-toggle-block button.mega-toggle-animated:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation #mega-menu-primary a:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation #mega-menu-primary span:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation #mega-menu-primary input:focus,
        #mega-menu-wrap-primary.mega-keyboard-navigation #mega-menu-primary li.mega-menu-item a.mega-menu-link:focus {
            outline: 3px solid #109cde;
            outline-offset: -3px;
        }

        #mega-menu-wrap-primary.mega-keyboard-navigation .mega-toggle-block button.mega-toggle-animated:focus {
            outline-offset: 2px;
        }

        #mega-menu-wrap-primary.mega-keyboard-navigation>li.mega-menu-item>a.mega-menu-link:focus {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary.mega-keyboard-navigation>li.mega-menu-item>a.mega-menu-link:focus {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary {
            visibility: visible;
            text-align: right;
            padding: 42px 4px 12px 14px;
        }

        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link {
            cursor: pointer;
            display: inline;
            transition: background 200ms linear, color 200ms linear, border 200ms linear;
        }

        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link .mega-description-group {
            vertical-align: middle;
            display: inline-block;
            transition: none;
        }

        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link .mega-description-group .mega-menu-title,
        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link .mega-description-group .mega-menu-description {
            transition: none;
            line-height: 1.5;
            display: block;
        }

        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link .mega-description-group .mega-menu-description {
            font-style: italic;
            font-size: 0.8em;
            text-transform: none;
            font-weight: normal;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: flex;
            align-items: center;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link:before {
            flex: 0 0 auto;
            align-self: flex-start;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-tabbed.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: block;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-icon-top>a.mega-menu-link {
            display: table-cell;
            vertical-align: middle;
            line-height: initial;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-icon-top>a.mega-menu-link:before {
            display: block;
            margin: 0 0 6px 0;
            text-align: center;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-icon-top>a.mega-menu-link>span.mega-title-below {
            display: inline-block;
            transition: none;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-icon-top>a.mega-menu-link {
                display: block;
                line-height: 40px;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-icon-top>a.mega-menu-link:before {
                display: inline-block;
                margin: 0 6px 0 0;
                text-align: left;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-icon-right>a.mega-menu-link:before {
            float: right;
            margin: 0 0 0 6px;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-animating>ul.mega-sub-menu {
            pointer-events: none;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-disable-link>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu li.mega-disable-link>a.mega-menu-link {
            cursor: inherit;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children.mega-disable-link>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>li.mega-menu-item-has-children.mega-disable-link>a.mega-menu-link {
            cursor: pointer;
        }

        #mega-menu-wrap-primary #mega-menu-primary p {
            margin-bottom: 10px;
        }

        #mega-menu-wrap-primary #mega-menu-primary input,
        #mega-menu-wrap-primary #mega-menu-primary img {
            max-width: 100%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item>ul.mega-sub-menu {
            display: block;
            visibility: hidden;
            opacity: 1;
            pointer-events: auto;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item>ul.mega-sub-menu {
                display: none;
                visibility: visible;
                opacity: 1;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu.mega-menu-item.mega-toggle-on ul.mega-sub-menu {
                display: block;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu.mega-menu-item.mega-toggle-on li.mega-hide-sub-menu-on-mobile>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary li.mega-hide-sub-menu-on-mobile>ul.mega-sub-menu {
                display: none;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade"] li.mega-menu-item>ul.mega-sub-menu {
                opacity: 0;
                transition: opacity 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                opacity: 1;
            }

            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade_up"] li.mega-menu-item.mega-menu-megamenu>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade_up"] li.mega-menu-item.mega-menu-flyout ul.mega-sub-menu {
                opacity: 0;
                transform: translate(0, 10px);
                transition: opacity 200ms ease-in, transform 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade_up"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade_up"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade_up"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="fade_up"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                opacity: 1;
                transform: translate(0, 0);
            }

            #mega-menu-wrap-primary #mega-menu-primary[data-effect="slide_up"] li.mega-menu-item.mega-menu-megamenu>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="slide_up"] li.mega-menu-item.mega-menu-flyout ul.mega-sub-menu {
                transform: translate(0, 10px);
                transition: transform 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-primary #mega-menu-primary[data-effect="slide_up"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="slide_up"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="slide_up"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-primary #mega-menu-primary[data-effect="slide_up"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                transform: translate(0, 0);
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-collapse-children>ul.mega-sub-menu {
            display: none;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-collapse-children.mega-toggle-on>ul.mega-sub-menu {
            display: block;
        }

        #mega-menu-wrap-primary #mega-menu-primary.mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
        #mega-menu-wrap-primary #mega-menu-primary.mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu {
            visibility: visible;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu ul.mega-sub-menu {
            visibility: inherit;
            opacity: 1;
            display: block;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-1-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 100%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-2-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 50%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-3-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 33.33333%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-4-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 25%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-5-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 20%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-6-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 16.66667%;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item a[class^='dashicons']:before {
            font-family: dashicons;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item a.mega-menu-link:before {
            display: inline-block;
            font: inherit;
            font-family: dashicons;
            position: static;
            margin: 0 6px 0 0px;
            vertical-align: top;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: inherit;
            background: transparent;
            height: auto;
            width: auto;
            top: auto;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-hide-text a.mega-menu-link:before {
            margin: 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item.mega-hide-text li.mega-menu-item a.mega-menu-link:before {
            margin: 0 6px 0 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-align-bottom-left.mega-toggle-on>a.mega-menu-link {
            border-radius: 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-align-bottom-right>ul.mega-sub-menu {
            right: 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-align-bottom-right.mega-toggle-on>a.mega-menu-link {
            border-radius: 0;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-menu-item {
                position: static;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item {
            margin: 0 0px 0 0;
            display: inline-block;
            height: auto;
            vertical-align: middle;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-item-align-right {
            float: right;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-item-align-right {
                margin: 0 0 0 0px;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-item-align-float-left {
                float: left;
            }
        }

        @media only screen and (min-width: 1201px) {

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item>a.mega-menu-link:hover,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item>a.mega-menu-link:focus {
                background: rgba(51, 51, 51, 0);
                color: #ff6b00;
                font-weight: inherit;
                text-decoration: none;
                border-color: #fff;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-toggle-on>a.mega-menu-link {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-toggle-on>a.mega-menu-link {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-current-menu-item>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-current-menu-ancestor>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-current-page-ancestor>a.mega-menu-link {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-current-menu-item>a.mega-menu-link,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-current-menu-ancestor>a.mega-menu-link,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-current-page-ancestor>a.mega-menu-link {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item>a.mega-menu-link {
            line-height: 40px;
            height: 40px;
            padding: 0px 10px 0px 10px;
            vertical-align: baseline;
            width: auto;
            display: block;
            color: #fff;
            text-transform: none;
            text-decoration: none;
            text-align: left;
            background: rgba(0, 0, 0, 0);
            border: 0;
            border-radius: 0;
            font-family: inherit;
            font-size: 14px;
            font-weight: inherit;
            outline: none;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-multi-line>a.mega-menu-link {
                line-height: inherit;
                display: table-cell;
                vertical-align: middle;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-multi-line>a.mega-menu-link br {
                display: none;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item {
                display: list-item;
                margin: 0;
                clear: both;
                border: 0;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item.mega-item-align-right {
                float: none;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-item>a.mega-menu-link {
                border-radius: 0;
                border: 0;
                margin: 0;
                line-height: 40px;
                height: 40px;
                padding: 0 10px;
                background: transparent;
                text-align: left;
                color: #fff;
                font-size: 14px;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row {
            width: 100%;
            float: left;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row .mega-menu-column {
            float: left;
            min-height: 1px;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-1 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-2 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-2 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-3 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-3 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-3 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-4 {
                width: 25%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-4 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-4 {
                width: 75%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-4 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-5 {
                width: 20%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-5 {
                width: 40%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-5 {
                width: 60%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-5 {
                width: 80%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-5 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-6 {
                width: 16.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-6 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-6 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-6 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-6 {
                width: 83.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-6 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-7 {
                width: 14.28571%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-7 {
                width: 28.57143%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-7 {
                width: 42.85714%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-7 {
                width: 57.14286%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-7 {
                width: 71.42857%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-7 {
                width: 85.71429%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-7 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-8 {
                width: 12.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-8 {
                width: 25%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-8 {
                width: 37.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-8 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-8 {
                width: 62.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-8 {
                width: 75%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-8 {
                width: 87.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-8 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-9 {
                width: 11.11111%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-9 {
                width: 22.22222%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-9 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-9 {
                width: 44.44444%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-9 {
                width: 55.55556%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-9 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-9 {
                width: 77.77778%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-9 {
                width: 88.88889%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-9 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-10 {
                width: 10%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-10 {
                width: 20%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-10 {
                width: 30%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-10 {
                width: 40%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-10 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-10 {
                width: 60%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-10 {
                width: 70%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-10 {
                width: 80%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-10 {
                width: 90%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-10 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-11 {
                width: 9.09091%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-11 {
                width: 18.18182%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-11 {
                width: 27.27273%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-11 {
                width: 36.36364%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-11 {
                width: 45.45455%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-11 {
                width: 54.54545%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-11 {
                width: 63.63636%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-11 {
                width: 72.72727%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-11 {
                width: 81.81818%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-11 {
                width: 90.90909%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-11-of-11 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-12 {
                width: 8.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-12 {
                width: 16.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-12 {
                width: 25%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-12 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-12 {
                width: 41.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-12 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-12 {
                width: 58.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-12 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-12 {
                width: 75%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-12 {
                width: 83.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-11-of-12 {
                width: 91.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-12-of-12 {
                width: 100%;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-column {
                width: 100%;
                clear: both;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row .mega-menu-column>ul.mega-sub-menu>li.mega-menu-item {
            padding: 15px 15px 15px 15px;
            width: 100%;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu {
            z-index: 999999999999;
            border-radius: 0;
            background: #fff;
            border: 0;
            padding: 10px 15px 10px 15px;
            position: absolute;
            width: 100%;
            max-width: none;
            left: 0;
            box-shadow: 0px 0px 6px 0px rgba(0, 0, 0, 0.598);
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu {
                float: left;
                position: static;
                width: 100%;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-1 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-2 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-2 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-3 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-3 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-3 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-4 {
                width: 25%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-4 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-4 {
                width: 75%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-4 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-5 {
                width: 20%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-5 {
                width: 40%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-5 {
                width: 60%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-5 {
                width: 80%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-5 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-6 {
                width: 16.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-6 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-6 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-6 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-6 {
                width: 83.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-6 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-7 {
                width: 14.28571%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-7 {
                width: 28.57143%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-7 {
                width: 42.85714%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-7 {
                width: 57.14286%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-7 {
                width: 71.42857%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-7 {
                width: 85.71429%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-7 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-8 {
                width: 12.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-8 {
                width: 25%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-8 {
                width: 37.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-8 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-8 {
                width: 62.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-8 {
                width: 75%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-8 {
                width: 87.5%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-8 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-9 {
                width: 11.11111%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-9 {
                width: 22.22222%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-9 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-9 {
                width: 44.44444%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-9 {
                width: 55.55556%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-9 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-9 {
                width: 77.77778%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-9 {
                width: 88.88889%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-9 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-10 {
                width: 10%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-10 {
                width: 20%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-10 {
                width: 30%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-10 {
                width: 40%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-10 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-10 {
                width: 60%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-10 {
                width: 70%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-10 {
                width: 80%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-10 {
                width: 90%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-10 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-11 {
                width: 9.09091%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-11 {
                width: 18.18182%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-11 {
                width: 27.27273%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-11 {
                width: 36.36364%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-11 {
                width: 45.45455%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-11 {
                width: 54.54545%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-11 {
                width: 63.63636%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-11 {
                width: 72.72727%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-11 {
                width: 81.81818%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-11 {
                width: 90.90909%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-11-of-11 {
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-12 {
                width: 8.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-12 {
                width: 16.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-12 {
                width: 25%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-12 {
                width: 33.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-12 {
                width: 41.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-12 {
                width: 50%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-12 {
                width: 58.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-12 {
                width: 66.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-12 {
                width: 75%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-12 {
                width: 83.33333%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-11-of-12 {
                width: 91.66667%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-12-of-12 {
                width: 100%;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu .mega-description-group .mega-menu-description {
            margin: 5px 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item ul.mega-sub-menu {
            clear: both;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
            margin-left: 10px;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu ul.mega-sub-menu ul.mega-sub-menu {
            margin-left: 10px;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item {
            color: #666;
            font-family: inherit;
            font-size: 14px;
            display: block;
            float: left;
            clear: none;
            padding: 15px 15px 15px 15px;
            vertical-align: top;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item.mega-menu-clear,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-menu-clear {
            clear: left;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title {
            color: #555;
            font-family: inherit;
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: inherit;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 5px 0px;
            vertical-align: top;
            display: block;
            visibility: inherit;
            border-top: 0px solid rgba(0, 0, 0, 0);
            border-left: 0px solid rgba(0, 0, 0, 0);
            border-right: 2px solid rgba(0, 0, 0, 0);
            border-bottom: 0px solid rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link {
            /* Mega Menu > Menu Themes > Mega Menus > Second Level Menu Items */
            color: #555;
            font-family: inherit;
            font-size: 14px;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: bold;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 0px 15px 10px 15px;
            vertical-align: top;
            display: block;
            border: 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus {
            /* Mega Menu > Menu Themes > Mega Menus > Second Level Menu Items (Hover) */
            color: #555;
            font-weight: bold;
            text-decoration: none;
            background: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover>span.mega-title-below,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover>span.mega-title-below,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus>span.mega-title-below,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus>span.mega-title-below {
            text-decoration: none;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link {
            /* Mega Menu > Menu Themes > Mega Menus > Third Level Menu Items */
            color: #666;
            font-family: inherit;
            font-size: 13px;
            text-transform: none;
            text-decoration: none;
            font-weight: inherit;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 4px 15px 4px 15px;
            vertical-align: top;
            display: block;
            border: 0;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: flex;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:focus {
            /* Mega Menu > Menu Themes > Mega Menus > Third Level Menu Items (Hover) */
            color: #fff;
            font-weight: inherit;
            text-decoration: none;
            background: #ff6b00;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu {
                border: 0;
                padding: 10px;
                border-radius: 0;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item {
                width: 100%;
                clear: both;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link {
            color: #666;
            font-family: inherit;
            font-size: 13px;
            text-transform: none;
            text-decoration: none;
            font-weight: inherit;
            margin: 0;
            border: 0;
            padding: 4px 15px 4px 15px;
            vertical-align: top;
            display: block;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus {
            color: #fff;
            font-weight: inherit;
            text-decoration: none;
            background: #ff6b00;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu {
            z-index: 999999999999;
            position: absolute;
            width: 200px;
            max-width: none;
            padding: 0px 0px 0px 0px;
            border: 0;
            background: #fff;
            border-radius: 0;
            box-shadow: 0px 0px 6px 0px rgba(0, 0, 0, 0.598);
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu {
                float: left;
                position: static;
                width: 100%;
                padding: 0;
                border: 0;
                border-radius: 0;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item {
            /* Hide divider on last menu item */
            border-bottom: 1px solid #f6f6f6;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child {
            border-bottom: 0;
            box-shadow: none;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item {
                clear: both;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link {
            display: block;
            background: #fff;
            color: #666;
            font-family: inherit;
            font-size: 13px;
            font-weight: inherit;
            padding: 2px 20px 2px 20px;
            line-height: 30px;
            text-decoration: none;
            text-transform: none;
            vertical-align: baseline;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:first-child>a.mega-menu-link {
            border-top-left-radius: 0px;
            border-top-right-radius: 0px;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:first-child>a.mega-menu-link {
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child>a.mega-menu-link {
            border-bottom-right-radius: 0px;
            border-bottom-left-radius: 0px;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child>a.mega-menu-link {
                border-bottom-right-radius: 0;
                border-bottom-left-radius: 0;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:hover,
        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:focus {
            background: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            color: #fff;
        }

        #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
            position: absolute;
            left: 100%;
            top: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
                position: static;
                left: 0;
                width: 100%;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu a.mega-menu-link {
                padding-left: 20px;
            }

            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu ul.mega-sub-menu a.mega-menu-link {
                padding-left: 30px;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
            display: inline-block;
            width: auto;
            background: transparent;
            position: relative;
            pointer-events: auto;
            left: auto;
            min-width: auto;
            font-size: inherit;
            padding: 0;
            margin: 0 0 0 6px;
            height: auto;
            line-height: inherit;
            color: inherit;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator:after {
            content: '\f140';
            font-family: dashicons;
            font-weight: normal;
            display: inline-block;
            margin: 0;
            vertical-align: top;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transform: rotate(0);
            color: inherit;
            position: relative;
            background: transparent;
            height: auto;
            width: auto;
            right: auto;
            line-height: inherit;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
            float: right;
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children.mega-collapse-children.mega-toggle-on>a.mega-menu-link>span.mega-indicator:after {
            content: '\f142';
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
                float: right;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children.mega-toggle-on>a.mega-menu-link>span.mega-indicator:after {
                content: '\f142';
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children.mega-hide-sub-menu-on-mobile>a.mega-menu-link>span.mega-indicator {
                display: none;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-megamenu:not(.mega-menu-tabbed) li.mega-menu-item-has-children:not(.mega-collapse-children)>a.mega-menu-link>span.mega-indicator,
        #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-item-has-children.mega-hide-arrow>a.mega-menu-link>span.mega-indicator {
            display: none;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-flyout li.mega-menu-item a.mega-menu-link>span.mega-indicator:after {
                content: '\f139';
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link {
                text-align: right;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link>span.mega-indicator {
                float: left;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link>span.mega-indicator:after {
                content: '\f141';
                margin: 0 6px 0 0;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link:before {
                float: right;
                margin: 0 0 0 6px;
            }

            #mega-menu-wrap-primary #mega-menu-primary li.mega-menu-flyout.mega-align-bottom-right ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
                left: -100%;
                top: 0;
            }
        }

        #mega-menu-wrap-primary #mega-menu-primary li[class^='mega-lang-item']>a.mega-menu-link>img {
            display: inline;
        }

        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link>img.wpml-ls-flag,
        #mega-menu-wrap-primary #mega-menu-primary a.mega-menu-link>img.iclflag {
            display: inline;
            margin-right: 8px;
        }

        @media only screen and (max-width: 1200px) {

            #mega-menu-wrap-primary #mega-menu-primary li.mega-hide-on-mobile,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-hide-on-mobile,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-hide-on-mobile {
                display: none;
            }
        }

        @media only screen and (min-width: 1201px) {

            #mega-menu-wrap-primary #mega-menu-primary li.mega-hide-on-desktop,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-hide-on-desktop,
            #mega-menu-wrap-primary #mega-menu-primary>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-hide-on-desktop {
                display: none;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary:after {
                content: "";
                display: table;
                clear: both;
            }
        }

        #mega-menu-wrap-primary .mega-menu-toggle {
            display: none;
            z-index: 1;
            cursor: pointer;
            background: #830f23;
            border-radius: 2px 2px 2px 2px;
            line-height: 40px;
            height: 40px;
            text-align: left;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            outline: none;
            white-space: nowrap;
        }

        #mega-menu-wrap-primary .mega-menu-toggle img {
            max-width: 100%;
            padding: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary .mega-menu-toggle {
                display: -webkit-box;
                display: -ms-flexbox;
                display: -webkit-flex;
                display: flex;
            }
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-left,
        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-center,
        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-right {
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            -ms-flex-preferred-size: 33.33%;
            -webkit-flex-basis: 33.33%;
            flex-basis: 33.33%;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-left {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            -webkit-flex: 1;
            flex: 1;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            -webkit-justify-content: flex-start;
            justify-content: flex-start;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-left .mega-toggle-block {
            margin-left: 6px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-left .mega-toggle-block:only-child {
            margin-right: 6px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-center {
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            -webkit-justify-content: center;
            justify-content: center;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-center .mega-toggle-block {
            margin-left: 3px;
            margin-right: 3px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-right {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            -webkit-flex: 1;
            flex: 1;
            -webkit-box-pack: end;
            -ms-flex-pack: end;
            -webkit-justify-content: flex-end;
            justify-content: flex-end;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-right .mega-toggle-block {
            margin-right: 6px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-blocks-right .mega-toggle-block:only-child {
            margin-left: 6px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block {
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            height: 100%;
            outline: 0;
            -webkit-align-self: center;
            -ms-flex-item-align: center;
            align-self: center;
            -ms-flex-negative: 0;
            -webkit-flex-shrink: 0;
            flex-shrink: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-primary .mega-menu-toggle+#mega-menu-primary {
                background: #830f23;
                padding: 0px 0px 0px 0px;
                display: none;
                position: absolute;
                width: 100%;
                z-index: 9999999;
            }

            #mega-menu-wrap-primary .mega-menu-toggle.mega-menu-open+#mega-menu-primary {
                display: block;
            }
        }

        #mega-menu-wrap-primary .mega-menu-toggle {
            /** Push menu onto new line **/
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 {
            /*! * Hamburgers * @description Tasty CSS-animated hamburgers * @author Jonathan Suh @jonsuh * @site https://jonsuh.com/hamburgers * @link https://github.com/jonsuh/hamburgers */
            cursor: pointer;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated {
            padding: 0;
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            cursor: pointer;
            transition-property: opacity, filter;
            transition-duration: 0.15s;
            transition-timing-function: linear;
            font: inherit;
            color: inherit;
            text-transform: none;
            background-color: transparent;
            border: 0;
            margin: 0;
            overflow: visible;
            transform: scale(0.8);
            align-self: center;
            outline: 0;
            background: none;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-box {
            width: 40px;
            height: 24px;
            display: inline-block;
            position: relative;
            outline: 0;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner {
            display: block;
            top: 50%;
            margin-top: -2px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner,
        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before,
        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            width: 40px;
            height: 4px;
            background-color: #ddd;
            border-radius: 4px;
            position: absolute;
            transition-property: transform;
            transition-duration: 0.15s;
            transition-timing-function: ease;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before,
        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            content: "";
            display: block;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before {
            top: -10px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            bottom: -10px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner {
            top: 2px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::before {
            top: 10px;
            transition-property: transform, opacity;
            transition-timing-function: ease;
            transition-duration: 0.15s;
        }

        #mega-menu-wrap-primary .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::after {
            top: 20px;
        }

        #mega-menu-wrap-primary .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner {
            transform: translate3d(0, 10px, 0) rotate(45deg);
        }

        #mega-menu-wrap-primary .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::before {
            transform: rotate(-45deg) translate3d(-5.71429px, -6px, 0);
            opacity: 0;
        }

        #mega-menu-wrap-primary .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::after {
            transform: translate3d(0, -20px, 0) rotate(-90deg);
        }

        #mega-menu-wrap-primary {
            clear: both;
        }

        #mega-menu-wrap-ddu,
        #mega-menu-wrap-ddu #mega-menu-ddu,
        #mega-menu-wrap-ddu #mega-menu-ddu ul.mega-sub-menu,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-row,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-column,
        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu span.mega-menu-badge {
            transition: none;
            border-radius: 0;
            box-shadow: none;
            background: none;
            border: 0;
            bottom: auto;
            box-sizing: border-box;
            clip: auto;
            color: #666;
            display: block;
            float: none;
            font-family: inherit;
            font-size: 14px;
            height: auto;
            left: auto;
            line-height: 1.7;
            list-style-type: none;
            margin: 0;
            min-height: auto;
            max-height: none;
            min-width: auto;
            max-width: none;
            opacity: 1;
            outline: none;
            overflow: visible;
            padding: 0;
            position: relative;
            pointer-events: auto;
            right: auto;
            text-align: left;
            text-decoration: none;
            text-indent: 0;
            text-transform: none;
            transform: none;
            top: auto;
            vertical-align: baseline;
            visibility: inherit;
            width: auto;
            word-wrap: break-word;
            white-space: normal;
        }

        #mega-menu-wrap-ddu:before,
        #mega-menu-wrap-ddu #mega-menu-ddu:before,
        #mega-menu-wrap-ddu #mega-menu-ddu ul.mega-sub-menu:before,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item:before,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-row:before,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-column:before,
        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link:before,
        #mega-menu-wrap-ddu #mega-menu-ddu span.mega-menu-badge:before,
        #mega-menu-wrap-ddu:after,
        #mega-menu-wrap-ddu #mega-menu-ddu:after,
        #mega-menu-wrap-ddu #mega-menu-ddu ul.mega-sub-menu:after,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item:after,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-row:after,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-column:after,
        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link:after,
        #mega-menu-wrap-ddu #mega-menu-ddu span.mega-menu-badge:after {
            display: none;
        }

        #mega-menu-wrap-ddu {
            border-radius: 0;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu {
                background: rgba(34, 34, 34, 0);
            }
        }

        #mega-menu-wrap-ddu.mega-keyboard-navigation .mega-menu-toggle:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation .mega-toggle-block:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation .mega-toggle-block a:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation .mega-toggle-block .mega-search input[type=text]:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation .mega-toggle-block button.mega-toggle-animated:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation #mega-menu-ddu a:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation #mega-menu-ddu span:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation #mega-menu-ddu input:focus,
        #mega-menu-wrap-ddu.mega-keyboard-navigation #mega-menu-ddu li.mega-menu-item a.mega-menu-link:focus {
            outline: 3px solid #109cde;
            outline-offset: -3px;
        }

        #mega-menu-wrap-ddu.mega-keyboard-navigation .mega-toggle-block button.mega-toggle-animated:focus {
            outline-offset: 2px;
        }

        #mega-menu-wrap-ddu.mega-keyboard-navigation>li.mega-menu-item>a.mega-menu-link:focus {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu.mega-keyboard-navigation>li.mega-menu-item>a.mega-menu-link:focus {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu {
            visibility: visible;
            text-align: right;
            padding: 42px 4px 12px 14px;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link {
            cursor: pointer;
            display: inline;
            transition: background 200ms linear, color 200ms linear, border 200ms linear;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link .mega-description-group {
            vertical-align: middle;
            display: inline-block;
            transition: none;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link .mega-description-group .mega-menu-title,
        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link .mega-description-group .mega-menu-description {
            transition: none;
            line-height: 1.5;
            display: block;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link .mega-description-group .mega-menu-description {
            font-style: italic;
            font-size: 0.8em;
            text-transform: none;
            font-weight: normal;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: flex;
            align-items: center;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link:before {
            flex: 0 0 auto;
            align-self: flex-start;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-tabbed.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: block;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-icon-top>a.mega-menu-link {
            display: table-cell;
            vertical-align: middle;
            line-height: initial;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-icon-top>a.mega-menu-link:before {
            display: block;
            margin: 0 0 6px 0;
            text-align: center;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-icon-top>a.mega-menu-link>span.mega-title-below {
            display: inline-block;
            transition: none;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-icon-top>a.mega-menu-link {
                display: block;
                line-height: 40px;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-icon-top>a.mega-menu-link:before {
                display: inline-block;
                margin: 0 6px 0 0;
                text-align: left;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-icon-right>a.mega-menu-link:before {
            float: right;
            margin: 0 0 0 6px;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-animating>ul.mega-sub-menu {
            pointer-events: none;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-disable-link>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu li.mega-disable-link>a.mega-menu-link {
            cursor: inherit;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children.mega-disable-link>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>li.mega-menu-item-has-children.mega-disable-link>a.mega-menu-link {
            cursor: pointer;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu p {
            margin-bottom: 10px;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu input,
        #mega-menu-wrap-ddu #mega-menu-ddu img {
            max-width: 100%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item>ul.mega-sub-menu {
            display: block;
            visibility: hidden;
            opacity: 1;
            pointer-events: auto;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item>ul.mega-sub-menu {
                display: none;
                visibility: visible;
                opacity: 1;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu.mega-menu-item.mega-toggle-on ul.mega-sub-menu {
                display: block;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu.mega-menu-item.mega-toggle-on li.mega-hide-sub-menu-on-mobile>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-hide-sub-menu-on-mobile>ul.mega-sub-menu {
                display: none;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade"] li.mega-menu-item>ul.mega-sub-menu {
                opacity: 0;
                transition: opacity 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                opacity: 1;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade_up"] li.mega-menu-item.mega-menu-megamenu>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade_up"] li.mega-menu-item.mega-menu-flyout ul.mega-sub-menu {
                opacity: 0;
                transform: translate(0, 10px);
                transition: opacity 200ms ease-in, transform 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade_up"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade_up"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade_up"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="fade_up"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                opacity: 1;
                transform: translate(0, 0);
            }

            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="slide_up"] li.mega-menu-item.mega-menu-megamenu>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="slide_up"] li.mega-menu-item.mega-menu-flyout ul.mega-sub-menu {
                transform: translate(0, 10px);
                transition: transform 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="slide_up"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="slide_up"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="slide_up"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-ddu #mega-menu-ddu[data-effect="slide_up"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                transform: translate(0, 0);
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-collapse-children>ul.mega-sub-menu {
            display: none;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-collapse-children.mega-toggle-on>ul.mega-sub-menu {
            display: block;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu.mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
        #mega-menu-wrap-ddu #mega-menu-ddu.mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu {
            visibility: visible;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu ul.mega-sub-menu {
            visibility: inherit;
            opacity: 1;
            display: block;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-1-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 100%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-2-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 50%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-3-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 33.33333%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-4-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 25%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-5-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 20%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-6-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 16.66667%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item a[class^='dashicons']:before {
            font-family: dashicons;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item a.mega-menu-link:before {
            display: inline-block;
            font: inherit;
            font-family: dashicons;
            position: static;
            margin: 0 6px 0 0px;
            vertical-align: top;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: inherit;
            background: transparent;
            height: auto;
            width: auto;
            top: auto;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-hide-text a.mega-menu-link:before {
            margin: 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item.mega-hide-text li.mega-menu-item a.mega-menu-link:before {
            margin: 0 6px 0 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-align-bottom-left.mega-toggle-on>a.mega-menu-link {
            border-radius: 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-align-bottom-right>ul.mega-sub-menu {
            right: 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-align-bottom-right.mega-toggle-on>a.mega-menu-link {
            border-radius: 0;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-menu-item {
                position: static;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item {
            margin: 0 0px 0 0;
            display: inline-block;
            height: auto;
            vertical-align: middle;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-item-align-right {
            float: right;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-item-align-right {
                margin: 0 0 0 0px;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-item-align-float-left {
                float: left;
            }
        }

        @media only screen and (min-width: 1201px) {

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item>a.mega-menu-link:hover,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item>a.mega-menu-link:focus {
                background: rgba(51, 51, 51, 0);
                color: #ff6b00;
                font-weight: inherit;
                text-decoration: none;
                border-color: #fff;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-toggle-on>a.mega-menu-link {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-toggle-on>a.mega-menu-link {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-current-menu-item>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-current-menu-ancestor>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-current-page-ancestor>a.mega-menu-link {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-current-menu-item>a.mega-menu-link,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-current-menu-ancestor>a.mega-menu-link,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-current-page-ancestor>a.mega-menu-link {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item>a.mega-menu-link {
            line-height: 40px;
            height: 40px;
            padding: 0px 10px 0px 10px;
            vertical-align: baseline;
            width: auto;
            display: block;
            color: #fff;
            text-transform: none;
            text-decoration: none;
            text-align: left;
            background: rgba(0, 0, 0, 0);
            border: 0;
            border-radius: 0;
            font-family: inherit;
            font-size: 14px;
            font-weight: inherit;
            outline: none;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-multi-line>a.mega-menu-link {
                line-height: inherit;
                display: table-cell;
                vertical-align: middle;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-multi-line>a.mega-menu-link br {
                display: none;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item {
                display: list-item;
                margin: 0;
                clear: both;
                border: 0;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item.mega-item-align-right {
                float: none;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-item>a.mega-menu-link {
                border-radius: 0;
                border: 0;
                margin: 0;
                line-height: 40px;
                height: 40px;
                padding: 0 10px;
                background: transparent;
                text-align: left;
                color: #fff;
                font-size: 14px;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row {
            width: 100%;
            float: left;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row .mega-menu-column {
            float: left;
            min-height: 1px;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-1 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-2 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-2 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-3 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-3 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-3 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-4 {
                width: 25%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-4 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-4 {
                width: 75%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-4 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-5 {
                width: 20%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-5 {
                width: 40%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-5 {
                width: 60%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-5 {
                width: 80%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-5 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-6 {
                width: 16.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-6 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-6 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-6 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-6 {
                width: 83.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-6 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-7 {
                width: 14.28571%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-7 {
                width: 28.57143%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-7 {
                width: 42.85714%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-7 {
                width: 57.14286%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-7 {
                width: 71.42857%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-7 {
                width: 85.71429%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-7 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-8 {
                width: 12.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-8 {
                width: 25%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-8 {
                width: 37.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-8 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-8 {
                width: 62.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-8 {
                width: 75%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-8 {
                width: 87.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-8 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-9 {
                width: 11.11111%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-9 {
                width: 22.22222%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-9 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-9 {
                width: 44.44444%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-9 {
                width: 55.55556%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-9 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-9 {
                width: 77.77778%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-9 {
                width: 88.88889%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-9 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-10 {
                width: 10%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-10 {
                width: 20%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-10 {
                width: 30%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-10 {
                width: 40%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-10 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-10 {
                width: 60%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-10 {
                width: 70%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-10 {
                width: 80%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-10 {
                width: 90%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-10 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-11 {
                width: 9.09091%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-11 {
                width: 18.18182%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-11 {
                width: 27.27273%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-11 {
                width: 36.36364%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-11 {
                width: 45.45455%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-11 {
                width: 54.54545%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-11 {
                width: 63.63636%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-11 {
                width: 72.72727%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-11 {
                width: 81.81818%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-11 {
                width: 90.90909%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-11-of-11 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-12 {
                width: 8.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-12 {
                width: 16.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-12 {
                width: 25%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-12 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-12 {
                width: 41.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-12 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-12 {
                width: 58.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-12 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-12 {
                width: 75%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-12 {
                width: 83.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-11-of-12 {
                width: 91.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-12-of-12 {
                width: 100%;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-column {
                width: 100%;
                clear: both;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row .mega-menu-column>ul.mega-sub-menu>li.mega-menu-item {
            padding: 15px 15px 15px 15px;
            width: 100%;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu {
            z-index: 999999999999;
            border-radius: 0;
            background: #fff;
            border: 0;
            padding: 10px 15px 10px 15px;
            position: absolute;
            width: 100%;
            max-width: none;
            left: 0;
            box-shadow: 0px 0px 6px 0px rgba(0, 0, 0, 0.598);
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu {
                float: left;
                position: static;
                width: 100%;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-1 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-2 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-2 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-3 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-3 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-3 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-4 {
                width: 25%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-4 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-4 {
                width: 75%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-4 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-5 {
                width: 20%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-5 {
                width: 40%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-5 {
                width: 60%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-5 {
                width: 80%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-5 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-6 {
                width: 16.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-6 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-6 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-6 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-6 {
                width: 83.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-6 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-7 {
                width: 14.28571%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-7 {
                width: 28.57143%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-7 {
                width: 42.85714%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-7 {
                width: 57.14286%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-7 {
                width: 71.42857%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-7 {
                width: 85.71429%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-7 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-8 {
                width: 12.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-8 {
                width: 25%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-8 {
                width: 37.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-8 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-8 {
                width: 62.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-8 {
                width: 75%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-8 {
                width: 87.5%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-8 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-9 {
                width: 11.11111%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-9 {
                width: 22.22222%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-9 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-9 {
                width: 44.44444%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-9 {
                width: 55.55556%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-9 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-9 {
                width: 77.77778%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-9 {
                width: 88.88889%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-9 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-10 {
                width: 10%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-10 {
                width: 20%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-10 {
                width: 30%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-10 {
                width: 40%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-10 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-10 {
                width: 60%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-10 {
                width: 70%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-10 {
                width: 80%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-10 {
                width: 90%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-10 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-11 {
                width: 9.09091%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-11 {
                width: 18.18182%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-11 {
                width: 27.27273%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-11 {
                width: 36.36364%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-11 {
                width: 45.45455%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-11 {
                width: 54.54545%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-11 {
                width: 63.63636%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-11 {
                width: 72.72727%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-11 {
                width: 81.81818%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-11 {
                width: 90.90909%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-11-of-11 {
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-12 {
                width: 8.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-12 {
                width: 16.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-12 {
                width: 25%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-12 {
                width: 33.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-12 {
                width: 41.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-12 {
                width: 50%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-12 {
                width: 58.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-12 {
                width: 66.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-12 {
                width: 75%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-12 {
                width: 83.33333%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-11-of-12 {
                width: 91.66667%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-12-of-12 {
                width: 100%;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu .mega-description-group .mega-menu-description {
            margin: 5px 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item ul.mega-sub-menu {
            clear: both;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
            margin-left: 10px;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu ul.mega-sub-menu ul.mega-sub-menu {
            margin-left: 10px;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item {
            color: #666;
            font-family: inherit;
            font-size: 14px;
            display: block;
            float: left;
            clear: none;
            padding: 15px 15px 15px 15px;
            vertical-align: top;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item.mega-menu-clear,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-menu-clear {
            clear: left;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title {
            color: #555;
            font-family: inherit;
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: inherit;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 5px 0px;
            vertical-align: top;
            display: block;
            visibility: inherit;
            border-top: 0px solid rgba(0, 0, 0, 0);
            border-left: 0px solid rgba(0, 0, 0, 0);
            border-right: 2px solid rgba(0, 0, 0, 0);
            border-bottom: 0px solid rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link {
            /* Mega Menu > Menu Themes > Mega Menus > Second Level Menu Items */
            color: #555;
            font-family: inherit;
            font-size: 14px;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: bold;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 0px 15px 10px 15px;
            vertical-align: top;
            display: block;
            border: 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus {
            /* Mega Menu > Menu Themes > Mega Menus > Second Level Menu Items (Hover) */
            color: #555;
            font-weight: bold;
            text-decoration: none;
            background: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover>span.mega-title-below,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover>span.mega-title-below,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus>span.mega-title-below,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus>span.mega-title-below {
            text-decoration: none;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link {
            /* Mega Menu > Menu Themes > Mega Menus > Third Level Menu Items */
            color: #666;
            font-family: inherit;
            font-size: 13px;
            text-transform: none;
            text-decoration: none;
            font-weight: inherit;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 4px 15px 4px 15px;
            vertical-align: top;
            display: block;
            border: 0;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: flex;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:focus {
            /* Mega Menu > Menu Themes > Mega Menus > Third Level Menu Items (Hover) */
            color: #fff;
            font-weight: inherit;
            text-decoration: none;
            background: #ff6b00;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu {
                border: 0;
                padding: 10px;
                border-radius: 0;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item {
                width: 100%;
                clear: both;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link {
            color: #666;
            font-family: inherit;
            font-size: 13px;
            text-transform: none;
            text-decoration: none;
            font-weight: inherit;
            margin: 0;
            border: 0;
            padding: 4px 15px 4px 15px;
            vertical-align: top;
            display: block;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus {
            color: #fff;
            font-weight: inherit;
            text-decoration: none;
            background: #ff6b00;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu {
            z-index: 999999999999;
            position: absolute;
            width: 200px;
            max-width: none;
            padding: 0px 0px 0px 0px;
            border: 0;
            background: #fff;
            border-radius: 0;
            box-shadow: 0px 0px 6px 0px rgba(0, 0, 0, 0.598);
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu {
                float: left;
                position: static;
                width: 100%;
                padding: 0;
                border: 0;
                border-radius: 0;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item {
            /* Hide divider on last menu item */
            border-bottom: 1px solid #f6f6f6;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child {
            border-bottom: 0;
            box-shadow: none;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item {
                clear: both;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link {
            display: block;
            background: #fff;
            color: #666;
            font-family: inherit;
            font-size: 13px;
            font-weight: inherit;
            padding: 2px 20px 2px 20px;
            line-height: 30px;
            text-decoration: none;
            text-transform: none;
            vertical-align: baseline;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:first-child>a.mega-menu-link {
            border-top-left-radius: 0px;
            border-top-right-radius: 0px;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:first-child>a.mega-menu-link {
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child>a.mega-menu-link {
            border-bottom-right-radius: 0px;
            border-bottom-left-radius: 0px;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child>a.mega-menu-link {
                border-bottom-right-radius: 0;
                border-bottom-left-radius: 0;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:hover,
        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:focus {
            background: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            color: #fff;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
            position: absolute;
            left: 100%;
            top: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
                position: static;
                left: 0;
                width: 100%;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu a.mega-menu-link {
                padding-left: 20px;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu ul.mega-sub-menu a.mega-menu-link {
                padding-left: 30px;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
            display: inline-block;
            width: auto;
            background: transparent;
            position: relative;
            pointer-events: auto;
            left: auto;
            min-width: auto;
            font-size: inherit;
            padding: 0;
            margin: 0 0 0 6px;
            height: auto;
            line-height: inherit;
            color: inherit;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator:after {
            content: '\f140';
            font-family: dashicons;
            font-weight: normal;
            display: inline-block;
            margin: 0;
            vertical-align: top;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transform: rotate(0);
            color: inherit;
            position: relative;
            background: transparent;
            height: auto;
            width: auto;
            right: auto;
            line-height: inherit;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
            float: right;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children.mega-collapse-children.mega-toggle-on>a.mega-menu-link>span.mega-indicator:after {
            content: '\f142';
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
                float: right;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children.mega-toggle-on>a.mega-menu-link>span.mega-indicator:after {
                content: '\f142';
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children.mega-hide-sub-menu-on-mobile>a.mega-menu-link>span.mega-indicator {
                display: none;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-megamenu:not(.mega-menu-tabbed) li.mega-menu-item-has-children:not(.mega-collapse-children)>a.mega-menu-link>span.mega-indicator,
        #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-item-has-children.mega-hide-arrow>a.mega-menu-link>span.mega-indicator {
            display: none;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-flyout li.mega-menu-item a.mega-menu-link>span.mega-indicator:after {
                content: '\f139';
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link {
                text-align: right;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link>span.mega-indicator {
                float: left;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link>span.mega-indicator:after {
                content: '\f141';
                margin: 0 6px 0 0;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link:before {
                float: right;
                margin: 0 0 0 6px;
            }

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-menu-flyout.mega-align-bottom-right ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
                left: -100%;
                top: 0;
            }
        }

        #mega-menu-wrap-ddu #mega-menu-ddu li[class^='mega-lang-item']>a.mega-menu-link>img {
            display: inline;
        }

        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link>img.wpml-ls-flag,
        #mega-menu-wrap-ddu #mega-menu-ddu a.mega-menu-link>img.iclflag {
            display: inline;
            margin-right: 8px;
        }

        @media only screen and (max-width: 1200px) {

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-hide-on-mobile,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-hide-on-mobile,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-hide-on-mobile {
                display: none;
            }
        }

        @media only screen and (min-width: 1201px) {

            #mega-menu-wrap-ddu #mega-menu-ddu li.mega-hide-on-desktop,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-hide-on-desktop,
            #mega-menu-wrap-ddu #mega-menu-ddu>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-hide-on-desktop {
                display: none;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu:after {
                content: "";
                display: table;
                clear: both;
            }
        }

        #mega-menu-wrap-ddu .mega-menu-toggle {
            display: none;
            z-index: 1;
            cursor: pointer;
            background: #830f23;
            border-radius: 2px 2px 2px 2px;
            line-height: 40px;
            height: 40px;
            text-align: left;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            outline: none;
            white-space: nowrap;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle img {
            max-width: 100%;
            padding: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu .mega-menu-toggle {
                display: -webkit-box;
                display: -ms-flexbox;
                display: -webkit-flex;
                display: flex;
            }
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-left,
        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-center,
        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-right {
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            -ms-flex-preferred-size: 33.33%;
            -webkit-flex-basis: 33.33%;
            flex-basis: 33.33%;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-left {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            -webkit-flex: 1;
            flex: 1;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            -webkit-justify-content: flex-start;
            justify-content: flex-start;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-left .mega-toggle-block {
            margin-left: 6px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-left .mega-toggle-block:only-child {
            margin-right: 6px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-center {
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            -webkit-justify-content: center;
            justify-content: center;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-center .mega-toggle-block {
            margin-left: 3px;
            margin-right: 3px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-right {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            -webkit-flex: 1;
            flex: 1;
            -webkit-box-pack: end;
            -ms-flex-pack: end;
            -webkit-justify-content: flex-end;
            justify-content: flex-end;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-right .mega-toggle-block {
            margin-right: 6px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-blocks-right .mega-toggle-block:only-child {
            margin-left: 6px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block {
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            height: 100%;
            outline: 0;
            -webkit-align-self: center;
            -ms-flex-item-align: center;
            align-self: center;
            -ms-flex-negative: 0;
            -webkit-flex-shrink: 0;
            flex-shrink: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-ddu .mega-menu-toggle+#mega-menu-ddu {
                background: #830f23;
                padding: 0px 0px 0px 0px;
                display: none;
                position: absolute;
                width: 100%;
                z-index: 9999999;
            }

            #mega-menu-wrap-ddu .mega-menu-toggle.mega-menu-open+#mega-menu-ddu {
                display: block;
            }
        }

        #mega-menu-wrap-ddu .mega-menu-toggle {
            /** Push menu onto new line **/
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 {
            /*! * Hamburgers * @description Tasty CSS-animated hamburgers * @author Jonathan Suh @jonsuh * @site https://jonsuh.com/hamburgers * @link https://github.com/jonsuh/hamburgers */
            cursor: pointer;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated {
            padding: 0;
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            cursor: pointer;
            transition-property: opacity, filter;
            transition-duration: 0.15s;
            transition-timing-function: linear;
            font: inherit;
            color: inherit;
            text-transform: none;
            background-color: transparent;
            border: 0;
            margin: 0;
            overflow: visible;
            transform: scale(0.8);
            align-self: center;
            outline: 0;
            background: none;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-box {
            width: 40px;
            height: 24px;
            display: inline-block;
            position: relative;
            outline: 0;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner {
            display: block;
            top: 50%;
            margin-top: -2px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner,
        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before,
        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            width: 40px;
            height: 4px;
            background-color: #ddd;
            border-radius: 4px;
            position: absolute;
            transition-property: transform;
            transition-duration: 0.15s;
            transition-timing-function: ease;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before,
        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            content: "";
            display: block;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before {
            top: -10px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            bottom: -10px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner {
            top: 2px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::before {
            top: 10px;
            transition-property: transform, opacity;
            transition-timing-function: ease;
            transition-duration: 0.15s;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::after {
            top: 20px;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner {
            transform: translate3d(0, 10px, 0) rotate(45deg);
        }

        #mega-menu-wrap-ddu .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::before {
            transform: rotate(-45deg) translate3d(-5.71429px, -6px, 0);
            opacity: 0;
        }

        #mega-menu-wrap-ddu .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::after {
            transform: translate3d(0, -20px, 0) rotate(-90deg);
        }

        #mega-menu-wrap-ddu {
            clear: both;
        }

        #mega-menu-wrap-library,
        #mega-menu-wrap-library #mega-menu-library,
        #mega-menu-wrap-library #mega-menu-library ul.mega-sub-menu,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-row,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-column,
        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library span.mega-menu-badge {
            transition: none;
            border-radius: 0;
            box-shadow: none;
            background: none;
            border: 0;
            bottom: auto;
            box-sizing: border-box;
            clip: auto;
            color: #666;
            display: block;
            float: none;
            font-family: inherit;
            font-size: 14px;
            height: auto;
            left: auto;
            line-height: 1.7;
            list-style-type: none;
            margin: 0;
            min-height: auto;
            max-height: none;
            min-width: auto;
            max-width: none;
            opacity: 1;
            outline: none;
            overflow: visible;
            padding: 0;
            position: relative;
            pointer-events: auto;
            right: auto;
            text-align: left;
            text-decoration: none;
            text-indent: 0;
            text-transform: none;
            transform: none;
            top: auto;
            vertical-align: baseline;
            visibility: inherit;
            width: auto;
            word-wrap: break-word;
            white-space: normal;
        }

        #mega-menu-wrap-library:before,
        #mega-menu-wrap-library #mega-menu-library:before,
        #mega-menu-wrap-library #mega-menu-library ul.mega-sub-menu:before,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item:before,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-row:before,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-column:before,
        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link:before,
        #mega-menu-wrap-library #mega-menu-library span.mega-menu-badge:before,
        #mega-menu-wrap-library:after,
        #mega-menu-wrap-library #mega-menu-library:after,
        #mega-menu-wrap-library #mega-menu-library ul.mega-sub-menu:after,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item:after,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-row:after,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-column:after,
        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link:after,
        #mega-menu-wrap-library #mega-menu-library span.mega-menu-badge:after {
            display: none;
        }

        #mega-menu-wrap-library {
            border-radius: 0;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library {
                background: rgba(34, 34, 34, 0);
            }
        }

        #mega-menu-wrap-library.mega-keyboard-navigation .mega-menu-toggle:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation .mega-toggle-block:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation .mega-toggle-block a:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation .mega-toggle-block .mega-search input[type=text]:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation .mega-toggle-block button.mega-toggle-animated:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation #mega-menu-library a:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation #mega-menu-library span:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation #mega-menu-library input:focus,
        #mega-menu-wrap-library.mega-keyboard-navigation #mega-menu-library li.mega-menu-item a.mega-menu-link:focus {
            outline: 3px solid #109cde;
            outline-offset: -3px;
        }

        #mega-menu-wrap-library.mega-keyboard-navigation .mega-toggle-block button.mega-toggle-animated:focus {
            outline-offset: 2px;
        }

        #mega-menu-wrap-library.mega-keyboard-navigation>li.mega-menu-item>a.mega-menu-link:focus {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library.mega-keyboard-navigation>li.mega-menu-item>a.mega-menu-link:focus {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-library #mega-menu-library {
            visibility: visible;
            text-align: right;
            padding: 42px 4px 12px 14px;
        }

        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link {
            cursor: pointer;
            display: inline;
            transition: background 200ms linear, color 200ms linear, border 200ms linear;
        }

        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link .mega-description-group {
            vertical-align: middle;
            display: inline-block;
            transition: none;
        }

        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link .mega-description-group .mega-menu-title,
        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link .mega-description-group .mega-menu-description {
            transition: none;
            line-height: 1.5;
            display: block;
        }

        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link .mega-description-group .mega-menu-description {
            font-style: italic;
            font-size: 0.8em;
            text-transform: none;
            font-weight: normal;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: flex;
            align-items: center;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link:before {
            flex: 0 0 auto;
            align-self: flex-start;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-tabbed.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: block;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-icon-top>a.mega-menu-link {
            display: table-cell;
            vertical-align: middle;
            line-height: initial;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-icon-top>a.mega-menu-link:before {
            display: block;
            margin: 0 0 6px 0;
            text-align: center;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-icon-top>a.mega-menu-link>span.mega-title-below {
            display: inline-block;
            transition: none;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-icon-top>a.mega-menu-link {
                display: block;
                line-height: 40px;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-icon-top>a.mega-menu-link:before {
                display: inline-block;
                margin: 0 6px 0 0;
                text-align: left;
            }
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-icon-right>a.mega-menu-link:before {
            float: right;
            margin: 0 0 0 6px;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-animating>ul.mega-sub-menu {
            pointer-events: none;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-disable-link>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu li.mega-disable-link>a.mega-menu-link {
            cursor: inherit;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children.mega-disable-link>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>li.mega-menu-item-has-children.mega-disable-link>a.mega-menu-link {
            cursor: pointer;
        }

        #mega-menu-wrap-library #mega-menu-library p {
            margin-bottom: 10px;
        }

        #mega-menu-wrap-library #mega-menu-library input,
        #mega-menu-wrap-library #mega-menu-library img {
            max-width: 100%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item>ul.mega-sub-menu {
            display: block;
            visibility: hidden;
            opacity: 1;
            pointer-events: auto;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library li.mega-menu-item>ul.mega-sub-menu {
                display: none;
                visibility: visible;
                opacity: 1;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu.mega-menu-item.mega-toggle-on ul.mega-sub-menu {
                display: block;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu.mega-menu-item.mega-toggle-on li.mega-hide-sub-menu-on-mobile>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library li.mega-hide-sub-menu-on-mobile>ul.mega-sub-menu {
                display: none;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade"] li.mega-menu-item>ul.mega-sub-menu {
                opacity: 0;
                transition: opacity 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-library #mega-menu-library[data-effect="fade"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                opacity: 1;
            }

            #mega-menu-wrap-library #mega-menu-library[data-effect="fade_up"] li.mega-menu-item.mega-menu-megamenu>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade_up"] li.mega-menu-item.mega-menu-flyout ul.mega-sub-menu {
                opacity: 0;
                transform: translate(0, 10px);
                transition: opacity 200ms ease-in, transform 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-library #mega-menu-library[data-effect="fade_up"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade_up"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade_up"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="fade_up"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                opacity: 1;
                transform: translate(0, 0);
            }

            #mega-menu-wrap-library #mega-menu-library[data-effect="slide_up"] li.mega-menu-item.mega-menu-megamenu>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="slide_up"] li.mega-menu-item.mega-menu-flyout ul.mega-sub-menu {
                transform: translate(0, 10px);
                transition: transform 200ms ease-in, visibility 200ms ease-in;
            }

            #mega-menu-wrap-library #mega-menu-library[data-effect="slide_up"].mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="slide_up"].mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="slide_up"] li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu,
            #mega-menu-wrap-library #mega-menu-library[data-effect="slide_up"] li.mega-menu-item.mega-menu-megamenu.mega-toggle-on ul.mega-sub-menu {
                transform: translate(0, 0);
            }
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-collapse-children>ul.mega-sub-menu {
            display: none;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-collapse-children.mega-toggle-on>ul.mega-sub-menu {
            display: block;
        }

        #mega-menu-wrap-library #mega-menu-library.mega-no-js li.mega-menu-item:hover>ul.mega-sub-menu,
        #mega-menu-wrap-library #mega-menu-library.mega-no-js li.mega-menu-item:focus>ul.mega-sub-menu,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-toggle-on>ul.mega-sub-menu {
            visibility: visible;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu ul.mega-sub-menu {
            visibility: inherit;
            opacity: 1;
            display: block;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-1-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 100%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-2-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 50%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-3-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 33.33333%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-4-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 25%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-5-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 20%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-menu-megamenu ul.mega-sub-menu li.mega-6-columns>ul.mega-sub-menu>li.mega-menu-item {
            float: left;
            width: 16.66667%;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item a[class^='dashicons']:before {
            font-family: dashicons;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item a.mega-menu-link:before {
            display: inline-block;
            font: inherit;
            font-family: dashicons;
            position: static;
            margin: 0 6px 0 0px;
            vertical-align: top;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: inherit;
            background: transparent;
            height: auto;
            width: auto;
            top: auto;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-hide-text a.mega-menu-link:before {
            margin: 0;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item.mega-hide-text li.mega-menu-item a.mega-menu-link:before {
            margin: 0 6px 0 0;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-align-bottom-left.mega-toggle-on>a.mega-menu-link {
            border-radius: 0;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-align-bottom-right>ul.mega-sub-menu {
            right: 0;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-align-bottom-right.mega-toggle-on>a.mega-menu-link {
            border-radius: 0;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-menu-item {
                position: static;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item {
            margin: 0 0px 0 0;
            display: inline-block;
            height: auto;
            vertical-align: middle;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-item-align-right {
            float: right;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-item-align-right {
                margin: 0 0 0 0px;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-item-align-float-left {
                float: left;
            }
        }

        @media only screen and (min-width: 1201px) {

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item>a.mega-menu-link:hover,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item>a.mega-menu-link:focus {
                background: rgba(51, 51, 51, 0);
                color: #ff6b00;
                font-weight: inherit;
                text-decoration: none;
                border-color: #fff;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-toggle-on>a.mega-menu-link {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-toggle-on>a.mega-menu-link {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-current-menu-item>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-current-menu-ancestor>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-current-page-ancestor>a.mega-menu-link {
            background: rgba(51, 51, 51, 0);
            color: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            border-color: #fff;
        }

        @media only screen and (max-width: 1200px) {

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-current-menu-item>a.mega-menu-link,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-current-menu-ancestor>a.mega-menu-link,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-current-page-ancestor>a.mega-menu-link {
                color: #fff;
                background: #d97500;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item>a.mega-menu-link {
            line-height: 40px;
            height: 40px;
            padding: 0px 10px 0px 10px;
            vertical-align: baseline;
            width: auto;
            display: block;
            color: #fff;
            text-transform: none;
            text-decoration: none;
            text-align: left;
            background: rgba(0, 0, 0, 0);
            border: 0;
            border-radius: 0;
            font-family: inherit;
            font-size: 14px;
            font-weight: inherit;
            outline: none;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-multi-line>a.mega-menu-link {
                line-height: inherit;
                display: table-cell;
                vertical-align: middle;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-multi-line>a.mega-menu-link br {
                display: none;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item {
                display: list-item;
                margin: 0;
                clear: both;
                border: 0;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item.mega-item-align-right {
                float: none;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-item>a.mega-menu-link {
                border-radius: 0;
                border: 0;
                margin: 0;
                line-height: 40px;
                height: 40px;
                padding: 0 10px;
                background: transparent;
                text-align: left;
                color: #fff;
                font-size: 14px;
            }
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row {
            width: 100%;
            float: left;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row .mega-menu-column {
            float: left;
            min-height: 1px;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-1 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-2 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-2 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-3 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-3 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-3 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-4 {
                width: 25%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-4 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-4 {
                width: 75%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-4 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-5 {
                width: 20%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-5 {
                width: 40%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-5 {
                width: 60%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-5 {
                width: 80%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-5 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-6 {
                width: 16.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-6 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-6 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-6 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-6 {
                width: 83.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-6 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-7 {
                width: 14.28571%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-7 {
                width: 28.57143%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-7 {
                width: 42.85714%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-7 {
                width: 57.14286%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-7 {
                width: 71.42857%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-7 {
                width: 85.71429%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-7 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-8 {
                width: 12.5%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-8 {
                width: 25%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-8 {
                width: 37.5%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-8 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-8 {
                width: 62.5%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-8 {
                width: 75%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-8 {
                width: 87.5%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-8 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-9 {
                width: 11.11111%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-9 {
                width: 22.22222%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-9 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-9 {
                width: 44.44444%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-9 {
                width: 55.55556%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-9 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-9 {
                width: 77.77778%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-9 {
                width: 88.88889%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-9 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-10 {
                width: 10%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-10 {
                width: 20%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-10 {
                width: 30%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-10 {
                width: 40%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-10 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-10 {
                width: 60%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-10 {
                width: 70%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-10 {
                width: 80%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-10 {
                width: 90%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-10 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-11 {
                width: 9.09091%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-11 {
                width: 18.18182%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-11 {
                width: 27.27273%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-11 {
                width: 36.36364%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-11 {
                width: 45.45455%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-11 {
                width: 54.54545%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-11 {
                width: 63.63636%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-11 {
                width: 72.72727%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-11 {
                width: 81.81818%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-11 {
                width: 90.90909%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-11-of-11 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-1-of-12 {
                width: 8.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-2-of-12 {
                width: 16.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-3-of-12 {
                width: 25%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-4-of-12 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-5-of-12 {
                width: 41.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-6-of-12 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-7-of-12 {
                width: 58.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-8-of-12 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-9-of-12 {
                width: 75%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-10-of-12 {
                width: 83.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-11-of-12 {
                width: 91.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-columns-12-of-12 {
                width: 100%;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row>ul.mega-sub-menu>li.mega-menu-column {
                width: 100%;
                clear: both;
            }
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-row .mega-menu-column>ul.mega-sub-menu>li.mega-menu-item {
            padding: 15px 15px 15px 15px;
            width: 100%;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu {
            z-index: 999999999999;
            border-radius: 0;
            background: #fff;
            border: 0;
            padding: 10px 15px 10px 15px;
            position: absolute;
            width: 100%;
            max-width: none;
            left: 0;
            box-shadow: 0px 0px 6px 0px rgba(0, 0, 0, 0.598);
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu {
                float: left;
                position: static;
                width: 100%;
            }
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-1 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-2 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-2 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-3 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-3 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-3 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-4 {
                width: 25%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-4 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-4 {
                width: 75%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-4 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-5 {
                width: 20%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-5 {
                width: 40%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-5 {
                width: 60%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-5 {
                width: 80%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-5 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-6 {
                width: 16.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-6 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-6 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-6 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-6 {
                width: 83.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-6 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-7 {
                width: 14.28571%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-7 {
                width: 28.57143%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-7 {
                width: 42.85714%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-7 {
                width: 57.14286%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-7 {
                width: 71.42857%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-7 {
                width: 85.71429%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-7 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-8 {
                width: 12.5%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-8 {
                width: 25%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-8 {
                width: 37.5%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-8 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-8 {
                width: 62.5%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-8 {
                width: 75%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-8 {
                width: 87.5%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-8 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-9 {
                width: 11.11111%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-9 {
                width: 22.22222%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-9 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-9 {
                width: 44.44444%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-9 {
                width: 55.55556%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-9 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-9 {
                width: 77.77778%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-9 {
                width: 88.88889%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-9 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-10 {
                width: 10%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-10 {
                width: 20%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-10 {
                width: 30%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-10 {
                width: 40%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-10 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-10 {
                width: 60%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-10 {
                width: 70%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-10 {
                width: 80%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-10 {
                width: 90%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-10 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-11 {
                width: 9.09091%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-11 {
                width: 18.18182%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-11 {
                width: 27.27273%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-11 {
                width: 36.36364%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-11 {
                width: 45.45455%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-11 {
                width: 54.54545%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-11 {
                width: 63.63636%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-11 {
                width: 72.72727%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-11 {
                width: 81.81818%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-11 {
                width: 90.90909%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-11-of-11 {
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-1-of-12 {
                width: 8.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-2-of-12 {
                width: 16.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-3-of-12 {
                width: 25%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-4-of-12 {
                width: 33.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-5-of-12 {
                width: 41.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-6-of-12 {
                width: 50%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-7-of-12 {
                width: 58.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-8-of-12 {
                width: 66.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-9-of-12 {
                width: 75%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-10-of-12 {
                width: 83.33333%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-11-of-12 {
                width: 91.66667%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-columns-12-of-12 {
                width: 100%;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu .mega-description-group .mega-menu-description {
            margin: 5px 0;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item ul.mega-sub-menu {
            clear: both;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
            margin-left: 10px;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu ul.mega-sub-menu ul.mega-sub-menu {
            margin-left: 10px;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item {
            color: #666;
            font-family: inherit;
            font-size: 14px;
            display: block;
            float: left;
            clear: none;
            padding: 15px 15px 15px 15px;
            vertical-align: top;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item.mega-menu-clear,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-menu-clear {
            clear: left;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title {
            color: #555;
            font-family: inherit;
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: inherit;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 5px 0px;
            vertical-align: top;
            display: block;
            visibility: inherit;
            border-top: 0px solid rgba(0, 0, 0, 0);
            border-left: 0px solid rgba(0, 0, 0, 0);
            border-right: 2px solid rgba(0, 0, 0, 0);
            border-bottom: 0px solid rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item h4.mega-block-title:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link {
            /* Mega Menu > Menu Themes > Mega Menus > Second Level Menu Items */
            color: #555;
            font-family: inherit;
            font-size: 14px;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: bold;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 0px 15px 10px 15px;
            vertical-align: top;
            display: block;
            border: 0;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus {
            /* Mega Menu > Menu Themes > Mega Menus > Second Level Menu Items (Hover) */
            color: #555;
            font-weight: bold;
            text-decoration: none;
            background: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover>span.mega-title-below,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover>span.mega-title-below,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus>span.mega-title-below,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus>span.mega-title-below {
            text-decoration: none;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link {
            /* Mega Menu > Menu Themes > Mega Menus > Third Level Menu Items */
            color: #666;
            font-family: inherit;
            font-size: 13px;
            text-transform: none;
            text-decoration: none;
            font-weight: inherit;
            text-align: left;
            margin: 0px 0px 0px 0px;
            padding: 4px 15px 4px 15px;
            vertical-align: top;
            display: block;
            border: 0;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover {
            border-color: rgba(0, 0, 0, 0);
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item.mega-icon-left.mega-has-description.mega-has-icon>a.mega-menu-link {
            display: flex;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item li.mega-menu-item>a.mega-menu-link:focus {
            /* Mega Menu > Menu Themes > Mega Menus > Third Level Menu Items (Hover) */
            color: #fff;
            font-weight: inherit;
            text-decoration: none;
            background: #ff6b00;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu {
                border: 0;
                padding: 10px;
                border-radius: 0;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-menu-item {
                width: 100%;
                clear: both;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link {
            color: #666;
            font-family: inherit;
            font-size: 13px;
            text-transform: none;
            text-decoration: none;
            font-weight: inherit;
            margin: 0;
            border: 0;
            padding: 4px 15px 4px 15px;
            vertical-align: top;
            display: block;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu.mega-no-headers>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item>a.mega-menu-link:focus {
            color: #fff;
            font-weight: inherit;
            text-decoration: none;
            background: #ff6b00;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu {
            z-index: 999999999999;
            position: absolute;
            width: 200px;
            max-width: none;
            padding: 0px 0px 0px 0px;
            border: 0;
            background: #fff;
            border-radius: 0;
            box-shadow: 0px 0px 6px 0px rgba(0, 0, 0, 0.598);
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu {
                float: left;
                position: static;
                width: 100%;
                padding: 0;
                border: 0;
                border-radius: 0;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item {
            /* Hide divider on last menu item */
            border-bottom: 1px solid #f6f6f6;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child {
            border-bottom: 0;
            box-shadow: none;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item {
                clear: both;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link {
            display: block;
            background: #fff;
            color: #666;
            font-family: inherit;
            font-size: 13px;
            font-weight: inherit;
            padding: 2px 20px 2px 20px;
            line-height: 30px;
            text-decoration: none;
            text-transform: none;
            vertical-align: baseline;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:first-child>a.mega-menu-link {
            border-top-left-radius: 0px;
            border-top-right-radius: 0px;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:first-child>a.mega-menu-link {
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child>a.mega-menu-link {
            border-bottom-right-radius: 0px;
            border-bottom-left-radius: 0px;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item:last-child>a.mega-menu-link {
                border-bottom-right-radius: 0;
                border-bottom-left-radius: 0;
            }
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:hover,
        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a.mega-menu-link:focus {
            background: #ff6b00;
            font-weight: inherit;
            text-decoration: none;
            color: #fff;
        }

        #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
            position: absolute;
            left: 100%;
            top: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
                position: static;
                left: 0;
                width: 100%;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu a.mega-menu-link {
                padding-left: 20px;
            }

            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu ul.mega-sub-menu a.mega-menu-link {
                padding-left: 30px;
            }
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
            display: inline-block;
            width: auto;
            background: transparent;
            position: relative;
            pointer-events: auto;
            left: auto;
            min-width: auto;
            font-size: inherit;
            padding: 0;
            margin: 0 0 0 6px;
            height: auto;
            line-height: inherit;
            color: inherit;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator:after {
            content: '\f140';
            font-family: dashicons;
            font-weight: normal;
            display: inline-block;
            margin: 0;
            vertical-align: top;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transform: rotate(0);
            color: inherit;
            position: relative;
            background: transparent;
            height: auto;
            width: auto;
            right: auto;
            line-height: inherit;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
            float: right;
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children.mega-collapse-children.mega-toggle-on>a.mega-menu-link>span.mega-indicator:after {
            content: '\f142';
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children>a.mega-menu-link>span.mega-indicator {
                float: right;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children.mega-toggle-on>a.mega-menu-link>span.mega-indicator:after {
                content: '\f142';
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children.mega-hide-sub-menu-on-mobile>a.mega-menu-link>span.mega-indicator {
                display: none;
            }
        }

        #mega-menu-wrap-library #mega-menu-library li.mega-menu-megamenu:not(.mega-menu-tabbed) li.mega-menu-item-has-children:not(.mega-collapse-children)>a.mega-menu-link>span.mega-indicator,
        #mega-menu-wrap-library #mega-menu-library li.mega-menu-item-has-children.mega-hide-arrow>a.mega-menu-link>span.mega-indicator {
            display: none;
        }

        @media only screen and (min-width: 1201px) {
            #mega-menu-wrap-library #mega-menu-library li.mega-menu-flyout li.mega-menu-item a.mega-menu-link>span.mega-indicator:after {
                content: '\f139';
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link {
                text-align: right;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link>span.mega-indicator {
                float: left;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link>span.mega-indicator:after {
                content: '\f141';
                margin: 0 6px 0 0;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-flyout.mega-align-bottom-right li.mega-menu-item a.mega-menu-link:before {
                float: right;
                margin: 0 0 0 6px;
            }

            #mega-menu-wrap-library #mega-menu-library li.mega-menu-flyout.mega-align-bottom-right ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu {
                left: -100%;
                top: 0;
            }
        }

        #mega-menu-wrap-library #mega-menu-library li[class^='mega-lang-item']>a.mega-menu-link>img {
            display: inline;
        }

        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link>img.wpml-ls-flag,
        #mega-menu-wrap-library #mega-menu-library a.mega-menu-link>img.iclflag {
            display: inline;
            margin-right: 8px;
        }

        @media only screen and (max-width: 1200px) {

            #mega-menu-wrap-library #mega-menu-library li.mega-hide-on-mobile,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-hide-on-mobile,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-hide-on-mobile {
                display: none;
            }
        }

        @media only screen and (min-width: 1201px) {

            #mega-menu-wrap-library #mega-menu-library li.mega-hide-on-desktop,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu>li.mega-hide-on-desktop,
            #mega-menu-wrap-library #mega-menu-library>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-column>ul.mega-sub-menu>li.mega-menu-item.mega-hide-on-desktop {
                display: none;
            }
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library:after {
                content: "";
                display: table;
                clear: both;
            }
        }

        #mega-menu-wrap-library .mega-menu-toggle {
            display: none;
            z-index: 1;
            cursor: pointer;
            background: #830f23;
            border-radius: 2px 2px 2px 2px;
            line-height: 40px;
            height: 40px;
            text-align: left;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            outline: none;
            white-space: nowrap;
        }

        #mega-menu-wrap-library .mega-menu-toggle img {
            max-width: 100%;
            padding: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library .mega-menu-toggle {
                display: -webkit-box;
                display: -ms-flexbox;
                display: -webkit-flex;
                display: flex;
            }
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-left,
        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-center,
        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-right {
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            -ms-flex-preferred-size: 33.33%;
            -webkit-flex-basis: 33.33%;
            flex-basis: 33.33%;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-left {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            -webkit-flex: 1;
            flex: 1;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            -webkit-justify-content: flex-start;
            justify-content: flex-start;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-left .mega-toggle-block {
            margin-left: 6px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-left .mega-toggle-block:only-child {
            margin-right: 6px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-center {
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            -webkit-justify-content: center;
            justify-content: center;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-center .mega-toggle-block {
            margin-left: 3px;
            margin-right: 3px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-right {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            -webkit-flex: 1;
            flex: 1;
            -webkit-box-pack: end;
            -ms-flex-pack: end;
            -webkit-justify-content: flex-end;
            justify-content: flex-end;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-right .mega-toggle-block {
            margin-right: 6px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-blocks-right .mega-toggle-block:only-child {
            margin-left: 6px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block {
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            height: 100%;
            outline: 0;
            -webkit-align-self: center;
            -ms-flex-item-align: center;
            align-self: center;
            -ms-flex-negative: 0;
            -webkit-flex-shrink: 0;
            flex-shrink: 0;
        }

        @media only screen and (max-width: 1200px) {
            #mega-menu-wrap-library .mega-menu-toggle+#mega-menu-library {
                background: #830f23;
                padding: 0px 0px 0px 0px;
                display: none;
                position: absolute;
                width: 100%;
                z-index: 9999999;
            }

            #mega-menu-wrap-library .mega-menu-toggle.mega-menu-open+#mega-menu-library {
                display: block;
            }
        }

        #mega-menu-wrap-library .mega-menu-toggle {
            /** Push menu onto new line **/
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 {
            /*! * Hamburgers * @description Tasty CSS-animated hamburgers * @author Jonathan Suh @jonsuh * @site https://jonsuh.com/hamburgers * @link https://github.com/jonsuh/hamburgers */
            cursor: pointer;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated {
            padding: 0;
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            cursor: pointer;
            transition-property: opacity, filter;
            transition-duration: 0.15s;
            transition-timing-function: linear;
            font: inherit;
            color: inherit;
            text-transform: none;
            background-color: transparent;
            border: 0;
            margin: 0;
            overflow: visible;
            transform: scale(0.8);
            align-self: center;
            outline: 0;
            background: none;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-box {
            width: 40px;
            height: 24px;
            display: inline-block;
            position: relative;
            outline: 0;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner {
            display: block;
            top: 50%;
            margin-top: -2px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner,
        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before,
        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            width: 40px;
            height: 4px;
            background-color: #ddd;
            border-radius: 4px;
            position: absolute;
            transition-property: transform;
            transition-duration: 0.15s;
            transition-timing-function: ease;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before,
        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            content: "";
            display: block;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::before {
            top: -10px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-inner::after {
            bottom: -10px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner {
            top: 2px;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::before {
            top: 10px;
            transition-property: transform, opacity;
            transition-timing-function: ease;
            transition-duration: 0.15s;
        }

        #mega-menu-wrap-library .mega-menu-toggle .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::after {
            top: 20px;
        }

        #mega-menu-wrap-library .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner {
            transform: translate3d(0, 10px, 0) rotate(45deg);
        }

        #mega-menu-wrap-library .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::before {
            transform: rotate(-45deg) translate3d(-5.71429px, -6px, 0);
            opacity: 0;
        }

        #mega-menu-wrap-library .mega-menu-toggle.mega-menu-open .mega-toggle-block-0 .mega-toggle-animated-slider .mega-toggle-animated-inner::after {
            transform: translate3d(0, -20px, 0) rotate(-90deg);
        }

        #mega-menu-wrap-library {
            clear: both;
        }

        .wp-block {}
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Font Awesome Free — latest version -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .capchanew {
            position: relative;
            padding-right: 145px;
        }

        .captcha-btn-con {
            position: absolute;
            right: 0;
            top: 7px;
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body
    class="wp-singular page-template-default page page-id-2527 wp-embed-responsive wp-theme-accesspress-parallax wp-child-theme-cgu-child mega-menu-primary ap-parallax columns-3 elementor-default elementor-kit-5 elementor-page elementor-page-2527">

    <!-- Google Tag Manager (noscript) -->

    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PBHF9SZ" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>

    <!-- End Google Tag Manager (noscript) -->
    <header>
        <div class="top-1">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="announcement-section">
                            <h4>Announcement</h4>

                            <marquee behavior="" direction="" onMouseOver="this.stop()" onMouseOut="this.start()">


                                <span class="pjnt-item">
                                    <a target="_blank" href="https://ic2ns2.in/" rel="noopener"
                                        aria-label="International Conference on Intelligent Computing, Cognitive Networks, and Smart Systems (IC2NS2–2026). (opens in a new tab)">International
                                        Conference on Intelligent Computing, Cognitive Networks, and Smart Systems
                                        (IC2NS2–2026).</a>
                                </span>
                                <img src="https://cgu-odisha.ac.in/wp-content/uploads/2025/06/new.gif" width="30"
                                    height="18" style="padding-left:2px;">
                                <span style="color:#fff;padding-left:5px; padding-right:5px;"> | </span>




                                <span class="pjnt-item">
                                    <a target="_blank"
                                        href="https://cgu-odisha.ac.in/wp-content/uploads/2025/07/Conference-Pharmacy-Brochure.pdf"
                                        rel="noopener"
                                        aria-label="National Webinar On Digital Frontiers In Pharmaceutical Research And Innovation Organised by Pharmacy Department (opens in a new tab)">National
                                        Webinar On Digital Frontiers In Pharmaceutical Research And Innovation Organised
                                        by Pharmacy Department</a>
                                </span>
                                <span style="color:#fff;padding-left:5px; padding-right:5px;"> | </span>




                                <span class="pjnt-item">
                                    <a target="_blank"
                                        href="https://cgu-odisha.ac.in/bajaj-engineering-skills-training/"
                                        rel="noopener"
                                        aria-label="Bajaj Engineering Skills Training (opens in a new tab)">Bajaj
                                        Engineering Skills Training</a>
                                </span>
                                <img src="https://cgu-odisha.ac.in/wp-content/uploads/2025/06/new.gif" width="30"
                                    height="18" style="padding-left:2px;">
                                <span style="color:#fff;padding-left:5px; padding-right:5px;"> | </span>




                                <span class="pjnt-item">
                                    <a target="_blank" href="https://cgu-odisha.ac.in/CPOG-2025/" rel="noopener"
                                        aria-label="National conference on &#8221; corrosion and prevention &#8211; Oil and gas industry&#8221; (CPOG &#8211; 2025) (opens in a new tab)">National
                                        conference on &#8221; corrosion and prevention &#8211; Oil and gas
                                        industry&#8221; (CPOG &#8211; 2025)</a>
                                </span>
                                <span style="color:#fff;padding-left:5px; padding-right:5px;"> | </span>


                            </marquee>

                        </div>
                        <div class="top-1-right">
                            <aside id="custom_html-7" class="widget_text widget widget_custom_html">
                                <div class="textwidget custom-html-widget">
                                    <!-- <a href="https://www.ic-cgu.co.in/" target="_blank" class="Cgu_marine">ic-cgu 2023-24</a> -->
                                    <!--<a href="https://cgu-odisha.ac.in/3rd_Convocation_2022/index.html" target="_blank" class="virtual-tour third-convocation">3rd Convocation 2022</a>-->
                                    <!--<a href="https://cgu-odisha.ac.in/Convocation/" target="_blank" class="virtual-tour third-convocation">4th Convocation 2023</a>-->
                                    <a href="https://cgu-odisha.ac.in/wp-content/uploads/2025/06/CGU-Public-self-disclosure-final_.pdf"
                                        target="_blank" class="virtual-tour third-convocation">Public Self Disclosure
                                    </a>
                                    <a href="https://cgu-odisha.ac.in/online-fee-payment/"
                                        class="online-fee-payment">Online FEE Payment</a>
                                    <a href="https://cgu-odisha.ac.in/CVRCEVIRTUALTOURWEB/CVRCEVIRTUALTOURWEB/"
                                        target="_blank" class="virtual-tour">Virtual Tour</a>
                                    <a target="_blank"
                                        href="https://admission.cgu-odisha.ac.in/Index/institute_index/ins/RAMAN">Admissions
                                        2025 - 26 <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </aside>
                            <div id="myOverlay" class="overlay">
                                <span class="closebtn" onclick="closeSearch()" title="Close Overlay">×</span>
                                <div class="overlay-content">
                                    <div class="asl_w_container asl_w_container_1" data-id="1" data-instance="1">
                                        <div id='ajaxsearchlite1' data-id="1" data-instance="1"
                                            class="asl_w asl_m asl_m_1 asl_m_1_1">
                                            <div class="probox">


                                                <div class='prosettings' style='display:none;' data-opened=0>
                                                    <div class='innericon'>
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                            width="22" height="22" viewBox="0 0 512 512"
                                                            enable-background="new 0 0 512 512" xml:space="preserve">
                                                            <polygon transform="rotate(90 256 256)"
                                                                points="142.332,104.886 197.48,50 402.5,256 197.48,462 142.332,407.113 292.727,256 " />
                                                        </svg>
                                                    </div>
                                                </div>



                                                <div class='proinput'>
                                                    <form role="search" action='#' autocomplete="off"
                                                        aria-label="Search form">
                                                        <input aria-label="Search input" type='search' class='orig'
                                                            tabindex="0" name='phrase' placeholder='Search here..'
                                                            value='' autocomplete="off" />
                                                        <input aria-label="Search autocomplete input" type='text'
                                                            class='autocomplete' tabindex="-1" name='phrase' value=''
                                                            autocomplete="off" disabled />
                                                        <input type='submit' value="Start search"
                                                            style='width:0; height: 0; visibility: hidden;'>
                                                    </form>
                                                </div>



                                                <button class='promagnifier' tabindex="0"
                                                    aria-label="Search magnifier button">
                                                    <span class='innericon' style="display:block;">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                            width="22" height="22" viewBox="0 0 512 512"
                                                            enable-background="new 0 0 512 512" xml:space="preserve">
                                                            <path d="M460.355,421.59L353.844,315.078c20.041-27.553,31.885-61.437,31.885-98.037
                        C385.729,124.934,310.793,50,218.686,50C126.58,50,51.645,124.934,51.645,217.041c0,92.106,74.936,167.041,167.041,167.041
                        c34.912,0,67.352-10.773,94.184-29.158L419.945,462L460.355,421.59z M100.631,217.041c0-65.096,52.959-118.056,118.055-118.056
                        c65.098,0,118.057,52.959,118.057,118.056c0,65.096-52.959,118.056-118.057,118.056C153.59,335.097,100.631,282.137,100.631,217.041
                        z" />
                                                        </svg>
                                                    </span>
                                                </button>



                                                <div class='proloading'>

                                                    <div class="asl_loader">
                                                        <div class="asl_loader-inner asl_simple-circle"></div>
                                                    </div>

                                                </div>

                                                <div class='proclose'>
                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                        width="12" height="12" viewBox="0 0 512 512"
                                                        enable-background="new 0 0 512 512" xml:space="preserve">
                                                        <polygon
                                                            points="438.393,374.595 319.757,255.977 438.378,137.348 374.595,73.607 255.995,192.225 137.375,73.622 73.607,137.352 192.246,255.983 73.622,374.625 137.352,438.393 256.002,319.734 374.652,438.378 " />
                                                    </svg>
                                                </div>


                                            </div>
                                        </div>
                                        <div class='asl_data_container' style="display:none !important;">
                                            <div class="asl_init_data wpdreams_asl_data_ct"
                                                style="display:none !important;" id="asl_init_id_1" data-asl-id="1"
                                                data-asl-instance="1"
                                                data-asldata="ew0KCSJob21ldXJsIjogImh0dHBzOi8vY2d1LW9kaXNoYS5hYy5pbi8iLA0KCSJyZXN1bHRzdHlwZSI6ICJ2ZXJ0aWNhbCIsDQoJInJlc3VsdHNwb3NpdGlvbiI6ICJob3ZlciIsDQoJIml0ZW1zY291bnQiOiA0LA0KCSJjaGFyY291bnQiOiAgMCwNCgkiaGlnaGxpZ2h0IjogMCwNCgkiaGlnaGxpZ2h0d2hvbGV3b3JkcyI6IDEsDQoJInNpbmdsZUhpZ2hsaWdodCI6IDAsDQoJInNjcm9sbFRvUmVzdWx0cyI6IHsNCgkJImVuYWJsZWQiOiAwLA0KCQkib2Zmc2V0IjogMA0KCX0sDQoJInJlc3VsdGFyZWFjbGlja2FibGUiOiAxLA0KCSJhdXRvY29tcGxldGUiOiB7DQoJCSJlbmFibGVkIiA6IDEsDQoJCSJsYW5nIiA6ICJlbiIsDQoJCSJ0cmlnZ2VyX2NoYXJjb3VudCIgOiAwDQoJfSwNCgkibW9iaWxlIjogew0KCQkibWVudV9zZWxlY3RvciI6ICIjbWVudS10b2dnbGUiDQoJfSwNCgkidHJpZ2dlciI6IHsNCgkJImNsaWNrIjogInJlc3VsdHNfcGFnZSIsDQoJCSJjbGlja19sb2NhdGlvbiI6ICJzYW1lIiwNCgkJInVwZGF0ZV9ocmVmIjogMCwNCgkJInJldHVybiI6ICJyZXN1bHRzX3BhZ2UiLA0KCQkicmV0dXJuX2xvY2F0aW9uIjogInNhbWUiLA0KCQkiZmFjZXQiOiAxLA0KCQkidHlwZSI6IDEsDQoJCSJyZWRpcmVjdF91cmwiOiAiP3M9e3BocmFzZX0iLA0KCQkiZGVsYXkiOiAzMDANCgl9LA0KICAgICJhbmltYXRpb25zIjogew0KICAgICAgICAicGMiOiB7DQogICAgICAgICAgICAic2V0dGluZ3MiOiB7DQogICAgICAgICAgICAgICAgImFuaW0iIDogImZhZGVkcm9wIiwNCiAgICAgICAgICAgICAgICAiZHVyIiAgOiAzMDANCiAgICAgICAgICAgIH0sDQogICAgICAgICAgICAicmVzdWx0cyIgOiB7DQoJCQkJImFuaW0iIDogImZhZGVkcm9wIiwNCgkJCQkiZHVyIiAgOiAzMDANCiAgICAgICAgICAgIH0sDQogICAgICAgICAgICAiaXRlbXMiIDogInZvaWRhbmltIg0KICAgICAgICB9LA0KICAgICAgICAibW9iIjogew0KICAgICAgICAgICAgInNldHRpbmdzIjogew0KICAgICAgICAgICAgICAgICJhbmltIiA6ICJmYWRlZHJvcCIsDQogICAgICAgICAgICAgICAgImR1ciIgIDogMzAwDQogICAgICAgICAgICB9LA0KICAgICAgICAgICAgInJlc3VsdHMiIDogew0KCQkJCSJhbmltIiA6ICJmYWRlZHJvcCIsDQoJCQkJImR1ciIgIDogMzAwDQogICAgICAgICAgICB9LA0KICAgICAgICAgICAgIml0ZW1zIiA6ICJ2b2lkYW5pbSINCiAgICAgICAgfQ0KICAgIH0sDQoJImF1dG9wIjogew0KCQkic3RhdGUiOiAiZGlzYWJsZWQiLA0KCQkicGhyYXNlIjogIiIsDQoJCSJjb3VudCI6IDEJfSwNCiAgICAicmVzUGFnZSI6IHsNCiAgICAgICAgInVzZUFqYXgiOiAwLA0KICAgICAgICAic2VsZWN0b3IiOiAiI21haW4iLA0KICAgICAgICAidHJpZ2dlcl90eXBlIjogMSwNCiAgICAgICAgInRyaWdnZXJfZmFjZXQiOiAxLA0KICAgICAgICAidHJpZ2dlcl9tYWduaWZpZXIiOiAwLA0KICAgICAgICAidHJpZ2dlcl9yZXR1cm4iOiAwICAgIH0sDQoJInJlc3VsdHNTbmFwVG8iOiAibGVmdCIsDQogICAgInJlc3VsdHMiOiB7DQogICAgICAgICJ3aWR0aCI6ICJhdXRvIiwNCiAgICAgICAgIndpZHRoX3RhYmxldCI6ICJhdXRvIiwNCiAgICAgICAgIndpZHRoX3Bob25lIjogImF1dG8iDQogICAgfSwNCgkic2V0dGluZ3NpbWFnZXBvcyI6ICJyaWdodCIsDQoJImNsb3NlT25Eb2NDbGljayI6IDEsDQoJIm92ZXJyaWRld3BkZWZhdWx0IjogMSwNCgkib3ZlcnJpZGVfbWV0aG9kIjogImdldCINCn0NCg==">
                                            </div>
                                            <div id="asl_hidden_data">
                                                <svg style="position:absolute" height="0" width="0">
                                                    <filter id="aslblur">
                                                        <feGaussianBlur in="SourceGraphic" stdDeviation="4" />
                                                    </filter>
                                                </svg>
                                                <svg style="position:absolute" height="0" width="0">
                                                    <filter id="no_aslblur"></filter>
                                                </svg>
                                            </div>
                                        </div>

                                        <div id='ajaxsearchliteres1'
                                            class='vertical wpdreams_asl_results asl_w asl_r asl_r_1 asl_r_1_1'>


                                            <div class="results">


                                                <div class="resdrg">
                                                </div>


                                            </div>



                                        </div>

                                        <div id='__original__ajaxsearchlitesettings1' data-id="1"
                                            class="searchsettings wpdreams_asl_settings asl_w asl_s asl_s_1">
                                            <form name='options' aria-label="Search settings form" autocomplete='off'>



                                                <input type="hidden" name="filters_changed" style="display:none;"
                                                    value="0">
                                                <input type="hidden" name="filters_initial" style="display:none;"
                                                    value="1">

                                                <div class="asl_option_inner hiddend">
                                                    <input type='hidden' name='qtranslate_lang' id='qtranslate_lang1'
                                                        value='0' />
                                                </div>



                                                <fieldset class="asl_sett_scroll">
                                                    <legend style="display: none;">Generic selectors</legend>
                                                    <div class="asl_option" tabindex="0">
                                                        <div class="asl_option_inner">
                                                            <input type="checkbox" value="exact"
                                                                aria-label="Exact matches only" name="asl_gen[]" />
                                                            <div class="asl_option_checkbox"></div>
                                                        </div>
                                                        <div class="asl_option_label">
                                                            Exact matches only </div>
                                                    </div>
                                                    <div class="asl_option" tabindex="0">
                                                        <div class="asl_option_inner">
                                                            <input type="checkbox" value="title"
                                                                aria-label="Search in title" name="asl_gen[]"
                                                                checked="checked" />
                                                            <div class="asl_option_checkbox"></div>
                                                        </div>
                                                        <div class="asl_option_label">
                                                            Search in title </div>
                                                    </div>
                                                    <div class="asl_option" tabindex="0">
                                                        <div class="asl_option_inner">
                                                            <input type="checkbox" value="content"
                                                                aria-label="Search in content" name="asl_gen[]"
                                                                checked="checked" />
                                                            <div class="asl_option_checkbox"></div>
                                                        </div>
                                                        <div class="asl_option_label">
                                                            Search in content </div>
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="excerpt"
                                                            aria-label="Search in excerpt" name="asl_gen[]"
                                                            checked="checked" />
                                                        <div class="asl_option_checkbox"></div>
                                                    </div>
                                                </fieldset>
                                                <fieldset class="asl_sett_scroll">
                                                    <legend style="display: none;">Post Type Selectors</legend>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="post"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="page"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="student_activities"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="acf-post-type"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="notice"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="what_new_happening"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="announcement"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="bwg_gallery"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="nss_photogallery"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="exam_notice"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="blog"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="library_newarrivals"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="news_letter"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                    <div class="asl_option_inner hiddend">
                                                        <input type="checkbox" value="library_notification"
                                                            aria-label="Hidden option, ignore please" name="customset[]"
                                                            checked="checked" />
                                                    </div>
                                                </fieldset>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button class="openBtn" onclick="openSearch()"><i
                                    class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="top-2">
            <div class="container-fluid">
                <div class="row main_logo">
                    <div class="col-md-12">
                        <div class="logo">
                            <a href="https://cgu-odisha.ac.in"><img
                                    src="https://cgu-odisha.ac.in/wp-content/uploads/2023/04/logo-new.png"
                                    alt="C V Raman Global University" title="C V Raman Global University" /></a>
                        </div>
                        <div class="menu-con align-to-right">
                            <div id="mega-menu-wrap-primary" class="mega-menu-wrap">
                                <div class="mega-menu-toggle">
                                    <div class="mega-toggle-blocks-left"></div>
                                    <div class="mega-toggle-blocks-center"></div>
                                    <div class="mega-toggle-blocks-right">
                                        <div class='mega-toggle-block mega-menu-toggle-animated-block mega-toggle-block-0'
                                            id='mega-toggle-block-0'><button aria-label="Toggle Menu"
                                                class="mega-toggle-animated mega-toggle-animated-slider" type="button"
                                                aria-expanded="false">
                                                <span class="mega-toggle-animated-box">
                                                    <span class="mega-toggle-animated-inner"></span>
                                                </span>
                                            </button></div>
                                    </div>
                                </div>
                                <ul id="mega-menu-primary"
                                    class="mega-menu max-mega-menu mega-menu-horizontal mega-no-js"
                                    data-event="hover_intent" data-effect="fade_up" data-effect-speed="200"
                                    data-effect-mobile="disabled" data-effect-speed-mobile="0"
                                    data-mobile-force-width="false" data-second-click="go"
                                    data-document-click="collapse" data-vertical-behaviour="standard"
                                    data-breakpoint="1200" data-unbind="true" data-mobile-state="collapse_all"
                                    data-mobile-direction="vertical" data-hover-intent-timeout="300"
                                    data-hover-intent-interval="100">
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-home mega-align-bottom-left mega-menu-flyout mega-has-icon mega-icon-left mega-hide-text mega-menu-item-21927"
                                        id="mega-menu-item-21927"><a class="dashicons-admin-home mega-menu-link"
                                            href="https://cgu-odisha.ac.in/" tabindex="0" aria-label="Home"></a></li>
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-align-bottom-left mega-menu-flyout mega-menu-item-21933"
                                        id="mega-menu-item-21933"><a class="mega-menu-link" href="#"
                                            aria-expanded="false" tabindex="0">ABOUT<span class="mega-indicator"
                                                aria-hidden="true"></span></a>
                                        <ul class="mega-sub-menu">
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21934"
                                                id="mega-menu-item-21934"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/inventing-the-future-with-learning/">Inventing
                                                    The Future With Learning</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21935"
                                                id="mega-menu-item-21935"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/our-vision-mission/">Our Vision
                                                    &#038; Mission</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21936"
                                                id="mega-menu-item-21936"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/leadership/">Leadership</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-22904"
                                                id="mega-menu-item-22904"><a target="_blank" class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/wp-content/uploads/2025/06/Profiles-of-Academic-Leadership.pdf">Academic
                                                    Leadership</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21937"
                                                id="mega-menu-item-21937"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/administrative-offices/">Administrative
                                                    Offices</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21938"
                                                id="mega-menu-item-21938"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/sustainability/">Sustainability</a>
                                            </li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21939"
                                                id="mega-menu-item-21939"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/csr-activities/">CSR Activities</a>
                                            </li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21941"
                                                id="mega-menu-item-21941"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/infrastructure-the-cgu-campus-our-campus/">Infrastructure
                                                    / The CGU Campus / Our Campus</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21942"
                                                id="mega-menu-item-21942"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/ranking-accerditation/">Ranking
                                                    &#038; Accreditation</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-22895"
                                                id="mega-menu-item-22895"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/recognition-and-approval/">Recognition
                                                    and Approval</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-22896"
                                                id="mega-menu-item-22896"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/act-and-statutes/">Act and
                                                    Statutes</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21943"
                                                id="mega-menu-item-21943"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/nirf/">NIRF</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21944"
                                                id="mega-menu-item-21944"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/news-letter/">News Letter</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-22056"
                                                id="mega-menu-item-22056"><a target="_blank" class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/wp-content/uploads/2025/05/STRATEGY-FOR-NEXT-5-YEARS-Copy.pdf">Institutional
                                                    Development Plan</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-menu-item-21946"
                                                id="mega-menu-item-21946"><a class="mega-menu-link" href="#"
                                                    aria-expanded="false">Governance<span class="mega-indicator"
                                                        aria-hidden="true"></span></a>
                                                <ul class="mega-sub-menu">
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21947"
                                                        id="mega-menu-item-21947"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/board-of-governors/">Board Of
                                                            Governors</a></li>
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21948"
                                                        id="mega-menu-item-21948"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/academic-council/">Academic
                                                            Council</a></li>
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21949"
                                                        id="mega-menu-item-21949"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/finance-committee/">Finance
                                                            committee</a></li>
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21950"
                                                        id="mega-menu-item-21950"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/managing-committee/">Managing
                                                            Committee</a></li>
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21951"
                                                        id="mega-menu-item-21951"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/senior-official/">Senior
                                                            Official</a></li>
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21952"
                                                        id="mega-menu-item-21952"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/board-of-studies/">Board of
                                                            Studies</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-align-bottom-left mega-menu-flyout mega-menu-item-21953"
                                        id="mega-menu-item-21953"><a class="mega-menu-link"
                                            href="https://cgu-odisha.ac.in/academic/" tabindex="0">ACADEMIC</a></li>
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-align-bottom-left mega-menu-flyout mega-menu-item-21954"
                                        id="mega-menu-item-21954"><a class="mega-menu-link" href="#"
                                            aria-expanded="false" tabindex="0">ADMISSION<span class="mega-indicator"
                                                aria-hidden="true"></span></a>
                                        <ul class="mega-sub-menu">
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21955"
                                                id="mega-menu-item-21955"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/admission-overview/">Admission
                                                    Overview</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21956"
                                                id="mega-menu-item-21956"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/fee-structure/">Fee Structure</a>
                                            </li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21957"
                                                id="mega-menu-item-21957"><a target="_blank" class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/wp-content/uploads/2025/06/CGET-Brochure-2025.pdf">CGET
                                                    25-26 Brochure</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21958"
                                                id="mega-menu-item-21958"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/study-loan-scholarship/">Study Loan
                                                    &#038; Scholarship</a></li>
                                        </ul>
                                    </li>
                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-align-bottom-left mega-menu-flyout mega-menu-item-21959"
                                        id="mega-menu-item-21959"><a class="mega-menu-link"
                                            href="https://cgu-odisha.ac.in/coe/" tabindex="0">COE</a></li>
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-menu-megamenu mega-menu-grid mega-align-bottom-left mega-menu-grid mega-menu-item-21960"
                                        id="mega-menu-item-21960"><a class="mega-menu-link" href="#"
                                            aria-expanded="false" tabindex="0">STUDENTS<span class="mega-indicator"
                                                aria-hidden="true"></span></a>
                                        <ul class="mega-sub-menu" role='presentation'>
                                            <li class="mega-menu-row" id="mega-menu-21960-0">
                                                <ul class="mega-sub-menu" style='--columns:12' role='presentation'>
                                                    <li class="mega-menu-column mega-menu-columns-6-of-12"
                                                        style="--columns:12; --span:6" id="mega-menu-21960-0-0">
                                                        <ul class="mega-sub-menu">
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-22333"
                                                                id="mega-menu-item-22333"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/internal-complaint-committee_icc/">Internal
                                                                    Complaint Committee(ICC)</a></li>
                                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21991"
                                                                id="mega-menu-item-21991"><a class="mega-menu-link"
                                                                    href="#">Prevention of Caste-Based Discrimination
                                                                    Committee</a></li>
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21962"
                                                                id="mega-menu-item-21962"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/student-grievance-redressal-committee/">Student
                                                                    Grievance Redressal Committee</a></li>
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21963"
                                                                id="mega-menu-item-21963"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/anti-ragging-committee/">Anti-Ragging
                                                                    Committee</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="mega-menu-column mega-menu-columns-6-of-12"
                                                        style="--columns:12; --span:6" id="mega-menu-21960-0-1">
                                                        <ul class="mega-sub-menu">
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21964"
                                                                id="mega-menu-item-21964"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/anti-ragging-squad/">Anti-Ragging
                                                                    Squad</a></li>
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21965"
                                                                id="mega-menu-item-21965"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/establishment-of-equal-opportunity-centre-and-sc-st-cell/">Establishment
                                                                    of Equal Opportunity Centre and SC/ST Cell</a></li>
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21966"
                                                                id="mega-menu-item-21966"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/nad-abc/">NAD/ABC</a>
                                                            </li>
                                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21967"
                                                                id="mega-menu-item-21967"><a class="mega-menu-link"
                                                                    href="https://cgu-odisha.ac.in/clubs/">Clubs</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-align-bottom-left mega-menu-flyout mega-menu-item-21968"
                                        id="mega-menu-item-21968"><a class="mega-menu-link"
                                            href="https://cgu-odisha.ac.in/international-relation/"
                                            tabindex="0">INTERNATIONAL RELATION</a></li>
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-align-bottom-left mega-menu-flyout mega-menu-item-21969"
                                        id="mega-menu-item-21969"><a class="mega-menu-link" href="#"
                                            aria-expanded="false" tabindex="0">EMPLOYEE<span class="mega-indicator"
                                                aria-hidden="true"></span></a>
                                        <ul class="mega-sub-menu">
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-menu-item-21970"
                                                id="mega-menu-item-21970"><a class="mega-menu-link" href="#"
                                                    aria-expanded="false">Policy<span class="mega-indicator"
                                                        aria-hidden="true"></span></a>
                                                <ul class="mega-sub-menu">
                                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-22230"
                                                        id="mega-menu-item-22230"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/wp-content/uploads/2025/04/CGU-Service-Rule-2024-Version-1.0.pdf">Service
                                                            Rules</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-align-bottom-left mega-menu-flyout mega-menu-item-21992"
                                        id="mega-menu-item-21992"><a class="mega-menu-link"
                                            href="https://cgu-odisha.ac.in/research-development/"
                                            tabindex="0">RESEARCH</a></li>
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-align-bottom-left mega-menu-flyout mega-menu-item-21972"
                                        id="mega-menu-item-21972"><a class="mega-menu-link" href="#"
                                            aria-expanded="false" tabindex="0">NAAC<span class="mega-indicator"
                                                aria-hidden="true"></span></a>
                                        <ul class="mega-sub-menu">
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21993"
                                                id="mega-menu-item-21993"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/nirf-2/">NIRF</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21977"
                                                id="mega-menu-item-21977"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/iqac/">IQAC</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21978"
                                                id="mega-menu-item-21978"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/times-of-indian-ranking/">Times of
                                                    Indian Ranking</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21979"
                                                id="mega-menu-item-21979"><a target="_blank" class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/wp-content/uploads/2024/08/Xerox-Scan_05082024161120-1.pdf">Career
                                                    360 Ranking</a></li>
                                        </ul>
                                    </li>
                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-current-menu-item mega-page_item mega-page-item-2527 mega-current_page_item mega-align-bottom-left mega-menu-flyout mega-menu-item-21973"
                                        id="mega-menu-item-21973"><a class="mega-menu-link"
                                            href="https://cgu-odisha.ac.in/contact-us/" aria-current="page"
                                            tabindex="0">Contact Us</a></li>
                                    <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-align-bottom-left mega-menu-flyout mega-menu-item-21974"
                                        id="mega-menu-item-21974"><a class="mega-menu-link" href="#"
                                            aria-expanded="false" tabindex="0">MORE<span class="mega-indicator"
                                                aria-hidden="true"></span></a>
                                        <ul class="mega-sub-menu">
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-22920"
                                                id="mega-menu-item-22920"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/bajaj-engineering-skills-training/">Bajaj
                                                    Engineering Skills Training</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21980"
                                                id="mega-menu-item-21980"><a class="mega-menu-link"
                                                    href="https://alumni.cvrgi.edu.in/">Alumni</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-menu-item-21981"
                                                id="mega-menu-item-21981"><a class="mega-menu-link" href="#"
                                                    aria-expanded="false">Mandatory Disclosure<span
                                                        class="mega-indicator" aria-hidden="true"></span></a>
                                                <ul class="mega-sub-menu">
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-22392"
                                                        id="mega-menu-item-22392"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/annual-reports/">Annual
                                                            Reports</a></li>
                                                    <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-22613"
                                                        id="mega-menu-item-22613"><a class="mega-menu-link"
                                                            href="https://cgu-odisha.ac.in/accounts/">Accounts</a></li>
                                                </ul>
                                            </li>
                                            <li class="mega-menu-item mega-menu-item-type-post_type mega-menu-item-object-page mega-menu-item-21984"
                                                id="mega-menu-item-21984"><a class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/ddu-gky/">DDU-GKY</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21985"
                                                id="mega-menu-item-21985"><a class="mega-menu-link" href="#">Information
                                                    Brochure</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21986"
                                                id="mega-menu-item-21986"><a target="_blank" class="mega-menu-link"
                                                    href="https://cgu-odisha.ac.in/wp-content/uploads/2023/05/final-UGC-proposal-for-website.pdf">CGU
                                                    at a Glance (Data submitted to UGC)</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21987"
                                                id="mega-menu-item-21987"><a class="mega-menu-link"
                                                    href="https://recruitment.cgu-odisha.ac.in/">Recruitment</a></li>
                                            <li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-21988"
                                                id="mega-menu-item-21988"><a class="mega-menu-link"
                                                    href="https://docs.google.com/forms/d/17h21_ldD4q9Apklv8jHYzUWnrm2NSN5jOWy5Aki8L_8/viewform?pli=1&#038;pli=1&#038;edit_requested=true">PCBD
                                                    at CGU</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>
    <!-- <a href="https://cgu-odisha.ac.in/Celegance/" class="blink" target="_blank"><img src="https://cgu-odisha.ac.in/wp-content/uploads/2025/02/event.png" alt="Celegance"></a> -->
    <div class="callbell">
        <a class="btn-fill btn-blue sanbg"
            href="https://api.whatsapp.com/send?phone=9040021102&text=Hi, I am Interested for Admission :)"
            target="blank" rel="noopener"><img
                src="https://cgu-odisha.ac.in/wp-content/uploads/2023/06/whatsapp.png" /></a>
    </div>

    <div class="betamessage">
        <a class="message" href="https://cgu-odisha.ac.in/websites-beta-version/" target="blank" rel="noopener"><img
                src="https://cgu-odisha.ac.in/wp-content/uploads/2023/06/beta.png" /> </a>
    </div>
    <!--<div class="celegancepage">
    <a class="inner_celegance" href="https://cgu-odisha.ac.in/Celegance" target="blank" rel="noopener">Celegance 2024</a>
</div>-->
    <div class="npf_chatbots" data-w="b7dec49e98f946a49cd59a4606d59061" style="display:none;"></div>
    <script type="text/javascript">
        var s = document.createElement("script");
        s.type = "text/javascript";
        s.async = true;
        s.src = "https://chatbot.in8.nopaperforms.com/en-gb/backend/bots/niaachtbtscpt.js/6bce4c614a1e4f4889e1f903f72488b4/b7dec49e98f946a49cd59a4606d59061";
        document.body.appendChild(s);
    </script>

    <section class="breadcrumb-banner">
        <figure>
            <img src="https://cgu-odisha.ac.in/wp-content/uploads/2023/04/All-program-banner.png" alt=""
                style="width: 100%;" />
        </figure>
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="title">Registration</h1>
                        <ul id="crumbs">
                            <li><a href="https://cgu-odisha.ac.in">HOME</a> /</li>
                            <li>New Registration</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: #ecfbff; padding-top: 15px; padding-bottom: 15px;">
        <div class="admission-banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="admission-banner-content-left">
                            <h4>Admissions Open for</h4>
                            <h1>2026-27 at C.V Raman Global University</h1>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="admission-banner-content-right">
                            <h3>ADMISSION OPEN 2026-27</h3>
                            <form method="post" id="callBack">
                                <div class="mb-3">
                                    <input type="text" class="form-control" id="applicant_name" name="applicant_name"
                                        placeholder="Enter Name" required>
                                    <small id="applicant_name_validation" class="form-text text-danger"></small>
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" id="applicant_email_id"
                                        name="applicant_email_id" placeholder="Enter Email Address" required>
                                    <small id="applicant_email_id_validation" class="form-text text-danger"></small>
                                </div>
                                <div class="mb-3">
                                    <select id="applicant_country" class="form-control" name="applicant_country">
                                        <option value="">Select Country</option>

                                        <?php
                                        $query1 = "SELECT * FROM cr_country;";
                                        $result1 = $mysqli->query($query1);
                                        if ($result1) {
                                            while ($row1 = $result1->fetch_assoc()) {
                                                ?>
                                                <option value="<?php echo $row1['id']; ?>">
                                                    <?php echo $row1['name']; ?>
                                                </option>

                                                <?php
                                            }
                                        }

                                        ?>
                                    </select>
                                    <small id="applicant_country_validation" class="form-text text-danger"></small>

                                </div>
                                <div class="mb-3">
                                    <select name="applicant_state" id="applicant_state" class="form-control">
                                    </select>
                                    <small id="applicant_state_validation" class="form-text text-danger"></small>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-3">
                                        <span class="input-group-text" id="phonecode">+00</span>
                                    </div>
                                    <div class="col-9">
                                        <input type="number" class="form-control" id="applicant_phone_no"
                                            name="applicant_phone_no" placeholder="Enter Mobile Number" required>
                                        <small id="applicant_phone_no_validation" class="form-text text-danger"></small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <select id="applicant_course" class="form-control" name="applicant_course">
                                            <option value="0">Select Course</option>


                                            <!--  -->
                                            <?php
                                            $query2 = "SELECT * FROM cr_course;";
                                            $result2 = $mysqli->query($query2);
                                            if ($result2) {
                                                while ($row2 = $result2->fetch_assoc()) {
                                                    ?>
                                                    <option value="<?php echo $row2['id']; ?>">
                                                        <?php echo $row2['name']; ?>
                                                    </option>

                                                    <?php
                                                }
                                            }

                                            ?>
                                            <!--  -->
                                        </select>
                                        <small id="applicant_course_validation" class="form-text text-danger"></small>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="course_branch" id="course_branch" class="form-control">
                                        </select>
                                        <small id="course_branch_validation" class="form-text text-danger"></small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="form-group capchanew">
                                        <div>
                                            <input type="text" class="form-control" id="captcha_input"
                                                name="captcha_input" placeholder="Enter CAPTCHA Code"
                                                style="max-width: 100%;">
                                            <small id="applicant_captcha_validation"
                                                class="form-text text-danger"></small>
                                        </div>
                                        <div class="captcha-btn-con">
                                            <i class="fa-solid fa-rotate text-warning"
                                                style="font-size:30px;cursor: pointer;margin-right:8px;"
                                                onclick="refreshCaptcha()"></i>
                                            <img id="captcha" src="generate-captcha.php" alt="CAPTCHA Image">
                                        </div>

                                    </div>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                    <label class="form-check-label" for="termsCheck">
                                        I Agree the above Terms & Conditions *
                                    </label>
                                </div>
                                <input type="submit" class="btn btn-warning w-100" name="submit" id="btnSubmitOne"
                                    value="Submit">

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <div class="container-fluid">
        <div class="row">
        </div>
    </div>


    <footer data-scroll-indicator-title="Footer">
        <div class="footer-1">
            <div class="container-fluid">

                <aside id="custom_html-2" class="widget_text widget widget_custom_html">
                    <div class="textwidget custom-html-widget">
                        <div class="row">
                            <div class="col-md-3">

                                <div class="footer-logo">

                                    <img src="https://cgu-odisha.ac.in//wp-content/uploads/2023/05/cgulogo-footer.png"
                                        alt="Footer Logo" title="">

                                </div>

                            </div>
                            <div class="col-md-9">
                                <div class="owl-carousel" id="footer_1_slide">
                                    <div class="footer-1-box e-admission"> <a class="text_href" target="_blank"
                                            href="https://admission.cgu-odisha.ac.in/Index/institute_index/ins/RAMAN">
                                            <h2>e-Admission</h2>
                                        </a> </div>
                                    <div class="footer-1-box placement"> <a class="text_href" target="_blank"
                                            href="https://cgu-odisha.ac.in//placement/">
                                            <h2>Placement</h2>
                                        </a> </div>
                                    <div class="footer-1-box e-grievance"> <a class="text_href" target="_blank"
                                            href="https://cgu-odisha.ac.in//public-grievances/">
                                            <h2>e-Grievance</h2>
                                        </a>
                                    </div>
                                    <div class="footer-1-box alumni"> <a class="text_href" target="_blank"
                                            href="https://alumni.cvrgi.edu.in/">
                                            <h2>Alumni</h2>
                                        </a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

        </div>

        <div class="footer-2">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3 col-sm-6">

                        <div class="footer-2-box">
                            <aside id="custom_html-3" class="widget_text widget widget_custom_html">
                                <div class="textwidget custom-html-widget">
                                    <h4>Navigation</h4>
                                    <ul>
                                        <li><a href="https://cgu-odisha.ac.in/inventing-the-future-with-learning/">About
                                                CGU</a></li>
                                        <li><a href="https://cgu-odisha.ac.in/our-vision-mission/">Vision & Mission</a>
                                        </li>
                                        <li><a href="https://cgu-odisha.ac.in/campus-life/">Campus Life</a></li>
                                        <li><a href="https://cgu-odisha.ac.in/fee-stucture/">Fee Structure</a></li>
                                        <li><a href="https://cgu-odisha.ac.in/program/">Courses at CGU</a></li>
                                        <li><a href="https://cgu-odisha.ac.in/ranking-accerditation/">Ranking &
                                                Accreditation</a></li>
                                    </ul>
                                </div>
                            </aside>
                        </div>

                    </div>


                    <div class="col-md-3 col-sm-6">
                        <div class="footer-2-box">
                            <aside id="custom_html-4" class="widget_text widget widget_custom_html">
                                <div class="textwidget custom-html-widget">
                                    <h4>Other Links</h4>
                                    <ul>
                                        <li><a href="https://cgu-odisha.ac.in/examination-cell/">Examination Notice</a>
                                        </li>
                                        <li><a href="https://cgu-odisha.ac.in/notice/">Notices</a></li>
                                        <li><a href="https://cgu-odisha.ac.in/CVRCEVIRTUALTOURWEB/CVRCEVIRTUALTOURWEB/">Campus
                                                Tour</a></li>
                                        <li><a href="https://recruitment.cgu-odisha.ac.in/">Recruitment</a></li>
                                    </ul>
                                </div>
                            </aside>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="footer-2-box">
                            <aside id="custom_html-5" class="widget_text widget widget_custom_html">
                                <div class="textwidget custom-html-widget">
                                    <h4>Contact Us</h4>
                                    <ul>
                                        <li><i class="fa-solid fa-location-dot"></i> Bhubaneswar - 752054</li>
                                        <li><i class="fa-solid fa-phone"></i> +91 9040272733/+91 9040272755</li>
                                        <li><i class="fa-solid fa-phone"></i> <a href="tel:+91-674-663 6555">+91-674-663
                                                6555 (Admission)</a></li>
                                        <li><i class="fa-brands fa-whatsapp"></i> <a
                                                href="https://api.whatsapp.com/send/?phone=919040021102&text=I%27m+interested+for+Admission&type=phone_number&app_absent=0"
                                                target="_blank">9040021102 (Admission)</a></li>
                                        <li><i class="fa-solid fa-envelope"></i> <a
                                                href="mailto:info@cgu-odisha.ac.in">info@cgu-odisha.ac.in</a><br>
                                            <a href="mailto:admission@cgu-odisha.ac.in">admission@cgu-odisha.ac.in</a>
                                        </li>
                                    </ul>
                                </div>
                            </aside>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="footer-2-box">
                            <aside id="custom_html-6" class="widget_text widget widget_custom_html">
                                <div class="textwidget custom-html-widget">
                                    <h4>Subscribe Newsletter</h4>
                                    <div class="footer-newsletter">
                                        <form action="">
                                            <input type="text" placeholder="Your Email">
                                            <button><i class="fa-solid fa-paper-plane"></i></button>
                                        </form>
                                    </div>
                                    <div class="footer-social-media">
                                        <h4>Connect With us</h4>
                                        <a href="https://www.facebook.com/CVRamanGlobalUniversity" title="Facebook"
                                            target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                        <a href="https://twitter.com/CguOdisha" title="Twitter" target="_blank"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="https://www.instagram.com/cgu.odisha/?__coig_restricted=1"
                                            title="Instagram" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                        <a href="https://www.youtube.com/@CGUODISHA" title="Youtube" target="_blank"><i
                                                class="fa-brands fa-youtube"></i></a>
                                        <a href="https://www.linkedin.com/company/cguodisha/" title="Youtube"
                                            target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </aside>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="footer-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">
                        <p>©
                            <script>document.write(new Date().getFullYear());</script> C. V. Raman Global University All
                            rights reserved.
                        </p>
                    </div>

                    <div class="col-md-4">
                        <p>Developed by : <a href="https://www.dzinepixel.com/">Dzinepixel Webstudios.</a></p>
                    </div>
                    <div class="col-md-4">
                        <div class="visitor-count">Visitors Count - 1435091</div>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <button id="back-to-top" title="Back to Top">
        <i class="fa-solid fa-chevron-up"></i>
    </button>
    <script>
        $(document).ready(function () {
            $('#example').DataTable({
                "ordering": false,
                "lengthChange": false

            });
        });
    </script>
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/jquery-3.6.4.min.js"></script>
    <script
        src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/cdn.datatables.net_1.13.4_js_jquery.dataTables.js"></script>
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/bootstrap.min.js"></script>
    <!--<script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/bootstrap.bundle.min.js"></script>-->
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/owl.carousel.min.js"></script>
    <!-- Menu -->
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/nav-menu.js"></script>
    <!-- Menu End -->
    <!--Page Scroller-->
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/easy-scroll-dots.js"></script>
    <!--Photo Gallery-->
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/jquery.fancybox.min.js"></script>
    <!--Page Scroller End-->
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/aos.js"></script>

    <script>
        window.onload = () => {
            const myModal = new bootstrap.Modal('#onload');
            myModal.show();
        }
    </script>
    <script src="https://cgu-odisha.ac.in/wp-content/themes/cgu-child/js/custom.js"></script>
    <script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/*"},{"not":{"href_matches":["\/wp-*.php","\/wp-admin\/*","\/wp-content\/uploads\/*","\/wp-content\/*","\/wp-content\/plugins\/*","\/wp-content\/themes\/cgu-child\/*","\/wp-content\/themes\/accesspress-parallax\/*","\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>

    <script type="text/javascript">
        document.addEventListener("contextmenu", function (e) {
            e.preventDefault();
        });
    </script>
    <script>
        const lazyloadRunObserver = () => {
            const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
            const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        let lazyloadBackground = entry.target;
                        if (lazyloadBackground) {
                            lazyloadBackground.classList.add('e-lazyloaded');
                        }
                        lazyloadBackgroundObserver.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '200px 0px 200px 0px' });
            lazyloadBackgrounds.forEach((lazyloadBackground) => {
                lazyloadBackgroundObserver.observe(lazyloadBackground);
            });
        };
        const events = [
            'DOMContentLoaded',
            'elementor/lazyload/observe',
        ];
        events.forEach((event) => {
            document.addEventListener(event, lazyloadRunObserver);
        });
    </script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/jarallax.js?ver=1.1.3"
        id="jarallax-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/jquery.scrollTo.min.js?ver=1.4.14"
        id="scrollto-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/jquery.localScroll.min.js?ver=1.3.5"
        id="jquery-localscroll-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/jquery.nav.js?ver=2.2.0"
        id="accesspress-parallax-parallax-nav-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/isotope.pkgd.js?ver=3.0.4"
        id="isotope-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/waypoint.js?ver=2.0.3"
        id="waypoint-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/jquery.easing.min.js?ver=1.3"
        id="jquery-easing-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/jquery.fitvids.js?ver=1.0"
        id="jquery-fitvid-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/nivo-lightbox.min.js?ver=1.2.0"
        id="nivo-lightbox-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/slick.js?ver=1.8.0"
        id="slick-js"></script>
    <script type="text/javascript" id="accesspress-parallax-custom-js-extra">
        /* <![CDATA[ */
        var ap_params = { "accesspress_show_pager": "true", "accesspress_show_controls": "true", "accesspress_auto_transition": "true", "accesspress_slider_transition": "false", "accesspress_slider_speed": "1000", "accesspress_slider_pause": "5000" };
        /* ]]> */
    </script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/themes/accesspress-parallax/js/custom.js?ver=1.0"
        id="accesspress-parallax-custom-js"></script>
    <script type="text/javascript" id="wd-asl-ajaxsearchlite-js-before">
        /* <![CDATA[ */
        window.ASL = typeof window.ASL !== 'undefined' ? window.ASL : {}; window.ASL.wp_rocket_exception = "DOMContentLoaded"; window.ASL.ajaxurl = "https:\/\/cgu-odisha.ac.in\/wp-admin\/admin-ajax.php"; window.ASL.backend_ajaxurl = "https:\/\/cgu-odisha.ac.in\/wp-admin\/admin-ajax.php"; window.ASL.js_scope = "jQuery"; window.ASL.asl_url = "https:\/\/cgu-odisha.ac.in\/wp-content\/plugins\/ajax-search-lite\/"; window.ASL.detect_ajax = 1; window.ASL.media_query = 4774; window.ASL.version = 4774; window.ASL.pageHTML = ""; window.ASL.additional_scripts = []; window.ASL.script_async_load = false; window.ASL.init_only_in_viewport = true; window.ASL.font_url = "https:\/\/cgu-odisha.ac.in\/wp-content\/plugins\/ajax-search-lite\/css\/fonts\/icons2.woff2"; window.ASL.highlight = { "enabled": false, "data": [] }; window.ASL.analytics = { "method": 0, "tracking_id": "", "string": "?ajax_search={asl_term}", "event": { "focus": { "active": true, "action": "focus", "category": "ASL", "label": "Input focus", "value": "1" }, "search_start": { "active": false, "action": "search_start", "category": "ASL", "label": "Phrase: {phrase}", "value": "1" }, "search_end": { "active": true, "action": "search_end", "category": "ASL", "label": "{phrase} | {results_count}", "value": "1" }, "magnifier": { "active": true, "action": "magnifier", "category": "ASL", "label": "Magnifier clicked", "value": "1" }, "return": { "active": true, "action": "return", "category": "ASL", "label": "Return button pressed", "value": "1" }, "facet_change": { "active": false, "action": "facet_change", "category": "ASL", "label": "{option_label} | {option_value}", "value": "1" }, "result_click": { "active": true, "action": "result_click", "category": "ASL", "label": "{result_title} | {result_url}", "value": "1" } } };
        window.ASL_INSTANCES = []; window.ASL_INSTANCES[1] = { "homeurl": "https:\/\/cgu-odisha.ac.in\/", "resultstype": "vertical", "resultsposition": "hover", "itemscount": 4, "charcount": 0, "highlight": 0, "highlightwholewords": 1, "singleHighlight": 0, "scrollToResults": { "enabled": 0, "offset": 0 }, "resultareaclickable": 1, "autocomplete": { "enabled": 1, "lang": "en", "trigger_charcount": 0 }, "mobile": { "menu_selector": "#menu-toggle" }, "trigger": { "click": "results_page", "click_location": "same", "update_href": 0, "return": "results_page", "return_location": "same", "facet": 1, "type": 1, "redirect_url": "?s={phrase}", "delay": 300 }, "animations": { "pc": { "settings": { "anim": "fadedrop", "dur": 300 }, "results": { "anim": "fadedrop", "dur": 300 }, "items": "voidanim" }, "mob": { "settings": { "anim": "fadedrop", "dur": 300 }, "results": { "anim": "fadedrop", "dur": 300 }, "items": "voidanim" } }, "autop": { "state": "disabled", "phrase": "", "count": 1 }, "resPage": { "useAjax": 0, "selector": "#main", "trigger_type": 1, "trigger_facet": 1, "trigger_magnifier": 0, "trigger_return": 0 }, "resultsSnapTo": "left", "results": { "width": "auto", "width_tablet": "auto", "width_phone": "auto" }, "settingsimagepos": "right", "closeOnDocClick": 1, "overridewpdefault": 1, "override_method": "get" };
        /* ]]> */
    </script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/ajax-search-lite/js/min/plugin/merged/asl.min.js?ver=4774"
        id="wd-asl-ajaxsearchlite-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/js/webpack.runtime.min.js?ver=3.30.0"
        id="elementor-webpack-runtime-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/js/frontend-modules.min.js?ver=3.30.0"
        id="elementor-frontend-modules-js"></script>
    <script type="text/javascript" src="https://cgu-odisha.ac.in/wp-includes/js/jquery/ui/core.min.js?ver=1.13.3"
        id="jquery-ui-core-js"></script>
    <script type="text/javascript" id="elementor-frontend-js-before">
        /* <![CDATA[ */
        var elementorFrontendConfig = { "environmentMode": { "edit": false, "wpPreview": false, "isScriptDebug": false }, "i18n": { "shareOnFacebook": "Share on Facebook", "shareOnTwitter": "Share on Twitter", "pinIt": "Pin it", "download": "Download", "downloadImage": "Download image", "fullscreen": "Fullscreen", "zoom": "Zoom", "share": "Share", "playVideo": "Play Video", "previous": "Previous", "next": "Next", "close": "Close", "a11yCarouselPrevSlideMessage": "Previous slide", "a11yCarouselNextSlideMessage": "Next slide", "a11yCarouselFirstSlideMessage": "This is the first slide", "a11yCarouselLastSlideMessage": "This is the last slide", "a11yCarouselPaginationBulletMessage": "Go to slide" }, "is_rtl": false, "breakpoints": { "xs": 0, "sm": 480, "md": 768, "lg": 1025, "xl": 1440, "xxl": 1600 }, "responsive": { "breakpoints": { "mobile": { "label": "Mobile Portrait", "value": 767, "default_value": 767, "direction": "max", "is_enabled": true }, "mobile_extra": { "label": "Mobile Landscape", "value": 880, "default_value": 880, "direction": "max", "is_enabled": false }, "tablet": { "label": "Tablet Portrait", "value": 1024, "default_value": 1024, "direction": "max", "is_enabled": true }, "tablet_extra": { "label": "Tablet Landscape", "value": 1200, "default_value": 1200, "direction": "max", "is_enabled": false }, "laptop": { "label": "Laptop", "value": 1366, "default_value": 1366, "direction": "max", "is_enabled": false }, "widescreen": { "label": "Widescreen", "value": 2400, "default_value": 2400, "direction": "min", "is_enabled": false } }, "hasCustomBreakpoints": false }, "version": "3.30.0", "is_static": false, "experimentalFeatures": { "additional_custom_breakpoints": true, "home_screen": true, "global_classes_should_enforce_capabilities": true, "cloud-library": true, "e_opt_in_v4_page": true }, "urls": { "assets": "https:\/\/cgu-odisha.ac.in\/wp-content\/plugins\/elementor\/assets\/", "ajaxurl": "https:\/\/cgu-odisha.ac.in\/wp-admin\/admin-ajax.php", "uploadUrl": "https:\/\/cgu-odisha.ac.in\/wp-content\/uploads" }, "nonces": { "floatingButtonsClickTracking": "895db25068" }, "swiperClass": "swiper", "settings": { "page": [], "editorPreferences": [] }, "kit": { "active_breakpoints": ["viewport_mobile", "viewport_tablet"], "global_image_lightbox": "yes", "lightbox_enable_counter": "yes", "lightbox_enable_fullscreen": "yes", "lightbox_enable_zoom": "yes", "lightbox_enable_share": "yes", "lightbox_title_src": "title", "lightbox_description_src": "description" }, "post": { "id": 2527, "title": "Contact%20Us%20%E2%80%93%20C%20V%20Raman%20Global%20University", "excerpt": "", "featuredImage": "https:\/\/cgu-odisha.ac.in\/wp-content\/uploads\/2023\/04\/All-program-banner-1024x217.png" } };
        /* ]]> */
    </script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/elementor/assets/js/frontend.min.js?ver=3.30.0"
        id="elementor-frontend-js"></script>
    <script type="text/javascript" src="https://cgu-odisha.ac.in/wp-includes/js/hoverIntent.min.js?ver=1.10.2"
        id="hoverIntent-js"></script>
    <script type="text/javascript"
        src="https://cgu-odisha.ac.in/wp-content/plugins/megamenu/js/maxmegamenu.js?ver=3.6.1"
        id="megamenu-js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="js/callback.js"></script>
</body>

</html>