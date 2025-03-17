<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- SEO Tags -->
    <meta name="description"
        content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">
    <meta name="author" content="Rensoftware">
    <meta property="og:title" content="EasyRen - Sistema de Gestão Empresarial">
    <meta property="og:description"
        content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade.">
    <meta property="og:image" content="assets/img/og-image.png">
    <meta property="og:url" content="https://easyren.com.br/">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon.png">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">

    <!-- Google Fonts - Consolidado -->
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Raleway:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@100..900&family=Mulish:wght@900&display=swap"
        rel="stylesheet">

    <!-- CSS Consolidado -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/vendor/animate.css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>EasyRen </title>

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Raleway:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@100..900&family=Mulish:wght@900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Vendor CSS Files -->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@900&display=swap" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <!-- SEO Geral -->
    <meta name="description"
        content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">
    <link rel="canonical" href="https://easyren.com.br/">
    <meta name="author" content="Rensoftware">
    <meta name="subject"
        content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">

    <style>
        @media (min-width: 992px) {
            .mobile-app {
                display: none !important;
            }
        }

        .navbar-mobile ul {
            height: 250px !important;
        }

        /* Base Styles */
        .highlight {
            color: orange;
            font-weight: bold;
        }

        /* Button Styles */
        .btn-custom {
            background-color: #001E6C;
            color: white;
            border-radius: 30px;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .btn-custom:hover {
            background-color: #00134D;
            color: white !important;
        }

        .btn-custom:hover .toggle-icon {
            color: #FFA500 !important;
        }

        .btn-orange {
            background-color: orange;
            color: white;
            font-weight: bold;
            border-radius: 30px;
        }

        .btn-orange:hover {
            background-color: #FF8C00;
        }

        /* Carousel Styles */
        .carousel-item-next,
        .carousel-item-prev,
        .carousel-item.active {
            transition: transform 2s ease-in-out !important;
        }

        .carousel-item-next {
            transform: translateX(-100%);
            opacity: 0;
        }

        .carousel-item-prev {
            transform: translateX(100%);
            opacity: 0;
        }

        .carousel-item.active {
            transform: translateX(0);
            opacity: 1;
        }

        /* Navigation Styles */
        .nav-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            margin-top: 8px;
        }

        .nav-arrow {
            width: 30px;
            height: 30px;
            background-color: #002471;
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: static !important;
            margin: 0 !important;
            transform: none !important;
            z-index: 2;
        }

        /* Mobile Styles */
        @media (max-width: 767px) {

            /* Typography */
            h1 {
                font-size: 1.8rem !important;
            }

            h2 {
                font-size: 1.5rem !important;
            }

            h3 {
                font-size: 1.3rem !important;
            }

            p {
                font-size: 1rem !important;
            }

            /* Layout */
            .container {
                padding: 0 15px;
            }

            /* Buttons */
            .btn-custom,
            .btn-orange {
                width: 100%;
                margin: 10px 0;
                padding: 10px;
                font-size: 14px;
            }

            /* Hero Section */
            #hero {
                padding: 20px 0;
                text-align: center;
            }

            #hero img {
                max-width: 100%;
                margin-top: 20px;
            }

            #hero h1 {
                font-size: 1.5rem !important;
                text-align: center;
            }

            #hero p {
                font-size: 0.9rem !important;
                text-align: center;
            }

            /* Cards */
            .icon-card {
                width: 100% !important;
                margin: 10px 0 !important;
                height: auto !important;
                padding: 15px !important;
            }

            /* Navigation */
            .navbar-mobile {
                position: fixed;
                overflow: hidden;
                top: 0;
                right: 0;
                left: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.9);
                transition: 0.3s;
                z-index: 999;
            }

            /* Footer */
            footer {
                padding: 40px 0 !important;
            }

            footer .container {
                padding: 0 20px;
            }

            footer h2 {
                margin-top: 20px;
            }

            footer .btn-orange {
                margin: 0 auto;
                max-width: 300px;
                display: block;
            }
        }

        /* Desktop-only Styles */
        @media (min-width: 992px) {
            .mobile-app {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .btn-custom {
                font-size: 10px;
                display: block;
                padding: 5px 10px;
                margin-left: 0 !important;
            }

            .btn-custom img {
                width: 16px;
                height: 16px;
            }

            .btn-custom span {
                margin-left: 5px;
            }

            .btn-custom {
                margin-left: 0 !important;
                padding: 5px;
            }

            .btn-custom {
                display: block;
                padding: 5px 10px;
            }
        }

        @media (max-width: 767px) {
            #gestao-pedidos {
                height: auto;
            }

            .mobile-g-pedidos {
                padding: 10px;
            }

            .fs-4 {
                font-size: 1.5rem;
            }

            .fs-6 {
                font-size: 1rem;
            }

            .fs-md-5 {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 767px) {
            .d-flex.flex-column {
                flex-direction: column !important;
            }



            .d-flex.flex-column .p-3 {
                text-align: center;
            }

            .d-flex.justify-content-center.align-items-start.position-relative {
                order: 2;
                margin-top: 20px;
            }

            .d-flex.justify-content-center.align-items-start.position-relative img {
                max-width: 100%;
                height: auto;
            }

            .d-flex.justify-content-center.align-items-start {
                margin-top: 20px;
            }
        }

        @media (min-width: 768px) {
            .d-flex.justify-content-center.align-items-start.position-relative {
                order: 1;
            }

            .d-flex.justify-content-center.align-items-start.position-relative img {
                position: absolute;
                right: -80px;
                bottom: -60px;
                max-width: 105%;
                height: auto;
            }
        }

        .next-button-custom {
            right: -80px;
            top: 50%;
            transform: translateY(-50%);
            position: absolute;
            background-color: #002471;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
            cursor: pointer;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }

        .next-button-custom:hover {
            background-color: #002471;
            box-shadow: 0px 6px 8px rgba(0, 0, 0, 0.3);
        }

        .next-button-custom .carousel-control-next-icon {
            filter: invert(1);
        }

        .carousel-control-next .bi-chevron-right {
            font-size: 2rem;
        }

        @media (max-width: 767px) {
            .next-button-custom {
                position: relative;
                top: 100%;
                left: 50%;
                transform: translateX(-50%) translateY(20px);
                margin-top: 20px;
            }
        }

        @media (max-width: 768px) {
            #hero .row {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            #hero .col-lg-6 {
                order: 2;
                margin-top: 40px;
            }

            #hero .col-md-12 {
                order: 1;
            }
        }

        .carousel-item:hover h5 {
            color: #e28f1c;
        }

        #customCarousel .carousel-item {
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.6s ease-in-out, opacity 0.6s ease-in-out;
            opacity: 0;
            transform: translateX(100%);
        }

        #customCarousel .carousel-item.active {
            opacity: 1;
            transform: translateX(0);
        }

        #customCarousel .carousel-item-next {
            transform: translateX(100%);
        }

        #customCarousel .carousel-item-prev {
            transform: translateX(-100%);
        }

        .carousel-item.starting-next {
            transform: translateX(-100%);
            opacity: 0;
        }

        .carousel-item.starting-prev {
            transform: translateX(100%);
            opacity: 0;
        }

        .img-carousel {
            width: 50px;
            height: 50px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .icon-card {
            margin: 0 30px;
            background-color: #d3d3d3;
            padding: 20px;
            border-radius: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 300px;
            height: 80px;
        }

        .icon-card {
            margin: 10px;
        }

        .img-carousel {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 576px) {
            .carousel-item .d-flex {
                flex-direction: column;
                align-items: center;
            }

            .icon-card {
                margin: 10px 0;
            }
        }

        @media (min-width: 577px) and (max-width: 992px) {
            .carousel-item .d-flex {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .icon-card {
                margin: 10px;
            }
        }

        @media (min-width: 993px) {
            .carousel-item .d-flex {
                flex-direction: row;
                justify-content: space-evenly;
            }
        }

        .card-item-video {
            position: relative;
            width: 100%;
            border-radius: 30px;
            overflow: hidden;
        }

        .card-item-video img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            z-index: 2;
        }

        .card-item-video iframe {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 1280px) and (max-height: 1024px) {
            .img-custom {
                margin-left: -200px;
            }
        }

        @media (max-width: 1366px) and (max-height: 768px) {
            .img-custom {
                margin-left: -200px;
            }
        }

        @media (max-width: 1440px) and (max-height: 900px) {
            .img-custom {
                margin-left: -200px;
            }

        }

        @media (max-width: 767px) {
            #hero {
                padding: 30px 0;
            }

            #hero h1 {
                font-size: 1.5rem !important;
                text-align: center;
            }

            #hero p {
                font-size: 0.9rem !important;
                text-align: center;
            }

            #hero .appointment-btn-topo {
                width: 100%;
                text-align: center;
                margin: 20px auto;
            }

            .card-item-video iframe {
                height: 200px !important;
            }


            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 15px !important;
                margin-top: 30px;
                text-align: center;
            }

            .icon-card {

                margin: 10px 0 !important;
            }

            .carousel-item .d-flex {
                flex-wrap: wrap;
            }

            .faq-section .col-md-4 {
                text-align: center;
                margin-bottom: 30px;
            }

            .accordion-button {
                font-size: 0.9rem;
                padding: 0.8rem;
            }

            .img-custom {
                width: 100%;
                margin-left: 0 !important;
                margin-top: 20px;
            }

            .stats-item {
                margin-bottom: 20px;
                text-align: center;
            }

            .d-flex.flex-column.flex-md-row {
                padding: 15px !important;
            }

            .d-flex.flex-column.justify-content-center.align-items-start p-3 {
                text-align: center !important;
            }

            h3,
            h1 {
                text-align: center;
            }

            .logo-m {
                margin-left: 0 !important;
            }

            .navbar {
                padding: 10px;
            }

            .btn-custom,
            .btn-orange {
                width: 100%;
                margin: 10px 0;
            }

            .card-item-video img {
                position: absolute;
                top: 0;
                left: 67px;
                width: 66%;
                height: 85%;
                object-fit: inherit;
                cursor: pointer;
                z-index: 2;
            }
        }

        @media (max-width: 375px) {
            #hero h1 {
                font-size: 1.3rem !important;
            }

            .icon-card {
                height: 60px;
            }

            .card-item-video iframe {
                height: 160px !important;
            }

        }

        .accordion-button {
            color: #002471;
            font-weight: 500;
            box-shadow: none !important;
            border-radius: 8px !important;
            padding: 1rem;
        }

        .accordion-button:not(.collapsed) {
            background-color: #f8f9fa;
            color: #002471;
            box-shadow: none !important;
        }

        .accordion-button:focus {
            box-shadow: none !important;
            border-color: rgba(0, 0, 0, .125);
        }

        /* Estilo para o ícone de mais (+) quando fechado */
        .accordion-button::after {
            content: '+' !important;
            font-size: 24px !important;
            font-weight: 300 !important;
            background-image: none !important;
            color: #002471 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 24px !important;
            height: 24px !important;
            transition: transform 0.2s ease-in-out !important;
        }

        /* Estilo para o ícone de x (×) quando aberto */
        .accordion-button:not(.collapsed)::after {
            content: '×' !important;
            font-size: 28px !important;
            background-image: none !important;
            transform: rotate(0deg) !important;
        }

        .accordion-item {
            border-radius: 8px;
            box-shadow: none !important;
        }

        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.75rem;
            font-size: 1.25rem;
            background: transparent;
        }

        .offcanvas {
            max-width: 300px;
        }

        .offcanvas-title {
            color: #002471;
            font-weight: bold;
        }

        .offcanvas .nav-link {
            padding: 0.5rem 1rem;
            color: #002471;
        }

        .offcanvas .nav-link:hover {
            background-color: #f8f9fa;
        }

        .offcanvas .btn-primary {
            background-color: #002471;
            border: none;
        }

        .offcanvas .btn-primary:hover {
            background-color: #001d5a;
        }

        @media (max-width: 375px) {
            .button-text {
                font-size: 1.3rem !important;
            }

            .button-text-p {
                font-size: 0.85rem !important;
            }

            .n-laranja {
                font-size: 0.85rem !important;
            }
        }

        @media (min-width: 376px) and (max-width: 767px) {
            .button-text {
                font-size: 1.5rem !important;
            }

            .button-text-p {
                font-size: 0.9rem !important;
            }

            .n-laranja {
                font-size: 0.9rem !important;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            .button-text {
                font-size: 1.8rem !important;
            }

            .button-text-p {
                font-size: 1.1rem !important;
            }

            .n-laranja {
                font-size: 1.1rem !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1024px) {
            .logo-m {
                max-width: 180px;
            }

            #hero h1 {
                font-size: 2rem !important;
            }

            #hero p {
                font-size: 1.1rem !important;
            }

            .icon-card {
                width: 250px;
                height: 70px;
                margin: 10px;
            }

            .card-item-video iframe {
                height: 400px !important;
            }

            .img-custom {
                max-width: 90%;
                margin-left: -50px;
            }

            .btn-custom,
            .btn-orange {
                padding: 8px 15px;
                font-size: 0.9rem;
            }

            .col-md-6 {
                padding: 15px;
            }

            .section-title h2 {
                font-size: 2.5rem !important;
            }

            .section-title h3 {
                font-size: 1.8rem !important;
            }

            .accordion-button {
                font-size: 1rem;
                padding: 15px;
            }

            .separador-interno-50 {
                padding: 30px 0;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            .d-flex.justify-content-center.align-items-start.position-relative img {
                position: relative;
                right: 0;
                bottom: 0;
                max-width: 100%;
            }

            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 30px !important;
            }

            #customCarousel .carousel-item .d-flex {
                flex-wrap: wrap;
            }
        }

        /* Ajustes gerais para dispositivos móveis */
        @media (max-width: 767px) {

            /* Ajustes de texto */
            h1 {
                font-size: 1.8rem !important;
            }

            h2 {
                font-size: 1.5rem !important;
            }

            h3 {
                font-size: 1.3rem !important;
            }

            p {
                font-size: 1rem !important;
            }

            /* Ajustes de layout */
            .container {
                padding: 0 15px;
            }

            /* Ajustes da seção hero */
            #hero {
                padding: 20px 0;
                text-align: center;
            }

            #hero img {
                max-width: 100%;
                margin-top: 20px;
            }

            /* Ajustes dos cards e carrossel */
            .icon-card {
                width: 100% !important;
                margin: 10px 0 !important;
                height: auto !important;
                padding: 15px !important;
            }

            .carousel-item .d-flex {
                flex-direction: column !important;
            }

            /* Ajustes dos vídeos */
            .card-item-video iframe {
                height: 200px !important;
            }
        }

        /* Ajustes específicos para tablets */
        @media (min-width: 768px) and (max-width: 991px) {

            /* Ajustes de layout */
            .container {
                padding: 0 20px;
            }

            /* Ajustes dos cards */
            .icon-card {
                width: 45% !important;
                margin: 10px !important;
            }

            /* Ajustes da seção de vídeos */
            .card-item-video iframe {
                height: 300px !important;
            }

            /* Ajustes de texto */
            .col-md-6 {
                padding: 20px !important;
            }
        }

        /* Ajustes de navegação */
        @media (max-width: 991px) {
            .navbar-mobile {
                position: fixed;
                overflow: hidden;
                top: 0;
                right: 0;
                left: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.9);
                transition: 0.3s;
                z-index: 999;
            }

            .navbar-mobile .mobile-nav-toggle {
                position: absolute;
                top: 15px;
                right: 15px;
            }

            .navbar-mobile ul {
                display: block;
                position: absolute;
                top: 55px;
                right: 15px;
                bottom: 15px;
                left: 15px;
                padding: 10px 0;
                background-color: #fff;
                overflow-y: auto;
                transition: 0.3s;
            }
        }

        /* Ajustes de botões */
        @media (max-width: 767px) {

            .btn-custom,
            .btn-orange {
                width: 100%;
                margin: 10px 0;
                padding: 10px;
                font-size: 14px;
            }
        }

        /* Ajustes de espaçamento */
        @media (max-width: 767px) {
            .separador-interno-50 {
                padding: 30px 0;
            }

            .section-title {
                margin-bottom: 20px;
            }
        }

        @media (max-width: 767px) {
            footer {
                padding: 40px 0 !important;
            }

            footer .container {
                padding: 0 20px;
            }

            footer h2 {
                margin-top: 20px;
            }

            footer .btn-orange {
                margin: 0 auto;
                max-width: 300px;
                display: block;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            footer {
                padding: 60px 0 !important;
            }

            footer .img-fluid {
                max-width: 130% !important;
                margin: -5% 0 -20% -20% !important;
            }

            footer h2 {
                font-size: 2rem !important;
            }

            footer h3 {
                font-size: 1.3rem !important;
            }
        }

        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: transparent;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .swiper-slide .card-item-video {
            width: 100%;
            height: 100%;
        }

        .swiper-slide iframe {
            border-radius: 30px;
            width: 100%;
            height: 540px;
        }

        @media (max-width: 767px) {
            .swiper-slide iframe {
                height: 410px !important;
                width: 70% !important;
                margin: 0 auto;
                display: block;
            }
        }

        @media (max-width: 768px) {
            .icon-card {
                width: 200px;
                height: auto;
                margin: 10px auto;
            }

            .carousel-item .d-flex {
                justify-content: center !important;
            }
        }

        @media (max-width: 767px) {
            .mobile-text {
                color: #002471 !important;

            }
        }

        .carousel-item {
            transition: all 0.3s ease;
            transform-origin: center;
        }



        .accordion-button:hover {
            background-color: #d3d3d3 !important;
        }

        .accordion-button:not(.collapsed),
        .accordion-button:not(.collapsed)+.accordion-collapse {
            background-color: #d3d3d3 !important;
        }

        .accordion-item:has(.accordion-button:not(.collapsed)) {
            background-color: #d3d3d3 !important;
        }

        .bg-custom {
            background-color: #002471;
        }

        .position-absolute {
            top: 100%;
        }

        .btn-custom {
            position: relative;
            transition: all 0.8s ease-in-out;
            border: 1px solid #dee2e6;
            width: 100%;
        }

        .btn-custom.active {
            background-color: #002471;
            color: white;
            border-radius: 30px 30px 0 0;
            z-index: 3;
            position: relative;
        }

        .info-extra {
            position: absolute;
            left: 10%;
            right: 10%;
            background-color: #002471;
            color: white;
            padding: 0;
            border-radius: 0 0 30px 30px;
            transition: all 0.8s ease-in-out;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-20px);
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-height: 0;
            overflow: hidden;
            margin-top: -25px;
        }

        .btn-custom.active+.info-extra {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            margin-top: -25px;
            padding: 20px;
            max-height: 300px;
            border-radius: 0 0 30px 30px;
        }

        .toggle-icon {
            transition: transform 0.8s ease-in-out;
        }

        .btn-custom.active .toggle-icon {
            transform: rotate(90deg);
        }

        .button-container:not(:has(.btn-custom.active)) {
            z-index: 1;
        }

        .collapse.position-absolute {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .collapse.position-absolute {
                width: calc(100% - 16px) !important;
                left: 8px !important;
            }
        }

        /* Ajustes específicos para resolução 1280x1024 */
        @media (max-width: 1280px) {
            .carousel-item .d-flex {
                justify-content: center;
                gap: 15px;
            }

            .icon-card {
                width: 250px;
                margin: 10px 5px;
            }

            /* Ajuste para garantir que os cards fiquem na mesma linha */
            .d-flex.justify-content-center.w-100.flex-wrap {
                flex-wrap: nowrap !important;
                overflow-x: hidden;
            }

            /* Ajuste do tamanho das imagens dentro dos cards */
            .img-carousel {
                width: 40px;
                height: 40px;
                object-fit: contain;
            }

            /* Ajuste da altura dos cards para melhor alinhamento */
            .icon-card {
                height: 70px;
                padding: 15px;
            }
        }

        /* Ajuste específico para quando a altura for menor que 1024px */
        @media (max-height: 1024px) and (max-width: 1280px) {
            .carousel-item {
                padding: 10px 0;
            }

            .icon-card {
                transform: scale(0.9);
                margin: 5px;
            }
        }

        .btn-custom {
            transition: all 0.3s ease-out;
            overflow: hidden;
        }

        .btn-custom.active .d-flex.align-items-center span:not(.toggle-icon) {
            display: none;
        }

        .btn-custom.active .d-flex.align-items-center img {
            display: none;
        }

        .stats-item {
            padding: 0 20px 10px 20px;
            border-radius: 30px;
            background: #f1f2f4;
            position: relative;
            margin-bottom: 10px;
            text-align: center;
            transition: box-shadow 0.5s ease;
            overflow: hidden;
        }

        .stats-item img {
            transition: opacity 0.5s ease;
        }

        .stats-item .original-text {
            transition: opacity 0.5s ease;
            color: #002b95;
            font-family: "HelveticaBold", sans-serif;
        }

        .stats-item .new-text {
            display: none;
            opacity: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 12px;
            color: #333;
            transition: opacity 0.5s ease;


        }

        .new-text h4 {
            font-size: 16px !important;
            font-family: 'HelveticaLight', sans-serif;
            color: #012F91;
        }

        .texto-card {
            font-size: 11px !important;
            text-align: left;
            padding-top: 7px;
        }

        .stats-item:hover {
            background-color: #f1f2f4;
            transition: 0.5s;
            margin-bottom: 10px;
            box-shadow: 3px 3px 5px rgba(0, 0, 0, 0.3);
        }

        .stats-item:hover .ocultarimg {
            opacity: 0;
        }

        .stats-item:hover .original-text {
            opacity: 0;
        }

        .stats-item:hover .new-text {
            display: block;
            opacity: 1;
            width: 200px;
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            /* Reduzido de 5px */
            margin-top: 8px;
            /* Reduzido de 10px */
        }

        .nav-arrow {
            width: 30px;
            /* Reduzido de 40px */
            height: 30px;
            /* Reduzido de 40px */
            background-color: #002471;
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            /* Reduzido de 20px */
            display: flex;
            align-items: center;
            justify-content: center;
            position: static !important;
            margin: 0 !important;
            transform: none !important;
            z-index: 2;
        }

        .nav-arrow::after {
            content: none !important;
        }

        .nav-lines-container {
            position: relative;
            width: 80px;
            /* Reduzido de 120px */
            margin: 0 8px;
            /* Reduzido de 10px */
            height: 2px;
            background-color: #002471;
            overflow: hidden;
        }

        .nav-line-overlay {
            position: absolute;
            top: 0;
            left: 10px;
            width: 10px;
            /* Reduzido de 20px - Largura do corte */
            height: 100%;
            background-color: white;
            transition: transform 0.3s ease-out;
            transform: translateX(calc(var(--slide-position, 0) * 16px));
            /* Ajustado para o novo tamanho */
        }

        /* Animação para a direita */
        .slide-right {
            transform: translateX(10px);
        }

        /* Animação para a esquerda */
        .slide-left {
            transform: translateX(-10px);
        }

        /* Adicionando estilos para o hover dos botões */
        .btn-custom {
            transition: all 0.3s ease;
        }

        .btn-custom:hover .toggle-icon {
            color: #FFA500 !important;
            /* Cor amarela */
        }

        .btn-custom:hover {
            color: white !important;
            /* Cor amarela */
        }

        /* Estilos específicos para a navegação customizada */
        #customNav {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            margin-top: 8px;
        }

        #customNav .nav-arrow {
            width: 40px;
            /* Aumentado de 30px */
            height: 40px;
            /* Aumentado de 30px */
            border-radius: 50%;
            border: none;
            background-color: #002471;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
            font-size: 24px;
            /* Aumentado para a seta ficar maior */
            line-height: 0;
            /* Ajuda na centralização vertical */
            padding-bottom: 3px;
            /* Ajuste fino para centralização vertical */
        }

        #customNav .nav-arrow:hover {
            background-color: #001a52;
        }

        #customNav .nav-lines-container {
            position: relative;
            width: 80px;
            margin: 0 8px;
            height: 2px;
            background-color: #002471;
            overflow: hidden;
        }

        #customNav .nav-line-overlay {
            position: absolute;
            top: 0;
            left: 10px;
            width: 10px;
            height: 100%;
            background-color: white;
            transition: transform 0.3s ease-out;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            #customNav {
                padding: 2px;
                margin-top: 6px;
            }

            #customNav .nav-arrow {
                width: 25px;
                height: 25px;
                font-size: 14px;
            }

            #customNav .nav-lines-container {
                width: 60px;
                margin: 0 6px;
            }
        }

        @media (max-width: 1280px) and (max-height: 1024px) {
            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 60px !important;
                margin-top: 30px !important;
                /* Reduzido de 60px para 30px */
            }
        }

        @media (max-width: 1366px) and (max-height: 768px) {
            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 60px !important;
                margin-top: 30px !important;
                /* Reduzido de 60px para 30px */
            }
        }

        @media (max-width: 1440px) and (max-height: 900px) {
            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 60px !important;
                margin-top: 30px !important;
                /* Reduzido de 60px para 30px */
            }
        }

        @media (max-width: 767px) {
            .d-flex.flex-column.justify-content-center.align-items-start.p-3 {
                text-align: center !important;
                align-items: center !important;
                padding: 20px !important;
            }

            .d-flex.flex-column.justify-content-center.align-items-start.p-3 h3 {
                font-size: 1.5rem !important;
                text-align: center !important;
                margin-bottom: 15px !important;
            }

            .d-flex.flex-column.justify-content-center.align-items-start.p-3 h1 {
                font-size: 2rem !important;
                text-align: center !important;
                margin-bottom: 25px !important;
            }

            .d-flex.flex-column.justify-content-center.align-items-start.p-3 .appointment-btn-topo {
                margin: 0 auto !important;
                display: block !important;
                width: 80% !important;
                max-width: 300px !important;
                text-align: center !important;
                font-size: 14px !important;
            }

            .d-flex.justify-content-center.align-items-start.position-relative img {
                width: 100% !important;
                margin-top: 30px !important;
            }
        }

        @media (max-width: 1440px) and (max-height: 900px) {
            .container .row .col-md-7 img {
                transform: translateY(0px);
            }
        }

        @media (max-width: 1366px) and (max-height: 768px) {
            .container .row .col-md-7 img {
                transform: translateY(30px);
            }
        }

        @media (max-width: 1280px) and (max-height: 1024px) {
            .container .row .col-md-7 img {
                transform: translateY(25px);
            }
        }

        @media (max-width: 767px) {
            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 15px !important;
                text-align: center;
                order: 2;
                /* Move o texto para depois da navegação */
            }


            .nav-container {
                justify-content: center;
                margin: 20px 0;
            }

            /* Centraliza os textos em dispositivos móveis */
            .mobile-text,
            h2 {
                text-align: center;
            }

            #texto-centralizado {
                text-align: center !important;
            }

            /* Centraliza o botão em dispositivos móveis */
            .mt-4.d-flex.justify-content-start {
                justify-content: center !important;
            }
        }

        /* Por padrão, ocultar o elemento */
        /* Ajustes responsivos para a seção do carrossel */
        @media (max-width: 767px) {

            /* Ajustes do container principal */
            .background-section {
                height: auto !important;
                padding: 40px 0;
            }

            /* Ajustes do título */
            .section-title {
                text-align: center !important;
                margin-left: 0 !important;
                padding: 0 20px;
            }

            .section-title h2 {
                font-size: 2rem !important;
            }

            .section-title h3 {
                font-size: 1.5rem !important;
            }

            /* Ajustes do carrossel */
            #carouselExampleSlidesOnly {
                max-width: 90% !important;
                margin: 30px auto !important;
            }

            /* Ajustes dos slides */
            .carousel-item {
                min-height: 280px;
            }

            .carousel-item .d-flex {
                padding: 20px;
            }

            /* Ajustes do conteúdo dos slides */
            .carousel-item h5 {
                font-size: 1.2rem;
                margin-bottom: 15px;
            }

            .carousel-item p {
                font-size: 0.9rem;
                margin-bottom: 20px;
                padding: 0 10px;
            }

            .carousel-item .icon-animation {
                width: 40px !important;
                height: 40px !important;
            }

            /* Ajuste do botão "Teste gratuitamente" */
            .mt-4.d-flex.justify-content-start {
                margin-left: 0 !important;
                justify-content: center !important;
                padding: 0 20px;
            }

            .btn-orange {
                width: 100%;
                max-width: 300px;
                margin: 20px auto;
            }
        }

        /* Ajustes para tablets */
        @media (min-width: 768px) and (max-width: 991px) {
            .background-section {
                height: auto !important;
                padding: 60px 0;
            }

            .section-title {
                margin-left: 10% !important;
            }

            #carouselExampleSlidesOnly {
                margin: 40px auto 0 10% !important;
            }

            .mt-4.d-flex.justify-content-start {
                margin-left: 15% !important;
            }
        }

        /* Ajustes para telas muito pequenas */
        @media (max-width: 375px) {
            .section-title h2 {
                font-size: 1.7rem !important;
            }

            .section-title h3 {
                font-size: 1.3rem !important;
            }

            .carousel-item {
                min-height: 300px;
            }

            .carousel-item h5 {
                font-size: 1.1rem;
            }

            .carousel-item p {
                font-size: 0.85rem;
            }
        }


        #carouselHove {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border-radius: 30px;
        }

        #carouselHove:hover {
            box-shadow:
                0 15px 30px rgba(0, 0, 0, 0.4),
                0 5px 15px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            border-radius: 30px;
        }

        #carouselHove:hover::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.15);
            z-index: 1;
            border-radius: 30px;
        }

        #carouselHove .carousel-item .icon-animation {
            transition: all 0.3s ease;
        }

        #carouselHove:hover .icon-animation {
            transform: scale(1) translateY(-3px);
            /* Reduzido de 1.2/10px para 1.1/5px */
            filter: drop-shadow(0 5px 10px rgba(0, 0, 0, 0.15));
            /* Reduzido de 10px/15px para 5px/10px */
        }

        /* Estilo para o GIF */
        .gif-cliente {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 3;
            /* Acima da imagem estática */
            pointer-events: none;
            /* Permite que o clique passe através do GIF */
        }

        /* Mostrar GIF no hover */
        .card-item-video:hover .gif-cliente {
            opacity: 1;
        }

        /* Quando o vídeo estiver ativo, esconder o GIF */
        .card-item-video.video-active .gif-cliente {
            display: none;
        }

        /* Ajuste para dispositivos móveis */
        @media (max-width: 767px) {
            .gif-cliente {
                left: 50px;
                width: 75%;
            }
        }

        .gif-cliente {
            border-radius: 30px;
        }

        .button-container {
            position: relative;
            margin-bottom: 1rem;
        }

        .btn-custom {
            position: relative;
            transition: all 0.8s ease-in-out;
            /* Aumentado para 0.8s e adicionado ease-in-out */
            border: 1px solid #dee2e6;
            width: 100%;
        }

        .btn-custom.active {
            background-color: #002471;
            color: white;
            border-radius: 30px 30px 0 0;
            z-index: 3;
            position: relative;
        }

        .info-extra {
            position: absolute;
            left: 1px;
            /* Adicionado margem à esquerda */
            right: 1px;
            /* Adicionado margem à direita */
            background-color: #002471;
            color: white;
            padding: 0;
            border-radius: 0 0 30px 30px;
            transition: all 0.8s ease-in-out;

            opacity: 0;
            visibility: hidden;
            transform: translateY(-20px);
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-height: 0;
            overflow: hidden;
            margin-top: -25px;
        }

        .btn-custom.active+.info-extra {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            margin-top: -25px;
            padding: 20px;
            max-height: 300px;
            border-radius: 0 0 30px 30px;
            /* Mantém as bordas inferiores arredondadas quando visível */
        }

        .toggle-icon {
            transition: transform 0.8s ease-in-out;
            /* Aumentado para 0.8s e adicionado ease-in-out */
        }

        .btn-custom.active .toggle-icon {
            transform: rotate(90deg);
        }

        /* Ajuste para garantir que os botões não ativos fiquem abaixo */
        .button-container:not(:has(.btn-custom.active)) {
            z-index: 1;
        }

        /* Ajuste para rotação do ícone */
        .toggle-icon {
            transition: transform 0.8s ease-in-out;
        }

        /* Rotaciona 270 graus quando ativo (aponta para cima) */
        .btn-custom.active .toggle-icon {
            transform: rotate(270deg) !important;
        }

        /* Ajustes para dispositivos móveis */
        @media (max-width: 767px) {
            .button-container {
                width: 100%;
            }

            .btn-custom {
                margin-left: 0 !important;
                /* Remove margem lateral em mobile */
                width: 100%;
            }

            .info-extra {
                left: -17px !important;
                /* Remove offset lateral */
                right: 0 !important;
                /* Remove offset lateral */
                width: 300px !important;
                /* Ocupa largura total */
                margin: -40px auto 0;
                /* Centraliza e mantém espaçamento vertical */
                text-align: center;
                /* Centraliza o texto */
            }

            .info-extra img {
                margin: 0 auto 10px;
                /* Centraliza a imagem */
                display: block;
                /* Permite centralização */
            }

            .info-extra h4,
            .info-extra p {
                text-align: center;
                /* Centraliza textos */
            }

            .d-flex.align-items-center {
                justify-content: center;
                /* Centraliza conteúdo do botão */
            }
        }



        /* Estilo para o container do vídeo */
        .card-item-video {
            position: relative;
            cursor: pointer;
        }

        /* Estilo para o ícone de play */
        .play-icon {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            /* Reduzido de 80px */
            height: 60px;
            /* Reduzido de 80px */
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 4;
            transition: all 0.3s ease;
        }

        .play-icon i {
            color: #002471;
            font-size: 30px;
            /* Reduzido de 40px */
            margin-left: 5px;
        }

        /* Efeito hover no ícone */
        .card-item-video:hover .play-icon {
            background-color: rgba(255, 255, 255, 1);
            transform: translate(-50%, -50%) scale(1.1);
        }

        /* Ocultar o ícone quando o vídeo estiver ativo */
        .card-item-video.video-active .play-icon {
            display: none;
        }

        /* Animação do título e ícone */

        .info-extra img {
            opacity: 0;
            transform: translateX(-100%);
            transition: none;
            /* Remove qualquer transição existente */
        }

        /* Quando o botão está ativo, anima o título e o ícone */

        .btn-custom.active+.info-extra img {
            animation: slideInTitle 1.2s ease-in-out forwards;
        }

        /* Delay diferente para cada elemento */
        .btn-custom.active+.info-extra img {
            animation-delay: 0.3s;
            /* Ícone aparece primeiro */
        }

        .btn-custom.active+.info-extra h4 {
            animation-delay: 0.5s;
            /* Título aparece depois */
        }

        @keyframes slideInTitle {
            0% {
                opacity: 0;
                transform: translateX(-100%);
                filter: blur(4px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
                filter: blur(0);
            }
        }

        /* Reset da animação quando o botão é desativado */
        .btn-custom:not(.active)+.info-extra h4,
        .btn-custom:not(.active)+.info-extra img {
            opacity: 0;
            transform: translateX(-100%);
            animation: none;
        }

        .swiper-slide.last-slide {
            cursor: pointer;
            transition: all 0.5s ease;
            position: relative;
            width: 16.66%;
            transform: translateX(0);
        }

        .swiper-slide.last-slide.expanded {
            width: 121% !important;
            transition: all 0.5s cubic-bezier(0.18, 0.89, 0.32, 1.28);
            transform: translateX(-80%);
            z-index: 10;
        }

        @media (max-width: 1280px) and (max-height: 1024px) {
            .swiper-slide.last-slide.expanded {
                width: 101% !important;
            }
        }

        @media (main-width: 1366px) and (max-height: 768px) {
            .swiper-slide.last-slide.expanded {
                width: 100% !important;
            }
        }

        @media (width: 1440px) and (max-height: 900px) {
            .swiper-slide.last-slide.expanded {
                width: 117% !important;
            }
        }

        @media (max-width: 767px) {
            .swiper-slide.last-slide.expanded {
                margin-left: 110px;
            }
        }


        .swiper-slide.last-slide .stats-item-segmentos {
            padding: 0 5px 5px 5px;
            /* Reduzido ainda mais */
            transition: padding 0.5s ease;
            transform: translateX(0);
        }

        .swiper-slide.last-slide.expanded .stats-item-segmentos {
            padding: 0 10px 5px 10px;

            /* Reduzido significativamente */
            transition: padding 0.5s ease;
            transform: translateX(0);
        }

        /* Ajustes adicionais para tornar o conteúdo ainda mais compacto */
        .swiper-slide.last-slide .stats-item-segmentos .mt-3 {
            margin-top: 0.25rem !important;
            /* Reduzido pela metade */
        }

        .swiper-slide.last-slide .stats-item-segmentos ul {
            margin-bottom: 0.25rem;
            /* Reduzido pela metade */
            line-height: 1.2;
            /* Reduz o espaço entre linhas */
        }

        .swiper-slide.last-slide .stats-item-segmentos li {
            margin-bottom: 0.15rem;
            /* Reduz espaço entre itens da lista */
            font-size: 0.9em;
            /* Reduz levemente o tamanho da fonte */
        }

        .swiper-slide.last-slide.expanded .stats-item-segmentos .imgtop,
        .swiper-slide.last-slide.expanded .stats-item-segmentos .original-text-top {
            display: none;
        }

        .swiper-slide.last-slide.expanded .stats-item-segmentos .ocultar {
            display: flex;
            transition: display 0s ease 0.5s;
        }

        .swiper-slide.last-slide .stats-item-segmentos .ocultar {
            display: none;
            transition: display 0s ease 0.5s;
        }

        /* Ajustes para animações mais suaves do Swiper */
        .swiper-slide {
            transition: transform 1.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            will-change: transform;
        }

        .swiper-wrapper {
            transition-timing-function: cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        }

        #botao-mais-duvidas {
            background-color: #e28f1c;
            color: white;
            transition: all 0.3s ease;
            border: none;
            /* Remove a borda preta */
        }

        #botao-mais-duvidas:hover {
            background-color: white !important;
            color: #e28f1c !important;
        }

        .img-carousel {
            width: 100px;
            /* Reduz a largura da imagem para 100px */
            height: auto;
            /* Mantém a proporção */
            margin: 10px;
            /* Adiciona um pequeno espaçamento */
            transition: transform 0.3s ease;
            /* Suaviza qualquer transformação */
        }

        .img-carousel:hover {
            transform: scale(1.05);
            /* Opcional: adiciona um pequeno efeito hover */
        }

        .icon-card {
            display: flex;
            justify-content: center;
            /* Centraliza horizontalmente */
            align-items: center;
            /* Centraliza verticalmente */
            padding: 10px;
        }

        /* Ajuste para imagens em dispositivos móveis */
        @media (max-width: 767px) {
            .img-carousel {
                width: 150px !important;
                /* Aumenta a largura em dispositivos móveis */
                height: 50px !important;
                margin: px !important;
                /* Aumenta o espaçamento */
            }

            .icon-card {
                padding: 15px !important;
                /* Aumenta o padding do container */
            }

            /* Ajusta o layout do grid para melhor visualização */
            .carousel-item .col-6 {
                flex: 0 0 100% !important;
                /* Faz cada item ocupar 100% da largura */
                max-width: 100% !important;
            }
        }


        @media (max-width: 768px) {
            #header {
                height: auto;
                min-height: 0vh;
                /* Reduzido de 100vh para 80vh */
                padding: 20px 0;
                /* Reduzido de 30px para 20px */
            }

            #hero #title-home {
                margin-top: 30px;
                /* Reduzido de 60px */
                margin-left: 0;
            }

            .estilo-banner-t {
                margin-top: 0.5rem !important;
                /* Reduzido de 1rem */
            }

            .estilo-banner-p {
                margin-top: 2rem !important;
                /* Reduzido de 5rem */
                margin-bottom: 2rem !important;
                /* Reduzido de 5rem */
            }
        }

        @media (max-width: 767px) {
            .col-md-6.d-flex.flex-column.justify-content-center {
                padding-left: 15px !important;
                text-align: center;
                order: 2;
            }
        }

        /* Ajustes para navegação customizada */
        #customNav {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
        }

        #customNav .nav-lines-container {
            position: relative;
            width: 80px;
            height: 2px;
            background-color: #002471;
            margin: 0 10px;
            overflow: hidden;
        }

        #customNav .nav-line-overlay {
            position: absolute;
            top: 0;
            left: 5px;
            width: 7px;
            height: 100%;
            background-color: white;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }



        #customNav .nav-arrow {
            width: 40px;
            /* Aumentado de 30px */
            height: 40px;
            /* Aumentado de 30px */
            border-radius: 50%;
            border: none;
            background-color: #002471;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
            font-size: 24px;
            /* Aumentado para a seta ficar maior */
            line-height: 0;
            /* Ajuda na centralização vertical */
            padding-bottom: 3px;
            /* Ajuste fino para centralização vertical */
        }



        #customNav,
        #videoNav {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
        }

        #customNav .nav-lines-container,
        #videoNav .nav-lines-container {
            position: relative;
            width: 80px;
            height: 2px;
            background-color: #002471;
            margin: 0 10px;
            overflow: hidden;
        }

        #customNav .nav-line-overlay,
        #videoNav .nav-line-overlay {
            position: absolute;
            top: 0;
            left: 5px;
            width: 7px;
            height: 100%;
            background-color: white;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #customNav .nav-arrow,
        #videoNav .nav-arrow {
            width: 30px;
            /* Aumentado de 30px */
            height: 30px;
            /* Aumentado de 30px */
            border-radius: 50%;
            border: none;
            background-color: #002471;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
            font-size: 24px;
            /* Aumentado para a seta ficar maior */
            line-height: 0;
            /* Ajuda na centralização vertical */
            padding-bottom: 5px;
            /* Ajuste fino para centralização vertical */
        }


        .config-input {
            border-color: #c7c7c7;
            font-size: 15px;
            display: initial !important;
            padding: 18px;
        }

        .main-btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            border: 1px solid #0072d6;
            padding: 0 40px;
            font-size: 15px;
            line-height: 48px;
            border-radius: 50px;
            color: #fff;
            cursor: pointer;
            z-index: 5;
            -webkit-transition: all 0.3s ease-out 0s;
            -moz-transition: all 0.3s ease-out 0s;
            -ms-transition: all 0.3s ease-out 0s;
            -o-transition: all 0.3s ease-out 0s;
            transition: all 0.3s ease-out 0s;
            -webkit-box-shadow: 0px 5px 8px 0px rgb(28 85 224 / 55%);
            -moz-box-shadow: 0px 5px 8px 0px rgba(28, 85, 224, 0.55);
            box-shadow: 0px 5px 8px 0px rgb(28 85 224 / 55%);
            background-color: #0072d6;
            text-transform: uppercase;
        }

        /* Ajustes específicos para resoluções 1333x768 e 1366x768 */
        @media (max-width: 1366px) and (max-height: 768px) {
            #header {
                padding-top: 60px;
                /* Reduzido de 90px */
            }

            .logo-m {
                max-width: 180px;
                /* Reduz o tamanho do logo */
            }

            #hero #title-home {
                margin-top: 20px;
            }

            .estilo-banner-t {
                font-size: 2.2rem;
                /* Reduz o tamanho do título */
                line-height: 1.3;
            }

            .estilo-banner-p {
                font-size: 1.1rem;
                /* Reduz o tamanho do parágrafo */
                margin-top: 2rem !important;
                margin-bottom: 2rem !important;
            }

            #botao-home {
                padding: 10px 20px;
                /* Reduz o padding do botão */
                font-size: 1rem;
            }

            .appointment-btn-topo {
                padding: 8px 16px;
                font-size: 0.9rem;
            }

            .nav-link {
                font-size: 1.2rem !important;
                /* Reduz o tamanho da fonte do menu */
            }
        }

        /* Ajuste específico para 1333x768 */
        @media (max-width: 1333px) and (max-height: 768px) {
            #header {
                padding-top: 55px;
                /* Ligeiramente menor que 1366x768 */
            }

            .logo-m {
                max-width: 170px;
                /* Ligeiramente menor */
            }

            .estilo-banner-t {
                font-size: 2.1rem;
                /* Ligeiramente menor */
            }
        }

        /* Ajustes responsivos gerais */
        @media (max-width: 767px) {

            /* Ajustes de texto */
            h1 {
                font-size: 2rem !important;
            }

            h2 {
                font-size: 1.75rem !important;
            }

            h3 {
                font-size: 1.2rem !important;
            }

            p {
                font-size: 1rem !important;
            }

            /* Ajustes de containers e seções */
            .container {
                padding: 0 15px;
            }

            .section-title {
                text-align: center !important;
                margin-left: 0 !important;
                padding: 0 20px;
            }

            /* Ajustes de altura para seções */
            .background-section,
            #gestao-pedidos {
                height: auto !important;
                min-height: auto !important;
                padding: 40px 0;
            }

            /* Ajustes de botões */
            .btn-custom,
            .btn-orange,
            #botao-home {
                width: 100%;
                max-width: 300px;
                margin: 10px auto;
                display: block;
            }

            /* Ajustes de imagens */
            .img-fluid {
                max-width: 100%;
                height: auto;
                margin: 20px auto;
            }
        }

        /* Ajustes para tablets */
        @media (min-width: 768px) and (max-width: 991px) {
            .container {
                max-width: 95%;
            }

            .col-md-6 {
                padding: 20px;
            }

            .section-title {
                margin-left: 5% !important;
            }
        }

        /* Ajustes específicos para carrossel */
        @media (max-width: 767px) {
            #customCarousel .carousel-item .d-flex {
                flex-direction: column;
            }

            .icon-card {
                width: 100%;
                margin: 10px 0;
            }

 
        }

        /* Ajustes para navegação */
        @media (max-width: 991px) {
            #navbar {
                display: none !important;
            }

            .navbar-mobile {
                display: block;
            }
        }

        /* Ajustes específicos para resoluções 1366x768 */
        @media (max-width: 1366px) and (max-height: 768px) {

            /* Ajustes para o carrossel de logos */
            #customCarousel .carousel-inner {
                display: flex;
                align-items: center;
                width: 100%;
            }

            #customCarousel .carousel-item {
                display: flex !important;
                justify-content: space-between;
                width: 100%;
                padding: 0;
            }

            #customCarousel .row {
                display: flex;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            /* Ajustes para os containers dos logos */
            #customCarousel .col-md-3 {
                flex: 1;
                padding: 5px;
                max-width: 180px;
                margin: 0 8px;
            }

            #customCarousel .icon-card {
                background-color: #e6e6e6;
                border-radius: 20px;
                padding: 10px;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 60px;
                width: 100%;
            }

            #customCarousel .icon-card img {
                max-width: 75%;
                height: auto;
                object-fit: contain;
            }

            /* Ajuste do container principal */
            .container {
                max-width: 100%;
                padding: 0 15px;
            }
        }

        /* Ajustes para o container flex em dispositivos móveis */
        @media (max-width: 767px) {
            .d-flex.flex-column.flex-md-row {
                margin-left: 0 !important;
                padding: 15px !important;
                /* Reduzido de 20px para 15px */
                flex-direction: column !important;
                min-height: auto !important;
                /* Permite que a altura seja determinada pelo conteúdo */
            }

            /* Ajustes para o bloco de texto */
            .d-flex.flex-column.justify-content-center.align-items-start {
                text-align: center !important;
                align-items: center !important;
                padding: 10px !important;
                /* Reduzido de 15px para 10px */
            }

            /* Ajusta tamanho das fontes */
            .d-flex.flex-column.justify-content-center h3 {
                font-size: 1.2rem !important;
                /* Reduzido de 1.5rem */
                text-align: center !important;
                margin-bottom: 10px;
                /* Reduzido de 15px */
            }

            .d-flex.flex-column.justify-content-center h1 {
                font-size: 2rem !important;
                /* Reduzido de 2.5rem */
                text-align: center !important;
                margin-bottom: -15px;
                /* Reduzido de 20px */
                /* margin-left: 30px; */
            }

            /* Ajustes para o botão */
            #botao-home.appointment-btn-topo {
                width: 100% !important;
                font-size: 1rem !important;
                padding: 12px 15px !important;
                margin: 15px auto !important;
                text-align: center !important;
                min-width: 200px;
                max-width: 90%;
            }

            /* Ajustes para o bloco de imagem */
            .d-flex.justify-content-center.align-items-start {
                margin-top: 20px !important;
                /* Reduzido de 30px */
                width: 100% !important;
            }

            .d-flex.justify-content-center.align-items-start img {
                max-width: 80% !important;
                /* Reduzido de 90% */
                height: auto !important;
                margin: 0 auto !important;
            }
        }

        @media (max-width: 360px) {
            .button-container .btn-custom {
                font-size: 0.6rem !important;
                /* Reduz o tamanho da fonte dos botões */
                padding: 8px 12px !important;
                /* Reduz o padding dos botões */
                margin-left: 0px !important;
            }

            .btn-custom span {
                margin-left: 0px !important;
            }

            element.style {
                width: 30px;
                height: 30px;
                margin-right: 8px;
            }

            .info-extra {
                left: 0px !important;
                right: 0 !important;
                width: 100%;
                margin: -40px auto 0;
                text-align: center;
            }
        }

        @media (max-width: 360px) {
            .info-extra {
                left: 0px !important;
                right: 0 !important;
                width: 100% !important;
                margin: -40px auto 0;
            }
        }

        /* Ajustes para telas muito pequenas (smartphones) */
        @media (width: 375px) {
            .button-container .btn-custom {
                font-size: 0.8rem;
                /* Reduz o tamanho da fonte dos botões */
                padding: 8px 12px;
                /* Reduz o padding dos botões */
                margin-left: 0 !important;
                /* Remove margem lateral em telas pequenas */
            }


            .button-container .btn-custom img {
                width: 25px;
                /* Reduz o tamanho dos ícones */
                height: 25px;
                margin-right: 6px;
            }

            .info-extra {
                left: 0 !important;
                /* Ajusta posicionamento */
                right: 0 !important;
                width: 100%;
                font-size: 0.85rem;
                /* Reduz tamanho do texto na info extra */
            }

            .info-extra h4 {
                font-size: 1rem;
                /* Reduz tamanho do título na info extra */
            }

            .info-extra p {
                font-size: 0.8rem;
                /* Reduz tamanho do texto descritivo */
            }

            .info-extra img {
                width: 30px;
                /* Reduz tamanho da imagem na info extra */
                height: 30px;
            }

            #botao-home.appointment-btn-topo {
                font-size: 0.9rem !important;
                padding: 10px 12px !important;
            }
        }

        /* Ajustes para telas ainda menores */
        @media (max-width: 320px) {
            .button-container .btn-custom {
                font-size: 0.7rem;
                padding: 6px 10px;
            }

            .button-container .btn-custom img {
                width: 20px;
                height: 20px;
                margin-right: 4px;
            }

            .info-extra h4 {
                font-size: 0.9rem;
            }

            .info-extra p {
                font-size: 0.75rem;
            }
        }

        .carousel-item {
            transition: transform 0.5s ease-in-out !important;
            /* Ajuste a duração da transição aqui */
        }

        /* Ajustes específicos para resoluções 1366x768 */
        @media (max-width: 1366px) and (max-height: 768px) {
            #customCarousel .icon-card {
                margin: 0 20px !important;
                /* Reduzido de 30px para 20px */
                background-color: #d3d3d3 !important;
                padding: 15px !important;
                /* Reduzido de 20px para 15px */
                border-radius: 30px !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                width: 260px !important;
                height: 80px !important;
            }
        }

        /* Ajustes específicos para resoluções 1366x768 */
        @media (max-width: 1366px) and (max-height: 768px) {
            #customCarousel .icon-card {
                margin: 0 10px !important;
                background-color: #F1F2F4 !important;
                padding: 15px !important;
                border-radius: 30px !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                width: 100% !important;
                height: 70px !important;
                margin-top: 50px !important;
            }

            #customCarousel .img-carousel {
                width: 80px !important;
                height: 80px !important;
                object-fit: contain !important;
            }

            #customCarousel .row {
                gap: 15px !important;
            }

            #customCarousel .carousel-item {
                padding: 20px 0 !important;
            }
        }

        /* Ajuste para ícones em telas de celulares */
        @media (max-width: 767px) {
            .info-extra img {
                width: 35px !important;
                /* Ajustado para 35px em telas pequenas */
                height: 35px !important;
                /* Ajustado para 35px em telas pequenas */
            }
        }

        /* Ajustes para transições ultra suaves do carousel */
        .carousel-item {
            transition: transform 1.5s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            will-change: transform, opacity;
        }

        .carousel-item.active {
            opacity: 1;
        }

        .carousel .row {
            transition: all 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
        }

        .icon-card {
            transition: all 1s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform-origin: center;
            backface-visibility: hidden;
            perspective: 1000px;
        }

        .carousel-item.active .icon-card {
            animation: smoothFadeInScale 1.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes smoothFadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.95) translateY(10px);
                filter: blur(2px);
            }

            50% {
                opacity: 0.7;
                transform: scale(1.05) translateY(-5px);
                filter: blur(0px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
                filter: blur(0px);
            }
        }

        /* Ajuste para suavizar a transição entre slides */
        .carousel-inner {
            perspective: 2000px;
        }

        .carousel-item {
            transform-style: preserve-3d;
        }

        #carouselHove h5 {
            transition: color 0.3s ease;
        }

        #carouselHove:hover h5 {
            color: #e28f1c !important;
        }

        .icon-card {
            transition: transform 0.5s, opacity 0.5s;
        }

        .carousel-inner .row {
            overflow: hidden;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .slide-item {
            transition: all 0.5s ease;
            position: relative;
        }

        .icon-card {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px;
        }

        .img-carousel {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        .carousel-container {
            width: 100%;
            overflow: hidden;
            position: relative;
            margin: 0 auto;
            max-width: 100vw;
            /* Limita a largura máxima */
        }

        .carousel-inner {
            width: 100%;
            position: relative;
            overflow: hidden;
            /* Garante que o conteúdo não vaze */
        }

        .carousel-track {
            display: flex;
            transition: transform 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
        }

        .carousel-slide {
            flex: 0 0 25%;
            min-width: 25%;
            padding: 10px;
            box-sizing: border-box;
            opacity: 1;
            transition: opacity 1.5s ease;
        }

        .icon-card {
            background: #f0f0f0;
            border-radius: 30px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 1.5s ease;
            margin: 0 auto;
            /* Centraliza o card */
            max-width: 100%;
            /* Evita que o card ultrapasse o container */
        }

        .img-carousel {
            width: 100px;
            height: 100px;
            object-fit: contain;
            transition: all 1.5s ease;
        }

        /* Responsividade ajustada */
        @media (max-width: 768px) {
            .carousel-container {
                padding: 0;
                /* Remove padding em telas pequenas */
                overflow-x: hidden;
                /* Previne scroll horizontal */
            }

            .carousel-slide {
                flex: 0 0 100%;
                min-width: 100%;
                padding: 5px;
                /* Reduz o padding em telas menores */
            }

            .icon-card {
                padding: 10px;
                width: 90%;
                /* Reduz largura do card */
                margin: 0 auto;
            }

            .img-carousel {
                width: 60px;
                /* Reduz tamanho da imagem */
                height: 60px;
            }
        }

        /* Ajuste específico para telas muito pequenas */
        @media (max-width: 320px) {
            .carousel-slide {
                padding: 2px;
            }

            .icon-card {
                padding: 8px;
                width: 85%;
            }

            .img-carousel {
                width: 50px;
                height: 50px;
            }
        }

        /* Tablets */
        @media (min-width: 769px) and (max-width: 1024px) {
            .carousel-slide {
                flex: 0 0 50%;
                min-width: 50%;
            }

            .icon-card {
                width: 95%;
            }
        }

        /* Previne bugs em diferentes orientações do dispositivo */
        @media screen and (orientation: landscape) and (max-height: 500px) {
            .carousel-container {
                max-height: 80vh;
            }

            .icon-card {
                padding: 10px;
            }

            .img-carousel {
                width: 40px;
                height: 40px;
            }
        }

        /* Ajuste para transições ultra rápidas do carousel */
        #carouselExampleSlidesOnly .carousel-item {
            transition: transform 0.7s ease-in-out !important;
        }

        /* Garante que a animação seja aplicada também ao entrar */
        #carouselExampleSlidesOnly .carousel-item.active {
            transition: transform 0.7s ease-in-out !important;
        }

        @media (max-width: 767px) {
            .info-extra img {
                width: 35px !important;
                height: 35px !important;
            }
            
            .swiper.mySwiper {
                margin-top: 5rem; /* Adiciona margem superior em dispositivos móveis */
            }
        }

        /* Espaçamento apenas para dispositivos móveis */
        @media (max-width: 767px) {
            #videoNav {
                margin-top: 10rem !important; /* Força a aplicação da margem */
            }
            
            .mobile-spacing-nav {
                margin-top: 1rem !important; /* Força a aplicação da margem */
            }
        }

    </style>



    <script src="https://www.plugchat.com.br/widget/8388f5b1-be20-484a-8722-941ecc48fe3c/plug-float.js"></script>

