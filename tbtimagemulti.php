<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();
	
	if($_POST["save"] || $_GET["action"] == "change"){
		$count=intval($_POST["count"]);
		$purn=$_POST['purn'];
		
		if ($_POST['save']){			
			$n=0;
			$inct=0;
			for($i=0;$i<$purn;$i++){
				$file_name = $_FILES['image'.$i]['name'];
				$tmp_name  = $_FILES['image'.$i]['tmp_name'];
				$file_size = $_FILES['image'.$i]['size'];
				$file_type = $_FILES['image'.$i]['type'];
				$file_content="";
				$filesave="";			
				if ($file_name<>""){
					$fp = fopen($tmp_name, 'r');
					$file_content = fread($fp, $file_size);
					$file_content = mysql_real_escape_string($file_content);
					$filesave="`imagedir`='$file_content'";				
					fclose($fp);
					
					$empid="";
					$empid=explode(".",$file_name);
					$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid[0]'";
					$read=@mysql_query($query);
					$getread=@mysql_fetch_array($read);
					if ($getread){
						//update
						$query="update `hr_emp`.`tbempinfa` set ".$filesave." where `empid`='$empid[0]'";
						$hasil=@mysql_query($query);
						if ($hasil){
							$inct++;
						}
					}
				}
			}
			
			$msg="Has been save $inct file";			
		}

		if($_POST["go"]){			
			$count=intval($_POST["count"]);
			$purn=$_POST['purn'];
			
			$images_directory = "/test/";
			$path_to_files = dirname(__FILE__) . $images_directory;		
			$dir_contents = scandir( $path_to_files );
			$images = preg_grep("/(?i).(gif|jpg|png)$/", $dir_contents);
			$p=0;
			foreach( $images as $image ){				
				$data[$p]=$path_to_files." ".$image;
				$p++;
			}			
		}
	}
	
	$n=$count; 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Setting -> Insert Image</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Insert Multi Image</span></p>
<form name="frmTRA" action="tbtimagemulti.php?action=change" method="post"  enctype="multipart/form-data">
  <table width="843" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td width="121"><strong>Insert  Count</strong></td>
      <td width="334"><input name="count" type="text" id="count" size="13" maxlength="3" value="<?php echo $count;?>" onKeyPress="return NumberOnly(event)">
        <input type="submit" name="go" id="go" value="   GO   ">
      <td width="296" style="color:#F00">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><?php if(!empty($msg)) echo $msg;?></td>
      <td>&nbsp;</td>
    </tr>
  </table>
  <?php
	if($n > 0){
?>
<table width="450" border="0" cellspacing="2" cellpadding="2">
  <?php								
		for($i=0;$i<$n;$i++){
  ?>
  <tr>
    <td width="35" valign="top" style="padding:0"><?php echo $i + 1;?></td>    
    <td><input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000"><input class="textbox" type="file" name="image<?php echo $i;?>" size="20" multiple></td>
  </tr>
  <?php
		}
  ?>
  <input name="purn" type="hidden" value="<?php echo $i;?>">
</table>
<?php
	}
?>
<br />

<?php if ($n==0)$dis="disabled";?>
<input type="submit" name="save" id="save" value="  save  "<?php echo $dis; ?>>
</form>
</body>
</html>