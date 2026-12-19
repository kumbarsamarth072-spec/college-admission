const form = document.getElementById('admission');
function calculate(key) {
  const m = form.elements[key + '_marks'], t = form.elements[key + '_total'];
  const obtained = Number(m.value), total = Number(t.value);
  const valid = m.value !== '' && t.value !== '' && Number.isInteger(obtained) &&
    Number.isInteger(total) && total > 0 && obtained >= 0 && obtained <= total;
  document.getElementById(key + '_percentage').value = valid ? (100 * obtained / total).toFixed(2) + '%' : '';
  m.setCustomValidity(m.value !== '' && t.value !== '' && obtained > total ? 'Obtained marks cannot exceed maximum marks.' : '');
}
form.addEventListener('input', () => { calculate('sslc'); calculate('puc'); });
form.elements.dob.max = new Date().toISOString().slice(0, 10);
function validate() {
  const same = form.elements.course1.value !== '' && form.elements.course1.value === form.elements.course2.value;
  const large = [...form.querySelectorAll('input[type=file]')].some(x => x.files[0]?.size > 2097152);
  document.getElementById('error').textContent = same ? 'Choose different course preferences.' :
    large ? 'Each document must be at most 2 MB.' : '';
  return !same && !large;
}
if (window.jQuery) {
  jQuery(form).on('submit', function (e) { if (!validate()) e.preventDefault(); });
  jQuery('select,input[type=file]').on('change', validate);
} else {
  form.addEventListener('submit', e => { if (!validate()) e.preventDefault(); });
}
