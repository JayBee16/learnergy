// v3.4 clean build (accept all valid matches + duplicate-safe reveal)
const $ = (sel) => document.querySelector(sel);
const $$ = (sel) => Array.from(document.querySelectorAll(sel));

// Data pools (DepEd-aligned)
const POOLS = {
  g7: [
    {hero:{text:"Lapu-Lapu", hint:"Datu ng Mactan"}, date:{text:"1521", hint:"Labanan sa Mactan"}, place:"Mactan, Cebu"},
    {hero:{text:"Rajah Humabon", hint:"Kaalyado ni Magellan"}, date:{text:"1521", hint:"Kristiyanisasyon sa Cebu"}, place:"Cebu"},
    {hero:{text:"Miguel López de Legazpi", hint:"Unang gobernador-heneral"}, date:{text:"1565", hint:"Kolonisasyon ng Cebu"}, place:"Cebu"},
    {hero:{text:"Rajah Sulayman", hint:"Pinuno ng Maynila"}, date:{text:"1570–1571", hint:"Laban sa mga Kastila"}, place:"Maynila"},
    {hero:{text:"Juan de Salcedo", hint:"Ekspedisyon sa Hilaga"}, date:{text:"1572", hint:"Pagtatag ng Vigan"}, place:"Vigan, Ilocos Sur"},
    {hero:{text:"Francisco Dagohoy", hint:"Pinakamahabang pag-aaklas"}, date:{text:"1744–1829", hint:"Himagsikan sa Bohol"}, place:"Bohol"},
    {hero:{text:"Diego Silang", hint:"Pag-aalsa laban sa Kastila"}, date:{text:"1762–1763", hint:"Panahong Briton sa Maynila"}, place:"Ilocos"},
    {hero:{text:"Gabriela Silang", hint:"Itinuloy ang laban"}, date:{text:"1763", hint:"Pinunong babae ng Ilocos"}, place:"Ilocos Sur"},
    {hero:{text:"Pedro Chirino", hint:"Misyonerong mananalaysay"}, date:{text:"1604", hint:"Relación de las Islas Filipinas"}, place:"Taytay, Rizal"},
    {hero:{text:"Tomas Pinpin", hint:"Unang Pilipinong manlilimbag"}, date:{text:"1610", hint:"Limbag sa Tagalog"}, place:"Abucay, Bataan"},
    {hero:{text:"Sikatuna", hint:"Sandugo kay Legazpi"}, date:{text:"1565", hint:"Kasunduang pagkakaibigan"}, place:"Bohol"},
    {hero:{text:"Rajah Tupas", hint:"Huling pinuno ng Cebu"}, date:{text:"1565", hint:"Kasunduan sa Kastila"}, place:"Cebu"}
  ],
  g8: [
    {hero:{text:"José Rizal", hint:"Pambansang Bayani"}, date:{text:"1896", hint:"Pagbaril sa Bagumbayan"}, place:"Bagumbayan (Luneta)"},
    {hero:{text:"Andrés Bonifacio", hint:"Supremo"}, date:{text:"1896", hint:"Sigaw sa Pugad Lawin"}, place:"Balintawak / Pugad Lawin"},
    {hero:{text:"Emilio Aguinaldo", hint:"Unang Pangulo"}, date:{text:"1898", hint:"Proklamasyon ng Kasarinlan"}, place:"Kawit, Cavite"},
    {hero:{text:"Apolinario Mabini", hint:"Dakilang Lumpo"}, date:{text:"1899", hint:"Republika sa Malolos"}, place:"Malolos, Bulacan"},
    {hero:{text:"Antonio Luna", hint:"Heneral"}, date:{text:"1899", hint:"Pagpaslang sa Cabanatuan"}, place:"Cabanatuan, Nueva Ecija"},
    {hero:{text:"Gregorio del Pilar", hint:"Boy General"}, date:{text:"1899", hint:"Tirad Pass"}, place:"Tirad Pass, Ilocos Sur"},
    {hero:{text:"GOMBURZA", hint:"Paring martir"}, date:{text:"1872", hint:"Pagbitay sa Bagumbayan"}, place:"Bagumbayan (Luneta)"},
    {hero:{text:"Cavite Mutiny", hint:"Pag-aaklas ng kawal"}, date:{text:"1872", hint:"Fort San Felipe"}, place:"Cavite"},
    {hero:{text:"La Solidaridad (kilusan)", hint:"Pahayagang Propaganda"}, date:{text:"1889–1895", hint:"Madrid-based"}, place:"Madrid"},
    {hero:{text:"Marcela Agoncillo", hint:"Tahi ng bandila"}, date:{text:"1898", hint:"Sa Hong Kong ginawa"}, place:"Hong Kong"},
    {hero:{text:"Pío del Pilar", hint:"Heneral"}, date:{text:"1896", hint:"Labanan sa Makati"}, place:"Makati (San Pedro)"},
    {hero:{text:"Macario Sakay", hint:"Republikang Tagalog"}, date:{text:"1906", hint:"Pagbitay"}, place:"Maynila"}
  ],
  g9: [
    {hero:{text:"Benigno 'Ninoy' Aquino Jr.", hint:"Oposisyon"}, date:{text:"1983", hint:"Pagpaslang sa NAIA"}, place:"NAIA, Pasay"},
    {hero:{text:"Corazon C. Aquino", hint:"People Power"}, date:{text:"1986", hint:"EDSA Revolution"}, place:"EDSA, Metro Manila"},
    {hero:{text:"Ferdinand E. Marcos", hint:"Batas Militar"}, date:{text:"1972", hint:"Proc. 1081"}, place:"Maynila"},
    {hero:{text:"Fidel V. Ramos", hint:"Reporma"}, date:{text:"1992", hint:"Pagkapangulo"}, place:"Maynila"},
    {hero:{text:"People Power II", hint:"EDSA Dos"}, date:{text:"2001", hint:"Pagbaba ni Erap"}, place:"EDSA Shrine"},
    {hero:{text:"Mt. Pinatubo Eruption", hint:"Sakuna"}, date:{text:"1991", hint:"Malakas na pagsabog"}, place:"Zambales / Pampanga"},
    {hero:{text:"Marawi Siege Responders", hint:"Sundalo at sibilyan"}, date:{text:"2017", hint:"Laban sa Maute"}, place:"Marawi, Lanao del Sur"},
    {hero:{text:"Bangsamoro Framework Agreement", hint:"Kapayapaan"}, date:{text:"2012", hint:"GPH–MILF"}, place:"Malacañang"},
    {hero:{text:"Typhoon Yolanda Responders", hint:"Humanitarian"}, date:{text:"2013", hint:"Haiyan"}, place:"Tacloban, Leyte"}
  ],
  g10: [
    {hero:{text:"Sukarno (Indonesia)", hint:"Proklamasyon"}, date:{text:"1945", hint:"Independence"}, place:"Jakarta, Indonesia"},
    {hero:{text:"Tunku Abdul Rahman (Malaysia)", hint:"Merdeka"}, date:{text:"1957", hint:"Independence"}, place:"Kuala Lumpur, Malaysia"},
    {hero:{text:"Lee Kuan Yew (Singapore)", hint:"Founding PM"}, date:{text:"1965", hint:"Separation"}, place:"Singapore"},
    {hero:{text:"Ho Chi Minh (Vietnam)", hint:"Deklarasyon"}, date:{text:"1945", hint:"DRVN"}, place:"Hanoi, Vietnam"},
    {hero:{text:"Võ Nguyên Giáp (Vietnam)", hint:"Heneral"}, date:{text:"1954", hint:"Điện Biên Phủ"}, place:"Điện Biên Phủ, Vietnam"},
    {hero:{text:"Norodom Sihanouk (Cambodia)", hint:"Independence"}, date:{text:"1953", hint:"From France"}, place:"Phnom Penh, Cambodia"},
    {hero:{text:"Bhumibol Adulyadej (Thailand)", hint:"Rama IX"}, date:{text:"1946", hint:"Pag-akyat"}, place:"Bangkok, Thailand"},
    {hero:{text:"José Ramos-Horta (Timor-Leste)", hint:"Independence leader"}, date:{text:"2002", hint:"Restoration"}, place:"Dili, Timor-Leste"},
    {hero:{text:"Kim Dae-jung (South Korea)", hint:"Sunshine Policy"}, date:{text:"1998", hint:"Transition"}, place:"Seoul, South Korea"},
    {hero:{text:"Jawaharlal Nehru (India)", hint:"Unang PM"}, date:{text:"1947", hint:"Independence"}, place:"New Delhi, India"}
  ]
};

