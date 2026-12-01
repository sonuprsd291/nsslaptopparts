"""Build repair-cost product payload from hand-written per-brand copy (rc_copy_*.py).

Output: repair-cost-descriptions.json / .txt (same data), used by n8n workflow.
Existing products are updated by id; Lenovo products are created by cloning
the matching HP product (clone_from) with Lenovo name, slug, brand and copy.
"""
import json, html, re, importlib
from gen_repair_cost_descriptions import B, P, PRICE

B['lenovo'] = {'kw': 'Lenovo Laptop', 'short': 'Lenovo', 'dev': 'Lenovo laptop'}

HEAD_FOUND = {
 'laptop-battery': "What we usually find in {s} batteries",
 'laptop-keyboard': "Why {s} keyboards fail",
 'laptop-screen': "Common {s} screen damage",
 'laptop-motherboard': "{s} motherboard faults we repair",
 'laptop-fan': "Why {s} laptops overheat",
 'laptop-hinge': "How {s} hinges break",
 'laptop-body': "What usually damages a {s} body",
 'laptop-speaker': "Common {s} speaker faults",
 'laptop-hard-drive': "{s} storage: what we see most",
 'laptop-hardware-repair-diagnostics': "How we find the fault on a {s}",
 'laptop-touchpad': "What causes {s} touchpad problems",
 'laptop-power-button-jack-ic': "{s} charging faults we repair",
 'laptop-headphone-jack': "Why {s} audio jacks fail",
 'laptop-upgrade': "What {s} upgrades make sense",
}
HEAD_PRICE = {
 'laptop-hardware-repair-diagnostics': "What the diagnosis covers",
 'laptop-upgrade': "What decides the upgrade price",
}
APPLE_PRICE_FIX = {'DC jack or USB-C port': 'MagSafe or USB-C port', 'backlit or non-backlit': 'keyboard only or full top case'}

def esc(s): return html.escape(s, quote=False)

def join_and(xs):
    return xs[0] if len(xs) == 1 else ', '.join(xs[:-1]) + ' and ' + xs[-1]

def srv_name(b, p):
    s = f"{B[b]['kw']} {P[p]['kw'].lower()}"
    s = re.sub(r'\bssd\b', 'SSD', s); s = re.sub(r'\bram\b', 'RAM', s)
    return s.replace(' Laptop ', ' laptop ')

def title_and_kw(b, p):
    kw = f"{B[b]['kw']} {P[p]['kw']} Cost"
    t = f"{kw} in India | NSS"
    if len(t) > 60: t = f"{kw} | NSS"
    if len(t) > 60: t = kw
    focus = f"{B[b]['kw'].lower()} {P[p]['kw'].lower().replace(' & ', ' ')} cost"
    return t, focus

def build(b, p, c):
    s = B[b]['short']
    price = PRICE[p][:]
    if b == 'apple':
        price = [APPLE_PRICE_FIX.get(x, x) for x in price if x not in ('touch or non-touch', 'layout (US or UK)')]
    if b == 'microsoft':
        price = [x.replace('DC jack or USB-C port', 'Surface Connect or USB-C port') for x in price]
    h = []
    h.append(f"<h2>{esc(B[b]['kw'])} {esc(P[p]['kw'])} Cost in India</h2>")
    h.append(f"<p>{esc(srv_name(b, p))} at NSS starts at [nss_price]. {esc(c['intro'])}</p>")
    h.append(f"<h3>{esc(HEAD_FOUND[p].format(s=s))}</h3>")
    h.append(f"<p>{esc(c['found'])}</p>")
    h.append(f"<h3>{esc(HEAD_PRICE.get(p, 'What decides the price'))}</h3>")
    h.append(f"<p>Price factors for this repair: {esc(join_and(price))}, plus your exact {esc(s)} model. "
             f"We check your {esc(B[b]['dev'])} and confirm the price with you before any work starts.</p>")
    h.append("<h3>Before you book</h3>")
    h.append(f"<p>{esc(c['tip'])}</p>")
    h.append("<p>Walk in at an NSS service centre in Delhi NCR, Mumbai, Pune, Vadodara or Indore, or book doorstep pickup. "
             "Send your model number on WhatsApp (+91 97113 08884) for an exact quote.</p>")
    first = c['intro'].split('. ')[0].rstrip('.')
    short = f"{srv_name(b, p)} from [nss_price]. {first}. Price confirmed after a check, with walk-in or doorstep pickup."
    title, focus = title_and_kw(b, p)
    return '\n'.join(h), short, title, focus

def meta(title, focus):
    return [{'key': 'rank_math_title', 'value': title},
            {'key': 'rank_math_focus_keyword', 'value': focus},
            {'key': 'rank_math_description', 'value': ''}]

if __name__ == '__main__':
    rows = [l.split('|') for l in open('rows_all.txt').read().split()]
    copies = {b: importlib.import_module(f'rc_copy_{b}').COPY for b in list({r[1] for r in rows}) + ['lenovo']}
    out = []
    hp_ids = {}
    for i, b, p in rows:
        d, s, t, f = build(b, p, copies[b][p])
        out.append({'id': int(i), 'brand': b, 'part': p, 'description': d, 'short_description': s, 'meta_data': meta(t, f)})
        if b == 'hp': hp_ids[p] = int(i)
    for p in P:
        d, s, t, f = build('lenovo', p, copies['lenovo'][p])
        out.append({'clone_from': hp_ids[p], 'brand': 'lenovo', 'part': p, 'description': d, 'short_description': s, 'meta_data': meta(t, f)})
    assert len(out) == 112, len(out)
    js = json.dumps(out, ensure_ascii=False)
    open('repair-cost-descriptions.json', 'w').write(js)
    open('repair-cost-descriptions.txt', 'w').write(js)
    print(len(out), 'entries')
