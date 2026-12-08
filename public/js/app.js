// Tisstrack – petits comportements communs à toutes les pages
document.addEventListener('DOMContentLoaded', function () {

  // 1. Toasts : les succès disparaissent après 6 s, les erreurs restent jusqu'à fermeture
  document.querySelectorAll('.toast-msg').forEach(function (t) {
    t.querySelector('.toast-close').addEventListener('click', function () { t.remove(); });
    if (t.dataset.auto === '1') setTimeout(function () { t.remove(); }, 6000);
  });

  // 2. Confirmation avant une action irréversible (formulaires avec data-confirm)
  // 3. Anti double envoi : le bouton est désactivé et affiche « Enregistrement… »
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        ev.preventDefault();
        return;
      }
      if (form.method.toLowerCase() !== 'post') return;
      if (form.dataset.envoye === '1') { ev.preventDefault(); return; }
      form.dataset.envoye = '1';
      var bouton = ev.submitter || form.querySelector('[type=submit]');
      if (bouton) {
        // le nom/valeur du bouton cliqué doit toujours être envoyé
        if (bouton.name) {
          var cache = document.createElement('input');
          cache.type = 'hidden'; cache.name = bouton.name; cache.value = bouton.value;
          form.appendChild(cache);
        }
        bouton.disabled = true;
        bouton.innerHTML = '<span class="spin" aria-hidden="true"></span>' + (bouton.dataset.loading || 'Enregistrement…');
      }
    });
  });

  // 4. Recherche avec délai : la liste se recharge 400 ms après la dernière frappe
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

  // Les listes déroulantes de filtre s'appliquent dès qu'on les change
  document.querySelectorAll('select[data-auto-submit], input[data-auto-submit]').forEach(function (s) {
    s.addEventListener('change', function () { s.form.submit(); });
  });
});
