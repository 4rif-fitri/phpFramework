<?php
class Middleware
{
	public static function run($type)
	{
		if (session_status() == PHP_SESSION_NONE) session_start();

		if ($type == 'auth') {
			if (!isset($_SESSION['user'])) {
				header('Location: ' . BASEURL . '/login');
				exit;
			}
		}

		if ($type == 'guest') {
			if (isset($_SESSION['user'])) {
				header('Location: ' . BASEURL . '/home');
				exit;
			}
		}
	}
}
