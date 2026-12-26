from pathlib import Path
from playwright.sync_api import sync_playwright
from urllib.parse import parse_qs,urlsplit
with sync_playwright() as pw:
 b=pw.chromium.launch(channel='chrome')
 page=b.new_page(reduced_motion="reduce")
 page.set_default_timeout(3000)
 errors=[]
 page.on('pageerror',lambda e: errors.append(str(e)))
 for folder in sorted(Path('propuestas').iterdir()):
  root=(folder/'index.html').resolve().as_uri()
  for slug in ['','sobre','familias','jovenes','centros','contacto','dublin']:
   page.goto(root+('?pagina='+slug if slug else ''))
   assert not errors,errors
   for width in [1440,390]:
    page.set_viewport_size(dict(width=width,height=850))
    page.evaluate('document.fonts.ready')
    page.evaluate("scrollTo(0,0);document.querySelector('.siteScroll').scrollTop=0")
    page.wait_for_timeout(70)
    result=page.evaluate("""[document.body.scrollWidth,Array.from(document.links).filter(a=>a.getAttribute('href').startsWith('#')&&!document.getElementById(a.hash.slice(1))).map(a=>a.hash),Array.from(document.images).filter(i=>!i.loading&&!i.naturalWidth).map(i=>i.src)]""")
    if result!=[width,[],[]]:print(slug,width,result,flush=True)
    wa=urlsplit(page.get_attribute('.wa','href'))
    assert wa.hostname=='wa.me' and wa.path=='/34678085195'
    if slug=='dublin':assert 'Dublín' in parse_qs(wa.query)['text'][0]
    if slug: assert page.locator('.crumb').count()==1
    if width==390:
     page.click('.menu')
     page.click('[aria-controls=sub-programas]')
     assert page.is_visible('#sub-programas')
     page.click('.menu')
    if slug in ['sobre','jovenes']:
     page.locator('[data-photo]').first.click()
     assert page.is_visible('.viewer')
     page.keyboard.press('Escape')
     page.wait_for_selector('.viewer',state='hidden')
    if slug=='contacto':
     page.select_option('form select:first-of-type >> nth=0',index=1)
     page.fill('textarea','Fechas')
     page.click('form button')
     assert page.inner_text('[role=status]')
    page.evaluate("scrollTo(0,0);document.querySelector('.siteScroll').scrollTop=0")
  page.goto(root)
  page.locator('a.city').first.click()
  page.get_by_role('link',name='Ver programa').click()
  page.click('.insideHero .btn')
  assert page.input_value('#programa')=='23'
  page.click('header a:first-child')
  assert page.locator('.hero').count()==1
  print(folder.name,'OK',flush=True)
 assert not errors,errors
 b.close()
