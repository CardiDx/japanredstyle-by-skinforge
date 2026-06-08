# changes.md — woodmart-child

## Этап N+1 — Search overlay в header (command palette / full-screen)

**Дата:** 2026-06-08

---

### Задача
Переделать поиск в шапке: удобный search overlay, открывается по клику на кнопку
поиска. Desktop — центрированная command palette, mobile — full-screen. Фокус на
input при открытии, закрытие по X / клику на фон / Esc. Live-результаты товаров
WooCommerce, fallback — стандартный product search redirect. Не ломать header,
mobile menu, cart, account, wishlist.

### Что было (проблема)
Три конфликтующих обработчика висели на одной кнопке `#headerSearchBtn`:
- `layout.js` — inline-expand поле + redirect `/?s=…&post_type=product`;
- `shop.js` — toggle open/close;
- `main.js` — **redirect на `search.html`** (которого нет в WP) + `focus` на input
  уводил со страницы. Активно ломал поиск.

### Что сделано
**Переиспользован существующий рабочий бэкенд** — AJAX `sf_product_search`
(`functions.php`), который уже рендерит карточки `.product-card` и отдаёт
`{html, total, has_more}`. Новой search-логики на сервере не создавалось.

- **`header.php`**: desktop inline-форма заменена на icon-кнопку-триггер
  (`#headerSearchBtn`), mobile-форма — на кнопку-триггер `#mobileSearchTrigger`
  (выглядит как input). Добавлена разметка overlay `#searchOverlay`
  (backdrop + panel + крупный input `placeholder="Search CS2 skins..."` +
  submit + close + results-грид + «View all» + подсказки Esc/Enter).
  В `window.sfSearch` добавлен `shopUrl`.
- **`js/layout.js`**: удалены старые `initDesktopSearch` / `initMobileSearch`,
  добавлен `initSearchOverlay`: open/close (X, backdrop, Esc), lock скролла,
  фокус на input, закрытие mobile-меню при открытии (+ сброс его inline
  `overflow`), debounce 280мс, live-запрос к `sf_product_search` (8 шт),
  гонки запросов через `reqId`, состояния loading/empty/count.
  Enter / Submit / «View all» → нативный redirect `?s=…&post_type=product`
  (пусто → shop). Поиск работает даже если AJAX недоступен.
- **`js/main.js`, `js/shop.js`**: удалены конфликтующие `initHeaderSearch`
  (включая вредный `search.html`-redirect).
- **`css/search.css`**: добавлены стили overlay во front-page стиле — dark card,
  red/orange accent, glow, film-grain noise, clip-path кнопки, hover/focus,
  кастомный scrollbar; результаты переиспользуют `.product-card`.
  Mobile (≤680px) — full-screen, input сверху, results ниже, крупные кнопки.
- **`css/style.css`**: стиль mobile-триггера `.header__mobile-search-trigger`
  (как fake-input, red accent); в правило скрытия иконок на мобиле добавлен
  `.header__icon-btn--search` (desktop-иконка поиска скрыта на мобиле — там свой
  триггер в меню).

### Не ломалось
- Cart / wishlist / account иконки, mobile-burger-меню, Steam-login — без изменений.
- Поиск ищет только товары (`post_type=product`), не посты.

### Файлы
| Файл | Изменение |
|------|-----------|
| `header.php` | Триггеры поиска (desktop/mobile) + разметка `#searchOverlay`; `shopUrl` в `sfSearch`. |
| `js/layout.js` | Старые search-IIFE → `initSearchOverlay` (overlay-контроллер + live AJAX). |
| `js/main.js` | Удалён конфликтный `initHeaderSearch` (`search.html`). |
| `js/shop.js` | Удалён конфликтный `initHeaderSearch` (toggle). |
| `css/search.css` | Стили search overlay (desktop palette / mobile full-screen). |
| `css/style.css` | Стиль `.header__mobile-search-trigger`; скрытие desktop-иконки поиска на мобиле. |

### Что проверить вручную
- [ ] Клик по кнопке поиска (desktop) открывает overlay по центру, фон затемнён
- [ ] Input получает фокус сразу; placeholder `Search CS2 skins...`
- [ ] Ввод ≥2 символов показывает live-карточки товаров; <2 — подсказка
- [ ] Enter / Submit / «View all» → страница результатов `?s=…&post_type=product`
- [ ] Закрытие по X, клику на фон, Esc
- [ ] Mobile: триггер в меню открывает full-screen overlay, меню закрывается,
      скролл не залипает после закрытия
- [ ] Header, cart, wishlist, account, burger — работают

### Доп. правка (по ходу)
- **Чекаут**: нативный `<select>` имел полупрозрачный фон → выпадающий список был
  нечитаемым. Задан сплошной тёмный фон контролу и `option` (`#14171f`, `!important`),
  выбранный/hover option — красный. Файл: `css/checkout.css`.

---

## Этап N — Редизайн страницы Checkout в стиле front page

**Дата:** 2026-06-08

---

### Задача
Обновить только внешний вид страницы `Checkout` в cyberskins / front-page стиле
(dark gaming, акцент `--cs-red`, glow/noise/cyber-эффекты, кнопки как на главной).
Вся функциональность WooCommerce checkout и payment logic — без изменений.

### Что сделано

**1. Шаблон `woocommerce/checkout/form-checkout.php` переписан.**
Старая версия использовала зелёный дизайн (`--c-green`, Bebas Neue), хардкодила
billing-поля вручную и **прятала** `#order_review` (а с ним и payment methods),
подставляя кастомную кнопку Place order.
Новый шаблон 1:1 повторяет структуру дефолтного WooCommerce-шаблона —
сохранены ВСЕ core do_action-хуки в том же порядке
(`woocommerce_checkout_billing/shipping`, `woocommerce_checkout_order_review`,
`woocommerce_before/after_checkout_form` и т.д.), поэтому поля, купон, order review,
**payment methods** и кнопка **Place order** рендерятся и работают нативно.
Добавлены только cyberskins-обёртки:
- compact hero (стиль About Us: заголовок + описание, без label, без `min-height:100vh`);
- 2-колоночный grid: слева billing/contact, справа order summary + payment;
- на mobile — 1 колонка.

**2. `css/checkout.css` переписан полностью** под нативную WooCommerce-разметку
в front-page стиле (токены `--cs-*` из layout.css, шрифты Barlow Condensed / Manrope /
Rajdhani, кнопки в стиле `.btn-cs`). Стилизованы:
- inputs, labels, select / select2 (country), чекбоксы;
- errors / notices (`.woocommerce-error/message/info`) — теперь **видимы** и оформлены
  (старый CSS прятал их `display:none !important`);
- coupon-форма (`.checkout_coupon`) и форма логина гостя;
- order review table (subtotal / total, total — крупный красный);
- payment methods (`#payment .payment_methods`, выбранный метод — красная рамка);
- кнопка `#place_order` — градиент red→orange, clip-path, shine-эффект;
- compact hero + 2-колоночный layout + responsive (≤980px → 1 колонка);
- film-grain + scanline фон (как на front page).
Блок thank-you (`ty-*`) перекрашен с зелёного на `--cs-red` для консистентности.

### Правки после ревью
- **Чекбоксы** (terms, create-account, ship-to-different) — кастомные: `appearance:none`,
  тёмный квадрат, при выборе градиент red→orange + белая галочка + glow
  (раньше `accent-color` перебивался стилями woodmart). Правила под `body.custom-checkout-active`.
- **`.woocommerce-info` / `-message` / `-error`** — усилена специфичность (`body.custom-checkout-active`),
  убрана иконка-«тофу» из `::before` (WC icon-font выгружен на checkout) — вместо неё
  цветная вертикальная полоса-акцент (red / green / orange).
- **Mobile-порядок**: сначала форма, затем summary + payment (`order: 1 / 2`).
  Раньше `order:-1` поднимал оплату над формой — исправлено.

### Не менялось
- Payment logic, набор полей, плагины — без изменений.
- `functions.php` (enqueue checkout.css + override form-checkout.php + kill woodmart/WC
  стилей на checkout) уже был настроен — не трогался.
- Parent Woodmart не трогался.

### Файлы
| Файл | Изменение |
|------|-----------|
| `woocommerce/checkout/form-checkout.php` | Переписан: нативная WC-структура + compact hero + 2-колоночный cyberskins layout. |
| `css/checkout.css` | Переписан под нативную WC-разметку во front-page стиле; thank-you перекрашен в красный. |

### Что проверить вручную
- [ ] Hero компактный (title + description), без label и без 100vh
- [ ] Desktop: 2 колонки (слева поля, справа summary+payment); Mobile: 1 колонка
- [ ] Inputs/labels/select/чекбоксы в тёмном стиле, focus — красная рамка с glow
- [ ] Country (select2) выпадающий список оформлен тёмным
- [ ] Купон сворачивается/раскрывается и применяется; форма оформлена
- [ ] Payment methods видны и кликабельны; выбранный — красная рамка
- [ ] Кнопка Place order красно-оранжевая с clip-path; заказ оформляется штатно
- [ ] Ошибки валидации (пустые обязательные поля) видны и красные
- [ ] Реальный заказ проходит до thank-you без ошибок (payment logic цел)

---

## Этап 1 — Перенос Home Page из cyberskins

**Дата:** 2026-06-07

---

### Что сделано

Перенесён дизайн главной страницы из `wp-content/themes/cyberskins/cs2-shop.html`
в тему `woodmart-child` через стандартный механизм WordPress-шаблонов.

---

### Созданные файлы

| Файл | Назначение |
|------|-----------|
| `front-page.php` | WordPress-шаблон главной страницы (используется автоматически при установке статической главной через Settings → Reading) |
| `css/home.css` | Все стили cyberskins для главной страницы (Hero, Categories, Hot Drops, Catalog, Blog, HIW, CTA). CSS-переменные вынесены в `:root` с префиксом `--hp-`. Стили `body` скоупированы через `body.home`. |
| `js/home.js` | Адаптированный cyberskins JS: 3D-тилт категорий, spark-частицы, counter-анимация, scroll-reveal, parallax орбов, stagger-анимация HIW, fav-toggle. |

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `functions.php` | Добавлена функция `artfolio_home_assets()` — условный enqueue `css/home.css` + `js/home.js` + Google Fonts через хук `wp_enqueue_scripts` с проверкой `is_front_page()`. Приоритет 999. |

---

### Принятые решения

1. **Шаблон: front-page.php** — стандартный WordPress-механизм для главной страницы. Не ломает Elementor (он работает только на страницах типа `page`, не на front-page шаблоне напрямую). Не затрагивает shop, cart, checkout, account.

2. **Header и Footer не изменены** — шаблон использует существующие `get_header()` / `get_footer()` из woodmart-child. Кнопка «Sell Your Skins» убрана (marketplace-функционал запрещён), заменена на «View Discounts».

3. **CSS-переменные** — переименованы с `--bg-0`, `--txt` и т.д. на `--hp-bg-0`, `--hp-txt` и т.д. для исключения конфликтов с переменными woodmart-child (`--c-bg`, `--c-green` и др.).

4. **Rarity-классы** — определены в `home.css`: `pc-restricted`, `pc-gold`, `pc-covert`, `pc-classified`, `pc-mil-spec`. Маппинг slug категории → класс редкости реализован в PHP-хелпере `cs_rarity_class()`.

5. **WooCommerce-интеграция**:
   - Hot Drops: сначала featured товары, fallback → последние 3 по дате, fallback → статические placeholder-карточки из дизайна.
   - Popular catalog: сначала по популярности (8 шт.), fallback → последние по дате, fallback → статические.
   - Categories: slug-маппинг на WooCommerce-категории с построением ссылок через `get_term_link()`. Изображения категорий берутся из `cyberskins/` папки.
   - Blog: последние 3 WordPress-поста, fallback → статические карточки из дизайна.

6. **Изображения** — ссылки на `wp-content/themes/cyberskins/` без копирования файлов. URL строится через `get_theme_root_uri() . '/cyberskins'`. Это валидный и безопасный подход — папка cyberskins остаётся на месте и используется только для ресурсов.

