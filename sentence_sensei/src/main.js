(function(){
  const { sentences } = window.SS_DATA;
  const { shuffle, arraysEqual, confetti } = window.SS_UTILS;

  const TIMER_SECONDS = 30;
  const TOTAL_ROUNDS = 10;

  let currentIndex = -1;
  let correctWords = [];
  let answeredCorrectly = false; // anti-spam
  let revealed = false;          // reveal disables submit
  let score = 0;
  let streak = 0;                // not saved
  let correctCount = 0;          // rounds progress on correct
  let round = 1;
  let timeLeft = TIMER_SECONDS;
  let timerId = null;

  const board = document.getElementById('board');
  const scoreEl = document.getElementById('score');
  const streakEl = document.getElementById('streak');
  const roundEl = document.getElementById('round');
  const feedbackEl = document.getElementById('feedback');
  const submitBtn = document.getElementById('submitBtn');
  const resetBtn = document.getElementById('resetBtn');
  const nextBtn = document.getElementById('nextBtn');
  const reshuffleBtn = document.getElementById('reshuffleBtn');
  const showAnswerBtn = document.getElementById('showAnswerBtn');
  const timerSpan = document.getElementById('timer');
  const timerWrap = document.getElementById('timerWrap');
  const timeMode = document.getElementById('timeMode');
  const badgePop = document.getElementById('badgePop');
  const closeBadge = document.getElementById('closeBadge');

  function updateHUD(){
    scoreEl.textContent = score;
    streakEl.textContent = streak;
    roundEl.textContent = round;
  }

  function pickNextIndex(){
    let next; do { next = Math.floor(Math.random()*sentences.length); } while (next === currentIndex);
    return next;
  }

  function clearBoardStyles(){
    [...board.children].forEach(ch=>{ch.classList.remove('correct','wrong','ghost')});
    feedbackEl.textContent = '';
    timerWrap.classList.remove('blink');
  }

  function renderTiles(words){
    board.innerHTML = '';
    words.forEach((w)=>{
      const div = document.createElement('div');
      div.className = 'tile';
      div.textContent = w;
      div.setAttribute('draggable', 'true');
      attachDragHandlers(div);
      board.appendChild(div);
    });
  }

  function loadSentence(){
    stopTimer();
    clearBoardStyles();
    answeredCorrectly = false;
    revealed = false;
    const idx = pickNextIndex();
    currentIndex = idx;
    const sentence = sentences[currentIndex];
    correctWords = sentence.split(' ');
    let currentWords = shuffle(correctWords);
    if (arraysEqual(currentWords, correctWords)) currentWords = shuffle(correctWords);
    renderTiles(currentWords);
    submitBtn.disabled = false;
    if (timeMode.checked){ startTimer(TIMER_SECONDS); } else { timerSpan.textContent = '--'; }
  }

  function currentOrder(){ return [...board.children].map(ch=>ch.textContent.trim()); }

  function setTilesState(ok){
    [...board.children].forEach(ch=>{ ch.classList.toggle('correct', ok); ch.classList.toggle('wrong', !ok); });
  }

  function startTimer(seconds){
    timeLeft = seconds; timerSpan.textContent = timeLeft + 's'; timerWrap.classList.remove('blink');
    timerId = setInterval(()=>{
      timeLeft--; timerSpan.textContent = timeLeft + 's';
      if (timeLeft <= 5) timerWrap.classList.add('blink');
      if (timeLeft <= 0){ stopTimer(); handleTimeOut(); }
    }, 1000);
  }
  function stopTimer(){ if (timerId){ clearInterval(timerId); timerId = null; } }

  function handleTimeOut(){
    setTilesState(false);
    streak = 0; updateHUD();
    feedbackEl.innerHTML = `⏳ <span class="no">Time’s up!</span> Try again or hit Next.`;
  }

  // DnD (same as v1 mechanics)
  function attachDragHandlers(tile){
    tile.addEventListener('dragstart', (e)=>{ tile.classList.add('ghost'); e.dataTransfer.setData('text/plain','dragging'); });
    tile.addEventListener('dragend', ()=>{ tile.classList.remove('ghost'); });
  }
  board.addEventListener('dragover', (e)=>{
    e.preventDefault();
    const afterElement = getDragAfterElement(board, e.clientX, e.clientY);
    const dragging = document.querySelector('.tile.ghost');
    if (!dragging) return;
    if (afterElement == null) board.appendChild(dragging); else board.insertBefore(dragging, afterElement);
  });
  function getDragAfterElement(container, x, y){
    const elements = [...container.querySelectorAll('.tile:not(.ghost)')];
    let closest = {offset: Number.NEGATIVE_INFINITY, element: null};
    for (const el of elements){
      const rect = el.getBoundingClientRect();
      const offset = y - rect.top - rect.height/2 + (x - rect.left - rect.width/2)*0.2;
      if (offset < 0 && offset > closest.offset){ closest = {offset, element: el}; }
    }
    return closest.element;
  }

  // Actions
  submitBtn.addEventListener('click', ()=>{
    if (answeredCorrectly) return;      // anti-spam
    if (revealed){                      // no scoring after reveal
      feedbackEl.innerHTML = `👀 Revealed. <span class="no">No scoring.</span> Hit Next.`;
      submitBtn.disabled = true;
      return;
    }
    const order = currentOrder();
    const ok = arraysEqual(order, correctWords);
    if (ok){
      setTilesState(true);
      const bonus = timeMode.checked ? Math.max(0, timeLeft) * 5 : 0;
      score += 100 + bonus;
      streak += 1;
      answeredCorrectly = true;
      submitBtn.disabled = true;
      correctCount += 1;
      if (correctCount >= TOTAL_ROUNDS){
        confetti();
        document.getElementById('badgePop').classList.add('active');
      }
      feedbackEl.innerHTML = `✅ <span class="ok">Correct!</span> +100${bonus?` (+${bonus} time bonus)`:''}`;
      stopTimer();
      // advance visible round only when correct

      round = Math.min(TOTAL_ROUNDS, correctCount + 1);
    } else {
      setTilesState(false);
      feedbackEl.innerHTML = `❌ <span class="no">Not quite.</span> Adjust the order and try again.`;
      streak = 0;
    }
    updateHUD();
  });

  resetBtn.addEventListener('click', ()=>{
    stopTimer(); clearBoardStyles(); answeredCorrectly=false; revealed=false; submitBtn.disabled=false;
    let currentWords = shuffle(correctWords); if (arraysEqual(currentWords, correctWords)) currentWords = shuffle(correctWords);
    renderTiles(currentWords);
    if (timeMode.checked) startTimer(TIMER_SECONDS); else timerSpan.textContent='--';
  });
  reshuffleBtn.addEventListener('click', ()=> resetBtn.click());

  nextBtn.addEventListener('click', ()=>{
    loadSentence(); // like v1, Next simply loads a new sentence without changing counters unless Submit was correct
  });

  showAnswerBtn.addEventListener('click', ()=>{
    stopTimer(); revealed = true; submitBtn.disabled = true; answeredCorrectly = false;
    board.innerHTML = '';
    correctWords.forEach((w)=>{
      const div = document.createElement('div');
      div.className = 'tile correct';
      div.textContent = w;
      board.appendChild(div);
    });
    feedbackEl.innerHTML = `📖 Revealed. <strong>No points or streak.</strong> Hit Next to continue.`;
  });

  closeBadge.addEventListener('click', ()=>{
    document.getElementById('badgePop').classList.remove('active');
    // reset session

    score = 0; streak = 0; correctCount = 0; round = 1; updateHUD(); loadSentence();
  });
  document.getElementById('badgePop').addEventListener('click', (e)=>{
    if (e.target.id==='badgePop'){ e.currentTarget.classList.remove('active'); score=0; streak=0; correctCount=0; round=1; updateHUD(); loadSentence(); }
  });

  
  // Time Mode toggle handler (start fresh timer or clear HUD)
  timeMode.addEventListener('change', ()=>{
    stopTimer();
    if (timeMode.checked) {
      startTimer(TIMER_SECONDS);
    } else {
      timerSpan.textContent = '--';
    }
  });

  // Init

  updateHUD();

  loadSentence();

})();