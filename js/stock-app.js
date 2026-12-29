/* Stock app at /stock/ (see inc/stock-app.php). */
(function () {
    'use strict';
    var cfg = window.nssStock;
    var $ = function (id) { return document.getElementById(id); };
    var LOW = 2;
    var state = { parts: [], removed: [], cats: [], show: 'all', open: null, photos: [], key: '', was: null, dirty: false };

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
        ($('sheet').open ? $('sheet') : $('order').open ? $('order') : document.body).appendChild(t);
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
        ['hidden', 'Hidden', function (p) { return !p.live; }],
        ['removed', 'Removed', function () { return true; }]
    ];
    function source(key) { return key === 'removed' ? state.removed : state.parts; }
    function squash(s) { return s.toLowerCase().replace(/[-\s]+/g, ''); }
    function matches(p, words) {
        var cat = state.cats.filter(function (c) { return c.slug === p.category; })[0];
        var hay = squash([p.name, p.sku, p.fits || '', cat ? cat.name : ''].join(' '));
        return words.every(function (w) { return hay.indexOf(squash(w)) > -1; });
    }

    function draw() {
        if (view === 'orders') return;
        var chips = $('chips');
        chips.textContent = '';
        filters.forEach(function (f) {
            var n = source(f[0]).filter(f[2]).length;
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
        var gone = state.show === 'removed';
        var rows = source(state.show).filter(function (p) { return test(p) && matches(p, words); });
        var list = $('list');
        list.textContent = '';
        list.removeAttribute('aria-busy');
        rows.forEach(function (p) { list.appendChild(gone ? goneRow(p) : row(p)); });
        $('count').textContent = typed && rows.length ? rows.length + (rows.length === 1 ? ' part' : ' parts') + ' found' : '';

        var empty = $('empty');
        empty.hidden = rows.length > 0;
        empty.textContent = '';
        if (!rows.length) {
            empty.appendChild(el('p', '', typed ? 'No part matches "' + typed + '".' : 'Nothing here.'));
            if (typed && !gone) {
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

    /* A removed part: what it was, who removed it, and a way back. */
    function goneRow(p) {
        var li = el('li', 'row');
        var box = el('div', 'row-gone');
        box.appendChild(thumb(p));
        var text = el('span', 'row-text');
        text.appendChild(el('span', 'row-name', p.name));
        text.appendChild(el('small', '', 'Removed by ' + p.who + ', ' + p.when + '. Deleted for good on ' + p.until + '.'));
        box.appendChild(text);
        li.appendChild(box);
        var b = el('button', 'btn row-back', 'Bring back');
        b.type = 'button';
        b.setAttribute('aria-label', 'Bring back: ' + p.name);
        b.addEventListener('click', function () { b.disabled = true; bringBack(p).catch(function () { b.disabled = false; }); });
        li.appendChild(b);
        return li;
    }
    function bringBack(p) {
        return call('/' + p.id + '/restore', new FormData()).then(function (saved) {
            state.removed = state.removed.filter(function (x) { return x.id !== p.id; });
            state.parts = [saved].concat(state.parts.filter(function (x) { return x.id !== p.id; }));
            if (!state.removed.length && state.show === 'removed') state.show = 'all';
            draw();
            toast(saved.live ? 'Brought back. It is on the website again.' : 'Brought back. It is hidden from the website.');
        }).catch(function (e) { failed(e); throw e; });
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
            state.removed = data.removed || [];
            if (state.show === 'removed' && !state.removed.length) state.show = 'all';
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
            if (view === 'stock') notLoaded(e, 'The stock could not be loaded.', load);
        });
    }
    function notLoaded(e, text, retry) {
        $('list').textContent = '';
        $('list').removeAttribute('aria-busy');
        var box = $('empty');
        box.hidden = false;
        box.textContent = '';
        box.appendChild(el('p', '', e.login ? 'You are signed out.' : text));
        var b = el('button', 'btn', e.login ? 'Sign in' : 'Try again');
        b.type = 'button';
        b.addEventListener('click', function () { if (e.login) location.reload(); else retry(); });
        box.appendChild(b);
    }

    /* ---------- orders ---------- */
    var view = 'stock';
    var orders = { rows: [], groups: [], show: 'all', page: 1, more: false, ask: 0, q: '' };

    function loadOrders(older) {
        /* Only the newest question may answer: typing sends several. */
        var ask = ++orders.ask;
        var page = older ? orders.page + 1 : 1;
        $('older').disabled = true;
        return call('/orders?show=' + orders.show + '&page=' + page + '&q=' + encodeURIComponent(orders.q)).then(function (data) {
            if (ask !== orders.ask) return;
            orders.page = page;
            orders.groups = data.groups;
            orders.more = data.more;
            var have = {};
            orders.rows = (older ? orders.rows : []).concat(data.orders).filter(function (o) { return have[o.id] ? false : (have[o.id] = true); });
            drawOrders();
        }).catch(function (e) {
            if (ask !== orders.ask || view !== 'orders') return;
            $('older').disabled = false;
            if (older) failed(e); else notLoaded(e, 'The orders could not be loaded.', loadOrders);
        });
    }

    function drawOrders() {
        if (view !== 'orders') return;
        var chips = $('chips');
        chips.textContent = '';
        orders.groups.forEach(function (g) {
            if (!g.count && g.key !== 'all' && g.key !== orders.show) return;
            var b = el('button', 'chip', g.name + ' ');
            b.type = 'button';
            b.appendChild(el('b', '', String(g.count)));
            b.setAttribute('aria-pressed', String(orders.show === g.key));
            b.addEventListener('click', function () { orders.show = g.key; drawOrders(); window.scrollTo(0, 0); $('list').setAttribute('aria-busy', 'true'); $('list').textContent = ''; loadOrders(); });
            chips.appendChild(b);
        });
        var list = $('list');
        list.textContent = '';
        list.removeAttribute('aria-busy');
        orders.rows.forEach(function (o) { list.appendChild(orderRow(o)); });
        $('count').textContent = orders.q && orders.rows.length ? orders.rows.length + (orders.rows.length === 1 ? ' order' : ' orders') + ' found' : '';
        $('older').hidden = !orders.more;
        $('older').disabled = false;
        $('empty').hidden = orders.rows.length > 0;
        $('empty').textContent = '';
        if (!orders.rows.length) $('empty').appendChild(el('p', '', orders.q ? 'No order matches "' + orders.q + '".' : 'No orders here.'));
    }

    function tag(o) { return el('span', 'tag' + (o.tone ? ' tag-' + o.tone : ''), o.status); }

    function orderRow(o) {
        var li = el('li', 'row');
        var b = el('button', 'row-open order-open');
        b.type = 'button';
        var top = el('span', 'order-line');
        top.appendChild(el('b', '', o.name || 'Order ' + o.number));
        top.appendChild(el('b', '', rupees(o.total)));
        var what = o.items.map(function (i) { return (i.qty > 1 ? i.qty + ' × ' : '') + i.name; }).join(', ');
        var low = el('span', 'order-line');
        low.appendChild(el('span', 'order-when', ['#' + o.number, o.city, o.day].filter(Boolean).join(' · ')));
        low.appendChild(tag(o));
        b.appendChild(top);
        b.appendChild(el('span', 'order-what', what));
        b.appendChild(low);
        b.addEventListener('click', function () { openOrder(o.id); });
        li.appendChild(b);
        return li;
    }

    function block(title) {
        var s = el('section', 'block');
        s.appendChild(el('h3', '', title));
        $('order-body').appendChild(s);
        return s;
    }
    function sumLine(name, value, strong) {
        var d = el('p', 'sum' + (strong ? ' sum-all' : ''));
        d.appendChild(el('span', '', name));
        d.appendChild(el('span', '', value));
        return d;
    }

    function openOrder(id) {
        call('/orders/' + id).then(function (o) {
            var body = $('order-body');
            body.textContent = '';
            $('order-title').textContent = 'Order #' + o.number;
            var head = el('p', 'order-head');
            head.appendChild(tag(o));
            head.appendChild(el('span', '', o.when));
            body.appendChild(head);

            var parts = block('Parts');
            var ul = el('ul');
            o.items.forEach(function (i) {
                var li = el('li', 'item');
                li.appendChild(thumb(i));
                var t = el('span', 'item-text');
                t.appendChild(el('span', '', i.name));
                t.appendChild(el('small', '', ['Quantity ' + i.qty, i.sku].filter(Boolean).join(' · ')));
                li.appendChild(t);
                li.appendChild(el('b', '', rupees(i.total)));
                ul.appendChild(li);
            });
            parts.appendChild(ul);
            if (o.discount) parts.appendChild(sumLine('Discount', '−' + rupees(o.discount)));
            parts.appendChild(sumLine('Delivery', o.shipping ? rupees(o.shipping) : 'Free'));
            parts.appendChild(sumLine('Total', rupees(o.total), true));
            if (o.refunded) parts.appendChild(sumLine('Refunded', '−' + rupees(o.refunded)));

            var pay = block('Payment');
            pay.appendChild(el('p', '', [o.payment, o.paid ? 'paid ' + o.paid : 'not marked as paid'].filter(Boolean).join(', ')));

            var to = block('Send to');
            var lines = o.address.length ? o.address : [o.name || 'No address'];
            to.appendChild(el('address', '', lines.join('\n')));
            if (o.phone) to.appendChild(el('p', '', o.phone));
            if (o.email) to.appendChild(el('p', '', o.email));
            if (o.address.length) {
                var copy = el('button', 'btn', 'Copy the address');
                copy.type = 'button';
                copy.addEventListener('click', function () {
                    navigator.clipboard.writeText(lines.concat(o.phone ? ['Phone: ' + o.phone] : []).join('\n'))
                        .then(function () { toast('Address copied.'); }, function () { toast('Could not copy. Press and hold the address instead.'); });
                });
                to.appendChild(copy);
            }
            if (o.note) block('Note from the customer').appendChild(el('p', 'order-note', o.note));

            var digits = o.phone.replace(/\D/g, '').replace(/^0+/, '');
            if (digits.length === 10) digits = '91' + digits;
            $('order-foot').hidden = digits.length < 11;
            $('order-call').href = 'tel:+' + digits;
            $('order-wa').href = 'https://wa.me/' + digits + '?text=' + encodeURIComponent('Hello' + (o.name ? ' ' + o.name : '') + ', this is NSS Laptop Parts about your order #' + o.number + '.');
            $('order').showModal();
            body.scrollTop = 0;
        }).catch(failed);
    }

    /* The address of the page holds the tab, so the phone's back button works. */
    function go() {
        var next = location.hash === '#orders' ? 'orders' : 'stock';
        if ($('order').open) $('order').close();
        if (next === view && $('list').children.length) return;
        view = next;
        var on = view === 'orders';
        $('tab-stock').toggleAttribute('aria-current', !on);
        $('tab-orders').toggleAttribute('aria-current', on);
        if (!on) $('tab-stock').setAttribute('aria-current', 'page'); else $('tab-orders').setAttribute('aria-current', 'page');
        $('q').value = on ? orders.q : '';
        $('q').placeholder = on ? 'Name, phone or order number' : 'Find by name, model or code';
        $('q-label').textContent = on ? 'Find an order' : 'Find a part';
        $('add').hidden = on;
        $('older').hidden = true;
        $('empty').hidden = true;
        $('count').textContent = '';
        $('chips').textContent = '';
        $('list').textContent = '';
        $('list').setAttribute('aria-busy', 'true');
        window.scrollTo(0, 0);
        if (on) loadOrders(); else if (state.parts.length) draw(); else load();
    }
    window.addEventListener('hashchange', go);
    $('older').addEventListener('click', function () { loadOrders(true); });
    $('order-close').addEventListener('click', function () { $('order').close(); });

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
        state.photos = (p.photos || []).map(function (x) { return { id: x.id, src: x.url }; });
        state.was.photos = photoKey();
        state.dirty = false;
        $('photo').value = '';
        drawPhotos();
        var locked = !!p.id && p.description === null;
        $('description').disabled = locked;
        $('description').hidden = locked;
        $('description-note').hidden = !locked;
        $('sku-note').hidden = !!p.id;
        $('remove').hidden = !p.id;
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
    /* ---------- photos of the part, main photo first ---------- */
    function photoKey() { return state.photos.map(function (x) { return x.id || 'new'; }).join(','); }
    function drawPhotos(focus) {
        var ul = $('photo-list');
        ul.textContent = '';
        state.photos.forEach(function (x, i) {
            var li = el('li', 'photo-card');
            var img = el('img');
            img.src = x.src;
            img.alt = i ? 'Photo ' + (i + 1) : 'Main photo';
            li.appendChild(img);
            var off = el('button', 'photo-off');
            off.type = 'button';
            off.setAttribute('aria-label', 'Remove ' + (i ? 'photo ' + (i + 1) : 'the main photo'));
            off.appendChild($('close').firstElementChild.cloneNode(true));
            off.addEventListener('click', function () { changePhotos(function (list) { list.splice(i, 1); }, i); });
            li.appendChild(off);
            if (i) {
                var up = el('button', 'photo-main', 'Make main');
                up.type = 'button';
                up.setAttribute('aria-label', 'Make photo ' + (i + 1) + ' the main photo');
                up.addEventListener('click', function () { changePhotos(function (list) { list.unshift(list.splice(i, 1)[0]); }, 0); });
                li.appendChild(up);
            } else li.appendChild(el('span', 'photo-main photo-is-main', 'Main photo'));
            ul.appendChild(li);
        });
        $('photo-add').hidden = state.photos.length >= cfg.photos;
        if (focus === undefined) return;
        var left = ul.querySelectorAll('.photo-off');
        (left[Math.min(focus, left.length - 1)] || $('photo')).focus({ preventScroll: true });
        if (!focus) ul.scrollLeft = 0;
    }
    function changePhotos(edit, focus) {
        clearErrors();
        edit(state.photos);
        state.dirty = true;
        drawPhotos(focus);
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
        var files = Array.from(this.files);
        this.value = '';
        if (!files.length) return;
        clearErrors();
        var part = state.open;
        var key = state.key;
        var room = cfg.photos - state.photos.length;
        var bad = 0;
        state.busy = true;
        $('photo-add').classList.add('is-busy');
        /* One at a time: several big photos at once can crash a phone's browser. */
        files.slice(0, room).reduce(function (before, file) {
            return before.then(function () { return shrink(file); }).then(function (b) {
                if (state.open !== part || state.key !== key) return;
                state.photos.push({ blob: b, src: URL.createObjectURL(b) });
                state.dirty = true;
                drawPhotos();
            }, function () { bad++; });
        }, Promise.resolve()).then(function () {
            state.busy = false;
            $('photo-add').classList.remove('is-busy');
            if (state.open !== part || state.key !== key) return;
            if (bad) showError({ field: 'photo', message: (bad === 1 ? 'One photo' : bad + ' photos') + ' could not be opened. Take a new one or choose a JPG.' });
            else if (files.length > room) showError({ field: 'photo', message: 'A part can have up to ' + cfg.photos + ' photos. The first ' + room + ' were added.' });
        });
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
        if (state.busy) { toast('Getting the photos ready. Try again in a moment.'); return; }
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
        if (photoKey() !== state.was.photos) {
            body.append('photos', state.photos.map(function (x, i) { return x.id || 'new' + i; }).join(','));
            state.photos.forEach(function (x, i) { if (x.blob) body.append('new' + i, x.blob, 'photo.jpg'); });
        }
        if (!p) body.append('key', state.key);
        if (p && !Array.from(body.keys()).length) { state.dirty = false; closeSheet(); return; }

        var label = $('save').textContent;
        $('save').disabled = true;
        $('save').textContent = body.has('photos') ? 'Saving the photos' : 'Saving';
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

    /* ---------- removing a part ---------- */
    $('remove').addEventListener('click', function () {
        $('ask-name').textContent = state.open.name;
        $('ask-error').hidden = true;
        $('ask').showModal();
        $('ask-no').focus();
    });
    $('ask-no').addEventListener('click', function () { $('ask').close(); });
    $('ask').addEventListener('cancel', function (e) { if ($('ask-yes').disabled) e.preventDefault(); });
    $('ask-yes').addEventListener('click', function () {
        var p = state.open;
        var wait = function (on) {
            $('ask-yes').disabled = $('ask-no').disabled = on;
            $('ask-yes').textContent = on ? 'Removing' : 'Remove';
        };
        wait(true);
        $('ask-error').hidden = true;
        call('/' + p.id + '/remove', new FormData()).then(function (gone) {
            $('ask').close();
            state.dirty = false;
            closeSheet();
            state.parts = state.parts.filter(function (x) { return x.id !== p.id; });
            state.removed = [gone].concat(state.removed.filter(function (x) { return x.id !== p.id; }));
            draw();
            toast('Removed.', 'Undo', function () { bringBack(gone).catch(function () {}); });
        }).catch(function (e) {
            $('ask-error').textContent = e.login ? 'You are signed out. Close the app, sign in and try again.' : e.message;
            $('ask-error').hidden = false;
        }).finally(function () { wait(false); });
    });

    $('close').addEventListener('click', closeSheet);
    $('sheet').addEventListener('cancel', function (e) { e.preventDefault(); closeSheet(); });
    $('add').addEventListener('click', function () { openNew(''); });
    var timer;
    $('q').addEventListener('input', function () { clearTimeout(timer); 
        if (view === 'orders') timer = setTimeout(function () { orders.q = $('q').value.trim(); loadOrders(); }, 400);
        else timer = setTimeout(draw, 120);
    });

    /* Orders change the stock while the app is in the background. */
    var left = 0;
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) { left = Date.now(); return; }
        if (!left || Date.now() - left < 60000 || $('sheet').open || $('order').open || Object.keys(waiting).length) return;
        if (view === 'orders') loadOrders(); else load();
    });

    go();
}());
