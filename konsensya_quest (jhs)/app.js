// v20: force-move the choices card into the stage at runtime
document.addEventListener('DOMContentLoaded', ()=>{
  const stage = document.getElementById('stage');
  const card = document.getElementById('choicesCard');
  if(stage && card && card.parentElement !== stage){
    stage.appendChild(card);
  }
  if(card){ card.classList.add('in-stage'); }
});

const $=(s)=>document.querySelector(s), $$=(s)=>Array.from(document.querySelectorAll(s));

// Background per topic
const BG_MAP = {
  7: {"Honesty / Friends":"hallway","Helping / Respect":"hallway","Self-Discipline":"hallway","Care for Property":"hallway",
      "Queue Discipline":"hallway","Lost School ID":"hallway","Sharing Materials":"hallway","Respect for Staff":"hallway"},
  8: {"Family / Empathy":"hallway","Digital Citizenship":"hallway","Household Responsibility":"hallway","Integrity":"hallway",
      "Responsible Social Media":"hallway","Helping at Home":"hallway","Budget Talk":"hallway"},
  9: {"Peer Pressure":"hallway","Responsibility":"hallway","Respect & Consent":"hallway","Academic Honesty":"hallway",
      "Group Study vs Party":"hallway","Return Borrowed Items":"hallway","Healthy Boundaries":"hallway"},
  10: {"Community / Civic Duty":"city","National / Cultural Respect":"city","Ethical Leadership":"hallway","Community Discourse":"city",
       "Volunteer Drive":"city","Disaster Relief":"city","Civic Speaking":"city"}
};

// Cast mapping with new NPCs
const CAST_MAP = {
  "Honesty / Friends": ["npc-classmate_coin.svg","npc-bystander.svg"],
  "Helping / Respect": ["npc-transferee.svg","npc-bystander.svg"],
  "Self-Discipline": ["npc-friend_game.svg"],
  "Care for Property": ["npc-broken_pen.svg","npc-bystander.svg"],
  "Queue Discipline": ["npc-canteen_tray.svg","npc-bystander.svg"],
  "Lost School ID": ["npc-lost_id.svg","npc-bystander.svg"],
  "Sharing Materials": ["npc-notebook_share.svg","npc-bystander.svg"],
  "Respect for Staff": ["npc-cleaner_broom.svg","npc-bystander.svg"],

  "Family / Empathy": ["npc-sibling_charger.svg"],
  "Digital Citizenship": ["npc-digit_mistake_phone.svg","npc-bystander.svg","npc-hyper_sharer_phone.svg"],
  "Household Responsibility": ["npc-parent.svg"],
  "Integrity": ["npc-integrity_gc.svg","npc-bystander.svg"],
  "Responsible Social Media": ["npc-digit_mistake_phone.svg","npc-bystander.svg"],
  "Helping at Home": ["npc-groceries_bag.svg","npc-parent.svg"],
  "Budget Talk": ["npc-ledger.svg"],

  "Peer Pressure": ["npc-friend_game.svg","npc-bystander.svg"],
  "Responsibility": ["npc-teammate_clip.svg"],
  "Respect & Consent": ["npc-leaker_photo.svg","npc-bystander.svg"],
  "Academic Honesty": ["npc-plagiarism_paper.svg","npc-bystander.svg"],
  "Group Study vs Party": ["npc-notebook_share.svg","npc-bystander.svg"],
  "Return Borrowed Items": ["npc-calculator.svg","npc-bystander.svg"],
  "Healthy Boundaries": ["npc-stop_hand.svg","npc-bystander.svg"],

  "Community / Civic Duty": ["npc-civic_trash.svg","npc-cleaner_broom.svg","npc-cleaner_grabber.svg"],
  "National / Cultural Respect": ["npc-cultural_friend.svg","npc-bystander.svg"],
  "Ethical Leadership": ["npc-ledger.svg","npc-officer_clipboard.svg"],
  "Community Discourse": ["npc-community_megaphone.svg","npc-officer_clipboard.svg","npc-resident.svg"],
  "Volunteer Drive": ["npc-civic_trash.svg","npc-resident.svg"],
  "Disaster Relief": ["npc-relief_box.svg","npc-cleaner_broom.svg","npc-cleaner_grabber.svg"],
  "Civic Speaking": ["npc-community_megaphone.svg","npc-officer_clipboard.svg"]
};