// Trivia (short)
const TRIVIA = new Map([
  ["José Rizal|1896|Bagumbayan (Luneta)", "Si Rizal ay binaril noong Disyembre 30, 1896; ang Bagumbayan ngayon ay Luneta/Rizal Park."],
  ["Andrés Bonifacio|1896|Balintawak / Pugad Lawin", "May debate sa eksaktong araw/lokasyon ng 'Sigaw' (Aug 1896)."],
  ["Emilio Aguinaldo|1898|Kawit, Cavite", "Hunyo 12, 1898: Proklamasyon ng Kasarinlan sa Kawit."],
  ["GOMBURZA|1872|Bagumbayan (Luneta)", "Pagbitay sa tatlong paring martir; naging mitsa ng kilusang reporma."],
  ["Cavite Mutiny|1872|Cavite", "Pag-aaklas sa Fort San Felipe na idinawit ang GOMBURZA."],
  ["Lapu-Lapu|1521|Mactan, Cebu", "Unang lokal na tumalo sa dayuhan sa Labanan sa Mactan."],
  ["Rajah Sulayman|1570–1571|Maynila", "Lumaban sa puwersa nina Legazpi at Goiti."],
  ["Benigno 'Ninoy' Aquino Jr.|1983|NAIA, Pasay", "Ang pagpaslang sa kanya ay nag-udyok sa People Power 1986."],
  ["Sukarno (Indonesia)|1945|Jakarta, Indonesia", "Nagproklama ng kasarinlan ng Indonesia noong Aug 17, 1945."]
]);

