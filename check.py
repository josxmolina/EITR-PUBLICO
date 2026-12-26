from playwright.sync_api import sync_playwright
from pathlib import Path
import re
with sync_playwright() as pw:
 b=pw.chromium.launch(channel='chrome')
 page=b.new_page(reduced_motion='reduce')
 errors=[];network=[]
 page.set_default_timeout(4500)
 page.on('pageerror',lambda e: errors.append(str(e)))
 page.on('request',lambda r:network.append(r.url) if r.url.startswith('http') else None)
 for folder in sorted(Path('propuestas').iterdir()):
  k=folder.name[0]
  for w,h in [(1440,900),(768,1024),(390,844)]:
   page.set_viewport_size(dict(width=w,height=h))
   page.goto((folder/'index.html').resolve().as_uri())
   page.evaluate('document.fonts.ready')
   assert not errors,errors
   assert not re.search(r'€|precio|descuento|tarifa',page.inner_text('body'),re.I)
   assert page.evaluate('document.body.scrollWidth<=innerWidth')
   assert page.locator('video,iframe').count()==0
   assert page.locator('.floating > :not(.wa)').count()==0
   assert page.get_attribute('.wa','href').startswith('https://wa.me/34678085195?text=')
   page.evaluate("Promise.all(Array.from(document.images,i=>{i.loading='eager';if(i.src)return i.decode()}))")
   if w<=1100:page.click('.menu')
   page.click('[aria-controls=sub-programas]')
   assert page.is_visible('#sub-programas')
   page.click('[aria-controls=sub-programas]')
   if w<=1100:page.click('.menu')
   page.click('footer .finder')
   page.fill('dialog input','Australia')
   assert page.locator('.results a').count()>=2
   page.keyboard.press('Escape')
   page.click('#readBook')
   page.get_by_role('link', name='Consultar catálogo').click()
   assert page.locator('#counter').inner_text()=='1 / 8'
   page.go_back()
   page.locator('.crumb a[href="index.html"]').click()
   page.locator('.storyInvite a').click()
   for i in [3,6,7]:
    page.click(f'.highlights [data-clip="{i}"]')
    page.wait_for_function('document.querySelector("video")?.currentTime>0')
    page.keyboard.press('Escape')
    page.wait_for_selector('video',state='detached')
   page.click('.reel .library')
   assert page.locator('.libraryGrid button').count()==57
   page.click('.filters button:has-text("Familias")')
   assert page.locator('.libraryGrid button').count()==5
   page.keyboard.press('Escape')
   page.click('[data-voice="Docentes"]')
   page.click('.libraryGrid button')
   assert page.is_visible('#player .permission')
   page.keyboard.press('Escape')
   page.keyboard.press('Escape')
   page.locator('main a[href$="pagina=galeria"]').click()
   assert page.locator('[data-photo]').count()==15
   page.select_option('#place','Cork')
   page.locator('[data-photo]').first.click()
   before=page.get_attribute('.viewer img','src')
   page.keyboard.press('ArrowRight')
   assert page.get_attribute('.viewer img','src')!=before
   page.keyboard.press('Escape')
   page.locator('.crumb a[href="index.html"]').click()
   page.click('.compactPartners>details>summary')
   page.locator('#convenios summary').first.click()
   assert page.locator('#convenios details[open] li').count()==9
   page.click('footer a[href="#arriba"]')
   assert not errors and not network,(errors,network)
   print(k,w,'OK',flush=True)
 b.close()

