# Слоти брендів

Логотипи сторонніх брендів (месенджери, соцмережі, банки, платіжні системи, крипто) у пакет **не намальовані** — це чужі товарні знаки, їх беруть лише з офіційних джерел.

Як підключити: покладіть офіційний SVG у `brands/svg/<ключ>.svg` (ключі — у `brands.json`). Далі:

- PHP: `echo dvi_brand('telegram');` — бере файл, якщо він є; інакше показує заміну (загальна іконка на кольорі бренду + підказка з назвою).
- JS: `DVI.brand('telegram')`; офіційний SVG можна зареєструвати рядком: `DVI.brandSvg('telegram', '<svg…>')`.

Де брати: брендбуки/press kit самих компаній (Telegram, Meta, Google, Cloudflare, Visa, Mastercard тощо). Дотримуйтесь їхніх правил (кольори, поля, мінімальний розмір).

| Ключ | Бренд | Колір | Заміна | Де в екосистемі |
|---|---|---|---|---|
| `telegram` | Telegram | `#229ED9` | `send` | боти, сповіщення, контакти |
| `viber` | Viber | `#7360F2` | `chat-phone` | контакти, розсилки |
| `whatsapp` | WhatsApp | `#25D366` | `chat-phone` | контакти, devolaris.com |
| `messenger` | Messenger | `#0084FF` | `chat` | контакти |
| `instagram` | Instagram | `#E4405F` | `image` | SMM, контакти |
| `facebook` | Facebook | `#1877F2` | `users` | Meta Ads, SMM |
| `youtube` | YouTube | `#FF0000` | `video` | контент |
| `tiktok` | TikTok | `#111111` | `video` | SMM |
| `linkedin` | LinkedIn | `#0A66C2` | `briefcase` | контакти |
| `x` | X | `#111111` | `megaphone` | SMM |
| `discord` | Discord | `#5865F2` | `chat-dots` | спільнота |
| `github` | GitHub | `#181717` | `code` | розробка, деплой |
| `google` | Google | `#4285F4` | `globe` | вхід Google, аналітика |
| `google-ads` | Google Ads | `#4285F4` | `megaphone` | маркетинг |
| `meta-ads` | Meta Ads | `#0866FF` | `megaphone` | маркетинг |
| `cloudflare` | Cloudflare | `#F38020` | `cdn` | CF.DeVolaris |
| `hetzner` | Hetzner | `#D50C2D` | `vps` | Cloud → VDS |
| `fastpanel` | FASTPANEL | `#2F86FF` | `panel` | Cloud → панелі |
| `wordpress` | WordPress | `#21759B` | `browser` | сайти |
| `opencart` | OpenCart | `#23A1D1` | `cart` | сайти |
| `monobank` | monobank | `#111111` | `card` | оплати |
| `privatbank` | ПриватБанк | `#6FB327` | `bank` | ERP → банки |
| `liqpay` | LiqPay | `#7AB72B` | `card` | оплати |
| `wayforpay` | WayForPay | `#1A2B49` | `card` | оплати |
| `visa` | Visa | `#1A1F71` | `card` | оплати |
| `mastercard` | Mastercard | `#EB001B` | `card` | оплати |
| `paypal` | PayPal | `#003087` | `wallet` | оплати |
| `binance` | Binance | `#F0B90B` | `crypto` | оплати криптою |
| `usdt` | Tether USDT | `#26A17B` | `crypto` | оплати криптою |
| `btc` | Bitcoin | `#F7931A` | `crypto` | оплати криптою |
| `novaposhta` | Нова пошта | `#DA291C` | `box` | ERP → накладні |
| `openai` | OpenAI | `#111111` | `sparkles` | AI-інтеграції |
| `anthropic` | Claude | `#D97757` | `sparkles` | AI-інтеграції |
| `figma` | Figma | `#F24E1E` | `pen-tool` | дизайн |
