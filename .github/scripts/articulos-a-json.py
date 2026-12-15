"""Genera el JSON para actualizar-articulos.php.

- contenido/articulos/<id>.html: artículos existentes ({id: {titulo, contenido}}).
- contenido/noticias/AAAA-MM-DD-<slug>.html: artículos nuevos, con cabecera de
  comentarios (titulo, fecha, categorias, etiquetas, extracto, portada).
"""
import html
import json
import pathlib
import re
import sys

existentes = {}
for f in sorted(pathlib.Path('contenido/articulos').glob('*.html')):
    texto = f.read_text(encoding='utf-8')
    m = re.match(r'<!-- titulo: (.*?) -->\n', texto)
    if not m:
        sys.exit(f'{f}: falta la línea <!-- titulo: ... -->')
    existentes[f.stem] = {
        'titulo': m.group(1).strip(),
        'contenido': texto[m.end():].strip(),
        'imagen': f'media/articulos/portadas/{f.stem}.jpg',
    }

nuevos = []
for f in sorted(pathlib.Path('contenido/noticias').glob('*.html')):
    texto = f.read_text(encoding='utf-8')
    cab = dict(re.findall(r'^<!-- (\w+): (.*?) -->$', texto, re.M))
    for clave in ('titulo', 'fecha', 'categorias', 'etiquetas', 'extracto', 'portada'):
        if clave not in cab:
            sys.exit(f'{f}: falta <!-- {clave}: ... -->')
    cuerpo = re.sub(r'^<!-- \w+: .*? -->\n', '', texto, flags=re.M).strip()
    slug = f.stem[11:]
    alt = cab['titulo']
    portada = (f'<figure class="nl-news-hero"><img src="/media/noticias/{slug}.svg" '
               f'alt="{html.escape(alt)}" width="1200" height="500" decoding="async"></figure>')
    nuevos.append({
        'slug': slug,
        'titulo': cab['titulo'],
        'fecha': cab['fecha'],
        'categorias': [c.strip() for c in cab['categorias'].split(',') if c.strip()],
        'etiquetas': [c.strip() for c in cab['etiquetas'].split(',') if c.strip()],
        'extracto': cab['extracto'],
        'imagen': f'media/noticias/{slug}.jpg',
        'contenido': portada + '\n' + cuerpo,
    })

comentarios_path = pathlib.Path('contenido/comentarios.json')
comentarios = json.loads(comentarios_path.read_text(encoding='utf-8')) if comentarios_path.exists() else {}

json.dump({'existentes': existentes, 'nuevos': nuevos, 'comentarios': comentarios}, sys.stdout, ensure_ascii=False)
print(f'{len(existentes)} existentes, {len(nuevos)} nuevos, {len(comentarios)} lotes de comentarios', file=sys.stderr)
