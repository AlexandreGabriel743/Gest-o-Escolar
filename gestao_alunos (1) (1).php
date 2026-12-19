<?php
session_start();
$arq = __DIR__ . '/dados.json';
$ESCOLA = 'Instituto Estrela do Saber';
$TEL = '(11) 98765-4321'; $EMAIL = 'secretaria@estreladosaber.edu.br'; $HORARIO = 'Seg a Sex, 8h às 17h';

function ler($a){ return json_decode(@file_get_contents($a), true); }
function gravar($a,$d){ file_put_contents($a, json_encode($d, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE), LOCK_EX); }
function resp($ok,$msg,$st=200){
    http_response_code($st); header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>$ok,'msg'=>$msg], JSON_UNESCAPED_UNICODE); exit;
}
function notasPadrao(){ return [['Matemática',7.5,8.0,6.5,8.5],['Português',8.0,7.5,7.0,8.0],['Ciências',6.0,6.5,7.0,7.5],['História',8.5,8.0,9.0,8.5]]; }
function pagPadrao(){ return [['Mensalidade Outubro/2026',680,'2026-10-10','Pago'],['Mensalidade Novembro/2026',680,'2026-11-10','Pago'],['Mensalidade Dezembro/2026',680,'2026-12-10','Em aberto']]; }
function mediaDisc($n){ return round(($n[1]+$n[2]+$n[3]+$n[4])/4, 2); }
function situacao($m){ return $m>=7 ? 'Aprovado' : ($m>=5 ? 'Recuperação' : 'Reprovado'); }
function fmt($v){ return number_format($v,2,',','.'); }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function novoToken(){ return 'PCQR-' . bin2hex(random_bytes(16)); } // QR secreto e único, gerado uma única vez

if (!file_exists($arq)) {
    gravar($arq, ['usuarios'=>[
        'profrafael'=>['usuario'=>'ProfRafael','nome'=>'Prof. Rafael','senha'=>password_hash('senai',PASSWORD_DEFAULT),'papel'=>'professor','codigo'=>'PROF-0001'],
        'lucas'=>['usuario'=>'lucas','nome'=>'Lucas Almeida Souza','senha'=>password_hash('123456',PASSWORD_DEFAULT),'papel'=>'aluno','codigo'=>'ALU-2026-0001','notas'=>notasPadrao(),'pagamentos'=>pagPadrao()],
        'mariana'=>['usuario'=>'mariana','nome'=>'Mariana Oliveira Costa','senha'=>password_hash('123456',PASSWORD_DEFAULT),'papel'=>'aluno','codigo'=>'ALU-2026-0002',
            'notas'=>[['Algoritmos',9.0,9.5,9.0,10],['Física',6.0,5.5,6.5,6.0],['Inglês',8,8,7.5,8.5],['Química',4.5,5,5.5,6]],
            'pagamentos'=>[['Mensalidade Novembro/2026',790,'2026-11-02','Pago'],['Mensalidade Dezembro/2026',790,'2026-12-02','Atrasado']]],
    ]]);
}

// Garante que todo usuário (inclusive de dados.json antigo) tenha seu QR fixo
$db0 = ler($arq); $mud = false;
foreach ($db0['usuarios'] as $k0 => $u0) { if (empty($u0['qr'])) { $db0['usuarios'][$k0]['qr'] = novoToken(); $mud = true; } }
if ($mud) gravar($arq, $db0);

