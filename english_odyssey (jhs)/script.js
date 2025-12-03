
/* Fullscreen + music + hitbox -> icon sync, with autoplay fallback */
(function(){
  const btnFullscreen = document.getElementById('btnFullscreen');
  const fsTarget = document.getElementById('heroMap');
  function inFS(){ return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement; }
  function reqFS(el){ const fn = el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen; if(fn) fn.call(el); }
  function exitFS(){ const fn = document.exitFullscreen || document.webkitExitFullscreen || document.mozCancelFullScreen || document.msExitFullscreen; if(fn) fn.call(document); }
  if(btnFullscreen && fsTarget){
    btnFullscreen.addEventListener('click', ()=>{ !inFS() ? reqFS(fsTarget) : exitFS(); });
    document.addEventListener('fullscreenchange', ()=>{
      btnFullscreen.textContent = !inFS() ? "⛶" : "⤡";
    });
  }

  const pairs=[['zh-lit','.hs-lit'],['zh-speech','.hs-speech'],['zh-gram','.hs-gram']];
  pairs.forEach(([hitCls,iconSel])=>{
    const hit=document.querySelector('.'+hitCls); const icon=document.querySelector(iconSel);
    if(!hit||!icon) return;
    const on=()=>icon.classList.add('active'); const off=()=>icon.classList.remove('active');
    ['mouseenter','pointerenter','mouseover','focus','touchstart'].forEach(ev=>hit.addEventListener(ev,on,{passive:true}));
    ['mouseleave','pointerleave','mouseout','blur','touchend','touchcancel'].forEach(ev=>hit.addEventListener(ev,off));
    // clicking hitbox triggers the link
    hit.addEventListener('click', ()=>{
      if(icon.tagName.toLowerCase()==='a'){ icon.click(); }
    });
  });

  document.addEventListener("DOMContentLoaded", async () => {
    const music = document.getElementById("bgmusic");
    const btnMusic = document.getElementById("btnMusic");
    function updateBtn(){ btnMusic.textContent = (music && !music.paused) ? "🔊 Music" : "🔇 Music"; }

    // Try to autoplay; many browsers block it. On failure, enable one-time gesture to start.
    try { await music.play(); } catch(e){
      const startOnGesture = ()=>{ music.play().catch(()=>{}); updateBtn(); window.removeEventListener('pointerdown', startOnGesture, {capture:true}); };
      window.addEventListener('pointerdown', startOnGesture, {once:true, capture:true});
    }
    updateBtn();

    btnMusic.addEventListener("click", async () => {
      try {
        if (music.paused) { await music.play(); }
        else { music.pause(); }
      } catch(e){ console.error("Music toggle error:", e); }
      updateBtn();
    });
  });
})(); 
