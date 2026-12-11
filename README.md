# MERIT KVARS — meritkvars.uz (Laravel 10)

Сайт кварцевого песка: 3 языка (RU / UZ латиница / EN), главная, 5 внутренних страниц, 3 страницы продуктов,
форма заявки, `/admin/leads`. Перенесён с «чистого PHP» на Laravel 10 (PHP 8.1) — HTML страниц тот же.

## Структура
| Путь | Что там |
|---|---|
| `lang/{ru,uz,en}/site.php` | **все тексты сайта** — править здесь |
| `config/site.php` | телефон, почта, Telegram/WhatsApp; секреты берутся из `.env` |
| `routes/web.php` | адреса страниц и 301-редиректы со старого Yii-сайта |
| `app/Http/Controllers/SiteController.php` | страницы, SEO-данные (schema.org), sitemap.xml, 404 |
| `app/Http/Controllers/LeadController.php` | приём заявок → таблица `leads` + Telegram + e-mail |
| `app/Http/Controllers/LeadAdminController.php` | `/admin/leads` — список заявок и выгрузка CSV |
| `resources/views/` | Blade-шаблоны: `layouts/site`, `site/*`, `sections/*`, `partials/quote` |
| `public/assets/` | CSS, JS, картинки (WebP + JPEG), видео |

## Локально (OSPanel 5.4)
Домен `kvars` → папка `kvars\public` (добавлен в `userdata/profiles/Default_domains.txt`).
После перезапуска OSPanel сайт открывается на http://kvars/ru/. База: MySQL `kvars` (root без пароля).

## .env
- `DB_*` — база для таблицы `leads`.
- `TELEGRAM_BOT_TOKEN`, `TELEGRAM_CHAT_ID` — бот для заявок (через @BotFather). Пусто — не отправляется.
- `LEAD_EMAIL` и `MAIL_*` — письмо о заявке. Локально `MAIL_MAILER=log` (письма пишутся в `storage/logs`).
- `ADMIN_PASSWORD_HASH` — включает `/admin/leads`. Получить: `php artisan admin:hash "ПАРОЛЬ"` и вставить строку в `.env`.
- `SITE_BASE_URL` — канонический домен для canonical, hreflang, og:url и sitemap.xml.

## Запуск на хостинге (Apache, PHP 8.1+, MySQL)
1. Сделать бэкап старого сайта.
2. Залить проект; корнем домена сделать папку `public/`. `storage/` и `bootstrap/cache/` — доступны на запись.
3. `composer install --no-dev --optimize-autoloader`, скопировать `.env.example` в `.env`, заполнить, затем
   `php artisan key:generate`, `php artisan migrate --force`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
4. В `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://meritkvars.uz`.
5. Проверить: `/ru/`, `/sitemap.xml`, `/robots.txt`, отправить тестовую заявку.
6. Добавить сайт в Google Search Console и Яндекс.Вебмастер, отправить `sitemap.xml`.

`public/.htaccess` для хоста meritkvars.uz включает HTTPS и убирает www (на локальных доменах не срабатывает).
Правило Laravel «убрать слэш в конце» намеренно удалено: канонические адреса главной — `/ru/`, `/uz/`, `/en/`.

## Laravel 10 и безопасность
Laravel 10 больше не получает исправлений безопасности (известные уязвимости закрыты только в 12.76+ / 13.46+).
Composer такие версии блокирует, поэтому в `composer.json` стоит `"audit": {"block-insecure": false}`,
а `config.platform.php = 8.1.9` (как PHP в OSPanel 5.4). Когда будет PHP 8.2+ (на хостинге и локально) — обновить до Laravel 12.

## Проверить перед запуском (из исходного README)
- [ ] Часы работы «Пн–Сб, 9:00–18:00».
- [ ] Telegram/WhatsApp: ссылки ведут на номер +998 99 207 10 01 — есть ли на нём мессенджеры? Если у менеджера есть @username, заменить в `config/site.php`.
- [ ] Обещания: «ответ в течение рабочего дня», «даём пробу», «доставка по Узбекистану», экспорт (EN).
- [ ] «Сушка во вращающемся барабане» — взято из эко-протокола («горелка вращающегося смесителя»).
- [ ] Партнёр «Srong Rise» — так написано на старом логотипе; возможно, «Strong Rise».
- [ ] Фон главного экрана (`public/assets/img/hero-quarry.*`) и фото продуктов (`product-*.jpg/webp`) сгенерированы ИИ — лучше заменить реальной съёмкой (те же имена, 4:3, ~1600 px).
- [ ] Видео `kvars.mp4` — старое видео из шапки; лучше заменить реальной съёмкой карьера.
- [ ] Узбекский текст — вычитать носителем.