// Lines per topic (intro/correct/incorrect); only key ones updated to save space
const LINES = {
  "Honesty / Friends": {intro:["Uy, may nahulog na barya.","Sino kaya nawalan?"], correct:["Salamat sa katapatan!","Ayos, nahanap may-ari!"], incorrect:["Hindi atin ‘yan.","Baka may maghanap niyan."]},
  "Helping / Respect": {intro:["Hi, new here… puwede makisabay?","Tara, tulungan natin."], correct:["Thanks for welcoming me!","Ganyan ang respeto."], incorrect:["Masakit ‘yung biro na ‘yan.","Mas ok kung lalapitan natin siya."]},
  "Self-Discipline": {intro:["Rank game na? O review muna tayo?"], correct:["Nice! Review muna, then laro."], incorrect:["Sayang, magre-review na lang sana tayo."]},
  "Care for Property": {intro:["Sorry… parang nasira ko pen mo."], correct:["Salamat sa mahinahong usapan."], incorrect:["Huwag naman sigawan—pag-usapan natin."]},
  "Queue Discipline": {intro:[" pila tayo maayos ha?","Dami ng tao sa canteen."], correct:["Good job sa pagsunod sa pila!"], incorrect:["Unahin ang disiplinang pampubliko."]},
  "Lost School ID": {intro:["May nakita akong ID dito."],"correct":["Hanapin natin ang may-ari."],"incorrect":["Bawal ang itago ang ID."]},
  "Sharing Materials": {intro:["Wala akong notebook ngayon…"],"correct":["Salamat sa pag-share!"],"incorrect":["Sana pinahiram mo muna."]},
  "Respect for Staff": {intro:["Salamat sa paglinis!"],"correct":["Tamang respeto sa staff."],"incorrect":["Hindi tama ang mang-insulto."],},
  "Family / Empathy": {intro:["Natakot akong sabihin kay mama…"], correct:["Buti sinamahan mo ‘ko."], incorrect:["Mas okay kung kalmado tayo."]},
  "Digital Citizenship": {intro:["Oops, mali yata ako sa GC.","…wag nating gawing meme.","Pwede ko bang i-correct privately?"], correct:["Ayos na, salamat sa respect.","Tama, private na lang.","Good call—no shaming."], incorrect:["Hindi nakakatawa ang panlalait.","Delikado ‘yan.","Huwag i-share, please."]},
  "Household Responsibility": {intro:["Puwede bang tulong sandali, anak?"], correct:["Salamat, balik ka sa aral."], incorrect:["Mas maigi kung nag-uusap tayo."]},
  "Integrity": {intro:["May nagse-share ng sagot sa GC…"], correct:["Good choice—aral muna."], incorrect:["Hindi tama, kahit mataas pa score."]},
  "Responsible Social Media": {intro:["May mali sa post—ano gagawin?"], correct:["I-correct ng maayos; walang panlilibak."], incorrect:["Huwag gawing meme ang pagkakamali."]},
  "Helping at Home": {intro:["Tulungan mo muna si mama/papa?"], correct:["Salamat sa pagtulong!"]},
  "Budget Talk": {intro:["May natirang pondo…"], correct:["Transparency muna."], incorrect:["Hindi puwede sa personal." ]},
  "Peer Pressure": {intro:["Tara, cut muna?","Hmm… di okay ‘yan."], correct:["Saludo sa paninindigan mo."], incorrect:["Baka makasama ‘yan."]},
  "Responsibility": {intro:["Deadline na bukas, ready na ba slides?"], correct:["Solid, team player!"], incorrect:["Sabihin mo muna sa group, please."]},
  "Respect & Consent": {intro:["May nag-forward ng photo niya…","Stop. Consent muna."], correct:["Salamat sa pagprotekta.","Burahin na ‘yan."], incorrect:["Bawal i-share nang walang permiso."]},
  "Academic Honesty": {intro:["Pwede kaya i-copy paste?"], correct:["Tamang turuan, hindi tawanan."], incorrect:["Hindi tama ang plagiarism."]},
  "Group Study vs Party": {intro:["Review night or party?"], correct:["Studies first, then celebrate."], incorrect:["Prioritize responsibilities."]},
  "Return Borrowed Items": {intro:["Naibalik mo na ba gamit niya?"], correct:["Thanks sa honesty."], incorrect:["Ibalik agad ang pinahiram."]},
  "Healthy Boundaries": {intro:["Respeto sa ‘no’ ay mahalaga."], correct:["Salamat sa pag-intindi."], incorrect:["Consent is non-negotiable."]},
  "Community / Civic Duty": {intro:["Ang daming kalat sa park.","Kunin ko ‘to gamit broom.","Ako sa grabber."], correct:["Nice teamwork!","Ganda ng inisyatibo.","Sama-sama tayo."], incorrect:["Hindi solusyon ang sisi."]},
  "National / Cultural Respect": {intro:["Iba ang salita ko…","Welcome!"], correct:["Salamat sa pagrespeto.","Ang saya pag kasama lahat."], incorrect:["Hindi tama ang panlalait."]},
  "Ethical Leadership": {intro:["May sobrang pondo, paano i-report?","Ilagay sa ledger."], correct:["Transparency FTW.","Legit na lider ka."], incorrect:["Hindi puwedeng personal ang pondo."]},
  "Community Discourse": {intro:["Pag-usapan natin ‘yung curfew nang maayos.","I-ready ko notes.","Salamat sa pagdalo!"], correct:["Ang ganda ng payo mo.","Respectful ang tono.","Productive ‘to!"], incorrect:["Wag sigawan sa comments."]},
  "Volunteer Drive": {intro:["Mag-organize tayo ng volunteers."], correct:["Ayos, tara!"], incorrect:["Kilos muna kaysa sisi."]},
  "Disaster Relief": {intro:["Mag-ayos ng relief packs tayo."], correct:["Salamat sa tulong!"]},
  "Civic Speaking": {intro:["Magbahagi ng punto nang mahinahon."], correct:["Galing! Civil discourse iyan."]}
};

