<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPQ Al-Itisham Ibnu Hamada</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            overflow: hidden;
            font-family: "Segoe UI", sans-serif;

            background:
                radial-gradient(circle at top,
                    rgba(212, 175, 55, 0.12),
                    transparent 40%),
                linear-gradient(135deg,
                    #08120d,
                    #10251a,
                    #08120d);

            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .container {
            width: 90%;
            max-width: 600px;
            text-align: center;
        }

        .logo-box {
            width: 140px;
            height: 140px;
            margin: auto;
            border-radius: 50%;

            display: flex;
            justify-content: center;
            align-items: center;

            background: rgba(255, 255, 255, .04);

            border: 1px solid rgba(212, 175, 55, .25);

            box-shadow:
                0 0 40px rgba(212, 175, 55, .12),
                inset 0 0 25px rgba(255, 255, 255, .03);

            animation: floatLogo 5s ease-in-out infinite;
        }

        .logo-box img {
            width: 90px;
            height: 90px;
            object-fit: contain;
        }

        h1 {
            margin-top: 30px;
            color: #d4af37;
            font-size: 2.2rem;
            font-weight: 800;

            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp .8s ease forwards;
            animation-delay: .3s;
        }

        .subtitle {
            margin-top: 15px;

            color: rgba(255, 255, 255, .75);

            line-height: 1.8;

            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp .8s ease forwards;
            animation-delay: .7s;
        }

        .progress {
            margin-top: 40px;
            width: 100%;
            height: 6px;

            background: rgba(255, 255, 255, .08);

            border-radius: 50px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            width: 0;

            background:
                linear-gradient(90deg,
                    #fff5bf,
                    #d4af37);

            border-radius: 50px;

            animation: loading 3s linear forwards;
        }

        .footer {
            margin-top: 25px;

            font-size: .9rem;

            color: rgba(255, 255, 255, .45);
        }

        @keyframes floatLogo {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes loading {
            from {
                width: 0%;
            }

            to {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="logo-box">
            <img src="{{ asset('images/logo.png') }}" alt="Logo TPQ"
                onerror="this.src='https://placehold.co/100x100/08120d/d4af37?text=TPQ';">
        </div>

        <h1>TPQ Al-Itisham Ibnu Hamada</h1>

        <div class="subtitle">
            Sistem Informasi Pendidikan Islam<br>
            Modern • Aman • Terintegrasi
        </div>

        <div class="progress">
            <div class="progress-bar"></div>
        </div>

        <div class="footer">
            Memuat aplikasi...
        </div>

    </div>

    <script>
        setTimeout(function() {
            window.location.href = "/home";
        }, 3000);
    </script>

</body>

</html>