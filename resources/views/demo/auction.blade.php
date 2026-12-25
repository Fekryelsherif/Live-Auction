<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Live Auction Demo — Pusher + Paymob</title>
<style>
 body{font-family:system-ui,sans-serif;max-width:860px;margin:2rem auto;padding:0 1rem;line-height:1.5}
 .card{border:1px solid #ddd;border-radius:10px;padding:1rem;margin:1rem 0}
 .warn{background:#fff7e6;border-color:#e6c87a}
 input,select,button{padding:.5rem;margin:.25rem 0}
 button{cursor:pointer}
 .price{font-weight:700}
 .muted{color:#666}
 #log{white-space:pre-wrap;background:#111;color:#d6ffd6;padding:.75rem;border-radius:8px;min-height:3rem}
 iframe{width:100%;height:640px;border:1px solid #ccc;border-radius:8px}
</style>
</head>
<body>
<h1>Live Auction Demo</h1>
<p class="muted">Interactive sandbox: log in with a demo account, join an auction, bid, and watch the price update live through Pusher. Wallet top-up goes through Paymob (card iframe or mobile-wallet redirect); card details are entered on Paymob, never on this server. The signed Paymob webhook is the source of truth for crediting the wallet.</p>

@if($pusherMissing)
<div class="card warn" id="pusher-setup-required">
 <strong>Pusher setup required.</strong> Live updates are off until these environment variables are set on the server:
 <code>{{ implode(', ', $pusherMissing) }}</code>
</div>
@endif
@if($paymobMissing)
<div class="card warn" id="paymob-setup-required">
 <strong>Paymob setup required.</strong> Wallet top-up is off until these environment variables are set on the server:
 <code>{{ implode(', ', $paymobMissing) }}</code>
</div>
@endif

<div class="card">
 <h2>1. Login (demo)</h2>
 <input id="email" type="email" value="demo1@auction.test" autocomplete="username">
 <input id="password" type="password" value="Demo@Auction2026!" autocomplete="current-password">
 <button id="login">Login</button>
 <button id="logout">Logout</button>
 <span id="who" class="muted"></span>
</div>

<div class="card">
 <h2>2. Auctions</h2>
 <button id="refresh">Refresh auctions</button>
 <div id="auctions"></div>
</div>

<div class="card">
 <h2>3. Top up wallet with Paymob</h2>
 <input id="amount" type="number" min="10" step="1" value="50">
 <select id="method"><option value="card">Card (iframe)</option><option value="wallet">Mobile wallet (redirect)</option></select>
 <button id="deposit">Top up</button>
 <button id="check-payment">Check last payment status</button>
 <div id="paymob-frame"></div>
</div>

<div class="card"><h2>Activity</h2><div id="log"></div></div>

@if($pusherKey)
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
@endif
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
const logEl = document.getElementById('log');
const log = m => { logEl.textContent += m + "\n"; };
let token = sessionStorage.getItem('auction_demo_token') || null;
const pusherKey = @json($pusherKey);
const pusherCluster = @json($pusherCluster);
const subscribed = {};

async function api(path, options = {}) {
  const res = await fetch(path, {
    ...options,
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrf,
      ...(token ? {'Authorization': 'Bearer ' + token} : {}),
      ...(options.headers || {})
    }
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.message || ('HTTP ' + res.status));
  return data;
}

document.getElementById('login').onclick = async () => {
  try {
    const data = await api('/api/auth/login', {method:'POST', body: JSON.stringify({
      email: document.getElementById('email').value,
      password: document.getElementById('password').value
    })});
    token = data.data.token;
    sessionStorage.setItem('auction_demo_token', token);
    document.getElementById('who').textContent = 'Logged in as ' + data.data.user.email;
    log('Login OK');
    await loadAuctions();
    checkReturnPayment();
  } catch (e) { log('Login failed: ' + e.message); }
};

document.getElementById('logout').onclick = async () => {
  try { await api('/api/auth/logout', {method:'POST'}); } catch (e) {}
  token = null; sessionStorage.removeItem('auction_demo_token');
  document.getElementById('who').textContent = '';
  log('Logged out');
};

function subscribe(auctionId) {
  if (!pusherKey || subscribed[auctionId]) return;
  subscribed[auctionId] = true;
  const pusher = window._pusher || (window._pusher = new Pusher(pusherKey, {cluster: pusherCluster}));
  const channel = pusher.subscribe('auction.' + auctionId);
  const update = (label) => (payload) => {
    const a = payload.auction || {};
    const el = document.getElementById('price-' + auctionId);
    if (el && a.current_price !== undefined) el.textContent = a.current_price;
    const end = document.getElementById('end-' + auctionId);
    if (end && a.end_time) end.textContent = a.end_time;
    log(label + ' on auction ' + auctionId + ': price=' + a.current_price);
  };
  channel.bind('BidPlacedEvent', update('Live bid'));
  channel.bind('AuctionExtendedEvent', update('Auction extended'));
}

async function loadAuctions() {
  const data = await api('/api/auctions');
  const box = document.getElementById('auctions');
  box.innerHTML = '';
  (data.data || []).forEach(a => {
    const div = document.createElement('div');
    div.className = 'card';
    div.innerHTML = `<strong>#${a.id} ${a.title}</strong> — status ${a.status}<br>
      Current price: <span class="price" id="price-${a.id}">${a.current_price}</span>
      · entry fee ${a.entry_fee} · ends <span id="end-${a.id}">${a.end_time || ''}</span><br>
      <button data-join="${a.id}">Join</button>
      <input type="number" min="1" step="1" id="bid-${a.id}" placeholder="Your bid">
      <button data-bid="${a.id}">Bid</button>`;
    box.appendChild(div);
    subscribe(a.id);
  });
  box.querySelectorAll('[data-join]').forEach(b => b.onclick = async () => {
    try { await api('/api/auctions/join/' + b.dataset.join, {method:'POST'}); log('Joined auction ' + b.dataset.join); }
    catch (e) { log('Join failed: ' + e.message); }
  });
  box.querySelectorAll('[data-bid]').forEach(b => b.onclick = async () => {
    const amount = document.getElementById('bid-' + b.dataset.bid).value;
    try {
      await api('/api/bids', {method:'POST', body: JSON.stringify({auction_id: b.dataset.bid, amount})});
      log('Bid placed: ' + amount + ' on auction ' + b.dataset.bid);
      if (!pusherKey) loadAuctions();
    } catch (e) { log('Bid failed: ' + e.message); }
  });
}
document.getElementById('refresh').onclick = () => loadAuctions().catch(e => log(e.message));

document.getElementById('deposit').onclick = async () => {
  try {
    const data = await api('/api/payments/deposit', {method:'POST', body: JSON.stringify({
      amount: document.getElementById('amount').value,
      payment_method: document.getElementById('method').value
    })});
    const d = data.data;
    sessionStorage.setItem('auction_demo_payment_id', d.payment_id);
    log('Paymob ' + d.type + ' created, payment #' + d.payment_id + ' (pending until webhook confirms)');
    if (d.type === 'iframe') {
      document.getElementById('paymob-frame').innerHTML =
        '<iframe title="Paymob card payment" src="' + d.url + '"></iframe>' +
        '<p class="muted">After paying, use “Check last payment status”. The wallet is credited by the signed webhook, not by this page.</p>';
    } else {
      window.location.href = d.url;
    }
  } catch (e) { log('Top-up failed: ' + e.message); }
};

async function checkPayment() {
  const id = sessionStorage.getItem('auction_demo_payment_id');
  if (!id) { log('No payment started in this tab yet.'); return; }
  try {
    const data = await api('/api/payments/' + id);
    log('Payment #' + id + ' status: ' + data.data.status);
  } catch (e) { log('Status check failed: ' + e.message); }
}
document.getElementById('check-payment').onclick = checkPayment;

function checkReturnPayment() {
  @if($isReturn)
  log('Returned from Paymob. Checking payment status from the server (webhook is the source of truth)…');
  checkPayment();
  @endif
}
if (token) { loadAuctions().then(checkReturnPayment).catch(e => log(e.message)); }
else if (@json($isReturn)) { log('Log in with the demo account to check your payment status.'); }
</script>
</body>
</html>
