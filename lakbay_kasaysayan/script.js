// Full build using generated icons (fixed paths to *_v2 folders)
const sfx = {
  correct: new Audio('assets/sfx/ding_correct.mp3'),
  wrong: new Audio('assets/sfx/buzz_wrong.wav'),
  bg: new Audio('assets/sfx/ambience_fiesta.wav')
};
sfx.bg.loop = true; sfx.bg.volume = 1.00;

const levelBackgrounds = {
  1: 'assets/bg/level1_fiesta_street_bg.png',
  2: 'assets/bg/level2_landmarks_bg.png',
  3: 'assets/bg/level3_heroes_bg.png',
  4: 'assets/bg/level4_traditions_bg.png'
};

// Use the actual generated icon folders
const ICONS = {
  symbols: [
    'assets/icons/national_symbols_v2/barong.png',
    'assets/icons/national_symbols_v2/bahaykubo.png',
    'assets/icons/national_symbols_v2/carabao.png',
    'assets/icons/national_symbols_v2/flag.png',
    'assets/icons/national_symbols_v2/sampaguita.png'
  ],
  landmarks: [
    'assets/icons/landmarks_v2/mayon.png',
    'assets/icons/landmarks_v2/luneta.png',
    'assets/icons/landmarks_v2/chocolate_hills.png',
    'assets/icons/landmarks_v2/banaue_rice_terraces.png',
    'assets/icons/landmarks_v2/taal.png'
  ],
  heroes: [
    'assets/icons/heroes/rizal.png',
    'assets/icons/heroes/bonifacio.png',
    'assets/icons/heroes/mabini.png',
    'assets/icons/heroes/gabriela.png',
    'assets/icons/heroes/goyo.png'
  ],
  traditions: [
    'assets/icons/traditions/jeepney.png',
    'assets/icons/traditions/fiesta_mask.png',
    'assets/icons/traditions/bahaykubo_meal.png',
    'assets/icons/traditions/tinikling.png',
    'assets/icons/traditions/kundiman_guitar.png'
  ]
};

const LEVELS = [
  { name: 'National Symbols', bg: 1, items: [
    { q: 'Which one is our national attire?',  answer: 'barong.png',    pool: ICONS.symbols },
    { q: 'Which one is our national house?',   answer: 'bahaykubo.png', pool: ICONS.symbols },
    { q: 'Which one is our national animal?',  answer: 'carabao.png',   pool: ICONS.symbols },
    { q: 'Which one is our national flag?',    answer: 'flag.png',      pool: ICONS.symbols },
    { q: 'Which one is our national flower?',  answer: 'sampaguita.png',pool: ICONS.symbols }
  ]},
  { name: 'Landmarks', bg: 2, items: [
    { q: 'Which one is Mayon Volcano?',              answer: 'mayon.png',                pool: ICONS.landmarks },
    { q: 'Which one is Luneta (Rizal Park)?',        answer: 'luneta.png',               pool: ICONS.landmarks },
    { q: 'Which one is Chocolate Hills?',            answer: 'chocolate_hills.png',      pool: ICONS.landmarks },
    { q: 'Which one is Banaue Rice Terraces?',       answer: 'banaue_rice_terraces.png', pool: ICONS.landmarks },
    { q: 'Which one is Taal Volcano?',               answer: 'taal.png',                 pool: ICONS.landmarks }
  ]},
  { name: 'Heroes', bg: 3, items: [
    { q: 'Which one is José Rizal?',                 answer: 'rizal.png',      pool: ICONS.heroes },
    { q: 'Which one is Andres Bonifacio?',           answer: 'bonifacio.png',  pool: ICONS.heroes },
    { q: 'Which one is Apolinario Mabini?',          answer: 'mabini.png',     pool: ICONS.heroes },
    { q: 'Which one is Gabriela Silang?',            answer: 'gabriela.png',   pool: ICONS.heroes },
    { q: 'Which one is Gregorio del Pilar (Goyo)?',  answer: 'goyo.png',       pool: ICONS.heroes }
  ]},
  { name: 'Traditions & Culture', bg: 4, items: [
    { q: 'Which one is a jeepney?',          answer: 'jeepney.png',          pool: ICONS.traditions },
    { q: 'Which one is a fiesta mask?',      answer: 'fiesta_mask.png',      pool: ICONS.traditions },
    { q: 'Which one is a bahay kubo meal?',  answer: 'bahaykubo_meal.png',   pool: ICONS.traditions },
    { q: 'Which one shows tinikling?',       answer: 'tinikling.png',        pool: ICONS.traditions },
    { q: 'Which one is a kundiman guitar?',  answer: 'kundiman_guitar.png',  pool: ICONS.traditions }
  ]}
];

