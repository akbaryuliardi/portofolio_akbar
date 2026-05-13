<?php include 'koneksi.php'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PORTOFOLIO | QA & Trading Strategist</title>

<style>

:root{
  --bg:#020617;
  --bg2:#0f172a;
  --card:rgba(15,23,42,.65);
  --text:#f8fafc;
  --muted:#94a3b8;
  --accent:#38bdf8;
  --accent-glow:rgba(56,189,248,.5);
  --danger:#fca5a5;
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Segoe UI,sans-serif;
  scroll-behavior:smooth;
}

body{
  background:var(--bg);
  color:var(--text);
  overflow-x:hidden;
}

::-webkit-scrollbar{
  width:8px;
}

::-webkit-scrollbar-thumb{
  background:var(--accent);
  border-radius:999px;
}

#particles-js{
  position:fixed;
  inset:0;
  z-index:-1;
  background:
  radial-gradient(circle at top right,#1e293b 0%,#020617 100%);
}

/* NAVBAR */

nav{
  position:sticky;
  top:0;
  z-index:100;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:20px 10%;
  background:rgba(2,6,23,.7);
  backdrop-filter:blur(12px);
  border-bottom:1px solid rgba(255,255,255,.05);
}

nav h1{
  font-size:1.5rem;
  font-weight:900;
}

nav h1 span{
  color:var(--accent);
}

.logo-a{
  width:45px;
  height:45px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,#38bdf8,#818cf8);
  font-weight:bold;
  animation:pulse 2s infinite;
}

@keyframes pulse{
  0%{
    box-shadow:0 0 0 0 rgba(56,189,248,.5);
  }
  70%{
    box-shadow:0 0 0 15px rgba(56,189,248,0);
  }
  100%{
    box-shadow:0 0 0 0 rgba(56,189,248,0);
  }
}

/* HERO */

.hero{
  text-align:center;
  padding:160px 20px 120px;
}

.hero h1{
  font-size:5rem;
  line-height:1.1;
  font-weight:900;
}

.hero h1 span{
  color:var(--accent);
}

.hero p{
  color:var(--muted);
  max-width:700px;
  margin:20px auto 40px;
  line-height:1.8;
}

.gacor-btn{
  padding:16px 40px;
  border:none;
  border-radius:999px;
  background:linear-gradient(135deg,#38bdf8,#2563eb);
  color:white;
  font-weight:bold;
  cursor:pointer;
  transition:.3s;
}

.gacor-btn:hover{
  transform:translateY(-5px);
  box-shadow:0 10px 30px rgba(56,189,248,.4);
}

/* SECTION */

.section{
  padding:100px 10%;
}

.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:30px;
  margin-top:50px;
}

/* CARD */

.card{
  background:var(--card);
  border:1px solid rgba(255,255,255,.08);
  padding:35px;
  border-radius:24px;
  backdrop-filter:blur(10px);
  cursor:pointer;
  transition:.4s;
  position:relative;
  overflow:hidden;
}

.card:hover{
  transform:translateY(-10px);
  box-shadow:
  0 20px 40px rgba(0,0,0,.5),
  0 0 25px rgba(56,189,248,.15);
}

.card::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(
  45deg,
  transparent,
  rgba(255,255,255,.03),
  transparent
  );
  transform:translateX(-100%);
  transition:.6s;
}

.card:hover::before{
  transform:translateX(100%);
}

.fade-up{
  animation:fadeUp .6s ease forwards;
}

