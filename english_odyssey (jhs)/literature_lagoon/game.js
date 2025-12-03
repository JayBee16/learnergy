
// Genre Grab! v14 — expanded pools + 2-strike fail; keeps UI/hover/modal behavior
(() => {
  const SVGNS = 'http://www.w3.org/2000/svg';
  const $ = (id) => document.getElementById(id);

  // Elements
  const svg = $('game');
  const startBtn = $('btnStart');
  const replayBtn = $('btnReplay');
  const difficultySel = $('difficulty');
  const foundEl = $('found');
  const timerEl = $('timer');
  const statusEl = $('status');
  const defBox = $('definition');

  // Modal elements
  const startModal = document.getElementById('startModal');
  const btnGo = document.getElementById('btnGo');
  const btnCancel = document.getElementById('btnCancel');
  const modalDiff = document.getElementById('modalDiff');

  // ===== EXPANDED POOLS =====
  // Each grade: ~28–32 correct + ~35–40 distractors
  const POOLS = {
    g7: {
      correct: [
        'Fiction','Nonfiction','Poetry','Drama','Mystery','Fable','Fairy Tale','Short Story','Novel','Author',
        'Metaphor','Simile','Rhyme','Plot','Character','Setting','Theme','Conflict','Narrator','Dialogue',
        'Protagonist','Antagonist','Stanza','Verse','Rhythm','Chorus','Moral','Speaker','Scene','Chapter'
      ],
      distractors: [
        'Banana','Bricks','Car','Selfie','Laptop','Volcano','Spoon','Pillow','Backpack','Rainbow',
        'Doorbell','Bicycle','Wallpaper','Shoelace','Umbrella','Coconut','Basketball','Stapler','Toothbrush','Wallet',
        'Headphones','Charger','Watermelon','Keychain','Fridge','Toaster','Microwave','Marker','Scissors','Notebook',
        'Pineapple','Elevator','Swimming Pool','Bench','Faucet','Trashcan','Drone','Joystick'
      ]
    },
    g8: {
      correct: [
        'Myth','Legend','Folktale','Fantasy','Biography','Autobiography','Realistic Fiction','Historical Fiction','Science Fiction','Memoir',
        'Personification','Alliteration','Onomatopoeia','Hyperbole','Symbolism','Imagery','Mood','Tone','Climax','Resolution',
        'Exposition','Rising Action','Falling Action','Point of View','First Person','Third Person','Foreshadowing','Flashback','Motif','Theme',
        'Conflict','Setting','Characterization'
      ],
      distractors: [
        'Keyboard','Aircon','Sandwich','Zebra','Marker','Slippers','Wallpaper','Pencil','Notebook','Calculator',
        'Telescope','Microscope','Chalk','Whiteboard','Eraser','Highlighter','Battery','Tripod','Camera','Joystick',
        'Bluetooth','WiFi','Router','Firewall','Ethernet','Spreadsheet','Invoice','Receipt','Helmet','Goggles',
        'Raincoat','Toothpaste','Shampoo','Perfume','Sofa','Curtain','Cable','Backhoe','Bulldozer','Crayon'
      ]
    },
    g9: {
      correct: [
        'Dystopia','Utopia','Magical Realism','Satire','Allegory','Parable','Irony','Dramatic Irony','Situational Irony','Verbal Irony',
        'Hyperbole','Understatement','Foreshadowing','Flashback','Motif','Archetype','Symbolism','Imagery','Allusion','Paradox',
        'Juxtaposition','Stream of Consciousness','Free Verse','Blank Verse','Internal Rhyme','Iambic Pentameter','Tone','Mood','Theme','Diction'
      ],
      distractors: [
        'Firewall','Ethernet','Algorithm','Drone','Router','Dashboard','Invoice','Screwdriver','Helmet','Joystick',
        'Gearbox','Piston','Carburetor','Hard Drive','Motherboard','Spreadsheet','LAN Cable','Powerbank','Thermometer','G-Clamp',
        'Wheelbarrow','Crane','Backhoe','Torque Wrench','Hammer','Saw','Wrench','Compass','Triangle','Protractor',
        'Parabola','Isotope','Microchip','Calculator','Cable Tie','Packing Tape','Clipboard','Folder','Staple Wire','Velcro'
      ]
    },
    g10: {
      correct: [
        'Epistolary','Bildungsroman','Tragedy','Comedy','Parody','Pastiche','Ode','Elegy','Sonnet','Ballad',
        'Oxymoron','Onomatopoeia','Consonance','Assonance','Anaphora','Chiasmus','Enjambment','Caesura','Synecdoche','Metonymy',
        'Allusion','Apostrophe','Euphemism','Litotes','Antithesis','Polysyndeton','Asyndeton','Soliloquy','Monologue','Aside',
        'Frame Narrative','In Medias Res'
      ],
      distractors: [
        'Blockchain','Photosynthesis','Isotope','Parabola','Microchip','Carburetor','Nebula','Charger','Spreadsheet','Thermostat',
        'Barcode','QR Code','Firmware','GPU','CPU','Server Rack','Database','Joystick','Vector','Raster',
        'Catalyst','Beaker','Test Tube','Bunsen Burner','Goggles','Titration','Stethoscope','Syringe','X-ray','MRI',
        'Voltmeter','Oscilloscope','Gear Ratio','Crankshaft','Air Filter','Spark Plug','Antenna','WiFi Repeater','Drone','Tripod'
      ]
    }
  };

  // Definitions (added many new correct terms; others fallback to a generic message)
  const DEFINITIONS = {
    'Fiction':'Imagined stories about made-up events or people.',
    'Nonfiction':'Texts about real people, events, or ideas.',
    'Poetry':'Writing that uses rhythm and expressive language.',
    'Drama':'A story written to be performed on stage.',
    'Mystery':'A story that centers on solving a puzzle or crime.',
    'Fable':'A short tale, often with animals, that teaches a moral.',
    'Fairy Tale':'A folk story with magic and fantastical elements.',
    'Short Story':'A brief work of fiction focusing on a single event.',
    'Novel':'A long work of narrative fiction.',
    'Author':'The writer of a text.',
    'Metaphor':'A direct comparison: A is B (“Time is a thief”).',
    'Simile':'A comparison using like or as.',
    'Rhyme':'Similar ending sounds (cat/hat).',
    'Plot':'The sequence of events in a story.',
    'Character':'A person or being in a story.',
    'Setting':'When and where the story happens.',
    'Theme':'The central message or insight.',
    'Conflict':'A struggle between opposing forces.',
    'Narrator':'The voice that tells the story.',
    'Dialogue':'Characters’ spoken words.',
    'Protagonist':'The main character.',
    'Antagonist':'The force opposing the protagonist.',
    'Stanza':'A group of lines in a poem.',
    'Verse':'A line of poetry.',
    'Rhythm':'The beat or pattern of sounds in poetry.',
    'Chorus':'A repeated section in a poem or song.',
    'Moral':'A lesson taught by a story.',
    'Speaker':'The voice in a poem.',
    'Scene':'A subdivision of a play’s action.',
    'Chapter':'A main division of a book.',
    'Myth':'A traditional story explaining nature or beliefs.',
    'Legend':'A story about heroes that may mix fact and fiction.',
    'Folktale':'A traditional tale passed down orally.',
    'Fantasy':'Stories with magic or the impossible.',
    'Biography':'A story of a real person’s life written by another.',
    'Autobiography':'A life story written by the subject.',
    'Realistic Fiction':'Stories that could happen in real life.',
    'Historical Fiction':'Fiction set in the past with real-world details.',
    'Science Fiction':'Fiction with science/technology influences.',
    'Memoir':'A personal account of experiences.',
    'Personification':'Giving human qualities to nonhuman things.',
    'Alliteration':'Repeating beginning sounds (wild and woolly).',
    'Onomatopoeia':'Words that imitate sounds (buzz, hiss).',
    'Hyperbole':'Deliberate exaggeration for effect.',
    'Symbolism':'Using symbols to represent ideas.',
    'Imagery':'Language that appeals to the senses.',
    'Mood':'The feeling a text creates in readers.',
    'Tone':'The writer’s attitude toward the subject.',
    'Climax':'The turning point of the story.',
    'Resolution':'The story’s outcome after the climax.',
    'Exposition':'Background info that sets up the story.',
    'Rising Action':'Events that build tension toward the climax.',
    'Falling Action':'Events after the climax leading to resolution.',
    'Point of View':'Perspective from which the story is told.',
    'First Person':'Narration using I/me; narrator is a character.',
    'Third Person':'Narration using he/she/they; outside narrator.',
    'Foreshadowing':'Hints about what will happen later.',
    'Flashback':'A scene set earlier than the main story.',
    'Motif':'A recurring element with thematic significance.',
    'Dystopia':'Fiction set in an unjust or oppressive society.',
    'Utopia':'An ideal or perfect society.',
    'Satire':'Using humor to criticize flaws in society or people.',
    'Allegory':'A story with a hidden meaning or moral.',
    'Parable':'A simple story that illustrates a moral.',
    'Irony':'A contrast between expectation and reality.',
    'Dramatic Irony':'Audience knows more than the characters.',
    'Situational Irony':'Outcome contradicts expectations.',
    'Verbal Irony':'Saying the opposite of what is meant.',
    'Understatement':'Downplaying something for effect.',
    'Archetype':'A typical character or pattern that repeats across texts.',
    'Allusion':'A brief reference to a well-known work, person, or event.',
    'Paradox':'A statement that seems contradictory but may be true.',
    'Juxtaposition':'Placing things side by side to highlight contrast.',
    'Stream of Consciousness':'Narration that imitates natural thought flow.',
    'Free Verse':'Poetry without a fixed meter or rhyme.',
    'Blank Verse':'Unrhymed iambic pentameter.',
    'Internal Rhyme':'Rhyme within a single line of verse.',
    'Iambic Pentameter':'A meter of five unstressed-stressed pairs per line.',
    'Diction':'An author’s word choice.',
    'Epistolary':'Told through letters, messages, or documents.',
    'Bildungsroman':'A coming-of-age novel.',
    'Tragedy':'A serious drama ending in the downfall of the hero.',
    'Comedy':'A work intended to amuse; often ends happily.',
    'Parody':'A humorous imitation of a style or work.',
    'Pastiche':'An imitation that celebrates rather than mocks.',
    'Ode':'A lyrical poem praising a subject.',
    'Elegy':'A poem of mourning.',
    'Sonnet':'A 14-line poem with a formal rhyme scheme.',
    'Ballad':'A narrative poem meant to be sung.',
    'Oxymoron':'Two opposite terms together (deafening silence).',
    'Consonance':'Repeated consonant sounds (pitter-patter).',
    'Assonance':'Repeated vowel sounds (rise/high/sky).',
    'Anaphora':'Repetition at the beginning of successive clauses.',
    'Chiasmus':'Inverted parallel structure (ABBA).',
    'Enjambment':'A line of poetry flowing into the next without pause.',
    'Caesura':'A strong pause within a line of poetry.',
    'Synecdoche':'A part stands for the whole (all hands on deck).',
    'Metonymy':'One thing stands for a related thing (the crown).',
    'Apostrophe':'Addressing an absent or nonhuman entity.',
    'Euphemism':'A mild phrase in place of a harsh one.',
    'Litotes':'Understatement using negation (not bad).',
    'Antithesis':'Direct contrast of ideas in balanced phrases.',
    'Polysyndeton':'Using many conjunctions for effect.',
    'Asyndeton':'Omitting conjunctions for speed or effect.',
    'Soliloquy':'A character speaks thoughts aloud, alone on stage.',
    'Monologue':'A long speech by one character to others.',
    'Aside':'A brief remark to the audience unheard by others.',
    'Frame Narrative':'A story within a story.',
    'In Medias Res':'Starting a story in the middle of the action.'
  };

  const GCFG = {
    g7: { time: 50, floatMin: 4.5, floatMax: 6.0 },
    g8: { time: 45, floatMin: 4.2, floatMax: 5.6 },
    g9: { time: 40, floatMin: 3.8, floatMax: 5.2 },
    g10:{ time: 35, floatMin: 3.4, floatMax: 4.8 }
  };

  let target = 5, timer = null, timeLeft = 0, found = 0, locked = false, wrongCount = 0;

  // Utils
  const shuffle = (a)=>{ const arr=a.slice(); for(let i=arr.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [arr[i],arr[j]]=[arr[j],arr[i]]; } return arr; };
  const sample = (arr, n)=> shuffle(arr).slice(0,n);
  const rnd = (min,max)=> Math.random()*(max-min)+min;

  function clearSVG(){ while(svg.lastChild) svg.removeChild(svg.lastChild); }
  function lock(){ locked = true; }
  function resetHUD(){
    found = 0; wrongCount = 0; locked = false;
    foundEl.textContent = '0';
    timerEl.textContent = '--';
    statusEl.textContent = '';
    defBox.innerHTML = '';
  }

  function startTimer(seconds){
    clearInterval(timer);
    timeLeft = seconds;
    timerEl.textContent = timeLeft+'s';
    timer = setInterval(()=>{
      timeLeft--; timerEl.textContent = timeLeft+'s';
      if(timeLeft<=0){ clearInterval(timer); statusEl.textContent='Time up!'; lock(); }
    }, 1000);
  }

  function bubble(word, ok, i, cfg){
    const g = document.createElementNS(SVGNS,'g'); g.setAttribute('class','bubble'+(ok?' correct':' wrong'));
    g.setAttribute('tabindex','0'); g.setAttribute('pointer-events','visiblePainted');
    const wrap = document.createElementNS(SVGNS,'g'); wrap.setAttribute('class','floatwrap'); g.appendChild(wrap);

    const c = document.createElementNS(SVGNS,'circle'); 
    c.setAttribute('r','74'); 
    c.setAttribute('fill','url(#bubbleGrad)');
    c.setAttribute('stroke','#e7f6ff'); 
    c.setAttribute('stroke-width','2'); 
    c.setAttribute('filter','url(#bubbleGlow)'); 
    c.setAttribute('pointer-events','all');
    wrap.appendChild(c);

    const t = document.createElementNS(SVGNS,'text'); t.setAttribute('class','label'); t.setAttribute('text-anchor','middle'); t.setAttribute('dominant-baseline','middle');
    t.textContent = word; wrap.appendChild(t);

    // scatter in 4x2 grid with jitter
    const W=1200,H=600, cols=4, rows=2;
    const col = i % cols, row = Math.floor(i/cols);
    const cellW=W/cols, cellH=H/rows;
    const x = col*cellW + cellW/2 + (Math.random()-.5)*cellW*0.44;
    const y = row*cellH + cellH/2 + (Math.random()-.5)*cellH*0.44;
    g.setAttribute('transform', `translate(${x},${y})`);

    const dur = (Math.random()*(cfg.floatMax-cfg.floatMin)+cfg.floatMin).toFixed(2)+'s';
    g.style.setProperty('--floatDur', dur);

    const handle = ()=>{
      if(locked || g.classList.contains('clicked')) return;
      g.classList.add('clicked');
      if(ok){
        g.classList.add('popped');
        found++; foundEl.textContent = String(found);
        const def = DEFINITIONS[word] || 'Great pick!';
        defBox.innerHTML = `<div class="ok">✅ <strong>${word}</strong> — ${def}</div>`;
        if(found>=target){ clearInterval(timer); statusEl.textContent='Nice! You found all 5.'; lock(); }
      }else{
        g.classList.add('shake');
        setTimeout(()=> g.classList.remove('shake'), 260);
        wrongCount++;
        defBox.innerHTML = `<div class="bad">✖ Not a genre/device: <strong>${word}</strong> — Mistakes: ${wrongCount}/2</div>`;
        if(wrongCount >= 2){
          clearInterval(timer);
          statusEl.textContent = 'Failed: 2 mistakes. Press New Round to retry.';
          lock();
        }
      }
    };

    // Bind
    g.addEventListener('click', handle);
    wrap.addEventListener('click', handle);
    c.addEventListener('click', handle);
    g.addEventListener('keydown', (e)=>{ if(e.key==='Enter' || e.key===' ') { e.preventDefault(); handle(); } });

    return g;
  }

  function newRound(){
    resetHUD(); clearSVG();
    const lvl = difficultySel.value || 'g7';
    const cfg = GCFG[lvl] || GCFG.g7;
    startTimer(cfg.time);
    const pool = POOLS[lvl];
    const words = shuffle(sample(pool.correct,5).map(w=>({w,ok:true}))
                      .concat(sample(pool.distractors,3).map(w=>({w,ok:false}))));
    words.forEach((obj,i)=> svg.appendChild(bubble(obj.w,obj.ok,i,cfg)));
  }

  // Modal logic (unchanged behavior)
  function openModal(){
    const map = {g7:'Grade 7', g8:'Grade 8', g9:'Grade 9', g10:'Grade 10'};
    modalDiff.textContent = map[difficultySel.value] || 'Grade 7';
    startModal.style.display = 'grid';
  }
  function closeModal(){ startModal.style.display = 'none'; }

  btnGo && btnGo.addEventListener('click', ()=>{ closeModal(); newRound(); });
  btnCancel && btnCancel.addEventListener('click', closeModal);

  // Buttons
  startBtn.addEventListener('click', openModal);
  replayBtn.addEventListener('click', openModal);
})();
