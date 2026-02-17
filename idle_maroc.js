(function(){
  let idleTime = 0;
  const idleLimit = 60; // ثواني
  const body = document.body;

  /* ===== Idle Screen ===== */
  const idleScreen = document.createElement('div');
  idleScreen.style.position = 'fixed';
  idleScreen.style.inset = '0';
  idleScreen.style.background = `
    radial-gradient(circle at top, #1b2b4a, #0f2027 70%)
  `;
  idleScreen.style.display = 'flex';
  idleScreen.style.flexDirection = 'column';
  idleScreen.style.alignItems = 'center';
  idleScreen.style.justifyContent = 'center';
  idleScreen.style.zIndex = '9999';
  idleScreen.style.opacity = '0';
  idleScreen.style.pointerEvents = 'none';
  idleScreen.style.transition = 'opacity 1s ease';
  idleScreen.style.backdropFilter = 'blur(10px)';

  /* ===== Glass Box ===== */
  const box = document.createElement('div');
  box.style.background = 'rgba(255,255,255,0.08)';
  box.style.borderRadius = '25px';
  box.style.padding = '50px 70px';
  box.style.textAlign = 'center';
  box.style.boxShadow = `
    0 25px 60px rgba(0,0,0,.6),
    inset 0 0 0 1px rgba(255,255,255,.1)
  `;
  box.style.animation = 'floatBox 6s ease-in-out infinite';

  /* ===== Crown Icon ===== */
  const icon = document.createElement('div');
  icon.innerHTML = '👑';
  icon.style.fontSize = '3.5rem';
  icon.style.marginBottom = '15px';
  icon.style.filter = 'drop-shadow(0 0 10px rgba(201,162,77,.7))';

  /* ===== Title ===== */
  const title = document.createElement('div');
  title.textContent = 'المملكة المغربية';
  title.style.fontSize = '2.6rem';
  title.style.letterSpacing = '3px';
  title.style.fontWeight = 'bold';
  title.style.background =
    'linear-gradient(90deg,#fff,#c9a24d,#fff)';
  title.style.webkitBackgroundClip = 'text';
  title.style.webkitTextFillColor = 'transparent';

  /* ===== Subtitle ===== */
  const subtitle = document.createElement('div');
  subtitle.textContent = 'جماعة تاونزة';
  subtitle.style.fontSize = '1.8rem';
  subtitle.style.marginTop = '10px';
  subtitle.style.opacity = '.9';

  /* ===== Hint ===== */
  const hint = document.createElement('div');
  hint.textContent = 'حرّك الفأرة أو اضغط أي زر للعودة';
  hint.style.marginTop = '25px';
  hint.style.fontSize = '.95rem';
  hint.style.opacity = '.6';
  hint.style.letterSpacing = '1px';

  box.appendChild(icon);
  box.appendChild(title);
  box.appendChild(subtitle);
  box.appendChild(hint);
  idleScreen.appendChild(box);
  body.appendChild(idleScreen);

  /* ===== Animations ===== */
  const style = document.createElement('style');
  style.innerHTML = `
    @keyframes floatBox{
      0%,100%{ transform:translateY(0); }
      50%{ transform:translateY(-15px); }
    }
  `;
  document.head.appendChild(style);

  function resetIdle(){
    idleTime = 0;
    idleScreen.style.opacity = '0';
    idleScreen.style.pointerEvents = 'none';
  }

  function showIdle(){
    idleScreen.style.opacity = '1';
    idleScreen.style.pointerEvents = 'auto';
  }

  setInterval(()=>{
    idleTime++;
    if(idleTime >= idleLimit){
      showIdle();
    }
  },1000);

  ['mousemove','keydown','scroll','touchstart'].forEach(evt=>{
    window.addEventListener(evt, resetIdle);
  });

})();