// Expanded scenarios
const SCENARIOS={
  7:[
    {topic:"Honesty / Friends",text:"Nakita mong may nahulog na barya ang kaklase mo sa canteen. Walang nakapansin.",choices:[
      {label:"A",text:"Ibulsa mo na lang, maliit lang naman.",good:false,reflection:"Mas mahalaga ang katapatan kahit maliit na bagay."},
      {label:"B",text:"Hanapin ang may-ari at ibalik ang barya.",good:true,reflection:"Tamang gawain ang pagiging tapat."},
      {label:"C",text:"I-post sa group chat para may sumagot kung kanino.",good:true,reflection:"Maayos na paraan ito para hanapin ang may-ari."}
    ]},
    {topic:"Helping / Respect",text:"May bagong transferee na tahimik at walang kakilala.",choices:[
      {label:"A",text:"Lapitan at isama sa grupo sa recess.",good:true,reflection:"Pagiging inklusibo at pakikitungo."},
      {label:"B",text:"Hayaan na lang, baka ayaw niya ng kausap.",good:false,reflection:"Mas maigi magpakita ng kabutihan."},
      {label:"C",text:"Tawanan dahil sa accent niya.",good:false,reflection:"Igalang ang pagkakaiba-iba."}
    ]},
    {topic:"Self-Discipline",text:"May quiz bukas pero gusto mong maglaro sa cellphone ngayon.",choices:[
      {label:"A",text:"Mag-review muna bago maglaro.",good:true,reflection:"Pagpapahalaga sa oras."},
      {label:"B",text:"Bahala na, sanay ka namang mag-guess.",good:false,reflection:"Mas mabuting ihanda ang sarili."},
      {label:"C",text:"Kopya na lang bukas.",good:false,reflection:"Hindi tama ang pandaraya."}
    ]},
    {topic:"Care for Property",text:"Inutangan ka ng ballpen ng kaklase. Pagbalik, may sira na.",choices:[
      {label:"A",text:"Sabihin nang mahinahon at maghanap ng solusyon.",good:true,reflection:"Mabuting pag-uusap at responsibilidad."},
      {label:"B",text:"Sigawan siya sa harap ng iba.",good:false,reflection:"Hindi kailangan ng kahihiyan."},
      {label:"C",text:"Iwasan na lang siya.",good:false,reflection:"Mas maayos ang pagharap kaysa pag-iwas."}
    ]},
    {topic:"Queue Discipline",text:"Mahaba ang pila sa canteen at may sumisingit.",choices:[
      {label:"A",text:"Sabihan nang maayos na magpila nang tama.",good:true,reflection:"Disiplina at respeto sa iba."},
      {label:"B",text:"Sumingit ka na rin.",good:false,reflection:"Hindi makatao ang pangunguna sa iba."},
      {label:"C",text:"Magalit at isugod.",good:false,reflection:"Kalmadong pag-uusap ang kailangan."}
    ]},
    {topic:"Lost School ID",text:"Nakakita ka ng school ID sa sahig.",choices:[
      {label:"A",text:"Dalhin sa lost-and-found / guard.",good:true,reflection:"Tamang proseso para maibalik sa may-ari."},
      {label:"B",text:"Iuwi at gawing souvenir.",good:false,reflection:"Hindi tama ang pag-keep ng hindi iyo."},
      {label:"C",text:"I-post ang picture ng ID online.",good:false,reflection:"Delikado sa privacy."}
    ]},
    {topic:"Sharing Materials",text:"Wala ng notebook ang kaklase mo ngayong araw.",choices:[
      {label:"A",text:"Pahiram ng notes at tulungan maghabol.",good:true,reflection:"Pagbabahagi at pagtutulungan."},
      {label:"B",text:"Huwag mo siyang pansinin.",good:false,reflection:"Mas mabuti ang pagtulong."},
      {label:"C",text:"I-post sa GC na pabaya siya.",good:false,reflection:"Hindi makatutulong ang panlilibak."}
    ]},
    {topic:"Respect for Staff",text:"Nakita mong may nag-aasar sa janitor habang naglilinis.",choices:[
      {label:"A",text:"Pigilan at sabihing igalang ang staff.",good:true,reflection:"Respetuhin ang bawat trabaho."},
      {label:"B",text:"Tumawa ka na lang.",good:false,reflection:"Kawalan ng empatiya."},
      {label:"C",text:"Dagdagan ang biro.",good:false,reflection:"Hindi tama ang panunuya."}
    ]}
  ],
  8:[
    {topic:"Family / Empathy",text:"Your sibling broke your phone charger but is afraid to tell your parents. What should you do?",choices:[
      {label:"A",text:"Ignore and blame someone else.",good:false,reflection:"Paninisi ay hindi nakakatulong."},
      {label:"B",text:"Talk calmly and help them explain to your parents.",good:true,reflection:"Empathy at komunikasyon."},
      {label:"C",text:"Yell and tell immediately.",good:false,reflection:"Iwasan ang pagsigaw."}
    ]},
    {topic:"Digital Citizenship",text:"May kaklase kang mali ang sagot sa GC. Natawa ang iba.",choices:[
      {label:"A",text:"I-correct nang maayos at sa private message.",good:true,reflection:"Pagrespeto online."},
      {label:"B",text:"Gawan ng meme para masaya.",good:false,reflection:"Panlilibak ito."},
      {label:"C",text:"Hayaan na lang, wala sa’yo.",good:false,reflection:"Tumayo para sa tama."}
    ]},
    {topic:"Household Responsibility",text:"May takdang-aralin pero may utos na simpleng gawain sa bahay.",choices:[
      {label:"A",text:"Tumulong muna, tapos balik sa assignment.",good:true,reflection:"Pagtutulungan at balance."},
      {label:"B",text:"Magalit at tumanggi.",good:false,reflection:"Maging magalang at mahinahon."},
      {label:"C",text:"Iwan lahat, bahala na bukas.",good:false,reflection:"Time management ang susi."}
    ]},
    {topic:"Integrity",text:"Nakita mong may kopyahan sa GC para sa quiz.",choices:[
      {label:"A",text:"Sumali na rin.",good:false,reflection:"Integridad higit sa score."},
      {label:"B",text:"Iwasan at mag-aral nang maayos.",good:true,reflection:"Pangmatagalang pagkatuto."},
      {label:"C",text:"I-report kung lumalala.",good:true,reflection:"Kilos para sa kabutihan ng lahat."}
    ]},
    {topic:"Responsible Social Media",text:"May nagkamaling info sa post ng kaklase.",choices:[
      {label:"A",text:"I-correct respectfully; walang pang-aalipusta.",good:true,reflection:"Responsableng komunikasyon online."},
      {label:"B",text:"I-screenshot at pagtawanan.",good:false,reflection:"Nakakasakit at di-makatao."},
      {label:"C",text:"I-reshare para mapahiya.",good:false,reflection:"Hindi solusyon ang paninisi."}
    ]},
    {topic:"Helping at Home",text:"Pagod ang magulang mo sa trabaho.",choices:[
      {label:"A",text:"Mag-alok na maghugas ng pinggan/linis.",good:true,reflection:"Empatiya sa pamilya."},
      {label:"B",text:"Mag-complain na abala ka.",good:false,reflection:"Pagiging maunawain ang kailangan."},
      {label:"C",text:"Magpahinga rin sila? Bahala na bukas.",good:false,reflection:"Tulong ngayon, gawa mamaya."}
    ]},
    {topic:"Budget Talk",text:"Nagkulang ang pondo sa group expense.",choices:[
      {label:"A",text:"Ilista nang maayos at mag-ambag nang patas.",good:true,reflection:"Transparency at honesty."},
      {label:"B",text:"I-charge sa isang member nang di nagpapaalam.",good:false,reflection:"Hindi patas."},
      {label:"C",text:"Itago ang sobra.",good:false,reflection:"Mali ang pagbulsa ng pondo."}
    ]}
  ],
  9:[
    {topic:"Peer Pressure",text:"Inaya ka ng barkada na laktawan ang klase para mag-arcade.",choices:[
      {label:"A",text:"Tumanggi at mag-alok ng ibang time na legal.",good:true,reflection:"Paninindigan sa tama."},
      {label:"B",text:"Sige na, minsan lang.",good:false,reflection:"Iwas sa kapahamakang desisyon."},
      {label:"C",text:"Isumbong agad sa magulang nila.",good:false,reflection:"Magpakatino nang hindi nananakit."}
    ]},
    {topic:"Responsibility",text:"Group project deadline bukas at ikaw ang may hawak ng final slides.",choices:[
      {label:"A",text:"Gawin mo na ngayon at mag-update sa grupo.",good:true,reflection:"Pananagutan sa team."},
      {label:"B",text:"Ipasa kahit kulang.",good:false,reflection:"Kalidad at honesty mahalaga."},
      {label:"C",text:"Iwan sa isang member nang walang heads-up.",good:false,reflection:"Hindi patas."}
    ]},
    {topic:"Respect & Consent",text:"May nag-share ng private photo ng kaklase nang walang permiso.",choices:[
      {label:"A",text:"Huwag i-forward; i-encourage na burahin.",good:true,reflection:"Protektahan ang privacy."},
      {label:"B",text:"I-forward sa close friends lang.",good:false,reflection:"Kumakalat pa rin."},
      {label:"C",text:"I-post para malaman ng lahat.",good:false,reflection:"Mas makakasakit ito."}
    ]},
    {topic:"Academic Honesty",text:"Nahuli mong nagko-copy-paste ng essay ang kaklase mo.",choices:[
      {label:"A",text:"Tulungan siyang maintindihan ang plagiarism.",good:true,reflection:"Itama, hindi ipahiya."},
      {label:"B",text:"I-broadcast sa GC.",good:false,reflection:"Iwasan ang public shaming."},
      {label:"C",text:"Kopyahin mo na rin.",good:false,reflection:"Dalawang mali ay hindi tama."}
    ]},
    {topic:"Group Study vs Party",text:"May exam bukas, may party din ngayon.",choices:[
      {label:"A",text:"Mag-review kasama ang group at mag-party kapag tapos na.",good:true,reflection:"Priorities muna."},
      {label:"B",text:"Party muna kahit hindi pa handa.",good:false,reflection:"Hindi responsable."},
      {label:"C",text:"‘Bahala na’ sa exam.",good:false,reflection:"Mas mabuti ang paghahanda."}
    ]},
    {topic:"Return Borrowed Items",text:"Nanghiram ka ng calculator. Tapos na exam.",choices:[
      {label:"A",text:"Ibalik agad at magpasalamat.",good:true,reflection:"Honesty at gratitude."},
      {label:"B",text:"Gamitin pa hanggang gusto mo.",good:false,reflection:"Hindi sa iyo ang gamit."},
      {label:"C",text:"Iwasan ang may-ari.",good:false,reflection:"Harapin nang maayos."}
    ]},
    {topic:"Healthy Boundaries",text:"May tumitiyempo ng hawak/‘joke’ na di mo gusto.",choices:[
      {label:"A",text:"Sabihing ‘hindi’ at lumayo; humingi ng tulong kung kailangan.",good:true,reflection:"Igalang ang boundaries."},
      {label:"B",text:"Pagtawanan na lang.",good:false,reflection:"Hindi dapat binabalewala."},
      {label:"C",text:"Gantihan din.",good:false,reflection:"Violence is not the answer."}
    ]}
  ],
  10:[
    {topic:"Community / Civic Duty",text:"Napansin mong may basurang iniwan sa park matapos ang school event.",choices:[
      {label:"A",text:"Mag-ayos at mag-organize ng clean-up.",good:true,reflection:"Kilos para sa komunidad."},
      {label:"B",text:"Hindi natin trabaho ‘yan.",good:false,reflection:"Lahat may pananagutan."},
      {label:"C",text:"I-post para mapahiya ang organizers.",good:false,reflection:"Mas mainam ang solusyon."}
    ]},
    {topic:"National / Cultural Respect",text:"May kaklase na galing ibang rehiyon at iba ang wika.",choices:[
      {label:"A",text:"Alamin at pahalagahan ang kultura niya.",good:true,reflection:"Pagrespeto sa pagkakaiba."},
      {label:"B",text:"Piliting sumunod sa nakasanayan dito.",good:false,reflection:"Hindi makatao."},
      {label:"C",text:"Gawing biro ang accent.",good:false,reflection:"Panlalait ay mali."}
    ]},
    {topic:"Ethical Leadership",text:"Class officer ka at may natitirang pera.",choices:[
      {label:"A",text:"Ibalik at i-report nang malinaw.",good:true,reflection:"Tapat na pamumuno."},
      {label:"B",text:"I-share sa friends.",good:false,reflection:"Hindi wasto."},
      {label:"C",text:"Bilhan ng snacks ang barkada.",good:false,reflection:"Conflict of interest."}
    ]},
    {topic:"Community Discourse",text:"May issue sa barangay tungkol sa curfew.",choices:[
      {label:"A",text:"Makilahok nang mahinahon; magbigay mungkahi.",good:true,reflection:"Civil discourse works."},
      {label:"B",text:"Magsisigaw sa comments.",good:false,reflection:"Hindi nakakatulong."},
      {label:"C",text:"Manahimik na lang.",good:false,reflection:"Boses ng kabataan ay mahalaga."}
    ]},
    {topic:"Volunteer Drive",text:"Nag-organize ng clean-up / tutorial drive ang youth org.",choices:[
      {label:"A",text:"Sumali at mag-imbita pa.",good:true,reflection:"Bayanihan spirit."},
      {label:"B",text:"I-criticize na walang silbi.",good:false,reflection:"Mas mabuti ang pagkilos."},
      {label:"C",text:"Hintayin na lang matapos.",good:false,reflection:"Participation ang kailangan."}
    ]},
    {topic:"Disaster Relief",text:"May relief operations matapos ang bagyo.",choices:[
      {label:"A",text:"Tumulong sa pag-pack at pamigay.",good:true,reflection:"Tulong sa nangangailangan."},
      {label:"B",text:"Mag-picture lang para sa clout.",good:false,reflection:"Hindi ito palabas."},
      {label:"C",text:"Iwasan dahil madumi.",good:false,reflection:"Kailangan ang malasakit."}
    ]},
    {topic:"Civic Speaking",text:"May open forum sa barangay hall.",choices:[
      {label:"A",text:"Magsalita nang may respeto at pakikinig.",good:true,reflection:"Maayos na pakikilahok."},
      {label:"B",text:"Manigaw at mang-insulto.",good:false,reflection:"Hindi nakatutulong."},
      {label:"C",text:"Huwag nang pumunta.",good:false,reflection:"Ang partisipasyon ay mahalaga."}
    ]}
  ]
};

