document.addEventListener('DOMContentLoaded', function(){
  const modal = document.getElementById('gallery-modal');
  if(!modal) return;
  const imgEl = document.getElementById('gm-img');
  const caption = document.getElementById('gm-caption');
  const counter = document.getElementById('gm-counter');
  const prevBtn = modal.querySelector('.gm-prev');
  const nextBtn = modal.querySelector('.gm-next');
  const closeBtn = modal.querySelector('.gm-close');

  let images = [];
  let idx = 0;

  function open(imagesArr, startIndex=0, captionText=''){
    images = imagesArr || [];
    idx = Math.min(Math.max(0, startIndex), images.length-1);
    if(!images.length) return;
    imgEl.src = images[idx];
    caption.textContent = captionText || '';
    counter.textContent = (idx+1) + ' / ' + images.length;
    modal.setAttribute('aria-hidden','false');
    document.body.style.overflow = 'hidden';
    imgEl.focus?.();
  }

  function close(){
    modal.setAttribute('aria-hidden','true');
    document.body.style.overflow = '';
    imgEl.src = '';
  }

  function show(i){ if(!images.length) return; idx = (i + images.length) % images.length; imgEl.src = images[idx]; counter.textContent = (idx+1) + ' / ' + images.length; }

  // attach click handlers to open modal when feed images clicked
  document.querySelectorAll('.post-media.modern-media').forEach(media => {
    const imgs = JSON.parse(media.getAttribute('data-images') || '[]');
    const img = media.querySelector('img');
    if(!imgs.length || !img) return;
    img.style.cursor = 'zoom-in';
    img.addEventListener('click', function(){ open(imgs, 0); });
    // if media contains multiple images, open starting at current src index
    media.querySelectorAll('.post-thumbs img, .post-thumbs button, .thumb-btn').forEach((thumb, i)=>{
      thumb.addEventListener('click', function(e){ e.stopPropagation(); open(imgs, i); });
    });
  });

  // also attach to post show thumb buttons
  document.querySelectorAll('.thumb-btn').forEach((btn, i)=>{
    btn.addEventListener('click', function(e){
      const gallery = this.closest('article')?.querySelectorAll('.post-thumbs img');
      const imagesArr = gallery ? Array.from(gallery).map(x=>x.src) : [];
      if(imagesArr.length) open(imagesArr, i);
    });
  });

  prevBtn.addEventListener('click', ()=> show(idx-1));
  nextBtn.addEventListener('click', ()=> show(idx+1));
  closeBtn.addEventListener('click', close);

  // keyboard support
  document.addEventListener('keydown', function(e){
    if(modal.getAttribute('aria-hidden') === 'false'){
      if(e.key === 'Escape') close();
      if(e.key === 'ArrowRight') show(idx+1);
      if(e.key === 'ArrowLeft') show(idx-1);
    }
  });

  // swipe support
  let startX = 0;
  modal.addEventListener('touchstart', e=> startX = e.touches[0].clientX);
  modal.addEventListener('touchend', e=>{ const dx = e.changedTouches[0].clientX - startX; if(Math.abs(dx) > 40){ if(dx<0) show(idx+1); else show(idx-1);} });

  // close when clicking outside image
  modal.addEventListener('click', function(e){ if(e.target === modal) close(); });
});
