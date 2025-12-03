
(() => {
const $ = s => document.querySelector(s);

// DOM
const bins = $('#bins');
const itemsLayer = $('#items');
const confettiCanvas = $('#confetti');
const scoreEl = $('#score');
const goalEl = $('#goal');
const intro = $('#intro');
const win = $('#win');
const bgMusic = $('#bgmusic');
const applause = $('#applause');
const timerEl = $('#timer');

// Music toggle
let musicOn = false;
$('#musicBtn').addEventListener('click', () => {
  musicOn = !musicOn;
  $('#musicBtn').textContent = musicOn ? '🔊 Music' : '🔇 Music';
  if (musicOn) bgMusic.play().catch(()=>{}); else bgMusic.pause();
});

// Fullscreen
$('#fsBtn').addEventListener('click', ()=>{
  const el=document.querySelector('.poster');
  if(document.fullscreenElement){ document.exitFullscreen(); }
  else{ el.requestFullscreen?.(); }
});

// Confetti (canvas)
const ctx = confettiCanvas.getContext('2d');
let W=0,H=0;
function resize(){ W=confettiCanvas.width=innerWidth; H=confettiCanvas.height=innerHeight; }
resize(); addEventListener('resize', resize);

let pieces=[];
function confetti(){
  pieces=[];
  for(let i=0;i<220;i++){
    pieces.push({ x: Math.random()*W, y: -Math.random()*H, w: 4+Math.random()*6, h: 6+Math.random()*8,
      c: ['#ff0','#0ff','#f0f','#0f0','#f00','#09f'][Math.floor(Math.random()*6)],
      r: Math.random()*Math.PI, d: 0.6+Math.random()*1.2 });
  }
  animate(); setTimeout(()=>pieces=[],4200);
}
function animate(){
  ctx.clearRect(0,0,W,H);
  for(const p of pieces){
    ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.r);
    ctx.fillStyle=p.c; ctx.fillRect(-p.w/2,-p.h/2,p.w,p.h); ctx.restore();
    p.y += p.d*5; p.x += Math.sin(p.y*0.02)*1.4; p.r += 0.02;
    if(p.y>H+10){ p.y=-10; p.x=Math.random()*W; }
  }
  if(pieces.length) requestAnimationFrame(animate);
}

// Helpers
function cap(s){ return s.charAt(0).toUpperCase()+s.slice(1); }
function sample(arr,count){
  const a=[...arr]; const out=[];
  while(out.length < count && a.length){
    const i = Math.floor(Math.random()*a.length);
    out.push(a.splice(i,1)[0]);
  }
  return out;
}
const labelMap = { biology:'🧬 Biology', chemistry:'⚗️ Chemistry', physics:'⚙️ Physics', earth:'🌋 Earth Science' };

function buildBins(categories){
  bins.innerHTML = '';
  categories.forEach((cat) => {
    const wrap = document.createElement('div');
    wrap.className = 'box';
    wrap.dataset.cat = cat;
    wrap.innerHTML = `<div class="label">${labelMap[cat] || cap(cat)}</div>
                      <div class="dropzone" data-cat="${cat}">Drop here</div>`;
    bins.appendChild(wrap);
  });
}

function scatter(words){
  itemsLayer.innerHTML='';
  const stageRect = document.querySelector('.stage').getBoundingClientRect();
  words.forEach(([w,cat])=>{
    const el=document.createElement('div');
    el.className='item';
    el.dataset.cat=cat;
    el.setAttribute('aria-label', `${w} — ${labelMap[cat]||cat}`);
    el.innerHTML=`<span class="icon">${w}</span>`;
    const left = stageRect.width*0.12 + Math.random()*stageRect.width*0.72;
    const top  = stageRect.height*0.10 + Math.random()*stageRect.height*0.28;
    el.style.left = left + 'px';
    el.style.top  = top + 'px';
    itemsLayer.appendChild(el);
    makeDraggable(el);
  });
}

function makeDraggable(el){
  const stageRect=document.querySelector('.stage').getBoundingClientRect();
  let drag=false;
  function move(e){
    if(!drag) return;
    const hw=el.offsetWidth/2, hh=el.offsetHeight/2;
    el.style.left=(e.clientX-stageRect.left-hw)+'px';
    el.style.top=(e.clientY-stageRect.top-hh)+'px';
    const rect=el.getBoundingClientRect();
    const center={x:rect.left+rect.width/2,y:rect.top+rect.height/2};
    document.querySelectorAll('.box, .dropzone').forEach(z=>z.classList.remove('hot','glow'));
    document.querySelectorAll('.dropzone').forEach(zone=>{
      const r=zone.getBoundingClientRect();
      if(center.x>=r.left && center.x<=r.right && center.y>=r.top && center.y<=r.bottom){
        zone.classList.add('glow'); zone.parentElement.classList.add('hot');
      }
    });
  }
  function up(e){
    if(!drag) return;
    drag=false; el.classList.remove('dragging');
    document.querySelectorAll('.box, .dropzone').forEach(z=>z.classList.remove('hot','glow'));
    const rect=el.getBoundingClientRect();
    const center={x:rect.left+rect.width/2,y:rect.top+rect.height/2};
    let dropped=false;
    document.querySelectorAll('.dropzone').forEach(zone=>{
      const r=zone.getBoundingClientRect();
      if(center.x>=r.left && center.x<=r.right && center.y>=r.top && center.y<=r.bottom){
        dropped=true;
        if(zone.dataset.cat===el.dataset.cat){ accept(zone,el); }
        else { reject(el); }
      }
    });
    if(!dropped) { reject(el); }
    removeEventListener('pointermove', move);
  }
  function down(e){ drag=true; el.classList.add('dragging'); move(e);
    addEventListener('pointermove', move); addEventListener('pointerup', up, {once:true}); }
  el.addEventListener('pointerdown', down);
}

// Lives
let lives = 2;
function renderLives(){
  const el = document.getElementById('lives');
  if(!el) return;
  const hearts = el.querySelectorAll('.heart');
  hearts.forEach((h,i)=>{
    h.classList.toggle('off', i >= lives);
    h.textContent = i < lives ? '❤️' : '🖤';
  });
}

function reject(el){
  lives = Math.max(0, lives-1);
  renderLives();
  el.classList.add('bad','shake');
  setTimeout(()=>el.classList.remove('bad','shake'),300);
  if(lives<=0){
    win.querySelector('h2').textContent='💀 Failed';
    win.querySelector('p').textContent='You made two mistakes. Try again?';
    win.showModal();
  }
}

function accept(zone, el){
  el.classList.add('correct');
  const check=document.createElement('span'); check.className='checkmark'; check.textContent='✔';
  el.appendChild(check);
  requestAnimationFrame(()=>{ el.classList.add('gone'); setTimeout(()=>el.remove(),240); });
  score++; scoreEl.textContent = String(score);
  if(score>=goal){
    try{ applause.currentTime=0; applause.play(); }catch(e){}
    confetti(); win.querySelector('h2').textContent='🧠 Cognitive fireworks!';
    win.querySelector('p').textContent='Neurons firing perfectly.';
    win.showModal();
  }
}

function getPoolsSync(){
  const el = document.getElementById('topicData');
  try{ return JSON.parse(el.textContent || '{}'); }catch(e){ console.error('JSON parse failed', e); return {}; }
}

// Timer
let timerId = null;
let timeLeft = 0;
function setTimer(sec){
  clearInterval(timerId);
  timeLeft = sec;
  if(sec<=0){ timerEl.textContent = ''; return; }
  timerEl.textContent = `⏱️ ${timeLeft}s`;
  timerId = setInterval(()=>{
    timeLeft--; timerEl.textContent = `⏱️ ${timeLeft}s`;
    if(timeLeft<=0){
      clearInterval(timerId);
      win.querySelector('h2').textContent = '⏳ Time Up!';
      win.querySelector('p').textContent = 'Round ended. Try again?';
      win.showModal();
    }
  }, 1000);
}

// Pools
let currentGrade = 7;
let goal = 0;
let score = 0;
let POOLS = null;

function uniqueSample(words, n){
  const bag = [...words];
  // avoid duplicates visually by excluding already placed
  const out = [];
  while(out.length < n && bag.length){
    const i = Math.floor(Math.random()*bag.length);
    out.push(bag.splice(i,1)[0]);
  }
  return out;
}

function resetGame(){
  win.close();
  if(!POOLS){ POOLS = getPoolsSync(); }
  score = 0; scoreEl.textContent='0';
  lives = 2; renderLives();
  const pool = POOLS[String(currentGrade)];
  goal = pool.goal; goalEl.textContent = String(goal);
  buildBins(pool.categories);
  // balanced pick: at least 1 per category then fill remaining from pool
  const byCat = {};
  for(const [w,c] of pool.words){ (byCat[c] ||= []).push([w,c]); }
  const picks = [];
  for(const c of pool.categories){
    if((byCat[c]||[]).length){ picks.push(...uniqueSample(byCat[c],1)); }
  }
  const remaining = 6 - picks.length;
  const restWords = pool.words.filter(x => !picks.find(p=>p[0]===x[0]));
  picks.push(...uniqueSample(restWords, Math.max(0, remaining)));
  scatter(picks);
  setTimer(pool.timer || 0);
}

// Controls
$('#resetBtn').addEventListener('click', resetGame);
$('#againBtn').addEventListener('click', resetGame);
$('#grade').addEventListener('change', e=>{
  currentGrade = parseInt(e.target.value,10);
  if (!intro.open) resetGame();
});

$('#startBtn').addEventListener('click', ()=>{
  intro.close();
  resetGame();
  if(!musicOn){
    bgMusic.play().then(()=>{ musicOn=true; $('#musicBtn').textContent='🔊 Music'; }).catch(()=>{});
  }
});
try{ intro.showModal(); }catch(e){ intro.setAttribute('open',''); }

})();
