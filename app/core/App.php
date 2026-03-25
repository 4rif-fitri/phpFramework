<?php

class App
{
	protected $controller = "Home";
	protected $method = "index";
	protected $params = [];

	// Definisi Middleware untuk setiap controller/method
	private $routes = [
		'auth' => ['mahasiswa', 'gallery', 'albums', 'logout', 'users', 'addAlbum'],
		'guest' => ['login', 'register', 'home']
	];

	public function __construct()
	{
		$url = $this->parseURL();

		// 1. Tentukan Controller
		if (isset($url[0]) && file_exists(APPROOT . '/app/controllers/' . ucfirst($url[0]) . '.php')) {
			$this->controller = ucfirst($url[0]);
			unset($url[0]);
		}

		// 2. SEMAK MIDDLEWARE SEBELUM LOAD CONTROLLER
		$this->checkMiddleware($this->controller);

		require_once APPROOT . '/app/controllers/' . $this->controller . '.php';
		$this->controller = new $this->controller;

		// 3. Tentukan Method
		if (isset($url[1])) {
			if (method_exists($this->controller, $url[1])) {
				$this->method = $url[1];
				unset($url[1]);
			}
		}

		if (!empty($url)) {
			$this->params = array_values($url);
		}

		call_user_func_array([$this->controller, $this->method], $this->params);
	}

	private function checkMiddleware($controllerName)
	{
		$name = strtolower($controllerName);

		if (in_array($name, $this->routes['auth'])) {
			Middleware::run('auth');
		}

		if (in_array($name, $this->routes['guest'])) {
			// Kecuali jika user mahu ke login/register walaupun sudah login
			Middleware::run('guest');
		}
	}

	public function parseURL()
	{
		if (isset($_GET["url"])) {
			$url = rtrim($_GET["url"], "/");
			$url = filter_var($url, FILTER_SANITIZE_URL);
			return explode("/", $url);
		}
		return [];
	}
}
