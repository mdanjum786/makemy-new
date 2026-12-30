const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Sliders that play by themselves, each with a pause button
document.querySelectorAll('.carousel').forEach(el => {
  const btn = el.querySelector('.pause');
  const slider = bootstrap.Carousel.getOrCreateInstance(el, { ride: false, pause: false });
  let playing = !calm;
  const show = () => {
    btn.classList.toggle('is-paused', !playing);
    btn.setAttribute('aria-label', (playing ? 'Pause ' : 'Play ') + btn.dataset.name);
    playing ? slider.cycle() : slider.pause();
  };
  btn.addEventListener('click', () => { playing = !playing; show(); });
  el.addEventListener('slid.bs.carousel', () => { if (!playing) slider.pause(); });
  show();
});

// Previous and next buttons for the course and student rows
document.querySelectorAll('[data-scroll]').forEach(btn => {
  const row = document.getElementById(btn.dataset.scroll);
  btn.addEventListener('click', () => {
    const step = row.firstElementChild.offsetWidth + 24;
    const end = row.scrollLeft + row.clientWidth >= row.scrollWidth - 5;
    const dir = Number(btn.dataset.dir);
    const left = dir > 0 && end ? 0 : row.scrollLeft + dir * step;
    row.scrollTo({ left, behavior: calm ? 'auto' : 'smooth' });
  });
});

// Rows that move by themselves. They wait while someone points at or uses them.
document.querySelectorAll('[data-autoplay]').forEach(btn => {
  const row = document.getElementById(btn.dataset.autoplay);
  const next = document.querySelector(`[data-scroll="${row.id}"][data-dir="1"]`);
  const box = row.closest('section');
  let playing = !calm;
  let busy = false;
  const show = () => {
    btn.classList.toggle('is-paused', !playing);
    btn.setAttribute('aria-label', (playing ? 'Pause' : 'Play') + ' moving list');
  };
  btn.addEventListener('click', () => { playing = !playing; show(); });
  row.addEventListener('pointerenter', () => { busy = true; });
  row.addEventListener('pointerleave', () => { busy = false; });
  setInterval(() => {
    if (playing && !busy && !box.contains(document.activeElement)) next.click();
  }, 4000);
  show();
});

// Components page: copy the code of a block
document.querySelectorAll('.copy').forEach(btn => btn.addEventListener('click', async () => {
  const code = btn.parentElement.querySelector('code');
  try {
    await navigator.clipboard.writeText(code.textContent);
    btn.textContent = 'Copied';
  } catch {
    getSelection().selectAllChildren(code);
    btn.textContent = 'Selected, press Ctrl+C';
  }
  setTimeout(() => { btn.textContent = 'Copy code'; }, 2500);
}));

// Campus photos open larger
const photo = document.getElementById('photoModal');
if (photo) photo.addEventListener('show.bs.modal', event => {
  const { photo: src, title } = event.relatedTarget.dataset;
  photo.querySelector('img').src = src;
  photo.querySelector('img').alt = title;
  photo.querySelector('.modal-title').textContent = title;
});

// Preselect the course when arriving from a course link
const wanted = new URLSearchParams(location.search).get('course');
if (wanted) document.querySelectorAll('select[name="course_interest"]').forEach(select => {
  if ([...select.options].some(o => o.value === wanted)) select.value = wanted;
});

// Forms: checked in the browser only. Nothing is sent yet.
// To connect the enquiry forms in Laravel, add @csrf and post them to
// route('front.submit-join-us'). The field names already match.
document.querySelectorAll('form[data-demo]').forEach(form => {
  form.addEventListener('submit', event => {
    event.preventDefault();
    form.classList.add('was-validated');
    const bad = form.querySelector(':invalid');
    if (bad) { bad.focus(); return; }
    form.querySelector('.form-msg').textContent =
      'Template preview: this form is not connected yet, so nothing was sent.';
  });
});