// ---------- ações ----------
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_GET['acao'])) {
    $in = json_decode(file_get_contents('php://input'), true) ?: [];
    $db = ler($arq);
    $user = trim($in['usuario'] ?? ''); $senha = (string)($in['senha'] ?? ''); $k = strtolower($user);
    $sk = $_SESSION['u'] ?? null; $su = $sk ? ($db['usuarios'][$sk] ?? null) : null;
    $staff = $su && $su['papel']==='professor';

    if ($_GET['acao']==='login') {
        if ($user==='' || $senha==='') resp(false,'Preencha usuário e senha.',400);
        if (!isset($db['usuarios'][$k])) resp(false,'❌ Este usuário não existe. Faça seu cadastro!',404);
        if (!password_verify($senha, $db['usuarios'][$k]['senha'])) resp(false,'❌ Senha incorreta. Tente novamente.',401);
        $_SESSION['u'] = $k; resp(true,'Login realizado!');
    }
    if ($_GET['acao']==='login_qr') {
        $cod = trim((string)($in['codigo'] ?? ''));
        if ($cod==='') resp(false,'Nenhum QR Code lido.',400);
        foreach ($db['usuarios'] as $key => $u) {
            if (!empty($u['qr']) && hash_equals($u['qr'], $cod)) { $_SESSION['u'] = $key; resp(true,'QR Code reconhecido! Bem-vindo(a), '.$u['nome'].'.'); }
        }
        usleep(400000);
        resp(false,'❌ QR Code inválido. Use somente o QR Code fornecido por este site na sua conta.',401);
    }
    if ($_GET['acao']==='cadastro') {
        $nome = trim($in['nome'] ?? '');
        if ($nome==='' || $user==='' || strlen($senha)<4) resp(false,'Preencha nome, usuário e senha (mín. 4 caracteres).',400);
        if (!preg_match('/^[a-zA-Z0-9._-]+$/',$user)) resp(false,'Usuário só pode ter letras, números, ponto, _ e -.',400);
        if (isset($db['usuarios'][$k])) resp(false,'Esse usuário já existe. Escolha outro.',409);
        $db['usuarios'][$k] = ['usuario'=>$user,'nome'=>$nome,'senha'=>password_hash($senha,PASSWORD_DEFAULT),'papel'=>'aluno',
            'qr'=>novoToken(),'codigo'=>sprintf('ALU-2026-%04d',count($db['usuarios'])),'notas'=>notasPadrao(),'pagamentos'=>pagPadrao()];
        gravar($arq,$db); $_SESSION['u']=$k; resp(true,'Cadastro concluído!');
    }
    if ($_GET['acao']==='sair') { session_destroy(); resp(true,'Saiu.'); }

    // ----- Secretaria financeira (só professor/secretaria) -----
    if ($_GET['acao']==='status') {
        if (!$staff) resp(false,'Apenas a secretaria pode alterar pagamentos.',403);
        $a = strtolower($in['aluno'] ?? ''); $i = (int)($in['i'] ?? -1); $s = $in['status'] ?? '';
        if (!in_array($s,['Pago','Em aberto','Atrasado'],true) || !isset($db['usuarios'][$a]['pagamentos'][$i])) resp(false,'Dados inválidos.',400);
        $db['usuarios'][$a]['pagamentos'][$i][3] = $s; gravar($arq,$db); resp(true,'Status atualizado.');
    }
    if ($_GET['acao']==='cobranca') {
        if (!$staff) resp(false,'Apenas a secretaria pode lançar cobranças.',403);
        $a = strtolower($in['aluno'] ?? ''); $d = trim($in['descricao'] ?? ''); $v = (float)($in['valor'] ?? 0); $ven = $in['venc'] ?? '';
        if (!isset($db['usuarios'][$a]['pagamentos']) || $d==='' || $v<=0 || !strtotime($ven)) resp(false,'Preencha aluno, descrição, valor e vencimento.',400);
        $db['usuarios'][$a]['pagamentos'][] = [$d, round($v,2), $ven, 'Em aberto']; gravar($arq,$db); resp(true,'Cobrança lançada.');
    }
    resp(false,'Ação inválida.',400);
}

