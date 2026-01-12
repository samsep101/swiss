<?php
/*
Plugin Name: Луковый плагин 1
Plugin URI: http://cyberunit.name
Description: Включает красную надпись снизу и пр.
Version: 1.0
Author: Cyberunit
Author URI: http://cyberunit.name
License: GPL2
*/

class look_plg1
{
	private $priority = 'low';
	private $thumb_number = 5;
	const CLINIK_MENU_ID = 5;
	const MEDIC_LINE_MENU_ID = 4;
	private $page_types = ['clinic'=>'Клиника', 'clinik_net'=>'Сеть клиник', 'country'=>'Страна', 'speciality'=>'Специализация'];

	public function __construct()
	{
		add_action('wp_ajax_onion_get_page_card', [$this,'get_page_card']);
		add_action('wp_ajax_nopriv_onion_get_page_card', [$this,'get_page_card']);

		add_action('wp_ajax_onion_get_speciality_cliniks', [$this,'get_cliniks_by_speciality']);
		add_action('wp_ajax_nopriv_onion_get_speciality_cliniks', [$this,'get_cliniks_by_speciality']);

		add_shortcode('bottom_medicline_menu', array($this, 'bottom_medicline_menu'));
		add_shortcode('article_banners', array($this, 'article_banners'));
		add_shortcode('six_medicline_block', array($this, 'six_medicline_block'));

		register_activation_hook(__FILE__, array($this, 'plugin_activation'));
		register_deactivation_hook(__FILE__, array($this, 'plugin_deactivation'));
		register_uninstall_hook(__FILE__, array($this, 'plugin_uninstall'));



		//add_shortcode('look_piclist', [$this, 'show_piclist']);

		add_action('add_meta_boxes', [$this,  'page_config']); // Вызываем хук и цепляем к функции atb_box
		add_action('save_post', [$this,  'page_config_func_save']); // Вызываем функцию при сохранении

		add_action('the_content', [$this,'special_bottom_content'] );
	}


	function plugin_uninstall() {

	}

	function plugin_activation() {
		add_image_size( 'clinic_list_size', 514, 280, true );
		$this->create_db_tables();
	}

	function plugin_deactivation() {
		// при деактивации
	}



	//получаем имя таблицы с учетом префикса
	function clinic2medicline_tblname($name) {
		global $wpdb;
		return $wpdb->get_blog_prefix() . $name;
	}


	//делаем таблицу при инсталляции плагина
	function create_db_tables() {

		global $wpdb;
		$table_name = $this->clinic2medicline_tblname('clinic2medicline');

		if($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {

			$charset_collate = "DEFAULT CHARACTER SET {$wpdb->charset} COLLATE {$wpdb->collate}";

			require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

			$sql = "CREATE TABLE {$table_name} ( `id` int(11) unsigned NOT NULL auto_increment,
	            `clinic_page_id` int(11) NOT NULL default 0,
	            `medicline_page_id` int(11) NOT NULL default 0,
				    PRIMARY KEY (`id`),
				    UNIQUE KEY `clinic_page_id` (`clinic_page_id`,`medicline_page_id`),
				    KEY `medicline_page_id` (`medicline_page_id`)
				) {$charset_collate};";

			// Создать таблицу.
			dbDelta($sql);
		}

	}




	//для админского редактирования страницы настроечки, чтобы блоки там появились
	function page_config() {
		add_meta_box( // Сама функция добавления блока
			'look_plg1_box_field', // Что-то вроде ID. Очень желательно чтобы не повторялось
			'Настройки страницы', // Выводится в админке
			[$this, 'page_config_func'], // Функция которая вызывается. (с разметкой HTML)
			'page', // Тип записи (post, page... произвольные типы записей тоже можно)
			'normal', // Расположение коробки ('normal', 'advanced' или 'side')
			$this->priority
		);
	}

