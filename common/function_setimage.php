<?php
	include ("../common/function/function.php");
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db("hr_atts", $koneksi);
	
	$action=strtolower($_GET["action"]);
	$id=$_GET["id"];
	
	if($action == "employee"){
		$nama_db="hr_emp";
		$parameter="`empid`";
		$enddatetable="`hr_emp`.`tbempinfa`";
		$fileblob="imagedir";
	}else if($action == "company"){
		$nama_db="hr_atts";
		$parameter="`companyid`";
		$enddatetable="`hr_atts`.`tbtcompanya`";
		$fileblob="imagedir";
	}else if($action == "recruitment"){
		$nama_db="hr_rct";
		$parameter="`empid`";
		$enddatetable="`hr_rct`.`tbrctpersinfa`";
		$fileblob="imagedir";
	}else if($action == "equipment"){
		$nama_db="hr_equip";
		$parameter="`toolid`";
		$enddatetable="`hr_equip`.`tbequipment`";
		$fileblob="imagedir";
	}
	
	$parameter="$parameter = '$id'";
		
	BlobImage($enddatetable, $parameter, $fileblob, $action);

	function BlobImage($enddatetable, $parameter, $fileblob, $action=""){
		if(!empty($parameter)) $parameter =" WHERE ".$parameter;
		
		$query = "SELECT * FROM ".$enddatetable.$parameter;
		
		$result = sql_query($query);  
		$r = sql_fetch_array($result);
		
		if (!empty($r[$fileblob])){  
			$filename="../" . $r[$fileblob];	
			if(!file_exists($filename)){
				if($action == "company"){
					$filename="../images/blank_company.jpg";
				} else {
					$filename="../images/blank.jpg";
				}
			}
		}else{
			if($action == "company"){
				$filename="../images/blank_company.jpg";
			} else {
				$filename="../images/blank.jpg";
			}
		}
		
		$split=explode(".", $filename);
		$type=strtolower($split[count($split) - 1]); 
		
		if ($type == 'jpg' || $type == 'jpeg') 
			header("Content-type: image/jpeg");
		elseif ($type == 'gif') 
			header("Content-type: image/gif");
		elseif ($type == 'png') 
			header("Content-type: image/png");
		
		$image_data=@file_get_contents($filename);
		$im = @imagecreatefromstring($image_data);
		@imagejpeg($im);
	}
?>