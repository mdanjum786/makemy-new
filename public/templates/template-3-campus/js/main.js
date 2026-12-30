// Mobile menu
const btn = document.querySelector('.menu-btn');
const menu = document.getElementById('menu');
btn.addEventListener('click', () => {
  const open = menu.classList.toggle('open');
  btn.setAttribute('aria-expanded', open);
});

// Salary calculator (only on pages that have it)
const calc = document.querySelector('[data-calc]');
if (calc) {
  const range = calc.querySelector('input');
  const rupees = n => '₹' + Math.round(n).toLocaleString('en-IN');
  const update = () => {
    const ctc = Number(range.value);
    calc.querySelector('output').textContent = rupees(ctc);
    calc.querySelector('[data-pay]').textContent = rupees(ctc * 0.2);
    calc.querySelector('[data-keep]').textContent = rupees(ctc * 0.8);
  };
  range.addEventListener('input', update);
  update();
}

// Preselect the course when arriving from a course link
const wanted = new URLSearchParams(location.search).get('course');
const select = document.querySelector('select[name="course_interest"]');
if (wanted && select && [...select.options].some(o => o.value === wanted)) select.value = wanted;

// Forms: checked in the browser only. Nothing is sent yet.
// To connect the enquiry form in Laravel, add @csrf and post it to
// route('front.submit-join-us'). The field names already match.
document.querySelectorAll('form[data-demo]').forEach(form => {
  form.addEventListener('submit', event => {
    event.preventDefault();
    const msg = form.querySelector('.form-msg');
    const bad = [...form.elements].find(el => el.willValidate && !el.checkValidity());
    form.querySelectorAll('[aria-invalid]').forEach(el => el.removeAttribute('aria-invalid'));
    if (bad) {
      bad.setAttribute('aria-invalid', 'true');
      bad.focus();
      msg.textContent = bad.labels[0].firstChild.textContent.trim() + ': ' + bad.validationMessage;
      return;
    }
    msg.textContent = 'Template preview: the form works, but it is not connected yet, so nothing was sent.';
  });
});