	//содержимое блока настроек для страницы в админке
	function page_config_func($post) {
		// Сразу назначим переменные. Чтобы не путаться название переменных сделаем совпадающими с названием произвольных полей
		$look_plg1_page_type = get_post_meta($post->ID, 'look_plg1_page_type', 1);

		$look_plg1_medic_line = get_post_meta($post->ID, 'look_plg1_medic_line', 1);
		$look_plg1_medic_line_in_six = get_post_meta($post->ID, 'look_plg1_medic_line_in_six', 1);

		$look_plg1_medic_menu = get_post_meta($post->ID, 'look_plg1_medic_menu', 1);
		$look_plg1_red_enabler = get_post_meta($post->ID, 'look_plg1_red_enabler', 1); // Это радиокнопка (input[type="radio"])
		$look_plg1_another_header = get_post_meta($post->ID, 'look_plg1_another_header', 1); // Это радиокнопка (input[type="radio"])
		$look_plg1_string = get_post_meta($post->ID, 'look_plg1_string', 1); // Это строка (input[type="text"])
		$look_plg1_shorttext = get_post_meta($post->ID, 'look_plg1_shorttext', 1);

		?>
		<p>Тип страницы:
			<select name="extra[look_plg1_page_type]">
				<option value="" >не выбрано</option>
				<?php
				foreach($this->page_types as $val=>$title){
					echo '<option value="'.$val.'" '.($look_plg1_page_type==$val?'selected="selected"':'').'>'.$title.'</option>';
				}
				?>
			</select>
		</p>

		<?php
			$medic_line_menu_list = $this->get_medic_line_menu_list();
		?>

		<p>Связанные направления лечения:
			<select multiple="multiple" name="extra[look_plg1_medic_line][]" size="5">
				<?php
				foreach($medic_line_menu_list as $val=>$item){
					$selected = (is_array($look_plg1_medic_line) and in_array($val, $look_plg1_medic_line)) ? 'selected="selected"' : '';
					echo '<option value="'.$val.'" '.$selected.' class="offset'.$item['offset'].'">'.$item['title'].'</option>';
				}
				?>
			</select>
		</p>

		<p>Добавить это направление лечения в меню-шести-избранных?
			<label><input type="radio" name="extra[look_plg1_medic_line_in_six]" value="1" <?php checked($look_plg1_medic_line_in_six, '1'); ?> /> Да</label>
			<label><input type="radio" name="extra[look_plg1_medic_line_in_six]" value="0" <?php checked($look_plg1_medic_line_in_six, '0'); ?> /> Нет</label>
		</p>

		<p>Включить медицинское меню снизу
			<label><input type="radio" name="extra[look_plg1_medic_menu]" value="1" <?php checked($look_plg1_medic_menu, '1'); ?> /> Да</label>
			<label><input type="radio" name="extra[look_plg1_medic_menu]" value="0" <?php checked($look_plg1_medic_menu, '0'); ?> /> Нет</label>
		</p>
		<p>Включить красный блок снизу
			<label><input type="radio" name="extra[look_plg1_red_enabler]" value="1" <?php checked($look_plg1_red_enabler, '1'); ?> /> Да</label>
			<label><input type="radio" name="extra[look_plg1_red_enabler]" value="0" <?php checked($look_plg1_red_enabler, '0'); ?> /> Нет</label>
		</p>
		<p>Особый верх сайта
			<label><input type="radio" name="extra[look_plg1_another_header]" value="1" <?php checked($look_plg1_another_header, '1'); ?> /> Да</label>
			<label><input type="radio" name="extra[look_plg1_another_header]" value="0" <?php checked($look_plg1_another_header, '0'); ?> /> Нет</label>
		</p>
		<p>Краткое описание статьи (для направлений лечения)
			<label><textarea name="extra[look_plg1_shorttext]"> <?php if($look_plg1_shorttext) { echo $look_plg1_shorttext; } ?> </textarea></label>
		</p>
		<input type="hidden" name="look_plg1_nonce" value="<?php echo wp_create_nonce(__FILE__); ?>" />
		<?php
	}

	//сохранения настроек для админкского редактора страницы
	function page_config_func_save($post_id) {
		if (!wp_verify_nonce($_POST['look_plg1_nonce'], __FILE__)) return false; // Проверка, что сохраняется именно нужная нам страница.
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return false; // Проверка, что это не автосохранение
		if (!current_user_can('edit_post', $post_id)) return false; // Проверка, что пользователь может изменять этот пост
		if(!isset($_POST['extra']) ) return false;    // Проверка, что нам пришли все поля

		if(!isset($_POST['extra']['look_plg1_medic_line'])) {
			$_POST['extra']['look_plg1_medic_line'] = [];
		}
		foreach($_POST['extra'] as $key=>$value){ // Циклом добавляем поля. Можно и в ручную это делать... Но так проще добавить новое поле
			if($key=='look_plg1_medic_line') {
				$this->change_clinic2medicline_link($post_id, $value);
			}
			if(empty($value) AND $value != 0){ // Если значение пустое и не равно 0
				delete_post_meta($post_id, $key); // Удаляем это поле из мета-данных
				continue; // Продолжаем
			}
			update_post_meta($post_id, $key, $value); // Обновляем или добавляем мета-данные
		}
		return $post_id;
	}


