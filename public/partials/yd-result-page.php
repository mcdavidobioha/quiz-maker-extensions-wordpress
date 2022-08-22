<?php

add_action('yd_new_result_page', 'yd_result_page',12,1);
if (!function_exists('yd_result_page')){
	function yd_result_page(){
		return 'yd_result_page';
	}
}