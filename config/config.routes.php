<?php

	class routeInfo {

		public $route, $template, $controller, $isregex;

		public function __construct($route, $template, $controller = null, $isregex = false) {
			$this->route = $route;
			$this->template = $template;
			$this->controller = $controller;
			$this->isregex = $isregex;
		}

	}

	class routes {

		private $routes = array();

		public function __construct() {
			$this->routes = array(
				new routeInfo('/complects\/\.*/', 'complects', 'complects'),
				new routeInfo('zadat-vopros', 'feedback', 'feedback'),
				new routeInfo('order', 'order', 'order'),
				new routeInfo('orderout', 'orderout'),
				new routeInfo('payment/success', 'payment-success'),
				new routeInfo('payment/done', 'payment-success-other'),
				new routeInfo('payment/fail', 'payment-fail'),
				new routeInfo('/login.*/', 'login'),
				new routeInfo('profile', 'profile', 'profile'),
				new routeInfo('profile/orders', 'profile-orders', 'profile'),
				new routeInfo('profile/addresses', 'profile-addresses', 'profile'),
				new routeInfo('profile/balance', 'profile-balance', 'profile'),
				new routeInfo('profile/promocodes', 'profile-promocodes', 'profile'),
				new routeInfo('profile/user', 'profile-user', 'profile'),
				new routeInfo('profile/logout', 'profile', 'profile'),
				new routeInfo('actions/status', 'actions-status', 'actions'),
				new routeInfo('actions/prize', 'actions-prize', 'actions'),
				new routeInfo('401', '401'),
				new routeInfo('403', '403'),
				new routeInfo('404', '404'),
				new routeInfo('500', '500')
			);
		}

		public function in($path) {
			if (empty($path)) return null;
			$path = ltrim($path, '/');
			$path = rtrim($path, '/');
			$path = strtolower($path);
			$path = preg_replace('/\&.*/', '', $path);
			$routeInfo = null;
			foreach ($this->routes as $r) {
				if (@preg_match($r->route, null) === false) {
					if ($r->route === $path) {
						$routeInfo = $r;
						break;
					}
				} else {
					if (@preg_match($r->route, $path) > 0) {
						$routeInfo = $r;
						break;
					}
				}
			}
			return $routeInfo;
		}

	}

?>