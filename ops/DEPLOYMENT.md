# Pilloway EU: эксплуатация и публикация

Локальная среда: EU http://127.0.0.1:8098, UA http://127.0.0.1:8099.
EU обслуживается из named volume `pilloway_eu_wordpress_data`; uploads и БД — отдельные существующие тома. Изменения исходников переносить командой `sudo python3 wordpress/ops/sync-local.py` из родительской папки проекта в WSL. Скрипт сохраняет uploads. Не удалять тома БД/uploads.

Снимок compose: `compose.local.yaml`. БД и runtime-конфигурация расположены вне Git. `wp-config.template.php` содержит конфигурацию домена, локального доступа и памяти 512M без ключей аутентификации. При использовании шаблона передать уникальные WORDPRESS_AUTH_KEY/SECURE_AUTH_KEY/LOGGED_IN_KEY/NONCE_KEY/AUTH_SALT/SECURE_AUTH_SALT/LOGGED_IN_SALT/NONCE_SALT через окружение; их нельзя копировать с другого сайта.

Для домена применить значения из `production.env.example`: PILLOWAY_HOME=https://pilloway.eu, WP_ENVIRONMENT_TYPE=production, WORDPRESS_DEBUG=0. Передать реальные пароли БД. Настроить DNS на целевой сервер, TLS на reverse proxy и доступ к WordPress только через этот proxy. PILLOWAY_HOME принимает только настроенный Host и задаёт HTTPS-ссылки. После импорта БД выполнить сериализованно-безопасный `wp search-replace 'http://127.0.0.1:8098' 'https://pilloway.eu' --all-tables-with-prefix --skip-columns=guid`, обновить home/siteurl и сбросить rewrite/cache. Пересоздать контейнер после изменения окружения.

Платежи: только EUR. Текущий фильтр EU допускает LiqPay и банковский перевод ISI. Доступность зависит от настроек WooCommerce, а production исключает тестовые шлюзы. Перед релизом проверьте доступные способы и обратный вызов на тестовом аккаунте. Если требуется WayForPay, сначала согласуйте и обновите список разрешённых шлюзов.

Аналитика: Meta ID задаётся WordPress option `pilloway_meta_pixel_id`; до предоставления EU ID скопированный UA ID не используется. CAPI token — только PILLOWAY_META_CAPI_TOKEN вне Git. GA4 — штатная настройка WooCommerce Google Analytics; EU GA4 ID ещё не предоставлен. TikTok ID не задан. GLA target audience содержит 27 стран ЕС.

Cookies: display-only по согласованному требованию, выбор хранится год, трекеры им не блокируются. Это информационная настройка, а не механизм блокирования трекеров до согласия. Реальное поведение описано в privacy policy на языках сайта.

Языки: сохранены все шесть. Валюта EUR не меняется со страной или языком. Доставка определяется существующими зонами; выбор страны не создаёт отсутствующий тариф. Бесплатная доставка полностью отключена во всех зонах и при любой сумме. Доставка — по тарифам перевозчика.

Бэкапы перед изменениями: ../backups/database-before-handoff-completion.sql (EU), ../../pilloway-ua/backups/database-before-handoff-cookie-completion.sql (UA). Восстановление БД выполнять отдельно от кода; не применять старые формулы P2 — новые правила в PRICING.md.

EU Google Shopping Feed формирует английские карточки в EUR. Feed URL берётся в WooCommerce → Google Shopping Feed, scope «только акции» возвращает 101 товар, весь каталог — 384. Целевые ссылки обычные: валюта на всех страницах EUR, параметр выбора страны не нужен. До загрузки в Merchant Center требуется подтвердить GTIN/MPN или их отсутствие у товаров.

Первый запуск на новом Docker-хосте: клонировать репозиторий в каталог wordpress, из wordpress/ops скопировать compose.local.yaml как ../compose.yaml, Dockerfile.wsl как ../Dockerfile.wsl и каталог apache в ../apache. Подготовить ../.env с production-настройками и скопировать wp-config.template.php в wordpress/wp-config.php. Запустить compose с override wordpress/ops/compose.production.yaml, затем выполнить sync-local.py. На НОВОМ пустом uploads-томе отдельно перенести содержимое wordpress/wp-content/uploads в /var/www/html/wp-content/uploads (обычная синхронизация кода uploads намеренно не заменяет). Импортировать финальный дамп БД, выполнить замену локальных URL и проверить HTTPS. Существующие тома не удалять. Эти шаги публикации ещё не выполнялись на сервере: доступ не предоставлен.


### Domain configuration (prepared, not deployed)

`ops/wp-config.template.php` and the local ignored `wp-config.php` now default to
`https://pilloway.eu` and `WP_ENVIRONMENT_TYPE=production`. Set database credentials
and unique salts via the documented environment variables before installation.
The local Compose configuration explicitly passes `PILLOWAY_HOME=` and
`WP_ENVIRONMENT_TYPE=local`, preserving localhost/approved preview URLs. Production
uses `ops/compose.production.yaml`, which explicitly fixes the canonical domain.
Do not copy local `.env` or a local database URL unchanged to production; follow
the database URL migration and verification steps above. No deployment performed.

## EUR-only migration
For a database that still needs conversion to EUR, back it up and run `php ops/apply-pricing.php`, then `php ops/verify-pricing.php` and `php ops/generate-feed.php` inside the WordPress container. Importing the new final SQL already includes this migration. Product prices are native EUR; no currency plugin is required. Historical orders retain their original currency.

## Доставка

Текущий код допускает самовывоз Nova Post в AT, CZ, DE, EE, ES, FR, HU, IT, LT, LV, NL, PL, RO, SK, GB и MD. Перед выпуском сверить зоны в WooCommerce с этим списком и проверить расчёт тарифа для реального тестового пункта выдачи. Скрипт `restrict-eu-countries.php` относится к старой схеме из 27 стран. Для существующего магазина использовать текущие зоны и проверять отсутствие бесплатных тарифов.

## Обновление витрины и EU30

1. На отдельной копии базы проверить три коллекции и связи Polylang для всех шести языков. Подтвердить текущие способы оплаты, зоны и параметры аналитики.
2. Перед выкладкой сделать резервную копию БД и записать текущий Git-коммит. Синхронизировать код и медиа. Перенести семь новых файлов и манифест из `wp-content/uploads/pilloway-landing-webp` в существующий uploads-том.
3. В контейнере EU запустить `php ops/activate-pilloway-theme.php`, чтобы подключить тему UA с существующим меню и подвалом EU. Затем запустить `php ops/apply-eu30.php --publish`. Команда создаёт или обновляет купон, публикует шесть связанных статей и сбрасывает кэш LiteSpeed. Без `--publish` новые статьи остаются черновиками. Повторный запуск сохраняет ID купона и статей.
4. Проверить обычную и акционную цену с EU30, корзину, быстрый и обычный checkout, отправку оплаченной покупки и фид в EUR. Для теста провайдера использовать тестовые настройки отдельно от production.
5. Для отката сначала вернуть тему Twenty Twenty-Five, затем восстановить предыдущий Git-релиз и состояние настроек и записей кампании из резервной копии. Если кампания была добавлена впервые, перевести статьи в черновики и снять купон с публикации. Новые заказы сохранить. Очистить кэш.