	//из меню клиник выдергиваем список корневых - сетей клиник, и остальных клиник для автоподгрузки
	public function clinikmenu_root_content($menu_id) {

		$menu = wp_get_nav_menu_object($menu_id);

		$menu_items = wp_get_nav_menu_items($menu->term_id);
		$clinik_list = [];
		$list = [];
		foreach ( (array) $menu_items as $key => $menu_item ) {
			if(isset($menu_item->menu_item_parent) and $menu_item->menu_item_parent>0) {
				$list[] = $menu_item->object_id;
			}else{
				$clinik_list[] = '<div class="clinic_nets_unit"><a href="'.$menu_item->url.'">'.$menu_item->title.'</div>';
			}
		}

		return array($list, $clinik_list);
	}


	//содержимое менюшки для отрисовки хлебных крошек
	public static function menu_for_breadcrumb($menu_id, $page_id, $parent_article_id=0) {
		$menu = wp_get_nav_menu_object( $menu_id );

		$list = [];

		$menu_items = wp_get_nav_menu_items($menu->term_id);

		$parent_menu_id = 0;
		foreach ( (array) $menu_items as $key => $menu_item ) {
			if($menu_item->object_id == $page_id){
				if(isset($menu_item->menu_item_parent) and $menu_item->menu_item_parent>0) {
					$parent_menu_id = $menu_item->menu_item_parent;
				}
				break;
			}
		}
		while($parent_menu_id>0) {
			$curr_parent_menu_id = $parent_menu_id;
			foreach ( (array) $menu_items as $key => $menu_item ) {
				if($menu_item->ID == $parent_menu_id){
					$list[] = $menu_item->object_id;

					if(isset($menu_item->menu_item_parent) and $menu_item->menu_item_parent>0) {
						$curr_parent_menu_id = $menu_item->menu_item_parent;
					}else{
						$curr_parent_menu_id = 0;
					}
					break;
				}
			}
			$parent_menu_id = ($parent_menu_id != $curr_parent_menu_id) ? $curr_parent_menu_id : 0;
		}
		if($parent_article_id>0){
			$list[] = $parent_article_id;
		}
		if(count($list)) { $list = array_reverse($list); }

		return $list;

	}


	//содержимое клиник по идентификатору страницы сети клиник
	public function clinikmenu_by_parent($menu_id, $parent_page_id) {

		$menu = wp_get_nav_menu_object( $menu_id );
		$menu_items = wp_get_nav_menu_items($menu->term_id);

		$list = [];

		$parent_id = 0;
		foreach ( (array) $menu_items as $key => $menu_item ) {
			if($menu_item->object_id == $parent_page_id){
				$parent_id = $menu_item->ID;
				break;
			}
		}

		if($parent_id) {
			foreach ( (array) $menu_items as $key => $menu_item ) {
				if(isset($menu_item->menu_item_parent) and $menu_item->menu_item_parent==$parent_id) {
					$list[] = $menu_item->object_id;
				}
			}
		}

		return $list;
	}


	//добавка на страницу разной всячины после отрисовки тела страницы
	public function special_bottom_content($content) {
		$post_id = get_the_ID();
		$page_type = get_post_meta( $post_id, 'look_plg1_page_type', 1);

		$content .= '<script language="JavaScript">
					page_type = "'.$page_type.'";
				</script>';

		if($post_id==24) { //хак для формы, которая оставляет после себя местечко
			$content .= '<div class="bottom_line" style="margin: 0 0 -50px;"></div>';
		}

		$page_list = '';


		if($page_type=='speciality') {
			$speciality_submenu_list = $this->get_medic_menu_branch_by_page_id($post_id);
			$content .= $this->create_speciality_submenu($speciality_submenu_list);

			$page_list = $this->clinic2medicline_get_clinics([$post_id]);
		}
		if($page_type=='country') {
			list($page_list, $clinik_net_list) = $this->clinikmenu_root_content(self::CLINIK_MENU_ID);
		}
		if($page_type=='clinik_net') {
			$page_list = $this->clinikmenu_by_parent(self::CLINIK_MENU_ID, $post_id);
		}

		if($page_list) {
			$content .= '<div class="container clinic_net"></div>';
			$content .= '<div class="container"><div class="row"><div class="clinic_waiter">Подождите немного, страница загружается</div></div></div>';
			$content .= '
				<script language="JavaScript">
					clinik_list = "'.implode(',',$page_list).'".split(",");
					clinik_list_bak = clinik_list.slice();
				</script>
			';
		}

		if($clinik_net_list and count($clinik_net_list)) {
			$content .= '<script language="JavaScript">'."\n";
			foreach($clinik_net_list as $clinik_net) {
				$content .= 'clinik_net_list.push("'.addslashes($clinik_net).'");'."\n";
			}
			$content .= '</script>'."\n";
		}


		return $content;
	}

