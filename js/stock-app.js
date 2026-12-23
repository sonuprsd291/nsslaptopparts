/* Stock app at /stock/ (see inc/stock-app.php). */
(function () {
    'use strict';
    var cfg = window.nssStock;
    var $ = function (id) { return document.getElementById(id); };
    var LOW = 2;
    var state = { parts: [], cats: [], show: 'all', open: null, blob: null, key: '', was: null, dirty: false };

    function el(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text !== undefined) n.textContent = text;
        return n;
    }
    function rupees(n) {
        return n === null ? 'No price' : '₹' + n.toLocaleString('en-IN', { maximumFractionDigits: 2 });
    }

    /* ---------- talking to the shop ---------- */
    function call(path, body, again) {
        var opt = { credentials: 'same-origin', headers: { 'X-WP-Nonce': cfg.nonce } };
        if (body) { opt.method = 'POST'; opt.body = body; }
        return fetch(cfg.api + path, opt).catch(function () {
            throw { message: 'No internet connection. Nothing was saved.' };
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (data) {
                if (r.ok) return data;
                /* The page was open for a day: get a new pass and try once more. */
                if (data.code === 'rest_cookie_invalid_nonce' && !again) {
                    return fetch(cfg.renew, { credentials: 'same-origin' }).then(function (x) { return x.text(); }).then(function (nonce) {
                        if (!/^[a-f0-9]{10}$/.test(nonce)) throw signIn();
                        cfg.nonce = nonce;
                        return call(path, body, true);
                    });
                }
                if (r.status === 401 || r.status === 403) throw signIn();
                throw { message: data.code === 'nss_stock' ? data.message : 'Something went wrong. Try again.', field: data.data && data.data.field, status: r.status };
            });
        });
    }
    function signIn() { return { message: 'You are signed out.', login: true }; }

    var toastTimer;
    function toast(text, action, run) {
        var t = $('toast');
        /* An open sheet covers the page, so the message goes inside it. */
        ($('sheet').open ? $('sheet') : document.body).appendChild(t);
        t.textContent = '';
        t.appendChild(el('span', '', text));
        if (action) {
            var b = el('button', '', action);
            b.type = 'button';
            b.addEventListener('click', function () { t.hidden = true; run(); });
            t.appendChild(b);
        }
        t.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { t.hidden = true; }, action ? 7000 : 3500);
    }
    function failed(e) {
        if (e.login) toast(e.message, 'Sign in', function () { window.open(cfg.login, '_blank'); });
        else toast(e.message || 'Something went wrong. Try again.');
    }

    /* ---------- the list ---------- */
    var filters = [
        ['all', 'All', function () { return true; }],
        ['low', 'Running low', function (p) { return p.counted && p.qty > 0 && p.qty <= LOW; }],
        ['out', 'Out of stock', function (p) { return !p.inStock; }],
        ['uncounted', 'Not counted', function (p) { return !p.counted; }],
        ['hidden', 'Hidden', function (p) { return !p.live; }]
    ];
    function squash(s) { return s.toLowerCase().replace(/[-\s]+/g, ''); }
    function matches(p, words) {
        var cat = state.cats.filter(function (c) { return c.slug === p.category; })[0];
        var hay = squash([p.name, p.sku, p.fits, cat ? cat.name : ''].join(' '));
        return words.every(function (w) { return hay.indexOf(squash(w)) > -1; });
    }

    function draw() {
        var chips = $('chips');
        chips.textContent = '';
        filters.forEach(function (f) {
            var n = state.parts.filter(f[2]).length;
            if (!n && f[0] !== 'all' && f[0] !== state.show) return;
            var b = el('button', 'chip', f[1] + ' ');
            b.type = 'button';
            b.appendChild(el('b', '', String(n)));
            b.setAttribute('aria-pressed', String(state.show === f[0]));
            b.addEventListener('click', function () { state.show = f[0]; draw(); window.scrollTo(0, 0); });
            chips.appendChild(b);
        });

        var typed = $('q').value.trim();
        var words = typed.split(/\s+/).filter(Boolean);
        var test = filters.filter(function (f) { return f[0] === state.show; })[0][2];
        var rows = state.parts.filter(function (p) { return test(p) && matches(p, words); });
        var list = $('list');
        list.textContent = '';
        list.removeAttribute('aria-busy');
        rows.forEach(function (p) { list.appendChild(row(p)); });
        $('count').textContent = typed && rows.length ? rows.length + (rows.length === 1 ? ' part' : ' parts') + ' found' : '';

        var empty = $('empty');
        empty.hidden = rows.length > 0;
        empty.textContent = '';
        if (!rows.length) {
            empty.appendChild(el('p', '', typed ? 'No part matches "' + typed + '".' : 'Nothing here.'));
            if (typed) {
                var b = el('button', 'btn', 'Add it as a new part');
                b.type = 'button';
                b.addEventListener('click', function () { openNew(typed); });
                empty.appendChild(b);
            }
        }
    }

    function thumb(p) {
        var box = el('span', 'thumb');
        if (p.photo) {
            var img = el('img');
            img.src = p.photo; img.alt = ''; img.loading = 'lazy'; img.width = 60; img.height = 60;
            box.appendChild(img);
        }
        return box;
    }

    function row(p) {
        var li = el('li', 'row');
        li.dataset.id = p.id;
        var open = el('button', 'row-open');
        open.type = 'button';
        open.appendChild(thumb(p));
        var text = el('span', 'row-text');
        text.appendChild(el('span', 'row-name', p.name));
        var meta = el('span', 'row-meta');
        meta.appendChild(el('b', '', rupees(p.price)));
        if (!p.live) meta.appendChild(el('span', 'tag', 'Hidden'));
        if (!p.inStock) meta.appendChild(el('span', 'tag tag-out', 'Out of stock'));
        else if (p.counted && p.qty <= LOW) meta.appendChild(el('span', 'tag tag-low', 'Running low'));
        text.appendChild(meta);
        open.appendChild(text);
        open.addEventListener('click', function () { openPart(p.id); });
        li.appendChild(open);

        if (p.counted) {
            var s = el('div', 'stepper');
            [['−', -1, 'One less'], null, ['+', 1, 'One more']].forEach(function (x) {
                if (!x) { s.appendChild(el('output', '', String(p.qty))); return; }
                var b = el('button', 'step', x[0]);
                b.type = 'button';
                b.setAttribute('aria-label', x[2] + ': ' + p.name);
                b.disabled = x[1] < 0 && p.qty < 1;
                b.addEventListener('click', function () { step(p, x[1]); });
                s.appendChild(b);
            });
            li.appendChild(s);
        } else {
            var sw = el('input', 'switch');
            sw.type = 'checkbox';
            sw.setAttribute('role', 'switch');
            sw.checked = p.inStock;
            sw.setAttribute('aria-label', 'In stock: ' + p.name);
            sw.addEventListener('change', function () { setIn(p, sw.checked, true); });
            var lab = el('label', 'row-switch');
            lab.appendChild(sw);
            var cap = el('span', '', p.inStock ? 'In stock' : 'Out');
            cap.setAttribute('aria-hidden', 'true');
            lab.appendChild(cap);
            li.appendChild(lab);
        }
        return li;
    }

    /* Redraw one line in place, so the list does not jump under the thumb. */
    function replace(p, focus) {
        state.parts = state.parts.map(function (x) { return x.id === p.id ? p : x; });
        var old = document.querySelector('.row[data-id="' + p.id + '"]');
        if (!old) return;
        var fresh = row(p);
        old.replaceWith(fresh);
        if (focus) { var b = fresh.querySelector(focus); if (b) b.focus({ preventScroll: true }); }
    }
    function find(id) { return state.parts.filter(function (x) { return x.id === id; })[0]; }

    /* Quick taps are added up and sent once. */
    var waiting = {};
    function step(p, by) {
        var w = waiting[p.id] || (waiting[p.id] = { by: 0, before: p });
        var now = find(p.id);
        var next = Object.assign({}, now, { qty: Math.max(0, now.qty + by) });
        next.inStock = next.qty > 0;
        w.by += next.qty - now.qty;
        replace(next, by < 0 && next.qty > 0 ? '.step:first-child' : '.step:last-child');
        clearTimeout(w.timer);
        w.timer = setTimeout(function () {
            delete waiting[p.id];
            if (!w.by) return;
            var body = new FormData();
            body.append('by', w.by);
            call('/' + p.id + '/step', body).then(function (saved) {
                var more = waiting[p.id];
                if (more) { saved.qty = Math.max(0, saved.qty + more.by); saved.inStock = saved.qty > 0; }
                replace(saved);
                if (!more) toast(saved.qty + ' in stock. Saved.');
            }).catch(function (e) {
                var stuck = waiting[p.id];
                if (stuck) { clearTimeout(stuck.timer); delete waiting[p.id]; }
                replace(w.before);
                failed(e);
            });
        }, 700);
    }
    window.addEventListener('beforeunload', function (e) {
        if (Object.keys(waiting).length || ($('sheet').open && state.dirty)) e.preventDefault();
    });

    function setIn(p, on, undo) {
        var body = new FormData();
        body.append('in_stock', on ? '1' : '0');
        call('/' + p.id, body).then(function (saved) {
            replace(saved, '.switch');
            toast(on ? 'In stock. Saved.' : 'Out of stock. Saved.', undo ? 'Undo' : '', function () { setIn(saved, !on, false); });
        }).catch(function (e) { replace(p); failed(e); });
    }

    function load() {
        return call('').then(function (data) {
            state.parts = data.parts;
            state.cats = data.categories;
            var sel = $('category');
            sel.textContent = '';
            sel.appendChild(new Option('Choose', ''));
            var groups = {};
            state.cats.forEach(function (c) {
                if (!groups[c.group]) { groups[c.group] = el('optgroup'); groups[c.group].label = c.group; sel.appendChild(groups[c.group]); }
                groups[c.group].appendChild(new Option(c.name, c.slug));
            });
            draw();
        }).catch(function (e) {
            $('list').textContent = '';
            $('list').removeAttribute('aria-busy');
            var box = $('empty');
            box.hidden = false;
            box.textContent = '';
            box.appendChild(el('p', '', e.login ? 'You are signed out.' : 'The stock could not be loaded.'));
            var b = el('button', 'btn', e.login ? 'Sign in' : 'Try again');
            b.type = 'button';
            b.addEventListener('click', function () { if (e.login) location.reload(); else load(); });
            box.appendChild(b);
        });
    }

    /* ---------- the form ---------- */
    var texts = ['name', 'category', 'price', 'mrp', 'qty', 'fits', 'description', 'sku', 'barcode'];

    function fill(p) {
        state.was = {};
        texts.forEach(function (k) {
            var v = p[k] === null || p[k] === undefined ? '' : String(p[k]);
            $(k).value = v;
            state.was[k] = $(k).value;
        });
        $('in_stock').checked = p.inStock;
        $('live').checked = p.live;
        state.was.in_stock = p.inStock;
        state.was.live = p.live;
        state.blob = null;
        state.dirty = false;
        $('photo').value = '';
        photo(p.photo);
        var locked = !!p.id && p.description === null;
        $('description').disabled = locked;
        $('description').hidden = locked;
        $('description-note').hidden = !locked;
        $('sku-note').hidden = !!p.id;
        $('more').open = false;
        clearErrors();
        counted();
        $('log').hidden = !(p.log && p.log.length);
        var ul = $('log').querySelector('ul');
        ul.textContent = '';
        (p.log || []).forEach(function (x) {
            var li = el('li', '', x.what);
            li.appendChild(el('small', '', x.who + ', ' + x.when));
            ul.appendChild(li);
        });
    }
    var icon = $('photo-frame').innerHTML;
    function photo(src) {
        var f = $('photo-frame');
        if (src) {
            var img = el('img');
            img.src = src; img.alt = 'Photo of the part';
            f.replaceChildren(img);
        } else f.innerHTML = icon;
        $('photo-text').textContent = src ? 'Change the photo' : 'Add a photo';
    }
    /* With a count, "in stock" follows the number. */
    function counted() { $('in-row').hidden = $('qty').value.trim() !== ''; }

    function openSheet() {
        $('sheet').showModal();
        document.querySelector('.sheet-body').scrollTop = 0;
    }
    function openNew(name) {
        state.open = null;
        state.key = Date.now().toString(36) + '-' + Math.random().toString(36).slice(2);
        $('sheet-title').textContent = 'Add a part';
        $('save').textContent = 'Add to the shop';
        $('view').hidden = true;
        fill({ name: name || '', inStock: true, live: true });
        openSheet();
        $('name').focus();
    }
    function openPart(id) {
        var w = waiting[id];
        call('/' + id).then(function (p) {
            /* Taps on + and - that are still on their way. */
            if (w && waiting[id]) { toast('Saving the count. Try again in a moment.'); return; }
            state.open = p;
            $('sheet-title').textContent = 'Update part';
            $('save').textContent = 'Save';
            $('view').hidden = !p.live;
            $('view').href = p.url;
            fill(p);
            openSheet();
            $('close').focus();
        }).catch(failed);
    }
    function closeSheet() {
        if (state.dirty && !$('sheet').dataset.sure) {
            $('sheet').dataset.sure = '1';
            setTimeout(function () { delete $('sheet').dataset.sure; }, 4000);
            toast('Not saved yet. Close again to leave without saving.');
            return;
        }
        delete $('sheet').dataset.sure;
        state.dirty = false;
        $('sheet').close();
        $('toast').hidden = true;
    }

    function clearErrors() {
        $('error').hidden = true;
        document.querySelectorAll('.field-error').forEach(function (n) { n.remove(); });
        document.querySelectorAll('[aria-invalid]').forEach(function (n) { n.removeAttribute('aria-invalid'); n.removeAttribute('aria-describedby'); });
    }
    function showError(e) {
        var field = e.field && document.querySelector('[data-field="' + e.field + '"]');
        if (!field) {
            $('error').textContent = e.message;
            if (e.login) {
                var a = el('a', '', ' Sign in in a new tab, then save again.');
                a.href = cfg.login; a.target = '_blank'; a.rel = 'noopener';
                $('error').appendChild(a);
            }
            $('error').hidden = false;
            $('error').scrollIntoView({ block: 'center' });
            return;
        }
        if (field.closest('details')) field.closest('details').open = true;
        var msg = el('p', 'field-error', e.message);
        msg.id = 'field-error';
        msg.setAttribute('role', 'alert');
        if (field.classList.contains('switch-row')) field.after(msg); else field.appendChild(msg);
        var input = field.querySelector('input,select,textarea');
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', 'field-error');
        field.scrollIntoView({ block: 'center' });
        input.focus({ preventScroll: true });
    }

    /* Phone photos are 3 to 10 MB. 1600 px is enough for the shop. */
    function shrink(file) {
        return new Promise(function (ok, no) {
            var img = new Image();
            var url = URL.createObjectURL(file);
            img.onload = function () {
                var k = Math.min(1, 1600 / Math.max(img.naturalWidth, img.naturalHeight));
                var c = document.createElement('canvas');
                c.width = Math.round(img.naturalWidth * k);
                c.height = Math.round(img.naturalHeight * k);
                var x = c.getContext('2d');
                x.fillStyle = '#fff';
                x.fillRect(0, 0, c.width, c.height);
                x.drawImage(img, 0, 0, c.width, c.height);
                URL.revokeObjectURL(url);
                c.toBlob(function (b) { if (b) ok(b); else no(); }, 'image/jpeg', 0.86);
            };
            img.onerror = function () { URL.revokeObjectURL(url); no(); };
            img.src = url;
        });
    }

    $('photo').addEventListener('change', function () {
        var file = this.files[0];
        if (!file) return;
        clearErrors();
        shrink(file).then(function (b) {
            state.blob = b;
            state.dirty = true;
            photo(URL.createObjectURL(b));
        }).catch(function () { showError({ field: 'photo', message: 'This photo could not be opened. Take a new one or choose a JPG.' }); });
    });
    $('qty').addEventListener('input', counted);
    document.querySelectorAll('[data-qty]').forEach(function (b) {
        b.addEventListener('click', function () {
            var n = parseInt($('qty').value, 10);
            $('qty').value = isNaN(n) ? (b.dataset.qty > 0 ? 1 : 0) : Math.max(0, n + Number(b.dataset.qty));
            state.dirty = true;
            counted();
        });
    });
    $('form').addEventListener('input', function () { state.dirty = true; });

    $('form').addEventListener('submit', function (ev) {
        ev.preventDefault();
        if ($('save').disabled) return;
        clearErrors();
        var p = state.open;
        var body = new FormData();
        texts.forEach(function (k) {
            var v = $(k).value.trim();
            if ($(k).disabled || (p && v === state.was[k].trim())) return;
            body.append(k, v);
        });
        if (p && body.has('qty') && state.was.qty !== '') body.append('qty_was', state.was.qty);
        ['in_stock', 'live'].forEach(function (k) {
            if (k === 'in_stock' && $('qty').value.trim() !== '') return;
            if (!p || $(k).checked !== state.was[k] || (k === 'in_stock' && body.has('qty'))) body.append(k, $(k).checked ? '1' : '0');
        });
        if (state.blob) body.append('photo', state.blob, 'photo.jpg');
        if (!p) body.append('key', state.key);
        if (p && !Array.from(body.keys()).length) { state.dirty = false; closeSheet(); return; }

        var label = $('save').textContent;
        $('save').disabled = true;
        $('save').textContent = 'Saving';
        call(p ? '/' + p.id : '', body).then(function (saved) {
            state.dirty = false;
            closeSheet();
            if (p) state.parts = state.parts.map(function (x) { return x.id === saved.id ? saved : x; });
            else {
                state.parts = [saved].concat(state.parts.filter(function (x) { return x.id !== saved.id; }));
                state.show = 'all';
                $('q').value = '';
            }
            draw();
            if (!p) window.scrollTo(0, 0);
            toast(p ? 'Saved.' : saved.live ? 'Added. It is on the website now.' : 'Added. It is hidden from the website.', saved.live ? 'View' : '', function () { window.open(saved.url, '_blank', 'noopener'); });
        }).catch(function (e) {
            /* Someone else changed the count: keep the rest and show the new number. */
            if (e.status === 409 && p) {
                call('/' + p.id).then(function (now) { state.was.qty = String(now.qty === null ? '' : now.qty); });
            }
            showError(e);
        }).finally(function () {
            $('save').disabled = false;
            $('save').textContent = label;
        });
    });

    $('close').addEventListener('click', closeSheet);
    $('sheet').addEventListener('cancel', function (e) { e.preventDefault(); closeSheet(); });
    $('add').addEventListener('click', function () { openNew(''); });
    var timer;
    $('q').addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(draw, 120); });

    /* Orders change the stock while the app is in the background. */
    var left = 0;
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) { left = Date.now(); return; }
        if (left && Date.now() - left > 60000 && !$('sheet').open && !Object.keys(waiting).length) load();
    });

    load();
}());
