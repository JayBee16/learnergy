window.SS_UTILS = (function(){
  function shuffle(arr){
    const a = arr.slice();
    for(let i=a.length-1;i>0;i--){
      const j = Math.floor(Math.random()*(i+1));
      [a[i],a[j]] = [a[j],a[i]];
    }
    return a;
  }
  function arraysEqual(a,b){
    if (a.length !== b.length) return false;
    for (let i=0;i<a.length;i++){ if (a[i]!==b[i]) return false; }
    return true;
  }
  function confetti(){
    const canvas = document.getElementById('confetti');
    const ctx = canvas.getContext('2d');
    const W = canvas.width = window.innerWidth;
    const H = canvas.height = window.innerHeight;
    const N = 200; const parts = [];
    const colors = ['#fbbf24','#22c55e','#38bdf8','#ef4444','#eab308','#a78bfa'];
    for(let i=0;i<N;i++){
      parts.push({
        x: Math.random()*W, y: -20 - Math.random()*H*0.5, r: 2 + Math.random()*4,
        c: colors[Math.floor(Math.random()*colors.length)],
        vx: -1 + Math.random()*2, vy: 2 + Math.random()*3,
        a: Math.random()*Math.PI*2, va: -0.1 + Math.random()*0.2
      });
    }
    let t=0, maxT=180;
    function draw(){
      ctx.clearRect(0,0,W,H);
      for(const p of parts){
        p.x += p.vx; p.y += p.vy; p.a += p.va; p.vy += 0.02;
        ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.a);
        ctx.fillStyle = p.c; ctx.fillRect(-p.r,-p.r, p.r*2, p.r*2);
        ctx.restore();
      }
      t++; if (t < maxT) requestAnimationFrame(draw); else ctx.clearRect(0,0,W,H);
    }
    draw();
  }
  return { shuffle, arraysEqual, confetti };
})();