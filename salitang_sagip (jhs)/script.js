
const $ = (s,r=document)=>r.querySelector(s);
const $$ = (s,r=document)=>[...r.querySelectorAll(s)];

// Audio
const Sound = (function(){
  const bg = $('#bgm'), ok = $('#sfx-correct'), bad = $('#sfx-wrong');
  let muted=false;
  function play(el){ if(!el||muted) return; try{ el.pause(); el.currentTime=0; el.play().catch(()=>{});}catch(e){} }
  return {
    bgOn(){ if (!muted) { bg.volume=.9; bg.play().catch(()=>{}); } },
    correct(){ play(ok); },
    wrong(){ play(bad); },
    toggle(){ muted=!muted; [bg,ok,bad].forEach(a=>a&&(a.muted=muted)); if(!muted) this.bgOn(); return !muted; }
  };
})();

(function(){
  const splash = $('#splash');
  const proceed = () => {
    document.removeEventListener('keydown', proceed, true);
    document.removeEventListener('click', proceed, true);
    document.removeEventListener('touchstart', proceed, true);
    splash && splash.remove();
    Sound.bgOn();
  };
  document.addEventListener('keydown', proceed, {capture:true, once:true});
  document.addEventListener('click', proceed, {capture:true, once:true});
  document.addEventListener('touchstart', proceed, {capture:true, once:true});
})();

// Game state
const qtotal = 8;
let grade='7', timerPer=0, round=[], qi=0, correct=0, t=null, tEnd=0, review=[];
let clueUsed=false, fiftyUsed=false;

// DOM
const diffModal = $('#difficultyModal');
const endModal  = $('#endModal');
$('#muteBtn').addEventListener('click', ()=>Sound.toggle());
$('#startBtn').addEventListener('click', ()=> startRound());
$('#changeDiff').addEventListener('click', ()=> { endModal.classList.remove('open'); diffModal.classList.add('open'); });
$('#playAgain').addEventListener('click', ()=>{ endModal.classList.remove('open'); startRound(); });

const bar   = $('#bar');
const timer = $('#timeLeft');
const timerPill = $('.timer-pill');
const timerBar = $('.timer');
const prompt= $('#prompt');
const pre = $('.pre'); const post = $('.post');
const dropzone = $('#dropzone');
const choices = $('#choices');
const nextBtn = $('#nextBtn');
const clueBox = $('#clueBox');
const clueBtn = $('#clueBtn');
const fiftyBtn = $('#fiftyBtn');

clueBtn.addEventListener('click', ()=>{
  if (clueUsed) return;
  clueUsed=true;
  const q = round[qi];
  let text = q.clue;
  if (!text) {
    const part = q.pos ? ('Uri: '+q.pos+'. ') : '';
    text = part + (q.meaning ? q.meaning : 'Pahiwatig sa kahulugan (hindi unang letra).');
  }
  clueBox.textContent = 'Clue: ' + text;
  clueBox.classList.remove('hidden');
});

fiftyBtn.addEventListener('click', ()=>{
  if (fiftyUsed) return;
  fiftyUsed = true;
  const q = round[qi];
  const wrongs = $$('.choice', choices).filter(b => b.textContent !== q.answer && !b.disabled);
  for (const btn of shuffle(wrongs).slice(0,2)){
    btn.disabled = true;
    btn.style.opacity = .3;
  }
  fiftyBtn.disabled = true;
});

function shuffle(a){ return a.map(v=>[Math.random(),v]).sort((x,y)=>x[0]-y[0]).map(x=>x[1]); }

