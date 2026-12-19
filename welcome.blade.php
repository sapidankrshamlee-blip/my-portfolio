<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>keash.xo | Kr Sham Lee Sapidan</title>

<!-- Original fonts retained -->
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ================= GLOBAL ================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    scroll-behavior: smooth;
}

:root {
    --leaf: #588157;
    --white: #F5F5F5;
    --cream: #DAD7CD;
    --beige: #A3B18A;
    --moss: #3A5A40;
    --dark: #263B2C;
    --text: #344638;
    --muted: #777F73;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--white);
    color: var(--text);
    overflow-x: hidden;
}

a {
    text-decoration: none;
}

button {
    font-family: inherit;
}

::selection {
    background: var(--leaf);
    color: white;
}

/* ================= TRANSITION OVERLAY ================= */

#page-transition {
    position: fixed;
    inset: 0;
    background: var(--moss);
    z-index: 9999;
    pointer-events: none;
    transform: scaleY(0);
    transform-origin: bottom;
}

#page-transition.active {
    animation: pageReveal .85s cubic-bezier(.76,0,.24,1);
}

@keyframes pageReveal {
    0% {
        transform: scaleY(0);
        transform-origin: bottom;
    }
    45% {
        transform: scaleY(1);
        transform-origin: bottom;
    }
    55% {
        transform: scaleY(1);
        transform-origin: top;
    }
    100% {
        transform: scaleY(0);
        transform-origin: top;
    }
}

/* ================= HEADER ================= */

header {
    height: 76px;
    padding: 0 9%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(245,245,245,.94);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(58,90,64,.12);
}

.logo {
    font: 800 23px 'Outfit', sans-serif;
    color: var(--moss);
    letter-spacing: -1px;
}

.logo span {
    color: var(--leaf);
}

nav {
    display: flex;
    align-items: center;
    gap: 26px;
}

nav a {
    font-size: 12px;
    color: var(--text);
    font-weight: 600;
    transition: .3s;
    position: relative;
}

nav a:hover,
nav a.active {
    color: var(--leaf);
}

nav a::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    left: 0;
    bottom: -8px;
    background: var(--leaf);
    transition: .3s;
}

nav a:hover::after,
nav a.active::after {
    width: 100%;
}

.menu-toggle {
    display: none;
    border: 0;
    background: none;
    color: var(--moss);
    font-size: 23px;
    cursor: pointer;
}

/* ================= GENERAL SECTIONS ================= */

.container {
    width: 82%;
    max-width: 1100px;
    margin: auto;
}

.section {
    padding: 85px 0;
    scroll-margin-top: 75px;
}

.section-label {
    font-size: 10px;
    color: var(--leaf);
    font-weight: 700;
    letter-spacing: 3px;
}

.section-title {
    font: 700 36px 'Outfit', sans-serif;
    color: var(--moss);
    margin: 12px 0 18px;
}

.section-title span {
    color: var(--leaf);
}

.section-description {
    max-width: 600px;
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
}

/* ================= HERO (ONE-SCREEN 5-BOX 3D COLLAGE) ================= */

