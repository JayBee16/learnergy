(() => {
  const $ = (s,r=document)=>r.querySelector(s);
  const $$ = (s,r=document)=>[...r.querySelectorAll(s)];

  const S = (function(){
    const bg = $('#bgm'), ok = $('#sfx-correct'), bad = $('#sfx-wrong');
    let muted=false;
    function play(el){ if(!el||muted) return; try{ el.pause(); el.currentTime=0; el.play().catch(()=>{});}catch(e){} }
    return {
      bgOn(){ if (!muted) { bg.volume=.95; bg.play().catch(()=>{}); } },
      bgOff(){ try{ bg && bg.pause(); }catch(e){} },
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
      S.bgOn();
    };
    document.addEventListener('keydown', proceed, {capture:true, once:true});
    document.addEventListener('click', proceed, {capture:true, once:true});
    document.addEventListener('touchstart', proceed, {capture:true, once:true});
  })();

  const diffModal = $('#difficultyModal');
  const endModal  = $('#endModal');
  $('#muteBtn').addEventListener('click', ()=>S.toggle());
  $('#startBtn').addEventListener('click', ()=> startRound());
  $('#changeDiff').addEventListener('click', ()=> { endModal.classList.remove('open'); diffModal.classList.add('open'); S.bgOn(); });
  $('#playAgain').addEventListener('click', ()=>{ endModal.classList.remove('open'); startRound(); S.bgOn(); });

  const qtotal = 5;
  let grade='7', timerPer=15, round=[], qi=0, correct=0, t=null, tEnd=0, review=[];

  let pu5050Used=false, puClueUsed=false;

  const POOLS = {"7": [{"id": "G7-01", "text": "During a class report, you should make ____ contact with people in different parts of the room.", "answer": "eye", "choices": ["kneecap", "chin", "eye", "elbow"], "clue": "Look at the eyes of several listeners."}, {"id": "G7-02", "text": "To keep your message easy to follow, speak at a steady ____ instead of rushing.", "answer": "pace", "choices": ["shuffle", "panic", "race", "pace"], "clue": "Not too fast, not too slow."}, {"id": "G7-03", "text": "Stand with good ____ so you look confident while presenting.", "answer": "posture", "choices": ["pressure", "posture", "texture", "mixture"], "clue": "Straight back, relaxed shoulders."}, {"id": "G7-04", "text": "Use simple ____ so even younger students can understand your points.", "answer": "words", "choices": ["worlds", "wires", "words", "wards"], "clue": "Short, familiar vocabulary."}, {"id": "G7-05", "text": "Before you start, take a deep breath and breathe ____ to calm your voice.", "answer": "deeply", "choices": ["noisily", "shallowly", "rarely", "deeply"], "clue": "Deep breaths steady you."}, {"id": "G7-06", "text": "Practice with a ____ who can listen and give feedback.", "answer": "friend", "choices": ["tourist", "stranger", "friend", "enemy"], "clue": "Someone you trust."}, {"id": "G7-07", "text": "Begin with a strong ____ such as a surprising fact to get attention.", "answer": "hook", "choices": ["cook", "book", "look", "hook"], "clue": "A short attention-grabber."}, {"id": "G7-08", "text": "Know your ____ so you can pick examples they care about.", "answer": "audience", "choices": ["audio", "audience", "author", "auditorium"], "clue": "Who will be listening?"}, {"id": "G7-09", "text": "Keep your ____ short; avoid long paragraphs of text.", "answer": "slides", "choices": ["glides", "sides", "rides", "slides"], "clue": "Use bullets and images."}, {"id": "G7-10", "text": "Use natural ____ like pointing or open hands to support your words.", "answer": "gestures", "choices": ["jesters", "posters", "textures", "gestures"], "clue": "Hands that help explain."}, {"id": "G7-11", "text": "Project your ____ so people at the back can hear clearly.", "answer": "voice", "choices": ["poise", "voice", "choice", "noise"], "clue": "Speak loud and clear."}, {"id": "G7-12", "text": "Pause for ____ after an important sentence to let it sink in.", "answer": "effect", "choices": ["reflector", "affect", "defect", "effect"], "clue": "Short silence adds power."}, {"id": "G7-13", "text": "Avoid reading every ____ from the screen\u2014talk to your listeners.", "answer": "word", "choices": ["ward", "word", "world", "work"], "clue": "Paraphrase instead."}, {"id": "G7-14", "text": "Tell a short ____ to make your message more relatable.", "answer": "story", "choices": ["store", "storm", "stare", "story"], "clue": "Real or imagined example."}, {"id": "G7-15", "text": "Explain one idea per ____ to keep your presentation tidy.", "answer": "slide", "choices": ["site", "side", "line", "slide"], "clue": "One key point each."}, {"id": "G7-16", "text": "End with a clear ____ so your listeners know what to do next.", "answer": "call to action", "choices": ["caption", "celebration", "location", "call to action"], "clue": "Invite them to act."}, {"id": "G7-17", "text": "Maintain a friendly ____ so you sound welcoming and respectful.", "answer": "tone", "choices": ["phone", "tone", "tune", "cone"], "clue": "Warm voice quality."}, {"id": "G7-18", "text": "Arrive ____ time so you can set up and relax before speaking.", "answer": "on", "choices": ["in", "on", "for", "at"], "clue": "Be early if possible."}, {"id": "G7-19", "text": "Check the ____ before you start so your voice is heard.", "answer": "microphone", "choices": ["xylophone", "microphone", "microwave", "microscope"], "clue": "Test the mic level."}, {"id": "G7-20", "text": "Use ____ language like 'we can' rather than 'we can't'.", "answer": "positive", "choices": ["positive", "passive", "possessive", "poisonous"], "clue": "Words that encourage."}, {"id": "G7-21", "text": "Organize with a clear ____ so listeners know where you are in the talk.", "answer": "outline", "choices": ["deadline", "underline", "outline", "headline"], "clue": "Intro\u2013body\u2013conclusion."}, {"id": "G7-22", "text": "Support your points with concrete ____ such as a short example.", "answer": "examples", "choices": ["tramples", "examples", "temples", "samples"], "clue": "Specific evidence."}, {"id": "G7-23", "text": "Keep ____ contact with the room by scanning left, center, and right.", "answer": "eye", "choices": ["lip", "eye", "elbow", "ankle"], "clue": "Look at different groups."}, {"id": "G7-24", "text": "Before leaving the stage, thank your ____ for listening.", "answer": "audience", "choices": ["auditor", "authority", "assistant", "audience"], "clue": "Show appreciation."}, {"id": "G7-25", "text": "Practice out ____ to hear how your timing and volume sound.", "answer": "loud", "choices": ["loud", "allowed", "load", "cloud"], "clue": "Say the words aloud."}], "8": [{"id": "G8-01", "text": "To avoid sounding flat, vary your ____ by changing pitch and energy.", "answer": "intonation", "choices": ["intonement", "intoner", "annotation", "intonation"], "clue": "Rise and fall of your voice."}, {"id": "G8-02", "text": "Stand in a balanced ____ with feet shoulder-width apart.", "answer": "stance", "choices": ["dance", "stancee", "stance", "stanceful"], "clue": "Stable posture."}, {"id": "G8-03", "text": "Use verbal ____ like 'first' and 'finally' to guide the audience.", "answer": "signposts", "choices": ["lamp posts", "sign paints", "signers", "signposts"], "clue": "Signals that organize points."}, {"id": "G8-04", "text": "Limit each ____ to one clear message so slides are easy to read.", "answer": "slide", "choices": ["line", "site", "slide", "side"], "clue": "One idea per slide."}, {"id": "G8-05", "text": "Maintain a steady ____ of eye contact by looking at different sections.", "answer": "rhythm", "choices": ["ribbon", "random", "rhyme", "rhythm"], "clue": "Rotate your gaze."}, {"id": "G8-06", "text": "Speak from brief ____ instead of paragraphs to sound natural.", "answer": "notes", "choices": ["novels", "notes", "nodes", "votes"], "clue": "Cue cards or bullets."}, {"id": "G8-07", "text": "Ask ____ questions like 'What would you do?' to engage thinking.", "answer": "rhetorical", "choices": ["categorical", "historical", "metaphorical", "rhetorical"], "clue": "Questions not needing answers."}, {"id": "G8-08", "text": "Manage your ____ by breathing slowly and focusing on your message.", "answer": "nerves", "choices": ["nervous", "nerve", "curves", "nerves"], "clue": "Stage fright control."}, {"id": "G8-09", "text": "Support claims with reliable ____ and cite them when necessary.", "answer": "sources", "choices": ["sauces", "courses", "resorts", "sources"], "clue": "Use credible references."}, {"id": "G8-10", "text": "Keep gestures within your ____ so movements look controlled.", "answer": "frame", "choices": ["farm", "flame", "fray", "frame"], "clue": "Chest-to-waist area."}, {"id": "G8-11", "text": "Begin with a clear ____ sentence that states your main idea.", "answer": "thesis", "choices": ["theme", "theses", "thesis", "physics"], "clue": "What you will prove."}, {"id": "G8-12", "text": "Cut filler ____ like 'um' and 'uh' to sound confident.", "answer": "words", "choices": ["wards", "words", "swords", "worlds"], "clue": "Replace with a pause."}, {"id": "G8-13", "text": "Speak with careful ____ so syllables are easy to hear.", "answer": "articulation", "choices": ["articulate", "articulation", "artistry", "artillery"], "clue": "Pronounce clearly."}, {"id": "G8-14", "text": "Add vocal ____ to highlight key terms or numbers.", "answer": "emphasis", "choices": ["ampersand", "empathies", "emphasis", "empire"], "clue": "Stress important words."}, {"id": "G8-15", "text": "Respect the allotted ____ and finish on schedule.", "answer": "time", "choices": ["times", "timing", "time", "timer"], "clue": "Practice with a clock."}, {"id": "G8-16", "text": "Check the room ____ so you know where to stand and face.", "answer": "layout", "choices": ["payout", "layover", "layout", "outlay"], "clue": "Tables, screen, aisles."}, {"id": "G8-17", "text": "Always face your ____ so your voice projects toward them.", "answer": "audience", "choices": ["audacity", "auditor", "audio", "audience"], "clue": "Don\u2019t speak to the screen."}, {"id": "G8-18", "text": "Open with a confident ____ like a greeting and your topic.", "answer": "opening", "choices": ["opinion", "open", "opening", "opener"], "clue": "Start strong."}, {"id": "G8-19", "text": "Close with a short ____ of the main points before the end.", "answer": "summary", "choices": ["survey", "summery", "summer", "summary"], "clue": "Quick recap."}, {"id": "G8-20", "text": "Bring a backup ____ of your slides in case the first file fails.", "answer": "copy", "choices": ["coffee", "cope", "copper", "copy"], "clue": "USB or cloud file."}, {"id": "G8-21", "text": "Match your ____ to the topic\u2014serious for reports, lighter for stories.", "answer": "tone", "choices": ["tune", "tone", "tome", "tonee"], "clue": "Choose the right mood."}, {"id": "G8-22", "text": "Avoid reading long text from the ____; instead, paraphrase.", "answer": "screen", "choices": ["scream", "screen", "scone", "screw"], "clue": "Use bullets as prompts."}, {"id": "G8-23", "text": "Use ____ examples from real life to make ideas concrete.", "answer": "concrete", "choices": ["concise", "concrete", "concert", "concentrate"], "clue": "Specific and observable."}, {"id": "G8-24", "text": "Do a timed ____ to practice pacing and transitions.", "answer": "rehearsal", "choices": ["rehear", "reheal", "rehearsal", "rehearse"], "clue": "Simulate the real talk."}, {"id": "G8-25", "text": "Invite ____ at the end to clarify anything unclear.", "answer": "questions", "choices": ["quests", "questions", "quotients", "question"], "clue": "Allow Q&A."}], "9": [{"id": "G9-01", "text": "When a point is important, ____ your speaking pace to add impact.", "answer": "modulate", "choices": ["modulate", "multiply", "motivate", "migrate"], "clue": "Speed up or slow down intentionally."}, {"id": "G9-02", "text": "Before designing slides, analyze your ____ so examples match their level.", "answer": "audience", "choices": ["audacity", "auditor", "audience", "audition"], "clue": "What they know and need."}, {"id": "G9-03", "text": "End with a compelling ____ so listeners know the next step.", "answer": "call to action", "choices": ["caption", "collection", "reaction", "call to action"], "clue": "Tell them exactly what to do."}, {"id": "G9-04", "text": "Plan your content with a logical ____ so ideas flow smoothly.", "answer": "outline", "choices": ["baseline", "throughline", "outline", "headline"], "clue": "Intro \u2192 body \u2192 close."}, {"id": "G9-05", "text": "Use parallel ____ in bullet lists for cleaner, clearer reading.", "answer": "structure", "choices": ["structure", "strict", "construct", "stricture"], "clue": "Same grammar pattern."}, {"id": "G9-06", "text": "Design slides with generous ____ to avoid visual clutter.", "answer": "white space", "choices": ["blank spacee", "bright space", "white space", "gray space"], "clue": "Margins and spacing."}, {"id": "G9-07", "text": "Let visuals support the ____, but do not read slides word-for-word.", "answer": "message", "choices": ["messenger", "mosaic", "message", "massage"], "clue": "You are the main source."}, {"id": "G9-08", "text": "When showing data, add axis titles and unit ____.", "answer": "labels", "choices": ["labels", "fables", "tables", "tags"], "clue": "Label everything clearly."}, {"id": "G9-09", "text": "Replace 'uh' and 'like' with short ____, not more words.", "answer": "pauses", "choices": ["posesr", "pauses", "poses", "poseses"], "clue": "Silence beats fillers."}, {"id": "G9-10", "text": "Introduce a brief ____ before a technical term to help listeners.", "answer": "definition", "choices": ["definite", "deflation", "defiance", "definition"], "clue": "Explain the jargon."}, {"id": "G9-11", "text": "Hold the microphone at a consistent ____ from your mouth.", "answer": "distance", "choices": ["dissonance", "distance", "stance", "distant"], "clue": "About a handspan."}, {"id": "G9-12", "text": "Shift your ____ occasionally so both sides of the room feel included.", "answer": "position", "choices": ["possession", "positive", "position", "posture"], "clue": "Move with purpose."}, {"id": "G9-13", "text": "Start with a quick agenda or ____ to preview the talk.", "answer": "roadmap", "choices": ["rota", "road maker", "route map", "roadmap"], "clue": "Tell them what's coming."}, {"id": "G9-14", "text": "Keep each chart to one main ____ so it\u2019s easy to understand.", "answer": "insight", "choices": ["inside", "site", "incite", "insight"], "clue": "The single takeaway."}, {"id": "G9-15", "text": "Prefer ____ verbs to make sentences direct and active.", "answer": "active", "choices": ["action", "act", "activist", "active"], "clue": "Avoid vague passives."}, {"id": "G9-16", "text": "Use humor that fits the ____ so the audience stays comfortable.", "answer": "context", "choices": ["contact", "contents", "contest", "context"], "clue": "Consider culture and age."}, {"id": "G9-17", "text": "Open with a brief ____\u2014a true story that illustrates your topic.", "answer": "anecdote", "choices": ["anecdote", "antidote", "antinode", "android"], "clue": "A short narrative."}, {"id": "G9-18", "text": "Avoid walls of text; use short ____ for readability.", "answer": "bullets", "choices": ["bulletins", "bulks", "ballots", "bullets"], "clue": "Keep points concise."}, {"id": "G9-19", "text": "Repeat key points for ____ so they stick in memory.", "answer": "emphasis", "choices": ["empire", "emphasis", "empathy", "emperor"], "clue": "Echo the message."}, {"id": "G9-20", "text": "Add a moment of ____ after a complex slide so people can think.", "answer": "silence", "choices": ["stillness", "silent", "silencer", "silence"], "clue": "A beat of quiet."}, {"id": "G9-21", "text": "Give each image a short ____ so the source and meaning are clear.", "answer": "caption", "choices": ["capsule", "captain", "caption", "capstone"], "clue": "Describe the visual."}, {"id": "G9-22", "text": "Use a clear ____ like 'Next, the budget' when switching topics.", "answer": "transition", "choices": ["transition", "translation", "transit", "transaction"], "clue": "Bridge between sections."}, {"id": "G9-23", "text": "Keep the Q&A within ____ so you still have time to close well.", "answer": "time limits", "choices": ["timeless", "time limit", "timeline", "time limits"], "clue": "Protect the ending."}, {"id": "G9-24", "text": "Ask for feedback to improve future ____ and delivery.", "answer": "talks", "choices": ["takes", "tasks", "tales", "talks"], "clue": "Iterate after."}, {"id": "G9-25", "text": "Close with a memorable ____ the audience can repeat later.", "answer": "takeaway", "choices": ["takeaway", "takeoff", "take over", "giveaway"], "clue": "One-sentence message."}], "10": [{"id": "G10-01", "text": "At the start, establish your ____ by briefly stating your relevant experience.", "answer": "credibility", "choices": ["credit", "credibility", "credential", "credible"], "clue": "Why you can be trusted."}, {"id": "G10-02", "text": "Write a precise ____ statement so listeners know the exact goal of your talk.", "answer": "purpose", "choices": ["purport", "purpose", "pursuit", "proposal"], "clue": "What you aim to achieve."}, {"id": "G10-03", "text": "Align visuals with the information ____ so headings stand out.", "answer": "hierarchy", "choices": ["hierarch", "priority", "archive", "hierarchy"], "clue": "Use size and weight."}, {"id": "G10-04", "text": "When using statistics, give the ____ so numbers are meaningful.", "answer": "context", "choices": ["contents", "contest", "context", "contact"], "clue": "Explain what the figures mean."}, {"id": "G10-05", "text": "Organize your story with a narrative ____: beginning, middle, and end.", "answer": "arc", "choices": ["ark", "arcade", "arc", "arch"], "clue": "Plot-like flow."}, {"id": "G10-06", "text": "Ask ____ questions that require explanation, not just yes or no.", "answer": "probing", "choices": ["probable", "propping", "probing", "proving"], "clue": "Push for deeper thinking."}, {"id": "G10-07", "text": "Balance ethos, pathos, and ____ to persuade logically.", "answer": "logos", "choices": ["logic", "logo", "logos", "logistics"], "clue": "Reason-based appeal."}, {"id": "G10-08", "text": "Admit limits to avoid ____ bias and stay credible.", "answer": "overconfidence", "choices": ["confidence", "overconfidence", "confirmation", "conformance"], "clue": "Know what you don\u2019t know."}, {"id": "G10-09", "text": "Insert a quick audience ____ (e.g., 'turn to a partner') to reset attention.", "answer": "activity", "choices": ["active", "activation", "activity", "act"], "clue": "A 30-second task."}, {"id": "G10-10", "text": "Anticipate objections and then ____ them with evidence.", "answer": "address", "choices": ["add rest", "redress", "address", "undress"], "clue": "Respond respectfully."}, {"id": "G10-11", "text": "Use the ____ effect: open and close strongly because those parts stick most.", "answer": "primacy-recency", "choices": ["privacy-recent", "primacy-recency", "primary-recently", "primacy recent"], "clue": "Beginnings & endings matter."}, {"id": "G10-12", "text": "Give a specific ____ so listeners know exactly what to do after the talk.", "answer": "call to action", "choices": ["call of action", "call to action", "cause to action", "caller action"], "clue": "State the next step."}, {"id": "G10-13", "text": "Use quick in-talk ____ to check comprehension (hands, polls).", "answer": "polls", "choices": ["polls", "palls", "pulls", "poles"], "clue": "Short audience checks."}, {"id": "G10-14", "text": "Cite sources properly to maintain academic ____.", "answer": "integrity", "choices": ["integral", "integration", "integer", "integrity"], "clue": "Avoid plagiarism."}, {"id": "G10-15", "text": "In online talks, maintain camera ____ so your head and shoulders are visible.", "answer": "framing", "choices": ["framing", "framed", "frame", "frames"], "clue": "Proper composition."}, {"id": "G10-16", "text": "Keep audio clean by using pop ____ on the microphone.", "answer": "filters", "choices": ["folders", "filters", "filter", "fillers"], "clue": "Reduce plosives."}, {"id": "G10-17", "text": "Balance text and ____ on slides so neither overwhelms.", "answer": "visuals", "choices": ["visas", "visual", "visuals", "visions"], "clue": "Use graphics wisely."}, {"id": "G10-18", "text": "Open with a sharp ____ that defines the problem your talk will solve.", "answer": "problem statement", "choices": ["problem say", "problem state", "problem statement", "probability statement"], "clue": "One-sentence issue."}, {"id": "G10-19", "text": "Rank options using clear decision ____ before recommending one.", "answer": "criteria", "choices": ["critique", "critical", "criterion", "criteria"], "clue": "Transparent scoring."}, {"id": "G10-20", "text": "Summarize using the ____ rule: present three key points only.", "answer": "rule of three", "choices": ["third rule", "rule of three", "rule three", "rules of three"], "clue": "Three is memorable."}, {"id": "G10-21", "text": "Watch audience ____ (e.g., frowns, nods) to adjust pace instantly.", "answer": "feedback", "choices": ["fallback", "feedbag", "feed back", "feedback"], "clue": "Read the room."}, {"id": "G10-22", "text": "Keep one focused ____ per slide so ideas are not mixed.", "answer": "message", "choices": ["message", "missive", "mess", "massage"], "clue": "Single main point."}, {"id": "G10-23", "text": "Avoid ____ overload\u2014too many charts or tiny text reduce clarity.", "answer": "cognitive", "choices": ["cogent", "cognitive", "cognition", "cognitivee"], "clue": "Reduce mental load."}, {"id": "G10-24", "text": "Finish with a concise ____ that restates the result in one paragraph.", "answer": "summary", "choices": ["summary", "surname", "sum", "summery"], "clue": "Tight wrap\u2011up."}, {"id": "G10-25", "text": "End by sharing your contact ____ for follow\u2011up questions.", "answer": "details", "choices": ["detials", "detailing", "detail", "details"], "clue": "Email or link."}]};

  function startRound(){
    grade = $('#gradeSel').value;
    timerPer = +$('#timerSel').value;
    $('#gradeNow').textContent = grade;
    $('#qtotal').textContent = qtotal;
    correct=0; qi=0; review.length=0;
    pu5050Used=false; puClueUsed=false;
    $('#pu5050').disabled=false; $('#puClue').disabled=false;
    $('#clueBox').classList.add('hidden'); $('#clueBox').textContent='';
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
    return a.slice(0, n);
  }

  const bar   = $('#bar');
  const timer = $('#timeLeft');
  const prompt= $('#prompt');
  const choices = $('#choices');
  const nextBtn = $('#nextBtn');
  const clueBox = $('#clueBox');

  function renderCurrent(){
    const q = round[qi];
    $('#qnum').textContent = qi+1;
    prompt.textContent = q.text;
    choices.innerHTML = '';
    clueBox.classList.add('hidden'); clueBox.textContent='';
    nextBtn.disabled = true;

    q.choices.forEach((c,i)=>{
      const b = document.createElement('button');
      b.className='choice';
      b.textContent = c;
      b.dataset.i = i;
      b.addEventListener('click', ()=>pick(c));
      choices.appendChild(b);
    });

    $('#pu5050').onclick = ()=>{
      if (pu5050Used) return;
      pu5050Used = true; $('#pu5050').disabled = true;
      const wrongs = $$('.choice', choices).filter(b=>b.textContent!==q.answer);
      shuffle(wrongs).slice(0, Math.max(0,wrongs.length-1)).forEach(b=>{ b.disabled=true; b.style.opacity=.35; });
    };
    $('#puClue').onclick = ()=>{
      if (puClueUsed) return;
      puClueUsed = true; $('#puClue').disabled = true;
      clueBox.textContent = 'Clue: ' + (q.clue || ('Starts with "'+q.answer[0].toUpperCase()+'"'));
      clueBox.classList.remove('hidden');
    };

    document.onkeydown = (e)=>{
      if (/^[1-4]$/.test(e.key) && !nextBtn.disabled){
        const idx = +e.key - 1;
        const btn = choices.children[idx]; if (btn) btn.click();
      }else if(e.key===' '){
        e.preventDefault();
        if (!nextBtn.disabled) nextBtn.click();
      }else if ((e.key||'').toLowerCase()==='m'){ S.toggle(); }
    };

    startTimer();
  }

  function shuffle(a){ for(let i=a.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [a[i],a[j]]=[a[j],a[i]]; } return a; }

  function startTimer(){
    stopTimer();
    tEnd = Date.now() + (timerPer*1000);
    bar.style.width = '100%';
    timer.textContent = timerPer;
    t = setInterval(()=>{
      const left = Math.max(0, tEnd - Date.now());
      const pct = left / (timerPer*1000);
      bar.style.width = (pct*100) + '%';
      timer.textContent = Math.ceil(left/1000);
      if (left<=0) {
        stopTimer();
        lockQuestion(false, true);
      }
    }, 100);
  }
  function stopTimer(){ if (t) clearInterval(t); t=null; }

  function lockQuestion(isCorrect, timeout=false){
    const q = round[qi];
    $$('.choice', choices).forEach(btn=>{
      if (btn.textContent===q.answer) btn.classList.add('correct');
      else btn.classList.add('wrong');
      btn.disabled = true;
    });
    if (timeout){ S.wrong(); }

    nextBtn.disabled = false;
    if (isCorrect) { correct++; S.correct(); }
    $('#correctCount').textContent = correct;
  }

  function pick(val){
    if (!$('.choice:not([disabled])', choices)) return;
    stopTimer();
    const q = round[qi];
    const ok = val === q.answer;
    lockQuestion(ok, false);
    review.push({q:q.text, a:q.answer, your:val, ok});
  }

  nextBtn.addEventListener('click', ()=>{
    qi++;
    if (qi>=round.length) endRound();
    else renderCurrent();
  });

  function endRound(){
    document.onkeydown = null;
    const win = correct >= 4;
    $('#resultLine').innerHTML = win ? '✅ Great job! You met the goal.' : '❌ Keep practicing! Try again.';
    const rev = $('#review');
    rev.innerHTML = review.map((r,i)=>`<div class="item ${r.ok?'ok':'bad'}"><strong>Q${i+1}.</strong> ${r.q} <br>Answer: <b>${r.a}</b>${r.ok?'':' • Your: '+r.your}</div>`).join('');
    endModal.classList.add('open');
  }

  window.addEventListener('keydown', e=>{
    if ((e.key||'').toLowerCase()==='m'){ S.toggle(); }
  });
})();
