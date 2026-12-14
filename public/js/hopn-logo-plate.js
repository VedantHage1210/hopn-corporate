/* HOPn: makes every partner logo visible, whatever its colour.
 * Looks at each logo inside an element marked data-logo-plate and picks the plate colour behind it:
 *   - mostly dark / coloured logo on transparent background  -> white plate
 *   - mostly white / very light logo on transparent background -> dark plate
 *   - logo file with its own solid background (JPG, or PNG without transparency) -> plate takes that background colour
 * If the browser is not allowed to read the picture (host without CORS), the plate simply stays white.
 */
(function () {
  'use strict';
  var LIGHT = '#FFFFFF', DARK = '#0F1B26';

  function setPlate(el, bg, line) {
    el.style.setProperty('background', bg, 'important');
    if (line) { el.style.setProperty('border-color', line, 'important'); }
    el.setAttribute('data-plate', bg === DARK ? 'dark' : (bg === LIGHT ? 'light' : 'own'));
  }

  function analyse(plate, probe) {
    var w = probe.naturalWidth || probe.width || 300;
    var h = probe.naturalHeight || probe.height || 150;
    var scale = Math.min(1, 96 / Math.max(w, h));
    var cw = Math.max(1, Math.round(w * scale)), ch = Math.max(1, Math.round(h * scale));
    var canvas = document.createElement('canvas');
    canvas.width = cw; canvas.height = ch;
    var ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(probe, 0, 0, cw, ch);
    var d;
    try { d = ctx.getImageData(0, 0, cw, ch).data; } catch (e) { return; } // picture not readable: keep white plate

    var transparent = 0, opaque = 0, light = 0, dark = 0;
    for (var i = 0; i < d.length; i += 4) {
      if (d[i + 3] < 40) { transparent++; continue; }
      opaque++;
      var lum = (0.2126 * d[i] + 0.7152 * d[i + 1] + 0.0722 * d[i + 2]) / 255;
      if (lum > 0.78) { light++; } else if (lum < 0.35) { dark++; }
    }
    var total = cw * ch;

    if (transparent / total < 0.02) {
      // The file has its own background: blend the plate into it using the average colour of the four corners.
      var pts = [[0, 0], [cw - 3, 0], [0, ch - 3], [cw - 3, ch - 3]], r = 0, g = 0, b = 0, n = 0;
      pts.forEach(function (p) {
        var px = ctx.getImageData(Math.max(0, p[0]), Math.max(0, p[1]), Math.min(3, cw), Math.min(3, ch)).data;
        for (var k = 0; k < px.length; k += 4) { r += px[k]; g += px[k + 1]; b += px[k + 2]; n++; }
      });
      var c = 'rgb(' + Math.round(r / n) + ',' + Math.round(g / n) + ',' + Math.round(b / n) + ')';
      setPlate(plate, c, c);
      return;
    }

    if (opaque > 0 && light > dark * 1.2 && light / opaque > 0.5) { setPlate(plate, DARK, '#243545'); }
    else { setPlate(plate, LIGHT); }
  }

  function run() {
    var plates = document.querySelectorAll('[data-logo-plate]');
    Array.prototype.forEach.call(plates, function (plate) {
      var img = plate.querySelector('img');
      if (!img) { return; }
      var src = img.currentSrc || img.getAttribute('src');
      if (!src) { return; }
      var probe = new Image();
      probe.crossOrigin = 'anonymous';
      probe.onload = function () { try { analyse(plate, probe); } catch (e) { /* keep default plate */ } };
      probe.src = src;
    });
  }

  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', run); } else { run(); }
})();