// State
let currentSet = null;
let links = [];
let score = 0;
let attempts = 0;
let selHero = null, selDate = null, selPlace = null;

// Utils
const shuffle = (arr) => arr.map(v=>[Math.random(),v]).sort((a,b)=>a[0]-b[0]).map(p=>p[1]);
const byRaw = (list, raw) => list.find(x=>x.dataset.raw===raw);
const byRawAvailable = (list, raw) => list.find(x=>x.dataset.raw===raw && !x.classList.contains("correct"));
const keyOf = (h,d,p) => `${h}|${d}|${p}`;
// Map difficulty to background image
function setBGForDifficulty(key){
  const map = { g7: "1.png", g8: "2.png", g9: "3.png", g10: "4.png" };
  const img = map[key] || "1.png";
  document.documentElement.style.setProperty("--bg-img", `url("${img}")`);
}


// Round picker: 6 items subset; validation accepts ALL 6 as correct
function pickRound(pool){
  const subset = shuffle(pool).slice(0,6);
  // keep 'targets' only for highlighting in future, but validation uses 'all'
  const targets = shuffle([...subset]).slice(0,4);
  return {
    all: subset,
    targets,
    heroes: shuffle(subset.map(x=>x.hero)),
    dates: shuffle(subset.map(x=>x.date)),
    places: shuffle(subset.map(x=>x.place))
  };
}

// Render
function renderBoard(round){
  const ulH = $("#col-hero"), ulD = $("#col-date"), ulP = $("#col-place");
  ulH.innerHTML = ""; ulD.innerHTML = ""; ulP.innerHTML = "";
  round.heroes.forEach(data => ulH.appendChild(makeCard("hero", data)));
  round.dates.forEach(data => ulD.appendChild(makeCard("date", data)));
  round.places.forEach(txt => ulP.appendChild(makePlaceCard("place", txt)));
  requestAnimationFrame(drawAllLines);
}
function makeCard(type, data){
  const li = document.createElement("li");
  li.className = "card";
  li.dataset.type = type;
  li.dataset.raw = data.text;
  li.innerHTML = `<div>${data.text}</div><span class="hint">${data.hint||""}</span>`;
  li.tabIndex = 0;
  li.addEventListener("click", ()=> onCardClick(li));
  li.addEventListener("keydown", (e)=>{ if(e.key==="Enter"||e.key===" ") onCardClick(li); });
  return li;
}
function makePlaceCard(type, text){
  const li = document.createElement("li");
  li.className = "card";
  li.dataset.type = type;
  li.dataset.raw = text;
  li.innerHTML = `<div>${text}</div>`;
  li.tabIndex = 0;
  li.addEventListener("click", ()=> onCardClick(li));
  li.addEventListener("keydown", (e)=>{ if(e.key==="Enter"||e.key===" ") onCardClick(li); });
  return li;
}

