| Домен | https | итоговый URL |
|---|---|---|
| izba24.by | 000 | https://izba24.by/ |
| minskgas.by | 200 | https://minskgas.by/ |
| 21vek.by | 000 | https://21vek.by/ |
| 100kotlov.by | 200 | https://100kotlov.by/ |
| gorodkotlov.by | 200 | https://gorodkotlov.by/ |
| hot.by | 200 | https://hot.by/ |
| teplodvor.by | 200 | https://www.teplodvor.by/ |
| ktl.by | 200 | https://ktl.by/ |
| sbg.by | 200 | https://sbg.by/ |
| capacity.by | 200 | https://capacity.by/ |
| agrox.by | 200 | https://agrox.by/ |
| mir-para.by | 200 | https://mir-para.by/ |
| teplolab.by | 200 | https://teplolab.by/ |
| mirkotlov.by | 200 | https://mirkotlov.by/ |
| santon.by | 200 | https://santon.by/ |
| kochegar.by | 200 | https://kochegar.by/ |
| santeh-help.by | 200 | https://santeh-help.by/ |
| gazterma.by | 200 | https://gazterma.by/ |
| torgynitri.by | 200 | https://torgynitri.by/ |
| landan.by | 200 | https://landan.by/ |
| santex-td.by | 200 | https://santex-td.by/ |
| termoline.by | 200 | https://termoline.by/ |
| economdom.by | 200 | https://economdom.by/ |
| kotelkov.by | 200 | https://kotelkov.by/ |
| kotelok.by | 403 | https://kotelok.by/ |
| kilpri.by | 000 | https://kilpri.by/ |

Проверено 30.11.2026 с IP вне Беларуси.

- **izba24.by** — хостинг в Беларуси (93.84.x), соединение сбрасывается до ответа; похоже на гео-фильтр. Ссылка на сайте уже есть, оставляем.
- **21vek.by** — таймаут по https, по http 403; крупный работающий магазин, блокирует зарубежные запросы. Оставляем.
- **kotelok.by** — страница Cloudflare «Sorry, you have been blocked» (403) — сайт работает, блокирует наш IP. Ставим ссылку.
- **kilpri.by** — сертификат не на этот домен, http → 302 на `start.hoster.by` (заглушка хостера). Сайт не работает — ссылку не выводим (как и в dealers.md).

Остальные 22 домена отвечают 200 по https, поэтому все ссылки — `https://`. Исключение — teplodvor.by: он перенаправляет на `https://www.teplodvor.by/`; ставим ссылку на домен без www, редирект отработает.
