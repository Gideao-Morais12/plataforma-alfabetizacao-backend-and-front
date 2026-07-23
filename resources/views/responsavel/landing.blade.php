<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kulonga - Plataforma de Alfabetização</title>

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f8f9fc;
        }

        :root{
            --primary:#5a4fcf;
            --secondary:#7c72e6;
        }

        /* ================= BANNER ================= */

        .banner{
            width:100%;
            min-height:100vh;
            position:relative;

            background-image:url("{{ asset('img/fundo1.jpg') }}");
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;

            display:flex;
            flex-direction:column;
        }

        .banner::before{
            content:'';
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.45);
        }

        .navbar,
        .content{
            position:relative;
            z-index:2;
        }

        /* ================= NAVBAR ================= */

        .navbar{
            width:90%;
            margin:auto;
            padding:25px 0;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:10px;
            color:#fff;
            font-size:32px;
            font-weight:700;
        }

        .logo i{
            color:var(--secondary);
        }

        .navbar ul{
            display:flex;
            gap:25px;
        }

        .navbar ul li{
            list-style:none;
        }

        .navbar ul li a{
            text-decoration:none;
            color:#fff;
            font-weight:500;
            transition:0.3s;
        }

        .navbar ul li a:hover{
            color:var(--secondary);
        }

        /* ================= HERO ================= */

        .content{
            flex:1;
            width:90%;
            margin:auto;

            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
        }

        .hero-text{
            max-width:700px;
            color:#fff;
        }

        .hero-text h1{
            font-size:58px;
            line-height:1.2;
            margin-bottom:20px;
        }

        .hero-text p{
            font-size:20px;
            line-height:1.8;
            color:#e4e4e4;
            margin-bottom:40px;
        }

        /* ================= BOTÕES ================= */

        .buttons{
            display:flex;
            justify-content:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .btn{
            padding:15px 35px;
            border:none;
            border-radius:40px;
            text-decoration:none;
            font-size:16px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-primary{
            background:var(--primary);
            color:#fff;
        }

        .btn-primary:hover{
            background:var(--secondary);
            transform:translateY(-3px);
        }

        .btn-outline{
            border:2px solid #fff;
            color:#fff;
            background:transparent;
        }

        .btn-outline:hover{
            background:#fff;
            color:var(--primary);
        }

        /* ================= RESPONSIVO ================= */

        @media(max-width:768px){

            .navbar{
                flex-direction:column;
                gap:20px;
            }

            .navbar ul{
                flex-wrap:wrap;
                justify-content:center;
            }

            .hero-text h1{
                font-size:38px;
            }

            .hero-text p{
                font-size:17px;
            }

        }

        @media(max-width:500px){

            .hero-text h1{
                font-size:30px;
            }

            .hero-text p{
                font-size:15px;
            }

            .btn{
                width:100%;
            }

        }

        /* ================= FOOTER ================= */

.footer{
    background:#1d1d1d;
    color:#fff;
    padding:40px 20px;
    text-align:center;
}

.footer-logo{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    font-size:28px;
    font-weight:700;
    margin-bottom:15px;
}

.footer-logo i{
    color:var(--secondary);
}

.footer p{
    color:#ccc;
    margin-bottom:25px;
}

.socials{
    display:flex;
    justify-content:center;
    gap:15px;
    margin-bottom:25px;
}

.socials a{
    width:45px;
    height:45px;
    background:rgba(255,255,255,0.08);
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
    color:#fff;
    text-decoration:none;
    transition:0.3s;
}

.socials a:hover{
    background:var(--primary);
    transform:translateY(-3px);
}

.copyright{
    color:#aaa;
    font-size:14px;
}

    </style>
</head>
<body>

    <div class="banner">

        <!-- NAVBAR -->
        <div class="navbar">

            <div class="logo">
                <i class="fas fa-book-open"></i>
                Kulonga
            </div>

            <ul>
                <li><a href="#">Início</a></li>
                <li><a href="#">Sobre</a></li>
                <li><a href="#">Contato</a></li>
            </ul>

        </div>

        <!-- HERO -->
        <div class="content">

            <div class="hero-text">

                <h1>
                    Aprender pode ser divertido
                </h1>

                <p>
                    Plataforma moderna para acompanhar a alfabetização infantil.
                </p>

                <div class="buttons">

                    <a href="{{ route('responsavel.login') }}" class="btn btn-primary">
                        COMEÇAR
                    </a>

                    <a href="{{ route('responsavel.login') }}" class="btn btn-outline">
                        ENTRAR
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- FOOTER -->
<footer class="footer">

<div class="footer-content">

    <div class="footer-logo">
        <i class="fas fa-book-open"></i>
        <span>Kulonga</span>
    </div>

    <p>
        Plataforma moderna de alfabetização infantil.
    </p>

    <div class="socials">

        <a href="#"><i class="fab fa-facebook-f"></i></a>

        <a href="#"><i class="fab fa-instagram"></i></a>

        <a href="#"><i class="fab fa-youtube"></i></a>

        <a href="#"><i class="fab fa-linkedin-in"></i></a>

    </div>

    <div class="copyright">
        © 2026 Kulonga - Todos os direitos reservados.
    </div>

</div>

</footer>

</body>
</html>