// Use a trimmed pool (for brevity) with logical clues like v3 example
const POOLS = {
  "7": [
    { id:"G7-01", segs:["Mataas ang sikat ng araw kaya ____ ang buong bakuran."], answer:"nagniningning", choices:["nagniningning","naglalakad","nagsusulat","nagwawala"], clue:"Tumutukoy sa liwanag.", pos:"pandiwa" },
    { id:"G7-02", segs:["Tuwing Lunes, ____ si Ana sa paaralan bago mag-ala-siyete."], answer:"pumapasok", choices:["pumapasok","pumapalakpak","pumapalit","pumapadyak"], clue:"Gawain ng mag-aaral papasok sa eskuwela.", pos:"pandiwa" },
    { id:"G7-03", segs:["Kapag ubos ang lakas, mabuting ____ muna bago ipagpatuloy ang gawain."], answer:"magpahinga", choices:["magpahinga","magpinta","magpitas","magpalit"], clue:"Pansamantalang tumigil upang manumbalik ang sigla.", pos:"pandiwa" },
    { id:"G7-04", segs:["Bago kumain, ugaling ____ ng kamay."], answer:"maghugas", choices:["maghugas","maghagis","maghulog","magbawas"], clue:"Gawain para sa kalinisan bago kumain.", pos:"pandiwa" },
    { id:"G7-05", segs:["Sa pagtawid, kailangang ____ at tumingin sa magkabilang panig."], answer:"maingat", choices:["maingat","maingay","mabagal","maiksi"], clue:"Paglalarawan ng kilos upang maiwasan ang aksidente.", pos:"pang-uri" },
    { id:"G7-06", segs:["Ang mangga sa likod-bahay ay ____ ng hinog na bunga."], answer:"hitik", choices:["hitik","hinto","hilig","hibla"], clue:"Punô at siksik sa bunga.", pos:"pang-uri" },
    { id:"G7-07", segs:["May proyekto bukas kaya bumili si Liza ng ____ sa tindahan."], answer:"kartolina", choices:["kartolina","karayom","karton","kalendaryo"], clue:"Makapal na papel para sa poster.", pos:"pangngalan" },
    { id:"G7-08", segs:["Pagod na ang aso kaya hindi na ____ kahit may dumaan."], answer:"tumahol", choices:["tumahol","tumalon","tumawa","tumakbo"], clue:"Karaniwang tunog ng aso.", pos:"pandiwa" },
    { id:"G7-09", segs:["Huwag ____ ng basura sa ilog; maghanap ng basurahan."], answer:"magtapon", choices:["magtapon","magbenta","magbasa","magdasal"], clue:"Gawing tama ang pagtatapon.", pos:"pandiwa" },
    { id:"G7-10", segs:["____ ang pinto kapag wala nang tao sa silid."], answer:"Isara", choices:["Isara","Isubo","Isabit","Isakay"], clue:"Gawain upang hindi mabuksan ng iba.", pos:"pandiwa" },
    { id:"G7-11", segs:["Masarap ____ ng malamig na tubig pagkatapos maglaro."], answer:"uminom", choices:["uminom","umiyak","umindak","umikot"], clue:"Pagpasok ng inumin sa bibig.", pos:"pandiwa" },
    { id:"G7-12", segs:["Siya ay ____ sa paligsahan at nakakuha ng medalya."], answer:"sumali", choices:["sumali","sumalo","sumalakay","sumagwan"], clue:"Nakibahagi sa isang gawain.", pos:"pandiwa" },
    { id:"G7-13", segs:["Ang mabuting anak ay ____ sa magulang at guro."], answer:"magalang", choices:["magalang","magaan","magaling","magara"], clue:"Magalang na pag-uugali.", pos:"pang-uri" },
    { id:"G7-14", segs:["Nang matapos ang kuwento, masaya ang kanyang ____."], answer:"wakas", choices:["wakas","walis","walisan","wagas"], clue:"Huling bahagi ng akda.", pos:"pangngalan" },
    { id:"G7-15", segs:["____ ang takdang-aralin sa oras upang hindi ma-zero."], answer:"ipasa", choices:["ipasa","ipaso","ipahid","ipamana"], clue:"Iabot o isumite.", pos:"pandiwa" },
    { id:"G7-16", segs:["Sa hardin, ____ ang mga rosas tuwing tag-init."], answer:"namumulaklak", choices:["namumulaklak","namumuno","namumula","namumutla"], clue:"Nagkakaroon ng bulaklak.", pos:"pandiwa" },
  ],
  "8": [
    { id:"G8-01", segs:["Kilala si Liza sa barangay dahil ____ ang palad at laging tumutulong."], answer:"bukas", choices:["bukas","sarado","makitid","malamig"], clue:"Sawikain na nangangahulugang matulungin.", pos:"sawikain" },
    { id:"G8-02", segs:["Si Ben ay may ____ pisi kaya kalmado kahit may pila."], answer:"mahabang", choices:["mahabang","maikling","malabong","maliit"], clue:"Sawikain para sa mapagpasensya.", pos:"sawikain" },
    { id:"G8-03", segs:["Bago pa man mangyari, huwag ____ ng balat ang hindi nahuhuli."], answer:"bilang", choices:["bilang","bili","baling","bawas"], clue:"Kahulugan: huwag umasa sa di pa tiyak.", pos:"sawikain" },
    { id:"G8-04", segs:["Habang abala ang iba, siya'y nagbibilang ng ____ lamang."], answer:"poste", choices:["poste","posporo","porsyento","porma"], clue:"Walang ginagawa/umatras sa tungkulin.", pos:"sawikain" },
    { id:"G8-05", segs:["Sa talumpati, gumamit siya ng ____ para gawing buhay ang ideya."], answer:"metapora", choices:["metapora","metronom","metatesis","meteor"], clue:"Pagtutulad na hindi gumagamit ng 'tulad ng'.", pos:"tayutay" },
    { id:"G8-06", segs:["Siya ang ____ ng tahanan—nagbibigay liwanag at gabay."], answer:"ilaw", choices:["ilaw","ilog","isda","ilahad"], clue:"Talinghaga para sa ina.", pos:"talinghaga" },
    { id:"G8-07", segs:["Kapag may problema, panatilihing ____ ang ulo."], answer:"malamig", choices:["malamig","mainit","maasim","malikot"], clue:"Sawikain: huwag padalos-dalos.", pos:"sawikain" },
    { id:"G8-08", segs:["Nasa ____ ng dila niya ang sagot ngunit hindi maalaala."], answer:"dulo", choices:["dulo","gitna","itaas","ibaba"], clue:"Pariralang talinghaga kapag nakalimutan sandali.", pos:"talinghaga" },
    { id:"G8-09", segs:["Sa dula, gumamit sila ng ____ upang sumimbolo ng takot."], answer:"simbolo", choices:["simbolo","simbulo","symbolo","simbolismo"], clue:"Tamang anyo ng salita.", pos:"wika" },
    { id:"G8-10", segs:["Si Kara ay ____ ang puso kaya madaling maantig sa kuwento."], answer:"mababa", choices:["mababa","matigas","malawak","mabilis"], clue:"Sawikain: madaling maawa.", pos:"sawikain" },
    { id:"G8-11", segs:["Sa halip na sumuko, kumapit siya sa ____ ng pag-asa."], answer:"sinulid", choices:["sinulid","sine","sinehan","singil"], clue:"Maliit na pag-asang pinanghahawakan.", pos:"talinghaga" },
  ],
  "9": [
    { id:"G9-01", segs:["Sa kabuuan, ____ ang tono kaya nakapapayapa sa mambabasa."], answer:"mapagpatahimik", choices:["mapagpatahimik","mapanlibak","mapanulsol","mapangutya"], clue:"Positibong himig, hindi nakakaaway.", pos:"tono" },
    { id:"G9-02", segs:["Ginamit ng may-akda ang ____ na paglalarawan na may matitingkad na detalye."], answer:"masidhing", choices:["masidhing","malabong","mababaw","malutong"], clue:"Mas malakas na damdamin/imahen.", pos:"estilo" },
    { id:"G9-03", segs:["May ____ sa talata dahil kabaligtaran ang literal na sinabi."], answer:"ironiya", choices:["ironiya","hiperbola","aliterasyon","metatesis"], clue:"Di tuwiran; balintuna.", pos:"tayutay" },
    { id:"G9-04", segs:["Mas ____ ang himig sa ikalawang talata kaysa sa una."], answer:"matindi", choices:["matindi","malimit","mabagal","malungkot"], clue:"Tumatayog ang diin o lakas.", pos:"tono" },
    { id:"G9-05", segs:["Upang bigyang-diin ang punto, gumamit ang may-akda ng ____ sa huling pangungusap."], answer:"pag-uulit", choices:["pag-uulit","pag-uyam","pag-ayos","pag-urong"], clue:"Retorikal na teknik na inuulit ang salita.", pos:"estilo" },
    { id:"G9-06", segs:["Ang paglalahad ay ____: malinaw at sunod-sunod ang ideya."], answer:"maayos", choices:["maayos","malabo","mahaba","mabigat"], clue:"May organisasyon.", pos:"estilo" },
    { id:"G9-07", segs:["Ang talata ay may ____ na paglalatag: panimula, katawan, wakas."], answer:"lohikal", choices:["lohikal","lokal","lokano","lokasyon"], clue:"Makatuwiran at may daloy.", pos:"organisasyon" },
  ],
  "10": [
    { id:"G10-01", segs:["Sa pananaliksik, malinaw ang ____ upang tukuyin ang layunin ng pag-aaral."], answer:"pahayag na suliranin", choices:["pahayag na suliranin","pamagat","balangkas","abstrak"], clue:"Sentral na tanong/problema ng pag-aaral.", pos:"akademiko" },
    { id:"G10-02", segs:["Ang ____ ay paglalarawan ng paraan ng pangangalap at pagsusuri ng datos."], answer:"metodolohiya", choices:["metodolohiya","metapora","metanoia","metabolismo"], clue:"Bahaging 'Methods' sa papel.", pos:"akademiko" },
    { id:"G10-03", segs:["Sa ____ inilalahad nang maikli ang kabuuan ng pag-aaral."], answer:"abstrak", choices:["abstrak","apendiks","artikulo","aprub"], clue:"Buod na karaniwang nasa unahan.", pos:"akademiko" },
    { id:"G10-04", segs:["Itala ang lahat ng ____ gamit ang wastong estilo ng pagsipi."], answer:"sanggunian", choices:["sanggunian","sangguniin","sanggol","sangkap"], clue:"Mga sources/references.", pos:"akademiko" },
    { id:"G10-05", segs:["Iwasan ang ____ sa anumang bahagi ng papel."], answer:"plagyarismo", choices:["plagyarismo","plagiaryo","plangya","plaguin"], clue:"Pag-angkin ng gawa ng iba.", pos:"akademiko" },
    { id:"G10-06", segs:["Isama ang ____ upang ipaliwanag ang implikasyon ng resulta."], answer:"pagsusuri", choices:["pagsusuri","pagpupuri","pagsusukat","pag-isa"], clue:"Interpretasyon ng datos.", pos:"akademiko" },
    { id:"G10-07", segs:["Ang ____ ay pansamantalang paliwanag na sinusubok sa pag-aaral."], answer:"hinuha", choices:["hinuha","hipotesis","hingi","hiyaw"], clue:"Tentative explanation.", pos:"akademiko" },
  ]
};


