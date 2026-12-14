"""Convierte contenido/articulos/<id>.html en un JSON {id: {titulo, contenido}}."""
import json
import pathlib
import re
import sys

salida = {}
for f in sorted(pathlib.Path('contenido/articulos').glob('*.html')):
    texto = f.read_text(encoding='utf-8')
    m = re.match(r'<!-- titulo: (.*?) -->\n', texto)
    if not m:
        sys.exit(f'{f}: falta la línea <!-- titulo: ... -->')
    salida[f.stem] = {'titulo': m.group(1).strip(), 'contenido': texto[m.end():].strip()}

json.dump(salida, sys.stdout, ensure_ascii=False)
print(f'{len(salida)} artículos', file=sys.stderr)
