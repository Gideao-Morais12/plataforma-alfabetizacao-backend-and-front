<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Sessões – {{ $aluno->nome }}</title>
    <style>
        /* ===== RESET & BASE PARA PDF ===== */
        @page { margin: 0; } /* Remove margens da página para o gradiente sangrar */
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #2d3748;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .page-container {
            width: 100%;
        }

        /* ===== CABEÇALHO REFORMULADO (COMPATÍVEL COM DOMPDF) ===== */
        .header {
            background-color: #4f46e5; /* Fallback */
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            padding: 40px 0;
            text-align: center;
            width: 100%;
            display: block; /* Garante visibilidade */
        }

        .plataforma-nome {
            font-size: 60px; /* Reduzi levemente para evitar quebra no PDF */
            font-weight: bold;
            letter-spacing: 10px;
            text-transform: uppercase;
            margin: 0;
            padding: 0;
            line-height: 1;
        }

        .plataforma-subtitulo {
            font-size: 10px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.6);
            margin-top: 10px;
        }

        .divisor {
            width: 60px;
            height: 2px;
            background: rgba(255,255,255,0.4);
            margin: 20px auto;
        }

        .header h1 {
            font-size: 13px;
            font-weight: normal;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.8);
            margin: 0;
        }

        /* ===== INFO DO ALUNO (TABELA PARA MELHOR SUPORTE) ===== */
        .aluno-card-container {
            padding: 20px;
        }

        .aluno-card {
            background: #f8f7ff;
            border-left: 4px solid #4f46e5;
            padding: 15px;
            width: 100%;
        }

        .aluno-card .nome {
            font-size: 16px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 8px;
        }

        /* ===== GRIDS DE RESUMO (USANDO TABELA PARA ALINHAMENTO) ===== */
        .resumo-table {
            width: 100%;
            margin-bottom: 20px;
            border-spacing: 10px;
            border-collapse: separate;
        }

        .resumo-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            padding: 15px 5px;
            text-align: center;
            border-radius: 8px;
        }

        .resumo-card .valor {
            font-size: 20px;
            font-weight: bold;
            color: #4f46e5;
        }

        .resumo-card .label {
            font-size: 9px;
            color: #6b7280;
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* ===== CONTEÚDO PRINCIPAL ===== */
        .main-content {
            padding: 0 20px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 12px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e5e7eb;
            text-transform: uppercase;
        }

        /* ===== TABELA DE DADOS ===== */
        .dados-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .dados-table thead tr { background-color: #4f46e5; }
        .dados-table th { 
            color: #ffffff; 
            padding: 10px; 
            text-align: left; 
            font-size: 10px; 
            text-transform: uppercase;
        }
        
        .dados-table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            color: #334155;
        }

        .dados-table tr:nth-child(even) { background-color: #f9fafb; }

        /* ===== RODAPÉ ===== */
        .footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
        }

        .footer-brand {
            font-size: 28px;
            font-weight: bold;
            color: #7c3aed;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="footer">
        <div class="footer-brand">Relatório de Sessões e Frequência</div>
        <p>Gerado em {{ $data_relatorio }} | {{ $aluno->nome }}</p>
    </div>

    <div class="aluno-card-container">
        <div class="aluno-card">
            <div class="nome">{{ $aluno->nome }}</div>
            <table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td width="30%">Nascimento: <strong>{{ \Carbon\Carbon::parse($aluno->data_nasc)->format('d/m/Y') }}</strong></td>
                    <td width="25%">Código: <strong>#{{ $aluno->codigo_acesso }}</strong></td>
                    <td width="25%">Limite: <strong>{{ $limite_minutos }} min</strong></td>
                </tr>
            </table>
        </div>
    </div>

    <main class="main-content">
        <h2 class="section-title">Resumo Geral</h2>
        
        <table class="resumo-table">
            <tr>
                <td class="resumo-card">
                    <div class="valor">{{ $total_sessoes }}</div>
                    <div class="label">Total Sessões</div>
                </td>
                <td class="resumo-card">
                    <div class="valor">{{ $horas_total }}h{{ str_pad($minutos_restantes, 2, '0', STR_PAD_LEFT) }}m</div>
                    <div class="label">Tempo Total</div>
                </td>
                <td class="resumo-card">
                    <div class="valor">{{ $media_por_sessao }}m</div>
                    <div class="label">Média/Sessão</div>
                </td>
                <td class="resumo-card">
                    <div class="valor">{{ $sessao_mais_longa ? $sessao_mais_longa->duracao_minutos : 0 }}m</div>
                    <div class="label">Recorde</div>
                </td>
            </tr>
        </table>

        <h2 class="section-title">Histórico de Acessos</h2>
        <table class="dados-table">
            <thead>
                <tr>
                    <th width="10%">#</th>
                    <th width="25%">Data</th>
                    <th width="20%">Dia</th>
                    <th width="25%">Duração</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sessoes as $i => $sessao)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $sessao->data_formatada }}</strong></td>
                    <td>{{ $sessao->dia_semana }}</td>
                    <td style="font-weight: bold; color: {{ $sessao->duracao_minutos >= $limite_minutos ? '#dc2626' : '#4f46e5' }}">
                        {{ $sessao->duracao_formatada }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </main>

    
</div>

</body>
</html>