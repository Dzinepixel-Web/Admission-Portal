<?php

session_start();
if (!isset($_SESSION['user_unid'])) {
    header('location: student-login.php');
}
require 'dashboard/connection.php';
$check_query = "SELECT * FROM student_admission_form WHERE email_address = ? AND id = ?";
$stmt = mysqli_prepare($mysqli, $check_query);

if ($stmt) {
    // Bind parameters correctly
    mysqli_stmt_bind_param($stmt, "si", $_SESSION['user_email'], $_SESSION['user_unid']); // 's' for string, 'i' for integer
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && $result->num_rows > 0) {
        $user_data = mysqli_fetch_assoc($result);
        // print_r($user_data);
    } else {
        echo "No user found.";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Query preparation failed: " . mysqli_error($mysqli);
}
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

    <title>Contact Us &#8211; C V Raman Global University</title>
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
<!-- <script src="https://nmiet.ac.in/dashboard/assets/js/sweetalerts.init.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<style>
    section.career {
        padding: 60px 0;
        position: relative;
        background: #eeeeeef2;
    }

    section.career form {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 5px 0 #d4d4d4;
        position: relative;
    }

    .step-container {
        text-align: center;
        width: 100%;
    }


    .step-line {
        position: absolute;
        top: 16px;
        left: 50px;
        height: calc(100% - 100px);
        height: 100%;
        background-color: #007bff;
        z-index: -1;
    }

    #multi-step-form {
        overflow-x: hidden;
    }

    .step-btn {
        background: #ffffff;
        padding: 5px 15px;
        border-radius: 5px;
        border: 2px solid #094ba2;
        margin-bottom: 60px;
    }

    .progress {
        --bs-progress-bg: #cfcfcf;

    }

    /* Hide all steps by default */
    #multi-step-form .step {
        display: none;
    }

    /* Show only the first step initially */
    #multi-step-form .step-1 {
        display: block;
    }

    .step-btn.active {
        background: #094ba2;
        color: #fff;
    }

    .form-control {
        border-color: #adadad;
    }

    .form-group {
        margin-bottom: 10px;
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
                            <li>Registration</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

<section class="career">
    <div class="container mt-4">
        <div class="row justify-content-end">
            <div class="col-md-2 mb-3">
                <a href="logout-user.php" class="btn btn-sm btn-danger w-100">Logout</a>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-md-2 position-relative">
                <div class="progress" style="width: 5px; height: 230px; margin: auto;">
                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="step-container position-absolute top-0 start-0">
                    <div class="step-btn active" onclick="displayStep(1)" id="left-click-one">Fill Form</div>
                    <div class="step-btn" onclick="displayStep(2)" id="left-click-two">Pay the Amount</div>
                    <div class="step-btn" onclick="displayStep(3)" id="left-click-three">Check and Confirm</div>
                    <div class="step-btn" onclick="displayStep(4)">Finish</div>
                </div>
            </div> -->
            <div class="col-lg-12">


                <form id="multi-step-form" method="post">
                    <input readonly="" type="hidden" id="applicant_insert_id" name="applicant_insert_id"
                        class="form-control" value="<?php echo $user_data['id'] ?? ''; ?>">
                    <div class="step step-1">
                        <!-- Step 1 form fields here -->
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-personal-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-personal" type="button" role="tab"
                                    aria-controls="pills-personal" aria-selected="true">Personal Information</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-parents-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-parents" type="button" role="tab"
                                    aria-controls="pills-parents" aria-selected="false">Parent's
                                    Information</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-address-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-address" type="button" role="tab"
                                    aria-controls="pills-address" aria-selected="false">Address</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-education-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-education" type="button" role="tab"
                                    aria-controls="pills-education" aria-selected="false">Educational
                                    Qualification</button>
                            </li>

                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-personal" role="tabpanel"
                                aria-labelledby="pills-personal-tab">
                                <div class="  mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="-title   text-white">1. Program Details </h5>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3 ">
                                            <label for="">Select Course <span class="text-danger"> * </span> </label>
                                            <select id="prospectus_course" name="prospectus_course"
                                                class="form-control">
                                                <option value="" disabled=""> Select Course </option>

                                                <?php
                                                $query1 = "SELECT * FROM cr_course;";
                                                $result1 = $mysqli->query($query1);
                                                if ($result1) {
                                                    while ($row1 = $result1->fetch_assoc()) {
                                                        ?>

                                                        <option value="<?php echo $row1['id']; ?>" <?php echo ($user_data['course_id'] == $row1['id']) ? 'selected' : ''; ?>>
                                                            <?php echo $row1['name']; ?>
                                                        </option>

                                                        <?php
                                                    }
                                                }

                                                ?>


                                            </select>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3">
                                            <label for="">Program Type <span class="text-danger">*</span> </label>

                                            <select name="prospectus_program_type" id="prospectus_program_type"
                                                class="form-control">
                                                <option value="">Select Program</option>


                                                <?php
                                                $query2 = "SELECT * FROM cr_branch WHERE status=1 and course_id = " . $user_data['course_id'];
                                                $result2 = $mysqli->query($query2);
                                                if ($result2) {
                                                    print_r($result2);
                                                    while ($row2 = $result2->fetch_assoc()) {
                                                        ?>
                                                        <option value="<?php echo $row2['id']; ?>" <?php echo ($user_data['program_type'] == $row2['id']) ? 'selected' : ''; ?>>
                                                            <?php echo $row2['name']; ?>
                                                        </option>

                                                        <?php
                                                    }
                                                }

                                                ?>

                                            </select>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3">
                                            <label for="">Session <span class="text-danger">*</span> </label>
                                            <input readonly="" id="prospectus_session" name="prospectus_session"
                                                class="form-control" value="2025-2029" placeholder="">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-3">
                                            <!-- <label for="">Amount <span class="text-danger">*</span></label>
                                            <input readonly="" id="prospectus_amount" name="prospectus_amount"
                                                class="form-control"
                                                value="<?php //echo $user_data['course_amount'] ?? ''; ?>" placeholder=""> -->
                                        </div>


                                    </div>
                                </div>
                                <div class=" mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">2. Personal Details
                                            </h5>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="">First Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_first_name" name="prospectus_first_name"
                                                class="form-control" placeholder="Enter First Name" type="text"
                                                value="<?php echo $user_data['first_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Middle Name</label>
                                            <input id="prospectus_middle_name" name="prospectus_middle_name"
                                                class="form-control" placeholder="Enter Middle Name" type="text"
                                                value="<?php echo $user_data['middle_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Last Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_last_name" name="prospectus_last_name"
                                                class="form-control" placeholder="Enter Last Name" type="text"
                                                value="<?php echo $user_data['last_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Email Address <span class="text-danger">*</span></label>
                                            <input id="prospectus_emailid" name="prospectus_emailid"
                                                class="form-control" placeholder="Enter Email" type="email"
                                                value="<?php echo $user_data['email_address'] ?? ''; ?>">
                                            <small class="form-text text-muted">We'll never share your email with
                                                anyone
                                                else.</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Phone Number <span class="text-danger">*</span></label>
                                            <input id="prospectus_phone" name="prospectus_phone"
                                                onkeyup="check_number(this.value)" class="form-control"
                                                placeholder="Enter Phone Number" type="text" maxlength="10"
                                                minlength="10" value="<?php echo $user_data['phone_number'] ?? ''; ?>">
                                            <small id="prospectus_phone_err" class="form-text text-muted text-success">
                                            </small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Upload Photo</label>
                                            <input type="hidden" id="prospectus_photo_old" name="prospectus_photo_old"
                                                value="<?php echo $user_data['upload_photo'] ?? ''; ?>">
                                            <input type="file" id="prospectus_photo" name="prospectus_photo"
                                                class="form-control">
                                            <small class="form-text text-muted">Only .jpg/.png/.jpeg are
                                                allowed and Less then 1mb.</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Upload Signature</label>
                                            <input type="hidden" id="prospectus_signature_old"
                                                name="prospectus_signature_old"
                                                value="<?php echo $user_data['upload_signature'] ?? ''; ?>">
                                            <input type="file" id="prospectus_signature" name="prospectus_signature"
                                                class="form-control" value="">
                                            <small class="form-text text-muted">Only .jpg/.png/.jpeg are
                                                allowed and Less then 100kb.</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Gender <span class="text-danger">*</span></label>
                                            <select id="prospectus_gender" name="prospectus_gender"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_gender'] == '') ? 'selected' : ''; ?>>Gender</option>
                                                <option value="Male" <?php echo ($user_data['select_gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo ($user_data['select_gender'] == 'Female') ? 'selected' : ''; ?>>Female
                                                </option>
                                                <option value="Other" <?php echo ($user_data['select_gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Date Of Birth <span class="text-danger">*</span></label>
                                            <input id="prospectus_dob" name="prospectus_dob" class="form-control"
                                                placeholder="Enter DOB" type="date"
                                                value="<?php echo $user_data['date_of_birth'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Aadhaar No <span class="text-danger">*</span></label>
                                            <input id="prospectus_aadhaar" name="prospectus_aadhaar"
                                                class="form-control" placeholder="Enter Aadhaar No" type="number"
                                                value="<?php echo $user_data['aadhaar_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Religion <span class="text-danger">*</span></label>
                                            <select id="prospectus_religion" name="prospectus_religion"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_religion'] == '') ? 'selected' : ''; ?>>Religion</option>
                                                <option value="Hindu" <?php echo ($user_data['select_religion'] == 'Hindu') ? 'selected' : ''; ?>>Hindu
                                                </option>
                                                <option value="Muslim" <?php echo ($user_data['select_religion'] == 'Muslim') ? 'selected' : ''; ?>>
                                                    Muslim</option>
                                                <option value="Jain" <?php echo ($user_data['select_religion'] == 'Jain') ? 'selected' : ''; ?>>Jain</option>
                                                <option value="Christian" <?php echo ($user_data['select_religion'] == 'Christian') ? 'selected' : ''; ?>>
                                                    Christian</option>
                                                <option value="Sikh" <?php echo ($user_data['select_religion'] == 'Sikh') ? 'selected' : ''; ?>>Sikh</option>
                                                <option value="Buddhism" <?php echo ($user_data['select_religion'] == 'Buddhism') ? 'selected' : ''; ?>>
                                                    Buddhism</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Category <span class="text-danger">*</span></label>
                                            <select id="prospectus_category" name="prospectus_category"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_category'] == '') ? 'selected' : ''; ?>>Caste Category</option>
                                                <option value="General" <?php echo ($user_data['select_category'] == 'General') ? 'selected' : ''; ?>>
                                                    General</option>
                                                <option value="OBC" <?php echo ($user_data['select_category'] == 'OBC') ? 'selected' : ''; ?>>OBC</option>
                                                <option value="SC/ST" <?php echo ($user_data['select_category'] == 'SC/ST') ? 'selected' : ''; ?>>SC/ST
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Belongs to PH <span
                                                    class="text-danger">*</span></label>
                                            <select id="prospectus_ph" name="prospectus_ph" class="form-control">
                                                <option value="" <?php echo ($user_data['select_belongs_to_ph'] == '') ? 'selected' : ''; ?>>Select</option>
                                                <option value="No" <?php echo ($user_data['select_belongs_to_ph'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                <option value="Yes" <?php echo ($user_data['select_belongs_to_ph'] == 'Yes') ? 'selected' : ''; ?>>
                                                    Yes</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Select Nationality <span class="text-danger">*</span></label>
                                            <select id="prospectus_nationality" name="prospectus_nationality"
                                                class="form-control">
                                                <option value="" <?php echo ($user_data['select_nationality'] == '') ? 'selected' : ''; ?>>Nationality</option>
                                                <option value="Indian" <?php echo ($user_data['select_nationality'] == 'Indian') ? 'selected' : ''; ?>>
                                                    Indian</option>
                                                <option value="Other" <?php echo ($user_data['select_nationality'] == 'Other') ? 'selected' : ''; ?>>
                                                    Other</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Referred By</label>
                                            <input type="text" id="revert_by" name="revert_by"
                                                placeholder="Counselor Name" class="form-control"
                                                value="<?php echo $user_data['refered_by'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Blood Group <span class="text-danger">*</span></label>

                                            <select id="blood_group" name="blood_group" class="form-control">
                                                <option value="" <?php echo ($user_data['blood_group'] == '') ? 'selected' : ''; ?>>Select Blood Group</option>
                                                <option value="A+" <?php echo ($user_data['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                                                <option value="A-" <?php echo ($user_data['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                                <option value="B+" <?php echo ($user_data['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                                <option value="B-" <?php echo ($user_data['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                                <option value="O+" <?php echo ($user_data['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                                                <option value="O-" <?php echo ($user_data['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                                                <option value="AB+" <?php echo ($user_data['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                                                <option value="AB-" <?php echo ($user_data['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                                            </select>
                                            </select>
                                        </div>

                                    </div>
                                    <button type="button" class="btn btn-primary" id="save_next_1">Save Next</button>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-parents" role="tabpanel"
                                aria-labelledby="pills-parents-tab">
                                <div class="  mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">3. Parents Details </h5>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Father's Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_fathers_name" name="prospectus_fathers_name"
                                                class="form-control" placeholder="Father's Name" type="text"
                                                value="<?php echo $user_data['father_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Father's Profession <span class="text-danger">*</span></label>
                                            <input id="prospectus_father_profession" name="prospectus_father_profession"
                                                class="form-control" placeholder="Father's Profession" type="text"
                                                value="<?php echo $user_data['father_profession'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Father's Phone No. <span class="text-danger">*</span></label>
                                            <input id="prospectus_father_mobile" name="prospectus_father_mobile"
                                                class="form-control" placeholder="Father's Phone No." type="text"
                                                value="<?php echo $user_data['father_phone_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's DOB </label>
                                            <input id="prospectus_father_dob" name="prospectus_father_dob"
                                                class="form-control" placeholder="Father's Name" type="date"
                                                value="<?php echo $user_data['father_dob'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's Aadhaar No. <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_father_aadhaar" name="prospectus_father_aadhaar"
                                                class="form-control" placeholder="Father's Aadhar No" type="number"
                                                value="<?php echo $user_data['father_aadhaar_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's Annual Income <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_father_income" name="prospectus_father_income"
                                                class="form-control" placeholder="Father's Annual Income" type="number"
                                                value="<?php echo $user_data['father_annual_income'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Father's Mail Id </label>
                                            <input id="prospectus_father_mail" name="prospectus_father_mail"
                                                class="form-control" placeholder="Father's Mail Id" type="email"
                                                value="<?php echo $user_data['father_mail_id'] ?? ''; ?>">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="">Mother's Name <span class="text-danger">*</span></label>
                                            <input id="prospectus_mother_name" name="prospectus_mother_name"
                                                class="form-control" placeholder="Mother's Name" type="text"
                                                value="<?php echo $user_data['mother_name'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Mother's Profession <span class="text-danger">*</span></label>
                                            <input id="prospectus_mother_profession" name="prospectus_mother_profession"
                                                class="form-control" placeholder="Mother's Profession" type="text"
                                                value="<?php echo $user_data['mother_profession'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Mother's Phone No. <span class="text-danger">*</span></label>
                                            <input id="prospectus_Mother_mobile" name="prospectus_Mother_mobile"
                                                class="form-control" placeholder="Mother's Phone No." type="text"
                                                value="<?php echo $user_data['mother_phone_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's DOB </label>
                                            <input id="prospectus_mother_dob" name="prospectus_mother_dob"
                                                class="form-control" placeholder="Mother's Name" type="date"
                                                value="<?php echo $user_data['mother_dob'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's Aadhaar No. <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_mother_aadhaar" name="prospectus_mother_aadhaar"
                                                class="form-control" placeholder="Mother's Aadhar No" type="number"
                                                value="<?php echo $user_data['mother_aadhaar_no'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's Annual Income <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_mother_income" name="prospectus_mother_income"
                                                class="form-control" placeholder="Mother's Annual Income" type="number"
                                                value="<?php echo $user_data['mother_annual_income'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Mother's Mail Id </label>
                                            <input id="prospectus_mother_mail" name="prospectus_mother_mail"
                                                class="form-control" placeholder="Mother's Mail Id" type="email"
                                                value="<?php echo $user_data['mother_mail_id'] ?? ''; ?>">
                                        </div>

                                        <!-- <div class="form-group col-md-4" id="vaild_otp" style="display: none">
                                        <label for="">OTP <span class="text-danger">*</span></label>
                                        <input  id="prospectus_otp" name="prospectus_otp"
                                            class="form-control" placeholder="Enter 6 Digit OTP" type="number"
                                            maxlength="6" minlength="6">
                                        <small id="prospectus_otp_err" class="form-text text-muted color-orange">Please
                                            Enter Your OTP.</small>
                                    </div> -->


                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_next_2">Save Next</button>
                            </div>
                            <div class="tab-pane fade" id="pills-address" role="tabpanel"
                                aria-labelledby="pills-address-tab">
                                <div class="mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">4. Permanent Address </h5>
                                        </div>

                                        <!-- <div class="form-group col-md-3"> -->
                                        <!-- <label for=""> C/O <span class="text-danger">*</span></label> -->
                                        <input type="hidden" id="prospectus_co" name="prospectus_co"
                                            class="form-control" value="<?php echo $user_data['per_c_o'] ?? ''; ?>">
                                        <!-- </div> -->
                                        <div class="form-group col-md-3">
                                            <label for="">Postal Code <span class="text-danger">*</span></label>
                                            <input onblur="fetchLocation()" maxlength="6" id="prospectus_postal_code"
                                                name="prospectus_postal_code" class="form-control"
                                                placeholder="Enter Postal Code" type="text"
                                                value="<?php echo $user_data['per_postal_code'] ?? ''; ?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for=""> City <span class="text-danger">*</span></label>
                                            <!-- <input id="prospectus_city" name="prospectus_city" class="form-control"
                                                value="<?php // echo $user_data['per_city'] ?? ''; ?>"> -->

                                            <select id="prospectus_city" name="prospectus_city" class="form-control"
                                                required="">
                                                <option value="<?php echo $user_data['per_city'] ?? ''; ?>">
                                                    <?php echo $user_data['per_city'] ?? 'Select City'; ?>
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Locality/Street Name <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_locality" name="prospectus_locality"
                                                class="form-control"
                                                value="<?php echo $user_data['per_locality'] ?? ''; ?>" type="text">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> District</label>
                                            <input readonly="" id="prospectus_dist"
                                                value="<?php echo $user_data['per_district'] ?? ''; ?>"
                                                class="form-control" name="prospectus_dist">

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> State <span class="text-danger">*</span></label>
                                            <input readonly="" id="prospectus_state"
                                                value="<?php echo $user_data['per_state'] ?? ''; ?>"
                                                class="form-control" name="prospectus_state">

                                        </div>

                                        <div class="form-group col-md-8">
                                            <label for="">Address <span class="text-danger">*</span></label>
                                            <textarea id="prospectus_address" name="prospectus_address"
                                                class="form-control"
                                                placeholder="Enter Your Address"><?php echo $user_data['per_address'] ?? ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">5. Present Address </h5>
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <input type="checkbox" name="same_as_address" id="same_as_address"> <span
                                                style="color:#3d3c3fe8;"><b>Same
                                                    as Permanent Address </b></span>
                                        </div>

                                        <!-- <div class="form-group col-md-3"> -->
                                        <!-- <label for=""> C/O <span class="text-danger">*</span></label> -->
                                        <input type="hidden" id="prospectus_per_co" name="prospectus_per_co"
                                            class="form-control" value="">
                                        <!-- </div> -->
                                        <div class="form-group col-md-3">
                                            <label for="">Postal Code <span class="text-danger">*</span></label>
                                            <input onblur="fetchLocation2()" maxlength="6"
                                                id="prospectusper_postal_code" name="prospectusper_postal_code"
                                                class="form-control" placeholder="Enter Postal Code" type="text"
                                                value="<?php echo $user_data['pre_postal_code'] ?? ''; ?>">

                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for=""> City <span class="text-danger">*</span></label>
                                            <!-- <input id="prospectus_per_city" name="prospectus_per_city"
                                                class="form-control" value="<?php //echo $user_data['pre_city'] ?? ''; ?>"> -->
                                            <select id="prospectus_per_city" name="prospectus_per_city"
                                                class="form-control" required="">
                                                <option value="<?php echo $user_data['pre_city'] ?? ''; ?>">
                                                    <?php echo $user_data['pre_city'] ?? 'Select City'; ?>
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="">Locality/Street Name <span
                                                    class="text-danger">*</span></label>
                                            <input id="prospectus_per_locality" name="prospectus_per_locality"
                                                class="form-control"
                                                value="<?php echo $user_data['pre_locality'] ?? ''; ?>" type="text">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> District</label>
                                            <input readonly="" id="prospectus_per_dist"
                                                value="<?php echo $user_data['pre_district'] ?? ''; ?>"
                                                class="form-control" name="prospectus_per_dist">

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for=""> State <span class="text-danger">*</span></label>
                                            <input readonly="" id="prospectus_per_state"
                                                value="<?php echo $user_data['pre_state'] ?? ''; ?>"
                                                class="form-control" name="prospectus_per_state">

                                        </div>

                                        <div class="form-group col-md-8">
                                            <label for="">Address <span class="text-danger">*</span></label>
                                            <textarea id="prospectus_per_address" name="prospectus_per_address"
                                                class="form-control"
                                                placeholder="Enter Your Address"><?php echo $user_data['pre_address'] ?? ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary" id="save_next_3">Save Next</button>
                            </div>
                            <div class="tab-pane fade" id="pills-education" role="tabpanel"
                                aria-labelledby="pills-education-tab">
                                <div class="mb-3">
                                    <div class="row">
                                        <div class=" bg-dark p-2 mb-4">
                                            <h5 class="card-title   text-white">6. Educational Qualification </h5>
                                        </div>


                                        <div class="col-sm-12 mt-4">
                                            <button type="button" class="btn btn-success btn-sm mb-3"
                                                id="add_more_education">Add More Education</button>
                                            <div class="table-responsive table-card">
                                                <table
                                                    class="table table-striped table-bordered border-secondary table-hover rounded-2">
                                                    <thead class="table-secondary">
                                                        <tr>
                                                            <th scope="col">Name Of the Examination</th>
                                                            <th scope="col">Year of Passing</th>
                                                            <th scope="col">Board/University</th>
                                                            <th scope="col">Secured Mark</th>
                                                            <th scope="col">Maximum Mark</th>
                                                            <th scope="col">Percentage (%)</th>
                                                            <th scope="col">Upload</th>
                                                            <th scope="col">#</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="education_body">
                                                        <?php
                                                        $usr_id = $user_data['id'];
                                                        $query = "SELECT * FROM user_education WHERE applicant_id = $usr_id";
                                                        $result = $mysqli->query($query);

                                                        if ($result && $result->num_rows > 0) {
                                                            $i = 0;
                                                            while ($dataed = $result->fetch_assoc()) {
                                                                ?>
                                                                <tr>
                                                                    <td><input name="education[<?= $i ?>][name]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['exam_name']); ?>"
                                                                            type="text" readonly></td>
                                                                    <td><input name="education[<?= $i ?>][year]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['year_of_passing']); ?>"
                                                                            placeholder="0000" type="number" required></td>
                                                                    <td><input name="education[<?= $i ?>][board]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['board_university']); ?>"
                                                                            placeholder="Board" type="text" required></td>
                                                                    <td><input name="education[<?= $i ?>][secured_mark]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['secured_mark']); ?>"
                                                                            placeholder="000" type="number" required></td>
                                                                    <td><input name="education[<?= $i ?>][max_mark]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['max_mark']); ?>"
                                                                            placeholder="000" type="number" required></td>
                                                                    <td><input name="education[<?= $i ?>][percentage]"
                                                                            class="form-control"
                                                                            value="<?= htmlspecialchars($dataed['percentage']); ?>"
                                                                            placeholder="00.00" type="number" required></td>
                                                                    <td><input class="form-control"
                                                                            name="education[<?= $i ?>][document]" type="file"
                                                                            required></td>
                                                                    <td></td>
                                                                </tr>
                                                                <?php
                                                                $i++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td><input name="education[0][name]" class="form-control"
                                                                        value="10th" type="text" readonly></td>
                                                                <td><input name="education[0][year]" class="form-control"
                                                                        placeholder="0000" type="number" required></td>
                                                                <td><input name="education[0][board]" class="form-control"
                                                                        placeholder="Board" type="text" required></td>
                                                                <td><input name="education[0][secured_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[0][max_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[0][percentage]"
                                                                        class="form-control" placeholder="00.00"
                                                                        type="number" required></td>
                                                                <td><input class="form-control"
                                                                        name="education[0][document]" type="file" required>
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td><input name="education[1][name]" class="form-control"
                                                                        value="12th" type="text" readonly></td>
                                                                <td><input name="education[1][year]" class="form-control"
                                                                        placeholder="0000" type="number" required></td>
                                                                <td><input name="education[1][board]" class="form-control"
                                                                        placeholder="Board" type="text" required></td>
                                                                <td><input name="education[1][secured_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[1][max_mark]"
                                                                        class="form-control" placeholder="000" type="number"
                                                                        required></td>
                                                                <td><input name="education[1][percentage]"
                                                                        class="form-control" placeholder="00.00"
                                                                        type="number" required></td>
                                                                <td><input class="form-control"
                                                                        name="education[1][document]" type="file" required>
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button type="button" class="btn btn-primary"
                                                id="save_next_4">Submit</button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="step step-2">
                        <!-- Step 2 form fields here -->
                        <h3>Step 2</h3>
                        <div class="mb-3">
                            <label for="payAmount" class="form-label">Amount:</label>
                            <input type="text" class="form-control" id="payAmount" name="payAmount" value="1000">
                        </div>
                        <button type="button" class="btn btn-secondary prev-step">Previous</button>
                        <button id="PayNow" class="btn btn-primary next-step">Next</button>
                    </div>

                    <div class="step step-3">
                        <!-- Step 3 form fields here -->
                        <h3>Check and Confirm</h3>
                        <p>Check & press pay</p>
                        <div class="mb-3">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="">Transaction ID</label>
                                    <input id="txnid" class="form-control" name="txnid" placeholder="" readonly="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Prospectus Amount</label>
                                    <input class="form-control" id="amount_payment" name="amount_payment" readonly="">
                                    <small class="form-text color-orange">Please Pay this amount For
                                        submit this
                                        Form.</small>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="">Name</label>
                                    <input id="name_payment" class="form-control" name="name_payment" placeholder=""
                                        readonly="">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="">Email ID</label>
                                    <input id="email_payment" class="form-control" name="email_payment" value=""
                                        placeholder="" readonly="">
                                </div>

                                <!-- <div class="form-group col-md-6">
                                    <label for="">Father's Name</label>
                                    <input id="fathet_name_payment" class="form-control" name="fathet_name_payment"
                                        value="" placeholder="" readonly="">
                                </div> -->

                                <!-- <div class="form-group col-md-6">
                                    <label for="">Course</label>
                                    <input id="payment_course" class="form-control" name="payment_course" value=""
                                        placeholder="" readonly="">
                                </div> -->

                                <!-- <div class="form-group col-md-6">
                                    <label for="">Session</label>

                                    <input id="payment_session" class="form-control" name="payment_session" value=""
                                        placeholder="" readonly="">
                                </div> -->

                                <div class="form-group col-md-6">
                                    <label for="">Phone No</label>
                                    <input id="payment_phone" class="form-control" name="payment_phone" value=""
                                        placeholder="" readonly="">
                                </div>



                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary prev-step" id="save_next_back">Previous</button>
                        <button type="button" class="btn btn-success" id="save_next_final">Submit</button>
                    </div>
                    <!-- <div class="step step-4">
                        <h3>Step 4</h3>
                        <div class="mb-3">
                            <label for="field3" class="form-label">Field 3:</label>
                            <input type="text" class="form-control" id="field3" name="field3">
                        </div>
                       
                    </div> -->
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Modal Confirmation -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Registration Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <table class="table">
                    <thead>
                        <tr class="table-dark">
                            <th colspan="3">1: PROGRAM DETAILS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                            // Fetch course name
                            $query3 = "SELECT * FROM cr_course WHERE id = " . (int) $user_data['course_id'];
                            $result3 = $mysqli->query($query3);
                            if ($result3 && $result3->num_rows > 0) {
                                $course = $result3->fetch_assoc();
                                ?>
                                <td>Course : <?php echo htmlspecialchars($course['name']); ?></td>
                            <?php } ?>

                            <?php
                            // Fetch program type (branch)
                            $query4 = "SELECT * FROM cr_branch WHERE id = 1";
                            $result4 = $mysqli->query($query4);
                            if ($result4 && $result4->num_rows > 0) {
                                $branch = $result4->fetch_assoc();
                                ?>
                                <td>Program Type : <?php echo htmlspecialchars($branch['name']); ?></td>
                            <?php } ?>

                            <td>Session : <?php echo htmlspecialchars($user_data['session_year'] ?? ''); ?></td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">2: PERSONAL DETAILS</td>
                        </tr>
                        <tr>
                            <td>First Name : <span
                                    id="vw_first_name"><?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?></span>
                            </td>
                            <td>Middle Name : <span
                                    id="vw_middle_name"><?php echo htmlspecialchars($user_data['middle_name'] ?? ''); ?></span>
                            </td>
                            <td>Last Name : <span
                                    id="vw_last_name"><?php echo htmlspecialchars($user_data['last_name'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Email Address : <span
                                    id="vw_email_address"><?php echo htmlspecialchars($user_data['email_address'] ?? ''); ?></span><br>
                                Phone Number : <span
                                    id="vw_phone_number"><?php echo htmlspecialchars($user_data['phone_number'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Gender : <span
                                    id="vw_select_gender"><?php echo htmlspecialchars($user_data['select_gender'] ?? ''); ?></span>
                            </td>
                            <td>Date Of Birth : <span
                                    id="vw_date_of_birth"><?php echo htmlspecialchars($user_data['date_of_birth'] ?? ''); ?></span>
                            </td>
                            <td>Aadhaar No : <span
                                    id="vw_aadhaar_no"><?php echo htmlspecialchars($user_data['aadhaar_no'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Religion : <span
                                    id="vw_select_religion"><?php echo htmlspecialchars($user_data['select_religion'] ?? ''); ?></span>
                            </td>
                            <td>Category : <span
                                    id="vw_select_category"><?php echo htmlspecialchars($user_data['select_category'] ?? ''); ?></span>
                            </td>
                            <td>Belongs to PH : <span
                                    id="vw_select_belongs_to_ph"><?php echo htmlspecialchars($user_data['select_belongs_to_ph'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Nationality : <span
                                    id="vw_select_nationality"><?php echo htmlspecialchars($user_data['select_nationality'] ?? ''); ?></span>
                            </td>
                            <td>Referred By : <span
                                    id="vw_refered_by"><?php echo htmlspecialchars($user_data['refered_by'] ?? ''); ?></span>
                            </td>
                            <td>Blood Group : <span
                                    id="vw_blood_group"><?php echo htmlspecialchars($user_data['blood_group'] ?? ''); ?></span>
                            </td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">3: Parent's Details</td>
                        </tr>
                        <tr>
                            <td>Father's Name : <span
                                    id="vw_father_name"><?php echo htmlspecialchars($user_data['father_name'] ?? ''); ?></span>
                            </td>
                            <td>Father's Profession : <span
                                    id="vw_father_profession"><?php echo htmlspecialchars($user_data['father_profession'] ?? ''); ?></span>
                            </td>
                            <td>
                                Father's Phone No : <span
                                    id="vw_father_phone_no"><?php echo htmlspecialchars($user_data['father_phone_no'] ?? ''); ?></span><br>
                                Father's Mail Id : <span
                                    id="vw_father_mail_id"><?php echo htmlspecialchars($user_data['father_mail_id'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Father's DOB : <span
                                    id="vw_father_dob"><?php echo htmlspecialchars($user_data['father_dob'] ?? ''); ?></span>
                            </td>
                            <td>Father's Aadhaar No : <span
                                    id="vw_father_aadhaar_no"><?php echo htmlspecialchars($user_data['father_aadhaar_no'] ?? ''); ?></span>
                            </td>
                            <td>Father's Annual Income : <span
                                    id="vw_father_annual_income"><?php echo htmlspecialchars($user_data['father_annual_income'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Mother's Name : <span
                                    id="vw_mother_name"><?php echo htmlspecialchars($user_data['mother_name'] ?? ''); ?></span>
                            </td>
                            <td>Mother's Profession : <span
                                    id="vw_mother_profession"><?php echo htmlspecialchars($user_data['mother_profession'] ?? ''); ?></span>
                            </td>
                            <td>
                                Mother's Phone No : <span
                                    id="vw_mother_phone_no"><?php echo htmlspecialchars($user_data['mother_phone_no'] ?? ''); ?></span><br>
                                Mother's Mail Id : <span
                                    id="vw_mother_mail_id"><?php echo htmlspecialchars($user_data['mother_mail_id'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Mother's DOB : <span
                                    id="vw_mother_dob"><?php echo htmlspecialchars($user_data['mother_dob'] ?? ''); ?></span>
                            </td>
                            <td>Mother's Aadhaar No : <span
                                    id="vw_mother_aadhaar_no"><?php echo htmlspecialchars($user_data['mother_aadhaar_no'] ?? ''); ?></span>
                            </td>
                            <td>Mother's Annual Income : <span
                                    id="vw_mother_annual_income"><?php echo htmlspecialchars($user_data['mother_annual_income'] ?? ''); ?></span>
                            </td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">4: Permanent Address</td>
                        </tr>
                        <tr>
                            <td>Postal Code : <span
                                    id="vw_per_postal_code"><?php echo htmlspecialchars($user_data['per_postal_code'] ?? ''); ?></span>
                            </td>
                            <td>City : <span
                                    id="vw_per_city"><?php echo htmlspecialchars($user_data['per_city'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Locality/Street Name : <span
                                    id="vw_per_locality"><?php echo htmlspecialchars($user_data['per_locality'] ?? ''); ?></span>
                            </td>
                            <td>District : <span
                                    id="vw_per_district"><?php echo htmlspecialchars($user_data['per_district'] ?? ''); ?></span>
                            </td>
                            <td>State : <span
                                    id="vw_per_state"><?php echo htmlspecialchars($user_data['per_state'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">Address : <span
                                    id="vw_per_address"><?php echo htmlspecialchars($user_data['per_address'] ?? ''); ?></span>
                            </td>
                        </tr>

                        <tr class="table-dark">
                            <td colspan="3">5: Present Address</td>
                        </tr>
                        <tr>
                            <td>Postal Code : <span
                                    id="vw_pre_postal_code"><?php echo htmlspecialchars($user_data['pre_postal_code'] ?? ''); ?></span>
                            </td>
                            <td>City : <span
                                    id="vw_pre_city"><?php echo htmlspecialchars($user_data['pre_city'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Locality/Street Name : <span
                                    id="vw_pre_locality"><?php echo htmlspecialchars($user_data['pre_locality'] ?? ''); ?></span>
                            </td>
                            <td>District : <span
                                    id="vw_pre_district"><?php echo htmlspecialchars($user_data['pre_district'] ?? ''); ?></span>
                            </td>
                            <td>State : <span
                                    id="vw_pre_state"><?php echo htmlspecialchars($user_data['pre_state'] ?? ''); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">Address : <span
                                    id="vw_pre_address"><?php echo htmlspecialchars($user_data['pre_address'] ?? ''); ?></span>
                            </td>
                        </tr>
                    </tbody>

                </table>

                <div class="alert alert-primary" for="confirm_final" role="alert">
                    <input type="checkbox" id="confirm_final" name="confirm_final" value="1" require> Final
                    confirmation: Once submitted, you will not be able to edit this form. Are you sure you want to
                    proceed?
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Edit</button>
                <button type="button" class="btn btn-primary" id="save_next_5">Submit</button>
            </div>
        </div>
    </div>
</div>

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
        
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function fetchLocation() {
        let pin = document.getElementById("prospectus_postal_code").value.trim();
        if (pin.length < 4) {
            alert("Please enter a valid PIN code");
            return;
        }

        fetch(`https://api.postalpincode.in/pincode/${pin}`)
            .then(response => response.json())
            .then(data => {
                if (data[0].Status !== "Success") {
                    throw new Error("Invalid PIN code");
                }
                console.log(data[0]);
                let postOffices = data[0].PostOffice;
                if (!postOffices || postOffices.length === 0) {
                    throw new Error("No location data found");
                }

                document.getElementById("prospectus_dist").value = postOffices[0].District;
                document.getElementById("prospectus_state").value = postOffices[0].State;

                // prospectus_dist


                let citySelect = document.getElementById("prospectus_city");
                citySelect.innerHTML = "";
                citySelect.disabled = false;

                postOffices.forEach(place => {
                    let option = document.createElement("option");
                    option.value = place.Name;
                    option.textContent = place.Name;
                    citySelect.appendChild(option);
                });
            })
            .catch(error => {
                alert(error.message);
                document.getElementById("prospectus_dist").value = "";
                document.getElementById("prospectus_state").value = "";
                let citySelect = document.getElementById("prospectus_city");
                citySelect.innerHTML = "";
                citySelect.disabled = true;
            });
    }
</script>
<script>
    function fetchLocation2() {
        console.log("hhh");
        let pin2 = document.getElementById("prospectusper_postal_code").value.trim();
        if (pin2.length < 4) {
            alert("Please enter a valid PIN code");
            return;
        }

        fetch(`https://api.postalpincode.in/pincode/${pin2}`)
            .then(response => response.json())
            .then(data => {
                if (data[0].Status !== "Success") {
                    throw new Error("Invalid PIN code");
                }
                console.log(data[0]);
                let postOffices2 = data[0].PostOffice;
                if (!postOffices2 || postOffices2.length === 0) {
                    throw new Error("No location data found");
                }

                document.getElementById("prospectus_per_dist").value = postOffices2[0].District;
                document.getElementById("prospectus_per_state").value = postOffices2[0].State;

                // prospectus_dist


                let citySelect2 = document.getElementById("prospectus_per_city");
                citySelect2.innerHTML = "";
                citySelect2.disabled = false;

                postOffices2.forEach(place => {
                    let option2 = document.createElement("option");
                    option2.value = place.Name;
                    option2.textContent = place.Name;
                    citySelect2.appendChild(option2);
                });
            })
            .catch(error => {
                alert(error.message);
                document.getElementById("prospectus_per_dist").value = "";
                document.getElementById("prospectus_per_state").value = "";
                let citySelect2 = document.getElementById("prospectus_per_city");
                citySelect2.innerHTML = "";
                citySelect2.disabled = true;
            });
    }
</script>
<script>

    // document.getElementById("left-click-two").disabled = true;
    // document.getElementById("left-click-three").disabled = true;

    var currentStep = 1;
    var updateProgressBar;

    function displayStep(stepNumber) {
        if (stepNumber >= 1 && stepNumber <= 3) {
            // Hide the current step and show the new step
            $(".step-" + currentStep).hide();
            $(".step-" + stepNumber).show();
            currentStep = stepNumber;

            // Update the progress bar
            updateProgressBar();

            // Update the active class on the step buttons
            updateActiveStepButton();
        }
    }

    function updateActiveStepButton() {
        // Add the 'active' class to the current step button, but don't remove it from previous buttons
        $(".step-btn:nth-child(" + currentStep + ")").addClass("active");
    }

    $(document).ready(function () {
        // Initially hide all steps except the first
        $('#multi-step-form').find('.step').slice(1).hide();

        // Update the active class on the first button
        updateActiveStepButton();

        $(".next-step").click(function () {
            if (currentStep < 3) {
                $(".step-" + currentStep).addClass("animate__animated animate__fadeOutLeft");
                currentStep++;
                setTimeout(function () {
                    $(".step").removeClass("animate__animated animate__fadeOutLeft").hide();
                    $(".step-" + currentStep).show().addClass("animate__animated animate__fadeInRight");
                    updateProgressBar();
                    updateActiveStepButton();
                }, 500);
            }
        });

        $(".prev-step").click(function () {
            if (currentStep > 1) {
                $(".step-" + currentStep).addClass("animate__animated animate__fadeOutRight");
                currentStep--;
                setTimeout(function () {
                    $(".step").removeClass("animate__animated animate__fadeOutRight").hide();
                    $(".step-" + currentStep).show().addClass("animate__animated animate__fadeInLeft");
                    updateProgressBar();
                    updateActiveStepButton();
                }, 500);
            }
        });

        updateProgressBar = function () {
            var progressPercentage = ((currentStep - 1) / 2) * 100;
            $(".progress-bar").css("width", progressPercentage + "%");
        }
    });

</script>

<script>
    jQuery(document).ready(function ($) {
        $('#prospectus_course').change(function () {
            changeCourse();
        });

        function changeCourse() {
            var selectedCourse = $('#prospectus_course').val();
            // console.log(selectedCourse);

            $.ajax({
                type: 'GET',
                url: 'getdata.php',
                data: {
                    'action_type': 'course_type_list',
                    'course_type': selectedCourse
                },
                success: function (data) {


                    var famount = "";
                    var fsession = "";
                    var options = "<option value='0'>Select Program</option>";
                    const obj = JSON.parse(data);
                    console.log(obj);
                    if (obj.success) {
                        $.each(obj.data, function (index, value) {
                            options += '<option value="' + value.name + '">' + value.name + '(' + value.duration + ' Years)</option>';
                        });
                        famount = obj.data[0].amount;
                        fsession = obj.data[0].session;

                    }

                    $('#prospectus_program_type').html(options);
                    // document.getElementById("prospectus_amount").value = famount;
                    document.getElementById("prospectus_session").value = fsession;


                },
                error: function () {
                    alert('Error: Something went wrong.');
                }
            });
        }
    });
</script>
<?php
// include "footer-admission.php";
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
<script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $("#pills-parents-tab").prop("disabled", true);
    $("#pills-address-tab").prop("disabled", true);
    $("#pills-education-tab").prop("disabled", true);
    // document.getElementById("left-click-two").onclick = null;
    // document.getElementById("left-click-three").onclick = null;


    document.getElementById('save_next_1').addEventListener('click', function () {
        let formData = new FormData();

        // Append Text Data
        formData.append("applicant_insert_id", document.getElementById('applicant_insert_id').value);
        formData.append("prospectus_course", document.getElementById('prospectus_course').value);
        formData.append("prospectus_session", document.getElementById('prospectus_session').value);
        formData.append("prospectus_program_type", document.getElementById('prospectus_program_type').value);
        formData.append("prospectus_first_name", document.getElementById('prospectus_first_name').value);
        formData.append("prospectus_middle_name", document.getElementById('prospectus_middle_name').value);
        formData.append("prospectus_last_name", document.getElementById('prospectus_last_name').value);
        formData.append("prospectus_emailid", document.getElementById('prospectus_emailid').value);
        formData.append("prospectus_phone", document.getElementById('prospectus_phone').value);
        formData.append("prospectus_photo_old", document.getElementById('prospectus_photo_old').value);
        formData.append("prospectus_signature_old", document.getElementById('prospectus_signature_old').value);
        formData.append("prospectus_gender", document.getElementById('prospectus_gender').value);
        formData.append("prospectus_dob", document.getElementById('prospectus_dob').value);
        formData.append("prospectus_aadhaar", document.getElementById('prospectus_aadhaar').value);
        formData.append("prospectus_religion", document.getElementById('prospectus_religion').value);
        formData.append("prospectus_category", document.getElementById('prospectus_category').value);
        formData.append("prospectus_ph", document.getElementById('prospectus_ph').value);
        formData.append("prospectus_nationality", document.getElementById('prospectus_nationality').value);
        formData.append("blood_group", document.getElementById('blood_group').value);
        formData.append("revert_by", document.getElementById('revert_by').value);
        formData.append("action", "step1");

        // Append File Inputs (Photo & Signature)
        let photoFile = document.getElementById('prospectus_photo').files[0];
        let signatureFile = document.getElementById('prospectus_signature').files[0];

        if (photoFile) {
            formData.append("prospectus_photo", photoFile);
        }
        if (signatureFile) {
            formData.append("prospectus_signature", signatureFile);
        }

        // Send AJAX Request
        $.ajax({
            type: "POST",
            url: "registrationstep.php",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting contentType
            dataType: "json",
        }).done(function (data) {
            console.log(data);
            if (data.success) {
                $("#pills-parents-tab").prop("disabled", false);
                document.getElementById("pills-parents-tab").click();
            } else {
                Swal.fire("", data.message);
                // $("#pills-parents-tab").prop("disabled", true);
            }
        });

    });

    // Parents Information

    document.getElementById('save_next_2').addEventListener('click', function () {
        let applicant_insert_id = document.getElementById('applicant_insert_id').value;
        let prospectus_fathers_name = document.getElementById('prospectus_fathers_name').value;
        let prospectus_father_profession = document.getElementById('prospectus_father_profession').value;
        let prospectus_father_mobile = document.getElementById('prospectus_father_mobile').value;
        let prospectus_father_dob = document.getElementById('prospectus_father_dob').value;
        let prospectus_father_aadhaar = document.getElementById('prospectus_father_aadhaar').value;
        let prospectus_father_income = document.getElementById('prospectus_father_income').value;
        let prospectus_father_mail = document.getElementById('prospectus_father_mail').value;
        let prospectus_mother_name = document.getElementById('prospectus_mother_name').value;
        let prospectus_mother_profession = document.getElementById('prospectus_mother_profession').value;
        let prospectus_Mother_mobile = document.getElementById('prospectus_Mother_mobile').value;
        let prospectus_mother_dob = document.getElementById('prospectus_mother_dob').value;
        let prospectus_mother_aadhaar = document.getElementById('prospectus_mother_aadhaar').value;
        let prospectus_mother_income = document.getElementById('prospectus_mother_income').value;
        let prospectus_mother_mail = document.getElementById('prospectus_mother_mail').value;

        var request_url = "registrationstep.php";
        var formData = {
            applicant_insert_id: applicant_insert_id,
            prospectus_fathers_name: prospectus_fathers_name,
            prospectus_father_profession: prospectus_father_profession,
            prospectus_father_mobile: prospectus_father_mobile,
            prospectus_father_dob: prospectus_father_dob,
            prospectus_father_aadhaar: prospectus_father_aadhaar,
            prospectus_father_income: prospectus_father_income,
            prospectus_father_mail: prospectus_father_mail,
            prospectus_mother_name: prospectus_mother_name,
            prospectus_mother_profession: prospectus_mother_profession,
            prospectus_Mother_mobile: prospectus_Mother_mobile,
            prospectus_mother_dob: prospectus_mother_dob,
            prospectus_mother_aadhaar: prospectus_mother_aadhaar,
            prospectus_mother_income: prospectus_mother_income,
            prospectus_mother_mail: prospectus_mother_mail,
            action: 'step2'
        }
        $.ajax({
            type: 'POST',
            url: request_url,
            data: formData,
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            if (data.success) {
                $("#pills-address-tab").prop("disabled", false);
                document.getElementById("pills-address-tab").click();
            } else {
                Swal.fire("", data.message);
                // $("#pills-address-tab").prop("disabled", true);
            }
        });

    });


    document.getElementById('save_next_3').addEventListener('click', function () {
        let applicant_insert_id = document.getElementById('applicant_insert_id').value;
        let prospectus_co = document.getElementById('prospectus_co').value;
        let prospectus_postal_code = document.getElementById('prospectus_postal_code').value;
        let prospectus_city = document.getElementById('prospectus_city').value;
        let prospectus_locality = document.getElementById('prospectus_locality').value;
        let prospectus_dist = document.getElementById('prospectus_dist').value;
        let prospectus_state = document.getElementById('prospectus_state').value;
        let prospectus_address = document.getElementById('prospectus_address').value;
        let same_as_address = document.getElementById('same_as_address').value;
        let prospectus_per_co = document.getElementById('prospectus_per_co').value;
        let prospectusper_postal_code = document.getElementById('prospectusper_postal_code').value;
        let prospectus_per_city = document.getElementById('prospectus_per_city').value;
        let prospectus_per_locality = document.getElementById('prospectus_per_locality').value;
        let prospectus_per_dist = document.getElementById('prospectus_per_dist').value;
        let prospectus_per_state = document.getElementById('prospectus_per_state').value;
        let prospectus_per_address = document.getElementById('prospectus_per_address').value;

        var request_url = "registrationstep.php";
        var formData = {
            applicant_insert_id: applicant_insert_id,
            prospectus_co: prospectus_co,
            prospectus_postal_code: prospectus_postal_code,
            prospectus_city: prospectus_city,
            prospectus_locality: prospectus_locality,
            prospectus_dist: prospectus_dist,
            prospectus_state: prospectus_state,
            prospectus_address: prospectus_address,
            same_as_address: same_as_address,
            prospectus_per_co: prospectus_per_co,
            prospectusper_postal_code: prospectusper_postal_code,
            prospectus_per_city: prospectus_per_city,
            prospectus_per_locality: prospectus_per_locality,
            prospectus_per_dist: prospectus_per_dist,
            prospectus_per_state: prospectus_per_state,
            prospectus_per_address: prospectus_per_address,
            action: 'step3'
        }
        $.ajax({
            type: 'POST',
            url: request_url,
            data: formData,
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            if (data.success) {
                console.log(data);
                $("#pills-education-tab").prop("disabled", false);
                document.getElementById("pills-education-tab").click();
            } else {
                Swal.fire("", data.message);
                // $("#pills-education-tab").prop("disabled", true);
            }
        });

    });

    // education 
    document.getElementById('add_more_education').addEventListener('click', function () {
        let tableBody = document.getElementById("education_body");
        let rowCount = tableBody.rows.length;

        let newRow = `
        <tr>
            <td><input name="education[${rowCount}][name]" class="form-control" placeholder="Exam Name" type="text" required></td>
            <td><input name="education[${rowCount}][year]" class="form-control" placeholder="Year" type="number" required></td>
            <td><input name="education[${rowCount}][board]" class="form-control" placeholder="Board" type="text" required></td>
            <td><input name="education[${rowCount}][secured_mark]" class="form-control" placeholder="Secured Marks" type="number" required></td>
            <td><input name="education[${rowCount}][max_mark]" class="form-control" placeholder="Max Marks" type="number" required></td>
            <td><input name="education[${rowCount}][percentage]" class="form-control" placeholder="%" type="number" required></td>
            <td><input class="form-control" name="education[${rowCount}][document]" type="file" required></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
        </tr>`;
        tableBody.insertAdjacentHTML("beforeend", newRow);
    });

    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-row")) {
            e.target.closest("tr").remove();
        }
    });
    document.addEventListener("DOMContentLoaded", function () {
        function calculatePercentage(index) {
            let securedMarkInput = document.querySelector(`input[name='education[${index}][secured_mark]']`);
            let maxMarkInput = document.querySelector(`input[name='education[${index}][max_mark]']`);
            let percentageInput = document.querySelector(`input[name='education[${index}][percentage]']`);

            if (securedMarkInput && maxMarkInput && percentageInput) {
                securedMarkInput.addEventListener("input", updatePercentage);
                maxMarkInput.addEventListener("input", updatePercentage);
            }

            function updatePercentage() {
                let securedMark = parseFloat(securedMarkInput.value) || 0;
                let maxMark = parseFloat(maxMarkInput.value) || 0;

                if (maxMark > 0 && securedMark >= 0) {
                    let percentage = (securedMark / maxMark) * 100;
                    percentageInput.value = percentage.toFixed(2); // Round to 2 decimal places
                } else {
                    percentageInput.value = ""; // Clear if values are invalid
                }
            }
        }

        // Apply the function for 10th and 12th rows
        calculatePercentage(0); // 10th
        calculatePercentage(1); // 12t
    });
    document.getElementById("save_next_4").addEventListener("click", function () {

        // View Data 
        // User Details 
        document.getElementById("vw_first_name").innerHTML = document.getElementById("prospectus_first_name").value;
        document.getElementById("vw_middle_name").innerHTML = document.getElementById("prospectus_middle_name").value;
        document.getElementById("vw_last_name").innerHTML = document.getElementById("prospectus_last_name").value;
        document.getElementById("vw_email_address").innerHTML = document.getElementById("prospectus_emailid").value;
        document.getElementById("vw_phone_number").innerHTML = document.getElementById("prospectus_phone").value;
        document.getElementById("vw_select_gender").innerHTML = document.getElementById("prospectus_gender").value;
        document.getElementById("vw_date_of_birth").innerHTML = document.getElementById("prospectus_dob").value;
        document.getElementById("vw_aadhaar_no").innerHTML = document.getElementById("prospectus_aadhaar").value;
        document.getElementById("vw_select_religion").innerHTML = document.getElementById("prospectus_religion").value;
        document.getElementById("vw_select_category").innerHTML = document.getElementById("prospectus_category").value;
        document.getElementById("vw_select_belongs_to_ph").innerHTML = document.getElementById("prospectus_ph").value;
        document.getElementById("vw_select_nationality").innerHTML = document.getElementById("prospectus_nationality").value;
        document.getElementById("vw_refered_by").innerHTML = document.getElementById("revert_by").value;
        document.getElementById("vw_blood_group").innerHTML = document.getElementById("blood_group").value;


        // document.getElementById("vw_father_name").innerHTML = document.getElementById("prospectus_fathers_name").value;
        // document.getElementById("vw_father_name").innerHTML = document.getElementById("prospectus_fathers_name").value;
        // Parent Details 
        document.getElementById("vw_father_name").innerHTML = document.getElementById("prospectus_fathers_name").value;
        document.getElementById("vw_father_profession").innerHTML = document.getElementById("prospectus_father_profession").value;
        document.getElementById("vw_father_phone_no").innerHTML = document.getElementById("prospectus_father_mobile").value;
        document.getElementById("vw_father_dob").innerHTML = document.getElementById("prospectus_father_dob").value;
        document.getElementById("vw_father_aadhaar_no").innerHTML = document.getElementById("prospectus_father_aadhaar").value;
        document.getElementById("vw_father_annual_income").innerHTML = document.getElementById("prospectus_father_income").value;
        document.getElementById("vw_father_mail_id").innerHTML = document.getElementById("prospectus_father_mail").value;
        document.getElementById("vw_mother_name").innerHTML = document.getElementById("prospectus_mother_name").value;
        document.getElementById("vw_mother_profession").innerHTML = document.getElementById("prospectus_mother_profession").value;
        document.getElementById("vw_mother_phone_no").innerHTML = document.getElementById("prospectus_Mother_mobile").value;
        document.getElementById("vw_mother_dob").innerHTML = document.getElementById("prospectus_mother_dob").value;
        document.getElementById("vw_mother_aadhaar_no").innerHTML = document.getElementById("prospectus_mother_aadhaar").value;
        document.getElementById("vw_mother_annual_income").innerHTML = document.getElementById("prospectus_mother_income").value;
        document.getElementById("vw_mother_mail_id").innerHTML = document.getElementById("prospectus_mother_mail").value;
        // Address  
        document.getElementById("vw_per_postal_code").innerHTML = document.getElementById("prospectus_postal_code").value;
        document.getElementById("vw_per_city").innerHTML = document.getElementById("prospectus_city").value;
        document.getElementById("vw_per_locality").innerHTML = document.getElementById("prospectus_locality").value;
        document.getElementById("vw_per_district").innerHTML = document.getElementById("prospectus_dist").value;
        document.getElementById("vw_per_state").innerHTML = document.getElementById("prospectus_state").value;
        document.getElementById("vw_per_address").innerHTML = document.getElementById("prospectus_address").value;
        document.getElementById("vw_pre_postal_code").innerHTML = document.getElementById("prospectusper_postal_code").value;
        document.getElementById("vw_pre_city").innerHTML = document.getElementById("prospectus_per_city").value;
        document.getElementById("vw_pre_locality").innerHTML = document.getElementById("prospectus_per_locality").value;
        document.getElementById("vw_pre_district").innerHTML = document.getElementById("prospectus_per_dist").value;
        document.getElementById("vw_pre_state").innerHTML = document.getElementById("prospectus_per_state").value;
        document.getElementById("vw_pre_address").innerHTML = document.getElementById("prospectus_per_address").value;
        // View Data 


        let tenthRow = document.querySelector("input[name='education[0][name]']");
        let twelfthRow = document.querySelector("input[name='education[1][name]']");
        console.log("gagjda");
        if (!tenthRow || tenthRow.value !== "10th") {
            alert("The 10th row is required.");
            return;
        }

        if (!twelfthRow || twelfthRow.value !== "12th") {
            alert("The 12th row is required.");
            return;
        }

        let formData = new FormData(document.getElementById("multi-step-form"));
        formData.append("action", "education");

        fetch("registrationstep.php", {
            method: "POST",
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.success) {
                    var myModal = new bootstrap.Modal(document.getElementById("exampleModal"));
                    myModal.show();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error("Error:", error));
    });


    document.getElementById("save_next_5").addEventListener("click", function () {

        var checkbox = document.getElementById("confirm_final");

        if (!checkbox.checked) {
            alert("Please confirm before submitting the form.");
            return;
        }


        let formData = new FormData(document.getElementById("multi-step-form"));
        formData.append("action", "step4");

        fetch("registrationstep.php", {
            method: "POST",
            body: formData
        }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log(data);


                    // document.getElementById("left-click-one").onclick = null;
                    // document.getElementById("left-click-one").classList.remove("active");
                    // document.getElementById("left-click-two").click();
                    // document.getElementById("left-click-two").onclick = null;
                    // document.getElementById("left-click-two").classList.add("active");

                    // let myModalEl = document.getElementById('exampleModal');
                    // let modalInstance = bootstrap.Modal.getInstance(myModalEl);

                    // if (modalInstance) {
                    //     modalInstance.hide();
                    //     Swal.fire("Info", "Registration Successfully", 'success');
                    // }
                    Swal.fire("Info", "Registration Successfully", "success");
                    let myModalEl = document.getElementById('exampleModal');
                    let modalInstance = bootstrap.Modal.getInstance(myModalEl);

                    if (!modalInstance) {
                        modalInstance = new bootstrap.Modal(myModalEl);
                    }
                    modalInstance.hide();

                    window.location.href = "https://staging.dzinepixel.com/cgu-registration/thankspage.php";

                } else {
                    console.log("error");
                    // $("#pills-documents-tab").prop("disabled", true);
                }
            })
            .catch(error => console.error("Error:", error));
    });



    // Same As Address 
    document.getElementById("same_as_address").addEventListener("change", function () {
        if (this.checked) {
            document.getElementById("prospectus_per_co").value = document.getElementById("prospectus_co").value;
            document.getElementById("prospectusper_postal_code").value = document.getElementById("prospectus_postal_code").value;
            document.getElementById("prospectus_per_city").innerHTML = document.getElementById("prospectus_city").innerHTML;
            document.getElementById("prospectus_per_city").value = document.getElementById("prospectus_city").value;
            document.getElementById("prospectus_per_locality").value = document.getElementById("prospectus_locality").value;
            document.getElementById("prospectus_per_dist").value = document.getElementById("prospectus_dist").value;
            document.getElementById("prospectus_per_state").value = document.getElementById("prospectus_state").value;
            document.getElementById("prospectus_per_address").value = document.getElementById("prospectus_address").value;
        } else {
            document.getElementById("prospectus_per_co").value = "";
            document.getElementById("prospectusper_postal_code").value = "";
            document.getElementById("prospectus_per_city").innerHTML = `<option value="">Select City</option>`;
            document.getElementById("prospectus_per_locality").value = "";
            document.getElementById("prospectus_per_dist").value = "";
            document.getElementById("prospectus_per_state").value = "";
            document.getElementById("prospectus_per_address").value = "";
        }
    });

    jQuery(document).ready(function ($) {
        jQuery('#PayNow').click(function (e) {
            var paymentOption = '';
            let fname = $('#prospectus_first_name').val() + $('#prospectus_middle_name').val() + $('#prospectus_last_name').val();

            let billing_name = fname;
            let billing_mobile = $('#prospectus_phone').val();
            let billing_email = $('#prospectus_emailid').val();
            // var shipping_name = $('#billing_name').val();
            var paymentOption = "netbanking";
            var payAmount = $('#payAmount').val();

            var request_url = "registrationstep.php";
            var formData = {
                billing_name: billing_name,
                billing_mobile: billing_mobile,
                billing_email: billing_email,
                payAmount: payAmount,
                action: 'payOrder'
            }

            $.ajax({
                type: 'POST',
                url: request_url,
                data: formData,
                dataType: 'json',
                encode: true,
            }).done(function (data) {
                // console.log(data);
                if (data.res == 'success') {
                    var orderID = data.order_number;
                    var orderNumber = data.order_number;
                    var options = {
                        "key": data.razorpay_key, // Enter the Key ID generated from the Dashboard
                        "amount": data.userData.amount, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
                        "currency": "INR",
                        "name": "ANMIT", //your business name
                        "description": data.userData.description,
                        "image": "",
                        "order_id": data.userData.rpay_order_id, //This is a sample Order ID. Pass 
                        "handler": function (response) {

                            document.getElementById("txnid").value = data.order_number;
                            document.getElementById("amount_payment").value = data.userData.amount;
                            document.getElementById("name_payment").value = data.userData.name;
                            document.getElementById("email_payment").value = data.userData.email;
                            document.getElementById("payment_phone").value = data.userData.mobile;

                            // window.location.replace("http://localhost/rpay/payment-success.php?oid=" + orderID + "&rp_payment_id=" + response.razorpay_payment_id + "&rp_signature=" + response.razorpay_signature);

                        },
                        "modal": {
                            "ondismiss": function () {
                                window.location.replace("http://localhost/rpay/payment-failed.php?oid=" + orderID);
                            }
                        },
                        "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
                            "name": data.userData.name, //your customer's name
                            "email": data.userData.email,
                            "contact": data.userData.mobile //Provide the customer's phone number for better conversion rates 
                        },
                        "notes": {
                            "address": "Nagajharanature"
                        },
                        "config": {
                            "display": {
                                "blocks": {
                                    "banks": {
                                        "name": 'Pay using ' + paymentOption,
                                        "instruments": [

                                            {
                                                "method": paymentOption
                                            },
                                        ],
                                    },
                                },
                                "sequence": ['block.banks'],
                                "preferences": {
                                    "show_default_blocks": true,
                                },
                            },
                        },
                        "theme": {
                            "color": "#3399cc"
                        }
                    };
                    var rzp1 = new Razorpay(options);
                    rzp1.on('payment.failed', function (response) {

                        window.location.replace("http://localhost/rpay/payment-failed.php?oid=" + orderID + "&reason=" + response.error.description + "&paymentid=" + response.error.metadata.payment_id);

                    });
                    rzp1.open();
                    e.preventDefault();
                }

            });
        });
    });



    document.getElementById('save_next_final').addEventListener('click', function () {
        let applicant_insert_id = document.getElementById('applicant_insert_id').value;
        let txnid = document.getElementById('txnid').value;
        let amount_payment = document.getElementById('amount_payment').value;
        let name_payment = document.getElementById('name_payment').value;
        let email_payment = document.getElementById('email_payment').value;
        let payment_phone = document.getElementById('payment_phone').value;

        var request_url = "registrationstep.php";
        var formData = {
            applicant_insert_id: applicant_insert_id,
            txnid: txnid,
            amount_payment: amount_payment,
            name_payment: name_payment,
            email_payment: email_payment,
            payment_phone: payment_phone,
            action: 'final_txn'
        }
        $.ajax({
            type: 'POST',
            url: request_url,
            data: formData,
            dataType: 'json',
            encode: true,
        }).done(function (data) {
            if (data.success) {
                console.log("Success");
                Swal.fire("Info", "Registration Successfully", 'success');
                $("#save_next_final").prop("disabled", true);
                $("#save_next_back").prop("disabled", true);
                //  $("#left-click-two").prop("disabled", true);
                //  document.getElementById("left-click-two").classList.remove("active");
            } else {
                Swal.fire("", data.message);
                $("#save_next_final").prop("disabled", false);
                // $("#left-click-two").prop("disabled", false);
            }
        });

    });
</script>
</body>

</html>