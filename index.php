<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>LC MIDIAS</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f2f2f2; }

/* TOPO */
header { background: #000; color: #fff; padding: 18px; text-align: center; font-size: 24px; font-weight: bold; }

/* BANNER */
.banner { background: linear-gradient(135deg, #000, #333); color: #fff; padding: 45px 20px; text-align: center; }

/* PRODUTOS */
.container {
    max-width: 1100px;
    margin: auto;
    padding: 30px 20px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 25px;
}

.card {
    background: #fff;
    border-radius: 14px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform .2s;
}

.card:hover { transform: translateY(-5px); }

.card img { width: 100%; height: 220px; object-fit: contain; }

.stars { color: gold; }

.card p { font-size: 18px; font-weight: bold; color: #27ae60; }

.card button {
    background: #000;
    color: #fff;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    cursor: pointer;
}

/* CARRINHO */
.cart {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #fff;
    padding: 15px;
    border-radius: 12px;
    width: 300px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}

.cart-item {
    font-size: 14px;
    margin-bottom: 10px;
    border-bottom: 1px solid #eee;
    padding-bottom: 6px;
}

.cart-controls button {
    padding: 4px 8px;
    margin: 2px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn-minus { background: #ccc; }
.btn-plus { background: #27ae60; color: #fff; }
.btn-remove { background: #e74c3c; color: #fff; }

.cart-total { font-weight: bold; margin: 10px 0; }

.cart button { width: 100%; padding: 10px; border: none; border-radius: 6px; cursor: pointer; margin-top: 4px; }
.btn-finalizar { background: #27ae60; color: #fff; }
.btn-limpar { background: #e74c3c; color: #fff; }

/* MODAL PIX */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.8);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    width: 340px;
    text-align: center;
}

.pix-box {
    background: #f1f1f1;
    padding: 12px;
    border-radius: 8px;
    word-break: break-all;
    font-size: 12px;
    margin: 15px 0;
}

/* BOTÕES DO MODAL */
.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 15px;
}

.btn {
    border: none;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    color: #fff;
    transition: all 0.25s ease;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.3),
                0 6px 15px rgba(0,0,0,0.25);
}

.btn.pix { background: linear-gradient(135deg, #2ecc71, #27ae60); }
.btn.confirmar { background: linear-gradient(135deg, #5f27cd, #341f97); }
.btn.fechar { background: linear-gradient(135deg, #ff6b6b, #c0392b); }

.btn:hover { transform: translateY(-2px); }
.btn:active { transform: scale(0.97); }

/* WHATSAPP */
.whatsapp {
    position: fixed;
    bottom: 22px;
    right: 22px;
    background: #25D366;
    color: #fff;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s;
}
.whatsapp:hover { transform: scale(1.1); }

</style>
</head>

<body>

<header>LC MIDIAS</header>

<div class="banner">
    <h1>Loja Online</h1>
    <p>Pagamento rápido • Pix • Atendimento WhatsApp</p>
</div>

<!-- CARRINHO -->
<div class="cart">
    <h4>🛒 Carrinho</h4>
    <div id="cartItems">Vazio</div>
    <div class="cart-total" id="cartTotal">Total: R$ 0,00</div>
    <button class="btn-finalizar" onclick="finalizarCompra()">Finalizar</button>
    <button class="btn-limpar" onclick="limparCarrinho()">Limpar</button>
</div>

<!-- PRODUTOS -->
<div class="container">

    <div class="card">
        <img src="roupa-preta-nike.jpg">
        <h3>Roupa Preta Nike</h3>
        <div class="stars">★★★★★</div>
        <p>R$ 49,99</p>
        <button onclick="addCarrinho('Roupa Preta Nike',49.99)">Adicionar</button>
    </div>

    <div class="card">
        <img src="meia-branca-nike.jpg">
        <h3>Meia Branca Nike</h3>
        <div class="stars">★★★★★</div>
        <p>R$ 29,90</p>
        <button onclick="addCarrinho('Meia Branca Nike',29.90)">Adicionar</button>
    </div>

</div>

<!-- MODAL PIX -->
<div class="modal" id="modal">
    <div class="modal-content">
        <h3>Pagamento via Pix</h3>
        <p id="valorFinal"></p>
        <div class="pix-box" id="pixCode">
00020126360014BR.GOV.BCB.PIX0114+55219708598245204000053039865802BR5921LEONARDO COSTA ABILIO6014Rio de Janeiro61082186238562070503***63047958
        </div>
        <div class="modal-actions">
            <button class="btn pix" onclick="copiarPix()">Copiar Pix</button>
            <button class="btn confirmar" onclick="confirmarPagamento()">Confirmar</button>
            <button class="btn fechar" onclick="fechar()">Fechar</button>
        </div>
    </div>
</div>

<!-- WHATSAPP -->
<a class="whatsapp"
   href="https://wa.me/5521970859824?text=Olá,%20vim%20pelo%20site%20LC%20MIDIAS%20"
   target="_blank">💬</a>

<script>
let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];

function salvarCarrinho() { localStorage.setItem("carrinho", JSON.stringify(carrinho)); }

function addCarrinho(nome, preco){
    let item = carrinho.find(p => p.nome===nome);
    if(item) item.qtd++; else carrinho.push({nome,preco,qtd:1});
    salvarCarrinho(); atualizarCarrinho();
}

function atualizarCarrinho(){
    let html="", total=0;
    carrinho.forEach((item,i)=>{
        total+=item.preco*item.qtd;
        html+=`<div class="cart-item">${item.nome}<br>R$ ${item.preco.toFixed(2)} x ${item.qtd}
        <div class="cart-controls">
            <button class="btn-minus" onclick="alterarQtd(${i},-1)">−</button>
            <button class="btn-plus" onclick="alterarQtd(${i},1)">+</button>
            <button class="btn-remove" onclick="removerItem(${i})">✕</button>
        </div></div>`;
    });
    document.getElementById("cartItems").innerHTML=html||"Vazio";
    document.getElementById("cartTotal").innerText="Total: R$ "+total.toFixed(2);
}

function alterarQtd(i,v){ carrinho[i].qtd+=v; if(carrinho[i].qtd<=0) carrinho.splice(i,1); salvarCarrinho(); atualizarCarrinho(); }
function removerItem(i){ carrinho.splice(i,1); salvarCarrinho(); atualizarCarrinho(); }
function limparCarrinho(){ carrinho=[]; salvarCarrinho(); atualizarCarrinho(); }

function finalizarCompra(){
    if(!carrinho.length){ alert("Carrinho vazio!"); return; }
    let total=carrinho.reduce((s,i)=>s+i.preco*i.qtd,0);
    document.getElementById("valorFinal").innerText="Valor total: R$ "+total.toFixed(2);
    document.getElementById("modal").style.display="flex";
}

function copiarPix(){ navigator.clipboard.writeText(document.getElementById("pixCode").innerText); alert("Pix copiado!"); }

function confirmarPagamento(){
    alert("Pagamento confirmado!");
    limparCarrinho();
    fechar();
    const numeroWhats = "5521970859824"; // seu número
    const mensagem = encodeURIComponent("AQUI ESTA O COMPROVANTE DA COMPRA");
    window.open(`https://wa.me/${numeroWhats}?text=${mensagem}`, "_blank");
}

function fechar(){ document.getElementById("modal").style.display="none"; }

atualizarCarrinho();
</script>

</body>
</html>
