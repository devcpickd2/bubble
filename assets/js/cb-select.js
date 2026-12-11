/* Dropdown custom: otomatis mengganti semua <select> biasa.
   <select> aslinya tetap ada (tersembunyi), jadi submit form dan event "change" tetap jalan.
   Pengecualian: tambahkan class "no-cb" pada select yang tidak mau diubah. */
(function () {
  'use strict';

  var SELECTOR = 'select:not([multiple]):not([size]):not(.no-cb)';
  var menu = null, current = null, items = [], active = -1;

  function getMenu() {
    if (!menu) {
      menu = document.createElement('div');
      menu.className = 'cb-select-menu';
      menu.setAttribute('role', 'listbox');
      document.body.appendChild(menu);
      menu.addEventListener('mousedown', function (e) { e.preventDefault(); });
    }
    return menu;
  }

  function sync(select) {
    var btn = select._cbBtn;
    if (!btn) return;
    var opt = select.options[select.selectedIndex];
    btn.firstChild.textContent = opt ? opt.text.trim() : '';
    btn.classList.toggle('is-placeholder', !opt || opt.value === '');
    btn.disabled = select.disabled;
  }

  function setActive(i) {
    if (active > -1 && items[active]) items[active].el.classList.remove('is-active');
    active = i;
    if (i > -1 && items[i]) {
      items[i].el.classList.add('is-active');
      items[i].el.scrollIntoView({ block: 'nearest' });
    }
  }

  function move(dir) {
    var i = active;
    for (var n = 0; n < items.length; n++) {
      i += dir;
      if (i < 0) i = items.length - 1;
      if (i >= items.length) i = 0;
      if (!items[i].disabled) { setActive(i); return; }
    }
  }

  function close() {
    if (!menu || !current) return;
    var btn = current._cbBtn;
    menu.classList.remove('show');
    btn.classList.remove('is-open');
    btn.setAttribute('aria-expanded', 'false');
    current = null; items = []; active = -1;
  }

  function choose(select, index) {
    var btn = select._cbBtn;
    var changed = select.selectedIndex !== index;
    select.selectedIndex = index;
    close();
    sync(select);
    btn.focus();
    if (changed) {
      select.dispatchEvent(new Event('input', { bubbles: true }));
      select.dispatchEvent(new Event('change', { bubbles: true }));
    }
  }

  function addItem(select, o, groupDisabled) {
    var el = document.createElement('div');
    var disabled = o.disabled || groupDisabled;
    el.className = 'cb-select-opt' + (o.selected ? ' is-selected' : '') + (disabled ? ' is-disabled' : '');
    el.setAttribute('role', 'option');
    var label = document.createElement('span');
    label.textContent = o.text.trim() || '\u00A0';
    el.appendChild(label);
    var idx = items.length;
    items.push({ el: el, index: o.index, disabled: disabled });
    if (!disabled) {
      el.addEventListener('click', function () { choose(select, o.index); });
      el.addEventListener('mouseenter', function () { setActive(idx); });
    }
    menu.appendChild(el);
  }

  function open(select) {
    if (select.disabled) return;
    if (current === select) { close(); return; }
    close();
    sync(select);

    var m = getMenu(), btn = select._cbBtn;
    m.innerHTML = '';
    items = [];
    Array.prototype.forEach.call(select.children, function (node) {
      if (node.tagName === 'OPTGROUP') {
        var g = document.createElement('div');
        g.className = 'cb-select-group';
        g.textContent = node.label;
        m.appendChild(g);
        Array.prototype.forEach.call(node.children, function (o) { addItem(select, o, node.disabled); });
      } else if (node.tagName === 'OPTION') {
        addItem(select, node, false);
      }
    });

    current = select;
    btn.classList.add('is-open');
    btn.setAttribute('aria-expanded', 'true');

    var r = btn.getBoundingClientRect();
    var below = window.innerHeight - r.bottom, above = r.top;
    m.style.minWidth = r.width + 'px';
    m.style.maxHeight = Math.max(120, Math.min(260, Math.max(above, below) - 16)) + 'px';
    m.classList.add('show');

    var mh = m.offsetHeight, mw = m.offsetWidth;
    var top = (below < mh + 12 && above > below) ? r.top - mh - 6 : r.bottom + 6;
    m.style.top = top + 'px';
    m.style.left = Math.max(8, Math.min(r.left, window.innerWidth - mw - 8)) + 'px';

    var sel = -1;
    items.forEach(function (it, i) { if (it.index === select.selectedIndex) sel = i; });
    if (sel < 0) items.some(function (it, i) { if (!it.disabled) { sel = i; return true; } });
    setActive(sel);
  }

  function onKey(e, select) {
    var k = e.key;
    if (current !== select) {
      if (k === 'ArrowDown' || k === 'ArrowUp' || k === 'Enter' || k === ' ') { e.preventDefault(); open(select); }
      return;
    }
    if (k === 'Escape') { e.preventDefault(); close(); }
    else if (k === 'ArrowDown') { e.preventDefault(); move(1); }
    else if (k === 'ArrowUp') { e.preventDefault(); move(-1); }
    else if (k === 'Enter' || k === ' ') { e.preventDefault(); if (active > -1) choose(select, items[active].index); }
    else if (k === 'Tab') { close(); }
  }

  function enhance(select) {
    if (select._cbBtn || select.closest('.dataTables_length')) return;

    var wrap = document.createElement('div');
    wrap.className = 'cb-select' + (/\bform-(select|control)\b/.test(select.className) ? '' : ' cb-select--auto');

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'cb-select__btn ' + select.className;   // mewarisi tinggi/ukuran dari class aslinya
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    btn.appendChild(document.createElement('span')).className = 'cb-select__label';

    select.parentNode.insertBefore(wrap, select);
    wrap.appendChild(btn);
    wrap.appendChild(select);
    select.classList.add('cb-select__native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
    select._cbBtn = btn;

    btn.addEventListener('click', function () { open(select); });
    btn.addEventListener('keydown', function (e) { onKey(e, select); });
    btn.addEventListener('mouseenter', function () { sync(select); });
    select.addEventListener('change', function () { sync(select); });
    select.addEventListener('focus', function () { btn.focus(); });   // mis. saat validasi "required"
    if (select.form) select.form.addEventListener('reset', function () { setTimeout(function () { sync(select); }, 0); });

    new MutationObserver(function () { sync(select); })
    .observe(select, { childList: true, subtree: true, attributes: true, attributeFilter: ['disabled', 'selected'] });

    if (select.id && window.CSS && CSS.escape) {
      Array.prototype.forEach.call(document.querySelectorAll('label[for="' + CSS.escape(select.id) + '"]'), function (l) {
        l.addEventListener('click', function (e) { e.preventDefault(); btn.focus(); });
      });
    }
    sync(select);
  }

  function scan(root) {
    if (root.nodeType !== 1 && root.nodeType !== 9) return;
    if (root.matches && root.matches(SELECTOR)) enhance(root);
    if (root.querySelectorAll) Array.prototype.forEach.call(root.querySelectorAll(SELECTOR), enhance);
  }

  function init() {
    scan(document);
    // select yang muncul belakangan (modal, hasil AJAX, baris baru) otomatis ikut
    new MutationObserver(function (list) {
      list.forEach(function (m) { Array.prototype.forEach.call(m.addedNodes, scan); });
    }).observe(document.body, { childList: true, subtree: true });
  }

  document.addEventListener('click', function (e) {
    if (!current) return;
    if (menu.contains(e.target) || current._cbBtn.contains(e.target)) return;
    close();
  });
  window.addEventListener('resize', close);
  window.addEventListener('scroll', function (e) {
    if (menu && e.target && menu.contains(e.target)) return;
    close();
  }, true);

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();