/* Search suggestions, the fit check on product pages and "Your laptop".
   Answers come from inc/model-check.php. The model is kept in this browser. */
(function (w, d) {
    'use strict';
    var cfg = w.nssModel;
    if (!cfg || !cfg.api || !w.fetch) return;
    var KEY = 'nss_laptop', cache = {};

    /* ---------- helpers ---------- */
    function saved() { try { var m = JSON.parse(w.localStorage.getItem(KEY) || '""'); return typeof m === 'string' ? m : ''; } catch (e) { return ''; } }
    function el(tag, cls, text) {
        var n = d.createElement(tag);
        if (cls) n.className = cls;
        if (text != null) n.textContent = text;
        return n;
    }
    function wa(text) { return cfg.wa + '?text=' + encodeURIComponent(text); }
    function results(model, part) { return cfg.home + '?post_type=product&nss_part=' + encodeURIComponent(part || '') + '&s=' + encodeURIComponent(model); }
    function ask(q, part, id) {
        var url = cfg.api + (cfg.api.indexOf('?') < 0 ? '?' : '&') + 'q=' + encodeURIComponent(q) + (part ? '&part=' + encodeURIComponent(part) : '') + (id ? '&id=' + id : '');
        if (!cache[url]) {
            cache[url] = w.fetch(url).then(function (r) {
                if (!r.ok) throw new Error(r.status);
                return r.json();
            });
            cache[url].catch(function () { delete cache[url]; });
        }
        return cache[url];
    }
    function track(name, params) { if (w.gtag) w.gtag('event', name, params); }

    /* ---------- your laptop ---------- */
    var bar = d.getElementById('nss-mybar');
    function remember(model) {
        try { if (model) w.localStorage.setItem(KEY, JSON.stringify(model)); else w.localStorage.removeItem(KEY); } catch (e) {}
        if (bar) {
            bar.hidden = !model;
            bar.querySelector('strong').textContent = model;
            bar.querySelector('a').href = results(model);
        }
        personalise(model);
        marks(model);
    }
    /* WhatsApp messages that end with "My laptop model is: " get the model. */
    function personalise(model) {
        d.querySelectorAll('a[href*="wa.me/"]').forEach(function (a) {
            var base = a.getAttribute('data-nss-wa') || a.getAttribute('href'), text;
            try { text = new URL(base).searchParams.get('text') || ''; } catch (e) { return; }
            if (!/model(?: number)? is:\s*$/i.test(text)) return;
            a.setAttribute('data-nss-wa', base);
            a.setAttribute('href', model ? base.split('?')[0] + '?text=' + encodeURIComponent(text.replace(/\s*$/, ' ') + model) : base);
        });
    }
    /* Labels on product cards in the shop, categories and homepage. */
    function marks(model) {
        d.querySelectorAll('.nss-fitpill').forEach(function (n) { n.remove(); });
        var cards = d.querySelectorAll('.nss-pcard, .nss-home:not(.nss-results) .nss-hcard');
        if (!model || !cards.length) return;
        ask(model).then(function (r) {
            if (saved() !== model) return;
            var by = {};
            r.fits.forEach(function (x) { by[new URL(x.url).pathname] = x.status; });
            cards.forEach(function (c) {
                var a = c.querySelector('h2 a, h3 a'), s = a && by[a.pathname];
                var media = s && c.querySelector('.nss-pcard__media, .nss-hcard__media');
                if (media) media.appendChild(el('span', 'nss-fitpill nss-fitpill--' + s, s === 'listed' ? 'Listed for your laptop' : 'Confirm for your laptop'));
            });
        }).catch(function () {});
    }
    d.addEventListener('click', function (e) {
        var t = e.target.closest ? e.target : null;
        if (!t) return;
        if (t.closest('[data-nss-forget]')) { remember(''); return; }
        var r = t.closest('[data-nss-remember]');
        if (r) { remember(r.getAttribute('data-nss-remember')); r.hidden = true; }
    });
    d.querySelectorAll('[data-nss-remember]').forEach(function (b) { b.hidden = b.getAttribute('data-nss-remember') === saved(); });

    /* ---------- suggestions while typing ---------- */
    var count = 0;
    function suggest(input, anchor, part) {
        var id = 'nss-suggest-' + (++count), box = el('div', 'nss-suggest'), at = -1, timer, turn = 0;
        box.id = id;
        box.hidden = true;
        box.setAttribute('role', 'listbox');
        box.setAttribute('aria-label', 'Matching parts');
        anchor.appendChild(box);
        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-controls', id);

        function options() { return box.querySelectorAll('[role="option"]'); }
        function show(on) {
            box.hidden = !on;
            input.setAttribute('aria-expanded', on ? 'true' : 'false');
            if (!on) pick(-1);
        }
        function pick(i) {
            var o = options();
            at = i;
            o.forEach(function (n, k) { n.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
            if (i >= 0) { input.setAttribute('aria-activedescendant', o[i].id); o[i].scrollIntoView({ block: 'nearest' }); }
            else input.removeAttribute('aria-activedescendant');
        }
        function option(parent, href, cls) {
            var a = el('a', cls);
            a.href = href;
            a.id = id + '-' + options().length;
            a.tabIndex = -1;
            a.setAttribute('role', 'option');
            a.setAttribute('aria-selected', 'false');
            parent.appendChild(a);
            return a;
        }
        function group(title, rows) {
            if (!rows.length) return;
            var g = el('div', 'nss-suggest__group');
            g.setAttribute('role', 'group');
            g.setAttribute('aria-label', title);
            g.appendChild(el('p', 'nss-suggest__h', title));
            box.appendChild(g);
            rows.forEach(function (x) {
                var a = option(g, x.url, 'nss-suggest__row'), t = el('span', 'nss-suggest__t'), img;
                if (x.image) {
                    img = el('img');
                    img.src = x.image; img.alt = ''; img.width = 44; img.height = 44;
                    a.appendChild(img);
                }
                t.appendChild(el('span', '', x.title));
                if (x.text) t.appendChild(el('small', 'is-' + x.status, x.text));
                a.appendChild(t);
                var p = el('span', 'nss-suggest__p');
                p.appendChild(el('b', '', x.price));
                if (!x.stock) p.appendChild(el('small', '', 'Out of stock'));
                a.appendChild(p);
            });
        }
        function foot(href, text, cls) {
            var a = option(box, href, 'nss-suggest__foot' + (cls ? ' ' + cls : ''));
            a.textContent = text;
            if (cls) { a.target = '_blank'; a.rel = 'noopener'; }
        }
        function draw(q, r) {
            var slug = part ? part() : '', need = cfg.parts[slug] || 'a part';
            box.textContent = '';
            var sure = r.fits.filter(function (x) { return x.status === 'listed'; });
            var close = r.fits.filter(function (x) { return x.status !== 'listed'; });
            group('Listed for ' + r.model, sure.slice(0, 5));
            group('Confirm before you order', close.slice(0, sure.length ? 2 : 5));
            group(r.fits.length ? 'Other parts' : 'Products', r.other.slice(0, r.fits.length ? 2 : 5));
            group('Repair prices', r.repairs);
            if (!options().length) box.appendChild(el('p', 'nss-suggest__none', 'Nothing listed for \u201c' + q + '\u201d. We source parts for most laptops, so ask us.'));
            foot(wa('Hi NSS, I need ' + need + ' for ' + q + '. Which one fits, and what is the price?'), 'Ask on WhatsApp about ' + q, 'is-wa');
            if (r.fits.length || r.other.length) foot(results(q, slug), 'See all results');
            show(true);
        }
        function start() {
            var m = saved();
            if (!m) { show(false); return; }
            box.textContent = '';
            box.appendChild(el('p', 'nss-suggest__h', 'Your laptop'));
            foot(results(m, part ? part() : ''), 'Parts for ' + m);
            show(true);
        }
        function run() {
            var q = input.value.trim(), mine = ++turn;
            clearTimeout(timer);
            if (q.length < 2) { if (d.activeElement === input && !q) start(); else show(false); return; }
            timer = setTimeout(function () {
                ask(q, part ? part() : '').then(function (r) {
                    if (mine === turn && d.activeElement === input) draw(q, r);
                }).catch(function () { show(false); });
            }, 220);
        }
        input.addEventListener('input', run);
        input.addEventListener('focus', run);
        input.addEventListener('keydown', function (e) {
            var n = options().length;
            if (e.key === 'Escape' && !box.hidden) { e.preventDefault(); e.stopPropagation(); turn++; clearTimeout(timer); show(false); return; }
            if (box.hidden || !n) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); pick(at + 1 >= n ? 0 : at + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); pick(at <= 0 ? n - 1 : at - 1); }
            else if (e.key === 'Enter' && at >= 0) { e.preventDefault(); options()[at].click(); }
        });
        /* Keep the focus in the field while a suggestion is pressed. */
        box.addEventListener('mousedown', function (e) { e.preventDefault(); });
        input.addEventListener('blur', function () { turn++; clearTimeout(timer); show(false); });
    }
    var head = d.getElementById('nss-search-input'), model = d.getElementById('nss-finder-model'), sel = d.getElementById('nss-finder-part');
    if (head) suggest(head, head.closest('form'));
    if (model) suggest(model, model.closest('.nss-finder__fields'), function () { return sel ? sel.value : ''; });
    if (model && !model.value && saved()) { model.value = saved(); model.dispatchEvent(new Event('input')); }

    /* ---------- fit check on product pages ---------- */
    var fit = d.getElementById('nss-fitbox');
    if (fit) {
        var form = fit.querySelector('form'), field = fit.querySelector('input[name="s"]'), out = fit.querySelector('.nss-fit__result');
        var btn = form.querySelector('button'), link = fit.querySelector('.nss-fit__wa'), label = link.querySelector('span'), run = 0;
        var show = function (state, title, text, instead) {
            out.className = 'nss-fit__result is-' + state;
            out.textContent = '';
            out.appendChild(el('strong', '', title));
            if (text) out.appendChild(el('p', '', text));
            if (instead && instead.length) {
                out.appendChild(el('p', '', 'For your model, see:'));
                var ul = el('ul');
                instead.forEach(function (x) {
                    var li = el('li'), a = el('a', '', x.title);
                    a.href = x.url;
                    li.appendChild(a);
                    li.appendChild(d.createTextNode(' ' + x.price));
                    ul.appendChild(li);
                });
                out.appendChild(ul);
            }
            out.hidden = false;
        };
        var check = function (typed) {
            var q = field.value.trim(), mine = ++run;
            if (!q) { field.focus(); return; }
            btn.disabled = true;
            ask(q, '', fit.getAttribute('data-product')).then(function (r) {
                if (mine !== run) return;
                var c = r.check || {}, isPart = /^Matches part number/.test(c.text || '');
                if (c.status === 'listed') show('listed', c.text, isPart ? 'Compare it with the label on your old part.' : 'If you can read the number on your old part, compare that too.');
                else if (c.status === 'check') show('check', 'Confirm before you order', c.text, r.instead);
                else show('ask', 'We can\u2019t confirm this from the listing', 'It does not name ' + q + '. Ask a technician before you order.', r.instead);
                label.textContent = c.status === 'listed' ? 'Still unsure? Ask on WhatsApp' : 'Confirm the fit on WhatsApp';
                fit.classList.toggle('needs-wa', c.status !== 'listed');
                if (typed) {
                    if (!isPart && /\d/.test(q)) remember(q);
                    track('model_check', { check_result: c.status || 'not_listed', product_id: fit.getAttribute('data-product') });
                }
                link.href = wa('Hi NSS, please confirm this part fits my laptop: ' + fit.getAttribute('data-name') + '. My model number is: ' + q);
            }).catch(function () {
                if (mine !== run) return;
                show('ask', 'The check did not load', 'Send us your model on WhatsApp and we check it for you.');
                link.href = wa('Hi NSS, please confirm this part fits my laptop: ' + fit.getAttribute('data-name') + '. My model number is: ' + q);
            }).then(function () { if (mine === run) btn.disabled = false; });
        };
        form.addEventListener('submit', function (e) { e.preventDefault(); check(true); });
        field.addEventListener('input', function () { run++; btn.disabled = false; out.hidden = true; });
        if (saved()) { field.value = saved(); check(false); }
    }

    /* ---------- request form on an empty results page ---------- */
    var req = d.getElementById('nss-request'), issue = req && req.querySelector('[name="input_8"]');
    if (issue && !issue.value) issue.value = req.getAttribute('data-need');

    if (saved()) { personalise(saved()); marks(saved()); }
})(window, document);
