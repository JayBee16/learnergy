/* JS: fullscreen toggle + hitbox->icon highlight */
(function(){
  const btnFullscreen = document.getElementById('btnFullscreen');
  const fsTarget = document.getElementById('heroMap');
  function inFS(){ return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement; }
  function reqFS(el){ const fn = el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen; if(fn) fn.call(el); }
  function exitFS(){ const fn = document.exitFullscreen || document.webkitExitFullscreen || document.mozCancelFullScreen || document.msExitFullscreen; if(fn) fn.call(document); }
  if(btnFullscreen && fsTarget){
    btnFullscreen.addEventListener('click', ()=>{
      if(!inFS()){ reqFS(fsTarget); btnFullscreen.innerHTML='⤡ <span>Exit Fullscreen</span>'; }
      else{ exitFS(); btnFullscreen.innerHTML='🖵 <span>Fullscreen</span>'; }
    });
    document.addEventListener('fullscreenchange', ()=>{
      if(!inFS()){ btnFullscreen.innerHTML='🖵 <span>Fullscreen</span>'; }
      else{ btnFullscreen.innerHTML='⤡ <span>Exit Fullscreen</span>'; }
    });
  }

  // hitbox -> icon highlight
  const pairs=[['zh-bio','.hs-bio'],['zh-chem','.hs-chem'],['zh-phys','.hs-phys'],['zh-earth','.hs-earth']];
  pairs.forEach(([hitCls,iconSel])=>{
    const hit=document.querySelector('.'+hitCls); const icon=document.querySelector(iconSel);
    if(!hit||!icon) return;
    const on=()=>icon.classList.add('active'); const off=()=>icon.classList.remove('active');
    ['mouseenter','pointerenter','mouseover','focus','touchstart'].forEach(ev=>hit.addEventListener(ev,on,{passive:true}));
    ['mouseleave','pointerleave','mouseout','blur','touchend','touchcancel'].forEach(ev=>hit.addEventListener(ev,off));
  });

  document.querySelectorAll('.zone-hit').forEach(hit => {
  // kunin yung zone name (e.g. zh-bio → bio)
  const zone = hit.classList[1].replace('zh-', '');
  const icon = document.querySelector('.hs-' + zone + ' .ico');
  const link = document.querySelector('.hs-' + zone);

  // hover effect
  hit.addEventListener('mouseenter', () => {
    icon.style.transform = 'scale(1.3)';
    icon.style.filter = 'drop-shadow(0 0 10px limegreen)';
  });
  hit.addEventListener('mouseleave', () => {
    icon.style.transform = '';
    icon.style.filter = '';
  });

  // click sa hitbox = click din sa icon/link
  hit.addEventListener('click', () => {
    link.click();
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const music = document.getElementById("bgmusic");
  const btnMusic = document.getElementById("btnMusic");

  function updateBtn() {
    btnMusic.textContent = music.paused ? "🔇 Music" : "🔊 Music";
  }

  btnMusic.addEventListener("click", async () => {
    try {
      if (music.paused) {
        await music.play();
      } else {
        music.pause();
      }
      updateBtn();
    } catch (e) {
      console.error("Music toggle error:", e);
    }
  });

  updateBtn();
});


})();