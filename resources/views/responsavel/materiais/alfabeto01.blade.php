<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Primeiro Alfabeto - Tracejado para Crianças de 4 Anos</title>
    <style>
        /* Estilos especiais para crianças de 4 anos - COMPATÍVEL COM DOMPDF */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: #f0f7ff;
            color: #333;
            line-height: 1.6;
            padding: 15px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Cabeçalho divertido - SEM SVG */
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #FFB6C1, #87CEEB);
            border-radius: 50px;
            border: 4px solid #FF69B4;
        }

        .header h1 {
            color: white;
            font-size: 36px;
            margin-bottom: 10px;
            text-shadow: 3px 3px 0 #FF69B4;
            letter-spacing: 2px;
        }

        .header p {
            color: white;
            font-size: 22px;
            font-weight: bold;
            background: rgba(255,255,255,0.3);
            padding: 10px;
            border-radius: 30px;
        }

        /* Instruções para os pais - SEM SVG */
        .parent-guide {
            background: #FFF9C4;
            border: 4px solid #FFA500;
            border-radius: 30px;
            padding: 20px;
            margin-bottom: 30px;
            font-size: 18px;
        }

        .parent-guide h2 {
            color: #FF8C00;
            font-size: 26px;
            margin-bottom: 15px;
        }

        .parent-guide ul {
            list-style-type: none;
        }

        .parent-guide li {
            margin-bottom: 12px;
            padding-left: 35px;
            background: none;
            position: relative;
        }

        .parent-guide li:before {
            content: "✅";
            position: absolute;
            left: 0;
            color: #FF8C00;
            font-size: 20px;
        }

        /* Cada letra em uma página */
        .letter-page {
            page-break-after: always;
            margin-bottom: 30px;
            background: white;
            border-radius: 40px;
            padding: 30px 20px;
            border: 3px solid #87CEEB;
            min-height: 90vh;
        }

        /* Cabeçalho da letra */
        .letter-header {
            text-align: center;
            margin-bottom: 30px;
            background: #E6E6FA;
            padding: 20px;
            border-radius: 60px;
            border: 3px dashed #9370DB;
        }

        .letter-header h2 {
            font-size: 60px;
            color: #9370DB;
            margin-bottom: 5px;
        }

        .letter-header p {
            font-size: 24px;
            color: #663399;
            font-weight: bold;
        }

        /* Letra gigante para mostrar */
        .big-letter {
            text-align: center;
            margin: 20px 0;
        }

        .big-letter span {
            font-size: 120px;
            font-weight: bold;
            color: #FF69B4;
            text-shadow: 5px 5px 0 #FFB6C1;
            border: 5px dotted #FF69B4;
            padding: 20px 40px;
            border-radius: 80px;
            display: inline-block;
        }

        /* Área de prática */
        .practice-area {
            margin: 30px 0;
        }

        .section-label {
            font-size: 24px;
            color: #20B2AA;
            margin-bottom: 20px;
            font-weight: bold;
            background: #E0FFFF;
            padding: 10px 20px;
            border-radius: 40px;
            display: inline-block;
        }

        /* Letras tracejadas */
        .trace-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .trace-letter-box {
            text-align: center;
            min-width: 100px;
        }

        .trace-letter-big {
            font-size: 70px;
            font-weight: bold;
            color: transparent;
            -webkit-text-stroke: 3px #4682B4;
            text-stroke: 3px #4682B4;
            letter-spacing: 5px;
            border: 3px dotted #4682B4;
            padding: 10px 20px;
            border-radius: 30px;
            background: #F0F8FF;
        }

        /* Versão pontilhada */
        .dotted-letter {
            font-size: 70px;
            font-weight: bold;
            color: transparent;
            -webkit-text-stroke: 2px #32CD32;
            text-stroke: 2px #32CD32;
            border-bottom: 3px dashed #32CD32;
            padding: 10px 25px;
            margin: 5px;
            display: inline-block;
        }

        /* Letras para seguir */
        .follow-letters {
            background: #FFFACD;
            padding: 30px 20px;
            border-radius: 60px;
            margin: 30px 0;
            border: 4px solid #FFD700;
        }

        .follow-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin: 15px 0;
            flex-wrap: wrap;
        }

        .follow-letter {
            font-size: 60px;
            font-weight: bold;
            color: transparent;
            -webkit-text-stroke: 2px #FF6347;
            text-stroke: 2px #FF6347;
            background: #FFE4E1;
            padding: 10px 25px;
            border-radius: 30px;
            border: 3px dashed #FF6347;
        }

        /* Setas indicando direção */
        .direction-hint {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 20px 0;
            font-size: 30px;
            color: #4169E1;
        }

        .direction-hint span {
            background: #B0E0E6;
            padding: 10px 20px;
            border-radius: 30px;
        }

        /* 5 repetições garantidas */
        .five-times {
            background: #F5F5DC;
            padding: 30px;
            border-radius: 50px;
            margin: 30px 0;
        }

        .five-times h3 {
            font-size: 28px;
            color: #8B4513;
            margin-bottom: 20px;
            text-align: center;
        }

        .five-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            justify-items: center;
        }

        .five-letter {
            font-size: 55px;
            font-weight: bold;
            color: transparent;
            -webkit-text-stroke: 2px #CD853F;
            text-stroke: 2px #CD853F;
            border: 3px dotted #CD853F;
            padding: 15px;
            border-radius: 30px;
            width: 100%;
            text-align: center;
            background: #FFEFD5;
        }

        /* Espaço para prática livre */
        .free-practice {
            margin-top: 40px;
        }

        .big-line {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 15px 0;
        }

        .big-line .label {
            font-size: 24px;
            color: #6A5ACD;
            min-width: 80px;
        }

        .practice-line {
            flex: 1;
            height: 70px;
            background: repeating-linear-gradient(
                to bottom,
                #87CEEB,
                #87CEEB 3px,
                transparent 3px,
                transparent 20px
            );
            border-left: 4px solid #4682B4;
            border-right: 4px solid #4682B4;
            border-bottom: 4px solid #4682B4;
            border-radius: 0 0 30px 30px;
        }

        /* Figuras com emojis (funcionam no Dompdf) */
        .animal-corner {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
            font-size: 40px;
        }

        .animal {
            background: #FFE4E1;
            padding: 10px;
            border-radius: 50%;
        }

        /* Rodapé */
        .page-footer {
            margin-top: 40px;
            text-align: center;
            color: #B0C4DE;
            font-size: 18px;
            border-top: 3px dotted #B0C4DE;
            padding-top: 20px;
        }

        /* Instruções visuais */
        .visual-hint {
            background: #FFE4B5;
            padding: 15px;
            border-radius: 40px;
            margin: 20px 0;
            font-size: 22px;
            text-align: center;
        }

        /* Palavras exemplo */
        .word-example {
            text-align: center;
            margin: 30px 0;
            font-size: 40px;
            background: #DDA0DD;
            padding: 15px 30px;
            border-radius: 40px;
            display: inline-block;
            width: 100%;
        }

        /* Estrelas de incentivo */
        .stars {
            font-size: 30px;
            color: #FFD700;
            letter-spacing: 10px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .letter-page {
                page-break-after: always;
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Capa do material -->
        <div class="letter-page" style="background: linear-gradient(135deg, #FFD1DC, #B0E0E6);">
            <div class="header" style="background: none; border: none;">
                <h1 style="font-size: 70px; color: #FF1493;">🌈 MEU PRIMEIRO ALFABETO 🌈</h1>
                <p style="font-size: 40px; color: #4B0082;">Para crianças de 4 anos</p>
                <div style="font-size: 150px; margin: 50px 0;">✏️📝</div>
                <p style="font-size: 28px; background: white; padding: 20px; border-radius: 50px;">Vamos aprender as letras brincando!</p>
            </div>
            
            <div class="animal-corner">
                <span class="animal">🐶</span>
                <span class="animal">🐱</span>
                <span class="animal">🐭</span>
                <span class="animal">🐹</span>
                <span class="animal">🐰</span>
                <span class="animal">🦊</span>
            </div>
            
            <div class="parent-guide" style="margin-top: 50px;">
                <h2>👪 Guia para os pais:</h2>
                <ul>
                    <li>Pegue na mão do seu filho para guiar os primeiros traços</li>
                    <li>Cada letra tem 5 repetições grandes para praticar</li>
                    <li>Use lápis grossos ou giz de cera para facilitar</li>
                    <li>Elogie cada tentativa, mesmo que saia fora da linha</li>
                    <li>Repita cada letra várias vezes durante a semana</li>
                </ul>
            </div>
            
            <div class="stars">⭐⭐⭐⭐⭐</div>
            
            <div class="page-footer">
                <p>❤️ Feito com carinho para pequenos aprendizes ❤️</p>
            </div>
        </div>

        <?php
        $uppercase = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];
        $lowercase = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z'];
        $emojis = ['🐨', '🦁', '🐮', '🐸', '🐧', '🐌', '🐝', '🦒', '🐘', '🦋', '🐙', '🦭', '🐊', '🦧', '🐆', '🦓', '🦍', '🐅', '🐪', '🦘', '🐄', '🦌', '🐈', '🦜', '🐠', '🐢'];
        
        $words = [
            'A' => '🍎 AMOR', 'B' => '🐶 BOLA', 'C' => '🐱 CASA', 'D' => '🎁 DADO',
            'E' => '🐘 ELEFANTE', 'F' => '🐟 FOCA', 'G' => '🐱 GATO', 'H' => '🏠 HOSPITAL',
            'I' => '❄️ IGLOO', 'J' => '🥁 JACARÉ', 'K' => '🪁 KIWI', 'L' => '🦁 LEÃO',
            'M' => '🐭 MACACO', 'N' => '🐧 NAVIO', 'O' => '🐙 OVELHA', 'P' => '🐧 PATO',
            'Q' => '👑 QUEIJO', 'R' => '🐀 RATO', 'S' => '🐍 SAPO', 'T' => '🐯 TIGRE',
            'U' => '☂️ URSO', 'V' => '🐄 VACA', 'W' => '🐺 WOLF', 'X' => '🎣 XARÉU',
            'Y' => '🧘 YOGA', 'Z' => '🦓 ZEBRA'
        ];
        
        for($i = 0; $i < 26; $i++):
        ?>
        <!-- Página para letra maiúscula -->
        <div class="letter-page">
            <div class="letter-header">
                <h2>Letra <?php echo $uppercase[$i]; ?></h2>
                <p>Vamos aprender a letra <?php echo $uppercase[$i]; ?>!</p>
            </div>
            
            <div class="big-letter">
                <span><?php echo $uppercase[$i]; ?></span>
            </div>
            
            <!-- Instrução visual -->
            <div class="visual-hint">
                👉 Siga os pontinhos com o lápis <?php echo $emojis[$i]; ?>
            </div>
            
            <!-- Letra maiúscula tracejada - 5 vezes -->
            <div class="five-times">
                <h3>Pratique a letra <?php echo $uppercase[$i]; ?> maiúscula 5 vezes:</h3>
                <div class="five-grid">
                    <?php for($j = 0; $j < 5; $j++): ?>
                    <div class="five-letter"><?php echo $uppercase[$i]; ?></div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Espaço para prática com linhas guia -->
            <div class="free-practice">
                <div class="big-line">
                    <span class="label">1️⃣</span>
                    <div class="practice-line"></div>
                </div>
                <div class="big-line">
                    <span class="label">2️⃣</span>
                    <div class="practice-line"></div>
                </div>
                <div class="big-line">
                    <span class="label">3️⃣</span>
                    <div class="practice-line"></div>
                </div>
            </div>
            
            <!-- Direção dos traços -->
            <div class="direction-hint">
                <span>⬆️ Comece aqui</span>
                <span>➡️ Siga a seta</span>
            </div>
            
            <div class="stars">⭐</div>
            
            <div class="page-footer">
                <p>Letra <?php echo $uppercase[$i]; ?> - Pratique com seu ajudante!</p>
            </div>
        </div>

        <!-- Página para letra minúscula -->
        <div class="letter-page">
            <div class="letter-header" style="background: #FFE4E1; border-color: #FF69B4;">
                <h2 style="color: #FF69B4;">Letra <?php echo $lowercase[$i]; ?></h2>
                <p style="color: #C71585;">Agora a letra <?php echo $lowercase[$i]; ?> minúscula!</p>
            </div>
            
            <div class="big-letter">
                <span style="color: #FF69B4; border-color: #FF69B4;"><?php echo $lowercase[$i]; ?></span>
            </div>
            
            <!-- Letras para seguir com o dedo -->
            <div class="follow-letters">
                <h3 style="font-size: 30px; text-align: center; margin-bottom: 20px;">Siga com o dedo ou lápis:</h3>
                <div class="follow-row">
                    <?php for($j = 0; $j < 3; $j++): ?>
                    <span class="follow-letter"><?php echo $lowercase[$i]; ?></span>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Letra minúscula tracejada - 5 vezes -->
            <div class="five-times" style="background: #FFF0F5;">
                <h3 style="color: #DB7093;">Pratique 5 vezes a letra <?php echo $lowercase[$i]; ?>:</h3>
                <div class="five-grid">
                    <?php for($j = 0; $j < 5; $j++): ?>
                    <div class="five-letter" style="-webkit-text-stroke-color: #DB7093; border-color: #DB7093;"><?php echo $lowercase[$i]; ?></div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Mais espaço para prática -->
            <div class="free-practice">
                <div class="big-line">
                    <span class="label">✏️</span>
                    <div class="practice-line"></div>
                </div>
                <div class="big-line">
                    <span class="label">✏️</span>
                    <div class="practice-line"></div>
                </div>
                <div class="big-line">
                    <span class="label">✏️</span>
                    <div class="practice-line"></div>
                </div>
                <div class="big-line">
                    <span class="label">✏️</span>
                    <div class="practice-line"></div>
                </div>
            </div>
            
            <!-- Palavra simples com a letra -->
            <div class="word-example">
                <?php echo $words[$uppercase[$i]]; ?>
            </div>
            
            <div class="stars">⭐⭐</div>
            
            <div class="page-footer">
                <p>Letra <?php echo $lowercase[$i]; ?> - Muito bem! Continue praticando 🌟</p>
            </div>
        </div>
        <?php endfor; ?>

        <!-- Página de revisão -->
        <div class="letter-page" style="background: #F0E68C;">
            <div class="letter-header" style="background: #FFD700;">
                <h2>🎉 PARABÉNS! 🎉</h2>
                <p>Você praticou todas as letras do alfabeto!</p>
            </div>
            
            <div style="text-align: center; font-size: 80px; margin: 40px 0;">
                🌟🌟🌟
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 15px; margin: 40px 0; text-align: center;">
                <?php foreach($uppercase as $letter): ?>
                <div style="font-size: 50px; color: #FF4500; -webkit-text-stroke: 1px orange;"><?php echo $letter; ?></div>
                <?php endforeach; ?>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 15px; margin: 40px 0; text-align: center;">
                <?php foreach($lowercase as $letter): ?>
                <div style="font-size: 50px; color: #20B2AA; -webkit-text-stroke: 1px teal;"><?php echo $letter; ?></div>
                <?php endforeach; ?>
            </div>
            
            <div class="animal-corner" style="font-size: 50px;">
                <span>🎈</span> <span>🎉</span> <span>🎊</span> <span>✨</span> <span>🎈</span>
            </div>
            
            <div class="stars">⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐</div>
            
            <div class="page-footer">
                <p>❤️ Você é um campeão! Continue praticando todos os dias ❤️</p>
            </div>
        </div>
    </div>
</body>
</html>