<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Painel</title>
  
  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'poppins',sans-serif;}
    .topbar{position: fixed; top:0; width:100%; height:60px; background:#fff; display:grid; grid-template-columns:2fr 10fr 0.4fr 1fr; align-items:center; padding:0 20px; box-shadow:0 4px 8px rgba(0,0,0,0.08); z-index:1030;}
    .logo h2{
        color:#4682B4;
        font-size:25px;
    
    }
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
    .sidebar a{
  color:#fff;
}
    
    /* Main */
    .main{margin-left:260px; padding:80px 20px 20px; background:#f5f5f5; min-height:100vh;}
    .cards{display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:20px;}
    .cards .card{padding:20px; display:flex; justify-content:space-between; align-items:center; background:#fff; border-radius:10px; box-shadow:0 7px 25px rgba(0,0,0,0.08);}
    .number{font-size:35px; font-weight:500; color:#4682B4;}
    .card-name{font-weight:600; color:#888;}
    .icon-box i{font-size:45px; color:#4682B4;}
    
    /* Charts */
    .charts{display:grid; grid-template-columns:2fr 1fr; gap:20px;}
    .chart{background:#fff; padding:20px; border-radius:10px; box-shadow:0 7px 25px rgba(0,0,0,0.08);}
    .chart h2{text-align:center; margin-bottom:10px; color:#666;}
    
    /* Foto preview */
    .foto-preview{
      width:100px; height:100px; border-radius:50%; border:2px dashed #0d6efd;
      display:flex; justify-content:center; align-items:center; overflow:hidden;
      background:#f5f5f5; cursor:pointer; margin:0 auto 10px;
    }
    .foto-preview img{width:100%; height:100%; object-fit:cover; border-radius:50%;}
    .sidebar ul li a{
  color:#fff;
  transition: all .3s ease;
}

.sidebar ul li a i{
  color:#fff;
}

.sidebar ul li:hover{
  background:#fff;
}

.sidebar ul li:hover a,
.sidebar ul li:hover a i{
  color:#4682B4;
}

    /* Responsivo */
    @media(max-width:1115px){.sidebar{width:60px;}.main{margin-left:60px;}}
    @media(max-width:880px){.cards{grid-template-columns:1fr;} .charts{grid-template-columns:1fr;}}
    @media(max-width:500px){.topbar{grid-template-columns:1fr 5fr 0.4fr 1fr;}.cards{grid-template-columns:1fr;}}
  </style>
</head>
<body>

  <!-- Topbar -->
  <div class="topbar">
    <div class="logo"><h2>
    <i class="fas fa-book"></i>Alfa Digital<i class="fas fa-pencil-alt"></i></h2></div>
    <div class="search"><input type="text" placeholder="Search here"><i class="fas fa-search"></i></div>
    <i class="fas fa-bell"></i>
    <div class="user"><img src="" alt="user"></div>
  </div>

  <!-- Sidebar -->
  <div class="sidebar">
    <ul>
      <li><a href="#"><i class="fas fa-th-large"></i> Dashboard</a></li>
      <li><a href="{{ route('responsavel.index') }}"><i class="fas fa-user-tie"></i> Responsáveis</a></li>
      <li><a href="{{route('admin.aluno.index')}}" ><i class="fas fa-child"></i> Crianças</a></li>
      <li><a href="{{ route('actividade.create')}}"><i class="fas fa-puzzle-piece"></i> Atividades</a></li>
      <li>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">@csrf</form>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i> Sair
        </a>
      </li>
      <li><a href="#" data-bs-toggle="modal" data-bs-target="#modalRelatorios"><i class="fas fa-chart-line"></i> Relatórios</a></li>
    </ul>
  </div>

  <!-- Main -->
  <div class="main">
    <div class="cards">
      <div class="card"><div><div class="number">{{$totalUsuarios}}</div><div class="card-name">Total de usuários</div></div><div class="icon-box"><i class="fas fa-users"></i></div></div>
      <div class="card"><div><div class="number">{{ $totalAlunos}}</div><div class="card-name">Crianças</div></div><div class="icon-box"><i class="fas fa-child"></i></div></div>
      <div class="card"><div><div class="number">{{ $totalResponsaveis }}</div><div class="card-name">Responsáveis</div></div><div class="icon-box"><i class="fas fa-user-tie"></i></div></div>
      <div class="card"><div><div class="number">{{ $totalAtividade }}</div><div class="card-name">Actividades</div></div><div class="icon-box"><i class="fas fa-puzzle-piece"></i></div></div>
    </div>

    <div class="charts">
      <div class="chart"><h2>Crescimento de Usuarios</h2><canvas id="lineChart"></canvas></div>
      <div class="chart"><h2>Faixa Etária</h2><canvas id="doughnut"></canvas></div>
    </div>
  </div>

  <!-- Modal Relatórios -->
<div class="modal fade" id="modalRelatorios" tabindex="-1" aria-labelledby="modalRelatoriosLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalRelatoriosLabel">📊 Download de Relatórios</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <!-- ===== USUÁRIOS ===== -->
                <div class="mb-4">
                    <h6 class="fw-bold text-primary">👥 Relatórios de Usuários</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.relatorios.usuarios.pdf') }}" class="btn btn-outline-primary btn-sm">
                            📄 Usuários (PDF)
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            📊 Usuários (Excel)
                        </a>
                    </div>
                </div>

                <hr>

                <!-- ===== ATIVIDADES ===== -->
                <div class="mb-4">
                    <h6 class="fw-bold text-success">🎮 Relatórios de Atividades</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.relatorios.atividades') }}" class="btn btn-outline-primary btn-sm">
                            📄 Atividades (PDF)
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            📊 Atividades (Excel)
                        </a>
                    </div>
                </div>

                <hr>

                <!-- ===== ACESSOS ===== -->
                <div class="mb-4">
                    <h6 class="fw-bold text-warning">⏱ Relatórios de Acessos</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            📄 Tempo de Acesso (PDF)
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            📊 Tempo de Acesso (Excel)
                        </a>
                    </div>
                </div>

                <hr>

                <!-- ===== DESEMPENHO ===== -->
                <div class="mb-4">
                    <h6 class="fw-bold text-danger">📈 Relatórios de Desempenho</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            📄 Desempenho Geral (PDF)
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            📊 Desempenho Geral (Excel)
                        </a>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Fechar
                </button>
            </div>

        </div>
    </div>
</div>









 


 


 
  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Preview da foto Responsável
   
    // Chart.js
    const responsaveis = @json($responsaveisMes);
    const alunos = @json($alunosMes);

    const meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];

    // Criar arrays completos com 12 meses (evita erro se faltar mês)
    let dadosResponsaveis = [];
    let dadosAlunos = [];

    for (let i = 1; i <= 12; i++) {
        dadosResponsaveis.push(responsaveis[i] ?? 0);
        dadosAlunos.push(alunos[i] ?? 0);
    }

    const ctx = document.getElementById('lineChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: meses,
            datasets: [
                {
                    label: 'Responsáveis',
                    data: dadosResponsaveis,
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Alunos',
                    data: dadosAlunos,
                    borderWidth: 2,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            }
        }
    });


    document.addEventListener("DOMContentLoaded", function() {

const faixas = @json($faixas);

console.log("Faixas etárias:", faixas); // para debugar no console

const ctx2 = document.getElementById('doughnut');

if (!ctx2) {
    console.error("Canvas do Doughnut não encontrado!");
    return;
}

new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: Object.keys(faixas),
        datasets: [{
            data: Object.values(faixas),
            backgroundColor: [
                'rgba(45,155,99,1)',
                'rgba(54,162,235,1)',
                'rgba(255,206,86,1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true
    }
});

});
  
  
  
  </script>

</body>
</html>