// --- Existing runtime (simplified from previous build) ---
const STATE={grade:7,pool:[],index:0,goodCount:0,completed:false,answeredAtIndex:-1};

function shuffle(arr){for(let i=arr.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[arr[i],arr[j]]=[arr[j],arr[i]]}return arr}
const stageEl = ()=>document.querySelector('#stage'); const confettiCanvas=()=>document.querySelector('#confetti'); const charWrap=()=>document.querySelector('#charWrap');
const npcWraps=['#npcWrap1','#npcWrap2','#npcWrap3']; const npcObjs=['#npcSVG1','#npcSVG2','#npcSVG3'];
const bubbleEls=['#bubble1','#bubble2','#bubble3']; const lineSpans=['#npcLine1','#npcLine2','#npcLine3'];
const sndCorrect=()=>document.querySelector('#sndCorrect'); const sndIncorrect=()=>document.querySelector('#sndIncorrect'); const sndWin=()=>document.querySelector('#sndWin');

function applyBackground(grade, topic){ const kind=(BG_MAP[grade]&&BG_MAP[grade][topic])||'hallway'; const st=stageEl(); st.classList.remove('city'); if(kind==='city') st.classList.add('city'); }
function applyCast(topic){
  const files=CAST_MAP[topic]||[];
  npcObjs.forEach((sel,i)=>{ const file=files[i]; const obj=document.querySelector(sel), wrap=document.querySelector(npcWraps[i]);
    if(file){ obj.setAttribute('data',`assets/${file}`); wrap.classList.remove('hidden'); } else { wrap.classList.add('hidden'); }
  });
  const pack=LINES[topic]; const intro=(pack&&pack.intro)||[];
  lineSpans.forEach((sel,i)=>{ const span=document.querySelector(sel); span.textContent=intro[i]||''; });
  bubbleEls.forEach((sel,i)=>{ const el=document.querySelector(sel); (intro[i])?el.classList.remove('hidden'):el.classList.add('hidden'); });
}

