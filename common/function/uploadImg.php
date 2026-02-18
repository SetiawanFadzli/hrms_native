<?php
	include("../../function_file/function_cookies.php");
	
	if($_GET['id']=="employee"){
		$companyid=getMyCookies("empidatts");
	}elseif($_GET['id']=="applicant"){
		$companyid=getMyCookies("applicantatts");
	}else{
		$companyid=getMyCookies("companyidatts");
	}
	
	if($companyid == "") $companyid=getMyCookies("keico_username");

	if($_GET["action"] == "upload"){
		if($_GET['id']=="employee"){
			$file_name = $_FILES['image']['name'];
			$tmp_name  = $_FILES['image']['tmp_name'];
			$file_size = $_FILES['image']['size'];
			$file_type = $_FILES['image']['type'];
		}elseif($_GET['id']=="applicant"){
			$file_name = $_FILES['image']['name'];
			$tmp_name  = $_FILES['image']['tmp_name'];
			$file_size = $_FILES['image']['size'];
			$file_type = $_FILES['image']['type'];
		}elseif($_GET['id']=="sign"){
			$file_name = $_FILES['image2']['name'];
			$tmp_name  = $_FILES['image2']['tmp_name'];
			$file_size = $_FILES['image2']['size'];
			$file_type = $_FILES['image2']['type'];
		}else{
			$file_name = $_FILES['image']['name'];
			$tmp_name  = $_FILES['image']['tmp_name'];
			$file_size = $_FILES['image']['size'];
			$file_type = $_FILES['image']['type'];
		}
		
		if (!empty($file_name)){
			if($file_type=="image/jpeg" || $file_type=="image/gif" || $file_type=="image/png"){
				if($_GET['id']=="employee"){
					$destination="../../image/picture/employee/";
					$destination2="image/picture/employee/";
				}elseif($_GET['id']=="applicant"){
					$destination="../../image/picture/applicant/";
					$destination2="image/picture/applicant/";
				}elseif($_GET['id']=="sign"){
					$destination="../../image/picture/sign/";
					$destination2="image/picture/sign/";
				}else{
					$destination="../../image/logo/";
					$destination2="image/logo/";
				}
				
				if($file_type=="image/jpeg") $typefile=".jpg";
				if($file_type=="image/gif") $typefile=".gif";
				if($file_type=="image/png") $typefile=".png";				
				
				$new=$destination . $companyid . "_temp" . $typefile;
				$new2=$destination2 . $companyid . "_temp" . $typefile;
				
				$temp=@move_uploaded_file($tmp_name, $new);
				if($temp) compress_image($new, 80);
				
				echo $new2;
			}
		}
	}
	
	function compress_image($source, $quality){ 
		$info = getimagesize($source); 
		$split=explode(".", $source);
		$destination=str_replace("." . $split[count($split) - 1], "", $source);
		$destination.="_temp" . "." . $split[count($split) - 1]; 
		
		if ($info['mime'] == 'image/jpeg') 
			$image = @imagecreatefromjpeg($source); 
		elseif ($info['mime'] == 'image/gif') 
			$image = @imagecreatefromgif($source); 
		elseif ($info['mime'] == 'image/png') 
			$image = @imagecreatefrompng($source); 
					
		@imagejpeg($image, $destination, $quality); 
		@unlink($source);
		@rename($destination, $source);
	}