<?php 
include "function_file/function_getsys.php";
getSystem();

$valuemenu="tbempimage.php";
$fndmenu=intval(@array_search($valuemenu,$arrmenu));
$hal="Import Image Employee";

if($arrmenuread[$fndmenu]!="c"){ header("location:tbempimage.php"); exit;}
if($_POST['process']){
	set_time_limit(7200);
	if(isset($_FILES['files'])){
		$errors= array();
		foreach($_FILES['files']['tmp_name'] as $key => $tmp_name ){
			$file_name = $_FILES['files']['name'][$key];
			$file_size =$_FILES['files']['size'][$key];
			$file_tmp =$_FILES['files']['tmp_name'][$key];
			$file_type=$_FILES['files']['type'][$key];				

			if($file_size > 2097152){
				$errors[]='File size must be less than 2 MB '.$file_name;
			}else {
				//echo $file_name;exit;
			if (!empty($file_name)){
					if($file_type=="image/jpeg"){
						$fp = fopen($file_tmp, 'r');
						$file_content = fread($fp, $file_size);
						$file_content = sql_real_escape_string($file_content);
						$filesave=" `imagedir`='$file_content' ";
						fclose($fp);
					}
					$Employee=explode(".",$file_name);
					
					$query_update="update `tbempinfa` set ".$filesave." where `empid`='".strtoupper($Employee[0])."'";
					//echo $query_update."</br>";
					$hasil=sql_query($query_update);
					if(!$hasil){
						$errors[]=" Failed Import Image : ".$file_name;
					}
					
				}	
			}
			
		}
		if(empty($error)){
			echo "Success";
		}else {
			for($x=0;$x<count($errors);$x++){
				echo" ".$errors[$x]."</br>";
			}
		}
	}

	
	
}
	

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee - Import Image Employee</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Import Image Employee</div>
<form action="tbempimage.php" method="post" name="frmImp" enctype="multipart/form-data">
<div id='container'>
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="836" height="30" style="color:#F00;background:#116B8D;border:1px solid #CCC"><strong>Import</strong></td>
        </tr>
        <tr>
          <td height="41"><input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000">
            <input type="file" name="files[]" multiple/>
            )* image.jpg</td>
        </tr>
        <tr>
          <td height="36"><input type="submit" name="process" id="process" value="process" class="button_add" ></td>
        </tr>
      </table>
	</div>
</div>
</form>
</body>
</html>