// Chemistry Canyon — State Sorter (referenced from Biology Bay)
// 3 nets: solid / liquid / gas; 15 items; confetti + applause + bgm
(() => {
  // --- Pool ---
  const POOL = [
  // -------- SOLIDS (40+) --------
  { icon:'🧊', name:'Ice cube', type:'solid' },
  { icon:'🪨', name:'Rock', type:'solid' },
  { icon:'🧱', name:'Brick', type:'solid' },
  { icon:'🍫', name:'Chocolate bar', type:'solid' },
  { icon:'🔩', name:'Bolt', type:'solid' },
  { icon:'🧀', name:'Cheese (block)', type:'solid' },
  { icon:'🥖', name:'Bread loaf (stale)', type:'solid' },
  { icon:'🍎', name:'Apple', type:'solid' },
  { icon:'🥔', name:'Potato', type:'solid' },
  { icon:'🌰', name:'Nut', type:'solid' },
  { icon:'🧵', name:'Thread spool', type:'solid' },
  { icon:'🪵', name:'Wood log', type:'solid' },
  { icon:'🧽', name:'Sponge (dry)', type:'solid' },
  { icon:'🧼', name:'Soap bar', type:'solid' },
  { icon:'💨', name:'Fire extinguisher', type:'gas' },
  { icon:'🕯️', name:'Candle (unlit)', type:'solid' },
  { icon:'🪁', name:'Kite frame', type:'solid' },
  { icon:'✏️', name:'Pencil', type:'solid' },
  { icon:'📘', name:'Book', type:'solid' },
  { icon:'🔨', name:'Hammer', type:'solid' },
  { icon:'🗿', name:'Statue', type:'solid' },
  { icon:'🥤', name:'Juice box (unopened)', type:'liquid' },
  { icon:'🥫', name:'Canned food', type:'solid' },
  { icon:'🧊', name:'Frozen peas', type:'solid' },
  { icon:'🧁', name:'Cupcake', type:'solid' },
  { icon:'🍬', name:'Candy', type:'solid' },
  { icon:'🍪', name:'Cookie', type:'solid' },
  { icon:'🧷', name:'Safety pin', type:'solid' },
  { icon:'🧲', name:'Magnet', type:'solid' },
  { icon:'🧯', name:'Cylinder tank (empty)', type:'solid' },
  { icon:'🧢', name:'Cap', type:'solid' },
  { icon:'👟', name:'Shoe', type:'solid' },
  { icon:'🪙', name:'Coin', type:'solid' },
  { icon:'💎', name:'Gem', type:'solid' },
  { icon:'🧱', name:'Concrete block', type:'solid' },
  { icon:'🧊', name:'Ice pop (frozen)', type:'solid' },
  { icon:'🧈', name:'Butter (chilled)', type:'solid' },
  { icon:'🧂', name:'Salt crystals', type:'solid' },
  { icon:'🍚', name:'Rice grains', type:'solid' },
  { icon:'🥥', name:'Coconut', type:'solid' },
  { icon:'🧵', name:'Button', type:'solid' },

  // -------- LIQUIDS (40+) --------
  { icon:'💧', name:'Water drop', type:'liquid' },
  { icon:'🥛', name:'Milk', type:'liquid' },
  { icon:'🥤', name:'Juice', type:'liquid' },
  { icon:'☕', name:'Coffee', type:'liquid' },
  { icon:'🍵', name:'Tea', type:'liquid' },
  { icon:'🛢️', name:'Oil', type:'liquid' },
  { icon:'🥤', name:'Soda', type:'liquid' },
  { icon:'🍯', name:'Honey', type:'liquid' },
  { icon:'🍶', name:'Soy milk', type:'liquid' },
  { icon:'🧴', name:'Shampoo', type:'liquid' },
  { icon:'🧴', name:'Lotion', type:'liquid' },
  { icon:'🧪', name:'Blue solution', type:'liquid' },
  { icon:'🧪', name:'Red solution', type:'liquid' },
  { icon:'🧪', name:'Green solution', type:'liquid' },
  { icon:'🫗', name:'Pouring water', type:'liquid' },
  { icon:'🥫', name:'Soup', type:'liquid' },
  { icon:'🥄', name:'Syrup', type:'liquid' },
  { icon:'🍼', name:'Formula', type:'liquid' },
  { icon:'🧃', name:'Coconut water', type:'liquid' },
  { icon:'🧃', name:'Lemonade', type:'liquid' },
  { icon:'🧪', name:'Ink', type:'liquid' },
  { icon:'🧴', name:'Detergent', type:'liquid' },
  { icon:'🧴', name:'Conditioner', type:'liquid' },
  { icon:'🧴', name:'Hand soap (liquid)', type:'liquid' },
  { icon:'🧉', name:'Iced tea', type:'liquid' },
  { icon:'🥤', name:'Grape juice', type:'liquid' },
  { icon:'🥤', name:'Orange soda', type:'liquid' },
  { icon:'🥤', name:'Cola', type:'liquid' },
  { icon:'🧉', name:'Milk tea', type:'liquid' },
  { icon:'🍵', name:'Matcha', type:'liquid' },
  { icon:'🍫', name:'Hot chocolate', type:'liquid' },
  { icon:'🥛', name:'Yogurt drink', type:'liquid' },
  { icon:'🧪', name:'Alcohol', type:'liquid' },
  { icon:'🧪', name:'Vinegar', type:'liquid' },
  { icon:'🩸', name:'Blood sample', type:'liquid' },
  { icon:'🧪', name:'Saline', type:'liquid' },
  { icon:'🧪', name:'Liquid nitrogen (in dewar)', type:'liquid' },
  { icon:'🫗', name:'Melted butter', type:'liquid' },
  { icon:'🫗', name:'Melted wax', type:'liquid' },
  { icon:'🧴', name:'Cooking oil', type:'liquid' },

  // -------- GASES (40+) --------
  { icon:'💨', name:'Steam', type:'gas' },
  { icon:'🌬️', name:'Wind', type:'gas' },
  { icon:'☁️', name:'Cloud', type:'gas' },
  { icon:'🎈', name:'Helium balloon', type:'gas' },
  { icon:'🚭', name:'Smoke', type:'gas' },
  { icon:'🌫️', name:'Fog', type:'gas' },
  { icon:'🌋', name:'Volcanic gas', type:'gas' },
  { icon:'🫧', name:'Bubbles (air)', type:'gas' },
  { icon:'🧯', name:'CO₂ spray', type:'gas' },
  { icon:'🌪️', name:'Twister (air)', type:'gas' },
  { icon:'🌌', name:'Nebula gas (space)', type:'gas' },
  { icon:'🧪', name:'Hydrogen (lab)', type:'gas' },
  { icon:'🧪', name:'Oxygen (lab)', type:'gas' },
  { icon:'🧪', name:'Nitrogen (gas)', type:'gas' },
  { icon:'🧪', name:'Carbon dioxide (gas jar)', type:'gas' },
  { icon:'💨', name:'Aerosol mist', type:'gas' },
  { icon:'🌫️', name:'Haze', type:'gas' },
  { icon:'🌀', name:'Air swirl', type:'gas' },
  { icon:'💨', name:'Mist', type:'gas' },
  { icon:'💭', name:'Breath cloud', type:'gas' },
  { icon:'💨', name:'Cough puff', type:'gas' },
  { icon:'🎉', name:'Confetti cannon smoke', type:'gas' },
  { icon:'🚗', name:'Exhaust fumes', type:'gas' },
  { icon:'🧴', name:'Perfume spray', type:'gas' },
  { icon:'💨', name:'Fire extinguisher spray', type:'gas' },
  { icon:'🧪', name:'Ammonia (lab)', type:'gas' },
  { icon:'🧪', name:'Chlorine (lab)', type:'gas' },
  { icon:'🫧', name:'Soap foam air', type:'gas' },
  { icon:'🌬️', name:'Air current', type:'gas' },
  { icon:'☁️', name:'Cumulus puff', type:'gas' },
  { icon:'☁️', name:'Cirrus streak', type:'gas' },
  { icon:'☁️', name:'Stratus layer', type:'gas' },
  { icon:'🎈', name:'Balloon (air)', type:'gas' },
  { icon:'💨', name:'Vape cloud', type:'gas' },
  { icon:'💨', name:'Sneeze puff', type:'gas' },
  { icon:'💨', name:'Fan breeze', type:'gas' },
  { icon:'🧪', name:'Argon (lab)', type:'gas' },
  { icon:'🧪', name:'Neon (lab)', type:'gas' },
  { icon:'🧪', name:'Helium (lab)', type:'gas' }
];

  // --- Shortcuts ---
  const $  = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));

  const stage      = $('#stage');
  const itemsLayer = $('#itemsLayer');
  const dzSolid = $('#drop-solid');
  const dzLiquid= $('#drop-liquid');
  const dzGas   = $('#drop-gas');
  const msgEl   = $('#message');
  const scoreEl = $('#score');
  const dlg     = $('#successDlg');

  // --- Audio ---
  let audioCtx;
  function ensureAudio(){ if(!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)(); }
  function tone(freq=440, dur=0.18, type='sine', gain=0.35, when=0){
    ensureAudio();
    const t0 = audioCtx.currentTime + when;
    const o = audioCtx.createOscillator();
    const g = audioCtx.createGain();
    o.type = type; o.frequency.setValueAtTime(freq, t0);
    o.connect(g); g.connect(audioCtx.destination);
    g.gain.setValueAtTime(0.0001, t0);
    g.gain.exponentialRampToValueAtTime(gain, t0 + 0.01);
    g.gain.exponentialRampToValueAtTime(0.0001, t0 + dur);
    o.start(t0); o.stop(t0 + dur + 0.02);
  }
  function playOK(){ tone(880,0.18,'sine',0.45,0); tone(1108,0.16,'triangle',0.35,0.02); tone(1319,0.14,'sine',0.28,0.04); }
  function playBad(){
    ensureAudio();
    const t0 = audioCtx.currentTime;
    const o = audioCtx.createOscillator(), g = audioCtx.createGain();
    o.type='square'; o.frequency.setValueAtTime(360, t0);
    o.frequency.exponentialRampToValueAtTime(160, t0 + 0.25);
    g.gain.setValueAtTime(0.001, t0); g.gain.exponentialRampToValueAtTime(0.5, t0 + 0.02);
    g.gain.exponentialRampToValueAtTime(0.0001, t0 + 0.27);
    o.connect(g); g.connect(audioCtx.destination); o.start(t0); o.stop(t0 + 0.3);
  }
  const applause = new Audio('applause.mp3');

  // --- Confetti ---
  const confetti = $('#confetti');
  const ctx = confetti.getContext('2d');
  let W=0, H=0;
  function resizeCanvas(){ W = confetti.width = confetti.offsetWidth; H = confetti.height = confetti.offsetHeight; }
  window.addEventListener('resize', resizeCanvas); resizeCanvas();
  let confettiPieces = [];
  function launchConfetti(){
    confettiPieces = [];
    for(let i=0;i<160;i++){
      confettiPieces.push({
        x: Math.random()*W, y: Math.random()*H - H,
        w: Math.random()*6+4, h: Math.random()*10+6,
        d: Math.random()*0.6+0.8,
        color: ["#ff0","#0ff","#f0f","#0f0","#f00","#09f"][Math.floor(Math.random()*6)],
        tilt: Math.random()*0.6-0.3, rot: Math.random()*Math.PI
      });
    }
    animateConfetti();
    setTimeout(()=> confettiPieces=[], 4200);
  }
  function animateConfetti(){
    ctx.clearRect(0,0,W,H);
    confettiPieces.forEach(p=>{
      ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.rot);
      ctx.fillStyle = p.color; ctx.fillRect(-p.w/2,-p.h/2,p.w,p.h); ctx.restore();
      p.y += p.d*5; p.x += Math.sin(p.y*0.02)*1.4; p.rot += p.tilt*0.2;
      if(p.y>H+20){ p.y = -10; p.x = Math.random()*W; }
    });
    if(confettiPieces.length>0) requestAnimationFrame(animateConfetti);
  }

  // --- Utils ---
  function rand(min,max){ return Math.random()*(max-min)+min; }
  function clamp(v,min,max){ return Math.min(max, Math.max(min, v)); }
  function pxToPct({x,y}, container){
    const r = container.getBoundingClientRect();
    return { left: ((x - r.left) / r.width) * 100, top: ((y - r.top) / r.height) * 100 };
  }
  function within(rect, point){
    return point.x>=rect.left && point.x<=rect.right && point.y>=rect.top && point.y<=rect.bottom;
  }
  function overlap(a,b){ return !(a.right < b.left || a.left > b.right || a.bottom < b.top || a.top > b.bottom); }

  // --- Batch ---
  function pickBatch(){
    const solids  = POOL.filter(i=>i.type==='solid').sort(()=>Math.random()-0.5).slice(0,5);
    const liquids = POOL.filter(i=>i.type==='liquid').sort(()=>Math.random()-0.5).slice(0,5);
    const gases   = POOL.filter(i=>i.type==='gas').sort(()=>Math.random()-0.5).slice(0,5);
    return [...solids, ...liquids, ...gases].sort(()=>Math.random()-0.5);
  }

  function avoidNetsPosition(){
    const zones = [dzSolid.getBoundingClientRect(), dzLiquid.getBoundingClientRect(), dzGas.getBoundingClientRect()];
    const stageRect = stage.getBoundingClientRect();
    let tries = 0;
    while(tries++ < 500){
      const leftPct = rand(12, 88), topPct = rand(14, 76);
      const x = stageRect.left + stageRect.width * leftPct/100;
      const y = stageRect.top  + stageRect.height* topPct/100;
      const iconRect = { left:x-34, right:x+34, top:y-34, bottom:y+34 };
      const over = zones.some(z=> overlap(iconRect, z));
      if(!over) return {leftPct, topPct};
    }
    return {leftPct:50, topPct:50};
  }

  function placedCount(){ return $$('.item.correct').length; }
  function setScore(){ scoreEl.textContent = placedCount(); }

  // --- Gameplay ---
  let CURRENT = [];
  let celebrating = false;

  function setProgress(zone){
    const max=5;
    let id = zone.id.replace('drop-',''); // solid/liquid/gas
    const count = zone.children.length; // number of collected items
    const bar = document.getElementById('p-'+id);
    if(bar){ const span = bar.querySelector('span'); if(span){ span.style.width = Math.min(100, (count/max)*100) + '%'; } }
  }

  function collectInto(zone, el){
    const rX = 12 + Math.random()*76;
    const rY = 24 + Math.random()*56;
    el.style.left = rX + '%';
    el.style.top  = rY + '%';
    el.style.transform = 'translate(-50%,-50%)';
    el.classList.add('correct');
    zone.appendChild(el);
    setProgress(zone);
    setScore();
    msgEl.textContent = 'Nice!';
    playOK();

    if(!celebrating && placedCount() >= 15){
      celebrating = true;
      try{ applause.currentTime=0; applause.play(); }catch(e){}
      launchConfetti();
      setTimeout(()=> { dlg.showModal(); celebrating=false; }, 4800);
    }
  }

  function makeDraggable(el){
    let dragging = false;
    function onDown(e){
      if(el.classList.contains('correct')) return;
      el.setPointerCapture?.(e.pointerId);
      dragging = true; el.classList.add('dragging'); move(e);
    }
    function move(e){
      if(!dragging) return;
      const pct = pxToPct({x:e.clientX, y:e.clientY}, stage);
      el.style.left = clamp(pct.left, 2, 98) + '%';
      el.style.top  = clamp(pct.top,  5, 95) + '%';
      el.style.transform = 'translate(-50%,-50%)';
    }
    function onUp(e){
      if(!dragging) return; dragging=false;
      el.releasePointerCapture?.(e.pointerId); el.classList.remove('dragging');
      const rect = el.getBoundingClientRect();
      const center = { x: rect.left + rect.width/2, y: rect.top + rect.height/2 };
      const type = el.dataset.type;
      if(type==='solid'  && within(dzSolid.getBoundingClientRect(), center))  collectInto(dzSolid, el);
      else if(type==='liquid' && within(dzLiquid.getBoundingClientRect(), center)) collectInto(dzLiquid, el);
      else if(type==='gas'    && within(dzGas.getBoundingClientRect(), center))    collectInto(dzGas, el);
      else { el.classList.add('wrong'); setTimeout(()=>el.classList.remove('wrong'), 260); msgEl.textContent='Oops! Try again.'; playBad(); }
    }
    el.addEventListener('pointerdown', onDown);
    window.addEventListener('pointermove', move);
    window.addEventListener('pointerup', onUp);
  }

  function scatter(){
    itemsLayer.innerHTML = '';
    CURRENT.forEach(it=>{
      const el = document.createElement('div');
      el.className = 'item'; el.dataset.type = it.type;
      el.innerHTML = `<span class="icon" aria-label="${it.name}">${it.icon}</span>`;
      const pos = avoidNetsPosition();
      el.style.left = pos.leftPct + '%'; el.style.top = pos.topPct + '%';
      el.style.transform = 'translate(-50%,-50%)';
      itemsLayer.appendChild(el);
      makeDraggable(el);
    });
  }

  function clearNets(){ dzSolid.innerHTML = ''; dzLiquid.innerHTML=''; dzGas.innerHTML=''; }

  function reset(){
    dlg.close();
    clearNets(); itemsLayer.innerHTML=''; scoreEl.textContent='0';
    msgEl.textContent='Drag each item into the correct net.';
    CURRENT = pickBatch(); scatter();
    // reset progress bars
    ['solid','liquid','gas'].forEach(id=>{
      const bar=document.getElementById('p-'+id);
      if(bar){ bar.querySelector('span').style.width='0%'; }
    });
  }

  // Controls
  $('#resetBtn').addEventListener('click', reset);
  $('#playAgainBtn').addEventListener('click', reset);

  // Fullscreen
  const fsBtn = $('#fsBtn');
  function inFS(){ return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement; }
  function reqFS(el){ (el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen).call(el); }
  function exitFS(){ (document.exitFullscreen || document.webkitExitFullscreen || document.mozCancelFullScreen || document.msExitFullscreen).call(document); }
  fsBtn.addEventListener('click', ()=>{
    const wrapper = document.querySelector('.poster-wrap');
    if(!inFS()){ reqFS(wrapper); fsBtn.textContent = '⤡ Exit Fullscreen'; }
    else{ exitFS(); fsBtn.textContent = '🖵 Fullscreen'; }
  });
  document.addEventListener('fullscreenchange', ()=>{
    fsBtn.textContent = inFS() ? '⤡ Exit Fullscreen' : '🖵 Fullscreen';
  });

  // Intro dialog
  const introDlg = document.getElementById('introDlg');
  const proceedBtn = document.getElementById('proceedBtn');
  introDlg.showModal();
  proceedBtn.addEventListener('click', ()=>{ introDlg.close(); reset(); });

})();