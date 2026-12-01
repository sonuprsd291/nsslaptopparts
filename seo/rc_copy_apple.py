COPY = {
'laptop-battery': dict(
 intro="A MacBook that shows \"Service Recommended\" next to the battery, shuts down at 20 to 30 percent, or no longer lasts a working day needs a new battery. We replace batteries in MacBook Air and MacBook Pro models, both Intel and Apple silicon.",
 found="Most MacBook batteries we replace have passed 1,000 charge cycles or dropped below 80 percent maximum capacity. On older Intel MacBook Pro models we also see swollen batteries that lift the trackpad or stop it clicking. Apple glues the cells into the top case, so they are removed with care to protect the keyboard and trackpad.",
 tip="Open System Settings, then Battery, then Battery Health (or hold Option and click the battery icon on older macOS) and note the cycle count and condition before you visit."),
'laptop-keyboard': dict(
 intro="Sticky, repeating or dead keys on a MacBook are fixed with a keyboard or top case replacement. The 2016 to 2019 butterfly keyboards are the ones we repair most, but spills on newer Magic Keyboard models are common too.",
 found="On butterfly keyboards a single crumb can stop a key working, and the switches cannot be cleaned out reliably. On every modern MacBook the keyboard is riveted to the top case, so the keyboard, palm rest and often the battery are replaced together. After a spill we always inspect the logic board, because liquid rarely stays in the keyboard.",
 tip="If you spilled a drink, shut the MacBook down, unplug it and keep it open upside down in a tent shape. Do not switch it on to check it."),
'laptop-screen': dict(
 intro="Cracked glass, black patches, lines, or a backlight that only works with the lid half open are fixed with a MacBook display replacement. Retina panels are bonded to the lid, so we replace the complete display assembly, matched to your model number.",
 found="Pressure cracks from a closed lid are the most frequent MacBook screen damage. On the 2016 and 2017 13 inch MacBook Pro, a \"stage light\" effect at the bottom of the screen comes from a worn display flex cable, which is sometimes repairable without a new panel. Stains on the anti-reflective coating, common on older Retina models, also call for a new display.",
 tip="Find your model number (for example A2337 or A2442) on the underside of the MacBook. Display assemblies are specific to each model."),
'laptop-motherboard': dict(
 intro="A MacBook that will not power on, shows no picture, or stopped working after a spill usually has a logic board fault. We repair MacBook logic boards at component level, which often saves the board, your data and a large replacement bill.",
 found="Liquid damage, failed power circuits and short-circuited components are the faults we see most on MacBook logic boards. On 2016 and later models the SSD is soldered to the board, so a component-level repair is often the only way to keep your files. Apple silicon boards are repaired the same way, with every repair tested under full load.",
 tip="Tell us honestly if the MacBook had liquid on it, and when. Liquid damage changes how we test the board and what we can recover."),
'laptop-fan': dict(
 intro="A MacBook Pro whose fan roars during light work, runs hot, or slows down under load needs a fan clean or replacement. MacBook Air models with M1, M2 or M3 chips have no fan at all, so heat problems on those have a different cause, which we diagnose.",
 found="Intel MacBook Pro models clog with dust in the fan and heatsink fins after a few years, especially when used on a bed or sofa. Cleaning and fresh thermal paste usually bring temperatures down. A fan that grinds, or a \"fan not detected\" result in diagnostics, means the fan is replaced.",
 tip="Check Activity Monitor for an app using a lot of CPU before booking. A runaway process can make a healthy fan run loud."),
'laptop-hinge': dict(
 intro="A MacBook lid that falls back on its own, feels loose, or wobbles when you type needs its hinge tension restored. On MacBooks the hinges are built into the display assembly, so the repair is planned around your exact model.",
 found="Loose MacBook hinges usually follow years of opening the lid from one corner, or a drop with the lid open. Light wear can sometimes be adjusted, but when the hinge is damaged it is replaced with the display assembly. We check the display cable at the same time, because a worn hinge often strains it.",
 tip="Open the MacBook with one hand from the centre of the front edge. It avoids twisting the hinges."),
'laptop-body': dict(
 intro="Dented corners, a bent bottom case or a cracked top case on a MacBook can be replaced with aluminium parts matched to your model and colour, such as Space Grey, Silver, Starlight or Midnight.",
 found="Drops onto a corner are the usual cause of MacBook body damage. A dent can bend the case enough to press on the battery or stop the lid closing flat, so we check both. The bottom case is a simple swap, while top case damage involves the keyboard and battery as well.",
 tip="Note the exact colour of your MacBook and the model number on the underside. Apple colours differ between generations."),
'laptop-speaker': dict(
 intro="Crackling, distorted or missing sound from MacBook speakers is fixed by replacing the speaker units. On the 16 inch MacBook Pro the speakers are a common wear point, and on most models they sit beside the battery or under the logic board.",
 found="Blown speakers from long periods at full volume cause most MacBook speaker repairs. Liquid can also reach the speakers through the keyboard. We test with headphones and the internal microphone first, so we know whether the speakers or the audio circuit on the logic board is at fault.",
 tip="Check Sound settings in System Settings and test with headphones. If headphones also sound wrong, tell us, because it points to a board fault."),
'laptop-hard-drive': dict(
 intro="A MacBook that shows a folder with a question mark at startup, cannot install updates, or keeps running out of space may need storage work. What is possible depends on the model: older MacBooks take a replaceable SSD, newer ones have storage soldered to the logic board.",
 found="MacBook Air and Pro models from about 2013 to 2017 use a removable Apple SSD that can be replaced or upgraded. Models from 2018 onwards, including all Apple silicon MacBooks, have the SSD soldered to the board, so storage faults there are a logic board repair. We tell you which applies to your model before quoting.",
 tip="Make a Time Machine backup if your MacBook still starts. If it does not, ask us about data recovery before any repair."),
'laptop-hardware-repair-diagnostics': dict(
 intro="If your MacBook restarts on its own, shows a kernel panic, or has a fault you cannot pin down, a hardware diagnosis tells you exactly what is wrong before you pay for parts. We test with Apple Diagnostics and our own bench equipment.",
 found="Random restarts on MacBooks are often traced to a failing battery, a heat problem or a logic board fault, not software. Apple Diagnostics gives a reference code (for example PPT for battery faults), and we combine it with load and power testing to confirm the cause.",
 tip="Run Apple Diagnostics yourself: on Apple silicon hold the power button until Options appears, then press Command and D. On Intel Macs hold D while starting. Note any reference code."),
'laptop-touchpad': dict(
 intro="A MacBook trackpad that will not click, clicks on its own, or has a cursor that jumps can be repaired. The Force Touch trackpad on modern MacBooks has no moving click button, so a click that stops working usually has another cause.",
 found="On MacBooks a trackpad that feels raised or stops clicking very often sits above a swelling battery. We always check the battery first. Other causes are a damaged trackpad flex cable, liquid damage, or a failed Force Touch trackpad, which we replace as a unit.",
 tip="If the trackpad has lifted or the case no longer sits flat, stop charging the MacBook and bring it in. A swollen battery needs prompt attention."),
'laptop-power-button-jack-ic': dict(
 intro="A MacBook that will not charge, charges only from one port, or does not respond to the power button needs a charging port, power button or charging circuit repair. We repair USB-C, MagSafe 2 and MagSafe 3 models.",
 found="Worn or damaged USB-C ports and power surges that damage the charging circuit are the faults we see most. On some MacBooks the USB-C ports sit on a small separate board, which is a quicker repair, while on others they are part of the logic board. A dead power button is often a Touch ID or top case fault.",
 tip="Try a different Apple charger and cable, and every USB-C port, before you book. It helps us narrow the fault quickly."),
'laptop-headphone-jack': dict(
 intro="If headphones are not detected, sound only in one ear, or the MacBook keeps switching to headphone output with nothing plugged in, the headphone jack needs repair. Depending on the model, the jack sits on a small separate board or on the logic board.",
 found="A MacBook stuck in headphone mode is usually caused by lint or a bent contact inside the jack. A plug pulled out at an angle can also damage it. We clean or replace the jack and test output and the microphone afterwards.",
 tip="Gently check the jack for lint with a torch before booking. Do not push anything metal into it."),
'laptop-upgrade': dict(
 intro="Upgrading a MacBook depends on its age. Models from around 2013 to 2017 can take a larger SSD, while RAM has been soldered on all recent MacBooks and every Apple silicon model has both RAM and storage fixed to the board.",
 found="The upgrade we do most on MacBooks is fitting a larger SSD in 2013 to 2017 MacBook Air and Pro models, which also makes them much faster. For newer MacBooks we explain honestly what can and cannot be changed, so you do not pay for an upgrade that is not possible.",
 tip="Check About This Mac for your model year and memory before you contact us. It tells us straight away which upgrades your MacBook can take."),
}
