# PZS Archive (`pkg_pzs`)

Расширения научного цифрового архива «Пермский звериный стиль» для Joomla 5.2+ / 6+:

- `com_pzs` — каталог экспонатов, культур, археологических памятников, музеев, библиографии, посадочных подборок и ГИС-карты.
- `mod_pzs_section` — модуль секций главной страницы.
- `plg_finder_pzs` — плагин индексации для умного поиска Joomla.

## Сборка пакета

```bash
./sync_from_site.sh /Volumes/Work/Server/www/pzs   # при разработке в локальном сайте
./build.sh
```

Собранный архив `dist/pkg_pzs-<version>.zip` публикуется в GitHub Releases, а `updates.xml` и `changelog.xml` используются сервером обновлений Joomla.
