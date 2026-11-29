# DeVolaris ICON FONTS Pack 1.2.0.0

Власний набір іконок екосистеми DeVolaris. Для систем **від 12.5.0**. Версія 1.2 обʼєднує дві гілки 1.1.0 — екосистемну і GitHub `DeVolaris-IconFonts-Pack` (усі назви з обох працюють).

- **318 лінійних іконок** + **115 аліасів** — сітка 24×24, лінія 1.8, шрифт + SVG + спрайти.
- **66 кольорових іконок** (Color) — стани, перевірено/захист, пріоритет, точки, фінанси, мови; SVG + PNG 24/48/128 (для листів і ботів, де SVG не показується).
- **Kit** — бейджі `NEW/UPD/FIX/SEC…` (15), чипи статусів (53 станів у 7 групах), круглі кнопки-плитки, слоти брендів (34).

## Склад

| Тека / файл | Що всередині |
|---|---|
| `fonts/` | шрифт `DeVolaris Icons` — WOFF2, WOFF, TTF (U+E900–U+EA3D) |
| `css/dvi.css` | `.dvi .dvi-<назва>`, аліаси, розміри, `.dvi-spin`, кольори `.dvi-c-*` |
| `css/dvi-kit.css` | `.dvc` кольорові іконки · `.dvb` бейджі · `.dvs` чипи статусів · `.dvt` кнопки-плитки · `.dvbr` бренди; світла/темна тема |
| `svg/`, `svg-filled/` | лінійні іконки (stroke) і заливкою |
| `svg-color/`, `png/24·48·128/` | кольорові іконки |
| `badges/` | бейджі SVG + PNG@2x (для листів, PDF, ботів) |
| `sprite/dvi-sprite.svg`, `sprite/dvi-color.svg`, `sprite/systems/` | спрайти: усі лінійні, усі кольорові, по системах |
| `js/dvi.js`, `js/dvi-kit.js` | `DVI.svg()`, `DVI.color()`, `DVI.status()`, `DVI.badge()`, `DVI.tile()`, `DVI.brand()` |
| `php/dvi.php`, `php/dvi-kit.php` | `dvi()`, `dvi_btn()`, `dvi_color()`, `dvi_status()`, `dvi_badge()`, `dvi_tile()`, `dvi_brand()` |
| `map/ECOSYSTEM.md`, `map/ecosystem-map.json` | система → розділ / дія → іконка |
| `map/status-map.json` | статуси всіх систем: моніторинг, вузли ID, документи ERP, послуги Cloud, тікети, самотест, синхронізація |
| `brands/` | слоти логотипів (див. `brands/README.md`) |
| `demo/index.html`, `demo/kit.html` | демо лінійних іконок і Kit |

## Швидкий старт

```html
<link rel="stylesheet" href="css/dvi.min.css"><link rel="stylesheet" href="css/dvi-kit.min.css">
<i class="dvi dvi-radar"></i>  <span class="dvb dvb-new">NEW</span>
<span class="dvs dvs-ok"><svg class="dvc"><use href="sprite/dvi-color.svg#dvc-st-up"/></svg>Працює</span>
<button class="dvt" data-toggle aria-pressed="true" title="Не турбувати"><i class="dvi dvi-bell-snooze"></i></button>
```
```php
require 'php/dvi-kit.php';
echo dvi_status('monitor', $m['state']);   // up/down/paused/muted/snoozed/ignored/…
echo dvi_badge('fix') . ' Виправлено сітку';
echo dvi_tile('pause', 'Пауза', $paused, ['type' => 'submit', 'attrs' => 'name="act" value="pause"']);
```

## Що взято з референсів і чому

Зі скрінів і відео (набори емодзі Telegram, пункт керування iOS) взято **смисли й прийоми**, яких бракувало системам, — у власному стилі DeVolaris:
- стани з кольором і формою (✓ / ✕ / ⚠ / ℹ / ⏸ / zzz) → кольорові `st-*` для моніторингу, вузлів, самотесту, синхронізації;
- кейкап-бейджі `OK / NEW / FIX` → бейджі для «Що нового», каталогів і меню;
- «перевірено» (зубчаста печатка), пріоритет-ромби, кольорові точки → `verified*`, `prio-*`, `dot-*`;
- круглі скляні кнопки пункту керування → `.dvt` (пауза, «не турбувати», запис, без звуку);
- звук / мікрофон / запис, медіакнопки, сніжинка (заморожено), безліміт ∞, гривня ₴, подарунок, вогонь, корона, діамант, лайк/дизлайк.

Свідомо **не взято**: логотипи брендів і соцмереж, крипто-логотипи, банки й платіжні системи (чужі товарні знаки — для них слоти в `brands/`), військова й державна символіка, обличчя-емодзі, жести, їжа, ігрові написи, 18+ — у бізнес-адмінках вони зайві.

Build 202611290230. © DeVolaris Group. Див. `CHANGELOG.md`.
