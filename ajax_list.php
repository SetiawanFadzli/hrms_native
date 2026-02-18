<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();
	
    if(isset($_REQUEST['getCountriesByLetters']) && isset($_REQUEST['letters'])){
        // keyword ; for search all codes
	$letters = $_REQUEST['letters'];
	$letters = preg_replace("/[^a-z0-9 \/\-.,]/si","",$letters);
        $LookupTable=$_REQUEST['lookupTable'];
	$LinkField = $_REQUEST['linkField'];
	$DisplayField = $_REQUEST['displayField'];
        $Param = $_REQUEST['Param'];
		
	if(strtoupper($DBTYPE) == "SQL SERVER")
		$LookupTable=convert_query("{$LookupTable} {$Param}", 1);
	else
		$LookupTable="{$LookupTable} {$Param}";
	
	//$ssql="SELECT * FROM ({$LookupTable}  ) M where " . $LinkField . " like '".$letters."%'  $Param   limit 100";
        //$ssql="SELECT * FROM ({$LookupTable} {$Param}) M WHERE {$LinkField} LIKE '{$letters}%' OR {$DisplayField} LIKE '{$letters}%' Limit 100";
        $ssql="SELECT * FROM ({$LookupTable}) M WHERE {$LinkField} LIKE '%{$letters}%' ";
        #echo $ssql."###".$inf[0]."|";
		if(strtoupper($DBTYPE) == "SQL SERVER"){ $query=convert_query($ssql, 1); }else{ $query=$ssql; }
       	$res = sql_query($ssql) or die("ERROR: " . $query);
   

	while($inf = sql_fetch_array($res)){
		echo $inf[1]."###".$inf[0]."|";
	}


}
?>
