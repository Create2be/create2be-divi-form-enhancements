// Error messages, tested in a simulated browser: node tests/browser.js (requires jsdom).
const {JSDOM} = require('jsdom');
const source = require('fs').readFileSync(require('path').join(__dirname, '../assets/forms.js'), 'utf8');
const pause = () => new Promise(resolve => setTimeout(resolve, 50));
const html = lang => `<html lang="${lang}"><body><div class="et_pb_contact_form_container"><div class="et-pb-contact-message"></div>
<form class="et_pb_contact_form">
<p class="et_pb_contact_field" data-type="input"><input type="text" id="name"></p>
<p class="et_pb_contact_field" data-type="email"><input type="text" id="email"></p>
<p class="et_pb_contact_field" data-type="checkbox"><input type="checkbox" id="consent"></p>
</form></div></body></html>`;
const expected = {
  en: ['This field is required.', 'Please enter a valid email address.', 'Please complete all required fields.'],
  'fr-FR': ['Ce champ est obligatoire.', 'Veuillez saisir une adresse e-mail valide.', 'Merci de compléter les champs obligatoires.'],
  'nl-BE': ['Dit veld is verplicht.', 'Gelieve een geldig e-mailadres in te voeren.', 'Gelieve alle verplichte velden in te vullen.'],
  de: ['This field is required.', 'Please enter a valid email address.', 'Please complete all required fields.'],
};
let failed = false;
const check = (label, ok) => { console.log(`${ok ? 'ok  ' : 'FAIL'} ${label}`); failed ||= !ok; };

(async () => {
  for (const [lang, [required, email, summary]] of Object.entries(expected)) {
    const {window} = new JSDOM(html(lang), {runScripts: 'outside-only'});
    const {document} = window;
    window.et_pb_custom = {fill_message: 'Native summary:'};
    if (document.readyState === 'loading') await new Promise(r => document.addEventListener('DOMContentLoaded', r));
    window.eval(source);
    const get = id => document.getElementById(id);
    const notice = id => get(id).parentElement.querySelector('.c2b-field-error')?.textContent;
    get('email').value = 'invalid';
    for (const id of ['name', 'email', 'consent']) get(id).classList.add('et_contact_error');
    document.querySelector('.et-pb-contact-message').innerHTML = '<p>Native summary:</p><ul><li>Name</li></ul>';
    await pause();
    check(`${lang}: required field`, notice('name') === required);
    check(`${lang}: invalid email`, notice('email') === email);
    check(`${lang}: no message on checkboxes`, notice('consent') === undefined);
    check(`${lang}: short summary, list hidden`, document.querySelector('.et-pb-contact-message p').textContent === summary && document.querySelector('ul').hidden);
    check(`${lang}: error linked to its field`, get('name').getAttribute('aria-invalid') === 'true' && Boolean(document.getElementById(get('name').getAttribute('aria-describedby'))));
    get('name').classList.remove('et_contact_error');
    await pause();
    check(`${lang}: message removed once corrected`, notice('name') === undefined && !get('name').hasAttribute('aria-invalid'));
    window.close();
  }
  process.exit(failed ? 1 : 0);
})();