@keyframes heroFadeUp {
    from {
        opacity: 0;
        transform: translateY(22px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero {
    height: calc(100vh - 76px);
    min-height: 560px;
    background: linear-gradient(180deg, var(--white) 0%, #ECECE6 62%, var(--cream) 100%);
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-evenly;
    padding: 18px 6% 24px;
    overflow: hidden;
    text-align: center;
}

.hero-number {
    position: absolute;
    top: 24px;
    right: 8%;
    font: 800 84px 'Outfit', sans-serif;
    color: rgba(58, 90, 64, 0.07);
    pointer-events: none;
    user-select: none;
}

.hero-header {
    position: relative;
    z-index: 3;
    max-width: 560px;
}

.hero-small {
    color: var(--leaf);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 6px;
    opacity: 0;
    animation: heroFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.1s forwards;
}

.hero h1 {
    font: 800 clamp(38px, 5.5vw, 62px) 'Outfit', sans-serif;
    color: var(--moss);
    line-height: 1.05;
    letter-spacing: -1.5px;
    margin-bottom: 8px;
    opacity: 0;
    animation: heroFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
}

.hero h1 span {
    color: var(--leaf);
}

.hero-description {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.65;
    opacity: 0;
    animation: heroFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.3s forwards;
}

/* 5-Box Curved 3D Gallery Wall */
.collage-stage {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 960px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: clamp(8px, 1.5vw, 18px);
    perspective: 1150px;
    padding: 8px 0 22px;
    opacity: 0;
    animation: heroFadeUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.4s forwards;
}

.collage-frame {
    position: relative;
    border: 5px solid #ffffff;
    border-radius: 8px;
    background: var(--moss);
    box-shadow: 0 18px 34px -10px rgba(38, 59, 44, 0.28);
    transform-style: preserve-3d;
    transition:
        transform 0.5s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.4s ease,
        border-color 0.35s ease;
    cursor: pointer;
    flex-shrink: 0;
}

.frame-inner {
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: 3px;
}

.collage-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 20%;
    display: block;
    transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}

/* Fine-tune each frame so your face/head sits cleanly inside */
.collage-frame.outer-left img {
    object-position: center 45%; /* box 1: jersey-medal */
}

.collage-frame.inner-left img {
    object-position: 60% 35%; /* box 2: fun-run-5k */
}

.collage-frame.center img {
    object-position: center 15%; /* box 3: rotc-portrait (slightly down from top) */
}

.collage-frame.inner-right img {
    object-position: center 0%; /* box 4: marathon-10k (top anchor to show face) */
}

.collage-frame.outer-right img {
    object-position: center 68%; /* box 5: cadet-uniform (shifted up) */
}

/* Subtle glossy floor reflection like the reference picture */
.collage-frame::after {
    content: "";
    position: absolute;
    left: -5px;
    right: -5px;
    top: calc(100% + 9px);
    height: 36px;
    background: linear-gradient(to bottom, rgba(255, 255, 255, 0.42), transparent);
    border-radius: 6px;
    pointer-events: none;
}

/* 5-Box Concave Perspective Angles & Proportions */
.collage-frame.outer-left {
    width: clamp(110px, 14.5vw, 165px);
    height: clamp(165px, 24vh, 235px);
    transform: rotateY(28deg) translateZ(16px);
    z-index: 3;
}

.collage-frame.inner-left {
    width: clamp(100px, 13.5vw, 150px);
    height: clamp(145px, 20.5vh, 200px);
    transform: rotateY(15deg) translateZ(4px);
    z-index: 2;
}

.collage-frame.center {
    width: clamp(135px, 18vw, 205px);
    height: clamp(180px, 27vh, 260px);
    transform: rotateY(0deg) translateZ(0px);
    border-width: 6px;
    z-index: 4;
}

.collage-frame.inner-right {
    width: clamp(100px, 13.5vw, 150px);
    height: clamp(145px, 20.5vh, 200px);
    transform: rotateY(-15deg) translateZ(4px);
    z-index: 2;
}

.collage-frame.outer-right {
    width: clamp(110px, 14.5vw, 165px);
    height: clamp(165px, 24vh, 235px);
    transform: rotateY(-28deg) translateZ(16px);
    z-index: 3;
}

/* Hover Transitions on Individual Boxes */
.collage-stage .collage-frame:hover {
    transform: rotateY(0deg) translateY(-10px) scale(1.06) translateZ(35px);
    border-color: var(--beige);
    box-shadow: 0 26px 45px -10px rgba(38, 59, 44, 0.38);
    z-index: 10;
}

.collage-frame:hover img {
    transform: scale(1.07);
}

/* Bottom CTA & Socials (Same Screen) */
.hero-actions {
    position: relative;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    opacity: 0;
    animation: heroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.55s forwards;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--moss);
    color: white;
    padding: 13px 28px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 12px 24px -8px rgba(58, 90, 64, 0.38);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.btn:hover {
    background: var(--leaf);
    transform: translateY(-3px);
    box-shadow: 0 16px 30px -8px rgba(88, 129, 87, 0.45);
}

.btn i {
    transition: transform 0.3s ease;
}

.btn:hover i {
    transform: translateX(4px);
}

.socials {
    display: flex;
    gap: 14px;
}

.socials a {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.75);
    color: var(--moss);
    display: grid;
    place-items: center;
    font-size: 14px;
    transition: .3s;
}

.socials a:hover {
    background: var(--moss);
    color: white;
    transform: translateY(-3px);
}


/* ================= ABOUT ================= */

.about {
    background: var(--cream);
}

.about-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 45px;
    align-items: center;
}

.about-text p {
    color: #687264;
    font-size: 13px;
    line-height: 1.95;
    margin-bottom: 15px;
}

.about-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.info-card {
    background: var(--white);
    padding: 20px 15px;
    border-radius: 7px;
    border-bottom: 3px solid var(--beige);
    transition: .3s;
}

.info-card:hover {
    transform: translateY(-5px);
    border-color: var(--leaf);
}

.info-card small {
    color: var(--leaf);
    font-size: 9px;
    letter-spacing: 1px;
    font-weight: 700;
}

.info-card h4 {
    color: var(--moss);
    font: 600 13px 'Outfit', sans-serif;
    margin-top: 9px;
}

.about-info {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.about-photo {
    width: 100%;
    max-width: 220px; /* slightly smaller to match the cards below */
    background: var(--white);
    padding: 8px;
    border-radius: 10px;
    border-bottom: 3px solid var(--beige);
    box-shadow: 0 8px 20px -12px rgba(38, 59, 44, 0.22);
}

.about-photo img {
    width: 100%;
    height: 175px;
    object-fit: cover;
    object-position: center 15%;
    border-radius: 6px;
    display: block;
}

.about-info-cards {
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}


/* ================= SKILLS ================= */

.skills {
    background: var(--white);
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.card {
    background: white;
    padding: 23px;
    border: 1px solid #e6e8df;
    border-radius: 9px;
    transition: .35s;
    position: relative;
    overflow: hidden;
}

.card::before {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 3px;
    background: var(--leaf);
    transition: .35s;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 30px rgba(58,90,64,.10);
}

.card:hover::before {
    width: 100%;
}

.card-icon {
    width: 43px;
    height: 43px;
    background: #edf0e8;
    color: var(--leaf);
    display: grid;
    place-items: center;
    border-radius: 8px;
    font-size: 18px;
    margin-bottom: 17px;
}

.card h3 {
    font: 600 16px 'Outfit', sans-serif;
    color: var(--moss);
    margin-bottom: 10px;
}

.card p {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.85;
}

.tags {
    margin-top: 25px;
}

.tag {
    display: inline-block;
    background: #edf0e8;
    color: var(--moss);
    padding: 9px 14px;
    margin: 4px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    transition: .3s;
}

.tag:hover {
    background: var(--leaf);
    color: white;
}

/* ================= PROJECTS ================= */

.projects {
    background: var(--moss);
}

.projects .section-label {
    color: var(--beige);
}

.projects .section-title {
    color: var(--white);
}

.projects .section-title span {
    color: var(--beige);
}

.projects .section-description {
    color: #d5dfd1;
    margin-bottom: 30px;
}

.project-card {
    background: #F5F5F5;
    border: none;
    min-height: 205px;
}

.project-number {
    font: 800 35px 'Outfit', sans-serif;
    color: var(--beige);
    margin-bottom: 10px;
}

.project-card h3 {
    color: var(--moss);
}

.project-card p {
    color: #727b70;
}

.project-type {
    display: inline-block;
    margin-top: 16px;
    color: var(--leaf);
    font-size: 9px;
    letter-spacing: 1px;
    font-weight: 700;
}

/* ================= INTERESTS ================= */

.interests {
    background: var(--beige);
}

.interest-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-top: 30px;
}

.interest-item {
    background: var(--white);
    text-align: center;
    padding: 28px 12px;
    border-radius: 8px;
    transition: .3s;
}

.interest-item:hover {
    transform: translateY(-7px) rotate(-1deg);
    background: var(--moss);
}

.interest-item i {
    font-size: 24px;
    color: var(--leaf);
    margin-bottom: 14px;
}

.interest-item h4 {
    font: 600 13px 'Outfit', sans-serif;
    color: var(--moss);
}

.interest-item:hover i,
.interest-item:hover h4 {
    color: white;
}

/* ================= ACHIEVEMENTS ================= */

.achievements {
    background: var(--white);
}

.achievement-list {
    margin-top: 30px;
    border-left: 2px solid var(--beige);
    padding-left: 25px;
}

.achievement-box {
    background: #f1f2ec;
    padding: 20px;
    margin-bottom: 16px;
    border-radius: 6px;
    position: relative;
    transition: .3s;
}

.achievement-box::before {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    border-radius: 50%;
    background: var(--leaf);
    left: -32px;
    top: 25px;
}

.achievement-box:hover {
    transform: translateX(7px);
}

.achievement-box h4 {
    font: 600 15px 'Outfit', sans-serif;
    color: var(--moss);
}

.achievement-box p {
    font-size: 11px;
    line-height: 1.8;
    color: var(--muted);
    margin-top: 6px;
}

/* ================= CONTACT ================= */

.contact {
    background: var(--cream);
}

.contact-panel {
    background: var(--moss);
    padding: 50px;
    border-radius: 12px;
    position: relative;
    overflow: hidden;
}

.contact-panel::after {
    content: "";
    position: absolute;
    width: 230px;
    height: 230px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
    right: -60px;
    top: -100px;
}

.contact-panel .section-label {
    color: var(--beige);
}

.contact-panel .section-title {
    color: white;
}

.contact-panel .section-title span {
    color: var(--beige);
}

.contact-panel p {
    color: #d9e0d5;
    font-size: 12px;
    line-height: 1.9;
    max-width: 570px;
}

.contact-details {
    margin-top: 23px;
}

.contact-details a {
    display: block;
    color: #e0e7d9;
    font-size: 12px;
    margin: 13px 0;
}

.contact-details i {
    color: var(--beige);
    margin-right: 10px;
}

.contact-btn {
    display: inline-flex;
    margin-top: 20px;
    padding: 12px 20px;
    background: var(--white);
    color: var(--moss);
    border-radius: 5px;
    font-size: 12px;
    font-weight: 700;
    transition: .3s;
}

.contact-btn:hover {
    background: var(--beige);
    transform: translateY(-3px);
}

/* ================= FOOTER ================= */

footer {
    padding: 25px;
    text-align: center;
    background: #263B2C;
    color: #d4ddcf;
    font-size: 10px;
    line-height: 1.8;
}

footer span {
    color: var(--beige);
}

/* ================= BACK TO TOP ================= */

.back-top {
    position: fixed;
    right: 23px;
    bottom: 23px;
    width: 40px;
    height: 40px;
    background: var(--moss);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    z-index: 90;
    opacity: 0;
    visibility: hidden;
    transition: .3s;
}

.back-top.show {
    opacity: 1;
    visibility: visible;
}

.back-top:hover {
    background: var(--leaf);
    transform: translateY(-4px);
}

/* ================= SCROLL REVEAL ================= */

.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity .7s ease, transform .7s ease;
}

.reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

/* ================= RESPONSIVE ================= */

@media(max-width: 950px) {
    header {
        padding: 0 5%;
    }

    nav {
        gap: 15px;
    }

    .cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .container {
        width: 88%;
    }
}

@media(max-width: 650px) {
    header {
        height: 68px;
    }

    .menu-toggle {
        display: block;
    }

    nav {
        display: none;
        position: absolute;
        top: 68px;
        left: 0;
        width: 100%;
        padding: 22px;
        background: var(--white);
        flex-direction: column;
        gap: 22px;
        box-shadow: 0 10px 20px rgba(0,0,0,.08);
    }

    nav.open {
        display: flex;
    }

    .hero {
        height: calc(100vh - 68px);
        min-height: 520px;
        padding: 16px 4% 20px;
    }

    .hero-number {
        font-size: 56px;
        top: 14px;
        right: 5%;
    }

    .collage-stage {
        gap: 5px;
        perspective: 750px;
    }

    .collage-frame {
        border-width: 3px;
    }

    .collage-frame.outer-left,
    .collage-frame.outer-right {
        width: 58px;
        height: 118px;
    }

    .collage-frame.inner-left,
    .collage-frame.inner-right {
        width: 52px;
        height: 102px;
    }

    .collage-frame.center {
        width: 78px;
        height: 138px;
        border-width: 4px;
    }

    .about-grid {
        grid-template-columns: 1fr;
    }

    .cards {
        grid-template-columns: 1fr 1fr;
    }

    .interest-grid {
        grid-template-columns: 1fr 1fr;
    }

    .section {
        padding: 65px 0;
    }

    .section-title {
        font-size: 30px;
    }

    .contact-panel {
        padding: 30px 23px;
    }
}

@media(max-width: 380px) {
    .cards {
        grid-template-columns: 1fr;
    }
}

@media(prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
</style>
</head>

<body>

<!-- PAGE TRANSITION -->
<div id="page-transition"></div>

<!-- HEADER -->
<header>
    <div class="logo">Sapidan<span></span></div>

    <button class="menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false">
        <i class="fas fa-bars"></i>
    </button>

    <nav id="navigation">
        <a href="#home" class="active">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#interests">Interests</a>
        <a href="#education">Educational Background</a>
        <a href="#contact">Contact</a>
    </nav>
</header>


<!-- HOME / HERO -->
<section class="hero" id="home">

    <div class="hero-number"></div>

    <div class="hero-header">
        <p class="hero-small">
            KR SHAM LEE SAPIDAN • PORTFOLIO
        </p>

        <h1>Hello<span>.</span></h1>

        <p class="hero-description">
            A student passionate about technology, creativity,
            personal growth, and exploring new experiences.
        </p>
    </div>

    <div class="hero-actions">
        <a href="#about" class="btn page-link">
            Get to Know Me <i class="fas fa-arrow-right"></i>
        </a>

        <div class="socials">
            <a href="https://github.com/sapidankrshamlee-blip"
               target="_blank" aria-label="GitHub">
                <i class="fab fa-github"></i>
            </a>

            <a href="mailto:krshamleesapidan@gmail.com"
               aria-label="Email">
                <i class="fas fa-envelope"></i>
            </a>
        </div>
    </div>

</section>


<!-- ABOUT -->
<section class="section about" id="about">
    <div class="container reveal">
        <p class="section-label">CHAPTER 01 — MY STORY</p>
        <h2 class="section-title">A Little About <span>Me</span></h2>

        <div class="about-grid">
            <div class="about-text">
                <p>
                    Hello! I'm Kr Sham Lee M. Sapidan, a student passionate about technology,
                    creativity, personal growth, and exploring new experiences.
                    I enjoy learning new things, developing my skills,
                    and turning creative ideas into meaningful digital projects.
                </p>
                <p>
                    Beyond academics and technology, I am also an ROTC Officer,
                    where I continue to develop my leadership, discipline,
                    teamwork, and sense of responsibility.
                </p>
                <p>
                    I also enjoy participating in fun run activities and playing Frisbee.
                    These activities allow me to stay active, challenge myself,
                    meet new people, and develop sportsmanship and teamwork.
                </p>
            </div>

            <div class="about-info">
                <div class="about-photo">
                    <img
                        src="images/profile.jfif"
                        onerror="this.src='images/rotc-portrait.jfif'"
                        alt="Kr Sham Lee M. Sapidan formal portrait"
                    >
                </div>

                <div class="about-info-cards">
                    <div class="info-card">
                        <small>COURSE</small>
                        <h4>BS Information Technology</h4>
                    </div>
                    <div class="info-card">
                        <small>YEAR LEVEL</small>
                        <h4>3rd Year</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

              
<!-- SKILLS -->
<section class="section skills" id="skills">
    <div class="container reveal">
        <p class="section-label">CHAPTER 02 — WHAT I DO</p>
        <h2 class="section-title">My Technical <span>Skills</span></h2>
        <p class="section-description">
            My technical interests and developing abilities
            in different areas of information technology.
        </p>

        <br><br>

        <div class="cards">
            <div class="card">
                <div class="card-icon"><i class="fas fa-code"></i></div>
                <h3>Frontend</h3>
                <p>Creating clean, responsive, and user-friendly website interfaces using HTML, CSS, and JavaScript.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-server"></i></div>
                <h3>Backend</h3>
                <p>Building web applications and server-side functionality using PHP and Laravel.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-database"></i></div>
                <h3>Database</h3>
                <p>Managing information and designing database structures using MySQL.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-pen-ruler"></i></div>
                <h3>UI/UX Design</h3>
                <p>Creating website layouts, wireframes, and interactive prototypes using Figma.</p>
            </div>
        </div>

        <div class="tags">
            <span class="tag">HTML</span>
            <span class="tag">CSS</span>
            <span class="tag">JavaScript</span>
            <span class="tag">PHP</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">Java</span>
            <span class="tag">Figma</span>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section class="section projects" id="projects">
    <div class="container reveal">
        <p class="section-label">CHAPTER 03 — SELECTED WORKS</p>
        <h2 class="section-title">Projects I've <span>Created</span></h2>
        <p class="section-description">
            A collection of academic projects and system concepts
            that showcase my learning and development journey.
        </p>

        <br><br>

        <div class="cards">
            <div class="card project-card">
                <div class="project-number">01</div>
                <h3>GoraRun</h3>
                <p>A web-based fun run registration and attendance forecasting system with prescriptive analytics.</p>
                <span class="project-type">WEB DEVELOPMENT</span>
            </div>
            <div class="card project-card">
                <div class="project-number">02</div>
                <h3>CaterWise</h3>
                <p>A catering management platform for bookings, customers, menu packages, inventory, and payments.</p>
                <span class="project-type">WEB DESIGN</span>
            </div>
            <div class="card project-card">
                <div class="project-number">03</div>
                <h3>WaveConnect</h3>
                <p>Water sports and activity management platform for managing customers, activities, etc.</p>
                <span class="project-type">JAVA APPLICATION</span>
            </div>
            <div class="card project-card">
                <div class="project-number">04</div>
                <h3>ROI Analytics</h3>
                <p>A business analytics system concept for ROI computation and profitability analysis.</p>
                <span class="project-type">BUSINESS ANALYTICS</span>
            </div>
        </div>
    </div>
</section>

<!-- INTERESTS -->
<section class="section interests" id="interests">
    <div class="container reveal">
        <p class="section-label">CHAPTER 04 — BEYOND TECHNOLOGY</p>
        <h2 class="section-title">My Personal <span>Interests</span></h2>
        <p class="section-description">
            Activities and experiences that reflect my creativity,
            passion for nature, personal growth, and curiosity about technology.
        </p>

        <div class="interest-grid">
            <div class="interest-item">
                <i class="fas fa-running"></i>
                <h4>Playing Frisbee &amp; participating in Fun Run</h4>
            </div>
            <div class="interest-item">
                <i class="fas fa-seedling"></i>
                <h4>Tree Planting</h4>
            </div>
            <div class="interest-item">
                <i class="fas fa-book-open"></i>
                <h4>Learning New Skills</h4>
            </div>
            <div class="interest-item">
                <i class="fas fa-palette"></i>
                <h4>UI/UX Design</h4>
            </div>
        </div>
    </div>
</section>

<!-- EDUCATIONAL BACKGROUND -->
<section class="section achievements" id="education">
    <div class="container reveal">
        <p class="section-label">CHAPTER 05 — MY JOURNEY</p>
        <h2 class="section-title">Educational <span>Background</span></h2>
        <p class="section-description">
            My academic journey, from my early education
            to my current pursuit of a degree in Information Technology.
        </p>

        <div class="achievement-list">
            <div class="achievement-box">
                <h4><i class="fas fa-school"></i> Elementary Education</h4>
                <p>Cabagayan Elementary School</p>
            </div>
            <div class="achievement-box">
                <h4><i class="fas fa-graduation-cap"></i> Senior High School Graduate</h4>
                <p>Tarragona National High School</p>
            </div>
            <div class="achievement-box">
                <h4><i class="fas fa-university"></i> College Education — 3rd Year</h4>
                <p>
                    Currently pursuing a Bachelor of Science in
                    Information Technology (BSIT), continuing to
                    develop my knowledge and skills in the field of technology.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section contact" id="contact">
    <div class="container reveal">
        <div class="contact-panel">
            <p class="section-label">CHAPTER 06 — GET IN TOUCH</p>
            <h2 class="section-title">Let's Create Something <span>Meaningful.</span></h2>
            <p>
                Thank you for exploring my portfolio.
                I am always open to learning opportunities,
                creative ideas, and meaningful collaborations.
                Feel free to connect with me!
            </p>

            <div class="contact-details">
                <a href="mailto:krshamleesapidan@gmail.com">
                    <i class="fas fa-envelope"></i>
                    krshamleesapidan@gmail.com
                </a>
                <a href="https://github.com/sapidankrshamlee-blip" target="_blank">
                    <i class="fab fa-github"></i>
                    github.com/sapidankrshamlee-blip
                </a>
            </div>

            <a href="mailto:krshamleesapidan@gmail.com" class="contact-btn">
                Contact Me <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    © 2026 <span>Kr Sham Lee M. Sapidan</span> | keash.xo
    <br>
    Designed with creativity, passion, and purpose.
</footer>

<!-- BACK TO TOP -->
<button class="back-top" id="backTop" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
/* ================= MOBILE NAVIGATION ================= */
const menuToggle = document.getElementById("menuToggle");
const navigation = document.getElementById("navigation");

menuToggle.addEventListener("click", () => {
    navigation.classList.toggle("open");
    const isOpen = navigation.classList.contains("open");
    menuToggle.setAttribute("aria-expanded", isOpen);
    menuToggle.innerHTML = isOpen
        ? '<i class="fas fa-xmark"></i>'
        : '<i class="fas fa-bars"></i>';
});

/* ================= CLOSE MOBILE NAV ON LINK CLICK ================= */
navigation.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
        navigation.classList.remove("open");
        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    });
});

