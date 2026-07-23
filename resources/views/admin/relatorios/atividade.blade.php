<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        h1 { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #f2f2f2; }
        .resumo { margin-bottom: 15px; }
    </style>
</head>
<body>

<h1>Relatório de Atividades</h1>

<div class="resumo">
    <strong>Total de Atividades:</strong> {{ $totalAtividades }} <br>
    <strong>Total de Itens:</strong> {{ $totalItens }}
</div>

<table>
    <thead>
        <tr>
            <th>Atividade</th>
            <th>Tipo</th>
            <th>Total de Itens</th>
        </tr>
    </thead>
    <tbody>
        @foreach($atividades as $atividade)
        <tr>
            <td>{{ $atividade->nome }}</td>
            <td>{{ ucfirst($atividade->tipo) }}</td>
            <td>{{ $atividade->itens->count() }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>