function startRound(){
  grade = $('#gradeSel').value;
  timerPer = +$('#timerSel').value;
  $('#gradeNow').textContent = grade;
  $('#qtotal').textContent = qtotal;
  correct=0; qi=0; review.length=0;
  clueUsed=false; fiftyUsed=false;
  clueBtn.disabled=false; fiftyBtn.disabled=false;
  clueBox.classList.add('hidden'); clueBox.textContent='';

  if (timerPer>0){ timerPill.classList.remove('hidden'); timerBar.classList.remove('hidden'); } else { timerPill.classList.add('hidden'); timerBar.classList.add('hidden'); }
  round = pickRandom(POOLS[grade], qtotal);
  diffModal.classList.remove('open');
  $('#correctCount').textContent = 0;
  renderCurrent();
}

function pickRandom(arr, n){
  const a = arr.slice();
  for (let i = a.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [a[i], a[j]] = [a[j], a[i]];
  }
  return a.slice(0, Math.min(n, a.length));
}

function renderCurrent(){
  const q = round[qi];
  $('#qnum').textContent = qi+1;

  // reset per question
  clueUsed=false; fiftyUsed=false;
  clueBtn.disabled=false; fiftyBtn.disabled=false;
  clueBox.classList.add('hidden'); clueBox.textContent='';

  const segs = q.segs || [q.text || "____"];
  let before="", after="";
  if (segs.length===1){
    const s = segs[0];
    const idx = s.indexOf("____");
    if (idx>=0){ before = s.slice(0,idx); after = s.slice(idx+4); } else { before = s + " "; after=""; }
  } else {
    before = segs[0]; after = segs[2] || "";
  }
  $('.pre').textContent = before;
  $('.post').textContent = after;
  dropzone.textContent = "____"; dropzone.classList.remove('filled');
  prompt.textContent = "Piliin at i-drag ang tamang salita.";

  // CHOICES: shuffle order each question
  choices.innerHTML = '';
  shuffle((q.choices || []).slice()).forEach((c,i)=>{
    const b = document.createElement('button');
    b.className='choice';
    b.textContent = c;
    b.setAttribute('draggable', 'true');
    b.addEventListener('dragstart', ev=>{
      ev.dataTransfer.setData('text/plain', c);
      ev.dataTransfer.effectAllowed = 'move';
      b.classList.add('dragging');
    });
    b.addEventListener('dragend', ()=> b.classList.remove('dragging'));
    b.addEventListener('click', ()=>handleAnswer(c));
    choices.appendChild(b);
  });

  // DnD
  dropzone.ondragover = (e)=>{ e.preventDefault(); };
  dropzone.ondrop = (e)=>{
    e.preventDefault();
    const val = e.dataTransfer.getData('text/plain');
    handleAnswer(val);
  };

  nextBtn.disabled = true;
  startTimer();
}

