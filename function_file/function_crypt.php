<?php
if(!function_exists("encrypt")):
	function encrypt($sData, $sKey='keico'){
		$sResult = '';
		for($i=0;$i<strlen($sData);$i++){
			$sChar    = substr($sData, $i, 1);
			$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
			$sChar    = chr(ord($sChar) + ord($sKeyChar));
			$sResult .= $sChar;
		}
		return encode_base64($sResult);
	}
endif;

if(!function_exists("decrypt")):
	function decrypt($sData, $sKey='keico'){
		$sResult = '';
		$sData   = decode_base64($sData);
		for($i=0;$i<strlen($sData);$i++){
			$sChar    = substr($sData, $i, 1);
			$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
			$sChar    = chr(ord($sChar) - ord($sKeyChar));
			$sResult .= $sChar;
		}
		return $sResult;
	}
endif;

if(!function_exists("encode_base64")):
	function encode_base64($sData){
		$sBase64 = base64_encode($sData);
		return strtr($sBase64, '+/', '-_');
	}
endif;

if(!function_exists("decode_base64")):
	function decode_base64($sData){
		$sBase64 = strtr($sData, '-_', '+/');
		return base64_decode($sBase64);
	}
endif;
?>