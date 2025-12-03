// Physics Forest — Force Finder (10 items, transparent icons)
(() => {
  const neededTotal = 10; const perBar = 5;
  const ITEMS = [
    // Push
    {icon:'🚪', name:'Close a door', action:'push'},
    {icon:'⚽', name:'Roll a ball', action:'push'},
    {icon:'🛒', name:'Push a cart', action:'push'},
    {icon:'📦', name:'Push a box', action:'push'},
    {icon:'🔘', name:'Press a button', action:'push'},
    {icon:'🧱', name:'Push a wall', action:'push'},
    {icon:'🪑', name:'Slide a chair', action:'push'},
    {icon:'🏀', name:'Bounce a ball forward', action:'push'},
    // Pull
    {icon:'🗄️', name:'Open a drawer', action:'pull'},
    {icon:'🪁', name:'Fly a kite', action:'pull'},
    {icon:'🛷', name:'Pull a wagon', action:'pull'},
    {icon:'🪢', name:'Pull a rope', action:'pull'},
    {icon:'🧳', name:'Drag luggage', action:'pull'},
    {icon:'🚪', name:'Open a door', action:'pull'},
    {icon:'🧵', name:'Pull thread', action:'pull'}
  ];

  const $ = s=>document.querySelector(s);
  const stage = $('#stage');
  const itemsLayer = $('#items');
  const dzPull = $('#drop-pull');
  const dzPush = $('#drop-push');
  const scoreEl = $('#score');
  const goalEl = $('#goal'); goalEl.textContent = String(neededTotal);

  // Music
  const music = new Audio('bgmusic.mp3'); music.loop = true;
  const applause = new Audio('applause.mp3');
  let musicOn = false;
  $('#musicBtn').addEventListener('click', ()=>{
    musicOn = !musicOn;
    $('#musicBtn').textContent = musicOn ? '🔊 Music' : '🔇 Music';
    if(musicOn) music.play().catch(()=>{}); else music.pause();
  });

  // Confetti (fullscreen)
  const canvas = $('#confetti'); const ctx = canvas.getContext('2d');
  let W=0, H=0; function resize(){ W=canvas.width=innerWidth; H=canvas.height=innerHeight; } resize(); addEventListener('resize', resize);
  let pieces=[]; function confetti(){ pieces=[]; for(let i=0;i<180;i++){ pieces.push({x:Math.random()*W,y:-Math.random()*H,w:4+Math.random()*6,h:6+Math.random()*8,c:['#ff0','#0ff','#f0f','#0f0','#f00','#09f'][Math.floor(Math.random()*6)],r:Math.random()*Math.PI,d:0.5+Math.random()*1});} animate(); setTimeout(()=>pieces=[],4200); }
  function animate(){ ctx.clearRect(0,0,W,H); for(const p of pieces){ ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.r); ctx.fillStyle=p.c; ctx.fillRect(-p.w/2,-p.h/2,p.w,p.h); ctx.restore(); p.y+=p.d*5; p.x+=Math.sin(p.y*0.02)*1.4; p.r+=0.02; if(p.y>H+10){ p.y=-10; p.x=Math.random()*W;} } if(pieces.length) requestAnimationFrame(animate); }

  // Audio FX
  let audioCtx; function ensureAudio(){ if(!audioCtx) audioCtx = new (window.AudioContext||window.webkitAudioContext)(); }
  function ding(){ ensureAudio(); const t=audioCtx.currentTime; const o=audioCtx.createOscillator(); const g=audioCtx.createGain(); o.type='sine'; o.frequency.value=880; o.connect(g); g.connect(audioCtx.destination); g.gain.setValueAtTime(0.0001,t); g.gain.exponentialRampToValueAtTime(0.5,t+.02); g.gain.exponentialRampToValueAtTime(0.0001,t+.2); o.start(t); o.stop(t+.22); }
  function buzz(){ ensureAudio(); const t=audioCtx.currentTime; const o=audioCtx.createOscillator(); const g=audioCtx.createGain(); o.type='square'; o.frequency.setValueAtTime(280,t); o.frequency.exponentialRampToValueAtTime(160,t+.22); o.connect(g); g.connect(audioCtx.destination); g.gain.setValueAtTime(0.001,t); g.gain.exponentialRampToValueAtTime(0.4,t+.02); g.gain.exponentialRampToValueAtTime(0.0001,t+.24); o.start(t); o.stop(t+.26); }

  function sample(n){
    const arr=[...ITEMS]; const out=[];
    while(out.length<n && arr.length){ out.push(arr.splice(Math.floor(Math.random()*arr.length),1)[0]); }
    return out;
  }

  function pset(which, val){ const span = which==='pull' ? document.querySelector('#p-pull > span') : document.querySelector('#p-push > span'); span.style.width = Math.min(100, val/perBar*100)+'%'; }

  let correct=0;
  let counts={pull:0,push:0};
  function setScore(v){ correct=v; scoreEl.textContent=String(v); if(v>=neededTotal){ try{applause.currentTime=0; applause.play();}catch(e){} confetti(); $('#win').showModal(); } }

  function clearBins(){ counts={pull:0,push:0}; document.getElementById('drop-pull').innerHTML=''; document.getElementById('drop-push').innerHTML=''; pset('pull',0); pset('push',0); }

  function makeDraggable(el){
    const stageRect = document.querySelector('.stage').getBoundingClientRect();
    let drag=false;
    function move(e){
      if(!drag) return;
      const halfW = el.offsetWidth/2;
      const halfH = el.offsetHeight/2;
      el.style.left = (e.clientX - stageRect.left - halfW) + 'px';
      el.style.top  = (e.clientY - stageRect.top  - halfH) + 'px';
    }
    function up(e){
      if(!drag) return;
      drag=false; el.classList.remove('dragging');
      const rect = el.getBoundingClientRect();
      const center={x:rect.left+rect.width/2,y:rect.top+rect.height/2};
      const inPull = within(document.getElementById('drop-pull').getBoundingClientRect(), center);
      const inPush = within(document.getElementById('drop-push').getBoundingClientRect(), center);
      if(inPull && el.dataset.action==='pull'){ accept(document.getElementById('drop-pull'), el); }
      else if(inPush && el.dataset.action==='push'){ accept(document.getElementById('drop-push'), el); }
      else { el.classList.add('bad','shake'); buzz(); setTimeout(()=>{ el.classList.remove('bad','shake'); },320); }
      removeEventListener('pointermove', move);
    }
    function down(e){
      drag=true; el.classList.add('dragging');
      move(e);
      addEventListener('pointermove', move);
      addEventListener('pointerup', up, {once:true});
    }
    el.addEventListener('pointerdown', down);
  }

  function within(rect, p){ return p.x>=rect.left && p.x<=rect.right && p.y>=rect.top && p.y<=rect.bottom; }

  function accept(zone, el){
    // zone is the target element (drop-pull/drop-push). We derive which bucket from dataset or id.
    el.classList.add('correct');
    ding();
    // Add a check badge then fade out and remove
    if(!el.querySelector('.checkmark')){
      const check = document.createElement('span'); check.className='checkmark'; check.textContent='✔'; el.appendChild(check);
    }
    // Increment counts and progress (without listing inside basket)
    const which = zone.id.includes('pull') ? 'pull' : 'push';
    counts[which] += 1;
    pset(which, counts[which]);
    // remove the item visually
    requestAnimationFrame(()=>{ el.classList.add('gone'); setTimeout(()=>{ el.remove(); }, 260); });
    setScore(correct+1);
  }

  // Click-to-match support
  let selected=null;
  function selectItem(el){ if(el.classList.contains('correct')) return; if(selected) selected.classList.remove('dragging'); selected=el; el.classList.add('dragging'); }
  dzPull.addEventListener('click', ()=>{ if(!selected) return; if(selected.dataset.action==='pull'){ accept(dzPull, selected); selected=null; } else { selected.classList.add('bad','shake'); buzz(); setTimeout(()=>selected.classList.remove('bad','shake'),320); } });
  dzPush.addEventListener('click', ()=>{ if(!selected) return; if(selected.dataset.action==='push'){ accept(dzPush, selected); selected=null; } else { selected.classList.add('bad','shake'); buzz(); setTimeout(()=>selected.classList.remove('bad','shake'),320); } });

  function scatter(){
    itemsLayer.innerHTML='';
    const items = sample(neededTotal);
    const area = document.querySelector('.stage').getBoundingClientRect();
    items.forEach(it=>{
      const el = document.createElement('div'); el.className='item'; el.dataset.action=it.action; el.title=it.name;
      el.innerHTML = `<span class="icon" role="img" aria-label="${it.name}">${it.icon}</span>`;
      // Avoid baskets area: place near middle band
      el.style.left = (area.width*0.2 + Math.random()*area.width*0.6) + 'px';
      el.style.top  = (area.height*0.18 + Math.random()*area.height*0.42) + 'px';
      itemsLayer.appendChild(el);
      el.addEventListener('click', ()=>selectItem(el));
      makeDraggable(el);
    });
  }

  function reset(){
    $('#win').close(); setScore(0); clearBins(); itemsLayer.innerHTML=''; scatter();
  }

  // UI controls
  $('#resetBtn').addEventListener('click', reset);
  $('#againBtn').addEventListener('click', reset);
  const fsBtn = $('#fsBtn');
  function inFS(){ return document.fullscreenElement; }
  fsBtn.addEventListener('click', ()=>{ const el=document.querySelector('.poster'); if(inFS()){ document.exitFullscreen(); } else { el.requestFullscreen?.(); } });
  document.addEventListener('fullscreenchange', ()=>{
    fsBtn.textContent = inFS() ? '⤡ Exit Fullscreen' : '🖵 Fullscreen';
  });

  // Intro + start
  const intro = $('#intro'); $('#startBtn').addEventListener('click', ()=>{ intro.close(); reset(); if(!musicOn){ music.play().then(()=>{musicOn=true; $('#musicBtn').textContent='🔊 Music';}).catch(()=>{}); } }); intro.showModal();
})();