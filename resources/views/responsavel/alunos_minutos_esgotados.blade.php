<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos com Minutos Esgotados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="p-4">

<h2 class="mb-4">Alunos com minutos esgotados</h2>

<table class="table table-bordered table-striped" id="alunosTable">
    <thead class="table-dark">
        <tr>
            <th>Nome</th>
            <th>Minutos Usados</th>
            <th>Limite</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        @forelse($alunosEsgotados as $aluno)
            @php
                $sessao = $aluno->sessoes->firstWhere('data', date('Y-m-d'));
                $minutosUsados = $sessao ? $sessao->minutos_usados : 0;
            @endphp
            <tr id="aluno-{{ $aluno->id }}">
                <td>{{ $aluno->nome }}</td>
                <td>{{ $minutosUsados }} min</td>
                <td>{{ $aluno->limite_minutos }} min</td>
                <td>
                    <button class="btn btn-warning btn-sm desbloquear-btn" data-id="{{ $aluno->id }}">
                        🔓 Desbloquear
                    </button>
                </td>
            </tr>
        @empty
            <tr id="nenhumAluno">
                <td colspan="4" class="text-center">Nenhum aluno com minutos esgotados hoje.</td>
            </tr>
        @endforelse
    </tbody>
</table>



</body>
</html>