	//исходник фильтра клиник для низа страницы
	private function create_speciality_submenu($speciality_submenu_list)
	{
		$list = '';
		foreach ($speciality_submenu_list as $i=>$menu_item) {
			$list .= '<li id="specmenu-item-'.$menu_item['object_id'].'" class="menu-item">';
			$list .= '   '.$menu_item['title'].'';
			$list .= '</li>';
		}
		if(!$list) { return ''; }

		$content = '<div class="container speciality_submenu"><div class="row">';
		$content .= '<div class="title">Фильтр клиник</div>';
		$content .= '<div class="speciality_submenu_body col-md-12">';
		$content .= '<ul id="menu-speciality" class="menu">';
		$content .= $list;
		$content .= '</ul>';
		$content .= '</div></div></div>';

		return $content;
	}


	//получение карточки клиники для аякса
	function get_page_card() {
		//global $wpdb;
		global $more;

		$page_id = intval( $_POST['page_id'] );
		$result = ['page_id'=>$page_id];

		$more_bak = $more;
		$more = 1;
		$post = get_post($page_id);
		$more = $more_bak;


		$result['title'] = $post->post_title;
		//описалово не обрезается по more, приходится делать все самому
		$result['desc'] = mb_substr($post->post_content, 0, 200).'...';


		$img_list = [];

		$img_resize_template = array(
			'width'   => 514,
			'height'  => 280,
			'classes' => 'clinic_thumb',
		);

		//$size = array(514, 280);
		if ( has_post_thumbnail($page_id) ) {
			//$img_list[] = get_the_post_thumbnail($page_id, 'clinic_list_size');

			$img_resize_template['src'] = array_shift( wp_get_attachment_image_src( get_post_thumbnail_id( $page_id ), "Full" ) );
			$img_list[] = dynamic_image_resize( $img_resize_template )->__toString();

		}
		if (class_exists('MultiPostThumbnails')) {
			for ($i =1; $i<=5; $i++) {
				$box_id = 'thmbnl_' . $i;

				$post_thumbnail_id = MultiPostThumbnails::get_post_thumbnail_id(get_post_type($page_id), $box_id, $page_id);
				$img_resize_template['src'] = wp_get_attachment_url($post_thumbnail_id);
				if($img_resize_template['src']) {
					$img = dynamic_image_resize( $img_resize_template )->__toString();
					//$img = MultiPostThumbnails::get_the_post_thumbnail(get_post_type($page_id), $box_id, $page_id, 'clinic_list_size');
					$img_list[] = $img;
				}
			}
		}
		$result['img_list'] = $img_list;
		$result['url'] = get_permalink( $page_id );

		echo json_encode($result);

		wp_die(); // выход нужен для того, чтобы в ответе не было ничего лишнего, только то что возвращает функция
	}