$db = ler($arq);
$me = isset($_SESSION['u']) ? ($db['usuarios'][$_SESSION['u']] ?? null) : null;
$staff = $me && $me['papel']==='professor';
$alunos = [];
if ($me) foreach ($db['usuarios'] as $u) if (($u['papel'] ?? '')==='aluno' && ($staff || $u['usuario']===$me['usuario'])) $alunos[] = $u;
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($ESCOLA) ?></title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<style>
*{box-sizing:border-box}body{margin:0;font-family:system-ui,Arial,sans-serif;color:#fff}
.lime{background:#8be04e;color:#10240a;border:0;border-radius:999px;padding:12px 26px;font-weight:700;cursor:pointer;font-size:14px}
.lime:hover{filter:brightness(1.08)}
input,select{width:100%;padding:10px;margin:6px 0 12px;border-radius:10px;border:1px solid #64748b;background:#0b1229;color:#fff}
#msg{margin-top:10px;padding:10px;border-radius:10px;display:none;font-weight:700}
#msg.erro{background:#be123c;display:block}#msg.certo{background:#059669;display:block}

/* ===== PRIMEIRA INTERFACE ===== */
.hero{min-height:100vh;position:relative;overflow:hidden;display:flex;flex-direction:column;
 background:
  radial-gradient(ellipse 60% 30% at 70% 14%,rgba(236,150,190,.55),transparent 70%),
  radial-gradient(ellipse 90% 40% at 55% 30%,rgba(120,150,230,.35),transparent 70%),
  radial-gradient(1.5px 1.5px at 8% 20%,#fff,transparent),radial-gradient(1.5px 1.5px at 18% 55%,#fff,transparent),
  radial-gradient(1px 1px at 27% 12%,#fff,transparent),radial-gradient(1.5px 1.5px at 38% 38%,#cfe3ff,transparent),
  radial-gradient(1px 1px at 47% 22%,#fff,transparent),radial-gradient(1.5px 1.5px at 58% 8%,#fff,transparent),
  radial-gradient(1px 1px at 66% 44%,#fff,transparent),radial-gradient(1.5px 1.5px at 77% 28%,#fff,transparent),
  radial-gradient(1px 1px at 88% 12%,#fff,transparent),radial-gradient(1.5px 1.5px at 93% 50%,#fff,transparent),
  radial-gradient(1px 1px at 33% 62%,#fff,transparent),radial-gradient(1px 1px at 72% 66%,#fff,transparent),
  linear-gradient(180deg,#050a1c 0%,#0d1a40 50%,#1a2a5a 85%,#22346b 100%)}
.hero svg{position:absolute;left:0;bottom:0;width:100%;height:55%;pointer-events:none}
nav{position:relative;z-index:2;display:flex;align-items:center;gap:26px;padding:22px 5%;flex-wrap:wrap}
.logo{display:flex;align-items:center;gap:10px;font-weight:800;font-size:22px;margin-right:auto}
.logo i{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#facc15,#8be04e,#22d3ee);display:inline-block}
nav a{color:#e2e8f0;text-decoration:none;font-size:13px;font-weight:600;cursor:pointer}nav a:hover{color:#8be04e}
.lang{background:#fff;color:#0f172a;border-radius:999px;padding:9px 18px;font-size:12px;font-weight:700}
.conteudo{position:relative;z-index:2;flex:1;display:flex;align-items:center;justify-content:space-between;gap:40px;padding:0 5% 80px;flex-wrap:wrap}
.conteudo h1{font-size:clamp(30px,4.6vw,52px);font-weight:500;line-height:1.15;max-width:520px;margin:0}
.dir{max-width:430px}.dir p{font-size:14px;line-height:1.6;color:#cbd5e1;margin:0 0 20px}
.infos{position:relative;z-index:2;background:#060c20;padding:40px 5%}
.grade{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px;max-width:1000px;margin:auto}
.grade div{background:#101b3d;border:1px solid rgba(255,255,255,.15);border-radius:16px;padding:18px}
.grade h3{margin:0 0 8px;color:#8be04e}.grade p{margin:0;font-size:14px;color:#cbd5e1;line-height:1.5}
/* janela login */
.fundo{position:fixed;inset:0;background:rgba(0,0,0,.7);display:none;align-items:center;justify-content:center;z-index:10;padding:16px}
.fundo.on{display:flex}.janela{background:#0f172a;border:1px solid rgba(255,255,255,.25);border-radius:18px;padding:22px;width:100%;max-width:400px}
.tabs{display:flex;gap:8px;margin-bottom:14px}.tabs button{flex:1;padding:9px;border:0;border-radius:10px;background:#1e3a8a;color:#fff;font-weight:700;cursor:pointer}
.tabs button.on{background:#10b981}.painel{display:none}.painel.on{display:block}

/* ===== DENTRO DO SITE ===== */
.dentro{background:linear-gradient(135deg,#0f172a,#1d4ed8,#0d9488);min-height:100vh;padding:16px}
.box{max-width:960px;margin:auto}.card{background:rgba(15,23,42,.8);border:1px solid rgba(255,255,255,.25);border-radius:16px;padding:18px;margin-bottom:16px}
button.az,.tabsd button{padding:10px 16px;border:0;border-radius:10px;background:#2563eb;color:#fff;font-weight:700;cursor:pointer}
.tabsd{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}.tabsd button.on{background:#10b981}
.verm{background:#e11d48!important}.peq{padding:5px 10px!important;font-size:12px}
table{width:100%;border-collapse:collapse}th,td{padding:8px;border-bottom:1px solid rgba(255,255,255,.15);text-align:left;font-size:14px}th{background:#1e3a8a}
.ok{color:#4ade80}.rec{color:#fbbf24}.ruim{color:#fb7185}.rolar{overflow-x:auto}
#qr{background:#fff;display:inline-block;padding:12px;border-radius:12px;margin:10px 0}
</style></head><body>

<?php if (!$me): ?>
<!-- ================= PRIMEIRA INTERFACE ================= -->
<section class="hero">
  <svg viewBox="0 0 1200 400" preserveAspectRatio="none">
    <path d="M0 400V260L120 200 230 270 360 190 520 300 700 230 860 310 980 150 1100 90 1200 160V400Z" fill="#0b1433" opacity=".85"/>
    <path d="M0 400V320L160 270 300 330 480 280 640 345 820 300 960 230 1080 160 1200 210V400Z" fill="#050a1c"/>
    <g fill="#02050f"><circle cx="1085" cy="82" r="6"/><path d="M1078 90h14l3 22-5 2-2 18h-4l-1-16-2 16h-4l-2-18-5-2z"/><path d="M1096 92l12-6 2 3-10 8z"/></g>
  </svg>

  <nav>
    <div class="logo"><i></i><?= h($ESCOLA) ?></div>
    <a href="#infos">Notas</a><a href="#infos">Financeiro</a><a href="#infos">Secretaria</a><a href="#infos">Peça Ajuda</a>
    <button class="lime" onclick="abrir()">Login / Cadastrar</button>
    <span class="lang">🇧🇷 Português</span>
  </nav>

  <div class="conteudo">
    <h1>Somos o elo vital entre a sua família e a escola.</h1>
    <div class="dir">
      <p>Acompanhe as notas de todos os bimestres, o financeiro com a nossa secretaria e tudo sobre o aluno em um só lugar. Faça login ou cadastre-se para entrar.</p>
      <button class="lime" onclick="abrir()">Entrar no portal</button>
    </div>
  </div>
</section>

<section class="infos" id="infos"><div class="grade">
  <div><h3>📊 Notas</h3><p>Médias por disciplina e por bimestre, com a situação do aluno.</p></div>
  <div><h3>💳 Financeiro</h3><p>Mensalidades, vencimentos e status de pagamento, com apoio da secretaria financeira.</p></div>
  <div><h3>🏢 Secretaria</h3><p><?= h($HORARIO) ?><br><?= h($EMAIL) ?></p></div>
  <div><h3>💬 Peça Ajuda</h3><p>Fale conosco: <strong><?= h($TEL) ?></strong></p></div>
</div></section>

<div class="fundo" id="fundo" onclick="if(event.target===this)fechar()"><div class="janela">
  <div class="tabs"><button id="tL" class="on" onclick="aba('L')">🔑 Login</button><button id="tC" onclick="aba('C')">📝 Cadastrar</button><button id="tQ" onclick="aba('Q')">📱 QR Code</button></div>
  <div id="pL" class="painel on">
    <label>Usuário</label><input id="lu" placeholder="Seu usuário">
    <label>Senha</label><input id="ls" type="password" placeholder="Sua senha">
    <button class="lime" onclick="enviar('login',{usuario:lu.value,senha:ls.value})">Entrar</button>
  </div>
  <div id="pC" class="painel">
    <label>Nome completo</label><input id="cn"><label>Usuário</label><input id="cu"><label>Senha</label><input id="cs" type="password">
    <button class="lime" onclick="enviar('cadastro',{nome:cn.value,usuario:cu.value,senha:cs.value})">Cadastrar e entrar</button>
  </div>
  <div id="pQ" class="painel">
    <p style="font-size:13px;color:#cbd5e1;margin-top:0">Entre sem senha usando o QR Code que o site deu para a sua conta (aba "Meu QR Code").</p>
    <div id="leitor" style="width:100%;border-radius:12px;overflow:hidden"></div>
    <label style="display:block;margin-top:10px">Ou envie a imagem do QR Code baixado</label>
    <input type="file" accept="image/*" onchange="lerArquivo(this)">
  </div>
  <div id="msg"></div>
</div></div>
<script>
function abrir(){document.getElementById('fundo').classList.add('on')}
function fechar(){document.getElementById('fundo').classList.remove('on');pararCam()}
function aba(x){['L','C','Q'].forEach(i=>{document.getElementById('p'+i).classList.toggle('on',i===x);document.getElementById('t'+i).classList.toggle('on',i===x)});
  if(x==='Q')iniciarCam();else pararCam()}
function mostrar(t,ok){const m=document.getElementById('msg');m.textContent=t;m.className=ok?'certo':'erro'}
async function enviar(acao,dados){
  try{const r=await fetch('?acao='+acao,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(dados)});
    const j=await r.json();mostrar(j.msg,j.ok);if(j.ok)setTimeout(()=>location.reload(),500);else if(acao==='login_qr'&&document.getElementById('pQ').classList.contains('on'))setTimeout(iniciarCam,1500);
  }catch(e){mostrar('❌ Erro de conexão.',false)}
}
let leitor=null,camAtiva=false;
async function iniciarCam(){
  if(camAtiva)return;
  try{
    leitor=leitor||new Html5Qrcode('leitor');
    await leitor.start({facingMode:'environment'},{fps:10,qrbox:200},cod=>{pararCam();enviar('login_qr',{codigo:cod})},()=>{});
    camAtiva=true;
  }catch(e){mostrar('Não foi possível abrir a câmera (precisa de https ou localhost). Envie a imagem do QR.',false)}
}
async function pararCam(){if(!camAtiva)return;try{await leitor.stop()}catch(e){}camAtiva=false}
async function lerArquivo(inp){
  const f=inp.files[0];if(!f)return;
  await pararCam();
  try{leitor=leitor||new Html5Qrcode('leitor');const cod=await leitor.scanFile(f,false);enviar('login_qr',{codigo:cod})}
  catch(e){mostrar('❌ Não consegui ler esse QR Code. Envie a imagem original baixada do site.',false)}
  inp.value='';
}
</script>

<?php else: ?>
<!-- ================= DENTRO DO SITE ================= -->
<div class="dentro"><div class="box">
<div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
  <div><strong><?= h($ESCOLA) ?></strong><br>Olá, <?= h($me['nome']) ?> <small>(<?= $staff?'Professor / Secretaria':'Aluno' ?>)</small></div>
  <button class="az verm" onclick="fetch('?acao=sair',{method:'POST'}).then(()=>location.reload())">Sair</button>
</div>

<div class="tabsd">
  <button class="on" id="tn" onclick="ir('n')">📊 Notas</button>
  <button id="tf" onclick="ir('f')">💳 Financeiro</button>
  <button id="tq" onclick="ir('q')">📱 Meu QR Code</button>
</div>

<!-- NOTAS -->
<div id="pn" class="painel on">
<?php foreach ($alunos as $a): $meds=array_map('mediaDisc',$a['notas']); $geral=round(array_sum($meds)/count($meds),2); ?>
  <div class="card"><h3><?= h($a['nome']) ?> — Média geral: <?= fmt($geral) ?> (<?= situacao($geral) ?>)</h3>
  <div class="rolar"><table><tr><th>Disciplina</th><th>1º Bim</th><th>2º Bim</th><th>3º Bim</th><th>4º Bim</th><th>Média</th><th>Situação</th></tr>
  <?php foreach ($a['notas'] as $n): $m=mediaDisc($n); $s=situacao($m); $c=$s==='Aprovado'?'ok':($s==='Recuperação'?'rec':'ruim'); ?>
    <tr><td><?= h($n[0]) ?></td><td><?= fmt($n[1]) ?></td><td><?= fmt($n[2]) ?></td><td><?= fmt($n[3]) ?></td><td><?= fmt($n[4]) ?></td><td><strong><?= fmt($m) ?></strong></td><td class="<?= $c ?>"><?= $s ?></td></tr>
  <?php endforeach; ?></table></div></div>
<?php endforeach; ?>
</div>

<!-- FINANCEIRO + SECRETARIA FINANCEIRA -->
<div id="pf" class="painel">
  <div class="card" style="background:linear-gradient(135deg,rgba(13,148,136,.85),rgba(15,23,42,.85))">
    <h3>🏢 Secretaria Financeira</h3>
    <p style="margin:4px 0">📞 <?= h($TEL) ?> &nbsp; ✉️ <?= h($EMAIL) ?><br>🕗 <?= h($HORARIO) ?></p>
    <small>Dúvidas sobre boletos, segunda via, acordos ou comprovantes? Fale com a secretaria.</small>
  </div>

<?php if ($staff): ?>
  <div class="card"><h3>➕ Lançar cobrança (secretaria)</h3>
    <select id="ca"><?php foreach($alunos as $a): ?><option value="<?= h($a['usuario']) ?>"><?= h($a['nome']) ?></option><?php endforeach; ?></select>
    <input id="cd" placeholder="Descrição (ex.: Mensalidade Janeiro/2027)">
    <input id="cv" type="number" step="0.01" placeholder="Valor (R$)">
    <input id="cven" type="date">
    <button class="az" onclick="acao('cobranca',{aluno:ca.value,descricao:cd.value,valor:cv.value,venc:cven.value})">Lançar</button>
  </div>
<?php endif; ?>

<?php foreach ($alunos as $a): $pago=0;$pend=0; foreach($a['pagamentos'] as $p){ if($p[3]==='Pago')$pago+=$p[1]; else $pend+=$p[1]; } ?>
  <div class="card"><h3><?= h($a['nome']) ?> — Pago: R$ <?= fmt($pago) ?> | Pendente: R$ <?= fmt($pend) ?></h3>
  <div class="rolar"><table><tr><th>Descrição</th><th>Vencimento</th><th>Valor</th><th>Status</th><?= $staff?'<th>Secretaria</th>':'' ?></tr>
  <?php foreach ($a['pagamentos'] as $i=>$p): $c=$p[3]==='Pago'?'ok':($p[3]==='Atrasado'?'ruim':'rec'); ?>
    <tr><td><?= h($p[0]) ?></td><td><?= h(date('d/m/Y',strtotime($p[2]))) ?></td><td>R$ <?= fmt($p[1]) ?></td><td class="<?= $c ?>"><strong><?= h($p[3]) ?></strong></td>
    <?php if ($staff): ?><td><button class="az peq" onclick="acao('status',{aluno:'<?= h(strtolower($a['usuario'])) ?>',i:<?= $i ?>,status:'<?= $p[3]==='Pago'?'Em aberto':'Pago' ?>'})"><?= $p[3]==='Pago'?'Reabrir':'Marcar pago' ?></button></td><?php endif; ?></tr>
  <?php endforeach; ?></table></div></div>
<?php endforeach; ?>
</div>

<!-- QR CODE (só dentro do site) -->
<div id="pq" class="painel"><div class="card" style="text-align:center">
  <h3>Seu QR Code de acesso</h3><div id="qr"></div>
  <p>Código: <strong><?= h($me['codigo']) ?></strong></p>
  <small>Este QR Code é só seu e <strong>não muda</strong>, mesmo depois de sair e entrar de novo. Ele permite entrar sem senha — não compartilhe.</small><br><br>
  <button class="az" onclick="baixar()">⬇ Baixar QR Code (PNG)</button>
</div></div>
</div></div>

<script>
function ir(x){['n','f','q'].forEach(i=>{document.getElementById('p'+i).classList.toggle('on',i===x);document.getElementById('t'+i).classList.toggle('on',i===x)})}
async function acao(a,d){
  const r=await fetch('?acao='+a,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(d)});
  const j=await r.json(); if(j.ok){sessionStorage.setItem('aba','f');location.reload()} else alert(j.msg);
}
const CODIGO=<?= json_encode($me['codigo']) ?>;
const TOKEN_QR=<?= json_encode($me['qr']) ?>;
new QRCode(document.getElementById('qr'),{text:TOKEN_QR,width:200,height:200,correctLevel:QRCode.CorrectLevel.M});
function baixar(){
  const c=document.querySelector('#qr canvas'),i=document.querySelector('#qr img');
  const a=document.createElement('a');a.href=c?c.toDataURL('image/png'):i.src;a.download='QR_'+CODIGO+'.png';a.click();
}
if(sessionStorage.getItem('aba')){ir(sessionStorage.getItem('aba'));sessionStorage.removeItem('aba')}
</script>
<?php endif; ?>
</body></html>
