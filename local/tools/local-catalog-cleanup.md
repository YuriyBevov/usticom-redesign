# Очистка локального каталога Битрикса

Очистка относится к русскоязычному сайту `s1` на `localhost:8888`. Перед изменением зафиксированы рабочие страницы, сделана полная резервная копия базы и загрузок. Архив базы пробно восстановлен в отдельную базу MySQL. Исходная версия кода — коммит `75057d4`. Англоязычный сайт `en` зарегистрирован в Битриксе отдельно. Его инфоблоки №35–39 и существующие версии услуг с суффиксом `_st` сохранены.

## Удалённые данные

| Где | Свойства и поля |
| --- | --- |
| Услуги №5 | `SECTION_BLOCK_CONTENTS`, `PRICE_CARDS`, `MAIN_NAV_INCLUDED`, `CALLBACK_BTN_TOP`, `CALLBACK_BTN_BOTTOM`, `HIDE_ON_TOP_MENU`, `TOP_MENU_TITLE`, `PROFIT_SECTION_TITLE`, `PROFIT_TITLE`, `PROFIT_TEXT`, `UNPROFIT`, `UNPROFIT_TITLE`, `UNPROFIT_TEXT`, `COST_INTRO` |
| Разделы услуг №5 | `UF_RELATED_SERVICES` |
| Новости №6 | `NEWS_AUTHOR`, `NEWS_NOTES`, `IMAGE_GALLERY`, `DOP` |
| Мероприятия №7 и преимущества №9 | `IMAGE_GALLERY` в каждом инфоблоке |
| Прайс-лист №22 | `LINK`; у разделов — `UF_PRICE_SECTION_TEXT_BEFORE`, `UF_PRICE_SECTION_TEXT_AFTER` |

Удалены инфоблоки №12, 13, 14, 16, 18, 19, 21, 23 и 27. Их свойства входят в состав удалённых инфоблоков. Поля `PROFIT` и `PROFIT_SECTION_IMG` были удалены до этой очистки.

[Скрипт очистки](cleanup-unused-catalog.php) сверяет идентификаторы, коды и связи в текущей локальной базе. Без `--apply` он показывает список. Выполнение ограничено базой `usticom_local` на `localhost` и требует путь к завершённому снимку сайта за пределами веб-каталога. Команды для MAMP:

```sh
php -d short_open_tag=1 -d mysqli.default_socket=/Applications/MAMP/tmp/mysql/mysql.sock local/tools/cleanup-unused-catalog.php
php -d short_open_tag=1 -d mysqli.default_socket=/Applications/MAMP/tmp/mysql/mysql.sock local/tools/cleanup-unused-catalog.php --apply --backup="$backup_dir"
```

## Откат

1. Перед откатом остановите запросы к локальному сайту и сохраните изменения, внесённые после очистки. Восстановление дампа вернёт всю локальную базу к состоянию на момент снимка.
2. Для возврата исходного кода переключитесь на `main` в этой рабочей копии. Ветка `codex/local-catalog-cleanup` хранит изменения очистки. Проверьте незакоммиченные правки перед переключением.
3. Из корня проекта восстановите дамп и нужные файлы. Подставьте имя локального пользователя MySQL и фактический путь к снимку. Для этой очистки снимок находится в соседнем каталоге `../usticom-local-backups/catalog-cleanup-20261209-195456`.

   ```sh
   backup_dir=../usticom-local-backups/catalog-cleanup-20261209-195456
   tar -xzf "$backup_dir/content.tar.gz" -C "$PWD" upload urlrewrite.php
   cp -a "$backup_dir/archived-local-files/." "$PWD/"
   gzip -dc "$backup_dir/database.sql.gz" | /Applications/MAMP/Library/bin/mysql80/bin/mysql --socket=/Applications/MAMP/tmp/mysql/mysql.sock -u ИМЯ_ПОЛЬЗОВАТЕЛЯ -p usticom_local
   php -d short_open_tag=1 -d mysqli.default_socket=/Applications/MAMP/tmp/mysql/mysql.sock deploy/clear-cache.php "$PWD" localhost:8888
   ```

4. Откройте каталог, карточку услуги и прайс-лист. В админке проверьте наличие прежних свойств и инфоблоков.
