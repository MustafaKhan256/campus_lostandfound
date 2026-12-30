document.querySelectorAll('[data-confirm]').forEach(b=>b.addEventListener('click',ev=>{if(!confirm(b.dataset.confirm))ev.preventDefault();}));
