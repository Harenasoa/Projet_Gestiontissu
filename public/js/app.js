
document.addEventListener('DOMContentLoaded', function () {
  
  var msg = document.body.dataset;

 
  document.querySelectorAll('.toast-msg').forEach(function (t) {
    t.querySelector('.toast-close').addEventListener('click', function () { t.remove(); });
    if (t.dataset.auto === '1') setTimeout(function () { t.remove(); }, 6000);
  });

 
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        ev.preventDefault();
        return;
      }
      if (form.method.toLowerCase() !== 'post') return;
      ev.preventDefault();
      envoyer(form, ev.submitter || form.querySelector('[type=submit]'));
    });
  });

function envoyer(form, bouton) {
    if (form.dataset.envoye === '1') return;          // déjà en cours : on ignore le 2e clic
    form.dataset.envoye = '1';
    retirerErreur(form);
    if (bouton && !bouton.dataset.texte) bouton.dataset.texte = bouton.innerHTML;
    var texteBouton = bouton ? bouton.dataset.texte : '';
    if (bouton) {
      bouton.disabled = true;
      bouton.innerHTML = '<span class="spin" aria-hidden="true"></span>' + (bouton.dataset.loading || msg.msgEnvoi);
    }
    serveurJoignable().then(function (ok) {
      if (ok) {
        // le nom/valeur du bouton cliqué doit toujours être envoyé
        if (bouton && bouton.name) {
          var cache = form.querySelector('input[data-bouton]') || document.createElement('input');
          cache.type = 'hidden'; cache.name = bouton.name; cache.value = bouton.value;
          cache.setAttribute('data-bouton', '');
          form.appendChild(cache);
        }
        HTMLFormElement.prototype.submit.call(form);   // envoi normal du formulaire
      } else {
        form.dataset.envoye = '';
        if (bouton) { bouton.disabled = false; bouton.innerHTML = texteBouton; }
        afficherErreur(form, bouton);
      }
    });
  }

  function serveurJoignable() {
    if (!navigator.onLine) return Promise.resolve(false);
    var ctrl = window.AbortController ? new AbortController() : null;
    var minuteur = setTimeout(function () { if (ctrl) ctrl.abort(); }, 5000);
    return fetch(msg.ping + '?t=' + Date.now(), { cache: 'no-store', credentials: 'same-origin', signal: ctrl ? ctrl.signal : undefined })
      .then(function (r) { return r.ok; })
      .catch(function () { return false; })
      .finally(function () { clearTimeout(minuteur); });
  }

  function afficherErreur(form, bouton) {
    var boite = document.createElement('div');
    boite.className = 'alert-box erreur-reseau';
    boite.setAttribute('role', 'alert');
    boite.innerHTML = '<span aria-hidden="true">⚠</span> ';
    boite.appendChild(document.createTextNode(msg.msgEchec));
    var reessayer = document.createElement('button');
    reessayer.type = 'button';
    reessayer.className = 'btn btn-sm btn-primary';
    reessayer.textContent = msg.msgReessayer;
    reessayer.addEventListener('click', function () { envoyer(form, bouton); });
    boite.appendChild(reessayer);
    form.parentNode.insertBefore(boite, form);
    reessayer.focus();
  }


  function retirerErreur(form) {
    var avant = form.previousElementSibling;
    if (avant && avant.classList.contains('erreur-reseau')) avant.remove();
  }
  
  document.querySelectorAll('input[data-search]').forEach(function (champ) {
    var minuteur;
    var indicateur = document.getElementById(champ.dataset.search);
    champ.addEventListener('input', function () {
      clearTimeout(minuteur);
      minuteur = setTimeout(function () {
        if (indicateur) indicateur.textContent = 'Recherche…';
        var page = champ.form.querySelector('input[name=page]');
        if (page) page.value = 1;
        champ.form.submit();
      }, 400);
    });
    if (champ.value !== '' && champ === document.activeElement) {
      champ.setSelectionRange(champ.value.length, champ.value.length);
    }
  });

  
  document.querySelectorAll('select[data-auto-submit], input[data-auto-submit]').forEach(function (s) {
    s.addEventListener('change', function () { s.form.submit(); });
  });

 function bandeau(texte, ok) {
    var b = document.getElementById('bandeau-reseau');
    if (!b) {
      b = document.createElement('div');
      b.id = 'bandeau-reseau';
      b.setAttribute('role', 'status');
      b.setAttribute('aria-live', 'polite');
      document.body.appendChild(b);
    }
    b.className = ok ? 'ok' : '';
    b.textContent = (ok ? '✔ ' : '⚠ ') + texte;
    if (ok) setTimeout(function () { b.remove(); }, 3000);
  }
  window.addEventListener('offline', function () { bandeau(msg.msgHorsLigne, false); });
  window.addEventListener('online', function () { bandeau(msg.msgRetour, true); });
  if (!navigator.onLine) bandeau(msg.msgHorsLigne, false);

 
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    document.querySelectorAll('form[data-envoye="1"]').forEach(function (form) {
      form.dataset.envoye = '';
      form.querySelectorAll('button[data-texte]').forEach(function (b) { b.disabled = false; b.innerHTML = b.dataset.texte; });
    });
  });

});