// Selection flow
function onCardClick(li){
  if(li.classList.contains("correct") || li.classList.contains("disabled")) return;
  const t = li.dataset.type;
  play("click");
  if(t==="hero"){
    if(selHero) selHero.classList.remove("selected");
    selHero = li; li.classList.add("selected");
    setMessage("Now choose the PETSA.");
  } else if(t==="date"){
    if(!selHero){ flash(li); play("error"); return setMessage("Pumili muna ng BAYANI/PINUNO."); }
    if(selDate) selDate.classList.remove("selected");
    selDate = li; li.classList.add("selected");
    setMessage("Now choose the LUGAR.");
  } else if(t==="place"){
    if(!selHero || !selDate){ flash(li); play("error"); return setMessage("Piliin ang BAYANI → PETSA muna."); }
    selPlace = li; li.classList.add("selected");
    checkCombo();
  }
}
function flash(el){ el.classList.add("wrong"); setTimeout(()=>el.classList.remove("wrong"), 480); }
function setMessage(txt){ $("#message").innerHTML = txt; }

function isMatch(h,d,p){
  return currentSet.all.some(t=>t.hero.text===h && t.date.text===d && t.place===p);
}
function markCorrect(...items){ items.forEach(i=>{ i.classList.remove("selected"); i.classList.add("correct"); }); }
function resetSelection(){ [selHero, selDate, selPlace].forEach(el=>el && el.classList.remove("selected")); selHero=selDate=selPlace=null; }

function showTrivia(h,d,p){
  const k = keyOf(h,d,p);
  const txt = TRIVIA.get(k) || "Magandang koneksyon!";
  $("#triviaTitle").textContent = "Trivia: " + h;
  $("#triviaText").textContent = txt;
  $("#triviaDlg").showModal();
}

function checkCombo(){
  const h = selHero?.dataset.raw, d = selDate?.dataset.raw, p = selPlace?.dataset.raw;
  attempts++; $("#attempts").textContent = attempts;
  if(isMatch(h,d,p)){
    score++; $("#score").textContent = score;
    setMessage(`✅ Tama! ${h} — ${d} — ${p}`);
    markCorrect(selHero, selDate, selPlace);
    links.push({heroEl:selHero, dateEl:selDate, placeEl:selPlace});
    drawAllLines();
    confetti(90);
    play("correct");
    showTrivia(h,d,p);
    if(score>=4){ roundWon(); }
  } else {
    setMessage("❌ Mali ang koneksyon. (Lock na ang tatlong napili.)");
    [selHero, selDate, selPlace].forEach(el=>{ if(el){ el.classList.add("wrong","disabled"); el.setAttribute('aria-disabled','true'); }});
    play("error");
  }
  if(attempts>=6 && score<4){ roundLost(); }
  resetSelection();
}

function roundWon(){ setMessage("🎉 Congratulations! Naka-4 tamang koneksyon ka."); confetti(320); play("win"); lockRemaining(); showResult('Congratulations!', 'Tapos na ang round — naka-4 tama ka! Pindutin ang New Round para magpatuloy.'); }
function roundLost(){ setMessage("⏱️ Tapos na ang 6 tries. Pindutin ang Reveal Answers o New Round."); play("lose"); lockRemaining(); showResult('Tapos na ang 6 tries', 'Subukan muli o i-Reveal Answers.'); }
function lockRemaining(){ $$(".card:not(.correct)").forEach(c=>c.classList.add("disabled")); }