/* ================= PAGE TRANSITION ================= */
const transition = document.getElementById("page-transition");
const navLinks = document.querySelectorAll("nav a");
const transitionLinks = document.querySelectorAll("nav a, .page-link");

transitionLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
        const href = link.getAttribute("href");
        if (!href || !href.startsWith("#")) return;

        e.preventDefault();
        const target = document.querySelector(href);
        if (!target) return;

        transition.classList.remove("active");
        void transition.offsetWidth;
        transition.classList.add("active");

        setTimeout(() => {
            target.scrollIntoView({ behavior: "smooth" });
        }, 280);
    });
});

/* ================= ACTIVE NAV LINK ON SCROLL ================= */
const sections = document.querySelectorAll("section[id]");

const setActiveNav = () => {
    const scrollPos = window.scrollY + 140;
    sections.forEach((sec) => {
        const top = sec.offsetTop;
        const height = sec.offsetHeight;
        const id = sec.getAttribute("id");
        if (scrollPos >= top && scrollPos < top + height) {
            navLinks.forEach((a) => {
                a.classList.toggle("active", a.getAttribute("href") === `#${id}`);
            });
        }
    });
};

/* ================= SCROLL REVEAL & BACK TO TOP ================= */
const revealEls = document.querySelectorAll(".reveal");
const backTop = document.getElementById("backTop");

const revealOnScroll = () => {
    const triggerBottom = window.innerHeight * 0.9;
    revealEls.forEach((el) => {
        if (el.getBoundingClientRect().top < triggerBottom) {
            el.classList.add("visible");
        }
    });

    if (backTop) {
        backTop.classList.toggle("show", window.scrollY > 350);
    }
};

backTop.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
});

window.addEventListener("scroll", () => {
    setActiveNav();
    revealOnScroll();
});

window.addEventListener("DOMContentLoaded", () => {
    setActiveNav();
    revealOnScroll();
});
</script>
</body>
</html>
