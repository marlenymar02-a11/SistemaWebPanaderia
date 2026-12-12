
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panadería Marisol | Tradición y sabor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          rel="stylesheet">

    <style>
        :root {
            --cafe: #68432f;
            --cafe-oscuro: #38291f;
            --cafe-claro: #895a38;
            --dorado: #c49a61;
            --crema: #faf7f1;
            --blanco: #ffffff;
            --texto: #493a30;
            --gris: #887e75;
            --borde: #eee5da;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--texto);
            background: var(--crema);
        }

        button, input {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* BARRA SUPERIOR */

        .topbar {
            background: var(--cafe-oscuro);
            color: #f8ead8;
            text-align: center;
            padding: 9px 15px;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .navbar {
            height: 84px;
            background: rgba(255,255,255,.97);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 18px rgba(56,41,31,.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--cafe-oscuro);
        }

        .brand-subtitle {
            color: var(--dorado);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a {
            transition: color .2s;
        }

        .nav-links a:hover {
            color: var(--dorado);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            padding: 11px 19px;
            border: 1px solid var(--borde);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-login:hover {
            border-color: var(--cafe);
            color: var(--cafe);
        }

        .btn-register {
            padding: 12px 20px;
            background: var(--cafe);
            color: white;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-register:hover {
            background: var(--cafe-oscuro);
            color: white;
        }

        .mobile-menu {
            display: none;
            border: 0;
            background: transparent;
            color: var(--cafe);
            font-size: 22px;
            cursor: pointer;
        }

        /* PORTADA */

        .hero {
            min-height: 530px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg,
                    rgba(39,25,17,.88),
                    rgba(39,25,17,.58),
                    rgba(39,25,17,.16)),
                url('/images/fondo-login.jpg') center 48% / cover no-repeat;
            color: white;
            padding: 70px 10%;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero-tag {
            display: inline-block;
            color: #e8c99d;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 67px);
            line-height: 1.13;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #e4c18e;
        }

        .hero p {
            max-width: 490px;
            line-height: 1.8;
            color: #f0e6dc;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #d2aa73;
            color: #38291f;
            padding: 15px 25px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-hero:hover {
            background: white;
            transform: translateY(-2px);
        }

        /* BENEFICIOS */

        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: white;
            padding: 28px 8%;
            border-bottom: 1px solid var(--borde);
        }

        .benefit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 8px;
        }

        .benefit i {
            font-size: 23px;
            color: var(--dorado);
        }

        .benefit strong {
            display: block;
            font-size: 13px;
            color: var(--cafe-oscuro);
        }

        .benefit small {
            color: var(--gris);
            font-size: 11px;
        }

        /* CONTENIDO */

        .section {
            padding: 85px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .eyebrow {
            color: var(--dorado);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            color: var(--cafe-oscuro);
            font-size: clamp(30px, 4vw, 42px);
            margin-bottom: 12px;
        }

        .section-heading p {
            color: var(--gris);
            font-size: 14px;
        }

        /* CATEGORIAS */

        .categories {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            max-width: 1100px;
            margin: auto;
        }

        .category {
            appearance: none;
            width: 100%;
            cursor: pointer;
            font-family: inherit;
            min-height: 185px;
            padding: 30px;
            border: 1px solid var(--borde);
            background: white;
            border-radius: 15px;
            text-align: center;
            transition: .25s;
        }

        .category:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(56,41,31,.08);
            border-color: #d9bd98;
        }
        .category.active {
            border-color: #b88a56;
            background: #fbf5ec;
            box-shadow: 0 8px 22px rgba(56,41,31,.10);
        }

        .category.active .category-icon {
            background: var(--cafe);
            color: white;
        }

        .category-icon {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #f6eee2;
            color: var(--cafe);
            font-size: 25px;
        }

        .category h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin-bottom: 7px;
            color: var(--cafe-oscuro);
        }

        .category p {
            color: var(--gris);
            font-size: 12px;
        }

        /* PRODUCTOS */

        .products-section {
            background: #f2ece3;
        }

        .products-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto 30px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid var(--borde);
            border-radius: 30px;
            padding: 12px 18px;
            width: 330px;
        }

        .search-box i {
            color: var(--dorado);
        }

        .search-box input {
            border: 0;
            outline: 0;
            width: 100%;
            background: transparent;
            font-size: 13px;
            color: var(--texto);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            max-width: 1100px;
            margin: auto;
        }


        /* TARJETAS DEL CATÁLOGO */

        .product-card {
            background: #fff;
            border: 1px solid var(--borde);
            border-radius: 18px;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(60, 35, 20, .10);
        }

        .product-card-image {
            height: 230px;
            background: #eee5da;
            overflow: hidden;
        }

        .product-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-card-content {
            padding: 22px;
        }

        .product-card-category {
            color: var(--dorado);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .product-card-content h3 {
            font-family: 'Playfair Display', serif;
            color: var(--cafe-oscuro);
            font-size: 21px;
            margin-bottom: 10px;
        }

        .product-card-description {
            color: var(--gris);
            font-size: 13px;
            line-height: 1.7;
            min-height: 44px;
        }

        .product-card-price {
            margin-top: 18px;
            padding-top: 15px;
            border-top: 1px solid var(--borde);
            color: var(--cafe-oscuro);
            font-size: 22px;
            font-weight: 700;
        }

        .product-card-presentation {
            color: var(--gris);
            font-size: 12px;
            font-weight: 400;
            margin-top: 5px;
        }

        .product-no-results {
            display: none;
            grid-column: 1 / -1;
            text-align: center;
            padding: 35px 20px;
            color: var(--gris);
        }

        .empty-products {
            max-width: 600px;
            margin: auto;
            text-align: center;
            background: white;
            padding: 55px 30px;
            border-radius: 18px;
            border: 1px solid var(--borde);
        }

        .empty-products i {
            color: var(--dorado);
            font-size: 42px;
            margin-bottom: 20px;
        }

        .empty-products h3 {
            font-family: 'Playfair Display', serif;
            color: var(--cafe-oscuro);
            font-size: 24px;
            margin-bottom: 12px;
        }

        .empty-products p {
            color: var(--gris);
            font-size: 13px;
            line-height: 1.8;
        }

        /* HISTORIA */

        .story {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
            max-width: 1100px;
            margin: auto;
        }

        .story-image {
            min-height: 350px;
            border-radius: 18px;
            background:
                linear-gradient(rgba(39,25,17,.12), rgba(39,25,17,.12)),
                url('/images/fondo-login.jpg') center / cover no-repeat;
        }

        .story-content .eyebrow {
            text-align: left;
        }

        .story-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: var(--cafe-oscuro);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .story-content p {
            color: var(--gris);
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 22px;
        }

        /* CONTACTO HORIZONTAL */
        .contacto-social-section {
            padding: 75px 7%;
            background: #fffaf3;
        }

        .contacto-social-container {
            max-width: 1150px;
            margin: 0 auto;
        }

        .contacto-social-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .contacto-social-eyebrow {
            color: #b1844f;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .contacto-social-heading h2 {
            color: var(--cafe-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin: 10px 0;
        }

        .contacto-social-heading p {
            color: #817365;
            font-size: 14px;
            margin: 0;
        }

        .contacto-social-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 17px;
        }

        .contacto-social-card {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            padding: 19px 15px;
            background: #fff;
            border: 1px solid #eee5d9;
            border-radius: 15px;
            text-decoration: none !important;
            box-shadow: 0 4px 15px rgba(76, 48, 29, .045);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .contacto-social-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(76, 48, 29, .12);
        }

        .contacto-social-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 49px;
            height: 49px;
            min-width: 49px;
            border-radius: 13px;
            font-size: 25px;
        }

        .contacto-social-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 4px;
        }

        .contacto-social-info strong {
            color: #493729;
            font-size: 14px;
        }

        .contacto-social-info small {
            color: #8a7d70;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .contacto-social-info > span {
            font-size: 11px;
            font-weight: 700;
        }

        .contacto-social-info > span i {
            margin-left: 3px;
            font-size: 9px;
        }

        .contacto-whatsapp .contacto-social-icon {
            background: #e7f7ed;
            color: #168c50;
        }

        .contacto-whatsapp .contacto-social-info > span {
            color: #168c50;
        }

        .contacto-telefono .contacto-social-icon {
            background: #eaf1ff;
            color: #2875d0;
        }

        .contacto-telefono .contacto-social-info > span {
            color: #2875d0;
        }

        .contacto-facebook .contacto-social-icon {
            background: #eaf1ff;
            color: #1877f2;
        }

        .contacto-facebook .contacto-social-info > span {
            color: #1877f2;
        }

        .contacto-instagram .contacto-social-icon {
            background: #fceaf2;
            color: #d94683;
        }

        .contacto-instagram .contacto-social-info > span {
            color: #d94683;
        }

        .contacto-tiktok .contacto-social-icon {
            background: #eeeeee;
            color: #222222;
        }

        .contacto-tiktok .contacto-social-info > span {
            color: #333333;
        }

        .contacto-youtube .contacto-social-icon {
            background: #fceaea;
            color: #e62117;
        }

        .contacto-youtube .contacto-social-info > span {
            color: #e62117;
        }

        .contacto-social-empty {
            text-align: center;
            color: #897968;
            font-size: 13px;
            margin: 20px 0 0;
        }

        /* CONTACTO DISTRIBUIDO */
        .contacto-social-section {
            padding: 27px 5% 30px;
            background: #fffaf3;
        }

        .contacto-social-container {
            max-width: 1050px;
            margin: 0 auto;
        }

        .contacto-social-heading {
            text-align: center;
            margin-bottom: 20px;
        }

        .contacto-social-eyebrow {
            color: #b1844f;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .contacto-social-heading h2 {
            color: var(--cafe-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin: 5px 0 0;
        }

        .contacto-social-grid {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            flex-wrap: wrap;
            gap: 16px 25px;
            max-width: 950px;
            margin: 0 auto;
        }

        .contacto-social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #493729;
            text-decoration: none !important;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: transform .2s ease, opacity .2s ease;
        }

        .contacto-social-link:hover {
            transform: translateY(-2px);
            opacity: .8;
        }

        .contacto-social-link > i {
            font-size: 21px;
        }

        .contacto-whatsapp > i { color: #168c50; }
        .contacto-telefono > i { color: #2875d0; }
        .contacto-facebook > i { color: #1877f2; }
        .contacto-instagram > i { color: #d94683; }
        .contacto-tiktok > i { color: #222222; }
        .contacto-youtube > i { color: #e62117; }

        @media (max-width: 560px) {
            .contacto-social-section {
                padding: 23px 4%;
            }

            .contacto-social-heading {
                margin-bottom: 16px;
            }

            .contacto-social-heading h2 {
                font-size: 22px;
            }

            .contacto-social-grid {
                justify-content: center;
                gap: 15px 20px;
            }

            .contacto-social-link {
                font-size: 11px;
            }

            .contacto-social-link > i {
                font-size: 19px;
            }
        }

        /* FOOTER */

        .footer {
            background: var(--cafe-oscuro);
            color: #f6eadd;
            padding: 55px 8% 22px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 45px;
            max-width: 1100px;
            margin: auto;
        }

        .footer h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .footer h4 {
            color: #dfbb8c;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .footer p, .footer a {
            color: #d8c8b9;
            font-size: 12px;
            line-height: 2.1;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.13);
            margin-top: 35px;
            padding-top: 20px;
            text-align: center;
            color: #bfae9f;
            font-size: 11px;
        }

        /* MENSAJES */

        .toast-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 200;
            background: white;
            padding: 16px 22px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,.15);
            border-left: 4px solid #638b63;
            font-size: 13px;
            animation: appear .3s ease;
        }

        @keyframes appear {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .navbar {
                padding: 0 4%;
            }

            .nav-links {
                gap: 15px;
            }

            .section {
                padding: 65px 5%;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                height: 72px;
            }

            .brand img {
                width: 47px;
                height: 47px;
            }

            .brand-name {
                font-size: 18px;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 72px;
                left: 0;
                right: 0;
                background: white;
                padding: 22px;
                flex-direction: column;
                align-items: stretch;
                box-shadow: 0 10px 20px rgba(0,0,0,.08);
            }

            .nav-links.open {
                display: flex;
            }

            .mobile-menu {
                display: block;
            }

            .nav-actions {
                gap: 7px;
            }

            .btn-login {
                padding: 9px 12px;
                font-size: 11px;
            }

            .btn-register {
                display: none;
            }

            .hero {
                min-height: 470px;
                padding: 65px 7%;
                background-position: 58% center;
            }

            .benefits {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 22px;
            }

            .benefit {
                justify-content: flex-start;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            .products-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .story {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .story-image {
                min-height: 260px;
            }

            .story-content h2 {
                font-size: 31px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }
        }

        /* BOTÓN FLOTANTE DE WHATSAPP */
        .whatsapp-float {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 21px 13px 15px;
            background: #168c50;
            color: #fff;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .24);
            transition: transform .25s ease, background .25s ease,
                        box-shadow .25s ease;
            max-width: calc(100vw - 32px);
        }

        .whatsapp-float:hover {
            background: #11733f;
            color: #fff;
            text-decoration: none;
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, .28);
        }

        .whatsapp-float:focus-visible {
            outline: 3px solid #d8b56d;
            outline-offset: 4px;
        }

        .whatsapp-float-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .17);
            border-radius: 50%;
            font-size: 35px;
        }

        .whatsapp-float-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
            line-height: 1.25;
        }

        .whatsapp-float-text strong {
            font-size: 15px;
            font-weight: 700;
        }

        .whatsapp-float-text span {
            font-size: 12px;
            opacity: .92;
        }

        @media (max-width: 576px) {
            .whatsapp-float {
                right: 14px;
                bottom: 16px;
                gap: 9px;
                padding: 10px 15px 10px 10px;
            }

            .whatsapp-float-icon {
                width: 47px;
                height: 47px;
                min-width: 47px;
                font-size: 30px;
            }

            .whatsapp-float-text strong {
                font-size: 13px;
            }

            .whatsapp-float-text span {
                font-size: 11px;
            }
        }
    
        /* DISEÑO FINAL: CONTACTOS Y REDES */
        .contacto-social-section {
            padding: 22px 4%;
            background: #fffaf3;
        }

        .contacto-social-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .contacto-social-grid {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            flex-wrap: wrap;
            gap: 14px 28px;
            width: 100%;
            margin: 0 auto;
        }

        .contacto-social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: 8px;
            color: #493729;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
            transition: transform .2s ease, background .2s ease;
        }

        .contacto-social-link:hover {
            transform: translateY(-2px);
            background: #f3e9dc;
            color: #493729;
        }

        .contacto-social-link > i {
            font-size: 20px;
        }

        @media (max-width: 576px) {
            .contacto-social-section {
                padding: 18px 12px;
            }

            .contacto-social-grid {
                justify-content: center;
                gap: 10px 14px;
            }

            .contacto-social-link {
                padding: 7px 9px;
                font-size: 12px;
            }

            .contacto-social-link > i {
                font-size: 18px;
            }
        }
</style>
</head>

<body>

    <div class="topbar">
        TRADICIÓN Y SABOR EN CADA DÍA · BIENVENIDOS A PANADERÍA MARISOL
    </div>

    {{-- NAVEGACIÓN --}}
    <nav class="navbar">

        <a href="{{ route('catalogo') }}" class="brand">
            <img src="{{ asset('images/logo-panaderia.png') }}"
                 alt="Panadería Marisol">

            <div>
                <div class="brand-name">Panadería Marisol</div>
                <div class="brand-subtitle">Tradición y sabor</div>
            </div>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="#inicio">Inicio</a>
            <a href="#categorias">Categorías</a>
            <a href="#catalogo">Productos</a>
            <a href="#nosotros">Nosotros</a>
            <a href="#contacto">Contacto</a>
        </div>

        <div class="nav-actions">

            @auth
                @include('notificaciones.partials.cliente')
                <a href="{{ route('mis-pedidos.index') }}" class="btn-login">
                    <i class="fas fa-receipt"></i>
                    Mis pedidos
                </a>
                <span class="small">
                    Hola, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-out-alt"></i>
                        Salir
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    Iniciar sesión
                </a>

                <a href="{{ route('register') }}" class="btn-register">
                    Crear cuenta
                </a>
            @endauth

            <button class="mobile-menu"
                    id="mobileMenu"
                    type="button"
                    aria-label="Abrir menú">
                <i class="fas fa-bars"></i>
            </button>

        </div>
    </nav>

    {{-- PORTADA --}}
    <header class="hero" id="inicio">
        <div class="hero-content">

            <span class="hero-tag">
                Hecho con dedicación
            </span>

            <h1>
                El sabor de lo
                <span>hecho con amor.</span>
            </h1>

            <p>
                Descubre nuestra variedad de panes, tortas y productos
                de pastelería. Tradición, calidad y sabor en cada preparación.
            </p>

            <a href="#catalogo" class="btn-hero">
                Explorar productos
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>
    </header>

    {{-- BENEFICIOS --}}
    <section class="benefits">

        <div class="benefit">
            <i class="fas fa-bread-slice"></i>
            <div>
                <strong>Elaboración artesanal</strong>
                <small>Preparaciones con dedicación</small>
            </div>
        </div>

        <div class="benefit">
            <i class="fas fa-heart"></i>
            <div>
                <strong>Calidad y tradición</strong>
                <small>Sabor para compartir</small>
            </div>
        </div>

        <div class="benefit">
            <i class="fas fa-bag-shopping"></i>
            <div>
                <strong>Pedidos en línea</strong>
                <small>Compra de manera sencilla</small>
            </div>
        </div>

    </section>

    {{-- CATEGORÍAS --}}
    <section class="section" id="categorias">

        <div class="section-heading">
            <div class="eyebrow">Descubre nuestros productos</div>
            <h2>Explora nuestras categorias</h2>
            <p>Selecciona una categoria para descubrir sus productos.</p>
        </div>

        <div class="categories">

            <button type="button"
                    class="category category-filter active"
                    data-category-id="all">
                <div class="category-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h3>Todos</h3>
                <p>Descubre todos nuestros productos.</p>
            </button>

            @foreach ($categorias as $categoria)
                <button type="button"
                        class="category category-filter"
                        data-category-id="{{ $categoria->id }}">
                    <div class="category-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>{{ $categoria->nombre }}</h3>
                    <p>Ver productos de esta categoria.</p>
                </button>
            @endforeach

        </div>

    </section>
    <section class="section products-section" id="catalogo">

        <div class="section-heading">
            <div class="eyebrow">Nuestro catálogo</div>
            <h2>Productos para disfrutar</h2>
            <p>Conoce las opciones que Panadería Marisol tiene para ti.</p>
        </div>

        <div class="products-toolbar">

            <div>
                <strong style="font-size: 14px;">
                    Nuestros productos
                </strong>
                <p style="font-size: 11px; color: var(--gris); margin-top: 5px;">
                    Próximamente conectaremos aquí nuestro catálogo de productos.
                </p>
            </div>

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="search"
                       id="searchProduct"
                       placeholder="Buscar un producto..."
                       aria-label="Buscar productos">
            </div>

        </div>


        <div class="product-grid" id="productGrid">

            @forelse ($productos as $producto)

                <article class="product-card"
                        data-product-name="{{ strtolower($producto->nombre) }}"
                        data-category-id="{{ $producto->categoria_id }}">

                    <div class="product-card-image">

                        @if ($producto->imagen && file_exists(public_path($producto->imagen)))

                            <img
                                src="{{ asset($producto->imagen) }}"
                                alt="{{ $producto->nombre }}"
                                loading="lazy">

                        @else

                            <div style="height:100%;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-bread-slice"
                                style="font-size:55px;color:var(--dorado);">
                                </i>
                            </div>

                        @endif

                    </div>

                    <div class="product-card-content">

    @php
        $modalidad = $producto->modalidad_venta ?? 'presentacion';
        $cantidad = (float) $producto->cantidad_presentacion;
        $precioPresentacion = (float) $producto->precio_presentacion;
        $precioUnidad = $cantidad > 0 ? $precioPresentacion / $cantidad : 0;
        $unidad = $producto->unidadMedida->nombre ?? 'unidad';
        $cantidadTexto = rtrim(rtrim(number_format($cantidad, 3, '.', ''), '0'), '.');
    @endphp

    <div class="product-card-category">
        {{ $producto->categoria->nombre ?? 'Panadería' }}
    </div>

    <h3>{{ $producto->nombre }}</h3>

    <p class="product-card-description">
        {{ $producto->descripcion ?: 'Elaborado con dedicación para disfrutar cada momento.' }}
    </p>

    <div class="product-card-price">
    {{ $cantidadTexto }} {{ $unidad }} por S/ {{ number_format($precioPresentacion, 2) }}
</div>

<div style="margin-top:18px;">
    <form action="{{ route('carrito.agregar', $producto) }}" method="POST">
        @csrf
        <button type="submit"
                title="Agregar al carrito"
                aria-label="Agregar {{ $producto->nombre }} al carrito"
                style="width:100%;padding:13px;background:var(--cafe-oscuro);color:white;border:0;border-radius:10px;cursor:pointer;font-size:20px;">
            <i class="fas fa-shopping-cart"></i>
        </button>
    </form>
</div>

</div>

</article>

            @empty

                <div class="empty-products" style="grid-column: 1 / -1;">

                    <i class="fas fa-bread-slice"></i>

                    <h3>Pronto tendremos deliciosas opciones</h3>

                    <p>
                        Estamos preparando nuestro catálogo.
                        Vuelve pronto para descubrir nuestros productos.
                    </p>

                </div>

            @endforelse

            <div class="product-no-results" id="productNoResults">
                No encontramos productos para esta busqueda o categoria.
                Intenta realizar otra búsqueda.
            </div>

        </div>


    </section>

    {{-- NOSOTROS --}}
    <section class="section" id="nosotros">

        <div class="story">

            <div class="story-image"></div>

            <div class="story-content">

                <div class="eyebrow">Nuestra esencia</div>

                <h2>Tradición y sabor en cada día</h2>

                <p>
                    En Panadería Marisol creemos que los mejores momentos
                    también se comparten alrededor de una mesa.
                </p>

                <p>
                    Trabajamos para ofrecer productos de panadería y pastelería
                    elaborados con dedicación, buscando acompañarte en cada
                    momento de tu día.
                </p>

                <a href="#catalogo" class="btn-register">
                    Conoce nuestros productos
                </a>

            </div>

        </div>

    </section>

    {{-- CONTACTO Y REDES SOCIALES --}}
    <section class="contacto-social-section" id="contacto">
        <div class="contacto-social-container">

            @php
                $numeroWhatsappContacto = $contacto
                    ? preg_replace('/\D+/', '', $contacto->whatsapp ?? '')
                    : '';

                $numeroTelefonoContacto = $contacto
                    ? preg_replace('/\D+/', '', $contacto->telefono ?? '')
                    : '';
            @endphp


            <div class="contacto-social-grid">

                @if($contacto && $contacto->whatsapp_activo && preg_match('/^[0-9]{8,15}$/', $numeroWhatsappContacto))
                    <a class="contacto-social-link contacto-whatsapp"
                       href="https://wa.me/{{ $numeroWhatsappContacto }}?text={{ rawurlencode($contacto->mensaje_whatsapp ?: 'Hola, quisiera más información.') }}"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="WhatsApp: {{ $contacto->whatsapp }}">
                        <i class="fab fa-whatsapp"></i>
                        <span>{{ $contacto->whatsapp }}</span>
                    </a>
                @endif

                @if($contacto && $contacto->telefono_activo && preg_match('/^[0-9]{8,15}$/', $numeroTelefonoContacto))
                    <a class="contacto-social-link contacto-telefono"
                       href="tel:{{ $numeroTelefonoContacto }}"
                       aria-label="Teléfono: {{ $contacto->telefono }}">
                        <i class="fas fa-phone-alt"></i>
                        <span>{{ $contacto->telefono }}</span>
                    </a>
                @endif

                @if($contacto && $contacto->facebook_activo && filled($contacto->facebook_url))
                    <a class="contacto-social-link contacto-facebook"
                       href="{{ $contacto->facebook_url }}"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i><span>Facebook</span>
                    </a>
                @endif

                @if($contacto && $contacto->instagram_activo && filled($contacto->instagram_url))
                    <a class="contacto-social-link contacto-instagram"
                       href="{{ $contacto->instagram_url }}"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Instagram">
                        <i class="fab fa-instagram"></i><span>Instagram</span>
                    </a>
                @endif

                @if($contacto && $contacto->tiktok_activo && filled($contacto->tiktok_url))
                    <a class="contacto-social-link contacto-tiktok"
                       href="{{ $contacto->tiktok_url }}"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="TikTok">
                        <i class="fab fa-tiktok"></i><span>TikTok</span>
                    </a>
                @endif

                @if($contacto && $contacto->youtube_activo && filled($contacto->youtube_url))
                    <a class="contacto-social-link contacto-youtube"
                       href="{{ $contacto->youtube_url }}"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="YouTube">
                        <i class="fab fa-youtube"></i><span>YouTube</span>
                    </a>
                @endif

            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="footer">

        <div class="footer-content">

            <div>
                <h3>Panadería Marisol</h3>
                <p>
                    Tradición y sabor en cada día.
                    Gracias por acompañarnos y elegirnos.
                </p>
            </div>

            <div>
                <h4>Explora</h4>
                <p><a href="#inicio">Inicio</a></p>
                <p><a href="#categorias">Categorías</a></p>
                <p><a href="#catalogo">Productos</a></p>
                <p><a href="#nosotros">Nosotros</a></p>
                <p><a href="#contacto">Contacto</a></p>
            </div>

            <div>
                <h4>Tu cuenta</h4>
                <p><a href="{{ route('login') }}">Iniciar sesión</a></p>
                <p><a href="{{ route('register') }}">Crear cuenta</a></p>
                <p><a href="#catalogo">Ver catálogo</a></p>
            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} Panadería Marisol. Todos los derechos reservados.
        </div>

    </footer>

    {{-- MENSAJES --}}
    @if (session('success'))
        <div class="toast-message" id="toastMessage">
            <i class="fas fa-circle-check"
               style="color: #638b63; margin-right: 8px;"></i>
            {{ session('success') }}
        </div>
    @endif

    <script>
        // Menú adaptable para celulares.
        const mobileMenu = document.getElementById('mobileMenu');
        const navLinks = document.getElementById('navLinks');

        mobileMenu.addEventListener('click', function () {
            navLinks.classList.toggle('open');

            const icon = mobileMenu.querySelector('i');

            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-xmark');
        });

        // Cerrar menú al seleccionar una opción.
        document.querySelectorAll('#navLinks a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('open');

                const icon = mobileMenu.querySelector('i');

                icon.classList.add('fa-bars');
                icon.classList.remove('fa-xmark');
            });
        });

        // Desaparecer mensaje de confirmación.
        const toast = document.getElementById('toastMessage');

        if (toast) {
            setTimeout(function () {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity .4s';

                setTimeout(function () {
                    toast.remove();
                }, 400);
            }, 4000);
        }


        /* BUSCADOR DEL CATÁLOGO */

        const searchProduct = document.getElementById('searchProduct');
        const productCards = document.querySelectorAll('.product-card');
        const productNoResults = document.getElementById('productNoResults');
        const categoryFilters = document.querySelectorAll('.category-filter');

        let selectedCategory = 'all';

        function filterProducts() {
            const searchTerm = searchProduct
                ? searchProduct.value.trim().toLocaleLowerCase()
                : '';

            let visibleProducts = 0;

            productCards.forEach(function (card) {
                const productName = card.dataset.productName || '';
                const productCategory = card.dataset.categoryId || '';

                const matchesName = productName.includes(searchTerm);
                const matchesCategory =
                    selectedCategory === 'all' ||
                    productCategory === selectedCategory;

                const visible = matchesName && matchesCategory;

                card.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleProducts++;
                }
            });

            if (productNoResults) {
                productNoResults.style.display =
                    productCards.length > 0 && visibleProducts === 0
                        ? 'block'
                        : 'none';
            }
        }

        categoryFilters.forEach(function (button) {
            button.addEventListener('click', function () {
                selectedCategory = this.dataset.categoryId || 'all';

                categoryFilters.forEach(function (filter) {
                    filter.classList.remove('active');
                });

                this.classList.add('active');

                filterProducts();

                const catalogo = document.getElementById('catalogo');

                if (catalogo) {
                    catalogo.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        if (searchProduct) {
            searchProduct.addEventListener('input', filterProducts);
        }

        filterProducts();
    </script>

    {{-- BOTÓN FLOTANTE DE WHATSAPP --}}
    @if($contacto && $contacto->whatsapp_activo && filled($contacto->whatsapp))
        @php
            $numeroWhatsappFlotante = preg_replace('/\D+/', '', $contacto->whatsapp);
            $mensajeWhatsappFlotante = $contacto->mensaje_whatsapp
                ?: 'Hola, quisiera más información.';
        @endphp

        @if($numeroWhatsappFlotante)
            <a
                href="https://wa.me/{{ $numeroWhatsappFlotante }}?text={{ rawurlencode($mensajeWhatsappFlotante) }}"
                class="whatsapp-float"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="¿En qué te puedo ayudar? Escríbenos por WhatsApp">

                <span class="whatsapp-float-icon">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                </span>

                <span class="whatsapp-float-text">
                    <strong>¿En qué te puedo ayudar?</strong>
                    <span>Escríbenos por WhatsApp</span>
                </span>
            </a>
        @endif
    @endif
</body>
</html>