function startLevel(){STATE.grade=Number(document.querySelector('input[name="grade"]:checked').value);
  STATE.pool=shuffle([...SCENARIOS[STATE.grade]]); STATE.index=0; STATE.goodCount=0; STATE.completed=false;
  document.querySelector('#progressCard').classList.remove('hidden'); document.querySelector('#scenarioTotal').textContent=STATE.pool.length;
  document.querySelector('#gradeBadge').textContent=`Grade ${STATE.grade}`; document.querySelector('#topicBadge').textContent='—';
  document.querySelector('#btnNext').disabled=true; setPose('#charSVG','neutral'); npcObjs.forEach(sel=>setPose(sel,'concerned'));
  setSceneMsg('Let’s begin. Think about the most makatao action.'); resizeConfetti(); renderScenario(); updateProgress();
}
function updateProgress(){ document.querySelector('#goodCount').textContent=STATE.goodCount; const pct=Math.min(100,Math.round((STATE.goodCount/5)*100)); document.querySelector('#progressFill').style.width=pct+'%'; document.querySelector('#scenarioIndex').textContent=Math.min(STATE.index+1,STATE.pool.length); }
function renderScenario(){ if(STATE.completed)return; if(STATE.goodCount>=5){win();return} if(STATE.index>=STATE.pool.length){STATE.pool=shuffle([...SCENARIOS[STATE.grade]]); STATE.index=0}

  // reset anti-spam for this scenario
  STATE.answeredAtIndex = -1;
  document.querySelector('#choices').style.pointerEvents = 'auto';

  const s=STATE.pool[STATE.index]; document.querySelector('#topicBadge').textContent=s.topic; setSceneMsg(s.text); hideReflect(); setPose('#charSVG','concerned'); npcObjs.forEach(sel=>setPose(sel,'concerned'));
  applyBackground(STATE.grade, s.topic); applyCast(s.topic);
  const wrap=document.querySelector('#choices'); wrap.innerHTML=''; s.choices.forEach(ch=>{ const d=document.createElement('div'); d.className='choice'; d.dataset.good=ch.good?'1':'0'; d.dataset.reflection=ch.reflection;
    d.innerHTML=`<span class='label'>${ch.label}.</span><span class='txt'>${ch.text}</span>`; d.addEventListener('click',()=>handleChoice(d,s.topic)); wrap.appendChild(d); });
  document.querySelector('#btnNext').disabled=true;
}
function handleChoice(d, topic){
  // ignore extra clicks once a correct answer has already been counted for this scenario
  if (STATE.answeredAtIndex === STATE.index) return;

  document.querySelectorAll('.choice').forEach(c=>c.classList.remove('correct','incorrect')); npcWraps.forEach(sel=>document.querySelector(sel).classList.remove('celebrate','shake'));
  const ok=d.dataset.good==='1'; d.classList.add(ok?'correct':'incorrect'); const refl=d.dataset.reflection||''; setReflectMsg(refl); showReflect();
  setPose('#charSVG', ok?'happy':'concerned'); npcObjs.forEach(sel=>setPose(sel, ok?'happy':'concerned'));
  const pack=LINES[topic]||{}; const arr= ok ? (pack.correct||[]) : (pack.incorrect||[]);
  lineSpans.forEach((sel,i)=>{ const span=document.querySelector(sel); span.textContent=arr[i]||''; });
  bubbleEls.forEach((sel,i)=>{ const el=document.querySelector(sel); (arr[i])?el.classList.remove('hidden'):el.classList.add('hidden'); });
  document.querySelector('#btnNext').disabled=false;

  if(ok){
    if (STATE.answeredAtIndex !== STATE.index){
      STATE.goodCount+=1;
      STATE.answeredAtIndex = STATE.index; // mark counted
    }
    document.querySelector('#choices').style.pointerEvents = 'none'; // lock choices after correct
    celebrate(); sndCorrect().currentTime=0; sndCorrect().play();
  } else {
    npcWraps.forEach(sel=>document.querySelector(sel).classList.add('shake')); sndIncorrect().currentTime=0; sndIncorrect().play();
  }
  updateProgress();
}
function nextScenario(){ hideReflect(); STATE.index+=1; renderScenario(); }
function win(){ document.querySelector('#winGrade').textContent=STATE.grade; document.querySelector('#levelCompleteModal').classList.remove('hidden'); STATE.completed=true;
  setPose('#charSVG','happy'); npcObjs.forEach(sel=>setPose(sel,'happy')); setSceneMsg('Panalo! Keep practicing ethical choices.'); celebrate(); sndWin().currentTime=0; sndWin().play(); }

