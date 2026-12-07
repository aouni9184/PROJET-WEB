/* DIGIUP – Validation JavaScript côté client + interactions (sans dépendance) */
document.addEventListener('DOMContentLoaded', () => {
  // Menu mobile Front Office
  document.querySelectorAll('[data-nav-toggle]').forEach(btn =>
    btn.addEventListener('click', () => document.getElementById(btn.dataset.navToggle)?.classList.toggle('open'))
  );

  // Dropdowns navbar Front Office (mobile & clic)
  document.querySelectorAll('[data-drop-toggle]').forEach(btn =>
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const wrap = btn.closest('.nav-drop');
      document.querySelectorAll('.nav-drop.open').forEach(d => { if (d !== wrap) d.classList.remove('open'); });
      wrap?.classList.toggle('open');
    })
  );
  document.addEventListener('click', () =>
    document.querySelectorAll('.nav-drop.open').forEach(d => d.classList.remove('open'))
  );

  // Back Office Console : sidebar, groupes, menu utilisateur et alertes
  document.querySelectorAll('[data-bo-toggle]').forEach(btn =>
    btn.addEventListener('click', () => {
      if (window.innerWidth <= 860) {
        document.body.classList.toggle('bo-mobile-open');
      } else {
        document.body.classList.toggle('bo-collapsed');
      }
    })
  );
  document.querySelectorAll('[data-bo-close]').forEach(el =>
    el.addEventListener('click', () => document.body.classList.remove('bo-mobile-open'))
  );
  document.querySelectorAll('[data-bo-group]').forEach(btn =>
    btn.addEventListener('click', () => {
      const group = btn.closest('.bo-group');
      if (document.body.classList.contains('bo-collapsed')) {
        document.body.classList.remove('bo-collapsed');
        group?.classList.add('is-open');
      } else {
        group?.classList.toggle('is-open');
      }
    })
  );
  document.querySelectorAll('[data-bo-user-btn]').forEach(btn =>
    btn.addEventListener('click', e => {
      e.stopPropagation();
      btn.closest('[data-bo-user-menu]')?.classList.toggle('open');
    })
  );
  document.addEventListener('click', () =>
    document.querySelectorAll('[data-bo-user-menu].open').forEach(m => m.classList.remove('open'))
  );
  document.querySelectorAll('[data-bo-alert-close]').forEach(btn =>
    btn.addEventListener('click', () => btn.closest('.bo-alert')?.remove())
  );

  // Confirmation avant suppression
  document.querySelectorAll('[data-confirm]').forEach(b =>
    b.addEventListener('click', e => { if (!confirm(b.dataset.confirm)) e.preventDefault(); })
  );

  // Selects auto-soumis (changement rapide de rôle/statut)
  document.querySelectorAll('select[data-autosubmit]').forEach(s =>
    s.addEventListener('change', () => s.form.submit())
  );

  // Validation JavaScript stricte côté client (sans dépendre uniquement de HTML5)
  const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  const checkField = (el, form) => {
    const raw = el.value ?? '';
    const v = raw.trim();
    const rules = (el.dataset.rules || '').split('|').filter(Boolean);
    if (!rules.length) return '';

    const isOptional = rules.includes('optional');
    if (isOptional && v === '') return '';

    for (const r of rules) {
      if (r === 'optional') continue;
      const idx = r.indexOf(':');
      const name = idx === -1 ? r : r.slice(0, idx);
      const arg = idx === -1 ? '' : r.slice(idx + 1);

      if (name === 'required' && v === '') return 'Ce champ est obligatoire.';
      if (name === 'email' && v !== '' && !emailRe.test(v)) return 'Adresse e-mail invalide.';
      if (name === 'min' && v !== '' && v.length < Number(arg)) return `Minimum ${arg} caractères.`;
      if (name === 'max' && v.length > Number(arg)) return `Maximum ${arg} caractères.`;
      if (name === 'numeric' && v !== '' && (!/^-?\d+(\.\d+)?$/.test(v) || Number(v) < 0)) return 'Valeur numérique positive requise.';
      if (name === 'int' && v !== '' && !/^-?\d+$/.test(v)) return 'Nombre entier requis.';
      if (name === 'minval' && v !== '' && (!isFinite(Number(v)) || Number(v) < Number(arg))) return `La valeur minimale est ${arg}.`;
      if (name === 'maxval' && v !== '' && (!isFinite(Number(v)) || Number(v) > Number(arg))) return `La valeur maximale est ${arg}.`;
      if (name === 'gte_field' && v !== '') {
        const other = form.querySelector(`[name="${arg}"]`);
        if (other && other.value.trim() !== '' && isFinite(Number(v)) && isFinite(Number(other.value)) && Number(v) < Number(other.value)) {
          return 'Doit être supérieur ou égal au minimum.';
        }
      }
      if (name === 'match') {
        const other = form.querySelector(`[name="${arg}"]`);
        const otherVal = other ? other.value.trim() : '';
        if (v !== otherVal) return 'Les deux champs ne correspondent pas.';
      }
      if (name === 'in' && v !== '' && !arg.split(',').includes(v)) return 'Valeur non valide.';
    }
    return '';
  };

  const renderFieldError = (el, msg) => {
    const holder = el.closest('.field') || el.parentElement;
    if (!holder) return;
    holder.querySelectorAll('.err.js-err').forEach(n => n.remove());
    if (msg) {
      el.classList.add('input-err');
      el.setAttribute('aria-invalid', 'true');
      const sm = document.createElement('small');
      sm.className = 'err js-err';
      sm.textContent = msg;
      holder.appendChild(sm);
    } else {
      el.classList.remove('input-err');
      el.removeAttribute('aria-invalid');
    }
  };

  document.querySelectorAll('form[data-validate-form]').forEach(form => {
    form.setAttribute('novalidate', 'novalidate');
    const fields = () => [...form.querySelectorAll('[data-rules]')];

    fields().forEach(el => {
      const validateOne = () => {
        if (el.dataset.touched || form.dataset.submitted) {
          renderFieldError(el, checkField(el, form));
        }
      };
      el.addEventListener('blur', () => { el.dataset.touched = '1'; validateOne(); });
      el.addEventListener('input', validateOne);
      el.addEventListener('change', validateOne);
    });

    form.addEventListener('submit', e => {
      form.dataset.submitted = '1';
      let firstBad = null;
      fields().forEach(el => {
        const msg = checkField(el, form);
        renderFieldError(el, msg);
        if (msg && !firstBad) firstBad = el;
      });
      if (firstBad) {
        e.preventDefault();
        e.stopImmediatePropagation();
        firstBad.focus();
      }
    });
  });

  // Assistant IA : soumission AJAX + validation JS
  const chatForm = document.getElementById('chat-form');
  const log = document.getElementById('chat-log');
  if (!chatForm || !log) return;
  log.scrollTop = log.scrollHeight;

  const addBubble = (cls, text) => {
    const d = document.createElement('div');
    d.className = 'bubble ' + cls;
    d.textContent = text;
    d.style.whiteSpace = 'pre-line';
    log.appendChild(d);
    log.scrollTop = log.scrollHeight;
    return d;
  };

  document.querySelectorAll('[data-suggest]').forEach(b => b.addEventListener('click', () => {
    chatForm.content.value = b.dataset.suggest;
    chatForm.requestSubmit();
  }));

  chatForm.addEventListener('submit', async e => {
    e.preventDefault();
    const errMsg = checkField(chatForm.content, chatForm);
    renderFieldError(chatForm.content, errMsg);
    if (errMsg) { chatForm.content.focus(); return; }
    const text = chatForm.content.value.trim();
    log.querySelector('.suggestions')?.remove();
    addBubble('user', text);
    chatForm.content.value = '';
    const typing = addBubble('bot', 'DIGIUP écrit…');
    try {
      const fd = new FormData(chatForm);
      fd.set('content', text);
      const endpoint = chatForm.getAttribute('action') || 'assistant.php';
      const res = await fetch(endpoint, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'fetch' } });
      const data = await res.json();
      typing.remove();
      if (data.error) { addBubble('bot', data.error); return; }
      if (!res.ok) throw new Error('HTTP ' + res.status);
      addBubble('bot', data.reply);
      chatForm.session_id.value = data.session;
      history.replaceState(null, '', 'assistant.php?id=' + data.session);
    } catch (err) {
      typing.remove();
      addBubble('bot', 'Erreur de connexion. Réessayez.');
    }
  });
});