let score = 0;
let lives = 3;
let levelIndex = 0;
let itemIndex = 0;
const WRONG_PENALTY = 10; // stronger penalty for wrong clicks

const gameEl = document.getElementById('game');
const scoreEl = document.getElementById('score');
const boardEl = document.getElementById('game-board');
const questionEl = document.getElementById('question-text');
const btnStart = document.getElementById('btn-start');
const btnNext = document.getElementById('btn-next');
const modalEnd = document.getElementById('modal-end');
const finalScoreEl = document.getElementById('final-score');
const medalEl = document.getElementById('medal');
const livesEl = document.getElementById('lives');

function setLevelBackground(id){ gameEl.style.backgroundImage = `url('${levelBackgrounds[id]}')`; }

function resetLives(){
  lives = 3;
  livesEl.innerHTML = '<img src="assets/ui/heart_life.svg"/><img src="assets/ui/heart_life.svg"/><img src="assets/ui/heart_life.svg"/>';
}

function startGame(){
  score = 0; scoreEl.textContent = score;
  levelIndex = 0;
  sfx.bg.currentTime = 0; sfx.bg.play().catch(()=>{});
  startLevel();
}

function startLevel(){
  const level = LEVELS[levelIndex];
  setLevelBackground(level.bg);
  resetLives();
  itemIndex = 0;
  renderBoard(level.items[0].pool);
  setQuestion(level.items[itemIndex].q);
  btnStart.classList.add('hidden');
  btnNext.classList.add('hidden');
}

function renderBoard(pool){
  boardEl.innerHTML = '';
  const icons = [...pool].sort(()=>Math.random()-0.5);
  icons.forEach(src=>{
    const img = document.createElement('img');
    img.src = src + '?v=' + Date.now(); // cache-bust to ensure fresh load
    img.alt = src.split('/').pop();
    img.className = 'icon';
    // basic error guard to help debugging missing paths
    img.onerror = () => { img.style.opacity = '0.3'; img.title = 'Image not found: ' + src; };
    img.addEventListener('click', ()=>onIconClick(img.alt, img));
    boardEl.appendChild(img);
  });
}

function setQuestion(text){ questionEl.textContent = text; }

function onIconClick(filename, el){
  const level = LEVELS[levelIndex];
  const target = level.items[itemIndex].answer;
  if(filename === target){
    showFact(filename);
    el.classList.add('correct');
    setTimeout(()=>el.remove(), 160);
    score += 10; scoreEl.textContent = score;
    sfx.correct.currentTime = 0; sfx.correct.play();
    // next item
    itemIndex++;
    if(itemIndex >= level.items.length){
      // round complete
      setQuestion('Round Complete! Great job!');
      btnNext.classList.remove('hidden');
      launchConfetti(220);
    } else {
      setQuestion(level.items[itemIndex].q);
    }
  } else {
    // wrong
    el.classList.add('wrong');
    setTimeout(()=>el.classList.remove('wrong'), 450);
    score = Math.max(0, score - WRONG_PENALTY); scoreEl.textContent = score;
    sfx.wrong.currentTime = 0; sfx.wrong.play();
    if(lives>0){
      lives--;
      if(livesEl.lastElementChild) livesEl.removeChild(livesEl.lastElementChild);
    }
    if(lives===0){ endGame(); }
  }
}

