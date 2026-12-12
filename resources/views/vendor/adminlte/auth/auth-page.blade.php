
@extends('adminlte::master')

@section('adminlte_css')
    @stack('css')
    @yield('css')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
            font-family: 'DM Sans', sans-serif;
        }


/* =====================================================
   FONDO LOGIN - ELIMINAR FRANJA SUPERIOR
   PANADERÍA MARISOL
   ===================================================== */

html,
body {
    width: 100% !important;
    height: 100% !important;
    min-height: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
}

body {
    overflow-x: hidden !important;
}

/* Eliminar espacios del contenedor AdminLTE */
.wrapper,
body > .wrapper {
    width: 100% !important;
    min-height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
}

/* Pantalla completa desde el primer píxel */
.login-page,
.register-page,
.password-page,
.reset-page,
.verify-page,
.confirm-page {
    position: fixed !important;
    inset: 0 !important;

    width: 100vw !important;
    height: 100vh !important;
    height: 100dvh !important;
    min-height: 100vh !important;

    margin: 0 !important;
    padding: 15px !important;
    border: 0 !important;

    display: flex !important;
    align-items: center !important;
    justify-content: center !important;

    overflow-y: auto !important;
    overflow-x: hidden !important;

    z-index: 9999 !important;

    background-color: #38291f !important;

    background-image:
        linear-gradient(
            rgba(42, 27, 18, 0.62),
            rgba(42, 27, 18, 0.72)
        ),
        url('/images/fondo-login.jpg') !important;

    background-position: center center !important;
    background-size: cover !important;
    background-repeat: no-repeat !important;
    background-attachment: scroll !important;
}

/* Caja del login */
.login-box {
    width: 100% !important;
    max-width: 430px !important;
    margin: auto !important;
    flex-shrink: 0;
}


        /* Caja exterior */
        .login-box {
            width: 100%;
            max-width: 430px;
            margin: 0 auto;
        }

        /* Tarjeta blanca */
        .login-card {
            width: 100%;
            background: #ffffff;
            border-radius: 22px;
            padding: 30px 34px;
            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.30);
            border: 1px solid rgba(255, 255, 255, 0.55);
        }

        /* Logo y nombre dentro de la tarjeta */
        .login-brand {
            text-align: center;
            margin-bottom: 22px;
        }

        .login-logo {
            width: 130px;
            height: 130px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }

        .login-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: #38291f;
            margin: 0;
            line-height: 1.2;
        }

        .login-brand p {
            font-size: 13px;
            color: #927b68;
            margin: 6px 0 0;
        }

        /* Título del formulario */
        .login-heading {
            text-align: center;
            margin-bottom: 22px;
        }

        .login-heading h2 {
            font-family: 'Playfair Display', serif;
            color: #38291f;
            font-size: 25px;
            font-weight: 600;
            margin: 0 0 7px;
        }

        .login-heading p {
            color: #8a8179;
            font-size: 13px;
            margin: 0;
        }

        /* Campos */
        .login-card .form-group {
            margin-bottom: 15px;
        }

        .login-card label {
            color: #4c3a2d;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .login-card .form-control {
            height: 46px;
            border: 1px solid #e4dcd4;
            border-radius: 10px;
            padding: 10px 13px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #38291f;
            background: #fffdfb;
            box-shadow: none;
        }

        .login-card .form-control:focus {
            border-color: #895a38;
            box-shadow: 0 0 0 3px rgba(137, 90, 56, 0.12);
        }

        .login-card .form-control::placeholder {
            color: #b5a69a;
        }

        /* Recordarme y contraseña olvidada */
        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin: 3px 0 20px;
            font-size: 12px;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #75665a;
            margin: 0;
            font-weight: 400 !important;
        }

        .login-remember input {
            accent-color: #895a38;
            margin: 0;
        }

        .login-forgot {
            color: #895a38;
            font-weight: 600;
            text-decoration: none;
        }

        .login-forgot:hover {
            color: #5e3b25;
            text-decoration: underline;
        }

        /* Botón */
        .login-card .login-button {
            width: 100%;
            min-height: 47px;
            border: none;
            border-radius: 11px;
            background: #895a38;
            color: #ffffff;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.2px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .login-card .login-button:hover {
            background: #6f452a;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Mensajes de validación */
        .login-card .invalid-feedback {
            display: block;
            font-size: 12px;
            margin-top: 5px;
        }

        .login-card .alert {
            border-radius: 10px;
            font-size: 13px;
            padding: 10px 13px;
            margin-bottom: 15px;
        }

        /* No mostrar pie de página */
        .login-footer {
            display: none !important;
        }

        /* Adaptación a pantallas pequeñas */
        @media (max-width: 480px) {
            .login-page {
                padding: 12px;
            }

            .login-card {
                padding: 24px 21px;
                border-radius: 18px;
            }

            .login-logo {
                width: 70px;
                height: 70px;
            }

            .login-brand h1 {
                font-size: 24px;
            }

            .login-heading h2 {
                font-size: 23px;
            }
        }

        /* Pantallas de poca altura: compactar para evitar desplazamiento */
        @media (max-height: 700px) {
            .login-page {
                padding: 8px;
            }

            .login-card {
                padding: 18px 27px;
            }

            .login-brand {
                margin-bottom: 13px;
            }

            .login-logo {
                width: 130px;
                height: 130px;
                object-fit: contain;
                display: block;
                margin: 0 auto 12px;
            }

            .login-brand h1 {
                font-size: 23px;
            }

            .login-brand p {
                margin-top: 3px;
                font-size: 12px;
            }

            .login-heading {
                margin-bottom: 14px;
            }

            .login-heading h2 {
                font-size: 22px;
                margin-bottom: 4px;
            }

            .login-card .form-group {
                margin-bottom: 10px;
            }

            .login-card .form-control {
                height: 42px;
            }

            .login-options {
                margin-bottom: 13px;
            }

            .login-card .login-button {
                min-height: 43px;
            }
        }
    </style>
@stop

@section('body')
    @php
        $authType = $authType ?? 'login';
    @endphp

    <div class="{{ $authType }}-page">

        <div class="login-box">

            <div class="login-card">

                {{-- LOGO Y NOMBRE DENTRO DE LA TARJETA --}}
                <div class="login-brand">
                    <img
                        src="{{ asset('images/logo-panaderia.png') }}"
                        alt="Logo Panadería Marisol"
                        class="login-logo"
                    >

                    <h1>Panadería Marisol</h1>
                    <p>Tradición y sabor en cada día</p>
                </div>

                {{-- CONTENIDO DEL LOGIN --}}
                @yield('auth_header')
                @yield('auth_body')
                @yield('auth_footer')

            </div>

        </div>

    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')
@stop
