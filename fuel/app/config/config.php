<?php
/**
 * Fuel is a fast, lightweight, community driven PHP 5.4+ framework.
 *
 * @package    Fuel
 * @version    1.8.2
 * @author     Fuel Development Team
 * @license    MIT License
 * @copyright  2010 - 2019 Fuel Development Team
 * @link       https://fuelphp.com
 */

return array(

	// ---------- Base URL ----------
	// 'base_url' => null,

	// ---------- URL suffix ----------
	// 'url_suffix' => '',

	// ---------- Index file ----------
	// 'index_file' => false,

	// 'profiling' => false,

	// ---------- File caching ----------
	// 'cache_dir' => APPPATH.'cache/',
	// 'caching' => false,
	// 'cache_lifetime' => 3600,

	// ---------- Output buffering callback ----------
	// 'ob_callback' => null,

	/**
	 * -------------------------------------------------------------------------
	 *  ERROR SETTINGS  ← ★ ここを修正して有効化（Deprecated 表示を抑制）
	 * -------------------------------------------------------------------------
	 */
	'errors' => array(
		'display'      => false,     // ← 画面へのエラー表示を止める
		'continue_on'  => array(),
		'throttle'     => 10,
		'notices'      => true,
		'render_prior' => false,
	),

	// ---------- Localization ----------
	// 'language' => 'en',
	// 'language_fallback' => 'en',
	// 'locale' => 'en_US',
	// 'encoding' => 'UTF-8',

	// ---------- DateTime ----------
	// 'server_gmt_offset' => 0,
	// 'default_timezone' => null,
	'default_timezone' => 'Asia/Tokyo',


	// ---------- Logging ----------
	// 'log_threshold'   => Fuel::L_WARNING,
	// 'log_path'        => APPPATH.'logs/',
	// 'log_date_format' => 'Y-m-d H:i:s',

	/**
	 * -------------------------------------------------------------------------
	 *  Security settings
	 * -------------------------------------------------------------------------
	 */
	'security' => array(

		// ---------- CSRF ----------
		// 'csrf_autoload'            => false,
		// 'csrf_autoload_methods'    => array('post', 'put', 'delete'),
		// 'csrf_bad_request_on_fail' => false,
		// 'csrf_auto_token'          => false,
		// 'csrf_token_key'           => 'fuel_csrf_token',
		// 'csrf_expiration'          => 0,

		// ---------- Token salt ----------
		// 'token_salt' => 'put your salt value here to make the token more secure',

		// ---------- Allow X headers ----------
		// 'allow_x_headers' => false,

		// ---------- Input / Output filters ----------
		'uri_filter'   => array('htmlentities'),
		// 'input_filter' => array(),

		'output_filter' => array('Security::htmlentities'),

		// ---------- HTML entities ----------
		// 'htmlentities_flags' => ENT_QUOTES,
		// 'htmlentities_double_encode' => false,

		// 'auto_filter_output' => true,

		'whitelisted_classes' => array(
			'Fuel\\Core\\Presenter',
			'Fuel\\Core\\Response',
			'Fuel\\Core\\View',
			'Fuel\\Core\\ViewModel',
			'Closure',
		),
	),

	// ---------- Cookie settings ----------
	// 'cookie' => array(
	//     'expiration' => 0,
	//     'path' => '/',
	//     'domain' => null,
	//     'secure' => false,
	//     'http_only' => false,
	// ),

	// ---------- Validation settings ----------
	// 'validation' => array(
	//     'global_input_fallback' => true,
	// ),

	// ---------- Controller prefix ----------
	// 'controller_prefix' => 'Controller_',

	// ---------- Routing settings ----------
	// 'routing' => array(
	//     'case_sensitive' => true,
	//     'strip_extension' => true,
	// ),

	// ---------- Module paths ----------
	// 'module_paths' => array(
	//     // APPPATH.'modules'.DS
	// ),

	// ---------- Package paths ----------
	'package_paths' => array(
		PKGPATH,
	),

	// ---------- Always load ----------
	// 'always_load' => array(
	//     'packages' => array(
	//         // 'orm',
	//     ),
	//     'modules' => array(),
	//     'classes' => array(),
	//     'config' => array(),
	//     'language' => array(),
	// ),
);
