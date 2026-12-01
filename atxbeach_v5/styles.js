/* ATX Beach v5 — BETA ONLY: style picker for the four brand-kit styles.
   Sets <html data-style="a|b|c|d"> (none = original look) and remembers the
   choice across pages. ?style=a in the URL also works, for sharing a link. */
(function () {
  var STYLES = [
    { id: '',  label: 'Orig', name: 'Original' },
    { id: 'a', label: 'A',    name: 'A · Deep Water' },
    { id: 'b', label: 'B',    name: 'B · White Sand' },
    { id: 'c', label: 'C',    name: 'C · Seafoam' },
    { id: 'd', label: 'D',    name: 'D · Night Court' }
  ];
  var KEY = 'atxb-style', root = document.documentElement;
  function valid(v) { return STYLES.some(function (s) { return s.id === v; }); }
  function stored() { try { return localStorage.getItem(KEY) || ''; } catch (e) { return ''; } }
  function apply(v) {
    if (v) root.setAttribute('data-style', v); else root.removeAttribute('data-style');
    try { localStorage.setItem(KEY, v); } catch (e) {}
  }
  var q = (new URLSearchParams(location.search).get('style') || '').toLowerCase();
  if (q === 'orig' || q === 'original') q = '';
  var hasQ = new URLSearchParams(location.search).has('style');
  var current = hasQ && valid(q) ? q : (valid(stored()) ? stored() : '');
  apply(current);

  function build() {
    var bar = document.createElement('div');
    bar.className = 'stylebar'; bar.setAttribute('role', 'group'); bar.setAttribute('aria-label', 'Preview style');
    var name = document.createElement('span'); name.className = 'stylebar__name'; bar.appendChild(name);
    function refresh() {
      STYLES.forEach(function (s, i) {
        var on = s.id === current; bar.children[i + 1].setAttribute('aria-pressed', on ? 'true' : 'false');
        if (on) name.textContent = 'Style: ' + s.name;
      });
    }
    STYLES.forEach(function (s) {
      var b = document.createElement('button'); b.type = 'button'; b.textContent = s.label; b.title = s.name;
      b.addEventListener('click', function () { current = s.id; apply(current); refresh(); });
      bar.appendChild(b);
    });
    refresh(); document.body.appendChild(bar);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', build); else build();
})();
