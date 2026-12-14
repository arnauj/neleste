"""Genera las portadas animadas (SVG) de contenido/noticias/*.html en media/noticias/.

Cada artículo lleva una línea:
<!-- portada: motivo | antetítulo | línea 1 | línea 2 | subtítulo | paleta -->

motivo: ia, codigo, seguridad, lenguaje:<SIGLAS>, evento, nube, chip, git, movil, caida
paleta: indigo, cian, verde, naranja, rojo, violeta, rosa, gris

Uso: python3 contenido/generar-portadas.py   (después, capturas.js genera los PNG)
"""
import html
import pathlib
import re

RAIZ = pathlib.Path(__file__).resolve().parent.parent
ORIGEN = RAIZ / 'contenido' / 'noticias'
DESTINO = RAIZ / 'media' / 'noticias'

PALETAS = {
    'indigo':  ('#1e1b4b', '#312e81', '#818cf8', '#22d3ee'),
    'cian':    ('#083344', '#155e75', '#22d3ee', '#a5f3fc'),
    'verde':   ('#052e16', '#14532d', '#4ade80', '#bef264'),
    'naranja': ('#431407', '#7c2d12', '#fb923c', '#fde047'),
    'rojo':    ('#450a0a', '#7f1d1d', '#f87171', '#fdba74'),
    'violeta': ('#2e1065', '#4c1d95', '#c084fc', '#f0abfc'),
    'rosa':    ('#500724', '#831843', '#f472b6', '#fda4af'),
    'gris':    ('#0f172a', '#1e293b', '#94a3b8', '#38bdf8'),
}

E = html.escape


def motivo_ia(a, b):
    nodos = [(840, 130), (840, 250), (840, 370), (980, 90), (980, 190), (980, 310), (980, 410), (1110, 190), (1110, 310)]
    capas = [(0, 3), (0, 4), (0, 5), (1, 4), (1, 5), (1, 3), (1, 6), (2, 5), (2, 6), (2, 4),
             (3, 7), (4, 7), (4, 8), (5, 7), (5, 8), (6, 8)]
    s = []
    for i, (p, q) in enumerate(capas):
        (x1, y1), (x2, y2) = nodos[p], nodos[q]
        s.append(f'<line x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="{a}" stroke-opacity=".25" stroke-width="2"/>')
        s.append(f'<line class="flujo" style="animation-delay:{(i % 5) * .35:.2f}s" x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="{b}" stroke-width="3" stroke-linecap="round"/>')
    for i, (x, y) in enumerate(nodos):
        s.append(f'<circle cx="{x}" cy="{y}" r="22" fill="{a}" fill-opacity=".15" stroke="{a}" stroke-width="2"/>')
        s.append(f'<circle class="pulso" style="animation-delay:{i * .22:.2f}s;transform-origin:{x}px {y}px" cx="{x}" cy="{y}" r="9" fill="{b}"/>')
    return '\n'.join(s)


def motivo_codigo(a, b):
    lineas = [(0, 150), (1, 210), (1, 120), (2, 180), (1, 90), (0, 60), (0, 170), (1, 130)]
    s = [f'<rect x="770" y="80" width="370" height="340" rx="18" fill="#0b1220" stroke="{a}" stroke-opacity=".5" stroke-width="2"/>',
         '<circle cx="798" cy="106" r="6" fill="#f87171"/><circle cx="818" cy="106" r="6" fill="#fbbf24"/><circle cx="838" cy="106" r="6" fill="#4ade80"/>']
    colores = [a, b, '#e2e8f0', a, '#fbbf24', b, '#e2e8f0', a]
    for i, (ind, w) in enumerate(lineas):
        y = 146 + i * 32
        x = 796 + ind * 26
        s.append(f'<rect class="tecleo" style="animation-delay:{i * .45:.2f}s;transform-origin:{x}px {y}px" x="{x}" y="{y}" width="{w}" height="12" rx="6" fill="{colores[i]}" fill-opacity=".9"/>')
    s.append(f'<rect class="cursor" x="800" y="398" width="10" height="18" fill="{b}"/>')
    return '\n'.join(s)