function startTimer(){
  stopTimer();
  if (timerPer<=0) return;
  tEnd = Date.now() + (timerPer*1000);
  $('#bar').style.width = '100%';
  timer.textContent = timerPer;
  t = setInterval(()=>{
    const left = Math.max(0, tEnd - Date.now());
    const pct = left / (timerPer*1000);
    $('#bar').style.width = (pct*100) + '%';
    timer.textContent = Math.ceil(left/1000);
    if (left<=0) {
      stopTimer();
      lockQuestion(false, true);
    }
  }, 100);
}
function stopTimer(){ if (t) clearInterval(t); t=null; }

function lockQuestion(isCorrect, timeout=false, chosen=null){
  const q = round[qi];
  $$('.choice', choices).forEach(btn=>{
    if (btn.textContent===q.answer) btn.classList.add('correct');
    else if (chosen && btn.textContent===chosen) btn.classList.add('wrong');
    btn.disabled = true;
  });
  if (timeout){ Sound.wrong(); }
  nextBtn.disabled = false;
  if (isCorrect) { correct++; Sound.correct(); dropzone.classList.add('filled'); }
  $('#correctCount').textContent = correct;
}

function handleAnswer(val){
  if ($('.choice:not([disabled])', choices) == null) return; // already locked
  stopTimer();
  const q = round[qi];
  const ok = val === q.answer;
  if (ok){ dropzone.textContent = val; }
  else { dropzone.textContent = val + " ✗"; }
  lockQuestion(ok, false, val);
  review.push({q:(q.segs||[q.text]).join('____'), a:q.answer, your:val, ok});
}

nextBtn.addEventListener('click', ()=>{
  qi++;
  if (qi>=round.length) endRound();
  else renderCurrent();
});

function endRound(){
  const win = correct >= 6;
  $('#resultLine').innerHTML = win ? '✅ Galing! Nakamit mo ang layunin.' : '❌ Sige pa! Subukan muli.';
  const rev = $('#review');
  rev.innerHTML = review.map((r,i)=>`<div class="item ${r.ok?'ok':'bad'}"><strong>Q${i+1}.</strong> ${r.q.replace('____','<u>____</u>')} <br>Answer: <b>${r.a}</b>${r.ok?'':' • Your: '+r.your}</div>`).join('');
  endModal.classList.add('open');
}

// Shortcuts
document.addEventListener('keydown', e=>{
  if (/^[1-4]$/.test(e.key)){
    const idx = +e.key - 1;
    const btn = choices.children[idx]; if (btn && !btn.disabled) btn.click();
  }else if(e.key===' '){
    e.preventDefault();
    if (!nextBtn.disabled) nextBtn.click();
  }else if ((e.key||'').toLowerCase()==='m'){ Sound.toggle(); }
});
