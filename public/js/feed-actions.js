document.addEventListener('DOMContentLoaded', function(){
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

  // Like toggle
  document.querySelectorAll('.like-btn').forEach(btn => {
    const postArt = btn.closest('article');
    const postId = postArt?.dataset?.postId || postArt?.getAttribute('data-post-id');
    btn.addEventListener('click', async function(e){
      e.preventDefault();
      if(!postId) return;
      try{
        const res = await fetch(`/posts/${postId}/like`, {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN': csrf},
          credentials: 'same-origin'
        });
        if(res.status === 401){ location.href = '/login'; return; }
        const data = await res.json();
        const likesEl = postArt.querySelector('.likes-count');
        if(likesEl) likesEl.textContent = data.likes + ' likes';
        // toggle style
        if(data.liked) { btn.classList.add('liked'); btn.classList.add('like-anim'); setTimeout(()=>btn.classList.remove('like-anim'),300);} else { btn.classList.remove('liked'); }
      }catch(err){ console.error(err); }
    });
  });

  // Quick comment optimistic append
  document.querySelectorAll('.quick-send').forEach(btn => {
    btn.addEventListener('click', function(e){
      e.preventDefault();
      const postId = this.getAttribute('data-post-id');
      const input = document.querySelector('.quick-input[data-post-id="'+postId+'"]') || this.parentElement.querySelector('.quick-input');
      if(!input || !input.value.trim()) return;
      const text = input.value.trim();
      // optimistic UI: append to comments-preview
      const preview = this.parentElement.parentElement.querySelector('.comments-preview');
      const wrapper = document.createElement('div'); wrapper.className = 'comment-row';
      wrapper.innerHTML = '<strong>You</strong> <span class="muted">'+ text +'</span>';
      if(preview) preview.appendChild(wrapper);
      input.value = '';
      // send to server via fetch to persist comment
      fetch(`/posts/${postId}/comments`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': csrf, 'Content-Type':'application/json'},
        credentials: 'same-origin',
        body: JSON.stringify({ content: text })
      }).then(async res => {
        if(res.status === 201){
          const data = await res.json();
          // replace 'You' label with real author name if necessary
          if(wrapper){ wrapper.querySelector('strong').textContent = data.author || 'You'; }
        } else if(res.status === 401){
          // not logged in, redirect
          location.href = '/login';
        } else {
          // on error, mark comment as failed
          if(wrapper) wrapper.classList.add('muted');
        }
      }).catch(err => {
        console.error('Comment save failed', err);
        if(wrapper) wrapper.classList.add('muted');
      });
    });
  });

  // Simple carousel support for feed cards
  document.querySelectorAll('.post-media.modern-media').forEach(media => {
    const img = media.querySelector('img');
    const next = media.querySelector('.carousel-next');
    const prev = media.querySelector('.carousel-prev');
    const images = JSON.parse(media.getAttribute('data-images') || '[]');
    if(!images.length || !img) return;
    let idx = 0;
    function show(i){ idx = (i + images.length) % images.length; img.src = images[idx]; }
    if(next) next.addEventListener('click', (e)=>{ e.stopPropagation(); show(idx+1); });
    if(prev) prev.addEventListener('click', (e)=>{ e.stopPropagation(); show(idx-1); });
    // swipe support
    let startX = 0;
    media.addEventListener('touchstart', e=> startX = e.touches[0].clientX );
    media.addEventListener('touchend', e=>{ const dx = (e.changedTouches[0].clientX - startX); if(Math.abs(dx) > 40){ if(dx<0) show(idx+1); else show(idx-1); } });
    // auto-play lightly
    if(images.length > 1){ setInterval(()=> show(idx+1), 6000); }
  });
});