// Controls
function newRound(){
  score=0; attempts=0; links=[];
  $("#score").textContent = 0;
  $("#attempts").textContent = 0;
  const key = $("#difficulty").value;
  $("#heroHeader").textContent = (key==="g10") ? "Pinuno / Tao (SEA & Global)" : "Bayaning Pilipino";
  setBGForDifficulty(key);
  currentSet = pickRound(POOLS[key]);
  renderBoard(currentSet);
  setMessage("Piliin ang BAYANI / PINUNO → PETSA → LUGAR para mag-match.");
  $$(".card").forEach(c=>c.classList.remove("disabled","correct","selected","wrong"));
  drawAllLines();
}
function shuffleColumns(){
  ["hero","date","place"].forEach(type=>{
    const col = $("#col-"+type);
    const cards = Array.from(col.children);
    const sh = shuffle(cards);
    col.innerHTML = ""; sh.forEach(c=>col.appendChild(c));
  });
  drawAllLines();
  play("shuffle");
}
function revealAnswers(){
  links = [];
  const allH = $$("#col-hero .card"), allD = $$("#col-date .card"), allP = $$("#col-place .card");
  const pool = currentSet.all;
  pool.forEach(t=>{
    const h = byRawAvailable(allH, t.hero.text);
    const d = byRawAvailable(allD, t.date.text);
    const p = byRawAvailable(allP, t.place);
    if(h&&d&&p){
      [h,d,p].forEach(el=>{ el.classList.add("correct"); el.classList.remove("wrong","selected"); });
      links.push({heroEl:h, dateEl:d, placeEl:p});
    }
  });
  drawAllLines();
  lockRemaining();
  setMessage("✅ Green = lahat ng valid na koneksyon sa board.");
  play("reveal");
}

// SVG lines
function centerRight(el){
  const r = el.getBoundingClientRect();
  const b = $("#board").getBoundingClientRect();
  return { x: r.right - b.left, y: r.top - b.top + r.height/2 };
}
function centerLeft(el){
  const r = el.getBoundingClientRect();
  const b = $("#board").getBoundingClientRect();
  return { x: r.left - b.left, y: r.top - b.top + r.height/2 };
}
function drawAllLines(){
  const svg = $("#lines");
  svg.innerHTML = "";
  const b = $("#board").getBoundingClientRect();
  svg.setAttribute("viewBox", `0 0 ${b.width} ${b.height}`);
  links.forEach(L=>{
    const p1 = centerRight(L.heroEl);
    const p2 = centerLeft(L.dateEl);
    const p3 = centerRight(L.dateEl);
    const p4 = centerLeft(L.placeEl);
    const d1 = `M ${p1.x} ${p1.y} C ${p1.x+60} ${p1.y}, ${p2.x-60} ${p2.y}, ${p2.x} ${p2.y}`;
    const d2 = `M ${p3.x} ${p3.y} C ${p3.x+60} ${p3.y}, ${p4.x-60} ${p4.y}, ${p4.x} ${p4.y}`;
    const path1 = document.createElementNS("http://www.w3.org/2000/svg","path");
    path1.setAttribute("class","line"); path1.setAttribute("d", d1);
    const path2 = document.createElementNS("http://www.w3.org/2000/svg","path");
    path2.setAttribute("class","line"); path2.setAttribute("d", d2);
    svg.appendChild(path1); svg.appendChild(path2);
  });
}
const style = document.createElement('style');
style.textContent = `.line{stroke: var(--line); stroke-width:3; fill:none; opacity:0.9; filter: drop-shadow(0 2px 6px rgba(56,189,248,0.5)); }`;
document.head.appendChild(style);

// Confetti effect
(function(){
  const confStyle = document.createElement('style');
  confStyle.textContent = `
    .confetti-piece{position:fixed; width:8px; height:14px; top:-10px; left:0; opacity:1; transform:rotate(0deg); pointer-events:none; will-change: transform, top, opacity;}
    @keyframes confFall { to { transform: translateY(110vh) rotate(720deg); opacity: 0.9; } }
  `;
  document.head.appendChild(confStyle);
})();
function confetti(count=180){
  const colors = ['#22d3ee','#34d399','#fbbf24','#f472b6','#60a5fa','#a78bfa','#f87171'];
  const frag = document.createDocumentFragment();
  const W = window.innerWidth;
  for(let i=0;i<count;i++){
    const d = document.createElement('div');
    d.className = 'confetti-piece';
    const size = 6 + Math.random()*8;
    d.style.width = size+'px';
    d.style.height = (size*1.4)+'px';
    d.style.background = colors[Math.floor(Math.random()*colors.length)];
    d.style.left = Math.random()*W + 'px';
    d.style.opacity = 0.8;
    const dur = 1.5 + Math.random()*1.2;
    d.style.animation = `confFall ${dur}s linear forwards`;
    d.style.transform = `translateY(-10px) rotate(${Math.random()*360}deg)`;
    frag.appendChild(d);
    setTimeout(()=> d.remove(), dur*1000);
  }
  document.body.appendChild(frag);
}


