document.addEventListener('DOMContentLoaded', function(){
  const input = document.getElementById('featured_image') || document.getElementById('images');
  const previewImg = document.getElementById('preview-img');
  const removeBtn = document.getElementById('remove-image');
  const previewBox = document.getElementById('image-preview');

  if(!input) return;

  // support multiple files selection
  input.addEventListener('change', function(e){
    const files = Array.from(e.target.files || []);
    if(!files.length) return;
    // show first preview and list thumbnails for others
    const first = files[0];
    if(!first.type.startsWith('image/')) return alert('Please select image files');
    compressAndPreview(files);
  });

  removeBtn.addEventListener('click', function(){
    input.value = '';
    previewImg.src = '/storage/featured_placeholder.svg';
    removeBtn.style.display = 'none';
  });

  // drag and drop support
  ['dragenter','dragover','dragleave','drop'].forEach(evt => {
    previewBox.addEventListener(evt, (e) => e.preventDefault());
  });

  previewBox.addEventListener('drop', function(e){
    const dt = e.dataTransfer;
    if(!dt || !dt.files || !dt.files.length) return;
    const files = Array.from(dt.files).filter(f=>f.type.startsWith('image/'));
    if(!files.length) return alert('Please drop image files');
    compressAndPreview(files);
  });

  function compressAndPreview(files){
    const compressedFiles = [];
    let processed = 0;
    files.forEach((file, idx) => {
      const reader = new FileReader();
      reader.onload = function(ev){
        const img = new Image();
        img.onload = function(){
          // resize to max width 1200, keep aspect
          const maxW = 1200;
          const scale = Math.min(1, maxW / img.width);
          const cw = Math.round(img.width * scale);
          const ch = Math.round(img.height * scale);
          const c = document.createElement('canvas');
          c.width = cw; c.height = ch;
          const ctx = c.getContext('2d');
          ctx.drawImage(img,0,0,cw,ch);
          c.toBlob(function(blob){
            const newFile = new File([blob], file.name, { type: blob.type });
            compressedFiles[idx] = newFile;
            // show preview for first image
            if(idx===0){
              const url = URL.createObjectURL(blob);
              previewImg.src = url; removeBtn.style.display = 'inline-block';
            }
            processed++;
            if(processed === files.length){
              // replace input.files with compressed files
              const dataTransfer = new DataTransfer();
              compressedFiles.forEach(f => dataTransfer.items.add(f));
              input.files = dataTransfer.files;
            }
          }, 'image/jpeg', 0.82);
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }
});
