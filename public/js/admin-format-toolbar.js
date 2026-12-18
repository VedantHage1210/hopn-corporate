/* Admin: adds Bold / Heading / Bullets / Numbers buttons above long-text fields, and a short hint below.
   It only types the simple formatting marks (**bold**, ## Heading, - bullet, 1. number) into the text,
   which the website already understands. Nothing to configure: any new form with these fields gets it. */
(function () {
  'use strict';

  var LONG  = /^(body|description|content|bio|problem|solution|solutions|challenges|requirements|benefits|instructor_bio)(_en|_de|_ar)?$/;
  var SHORT = /^(summary|excerpt|audience|tagline|hero_subtitle)(_en|_de|_ar)?$/;
  // On these forms "description" is a short intro line, so only bold applies there.
  var SHORT_FORMS = /\/admin\/(industries|innovation-domains|programs|products|platform-apps)(\/|$)/;

  // On these forms the summary is a full text block (headings and lists are shown), not a one-line intro.
  var LONG_SUMMARY_FORMS = /\/admin\/(research-publications)(\/|$)/;

  function kindOf(ta) {
    var n = ta.getAttribute('name') || '';
    if (/^summary(_en|_de|_ar)?$/.test(n) && LONG_SUMMARY_FORMS.test(location.pathname)) return 'long';
    if (SHORT.test(n)) return 'short';
    if (LONG.test(n)) return (n.indexOf('description') === 0 && SHORT_FORMS.test(location.pathname)) ? 'short' : 'long';
    return null;
  }

  function edit(ta, fn) {
    var s = ta.selectionStart, e = ta.selectionEnd, v = ta.value;
    var r = fn(v, s, e);
    ta.value = r.value;
    ta.focus();
    ta.setSelectionRange(r.start, r.end);
    ta.dispatchEvent(new Event('input', { bubbles: true }));
  }

  function wrapBold(ta) {
    edit(ta, function (v, s, e) {
      var sel = v.slice(s, e);
      if (s >= 2 && v.slice(s - 2, s) === '**' && v.slice(e, e + 2) === '**') {
        return { value: v.slice(0, s - 2) + sel + v.slice(e + 2), start: s - 2, end: e - 2 };
      }
      if (sel.length >= 4 && sel.slice(0, 2) === '**' && sel.slice(-2) === '**') {
        return { value: v.slice(0, s) + sel.slice(2, -2) + v.slice(e), start: s, end: e - 4 };
      }
      var text = sel || 'bold text';
      return { value: v.slice(0, s) + '**' + text + '**' + v.slice(e), start: s + 2, end: s + 2 + text.length };
    });
  }

  function prefixLines(ta, makePrefix) {
    edit(ta, function (v, s, e) {
      var from = v.lastIndexOf('\n', s - 1) + 1;
      var to = v.indexOf('\n', e); if (to === -1) to = v.length;
      var lines = v.slice(from, to).split('\n'), n = 0;
      var out = lines.map(function (l) {
        var clean = l.replace(/^\s*(#{1,6}\s+|[-*+]\s+|\d+[.)]\s+)/, '');
        if (clean.trim() === '') return l;
        n++;
        return makePrefix(n) + clean;
      }).join('\n');
      return { value: v.slice(0, from) + out + v.slice(to), start: from, end: from + out.length };
    });
  }

  var BUTTONS = {
    bold:    { label: 'B',  title: 'Bold: **text**',            style: 'font-weight:800', run: wrapBold },
    heading: { label: 'H',  title: 'Section heading: ## Heading', style: 'font-weight:700', run: function (ta) { prefixLines(ta, function () { return '## '; }); } },
    bullets: { label: '• List', title: 'Bullet list: - item',   style: '', run: function (ta) { prefixLines(ta, function () { return '- '; }); } },
    numbers: { label: '1. List', title: 'Numbered steps: 1. item', style: '', run: function (ta) { prefixLines(ta, function (n) { return n + '. '; }); } }
  };

  function button(def, ta) {
    var b = document.createElement('button');
    b.type = 'button';
    b.textContent = def.label;
    b.title = def.title;
    b.setAttribute('style', 'padding:3px 10px;font-size:12px;line-height:1.4;border:1px solid #475569;border-radius:6px;background:#0f172a;color:#e2e8f0;cursor:pointer;' + def.style);
    b.addEventListener('click', function () { def.run(ta); });
    return b;
  }

  function hasHint(ta) {
    var n = ta.nextElementSibling;
    return !!(n && /Formatting:/i.test(n.textContent || ''));
  }

  function setup(ta) {
    if (ta.dataset.fmtReady) return;
    var kind = kindOf(ta);
    if (!kind) return;
    ta.dataset.fmtReady = '1';

    var bar = document.createElement('div');
    bar.setAttribute('style', 'display:flex;flex-wrap:wrap;gap:6px;margin-bottom:6px;');
    bar.appendChild(button(BUTTONS.bold, ta));
    if (kind === 'long') {
      ['heading', 'bullets', 'numbers'].forEach(function (k) { bar.appendChild(button(BUTTONS[k], ta)); });
    }
    ta.parentNode.insertBefore(bar, ta);

    if (!hasHint(ta)) {
      var p = document.createElement('p');
      p.className = 'mt-1 text-xs text-slate-500';
      p.innerHTML = kind === 'long'
        ? 'How to format: select the text and press a button above, or type it yourself. <code>**bold**</code> · <code>## Heading</code> starts a new section · <code>- </code> bullet list · <code>1. </code> numbered steps. Leave a blank line between paragraphs.'
        : 'How to format: select the words and press <b>B</b> above, or type <code>**bold**</code>. This is a short line, so headings and lists are not used here.';
      ta.parentNode.insertBefore(p, ta.nextSibling);
    }
  }

  function init() { document.querySelectorAll('textarea[name]').forEach(setup); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
