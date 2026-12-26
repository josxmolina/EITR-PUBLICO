from pathlib import Path
from playwright.sync_api import sync_playwright
import sys
root=Path(__file__).resolve().parent
out=root.parents[1]/'capturas'/'Fase-2-B'
def capture(p,width):
 p.set_viewport_size(dict(width=width,height=900 if width==1440 else 844))
 p.goto((root/'index.html').as_uri()+suffix)
 p.evaluate("document.fonts.ready")
 p.evaluate("Promise.all(Array.from(document.images,i=>{i.loading='eager';if(i.src)return i.decode()}))")
 p.wait_for_timeout(150)
 return p.screenshot(full_page=True)
with sync_playwright() as pw:
 b=pw.chromium.launch(channel='chrome')
 p=b.new_page(reduced_motion='reduce')
 errors=[]
 p.on('pageerror',lambda e: errors.append(str(e)))
 if 'base' in sys.argv:
  suffix=''
  for w in [1440,390]:
   (root/f'previa{w}.png').write_bytes(capture(p,w))
  sys.exit()
 pages=[('inicio','Inicio'),('programas','Programas'),('jovenes','Jóvenes'),('adultos','Adultos'),('formacion','Formación'),('familias','Familias'),('centros','Colegios y academias'),('destinos','Destinos'),('destino','Destino · Dublín'),('dublin','Programa · Verano en Dublín'),('experiencias','Experiencias'),('galeria','Galería fotográfica'),('sobre','Sobre EITR'),('catalogo','Catálogo digital'),('contacto','Contacto')]
 import re,json
 for i,(slug,title) in enumerate(pages,1):
  suffix='' if i==1 else '?pagina='+slug
  for w,d in [(1440,'Escritorio'),(390,'Movil')]:
   image=capture(p,w)
   folder=out/d
   folder.mkdir(exist_ok=True,parents=True)
   (folder/f'{i:02}-{slug}.png').write_bytes(image)
   if i==1:
    baseline=root/f'previa{w}.png'
    if baseline.is_file():
     from PIL import Image,ImageChops,ImageDraw
     from io import BytesIO
     prev,img=Image.open(baseline),Image.open(BytesIO(image))
     assert prev.size==img.size
     diff=ImageChops.difference(prev,img)
     print('Inicio',w,'diferencias',diff.getbbox())
     for item in p.locator('.city img').all():
      r=item.bounding_box()
      ImageDraw.Draw(diff).rectangle((r['x']-1,r['y']-1,r['x']+r['width']+1,r['y']+r['height']+1),fill=0)
     assert not diff.getbbox(),diff.getbbox()
   assert not errors,errors
   assert not re.search(r'descuento|precio|tarifa|€',p.inner_text('body'),re.I)
   assert p.locator('h1').count()==1
   assert p.locator('.floating > *').count()==1 and p.locator('.wa').count()==1
   assert p.locator('footer').count()==1
   for width in ([1440,1101,768] if w==1440 else [390,320]):
    p.set_viewport_size(dict(width=width,height=844))
    size=p.evaluate('document.body.scrollWidth')
    if size>width: print('ancho',slug,width,size)
  print(slug,'OK',flush=True)
 (out/'paginas.js').write_text('const paginas='+json.dumps(pages,ensure_ascii=False),encoding='utf8')
 b.close()


