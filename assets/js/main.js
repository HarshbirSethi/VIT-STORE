// category chip filter on index page
const chipRow = document.getElementById('chipRow');
if (chipRow) {
  chipRow.addEventListener('click', (e) => {
    const chip = e.target.closest('.chip'); if (!chip) return;
    [...chipRow.children].forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    const cat = chip.dataset.cat;
    const cards = document.querySelectorAll('#productGrid .card');
    cards.forEach(card => {
      card.style.display = (cat === 'all' || card.dataset.cat === cat) ? '' : 'none';
    });
  });
}

// simple slider
const slider = document.querySelector('.slider');
if (slider) {
  const img = document.getElementById('slideImg');
  const slides = JSON.parse(slider.getAttribute('data-slides') || '[]');
  let i = 0;
  function show(n){ if(!slides.length) return; i=(n+slides.length)%slides.length; img.src = slides[i]; }
  document.getElementById('prevBtn').onclick = () => show(i-1);
  document.getElementById('nextBtn').onclick = () => show(i+1);
  setInterval(()=>show(i+1), 5000);
}
