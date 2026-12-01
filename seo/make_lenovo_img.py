import asyncio
from playwright.async_api import async_playwright
from PIL import Image
import io
I = {
 'laptop-battery': '<rect x="2" y="7" width="16" height="10" rx="2"/><path d="M22 11v2"/><path d="M6 11v2M10 11v2M14 11v2"/>',
 'laptop-keyboard': '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M6 9h.01M10 9h.01M14 9h.01M18 9h.01M6 13h.01M18 13h.01M10 13h4M8 17h8"/>',
 'laptop-screen': '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M9 8l3 3-2 2 3 2"/>',
 'laptop-motherboard': '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/>',
 'laptop-fan': '<circle cx="12" cy="12" r="2"/><path d="M12 10c0-4 1-7 4-7 2 0 3 2 1 4l-3 3M14 12c4 0 7 1 7 4 0 2-2 3-4 1l-3-3M12 14c0 4-1 7-4 7-2 0-3-2-1-4l3-3M10 12c-4 0-7-1-7-4 0-2 2-3 4-1l3 3"/>',
 'laptop-hinge': '<path d="M4 4h12a2 2 0 0 1 2 2v8"/><path d="M2 20h20"/><circle cx="18" cy="17" r="2"/><path d="M4 4v10"/>',
 'laptop-body': '<rect x="4" y="4" width="16" height="11" rx="1.5"/><path d="M2 19h20l-2-4H4z"/>',
 'laptop-speaker': '<rect x="5" y="2" width="14" height="20" rx="2"/><circle cx="12" cy="14" r="4"/><path d="M12 6h.01"/>',
 'laptop-hard-drive': '<rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 12h.01M10 12h.01"/><path d="M14 10h5v4h-5z"/>',
 'laptop-hardware-repair-diagnostics': '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/><path d="M8 11h2l1-2 2 4 1-2h1"/>',
 'laptop-touchpad': '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 15h18M12 15v5"/>',
 'laptop-power-button-jack-ic': '<path d="M12 22v-5"/><path d="M9 8V2M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8z"/>',
 'laptop-headphone-jack': '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
 'laptop-upgrade': '<rect x="2" y="8" width="20" height="9" rx="1"/><path d="M6 8v-2M10 8v-2M14 8v-2M18 8v-2M6 17v3M18 17v3"/><path d="M6 12h3M11 12h3"/>',
}
N = {
 'laptop-battery':'Battery','laptop-keyboard':'Keyboard','laptop-screen':'Screen','laptop-motherboard':'Motherboard',
 'laptop-fan':'Fan','laptop-hinge':'Hinge','laptop-body':'Body','laptop-speaker':'Speaker','laptop-hard-drive':'Hard Drive',
 'laptop-hardware-repair-diagnostics':'Hardware Repair / Diagnostics','laptop-touchpad':'Touchpad',
 'laptop-power-button-jack-ic':'Power (Button, Jack & IC)','laptop-headphone-jack':'Headphone Jack','laptop-upgrade':'Upgrade',
}
def page(part):
    return f'''<html><body style="margin:0;width:1200px;height:1200px;font-family:'Inter Display','Inter',sans-serif;background:#fff;">
<div style="position:absolute;inset:0;background:linear-gradient(180deg,#f7f7f5 0%,#fff 60%)"></div>
<div style="position:absolute;left:80px;top:80px;font-weight:800;font-size:40px;letter-spacing:.02em;color:#181818">NSS <span style="color:#dc2c2f">LAPTOP</span> PARTS</div>
<div style="position:absolute;left:80px;top:134px;font-size:24px;color:#6b7280">Repair at NSS Laptop Service Center</div>
<div style="position:absolute;left:80px;top:250px;width:300px;height:300px;border-radius:40px;background:#dc2c2f;display:flex;align-items:center;justify-content:center">
<svg width="190" height="190" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{I[part]}</svg></div>
<div style="position:absolute;left:80px;top:600px;width:1040px">
<div style="font-weight:800;font-size:{'84' if len(N[part])<16 else '62'}px;line-height:1.08;color:#181818">Lenovo Laptop<br>{N[part].replace('&','&amp;')} Cost</div>
<div style="margin-top:22px;font-size:32px;color:#4b4b4b">IdeaPad · ThinkPad · ThinkBook · Yoga · Legion</div></div>
<div style="position:absolute;left:80px;right:80px;bottom:80px;height:120px;border-radius:24px;background:#1faa53;display:flex;align-items:center;justify-content:center;gap:20px;color:#fff;font-weight:700;font-size:48px">
<svg width="54" height="54" viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.3-.5 0-1 .2-3.2-.7-2.7-1.1-4.4-3.8-4.5-4-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.4.4c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.8-.1 1.4z"/></svg>
+91 97113 08884</div></body></html>'''
async def main():
    async with async_playwright() as p:
        b = await p.chromium.launch(); pg = await b.new_page(viewport={'width':1200,'height':1200})
        for part in I:
            await pg.set_content(page(part)); png = await pg.screenshot()
            Image.open(io.BytesIO(png)).convert('RGB').save(f'img/lenovo-laptop-{part.replace("laptop-","")}-cost.webp', 'WEBP', quality=86)
        await b.close()
asyncio.run(main())
