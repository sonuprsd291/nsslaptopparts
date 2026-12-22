/* GA4 tag and conversion events. Settings come from inc/ga4-tracking.php. */
(function (w, d) {
    'use strict';
    var cfg = w.nssGa4;
    if (!cfg || !cfg.id || w.nssGa4Loaded) return;
    w.nssGa4Loaded = true;

    var STORE = 'nss_ga4_user', PENDING = 'nss_ga4_pending', KEEP_MS = 90 * 864e5;

    w.dataLayer = w.dataLayer || [];
    w.gtag = w.gtag || function () { w.dataLayer.push(arguments); };

    /* ---------- storage (may be blocked by the browser) ---------- */
    function read(s, k) { try { return JSON.parse(w[s].getItem(k)); } catch (e) { return null; } }
    function write(s, k, v) { try { w[s].setItem(k, JSON.stringify(v)); } catch (e) {} }
    function drop(s, k) { try { w[s].removeItem(k); } catch (e) {} }

    /* ---------- customer data: hashed before it is stored or sent ---------- */
    function has(o) { return !!o && Object.keys(o).length > 0; }
    function saved() {
        var s = read('localStorage', STORE);
        if (s && s.t && Date.now() - s.t < KEEP_MS && has(s.u)) return s.u;
        if (s) drop('localStorage', STORE);
        return null;
    }
    function remember(u) {
        if (!has(u)) return;
        user = u;
        write('localStorage', STORE, { t: Date.now(), u: u });
        w.gtag('set', 'user_data', u);
    }
    function sha(v) {
        v = (v || '').trim().toLowerCase();
        if (!v || !w.crypto || !w.crypto.subtle) return Promise.resolve('');
        return w.crypto.subtle.digest('SHA-256', new TextEncoder().encode(v)).then(function (b) {
            return Array.from(new Uint8Array(b)).map(function (x) { return ('0' + x.toString(16)).slice(-2); }).join('');
        });
    }
    function phone(v) {
        v = (v || '').trim();
        var n = v.replace(/\D/g, '');
        if (v.charAt(0) === '+') return n.length >= 11 && n.length <= 15 ? '+' + n : '';
        n = n.replace(/^(?:0091|91(?=\d{10}$)|0(?=\d{10}$))/, '');
        return /^[6-9]\d{9}$/.test(n) ? '+91' + n : '';
    }

    var user = has(cfg.user) ? cfg.user : saved();

    /* ---------- tag ---------- */
    /* Keep order keys and any contact details out of the page address. */
    function cleanUrl(href) {
        try {
            var u = new URL(href, d.baseURI);
            Array.from(u.searchParams.keys()).forEach(function (k) {
                if (/^key$|e-?mail|phone|mobile|(^|_)name$/i.test(k) || /@/.test(u.searchParams.get(k) || '')) u.searchParams.delete(k);
            });
            return u.href;
        } catch (e) { return href; }
    }
    w.gtag('js', new Date());
    if (has(user)) remember(user);
    var opts = { page_location: cleanUrl(w.location.href) };
    if (d.referrer) opts.page_referrer = cleanUrl(d.referrer);
    w.gtag('config', cfg.id, opts);
    var tag = d.createElement('script');
    tag.async = true;
    tag.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.id);
    d.head.appendChild(tag);

    function send(name, params) {
        var p = { send_to: cfg.id };
        [name === 'purchase' ? {} : cfg.page, params].forEach(function (o) {
            Object.keys(o || {}).forEach(function (k) { if (o[k] !== '' && o[k] != null) p[k] = o[k]; });
        });
        if (has(user)) p.user_data = user;
        w.gtag('event', name, p);
    }

    /* ---------- purchase: once per order in this browser ---------- */
    if (cfg.purchase) {
        var orderKey = 'nss_ga4_order_' + cfg.purchase.transaction_id;
        if (!read('localStorage', orderKey)) {
            write('localStorage', orderKey, 1);
            send('purchase', cfg.purchase);
        }
    }

    /* ---------- WhatsApp and call clicks ---------- */
    function place(el) {
        if (el.closest('.ht-ctc')) return 'floating_button';
        if (el.closest('.nss-modal')) return 'enquiry_popup';
        if (el.closest('.nss-sticky-mobile')) return 'sticky_bar';
        if (el.closest('#nss-drawer')) return 'mobile_menu';
        if (el.closest('footer')) return 'footer';
        if (el.closest('header')) return 'header';
        return 'page_body';
    }
    var last = {};
    function once(name, id) {
        var now = Date.now(), k = name + id, dup = last[k] && now - last[k] < 1500;
        last[k] = now;
        return !dup;
    }
    d.addEventListener('click', function (e) {
        var t = e.target && e.target.closest ? e.target : null;
        if (!t) return;
        var tel = t.closest('a[href^="tel:"]');
        if (tel) {
            var n = tel.getAttribute('href').slice(4).replace(/[^\d+]/g, '');
            if (once('call', n)) send('call_click', { business_number: n, link_place: place(tel) });
            return;
        }
        var chat = t.closest('.ht-ctc-chat');
        var a = t.closest('a[href*="wa.me/"],a[href*="wa.link/"],a[href*="whatsapp.com/send"],a[href^="whatsapp:"]');
        if (!chat && !a) return;
        var num = '';
        if (a) {
            num = ((a.getAttribute('href').match(/(?:wa\.me\/|[?&]phone=)\+?(\d{8,15})/) || [])[1]) || '';
            /* "Share on WhatsApp" links have no number and are not enquiries. */
            if (!num && a.getAttribute('href').indexOf('wa.link/') < 0) return;
        } else if (w.ht_ctc_chat_var) {
            num = String(w.ht_ctc_chat_var.number || '');
        }
        if (once('wa', num)) send('whatsapp_click', { business_number: num, link_place: place(a || chat) });
    }, true);

    /* ---------- enquiry forms ---------- */
    function isEnquiry(form) {
        return !!form && form.matches && form.matches('form[id^="gform_"],form.frm-fluent-form,form.wpcf7-form');
    }
    function labelOf(el) {
        var l = el.id && el.form ? el.form.querySelector('label[for="' + el.id + '"]') : null;
        return ((l ? l.textContent : '') + ' ' + (el.name || '') + ' ' + (el.placeholder || '')).toLowerCase();
    }
    function details(form) {
        var o = { email: '', phone: '', name: '', first: '', last: '', pin: '', city: '' };
        Array.from(form.elements).forEach(function (el) {
            var v = (el.value || '').trim();
            if (!v || !/^(text|email|tel|number|select-one)$/.test(el.type)) return;
            var l = labelOf(el);
            if (el.type === 'email' || /e-?mail/.test(l)) o.email = o.email || v;
            else if (el.type === 'tel' || /phone|mobile|whatsapp/.test(l)) o.phone = o.phone || v;
            else if (/pin ?-?code|postal|zip/.test(l)) o.pin = o.pin || v.replace(/\s/g, '');
            else if (/first.?name/.test(l)) o.first = o.first || v;
            else if (/last.?name|surname/.test(l)) o.last = o.last || v;
            else if (/\bcity\b/.test(l)) o.city = o.city || v;
            else if (/\bname\b/.test(l) && !/company|business|user/.test(l)) o.name = o.name || v;
        });
        if (o.name && !o.first) {
            var parts = o.name.split(/\s+/);
            o.first = parts.shift();
            o.last = o.last || parts.join(' ');
        }
        return o;
    }
    function hashDetails(o) {
        return Promise.all([o.email.indexOf('@') > 0 ? sha(o.email) : '', sha(phone(o.phone)), sha(o.first), sha(o.last)]).then(function (h) {
            var u = {}, a = {};
            if (h[0]) u.sha256_email_address = h[0];
            if (h[1]) u.sha256_phone_number = h[1];
            if (h[2]) a.sha256_first_name = h[2];
            if (h[3]) a.sha256_last_name = h[3];
            if (o.city) a.city = o.city;
            if (/^\d{6}$/.test(o.pin)) { a.postal_code = o.pin; a.country = 'IN'; }
            if (has(a)) u.address = a;
            return u;
        });
    }
    /* Hashed as the visitor fills the form, used only once the form is accepted. */
    var pending = null, job = Promise.resolve();
    function capture(form) {
        if (!isEnquiry(form)) return;
        var o = details(form);
        job = hashDetails(o).then(function (u) {
            pending = u;
            if (has(u)) write('sessionStorage', PENDING, u);
        }, function () {});
    }
    function lead(formId, entry) {
        job.then(function () {
            remember(pending || read('sessionStorage', PENDING));
            drop('sessionStorage', PENDING);
            pending = null;
            send('generate_lead', { form_id: formId, lead_id: entry || '', lead_source: 'website_form' });
        });
    }
    /* Gravity Forms: the server sets this cookie once the entry is saved. */
    function checkSaved() {
        var m = d.cookie.match(/(?:^|; )nss_ga4_lead=(\d+)\.(\d+)/);
        if (!m) return false;
        d.cookie = 'nss_ga4_lead=; path=/; max-age=0';
        if (read('sessionStorage', 'nss_ga4_last') === m[2]) return true;
        write('sessionStorage', 'nss_ga4_last', m[2]);
        lead('gravity_' + m[1], m[2]);
        return true;
    }
    var timer;
    function watch() {
        clearInterval(timer);
        var end = Date.now() + 60000;
        timer = setInterval(function () { if (checkSaved() || Date.now() > end) clearInterval(timer); }, 200);
    }
    d.addEventListener('change', function (e) { capture(e.target && e.target.form); }, true);
    d.addEventListener('submit', function (e) { if (isEnquiry(e.target)) { capture(e.target); watch(); } }, true);
    d.addEventListener('click', function (e) {
        var b = e.target && e.target.closest ? e.target.closest('[type=submit],.gform_button') : null;
        if (b && isEnquiry(b.form)) { capture(b.form); watch(); }
    }, true);
    checkSaved();

    d.addEventListener('wpcf7mailsent', function (e) { lead('cf7_' + ((e.detail && e.detail.contactFormId) || '')); });
    d.addEventListener('DOMContentLoaded', function () {
        if (w.jQuery) w.jQuery(d.body).on('fluentform_submission_success', function (e, data) {
            var f = data && data.form && data.form[0];
            lead('fluent_' + ((f && f.getAttribute('data-form_id')) || ''));
        });
    });
})(window, document);
