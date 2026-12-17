<?php

if (!defined('ABSPATH')) exit;

class ServicesSectionPlugin{
    function __construct(){
        $this -> loaded_classes();
    }

    function loaded_classes(){
		require_once SERVICES_SECTION_DIR_PATH . 'includes/ssbPlugin/inc/Init.php';
		require_once SERVICES_SECTION_DIR_PATH . 'includes/ssbPlugin/inc/AdminMenu.php';
		require_once SERVICES_SECTION_DIR_PATH . 'includes/ssbPlugin/inc/Enqueue.php';
		require_once SERVICES_SECTION_DIR_PATH . 'includes/ssbPlugin/inc/ShortCode.php';
		require_once SERVICES_SECTION_DIR_PATH . 'includes/ssbPlugin/inc/CustomColumn.php';

		new ServicesSection\Init();
		new ServicesSection\AdminMenu();
		new ServicesSection\Enqueue();
		new ServicesSection\ShortCode();
		new ServicesSection\CustomColumn();
	}

}
new ServicesSectionPlugin();
