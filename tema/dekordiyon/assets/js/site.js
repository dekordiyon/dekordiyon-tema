/* Dekordiyon: küçük, bağımlılıksız yardımcılar (ertelenmiş yüklenir). */
(() => {
  'use strict';
  const d = document;
  const kok = d.documentElement;
  const sakla = (k, v) => { try { v ? localStorage.setItem(k, v) : localStorage.removeItem(k); } catch (e) {} };

  d.addEventListener('click', (e) => {
    // YouTube kutusu: tıklanınca oynatıcı aynı yerde açılır (sayfa açılışında YouTube dosyası yüklenmez).
    const k = e.target.closest('[data-yt]');
    if (k) {
      e.preventDefault();
      const id = k.dataset.yt.replace(/[^\w-]/g, '');
      const t = parseInt(k.dataset.t || '0', 10) || 0;
      const f = d.createElement('iframe');
      f.src = `https://www.youtube-nocookie.com/embed/${id}?autoplay=1&rel=0${t ? `&start=${t}` : ''}`;
      f.title = k.getAttribute('aria-label') || 'YouTube videosu';
      f.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
      f.allowFullscreen = true;
      f.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0';
      k.replaceChildren(f);
      return;
    }

    // Okuma ayarları paneli.
    const aa = e.target.closest('.aa');
    if (aa) {
      const p = d.getElementById(aa.getAttribute('aria-controls'));
      if (p) { p.hidden = !p.hidden; aa.setAttribute('aria-expanded', String(!p.hidden)); isaretle(); }
      return;
    }
    const tema = e.target.closest('[data-tema]');
    if (tema) {
      kok.classList.remove('sepya', 'koyu');
      if (tema.dataset.tema) kok.classList.add(tema.dataset.tema);
      sakla('dkdTema', tema.dataset.tema);
      isaretle();
      return;
    }
    const boy = e.target.closest('[data-boy]');
    if (boy) {
      const simdiki = parseInt(getComputedStyle(d.querySelector('.icerik') || kok).fontSize, 10) || 18;
      const yeni = Math.min(24, Math.max(15, simdiki + parseInt(boy.dataset.boy, 10)));
      kok.style.setProperty('--fs', yeni + 'px');
      sakla('dkdBoy', String(yeni));
      return;
    }

    // Bağlantıyı kopyala.
    const kp = e.target.closest('.kopya');
    if (kp && navigator.clipboard) {
      navigator.clipboard.writeText(kp.dataset.url).then(() => {
        const eski = kp.textContent;
        kp.textContent = 'Kopyalandı';
        setTimeout(() => { kp.textContent = eski; }, 1800);
      });
    }
  });

  function isaretle() {
    const t = kok.classList.contains('koyu') ? 'koyu' : kok.classList.contains('sepya') ? 'sepya' : '';
    d.querySelectorAll('[data-tema]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.tema === t)));
  }

  // Popüler Yazılar sayacı: yazı 10 saniye açık kalınca bir kez sayılır (önbellekli sayfalarda da çalışır).
  const s = d.querySelector('[data-sayac]');
  if (s && s.dataset.sayacUrl && navigator.sendBeacon) {
    setTimeout(() => {
      if (d.visibilityState !== 'visible') return;
      const v = new FormData();
      v.append('id', s.dataset.sayac);
      navigator.sendBeacon(s.dataset.sayacUrl, v);
    }, 10000);
  }
})();
