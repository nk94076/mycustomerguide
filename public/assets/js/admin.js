(function () {
  'use strict';
  var form = document.getElementById('edit-form');
  if (!form) return;

  var $ = function (id) { return document.getElementById(id); };
  var content = $('f-content');

  // Show review fields only for reviews
  $('f-type').addEventListener('change', function () { form.dataset.type = this.value; });

  // Auto slug from title (until the slug is edited by hand)
  var slug = $('f-slug'), title = $('f-title');
  var slugTouched = slug.value.trim() !== '';
  var slugify = function (s) {
    return s.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9ऀ-ॿ]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 180);
  };
  slug.addEventListener('input', function () { slugTouched = true; serp(); });
  title.addEventListener('input', function () { if (!slugTouched) slug.value = slugify(title.value); serp(); });

  // Rating stars preview
  var rating = $('f-rating'), out = $('f-rating-out');
  var drawStars = function () {
    var r = parseFloat(rating.value);
    if (isNaN(r)) { out.textContent = ''; return; }
    var full = Math.round(r);
    out.textContent = '★★★★★'.slice(0, full) + '☆☆☆☆☆'.slice(0, 5 - full);
  };
  rating.addEventListener('input', drawStars); drawStars();

  // SEO preview + counters
  var mt = $('f-mt'), md = $('f-md'), excerpt = form.querySelector('[name=excerpt]');
  function serp() {
    var t = mt.value || title.value || 'Post title';
    var d = md.value || excerpt.value || 'Your summary will show here in Google results.';
    $('serp-title').textContent = t.length > 60 ? t.slice(0, 58) + '…' : t;
    $('serp-desc').textContent = d.length > 160 ? d.slice(0, 157) + '…' : d;
    $('serp-slug').textContent = slug.value || slugify(title.value);
    $('mt-count').textContent = '(' + (mt.value.length) + '/60)';
    $('md-count').textContent = '(' + (md.value.length) + '/160)';
  }
  [mt, md, excerpt].forEach(function (el) { el.addEventListener('input', serp); });
  serp();

  // Editor helpers
  function insert(before, after, placeholder) {
    var s = content.selectionStart, e = content.selectionEnd;
    var sel = content.value.slice(s, e) || placeholder || '';
    content.setRangeText(before + sel + (after || ''), s, e, 'end');
    content.focus();
  }
  $('ed-toolbar').addEventListener('click', function (ev) {
    var b = ev.target.closest('button');
    if (!b) return;
    var wrap = b.dataset.wrap, act = b.dataset.act;
    if (wrap) {
      var block = /^h\d|blockquote$/.test(wrap);
      insert((block ? '\n' : '') + '<' + wrap + '>', '</' + wrap + '>' + (block ? '\n' : ''), wrap === 'h2' ? 'Heading' : 'text');
    } else if (act === 'link') {
      var url = prompt('Link URL (https://…)');
      if (url) insert('<a href="' + url.replace(/"/g, '&quot;') + '">', '</a>', 'link text');
    } else if (act === 'internal') {
      openLinkModal();
    } else if (act === 'ul' || act === 'ol') {
      var s = content.selectionStart, e = content.selectionEnd;
      var items = (content.value.slice(s, e) || 'Item one\nItem two').split(/\n/).filter(Boolean)
        .map(function (l) { return '  <li>' + l.trim() + '</li>'; }).join('\n');
      content.setRangeText('\n<' + act + '>\n' + items + '\n</' + act + '>\n', s, e, 'end'); content.focus();
    } else if (act === 'tip') {
      insert('\n<div class="tip"><strong>Tip:</strong> ', '</div>\n', 'your tip here');
    } else if (act === 'table') {
      insert('\n<table>\n  <thead><tr><th>Feature</th><th>Product A</th><th>Product B</th></tr></thead>\n  <tbody>\n    <tr><td>Price</td><td>₹</td><td>₹</td></tr>\n    <tr><td>Rating</td><td>4.5</td><td>4.2</td></tr>\n  </tbody>\n</table>\n', '');
    } else if (act === 'image') {
      $('ed-file').click();
    } else if (act === 'p') {
      if (!confirm('Wrap plain-text paragraphs (separated by empty lines) in <p> tags?')) return;
      content.value = content.value.split(/\n\s*\n/).map(function (blk) {
        var t = blk.trim();
        return !t || /^<(h\d|p|ul|ol|div|table|blockquote|figure|img)/i.test(t) ? t : '<p>' + t.replace(/\n/g, '<br>') + '</p>';
      }).join('\n\n');
    }
  });

  // Inline image upload
  $('ed-file').addEventListener('change', function () {
    var f = this.files[0];
    if (!f) return;
    var fd = new FormData();
    fd.append('file', f);
    fd.append('_csrf', window.CSRF);
    var pos = content.selectionStart;
    var marker = '[uploading ' + f.name + '…]';
    content.setRangeText(marker, pos, content.selectionEnd, 'end');
    fetch('/admin/?a=upload', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        var alt = (prompt('Describe the image (alt text, good for SEO):') || '').replace(/"/g, '&quot;');
        content.value = content.value.replace(marker, j.url ? '<img src="' + j.url + '" alt="' + alt + '" loading="lazy">' : '');
        if (j.error) alert(j.error);
      })
      .catch(function () { content.value = content.value.replace(marker, ''); alert('Upload failed'); });
    this.value = '';
  });

  // Internal link picker
  var modal = $('link-modal'), lq = $('link-q'), lres = $('link-results'), savedSel = [0, 0], timer;
  function openLinkModal() {
    savedSel = [content.selectionStart, content.selectionEnd];
    var sel = content.value.slice(savedSel[0], savedSel[1]);
    modal.hidden = false; lq.value = sel; lq.focus(); searchLinks();
  }
  function searchLinks() {
    fetch('/admin/?a=link_search&q=' + encodeURIComponent(lq.value), { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (list) {
        lres.innerHTML = '';
        if (!list.length) { lres.innerHTML = '<p class="a-sub">No published posts found.</p>'; return; }
        list.forEach(function (it) {
          var b = document.createElement('button'); b.type = 'button';
          var t = document.createElement('span'); t.textContent = it.title;
          var k = document.createElement('small'); k.textContent = it.type;
          b.appendChild(t); b.appendChild(k);
          b.addEventListener('click', function () {
            var text = content.value.slice(savedSel[0], savedSel[1]) || it.title;
            content.setRangeText('<a href="' + it.url + '">' + text + '</a>', savedSel[0], savedSel[1], 'end');
            modal.hidden = true; content.focus(); countLinks();
          });
          lres.appendChild(b);
        });
      });
  }
  lq.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(searchLinks, 250); });
  $('link-close').addEventListener('click', function () { modal.hidden = true; });
  modal.addEventListener('click', function (e) { if (e.target === modal) modal.hidden = true; });

  // Internal link counter (aim for 3–5 per post)
  function countLinks() {
    var n = (content.value.match(/<a\s[^>]*href="\/(?!\/)[^"]*"/gi) || []).length;
    $('link-count').textContent = 'Internal links in this post: ' + n + (n < 3 ? '  — tip: add 3–5 links to related reviews/guides' : ' ✓');
  }
  content.addEventListener('input', countLinks); countLinks();

  // Write / preview toggle
  var preview = $('f-preview');
  document.querySelectorAll('.a-mode button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.a-mode button').forEach(function (x) { x.classList.remove('on'); });
      btn.classList.add('on');
      var isPrev = btn.dataset.mode === 'preview';
      if (isPrev) preview.innerHTML = content.value;
      preview.hidden = !isPrev;
      content.hidden = isPrev;
      $('ed-toolbar').style.display = isPrev ? 'none' : '';
    });
  });

  // Warn before leaving with unsaved changes
  var dirty = false;
  form.addEventListener('input', function () { dirty = true; });
  form.addEventListener('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  // Ctrl/Cmd + S to save
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); dirty = false; form.requestSubmit(); }
  });
})();
