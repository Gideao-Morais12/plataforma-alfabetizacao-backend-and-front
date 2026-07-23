<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Alfa Digital - Prática de Escrita para Pequenos</title>
    <style>
        body {
            font-family: 'Arial', 'DejaVu Sans', sans-serif;
            background: #f0f8ff;
            margin: 0;
            padding: 15px;
            color: #333;
        }

        .page {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            border-radius: 40px 40px 20px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 15mm 15mm;
            min-height: 277mm;
            page-break-after: always;
            position: relative;
        }

        /* Capa colorida */
        .capa {
            background: linear-gradient(135deg, #FF9A9E, #FAD0C4);
            border: 8px solid #FF6B6B;
        }

        h1 {
            text-align: center;
            font-size: 42px;
            color: #2C3E50;
            margin: 20px 0;
            text-shadow: 3px 3px 0 #FFD700;
        }

        .capa h1 {
            color: white;
            font-size: 48px;
            text-shadow: 5px 5px 0 #FF1493;
            background: rgba(0,0,0,0.2);
            padding: 20px;
            border-radius: 60px;
        }

        .subtitulo {
            text-align: center;
            font-size: 28px;
            color: #FF1493;
            background: #FFFACD;
            padding: 15px;
            border-radius: 50px;
            margin: 25px 0;
            border: 3px dotted #FF69B4;
        }

        h2 {
            font-size: 28px;
            color: #4B0082;
            margin: 30px 0 15px;
            padding-left: 15px;
            border-left: 15px solid #FFA07A;
            background: #FFF0F5;
            padding: 12px 20px;
            border-radius: 0 40px 40px 0;
        }

        /* Instruções para a criança */
        .instrucao {
            font-size: 20px;
            color: #4682B4;
            margin: 10px 0 20px;
            background: #E6E6FA;
            padding: 12px 20px;
            border-radius: 30px;
            display: inline-block;
            border: 2px dashed #9370DB;
        }

        /* Caixa de orientação mais divertida */
        .orientacao {
            border: 4px solid #FFA500;
            padding: 18px;
            background: #FFF9C4;
            margin: 25px 0;
            border-radius: 40px;
            font-size: 18px;
            box-shadow: 0 5px 0 #FF8C00;
        }

        .orientacao strong {
            color: #FF4500;
            font-size: 22px;
            display: block;
            margin-bottom: 8px;
        }

        /* Traços pedagógicos ENORMES e coloridos */
        .linha {
            border-bottom: 8px dashed #4682B4;
            margin: 25px 0;
            height: 40px;
            background: linear-gradient(to bottom, #F0F8FF 50%, white 50%);
            border-radius: 0 0 20px 20px;
        }

        .ondas {
            font-size: 60px;
            letter-spacing: 15px;
            margin: 25px 0;
            text-align: center;
            color: #32CD32;
            background: #F0FFF0;
            padding: 20px;
            border-radius: 60px;
            border: 3px dotted #228B22;
        }

        .zigzag {
            font-size: 60px;
            letter-spacing: 10px;
            margin: 25px 0;
            text-align: center;
            color: #FF6347;
            background: #FFE4E1;
            padding: 20px;
            border-radius: 60px;
            border: 3px dotted #CD5C5C;
        }

        .curvas {
            font-size: 60px;
            letter-spacing: 15px;
            margin: 25px 0;
            text-align: center;
            color: #9370DB;
            background: #E6E6FA;
            padding: 20px;
            border-radius: 60px;
            border: 3px dotted #8A2BE2;
        }

        .bolinhas {
            font-size: 50px;
            letter-spacing: 20px;
            margin: 25px 0;
            text-align: center;
            color: #FF69B4;
            background: #FFF0F5;
            padding: 20px;
            border-radius: 60px;
            border: 3px dotted #DB7093;
        }

        .quadrado {
            font-size: 50px;
            letter-spacing: 15px;
            margin: 25px 0;
            text-align: center;
            color: #20B2AA;
            background: #E0FFFF;
            padding: 20px;
            border-radius: 60px;
            border: 3px dotted #008B8B;
        }

        /* Grade de atividades */
        .grade-atividades {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 30px 0;
        }

        .card-atividade {
            background: #FFFACD;
            border-radius: 40px;
            padding: 20px;
            border: 3px solid #FFD700;
            text-align: center;
        }

        .card-atividade h3 {
            font-size: 24px;
            color: #B8860B;
            margin-bottom: 15px;
        }

        .card-atividade .exemplo {
            font-size: 40px;
            margin: 10px 0;
        }

        /* Treino livre com linhas grandes */
        .treino-livre {
            background: #F5F5DC;
            padding: 30px;
            border-radius: 60px;
            margin: 30px 0;
            border: 4px solid #8B4513;
        }

        .linha-treino {
            height: 60px;
            border-bottom: 5px dashed #CD853F;
            margin: 20px 0;
            background: repeating-linear-gradient(
                to bottom,
                transparent,
                transparent 15px,
                #DEB887 15px,
                #DEB887 16px
            );
        }

        /* Nome da criança */
        .nome-crianca {
            background: #B0E0E6;
            padding: 25px;
            border-radius: 60px;
            margin: 40px 0;
            border: 4px solid #4682B4;
            font-size: 28px;
            text-align: center;
        }

        .nome-crianca span {
            display: inline-block;
            border-bottom: 4px dashed #2F4F4F;
            min-width: 300px;
            height: 40px;
            margin-left: 15px;
        }

        /* Estrelas de incentivo */
        .estrelas {
            text-align: center;
            font-size: 40px;
            color: #FFD700;
            margin: 20px 0;
        }

        /* Rodapé divertido */
        .rodape {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            background: #FFE4E1;
            border-radius: 40px;
            font-size: 22px;
            color: #CD5C5C;
            border: 3px dotted #FF69B4;
        }

        /* Selo de qualidade */
        .selo {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 50px;
            background: #FFD700;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid #FF8C00;
        }

        /* Responsivo */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .page {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>

<!-- PÁGINA 1: CAPA E AQUECIMENTO -->
<div class="page capa">
    <div class="selo">🌈</div>
    
    <h1>🌟 ALFA DIGITAL 🌟</h1>
    
    <div class="subtitulo">
        ✏️ Meu Primeiro Caderno de Escrita ✏️
    </div>
    
    <div style="text-align: center; font-size: 100px; margin: 30px 0;">
        🐘 🦒 🦁
    </div>
    
    <div style="background: white; border-radius: 60px; padding: 30px; margin: 30px 0;">
        <h2 style="border: none; background: none; text-align: center;">👋 Olá, pequeno escritor!</h2>
        <p style="font-size: 24px; text-align: center;">Vamos brincar de fazer traços e desenhos?</p>
    </div>
    
    <div class="orientacao">
        <strong>🧑‍🏫 Para o responsável:</strong>
        <p style="font-size: 18px;">• Comece segurando a mão da criança</p>
        <p style="font-size: 18px;">• Use lápis grosso ou giz de cera</p>
        <p style="font-size: 18px;">• Faça 15-20 minutos por dia</p>
        <p style="font-size: 18px;">• Celebre cada tentativa!</p>
    </div>
    
    <div class="nome-crianca">
        Este caderno pertence a: <span>__________________</span>
    </div>
    
    <div class="estrelas">⭐ ⭐ ⭐ ⭐ ⭐</div>
    
    <div class="rodape">
        Vamos começar nossa aventura! 🚀
    </div>
</div>

<!-- PÁGINA 2: LINHAS E ONDAS -->
<div class="page">
    <h2>📏 1. LINHAS RETAS</h2>
    <div class="instrucao">➡️ Siga os pontinhos da esquerda para direita</div>
    
    <div class="linha"></div>
    <div class="linha"></div>
    <div class="linha"></div>
    <div class="linha"></div>
    
    <div class="grade-atividades">
        <div class="card-atividade">
            <h3>Linha reta</h3>
            <div class="exemplo">➡️⬜⬜⬜</div>
        </div>
        <div class="card-atividade">
            <h3>Mais uma</h3>
            <div class="exemplo">➡️⬜⬜⬜</div>
        </div>
    </div>
    
    <h2>🌊 2. ONDAS DO MAR</h2>
    <div class="instrucao">🌊 Faça ondas como o mar</div>
    
    <div class="ondas">~ ~ ~ ~ ~ ~ ~ ~</div>
    <div class="ondas">~ ~ ~ ~ ~ ~ ~ ~</div>
    <div class="ondas">~ ~ ~ ~ ~ ~ ~ ~</div>
    
    <div class="orientacao">
        <strong>💡 Dica:</strong> Faça movimentos suaves, como se fosse uma onda no mar.
    </div>
    
    <div class="estrelas">⭐ ⭐</div>
</div>

<!-- PÁGINA 3: ZIGUE-ZAGUE E CURVAS -->
<div class="page">
    <h2>⚡ 3. ZIGUE-ZAGUE</h2>
    <div class="instrucao">⚡ Sobe e desce igual raio</div>
    
    <div class="zigzag">/\/\/\/\/\/\/\/\/\</div>
    <div class="zigzag">/\/\/\/\/\/\/\/\/\</div>
    <div class="zigzag">/\/\/\/\/\/\/\/\/\</div>
    <div class="zigzag">/\/\/\/\/\/\/\/\/\</div>
    
    <h2>🌸 4. CURVAS</h2>
    <div class="instrucao">🌸 Faz curvas para um lado e para o outro</div>
    
    <div class="curvas">( ) ( ) ( ) ( ) ( ) ( )</div>
    <div class="curvas">( ) ( ) ( ) ( ) ( ) ( )</div>
    <div class="curvas">( ) ( ) ( ) ( ) ( ) ( )</div>
    
    <div class="orientacao">
        <strong>🧸 Legal!</strong> Você está fazendo movimentos importantes para escrever.
    </div>
    
    <div class="estrelas">⭐ ⭐ ⭐</div>
</div>

<!-- PÁGINA 4: BOLINHAS E QUADRADOS -->
<div class="page">
    <h2>⚪ 5. BOLINHAS</h2>
    <div class="instrucao">⚪ Faça bolinhas uma por uma</div>
    
    <div class="bolinhas">● ● ● ● ● ● ● ●</div>
    <div class="bolinhas">● ● ● ● ● ● ● ●</div>
    <div class="bolinhas">● ● ● ● ● ● ● ●</div>
    <div class="bolinhas">● ● ● ● ● ● ● ●</div>
    
    <h2>🔲 6. QUADRADOS</h2>
    <div class="instrucao">🔲 Siga o caminho do quadrado</div>
    
    <div class="quadrado">┌──┐  └──┘  ┌──┐</div>
    <div class="quadrado">┌──┐  └──┘  ┌──┐</div>
    <div class="quadrado">┌──┐  └──┘  ┌──┐</div>
    
    <div class="grade-atividades">
        <div class="card-atividade">
            <h3>Bolinhas coloridas</h3>
            <div class="exemplo">⚪⚪⚪⚪</div>
        </div>
        <div class="card-atividade">
            <h3>Quadradinhos</h3>
            <div class="exemplo">⬜⬜⬜⬜</div>
        </div>
    </div>
    
    <div class="estrelas">⭐ ⭐ ⭐ ⭐</div>
</div>

<!-- PÁGINA 5: TREINO LIVRE E FINAL -->
<div class="page">
    <h2>🎨 7. HORA DA BRINCADEIRA</h2>
    <div class="instrucao">✏️ Agora você pode fazer seus próprios traços</div>
    
    <div class="treino-livre">
        <h3 style="color: #8B4513; text-align: center;">Faça linhas, ondas, bolinhas...</h3>
        
        <div class="linha-treino"></div>
        <div class="linha-treino"></div>
        <div class="linha-treino"></div>
        <div class="linha-treino"></div>
        <div class="linha-treino"></div>
    </div>
    
    <h2>🏆 PARABÉNS!</h2>
    
    <div style="text-align: center; font-size: 80px; margin: 30px 0;">
        🎉 🎊 🎈
    </div>
    
    <div style="background: #FFD700; border-radius: 60px; padding: 30px; text-align: center;">
        <p style="font-size: 32px; color: #8B4513;">Você completou as atividades!</p>
        <p style="font-size: 24px;">Continue praticando todos os dias</p>
    </div>
    
    <div class="nome-crianca">
        Nome: <span>__________________</span>
    </div>
    
    <div class="orientacao" style="background: #E6E6FA;">
        <strong>📝 Anotações do responsável:</strong><br>
        <span>_________________________________</span><br>
        <span>_________________________________</span>
    </div>
    
    <div class="estrelas">⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐</div>
    
    <div class="rodape">
        🌈 Até a próxima aventura! 🌈
    </div>
</div>

</body>
</html>