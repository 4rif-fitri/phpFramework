<?php 

class About extends Controller{
	public function index($lorem = "somewone"){
		$this->view("about/index");
	} 

	public function page(){
		$this->view("about/page");
	}

	public function logout()
	{
		session_destroy();
		header('Location: ' . BASEURL . '/login');
	}
}