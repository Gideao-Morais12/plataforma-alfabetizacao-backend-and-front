<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Listar Criancas</title>
    <style>
         *{margin:0;padding:0;box-sizing:border-box;font-family:'poppins',sans-serif;}
    .topbar{position: fixed; top:0; width:100%; height:60px; background:#fff; display:grid; grid-template-columns:2fr 10fr 0.4fr 1fr; align-items:center; padding:0 20px; box-shadow:0 4px 8px rgba(0,0,0,0.08); z-index:1030;}
    .logo h2{color:#4682B4;}
    .search{position:relative; justify-self:center; width:60%;}
    .search input{width:100%; height:40px; padding:0 40px; border:none; outline:none; border-radius:10px; background:#f5f5f5;}
    .search i{position:absolute; right:15px; top:10px; cursor:pointer;}
    .user{position:relative; width:50px; height:50px;}
    .user img{width:100%; height:100%; object-fit:cover; border-radius:50%;}

    /* Sidebar */
    .sidebar{position:fixed; top:60px; left:0; width:260px; height:calc(100% - 60px); background:#4682B4; overflow-x:hidden; padding-top:20px;}
    .sidebar ul{list-style:none;}
    .sidebar ul li a{display:flex; align-items:center; height:60px; color:#fff; text-decoration:none; padding-left:15px; transition:.3s;}
    .sidebar ul li:hover{background:#fff;}
    .sidebar ul li:hover a{color:#4682B4;}
    .sidebar ul li a i{min-width:40px; font-size:20px;}
    .main{
    margin-top:60px;
    margin-left:260px;
    padding:20px;
    min-height:calc(100vh - 60px);
    background:#f8f9fa;
}

/* Cabeçalho */
.user-header,
.user-row{
    display:grid;
    grid-template-columns:3fr 3fr 2fr 4fr;
    align-items:center;
    padding:10px 15px;
}
.user-header{
    background:#f8f9fa;
    font-weight:600;
    border-bottom:1px solid #dee2e6;
}
.user-row:hover{background:#f1f7fc;}
.user-row:last-child{border-bottom:none;}


/* Linhas */
.user-row{
    border-bottom:1px solid #dee2e6;
    background:#fff;

    /* animação linhas */
    opacity:1;
    transform:translateX(-20px);
    transition:all 0.5s ease;
}
.user-row.show{
    opacity:1;
    transform:translateX(0);
}
.user-row:hover{background:#f1f7fc;}
.user-row:last-child{border-bottom:none;}





    @media(max-width:1115px){.sidebar{width:60px;}.main{margin-left:60px;}}
    @media(max-width:500px){.topbar{grid-template-columns:1fr 5fr 0.4fr 1fr;}}

    </style>
</head>
<body>

  <!-- Topbar -->
  <div class="topbar">
    <div class="logo"><h2>Alfa Digital</h2></div>
    <div class="search"><input type="text" placeholder="Search here"><i class="fas fa-search"></i></div>
    <i class="fas fa-bell"></i>
    <div class="user"><img src="" alt="user"></div>
  </div>

    <!-- Sidebar -->
    <div class="sidebar">
    <ul>
      <li><a href="{{route('admin.dashboard')}}"><i class="fas fa-th-large"></i> Dashboard</a></li>
      <li><a href="{{ route('responsavel.index') }}"><i class="fas fa-user-tie"></i> Responsáveis</a></li>
      <li><a href="#" ><i class="fas fa-child"></i> Crianças</a></li>
      <li><a href="{{ route('actividade.create')}}"><i class="fas fa-puzzle-piece"></i> Atividades</a></li>
      <li>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">@csrf</form>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i> Sair
        </a>
      </li>
    </ul>
  </div>

  <div class="main">
<div class="container-fluid">

<h5 class="fw-bold text-primary mb-3">
    <i class="fas fa-user"></i> Dados do Usuário
</h5>

<div class="user-list" id="listaUsuarios">

    <div class="user-header">
        <div>Nome</div>
        <div>genero</div>
        <div>data_nasc</div>
        <div class="text-end">Ações</div>
    </div>

    @foreach($alunos as $a)
    <div class="user-row">
        <div>{{ $a->nome }}</div>
        <div>{{ $a->genero }}</div>
        <div>{{ $a->data_nasc }}</div>
        <div class="text-end">
            <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#verAluno{{ $a->id }}" >Ver</a>
            <form action="#" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm"
                onclick="return confirm('Tem certeza que deseja apagar este responsável?')">
                Eliminar</button>
            </form>
        </div>
    </div>
    @endforeach

</div>
</div>
</div>



@foreach($alunos as $a)
<div class="modal fade" id="verAluno{{ $a->id }}" tabindex="-1">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">Dados do Aluno</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<div class="row align-items-center">
    <div class="col-md-4 text-center">
        <img src="{{ $a->img_aluno ? asset('storage/'.$a->img_aluno) : asset('images/user-default.png') }}"
        class="rounded-circle" style="width:150px;height:150px;object-fit:cover;">
    </div>
    <div class="col-md-8">
        <p><strong>Nome:</strong> {{ $a->nome }}</p>
        <p><strong>data_nasc:</strong> {{ $a->email }}</p>
        <p><strong>genero:</strong> {{ $a->genero }}</p>
    </div>
</div>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
</div>

</div>
</div>
</div>
@endforeach

</div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
window.addEventListener('load', () => {

    const container = document.getElementById('listaUsuarios');
    const rows = document.querySelectorAll('.user-row');

    container.classList.add('show');

    rows.forEach((row, index) => {
        setTimeout(() => {
            row.classList.add('show');
        }, index * 120);
    });

});
</script>
</body>
</html>