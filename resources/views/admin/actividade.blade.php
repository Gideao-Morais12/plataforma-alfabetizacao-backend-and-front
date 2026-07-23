<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>Criar Atividade</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

        /* ===== LAYOUT ===== */
        .topbar{
            position:fixed; top:0; width:100%; height:60px;
            background:#fff; display:grid;
            grid-template-columns:2fr 10fr 0.4fr 1fr;
            align-items:center; padding:0 20px;
            box-shadow:0 4px 8px rgba(0,0,0,0.08);
            z-index:1030;
        }
        .logo h2{color:#4682B4;}
        .search{justify-self:center;width:60%;position:relative;}
        .search input{
            width:100%;height:40px;padding:0 40px;
            border:none;outline:none;border-radius:10px;
            background:#f5f5f5;
        }
        .search i{position:absolute;right:15px;top:10px;}
        .user{width:45px;height:45px;}
        .user img{width:100%;height:100%;border-radius:50%;object-fit:cover;}

        .sidebar{
            position:fixed;top:60px;left:0;
            width:260px;height:calc(100% - 60px);
            background:#4682B4;padding-top:20px;
        }
        .sidebar ul{list-style:none;padding:0;}
        .sidebar ul li a{
            display:flex;align-items:center;
            height:55px;color:#fff;text-decoration:none;
            padding-left:20px;transition:.3s;
        }
        .sidebar ul li a i{min-width:35px;}
        .sidebar ul li:hover{background:#fff;}
        .sidebar ul li:hover a{color:#4682B4;}

        .main{
            margin-left:260px;
            padding:80px 20px 20px;
            background:#f5f5f5;
            min-height:100vh;
        }

        @media(max-width:1115px){
            .sidebar{width:60px;}
            .main{margin-left:60px;}
        }

        /* ===== ANIMAÇÕES ===== */
        .fade-in{
            opacity:0;
            transform:translateY(20px);
            animation:fadeInUp .6s ease forwards;
        }
        @keyframes fadeInUp{
            to{opacity:1;transform:translateY(0);}
        }

        .item-anim{
            opacity:0;
            transform:scale(.95);
            animation:popIn .35s ease forwards;
        }
        @keyframes popIn{
            to{opacity:1;transform:scale(1);}
        }

        .card:hover{
            transform:translateY(-2px);
            transition:.2s ease;
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="logo"><h2>Alfa Digital</h2></div>
    <div class="search">
        <input type="text" placeholder="Pesquisar...">
        <i class="fas fa-search"></i>
    </div>
    <i class="fas fa-bell"></i>
    <div class="user">
        <img src="" alt="user">
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <ul>
        <li><a href="{{ route('admin.dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a></li>
        <li><a href="{{ route('responsavel.index') }}"><i class="fas fa-user-tie"></i> Responsáveis</a></li>
        <li><a href="#"><i class="fas fa-child"></i> Crianças</a></li>
        <li><a href="#"><i class="fas fa-puzzle-piece"></i> Atividades</a></li>
        <li>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">@csrf</form>
            <a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </li>
    </ul>
</div>

<!-- CONTEÚDO -->
<div class="main">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-9 col-md-10">

                <div class="card shadow-sm border-0 fade-in">
                    <div class="card-header bg-primary text-white py-2">
                        <strong>Criar Atividade</strong>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('atividades.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="total_itens" id="total_itens" value="0">

                            <!-- DADOS -->
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small">Nome</label>
                                    <input type="text" name="nome" class="form-control form-control-sm" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small">Tipo</label>
                                    <select name="tipo" class="form-select form-select-sm" required>
                                        <option value="">Selecione</option>
                                        <option value="vogal">Vogal</option>
                                        <option value="silaba">Sílabas</option>
                                        <option value="palavra">Palavras</option>
                                        <option value="frase">Frases</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small">Descrição</label>
                                    <textarea name="descricao" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                            </div>

                            <!-- ITENS -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="text-primary">Itens da Atividade</strong>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItem()">
                                    + Item
                                </button>
                            </div>

                            <div id="hint-itens" class="text-muted small mb-2">
                                Clique em <strong>+ Item</strong> para começar a montar a atividade
                            </div>

                            <div id="itens-container"></div>

                            <div class="text-end mt-3">
                                <button class="btn btn-primary btn-sm px-4">
                                    Salvar
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS DINÂMICO -->
<script>
let index = 0;

function addItem() {
    const container = document.getElementById('itens-container');
    document.getElementById('hint-itens').style.display = 'none';

    const html = `
        <div class="card mb-2 item-anim">
            <div class="card-body py-2">
                <div class="row g-2">

                    <div class="col-md-3">
                        <label class="form-label small">Conteúdo</label>
                        <input type="text" name="itens[${index}][conteudo]"
                               class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Palavra</label>
                        <input type="text" name="itens[${index}][palavra]"
                               class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Imagem</label>
                        <input type="file" name="itens[${index}][imagem]"
                               class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Áudio</label>
                        <input type="file" name="itens[${index}][audio]"
                               class="form-control form-control-sm">
                    </div>

                </div>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);

    index++;
    document.getElementById('total_itens').value = index;

    const btn = document.querySelector('.btn-outline-primary');
    btn.classList.add('btn-primary','text-white');
    setTimeout(()=>btn.classList.remove('btn-primary','text-white'),200);
}
</script>

</body>
</html>
