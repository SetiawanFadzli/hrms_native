<?php
  	function convertRp($idmoney, $valmoney, $dateconv){
	  	$query="select `conversi`, `currvalue` from `hr_atts`.`tbtcurrencya` where `datefr` <= '$dateconv' 
				and `datetl` >= '$dateconv' and `currid`='$idmoney'";
	  	$query2="select [conversi], [currvalue] from [hr_atts].[dbo].[tbtcurrencya] where [datefr] <= '$dateconv' 
				and [datetl] >= '$dateconv' and [currid]='$idmoney'";
	  	$consql=sql_query($query);
	  	$rcon=sql_fetch_array($consql);
		if($rcon){
			$valmoney=($valmoney / $rcon['conversi']) * $rcon['currvalue'];
	  	}else{
		  $valmoney=0;  
	  	}
	  
	 	return $valmoney;
  	}
  
  	function convertOther($idmoney, $valmoney, $dateconv){
	  	$query="select `conversi`, `currvalue` from `hr_atts`.`tbtcurrencya` where `datefr` <= '$dateconv' 
				and `datetl` >= '$dateconv' and `currid`='$idmoney'";
	  	$query2="select [conversi], [currvalue] from [hr_atts].[dbo].[tbtcurrencya] where [datefr] <= '$dateconv' 
				and [datetl] >= '$dateconv' and [currid]='$idmoney'";
	  	$consql=sql_query($query);
	  	$rcon=sql_fetch_array($consql);
	  	if($rcon){
		  	$valmoney=$rcon['conversi'] * ($valmoney / $rcon['currvalue']);
	  	}else{
		  	$valmoney=0;  
	  	}
	  
	 	return $valmoney;
  	}
?>