def motivo_seguridad(a, b):
    return f'''<g transform="translate(955 250)">
<circle class="onda" r="150" fill="none" stroke="{a}" stroke-width="2"/>
<circle class="onda" style="animation-delay:1.2s" r="150" fill="none" stroke="{a}" stroke-width="2"/>
<path d="M0-140 L110-95 V10 C110 85 55 125 0 148 C-55 125 -110 85 -110 10 V-95 Z" fill="{a}" fill-opacity=".14" stroke="{a}" stroke-width="4"/>
<rect x="-38" y="-12" width="76" height="62" rx="10" fill="{b}"/>
<path d="M-24-12 V-36 A24 24 0 0 1 24-36 V-12" fill="none" stroke="{b}" stroke-width="10"/>
<circle cy="14" r="8" fill="#0f172a"/><rect x="-3" y="14" width="6" height="20" fill="#0f172a"/>
<rect class="escaner" x="-118" y="-140" width="236" height="6" rx="3" fill="{b}" opacity=".8"/>
</g>'''


def motivo_lenguaje(a, b, siglas):
    tam = 120 if len(siglas) <= 2 else (96 if len(siglas) <= 3 else 72)
    return f'''<g transform="translate(955 250)">
<g class="orbita"><circle r="170" fill="none" stroke="{a}" stroke-opacity=".3" stroke-width="2" stroke-dasharray="6 10"/>
<circle cx="170" r="12" fill="{b}"/><circle cx="-120" cy="120" r="8" fill="{a}"/></g>
<g class="orbita-inversa"><circle r="128" fill="none" stroke="{b}" stroke-opacity=".25" stroke-width="2"/>
<circle cy="-128" r="9" fill="{a}"/><circle cx="90" cy="90" r="6" fill="{b}"/></g>
<rect x="-95" y="-95" width="190" height="190" rx="36" fill="{a}" fill-opacity=".18" stroke="{a}" stroke-width="3"/>
<text y="{tam * .35:.0f}" text-anchor="middle" font-size="{tam}" font-weight="800" fill="#fff">{E(siglas)}</text>
</g>'''


def motivo_evento(a, b):
    s = [f'<path class="foco" style="transform-origin:860px 60px" d="M860 60 L780 430 L940 430 Z" fill="{a}" opacity=".18"/>',
         f'<path class="foco foco-2" style="transform-origin:1050px 60px" d="M1050 60 L970 430 L1130 430 Z" fill="{b}" opacity=".18"/>',
         f'<rect x="760" y="420" width="390" height="16" rx="8" fill="{a}" fill-opacity=".5"/>',
         f'<circle cx="955" cy="330" r="46" fill="{b}" fill-opacity=".25" stroke="{b}" stroke-width="3"/>',
         f'<rect x="925" y="372" width="60" height="48" rx="10" fill="{b}" fill-opacity=".35"/>']
    for i in range(14):
        x = 780 + (i * 29) % 370
        s.append(f'<rect class="confeti" style="animation-delay:{(i * .37) % 3:.2f}s" x="{x}" y="70" width="10" height="16" rx="3" fill="{a if i % 2 else b}"/>')
    return '\n'.join(s)


def motivo_nube(a, b, caida=False):
    s = [f'<path d="M820 200 a60 60 0 0 1 110-40 a75 75 0 0 1 140 30 a50 50 0 0 1 -10 100 H840 a55 55 0 0 1 -20-90z" fill="{a}" fill-opacity=".18" stroke="{a}" stroke-width="3"/>']
    for i in range(3):
        y = 320 + i * 40
        s.append(f'<rect x="850" y="{y}" width="210" height="30" rx="8" fill="#0b1220" stroke="{a}" stroke-opacity=".6" stroke-width="2"/>')
        for j in range(3):
            color = '#f87171' if caida else b
            s.append(f'<circle class="led" style="animation-delay:{(i * 3 + j) * .17:.2f}s" cx="{1000 + j * 18}" cy="{y + 15}" r="5" fill="{color}"/>')
        s.append(f'<rect x="866" y="{y + 11}" width="90" height="8" rx="4" fill="{a}" fill-opacity=".35"/>')
    s.append(f'<line class="flujo" x1="955" y1="290" x2="955" y2="320" stroke="{b}" stroke-width="4" stroke-linecap="round"/>')
    if caida:
        s.append('<g class="alerta" style="transform-origin:1090px 150px"><circle cx="1090" cy="150" r="34" fill="#dc2626"/>'
                 '<path d="M1076 136 L1104 164 M1104 136 L1076 164" stroke="#fff" stroke-width="8" stroke-linecap="round"/></g>')
    return '\n'.join(s)


