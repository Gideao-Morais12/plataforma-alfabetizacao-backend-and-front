<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório Geral - {{ $responsavel->nome }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f8f9fc;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #007BFF;
        }
        .header h1 {
            color: #007BFF;
            margin: 0;
        }
        .info-familia {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 28px;
        }
        .aluno-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            page-break-inside: avoid;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .aluno-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }
        .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-placeholder {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
        }
        .nivel-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .progress-bar-container {
            background: #e5e7eb;
            border-radius: 10px;
            height: 20px;
            overflow: hidden;
            margin: 10px 0;
        }
        .progress-bar-fill {
            background: #10b981;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 11px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #f3f4f6;
            font-weight: 600;
        }
        .ranking-1 { background: linear-gradient(135deg, #FFD700, #FFA500); color: white; }
        .ranking-2 { background: linear-gradient(135deg, #C0C0C0, #A8A8A8); color: white; }
        .ranking-3 { background: linear-gradient(135deg, #CD7F32, #B8860B); color: white; }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Relatório Geral de Desempenho</h1>
        <p>Família: {{ $responsavel->nome }}</p>
        <small>Gerado em: {{ $data_relatorio }}</small>
    </div>

    <div class="info-familia">
        <h3>📈 Estatísticas da Família</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <div>👨‍👩‍👧‍👦 Total de Filhos</div>
                <h3>{{ $total_alunos }}</h3>
            </div>
            <div class="stat-card">
                <div>🎯 Total de Acertos</div>
                <h3>{{ number_format($total_acertos_geral, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-card">
                <div>❌ Total de Erros</div>
                <h3>{{ number_format($total_erros_geral, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-card">
                <div>⭐ Total de Pontos</div>
                <h3>{{ number_format($total_pontos_geral, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-card">
                <div>⏱️ Tempo Total</div>
                <h3>{{ $tempo_total_geral }}</h3>
            </div>
            <div class="stat-card">
                <div>📚 Média Acertos</div>
                <h3>{{ number_format($media_acertos_familia, 0, ',', '.') }}</h3>
            </div>
        </div>
        
        @if(isset($melhor_aluno) && $melhor_aluno)
        <div style="background: linear-gradient(135deg, #10b98120, #10b98110); padding: 15px; border-radius: 10px; margin-top: 15px;">
            <strong>🏆 Melhor Aluno da Família:</strong> {{ $melhor_aluno['aluno']->nome }} 
            ({{ $melhor_aluno['percentual_acertos'] }}% de acertos)
        </div>
        @endif
    </div>

    @foreach($dados_gerais as $dado)
    <div class="aluno-card">
        <div class="aluno-header">
            @if($dado['aluno']->img_aluno)
                <img src="{{ public_path('storage/' . $dado['aluno']->img_aluno) }}" class="avatar">
            @else
                <div class="avatar-placeholder" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    {{ mb_strtoupper(mb_substr($dado['aluno']->nome, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 style="margin: 0;">{{ $dado['aluno']->nome }}</h2>
                <div>
                    <span class="nivel-badge" style="background: {{ $dado['nivel_desempenho']['cor'] }}20; color: {{ $dado['nivel_desempenho']['cor'] }}; border: 1px solid {{ $dado['nivel_desempenho']['cor'] }};">
                        {{ $dado['nivel_desempenho']['icone'] }} {{ $dado['nivel_desempenho']['nome'] }}
                    </span>
                    <span style="margin-left: 10px;">🏆 Ranking #{{ $dado['ranking'] }}</span>
                </div>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 15px;">
            <div style="text-align: center;">
                <div>✅ Acertos</div>
                <strong>{{ number_format($dado['total_acertos'], 0, ',', '.') }}</strong>
            </div>
            <div style="text-align: center;">
                <div>❌ Erros</div>
                <strong>{{ number_format($dado['total_erros'], 0, ',', '.') }}</strong>
            </div>
            <div style="text-align: center;">
                <div>⭐ Pontos</div>
                <strong>{{ number_format($dado['total_pontos'], 0, ',', '.') }}</strong>
            </div>
            <div style="text-align: center;">
                <div>⏱️ Tempo</div>
                <strong>{{ $dado['tempo_formatado'] }}</strong>
            </div>
        </div>

        <div class="progress-bar-container">
            <div class="progress-bar-fill" style="width: {{ $dado['percentual_acertos'] }}%; background: {{ $dado['nivel_desempenho']['cor'] }};">
                {{ $dado['percentual_acertos'] }}% de Acertos
            </div>
        </div>

        @if(count($dado['stats']) > 0)
        <table>
            <thead>
                <tr><th>Atividade</th><th>Acertos</th><th>Erros</th><th>Pontos</th><th>Aproveitamento</th></tr>
            </thead>
            <tbody>
                @foreach($dado['stats'] as $stat)
                <tr>
                    <td>{{ $stat['nome_jogo'] }}</td>
                    <td>{{ number_format($stat['total_acertos'], 0, ',', '.') }}</td>
                    <td>{{ number_format($stat['total_erros'], 0, ',', '.') }}</td>
                    <td>{{ number_format($stat['total_pontos'], 0, ',', '.') }}</td>
                    <td>
                        @php $aproveitamento = $stat['media_aproveitamento'] ?? 0; @endphp
                        {{ number_format($aproveitamento, 1) }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div style="margin-top: 10px; font-size: 12px; color: #6b7280;">
            📅 Último acesso: {{ $dado['ultimo_acesso'] ? $dado['ultimo_acesso']->format('d/m/Y H:i') : 'Nunca acessou' }}
            | 🎮 Jogos completados: {{ $dado['jogos_completados'] }}
        </div>
    </div>
    @endforeach

    <div class="footer">
        <p>Relatório gerado automaticamente pelo sistema Alfa Digital</p>
        <p>Este documento contém o desempenho completo de todos os seus filhos.</p>
    </div>
</body>
</html>