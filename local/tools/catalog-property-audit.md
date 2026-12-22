# Свойства каталога услуг в Битриксе

Локальный инфоблок «Услуги» №5, сайт `s1`, 6 декабря 2026 года. В текущем шаблоне используются **23 из 39** свойств элементов и **8 из 9** полей разделов. Прайс-лист №22 и английский каталог №35 имеют отдельные схемы.

Таблица отражает состояние на дату проверки. Перечень последующих удалений и инструкции по откату приведены в [описании локальной очистки](local-catalog-cleanup.md). Архивный код доступен в коммите `75057d4`.

**Сейчас** учитывает использование в активном `littleweb/servises` и его компонентах, включая меню и связи с ценами. **Usticom** учитывает чтение в сохранённом коде `__local`. **Ранний Littleweb** учитывает `__services` и прежний блок `profit` из истории Git. Отметки «Да» в разных версиях означают, что они читают одно и то же свойство каталога. [Подключение каталога](../../services/index.php#L33)

**Да** означает прямое чтение поля или чтение через составное свойство SIMAI. **Нет** означает, что использование в указанной версии по доступному коду не подтверждено. В счётчиках учтены записи с непустыми сохранёнными значениями, включая неактивные записи. Каждый элемент или раздел считается один раз.

## Разделы

| Поле и ID | Название в Битриксе | Сейчас | Usticom | Ранний Littleweb | Значения из 10 | Где используется |
|---|---|---|---|---|---:|---|
| `UF_RELATED_SERVICES` (10) | Также могут быть интересны: | Нет | Да | Нет | 0 | Старые связи между разделами. Текущий слайдер раздела строится по отметке элементов `SHOW_IN_SLIDER_ON_LISTING_PAGE`. Архив (`75057d4:__local/templates/Usticom/components/bitrix/catalog/lw-catalog/bitrix/catalog.section/lw-catalog-section/page-content-template.php`, строка 252), [выборка слайдера](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L39) |
| `UF_SERVICE_SECTION_PREVIEW_TEXT` (22) | Текст анонса | Да | Нет | Нет | 1 | Текст первого экрана раздела. [Подготовка раздела](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L8) |
| `UF_LINKED_FAQ` (24) | Вопросы и ответы | Да | Нет | Нет | 1 | Связь с разделом FAQ в инфоблоке №26. [Группы вопросов](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L86) |
| `UF_SERVICE_SECTION_FAQ_TEXT` (25) | Текст для блока Вопросы и ответы | Да | Нет | Нет | 1 | Текст перед FAQ раздела. [Подготовка раздела](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L12) |
| `UF_LINKED_DOCS` (27) | Документы | Да | Нет | Нет | 1 | Связь с документами из инфоблока №33. [Связанные документы](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L49) |
| `UF_MENU_TITLE` (28) | Название пункта в меню | Да | Нет | Нет | 9 | Название раздела в меню услуг. [Меню услуг](../../.header_services.menu_ext.php#L34) |
| `UF_PRICE_LINKED` (29) | Стоимость услуг | Да | Нет | Нет | 6 | Ссылка «Стоимость услуг» на раздел инфоблока №22. Для подразделов возможна связь через родителя. [Связь услуг и цен](../../local/php_interface/includes/service-price-links.php#L15) |
| `UF_SHOW_IN_DESKTOP_MENU` (32) | Показывать услугу в основном меню на широких экранах | Да | Нет | Нет | 7 | Флаг показа раздела в основном меню на широких экранах. В счётчике учтены включённые флажки. [Меню услуг](../../.header_services.menu_ext.php#L35) |
| `UF_HERO_TIZZERS` (31) | Карточки первого экрана | Да | Нет | Да | 0 | Карточки первого экрана раздела из инфоблока №29. При пустом поле используется общий набор. [Первый экран раздела](../../local/templates/littleweb/components/bitrix/catalog/servises/partials/hero.php#L28) |

## Элементы

| Свойство и ID | Название в Битриксе | Активно | Сейчас | Usticom | Ранний Littleweb | Значения из 167 | Где используется |
|---|---|---|---|---|---|---:|---|
| `FAQ_PREVIEW_TEXT` (75) | Текст блока с вопросами | Да | Да | Нет | Да | 2 | Текст перед FAQ. [FAQ услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L288) |
| `RELATED_SECTIONS` (14) | Также могут быть интересны | Да | Да | Да | Да | 154 | Связи с другими элементами для рекомендаций. [Связанные услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L325), архив (`75057d4:__local/templates/Usticom/components/bitrix/catalog/lw-catalog/bitrix/catalog.element/.default/template.php`, строка 379) |
| `PRICES` (45) | Стоимость услуг | Да | Да | Да | Нет | 100 | Раздел прайс-листа №22 для блока тарифов услуги. [Подготовка цен](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/result_modifier.php#L8), архив цен (`75057d4:__local/templates/Usticom/components/bitrix/catalog/lw-catalog/bitrix/catalog.element/.default/result_modifier.php`, строка 4) |
| `FAQ_LINKED` (56) | Вопросы и ответы | Да | Да | Да | Да | 12 | Выбирает вопросы из инфоблока №26. [FAQ услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L284), архив (`75057d4:__local/templates/Usticom/components/bitrix/catalog/lw-catalog/bitrix/catalog.element/.default/template.php`, строка 107) |
| `SERVICE_PREVIEW_TEXT` (71) | Коротко об услуге | Да | Да | Нет | Да | 2 | Блок «Коротко об услуге». [Карточка услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L9) |
| `SERVICE_PRICE_FROM` (93) | Стоимость ОТ | Да | Да | Нет | Нет | 2 | Цена «от» в плитке раздела. [Подготовка карточек](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L21) |
| `REASONS_SECTION_TITLE` (76) | Заголовок для блока Когда нужен ? | Да | Да | Нет | Да | 2 | Заголовок блока «Когда нужен?». [Подготовка блока](../../local/templates/littleweb/components/bitrix/news.list/reasons/result_modifier.php#L7) |
| `REASONS` (70) | Когда нужен ? | Да | Да | Нет | Да | 2 | Составное свойство блока «Когда нужен?». [Обработка SIMAI](../../local/templates/littleweb/components/bitrix/news.list/reasons/result_modifier.php#L14) |
| `REASONS_TITLE` (72) | Заголовок | Да | Да | Нет | Да | 2 | Заголовок внутри `REASONS`. [Обработка SIMAI](../../local/templates/littleweb/components/bitrix/news.list/reasons/result_modifier.php#L14) |
| `REASONS_TEXT` (73) | Описание | Да | Да | Нет | Да | 2 | Описание внутри `REASONS`. [Обработка SIMAI](../../local/templates/littleweb/components/bitrix/news.list/reasons/result_modifier.php#L14) |
| `REASONS_IMG` (74) | Изображение | Да | Да | Нет | Да | 1 | Изображение внутри `REASONS`. [Обработка SIMAI](../../local/templates/littleweb/components/bitrix/news.list/reasons/result_modifier.php#L14) |
| `INCLUDES_MAIN_TITLE` (79) | Заголовок блока Что входит ? | Да | Да | Нет | Да | 2 | Заголовок блока «Что входит?». [Подготовка блока](../../local/templates/littleweb/components/bitrix/news.list/includes/result_modifier.php#L6) |
| `INCLUDES` (77) | Что входит ? | Да | Да | Нет | Да | 2 | Составное свойство блока «Что входит?». [Подготовка блока](../../local/templates/littleweb/components/bitrix/news.list/includes/result_modifier.php#L12) |
| `INCLUDES_TITLE` (83) | Заголовок | Да | Да | Нет | Да | 0 | Заголовок внутри `INCLUDES`. [Обработка SIMAI](../../local/templates/littleweb/include/simai-compound.php#L6) |
| `INCLUDES_TEXT` (84) | Текст | Да | Да | Нет | Да | 2 | Текст внутри `INCLUDES`. [Обработка SIMAI](../../local/templates/littleweb/include/simai-compound.php#L6) |
| `WORKFLOW_MAIN_TITLE` (80) | Заголовок блока Как проходит ? | Да | Да | Нет | Да | 2 | Заголовок блока «Как проходит?». [Подготовка блока](../../local/templates/littleweb/components/bitrix/news.list/workflow/result_modifier.php#L6) |
| `WORKFLOW` (78) | Как проходит ? | Да | Да | Нет | Да | 2 | Составное свойство блока «Как проходит?». [Подготовка блока](../../local/templates/littleweb/components/bitrix/news.list/workflow/result_modifier.php#L12) |
| `WORKFLOW_TITLE` (81) | Заголовок | Да | Да | Нет | Да | 2 | Заголовок этапа внутри `WORKFLOW`. [Обработка SIMAI](../../local/templates/littleweb/include/simai-compound.php#L6) |
| `WORKFLOW_TEXT` (82) | Текст | Да | Да | Нет | Да | 2 | Текст этапа внутри `WORKFLOW`. [Обработка SIMAI](../../local/templates/littleweb/include/simai-compound.php#L6) |
| `PROFIT_SECTION_TITLE` (86) | Заголовок раздела Почему это выгодно ? | Да | Нет | Нет | Да | 1 | Заголовок блока сравнения в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `PROFIT_SECTION_IMG` (87) | Изображение раздела Почему это выгодно ? | Да | Нет | Нет | Да | 1 | Изображение блока сравнения в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `PROFIT` (85) | Почему это выгодно ? | Да | Нет | Нет | Да | 1 | Составной блок плюсов в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `PROFIT_TITLE` (88) | Заголовок блока Почему это выгодно ? | Да | Нет | Нет | Да | 1 | Заголовок плюсов в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `UNPROFIT_TITLE` (89) | Заголовок блока Почему это невыгодно ? | Да | Нет | Нет | Да | 1 | Заголовок минусов в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `PROFIT_TEXT` (90) | Текст блока Почему это выгодно ? | Да | Нет | Нет | Да | 1 | Текст внутри `PROFIT` в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `UNPROFIT_TEXT` (91) | Текст блока Почему это невыгодно ? | Да | Нет | Нет | Да | 1 | Текст внутри `UNPROFIT` в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `UNPROFIT` (92) | Почему это невыгодно ? | Да | Нет | Нет | Да | 1 | Составной блок минусов в ранней версии. [Текущий блок сравнения](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L96) |
| `SECTION_BLOCK_CONTENTS` (10) | Контент блоков | Нет | Нет | Да | Нет | 1 | Дополнительные HTML-блоки архивного каталога. Архив (`75057d4:__local/templates/Usticom/components/bitrix/catalog/lw-catalog/bitrix/catalog.element/.default/template.php`, строка 56) |
| `PRICE_CARDS` (28) | Карточки цен | Нет | Нет | Нет | Нет | 55 | Связи с неактивным инфоблоком «Карточки цен» №18. Значения сохранены в 55 элементах. |
| `MAIN_NAV_INCLUDED` (42) | Показывать в основном меню | Нет | Нет | Нет | Нет | 2 | Старый флаг в базе. Текущее меню собирается из разделов. [Меню услуг](../../.header_services.menu_ext.php#L20) |
| `CALLBACK_BTN_TOP` (49) | НЕ ПОКАЗЫВАТЬ кнопку обратного звонка под заголовком услуги | Нет | Нет | Нет | Нет | 0 | Старый флаг в базе. Кнопка в первом экране задана в шаблоне. [Первый экран услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/partials/detail-hero.php#L25) |
| `CALLBACK_BTN_BOTTOM` (50) | НЕ ПОКАЗЫВАТЬ кнопку обратного звонка под контентом услуги | Нет | Нет | Нет | Нет | 0 | Старый флаг в базе. Сквозная форма подключается в футере. [Футер](../../local/templates/littleweb/footer.php#L5) |
| `HIDE_ON_TOP_MENU` (65) | Скрывать в верхнем меню | Нет | Нет | Да | Нет | 4 | Условие в архивном компоненте меню элементов. Архивный компонент (`75057d4:__local/components/lw/menu.sections.elements/component.php`, строка 99) |
| `TOP_MENU_TITLE` (66) | Название услуги для верхнего меню | Нет | Нет | Да | Нет | 9 | Название элемента в архивном боковом меню. В текущем меню используется поле раздела `UF_MENU_TITLE`. Архив (`75057d4:__local/templates/Usticom/components/bitrix/catalog/lw-catalog/bitrix/catalog.element/.default/template.php`, строка 35) |
| `HERO_TIZZERS` (119) | Тизеры | Да | Да | Нет | Да | 2 | Карточки первого экрана услуги из инфоблока №29. [Первый экран услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/partials/detail-hero.php#L44) |
| `COST_INTRO` (120) | Текст перед тарифами | Да | Нет | Нет | Нет | 1 | Текст перед тарифами читается в `origin/dev` (`506283a`). |
| `SEO_EYEBROW` (131) | Текст над заголовком СЕО-блока | Да | Да | Нет | Нет | 1 | Подпись над заголовком блока описания. [Карточка услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L16) |
| `SEO_TITLE` (132) | Заголовок СЕО-блока | Да | Да | Нет | Нет | 1 | Заголовок блока подробного описания. [Карточка услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L17) |
| `SHOW_IN_SLIDER_ON_LISTING_PAGE` (134) | Выводить в слайдере на основной странице родительского раздела | Да | Да | Нет | Нет | 1 | При `XML_ID = Y` переносит услугу из плитки в слайдер раздела. [Подготовка карточек](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L39) |

## Очередь проверки перед удалением

1. **Три поля без сохранённых значений.** `UF_RELATED_SERVICES`, `CALLBACK_BTN_TOP` и `CALLBACK_BTN_BOTTOM`. Сверить наличие и заполнение на боевой базе по коду поля.
2. **Тринадцать полей с данными, которые текущий шаблон не читает.** Сохранить значения, в том числе связи `PRICE_CARDS` из 55 элементов и архивные данные меню и составного блока `PROFIT` / `UNPROFIT`. Проверить, нужен ли откат к архивным шаблонам. Код прежнего блока сравнения открывается командой `git show 7f3b05a^:local/templates/littleweb/components/bitrix/news.list/profit/result_modifier.php`.
3. **Отдельно проверить `COST_INTRO`.** Поле читается в блоке тарифов на `origin/dev`. Код открывается командой `git show 506283a:local/templates/littleweb/components/bitrix/news.list/pricelist/template.php`.

Пустые `UF_HERO_TIZZERS` и `INCLUDES_TITLE` используются кодом. В настройках SIMAI `REASONS` содержит `REASONS_TITLE`, `REASONS_TEXT` и `REASONS_IMG`, `INCLUDES` содержит `INCLUDES_TITLE` и `INCLUDES_TEXT`, `WORKFLOW` содержит `WORKFLOW_TITLE` и `WORKFLOW_TEXT`. Исторические `PROFIT_TEXT` и `UNPROFIT_TEXT` привязаны к одноимённым составным блокам.

Проверка охватывает пользовательские поля и свойства каталога. Стандартные поля Битрикса, такие как `NAME`, `PREVIEW_TEXT`, `DETAIL_TEXT` и изображения, хранятся отдельно. В 314 локальных SEO-шаблонах инфоблока ссылки на перечисленные пользовательские поля отсутствуют. Перед удалением проверить данные нужного окружения, цепочки бизнес-процессов и внешние обмены.

## Инфоблоки новой версии сайта

В публичной части локальной версии на порту 8888 используются **18 инфоблоков**. Подсчёт включает уникальные инфоблоки, которые читают страницы, меню, общие блоки и компоненты услуг. «Документы» №33 подключаются через поле раздела `UF_LINKED_DOCS`.

| ID | Инфоблок | Пример использования |
|---:|---|---|
| 5 | Услуги | [Каталог услуг](../../services/index.php#L14) |
| 6 | Новости и статьи | [Раздел новостей](../../news/index.php#L61) |
| 7 | Мероприятия | [Раздел мероприятий](../../events/index.php#L62) |
| 8 | Публикации | [Раздел публикаций](../../publications/index.php#L62) |
| 9 | Преимущества | [Главная](../../index.php#L131) |
| 10 | Нам доверяют | [Главная](../../index.php#L273) |
| 15 | Социальные сети | [Шапка](../../local/templates/littleweb/include/header-socials.php#L4) |
| 17 | Сертификаты и гарантии | [Главная](../../index.php#L422) |
| 22 | Прайс-лист | [Раздел цен](../../prices/index.php#L11) |
| 24 | Отзывы клиентов | [Главная](../../index.php#L346) |
| 25 | Наши достижения | [Главная](../../index.php#L65) |
| 26 | Вопросы и ответы | [Карточка услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L297) |
| 28 | Наши кейсы | [Раздел кейсов](../../cases/index.php#L61) |
| 29 | Тизеры | [Карточки первого экрана](../../local/php_interface/includes/tizzers.php#L13) |
| 30 | Основные направления | [О компании](../../about/index.php#L49) |
| 31 | С какими странами мы работаем | [Карточка услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L252) |
| 32 | Работаем с компаниями из разных отраслей | [Карточка услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.element/servises/template.php#L231) |
| 33 | Документы | [Связь с разделом услуги](../../local/templates/littleweb/components/bitrix/catalog/servises/bitrix/catalog.section/servises/result_modifier.php#L49) |

В локальной базе **32 инфоблока**. Ещё восемь русскоязычных инфоблоков отключены (№12, 13, 14, 18, 19, 21, 23 и 27). Активный «Главный слайдер» №16 подключается в старой главной (`75057d4:_old-index.php`, строка 40). Пять активных англоязычных инфоблоков №35–39 подготовлены в базе. Локальные страницы `/en/` и `/en/services/` возвращают HTTP 403, а код английских страниц есть в `origin/dev`.