function setPose(selector, kind){ const obj=document.querySelector(selector); if(!obj||!obj.contentDocument) return; const doc=obj.contentDocument;
  const poses={neutral:doc.getElementById('poseNeutral'),concerned:doc.getElementById('poseConcerned'),happy:doc.getElementById('poseHappy')};
  Object.values(poses).forEach(p=>p&&(p.style.display='none')); if(poses[kind])poses[kind].style.display='inline';
}
['#charSVG','#npcSVG1','#npcSVG2','#npcSVG3'].forEach(id=>document.querySelector(id).addEventListener('load',()=>setPose(id,'concerned')));

let confettiParticles=[]; let confettiTimer=null;
function resizeConfetti(){ const c=confettiCanvas(); if(!c)return; const r=stageEl().getBoundingClientRect(); c.width=r.width; c.height=r.height; }
window.addEventListener('resize',resizeConfetti);
function celebrate(){ playerJump(); npcCelebrate(); spawnConfetti(260); if(!confettiTimer){confettiTimer=requestAnimationFrame(tickConfetti);} }
function playerJump(){ const el=charWrap(); el.classList.remove('jump3'); void el.offsetWidth; el.classList.add('jump3'); }
function npcCelebrate(){ npcWraps.forEach(sel=>{ const el=document.querySelector(sel); if(el && !el.classList.contains('hidden')){ el.classList.remove('celebrate'); void el.offsetWidth; el.classList.add('celebrate'); }}); }
function spawnConfetti(n){ const c=confettiCanvas(); if(!c)return; const w=c.width, h=c.height;
  for(let i=0;i<n;i++){ confettiParticles.push({ x:w*0.2+Math.random()*w*0.6, y:h*0.2, vx:(Math.random()-0.5)*4, vy:-(3+Math.random()*3), g:0.12+Math.random()*0.06, life:60+Math.random()*40, size:3+Math.random()*4, rot:Math.random()*Math.PI, vr:(Math.random()-0.5)*0.2, shape:Math.random()<0.5?'rect':'circle' }); } }
