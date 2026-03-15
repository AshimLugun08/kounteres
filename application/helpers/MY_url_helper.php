<?php 
	if(!defined('BASEPATH')) exit('No direct script access allowed');
	if(!function_exists('file_url')) {
  		function file_url($uri=''){
			$url=base_url($uri);
			$url=str_replace("/index.php","",$url);
			return $url;
		}
	}

	if (!function_exists('api_url')) {
		function api_url($path = '') {
			$CI =& get_instance();
			$api_url = $CI->config->item('api_url');
			return $api_url . $path;
		}
	}
	
?>