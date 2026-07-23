<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastrar Responsavel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* Topbar */
.topbar{
    position: fixed;
    top:0;
    width:100%;
    height:60px;
    background:#fff;
    display:grid;
    grid-template-columns:2fr 10fr 0.4fr 1fr;
    align-items:center;
    padding:0 20px;
    box-shadow:0 4px 8px rgba(0,0,0,0.08);
    z-index:1030;
}
.logo h2{color:#4682B4;}
.search{position:relative; justify-self:center; width:60%;}
.search input{
    width:100%;
    height:40px;
    padding:0 40px;
    border:none;
    outline:none;
    border-radius:10px;
    background:#f5f5f5;
}
.search i{
    position:absolute;
    right:15px;
    top:10px;
    cursor:pointer;
}
.user{
    position:relative;
    width:50px;
    height:50px;
}
.user img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
}

/* Sidebar */
.sidebar{
    position:fixed;
    top:60px;
    left:0;
    width:260px;
    height:calc(100% - 60px);
    background:#4682B4;
    overflow-x:hidden;
    padding-top:20px;
}
.sidebar ul{list-style:none;}
.sidebar ul li a{
    display:flex;
    align-items:center;
    height:60px;
    color:#fff;
    text-decoration:none;
    padding-left:15px;
    transition:.3s;
}
.sidebar ul li:hover{background:#fff;}
.sidebar ul li:hover a{color:#4682B4;}
.sidebar ul li a i{min-width:40px; font-size:20px;}

/* Main */
.main{
    margin-top:60px;
    margin-left:260px;
    padding:20px;
    min-height:calc(100vh - 60px);
    background:#f8f9fa;
}

/* Card do formulário */
.user-list{
    background:#fff;
    border:1px solid #dee2e6;
    border-radius:8px;
    max-width:900px;
    margin:auto;

    /* ANIMAÇÃO */
    opacity:0;
    transform:translateY(30px);
    transition:all 0.6s ease;
}
.user-list.show{
    opacity:1;
    transform:translateY(0);
}

.user-header{
    padding:12px 15px;
    background:#f8f9fa;
    font-weight:600;
    border-bottom:1px solid #dee2e6;
}

/* Avatar */
.avatar-preview{
    width:150px;
    height:150px;
    border-radius:50%;
    border:3px dashed #4682B4;
    background:#fff url('https://cdn-icons-png.flaticon.com/512/3135/3135715.png') center center no-repeat;
    background-size:60%;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    margin:auto;
}
.avatar-preview img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* Inputs animação */
.form-control{
    transition:0.3s;
}
.form-control:focus{
    border-color:#4682B4;
    box-shadow:0 0 0 0.15rem rgba(70,130,180,.25);
}

/* Responsivo */
@media(max-width:1115px){
    .sidebar{width:60px;}
    .main{margin-left:60px;}
}
@media(max-width:500px){
    .topbar{grid-template-columns:1fr 5fr 0.4fr 1fr;}
}
</style>
</head>

<body>

<!-- Topbar -->
<div class="topbar">
    <div class="logo"><h2>Alfa Digital</h2></div>
    <div class="search">
        <input type="text" placeholder="Search here">
        <i class="fas fa-search"></i>
    </div>
    <i class="fas fa-bell"></i>
    <div class="user">
        <img src="" alt="user">
    </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <ul>
        <li><a href="{{route('admin.dashboard')}}"><i class="fas fa-th-large"></i> Dashboard</a></li>
        <li><a href="{{route('responsavel.index')}}"><i class="fas fa-user-tie"></i> Responsáveis</a></li>
        <li><a href="#"><i class="fas fa-user-plus"></i> Cadastrar Responsável</a></li>
        <li>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </li>
    </ul>
</div>

<!-- Main -->
<div class="main">
<div class="container-fluid">

<div class="user-list" id="formCard">

    <div class="user-header">
        <i class="fas fa-user-plus"></i> Cadastrar Responsável
    </div>

    @if ($errors->any())
    <div class="alert alert-danger m-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="p-4">
        <form action="{{ route('responsaveis.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <div class="col-md-3 text-center">
                    <div class="avatar-preview">
                        <img id="preview" src="{{ asset('images/user-default.png') }}" alt="">
                    </div>
                    <input type="file" name="img_resp" class="form-control mt-2" accept="image/*" onchange="previewImagem(event)">
                </div>

                <div class="col-md-9">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Telefone</label>
                            <input type="text" name="telefone1" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Senha</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save"></i> Salvar
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

</div>

</div>
</div>

<script>
/* Preview da imagem */
function previewImagem(event){
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
}

/* Animação suave ao carregar */
window.addEventListener('load', () => {
    document.getElementById('formCard').classList.add('show');
});
</script>

</body>
</html>
