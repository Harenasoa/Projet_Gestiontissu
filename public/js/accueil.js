// Tisstrack – carrousel incurvé de tissus (défile de droite à gauche, se fait glisser à la souris ou au doigt)
(function () {
  var band = document.getElementById('band');
  if (!band) return;
  var imgs = JSON.parse(band.dataset.imgs), tags = JSON.parse(band.dataset.tags), N = 10, P = 196, L = P * N, cards = [];
  for (var i = 0; i < N; i++) {
    var c = document.createElement('div');
    c.className = 'card';
    c.style.backgroundImage = 'url(' + imgs[i % imgs.length] + ')';
    c.innerHTML = '<b class="tag">' + tags[i % tags.length] + '</b>';
    band.appendChild(c); cards.push(c);
  }
  var reduit = matchMedia('(prefers-reduced-motion: reduce)').matches, off = 0, vel = 0, drag = false, lx = 0, last = performance.now();
  function chemin(w, H, a, b, r) {
    var t1 = (H - a) / 2, t2 = (H - b) / 2, b1 = (H + a) / 2, b2 = (H + b) / 2, k = (t2 - t1) / w, m = (b2 - b1) / w;
    return 'path("M' + r + ' ' + (t1 + r * k) + 'L' + (w - r) + ' ' + (t2 - r * k) + 'Q' + w + ' ' + t2 + ' ' + w + ' ' + (t2 + r) +
      'L' + w + ' ' + (b2 - r) + 'Q' + w + ' ' + b2 + ' ' + (w - r) + ' ' + (b2 - r * m) + 'L' + r + ' ' + (b1 + r * m) +
      'Q0 ' + b1 + ' 0 ' + (b1 - r) + 'L0 ' + (t1 + r) + 'Q0 ' + t1 + ' ' + r + ' ' + (t1 + r * k) + 'Z")';
  }
  function image(now) {
    var dt = Math.min(.05, (now - last) / 1000); last = now;
    var W = band.clientWidth, Hb = band.clientHeight, u = W / 1440, s = Hb / 440, k = Math.min(u, s);
    if (!drag) { if (!reduit) off -= 50 * dt; off += vel * dt; vel *= Math.pow(.05, dt); }
    cards.forEach(function (c, i) {
      var t = (((i * P + off) % L) + L) % L - L / 2;
      var xc = 720 + t * (1 + .083 * Math.pow(t / 706, 2)), d = Math.min(1.2, Math.abs(xc - 720) / 706), w = 170 + 48 * d * d;
      var qa = Math.min(1.2, Math.abs(xc - w / 2 - 720) / 706), qb = Math.min(1.2, Math.abs(xc + w / 2 - 720) / 706);
      var ha = 280 + 92 * Math.pow(qa, 2.6), hb = 280 + 92 * Math.pow(qb, 2.6), H = Math.max(ha, hb), cy = 220 - 12 * d * d;
      c.style.width = w * k + 'px'; c.style.height = H * k + 'px';
      c.style.transform = 'translate(' + ((xc - 720) * u + W / 2 - w * k / 2) + 'px,' + ((cy - H / 2) * k + (Hb - 440 * k) / 2) + 'px)';
      c.style.clipPath = chemin(w * k, H * k, ha * k, hb * k, 15 * k);
    });
    requestAnimationFrame(image);
  }
  requestAnimationFrame(image);
  band.addEventListener('pointerdown', function (e) { drag = true; lx = e.clientX; vel = 0; band.setPointerCapture(e.pointerId); });
  band.addEventListener('pointermove', function (e) { if (!drag) return; var dx = (e.clientX - lx) / (band.clientWidth / 1440); off += dx; vel = dx * 60; lx = e.clientX; });
  ['pointerup', 'pointercancel'].forEach(function (n) { band.addEventListener(n, function () { drag = false; }); });
})();
