(()=>{
const board=document.getElementById('board');
const tray=document.getElementById('pieces');
const finalizeBtn=document.getElementById('finalizeBtn');
const resetBtn=document.getElementById('resetBtn');
const introDlg=document.getElementById('introDlg');
const successDlg=document.getElementById('successDlg');
const musicBtn=document.getElementById('musicBtn');
const fsBtn=document.getElementById('fsBtn');

// Confetti
const confetti=document.getElementById('confetti');
const ctx=confetti.getContext('2d'); let W=0,H=0;
function sizeCanvas(){W=confetti.width=window.innerWidth; H=confetti.height=window.innerHeight;} sizeCanvas(); window.addEventListener('resize', sizeCanvas);
let confettiPieces=[]; function launchConfetti(){ confettiPieces=[]; for(let i=0;i<220;i++){ confettiPieces.push({x:Math.random()*W,y:-20,w:Math.random()*6+4,h:Math.random()*10+6,d:Math.random()*0.6+0.8,c:["#ff0","#0ff","#f0f","#0f0","#f00","#09f"][Math.floor(Math.random()*6)],r:Math.random()*3}); } animate(); setTimeout(()=>confettiPieces=[],4200); }
function animate(){ ctx.clearRect(0,0,W,H); confettiPieces.forEach(p=>{ctx.save();ctx.translate(p.x,p.y);ctx.rotate(p.r);ctx.fillStyle=p.c;ctx.fillRect(-p.w/2,-p.h/2,p.w,p.h);ctx.restore(); p.y+=p.d*5; p.r+=0.05; if(p.y>H)p.y=-10;}); if(confettiPieces.length) requestAnimationFrame(animate); }

// Audio
let applause; try{ applause=new Audio('applause.mp3'); }catch(e){ applause=null; }
let music; try{ music=new Audio('bgmusic.mp3'); music.loop=true; music.volume=0.5; }catch(e){ music=null; }
function updateMusicBtn(){ musicBtn.textContent = (music && !music.paused) ? '🔊' : '🔇'; }
musicBtn.addEventListener('click', async()=>{ try{ if(!music) return; if(music.paused){ await music.play(); } else { music.pause(); } updateMusicBtn(); }catch(e){} });
document.getElementById('startBtn').addEventListener('click', async()=>{ introDlg.close(); try{ if(music){ await music.play(); } }catch(e){} updateMusicBtn(); });

// Fullscreen
function inFS(){ return document.fullscreenElement; }
fsBtn.addEventListener('click',()=>{ const el=document.documentElement; if(!inFS()){ el.requestFullscreen?.(); } else { document.exitFullscreen?.(); } });
document.addEventListener('fullscreenchange',()=>{ fsBtn.textContent = inFS() ? '🡸' : '⛶'; });

// Zones
const THRESHOLD_RATIO=0.58; // sky above, land below
function metrics(){ const br=board.getBoundingClientRect(); return {x:br.left,y:br.top,w:br.width,h:br.height}; }

// Drag data
document.querySelectorAll('.piece').forEach(p=>{
  p.addEventListener('dragstart',e=>{
    e.dataTransfer.setData('text/plain', JSON.stringify({
      src:p.getAttribute('src'),
      zone:p.dataset.zone,
      w:parseFloat(p.dataset.w||'14'),
      h:parseFloat(p.dataset.h||'14'),
      alt:p.alt,
      multi:p.dataset.multi==='true'
    }));
  });
});

board.addEventListener('dragover',e=> e.preventDefault());

board.addEventListener('drop',e=>{
  e.preventDefault();
  let raw=e.dataTransfer.getData('text/plain'); if(!raw) return;
  const data=JSON.parse(raw);
  const {x,y,w,h}=metrics();
  const px=(e.clientX-x)/w; const py=(e.clientY-y)/h;
  const zone=(py<THRESHOLD_RATIO)?'sky':'land';
  if(zone!==data.zone){
    const piece=[...tray.querySelectorAll('.piece')].find(i=>i.getAttribute('src')===data.src);
    if(piece){ piece.animate([{transform:'translateY(0)'},{transform:'translateY(-6px)'},{transform:'translateY(0)'}],{duration:240}); }
    return;
  }
  // place
  const img=document.createElement('img');
  img.src=data.src; img.alt=data.alt; img.className='ghost';
  img.style.left=(px*100)+'%'; img.style.top=(py*100)+'%';
  img.style.width=(data.w)+'%'; img.style.height=(data.h)+'%'; img.style.objectFit='contain';
  board.appendChild(img);
  // per-piece rules: disable only if !multi
  const piece=[...tray.querySelectorAll('.piece')].find(i=>i.getAttribute('src')===data.src);
  if(piece && !data.multi){ piece.classList.add('placed-once'); piece.draggable=false; }
});

// Finalize
finalizeBtn.addEventListener('click',()=>{
  launchConfetti();
  try{ if(applause){ applause.currentTime=0; applause.play(); } }catch(e){};
  successDlg.showModal();
});

resetBtn.addEventListener('click',()=> location.reload());

// Intro open on load
introDlg.showModal();
document.getElementById('playAgainBtn').addEventListener('click',()=>{ successDlg.close(); location.reload(); });
})();