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

// Campus photos open larger
const photo = document.getElementById('photoModal');
if (photo) photo.addEventListener('show.bs.modal', event => {
  const { photo: src, title } = event.relatedTarget.dataset;
  photo.querySelector('img').src = src;
  photo.querySelector('img').alt = title;
  photo.querySelector('.modal-title').textContent = title;
});

// Forms marked data-ajax: checked here, sent to Laravel, and the answer is shown under the button
document.querySelectorAll('form[data-ajax]').forEach(form => {
  const button = form.querySelector('[type="submit"]');
  const label = button.innerHTML;
  const message = form.querySelector('.form-msg');
  const say = (text, bad) => {
    message.classList.toggle('bad', bad);
    message.textContent = text;
  };
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (form.dataset.confirm && !confirm(form.dataset.confirm)) return;
    say('', false);
    form.classList.add('was-validated');
    const wrong = form.querySelector(':invalid');
    if (wrong) { wrong.focus(); return; }
    button.disabled = true;
    button.textContent = form.dataset.wait || 'Sending…';
    try {
      const reply = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (reply.status === 419) {
        say('This page was open for too long. Please refresh it and send the form again.', true);
        return;
      }
      const data = await reply.json();
      if (data.status) {
        form.classList.remove('was-validated');
        say(data.msg, false);
        form.dispatchEvent(new CustomEvent('sent', { detail: data.msg }));
        if (form.dataset.go) location.href = form.dataset.go;
        else if ('reload' in form.dataset) setTimeout(() => location.reload(), 1200);
        else form.reset();
      } else {
        const details = Object.values(data.errors || {}).flat().join(' ');
        say(details || data.msg || 'Something went wrong. Please try again.', true);
      }
    } catch {
      say('The form could not be sent. Please check your connection and try again.', true);
    } finally {
      button.disabled = false;
      button.innerHTML = label;
    }
  });
});

// Fields that must repeat another field: data-match="id of the first field"
document.querySelectorAll('[data-match]').forEach(field => {
  const first = document.getElementById(field.dataset.match);
  const check = () => field.setCustomValidity(field.value === first.value ? '' : 'different');
  field.addEventListener('input', check);
  first.addEventListener('input', check);
});

// File fields: checks the type in accept="" and the size in data-max-mb=""
document.querySelectorAll('input[type="file"][data-max-mb]').forEach(field => {
  field.addEventListener('change', () => {
    const file = field.files[0];
    const types = field.accept.split(',');
    const good = !file || (types.some(type => file.name.toLowerCase().endsWith(type)) && file.size <= field.dataset.maxMb * 1048576);
    field.setCustomValidity(good ? '' : 'file');
    field.classList.toggle('is-invalid', !good);
  });
});

// Show or hide a password: data-show="id of the field"
document.querySelectorAll('[data-show]').forEach(button => {
  button.addEventListener('click', () => {
    const field = document.getElementById(button.dataset.show);
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    button.setAttribute('aria-pressed', show);
  });
});

// Email and username: asks the website if it is still free. data-free="address", data-taken="message"
document.querySelectorAll('[data-free]').forEach(field => {
  const note = field.parentElement.querySelector('.invalid-feedback');
  const usual = note.textContent;
  const mark = taken => {
    field.setCustomValidity(taken ? 'taken' : '');
    field.classList.toggle('is-invalid', taken);
    note.textContent = taken ? field.dataset.taken : usual;
  };
  field.addEventListener('input', () => mark(false));
  field.addEventListener('change', async () => {
    const value = field.value;
    if (!value || !field.checkValidity()) return;
    try {
      const reply = await fetch(`${field.dataset.free}?${field.name}=${encodeURIComponent(value)}`);
      if (reply.ok && field.value === value) mark((await reply.text()).trim() === 'false');
    } catch { /* the website checks again when the form is sent */ }
  });
});

// Popup forms: start in the first empty field, and show a thank-you message after sending
document.querySelectorAll('.popup').forEach(popup => {
  const form = popup.querySelector('form');
  const done = popup.querySelector('.popup-done');
  const intro = popup.querySelector('.popup-text');
  const finish = sent => {
    form.hidden = sent;
    done.hidden = !sent;
    if (intro) intro.hidden = sent;
  };
  form.addEventListener('sent', event => {
    done.querySelector('p').textContent = event.detail;
    finish(true);
    done.querySelector('button').focus();
  });
  popup.addEventListener('shown.bs.modal', () => {
    // On phones the keyboard would cover the popup, so only do this with a mouse
    if (!matchMedia('(pointer: fine)').matches) return;
    const empty = [...form.querySelectorAll('.form-control')].find(field => !field.value);
    if (empty) empty.focus();
  });
  popup.addEventListener('hidden.bs.modal', () => {
    finish(false);
    form.classList.remove('was-validated');
    form.querySelector('.form-msg').textContent = '';
  });
});
