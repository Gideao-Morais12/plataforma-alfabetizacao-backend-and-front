<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Desempenho</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #2d2d2d;
            background: #fff;
        }

        /* CABEÇALHO - AGORA NO TOPO ABSOLUTO DA FOLHA, SEM MARGENS SUPERIORES */
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 36px 30px 28px;
            margin-bottom: 24px;
            text-align: center;
            /* Garante que o cabeçalho inicie exatamente no topo do conteúdo */
            margin-top: 0;
            width: 100%;
        }

        /* Nome da plataforma com letra maior e centralizado */
        .header .plataforma-nome {
            font-size: 72px;
            font-weight: bold;
            letter-spacing: 12px;
            text-transform: uppercase;
            color: #ffffff;
            line-height: 1.1;
            margin-bottom: 8px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .header .plataforma-subtitulo {
            font-size: 10px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.50);
            margin-bottom: 20px;
        }

        .header .divisor {
            width: 60px;
            height: 2px;
            background: rgba(255,255,255,0.30);
            border-radius: 99px;
            margin: 0 auto 18px;
        }

        .header h1 {
            font-size: 12px;
            font-weight: normal;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.70);
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            color: rgba(255,255,255,0.45);
        }

        /* INFO DO ALUNO */
        .aluno-card {
            background: #f8f7ff;
            border-left: 4px solid #4f46e5;
            padding: 14px 20px;
            margin: 0 20px 20px;
            border-radius: 4px;
        }
        .aluno-card .nome {
            font-size: 16px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 6px;
        }
        .aluno-card .info-row { display: flex; gap: 30px; flex-wrap: wrap; }
        .aluno-card .info-item { font-size: 11px; color: #555; }
        .aluno-card .info-item span { font-weight: bold; color: #2d2d2d; }

        /* CARDS DE RESUMO */
        .resumo-grid {
            display: flex;
            gap: 10px;
            margin: 0 20px 20px;
        }
        .resumo-card {
            flex: 1;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px 10px;
            text-align: center;
        }
        .resumo-card .valor {
            font-size: 22px;
            font-weight: bold;
            color: #4f46e5;
        }
        .resumo-card .label {
            font-size: 10px;
            color: #6b7280;
            margin-top: 3px;
        }
        .resumo-card.verde .valor    { color: #16a34a; }
        .resumo-card.vermelho .valor { color: #dc2626; }
        .resumo-card.laranja .valor  { color: #ea580c; }

        /* SEÇÃO DE TEMPO */
        .tempo-section {
            margin: 0 20px 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px 20px;
        }
        .tempo-section h2 {
            font-size: 13px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e5e7eb;
        }
        .tempo-row { display: flex; gap: 20px; align-items: center; flex-wrap: wrap; }
        .tempo-item { text-align: center; }
        .tempo-item .num { font-size: 26px; font-weight: bold; color: #4f46e5; }
        .tempo-item .leg { font-size: 10px; color: #6b7280; }

        .barra-container { flex: 1; min-width: 160px; }
        .barra-label {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .barra-fundo {
            background: #e5e7eb;
            border-radius: 99px;
            height: 12px;
            overflow: hidden;
        }
        .barra-preenchimento {
            height: 100%;
            border-radius: 99px;
            background: #4f46e5;
        }
        .barra-preenchimento.ok     { background: #16a34a; }
        .barra-preenchimento.aviso  { background: #ea580c; }
        .barra-preenchimento.limite { background: #dc2626; }

        /* TABELAS */
        .section { margin: 0 20px 20px; }
        .section h2 {
            font-size: 13px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e5e7eb;
        }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        thead tr { background: #4f46e5; color: white; }
        thead th { padding: 8px 10px; text-align: left; font-weight: 600; }
        tbody tr:nth-child(odd)  { background: #fafafa; }
        tbody tr:nth-child(even) { background: #f3f4f6; }
        tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-verde    { background: #dcfce7; color: #16a34a; }
        .badge-amarelo  { background: #fef9c3; color: #ca8a04; }
        .badge-vermelho { background: #fee2e2; color: #dc2626; }

        .historico-table thead tr { background: #7c3aed; }

        /* RODAPÉ */
        .footer {
            margin: 30px 20px 10px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
           
            padding-top: 10px;
        }
        .footer .footer-brand {
            font-size: 35px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #7c3aed;
            text-transform: uppercase;
        }
        
        /* GARANTIR QUE O CORPO NÃO TENHA ESPAÇO ANTES DO CABEÇALHO */
        body {
            padding-top: 0;
            margin-top: 0;
        }
    </style>
</head>
<body>

{{-- RODAPÉ (mantido sem nenhuma modificação fora do cabeçalho) --}}
    <div class="footer">
        <div class="footer-brand">Kulonga</div>
        Relatório gerado automaticamente &nbsp;|&nbsp; {{ $data_relatorio }} &nbsp;|&nbsp; {{ $aluno->nome }}
    </div>

    

    

 

    {{-- DESEMPENHO POR JOGO (sem alterações, igual original) --}}
    <div class="section">
        <h2>Desempenho por Jogo</h2>
        @if($stats->isEmpty())
            <p style="color:#6b7280; font-size:11px;">Nenhum dado disponível ainda.</p>
        @else
        <table>
            <thead>
                <tr>
                    <th>Jogo</th>
                    <th>Habilidade</th>
                    <th>Dificuldade</th>
                    <th>Sessões</th>
                    <th>Acertos</th>
                    <th>Erros</th>
                    <th>Aproveitamento</th>
                    <th>Última Jogada</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats as $s)
                @php
                    $apr = $s->media_aproveitamento;
                    $badgeClass = $apr >= 70 ? 'badge-verde' : ($apr >= 50 ? 'badge-amarelo' : 'badge-vermelho');
                @endphp
                <tr>
                    <td><strong>{{ $s->nome_jogo }}</strong></td>
                    <td>{{ $s->habilidade }}</td>
                    <td>{{ ucfirst($s->ultima_dificuldade) }}</td>
                    <td>{{ $s->total_sessoes }}</td>
                    <td style="color:#16a34a; font-weight:bold;">{{ $s->total_acertos }}</td>
                    <td style="color:#dc2626; font-weight:bold;">{{ $s->total_erros }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $apr }}%</span></td>
                    <td>{{ $s->ultima_jogada ? \Carbon\Carbon::parse($s->ultima_jogada)->format('d/m/Y') : '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- HISTÓRICO RECENTE (sem alterações) --}}
    <div class="section">
        <h2>Últimas 10 Jogadas</h2>
        @if($historico->isEmpty())
            <p style="color:#6b7280; font-size:11px;">Nenhuma jogada registrada.</p>
        @else
        <table class="historico-table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Jogo</th>
                    <th>Habilidade</th>
                    <th>Dificuldade</th>
                    <th>Acertos</th>
                    <th>Erros</th>
                    <th>Tentativas</th>
                    <th>Pontuação</th>
                    <th>%</th>
                </tr>
            </thead>
            <tbody>
                @foreach($historico as $h)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($h->data_jogada)->format('d/m/Y H:i') }}</td>
                    <td>{{ $h->nome_jogo }}</td>
                    <td>{{ $h->habilidade }}</td>
                    <td>{{ ucfirst($h->Dificuldade) }}</td>
                    <td style="color:#16a34a;">{{ $h->acertos }}</td>
                    <td style="color:#dc2626;">{{ $h->erros }}</td>
                    <td>{{ $h->tentativas }}</td>
                    <td>{{ $h->pontuacao }}</td>
                    <td>
                        <span class="badge {{ $h->percentuacao >= 70 ? 'badge-verde' : ($h->percentuacao >= 50 ? 'badge-amarelo' : 'badge-vermelho') }}">
                            {{ $h->percentuacao }}%
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    

</body>
</html>