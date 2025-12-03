// v11 — placeholder correct SFX + fruit splits
(() => {
  const questionEl = document.getElementById('question');
  const scoreEl = document.getElementById('score');
  const timerEl = document.getElementById('timer');
  const livesEl = document.getElementById('lives');
  const progressEl = document.getElementById('progress');
  const playfield = document.getElementById('playfield');
  const overlay = document.getElementById('overlay');
  const endScreen = document.getElementById('endScreen');
  const endTitle = document.getElementById('endTitle');
  const endMessage = document.getElementById('endMessage');
  const finalScore = document.getElementById('finalScore');
  const finalTime = document.getElementById('finalTime');
  const startBtn = document.getElementById('startBtn');
  const restartBtn = document.getElementById('restartBtn');
  const sliceCanvas = document.getElementById('sliceCanvas');
  const ctx = sliceCanvas.getContext('2d');
  const bgm = document.getElementById('bgm');
  const sfxCorrectAudio = document.getElementById('sfxCorrect');
  const soundToggle = document.getElementById('soundToggle');

  function resizeCanvas() {
    const rect = playfield.getBoundingClientRect();
    sliceCanvas.width = rect.width;
    sliceCanvas.height = rect.height;
    recomputeLanes();
  }
  window.addEventListener('resize', resizeCanvas);

  // --- Audio (SFX + BGM + toggle) ---
  let audioCtx;
  let soundEnabled = true;
  function initAudio() {
    if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    if (bgm && bgm.src && soundEnabled) { bgm.volume = 0.25; bgm.play().catch(()=>{}); }
    if (sfxCorrectAudio) sfxCorrectAudio.muted = !soundEnabled;
  }
  function playIfEnabled(fn) { if (soundEnabled) fn(); }
  function toggleSound() {
    soundEnabled = !soundEnabled;
    soundToggle.setAttribute('aria-pressed', String(soundEnabled));
    soundToggle.textContent = soundEnabled ? '🔊 Sound' : '🔇 Sound Off';
    if (bgm) { if (soundEnabled) bgm.play().catch(()=>{}); else bgm.pause(); }
    if (sfxCorrectAudio) sfxCorrectAudio.muted = !soundEnabled;
  }

  function osc({freq=440, dur=0.08, type='sine', gain=0.15}={}) {
    if (!audioCtx || !soundEnabled) return;
    const o = audioCtx.createOscillator(); const g = audioCtx.createGain();
    o.type = type; o.frequency.value = freq; g.gain.value = gain;
    o.connect(g).connect(audioCtx.destination);
    const t = audioCtx.currentTime; o.start(t); o.stop(t + dur);
    g.gain.setValueAtTime(gain, t); g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
  }
  const sfxMiss = () => { playIfEnabled(() => osc({freq:180,dur:0.12,type:'sawtooth',gain:0.18})); };
  const sfxSlice= () => { playIfEnabled(() => osc({freq:900,dur:0.05,type:'square',gain:0.06})); };
  function playCorrectSFX() {
    if (!soundEnabled || !sfxCorrectAudio) return;
    try { sfxCorrectAudio.currentTime = 0; sfxCorrectAudio.play(); } catch(e) {}
  }

  // --- State ---
  let lives, score, timer, timerInterval, currentIndex, questions;
  let playing = false;
  let hitSet = new Set();
  let slicing = false;
  let lastPoint = null;

  // Lanes (no overlap)
  const tokenSize = 92, laneGap = 18;
  let lanes = [];
  let laneWidth = tokenSize + laneGap;

  function recomputeLanes() {
    const w = playfield.getBoundingClientRect().width;
    const count = Math.max(3, Math.floor(w / laneWidth));
    lanes = [];
    const totalWidth = count * laneWidth;
    const startX = Math.max(12, (w - totalWidth)/2);
    for (let i=0;i<count;i++) lanes.push({ x: Math.round(startX + i*laneWidth), lastDelay: 0 });
  }

  function setLives(n) { lives = n; livesEl.innerHTML = '❤️'.repeat(Math.max(0,lives)) + '🖤'.repeat(Math.max(0,3 - lives)); }
  function setScore(n) { score = n; scoreEl.textContent = `Score: ${score}`; }
  function setProgress(i, total) { progressEl.textContent = `Problem ${i}/${total}`; }
  function resetTimer() {
    timer = 0; timerEl.textContent = `Time: 0s`;
    if (timerInterval) clearInterval(timerInterval);
    timerInterval = setInterval(() => { timer += 1; timerEl.textContent = `Time: ${timer}s`; }, 1000);
  }

  function generateBank() {
    const bank = [];
    for (let i = 0; i < 60; i++) { const a = randInt(2, 60); const b = randInt(2, 39); bank.push({ type: '+', q: `${a} + ${b} = ?`, ans: a + b }); }
    for (let i = 0; i < 60; i++) { const a = randInt(10, 99); const b = randInt(1, a-1); bank.push({ type: '-', q: `${a} − ${b} = ?`, ans: a - b }); }
    for (let i = 0; i < 50; i++) { const a = randInt(2, 12); const b = randInt(2, 12); bank.push({ type: '×', q: `${a} × ${b} = ?`, ans: a * b }); }
    for (let i = 0; i < 50; i++) { const b = randInt(2, 12); const ans = randInt(2, 12); const a = b * ans; bank.push({ type: '÷', q: `${a} ÷ ${b} = ?`, ans }); }
    return bank;
  }
  const pick20 = (bank) => bank.slice().sort(()=>Math.random()-0.5).slice(0,20);
  const randInt = (min,max) => Math.floor(Math.random()*(max-min+1))+min;
  function shuffle(arr){ for(let i=arr.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [arr[i],arr[j]]=[arr[j],arr[i]];} return arr; }

  function startGame() {
    playing = true;
    overlay.classList.remove('visible'); endScreen.classList.remove('visible');
    playfield.querySelectorAll('.falling-number,.confetti-piece').forEach(n => n.remove());
    hitSet.clear();
    setLives(3); setScore(0); setProgress(0, 20); resetTimer();
    questions = pick20(generateBank());
    currentIndex = 0;
    resizeCanvas(); clearTrail(); initAudio();
    nextQuestion();
  }

  function endGame(win) {
    playing = false;
    clearInterval(timerInterval);
    playfield.querySelectorAll('.falling-number').forEach(n => n.remove());
    endTitle.textContent = win ? '🎉 Congratulations!' : '💀 Game Over';
    endMessage.textContent = win ? 'You sliced through all 20 problems like a true Number Ninja!' : 'You lost all your lives. Better luck next time!';
    finalScore.textContent = `Final Score: ${score}`;
    finalTime.textContent = `Total Time: ${timer}s`;
    endScreen.classList.add('visible');
  }

  function nextQuestion() {
    if (currentIndex >= 20) { endGame(true); return; }
    const { q, ans } = questions[currentIndex];
    questionEl.textContent = q;
    setProgress(currentIndex + 1, 20);
    spawnSet(ans);
  }

  // SVG fruit
  function fruitSVG(kind) {
    const ns='http://www.w3.org/2000/svg';
    const svg=document.createElementNS(ns,'svg'); svg.setAttribute('viewBox','0 0 100 100'); svg.classList.add('fruitSvg');
    const defs=document.createElementNS(ns,'defs'); const radGrad=document.createElementNS(ns,'radialGradient');
    radGrad.setAttribute('id','g'+Math.random().toString(36).slice(2));
    radGrad.innerHTML=`<stop offset="0%" stop-color="rgba(255,255,255,0.6)"/><stop offset="70%" stop-color="rgba(255,255,255,0)"/>`;
    defs.appendChild(radGrad); svg.appendChild(defs);
    const baseCircle=(fill,stroke)=>{ const c=document.createElementNS(ns,'circle'); c.setAttribute('cx','50'); c.setAttribute('cy','55'); c.setAttribute('r','40'); c.setAttribute('fill',fill); c.setAttribute('stroke',stroke); c.setAttribute('stroke-width','3'); return c; };
    const shine=()=>{ const s=document.createElementNS(ns,'ellipse'); s.setAttribute('cx','35'); s.setAttribute('cy','40'); s.setAttribute('rx','14'); s.setAttribute('ry','10'); s.setAttribute('fill','url(#'+radGrad.id+')'); return s; };
    const stem=()=>{ const st=document.createElementNS(ns,'path'); st.setAttribute('d','M50,15 C48,8 60,8 58,15'); st.setAttribute('stroke','#3a2d12'); st.setAttribute('stroke-width','5'); st.setAttribute('fill','none'); return st; };
    const leaf=()=>{ const lf=document.createElementNS(ns,'path'); lf.setAttribute('d','M60,18 C78,10 85,30 68,28 Z'); lf.setAttribute('fill','#2faa4a'); lf.setAttribute('stroke','#1f7a34'); lf.setAttribute('stroke-width','2'); return lf; };
    const randRange=(a,b)=>a+Math.random()*(b-a);
    if (kind==='apple'){ svg.appendChild(baseCircle('#e3473f','#a11a1a')); svg.appendChild(stem()); svg.appendChild(leaf()); svg.appendChild(shine()); }
    else if (kind==='orange'){ const c=baseCircle('#f4a63a','#b86a09'); svg.appendChild(c); const pores=document.createElementNS(ns,'g'); for(let i=0;i<25;i++){ const p=document.createElementNS(ns,'circle'); p.setAttribute('cx', String(50 + Math.cos(i)*randRange(-25,25))); p.setAttribute('cy', String(55 + Math.sin(i)*randRange(-25,25))); p.setAttribute('r','1.2'); p.setAttribute('fill','rgba(0,0,0,0.15)'); pores.appendChild(p);} svg.appendChild(pores); svg.appendChild(stem()); svg.appendChild(shine()); }
    else if (kind==='watermelon'){ const outer=baseCircle('#0aa06e','#046040'); svg.appendChild(outer); for(let i=0;i<8;i++){ const stripe=document.createElementNS(ns,'path'); stripe.setAttribute('d',`M ${30+i*8},18 C ${22+i*8},40 ${22+i*8},70 ${30+i*8},92`); stripe.setAttribute('stroke','#076a49'); stripe.setAttribute('stroke-width','6'); stripe.setAttribute('opacity','0.6'); stripe.setAttribute('fill','none'); svg.appendChild(stripe);} svg.appendChild(stem()); svg.appendChild(shine()); }
    else if (kind==='blueberry'){ const c=baseCircle('#5870e0','#1f2a7a'); svg.appendChild(c); const crown=document.createElementNS(ns,'polygon'); crown.setAttribute('points','40,25 50,20 60,25 55,35 45,35'); crown.setAttribute('fill','#2e3da8'); svg.appendChild(crown); svg.appendChild(shine()); }
    else if (kind==='grape'){ const group=document.createElementNS(ns,'g'); for(let r=0;r<3;r++){ for(let c2=0;c2<3;c2++){ const b=document.createElementNS(ns,'circle'); b.setAttribute('cx', String(40 + c2*14 + (r%2)*7)); b.setAttribute('cy', String(40 + r*14)); b.setAttribute('r','9'); b.setAttribute('fill','#8c38c9'); b.setAttribute('stroke','#5c1e8f'); b.setAttribute('stroke-width','2'); group.appendChild(b); } } svg.appendChild(group); svg.appendChild(shine()); }
    else if (kind==='banana'){ const body=document.createElementNS(ns,'path'); body.setAttribute('d','M20,70 C30,20 80,30 80,70 C70,80 30,85 20,70 Z'); body.setAttribute('fill','#f1d14b'); body.setAttribute('stroke','#b89412'); body.setAttribute('stroke-width','3'); svg.appendChild(body); svg.appendChild(shine()); }
    else { svg.appendChild(baseCircle('#e3473f','#a11a1a')); svg.appendChild(stem()); svg.appendChild(leaf()); svg.appendChild(shine()); }
    return svg;
  }
  const fruitTypes = ['apple','orange','watermelon','blueberry','grape','banana'];

  function spawnSet(correctAnswer) {
    playfield.querySelectorAll('.falling-number').forEach(n => n.remove());
    hitSet.clear();

    const lanesCount = Math.max(3, lanes.length);
    const count = Math.min(randInt(7, 9), lanesCount);

    const options = new Set([correctAnswer]);
    while (options.size < count) {
      let d = correctAnswer + randInt(-15, 15);
      if (d === correctAnswer || d < -80) continue;
      if (Math.random() < 0.3) d += randInt(1, 9);
      options.add(d);
    }
    const values = shuffle([...options]);
    const ci = randInt(0, values.length-1);
    values[ci] = correctAnswer;

    const laneIndices = [...Array(lanes.length).keys()]; shuffle(laneIndices);
    const chosenLanes = laneIndices.slice(0, values.length);

    values.forEach((val, i) => {
      const laneIdx = chosenLanes[i];
      const lane = lanes[laneIdx];

      const token = document.createElement('div');
      token.className = 'falling-number';
      token.style.left = lane.x + 'px';
      const dur = (Math.random()*1.6 + 3.0).toFixed(2); // 3.0–4.6s
      lane.lastDelay = (lane.lastDelay + Math.random()*0.8) % 1.6;
      token.style.setProperty('--dur', dur + 's');
      token.style.setProperty('--delay', lane.lastDelay.toFixed(2) + 's');

      const kind = fruitTypes[randInt(0, fruitTypes.length-1)];
      const svg = fruitSVG(kind);
      const label = document.createElement('div');
      label.className = 'numLabel';
      label.textContent = String(val);
      token.appendChild(svg); token.appendChild(label);
      if (val === correctAnswer) token.dataset.correct = '1';
      playfield.appendChild(token);
    });
  }

  function confettiFullscreen() {
    const rect = playfield.getBoundingClientRect();
    const pieces = 120;
    for (let i=0; i<pieces; i++) {
      const p = document.createElement('div');
      const size = Math.floor(Math.random()*5)+4;
      p.className = 'confetti-piece';
      p.style.width = size+'px'; p.style.height = size+'px';
      const startX = Math.floor(Math.random()*rect.width);
      const startY = Math.floor(Math.random()*60) - 60;
      p.style.left = startX+'px'; p.style.top = startY+'px';
      p.style.background = `hsl(${Math.random()*360},90%,60%)`;
      playfield.appendChild(p);
      let vy = (2 + Math.random()*2) * 0.4;
      let vx = (Math.random()*2 - 1) * 1.0;
      let rot = Math.random()*360;
      let life = Math.floor(Math.random()*60) + 80;
      const tick = () => {
        vy += 0.02;
        const age = (140 - life);
        const nx = startX + vx*age;
        const ny = startY + vy*age;
        p.style.transform = `translate(${nx}px, ${ny}px) rotate(${rot}deg)`;
        rot += 6; life--;
        if (life>0) requestAnimationFrame(tick); else p.remove();
      };
      requestAnimationFrame(tick);
    }
  }

  // --- Fruit split helper ---
  function splitFruit(original) {
    const svg = original.querySelector('svg');
    if (!svg) return;
    const pfRect = playfield.getBoundingClientRect();
    const r = original.getBoundingClientRect();
    const x = r.left - pfRect.left;
    const y = r.top - pfRect.top;

    const container = document.createElement('div');
    container.className = 'split-container';
    container.style.left = x + 'px';
    container.style.top = y + 'px';

    const left = document.createElement('div'); left.className = 'fruit-half left';
    const right = document.createElement('div'); right.className = 'fruit-half right';

    const leftSvg = svg.cloneNode(true);
    const rightSvg = svg.cloneNode(true);
    left.appendChild(leftSvg);
    right.appendChild(rightSvg);
    container.appendChild(left); container.appendChild(right);
    playfield.appendChild(container);

    left.style.animation = 'splitLeft .7s ease-out forwards';
    right.style.animation = 'splitRight .7s ease-out forwards';

    setTimeout(() => container.remove(), 750);
  }

  // Slicing
  function playfieldRect() { return playfield.getBoundingClientRect(); }
  function startSlice(x, y) { slicing = true; hitSet.clear(); lastPoint = {x,y}; playIfEnabled(sfxSlice); }
  function endSlice() { slicing = false; lastPoint = null; }
  function drawLine(from, to) { ctx.lineCap='round'; ctx.lineJoin='round'; ctx.lineWidth=8; ctx.strokeStyle='rgba(255,255,255,0.9)'; ctx.beginPath(); ctx.moveTo(from.x, from.y); ctx.lineTo(to.x, to.y); ctx.stroke(); }
  function clearTrail() { ctx.clearRect(0,0,sliceCanvas.width, sliceCanvas.height); }

  function handleSliceAt(x, y) {
    const samples = 7; const from = lastPoint;
    for (let i = 1; i <= samples; i++) {
      const t = i / samples;
      const sx = from.x + (x - from.x) * t;
      const sy = from.y + (y - from.y) * t;
      const els = document.elementsFromPoint(sx + playfieldRect().left, sy + playfieldRect().top);
      for (const el of els) {
        const token = el.closest && el.closest('.falling-number');
        if (token && playfield.contains(token) && !hitSet.has(token)) {
          hitSet.add(token);
          onSliceToken(token);
        }
      }
    }
  }

  function onSliceToken(el) {
    if (!playing) return;
    // Split animation (for both correct and wrong)
    splitFruit(el);
    el.remove();

    if (el.dataset.correct === '1') {
      playCorrectSFX();
      confettiFullscreen();
      setScore(score + 10);
      currentIndex += 1;
      setTimeout(() => {
        playfield.querySelectorAll('.falling-number').forEach(n => n.remove());
        nextQuestion();
      }, 650);
    } else {
      sfxMiss();
      setLives(Math.max(0, lives - 1));
      if (lives <= 0) endGame(false);
    }
  }

  function toLocal(e) {
    const r = playfieldRect();
    let clientX, clientY;
    if (e.touches && e.touches[0]) { clientX = e.touches[0].clientX; clientY = e.touches[0].clientY; }
    else { clientX = e.clientX; clientY = e.clientY; }
    return { x: clientX - r.left, y: clientY - r.top };
  }

  playfield.addEventListener('mousedown', (e) => { const p = toLocal(e); startSlice(p.x, p.y); });
  window.addEventListener('mouseup', endSlice);
  playfield.addEventListener('mouseleave', endSlice);
  playfield.addEventListener('mousemove', (e) => { if (!slicing || !lastPoint) return; const p = toLocal(e); drawLine(lastPoint, p); handleSliceAt(p.x, p.y); lastPoint = p; });

  playfield.addEventListener('touchstart', (e) => { const p = toLocal(e); startSlice(p.x, p.y); }, {passive:true});
  window.addEventListener('touchend', endSlice, {passive:true});
  playfield.addEventListener('touchmove', (e) => { if (!slicing || !lastPoint) return; const p = toLocal(e); drawLine(lastPoint, p); handleSliceAt(p.x, p.y); lastPoint = p; }, {passive:true});

  // Buttons
  startBtn.addEventListener('click', startGame);
  restartBtn.addEventListener('click', startGame);
  soundToggle.addEventListener('click', toggleSound);
})();