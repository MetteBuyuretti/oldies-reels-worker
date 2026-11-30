"""Build a review fixture from captured public cards; does not execute PHP."""
import html
import json
from pathlib import Path

root = Path(__file__).resolve().parent
cards = json.loads((root / 'live-cards.json').read_text())
samples = [next(c for c in cards if '274' in c['title']),
           next(c for c in cards if 'Elvis Week' in c['title']),
           cards[0], cards[3], cards[2], cards[1]]
css = (root / 'baseline/style.css').read_text() + '\n' + (root / 'candidate/news-cards.css').read_text()
markup = []
for card in samples:
    fit = 'contain' if 'elvis' in card['image'].lower() or card['fit'] == 'contain' else 'cover'
    src, alt, title, url = [html.escape(card[k], quote=True) for k in ['image', 'alt', 'title', 'url']]
    bg = f'<img class="news-card-media-bg" src="{src}" alt="" aria-hidden="true">' if fit == 'contain' else ''
    mode, focal = ('is-blurfill', 'center center') if fit == 'contain' else ('is-cover', 'center 20%')
    markup.append(f'<article class="news-card"><a href="{url}"><figure class="news-card-media {mode}" style="--news-focal:{focal}">{bg}<img class="news-card-media-img" src="{src}" alt="{alt}"></figure><div><h3>{title}</h3><b>Haberi oku →</b></div></a></article>')
doc = '''<!doctype html><html lang="tr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Oldies Radyo — Haber Kartları Önizleme</title><style>''' + css + '''
.preview-note{padding:20px;background:#32151e;color:#f3e7ce;font:16px/1.5 sans-serif}.preview-note h1{font-size:26px}.news-archive-page .wrap{padding-top:24px;padding-bottom:24px}
</style><body><div class="preview-note"><h1>Haber kartları · Görsel düzeltme önizlemesi</h1><p>30 Kasım 2026 · Aday görünüm. Gerçek siteden alınan altı haber görseli ve başlığı. Bu dosya PHP veya WordPress staging testi değildir. Aylık banner bu parçanın dışında.</p></div><main class="news-archive-page"><div class="wrap article wide-article"><div class="news-card-grid">''' + ''.join(markup) + '</div></div></main></body></html>'
(root / 'preview.html').write_text(doc)
print(json.dumps({'fixture_cards': len(samples), 'meaningful_images': len(samples), 'decorative_images': sum('elvis' in c['image'].lower() or c['fit'] == 'contain' for c in samples), 'php_executed': False}))
