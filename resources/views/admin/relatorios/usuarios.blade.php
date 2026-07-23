<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        h3 { margin-top: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        th { background: #4682B4; color: #fff; }
        .totais { margin-bottom: 10px; }
    </style>
</head>
<body>

<h2>Relatório Geral de Usuários</h2>

<div class="totais">
    <strong>Total de usuários:</strong> {{ $totalUsuarios }} <br>
    <strong>Responsáveis:</strong> {{ $totalResponsaveis }} <br>
    <strong>Crianças:</strong> {{ $totalAlunos }}
</div>

<h3>👨‍👩‍👧 Responsáveis</h3>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Contato</th>
            <th>Crianças</th>
            <th>Cadastro</th>
        </tr>
    </thead>
    <tbody>
        @foreach($responsaveis as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $r->nome }}</td>
            <td>{{ $r->telefone1 ?? '-' }}</td>
            <td>{{ $r->alunos_count }}</td>
            <td>{{ $r->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>🧒 Crianças</h3>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Responsável</th>
            <th> Data de Cadastro</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alunos as $i => $a)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $a->nome }}</td>
            <td>{{ $a->responsavel->nome ?? '-' }}</td>
            <td>{{ $a->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