@keyframes fadeUp{
  from{
    opacity:0;
    transform:translateY(30px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

/* SKILL */

.skill-info{
  display:flex;
  justify-content:space-between;
  margin-bottom:12px;
}

.progress{
  background:rgba(255,255,255,.05);
  height:8px;
  border-radius:999px;
  overflow:hidden;
}

.bar{
  height:100%;
  width:0;
  transition:2s;
  background:
  linear-gradient(90deg,#0ea5e9,#38bdf8,#818cf8);
}

/* MODAL */

.modal{
  display:none;
  position:fixed;
  inset:0;
  z-index:1000;
  background:rgba(2,6,23,.85);
  backdrop-filter:blur(10px);
  padding:20px;
  overflow-y:auto;
}

.modal-content{
  background:#0f172a;
  max-width:900px;
  margin:5% auto;
  padding:40px;
  border-radius:30px;
  position:relative;
  border:1px solid rgba(56,189,248,.15);
}

.close-btn{
  position:absolute;
  top:20px;
  right:20px;
  width:40px;
  height:40px;
  border-radius:50%;
  background:rgba(255,255,255,.05);
  display:flex;
  align-items:center;
  justify-content:center;
  cursor:pointer;
  font-size:24px;
}

.close-btn:hover{
  background:var(--danger);
  color:black;
}

.full-img{
  width:100%;
  border-radius:20px;
  margin:25px 0;
}

.loader{
  width:40px;
  height:40px;
  border-radius:50%;
  border:4px solid rgba(255,255,255,.1);
  border-left-color:var(--accent);
  animation:spin 1s linear infinite;
  margin:auto;
}

@keyframes spin{
  to{
    transform:rotate(360deg);
  }
}

footer{
  padding:60px 20px;
  text-align:center;
  color:var(--muted);
}

@media(max-width:768px){

.hero h1{
  font-size:3rem;
}

nav{
  padding:20px 5%;
}

}

</style>
</head>

<body>

<div id="particles-js"></div>

<nav>

<h1>PORTO<span>FOLIO.</span></h1>

<div style="display:flex;align-items:center;gap:30px;">

<span
onclick="loadSkill()"
style="
cursor:pointer;
font-size:.85rem;
font-weight:bold;
letter-spacing:1px;
"
>
MUAT ULANG SKILL
</span>

<div class="logo-a">A</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<h1>
Quality Assurance<br>
<span>& Finance.</span>
</h1>

<p>
Mengamankan sistem dengan presisi QA dan menganalisis market menggunakan pendekatan data-driven trading strategy.
</p>

<button
class="gacor-btn"
onclick="document.getElementById('project').scrollIntoView()"
>
Eksplorasi Proyek
</button>

</section>

<!-- SKILL -->

<section class="section">

<h2
style="
font-size:2.5rem;
font-weight:900;
text-align:center;
"
>
Kemampuan Teknis
</h2>

<div class="cards">

<div class="card">

<div class="skill-info">
<span>API Testing & Security</span>
<span>95%</span>
</div>

<div class="progress">
<div id="qa" class="bar"></div>
</div>

</div>

<div class="card">

<div class="skill-info">
<span>Trading Data Analysis</span>
<span>85%</span>
</div>

<div class="progress">
<div id="js" class="bar"></div>
</div>

</div>

<div class="card">

<div class="skill-info">
<span>Web Development</span>
<span>90%</span>
</div>

<div class="progress">
<div id="html" class="bar"></div>
</div>

</div>

</div>

</section>

<!-- PROJECT -->

<section class="section" id="project">

<h2
style="
font-size:2.5rem;
font-weight:900;
text-align:center;
"
>
Proyek Pilihan
</h2>

<div class="cards">

<!-- QA -->

<div
class="card"
onclick="openModalQA()"
>

<h3>⚡ Audit API: Validasi Sistem</h3>

<p
style="
margin-top:15px;
color:var(--muted);
line-height:1.7;
"
>
Fokus pada integritas data dan keamanan transaksi trading.
</p>

</div>

<!-- TRADING -->

<div class="card">

<h3>📈 Jurnal Trading & Psikologi</h3>

<p
style="
margin-top:15px;
color:var(--muted);
line-height:1.7;
"
>
Dashboard analisis performa trading berbasis statistik dan manajemen risiko.
</p>

</div>

<!-- LOGIN -->

<div
class="card"
onclick="openModalLogin()"
>

<h3>🔒 Uji Gerbang Otentikasi</h3>

<p
style="
margin-top:15px;
color:var(--muted);
line-height:1.7;
"
>
Simulasi stress test pada sistem login dan pengambilan data trading.
</p>

</div>

</div>

<div
id="productSection"
style="
display:none;
margin-top:100px;
"
>

<h2
id="welcomeText"
style="
text-align:center;
margin-bottom:50px;
font-size:2rem;
"
>
DATABASE BERHASIL DIAKSES
</h2>

<div id="apiData" class="cards"></div>

</div>

</section>

<!-- QA MODAL -->

<div id="modalQA" class="modal">

<div class="modal-content">

<span
class="close-btn"
onclick="closeModal('modalQA')"
>
×
</span>

<h2
style="
font-size:2rem;
color:var(--accent);
margin-bottom:20px;
"
>
Audit API: Integritas Transaksi
</h2>

<img
src="testcase2.png"
class="full-img"
alt="QA IMAGE"
onerror="
this.src='https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1000&q=80'
"
>

<div
style="
background:rgba(255,255,255,.03);
padding:30px;
border-radius:20px;
line-height:1.8;
color:var(--muted);
"
>

<h3
style="
color:var(--accent);
margin-bottom:15px;
"
>
Apa yang Gue Lakukan?
</h3>

<p>
Sebagai QA Engineer, gue melakukan audit mendalam untuk memastikan setiap request trading aman dari manipulasi logika bisnis.
</p>

<br>

<h3
style="
color:var(--accent);
margin-bottom:15px;
"
>
Pengujian yang Dilakukan:
</h3>

<ul
style="
margin-left:20px;
line-height:2;
"
>

<li>Negative Testing pada transaksi trading</li>

<li>Race Condition untuk validasi saldo</li>

<li>Stress Test endpoint login</li>

<li>Validasi keamanan API Signature</li>

<li>Pengujian response latency server</li>

</ul>

<br>

<h3
style="
color:#fca5a5;
margin-bottom:15px;
"
>
⚠️ Temuan Kritis
</h3>

<p style="color:white;">
Ditemukan potensi double-spending pada endpoint transaksi.
Solusi dilakukan menggunakan implementasi idempotency key.
</p>

</div>

</div>

</div>

<!-- LOGIN MODAL -->

<div id="loginModal" class="modal">

<div
class="modal-content"
style="
max-width:450px;
text-align:center;
"
>

<div
class="close-btn"
onclick="closeModal('loginModal')"
>
×
</div>

<h2 style="margin-bottom:15px;">
Akses Sistem API
</h2>

<p
style="
color:var(--muted);
line-height:1.7;
"
>
Masukkan identitas untuk simulasi pengambilan data massal.
</p>

<input
type="text"
id="username"
placeholder="Masukkan identitas..."
style="
width:100%;
margin-top:25px;
padding:16px;
border-radius:12px;
border:1px solid #334155;
background:#020617;
color:white;
outline:none;
"
/>

<button
class="gacor-btn"
style="
width:100%;
margin-top:20px;
"
onclick="handleLogin()"
>
Grant Access
</button>

</div>

</div>

<!-- DETAIL ENTRY -->

<div id="entryModal" class="modal">

<div class="modal-content">

<div
class="close-btn"
onclick="closeModal('entryModal')"
>
×
</div>

<h2
id="detailTitle"
style="
color:var(--accent);
margin-bottom:20px;
"
></h2>

<img
id="detailImage"
class="full-img"
src=""
>

<div
style="
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
margin-top:25px;
"
>

<div>
<small style="color:var(--muted)">PAIR</small><br>
<b id="detailPair"></b>
</div>

<div>
<small style="color:var(--muted)">POSITION</small><br>
<b id="detailType"></b>
</div>

<div>
<small style="color:var(--muted)">ENTRY</small><br>
<b id="detailEntry"></b>
</div>

<div>
<small style="color:var(--muted)">TAKE PROFIT</small><br>
<b id="detailTP"></b>
</div>

<div>
<small style="color:var(--muted)">STOP LOSS</small><br>
<b id="detailSL"></b>
</div>

<div>
<small style="color:var(--muted)">PNL</small><br>
<b id="detailPNL"></b>
</div>

</div>

<div
style="
margin-top:30px;
background:rgba(255,255,255,.03);
padding:25px;
border-radius:20px;
line-height:1.8;
color:var(--muted);
"
>

Entry ini digunakan untuk analisis market berdasarkan setup validasi, risk reward, dan psikologi trading.

</div>

</div>

</div>

<footer>
© 2026 Portofolio QA & Financial Analyst
</footer>

<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

<script>

/* PARTICLES */

particlesJS("particles-js",{

particles:{
number:{value:60},
color:{value:"#38bdf8"},
shape:{type:"circle"},
opacity:{value:.3},
size:{value:3},

line_linked:{
enable:true,
distance:150,
color:"#38bdf8",
opacity:.15,
width:1
},

move:{
enable:true,
speed:1.5
}

},

interactivity:{
events:{
onhover:{
enable:true,
mode:"grab"
},
onclick:{
enable:true,
mode:"push"
}
}
},

retina_detect:true

});

/* LOAD SKILL */

function loadSkill(){

const qa = document.getElementById("qa");
const js = document.getElementById("js");
const html = document.getElementById("html");

qa.style.width = "0%";
js.style.width = "0%";
html.style.width = "0%";

setTimeout(()=>{

qa.style.width = "95%";
js.style.width = "85%";
html.style.width = "90%";

},200);

}

loadSkill();

/* NAV */

window.addEventListener("scroll",()=>{

const nav = document.querySelector("nav");

if(window.scrollY > 50){

nav.style.background = "rgba(2,6,23,.95)";

}else{

nav.style.background = "rgba(2,6,23,.7)";

}

});

/* MODAL */

function openModalQA(){

document.getElementById("modalQA").style.display =
"block";

document.body.style.overflow = "hidden";

}

function openModalLogin(){

document.getElementById("loginModal").style.display =
"block";

document.body.style.overflow = "hidden";

}

function closeModal(id){

document.getElementById(id).style.display = "none";

document.body.style.overflow = "auto";

}

window.onclick = (e)=>{

if(e.target.className === "modal"){

e.target.style.display = "none";

document.body.style.overflow = "auto";

}

};

/* LOGIN */

async function handleLogin(){

const user =
document.getElementById("username").value || "GUEST";

closeModal("loginModal");

const section =
document.getElementById("productSection");

section.style.display = "block";

section.scrollIntoView({
behavior:"smooth"
});

document.getElementById("welcomeText").innerText =
`DATA BERHASIL DIURAI UNTUK: ${user.toUpperCase()}`;

await fetchProducts();

}

/* FETCH PRODUCT */

async function fetchProducts(){

const container =
document.getElementById("apiData");

container.innerHTML = `
<div style="
grid-column:1/-1;
text-align:center;
padding:60px 0;
">

<div class="loader"></div>

<p style="
margin-top:20px;
color:var(--accent);
font-weight:bold;
letter-spacing:2px;
">
MENGHUBUNGKAN KE SERVER...
</p>

</div>
`;

try{

let res = await fetch("get_journals.php");

let data = await res.json();

container.innerHTML = "";

data.forEach((item,index)=>{

let card = document.createElement("div");

card.className = "card fade-up";

card.style.animationDelay =
`${index * .1}s`;

card.onclick = () =>
openEntryModal(item);

card.innerHTML = `

<div style="
display:flex;
justify-content:space-between;
margin-bottom:15px;
">

<span style="
background:${
item.position_type === "BUY"
?
"rgba(34,197,94,.15)"
:
"rgba(239,68,68,.15)"
};

color:${
item.position_type === "BUY"
?
"#22c55e"
:
"#ef4444"
};

padding:6px 12px;
border-radius:999px;
font-size:.75rem;
font-weight:bold;
">
${item.position_type}
</span>

<b style="color:var(--accent)">
${item.pair_symbol}
</b>

</div>

<h3 style="
line-height:1.5;
margin-bottom:20px;
">
${item.title}
</h3>

<div style="
background:white;
padding:15px;
border-radius:20px;
">

<img
src="images/${item.image}"
style="
width:100%;
height:180px;
object-fit:cover;
border-radius:12px;
"
>

</div>

<div style="
margin-top:20px;
display:grid;
grid-template-columns:1fr 1fr;
gap:10px;
font-size:.85rem;
">

<div>
<span style="color:var(--muted)">ENTRY</span><br>
<b>${item.entry_price}</b>
</div>

<div>
<span style="color:var(--muted)">TP</span><br>
<b style="color:#22c55e">
${item.take_profit}
</b>
</div>

<div>
<span style="color:var(--muted)">SL</span><br>
<b style="color:#ef4444">
${item.stop_loss}
</b>
</div>

<div>
<span style="color:var(--muted)">RR</span><br>
<b>${item.risk_reward}</b>
</div>

</div>

<div style="
margin-top:20px;
padding-top:15px;
border-top:1px solid rgba(255,255,255,.08);
display:flex;
justify-content:space-between;
">

<b style="
color:${
item.result_trade === "WIN"
?
"#22c55e"
:
"#ef4444"
};
">
${item.result_trade}
</b>

<b style="
color:${
parseFloat(item.pnl) > 0
?
"#22c55e"
:
"#ef4444"
};
">
${item.pnl} USD
</b>

</div>

`;

container.appendChild(card);

});

}catch(err){

container.innerHTML = `
<div style="
grid-column:1/-1;
text-align:center;
padding:60px;
">

<h2 style="color:#ef4444;">
GAGAL MENGAMBIL DATA
</h2>

<p style="
margin-top:10px;
color:var(--muted);
">
Periksa koneksi database atau file get_journals.php
</p>

</div>
`;

}

}

/* ENTRY MODAL */

function openEntryModal(item){

document.getElementById("entryModal").style.display =
"block";

document.getElementById("detailTitle").innerText =
item.title;

document.getElementById("detailImage").src =
`images/${item.image}`;

document.getElementById("detailPair").innerText =
item.pair_symbol;

document.getElementById("detailType").innerText =
item.position_type;

document.getElementById("detailEntry").innerText =
item.entry_price;

document.getElementById("detailTP").innerText =
item.take_profit;

document.getElementById("detailSL").innerText =
item.stop_loss;

document.getElementById("detailPNL").innerText =
item.pnl + " USD";

}

</script>

</body>
</html>