function tickConfetti(){ const c=confettiCanvas(); if(!c){confettiTimer=null; return;} const ctx=c.getContext('2d'); ctx.clearRect(0,0,c.width,c.height);
  confettiParticles.forEach(p=>{ p.vy+=p.g; p.x+=p.vx; p.y+=p.vy; p.rot+=p.vr; p.life--; ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.rot); ctx.globalAlpha=Math.max(0,Math.min(1,p.life/30)); const hue=(p.x/c.width)*360; ctx.fillStyle=`hsl(${hue},90%,60%)`; if(p.shape==='rect'){ ctx.fillRect(-p.size,-p.size,p.size*2,p.size*2); } else { ctx.beginPath(); ctx.arc(0,0,p.size,0,Math.PI*2); ctx.fill(); } ctx.restore(); });
  confettiParticles=confettiParticles.filter(p=> p.life>0 && p.y < c.height+20); if(confettiParticles.length>0){ confettiTimer=requestAnimationFrame(tickConfetti); } else { confettiTimer=null; ctx.clearRect(0,0,c.width,c.height); }
}
function setSceneMsg(t){ document.querySelector('#sceneMsg').textContent=t; } function setReflectMsg(t){ document.querySelector('#reflectMsg').textContent=t; }
function showReflect(){ document.querySelector('#messageBar .reflect').classList.remove('hidden'); }
function hideReflect(){ document.querySelector('#messageBar .reflect').classList.add('hidden'); }

document.querySelector('#btnStart').addEventListener('click',startLevel); document.querySelector('#btnNext').addEventListener('click',nextScenario);
document.querySelector('#btnPlayAgain').addEventListener('click',()=>{document.querySelector('#levelCompleteModal').classList.add('hidden');startLevel()});
document.querySelector('#btnChangeGrade').addEventListener('click',()=>{document.querySelector('#levelCompleteModal').classList.add('hidden');window.scrollTo({top:0,behavior:'smooth'})});
document.querySelector('#btnReset').addEventListener('click',()=>{window.location.reload()});
document.querySelector('#btnHowTo').addEventListener('click',()=>document.querySelector('#howToModal').classList.remove('hidden'));
document.querySelector('#btnCloseHowTo').addEventListener('click',()=>document.querySelector('#howToModal').classList.add('hidden'));
