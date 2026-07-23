<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Alfa Digital - Aprendendo as Vogais com Pontinhos</title>
    <style>
        body {
            font-family: 'Arial', 'DejaVu Sans', sans-serif;
            background: #f0f9ff;
            margin: 0;
            padding: 15px;
            color: #333;
        }

        .page {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            border-radius: 50px 50px 30px 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 15mm 12mm;
            min-height: 277mm;
            page-break-after: always;
            position: relative;
        }

        /* Capa especial para vogais */
        .capa-vogais {
            background: linear-gradient(135deg, #FFD1DC, #B5EAD7);
            border: 10px solid #FFB347;
        }

        h1 {
            text-align: center;
            font-size: 48px;
            color: #4A4A4A;
            margin: 20px 0;
            text-shadow: 4px 4px 0 #FFD700;
        }

        .capa-vogais h1 {
            color: white;
            font-size: 60px;
            text-shadow: 6px 6px 0 #FF69B4;
            background: rgba(255,105,180,0.3);
            padding: 25px;
            border-radius: 80px;
            border: 5px dotted white;
        }

        .subtitulo {
            text-align: center;
            font-size: 32px;
            color: #FF1493;
            background: #FFF9C4;
            padding: 20px;
            border-radius: 60px;
            margin: 30px 0;
            border: 4px dotted #FFA500;
        }

        h2 {
            font-size: 40px;
            color: white;
            margin: 40px 0 20px;
            padding: 15px 30px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 60px;
            text-align: center;
            border: 5px solid #FFD700;
            text-shadow: 2px 2px 0 #333;
        }

        /* Caixa de cada vogal */
        .vogal-card {
            background: #FFF0F5;
            border-radius: 60px;
            padding: 30px 20px;
            margin: 30px 0;
            border: 5px dashed #FF69B4;
            position: relative;
        }

        .vogal-titulo {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            background: #FF1493;
            color: white;
            font-size: 36px;
            padding: 10px 40px;
            border-radius: 50px;
            border: 4px solid white;
            box-shadow: 0 5px 0 #8B4513;
        }

        /* Container das letras pontilhadas */
        .pontinhos-container {
            text-align: center;
            margin: 40px 0;
            background: #F0F8FF;
            padding: 30px;
            border-radius: 60px;
            border: 4px solid #87CEEB;
        }

        .letra-grupo {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .letra-pontinhos {
            display: inline-block;
            margin: 5px;
            font-size: 20px;
            line-height: 24px;
            color: #4682B4;
            background: #E6E6FA;
            padding: 20px;
            border-radius: 40px;
            border: 3px dotted #9370DB;
            font-family: 'Courier New', monospace;
        }

        .letra-pontinhos pre {
            margin: 0;
            font-size: 18px;
            line-height: 22px;
            color: #4B0082;
        }

        /* Versão simplificada para crianças */
        .pratica-vogal {
            background: #FFFACD;
            border-radius: 50px;
            padding: 30px;
            margin: 30px 0;
            border: 5px solid #FFD700;
        }

        .pratica-linha {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 20px 0;
            font-size: 28px;
        }

        .pratica-linha span {
            min-width: 60px;
            color: #FF8C00;
        }

        .pratica-tracejado {
            flex: 1;
            height: 60px;
            border-bottom: 6px dashed #4682B4;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 15px,
                #87CEEB 15px,
                #87CEEB 25px
            );
            border-radius: 0 0 20px 20px;
        }

        /* Instrução visual */
        .instrucao {
            font-size: 24px;
            color: #32CD32;
            background: #F0FFF0;
            padding: 15px 30px;
            border-radius: 50px;
            display: inline-block;
            border: 3px dotted #228B22;
            margin: 20px 0;
        }

        .instrucao-icon {
            font-size: 40px;
            margin-right: 15px;
        }

        /* Área de prática livre */
        .pratica-livre {
            background: #F5F5DC;
            border-radius: 60px;
            padding: 30px;
            margin: 30px 0;
            border: 5px solid #CD853F;
        }

        .linha-pratica {
            height: 70px;
            border-bottom: 5px dashed #8B4513;
            margin: 20px 0;
            background: linear-gradient(
                to bottom,
                #DEB887 1px,
                transparent 1px
            );
            background-size: 100% 15px;
        }

        /* Nome da criança */
        .nome-crianca {
            background: #FFE4E1;
            padding: 25px;
            border-radius: 60px;
            margin: 40px 0;
            border: 5px solid #FF69B4;
            font-size: 32px;
            text-align: center;
        }

        .nome-crianca span {
            display: inline-block;
            border-bottom: 6px dashed #CD5C5C;
            min-width: 350px;
            height: 50px;
            margin-left: 15px;
        }

        /* Caixa de orientação divertida */
        .orientacao {
            border: 5px solid #FFA500;
            padding: 25px;
            background: #FFFACD;
            margin: 30px 0;
            border-radius: 50px;
            font-size: 22px;
            box-shadow: 0 8px 0 #FF8C00;
        }

        .orientacao strong {
            color: #FF4500;
            font-size: 28px;
            display: block;
            margin-bottom: 15px;
        }

        .orientacao p {
            font-size: 20px;
            margin: 10px 0;
        }

        /* Estrelas de progresso */
        .progresso {
            text-align: center;
            font-size: 45px;
            color: #FFD700;
            margin: 25px 0;
            text-shadow: 2px 2px 0 #FF8C00;
        }

        /* Rodapé */
        .rodape {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            background: #E0FFFF;
            border-radius: 50px;
            font-size: 26px;
            color: #008B8B;
            border: 4px dotted #20B2AA;
        }

        /* Ícones das vogais */
        .vogal-icon {
            display: inline-block;
            font-size: 80px;
            margin: 10px;
            animation: bounce 2s infinite;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .page {
                box-shadow: none;
                border: none;
            }
            
            .vogal-icon {
                animation: none;
            }
        }
    </style>
</head>
<body>

<!-- PÁGINA 1: CAPA DAS VOGAIS -->
<div class="page capa-vogais">
    <div style="text-align: center; font-size: 100px; margin: 20px 0;">
        🅰️ 🅴 🅸 🅾️ 🆄
    </div>
    
    <h1>🌈 APRENDENDO AS VOGAIS 🌈</h1>
    
    <div class="subtitulo">
        ✏️ Vamos brincar com A, E, I, O, U! ✏️
    </div>
    
    <div style="text-align: center; margin: 40px 0;">
        <span class="vogal-icon">🅰️</span>
        <span class="vogal-icon">🅴</span>
        <span class="vogal-icon">🅸</span>
        <span class="vogal-icon">🅾️</span>
        <span class="vogal-icon">🆄</span>
    </div>
    
    <div class="orientacao">
        <strong>👪 Para o responsável:</strong>
        <p>🎯 Mostre a letra com o dedo antes de começar</p>
        <p>🎯 Use lápis grosso ou giz de cera</p>
        <p>🎯 Faça 10-15 minutinhos por vogal</p>
        <p>🎯 Cante músicas com as vogais enquanto pratica</p>
    </div>
    
    <div class="nome-crianca">
        🧒 Meu nome é: <span>_________________</span>
    </div>
    
    <div class="progresso">
        ⭐ ⭐ ⭐ ⭐ ⭐
    </div>
    
    <div class="rodape">
        Vamos conhecer as vogais! 🎵
    </div>
</div>

<!-- PÁGINA 2: VOGAIS A e E -->
<div class="page">
    <h2>🎈 VOGAIS A e E 🎈</h2>
    
    <!-- VOGAL A -->
    <div class="vogal-card">
        <div class="vogal-titulo">LETRA A</div>
        
        <div style="display: flex; justify-content: center; gap: 40px; margin: 40px 0;">
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #FF1493;">A</div>
                <p style="font-size: 24px;">Maiúscula</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #4169E1;">a</div>
                <p style="font-size: 24px;">Minúscula</p>
            </div>
        </div>
        
        <div class="pontinhos-container">
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
    •    
   • •   
  •   •  
 ••••••• 
•       •
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
    •    
   • •   
  •   •  
 ••••••• 
•       •
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
    •    
   • •   
  •   •  
 ••••••• 
•       •
                    </pre>
                </div>
            </div>
            
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
   ••   
  •  •  
  ••••  
 •    • 
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
   ••   
  •  •  
  ••••  
 •    • 
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
   ••   
  •  •  
  ••••  
 •    • 
                    </pre>
                </div>
            </div>
        </div>
        
        <div class="pratica-vogal">
            <div class="pratica-linha">
                <span>Aa:</span>
                <div class="pratica-tracejado"></div>
            </div>
            <div class="pratica-linha">
                <span>Aa:</span>
                <div class="pratica-tracejado"></div>
            </div>
        </div>
    </div>
    
    <!-- VOGAL E -->
    <div class="vogal-card" style="border-color: #32CD32;">
        <div class="vogal-titulo" style="background: #32CD32;">LETRA E</div>
        
        <div style="display: flex; justify-content: center; gap: 40px; margin: 40px 0;">
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #32CD32;">E</div>
                <p>Maiúscula</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #20B2AA;">e</div>
                <p>Minúscula</p>
            </div>
        </div>
        
        <div class="pontinhos-container">
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
•••••••
•      
••••   
•      
•••••••
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
•••••••
•      
••••   
•      
•••••••
                    </pre>
                </div>
            </div>
            
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
••••
•   
••• 
•   
••••
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
••••
•   
••• 
•   
••••
                    </pre>
                </div>
            </div>
        </div>
        
        <div class="pratica-vogal">
            <div class="pratica-linha">
                <span>Ee:</span>
                <div class="pratica-tracejado"></div>
            </div>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐</div>
    <div class="rodape">Que legal! Já aprendemos A e E! 🌟</div>
</div>

<!-- PÁGINA 3: VOGAIS I e O -->
<div class="page">
    <h2>🌈 VOGAIS I e O 🌈</h2>
    
    <!-- VOGAL I -->
    <div class="vogal-card" style="border-color: #FFA07A;">
        <div class="vogal-titulo" style="background: #FF7F50;">LETRA I</div>
        
        <div style="display: flex; justify-content: center; gap: 40px; margin: 40px 0;">
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #FF7F50;">I</div>
                <p>Maiúscula</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #FFA07A;">i</div>
                <p>Minúscula</p>
            </div>
        </div>
        
        <div class="pontinhos-container">
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
•••••
  •  
  •  
  •  
•••••
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
•••••
  •  
  •  
  •  
•••••
                    </pre>
                </div>
            </div>
            
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
  •  
  •  
  •  
  •  
  •  
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
  •  
  •  
  •  
  •  
  •  
                    </pre>
                </div>
            </div>
        </div>
        
        <div class="pratica-vogal">
            <div class="pratica-linha">
                <span>Ii:</span>
                <div class="pratica-tracejado"></div>
            </div>
            <div class="pratica-linha">
                <span>Ii:</span>
                <div class="pratica-tracejado"></div>
            </div>
        </div>
    </div>
    
    <!-- VOGAL O -->
    <div class="vogal-card" style="border-color: #9370DB;">
        <div class="vogal-titulo" style="background: #8A2BE2;">LETRA O</div>
        
        <div style="display: flex; justify-content: center; gap: 40px; margin: 40px 0;">
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #8A2BE2;">O</div>
                <p>Maiúscula</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #9370DB;">o</div>
                <p>Minúscula</p>
            </div>
        </div>
        
        <div class="pontinhos-container">
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
  •••  
 •   • 
•     •
 •   • 
  •••  
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
  •••  
 •   • 
•     •
 •   • 
  •••  
                    </pre>
                </div>
            </div>
            
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
 ••• 
•   •
•   •
 ••• 
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
 ••• 
•   •
•   •
 ••• 
                    </pre>
                </div>
            </div>
        </div>
        
        <div class="pratica-vogal">
            <div class="pratica-linha">
                <span>Oo:</span>
                <div class="pratica-tracejado"></div>
            </div>
        </div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">I e O são muito divertidas! 🎈</div>
</div>

<!-- PÁGINA 4: VOGAL U e REVISÃO -->
<div class="page">
    <h2>🌟 VOGAL U 🌟</h2>
    
    <div class="vogal-card" style="border-color: #FFB6C1;">
        <div class="vogal-titulo" style="background: #FF69B4;">LETRA U</div>
        
        <div style="display: flex; justify-content: center; gap: 40px; margin: 40px 0;">
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #FF69B4;">U</div>
                <p>Maiúscula</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 100px; color: #FFB6C1;">u</div>
                <p>Minúscula</p>
            </div>
        </div>
        
        <div class="pontinhos-container">
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
•       •
•       •
•       •
 •     • 
  •••••  
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
•       •
•       •
•       •
 •     • 
  •••••  
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
•       •
•       •
•       •
 •     • 
  •••••  
                    </pre>
                </div>
            </div>
            
            <div class="letra-grupo">
                <div class="letra-pontinhos">
                    <pre>
•     •
•     •
•     •
 ••••• 
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
•     •
•     •
•     •
 ••••• 
                    </pre>
                </div>
                <div class="letra-pontinhos">
                    <pre>
•     •
•     •
•     •
 ••••• 
                    </pre>
                </div>
            </div>
        </div>
        
        <div class="pratica-vogal">
            <div class="pratica-linha">
                <span>Uu:</span>
                <div class="pratica-tracejado"></div>
            </div>
            <div class="pratica-linha">
                <span>Uu:</span>
                <div class="pratica-tracejado"></div>
            </div>
        </div>
    </div>
    
    <h2 style="font-size: 35px; margin-top: 50px;">🔄 REVISÃO DAS VOGAIS</h2>
    
    <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; text-align: center; margin: 30px 0;">
        <div style="font-size: 70px; background: #FFB6C1; border-radius: 30px;">A</div>
        <div style="font-size: 70px; background: #98FB98; border-radius: 30px;">E</div>
        <div style="font-size: 70px; background: #FFA07A; border-radius: 30px;">I</div>
        <div style="font-size: 70px; background: #DDA0DD; border-radius: 30px;">O</div>
        <div style="font-size: 70px; background: #F0E68C; border-radius: 30px;">U</div>
    </div>
    
    <div class="pratica-livre">
        <div class="linha-pratica"></div>
        <div class="linha-pratica"></div>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐</div>
    <div class="rodape">Agora já sabemos todas as vogais! 🎉</div>
</div>

<!-- PÁGINA 5: PRÁTICA FINAL E CERTIFICADO -->
<div class="page" style="background: linear-gradient(135deg, #FDF5E6, #FAFAD2);">
    <h2 style="background: #FF6347;">🏆 PRÁTICA COMPLETA 🏆</h2>
    
    <div style="text-align: center; font-size: 120px; margin: 30px 0;">
        A E I O U
    </div>
    
    <div class="pratica-livre">
        <h3 style="text-align: center; color: #8B4513; font-size: 30px;">Agora pratique todas juntas:</h3>
        <div class="linha-pratica"></div>
        <div class="linha-pratica"></div>
        <div class="linha-pratica"></div>
        <div class="linha-pratica"></div>
        <div class="linha-pratica"></div>
    </div>
    
    <div style="display: flex; justify-content: center; gap: 15px; margin: 40px 0;">
        <div style="font-size: 50px; background: #98FB98; padding: 20px; border-radius: 30px;">🐶</div>
        <div style="font-size: 50px; background: #FFB6C1; padding: 20px; border-radius: 30px;">🐱</div>
        <div style="font-size: 50px; background: #87CEEB; padding: 20px; border-radius: 30px;">🐭</div>
        <div style="font-size: 50px; background: #DDA0DD; padding: 20px; border-radius: 30px;">🐹</div>
    </div>
    
    <div class="nome-crianca">
        🏅 Aluno(a): <span>_________________</span>
    </div>
    
    <div style="text-align: center; margin: 40px 0;">
        <div style="background: #FFD700; border-radius: 80px; padding: 40px;">
            <p style="font-size: 48px;">🌟 CERTIFICADO 🌟</p>
            <p style="font-size: 32px;">Por aprender todas as vogais!</p>
            <div style="font-size: 100px;">🎓</div>
        </div>
    </div>
    
    <div class="orientacao">
        <strong>📝 Observações do responsável:</strong><br>
        <span style="font-size: 24px;">________________________________</span><br>
        <span style="font-size: 24px;">________________________________</span><br>
        <span style="font-size: 24px;">Data: ____/____/______</span>
    </div>
    
    <div class="progresso">⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐ ⭐</div>
    
    <div class="rodape" style="background: #FFB6C1;">
        🌈 Parabéns! Você é um campeão das vogais! 🌈
    </div>
</div>

</body>
</html>