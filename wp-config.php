<?php


$_SERVER['HTTPS'] = 'on';

/**
 * Основные параметры WordPress.
 *
 * Этот файл содержит следующие параметры: настройки MySQL, префикс таблиц,
 * секретные ключи и ABSPATH. Дополнительную информацию можно найти на странице
 * {@link http://codex.wordpress.org/Editing_wp-config.php Editing wp-config.php}
 * Кодекса. Настройки MySQL можно узнать у хостинг-провайдера.
 *
 * Этот файл используется скриптом для создания wp-config.php в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать этот файл
 * с именем "wp-config.php" и заполнить значения вручную.
 *
 * @package WordPress
 */

// ** Параметры MySQL: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define('DB_NAME', 'lookmedb_swiss');//'u215035925_look1');

/** Имя пользователя MySQL */
define('DB_USER', 'lookmedb_swiss');//'u215035925_look1');

/** Пароль к базе данных MySQL */
define('DB_PASSWORD', 'pv#yhTJGq%ce');//'look1_ker');//lookmedb_swiss  pv#yhTJGq%ce   ftp = swiss@lookmedbook.ru   e9-z#[ICqH?H

/** Имя сервера MySQL */
define('DB_HOST', 'localhost');

/** Кодировка базы данных для создания таблиц. */
define('DB_CHARSET', 'utf8');

/** Схема сопоставления. Не меняйте, если не уверены. */
define('DB_COLLATE', '');

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу.
 * Можно сгенерировать их с помощью {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными. Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         ']=4n}I(s3U|!~oT)5r;siyXz8Cm>+|-LgI;2c@2[86Giqi7_+2J!]i`&Ifw7p|DC');
define('SECURE_AUTH_KEY',  'Ah4E,9:,wiR V9!=5Q6Tv.<R5JE/tDwQ;Gfs!+e*v5W`yi7,z`_aU 2=>d0w=|LK');
define('LOGGED_IN_KEY',    'isBay@f,U!:o7.jKkj4lRGR3~.OkN|ci1%<+qW-H~>=SzvgNeL+^P0+sEO0qcBB&');
define('NONCE_KEY',        '&m(!!OpA>>`&v,H^-i,&*.EDL/@:%x-(P~P+Lgx`3Q%-t*;+G866X5n()jDIQ_-+');
define('AUTH_SALT',        '<@ ~f-n36^#JSC;H^F)/2th=We>f4KlXPdioU=N ))5aIyS[sk[ai.{1^gkN0>>4');
define('SECURE_AUTH_SALT', 'oV#!^!C^aZ{Ws?__3+>]N^-WDLY-|rhv#BL3lwh`:G V+&TBEFarxS/$IZe3>:g2');
define('LOGGED_IN_SALT',   'dpfGVr6LVYz`xM0}]veamnDCKD?z(C0OqY<0Olx+BpfhZ}5gZQaaxa+:.WmI~x]4');
define('NONCE_SALT',       '2Y|nOOnqzqEL5,C@^rHl;ZjF9>7}!-[QgEJ3Z5x:|/bXhxXI#JN%q!cJr.MLy:j1');

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix  = 'luk_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 */
define('WP_DEBUG', false);

/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Инициализирует переменные WordPress и подключает файлы. */
require_once(ABSPATH . 'wp-settings.php');

//define('WP_HOME','http://onion1.esy.es');
//define('WP_SITEURL','http://onion1.esy.es');
//define('RELOCATE',true);


