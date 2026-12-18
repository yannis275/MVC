<?php

namespace App\Core;

use App\Controllers\ErrorController;

class Router
{
	private array $routes = [];

	public function get(string $pattern, callable $callback, array $middlewares = [])
	{
		$this->routes['GET'][$pattern] = [
			'callback' => $callback,
			'middlewares' => $middlewares
		];
	}

	public function post(string $pattern, callable $callback, array $middlewares = [])
	{
		$this->routes['POST'][$pattern] = [
			'callback' => $callback,
			'middlewares' => $middlewares
		];
	}

	public function dispatch()
	{
		$method = $_SERVER['REQUEST_METHOD'];
		$path = $_GET['uri'] ?? '/';

		// Nettoyer le chemin des slashes de fin
		$path = rtrim($path, '/');
		if (empty($path)) {
			$path = '/';
		}

		// Parcourir toutes les routes de la méthode HTTP
		foreach ($this->routes[$method] ?? [] as $pattern => $route) {

			// Vérification exacte d'abord
			if ($pattern === $path) {
				// Exécuter les middlewares
				foreach ($route['middlewares'] as $middleware) {
					call_user_func($middleware);
				}

				call_user_func($route['callback']);
				return;
			}

			// Support des expressions régulières
			$regexPattern = $this->convertToRegex($pattern);

			if (preg_match($regexPattern, $path, $matches)) {
				array_shift($matches);

				// Exécuter les middlewares
				foreach ($route['middlewares'] as $middleware) {
					call_user_func($middleware);
				}

				// Appeler le callback avec les paramètres capturés
				call_user_func_array($route['callback'], $matches);
				return;
			}
		}

		// Aucune route trouvée
		http_response_code(404);

		$controller = new ErrorController();
		$controller->notFound();
	}
	/**
	 * Convertit un pattern de route en expression régulière
	 */
	private function convertToRegex(string $pattern): string
	{
		// Échapper les caractères spéciaux regex sauf nos placeholders
		$pattern = preg_quote($pattern, '#');

		// Remplacer les placeholders échappés par leurs regex
		$pattern = str_replace('\(\[0\-9\]\+\)', '([0-9]+)', $pattern);
		$pattern = str_replace('\(\[a-zA-Z0-9\]\+\)', '([a-zA-Z0-9]+)', $pattern);

		// Ancrer le pattern au début et à la fin
		return '#^' . $pattern . '$#';
	}
}