</head>

<div id="preloader"></div>

<body>
    <!-- Modal  -->

    <?php include "./assets/modal/modal-cadastro.html"; ?>
    <?php include "./assets/modal/modal-termos-uso.html"; ?>
    <?php include "./assets/modal/modal-token.html"; ?>
    <header id="header" class="py-3">
        <div class="container d-flex align-items-center">
            <!-- Logo -->
            <a href="#" class="logo me-auto">
                <img src="assets/img/logo-easy.png" alt="EasyRen - Rensoftware" title="EasyRen - Rensoftware"
                    class="img-fluid logo-m ms-5">
            </a>

            <!-- Botão toggle para mobile -->
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar"
                aria-controls="sidebar">
                <i class="bi bi-list"></i>
            </button>

            <!-- Menu para desktop -->
            <nav id="navbar" class="navbar order-last order-lg-0 d-none d-lg-flex">
                <ul>
                    <li><a class="nav-link scrollto active" href="./pages/planos.php" style="font-size: 1.5rem;">Planos</a></li>
                    <li><a class="nav-link scrollto" href="https://web.whatsapp.com/send?phone=556384121040&text=Olá, estou entrando em contato pelo site" target="blank" style="font-size: 1.5rem;">Contato</a></li>
                </ul>
            </nav>

            <!-- Botão Entrar para desktop -->
            <a href="https://app.easyren.com.br/Autenticacao/IdentificaEmpresa" target="_blank"
                class="appointment-btn-topo scrollto d-none d-lg-block ms-5">Entrar</a>

        </div>

        <!-- Sidebar para mobile -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="sidebarLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="./pages/planos.php" style="font-size: 1.5rem; color: #002471;">Planos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://api.whatsapp.com/send?phone=556384121040&text=Olá, estou entrando em contato pelo site" target="blank" style="font-size: 1.5rem;">Contato</a>
                    </li>
                    <li class="nav-item mt-3">
                        <a href="https://app.easyren.com.br/Autenticacao/IdentificaEmpresa" target="_blank"
                            class="btn btn-primary w-100">Entrar</a>
                    </li>
                </ul>
            </div>
        </div>

        <div id="hero" class="align-items-center"> <!-- Adicionada a classe mt-5 -->
            <div class="container">
                <div class="row align-items-center">
                    <!-- Texto -->
                    <div id="title-home" class="col-lg-6 col-md-12 text-start animate__animated animate__fadeInLeft">
                        <div id="text-home">
                            <h1 class="text-white estilo-banner-t">
                                Soluções inteligentes para gestão empresarial, ao seu alcance.
                            </h1>
                            <p class="mt-3 estilo-banner-p mt-5 mb-5">
                                Descubra o Easyren: o sistema de gestão web que combina praticidade e resultados
                                concretos.
                            </p>

                        </div>
                        <div>
                            <a href="#" id="botao-home" class=" "
                                data-bs-toggle="modal" data-bs-target="#formularioModal">
                                Explore o Easyren gratuitamente
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>



    <main id="main">

        <section id="why-us" class="why-us">
            <div class="container">

            </div>
        </section>


        <section id="" class="bg-categorias separador-interno-50 topomargin">
            <div class="container" id="" style="max-width: 1140px;">
                <div class="d-flex justify-content-center mb-4">
                    <span>
                        <img src="./assets/icones/icones neos/grafico.png" alt="Ícone de gráfico estatístico"
                            style="width: 80px; height: 80px; margin: 20px;">
                    </span>
                </div>

                <div class="section-title mb-4" style="margin-left: -30px;">
                    <h2 style="font-size: 3rem; color: #002471; font-weight: bold;">Uma solução completa</h2>
                    <h2 style="font-size: 3rem; color: #002471; font-weight: bold;">para o seu negócio.</h2>
                </div>

                <div class="d-flex flex-column flex-md-row"
                    style="background-color: #002471; border-radius: 30px; padding: 5px; margin-left: -50px;">

                    <!-- Bloco de Texto -->
                    <div class="d-flex flex-column justify-content-center align-items-start p-3"
                        style="width: 100%; text-align: left;">
                        <h3 style="color: #ebebeb; font-size: 2.0rem;">Ferramentas versáteis e intuitivas que tornam a gestão mais</h3>
                        <h1 style="color: #e28f1c; font-size: 3.4rem; font-weight: bold;">Simples e eficiente.</h1>
                        <a href="#" id="botao-home" class="appointment-btn-topo btn-light mt-4 scrollto" data-bs-toggle="modal"
                            data-bs-target="#formularioModal"
                            style="width: auto; padding: 10px 20px; text-align: left;">Teste
                            gratuitamente</a>
                    </div>

                    <!-- Bloco de Imagem -->
                    <div class="d-flex justify-content-center align-items-start position-relative"
                        style="width: 100%; margin-top: 20px;">
                        <img src="./assets/imagens/homem tablet.png" alt="" class="img-fluid">
                    </div>

                </div>
            </div>
        </section>

        <section class="bg-categorias separador-interno-30">
            <div class="container">
                <div class="col-md-12">
                    <div class="row justify-content-center">
                        <!-- Título -->
                        <h1 style="color: #002471; font-size: 2.5rem; text-align: center; margin-bottom: 30px; font-weight: bold;">
                            Conheça os segmentos que já atendemos:
                        </h1>

                        <div class="swiper mySwiper2" style="margin-bottom: 20px;">
                            <div class="swiper-wrapper">
                                <!-- Slides existentes com ajustes de tamanho -->
                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone01.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Vestuário</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/vestuario.png" class="img-fluid icones" style="width: 12%;" alt="Vestuário" title="Vestuário"> Vestuários
                                            </h4>
                                            <li style="color: #002471;">Grade de produtos </li>
                                            <li style="color: #002471;">Imagens do produto na venda</li>
                                            <li style="color: #002471;">Emissão de etiquetas </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px; ">
                                        <img src="assets/img/imgfront/icones-segmentos/icone02.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Quiosque</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/quiosque.png" class="img-fluid icones" style="width: 12%;" alt="Quiosque" title="Quiosque"> Quiosque
                                            </h4>
                                            <li style="color: #002471;">PDV Android Compacto</li>
                                            <li style="color: #002471;">Fluxo de caixa simples</li>
                                            <li style="color: #002471;">Controle de pedidos </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone03.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Oficinas</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/oficina.png" class="img-fluid icones" style="width: 12%;" alt="Oficinas" title="Oficinas"> Oficinas
                                            </h4>
                                            <li style="color: #002471;">Ordem de Serviço</li>
                                            <li style="color: #002471;">Estoque Flutuante</li>
                                            <li style="color: #002471;">Comissão</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone04.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Lojas de enxovais</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/travesseiros.png" class="img-fluid icones" style="width: 12%;" alt="Lojas de enxovais" title="Lojas de enxovais"> Lojas de enxovais
                                            </h4>
                                            <li style="color: #002471;">Grade de Produtos</li>
                                            <li style="color: #002471;">Catálogo de Produtos ONLINE</li>
                                            <li style="color: #002471;">Imagens do produto na venda</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone05.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Lojas para presentes</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/surpresa.png" class="img-fluid icones" style="width: 12%;" alt="Lojas para presentes" title="Lojas para presentes"> Lojas para presentes
                                            </h4>
                                            <li style="color: #002471;">Venda simples e rápida</li>
                                            <li style="color: #002471;">Catálogo de Produtos ONLINE</li>
                                            <li style="color: #002471;">Imagens do produto na venda</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone06.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Papelarias</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/papelaria.png" class="img-fluid icones" style="width: 12%;" alt="Papelarias" title="Papelarias"> Papelarias
                                            </h4>
                                            <li style="color: #002471;">Catálogo de Produtos ONLINE</li>
                                            <li style="color: #002471;">Cotação ONLINE</li>
                                            <li style="color: #002471;">Geração de Boleto</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone07.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Lojas de esportes</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/esportes.png" class="img-fluid icones" style="width: 12%;" alt="Lojas de esportes" title="Lojas de esportes"> Lojas de esportes
                                            </h4>
                                            <li style="color: #002471;">Grade de Produtos</li>
                                            <li style="color: #002471;">Catálogo de Produtos ONLINE</li>
                                            <li style="color: #002471;">Imagens do produto na venda</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="stats-item" style="padding: 15px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone08.png" alt="" class="img-fluid ocultarimg" style="max-width: 80%;">
                                        <p class="text-center original-text" style="font-size: 0.9em; color: #002471;">Perfumarias</p>
                                        <ul class="new-text hidden animate__animated animate__fadeIn texto-card" style="font-size: 0.85em;">
                                            <h4 class="ocultar-card">
                                                <img src="assets/img/imgfront/icones-segmentos/perfumaria.png" class="img-fluid icones" style="width: 12%;" alt="Perfumarias" title="Perfumarias"> Perfumarias
                                            </h4>
                                            <li style="color: #002471;">Venda simples e rápida</li>
                                            <li style="color: #002471;">Catálogo de Produtos ONLINE</li>
                                            <li style="color: #002471;">Imagens do produto na venda</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="swiper-slide last-slide">
                                    <div class="stats-item-segmentos" style="background-color: #F1F2F4; border-radius: 30px !important; padding: 12px;">
                                        <img src="assets/img/imgfront/icones-segmentos/icone09.png" alt="" class="img-fluid imgtop" style="max-width: 80%;">
                                        <p class="text-center original-text original-text-top" style="font-size: 0.9em; color: #002471;"><strong>Veja todos os <br> segmentos atendidos</strong></p>

                                        <div class="row ocultar animate__fadeIn">
                                            <div class="col-md-2 text-center mt-3">
                                                <img src="assets/img/imgfront/icones-segmentos/icone-fechar.png" alt="" class="img-fluid">
                                                <p class="text-center original-text" style="color: #002471;"><strong>Veja todos os segmentos atendidos</strong></p>
                                            </div>
                                            <div class="col-md-3 text-start">
                                                <ul class="mt-3">
                                                    <li style="color: #002471;">Acessórios automotivos</li>
                                                    <li style="color: #002471;">Armarinhos em geral</li>
                                                    <li style="color: #002471;">Artigos de festa</li>
                                                    <li style="color: #002471;">Loja de presentes</li>
                                                    <li style="color: #002471;">Artigos vestuário e acessórios</li>
                                                    <li style="color: #002471;">Assistência técnica</li>
                                                    <li style="color: #002471;">Auto elétrica</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-3 text-start">
                                                <ul class="mt-3">
                                                    <li style="color: #002471;">Auto peças</li>
                                                    <li style="color: #002471;">Loja de caça pesca</li>
                                                    <li style="color: #002471;">Loja de esportes</li>
                                                    <li style="color: #002471;">Loja de aviamentos</li>
                                                    <li style="color: #002471;">Revenda de gás</li>
                                                    <li style="color: #002471;">Loja de eletrodomésticos</li>
                                                    <li style="color: #002471;">Loja de enxovais</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-3 text-start">
                                                <ul class="mt-3">
                                                    <li style="color: #002471;">Loja de informática</li>
                                                    <li style="color: #002471;">Loja de ferragens e ferramentas</li>
                                                    <li style="color: #002471;">Loja instrumentos musicais</li>
                                                    <li style="color: #002471;">Loja de bomboniere</li>
                                                    <li style="color: #002471;">Loja de brinquedos</li>
                                                    <li style="color: #002471;">Loja de cosméticos</li>
                                                    <li style="color: #002471;">Loja de lubrificantes</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Navegação customizada -->
                            <div class="nav-container" id="customNav">
                                <button class="nav-arrow" id="prevButton">&#8249;</button>
                                <div class="nav-lines-container">
                                    <div class="nav-line-overlay"></div>
                                </div>
                                <button class="nav-arrow" id="nextButton">&#8250;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="gestao-pedidos" class="gestao-pedidos bg-cliente pt-1 details">
            <div class="container p-4">
                <div class="row align-items-center min-vh-75"> <!-- Adicionado align-items-center e min-vh-75 -->
                    <!-- Primeira coluna -->
                    <div class="col-12 col-md-6 text-start mobile-g-pedidos">
                        <!-- Conteúdo da primeira coluna -->
                    </div>
                    <!-- Segunda coluna -->
                    <div class="col-12 col-md-6 text-start mobile-g-pedidos">
                        <h1 class="button-text mb-4"><strong>Precificação Inteligente</strong></h1>
                        <p class="button-text-p">
                            <span class="n-laranja">Evite prejuízos,</span> eliminando erros na hora de precificar e
                            <span class="n-laranja">garanta preços competitivos</span> que impulsionam o lucro do seu negócio.<br><br>

                            O Easyren é o seu braço direito digital que cuida da parte chata, para
                            <span class="n-laranja">você ter mais tempo livre</span> para
                            <span class="n-laranja">inovar e conquistar</span> clientes!
                        </p>
                    </div>
                </div>
            </div>
        </section>


        <section id="gestao-pedidos" class="gestao-pedidos details separador-interno-50"
            style="padding-top:60px; padding-bottom:60px;">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Coluna da imagem -->
                    <div class="col-md-6 col-12 text-center">
                        <img src="assets/img/imgfront/easyren-gestao.png" title="MD-e Busca NF-e" alt="MD-e Busca NF-e"
                            class="img-fluid" style="width: 114%; max-width: none;">
                    </div>

                    <!-- Coluna do texto -->
                    <div class="col-md-6 col-12">
                        <div class="text-center p-2 bg-white rounded espacamento-horizontal">
                            <h1 class="fs-3 mb-5 alinhamentotexto textobody">
                                O Easyren <span class="highlight" style="color: #e28f1c;">transforma</span> sua gestão
                                em uma
                                <span class="highlight" style="color: #e28f1c;">experiência</span> simples e fácil.
                            </h1>

                            <div class="mt-4 position-relative">
                                <!-- Botão 1 -->
                                <div class="button-container">
                                    <button class="btn btn-custom mb-4" onclick="toggleInfo(this, event)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <img src="./assets/icones/icones neos/financeiro.png" alt="Imagem 1" style="width: 35px; height: 35px; margin-right: 8px;">
                                            <div class="d-flex align-items-center">
                                                <span>Controle financeiro simplificado</span>
                                            </div>
                                            <span class="bi bi-chevron-right toggle-icon"></span>
                                        </div>

                                    </button>

                                    <div class="info-extra">
                                        <img src="./assets/icones/icones neos/financeiro.png" alt="Imagem 1" style="width: 50px; height: 50px; margin-bottom: 10px;">
                                        <h4 style="color:#e28f1c; margin-top: 30px; font-size: calc(0.9rem + .3vw);">Controle financeiro simplificado</h4>
                                        <p>Gerencie suas finanças com facilidade, acompanhe receitas e despesas em tempo real.</p>
                                    </div>
                                </div>

                                <!-- Botão 2 -->
                                <div class="button-container">
                                    <button class="btn btn-custom mb-4" style="margin-left: 80px;" onclick="toggleInfo(this, event)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <img src="./assets/icones/icones neos/estoque.png" alt="Imagem 2" style="width: 35px; height: 35px; margin-right: 8px;">
                                            <div class="d-flex align-items-center">
                                                <span>Gestão de estoque intuitiva</span>
                                            </div>
                                            <span class="bi bi-chevron-right toggle-icon"></span>
                                        </div>
                                    </button>
                                    <div class="info-extra" style="left: 81px; right: -79px;"> <!-- Ajustado apenas para este elemento -->
                                        <img src="./assets/icones/icones neos/estoque.png" alt="Imagem 2" style="width: 50px; height: 50px; margin-bottom: 10px;">
                                        <h4 style="color:#e28f1c; margin-top: 30px; font-size: calc(0.9rem + .3vw);">Gestão de estoque intuitiva</h4>
                                        <p>Controle seu estoque de forma eficiente, com alertas automáticos e relatórios detalhados.</p>
                                    </div>
                                </div>

                                <!-- Botão 3 -->
                                <div class="button-container">
                                    <button class="btn btn-custom mb-4" onclick="toggleInfo(this, event)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <img src="./assets/icones/icones neos/procesos.png" alt="Imagem 3" style="width: 35px; height: 35px; margin-right: 8px;">
                                            <div class="d-flex align-items-center">
                                                <span>Automatização de processos</span>
                                            </div>
                                            <span class="bi bi-chevron-right toggle-icon"></span>
                                        </div>
                                    </button>
                                    <div class="info-extra">
                                        <img src="./assets/icones/icones neos/procesos.png" alt="Imagem 3" style="width: 50px; height: 50px; margin-bottom: 10px;">
                                        <h4 style="color:#e28f1c; margin-top: 30px; font-size: calc(0.9rem + .3vw);">Automatização de processos</h4>
                                        <p>Automatize tarefas repetitivas, economize tempo e aumente a produtividade.</p>
                                    </div>
                                </div>

                                <!-- Botão 4 -->
                                <div class="button-container">
                                    <button class="btn btn-custom mb-4" style="margin-left: 80px;" onclick="toggleInfo(this, event)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <img src="./assets/icones/icones neos/pdv.png" alt="Imagem 4" style="width: 35px; height: 35px; margin-right: 8px;">
                                            <div class="d-flex align-items-center">
                                                <span>PDV inteligente</span>
                                            </div>
                                            <span class="bi bi-chevron-right toggle-icon"></span>
                                        </div>
                                    </button>
                                    <div class="info-extra" style="left: 81px; right: -79px;"> <!-- Ajustado apenas para este elemento -->
                                        <img src="./assets/icones/icones neos/pdv.png" alt="Imagem 4" style="width: 50px; height: 50px; margin-bottom: 10px;">
                                        <h4 style="color:#e28f1c; margin-top: 30px; font-size: calc(0.9rem + .3vw);">PDV inteligente</h4>
                                        <p>Gerencie suas vendas de forma eficiente, com relatórios em tempo real e integração com o seu sistema.</p>
                                    </div>
                                </div>
                                <div class="mt-5">
                                    <a href="#" id="botao-home" class="appointment-btn-topo btn-light mt-4 scrollto" data-bs-toggle="modal"
                                        data-bs-target="#formularioModal"
                                        style="width: auto; padding: 10px 20px; text-align: left;">Teste
                                        gratuitamente</a>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="espacamento-texto">
                        <h3 style="font-size: 1.7rem; margin-bottom: 0;">
                            <span style="color: #FF8C00; font-weight: bold;">
                                Soluções pensadas
                            </span>
                            <span style="color: #002471; font-weight: bold;">
                                para cada necessidade
                            </span>
                        </h3>
                        <h1 style="font-size: 4.8rem; color: #002471; font-weight: bold; margin-top: -10px;">
                            do seu negócio
                        </h1>
                    </div>


                </div>
            </div>

        </section>

        <section class="background-section separador-interno-50 min-vh-90">
            <div class="section-title mb-4 text-start" style="margin-left: 20%; ">
                <h2 style="font-size: 3rem; color: #002471; font-weight: bold;">A escolha ideal para</h2>
                <h3 style="font-size: 3rem; color: #002471; font-weight: bold;">empresas como a sua.</h3>
            </div>

            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel"
                style="max-width: 500px; margin: 80px auto 0 20%; position: relative;"> <!-- Adicionado margin-top -->
                <div class="carousel-inner" id="carouselHove">
                    <!-- Primeiro Slide -->
                    <div class="carousel-item active"
                        style="background-color: #002471; color: white; border-radius: 30px; cursor: pointer;">
                        <div class="d-flex justify-content-center align-items-center"
                            style="height: 250px; width: 100%; text-align: center; border-radius: 30px;">
                            <div>
                                <h5>Suporte humanizado:</h5>
                                <p>Nosso time está disponível para resolver dúvidas em temp real e com pessoas reais.</p>
                                <img src="./assets/icones/icones neos/bater-papo.png" alt="Imagem 4"
                                    class="icon-animation" style="width: 50px; height: 50px; margin-right: 8px; margin-top: 20px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Segundo Slide -->
                    <div class="carousel-item"
                        style="background-color: #002471; color: white; border-radius: 30px; cursor: pointer;">
                        <div class="d-flex justify-content-center align-items-center"
                            style="height: 250px; width: 100%; text-align: center; border-radius: 30px;">
                            <div>
                                <h5>Treinamento:</h5>
                                <p>Comece a usar em minutos, sem complicações.</p>
                                <img src="./assets/icones/icones neos/cronometro.png" alt="Imagem 4"
                                    class="icon-animation" style="width: 50px; height: 50px; margin-right: 8px; margin-top: 20px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Terceiro Slide -->
                    <div class="carousel-item"
                        style="background-color: #002471; color: white; border-radius: 30px; cursor: pointer;">
                        <div class="d-flex justify-content-center align-items-center"
                            style="height: 250px; width: 100%; text-align: center; border-radius: 30px;">
                            <div>
                                <h5>Software web:</h5>
                                <p>Acesse de qualquer lugar com total segurança.</p>
                                <img src="./assets/icones/icones neos/nuvem.png" alt="Imagem 4" class="icon-animation"
                                    style="width: 50px; height: 50px; margin-right: 8px; margin-top: 20px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Quinto Slide -->
                    <div class="carousel-item"
                        style="background-color: #002471; color: white; border-radius: 30px; cursor: pointer;">
                        <div class="d-flex justify-content-center align-items-center"
                            style="height: 250px; width: 100%; text-align: center; border-radius: 30px;">
                            <div>
                                <h5>Custo-benefício incomparável:</h5>
                                <p>Invista menos e obtenha mais resultados.</p>
                                <img src="./assets/icones/icones neos/grafico.png" alt="Imagem 4" class="icon-animation"
                                    style="width: 50px; height: 50px; margin-right: 8px; margin-top: 20px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <!-- sexto Slide -->
                    <div class="carousel-item"
                        style="background-color: #002471; color: white; border-radius: 30px; cursor: pointer;">
                        <div class="d-flex justify-content-center align-items-center"
                            style="height: 250px; width: 100%; text-align: center; border-radius: 30px;">
                            <div>
                                <h5>Design intuitivo:</h5>
                                <p>Interface fácil para qualquer nível de usuário.</p>
                                <img src="./assets/icones/icones neos/usabilidade.png" alt="Imagem 4"
                                    class="icon-animation" style="width: 50px; height: 50px; margin-right: 8px; margin-top: 20px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Botões de navegação -->
                <button class="carousel-control-next next-button-custom" type="button"
                    data-bs-target="#carouselExampleSlidesOnly" data-bs-slide="next">
                    <span class="bi bi-chevron-right" aria-hidden="true"></span>
                    <span class="visually-hidden">Próximo</span>
                </button>

            </div>

            <!-- Botão Teste Gratuitamente mais à direita -->
            <div class="mt-4 d-flex justify-content-start" style="margin-left: 26%;">
                <a href="#" id="botao-home" class="appointment-btn-topo btn-light scrollto" data-bs-toggle="modal"
                    data-bs-target="#formularioModal"
                    style="width: auto; padding: 10px 20px;">Teste
                    gratuitamente</a>
            </div>
        </section>

        <section class="separador-interno-50">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="display-4 espaco-footer-texto">
                            Veja por que empresas como estas escolhem o Easyren.
                        </h3>
                    </div>
                    <div class="col-md-6 text-white p-4 rounded-5" >
                        <!-- <h3 style="font-size: 1.6rem;">
                            Há mais de 6 anos, ajudamos empresas como a sua a crescerem com segurança e agilidade.
                            Nossas soluções são
                            projetadas para simplificar a rotina e maximizar resultados.
                        </h3> -->

                        <!-- teste -->
                        <div class="d-flex flex-column p-4 rounded-5 flex-md-row" style="background-color: #002471; border-radius: 30px; padding: 5px; margin-left: -50px;">
                        <h3 style="font-size: 1.6rem;">
                            Há mais de 6 anos, ajudamos empresas como a sua a crescerem com segurança e agilidade.
                            Nossas soluções são
                            projetadas para simplificar a rotina e maximizar resultados.
                        </h3>    
                        </div>
                        <!-- teste -->
                        
                    </div>
                </div>
            </div>

            <div style="background-image: linear-gradient(to bottom, #012B85  53%, white 30%);">
                <div class="d-none d-md-block" style="background-image: linear-gradient(to bottom, white  58%,  #012B85 30%);">
                    <div class="container container-topo">
                        <div id="customCarousel" class="carousel-container">
                            <div class="carousel-inner">
                                <div class="carousel-track">
                                    <!-- Slides em linha horizontal -->
                                    <div class="carousel-slide">
                                        <div class="icon-card">
                                            <img src="./assets/icones/central do ipone.png" alt="" class="img-carousel">
                                        </div>
                                    </div>
                                    <div class="carousel-slide">
                                        <div class="icon-card">
                                            <img src="./assets/icones/couro norte.png" alt="" class="img-carousel">
                                        </div>
                                    </div>
                                    <div class="carousel-slide">
                                        <div class="icon-card">
                                            <img src="./assets/icones/div construções_.png" alt="" class="img-carousel" style="width: 150px; height: 150px;">
                                        </div>
                                    </div>
                                    <div class="carousel-slide">
                                        <div class="icon-card">
                                            <img src="./assets/icones/print.png" alt="" class="img-carousel">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container" style="margin-top: 50px;">
                    <div class="row">
                        <!-- Coluna do carrossel (50% largura) -->
                        <div class="col-md-6">
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <!-- Slide 1 -->
                                    <div class="swiper-slide">
                                        <div class="card-item-video">
                                            <div class="play-icon">
                                                <i class="bi bi-play-fill"></i>
                                            </div>
                                            <iframe width="100%" height="555px"
                                                src=""
                                                frameborder="0"
                                                allow="encrypted-media; autoplay"
                                                allowfullscreen
                                                data-src="assets/video/cliente01.mp4"></iframe>
                                            <img src="./assets/imagens/cliente.png" alt="" class="thumbnail">
                                            <img class="gif-cliente" src="./assets/gif/cliente01.gif" alt="GIF animado">
                                        </div>
                                    </div>
                                    <!-- Slide 2 -->
                                    <div class="swiper-slide">
                                        <div class="card-item-video">
                                            <div class="play-icon">
                                                <i class="bi bi-play-fill"></i>
                                            </div>
                                            <iframe width="100%" height="555px"
                                                src=""
                                                frameborder="0"
                                                allow="encrypted-media; autoplay"
                                                allowfullscreen
                                                data-src="assets/video/cliente02.mp4"></iframe>
                                            <img src="./assets/imagens/cliente2.png" alt="" class="thumbnail">
                                            <img class="gif-cliente" src="./assets/gif/cliente02.gif" alt="GIF animado">
                                        </div>
                                    </div>
                                    <!-- Slide 3 -->
                                    <div class="swiper-slide">
                                        <div class="card-item-video">
                                            <div class="play-icon">
                                                <i class="bi bi-play-fill"></i>
                                            </div>
                                            <iframe width="100%" height="555px"
                                                src=""
                                                frameborder="0"
                                                allow="encrypted-media; autoplay"
                                                allowfullscreen
                                                data-src="assets/video/cliente03.mp4"></iframe>
                                            <img src="./assets/imagens/cliente3.png" alt="" class="thumbnail">
                                            <img class="gif-cliente" src="./assets/gif/cliente03.gif" alt="GIF animado">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-center" style=" padding-left: 120px;">
                            <h1 class="text-white mobile-text" style="font-size: 32px; font-family: 'HelveticaLight', sans-serif;"><strong>Resultados comprovados</strong></h1>
                            <h1 class="text-white mobile-text" style="font-size: 32px; font-family: 'HelveticaLight', sans-serif;"><strong>por nossos clientes</strong></h1>
                            <h2 style="margin-top: 60px; font-size: 26px; color: #002471; font-family: 'HelveticaLight', sans-serif;"><strong>Empresas de diversos
                                    segmentos já confiaram
                                    no Easyren. Veja como</strong></h2>
                            <div class="mt-4 d-flex justify-content-start" style="margin-left: 0;">
                                <a href="#" id="botao-home" class="appointment-btn-topo btn-light scrollto" data-bs-toggle="modal"
                                    data-bs-target="#formularioModal"
                                    style="width: auto; padding: 10px 20px;">Teste
                                    gratuitamente</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="nav-container" id="videoNav">
                                <button class="nav-arrow" id="videoPrevButton">&#8249;</button>
                                <div class="nav-lines-container">
                                    <div class="nav-line-overlay"></div>
                                </div>
                                <button class="nav-arrow" id="videoNextButton">&#8250;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="" style="color: #002471;">
            <div class="bg-meio">
                <div class="container">
                    <div class="row align-items-center">
                        <!-- Coluna de texto -->
                        <div class="col-12 col-md-6 esp-topo">
                            <p class="mt-5 mb-4" id="texto-centralizado" style="font-size: 1.0rem; font-weight: bold;">
                                O Easyren tem uma interface intuitiva e funcional, projetada para lhe proporcionar uma
                                visão geral do
                                desempenho de seus negócios sempre que precisar. Ele permite acesso rápido às principais
                                funcionalidades
                                do sistema, ajudando na tomada de decisões estratégicas com base em informações precisas
                                e atualizadas.
                            </p>
                            <h2 class="mt-5 mb-4" style="font-weight: bold; color: #002471;">
                                É ideal para otimizar a gestão empresarial com praticidade e eficiência.
                            </h2>
                        </div>

                        <!-- Coluna da imagem -->
                        <div class="col-md-6">
                            <img src="./assets/imagens/computador 2 1.png" alt="Computador" class="img-custom">
                        </div>
                    </div>

                </div>
                <div style="height: 40px;"></div>
            </div>
        </section>

        <section class="faq-section espaco-int">
            <div class="container">
                <div class="row">
                    <!-- Coluna da esquerda -->

                    <div class="col-12 col-md-4 mb-4 mb-md-0 text-center text-md-start pt-4">
                        <h3 style="color: #FFA500;">Quer saber mais?</h3>
                        <h2 style="color: #002471; font-size: 2.5rem;">Um espaço para<br>tirar suas
                            dúvidas.</h2>

                        <button    onclick="window.location.href='./pages/sobre-sistema.php'" id="botao-mais-duvidas" class="btn rounded-pill px-5 py-2 mt-4 fs-5 botao-rodape-desktop" style="background-color: #e28f1c; color: white; transition: all 0.3s ease;">
                            Mais dúvidas
                        </button>
                    </div>

                    <!-- Coluna da direita -->
                    <div class="col-md-8 text-center">
                        <div class="accordion" id="faqAccordion">
                            <!-- Item 1 -->
                            <div class="accordion-item mb-3"
                                style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq1"
                                        style="border-radius: 30px; box-shadow: none !important;">
                                        O Easyren é fácil de usar para quem nunca teve contato com sistemas de gestão?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="border-radius: 0 0 15px 15px; color: #002471;">
                                        Sim, o Easyren foi desenvolvido para ser intuitivo e simples, ideal para quem está começando.

                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="accordion-item mb-3"
                                style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq2" style="border-radius: 30px;">
                                        Preciso de treinamento para começar a usar o Easyren?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: #002471;">
                                        Oferecemos treinamento completo, através do qual você já começa a operar seu sistema no primeiro dia de uso.

                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="accordion-item mb-3"
                                style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq3" style="border-radius: 30px;">
                                        O sistema funciona em dispositivos móveis?

                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: #002471;">
                                        Sim, O Easyren pode ser usado em notebooks e tablets. Basta estar conectado à internet.
                                    </div>
                                </div>
                            </div>

                            <!-- Item 4 -->
                            <div class="accordion-item mb-3"
                                style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq4" style="border-radius: 30px;">
                                        Posso acessar o Easyren de qualquer lugar?

                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: #002471;">
                                        Sim, o Easyren é 100% web, permitindo acesso a qualquer hora e de qualquer lugar.

                                    </div>
                                </div>
                            </div>

                            <!-- Item 5 -->
                            <div class="accordion-item mb-3"
                                style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq5" style="border-radius: 30px;">
                                        O Easyren é seguro para armazenar os dados da minha empresa?

                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: #002471;">
                                        Sim, seus dados são armazenados em nuvem com toda a segurança para não violação dos dados, ao contrário de um sistema desktop onde os dados são armazenados na própria máquina.
                                    </div>
                                </div>
                            </div>

                        </div>
                        <button  onclick="window.location.href='./pages/sobre-sistema.php'" id="botao-mais-duvidas" class="btn rounded-pill px-5 py-2 mt-4 fs-5 botao-rodape-mobile" style="background-color: #e28f1c; color: white; transition: all 0.3s ease;">
                            Mais dúvidas
                        </button>
                    </div>
                </div>
            </div>
        </section>


        <footer style="background-color: #001a52; padding: 80px 0; width: 100%; margin: 0;">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Coluna da esquerda com a imagem -->
                    <div class="col-md-7 d-none d-md-block">
                        <img src="./assets/imagens/persona 4.png" alt="Pessoa usando laptop" class="img-fluid"
                            style="max-width: 140%; height: auto; margin: -5% 0 -11% -30%;">
                    </div>

                    <!-- Coluna da direita com o texto -->
                    <div class="col-12 col-md-5 text-white text-center text-md-start">
                        <h2 class="mb-4" style="font-size: clamp(1.8rem, 4vw, 2.5rem); font-weight: bold;">
                            Está pronto para <span style="color: #FFA500;">transformar</span> sua gestão?
                        </h2>
                        <h3 class="mb-5" style="font-size: clamp(1.2rem, 3vw, 1.5rem); line-height: 1.4;">
                            Dê o próximo passo e <span style="color: #FFA500;">experimente gratuitamente por 15
                                dias.</span> Não perca tempo com processos complicados.
                        </h3>

                        <!-- Botão de teste gratuito -->
                        <div class="mt-4 d-flex justify-content-start" style="margin-left: 0;">
                            <a href="#" id="botao-home" class="appointment-btn-topo btn-light mt-4 scrollto" data-bs-toggle="modal"
                                data-bs-target="#formularioModal"
                                style="width: auto; padding: 10px 20px; text-align: left;">Teste
                                gratuitamente</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Scripts consolidados -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/imask"></script>

        <!-- Scripts customizados -->
        <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
        <script src="assets/js/functions.js"></script>
        <script src="assets/js/script.js"></script>
        <script src="assets/js/validacao.js?v1.0.0.1"></script>
        <script src="assets/js/main.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <!-- Consolidar todo JavaScript inline em um único bloco -->
        <script>
            var swiper = new Swiper(".mySwiper", {
                slidesPerView: 1,
                spaceBetween: 30,
                speed: 1500, // Aumentado para 1.5 segundos
                effect: 'slide',
                loop: false,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                breakpoints: {
                    // quando a largura da tela for >= 768px
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 30
                    }
                },
                on: {
                    slideChange: function() {
                        // Reseta todos os vídeos quando o slide muda
                        document.querySelectorAll('.card-item-video').forEach(container => {
                            resetVideo(container);
                        });
                    }
                },
                // Configurações para uma transição mais suave
                touchEventsTarget: 'wrapper',
                touchRatio: 0.8, // Reduzido para movimento mais suave
                touchAngle: 45,
                cssMode: false,
                resistance: true,
                resistanceRatio: 0.65, // Ajustado para mais resistência
                longSwipesRatio: 0.2, // Requer menos movimento para mudar de slide
                longSwipesMs: 300, // Tempo mínimo para considerar um swipe longo
                followFinger: true,
                grabCursor: true,
                // Easing personalizado para movimento mais suave
                easing: {
                    in: 'cubic-bezier(0.4, 0, 0.2, 1)',
                    out: 'cubic-bezier(0.4, 0, 0.2, 1)'
                }
            });

            function toggleInfo(button, event) {
                event.preventDefault();

                // Fecha todos os outros botões ativos
                document.querySelectorAll('.btn-custom').forEach(btn => {
                    if (btn !== button) {
                        btn.classList.remove('active');
                        const nextInfo = btn.nextElementSibling;
                        if (nextInfo && nextInfo.classList.contains('info-extra')) {
                            nextInfo.style.opacity = '0';
                            nextInfo.style.transform = 'translateY(-20px)';
                            nextInfo.style.maxHeight = '0';
                            nextInfo.style.padding = '0';

                            // Aguarda a animação terminar antes de esconder
                            setTimeout(() => {
                                nextInfo.style.visibility = 'hidden';
                            }, 800); // Mesmo tempo da transição CSS
                        }
                    }
                });

                // Toggle do botão atual
                button.classList.toggle('active');

                // Toggle da info-extra
                const infoExtra = button.nextElementSibling;
                if (infoExtra && infoExtra.classList.contains('info-extra')) {
                    if (button.classList.contains('active')) {
                        infoExtra.style.visibility = 'visible';
                        setTimeout(() => {
                            infoExtra.style.opacity = '1';
                            infoExtra.style.transform = 'translateY(0)';
                            infoExtra.style.maxHeight = '300px';
                            infoExtra.style.padding = '20px';
                        }, 100);
                    } else {
                        infoExtra.style.opacity = '0';
                        infoExtra.style.transform = 'translateY(-20px)';
                        infoExtra.style.maxHeight = '0';
                        infoExtra.style.padding = '0';

                        // Aguarda a animação terminar antes de esconder
                        setTimeout(() => {
                            infoExtra.style.visibility = 'hidden';
                        }, 800); // Mesmo tempo da transição CSS
                    }
                }
            }

            var swiperRodape = new Swiper(".mySwiper2", {
                slidesPerView: 5,
                spaceBetween: 10,
                speed: 1500, // Aumentado para 1.5 segundos
                effect: 'slide',
                loop: false,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    320: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 20
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 20
                    },
                    1025: {
                        slidesPerView: 5,
                        spaceBetween: 20
                    }
                },
                // Adiciona easing personalizado mais suave
                on: {
                    slideChange: function() {
                        const overlay = document.querySelector('.nav-line-overlay');
                        const totalSlides = this.slides.length;
                        const position = this.activeIndex;
                        const maxPosition = 5;
                        const currentPosition = Math.min(position, maxPosition);
                        overlay.style.transform = `translateX(${currentPosition * 20}px)`;
                    }
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                const customNav = document.getElementById('customNav');
                const prevButton = document.getElementById('prevButton');
                const nextButton = document.getElementById('nextButton');
                const lineOverlay = customNav.querySelector('.nav-line-overlay');
                const lastSlide = document.querySelector('.swiper-slide.last-slide');

                let currentPosition = 0;
                const maxPositions = window.innerWidth <= 767 ? 9 : 6; // Alterado para 9 em mobile
                const slideWidth = 16;

                function updateNavigation() {
                    prevButton.disabled = currentPosition === 0;
                    nextButton.disabled = currentPosition === maxPositions - 1;
                    lineOverlay.style.transform = `translateX(${currentPosition * slideWidth}px)`;

                    if (currentPosition === maxPositions - 1) {
                        lastSlide.classList.add('expanded');
                    } else {
                        lastSlide.classList.remove('expanded');
                    }
                }

                prevButton.addEventListener('click', () => {
                    if (currentPosition > 0) {
                        currentPosition--;
                        swiperRodape.slidePrev();
                        updateNavigation();
                    }
                });

                nextButton.addEventListener('click', () => {
                    if (currentPosition < maxPositions - 1) {
                        currentPosition++;
                        swiperRodape.slideNext();
                        updateNavigation();
                    }
                });

                // Integração com o Swiper
                swiperRodape.on('slideChange', function() {
                    currentPosition = Math.min(this.activeIndex, maxPositions - 1);
                    updateNavigation();
                });

                // Adiciona listener para atualizar quando a tela é redimensionada
                window.addEventListener('resize', function() {
                    const newMaxPositions = window.innerWidth <= 767 ? 9 : 6;
                    if (newMaxPositions !== maxPositions) {
                        currentPosition = Math.min(currentPosition, newMaxPositions - 1);
                        updateNavigation();
                    }
                });

                // Inicialização
                updateNavigation();
            });

            document.addEventListener('DOMContentLoaded', function() {
                // Código existente para customNav
                const customNav = document.getElementById('customNav');
                const prevButton = document.getElementById('prevButton');
                const nextButton = document.getElementById('nextButton');
                const lineOverlay = customNav.querySelector('.nav-line-overlay');

                let currentPosition = 0;
                const maxPositions = 4;

                function updateOverlayPosition(position) {
                    lineOverlay.style.transform = `translateX(${position * 16}px)`;
                }

                prevButton.addEventListener('click', function() {
                    if (currentPosition > 0) {
                        currentPosition--;
                        updateOverlayPosition(currentPosition);
                        swiperRodape.slidePrev();
                    }
                });

                nextButton.addEventListener('click', function() {
                    if (currentPosition < maxPositions - 1) {
                        currentPosition++;
                        updateOverlayPosition(currentPosition);
                        swiperRodape.slideNext();
                    }
                });

                if (typeof swiperRodape !== 'undefined') {
                    swiperRodape.on('slideChange', function() {
                        currentPosition = Math.min(this.activeIndex, maxPositions - 1);
                        updateOverlayPosition(currentPosition);
                    });
                }

                // Novo código para videoNav
                const videoNav = document.getElementById('videoNav');
                const videoPrevButton = document.getElementById('videoPrevButton');
                const videoNextButton = document.getElementById('videoNextButton');
                const videoLineOverlay = videoNav.querySelector('.nav-line-overlay');

                let videoCurrentPosition = 0;
                const videoMaxPositions = window.innerWidth <= 767 ? 3 : 2;

                function updateVideoOverlayPosition(position) {
                    videoLineOverlay.style.transform = `translateX(${position * 16}px)`;
                }

                videoPrevButton.addEventListener('click', function() {
                    if (videoCurrentPosition > 0) {
                        videoCurrentPosition--;
                        updateVideoOverlayPosition(videoCurrentPosition);
                        swiper.slidePrev();
                    }
                });

                videoNextButton.addEventListener('click', function() {
                    if (videoCurrentPosition < videoMaxPositions - 1) {
                        videoCurrentPosition++;
                        updateVideoOverlayPosition(videoCurrentPosition);
                        swiper.slideNext();
                    }
                });

                if (typeof swiper !== 'undefined') {
                    swiper.on('slideChange', function() {
                        videoCurrentPosition = Math.min(this.activeIndex, videoMaxPositions - 1);
                        updateVideoOverlayPosition(videoCurrentPosition);
                    });
                }

                // Adiciona listener para atualizar quando a tela é redimensionada
                window.addEventListener('resize', function() {
                    videoCurrentPosition = 0;
                    updateVideoOverlayPosition(0);
                    const newMaxPositions = window.innerWidth <= 767 ? 3 : 2;
                    if (newMaxPositions !== videoMaxPositions) {
                        videoMaxPositions = newMaxPositions;
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const videoContainers = document.querySelectorAll('.card-item-video');
                let currentlyPlaying = null;

                videoContainers.forEach(container => {
                    const playIcon = container.querySelector('.play-icon');
                    const thumbnail = container.querySelector('.thumbnail');
                    const iframe = container.querySelector('iframe');
                    const gif = container.querySelector('.gif-cliente');

                    // Remove o src inicial do iframe e guarda no data-src
                    const videoSrc = iframe.getAttribute('data-src');
                    iframe.removeAttribute('src');

                    // Função para iniciar o vídeo
                    function playVideo() {
                        // Se houver um vídeo em reprodução, pare-o primeiro
                        if (currentlyPlaying && currentlyPlaying !== container) {
                            resetVideo(currentlyPlaying);
                        }

                        // Remove a thumbnail e o GIF
                        thumbnail.style.display = 'none';
                        gif.style.display = 'none';

                        // Remove o ícone de play
                        playIcon.style.display = 'none';

                        // Adiciona classe para controlar o estado ativo
                        container.classList.add('video-active');

                        // Adiciona o src com autoplay quando clicar
                        iframe.src = videoSrc + '?autoplay=1';

                        // Atualiza o vídeo atual em reprodução
                        currentlyPlaying = container;
                    }

                    // Função para resetar o vídeo
                    function resetVideo(container) {
                        const playIcon = container.querySelector('.play-icon');
                        const thumbnail = container.querySelector('.thumbnail');
                        const iframe = container.querySelector('iframe');
                        const gif = container.querySelector('.gif-cliente');

                        // Mostra a thumbnail e o GIF
                        if (thumbnail) thumbnail.style.display = 'block';
                        if (gif) gif.style.display = 'block';

                        // Mostra o ícone de play
                        if (playIcon) playIcon.style.display = 'flex';

                        // Remove classe de estado ativo
                        container.classList.remove('video-active');

                        // Remove o src do iframe para parar o vídeo
                        if (iframe) iframe.src = '';

                        // Limpa o vídeo atual se for o mesmo
                        if (currentlyPlaying === container) {
                            currentlyPlaying = null;
                        }
                    }

                    // Adiciona os event listeners para o ícone de play e para a thumbnail
                    playIcon.addEventListener('click', function(e) {
                        e.stopPropagation();
                        playVideo();
                    });

                    thumbnail.addEventListener('click', function(e) {
                        e.stopPropagation();
                        playVideo();
                    });

                    // Adiciona listener para clicar fora do vídeo
                    document.addEventListener('click', function(e) {
                        if (!container.contains(e.target) && container.classList.contains('video-active')) {
                            resetVideo(container);
                        }
                    });

                    // Adiciona listener para tecla ESC
                    document.addEventListener('keydown', function(e) {
                        if (e.key === 'Escape' && container.classList.contains('video-active')) {
                            resetVideo(container);
                        }
                    });
                });
            });

            let etapaAtual = 1;
            const totalEtapas = 3;

            document.getElementById('btnEnviarToken').addEventListener('click', function() {
                if (etapaAtual === 1) {
                    var nome = document.getElementById('nome').value;
                    var email = document.getElementById('email').value;

                    if (nome && email) {
                        navegarEtapa(etapaAtual + 1);
                    } else {
                        alert('Por favor, preencha todos os campos.');
                    }
                } else if (etapaAtual === 2) {
                    navegarEtapa(etapaAtual + 1);
                }
            });

            function navegarEtapa(etapa) {
                if (etapa > totalEtapas || etapa < 1) return;

                document.getElementById('etapa1').style.display = 'none';
                document.getElementById('etapa2').style.display = 'none';
                document.getElementById('etapa3').style.display = 'none';


                document.getElementById(`etapa${etapa}`).style.display = 'inline-grid';

                etapaAtual = etapa;

                if (etapaAtual === totalEtapas) {
                    document.getElementById('btnEnviarToken').style.display = 'none';
                    document.getElementById('btnEnviarFinal').style.display = 'inline';
                } else {
                    document.getElementById('btnEnviarToken').style.display = 'inline';
                    document.getElementById('btnEnviarFinal').style.display = 'none';
                }
            }
        </script>

        <script>
            const carousel = new bootstrap.Carousel(document.getElementById('carouselExampleSlidesOnly'), {
                interval: 10000, // 10 segundos entre cada transição automática
                pause: 'hover'
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const lastSlide = document.querySelector('.swiper-slide.last-slide');

                lastSlide.addEventListener('click', function() {
                    if (lastSlide.classList.contains('expanded')) {
                        lastSlide.classList.remove('expanded');
                    } else {
                        lastSlide.classList.add('expanded');
                    }
                });
            });

            var swiperRodape = new Swiper(".mySwiper2", {
                slidesPerView: 5,
                spaceBetween: 10,
                speed: 1500, // Aumentado para 1.5 segundos
                effect: 'slide',
                loop: false,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    320: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 20
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 20
                    },
                    1025: {
                        slidesPerView: 5,
                        spaceBetween: 20
                    }
                },
                // Adiciona easing personalizado mais suave
                on: {
                    slideChange: function() {
                        const overlay = document.querySelector('.nav-line-overlay');
                        const totalSlides = this.slides.length;
                        const position = this.activeIndex;
                        const maxPosition = 5;
                        const currentPosition = Math.min(position, maxPosition);
                        overlay.style.transform = `translateX(${currentPosition * 20}px)`;
                    }
                }
            });
        </script>



        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const track = document.querySelector('.carousel-track');
                const slides = document.querySelectorAll('.carousel-slide');
                let isAnimating = false;

                // Configurações de tempo
                const TRANSITION_TIME = 1500;
                const INTERVAL_TIME = 3000;

                // Função para obter a largura do slide baseado no tamanho da tela
                function getSlidePercentage() {
                    if (window.innerWidth <= 768) {
                        return 100; // Mobile: 100%
                    } else if (window.innerWidth <= 1024) {
                        return 50; // Tablet: 50%
                    }
                    return 25; // Desktop: 25%
                }

                function setupInfiniteLoop() {
                    slides.forEach(slide => {
                        const clone = slide.cloneNode(true);
                        track.appendChild(clone);
                    });
                }

                function moveSlide() {
                    if (isAnimating) return;
                    isAnimating = true;

                    const slidePercentage = getSlidePercentage();
                    track.style.transition = `transform ${TRANSITION_TIME}ms cubic-bezier(0.4, 0, 0.2, 1)`;
                    track.style.transform = `translateX(-${slidePercentage}%)`;

                    setTimeout(() => {
                        track.style.transition = 'none';
                        const firstSlide = track.firstElementChild;
                        track.appendChild(firstSlide);
                        track.style.transform = 'translateX(0)';

                        setTimeout(() => {
                            track.style.transition = `transform ${TRANSITION_TIME}ms cubic-bezier(0.4, 0, 0.2, 1)`;
                            isAnimating = false;
                        }, 50);
                    }, TRANSITION_TIME);
                }

                function moveSlidePrev() {
                    if (isAnimating) return;
                    isAnimating = true;

                    const slidePercentage = getSlidePercentage();
                    const lastSlide = track.lastElementChild;
                    track.style.transition = 'none';
                    track.style.transform = `translateX(-${slidePercentage}%)`;
                    track.insertBefore(lastSlide, track.firstElementChild);

                    track.offsetHeight; // Force reflow

                    track.style.transition = `transform ${TRANSITION_TIME}ms cubic-bezier(0.4, 0, 0.2, 1)`;
                    track.style.transform = 'translateX(0)';

                    setTimeout(() => {
                        isAnimating = false;
                    }, TRANSITION_TIME);
                }

                // Inicialização
                setupInfiniteLoop();
                let autoPlayInterval = setInterval(moveSlide, INTERVAL_TIME);

                // Event listeners para controles
                const prevButton = document.getElementById('prevButton');
                const nextButton = document.getElementById('nextButton');

                if (nextButton) {
                    nextButton.addEventListener('click', () => {
                        clearInterval(autoPlayInterval);
                        moveSlide();
                    });
                }

                if (prevButton) {
                    prevButton.addEventListener('click', () => {
                        clearInterval(autoPlayInterval);
                        moveSlidePrev();
                    });
                }

                // Pausa no hover
                track.addEventListener('mouseenter', () => {
                    clearInterval(autoPlayInterval);
                });

                // Reinicia ao sair do hover
                track.addEventListener('mouseleave', () => {
                    clearInterval(autoPlayInterval);
                    autoPlayInterval = setInterval(moveSlide, INTERVAL_TIME);
                });

                // Ajusta o carrossel quando a tela é redimensionada
                let resizeTimer;
                window.addEventListener('resize', () => {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(() => {
                        track.style.transition = 'none';
                        track.style.transform = 'translateX(0)';
                    }, 250);
                });
            });


            function navegarEtapa(etapa) {
                if (etapa > totalEtapas || etapa < 1) return;

                document.getElementById('etapa1').style.display = 'none';
                document.getElementById('etapa2').style.display = 'none';
                document.getElementById('etapa3').style.display = 'none';

                document.getElementById(`etapa${etapa}`).style.display = 'inline-grid';

                etapaAtual = etapa;

                // Mostrar ou esconder os botões conforme a etapa atual
                if (etapaAtual === totalEtapas) {
                    document.getElementById('btnEnviarToken').style.display = 'none';
                    document.getElementById('btnEnviarFinal').style.display = 'inline';
                } else {
                    document.getElementById('btnEnviarToken').style.display = 'inline';
                    document.getElementById('btnEnviarFinal').style.display = 'none';
                }

                // Mostrar ou esconder o botão "Voltar"
                if (etapaAtual === 1) {
                    document.getElementById('btnVoltar').style.display = 'none';
                } else {
                    document.getElementById('btnVoltar').style.display = 'inline';
                }
            }
        </script>

    </main>
</body>

</html>