function nextRound(){
  levelIndex++;
  if(levelIndex >= LEVELS.length){
    endGame();
  } else {
    startLevel();
  }
}

function endGame(){
  sfx.bg.pause();
  finalScoreEl.textContent = score;
  medalEl.innerHTML = getMedal(score);
  modalEnd.classList.remove('hidden');
}

function getMedal(s){
  if(s>=160) return '<img src="assets/ui/badge_gold.svg" alt="Gold"/>';
  if(s>=120) return '<img src="assets/ui/badge_silver.svg" alt="Silver"/>';
  if(s>=80)  return '<img src="assets/ui/badge_bronze.svg" alt="Bronze"/>';
  return '<p>No medal this time. Try again!</p>';
}


// Events
document.getElementById('btn-start').addEventListener('click', startGame);
document.getElementById('btn-next').addEventListener('click', nextRound);
document.getElementById('btn-restart').addEventListener('click', ()=>{
  modalEnd.classList.add('hidden');
  document.getElementById('btn-start').classList.remove('hidden');
  setQuestion('Press Start to Play');
  boardEl.innerHTML = '';
});


// === Fact data (detailed) ===
const FACTS = {
  "barong.png": "Ang Barong Tagalog ay opisyal na pambansang kasuotan, karaniwang gawa sa piña o jusi at simbolo ng dignidad.",
  "bahaykubo.png": "Ang Bahay Kubo ay disenyong nakapagpapalamig at gawa sa kawayan at nipa—simbolo ng simpleng pamumuhay.",
  "carabao.png": "Ang Kalabaw ang pambansang hayop—katuwang ng magsasaka sa araro at pag-ani, sagisag ng sipag at tiyaga.",
  "flag.png": "Ang watawat: 3 bituin para sa Luzon, Visayas, Mindanao; 8 sinag ng araw para sa unang probinsiyang naghimagsik.",
  "sampaguita.png": "Ang Sampaguita ang pambansang bulaklak—simbolo ng kadalisayan, pagpapakumbaba, at katapatan.",
  "mayon.png": "Si Mayon ay kilala bilang ‘perfect cone volcano’ sa Albay at kabilang sa pinakaaktibong bulkan sa bansa.",
  "luneta.png": "Sa Luneta (Rizal Park) binaril si Jose Rizal noong 1896—isang mahalagang pook sa kasaysayan.",
  "chocolate_hills.png": "Mahigit 1,200 burol sa Bohol ang Chocolate Hills—nagiging kulay tsokolate tuwing tag-init.",
  "banaue_rice_terraces.png": "Inukit ng Ifugao 2,000 taon ang Banaue Rice Terraces—tinaguriang ‘Eighth Wonder of the World’.",
  "taal.png": "Ang Taal ang isa sa pinakamaliit ngunit aktibong bulkan—nakapaloob sa lawa sa Batangas.",
  "rizal.png": "Si Jose Rizal ang pambansang bayani at may-akda ng Noli at El Fili na nagmulat sa kamalayan ng mga Pilipino.",
  "bonifacio.png": "Si Andres Bonifacio, ‘Ama ng Himagsikan,’ ang nagtatag ng Katipunan laban sa kolonyal na pamamahala.",
  "mabini.png": "Si Apolinario Mabini, ‘Dakilang Lumpo,’ ay utak ng rebolusyon at tagapayo ng Unang Republika.",
  "gabriela.png": "Si Gabriela Silang ang kauna-unahang babaeng heneral na namuno laban sa mga Kastila sa Ilocos.",
  "goyo.png": "Si Gregorio del Pilar (‘Goyo’) ang pinakabatang heneral; bayaning nagbuwis-buhay sa Tirad Pass.",
  "jeepney.png": "Ang Jeepney—‘Hari ng Kalsada’—ay simbolo ng malikhaing kultura at abot-kayang transportasyon.",
  "fiesta_mask.png": "Ang MassKara/fiesta mask ng Bacolod ay sagisag ng saya at pag-asa kahit may pagsubok.",
  "bahaykubo_meal.png": "Ang ‘bahay kubo meal’ ay simpleng pagkain: gulay, isda, at kanin—madalas sa dahon ng saging.",
  "tinikling.png": "Ang Tinikling ay sayaw na ginagaya ang galaw ng ibong tikling gamit ang dalawang kawayan.",
  "kundiman_guitar.png": "Ang Kundiman ay tradisyonal na awit ng pag-ibig at damdamin—madalas tinutugtog sa gitara."
};

