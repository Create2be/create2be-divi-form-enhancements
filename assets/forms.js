/* Create2be – Divi Form Enhancements 1.0.2 */
(function () {
    'use strict';
    const translations = {
        fr: { required: 'Ce champ est obligatoire.', invalid: 'Veuillez vérifier ce champ.', email: 'Veuillez saisir une adresse e-mail valide.', global: 'Merci de compléter les champs obligatoires.' },
        en: { required: 'This field is required.', invalid: 'Please check this field.', email: 'Please enter a valid email address.', global: 'Please complete all required fields.' },
        nl: { required: 'Dit veld is verplicht.', invalid: 'Gelieve dit veld te controleren.', email: 'Gelieve een geldig e-mailadres in te voeren.', global: 'Gelieve alle verplichte velden in te vullen.' }
    };
    const requiredSummary = /^(?:please,?\s*(?:fill in|complete)|veuillez\s*(?:remplir|compléter|renseigner)|merci de compléter|(?:gelieve|vul)\b.*(?:velden|in te vullen)|(?:vul|gelieve)\b.*velden)/i;
    // Divi exposes its actual translated required-fields summary on the page.
    // Prefer it to language-dependent guesses; retain the fallback for older versions.
    function normalizeSummary(value) {
        return typeof value === 'string'
            ? value.replace(/\s+/g, ' ').trim().toLowerCase()
            : '';
    }
    function isRequiredSummary(value, translatedGlobal) {
        const text = normalizeSummary(value);
        const native = normalizeSummary(window.et_pb_custom && window.et_pb_custom.fill_message);
        return !!text && (text === normalizeSummary(translatedGlobal)
            || (!!native && text === native)
            || requiredSummary.test(text));
    }
    const controlSelector = 'input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), textarea, select';
    const owned = new WeakMap();
    let counter = 0;
    function restore(control) {
        const previous = owned.get(control);
        if (!previous) return;
        const ids = (control.getAttribute('aria-describedby') || '').split(/\s+/).filter(id => id && id !== previous.id);
        if (ids.length) control.setAttribute('aria-describedby', ids.join(' '));
        else control.removeAttribute('aria-describedby');
        if (control.getAttribute('aria-invalid') === 'true') {
            if (previous.invalid === null) control.removeAttribute('aria-invalid');
            else control.setAttribute('aria-invalid', previous.invalid);
        }
        owned.delete(control);
    }
    function associate(control, notice) {
        if (!owned.has(control)) owned.set(control, {id: notice.id, invalid: control.getAttribute('aria-invalid')});
        const ids = new Set((control.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
        ids.add(notice.id);
        control.setAttribute('aria-describedby', Array.from(ids).join(' '));
        control.setAttribute('aria-invalid', 'true');
    }
    function init() {
        const t = translations[(document.documentElement.lang || 'en').slice(0, 2).toLowerCase()] || translations.en;
        document.querySelectorAll('.et_pb_contact_form').forEach(form => {
            function updateErrors() {
                form.querySelectorAll('.et_pb_contact_field').forEach(field => {
                    if (field.matches('[data-type="checkbox"], [data-type="radio"]') || field.querySelector('input[type="checkbox"], input[type="radio"]')) return;
                    const controls = Array.from(field.querySelectorAll(controlSelector));
                    const invalid = controls.filter(control => control.classList.contains('et_contact_error'));
                    let notice = field.querySelector('.c2b-field-error');
                    controls.filter(control => !invalid.includes(control)).forEach(restore);
                    if (!invalid.length) {
                        if (notice) notice.remove();
                        return;
                    }
                    const control = invalid[0];
                    const email = control.type === 'email' || field.dataset.type === 'email' || control.dataset.fieldType === 'email';
                    const text = !control.value.trim() ? t.required : email ? t.email : t.invalid;
                    if (!notice) {
                        notice = document.createElement('span');
                        notice.className = 'c2b-field-error';
                        do { notice.id = 'c2b-divi-error-' + (++counter); } while (document.getElementById(notice.id));
                        field.appendChild(notice);
                    }
                    if (notice.textContent !== text) notice.textContent = text;
                    invalid.forEach(control => associate(control, notice));
                });
            }
            new MutationObserver(updateErrors).observe(form, {subtree: true, attributes: true, attributeFilter: ['class']});
            form.addEventListener('input', updateErrors);
            form.addEventListener('change', updateErrors);
            updateErrors();
        });
        document.querySelectorAll('.et_pb_contact_form_container .et-pb-contact-message').forEach(container => {
            function updateMessage() {
                container.querySelectorAll('p').forEach(p => {
                    const list = p.nextElementSibling;
                    if (!list || list.tagName !== 'UL' || !list.querySelector('li')) return;
                    if (!isRequiredSummary(p.textContent, t.global)) return;
                    // Preserve other lists and standalone server/antispam messages.
                    if (p.textContent !== t.global) p.textContent = t.global;
                    p.setAttribute('data-c2b-summary', '');
                    list.setAttribute('data-c2b-hidden', '');
                    list.hidden = true;
                });
            }
            new MutationObserver(updateMessage).observe(container, {childList: true, subtree: true, characterData: true});
            updateMessage();
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once: true});
    else init();
})();