def motivo_chip(a, b):
    s = [f'<rect x="865" y="160" width="180" height="180" rx="22" fill="#0b1220" stroke="{a}" stroke-width="4"/>',
         f'<rect x="905" y="200" width="100" height="100" rx="12" fill="{a}" fill-opacity=".25"/>',
         f'<rect class="pulso" style="transform-origin:955px 250px" x="935" y="230" width="40" height="40" rx="6" fill="{b}"/>']
    for i in range(5):
        d = 185 + i * 32
        for (x1, y1, x2, y2) in [(865, d, 790, d), (1045, d, 1120, d), (d + 705, 160, d + 705, 85), (d + 705, 340, d + 705, 415)]:
            s.append(f'<line x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="{a}" stroke-opacity=".35" stroke-width="3"/>')
            s.append(f'<line class="flujo" style="animation-delay:{i * .3:.1f}s" x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="{b}" stroke-width="3" stroke-linecap="round"/>')
    return '\n'.join(s)


def motivo_git(a, b):
    s = [f'<path d="M820 250 H1130" stroke="{a}" stroke-width="5"/>',
         f'<path class="rama" d="M880 250 C930 250 930 140 990 140 H1060 C1100 140 1100 250 1130 250" fill="none" stroke="{b}" stroke-width="5"/>',
         f'<path class="rama" style="animation-delay:1s" d="M920 250 C960 250 960 360 1010 360 H1070" fill="none" stroke="{a}" stroke-opacity=".7" stroke-width="5"/>']
    for i, (x, y, c) in enumerate([(820, 250, a), (880, 250, a), (990, 140, b), (1060, 140, b), (920, 250, a),
                                   (1010, 360, a), (1070, 360, a), (1130, 250, b)]):
        s.append(f'<circle class="commit" style="animation-delay:{i * .3:.1f}s;transform-origin:{x}px {y}px" cx="{x}" cy="{y}" r="15" fill="#0b1220" stroke="{c}" stroke-width="5"/>')
    return '\n'.join(s)