7. **Google Fonts** — подключены через `wp_enqueue_style()` только на главной: Rajdhani (500/600/700), Barlow Condensed (400/600/700/800), Manrope (400/500/600).

8. **Адаптивность** — добавлены @media-брейкпоинты: ≤1200px, ≤1024px (tablet), ≤640px (mobile). В cyberskins оригинале responsive-стилей не было.

9. **CTA Search** — форма отправляет `/?s=...&post_type=product`, что является стандартным WooCommerce-поиском.

---

### Как активировать шаблон

WordPress автоматически использует `front-page.php`, если в **Настройки → Чтение** установлено:
- «На главной странице отображать: Статическую страницу»
- Любая страница указана как «Главная страница»

Если главная страница ранее строилась через Elementor, проверьте настройки в **Настройки → Чтение** и убедитесь, что там выбрана страница (не «Последние записи»).

---

### Что нужно проверить вручную

- [ ] Открывается ли главная страница без PHP-ошибок (включить WP_DEBUG при проверке)
- [ ] Загружаются ли `home.css` и `home.js` в DevTools → Network (только на главной, не на shop/blog)
- [ ] Корректны ли ссылки категорий (ведут ли на WooCommerce-архивы)
- [ ] Отображаются ли реальные товары в Hot Drops и Popular sections (если товары есть в WC)
- [ ] Работают ли анимации (3D-тилт категорий, spark-частицы, counter, HIW reveal)
- [ ] Загружаются ли изображения из `/wp-content/themes/cyberskins/` (проверить в Network)
- [ ] Не сломан ли Elementor на других страницах (проверить страницу товара)
- [ ] Не сломан ли backend WordPress (проверить /wp-admin)
- [ ] Адаптивность на мобильном (≤640px)
- [ ] Конфликт CSS с woodmart-child style.css (особенно body-стили на других страницах)

---

### Возможные риски

| Риск | Уровень | Решение |
|------|---------|---------|
| body.home не срабатывает если WordPress не добавляет класс `home` к `<body>` | Средний | Проверить через DevTools. Если класс не добавляется — добавить вручную через `add_filter('body_class', ...)` |
| Конфликт CSS prod-card, btn-* с существующими стилями woodmart-child | Низкий | Классы уникальны для home-секций. Проверить в DevTools |
| Изображения из cyberskins/ не загружаются из-за прав доступа или htaccess | Низкий | Проверить 404 в Network. Альтернатива: скопировать файлы в woodmart-child/img/ |
| Google Fonts не загружаются в локальной среде OSPanel | Средний | Использовать self-hosted шрифты или добавить их в woodmart-child/css/ |
| WooCommerce wc_get_products() медленный запрос | Низкий | Добавить transient-кеш при необходимости |

---

### Что НЕ сделано (следующие этапы)

- Перенос шапки (header) в cyberskins-стиль (красный/оранжевый accentcolor vs текущий зелёный)
- Перенос footer в cyberskins-стиль (4-колонный grid vs текущий двухколонный)
- Страница Shop (catalog) в cyberskins-дизайне
- Страница товара в cyberskins-дизайне
- Анимация ticker (live price feed)
- Wishlist интеграция с cyberskins fav-кнопками

---

### Структура добавленных файлов

```
woodmart-child/
├── front-page.php       ← НОВЫЙ (этап 1)
├── css/
│   ├── home.css         ← НОВЫЙ (этап 1)
│   ├── layout.css       ← НОВЫЙ (этап 2)
│   └── about.css        ← ИЗМЕНЁН (этап 2 — About restyling)
├── js/
│   ├── home.js          ← НОВЫЙ (этап 1)
│   └── layout.js        ← НОВЫЙ (этап 2)
├── header.php           ← ИЗМЕНЁН (этап 2)
├── functions.php        ← ИЗМЕНЁН (этапы 1 и 2)
└── changes.md           ← ЭТОТ ФАЙЛ
```

---

## Этап 2 — About Page Restyling (v2)

**Дата:** 2026-06-07

### Что сделано

Полная переработка `css/about.css` и `skinforge-about-template.php` под стилистику cyberskins.
Применены правила для вторичных страниц (hero layout, без label, заголовки ≤ 2 строк).

### Правила для вторичных страниц (зафиксированы навсегда)

1. **Без `min-height`** на hero — высота определяется контентом
2. **Без label/eyebrow над заголовком** — никаких `about-hero__label`, `eyebrow` и т.д.
3. **Заголовки максимум 2 строки** — если длиннее — сокращать текст
4. **Hero центрированный** (не left+right split как на главной) — `text-align: center`, без правой колонки с изображением

### Новые CSS-компоненты (btn-cs, btn-cs-ghost)

Добавлены в `about.css`, переиспользуются на других вторичных страницах:

| Класс | Назначение |
|-------|-----------|
| `.btn-cs` | Основная кнопка: red-orange gradient, clip-path паралелограмм, shine sweep на hover |
| `.btn-cs-ghost` | Вторичная кнопка: transparent, border bdr2, тот же clip-path |

### Изменения в шаблоне skinforge-about-template.php

- Удалён `about-hero__label` (запрещён на вторичных страницах)
- Удалён `about-community__eyebrow` (запрещён)
- Hero изменён на центрированный layout (убрана правая колонка с изображением)
- Заголовки сокращены до 2 строк: «The CS2 Skin Store / Built Around You»
- Тексты обновлены (смысл сохранён, формулировки освежены)
- Кнопки заменены с `btn btn--green` / `btn btn--light` на `btn-cs` / `btn-cs-ghost`
- Убран inline `style="color:var(--c-green)"` с `<em>` — цвет теперь в CSS

### Изменения в about.css

