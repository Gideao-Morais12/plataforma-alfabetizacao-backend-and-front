<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tempo Acabou</title>

<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
background: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
font-family:'Nunito',sans-serif;
min-height:100vh;
overflow:hidden;

display:flex;
align-items:center;
justify-content:center;
}

/* TEXTO CENTRAL */
h1{
font-size:4rem;
color:white;
font-family:'Fredoka One',cursive;
text-align:center;
z-index:2;
}

/* CONTAINER DO FUNDO */
#bg-container{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
overflow:hidden;
z-index:0;
}

/* LETRAS */
.bg-letter{
position:absolute;
bottom:-50px;
font-family:'Fredoka One',cursive;
opacity:0;
animation: floatUp linear forwards;
pointer-events:none;
}

/* ANIMAÇÃO */
@keyframes floatUp{
0%{
transform:translateY(0) rotate(0deg) scale(0.8);
opacity:0;
}

10%{
opacity:0.8;
}

90%{
opacity:0.8;
}

100%{
transform:translateY(-110vh) rotate(360deg) scale(1.2);
opacity:0;
}
}

</style>
</head>

<body>

<h1>O tempo acabou</h1>

<div id="bg-container"></div>

<script>

const alfabeto="ABCDEFGHIJKLMNOPQRSTUVWXYZ";

function criarLetrasFundo(){

const container=document.getElementById("bg-container");

const cores=[
"#ffffff",
"#ffeb3b",
"#4caf50",
"#00e5ff",
"#ff4081"
];

for(let i=0;i<15;i++){

setTimeout(()=>{
gerarLetra(container,cores);
},i*200);

}

setInterval(()=>{
gerarLetra(container,cores);
},700);

}

function gerarLetra(container,cores){

const elemento=document.createElement("div");

elemento.classList.add("bg-letter");

const letra=alfabeto[Math.floor(Math.random()*alfabeto.length)];

elemento.innerText=letra;

const tamanho=Math.random()*(6-3)+3;
elemento.style.fontSize=tamanho+"rem";

elemento.style.left=Math.random()*100+"vw";

elemento.style.color=cores[Math.floor(Math.random()*cores.length)];

const duracao=Math.random()*(10-5)+5;

elemento.style.animationDuration=duracao+"s";

container.appendChild(elemento);

setTimeout(()=>{
elemento.remove();
},duracao*1000);

}

window.onload=criarLetrasFundo;

</script>

</body>
</html>