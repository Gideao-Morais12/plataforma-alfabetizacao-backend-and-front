<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Alfa Digital - Aprendendo as Sílabas</title>
    <style>
        body {
            font-family: 'Arial', 'Comic Sans MS', 'DejaVu Sans', sans-serif;
            background: #f5f0ff;
            margin: 0;
            padding: 15px;
            color: #2c3e50;
        }

        .page {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            border-radius: 60px 60px 40px 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            padding: 15mm 15mm;
            min-height: 277mm;
            page-break-after: always;
            position: relative;
            background-image: radial-gradient(circle at 10px 10px, #f0f0f0 2px, transparent 2px);
            background-size: 40px 40px;
        }

        /* Capa especial */
        .capa-silabas {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: 12px solid #ffd700;
        }

        .capa-silabas h1 {
            color: white;
            font-size: 70px;
            text-shadow: 6px 6px 0 #ff69b4;
            background: rgba(255,255,255,0.2);
            padding: 30px;
            border-radius: 100px;
            border: 8px dotted white;
        }

        h1 {
            text-align: center;
            font-size: 48px;
            color: #2c3e50;
            margin: 20px 0;
            text-shadow: 3px 3px 0 #f1c40f;
        }

        h2 {
            font-size: 42px;
            color: white;
            margin: 40px 0 25px;
            padding: 20px 35px;
            background: linear-gradient(90deg, #e74c3c, #c0392b);
            border-radius: 70px;
            text-align: center;
            border: 6px solid #f1c40f;
            box-shadow: 0 8px 0 #962d22;
        }

        h3 {
            font-size: 35px;
            color: #27ae60;
            margin: 25px 0;
            padding-left: 20px;
            border-left: 20px solid #f39c12;
        }

        /* Cards de sílabas */
        .silabas-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin: 30px 0;
        }

        .silaba-card {
            background: #fff9e6;
            border-radius: 50px;
            padding: 25px 15px;
            text-align: center;
            border: 6px solid #3498db;
            box-shadow: 0 10px 0 #2980b9;
            transition: all 0.3s;
        }

        .silaba-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 0 #2980b9;
        }

        .silaba-principal {
            font-size: 70px;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 15px;
            text-shadow: 3px 3px 0 #f1c40f;
        }

        .exemplo-figura {
            font-size: 60px;
            margin: 10px 0;
        }

        .exemplo-palavra {
            font-size: 30px;
            color: #2c3e50;
            background: #ecf0f1;
            padding: 10px;
            border-radius: 40px;
        }

        /* Área de prática tracejada */
        .pratica-silaba {
            background: #f0f9ff;
            border-radius: 60px;
            padding: 30px;
            margin: 25px 0;
            border: 5px dashed #3498db;
        }

        .linha-silaba {
            display: flex;
            align-items: center;
            gap: 25px;
            margin: 20px 0;
        }

        .silaba-modelo {
            font-size: 60px;
            font-weight: bold;
            min-width: 120px;
            text-align: center;
            color: #9b59b6;
            background: #f5eef8;
            padding: 15px;
            border-radius: 40px;
            border: 4px solid #8e44ad;
        }

        .linha-tracejada {
            flex: 1;
            height: 70px;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 15px,
                #3498db 15px,
                #3498db 25px
            );
            border-bottom: 6px dashed #2980b9;
            border-radius: 0 0 30px 30px;
        }

        /* Famílias silábicas */
        .familia-silabas {
            background: #fff0e0;
            border-radius: 70px;
            padding: 35px;
            margin: 40px 0;
            border: 8px solid #e67e22;
        }

        .familia-titulo {
            font-size: 50px;
            color: #d35400;
            text-align: center;
            margin-bottom: 25px;
        }

        .familia-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .familia-item {
            background: white;
            border-radius: 40px;
            padding: 20px;
            text-align: center;
            border: 4px solid #f39c12;
        }

        .familia-silaba {
            font-size: 55px;
            color: #16a085;
            margin-bottom: 10px;
        }

        .familia-exemplo {
            font-size: 40px;
        }

        /* Palavras para ler */
        .palavras-leitura {
            background: #d4edda;
            border-radius: 60px;
            padding: 30px;
            margin: 30px 0;
            border: 6px solid #28a745;
        }

        .palavra-card {
            display: inline-block;
            background: white;
            padding: 20px 35px;
            margin: 10px;
            border-radius: 50px;
            font-size: 40px;
            border: 4px solid #20c997;
            box-shadow: 0 5px 0 #1e7e34;
        }

        /* Jogo das sílabas */
        .jogo-silabas {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin: 40px 0;
        }

        .jogo-item {
            background: #f8d7da;
            border-radius: 50px;
            padding: 25px;
            text-align: center;
            border: 6px solid #dc3545;
        }

        .jogo-pergunta {
            font-size: 80px;
            margin-bottom: 20px;
        }

        .jogo-resposta {
            font-size: 40px;
            color: transparent;
            -webkit-text-stroke: 2px #28a745;
            text-stroke: 2px #28a745;
            border-bottom: 4px dashed #28a745;
            padding: 10px;
            margin-top: 15px;
        }

        /* Caixa de orientação */
        .orientacao {
            border: 6px solid #ffc107;
            padding: 25px;
            background: #fff3cd;
            margin: 30px 0;
            border-radius: 60px;
            font-size: 24px;
        }

        .orientacao strong {
            color: #856404;
            font-size: 32px;
            display: block;
            margin-bottom: 15px;
        }

        /* Progresso */
        .progresso {
            text-align: center;
            font-size: 45px;
            color: #ffc107;
            margin: 25px 0;
            text-shadow: 3px 3px 0 #e0a800;
        }

        /* Nome da criança */
        .nome-crianca {
            background: #cce5ff;
            padding: 30px;
            border-radius: 70px;
            margin: 40px 0;
            border: 6px solid #004085;
            font-size: 35px;
            text-align: center;
        }

        .nome-crianca span {
            display: inline-block;
            border-bottom: 6px dashed #004085;
            min-width: 400px;
            height: 50px;
            margin-left: 15px;
        }

        /* Rodapé */
        .rodape {
            text-align: center;
            margin-top: 40px;
            padding: 25px;
            background: #d1ecf1;
            border-radius: 60px;
            font-size: 28px;
            color: #0c5460;
            border: 5px dotted #17a2b8;
        }

        @media print {
            body { background: white; padding: 0; }
            .page { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>

<!-- PÁGINA 1: CAPA -->
<div class="page capa-silabas">
    <div style="text-align: center; font-size: 140px; margin: 20px 0;">
        📚 🔤 ✏️
    </div>
    
    <h1>🌈 APRENDENDO AS SÍLABAS 🌈</h1>
    
    <div style="text-align: center; font-size: 60px; color: white; background: #ff6b6b; padding: 30px; border-radius: 80px; margin: 40px 0;">
        BA - BE - BI - BO - BU
    </div>
    
    <div class="orientacao" style="background: #ffd700;">
        <strong>🧑‍🏫 Guia para o responsável:</strong>
        <p>🎯 Pronuncie cada sílaba devagar</p>
        <p>🎯 Mostre com o dedo antes de escrever</p>
        <p>🎯 Cante músicas com as sílabas</p>
        <p>🎯 Faça 20 minutinhos por dia</p>
    </div>
    
    <div class="nome-crianca">
        📖 Este livro pertence a: <span>______________</span>
    </div>
    
    <div class="progresso">
        ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐
    </div>
    
    <div class="rodape">
        Vamos aprender a ler e escrever! 🚀
    </div>
</div>

<!-- PÁGINA 2: FAMÍLIA DO B -->
<div class="page">
    <h2>🔤 FAMÍLIA DO B 🔤</h2>
    
    <div class="familia-silabas">
        <div class="familia-titulo">BA - BE - BI - BO - BU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">BA</div>
                <div class="familia-exemplo">🐮 BALEIA</div>
                <div class="familia-exemplo" style="font-size: 30px;">baleia</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">BE</div>
                <div class="familia-exemplo">🐶 BEBÊ</div>
                <div class="familia-exemplo" style="font-size: 30px;">bebê</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">BI</div>
                <div class="familia-exemplo">🚲 BICICLETA</div>
                <div class="familia-exemplo" style="font-size: 30px;">bicicleta</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">BO</div>
                <div class="familia-exemplo">⚽ BOLA</div>
                <div class="familia-exemplo" style="font-size: 30px;">bola</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">BU</div>
                <div class="familia-exemplo">🐃 BÚFALO</div>
                <div class="familia-exemplo" style="font-size: 30px;">búfalo</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">BA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">BE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">BI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">BO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">BU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">BABA</span>
            <span class="palavra-card">BEBE</span>
            <span class="palavra-card">BIBI</span>
            <span class="palavra-card">BOBO</span>
            <span class="palavra-card">BUBA</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐</div>
    <div class="rodape">Ótimo! Já aprendemos o B! 🎉</div>
</div>

<!-- PÁGINA 3: FAMÍLIA DO C -->
<div class="page">
    <h2>🐱 FAMÍLIA DO C 🐱</h2>
    
    <div class="familia-silabas" style="border-color: #3498db;">
        <div class="familia-titulo">CA - CE - CI - CO - CU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">CA</div>
                <div class="familia-exemplo">🏠 CASA</div>
                <div class="familia-exemplo" style="font-size: 30px;">casa</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">CE</div>
                <div class="familia-exemplo">🥣 CEREAL</div>
                <div class="familia-exemplo" style="font-size: 30px;">cereal</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">CI</div>
                <div class="familia-exemplo">🎬 CINEMA</div>
                <div class="familia-exemplo" style="font-size: 30px;">cinema</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">CO</div>
                <div class="familia-exemplo">🍪 COOKIE</div>
                <div class="familia-exemplo" style="font-size: 30px;">cookie</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">CU</div>
                <div class="familia-exemplo">👶 CURA</div>
                <div class="familia-exemplo" style="font-size: 30px;">cura</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">CA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">CE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">CI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">CO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">CU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">CACA</span>
            <span class="palavra-card">CECI</span>
            <span class="palavra-card">CICO</span>
            <span class="palavra-card">COCA</span>
            <span class="palavra-card">CUCA</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐</div>
    <div class="rodape">Muito bem! Família do C é show! 🌟</div>
</div>

<!-- PÁGINA 4: FAMÍLIA DO D -->
<div class="page">
    <h2>🐶 FAMÍLIA DO D 🐶</h2>
    
    <div class="familia-silabas" style="border-color: #e67e22;">
        <div class="familia-titulo">DA - DE - DI - DO - DU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">DA</div>
                <div class="familia-exemplo">🎲 DADO</div>
                <div class="familia-exemplo" style="font-size: 30px;">dado</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">DE</div>
                <div class="familia-exemplo">🦷 DENTE</div>
                <div class="familia-exemplo" style="font-size: 30px;">dente</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">DI</div>
                <div class="familia-exemplo">📏 DIA</div>
                <div class="familia-exemplo" style="font-size: 30px;">dia</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">DO</div>
                <div class="familia-exemplo">🥧 DOCE</div>
                <div class="familia-exemplo" style="font-size: 30px;">doce</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">DU</div>
                <div class="familia-exemplo">🛁 DUCHA</div>
                <div class="familia-exemplo" style="font-size: 30px;">ducha</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">DA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">DE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">DI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">DO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">DU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">DADA</span>
            <span class="palavra-card">DEDE</span>
            <span class="palavra-card">DIDI</span>
            <span class="palavra-card">DODO</span>
            <span class="palavra-card">DUDA</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Parabéns! Você arrasou no D! 🎈</div>
</div>

<!-- PÁGINA 5: FAMÍLIA DO F -->
<div class="page">
    <h2>🦊 FAMÍLIA DO F 🦊</h2>
    
    <div class="familia-silabas" style="border-color: #9b59b6;">
        <div class="familia-titulo">FA - FE - FI - FO - FU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">FA</div>
                <div class="familia-exemplo">🎃 FADA</div>
                <div class="familia-exemplo" style="font-size: 30px;">fada</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">FE</div>
                <div class="familia-exemplo">🍫 FÉ</div>
                <div class="familia-exemplo" style="font-size: 30px;">fé</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">FI</div>
                <div class="familia-exemplo">🪁 FIO</div>
                <div class="familia-exemplo" style="font-size: 30px;">fio</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">FO</div>
                <div class="familia-exemplo">🔥 FOGO</div>
                <div class="familia-exemplo" style="font-size: 30px;">fogo</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">FU</div>
                <div class="familia-exemplo">🚀 FOGUETE</div>
                <div class="familia-exemplo" style="font-size: 30px;">foguete</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">FA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">FE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">FI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">FO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">FU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">FAFA</span>
            <span class="palavra-card">FEFE</span>
            <span class="palavra-card">FIFI</span>
            <span class="palavra-card">FOFO</span>
            <span class="palavra-card">FUFA</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Uhuu! Família do F é fantástica! 🌟</div>
</div>

<!-- PÁGINA 6: FAMÍLIA DO G -->
<div class="page">
    <h2>🦒 FAMÍLIA DO G 🦒</h2>
    
    <div class="familia-silabas" style="border-color: #1abc9c;">
        <div class="familia-titulo">GA - GE - GI - GO - GU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">GA</div>
                <div class="familia-exemplo">🐱 GATO</div>
                <div class="familia-exemplo" style="font-size: 30px;">gato</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">GE</div>
                <div class="familia-exemplo">🌍 GENTE</div>
                <div class="familia-exemplo" style="font-size: 30px;">gente</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">GI</div>
                <div class="familia-exemplo">🦒 GIRAFA</div>
                <div class="familia-exemplo" style="font-size: 30px;">girafa</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">GO</div>
                <div class="familia-exemplo">🥭 GOIABA</div>
                <div class="familia-exemplo" style="font-size: 30px;">goiaba</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">GU</div>
                <div class="familia-exemplo">🐶 GUD</div>
                <div class="familia-exemplo" style="font-size: 30px;">gud</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">GA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">GE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">GI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">GO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">GU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">GAGA</span>
            <span class="palavra-card">GEGI</span>
            <span class="palavra-card">GIGO</span>
            <span class="palavra-card">GOGO</span>
            <span class="palavra-card">GUGA</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Legal! Já sabemos o G! 🎊</div>
</div>

<!-- PÁGINA 7: FAMÍLIA DO L -->
<div class="page">
    <h2>🦁 FAMÍLIA DO L 🦁</h2>
    
    <div class="familia-silabas" style="border-color: #e74c3c;">
        <div class="familia-titulo">LA - LE - LI - LO - LU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">LA</div>
                <div class="familia-exemplo">💡 LÂMPADA</div>
                <div class="familia-exemplo" style="font-size: 30px;">lâmpada</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">LE</div>
                <div class="familia-exemplo">🦁 LEÃO</div>
                <div class="familia-exemplo" style="font-size: 30px;">leão</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">LI</div>
                <div class="familia-exemplo">📚 LIVRO</div>
                <div class="familia-exemplo" style="font-size: 30px;">livro</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">LO</div>
                <div class="familia-exemplo">🐺 LOBO</div>
                <div class="familia-exemplo" style="font-size: 30px;">lobo</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">LU</div>
                <div class="familia-exemplo">🌕 LUA</div>
                <div class="familia-exemplo" style="font-size: 30px;">lua</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">LA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">LE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">LI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">LO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">LU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">LALA</span>
            <span class="palavra-card">LELE</span>
            <span class="palavra-card">LILI</span>
            <span class="palavra-card">LOLO</span>
            <span class="palavra-card">LULU</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Maravilha! Família do L é linda! 🌈</div>
</div>

<!-- PÁGINA 8: FAMÍLIA DO M -->
<div class="page">
    <h2>🐭 FAMÍLIA DO M 🐭</h2>
    
    <div class="familia-silabas" style="border-color: #2ecc71;">
        <div class="familia-titulo">MA - ME - MI - MO - MU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">MA</div>
                <div class="familia-exemplo">👩 MAMÃE</div>
                <div class="familia-exemplo" style="font-size: 30px;">mamãe</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">ME</div>
                <div class="familia-exemplo">🍎 MAÇÃ</div>
                <div class="familia-exemplo" style="font-size: 30px;">maçã</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">MI</div>
                <div class="familia-exemplo">🍯 MEL</div>
                <div class="familia-exemplo" style="font-size: 30px;">mel</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">MO</div>
                <div class="familia-exemplo">🐒 MACACO</div>
                <div class="familia-exemplo" style="font-size: 30px;">macaco</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">MU</div>
                <div class="familia-exemplo">🎵 MÚSICA</div>
                <div class="familia-exemplo" style="font-size: 30px;">música</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">MA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">ME</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">MI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">MO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">MU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">MAMA</span>
            <span class="palavra-card">MEME</span>
            <span class="palavra-card">MIMI</span>
            <span class="palavra-card">MOMO</span>
            <span class="palavra-card">MUMU</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Que legal! M é de MARAVILHOSO! 🌟</div>
</div>

<!-- PÁGINA 9: FAMÍLIA DO P -->
<div class="page">
    <h2>🐧 FAMÍLIA DO P 🐧</h2>
    
    <div class="familia-silabas" style="border-color: #f1c40f;">
        <div class="familia-titulo">PA - PE - PI - PO - PU</div>
        
        <div class="familia-grid">
            <div class="familia-item">
                <div class="familia-silaba">PA</div>
                <div class="familia-exemplo">🍞 PÃO</div>
                <div class="familia-exemplo" style="font-size: 30px;">pão</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">PE</div>
                <div class="familia-exemplo">🐟 PEIXE</div>
                <div class="familia-exemplo" style="font-size: 30px;">peixe</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">PI</div>
                <div class="familia-exemplo">🍕 PIZZA</div>
                <div class="familia-exemplo" style="font-size: 30px;">pizza</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">PO</div>
                <div class="familia-exemplo">🍿 PIPOCA</div>
                <div class="familia-exemplo" style="font-size: 30px;">pipoca</div>
            </div>
            <div class="familia-item">
                <div class="familia-silaba">PU</div>
                <div class="familia-exemplo">🐶 PULGA</div>
                <div class="familia-exemplo" style="font-size: 30px;">pulga</div>
            </div>
        </div>
    </div>
    
    <h3>✍️ Praticando a escrita:</h3>
    
    <div class="pratica-silaba">
        <div class="linha-silaba">
            <span class="silaba-modelo">PA</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">PE</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">PI</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">PO</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">PU</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div class="palavras-leitura">
        <h3 style="color: #155724;">📖 Leia as palavras:</h3>
        <div>
            <span class="palavra-card">PAPA</span>
            <span class="palavra-card">PEPE</span>
            <span class="palavra-card">PIPI</span>
            <span class="palavra-card">POPO</span>
            <span class="palavra-card">PUPU</span>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Uhu! P de PARABÉNS pra você! 🎉</div>
</div>

<!-- PÁGINA 10: REVISÃO GERAL E CERTIFICADO -->
<div class="page" style="background: linear-gradient(135deg, #f6d5f7, #fbe9d2);">
    <h2 style="background: #9b59b6;">🏆 REVISÃO GERAL 🏆</h2>
    
    <div class="familia-silabas" style="background: #fff; border-color: #f1c40f;">
        <div class="familia-titulo" style="color: #e67e22;">TODAS AS SÍLABAS</div>
        
        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; text-align: center;">
            <div style="font-size: 50px; background: #f8d7da; padding: 15px; border-radius: 30px;">BA</div>
            <div style="font-size: 50px; background: #d4edda; padding: 15px; border-radius: 30px;">CA</div>
            <div style="font-size: 50px; background: #cce5ff; padding: 15px; border-radius: 30px;">DA</div>
            <div style="font-size: 50px; background: #fff3cd; padding: 15px; border-radius: 30px;">FA</div>
            <div style="font-size: 50px; background: #d1ecf1; padding: 15px; border-radius: 30px;">GA</div>
            <div style="font-size: 50px; background: #f8d7da; padding: 15px; border-radius: 30px;">LA</div>
            <div style="font-size: 50px; background: #d4edda; padding: 15px; border-radius: 30px;">MA</div>
            <div style="font-size: 50px; background: #cce5ff; padding: 15px; border-radius: 30px;">PA</div>
            <div style="font-size: 50px; background: #fff3cd; padding: 15px; border-radius: 30px;">BE</div>
            <div style="font-size: 50px; background: #d1ecf1; padding: 15px; border-radius: 30px;">CE</div>
        </div>
    </div>
    
    <h3>🎯 Formando palavras:</h3>
    
    <div class="jogo-silabas">
        <div class="jogo-item">
            <div class="jogo-pergunta">🐱 + 🏠</div>
            <div class="jogo-resposta">GATO</div>
        </div>
        <div class="jogo-item">
            <div class="jogo-pergunta">⚽ + ⚽</div>
            <div class="jogo-resposta">BOLA</div>
        </div>
        <div class="jogo-item">
            <div class="jogo-pergunta">👩 + 👶</div>
            <div class="jogo-resposta">MAMÃE</div>
        </div>
        <div class="jogo-item">
            <div class="jogo-pergunta">🌕 + 🌕</div>
            <div class="jogo-resposta">LUA</div>
        </div>
    </div>
    
    <div class="pratica-silaba">
        <h3 style="color: #27ae60;">✏️ Pratique suas sílabas favoritas:</h3>
        <div class="linha-silaba">
            <span class="silaba-modelo">___</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">___</span>
            <div class="linha-tracejada"></div>
        </div>
        <div class="linha-silaba">
            <span class="silaba-modelo">___</span>
            <div class="linha-tracejada"></div>
        </div>
    </div>
    
    <div style="text-align: center; margin: 50px 0;">
        <div style="background: #ffd700; border-radius: 100px; padding: 40px; border: 10px solid #ffa500;">
            <p style="font-size: 60px;">🎓 CERTIFICADO 🎓</p>
            <p style="font-size: 45px;">Aluno(a):</p>
            <div style="border-bottom: 6px dashed #000; width: 70%; margin: 20px auto; height: 50px;"></div>
            <p style="font-size: 35px;">Completou o material de SÍLABAS!</p>
            <p style="font-size: 80px; margin: 20px;">🏆</p>
        </div>
    </div>
    
    <div class="nome-crianca">
        ✨ Nome completo: <span>_________________________</span>
    </div>
    
    <div class="orientacao">
        <strong>📝 Observações do responsável:</strong><br>
        <span style="font-size: 28px;">________________________________</span><br>
        <span style="font-size: 28px;">________________________________</span><br>
        <span style="font-size: 28px;">Data: ____/____/______</span>
    </div>
    
    <div class="progresso">
        ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐
    </div>
    
    <div class="rodape" style="background: #ffd700; color: #000;">
        🎉 PARABÉNS! VOCÊ É UM LEITOR INICIANTE! 🎉
    </div>
</div>

</body>
</html>