| Элемент | Было (green) | Стало (cyberskins) |
|---------|-------------|-------------------|
| `.about-hero` background | `#111111` | `var(--cs-bg-0)` (#080A0E) |
| `.about-hero__label-bar` | `var(--c-green)` | `var(--cs-red)` |
| `.about-hero__heading em` | `var(--c-green)` | `var(--cs-red)` |
| `.about-hero__right::before` glow | `rgba(153,238,45,0.12)` | `rgba(245,34,45,0.14)` |
| `.about-hero__img` drop-shadow | green tint | red tint |
| `.about-why` background | `#111` | `var(--cs-bg-card)` (#0D1018) |
| `.about-why::before` divider | green gradient | red gradient |
| `.about-why__card:hover` border | `rgba(153,238,45,0.25)` | `rgba(245,34,45,0.3)` |
| `.about-why__card::before` top bar | `var(--c-green)` solid | `linear-gradient(cs-red → cs-orange)` |
| `.about-why__icon` bg/border | green | red |
| `.about-community` background | green-tinted gradient | `var(--cs-bg-1)` + subtle red radial |
| `.about-community__eyebrow` | `var(--c-green)` | `var(--cs-red)` |
| All headings font-family | `var(--font-display)` | `'Barlow Condensed', 'Rajdhani', sans-serif` |
| Body text color | `rgba(255,255,255,0.5)` | `var(--cs-txt2)` |

---

## Этап 2 — Стилизация Header и Footer

**Дата:** 2026-06-07

---

### Что сделано

Визуально переработаны header и footer в стиле CS2 skin store без изменения структуры шаблонов с нуля. Исправлена сломанная поисковая форма.

---

### Созданные файлы

| Файл | Назначение |
|------|-----------|
| `css/layout.css` | Глобальные визуальные улучшения header + footer: верхняя акцентная линия, semi-transparent фон при старте, green glow на icon-кнопках, Steam-кнопка с CS2 HUD-бордером, wishlist badge, footer разделитель, social card treatment |
| `js/layout.js` | Глобальный JS: расширяемый поиск (click-to-expand + submit), автоопределение активной ссылки nav по URL, мобильный поиск с корректным redirect |

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `header.php` | Исправлена search форма: добавлен `name="s"` input, `type="search"`, `id="headerSearchBtn"` на кнопку, action исправлен на `home_url('/')`, добавлен `post_type=product` hidden input. Мобильный поиск обёрнут в `<form>`, SVG заменён на `<button type="submit">` с классом `header__mobile-search-btn`. |
| `functions.php` | В массивы `$css_files` и `$js_files` функции `artfolio_assets()` добавлен `'layout'` — глобальная загрузка на всех страницах. |

---

### Что изменилось визуально

Стилистика полностью взята из `wp-content/themes/cyberskins/main.css` и `cs2-shop.html`.

**Header (maps к `nav#main-nav` из cyberskins):**
1. Фон — `rgba(8,10,14,0.92)` + `backdrop-filter: blur(24px)` — всегда тёмный (cyberskins nav никогда не прозрачный)
2. Nav links — Rajdhani, 13px, 600 weight, letter-spacing .1em, uppercase, цвет `#8B8F9A`, **красная** underline `#F5222D` (не зелёная)
3. Icon кнопки — 36×36, border `rgba(255,255,255,0.08)`, **красный** glow при hover `rgba(245,34,45,0.45)`
4. Cart badge — красный, круглый, с border outline `#080A0E` (точно как cyberskins `.nav-cart-count`)
5. Steam Login кнопка — `gradient(135deg, #F5222D, #FF6B00)`, clip-path скошенный, shine sweep анимация
6. Burger — красные bars при открытом мобильном меню
7. Mobile nav — тёмный `rgba(8,10,14,0.99)`, nav links Barlow Condensed, красный hover
8. Search input focus — красная рамка

**Footer (maps к `.site-footer` из cyberskins):**
1. Фон — `#0B0D12` (cyberskins `bg-1`)
2. Border-top — `rgba(255,255,255,0.07)` (cyberskins `var(--bdr)`)
3. Nav links — `#8B8F9A`, красная точка + indent появляется при hover (cyberskins `.footer-col-links a::before`)
4. Social links — 36×36 тёмные карточки, `font-size:0` (иконка без текста), красный hover glow
5. Selectors покрывают и fallback HTML (`footer__nav-link`) и реальный `wp_nav_menu` вывод (`.footer__nav-col li a`)

---

### Исправленные баги

| Баг | Решение |
|-----|---------|
| Desktop поиск не работал (нет `name="s"` input, action вёл на `/search`) | Добавлен `<input name="s">`, action исправлен на `home_url('/')`, `post_type=product` скрытый input |
| Mobile поиск перенаправлял на `search.html` (broken) | `layout.js` перехватывает Enter и клик, делает правильный WP redirect |
| Mobile поиск SVG был кликабельным по виду но без обработчика | Заменён на `<button type="submit">`, форма оборачивает весь блок |
| Активная nav-ссылка не подсвечивалась на страницах (класс не применялся) | `layout.js` автоматически добавляет `header__nav-link--active` по текущему pathname |

---

### Что нужно проверить вручную

- [ ] Header фон виден при старте страницы (до скролла) — `rgba(17,17,17,0.6)`
- [ ] Верхняя зелёная линия видна на всех страницах
- [ ] Поиск: клик на иконку раскрывает поле, Enter / повторный клик — переход на WooCommerce-поиск
- [ ] Мобильный поиск: Enter и кнопка перенаправляют на `/?s=...&post_type=product`
- [ ] Активная ссылка nav подсвечивается на правильных страницах
- [ ] Footer: верхняя зелёная градиентная линия видна
- [ ] Social links: зелёный hover виден
- [ ] Elementor на страницах товаров не сломан
- [ ] В DevTools Network — `layout.css` и `layout.js` грузятся на всех страницах (не только главной)
- [ ] Нет конфликтов с `body.home` стилями из `home.css` на главной

---

### Возможные риски

| Риск | Уровень | Решение |
|------|---------|---------|
| `.header::before` конфликтует с parent theme Woodmart если у него тоже есть `::before` на header | Низкий | woodmart-child header.php полностью заменяет шаблон, parent header не используется |
| `backdrop-filter` не поддерживается в Safari 14 и старее | Низкий | Graceful degradation — просто без blur, фон остаётся непрозрачным |
| `layout.js` переопределяет мобильный поиск но `main.js` тоже имеет мобильный поиск код | Низкий | `main.js` ссылается на `search.html` URL — этот код не срабатывает в WordPress (нет такого файла). `layout.js` загружается после `main.js`, добавляет корректные обработчики. |

---

## Этап 3 — FAQ Page Redesign

**Дата:** 2026-06-07

### Что сделано

Полная переработка `page-faq.php` под cyberskins стилистику. Удалены все inline стили, inline скрипты и зелёные цвета. Выделен отдельный CSS и JS файл. Применены правила вторичных страниц.

### Созданные файлы

| Файл | Назначение |
|------|-----------|
| `css/faq.css` | Все стили FAQ страницы: hero с glitch-анимацией, sticky tabs, accordion, CTA. Подключён глобально через массив `$css_files`. |
| `js/faq.js` | Аккордеон (JS max-height для плавной анимации), фильтрация по табам, IntersectionObserver scroll-reveal для групп и CTA. Подключён условно через `is_page_template('page-faq.php')`. |

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `page-faq.php` | Полный рерайт: убран `page-hero__eyebrow`, убраны `<style>` и `<script>` блоки, убраны `style=""` атрибуты. Hero → класс `faq-hero` (centered, no min-height). Кнопки → `btn-cs`. Ссылки → `var(--cs-red)` вместо `var(--c-green-light)`. |
| `functions.php` | В `$css_files` добавлен `'faq'`. Добавлен conditional `wp_enqueue_script` для `faq.js` через `is_page_template`. |

### Ключевые анимации

| Эффект | Реализация |
|--------|-----------|
| Glitch на заголовке | `@keyframes faqGlitch` — periodic text-shadow RGB-split + translateX, каждые ~9s |
| Slide-up heading | `@keyframes faqHeadIn` — translateY + skewX + letter-spacing на load |
| Fade-up subtitle | `@keyframes faqFadeUp` — opacity + translateY с delay 0.25s |
| Scan-lines в hero | `::before` с `repeating-linear-gradient` (как в about-hero) |
| Red radial glow | `::after` с `radial-gradient` из центра вверха |
| Accordion open | JS устанавливает `maxHeight = scrollHeight + 'px'` (точная высота, без lag) |
| Red left bar | `.faq-item.is-open::before` — 2px красная полоса + box-shadow glow |
| Plus → minus icon | Pure CSS `::before`/`::after` на `.faq-item__icon`, вертикаль исчезает при `is-open` |
| Group scroll-in | IntersectionObserver + `opacity: 0 → 1` + `translateY(18px → 0)` |
| CTA scroll-in | Аналогично группам, delay 0.1s |
| CTA top gradient | `::before` `linear-gradient(red)` появляется на hover |
| Sticky tabs | `position: sticky; top: var(--header-h, 80px)` |

### Правила вторичных страниц (подтверждены)

- Нет `min-height` на hero
- Нет label/eyebrow над заголовком (старый `page-hero__eyebrow` — удалён)
- Заголовок ≤ 2 строк: «Frequently Asked / Questions»
- Hero центрированный, без правой колонки

---

## Этап 4 — Shop Page Redesign (WooCommerce Archive)

**Дата:** 2026-06-08

---

### Что сделано

Полная переработка страницы `/shop/` (и архивов категорий товаров) под cyberskins стилистику.
Дизайн карточек товаров портирован с главной страницы. Фильтры — рабочие (WooCommerce-native).

---

### Созданные файлы

| Файл | Назначение |
|------|-----------|
| `woocommerce/archive-product.php` | Полный кастомный шаблон WooCommerce архива товаров. Перекрывает стандартный шаблон Woodmart parent. Работает для `/shop/` (`is_shop`) и `/product-category/…` (`is_product_category`). |

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `css/shop.css` | Полный рерайт: удалены зелёные цвета, устаревшие font-var переменные, старый hero. Добавлены: 7 rarity-классов (`.pc-ancient` … `.pc-exceedingly`), `.prod-card` стили (портированы из `home.css` с `--cs-*` токенами), cyberskins hero (compact, centered, faq-hero style), стили WC pagination + ordering, категорийный список, filter-actions (Apply/Reset), mobile filter sheet. |
| `js/shop.js` | Строка 99: селектор `.product-card[data-price]` → `.prod-card[data-price]`. `initFilterSheet()`: кнопка Apply теперь submits `#shopFilterFormMobile` form (server-side) вместо только JS `filterProducts()`. |
| `functions.php` | Добавлена глобальная функция `cs_get_rarity_class(WC_Product $product)` с 3-приоритетным маппингом (product_tag → pa_rarity attribute → category fallback) → 7 CSS-классов. Добавлен хук `woocommerce_product_query` → `cs_shop_apply_query_filters()` для фильтрации по `?min_price=X&max_price=Y` (meta_query `_price`) и `?filter_exterior=slug` (tax_query `pa_exterior`). |

---

### Архитектурные решения

1. **Шаблон: woocommerce/archive-product.php** — стандартный WooCommerce механизм override. НЕ вызываются `woocommerce_before_main_content` / `woocommerce_after_main_content` — чтобы Woodmart не добавлял свои wrappers.

2. **CSS prod-card в shop.css** — shop.css загружается глобально на всех страницах. На главной home.css загружается после и override `.prod-card` своими `--hp-*` переменными (значения идентичны `--cs-*`). На shop-странице только shop.css — корректное поведение.

3. **Категории — навигационные ссылки**, не GET-параметры. Клик на категорию ведёт на `/product-category/slug/`. WooCommerce-native подход, не требует кастомных хуков.

4. **Цена и Exterior — серверная фильтрация** через `?min_price=X&max_price=Y&filter_exterior=slug` + наш `woocommerce_product_query` хук. "Apply Filters" submits форму.

5. **Rarity — клиентская JS-фильтрация** через `data-rarity` атрибуты карточек. Рарити хранится в product tags или атрибуте `pa_rarity` — нет смысла делать сложный server-side запрос.

6. **AJAX add-to-cart** — для `is_type('simple')` и `is_in_stock()` продуктов: классы `add_to_cart_button ajax_add_to_cart` + `data-product_id`. WooCommerce автоматически обрабатывает AJAX на WC-страницах (`is_woocommerce()` = true). Для variable/OOS продуктов: обычная ссылка на карточку.

7. **Mobile filter sheet** — отдельная `<form id="shopFilterFormMobile">` с price + exterior. Apply submits её (server-side). Категории — scroll-chips. Rarity — только в desktop-sidebar.

---

### 7 Rarity-классов

| CSS-класс | Цвет | `--pc-accent` |
|-----------|------|--------------|
| `.pc-ancient` | Red | `#E30446` |
| `.pc-uncommon` | Cyan | `#02C5FF` |
| `.pc-legendary` | Purple | `#BD00FF` |
| `.pc-immortal` | Gold | `#FFDF34` |
| `.pc-rare` | Blue | `#0679E4` |
| `.pc-common` | Lavender | `#899DEE` |
| `.pc-exceedingly` | Orange | `#FF6E34` |

Каждый класс определяет `--pc-c` (border), `--pc-glow` (box-shadow), `--pc-hex` (hex gradient), `--pc-accent` (weapon type label, logo mark).

---

### Маппинг rarity — `cs_get_rarity_class()` (functions.php)

Приоритет:
1. **Product tags** — slugs: `ancient`, `uncommon`, `legendary`, `immortal`, `rare`, `common`, `exceedingly` / `exceedingly-rare`
2. **`pa_rarity` attribute** — те же slugs через `wp_get_post_terms`
3. **Категория fallback** — knives/knife → `pc-ancient`, gloves → `pc-legendary`, sniper → `pc-rare`, rifles → `pc-uncommon`, pistols/smgs/machineguns → `pc-common`, heavy → `pc-exceedingly`

---

### Фильтры и как они работают

| Фильтр | Тип | Механизм |
|--------|-----|---------|
| Категория | Навигация | Ссылка на WC category archive |
| Цена | Server-side | `?min_price=X&max_price=Y` → `meta_query _price` |
| Exterior | Server-side | `?filter_exterior=slug` → `tax_query pa_exterior` |
| Rarity | Client-side JS | `data-rarity` на `.prod-card` → `filterProducts()` |
| Поиск | Client-side JS (live) + Server-side (Enter) | JS live filter + WP `?s=term` |
| Sort | Server-side | WC native `woocommerce_catalog_ordering()` + `?orderby=…` |

---

### Что нужно проверить вручную

- [ ] `/shop/` открывается без PHP-ошибок
- [ ] Карточки товаров отображаются в `.prod-card` стиле (не в Woodmart дефолтном)
- [ ] Rarity-цвет (border, glow) соответствует классу карточки
- [ ] Фильтр цены: ввести диапазон → Apply → URL содержит `?min_price=X&max_price=Y` → grid обновляется
- [ ] Фильтр exterior: выбрать → Apply → URL содержит `?filter_exterior=slug` → grid обновляется
- [ ] Rarity-фильтр: выбрать Ancient → JS скрывает не-ancient карточки
- [ ] Клик на категорию в сайдбаре → переход на `/product-category/slug/`
- [ ] На странице категории sidebar показывает активную (красная левая полоса)
- [ ] WooCommerce pagination работает (Next/Prev страницы)
- [ ] WooCommerce ordering: сортировка по цене / популярности меняет порядок
- [ ] AJAX add-to-cart: клик "BUY" на simple product → не перезагружает страницу → появляется в корзине
- [ ] Mobile (< 1024px): sidebar скрыт, кнопка "Filters" видна
- [ ] Mobile: клик "Filters" → открывается bottom sheet
- [ ] Mobile: Apply в sheet → форма submits с price/exterior
- [ ] Desktop grid 3-4 колонки, tablet 3 колонки, mobile 2 колонки
- [ ] Elementor на product pages (single) не сломан
- [ ] `/wp-admin` работает нормально

---

### Структура шаблона archive-product.php

```
<main class="shop-page">
  <section class="shop-hero">          ← compact, centered, red glow
  <section class="shop-section">
    <div class="container">
      <div class="shop-toolbar">        ← search | filter toggle | WC ordering | WC result count
      <div class="shop-layout">
        <aside class="shop-filter">     ← sidebar: categories | price | rarity | exterior | apply/reset
        <div class="shop-grid-wrap">
          <div class="shop-grid">       ← .prod-card × N | .shop-empty
          <div class="shop-pagination"> ← woocommerce_pagination()
  <div class="filter-sheet">           ← mobile bottom drawer
```

---

## Этап 4b — Self-review fix: корректный bypass Woodmart + исправления

**Дата:** 2026-06-08

### Проблема

После реализации Этапа 4 страница `/shop-2` продолжала показывать старый Elementor-дизайн Woodmart вместо нового `archive-product.php`. Причина: метод `template_redirect + remove_filter` был семантически правильным, но Woodmart блокирует шаблон на уровне `has_custom_layout()` → `display_template()`, которая уже выводит весь HTML до того как наш `remove_filter` успевает помочь.

### Изменения

| Файл | Изменение |
|------|-----------|
| `functions.php` | Заменил `add_action('template_redirect', ...)` на `add_filter('woodmart_layout_id', ...)` — перехватывает ID до вызова `display_template()` |
| `css/shop.css` | Исправил путь к паттерну: `cyberskins/pattern-red.png` → `woodmart-child/img/pattern-red.png` |
| `functions.php` | Cart popup: `Bebas Neue` → `Barlow Condensed`, `Outfit` → `Manrope`, `#99ee2d` → `#F5222D` |

### Диагностика (корневая причина)

Через прямой запрос к БД установлено:
- `woocommerce_shop_page_id` был **пустым** → `is_shop()` всегда false → ни один фильтр не срабатывал
- Страница `/shop-2/` (ID: 103) была обычной WordPress-страницей с Elementor-контентом
- `wd_layouts_conditions: a:0:{}` — Woodmart Layouts не настроены

### Итоговый fix (три действия)

1. **БД**: `woocommerce_shop_page_id = 103` — теперь `/shop-2/` это WC shop page, `is_shop()` = true
2. **functions.php**: `woodmart_layout_id` filter — блокирует Woodmart Layouts (safety)
3. **functions.php**: `template_include` priority 25 — перехватывает ПОСЛЕ Elementor (priority 11)
   который переопределял шаблон обратно на `elementor_header_footer.php`

### Порядок фильтров `template_include`

```
priority 10 — WooCommerce    → archive-product.php (наш)
priority 11 — Elementor      → elementor_header_footer.php (перетирает WC!)
priority 20 — Woodmart       → pass (has_custom_layout = false)
priority 25 — НАШ ФИЛЬТР    → archive-product.php (финальная победа)
```

---

## Этап 3 — UX-фиксы Shop Page

**Дата:** 2026-06-08

### Что сделано

| # | Проблема | Решение | Файл |
|---|----------|---------|------|
| 2 | Sidebar фильтров имел скролл | Удалены `max-height`, `overflow-y: auto`, все scrollbar-стили из `.shop-filter` | `css/shop.css` |
| 3 | Карточки на shop и главной имели разный фон | Исправлены оба пути `cyberskins/pattern-red.png` → `woodmart-child/img/pattern-red.png` + добавлен `var(--hp-bg-card)` fallback в home.css | `css/home.css` |
| 3 | Запрещённый шрифт Rajdhani в home.css | Заменены все инстанции `'Rajdhani'` → `'Barlow Condensed'` | `css/home.css` |
| 4 | Фильтры требовали кнопку Apply | Удалена кнопка Apply из sidebar и mobile sheet. Мобильный шит автоматически закрывается после выбора чекбокса | `woocommerce/archive-product.php`, `js/shop.js` |

### Детали

**Sidebar scroll (Issue 2):**
`.shop-filter` — удалено 5 свойств: `max-height`, `overflow-y`, `scrollbar-width`, `scrollbar-color`, и оба `::-webkit-scrollbar` правила.

**Card background (Issue 3):**
- `home.css` line 402 (`.prod-card`): URL исправлен, добавлен `var(--hp-bg-card)` fallback — теперь идентично `shop.css`
- `home.css` line 627 (`.hd-card`): тот же фикс
- Все 8 инстанций `Rajdhani` → `Barlow Condensed` (было нарушение font rules)

**Auto-apply filters (Issue 4):**
- `archive-product.php`: удалена `<button type="submit" class="btn-cs filter-apply">` из sidebar
- `archive-product.php`: удалена `<button class="filter-sheet__apply">` из mobile sheet
- `shop.js` `initFilterSheet()`: удалён `applyBtn` handler; добавлен `cb.addEventListener('change', closeSheet)` для всех чекбоксов внутри sheet — фильтрация применяется мгновенно (через уже существующий `initFilterChecks()`), sheet закрывается

---

## Этап 4 — Полный редизайн лейаута Shop Page

**Дата:** 2026-06-08

### Что сделано

Sidebar полностью убран. Вместо него — горизонтальная фильтр-полоса над гридом.

| Файл | Изменение |
|------|-----------|
| `woocommerce/archive-product.php` | Переписан HTML-шаблон: sidebar убран, добавлен `.shop-topbar` (search + sort + count) и `.shop-filterbar` (горизонтальные фильтры) |
| `css/shop.css` | `.shop-toolbar`/`.shop-layout`/`.shop-filter` → `.shop-topbar` + `.shop-filterbar` + `.sfb-*` стили. Грид становится full-width (4→3→2 col) |
| `js/shop.js` | Полная перезапись: `initChips()` для rarity/exterior chips, `initPriceDropdown()` для панели цены, `filterProducts()` читает из `.sfb-chip.is-active` (desktop) + `.filter-check input:checked` (mobile) |

### Структура нового лейаута

```
[Hero — compact]
[.shop-topbar] — search | [sort + count + mobile-btn]
[.shop-filterbar (sticky)] — CategoryTabs | Sep | RarityChips | Sep | PriceDropdown | Sep | ExteriorChips | Reset
[.shop-grid (4 col)] — product cards
[.shop-pagination]
[.filter-sheet (mobile drawer)] — category links | rarity checkboxes | price range | exterior
```

### Компоненты filterbar

- **`.sfb-cats`** — nav-ссылки с `border-bottom` underline для активного (server-side переход по категории)
- **`.sfb-chip[data-rarity]`** — toggle chips, активируются по click → `filterProducts()` (client-side)
- **`.sfb-chip[data-exterior]`** — аналогично
- **`.sfb-price__btn` / `.sfb-price__panel`** — dropdown с price-range слайдером, закрывается по клику вне
- **`.sfb-reset`** — ссылка на clean URL (server-side сброс URL-параметров)


---

## Этап 5 — Discount Page

**Дата:** 2026-06-08

---

### Что изменено

Полный редизайн страницы `/discount/` (page ID 65) под общий стиль CS2 skin store. Elementor-шаблон с нерабочими custom-виджетами заменён самостоятельным PHP-шаблоном.

---

### Созданные файлы

| Файл | Назначение |
|------|-----------|
| `page-discount.php` | Полный PHP-шаблон Discount-страницы (автоматически подхватывается WordPress по slug "discount"; Elementor переопределён через template_include filter, priority 25) |

---

### Изменённые файлы

| Файл | Что изменено |
|------|-------------|
| `css/discount.css` | Полная перезапись: все `var(--c-green)` → `var(--cs-red)`, все `var(--font-display)` → `'Barlow Condensed'`, все `var(--font-body)` → `'Manrope'`. Добавлен btn-cs font-override. Секции: hero, featured-deal, disc-controls, disc-grid, disc-pagination, flash-deals, flash-card. |
| `js/discount.js` | Перезапись: убран fake countdown, убрана JS-сортировка (теперь server-side через URL), оставлены chip-фильтры (client-side DOM) и featured-deal wishlist toggle. |
| `functions.php` | Добавлен фильтр `cs_discount_page_template` (priority 25) — переопределяет template для страницы "discount" независимо от Elementor. |

---

### Архитектура Discount Page

#### Hero
- Компактный, `padding: 80px 0 56px`
- Без `min-height: 100vh`
- Без label/subtitle над заголовком
- Только h1 + p.desc

#### Deal of the Day
- Запрос: все sale-товары WooCommerce (`wc_get_product_ids_on_sale()`), выбирается тот, у которого наибольший % скидки
- Показывает: название, категорию, старую цену, новую цену, % скидки, кнопку Buy Now, кнопку Wishlist
- Изображение: плавающая CSS-анимация (float-weapon), glow под изображением
- **Fallback**: если нет sale-продуктов — секция скрыта

#### All Deals
- **Вывод**: WP_Query с `post__in = wc_get_product_ids_on_sale()`, только товары со скидкой
- **Сортировка (server-side)**: `?disc_sort=discount|price-asc|price-desc|popular`
  - `discount`: вычисляется в PHP (все продукты → usort → slice), т.к. WC не хранит % скидки как meta
  - Остальные: WP_Query с orderby meta_value_num
- **Пагинация**: `paginate_links()` с `?disc_page=N`, стилизована под cs-red
- **Chip-фильтры**: client-side, фильтруют уже загруженные карточки по `data-discount` / `data-price`

#### Flash Deals
- 4 случайных sale-товара (не включая Featured Deal), `orderby=rand`
- Стиль: красная полоса сверху карточки, "Ending soon" badge с пульсирующей точкой
- **НЕТ countdown-таймера** — нет данных о времени окончания скидки
  - Для реального таймера нужно: ACF-поле `deal_end_time` (timestamp) на каждом продукте
  - После добавления поля — подключить `data-countdown` атрибут + JS `initCardCountdowns()` из старого discount.js

---

### Данные, которых нет (что нужно для полной функциональности)

| Функция | Что нужно |
|---------|-----------|
| Реальный countdown для Flash Deals | ACF-поле `deal_end_time` (timestamp) на product. После — читать в PHP, передавать в `data-countdown` |
| Real-time смена Flash Deals по таймеру | Бэкенд-логика ротации или cron-задача |
| "Deal of the Day" по расписанию | ACF-поле `is_deal_of_day` (checkbox/date) или cron ротация |

---

### Что нужно проверить вручную

- [ ] `/discount/` открывается и отображает новый дизайн (не Elementor)
- [ ] Hero компактный, нет label над h1
- [ ] Deal of the Day появляется (если есть sale-товары)
- [ ] All Deals показывает только товары со скидкой
- [ ] Сортировка меняет URL и обновляет сетку
- [ ] Пагинация работает, активная страница выделена
- [ ] Flash Deals отображаются (если есть sale-товары)
- [ ] "Add to cart" в Flash Deals и обычных карточках работает → открывает корзину
- [ ] Wishlist на карточках и в Featured Deal работает
- [ ] Mobile layout (≤768px): картинка Deal of Day уходит наверх, грид 2 колонки
- [ ] Elementor и backend страницы не сломан (в /wp-admin/)
- [ ] Header и Footer не повреждены

---

### Риски

- Если нет продуктов со скидкой — страница покажет только Hero и empty state. Это ожидаемое поведение.
- `paginate_links()` с кастомным `?disc_page=` параметром не конфликтует с WP pagination, но нужно проверить что `$base_url` строится корректно при разных URL (с/без trailing slash, с другими GET-параметрами).
- Сортировка по `discount` требует загрузки всех sale-товаров в память PHP (post__in + WP_Query). При > 1000 товаров может быть медленно — рассмотреть добавление meta_value `_discount_pct` для быстрой DB-сортировки.

---

## Этап 7 — Discount Page полный редизайн (новый layout)

**Дата:** 2026-06-08

---

### Что изменено

Полный редизайн страницы `/discount/` — новый layout, который не похож на предыдущий.
Все `dsc-*` классы заменяют старые `disc-*`, `featured-deal__*`, `flash-card__*`.

---

### Изменённые файлы

| Файл | Что изменено |
|------|-------------|
| `page-discount.php` | Полная перезапись. Новые PHP-хелперы `dsc_rarity()` + `dsc_card()`. Карточки теперь используют `product-card` + `card-bg--*` (совпадают с front-page). Все секции переименованы: `dsc-hero`, `dsc-promo`, `dsc-bar`, `dsc-vault`, `dsc-urgent`. |
| `css/discount.css` | Полная перезапись. Убраны все старые классы. Новый дизайн: noise + scanlines на hero, split-panel promo (image left / info right), horizontal scroll strip для Flash Deals. |
| `js/discount.js` | Перезапись под новые классы. Добавлен `initStripScroll()` для "Scroll →" кнопки Flash Deals. |

---

### Новая архитектура

#### 1. Hero (`dsc-hero`)
- Compact, `padding-top: calc(var(--header-h) + clamp(40px,5vw,64px))`
- Без `min-height`, без label над h1
- Только title + desc + counter ("X active deals")
- Декорации: noise SVG overlay, CSS scanlines, `%` watermark

#### 2. Deal of the Day (`dsc-promo`)
- **Асимметричный split**: LEFT 55% тёмная панель с изображением (#040608), RIGHT 45% `var(--cs-bg-0)`
- Разделитель: диагональная красная линия (`skewX(-5deg)`, `1px`, gradient)
- Изображение: float-анимация + `drop-shadow(rgba(cs-red,0.55))`
- RIGHT панель: водяной знак `-XX%` (200px+, opacity 0.06), цена, badge, CTA
- Карточки: btn-cs (Buy Now) + btn-cs-ghost (Wishlist) + "In stock" pill

#### 3. Controls Bar (`dsc-bar`)
- Sticky, `top: var(--header-h)`
- Deal count (красный, Barlow Condensed) | Chips | Sort select
- Chip-фильтры: by discount % + price

#### 4. All Deals (`dsc-vault`)
- Карточки: `product-card` + `card-bg--*` (идентично front-page стилю из style.css)
- Rarity маппинг через `dsc_rarity()` — 7 классов
- Discount badge: `.dsc-pct` (красный, Barlow Condensed)
- 4 колонки → 3 → 2

#### 5. Flash Deals (`dsc-urgent`)
- **Горизонтальный scroll strip** (не 4-col grid)
- `scroll-snap-type: x mandatory`, fade-mask справа
- Кнопка "Scroll →" скрывается когда полоса в конце (JS)
- Карточки те же `product-card` — визуально идентичны All Deals

---

### Что нужно проверить

- [ ] `/discount/` открывается с новым дизайном
- [ ] Hero: compact, нет label, counter показывает количество сделок
- [ ] Promo: изображение слева, данные справа, красная диагональная линия видна
- [ ] All Deals: product-card с rarity-цветами, красный badge `-XX%` в левом верхнем углу
- [ ] Сортировка работает (URL меняется)
- [ ] Пагинация работает
- [ ] Flash Deals — горизонтальная полоса, прокручивается
- [ ] "Scroll →" кнопка работает и исчезает в конце
- [ ] Mobile (≤960px): promo стакается вертикально
- [ ] Mobile (≤640px): hero deco скрыт, strip по 75% ширины
- [ ] WooCommerce Add to Cart работает
- [ ] Backend и Elementor не сломаны

---

## Этап 8 — Single Product Page Redesign

**Дата:** 2026-06-08

---

### Что сделано

Полная переработка страницы отдельного товара (`/product/slug/`) под cyberskins стилистику.  
Elementor-шаблон ID 92 отключён. Вместо него — новый двухколоночный PHP-шаблон.

---

### Созданные/изменённые файлы

| Файл | Изменение |
|------|-----------|
| `woocommerce/single-product.php` | **СОЗДАН** — полный кастомный шаблон single product page |
| `css/product.css` | **ПОЛНОСТЬЮ ПЕРЕПИСАН** — новый cyberskins дизайн, все старые классы удалены |
| `js/product.js` | **ПОЛНОСТЬЮ ПЕРЕПИСАН** — sticky bar + product-page wishlist |
| `functions.php` | `use_elementor_template_for_products()` упрощён: теперь возвращает `woocommerce/single-product.php`. Добавлены shortcode-хендлеры `cs_float_bar` и `cs_spec`. |

---

### Архитектура шаблона

```
<main class="pp-page">
  <nav class="pp-breadcrumb">                       ← Home → Shop → Category → Product
  <section class="pp-hero">
    <div class="pp-hero__inner">                    ← CSS grid: auto 1fr (left/right)
      <div class="pp-visual">                       ← Sticky left column
        <div class="pp-visual__stage .{rarity}">    ← Rarity CSS class drives glow/border
          <div class="pp-visual__grid">             ← Decorative cyber grid
          <div class="pp-visual__glow">             ← Rarity-colored radial glow
          <img class="pp-visual__img">              ← WC product image, float animation
          <span class="pp-sale-badge">              ← Only if on_sale
          <button class="pp-visual__wish">          ← Wishlist (top-right of stage)
        <div class="pp-float-zone">                 ← ZONE 1: [cs_float_bar value="…"] — hidden if _cs_float empty
      <div class="pp-panel">                        ← Right column
        <div class="pp-panel__meta">                ← Category link + stock dot
        <h1 class="pp-panel__title">               ← Barlow Condensed, 800
        <div class="pp-price-block">                ← Old price + badge + current price
        <div class="pp-actions">                    ← btn-cs Buy + btn-cs-ghost Wishlist
        <div class="pp-trust">                      ← Instant Delivery / Secure / Verified
        <div class="pp-specs">                      ← ZONE 2: [cs_spec label="…" value="…"]
<div class="pp-sticky" id="ppSticky">               ← Fixed bottom bar, shows after Buy scrolls out
```

---

### Shortcode-зоны

Данные хранятся в WordPress Custom Fields (стандартный метабокс "Custom Fields") на каждом продукте:

| Meta-ключ | Shortcode | Описание |
|-----------|-----------|----------|
| `_cs_float` | `[cs_float_bar value="0.234"]` | Float-bar с wear-зонами и pointer |
| `_cs_specs` | `[cs_spec label="Exterior" value="FT"]` (можно несколько) | Строки Specifications |

Если мета-поле пустое — блок не рендерится (layout не ломается).

---

### Новые shortcodes (functions.php)

#### `[cs_float_bar value="0.234"]`
- Определяет wear-зону (FN/MW/FT/WW/BS) по числовому значению float
- Рендерит `.cs-float` с `.cs-float__track`, зонами и `.cs-float__pointer`
- CSS `.cs-float--{zone}` задаёт цвет

#### `[cs_spec label="Exterior" value="Field-Tested"]`
- Рендерит одну строку `.cs-spec-row` с label + value
- Несколько шорткодов подряд = несколько строк в Specifications

---

### Удалено из product page

- Блок "About this skins" (был в Elementor template ID 92)
- Блок "Skin spec" (был в Elementor template)
- Блок "Condition" с табами FN/MW/FT/WW/BS
- Весь Elementor-контент (template ID 92 более не используется для single product)

---

### Wishlist на product page (product.js)

`toggleWishlist()` из shop/store.js не работает на product page — использует `btn.closest('.product-card')`.  
Новый product.js содержит отдельный IIFE `initPPWishlist()`:
- Читает/пишет `sf_wishlist` localStorage (тот же ключ, тот же формат с `wcId`)
- Синхронизирует оба wishlist-кнопки (`.pp-visual__wish` и `.pp-actions__wish`) одновременно
- Обновляет header badge count
- Отправляет server-side AJAX `woodmart_wishlist_action`
- Диспатчит `sf:wishlist:changed` для синхронизации с другими компонентами

---

### Sticky bar (product.js)

- `IntersectionObserver` следит за `#ppBuyBtn`
- Когда кнопка выходит из viewport — `#ppSticky.is-visible` появляется (fixed bottom)
- Кнопка в sticky bar также вызывает `cewAddToCart()`

---

### CSS-компоненты (product.css)

| Компонент | Класс | Описание |
|-----------|-------|----------|
| Страница | `.pp-page` | Основной wrapper |
| Хлебные крошки | `.pp-breadcrumb` | Nav с `›` разделителями |
| Два столбца | `.pp-hero__inner` | CSS grid: `auto 1fr`, gap 48px |
| Изображение | `.pp-visual__stage` | Тёмный card с rarity glow + `ppFloat` анимация |
| Float-зона | `.pp-float-zone` | Под изображением |
| Заголовок | `.pp-panel__title` | Barlow Condensed, 800, `clamp(40px,5.5vw,72px)` |
| Цена | `.pp-price-block__current` | Barlow Condensed, 800, `clamp(44px,5vw,60px)` |
| Specs | `.pp-specs` | Card с красной полосой сверху |
| Float bar | `.cs-float` | Wear-track с 5 зонами и pointer |
| Spec row | `.cs-spec-row` | flex justify-between |
| Sticky | `.pp-sticky` | Fixed bottom, `transform: translateY(100%)` → `0` |

Responsive: 1100px / 960px (один столбец, sticky убирается) / 640px

---

### Что нужно проверить вручную

- [ ] Страница товара открывается с новым дизайном (не Elementor)
- [ ] Изображение товара отображается из WC product image field
- [ ] Rarity-класс (`.pc-ancient` и др.) применяется: glow/border меняется
- [ ] Float-анимация работает (изображение медленно покачивается)
- [ ] Хлебные крошки: корректные ссылки (Home → Shop → Category → Product)
- [ ] Категория товара и Stock status в meta-строке
- [ ] Цена: обычная или со скидкой (зачёркнутая + badge + новая)
- [ ] Кнопка Add to Cart (`#ppBuyBtn`): AJAX, не перезагружает страницу
- [ ] Wishlist-кнопки: клик → active state, повторный клик → убирает
- [ ] Wishlist синхронизируется в header badge
- [ ] Specs-блок: если `_cs_specs` не задан — показывает placeholder
- [ ] Float-зона: если `_cs_float` не задан — блок полностью скрыт
- [ ] Sticky bar: скроллируем вниз → появляется внизу экрана
- [ ] Sticky "Buy Now" вызывает AJAX add-to-cart
- [ ] Mobile (≤960px): один столбец, изображение сверху
- [ ] Cart / Checkout / Account — не сломаны
- [ ] wp-admin — работает

---

## Этап 6 — Blog и Contact страницы

**Дата:** 2026-06-08

---

### Что сделано

Переделаны страницы Blog (архив) и Contact в стилистику Cyberskins. Дизайн взят с главной (анимации, CSS-переменные, шрифты Barlow Condensed + Manrope, акцент `--cs-red`).

---

### Созданные файлы

| Файл | Назначение |
|------|-----------|
| `home.php` | Шаблон блог-архива. Автозагружается WordPress когда страница блога выбрана в Settings → Reading (Posts Page). Включает: компактный Hero, Featured Post (первый пост на стр.1), 2-колоночная сетка статей через `.blog-card`, Sidebar (Recent Posts, View All), пагинация через `paginate_links()`. |
| `page-contact-us.php` | Шаблон страницы Contact Us (slug: `contact-us`). Включает: компактный Hero, 2-колоночная сетка (инфо-блоки слева + форма справа). Динамический поиск CF7-формы через `get_posts(['post_type'=>'wpcf7_contact_form'])`. Fallback: нативная HTML-форма. |
| `css/contact.css` | Стили Contact страницы: hero с radial-glow, инфо-блоки с иконками, форм-карточка с красной полосой сверху, стилизация CF7 полей и кнопки (clip-path + shine-анимация). |

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `css/blog.css` | Дописаны стили `.blog-pg-*` для архива блога: Hero, Layout (grid: 1fr 300px), Featured Post, 2-col Posts Grid, Empty State, Pagination, Sidebar Widget, Sidebar List. Responsive: 1100px / 860px / 580px. |
| `functions.php` | Добавлен `'contact'` в массив `$css_files`. Добавлены два `template_include` фильтра с приоритетом 25: `cs_contact_page_template` (is_page('contact-us')) и `cs_blog_archive_template` (is_home()). |

---

### Принятые решения

1. **Sidebar query isolation** — данные сайдбара собираются в массив через отдельный `WP_Query` ДО входа в основной loop. После сбора данных вызывается `wp_reset_postdata()` — иначе глобальный `$post` ломается и `the_post()` в основном loop не работает.

2. **Featured post** — первый пост из основного loop на странице 1 отображается как large featured card (aspect-ratio 21/9, градиентный overlay, badges). Оставшиеся посты идут в 2-col grid через существующие `.blog-card` классы.

3. **CF7 form discovery** — ID формы не хардкодится. Поиск через `get_posts(['post_type'=>'wpcf7_contact_form'])`, fallback — нативный HTML form (показывается только если CF7 не активен или форм нет).

4. **template_include priority 25** — перекрывает Elementor (приоритет 11) и Woodmart (приоритет 20), не ломает WooCommerce shop/product страницы.

---

### Чеклист для проверки

- [ ] Blog страница (/blog/): Hero отображается, featured пост показан, grid статей 2 колонки, сайдбар справа, пагинация работает
- [ ] Contact страница (/contact-us/): Hero, инфо-блоки с иконками слева, форма справа, CF7 или нативный fallback
- [ ] Акцент везде красный (--cs-red), не зелёный
- [ ] Шрифты: Barlow Condensed для заголовков, Manrope для текста
- [ ] Header и Footer не повреждены
- [ ] Elementor и wp-admin работают

---

## Этап — Секция "You May Also Like" на Product Page

**Дата:** 2026-06-08

---

### Что сделано

На странице товара (`woocommerce/single-product.php`), под основным блоком товара
(после `.pp-hero`, перед `do_action('woocommerce_after_single_product')`), добавлена
новая секция **"You May Also Like"** — вывод **6 товаров** в дизайне карточек
front page / Shop (`prod-card`: dark card, rarity-glow, hex, hover-эффекты).

Товары подтягиваются **динамически из WooCommerce** (без хардкода ID).

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `functions.php` | Добавлена функция-хелпер `cs_pp_related_products( $product, $limit = 6 )` — формирует список товаров для секции. |
| `woocommerce/single-product.php` | Добавлена секция `.pp-related` с гридом из 6 карточек `prod-card` (title, price, sale price, rarity color, изображение, ссылка на товар, кнопка Buy, wishlist). Текущий товар исключён. |
| `css/product.css` | Стили секции `.pp-related` (заголовок, divider, адаптивный грид) + стили sale-цены `.prod-price__old` / `.prod-price__new`. |

> Новые CSS/JS-файлы не создавались. `product.css` уже подключается глобально
> через `artfolio_assets()` (массив `$css_files`), стили карточек `prod-card` /
> `pc-*` (rarity) уже грузятся из `shop.css` — переиспользованы как есть.
> Parent theme Woodmart не затрагивался.

---

### Как реализован вывод 6 товаров (логика)

Хелпер `cs_pp_related_products()` собирает товары по приоритету источников:

1. **Та же категория** — товары, у которых совпадает `product_cat` с текущим.
2. **Добор из общего каталога** — если из категории набралось меньше 6.
3. **Последний резерв** — если всё ещё меньше 6, разрешаются товары без
   featured-изображения (иначе они пропускаются в пользу товаров с картинкой).

Фильтры на каждом товаре:
- только `status = publish`;
- только `visibility = catalog` (видимые в каталоге) + `is_visible()`;
- только `is_purchasable()` (доступные к покупке);
- текущий товар всегда исключён (`exclude`);
- дубликаты исключаются (накопительный `exclude` между запросами).

Результат — `array_slice( $found, 0, 6 )`.

---

### Какой WooCommerce query/hook использован

- **`wc_get_products()`** (WooCommerce CRUD API) — основной запрос товаров
  с аргументами `status`, `visibility`, `category` (slugs), `exclude`,
  `orderby = date`, `return = objects`.
- **`wp_get_post_terms( …, 'product_cat' )`** — категории текущего и выводимых товаров.
- **`cs_get_rarity_class( $product )`** — существующий хелпер темы для rarity-класса
  (`pc-ancient` … `pc-common`), задаёт rarity-цвет/glow карточки.
- Никаких новых хуков/функционала — только чтение существующих товаров.
  Cart / checkout / account / Elementor / backend не затрагиваются.

---

### Адаптив

| Брейкпоинт | Карточек в ряд |
|-----------|----------------|
| Desktop ≥ 1281px | 6 |
| Desktop ≤ 1280px | 3 |
| Tablet ≤ 960px | 3 |
| Mobile ≤ 640px | 2 |

---

### Что проверить вручную

- [ ] Открыть любую страницу товара — под основным блоком есть секция "You May Also Like"
- [ ] Выводится ровно 6 товаров (если в каталоге их ≥ 7)
- [ ] Текущий товар НЕ присутствует в секции
- [ ] Сначала идут товары из той же категории, затем добор из общего каталога
- [ ] Карточки совпадают по стилю с Shop/Discount (dark, glow, hex, hover)
- [ ] Rarity-цвет карточки соответствует категории/тегу товара
- [ ] Если у товара есть скидка — показывается старая (зачёркнутая) и sale-цена + бейдж SALE
- [ ] Клик по карточке / кнопке Buy ведёт на страницу товара
- [ ] Адаптив: desktop 6/3, tablet 3, mobile 2 карточки в ряд
- [ ] Не сломаны: основной блок товара, Add to Cart, sticky buy bar, wishlist
- [ ] Cart / checkout / account / wp-admin / Elementor работают как прежде
- [ ] Если в каталоге < 6 товаров — секция показывает доступное количество без ошибок

---

## Этап — Редизайн Cart Page в стиле CS2 skin store

**Дата:** 2026-06-08

---

### Что сделано

Страница корзины полностью переоформлена в дизайн-язык Cyberskins (dark gaming,
accent `--cs-red`, glow, noise/scan-lines, clip-path кнопки) вместо дефолтной
WooCommerce-таблицы. Весь рабочий функционал WooCommerce сохранён — переопределены
только шаблоны и стили, все стандартные хуки/поля/нонсы оставлены как в ядре.

- **Hero** — компактный, в стиле About Us: только title + description, по центру,
  без eyebrow-label, без `min-height` (только padding), с red-glow и scan-line текстурой.
- **Layout** — 2 колонки: товары слева, Order Summary справа (sticky).
  На mobile — одна колонка.
- **Список товаров** — карточный layout (не таблица): image, title, price,
  quantity, subtotal, remove. На mobile строка превращается в stacked-карточку
  с подписями полей через `data-title`.
- **Order Summary** — subtotal, скидки по купонам, shipping/taxes/fees (если есть),
  итог (Total) с акцентом, кнопка checkout.
- **Coupon field** — стилизован (input + Apply ghost-кнопка).
- **Update cart** — стилизована (ghost-кнопка справа).
- **Checkout button** — компонент кнопки с front page (`btn-cs`: red→orange градиент,
  clip-path, shine-эффект на hover).
- **Empty cart** — премиальный empty-state: карточка с иконкой, сообщением и
  кнопкой «Browse Skins» (`btn-cs`).

---

### Изменённые / созданные файлы

| Файл | Изменение |
|------|-----------|
| `woocommerce/cart/cart.php` | **Создан.** Override шаблона корзины. Карточный layout товаров + 2-колоночная сетка (`.cs-cart-layout`). Сохранены все хуки, форма, qty-инпуты, remove-ссылки, coupon, update-cart, nonce. |
| `woocommerce/cart/cart-totals.php` | **Создан.** Override блока итогов. Заголовок «Order Summary», все строки итогов и хук checkout — как в ядре. |
| `woocommerce/cart/cart-empty.php` | **Создан.** Override empty-state. Сохранён хук `woocommerce_cart_is_empty` + логика «Return to shop». |
| `functions.php` | Упрощён `cs_cart_hero()` (хук `woocommerce_before_cart`): убран count-бейдж, теперь только title + description (стиль About Us). |
| `css/cart.css` | Полностью переписан под новую разметку `.cs-cart-*` + стили hero, totals, coupon, checkout-кнопки, notices, empty-state, адаптив. |

> Новые CSS/JS-файлы не создавались — `cart.css` уже подключён глобально через
> `artfolio_assets()`. Parent theme Woodmart не затрагивался (override в child-теме
> имеет приоритет над parent по стандартному механизму WooCommerce template loader).

---

### Какой WooCommerce template/hook использован

**Переопределённые шаблоны** (child-тема имеет приоритет над plugin и parent):
- `cart/cart.php` (база: WC core v10.1.0)
- `cart/cart-totals.php` (база: WC core v2.3.6)
- `cart/cart-empty.php` (база: WC core v7.0.1)

**Сохранённые хуки (функционал не нарушен):**
- `woocommerce_before_cart`, `woocommerce_before_cart_table`,
  `woocommerce_before_cart_contents`, `woocommerce_cart_contents`,
  `woocommerce_after_cart_contents`, `woocommerce_cart_actions`,
  `woocommerce_after_cart_table`, `woocommerce_before_cart_collaterals`,
  `woocommerce_cart_collaterals` (→ cart totals + cross-sells),
  `woocommerce_after_cart`.
- Totals: `woocommerce_before_cart_totals`, `woocommerce_cart_totals_before_shipping`/`after_shipping`,
  `woocommerce_cart_totals_before_order_total`/`after_order_total`,
  `woocommerce_proceed_to_checkout` (кнопка checkout), `woocommerce_after_cart_totals`.
- Empty: `woocommerce_cart_is_empty` (+ `wc_empty_cart_message`).

**Сохранённые функциональные элементы:**
- Форма `woocommerce-cart-form` с `action=wc_get_cart_url()` и `method=post`.
- Quantity-инпуты через `woocommerce_quantity_input()` с именем `cart[{key}][qty]`.
- Remove-ссылки через `woocommerce_cart_item_remove_link` + `wc_get_cart_remove_url()`.
- Купон: `name="coupon_code"` + `name="apply_coupon"`, gated `wc_coupons_enabled()`.
- Update cart: `name="update_cart"`.
- Nonce: `wp_nonce_field( 'woocommerce-cart' )`.
- Все фильтры `woocommerce_cart_item_*` (product, name, price, subtotal, quantity, thumbnail, class, visible, permalink).

> На пустой корзине дополнительно вызывается `do_action('woocommerce_before_cart')`,
> чтобы hero и notices отображались так же, как на заполненной. Дублей notices нет —
> `wc_print_notices()` очищает очередь после вывода.

---

### Адаптив

| Брейкпоинт | Поведение |
|-----------|-----------|
| Desktop ≥ 1101px | Товары слева (1fr) + totals справа (360px, sticky) |
| ≤ 1100px | totals-колонка 320px |
| ≤ 900px | Одна колонка, totals не sticky |
| ≤ 720px | Строки товаров → stacked-карточки, заголовки колонок скрыты, поля подписаны через `data-title` |
| ≤ 480px | Coupon/update-cart кнопки на всю ширину, удобные для тапа |

---

### Что проверить вручную

- [ ] `/cart/` открывается, hero компактный (title + description, по центру, без лишних блоков)
- [ ] Desktop: товары слева, Order Summary справа (sticky при скролле)
- [ ] Карточка товара: image, title (ссылка), price, quantity, subtotal, remove
- [ ] **Изменение количества** + кнопка **Update cart** пересчитывает корзину
- [ ] **Remove** удаляет товар, показывается notice, totals обновляются
- [ ] **Coupon**: ввод кода + Apply применяет скидку; строка скидки видна в Summary; удаление купона работает
- [ ] **Checkout button** ведёт на `/checkout/` и не сломан
- [ ] Shipping/taxes отображаются в Summary, если настроены
- [ ] **Empty cart**: пустая корзина показывает стилизованный empty-state + кнопку «Browse Skins»
- [ ] Notices (added/updated/removed/coupon) отображаются и выровнены по контейнеру
- [ ] Mobile (≤720px): одна колонка, строки-карточки с подписями, кнопки удобные для тапа
- [ ] Не сломаны: checkout, account, оплата (логика не менялась)
- [ ] Cross-sells (если настроены) отображаются в колонке Summary без поломок
- [ ] Акцент красный (`--cs-red`), шрифты Barlow Condensed / Manrope

---

## Этап — Единый фон сайта + переход на /cart из шапки

**Дата:** 2026-06-08

---

### Что сделано

1. **Единый цвет фона (убраны «разных фонов» косяки).**
   `body` использовал токен `--c-bg` (#111111), тогда как все секции страниц
   красятся в `--cs-bg-0` (#080A0E) — из-за этого в местах, не перекрытых
   секциями, проступали более светлые полосы другого цвета.
   Теперь `body` и `main` крашатся в `--cs-bg-0` (#080A0E) — канонический
   фон страницы по палитре cyberskins. Весь сайт в одном тоне.

2. **Шапка: клик по корзине → переход на `/cart`.**
   Иконка корзины в хедере раньше была `<button>`, открывавшая drawer-попап
   корзины (`toggleCustomCart` / basketPopup). Теперь это ссылка `<a>` на
   страницу корзины (`wc_get_cart_url()`), клик ведёт на `/cart`.

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `css/style.css` | `body` background: `--c-bg` (#111111) → `--cs-bg-0` (#080A0E). Добавлен `main { background: --cs-bg-0 }`. Токен `--c-bg` не менялся (используется как контрастный цвет текста в других местах). |
| `header.php` | Кнопка корзины заменена на ссылку `<a href="<?php wc_get_cart_url() ?>">` (fallback `/cart/`). Классы (`header__icon-btn--cart`, `header__cart-badge`) сохранены — бейдж количества работает. |
| `js/popups.js` | Из `initBasketPopup()` убрана привязка открытия drawer на `.header__icon-btn--cart`, чтобы клик чисто переходил на /cart. Close-хендлеры (кнопка/backdrop/Escape) сохранены — drawer по-прежнему открывается из add-to-cart (store.js). |

> Только child-тема. Parent Woodmart не трогался. Бейдж корзины и drawer
> при добавлении товара продолжают работать.

---

### Что проверить вручную

- [ ] На всех страницах фон единый тёмный (#080A0E), без светлых полос/бэндов
- [ ] Footer чуть темнее (#0B0D12) — это by design (палитра bg-1)
- [ ] Клик по иконке корзины в шапке → переход на `/cart`
- [ ] Бейдж количества на иконке корзины обновляется как раньше
- [ ] Drawer-корзина по-прежнему открывается при добавлении товара с карточки
- [ ] Кнопка закрытия drawer / backdrop / Escape работают

---

## Этап — Доработка popup добавления товара в корзину

**Дата:** 2026-06-08

---

### Что сделано

Переработан существующий popup `.custom-cart-popup__panel` (id `customCartPopup`),
который показывается после добавления товара в корзину. Был slide-in drawer справа —
стал **модальным окном по центру экрана** с overlay, в стиле front page
(dark card, accent `--cs-red`, glow, noise/scanlines, clip-path, hover, shine).

Второй дублирующий popup не создавался — доработан текущий.

В popup теперь есть для каждого товара:
- product image (кликабельна, ведёт на товар);
- product title (ссылка);
- price;
- **quantity control** (−/+ и ручной ввод) — меняет количество прямо в popup;
- **remove** — удаляет товар из корзины;
- общий **Total**;
- кнопка **Continue shopping** — закрывает popup;
- кнопка **Go to cart** — ведёт на страницу `/cart`.

Поведение:
- Popup открывается после успешного add to cart (как и раньше — через
  `openCustomCart()` в `cewAddToCart` + fallback `forceOpenCart`).
- Quantity и Remove работают через AJAX, после чего обновляются бейдж корзины,
  мини-корзина и содержимое popup.
- Закрытие: крестик, клик по overlay, Escape, Continue shopping.

Попутно убраны конфликтующие JS-привязки иконки корзины в шапке к popup
(в `fix_cart_button_script` и `fix_cart_completely`) — теперь иконка корзины
в хедере корректно ведёт на `/cart` (ссылка из прошлого этапа больше не
перехватывается этими скриптами).

---

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `functions.php` | Новый AJAX-хендлер `sf_update_cart_qty_ajax` (`wp_ajax[_nopriv]_sf_update_cart_qty`) — меняет количество позиции (`WC()->cart->set_quantity`, при 0 — remove). Глобальные JS-хелперы `csCartSetQty()` / `csCartRemove()`. Перерисован рендер позиций (`loadCartContents` — и локальный в `add_global_shop_scripts`, и авторитетный `window.loadCartContents` в `fix_cart_completely`, приоритет 999) с image/title/price/qty/remove. Новая разметка popup (header «Added to cart», footer с Continue shopping + Go to cart). Полностью переписан CSS `.custom-cart-popup*` под центрированное модальное окно. Убраны привязки `.header__icon-btn--cart` → popup. Упрощён `forceOpenCart` (не пересоздаёт старый drawer). |

> Работа только в child-теме. Новые плагины не ставились.

---

### Какие WooCommerce hooks / API использованы

- **`woocommerce_add_to_cart_fragments`** (`refresh_cart_fragments`) — НЕ менялся,
  ajax add to cart и фрагменты не тронуты.
- **`wp_ajax_*` / `wp_ajax_nopriv_*`** — кастомные эндпоинты темы:
  - `get_cart_contents` — данные позиций (image, name, price, quantity, url, key);
  - `sf_remove_cart_item` — удаление (`WC()->cart->remove_cart_item`);
  - `sf_update_cart_qty` — **новый**, изменение количества (`WC()->cart->set_quantity` + `calculate_totals`);
  - `get_cart_count`, `get_mini_cart` — обновление бейджа и мини-корзины.
- Все вызовы защищены nonce (`check_ajax_referer`).

---

### Что проверить вручную

- [ ] Добавление товара (shop card / single product / hot drops) открывает popup по центру с overlay
- [ ] В popup видны: картинка, название, цена, контрол количества, кнопка remove
- [ ] `−` / `+` и ручной ввод меняют количество; Total и бейдж корзины обновляются
- [ ] Уменьшение количества до 0 удаляет товар; remove тоже удаляет
- [ ] **Continue shopping** закрывает popup; **Go to cart** ведёт на `/cart`
- [ ] Закрытие по крестику, overlay и Escape работает
- [ ] Иконка корзины в шапке ведёт на `/cart` (не открывает popup)
- [ ] Бейдж количества и мини-корзина консистентны после действий
- [ ] Cart page и checkout не сломаны, ajax add to cart работает как прежде
- [ ] Mobile (≤520px): popup растягивается снизу, кнопки на всю ширину, удобно нажимать

---

## Этап — Кнопка "Buy" в карточке → добавление в корзину (вместо перехода на товар)

**Дата:** 2026-06-08

---

### Проблема
Клик по кнопке **Buy** (`.btn-prod-buy`) в карточке товара открывал страницу
товара — это была обычная ссылка без JS-обработчика.

### Что сделано
Кнопка Buy теперь **добавляет товар в корзину** и открывает popup корзины,
оставаясь на текущей странице. `href` сохранён как fallback (если JS отключён —
ссылка по-прежнему работает). Декоративные карточки на front page (без товара)
продолжают вести в магазин.

Реализация: делегированный обработчик на `.btn-prod-buy[data-product-id]` →
`window.cewAddToCart(btn, id)` (тот же путь, что у остальных add-to-cart кнопок),
после успеха открывается центрированный popup.

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `functions.php` | Новый `wp_footer` хендлер `cs_buy_button_add_to_cart` — делегированный click по `.btn-prod-buy` с `data-product-id`: `preventDefault` + `cewAddToCart`. |
| `front-page.php` | В `cs_render_prod_card` кнопке Buy добавлен `data-product-id`. |
| `page-discount.php` | Кнопке Buy добавлен `data-product-id`. |
| `woocommerce/archive-product.php` | В `$buy_btn` добавлен `data-product-id` (shop grid). |
| `woocommerce/single-product.php` | Кнопке Buy в «You May Also Like» добавлен `data-product-id`. |

> Декоративные карточки front page (Buy → ссылка на /shop, без `data-product-id`)
> намеренно не трогались — они продолжают вести в магазин.

### Что проверить вручную
- [ ] Клик Buy в карточке (front page / shop / discount / related) добавляет товар и открывает popup, НЕ уходя на страницу товара
- [ ] Бейдж корзины обновляется
- [ ] Декоративные Buy на главной по-прежнему ведут в магазин
- [ ] При отключённом JS Buy работает как ссылка (fallback)

---

## Этап — Оптимизация попапа корзины и бейджа (производительность)

**Дата:** 2026-06-08

---

### Проблема
1. Попап/корзина сильно лагали, кнопки (qty/remove) отвечали с задержкой.
2. Бейдж корзины при заходе на страницу показывал 0, потом через ~2с — реальное значение.

### Причины
- Каждое изменение количества / удаление делало **4 AJAX-запроса**
  (`sf_update_cart_qty`/`sf_remove_cart_item` + `updateCartCount` + `updateMiniCart` + `loadCartContents`).
- `updateMiniCart` рендерил тяжёлый `woocommerce_mini_cart()` даже когда виджета нет на странице.
- `get_cart_contents` вызывал дорогой `WC()->cart->calculate_totals()` на каждое открытие попапа.
- Попап открывался ещё и через `setTimeout(forceOpenCart, 1000)` — лишний фантомный повторный показ через 1 сек (хотя попап уже открывался сразу на успехе add-to-cart).
- Бейдж был захардкожен `0` в header.php и обновлялся AJAX-запросом на `DOMContentLoaded` → отсюда мигание 0 → N.

### Что сделано (оптимизация)
- **Бейдж рендерится сервером** в `header.php` (`WC()->cart->get_cart_contents_count()`) — мгновенно и всегда актуально, без мигания. Убран AJAX `updateCartCount()` на загрузке.
- **Optimistic UI** для qty/remove: интерфейс (количество, Total, бейдж) обновляется **мгновенно** из DOM, сервер синхронизируется в фоне **одним** запросом. Изменения количества **дебаунсятся** (300 мс) — серия кликов +/- = 1 запрос.
- Хелперы `csSetBadge`, `csCartDomRecalcTotal`, `csCartDomQtyTotal`; в карточку позиции добавлен `data-price` для пересчёта Total без сервера.
- `updateMiniCart()` теперь **no-op**, если на странице нет `.widget_shopping_cart_content` (не делает тяжёлый AJAX).
- `get_cart_contents` больше **не вызывает** `calculate_totals()` (Total считается на клиенте) — попап открывается быстрее.
- Удалён `setTimeout(forceOpenCart, 1000)` и обёртка над `cewAddToCart` — попап открывается сразу на успехе (все add-пути уже это делают).
- `loadCartContents` синхронизирует бейдж из `data.count`; add-to-cart делает оптимистичный +1 к бейджу.
- `woocommerce_add_to_cart_fragments` приведён к тому же виду бейджа (число или скрыт при 0).

### Изменённые файлы

| Файл | Изменение |
|------|-----------|
| `header.php` | Бейдж корзины рендерится сервером (реальное число, скрыт при 0). |
| `functions.php` | Optimistic qty/remove + дебаунс + 1 AJAX; хелперы бейджа/Total; `data-price` в рендере (оба `loadCartContents`); guard в `updateMiniCart`; убран `calculate_totals` из `get_cart_contents`; убраны 1-сек задержки открытия; синхронизация бейджа; оптимистичный бейдж в `cewAddToCart` и `.prod-cta`; убран on-load `updateCartCount`; `refresh_cart_fragments` под новый бейдж. |

### Что проверить вручную
- [ ] При заходе на любую страницу бейдж сразу показывает правильное число (без мигания 0→N)
- [ ] Кнопки +/- и remove в попапе реагируют **мгновенно**; Total и бейдж обновляются сразу
- [ ] Серия быстрых кликов +/- не лагает (один запрос после паузы), итог корректный на сервере
- [ ] Удаление последнего товара показывает empty state, бейдж → скрыт
- [ ] Попап открывается сразу после add-to-cart, без повторного «подскока» через секунду
- [ ] Бейдж остаётся корректным после действий и переходов между страницами
- [ ] Cart page (нативный WooCommerce) и checkout не сломаны; ajax add to cart и фрагменты работают

---

## Wishlist page redesign — CS2 skin store style (2026-06-08)

Полный редизайн страницы `/wishlist/` (page ID 140) в стилистике front page. Весь рабочий функционал wishlist сохранён — менялись только вёрстка и стили.

### Что выяснилось при проверке
- Реальная wishlist-логика — **кастомная**, на `sf_wishlist` localStorage: кнопки-сердечки пишут туда (`window.toggleWishlist` / `product.js` / store.js `Wishlist`), а **store.js `renderWishlistPage`** строит грид на странице. Это НЕ Woodmart wishlist и не отдельный плагин.
- Сама страница была собрана в **Elementor**, и старая разметка (`wishlist-page__header`, `wishlist-empty__hints`, ссылка «Browse Shop», а также блок с `#wishlistSort` / `#wishlistClearAll` и ссылкой на несуществующий `wishlist.js`) была **зашита прямо в `_elementor_data`**. Поэтому правка шорткода `[sf_wishlist]` не влияла на фронт.

### Изменения (только в `wp-content/themes/woodmart-child`)
- **`page-wishlist.php` (новый)** — child-theme шаблон страницы: компактный hero (title + description, как на About Us / cart) + контейнер для грида + новое empty-state. Грид заполняет store.js.
- **`functions.php`**
  - `cs_wishlist_page_template()` — `template_include` (priority 25) переопределяет Elementor для `is_page('wishlist')` нашим шаблоном (тот же приём, что для discount/contact). Бэкенд Elementor не трогается.
  - Шорткод `[sf_wishlist]` переписан под новую разметку (на случай использования через виджет) — hero + контейнер + новое empty-state с кнопкой `.btn-cs` «Browse skins».
  - `cs_wishlist_hero()` (хук Woodmart, на текущей странице не срабатывает) — текст приведён к новому: «Your Wishlist».
- **`js/store.js` → `renderWishlistPage()`**
  - Грид теперь рендерит карточки **в стиле front page** (`.prod-card` + `.prod-img` + `.prod-skin-name` + `.prod-price`), вместо старых `.product-card`.
  - Кнопка-сердечко `.prod-fav.active[data-product-id]` = **remove** (через общий `window.toggleWishlist`, дедуп по `wcId`; повторный рендер по событию `sf:wishlist:changed`).
  - Кнопка `.btn-prod-buy[data-product-id]` = **add to cart** (через общий `cewAddToCart` + попап корзины).
  - Убрана дублирующая ручная привязка `data-wish-remove`/`data-cart-from-wish`; оставлен safety-net remove для легаси-товаров без `wcId`.
  - Auto-inject fallback и пустой бар приведены к новой структуре; на пустом списке бар со счётчиком скрывается.
- **`css/wishlist.css`** — переписан: компактный hero (glow + scan-line noise, без `min-height:100vh`), адаптивный грид (`auto-fill` → desktop; 3 кол. ≤1024px; 2 кол. ≤760px; 1 кол. ≤430px), сердечко как заметная кнопка remove, увеличенные тап-таргеты на мобиле, empty-state без эмодзи (SVG-сердце + пульс-кольца) и кнопка «Browse skins» в стиле front page.

### Что НЕ трогалось
- Логика add/remove wishlist (`sf_wishlist`, `toggleWishlist`, store.js `Wishlist`) — без изменений.
- WooCommerce cart / checkout / account, parent-theme Woodmart, плагины — не трогались. Новых плагинов нет.
- Карточные стили берутся из глобального `shop.css` (`.prod-card`, `.prod-fav`, `.btn-prod-buy`) — уже грузится на всех страницах.

### Проверка
- [x] Страница открывается, рендерится новый шаблон (старая Elementor-разметка не выводится).
- [x] Header/footer на месте; `wishlist.css` / `shop.css` / `store.js` подключены.
- [ ] Товары из wishlist отображаются как `.prod-card` (проверить с товарами в `sf_wishlist`).
- [ ] Remove (сердечко) убирает товар и обновляет счётчик/грид.
- [ ] Add to cart из карточки открывает попап.
- [ ] Empty state показывается на пустом списке; кнопка «Browse skins» ведёт в шоп.
- [ ] Адаптив: desktop grid / tablet 2–3 / mobile 1–2; кнопки удобны для нажатия.

### Fix: мусор в цене на карточке wishlist (товары со скидкой)
Проблема: у товаров со скидкой в `.prod-price` карточка показывала весь WooCommerce price-HTML вместе с текстом доступности («Original price was: … Current price is: …»), строка ломалась и пропадала кнопка BUY.
Причина: при добавлении в избранное со страницы магазина (`archive-product.php` рендерит `.prod-price` через `get_price_html()`) в `sf_wishlist` сохранялся `textContent` целиком, включая `.screen-reader-text` и `<del>`.
Исправлено:
- `functions.php` `window.toggleWishlist` — функция `cleanPrice()`: берём видимую текущую цену (`ins`/`.woocommerce-Price-amount`), вырезаем screen-reader текст; `oldPrice` — из `<del>`.
- `js/store.js` `renderWishlistPage` — `tidyPrice()`: чистит уже сохранённые «грязные» строки при отображении («Current price is: X» → `X`).
- `css/wishlist.css` — защитное правило: `.wl-card .prod-price` не переполняется (`ellipsis`, `nowrap`), Buy-кнопка не выдавливается.

### Fix: медленное удаление товара (×) на странице /cart/
Причина: нативный обработчик WooCommerce (`cart.js` → `item_remove_clicked`) делает GET **всей** страницы корзины (полный рендер тяжёлой темы), блокирует форму спиннером и только потом заменяет её — на этом сайте это медленно.
Исправлено (только woodmart-child):
- `functions.php` `cs_fast_cart_remove()` — скрипт только на `is_cart()`: перехват клика по `a.remove` в **capture-фазе** (`stopImmediatePropagation` → нативный медленный обработчик не запускается), мгновенное оптимистичное удаление строки, затем лёгкий AJAX `sf_remove_cart_item` и замена только блока `.cart_totals`. Если удалён последний товар — reload (показать empty-cart). Qty / купон / Update cart остаются нативными.
- `functions.php` `sf_remove_cart_item_ajax()` — теперь возвращает `is_empty` и отрендеренный `woocommerce_cart_totals()` (`totals_html`), плюс `count`, чтобы обновлять итоги без полного перезагруза и синхронизировать бейдж (`csSetBadge`).

---

## Этап — Редизайн формы входа/регистрации в стиле CS2

**Дата:** 2026-06-08

---

### Что сделано
Форма логина/регистрации (`/my-account/` для разлогиненных) переоформлена в
дизайн-язык Cyberskins (как на front page): dark card, accent `--cs-red`, glow,
noise/scanlines, clip-path, btn-cs кнопка, шрифты Barlow Condensed / Manrope.
Заменена дефолтная woodmart-разметка (`.wd-col.col-login`).

Весь функционал WooCommerce сохранён — поля, имена/id, nonces и все хуки
(login/register) оставлены как в ядре; меняется только разметка/стили.

- Компактный заголовок «Account Access» + описание (стиль About).
- Карточки **Login** и **Register** (register показывается, если включена
  регистрация) — рядом на desktop, в столбик на mobile.
- Стилизованы: поля ввода (тёмные, red focus, autofill), «Remember me» чекбокс,
  «Lost your password?», submit-кнопки (градиент red→orange, clip-path, shine).

### Файлы

| Файл | Изменение |
|------|-----------|
| `woocommerce/myaccount/form-login.php` | **Создан.** Override шаблона на базе WC core 9.9.0 с CS2-разметкой (`.cs-auth`), все поля/nonces/хуки сохранены. |
| `css/login.css` | **Создан.** Стили формы, scoped под `.cs-auth`. Ключевые селекторы усилены (specificity + `!important`), чтобы перебить woodmart/woo стили инпутов и `.button`. |
| `functions.php` | В массив `$css_files` добавлен `'login'` (enqueue как у остальных страниц). |

> Только child-тема. Parent Woodmart не трогался (override имеет приоритет).
> Используется WC core разметка вместо woodmart-функций (`woodmart_login_form`)
> для полного контроля над версткой; хуки `woocommerce_login_form*` /
> `woocommerce_register_form*` сохранены, поэтому поля из плагинов продолжат работать.

### Что проверить вручную
- [ ] `/my-account/` (разлогиненным): форма в тёмном CS2-стиле, по центру
- [ ] **Login** работает (вход, «Remember me», ошибки показываются)
- [ ] **Register** работает (если регистрация включена)
- [ ] «Lost your password?» ведёт на восстановление пароля
- [ ] Поля и кнопки выглядят в стиле проекта (не дефолтный woodmart)
- [ ] Mobile: карточки в один столбец, кнопки на всю ширину
- [ ] Залогиненному пользователю dashboard аккаунта не сломан

---

## Этап — Фикс зелёного цвета в формах (бренд = красный #F5222D)

**Дата:** 2026-06-08

---

### Проблема
В формах (логин, checkout, account и т.д.) присутствовал зелёный цвет, хотя
основной цвет проекта — `#F5222D` (var(--cs-red)).

### Причина
1. **Woodmart**: живой primary-цвет темы зелёный — `--wd-primary-color: #83b735`
   (+ `--btn-accented-bgcolor: #83b735`, `--btn-accented-bgcolor-hover: #74a32f`,
   `--notices-success-bg: #459647`). Задаётся в сгенерированном файле настроек
   `wp-content/uploads/2026/04/xts-theme_settings_default-*.css` на `:root`.
   Этот цвет используется для focus полей, кнопок, ссылок, чекбоксов, нотисов.
2. **WooCommerce**: `--wc-green: #008a20` — зелёная рамка у валидных полей формы
   (`.woocommerce-validated input`) и success-состояний.
3. Декоративные blur-«шары» на форме контактов были зелёными (`#bef970`).

### Что сделано
Глобально переопределены зелёные переменные на бренд-красный (в `css/custom.css`,
загружается на всех страницах; `:root … !important` перебивает woodmart/WC).
Файл настроек в `uploads/` не трогался (генерируется темой).

| Переменная | Было (зелёный) | Стало |
|-----------|----------------|-------|
| `--wd-primary-color` | #83b735 | #F5222D |
| `--btn-accented-bgcolor` | #83b735 | #F5222D |
| `--btn-accented-bgcolor-hover` | #74a32f | #D4111B |
| `--notices-success-bg` | #459647 | #F5222D |
| `--wc-green` | #008a20 | #F5222D |

Дополнительно:
- Валидные поля WooCommerce (`.woocommerce-validated`) — нейтральная тёмная рамка
  (не зелёная и не тревожно-красная); невалидные — бренд-красная рамка.
- Зелёные blur-шары на форме контактов (`#bef970`) → `#F5222D`.

### Файлы
| Файл | Изменение |
|------|-----------|
| `css/custom.css` | Глобальный override зелёных переменных woodmart/WC → красный; правила рамок валид/невалид полей; шары контактов зелёный → красный. |

### Что проверить вручную
- [ ] В формах (login/register, checkout, account) нет зелёного — focus, кнопки, чекбоксы, ссылки красные
- [ ] Валидные поля — нейтральная рамка, невалидные — красная (не зелёная)
- [ ] Кнопки woodmart (`.btn-accented`/`.button`) красные, hover темнее
- [ ] Success-нотисы (вход, добавление в корзину) красные, не зелёные
- [ ] Форма контактов: фоновые шары красные, не зелёные
- [ ] Нигде по сайту не осталось зелёного акцента woodmart

---

## Этап — Мобильные падинги, 404, select2 страны, карточки поиска

**Дата:** 2026-06-08

---

### 1. Мобильные падинги 16px (все страницы)
`css/style.css`: на `@media (max-width: 768px)` у `.container` добавлены
`padding-left/right: 16px`. Контент всех страниц больше не прилипает к краям
экрана (фоны секций остаются на всю ширину, отступ только у контента).

### 2. Редизайн 404 в стиле сайта
- `404.php` (**создан**) — CS2-дизайн как на front page: глитч-«404», glow, noise,
  заголовок «Skin Not Found», кнопки `btn-cs` (Back to Home) и `btn-cs-ghost`
  (Browse Skins), ссылка открытия поиска. Использует `get_header()/get_footer()`.
- `css/pages.css` — стили `.cs-404` (глитч-анимация, glow, noise, адаптив).
  Без `min-height: 100vh` (ограниченная высота — по правилу вторичных страниц).

### 3. Select выбора страны в чекауте (select2)
`css/checkout.css`: переписан глобальный блок стилей select2-дропдауна
(рендерится в `<body>`, поэтому не скоупится под `.woocommerce-checkout`).
Подсвеченная опция больше не сплошная ярко-красная — `rgba(245,34,45,0.16)` с
`!important` (перебивает woodmart, который красил опцию в `--wd-primary-color`).
Тёмный фон дропдаупа, поле поиска, тематический скроллбар, маркер выбранной опции.

### 4. Карточки в поиске → стиль сайта (prod-card)
`functions.php`: функция `render_search_product_card()` (хендлер
`sf_product_search`) переписана с `.product-card` на **`prod-card`** —
та же разметка, что в shop/на главной (glow, hex, rarity через
`cs_get_rarity_class`, кнопка `btn-prod-buy` с `data-product-id` → добавление
в корзину + попап). `css/search.css`: компактные размеры prod-card внутри
`.search-ov__results`.

### Изменённые/созданные файлы
| Файл | Изменение |
|------|-----------|
| `css/style.css` | `.container` — 16px падинги на мобиле. |
| `404.php` | Создан. Дизайн 404 в стиле сайта. |
| `css/pages.css` | Стили `.cs-404`. |
| `css/checkout.css` | Глобальный тёмный select2-дропдаун, подсветка опции — мягкий красный. |
| `functions.php` | Карточка поиска → `prod-card`. |
| `css/search.css` | Компактные размеры prod-card в оверлее поиска. |

### Что проверить вручную
- [ ] Mobile (≤768px): на всех страницах контент с отступом 16px слева/справа
- [ ] 404 (любой битый URL): глитч-404, кнопки работают, поиск открывается
- [ ] Чекаут: дропдаун страны тёмный, подсветка опции мягко-красная (не ярко-красная полоса)
- [ ] Поиск (иконка в шапке): карточки результатов в стиле сайта (prod-card), Buy добавляет в корзину