def motivo_movil(a, b):
    s = [f'<rect x="870" y="60" width="200" height="390" rx="34" fill="#0b1220" stroke="{a}" stroke-width="4"/>',
         f'<rect x="935" y="76" width="70" height="14" rx="7" fill="{a}" fill-opacity=".4"/>']
    for i in range(9):
        x = 895 + (i % 3) * 52
        y = 120 + (i // 3) * 60
        s.append(f'<rect class="app" style="animation-delay:{i * .2:.1f}s;transform-origin:{x + 20}px {y + 20}px" x="{x}" y="{y}" width="40" height="40" rx="11" fill="{a if i % 2 else b}"/>')
    s.append(f'<rect x="895" y="320" width="150" height="100" rx="16" fill="{b}" fill-opacity=".2" stroke="{b}" stroke-opacity=".5"/>')
    s.append(f'<rect class="tecleo" style="transform-origin:910px 345px" x="910" y="340" width="110" height="10" rx="5" fill="{b}"/>')
    s.append(f'<rect class="tecleo" style="animation-delay:.6s;transform-origin:910px 375px" x="910" y="370" width="80" height="10" rx="5" fill="{a}"/>')
    return '\n'.join(s)


CSS = '''
.flujo{stroke-dasharray:14 400;animation:flujo 2.6s linear infinite}
@keyframes flujo{from{stroke-dashoffset:414}to{stroke-dashoffset:0}}
.pulso{animation:pulso 2.4s ease-in-out infinite}
@keyframes pulso{0%,100%{transform:scale(.7);opacity:.6}50%{transform:scale(1.25);opacity:1}}
.tecleo{animation:tecleo 4s ease-out infinite;transform:scaleX(0)}
@keyframes tecleo{0%{transform:scaleX(0)}25%,85%{transform:scaleX(1)}100%{transform:scaleX(1);opacity:0}}
.cursor{animation:parpadeo 1s steps(1) infinite}
@keyframes parpadeo{50%{opacity:0}}
.onda{animation:onda 2.4s ease-out infinite;transform-origin:0 0;opacity:0}
@keyframes onda{0%{transform:scale(.6);opacity:.7}100%{transform:scale(1.25);opacity:0}}
.escaner{animation:escaner 3s ease-in-out infinite alternate}
@keyframes escaner{from{transform:translateY(0)}to{transform:translateY(280px)}}
.orbita{animation:giro 18s linear infinite}.orbita-inversa{animation:giro 12s linear infinite reverse}
@keyframes giro{to{transform:rotate(360deg)}}
.foco{animation:foco 4s ease-in-out infinite alternate}.foco-2{animation-delay:-2s}
@keyframes foco{from{transform:rotate(-10deg)}to{transform:rotate(10deg)}}
.confeti{animation:confeti 3s linear infinite;opacity:0}
@keyframes confeti{0%{transform:translateY(0) rotate(0);opacity:1}100%{transform:translateY(330px) rotate(300deg);opacity:0}}
.led{animation:led 1.4s steps(2) infinite}
@keyframes led{50%{opacity:.25}}
.alerta{animation:pulso 1.2s ease-in-out infinite}
.rama{stroke-dasharray:420;stroke-dashoffset:420;animation:rama 5s ease-out infinite}
@keyframes rama{30%,90%{stroke-dashoffset:0}100%{stroke-dashoffset:0;opacity:0}}
.commit{animation:commit 5s ease-out infinite}
@keyframes commit{0%{transform:scale(0)}12%,90%{transform:scale(1)}100%{transform:scale(1);opacity:0}}
.app{animation:app 4s ease-out infinite}
@keyframes app{0%{transform:scale(0)}15%,85%{transform:scale(1)}100%{transform:scale(1);opacity:.2}}
.brillo{animation:brillo 6s ease-in-out infinite alternate}
@keyframes brillo{from{opacity:.35}to{opacity:.75}}
@media (prefers-reduced-motion:reduce){*{animation:none!important}.tecleo,.commit,.app{transform:none}.rama{stroke-dashoffset:0}.confeti{opacity:.8}}
'''


def portada(motivo, antetitulo, l1, l2, subtitulo, paleta):
    f1, f2, a, b = PALETAS[paleta]
    if motivo.startswith('lenguaje:'):
        dibujo = motivo_lenguaje(a, b, motivo.split(':', 1)[1])
    elif motivo == 'caida':
        dibujo = motivo_nube(a, b, caida=True)
    else:
        dibujo = globals()['motivo_' + motivo](a, b)
    tam1 = 64 if max(len(l1), len(l2)) <= 17 else (54 if max(len(l1), len(l2)) <= 21 else 46)
    ancho_pill = 34 + len(antetitulo) * 11.5
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 500" width="1200" height="500" font-family="system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif">
<style>{CSS}</style>
<defs>
<linearGradient id="fondo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{f1}"/><stop offset="1" stop-color="{f2}"/></linearGradient>
<radialGradient id="halo" cx=".8" cy=".5" r=".55"><stop offset="0" stop-color="{a}" stop-opacity=".45"/><stop offset="1" stop-color="{a}" stop-opacity="0"/></radialGradient>
<pattern id="puntos" width="26" height="26" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.4" fill="#fff" fill-opacity=".08"/></pattern>
</defs>
<rect width="1200" height="500" fill="url(#fondo)"/>
<rect width="1200" height="500" fill="url(#puntos)"/>
<rect class="brillo" width="1200" height="500" fill="url(#halo)"/>
<rect x="64" y="96" width="{ancho_pill:.0f}" height="38" rx="19" fill="{a}" fill-opacity=".2" stroke="{a}" stroke-opacity=".6"/>
<text x="{64 + ancho_pill / 2:.0f}" y="121" text-anchor="middle" font-size="17" font-weight="700" letter-spacing="1.5" fill="{b}">{E(antetitulo.upper())}</text>
<text x="64" y="{210 + (0 if l2 else 30)}" font-size="{tam1}" font-weight="800" fill="#fff" letter-spacing="-1">{E(l1)}</text>
<text x="64" y="{210 + tam1 + 10}" font-size="{tam1}" font-weight="800" fill="{b}" letter-spacing="-1">{E(l2)}</text>
<text x="64" y="{210 + tam1 * 2 + 46}" font-size="24" fill="#e2e8f0" fill-opacity=".85">{E(subtitulo)}</text>
<text x="64" y="452" font-size="16" font-weight="700" letter-spacing="2" fill="#fff" fill-opacity=".45">NELESTE · NOTICIAS</text>
{dibujo}
</svg>
'''


def main():
    DESTINO.mkdir(parents=True, exist_ok=True)
    n = 0
    for f in sorted(ORIGEN.glob('*.html')):
        texto = f.read_text(encoding='utf-8')
        m = re.search(r'<!-- portada: (.*?) -->', texto)
        if not m:
            raise SystemExit(f'{f.name}: falta la línea de portada')
        partes = [p.strip() for p in m.group(1).split('|')]
        if len(partes) != 6:
            raise SystemExit(f'{f.name}: la portada necesita 6 campos')
        slug = f.stem[11:]
        (DESTINO / f'{slug}.svg').write_text(portada(*partes), encoding='utf-8')
        n += 1
    print(f'{n} portadas en {DESTINO}')


if __name__ == '__main__':
    main()
