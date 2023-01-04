<?php namespace App\External;

class HTMLObjectSuffix{
	public static function get_HTMLObjectSuffix(){
		$retVal = '';
		$retVal = $retVal."".strtoupper(uniqid());
		return strtoupper(trim($retVal));
	}
}