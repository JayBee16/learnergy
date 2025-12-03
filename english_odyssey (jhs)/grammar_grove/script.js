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

// Data loading
async function loadWords(){
  try{
    const res = await fetch('words.json', {cache:'no-store'});
    if(!res.ok) throw new Error('fetch fail');
    return await res.json();
  }catch(e){
    const el = document.getElementById('wordData');
    return JSON.parse(el.textContent || '{}');
  }
}

let WORD_POOLS = null;
let currentDifficulty = 7;
let goal = 0;
let score = 0;

function buildBins(categories){
  bins.innerHTML = '';
  const isWide = categories.length > 6;
  bins.classList.toggle('wide', isWide);
  categories.forEach((cat, i) => {
    const wrap = document.createElement('div');
    wrap.className = 'box';
    wrap.dataset.cat = cat;
    wrap.innerHTML = `<div class="label">${cap(cat)}</div>
                      <div class="dropzone" data-cat="${cat}">Drop here</div>`;
    if(isWide && i >= 5){
      // Center bottom row (boxes 5..7) into columns 2..4
      wrap.style.gridColumn = (i - 5 + 2) + ' / span 1';
    }
    bins.appendChild(wrap);
  });
}

function cap(s){ return s.charAt(0).toUpperCase()+s.slice(1); }

function sample(arr,count){
  const a=[...arr]; const out=[];
  while(out.length < count && a.length){
    const i = Math.floor(Math.random()*a.length);
    out.push(a.splice(i,1)[0]);
  }
  return out;
}

function scatter(words){
  itemsLayer.innerHTML='';
  const stageRect = document.querySelector('.stage').getBoundingClientRect();
  words.forEach(([w,cat])=>{
    const el=document.createElement('div');
    el.className='item';
    el.dataset.cat=cat;
    el.innerHTML=`<span class="icon">${w}</span>`;
    // Scatter on upper half only to avoid overlap with bottom bins
    const left = stageRect.width*0.12 + Math.random()*stageRect.width*0.72;
    const top  = stageRect.height*0.10 + Math.random()*stageRect.height*0.28; // 10%–38% of stage height
    el.style.left = left + 'px';
    el.style.top  = top + 'px';
    itemsLayer.appendChild(el);
    makeDraggable(el);
  });
}

// Drag + hover glow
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

function reject(el){
  el.classList.add('bad','shake');
  setTimeout(()=>el.classList.remove('bad','shake'),300);
}

function accept(zone, el){
  el.classList.add('correct');
  const check=document.createElement('span'); check.className='checkmark'; check.textContent='✔';
  el.appendChild(check);
  requestAnimationFrame(()=>{ el.classList.add('gone'); setTimeout(()=>el.remove(),240); });
  score++; scoreEl.textContent = String(score);
  if(score>=goal){
    try{ applause.currentTime=0; applause.play(); }catch(e){}
    confetti(); win.showModal();
  }
}

async function resetGame(){
  win.close();
  if(!window.WORD_POOLS){
    // Try fetch first, fallback to embedded JSON
    try{
      const res = await fetch('words.json', {cache:'no-store'});
      if(!res.ok) throw 0;
      window.WORD_POOLS = await res.json();
    }catch(_){
      const el = document.getElementById('wordData');
      window.WORD_POOLS = JSON.parse(el.textContent || '{}');
    }
  }
  score = 0; scoreEl.textContent='0';
  const pool = window.WORD_POOLS[String(currentDifficulty)];
  goal = pool.goal; goalEl.textContent = String(goal);
  buildBins(pool.categories);
  const selection = sample(pool.words, goal);
  scatter(selection);
}

// Controls
$('#resetBtn').addEventListener('click', resetGame);
$('#againBtn').addEventListener('click', resetGame);
$('#difficulty').addEventListener('change', e=>{
  currentDifficulty = parseInt(e.target.value,10);
  if (!intro.open) resetGame();
});

$('#startBtn').addEventListener('click', ()=>{
  intro.close();
  resetGame();
  if(!musicOn){
    bgMusic.play().then(()=>{ musicOn=true; $('#musicBtn').textContent='🔊 Music'; }).catch(()=>{});
  }
});
intro.showModal();
})();