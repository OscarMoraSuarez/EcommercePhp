<?php
	/*=================================
	 Depurar errores
	===================================*/
	ini_set("display_errors",1);
	ini_set("log_errors",1);
	ini_set("error_log","/var/www/html/Ecommerce/web/php_error_log");
	
	// error reporting level
	error_reporting(E_ALL);

	require_once "controllers/controller.template.php";

	$index= new TemplateController();
	$index->index();

