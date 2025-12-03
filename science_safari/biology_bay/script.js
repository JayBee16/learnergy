// Biology Bay — overlay v4.1 (stable): confetti + applause + dialog after round
(() => {

  /* ⭐ POINT AWARD FUNCTION + DEBUG LOGS */
  function awardPoints(points) {
    console.log('[BiologyBay] awardPoints called with:', points);

    // Absolute path based on: http://localhost/Learnergy/OnlineClassroom/...
    fetch('/Learnergy/OnlineClassroom/award_points.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'points=' + encodeURIComponent(points)
    })
      .then(r => r.text())
      .then(txt => {
        console.log('[BiologyBay] awardPoints response:', txt);
      })
      .catch(err => {
        console.error('[BiologyBay] awardPoints ERROR:', err);
      });
  }
  /* END INSERT */

  // --- Pool for random batches ---
  const POOL = [
    { key:'dog', icon:'🐶', type:'living' },
    { key:'cat', icon:'🐱', type:'living' },
    { key:'rabbit', icon:'🐰', type:'living' },
    { key:'lion', icon:'🦁', type:'living' },
    { key:'bird', icon:'🐦', type:'living' },
    { key:'fish', icon:'🐟', type:'living' },
    { key:'butterfly', icon:'🦋', type:'living' },
    { key:'tree', icon:'🌳', type:'living' },
    { key:'flower', icon:'🌸', type:'living' },
    { key:'mushroom', icon:'🍄', type:'living' },
    { key:'rock', icon:'🪨', type:'nonliving' },
    { key:'chair', icon:'🪑', type:'nonliving' },
    { key:'pencil', icon:'✏️', type:'nonliving' },
    { key:'book', icon:'📘', type:'nonliving' },
    { key:'ball', icon:'⚽', type:'nonliving' },
    { key:'robot', icon:'🤖', type:'nonliving' },
    { key:'car', icon:'🚗', type:'nonliving' },
    { key:'clock', icon:'⏰', type:'nonliving' },
    { key:'camera', icon:'📷', type:'nonliving' },
    { key:'cloud', icon:'☁️', type:'nonliving' },
  ];

  // --- Shortcuts ---
  const $  = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));

  const stage      = $('#stage');
  const itemsLayer = $('#itemsLayer');
  const dropLiving = $('#drop-living');
  const dropNon    = $('#drop-nonliving');
  const msgEl      = $('#message');
  const scoreEl    = $('#score');
  const dlg        = $('#successDlg');

  // --- Audio: OK triad + bad buzzer + applause mp3 ---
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
  function playOK(){ 
    tone(880,0.18,'sine',0.45,0); 
    tone(1108,0.16,'triangle',0.35,0.02); 
    tone(1319,0.14,'sine',0.28,0.04); 
  }
  function playBad(){
    ensureAudio();
    const t0 = audioCtx.currentTime;
    const o = audioCtx.createOscillator(), g = audioCtx.createGain();
    o.type='square'; o.frequency.setValueAtTime(360, t0);
    o.frequency.exponentialRampToValueAtTime(160, t0 + 0.25);
    g.gain.setValueAtTime(0.001, t0); 
    g.gain.exponentialRampToValueAtTime(0.5, t0 + 0.02);
    g.gain.exponentialRampToValueAtTime(0.0001, t0 + 0.27);
    o.connect(g); g.connect(audioCtx.destination); 
    o.start(t0); o.stop(t0 + 0.3);
  }
  const applause = new Audio('applause.mp3');

  // --- Confetti canvas ---
  const confetti = $('#confetti');
  const ctx = confetti.getContext('2d');
  let W=0, H=0;
  function resizeCanvas(){ 
    W = confetti.width  = confetti.offsetWidth; 
    H = confetti.height = confetti.offsetHeight; 
  }
  window.addEventListener('resize', resizeCanvas); 
  resizeCanvas();
  let confettiPieces = [];
  function launchConfetti(){
    confettiPieces = [];
    for(let i=0;i<160;i++){
      confettiPieces.push({
        x: Math.random()*W,
        y: Math.random()*H - H,
        w: Math.random()*6+4,
        h: Math.random()*10+6,
        d: Math.random()*0.6+0.8,
        color: ["#ff0","#0ff","#f0f","#0f0","#f00","#09f"][Math.floor(Math.random()*6)],
        tilt: Math.random()*0.6-0.3,
        rot: Math.random()*Math.PI
      });
    }
    animateConfetti();
    setTimeout(()=> confettiPieces=[], 4200);
  }
  function animateConfetti(){
    ctx.clearRect(0,0,W,H);
    confettiPieces.forEach(p=>{
      ctx.save();
      ctx.translate(p.x,p.y); ctx.rotate(p.rot);
      ctx.fillStyle = p.color;
      ctx.fillRect(-p.w/2,-p.h/2,p.w,p.h);
      ctx.restore();
      p.y += p.d*5;
      p.x += Math.sin(p.y*0.02)*1.4;
      p.rot += p.tilt*0.2;
      if(p.y>H+20){ p.y = -10; p.x = Math.random()*W; }
    });
    if(confettiPieces.length>0) requestAnimationFrame(animateConfetti);
  }

  // --- Utils ---
  function rand(min,max){ return Math.random()*(max-min)+min; }
  function clamp(v,min,max){ return Math.min(max, Math.max(min, v)); }
  function pxToPct({x,y}, container){
    const r = container.getBoundingClientRect();
    return { 
      left: ( (x - r.left) / r.width ) * 100,
      top:  ( (y - r.top)  / r.height) * 100 
    };
  }
  function withinZonePoint(elCenter, zoneRect){
    return (
      elCenter.x >= zoneRect.left && elCenter.x <= zoneRect.right &&
      elCenter.y >= zoneRect.top  && elCenter.y <= zoneRect.bottom
    );
  }
  function rectsOverlap(a,b){
    return !(a.right < b.left || a.left > b.right || a.bottom < b.top || a.top > b.bottom);
  }

  // --- Batch + scatter ---
  function pickBatch(){
    const living = POOL.filter(i=>i.type==='living');
    const non    = POOL.filter(i=>i.type==='nonliving');
    const shuffle = arr => arr.sort(()=> Math.random()-0.5);
    const L = shuffle(living).slice(0,5);
    const N = shuffle(non).slice(0,5);
    return shuffle([...L, ...N]);
  }
  function avoidNetsPosition(){
    const zones = [dropLiving.getBoundingClientRect(), dropNon.getBoundingClientRect()];
    const stageRect = stage.getBoundingClientRect();
    let tries = 0;
    while(tries++ < 500){
      const leftPct = rand(15, 85), topPct = rand(18, 78);
      const x = stageRect.left + stageRect.width * leftPct/100;
      const y = stageRect.top  + stageRect.height* topPct/100;
      const iconRect = { left:x-34, right:x+34, top:y-34, bottom:y+34 };
      const over = zones.some(z=> rectsOverlap(iconRect, z));
      if(!over) return {leftPct, topPct};
    }
    return {leftPct:50, topPct:50};
  }

  function placedCount(){ return $$('.item.correct').length; }
  function setScore(){ scoreEl.textContent = placedCount(); }

  // --- Gameplay ---
  let CURRENT_BATCH = [];
  let celebrating = false;

  function collectInto(zone, el){
    const rX = 12 + Math.random()*76;
    const rY = 24 + Math.random()*56;
    el.style.left = rX + '%';
    el.style.top  = rY + '%';
    el.style.transform = 'translate(-50%,-50%)';
    el.classList.add('correct');
    zone.appendChild(el);
    setScore();
    msgEl.textContent = 'Great job!';
    playOK();

    /* ⭐ WIN CHECK */
    if(!celebrating && placedCount() >= 10){
      celebrating = true;

      console.log('[BiologyBay] WIN condition reached, calling awardPoints(20)');
      awardPoints(20);

      try{ applause.currentTime=0; applause.play(); }catch(e){}
      launchConfetti();
      setTimeout(()=> { dlg.showModal(); celebrating=false; }, 5000);
    }
    /* END WIN CHECK */
  }

  function makeDraggable(el){
    let dragging = false;
    function onPointerDown(e){
      if(el.classList.contains('correct')) return;
      el.setPointerCapture?.(e.pointerId);
      dragging = true;
      el.classList.add('dragging');
      moveWithPointer(e);
    }
    function moveWithPointer(e){
      if(!dragging) return;
      const pct = pxToPct({x:e.clientX, y:e.clientY}, stage);
      el.style.left = clamp(pct.left, 2, 98) + '%';
      el.style.top  = clamp(pct.top,  5, 95) + '%';
      el.style.transform = 'translate(-50%,-50%)';
    }
    function onPointerUp(e){
      if(!dragging) return;
      dragging = false;
      el.releasePointerCapture?.(e.pointerId);
      el.classList.remove('dragging');

      const type = el.dataset.type;
      const elRect = el.getBoundingClientRect();
      const elCenter = { x: elRect.left + elRect.width/2, y: elRect.top + elRect.height/2 };
      const livRect = dropLiving.getBoundingClientRect();
      const nonRect = dropNon.getBoundingClientRect();
      if(type === 'living' && withinZonePoint(elCenter, livRect)){
        collectInto(dropLiving, el);
      }else if(type === 'nonliving' && withinZonePoint(elCenter, nonRect)){
        collectInto(dropNon, el);
      }else{
        el.classList.add('wrong');
        setTimeout(()=> el.classList.remove('wrong'), 250);
        msgEl.textContent = 'Oops! Try again.';
        playBad();
      }
    }
    el.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('pointermove', moveWithPointer);
    window.addEventListener('pointerup', onPointerUp);
  }

  function scatter(){
    itemsLayer.innerHTML = '';
    CURRENT_BATCH.forEach((it,i)=>{
      const icon = document.createElement('div');
      icon.className = 'item';
      icon.dataset.type = it.type;
      icon.innerHTML = `<span class="icon" aria-label="${it.key}">${it.icon}</span>`;
      const pos = avoidNetsPosition();
      icon.style.left = pos.leftPct + '%';
      icon.style.top  = pos.topPct + '%';
      icon.style.transform = 'translate(-50%,-50%)';
      itemsLayer.appendChild(icon);
      makeDraggable(icon);
    });
  }

  function clearNets(){
    dropLiving.innerHTML = '';
    dropNon.innerHTML = '';
  }

  function reset(){
    dlg.close();
    clearNets();
    itemsLayer.innerHTML = '';
    scoreEl.textContent = '0';
    msgEl.textContent = 'Drag each item into the correct net.';
    CURRENT_BATCH = pickBatch();
    scatter();
  }

  // para gumana kung may onclick="reset()" sa HTML
  window.reset = reset;

  $('#resetBtn').addEventListener('click', reset);
  $('#playAgainBtn').addEventListener('click', reset);

  // Fullscreen
  const fsBtn = $('#fsBtn');
  function inFS(){ 
    return document.fullscreenElement || 
           document.webkitFullscreenElement || 
           document.mozFullScreenElement || 
           document.msFullscreenElement; 
  }
  function reqFS(el){ 
    (el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen).call(el); 
  }
  function exitFS(){ 
    (document.exitFullscreen || document.webkitExitFullscreen || document.mozCancelFullScreen || document.msExitFullscreen).call(document); 
  }
  fsBtn.addEventListener('click', ()=>{
    const wrapper = document.querySelector('.poster-wrap');
    if(!inFS()){ 
      reqFS(wrapper); 
      fsBtn.textContent = '⤡ Exit Fullscreen'; 
    }
    else { 
      exitFS(); 
      fsBtn.textContent = '🖵 Fullscreen'; 
    }
  });
  document.addEventListener('fullscreenchange', ()=>{
    fsBtn.textContent = inFS() ? '⤡ Exit Fullscreen' : '🖵 Fullscreen';
  });

  // Init
  reset();
})();
