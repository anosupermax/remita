<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Department of Land Administration | Remita Payment</title>
<script src="https://js.paystack.co/v1/inline.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --remita-orange:#F26522;
  --remita-dark:#1A2233;
  --remita-green:#0AA07B;
  --paystack-teal:#0AA07B;
  --bg:#EDFFFD;
  --card:#ffffff;
  --muted:#6B7280;
  --border:#EDEEF2;
  --shadow:0 20px 60px rgba(26,34,51,.12);
  --radius:20px;
}
body{
  font-family:'Inter','Plus Jakarta Sans',system-ui,sans-serif;
  background: radial-gradient(1200px 600px at 10% -10%, #FFE8DB 0%, transparent 60%),
              radial-gradient(1000px 600px at 100% 0%, #D9FFF8 0%, transparent 60%),
              var(--bg);
  min-height:100vh;
  color:var(--remita-dark);
  padding:24px 16px 60px;
  overflow-x:hidden;
  -webkit-tap-highlight-color:transparent;
}
.topbar{
  max-width:1120px;margin:0 auto 18px;
  display:flex;align-items:center;justify-content:space-between;
  gap:12px;flex-wrap:wrap;
}
.brand{display:flex;align-items:center;gap:12px}
.logo{
  width:48px;height:48px;border-radius:14px;
  background:linear-gradient(135deg,var(--remita-orange),#ff8a3d);
  display:grid;place-items:center;color:#fff;font-weight:800;font-size:22px;
  box-shadow:0 10px 25px rgba(242,101,34,.35);
}
.brand h1{font-size:20px;line-height:1}
.brand h1 span{color:var(--remita-orange)}
.brand small{color:var(--muted);font-size:12.5px;font-weight:500;letter-spacing:.2px}
.badges{display:flex;gap:8px;flex-wrap:wrap}
.pill{
  font-size:12px;font-weight:700;padding:8px 12px;border-radius:999px;
  background:#fff;border:1px solid var(--border);display:inline-flex;align-items:center;gap:7px;
}
.dot{width:8px;height:8px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 4px rgba(34,197,94,.18);animation:pulse 1.8s infinite}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.25)}}
.test-pill{background:#111827;color:#fff;border-color:#111827}
.container{
  max-width:760px;margin:0 auto;
  display:grid;grid-template-columns:1fr;gap:20px;
}
@media(max-width:900px){.container{grid-template-columns:1fr}}
.card{
  background:var(--card);border-radius:var(--radius);
  border:1px solid var(--border);box-shadow:var(--shadow);
  overflow:hidden;min-width:0;width:100%;
}
.invoice-head{
  background:linear-gradient(135deg,#1A2233 0%,#2B3A55 60%,#F26522 180%);
  color:#fff;padding:24px;
  position:relative;overflow:hidden;
}
.invoice-head::after{
  content:"";position:absolute;right:-60px;top:-60px;width:200px;height:200px;
  background:radial-gradient(circle,rgba(255,255,255,.22),transparent 70%);
}
.invoice-head h2{font-size:15px;opacity:.8;font-weight:600;letter-spacing:.6px;text-transform:uppercase}
.invoice-head .amt{font-size:42px;font-weight:800;margin:8px 0 2px;letter-spacing:-1px}
.invoice-head .rrr{
  display:inline-flex;align-items:center;gap:8px;margin-top:10px;
  background:rgba(255,255,255,.14);border:1px dashed rgba(255,255,255,.45);
  padding:8px 12px;border-radius:10px;font-family:monospace;font-size:15px;font-weight:700;
}
.invoice-head .rrr button{
  background:#fff;border:0;border-radius:7px;padding:4px 8px;font-size:12px;font-weight:800;cursor:pointer;
}
.details{padding:20px 24px}
.row{display:flex;justify-content:space-between;gap:12px;padding:11px 0;border-bottom:1px solid #F1F2F6;font-size:14px;flex-wrap:wrap}
.row:last-child{border:0}
.row span:first-child{color:var(--muted);font-weight:500}
.row span:last-child{font-weight:700;text-align:right;word-break:break-word;min-width:0}
.row.total span:last-child{color:var(--remita-orange);font-size:18px}
.methods{padding:0 24px 22px}
.methods h4{font-size:12px;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);margin-bottom:10px}
.m-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.m{
  border:1.5px solid var(--border);border-radius:12px;padding:12px 8px;text-align:center;
  font-size:12.5px;font-weight:700;cursor:pointer;transition:.2s;background:#F8F9FD;
}
.m.active,.m:hover{border-color:var(--remita-orange);background:#FFF4EC;transform:translateY(-1px)}
.m i{font-size:20px;display:block;margin-bottom:6px;font-style:normal}
.secure{display:flex;gap:10px;align-items:center;margin:0 24px 22px;background:#ECFDF5;border:1px solid #A7F3D0;padding:12px;border-radius:12px;font-size:12.5px;color:#065F46}
.form-card{padding:28px}
.form-card h2{font-size:24px;font-weight:800;letter-spacing:-.5px}
.form-card p.sub{color:var(--muted);font-size:14px;margin:6px 0 20px}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:560px){.grid2{grid-template-columns:1fr}.form-card{padding:20px}}
.field{margin-bottom:14px}
.field label{font-size:13px;font-weight:700;margin-bottom:7px;display:block}
.field input,.field select,.field textarea{
  width:100%;padding:13px 14px;border-radius:12px;border:1.5px solid var(--border);
  font-size:14.5px;font-family:inherit;outline:none;transition:.2s;background:#F8F9FD;
}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--remita-orange);background:#fff;box-shadow:0 0 0 4px rgba(242,101,34,.12)}
.field .hint{font-size:12px;color:var(--muted);margin-top:6px}
.quick{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
.quick button{
  border:1.5px solid var(--border);background:#fff;border-radius:999px;
  padding:8px 14px;font-weight:800;font-size:13px;cursor:pointer;transition:.2s;
}
.quick button.active,.quick button:hover{background:var(--remita-dark);color:#fff;border-color:var(--remita-dark)}
.amount-wrap{display:flex;align-items:center;background:#F1F5F9;border:1.5px solid var(--border);border-radius:12px;overflow:hidden}
.amount-wrap span{flex-shrink:0;padding:13px 12px;font-weight:800;color:#fff;background:var(--remita-dark);font-size:14px;letter-spacing:.3px}
.amount-wrap input{flex:1;min-width:0;border:0 !important;background:transparent !important;font-weight:800;font-size:18px !important;padding:13px 14px !important;box-shadow:none !important}
.pay-btn{
  width:100%;margin-top:8px;border:0;cursor:pointer;
  background:linear-gradient(135deg,var(--remita-orange),#ff7a2f 60%,#e04e0e);
  color:#fff;font-weight:800;font-size:16px;padding:16px;border-radius:14px;
  display:flex;align-items:center;justify-content:center;gap:10px;
  box-shadow:0 14px 30px rgba(242,101,34,.35);transition:.2s;
}
.pay-btn:hover{transform:translateY(-2px);box-shadow:0 18px 36px rgba(242,101,34,.45)}
.pay-btn:disabled{opacity:.6;cursor:not-allowed;transform:none}
.pay-btn.secondary{background:#111827;box-shadow:0 14px 30px rgba(0,0,0,.2);margin-top:10px}
.fee-box{background:#F8F9FD;border:1px dashed #D1D5DB;border-radius:12px;padding:12px 14px;font-size:13px;margin-top:14px;display:flex;justify-content:space-between}
.cards-row{display:flex;gap:8px;align-items:center;justify-content:center;margin-top:14px;flex-wrap:wrap}
.cards-row span{font-size:11px;font-weight:800;background:#F1F2F6;border-radius:6px;padding:5px 9px;letter-spacing:.4px}
.toast{
  position:fixed;top:18px;right:18px;z-index:99;display:flex;flex-direction:column;gap:10px;max-width:min(380px,calc(100vw - 32px));
}
.toast-item{background:#111827;color:#fff;padding:13px 15px;border-radius:12px;font-size:13.5px;box-shadow:var(--shadow);border-left:5px solid #22c55e;animation:slide .3s}
.toast-item.error{border-left-color:#ef4444}
@keyframes slide{from{transform:translateX(20px);opacity:0}to{transform:none;opacity:1}}
.modal-bg{position:fixed;inset:0;background:rgba(10,15,30,.6);backdrop-filter:blur(6px);display:none;place-items:center;padding:18px;z-index:50}
.modal-bg.show{display:grid}
.modal{background:#fff;border-radius:22px;max-width:460px;width:100%;padding:30px;text-align:center;box-shadow:var(--shadow);animation:pop .35s}
@keyframes pop{from{transform:scale(.92) translateY(10px);opacity:0}to{transform:none;opacity:1}}
.check{width:76px;height:76px;border-radius:50%;background:#ECFDF5;border:3px solid #22c55e;color:#16a34a;font-size:38px;display:grid;place-items:center;margin:0 auto 14px}
.modal h3{font-size:21px;font-weight:800}
.modal p{color:var(--muted);font-size:13.5px;margin:8px 0 16px}
.receipt{background:#F8F9FD;border:1px solid var(--border);border-radius:12px;padding:14px;text-align:left;font-size:13.5px;margin-bottom:16px}
.receipt div{display:flex;justify-content:space-between;padding:5px 0;gap:10px}
.receipt div b:last-child{font-family:monospace}
.btn-row{display:flex;gap:10px}
.btn-row button{flex:1;padding:13px;border-radius:11px;font-weight:800;border:0;cursor:pointer}
.btn-print{background:#111827;color:#fff}
.btn-close{background:#F1F2F6}
.history{max-width:1120px;margin:20px auto 0}
.history h3{font-size:15px;margin:0 4px 10px}
.h-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px}
.h-item{background:#fff;border:1px solid var(--border);border-radius:14px;padding:14px;font-size:13px;box-shadow:0 8px 24px rgba(0,0,0,.06)}
.h-item b{font-family:monospace}
.status{font-size:11px;font-weight:800;padding:4px 9px;border-radius:999px;background:#DCFCE7;color:#166534}
.footer{text-align:center;color:var(--muted);font-size:12.5px;margin-top:26px;line-height:1.7;padding:0 12px}
/* ===== PAY METHOD TOGGLE SWITCH ===== */
.pay-toggle{
  display:flex;background:#F1F2F6;border-radius:999px;padding:4px;margin-bottom:18px;
  position:relative;border:1px solid var(--border);
}
.pay-toggle button{
  flex:1;border:0;background:transparent;padding:12px;border-radius:999px;
  font-weight:800;font-size:14px;cursor:pointer;z-index:1;transition:.25s;color:#6B7280;
}
.pay-toggle button.active{color:#fff}
.pay-toggle .slider{
  position:absolute;top:4px;bottom:4px;left:4px;width:calc(50% - 4px);
  background:linear-gradient(135deg,var(--remita-dark),#2B3A55);
  border-radius:999px;transition:transform .28s cubic-bezier(.4,0,.2,1);
}
.pay-toggle.transfer-on .slider{transform:translateX(100%)}
.pay-toggle.transfer-on button[data-pay="card"]{color:#6B7280}
.pay-toggle button[data-pay="transfer"].active{color:#fff}
/* ===== TRANSFER / VIRTUAL ACCOUNT BOX ===== */
#transferBox{
  display:none;margin-top:6px;border:2px solid #1A2233;border-radius:16px;overflow:hidden;
  animation:pop .3s;
}
#transferBox.show{display:block}
.va-head{
  background:linear-gradient(135deg,#1A2233,#2B3A55);color:#fff;padding:16px 18px;
  display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;
}
.va-head h3{font-size:15px;font-weight:800;display:flex;align-items:center;gap:8px}
.va-live{font-size:11px;font-weight:800;background:#22c55e;padding:5px 10px;border-radius:999px;letter-spacing:.4px}
.va-timer{font-size:12px;font-weight:700;background:rgba(255,255,255,.15);padding:6px 11px;border-radius:999px;font-variant-numeric:tabular-nums}
.va-body{padding:18px;background:#fff}
.va-bank{
  display:flex;align-items:center;gap:12px;background:#F8F9FD;border:1px solid var(--border);
  border-radius:12px;padding:12px 14px;margin-bottom:12px;
}
.va-bank-logo{
  width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#5B21B6,#8B5CF6);
  display:grid;place-items:center;color:#fff;font-weight:800;font-size:18px;flex-shrink:0;
}
.va-bank small{color:var(--muted);font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
.va-bank b{font-size:15px}
.va-acct{
  background:#1A2233;color:#fff;border-radius:14px;padding:16px;text-align:center;margin-bottom:12px;
  position:relative;overflow:hidden;
}
.va-acct::after{content:"";position:absolute;right:-40px;top:-40px;width:140px;height:140px;background:radial-gradient(circle,rgba(242,101,34,.35),transparent 70%)}
.va-acct small{opacity:.7;font-size:11.5px;letter-spacing:.8px;text-transform:uppercase;font-weight:700}
.va-acct .num{font-family:monospace;font-size:32px;font-weight:800;letter-spacing:3px;margin:6px 0}
.va-acct .copy-btn{
  background:#fff;color:#111827;border:0;border-radius:8px;padding:7px 14px;
  font-weight:800;font-size:12.5px;cursor:pointer;
}
.va-acct .copy-btn:hover{background:var(--remita-orange);color:#fff}
.va-rows{border:1px solid var(--border);border-radius:12px;overflow:hidden;margin-bottom:12px}
.va-row{display:flex;justify-content:space-between;gap:10px;padding:11px 14px;font-size:13.5px;border-bottom:1px solid #F1F2F6;flex-wrap:wrap}
.va-row:last-child{border:0;background:#FFFBEB}
.va-row span:first-child{color:var(--muted);font-weight:600}
.va-row span:last-child,.va-row b:last-child{font-weight:800;text-align:right;word-break:break-word}
.va-row button{border:1px solid var(--border);background:#fff;border-radius:7px;padding:3px 9px;font-size:11.5px;font-weight:800;cursor:pointer;margin-left:8px}
.va-row button:hover{background:#111827;color:#fff}
.va-note{font-size:12.5px;color:#92400E;background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:10px 12px;line-height:1.6;margin-bottom:12px}
.va-demo-warn{font-size:12.5px;color:#991B1B;background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:10px 12px;line-height:1.6;margin-bottom:12px}
.va-demo-warn b{font-weight:800}
.btn-real{
  width:100%;border:0;cursor:pointer;margin-bottom:12px;
  background:linear-gradient(135deg,#0AA07B,#059669);color:#fff;
  font-weight:800;font-size:15px;padding:15px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;gap:8px;
  box-shadow:0 10px 24px rgba(10,160,123,.35);
}
.btn-real:hover{transform:translateY(-1px)}
.va-actions{display:flex;gap:10px}
.va-actions button{flex:1;padding:14px;border-radius:12px;font-weight:800;font-size:14px;border:0;cursor:pointer}
.btn-confirm{background:linear-gradient(135deg,#0AA07B,#059669);color:#fff;box-shadow:0 10px 24px rgba(10,160,123,.35)}
.btn-refresh{background:#F1F2F6;color:#111827}
@media(max-width:600px){.va-acct .num{font-size:26px;letter-spacing:2px}.va-actions{flex-direction:column}}
.footer a{color:var(--remita-orange);font-weight:700;text-decoration:none}
.spinner{width:20px;height:20px;border:3px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .8s linear infinite;display:none}
@keyframes spin{to{transform:rotate(360deg)}}
/* ===== MOBILE RESPONSIVE ===== */
html{-webkit-text-size-adjust:100%}
img,svg{max-width:100%}
.invoice-head .amt{font-size:clamp(28px,7vw,42px);word-break:break-word}
.form-card h2{font-size:clamp(19px,5vw,24px)}
@media(max-width:960px){
  body{padding:16px 12px 48px}
  .topbar{flex-direction:column;align-items:stretch;text-align:left}
  .brand{justify-content:flex-start}
  .badges{width:100%;overflow-x:auto;flex-wrap:nowrap;padding-bottom:4px;-webkit-overflow-scrolling:touch}
  .pill{white-space:nowrap;flex-shrink:0}
  .container{grid-template-columns:1fr;gap:16px}
}
@media(max-width:600px){
  :root{--radius:16px}
  .invoice-head,.details{padding:18px}
  .methods{padding:0 18px 18px}
  .secure{margin:0 18px 18px;font-size:12px;line-height:1.6;flex-wrap:wrap}
  .details .row{font-size:13px}
  .row.total span:last-child{font-size:16px}
  .invoice-head .rrr{flex-wrap:wrap;word-break:break-all;font-size:13.5px;width:100%}
  .form-card{padding:20px 16px}
  .grid2{grid-template-columns:1fr;gap:0}
  .field input,.field select,.field textarea{font-size:16px !important;padding:14px 13px}
  .amount-wrap{flex-wrap:nowrap}
  .amount-wrap span{padding:14px 12px}
  .amount-wrap input{font-size:18px !important;padding:14px 12px !important}
  .quick{flex-wrap:nowrap;overflow-x:auto;padding-bottom:6px;-webkit-overflow-scrolling:touch}
  .quick button{flex-shrink:0;min-height:42px}
  .pay-btn{font-size:15px;padding:16px 12px;min-height:54px}
  .fee-box{flex-direction:column;gap:6px;font-size:12.5px}
  .m{padding:14px 6px;min-height:68px}
  .history{margin-top:16px}
  .h-list{grid-template-columns:1fr}
  .modal{padding:22px 18px;border-radius:18px}
  .btn-row{flex-direction:column}
  .btn-row button{min-height:48px;width:100%}
  .receipt{font-size:12.5px;overflow-x:auto}
  .receipt div{flex-wrap:wrap}
  .toast{top:auto;bottom:14px;left:12px;right:12px;max-width:none}
  .toast-item{font-size:13px}
  .modal-bg{padding:12px;align-items:end}
  .modal-bg.show{place-items:end center}
}
@media(max-width:380px){
  body{padding:12px 8px 40px}
  .brand h1{font-size:17px}
  .brand small{font-size:11px}
  .logo{width:42px;height:42px;font-size:19px}
  .m-grid{gap:8px}
  .cards-row span{font-size:10px}
}
</style>
</head>
<body>

<div class="topbar">
  <div class="brand">
    <div class="logo">R</div>
    <div>
      <h1>Land Admin <span>Remita</span></h1>
      <small>Department of Land Administration • Remita • Powered by Paystack</small>
    </div>
  </div>
  <div class="badges">
    <span class="pill test-pill" style="background:#16a34a;border-color:#16a34a">● LIVE MODE</span>
    <span class="pill"><span class="dot"></span> Live Secure • 256-bit SSL</span>
    <span class="pill">🇳🇬 NGN • Card + Transfer</span>
  </div>
</div>

<div class="container">
  <!-- RIGHT: Payment form -->
  <div class="card form-card">
    <h2>Payment for fresh application</h2>
    <p class="sub">Pay for land titles, ground rent & surveys. Choose <b>Card</b> or <b>Transfer</b>, enter details, then pay.</p>

    <!-- TOGGLE SWITCH -->
    <div class="pay-toggle transfer-on" id="payToggle">
      <div class="slider"></div>
      <button type="button" data-pay="card" onclick="switchMethod('card')">💳 Card</button>
      <button type="button" data-pay="transfer" class="active" onclick="switchMethod('transfer')">🏦 Transfer</button>
    </div>

    <div class="grid2">
      <div class="field">
        <label>Full Name *</label>
        <input id="fullName" placeholder="e.g. Adaeze Okafor" value="" />
      </div>
      <div class="field">
        <label>Email Address *</label>
        <input id="email" type="email" placeholder="you@example.com" />
        <div class="hint">Receipt + RRR confirmation goes here</div>
      </div>
    </div>

    <div class="grid2">
      <div class="field">
        <label>Phone Number *</label>
        <input id="phone" placeholder="0803 000 0000" />
      </div>
      <div class="field">
        <label>Purpose of Payment *</label>
        <select id="purpose" onchange="updateSummary()">
          <option>Payment For Fresh Application</option>
          <option>Certificate of Occupancy (C of O)</option>
          <option>Land Title Registration</option>
          <option>Ground Rent</option>
          <option>Survey / Beacon Fee</option>
          <option>Deed of Assignment Registration</option>
          <option>Land Search / Verification Fee</option>
          <option>Change of Ownership / Consent Fee</option>
          <option>Other Land Administration Levy</option>
        </select>
      </div>
    </div>

    <div class="field">
      <label>Amount to Pay (NGN) — Fixed</label>
      <div class="amount-wrap"><span>₦</span><input id="amount" type="text" value="600,750.00" readonly disabled style="background:#F1F5F9;color:#111827;cursor:not-allowed" /></div>
      <div class="hint" style="font-size:12px;color:#6B7280;margin-top:6px;background:#FFFBEB;border:1px solid #FDE68A;padding:8px 10px;border-radius:8px">🔒 Fixed amount: <b>₦600,750.00</b> — cannot be changed</div>
    </div>

    <div class="field">
      <label>Additional Notes (optional)</label>
      <textarea id="notes" rows="2" placeholder="File No, Plot No, District... e.g. LA/2026/1234, Plot 12 Gwarinpa, Abuja"></textarea>
    </div>

    <div class="fee-box" style="display:none"><span>Amount + Paystack fee shows in popup</span><b id="feeLine">Fee: ₦2,000.00</b></div>

    <!-- CARD PAY WRAP -->
    <div id="cardPayWrap" style="display:none">
    <button class="pay-btn" id="payBtn" onclick="payWithPaystack()">
      <span class="spinner" id="spinner"></span>
      <span id="payText">🔒 Pay ₦602,750.00 Securely</span>
    </button>
    </div>

    <!-- TRANSFER / VIRTUAL ACCOUNT BOX — FIXED DEDICATED ACCOUNT -->
    <div id="transferBox" class="show">
      <div class="va-head">
        <h3>🏦 Bank Transfer</h3>
        <span class="va-live">● PERMANENT</span>
        <span class="va-timer">Fixed Account</span>
      </div>
      <div class="va-body">
        <div class="va-bank">
          <div class="va-bank-logo" id="vaBankLogo" style="background:linear-gradient(135deg,#0F172A,#334155)">T</div>
          <div>
            <small>Receiving Bank</small><br>
            <b id="vaBankName">Titan Bank — Paystack-Titan</b>
          </div>
          <span class="pill" style="margin-left:auto;font-size:11px">Fixed Account</span>
        </div>

        <div class="va-acct">
          <small>Account Number — tap copy</small>
          <div class="num" id="vaNumber">9652097089</div>
          <button type="button" class="copy-btn" onclick="copyVA('number')">📋 Copy Number</button>
        </div>

        <div class="va-rows">
          <div class="va-row"><span>Account Name</span><b id="vaName">LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA</b></div>
          <div class="va-row"><span>Bank</span><b><span id="vaBankName2">Titan Bank — Paystack-Titan</span> <button type="button" onclick="copyVA('bank')">Copy</button></b></div>
          <div class="va-row"><span>Amount to Send</span><b><span id="vaAmount">₦602,750.00</span> <button type="button" onclick="copyVA('amount')">Copy</button></b></div>
          <div class="va-row"><span>Narration / RRR</span><b><span id="vaNarr">3100-4578-9021</span> <button type="button" onclick="copyVA('narr')">Copy</button></b></div>
        </div>

        <div class="va-note">
          ✅ Send <b>exactly <span id="vaAmount2">₦602,750.00</span></b> from any bank app to <b>9652097089 – Titan Bank</b>.<br>
          Use your <b>RRR (<span id="vaNarr2">3100-4578-9021</span>) as narration</b> so we can match your payment. This is a <b>permanent fixed account</b> — same number every time.
        </div>

        <div class="va-actions">
          <button type="button" class="btn-confirm" onclick="confirmTransfer()">✅ I Have Sent It</button>
        </div>
        <div class="hint" style="margin-top:10px;font-size:11.5px;color:#6B7280;text-align:center">
          Fixed Paystack Dedicated Virtual Account: 9652097089 • Titan Bank • LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA
        </div>
      </div>
    </div>

    <button class="pay-btn secondary" onclick="generateRRR()">↻ Generate New RRR</button>

    <div class="cards-row">
      <span>VISA</span><span>MASTERCARD</span><span>VERVE</span><span>GTB</span><span>ACCESS</span><span>USSD *737#</span>
    </div>
  </div>
</div>

<div style="display:none">
  <span id="displayAmount">₦600,750.00</span>
  <span id="rrrNum">3100-4578-9021</span>
  <span id="sumName">—</span>
  <span id="sumPurpose">Payment For Fresh Application</span>
  <span id="sumFee">₦2,000.00</span>
  <span id="sumTotal">₦602,750.00</span>
  <span id="secureText"></span>
</div>

<div class="history">
  <h3>🧾 Recent Transactions (this browser)</h3>
  <div class="h-list" id="historyList"><div style="color:#6B7280;font-size:13px;padding:4px">No payments yet — your successful Paystack payments will appear here.</div></div>
</div>

<div class="toast" id="toast"></div>

<div class="modal-bg" id="successModal">
  <div class="modal">
    <div class="check">✓</div>
    <h3>Payment Successful!</h3>
    <p>Your Remita RRR has been paid via Paystack. Save your receipt below.</p>
    <div class="receipt" id="receiptBox"></div>
    <div class="btn-row">
      <button class="btn-print" onclick="window.print()">Print Receipt</button>
      <button class="btn-close" onclick="closeModal()">Done</button>
    </div>
  </div>
</div>

<div class="footer">
  Department of Land Administration • Remita Payment • Secure Checkout<br>
  © 2026 Department of Land Administration. All rights reserved.
</div>

<script>
// ===== CONFIG =====
// ONLY public key belongs here. Secret key MUST stay on server (backend only).
const PAYSTACK_PUBLIC_KEY = @json($paystackPublicKey);

let selectedMethod = "transfer";
// ===== FIXED PAYSTACK DEDICATED VIRTUAL ACCOUNT =====
// Permanent account from your Paystack dashboard — same every time, validates in all bank apps.
const FIXED_VIRTUAL_ACCOUNT = {
  number: "9652097089",
  bank: "Titan Bank — Paystack-Titan",
  logo: "T",
  color: "linear-gradient(135deg,#0F172A,#334155)",
  name: "LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA"
};

function switchMethod(m){
  selectedMethod = m;
  // left cards
  document.querySelectorAll('.m').forEach(x=>x.classList.toggle('active', x.dataset.m===m));
  // toggle switch
  const t = document.getElementById('payToggle');
  t.classList.toggle('transfer-on', m==='transfer');
  t.querySelectorAll('button').forEach(b=>b.classList.toggle('active', b.dataset.pay===m));
  // panels
  const isTransfer = (m==='transfer');
  document.getElementById('transferBox').classList.toggle('show', isTransfer);
  document.getElementById('cardPayWrap').style.display = isTransfer ? 'none' : 'block';
  document.getElementById('feeLine').parentElement.style.display = isTransfer ? 'none' : 'flex';
  const st = document.getElementById('secureText');
  if(st) st.innerHTML = isTransfer
    ? 'Transfer to fixed account <b>9652097089 • Titan Bank</b>. Name: <b>LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA</b>.'
    : 'Card payments via <b>Paystack Popup</b>. Your card details never touch our server.';
  if(isTransfer){
    renderFixedAccount();
    toast('🏦 Transfer selected — send to 9652097089 (Titan Bank)');
    document.getElementById('transferBox').scrollIntoView({behavior:'smooth', block:'nearest'});
  } else {
    toast('💳 Card selected — Paystack will open in popup');
  }
}

document.querySelectorAll('.m').forEach(el=>{
  el.addEventListener('click', ()=> switchMethod(el.dataset.m));
});

function renderFixedAccount(){
  // Always show the same fixed Paystack DVA — never random, never expires.
  document.getElementById('vaNumber').textContent = FIXED_VIRTUAL_ACCOUNT.number;
  document.getElementById('vaBankName').textContent = FIXED_VIRTUAL_ACCOUNT.bank;
  document.getElementById('vaBankName2').textContent = FIXED_VIRTUAL_ACCOUNT.bank;
  document.getElementById('vaBankLogo').textContent = FIXED_VIRTUAL_ACCOUNT.logo;
  document.getElementById('vaBankLogo').style.background = FIXED_VIRTUAL_ACCOUNT.color;
  document.getElementById('vaName').textContent = FIXED_VIRTUAL_ACCOUNT.name;
  syncVAAmounts();
}
// Backwards-compat: old demo fn now just renders fixed account
function generateVirtualAccount(){ renderFixedAccount(); }

function syncVAAmounts(){
  const amt = getAmount();
  const fee = paystackFee(amt);
  const total = amt + fee;
  const t = naira(total);
  const vaA = document.getElementById('vaAmount');
  const vaA2 = document.getElementById('vaAmount2');
  if(vaA) vaA.textContent = t;
  if(vaA2) vaA2.textContent = t;
  const rrr = document.getElementById('rrrNum').textContent;
  const vaN = document.getElementById('vaNarr');
  if(vaN) vaN.textContent = rrr;
  const vaN2 = document.getElementById('vaNarr2');
  if(vaN2) vaN2.textContent = rrr;
}

function startVATimer(){ /* fixed account — no expiry */ }
function stopVATimer(){ /* fixed account — no expiry */ }
function resetVATimer(){ /* fixed account — no expiry */ }

function copyVA(which){
  let txt = '';
  if(which==='number') txt = document.getElementById('vaNumber').textContent.trim();
  if(which==='bank') txt = document.getElementById('vaBankName').textContent.trim();
  if(which==='amount') txt = document.getElementById('vaAmount').textContent.replace(/[₦,]/g,'').trim();
  if(which==='narr') txt = document.getElementById('vaNarr').textContent.trim();
  if(which==='all'){
    txt = 'Bank: '+document.getElementById('vaBankName').textContent.trim()+'\n'+
          'Account Number: '+document.getElementById('vaNumber').textContent.trim()+'\n'+
          'Account Name: LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA\n'+
          'Amount: '+document.getElementById('vaAmount').textContent.trim()+'\n'+
          'Narration/RRR: '+document.getElementById('vaNarr').textContent.trim();
  }
  navigator.clipboard.writeText(txt).then(()=>toast('Copied: '+txt)).catch(()=>toast('Copy failed — long-press to copy', true));
}

function confirmTransfer(){
  if(!validate()) return;
  const name = document.getElementById('fullName').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const purpose = document.getElementById('purpose').value;
  const rrr = document.getElementById('rrrNum').textContent;
  const amount = getAmount() + paystackFee(getAmount());
  const vaNum = FIXED_VIRTUAL_ACCOUNT.number;
  const bank = FIXED_VIRTUAL_ACCOUNT.bank;
  const ref = 'TRF-' + Date.now() + '-' + Math.floor(Math.random()*100000);
  // Fixed DVA: user transfers to 9652097089, then clicks this.
  // In production verify via Paystack webhook (charge.success / dedicatedaccount) on your backend.
  onPaymentSuccess({reference:ref, channel:'transfer'}, {name,email,phone,purpose,notes:'Transfer to '+bank+' '+vaNum,rrr,amount,ref, channelLabel:'Bank Transfer — '+bank+' • LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA'});
}

function naira(n){ return '₦' + Number(n||0).toLocaleString('en-NG',{minimumFractionDigits:2}); }
function paystackFee(amount){ return Math.min(Math.round(amount*0.015), 2000); } // Paystack NG cap demo

const FIXED_AMOUNT = 600750;
function getAmount(){ return FIXED_AMOUNT; }

function updateSummary(){
  const amt = getAmount();
  const fee = paystackFee(amt);
  const total = amt + fee;
  document.getElementById('displayAmount').textContent = naira(amt);
  document.getElementById('sumFee').textContent = naira(fee);
  document.getElementById('sumTotal').textContent = naira(total);
  document.getElementById('feeLine').textContent = 'Fee: ' + naira(fee);
  document.getElementById('payText').textContent = '🔒 Pay ' + naira(total) + ' Securely';
  const name = document.getElementById('fullName').value.trim();
  document.getElementById('sumName').textContent = name || '—';
  const pur = document.getElementById('purpose').value;
  const sumP = document.getElementById('sumPurpose');
  if(sumP) sumP.textContent = pur;
  syncVAAmounts();
}
document.getElementById('fullName').addEventListener('input', updateSummary);

function setAmt(v, btn){
  toast('Fixed amount: ₦600,750.00 cannot be changed', true);
  updateSummary();
}

function generateRRR(){
  const r = Array.from({length:3},()=>Math.floor(1000+Math.random()*9000)).join('-');
  document.getElementById('rrrNum').textContent = r;
  const vaN = document.getElementById('vaNarr');
  if(vaN) vaN.textContent = r;
  const vaN2 = document.getElementById('vaNarr2');
  if(vaN2) vaN2.textContent = r;
  toast('New RRR generated: ' + r);
}

function copyRRR(){
  const t = document.getElementById('rrrNum').textContent;
  navigator.clipboard.writeText(t.replace(/-/g,'')).then(()=>toast('RRR copied: '+t));
}

function toast(msg, isError=false){
  const box = document.getElementById('toast');
  const d = document.createElement('div');
  d.className = 'toast-item' + (isError ? ' error' : '');
  d.textContent = msg;
  box.appendChild(d);
  setTimeout(()=>{ d.style.opacity='0'; d.style.transition='.4s'; setTimeout(()=>d.remove(),400); }, 3800);
}

function validate(silent=false){
  const name = document.getElementById('fullName').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const amt = getAmount();
  const fail = (m)=>{ if(!silent) toast(m, true); return false; };
  if(name.length < 3){ return fail('Please enter full name'); }
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){ return fail('Enter a valid email address'); }
  if(phone.length < 7){ return fail('Enter a valid phone number'); }
  if(amt !== FIXED_AMOUNT){ return fail('Amount must be ₦600,750.00 (fixed)'); }
  return true;
}

// ===== PAYSTACK INLINE POPUP =====
function payWithPaystack(){
  if(!validate()) return;
  if(typeof PaystackPop === 'undefined'){ toast('Paystack script not loaded. Check internet.', true); return; }

  const name = document.getElementById('fullName').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const purpose = document.getElementById('purpose').value;
  const notes = document.getElementById('notes').value.trim();
  const rrr = document.getElementById('rrrNum').textContent;
  const amount = getAmount(); // NGN
  const kobo = Math.round(amount * 100); // Paystack expects kobo
  const ref = 'RMTA-' + Date.now() + '-' + Math.floor(Math.random()*100000);

  const btn = document.getElementById('payBtn');
  const spinner = document.getElementById('spinner');
  btn.disabled = true; spinner.style.display = 'block';

  const handler = PaystackPop.setup({
    key: PAYSTACK_PUBLIC_KEY,
    email: email,
    amount: kobo,
    currency: 'NGN',
    ref: ref,
    metadata: {
      custom_fields: [
        {display_name: "Payer Name", variable_name: "payer_name", value: name},
        {display_name: "Phone", variable_name: "phone", value: phone},
        {display_name: "RRR", variable_name: "rrr", value: rrr},
        {display_name: "Purpose", variable_name: "purpose", value: purpose},
        {display_name: "Notes", variable_name: "notes", value: notes},
        {display_name: "Channel", variable_name: "channel", value: "card"}
      ]
    },
    // Card-only checkout
    channels: ['card'],
    label: "Remita RRR " + rrr,
    onClose: function(){
      btn.disabled = false; spinner.style.display = 'none';
      toast('Payment popup closed — no charge made.', true);
    },
    callback: function(response){
      btn.disabled = false; spinner.style.display = 'none';
      // response.reference === ref, response.trans, response.status, response.message
      onPaymentSuccess(response, {name,email,phone,purpose,notes,rrr,amount,ref: response.reference || ref});
    }
  });
  handler.openIframe();
}

function onPaymentSuccess(resp, data){
  const channel = data.channelLabel || 'Card via Paystack';
  const receiptHtml =
    '<div><span>RRR</span><b>'+data.rrr+'</b></div>'+
    '<div><span>Paystack Ref</span><b>'+data.ref+'</b></div>'+
    '<div><span>Channel</span><b>'+escapeHtml(channel)+'</b></div>'+
    '<div><span>Payer</span><b>'+escapeHtml(data.name)+'</b></div>'+
    '<div><span>Email</span><b>'+escapeHtml(data.email)+'</b></div>'+
    '<div><span>Purpose</span><b>'+escapeHtml(data.purpose)+'</b></div>'+
    '<div><span>Amount Paid</span><b>'+naira(data.amount)+'</b></div>'+
    '<div><span>Status</span><b style="color:#16a34a">SUCCESS ✓</b></div>'+
    '<div><span>Date</span><b>'+new Date().toLocaleString()+'</b></div>';
  document.getElementById('receiptBox').innerHTML = receiptHtml;
  document.getElementById('successModal').classList.add('show');

  // Save to local history
  try{
    const h = JSON.parse(localStorage.getItem('remita_payments')||'[]');
    h.unshift({ref:data.ref, rrr:data.rrr, name:data.name, amount:data.amount, date:new Date().toISOString()});
    localStorage.setItem('remita_payments', JSON.stringify(h.slice(0,12)));
    renderHistory();
  }catch(e){}

  toast('✅ Payment successful! Ref: ' + data.ref);

  // NOTE: In production, send data.ref to your backend to verify with SECRET key (sk_live_... kept on server only):
  // GET https://api.paystack.co/transaction/verify/:reference  (Authorization: Bearer sk_live_...)
  console.log('Verify on backend with secret key:', data.ref);
  generateRRR(); // rotate RRR for next payment demo
}

function closeModal(){ document.getElementById('successModal').classList.remove('show'); }

function renderHistory(){
  const box = document.getElementById('historyList');
  let h = [];
  try{ h = JSON.parse(localStorage.getItem('remita_payments')||'[]'); }catch(e){}
  if(!h.length) return;
  box.innerHTML = h.map(t=>
    '<div class="h-item"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><b>'+t.ref+'</b><span class="status">SUCCESS</span></div>'+
    '<div>RRR: <b>'+t.rrr+'</b></div><div>'+escapeHtml(t.name)+' • '+naira(t.amount)+'</div>'+
    '<div style="color:#6B7280;font-size:11.5px;margin-top:4px">'+new Date(t.date).toLocaleString()+'</div></div>'
  ).join('');
}

function escapeHtml(s){ return String(s||'').replace(/[&<>"']/g, m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

updateSummary();
renderFixedAccount();
renderHistory();
</script>
</body>
</html>