// SFX + BGM
let audioCtx;
let bgmNodes = [];
let bgmOn = false;
function ac(){ if(!audioCtx){ audioCtx = new (window.AudioContext||window.webkitAudioContext)(); } return audioCtx; }
function tone(freq=440, dur=0.12, type="sine", vol=0.06){
  const ctx = ac();
  const o = ctx.createOscillator(); const g = ctx.createGain();
  o.type = type; o.frequency.value = freq;
  g.gain.value = vol; o.connect(g); g.connect(ctx.destination);
  o.start();
  g.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + dur);
  o.stop(ctx.currentTime + dur);
}
function play(name){
  if(!bgmOn && name==="click"){ ac().resume(); }
  switch(name){
    case "click": tone(440,0.07,"triangle",0.03); break;
    case "correct": tone(660,0.1,"sine",0.05); setTimeout(()=>tone(880,0.12,"sine",0.05),90); break;
    case "error": tone(220,0.12,"sawtooth",0.05); setTimeout(()=>tone(196,0.14,"sawtooth",0.05),90); break;
    case "win": [880,988,1175].forEach((f,i)=>setTimeout(()=>tone(f,0.12,"sine",0.06), i*120)); break;
    case "lose": [220,196,174].forEach((f,i)=>setTimeout(()=>tone(f,0.14,"sawtooth",0.05), i*140)); break;
    case "shuffle": tone(520,0.06,"square",0.04); break;
    case "reveal": tone(600,0.1,"triangle",0.04); break;
  }
}

// BGM toggleable subtle loop
function startBGM(){
  if(bgmOn) return;
  const ctx = ac(); bgmOn = true;
  const baseVol = 0.01;
  const freqs = [261.63, 329.63, 392.00];
  bgmNodes = freqs.map((f,i)=>{
    const o = ctx.createOscillator(); const g = ctx.createGain();
    o.type="sine"; o.frequency.value=f;
    g.gain.value=0; o.connect(g); g.connect(ctx.destination); o.start();
    const pulse = ()=>{
      const t = ctx.currentTime;
      g.gain.cancelScheduledValues(t);
      g.gain.setValueAtTime(0, t);
      g.gain.linearRampToValueAtTime(baseVol, t+1.1+i*0.1);
      g.gain.exponentialRampToValueAtTime(0.0001, t+4.0+i*0.1);
      if(bgmOn) setTimeout(pulse, 3200);
    };
    pulse();
    return {o,g};
  });
}
function stopBGM(){
  if(!bgmOn) return;
  const ctx = ac(); bgmOn = false;
  bgmNodes.forEach(({o,g})=>{
    try{
      const t = ctx.currentTime; g.gain.exponentialRampToValueAtTime(0.0001, t+0.3); o.stop(t+0.35);
    }catch(e){}
  });
  bgmNodes = [];
}

// Modals
function showResult(title, text){
  $("#resultTitle").textContent = title;
  $("#resultText").textContent = text;
  $("#resultDlg").showModal();
}
$("#resultOk")?.addEventListener("click", ()=> $("#resultDlg").close());
$("#triviaOk")?.addEventListener("click", ()=> $("#triviaDlg").close());

// Wire
function wire(){
  $("#newRound").addEventListener("click", newRound);
  $("#shuffle").addEventListener("click", shuffleColumns);
  $("#giveUp").addEventListener("click", revealAnswers);
  $("#difficulty").addEventListener("change", newRound);
  window.addEventListener("resize", drawAllLines);
  $("#help").addEventListener("click", ()=> $("#howto").showModal());
  $("#closeHowto").addEventListener("click", ()=> $("#howto").close());
  $("#bgmToggle").addEventListener("change", (e)=>{ if(e.target.checked){ startBGM(); } else { stopBGM(); } });

  newRound();
}
document.addEventListener("DOMContentLoaded", wire);