	//хлебные крошки - функция из сети с правками
	public static function breadcrumbs() { //от димона - http://dimox.name/wordpress-breadcrumbs-without-a-plugin/

		/* === ОПЦИИ === */
		$text['home'] = 'Главная'; // текст ссылки "Главная"
		$text['category'] = 'Архив рубрики "%s"'; // текст для страницы рубрики
		$text['search'] = 'Результаты поиска по запросу "%s"'; // текст для страницы с результатами поиска
		$text['tag'] = 'Записи с тегом "%s"'; // текст для страницы тега
		$text['author'] = 'Статьи автора %s'; // текст для страницы автора
		$text['404'] = 'Ошибка 404'; // текст для страницы 404

		$show_current = 1; // 1 - показывать название текущей статьи/страницы/рубрики, 0 - не показывать
		$show_on_home = 0; // 1 - показывать "хлебные крошки" на главной странице, 0 - не показывать
		$show_home_link = 1; // 1 - показывать ссылку "Главная", 0 - не показывать
		$show_title = 1; // 1 - показывать подсказку (title) для ссылок, 0 - не показывать
		$delimiter = ' &rarr; '; // разделить между "крошками"
		$before = '<span class="current">'; // тег перед текущей "крошкой"
		$after = '</span>'; // тег после текущей "крошки"
		/* === КОНЕЦ ОПЦИЙ === */

		global $post;
		$home_link = home_url('/');
		$link_before = '<span typeof="v:Breadcrumb">';
		$link_after = '</span>';
		$link_attr = ' rel="v:url" property="v:title"';
		$link = $link_before . '<a' . $link_attr . ' href="%1$s">%2$s</a>' . $link_after;
		$parent_id = $parent_id_2 = $post->post_parent;
		$frontpage_id = get_option('page_on_front');

		$html = '';
		if (is_home() || is_front_page()) {

			if ($show_on_home == 1) {
				$html .= '<div class="breadcrumbs"><a href="' . $home_link . '">' . $text['home'] . '</a></div>';
			}

		} else {

			$html = '<div class="breadcrumbs" xmlns:v="http://rdf.data-vocabulary.org/#">';
			if ($show_home_link == 1) {
				$html .= '<a href="' . $home_link . '" rel="v:url" property="v:title">' . $text['home'] . '</a>';
				if ($frontpage_id == 0 || $parent_id != $frontpage_id) $html .= $delimiter;
			}

			if ( is_category() ) {
				$this_cat = get_category(get_query_var('cat'), false);
				if ($this_cat->parent != 0) {
					$cats = get_category_parents($this_cat->parent, TRUE, $delimiter);
					if ($show_current == 0) $cats = preg_replace("#^(.+)$delimiter$#", "$1", $cats);
					$cats = str_replace('<a', $link_before . '<a' . $link_attr, $cats);
					$cats = str_replace('</a>', '</a>' . $link_after, $cats);
					if ($show_title == 0) $cats = preg_replace('/ title="(.*?)"/', '', $cats);
					$html .= $cats;
				}
				if ($show_current == 1) $html .= $before . sprintf($text['category'], single_cat_title('', false)) . $after;

			} elseif ( is_search() ) {
				$html .= $before . sprintf($text['search'], get_search_query()) . $after;

			} elseif ( is_day() ) {
				$html .= sprintf($link, get_year_link(get_the_time('Y')), get_the_time('Y')) . $delimiter;
				$html .= sprintf($link, get_month_link(get_the_time('Y'),get_the_time('m')), get_the_time('F')) . $delimiter;
				$html .= $before . get_the_time('d') . $after;

			} elseif ( is_month() ) {
				$html .= sprintf($link, get_year_link(get_the_time('Y')), get_the_time('Y')) . $delimiter;
				$html .= $before . get_the_time('F') . $after;

			} elseif ( is_year() ) {
				$html .= $before . get_the_time('Y') . $after;

			} elseif ( is_single() && !is_attachment() ) {
				if ( get_post_type() != 'post' ) {
					$post_type = get_post_type_object(get_post_type());
					$slug = $post_type->rewrite;
					printf($link, $home_link . $slug['slug'] . '/', $post_type->labels->singular_name);
					if ($show_current == 1) $html .= $delimiter . $before . get_the_title() . $after;
				} else {
					$cat = get_the_category(); $cat = $cat[0];
					$cats = get_category_parents($cat, TRUE, $delimiter);
					if ($show_current == 0) $cats = preg_replace("#^(.+)$delimiter$#", "$1", $cats);
					$cats = str_replace('<a', $link_before . '<a' . $link_attr, $cats);
					$cats = str_replace('</a>', '</a>' . $link_after, $cats);
					if ($show_title == 0) $cats = preg_replace('/ title="(.*?)"/', '', $cats);
					$html .= $cats;
					if ($show_current == 1) $html .= $before . get_the_title() . $after;
				}

			} elseif ( !is_single() && !is_page() && get_post_type() != 'post' && !is_404() ) {
				$post_type = get_post_type_object(get_post_type());
				$html .= $before . $post_type->labels->singular_name . $after;

			} elseif ( is_attachment() ) {
				$parent = get_post($parent_id);
				$cat = get_the_category($parent->ID); $cat = $cat[0];
				if ($cat) {
					$cats = get_category_parents($cat, TRUE, $delimiter);
					$cats = str_replace('<a', $link_before . '<a' . $link_attr, $cats);
					$cats = str_replace('</a>', '</a>' . $link_after, $cats);
					if ($show_title == 0) $cats = preg_replace('/ title="(.*?)"/', '', $cats);
					$html .= $cats;
				}
				printf($link, get_permalink($parent), $parent->post_title);
				if ($show_current == 1) $html .= $delimiter . $before . get_the_title() . $after;

			} elseif ( is_page() && !$parent_id ) {
				$page_type = get_post_meta($post->ID, 'look_plg1_page_type', 1);

				$breadcrumbs_list = [];
				switch($page_type) {
					case 'clinic':
						$breadcrumbs_list = self::menu_for_breadcrumb(self::CLINIK_MENU_ID, $post->ID);
						break;
					case 'speciality':
						$breadcrumbs_list = self::menu_for_breadcrumb(self::MEDIC_LINE_MENU_ID, $post->ID, 16);
						break;
				}


				foreach($breadcrumbs_list as $i=>$pg_id) {
					$html .= sprintf($link, get_permalink($pg_id), get_the_title($pg_id));
					$html .= $delimiter;
				}

				if ($show_current == 1) $html .= $before . get_the_title() . $after;

			} elseif ( is_page() && $parent_id ) {
				if ($parent_id != $frontpage_id) {
					$breadcrumbs = array();
					while ($parent_id) {
						$page = get_page($parent_id);
						if ($parent_id != $frontpage_id) {
							$breadcrumbs[] = sprintf($link, get_permalink($page->ID), get_the_title($page->ID));
						}
						$parent_id = $page->post_parent;
					}
					$breadcrumbs = array_reverse($breadcrumbs);
					for ($i = 0; $i < count($breadcrumbs); $i++) {
						$html .= $breadcrumbs[$i];
						if ($i != count($breadcrumbs)-1) $html .= $delimiter;
					}
				}

				if ($show_current == 1) {
					if ($show_home_link == 1 || ($parent_id_2 != 0 && $parent_id_2 != $frontpage_id)) $html .= $delimiter;
					$html .= $before . get_the_title() . $after;
				}

			} elseif ( is_tag() ) {
				$html .= $before . sprintf($text['tag'], single_tag_title('', false)) . $after;

			} elseif ( is_author() ) {
				global $author;
				$userdata = get_userdata($author);
				$html .= $before . sprintf($text['author'], $userdata->display_name) . $after;

			} elseif ( is_404() ) {
				$html .= $before . $text['404'] . $after;

			} elseif ( has_post_format() && !is_singular() ) {
				$html .= get_post_format_string( get_post_format() );
			}

			if ( get_query_var('paged') ) {
				if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() ) $html .= ' (';
				$html .= 'Страница ' . get_query_var('paged');
				if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() ) $html .= ')';
			}