// Create popup & confetti canvas
const factEl = document.createElement('div');
factEl.className = 'fact-popup';
document.body.appendChild(factEl);

const confettiCanvas = document.createElement('canvas');
confettiCanvas.id = 'confetti-canvas';
document.body.appendChild(confettiCanvas);
let confettiCtx = confettiCanvas.getContext('2d');
function resizeConfetti(){ confettiCanvas.width = innerWidth; confettiCanvas.height = innerHeight; }
addEventListener('resize', resizeConfetti); resizeConfetti();

let factTimeout;
function showFact(filename){
  const key = filename.trim();
  const text = FACTS[key] || '';
  if(!text) return;
  factEl.textContent = text;
  factEl.classList.add('show');
  clearTimeout(factTimeout);
  factTimeout = setTimeout(()=>factEl.classList.remove('show'), 3800);
}

// Improved confetti (canvas particles)
const COLORS = ['#f44336','#ff9800','#ffeb3b','#4caf50','#2196f3','#9c27b0'];
function launchConfetti(bursts=180){
  const parts = [];
  for(let i=0;i<bursts;i++){ parts.push(makeParticle()); }
  let start = performance.now();
  function tick(t){
    const dt = (t-start)/1000; // total elapsed
    confettiCtx.clearRect(0,0,confettiCanvas.width,confettiCanvas.height);
    for(const p of parts){
      p.vy += 900 * 0.016; // gravity
      p.x += p.vx * 0.016;
      p.y += p.vy * 0.016;
      p.rot += p.vr * 0.016;
      confettiCtx.save();
      confettiCtx.translate(p.x, p.y);
      confettiCtx.rotate(p.rot);
      confettiCtx.fillStyle = p.color;
      confettiCtx.fillRect(-p.w/2, -p.h/2, p.w, p.h);
      confettiCtx.restore();
    }
    // fade-out after 1.4s
    if(dt < 1.4) requestAnimationFrame(tick);
    else confettiCtx.clearRect(0,0,confettiCanvas.width,confettiCanvas.height);
  }
  requestAnimationFrame(tick);
}

function makeParticle(){
  const x = innerWidth/2 + (Math.random()*200-100);
  const y = innerHeight*0.25;
  const speed = 200 + Math.random()*320;
  const angle = (-Math.PI/2) + (Math.random()*Math.PI/3 - Math.PI/6); // upward spread
  return {
    x, y,
    vx: Math.cos(angle)*speed,
    vy: Math.sin(angle)*speed,
    vr: (Math.random()*4-2),
    rot: Math.random()*Math.PI,
    w: 6 + Math.random()*6,
    h: 10 + Math.random()*10,
    color: COLORS[Math.floor(Math.random()*COLORS.length)]
  };
}



// Force opening background with fade-in (cover to fill screen)
document.addEventListener('DOMContentLoaded', ()=>{
  const game = document.getElementById('game');
  if (game) {
    game.style.backgroundImage = "url('assets/bg/start_bg_sagotquest_landscape.png')";
    game.style.backgroundSize = "cover";
    game.style.backgroundPosition = "center";
    game.style.animation = "fadeInBG 1.2s ease-in-out";
  }
});
