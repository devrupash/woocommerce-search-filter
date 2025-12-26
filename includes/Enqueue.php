<?php 
/*
Enqueue CSS and JS
*/
namespace WS_Filter;

class Enqueue{

	public function __construct(){
		
		add_action( "wp_enqueue_scripts", array( $this, "wp_enqueue_scripts") );

	}

	public function wp_enqueue_scripts(){

		wp_register_style( "ws-filter-style", WS_FILTER_PLUGIN_URL . "assets/css/style.css", array(), time(), "all" );
		wp_register_script( "ws-filter-alpine", WS_FILTER_PLUGIN_URL . "assets/js/alpine-cdn.min.js" );

		wp_localize_script( "ws-filter-alpine", "WS_filter", array(
			"ajax_url" => admin_url("admin-ajax.php")
		) );

	}

}