			$html .= '</div><!-- .breadcrumbs -->';

		}
		return $html;

	} // end dimox_breadcrumbs()

	function medic_line_menu_list_cmp($a, $b) {
		//echo '!'.strcmp($a['title'], $b['title']).'! ';
		return  strcmp($a['title'], $b['title']);
	}

	//содержимое меню специализаций (направлений лечения)
	function get_medic_line_menu_list($with_subitem=1) {

		$menu = wp_get_nav_menu_object(self::MEDIC_LINE_MENU_ID);

		$this->tmp_menu_items4tree = wp_get_nav_menu_items($menu->term_id);
		$this->tmp_menu_tree = [];

		$this->with_subitem = $with_subitem;
		$this->fill_medic_line_menu_list_by_parent(0);
//echo '??'.$this->tmp_menu_tree[array_keys($this->tmp_menu_tree)[0]]['title'].'??';
		uasort($this->tmp_menu_tree, array($this, 'medic_line_menu_list_cmp'));
		//print_r($this->tmp_menu_tree);
		//echo '??'.$this->tmp_menu_tree[array_keys($this->tmp_menu_tree)[0]]['title'].'??';

		return $this->tmp_menu_tree;
	}


	//поиск пукнтов меню по паренту, чтобы отрисовать отступами древовидную структуру для вып. списка
	function fill_medic_line_menu_list_by_parent($parent_id, $offset = 0) {
/*
WP_Post Object
(
    [ID] => 81
    [post_author] => 1
    [post_date] => 2015-03-30 11:31:25
    [post_date_gmt] => 2015-03-30 08:31:25
    [post_content] =>
    [post_title] =>
    [post_excerpt] =>
    [post_status] => publish
    [comment_status] => open
    [ping_status] => open
    [post_password] =>
    [post_name] => 81
    [to_ping] =>
    [pinged] =>
    [post_modified] => 2015-04-09 15:58:42
    [post_modified_gmt] => 2015-04-09 12:58:42
    [post_content_filtered] =>
    [post_parent] => 0
    [guid] => http://www.look1.cyb/81/
    [menu_order] => 18
    [post_type] => nav_menu_item
    [post_mime_type] =>
    [comment_count] => 0
    [filter] => raw
    [db_id] => 81
    [menu_item_parent] => 0
    [object_id] => 80
    [object] => page
    [type] => post_type
    [type_label] => Страница
    [url] => http://www.look1.cyb/%d0%b1%d0%b5%d1%80%d0%b5%d0%bc%d0%b5%d0%bd%d0%bd%d0%be%d1%81%d1%82%d1%8c-%d0%b8-%d1%80%d0%be%d0%b4%d1%8b/
    [title] => Беременность и роды
    [target] =>
    [attr_title] =>
    [description] =>
    [classes] => Array
        (
            [0] =>
        )

    [xfn] =>
)

*/
		foreach ( (array) $this->tmp_menu_items4tree as $key => $menu_item ) {
			$curr_parent_id = (isset($menu_item->menu_item_parent) and $menu_item->menu_item_parent>0)? $menu_item->menu_item_parent : 0;
			if($curr_parent_id==$parent_id) {
				$this->tmp_menu_tree[$menu_item->object_id] = ['title'=>$menu_item->title, 'offset'=>$offset, 'url'=>$menu_item->url, 'object_id'=>$menu_item->object_id];
				if($this->with_subitem) { $this->fill_medic_line_menu_list_by_parent($menu_item->ID, 1+$offset); }
			}
		}
	}


	//поиск ветви меню специализаций по идентификатору страницы
	function get_medic_menu_branch_by_page_id($page_id) {
		$menu = wp_get_nav_menu_object(self::MEDIC_LINE_MENU_ID);

		$menu_items = wp_get_nav_menu_items($menu->term_id);

		$parent_menu_id = 0;
		foreach ( (array) $menu_items as $key => $menu_item ) {
			if($menu_item->object_id==$page_id){
				$parent_menu_id = $menu_item->ID;
				break;
			}
		}

		if(!$parent_menu_id) { return []; }

		$res = [];
		foreach ( (array) $menu_items as $key => $menu_item ) {
			if(isset($menu_item->menu_item_parent) and $menu_item->menu_item_parent==$parent_menu_id) {
				$res[] = ['url'=>$menu_item->url, 'title'=>$menu_item->title, 'object_id'=>$menu_item->object_id];
			}
		}
		return $res;

	}


	//процедура записи в таблицу привязки текущей станицы к пунктам меню специализации
	function change_clinic2medicline_link($post_id, $value) {
		if(!($post_id>0)) return;

		global $wpdb;
		$table_name = $this->clinic2medicline_tblname('clinic2medicline');


		$wpdb->query($wpdb->prepare('DELETE FROM '.$table_name.' WHERE `clinic_page_id`=%d',$post_id));
		$insert = [];
		foreach($value as $val){
			if($val>0) { $insert[] = ((int)$post_id).','.((int)$val); }
		}
		if(count($insert)) {
			$wpdb->query('INSERT INTO '.$table_name.' (`clinic_page_id`, `medicline_page_id`) VALUES ('.implode('), (',$insert).')');
		}


	}


	//получаю список клиник по специализациям
	function clinic2medicline_get_clinics($values) {
		$res = [];
		if(!$values or !count($values)) {
			return $res;
		}

		global $wpdb;
		$table_name = $this->clinic2medicline_tblname('clinic2medicline');

		$val_lst = array_map(function($val){ return $val*1; }, $values);
		$val_lst = array_unique($val_lst);
		$lst = implode(', ', $val_lst);

		$query = 'SELECT `clinic_page_id` FROM '.$table_name.' WHERE `medicline_page_id` IN ('.($lst?$lst:'0').') group by `clinic_page_id`';
		$res_list = $wpdb->get_results($query, OBJECT);

		foreach($res_list as $obj){
			$res[] = $obj->clinic_page_id;
		}
		return $res;
	}

	function get_cliniks_by_speciality() {
		$spec_list = filter_input(INPUT_POST, 'active_list', FILTER_DEFAULT , FILTER_REQUIRE_ARRAY);

//		echo json_encode($spec_list);
		$clinik_list = $this->clinic2medicline_get_clinics($spec_list);
		echo json_encode(['clinik_list'=>$clinik_list]);
		wp_die();
	}

	function bottom_medicline_menu() {

		$res = '<div class="medicline_menu_in_text">';
		$res .= '  <div class="shadow_top"></div>';

		$res .= '<p class="block_title">Направления лечения в Швейцарии</p>';
		$res .= '<p class="block_desc">'.get_theme_mod('btm_medicline_menu_text', 'здесь должно быть описание').'</p>';


		$medic_line_menu_list = $this->get_medic_line_menu_list(0);

		$res .= '<div class="container">';
		$res .= '<div class="row">';
		$res .= '<div class="col-md-12">';
		$res .= '<ul class="mediclines_in_article">';
		foreach($medic_line_menu_list as $val=>$item){
			$res .= '<li class="col-md-3"><a href="'.$item['url'].'">'.$item['title'].'</a></li>';
		}
		$res .= '</ul>';
		$res .= '  </div></div></div>';
		$res .= '<div class="container">';
		$res .= '<div class="row"><div class="block_all_dirs pull-right"><a href="/directions">Все направления</a></div></div></div>';
		$res .= '  <div class="shadow_bottom"></div>';
		$res .= '</div>';
		return $res;
	}

	function all_mediclines_menu() {
		$medic_line_menu_list = $this->get_medic_line_menu_list(0);
		$res = '<ul class="menu">';
		foreach($medic_line_menu_list as $val=>$item){
			$res .= '<li id="menu-item-'.$item['object_id'].'" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-'.$item['object_id'].'"><a href="'.$item['url'].'">'.$item['title'].'</a></li>';
		}
		$res .= '</ul>';
		return $res;
	}


	function article_banners() {

		global $post;

		$res = '';
		if ( is_page() ) {
			$img_resize_template = array(
				'width'   => 455,
				'height'  => 266,
				'classes' => 'article_banner_thumb',
			);

			$img_bigsize_template = array(
				'width'   => 1068,
				'height'  => 628,
				'classes' => 'article_banner_thumb',
			);

			$img_list = [];
			if (class_exists('MultiPostThumbnails')) {
				for ($i =1; $i<=25; $i++) {
					$box_id = 'article_banner_' . $i;

					$post_thumbnail_id = MultiPostThumbnails::get_post_thumbnail_id(get_post_type(), $box_id, $post->ID);
					$img_resize_template['src'] = wp_get_attachment_url($post_thumbnail_id);
					//print_r(wp_get_attachment_image_src($post_thumbnail_id));
					if($img_resize_template['src']) {
						$img = dynamic_image_resize( $img_resize_template )->__toString();
						$img_bigsize_template['src'] = $img_resize_template['src'];
						$big_img_html = dynamic_image_resize( $img_bigsize_template )->__toString();
						$m = [];$big_img = '';
						if(preg_match('/src="([^"]+)"/', $big_img_html, $m)) {
							$big_img = $m[1];
						}

						if($img and $big_img) { $img_list[] = ['thmb'=>$img,'full'=>$big_img]; }
					}
				}
			}

			if(count($img_list)) {
				$circles = [];
				$res .= '<div class="container articles_banners">';

				$res .= '<div class="row">';
				$res .= '<div class="bann_left_cont"><div class="bann_left"></div></div>';
				$res .= '<div class="bann_right_cont"><div class="bann_right"></div></div>';
				$res .= '<div class="banns ">';
				$i = 0;
				foreach ($img_list as $img) {
					$res .= '<div class="bann bann' . $i . '" data-full-img="'.$img['full'].'">' . $img['thmb'] . '</div>';
					$circles[] = $i++;
				}
				$res .= '</div>';
				$res .= '</div>';

				$res .= '</div>';
			}

		}
		return $res;

	}


	function six_medicline_block() {
		$res = '<div class="container">';
		$res .= '<div class="row">';
		$medic_line_menu_list = $this->get_medic_line_menu_list();
		foreach($medic_line_menu_list as $val=>$item){
			if(get_post_meta($item['object_id'], 'look_plg1_medic_line_in_six', true)>0) {
				$shorttext = get_post_meta($item['object_id'], 'look_plg1_shorttext', 1);

				$res .= '<div class="col-md-4 napravlenie-main" onclick="window.location=\''.$item['url'].'\';return false;">';
				$res .= '	<div class="title">'.$item['title'].'</div>';
				$res .= '	<div class="desc">'.$shorttext.'</div>';
				$res .= '	<div class="link"><a href="' . $item['url'] . '">Узнать больше</a></div>';
				$res .= '</div>';
			}
		}
		$res .= '</div>';
		$res .= '</div>';
		return $res;
	}




}

$look_plg1 = new look_plg1();


