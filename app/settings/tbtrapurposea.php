<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralistpurposea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Purpose";
	
	
	$username=getMyCookies("keico_username");
	$now=date('Y-m-d H:i:s');
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}


	if($_POST["save"] || $_GET["action"] == "change"){
		$count=intval($_POST["count"]);
		$purn=$_POST['purn'];
		$tracode=$_POST['tracode'];
		
		$query="select * from `tbtratraininga` where `tracode`='$tracode'";
		$mys=sql_query($query);
		$r=sql_fetch_array($mys);
		$traininglist=$r['trasubject'];
		
		if ($_POST['save']){			
			//cari kode training
			$query="select * from `tbtratraininga` where `trasubject`='$traininglist'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
	
			$query="delete from `tbtrapurposea` where `tracode`='".$tracode."'";
			sql_query($query);
			
			$n=0;
			for($i=0;$i<$purn;$i++){
				$p1[$i]=$_POST["purpose".$i];
				if(!empty($_POST["purpose".$i])){
					$n++;
					$query="insert into `tbtrapurposea` (`noid`, `purpose`,`tracode`,`username`,`updated`) values ('$n', '".$p1[$i]."','".$r['tracode']."','$username','$now')";
					sql_query($query);
				}
			}
			
			$msg="Has been save..";
			
		}

		if($_POST["go"]){			
			$count=intval($_POST["count"]);
			$purn=$_POST['purn'];
			for($i=0;$i<$purn;$i++){
				$p1[$i]=$_POST["purpose".$i];
			}
		}
	}else{	
		$tracode=getMyCookies("purposeaidtra");
		if ($tracode<>""){
			$query="select * from `tbtratraininga` where `tracode`='$tracode'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$traininglist=$r['trasubject'];
		}
	
		$n=0; 		
		$query="select * from `tbtrapurposea` where `tracode`='$tracode' order by `noid` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$p1[$n]=$r['purpose'];			
			$n++;
		}	
		
		$count=$n;
	}
	
	$n=$count; 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Training Purpose</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Training Purpose</p>
<form name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtrapurposea.php&action=change" method="post">
  <table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td valign="top" style="padding-top: 3px;"><strong>Training ID</strong></td>
    <td><select name="tracode" id="tracode" onChange="frmTRA.submit();">
      <option>===Select Training List===</option>
      <?php
				$query="select * from `tbtratraininga` order by `tracategory`";
				$mys=sql_query($query);
				while ($r=sql_fetch_array($mys)){
					$trl=$r['tracode'];
					$ya=(strtolower($trl)==strtolower($tracode))?"selected":"";
					echo "<option value=\"".$trl."\" $ya> ".$trl."</option>";
				}
		  ?>
    </select>
    <br /><br />
    <textarea name="traininglist" style="width: 250px; height: 55px;" readonly><?php echo trim($traininglist); ?></textarea></td>
    <td style="color:#F00">&nbsp;</td>
  </tr>
  <tr>
    <td width="121"><strong>Required Count</strong></td>
    <td width="334"><input name="count" type="text" id="count" size="13" maxlength="3" value="<?php echo $count;?>" onKeyPress="return NumberOnly(event)">
      <input type="submit" name="go" id="go" class="go" value="GO"> &nbsp; &nbsp; &nbsp; <span style="color:#F00;">* Delimeter Additional Level use &quot;,&quot;</span></td>
    <td width="296" style="color:#F00"></td>
  </tr>
  <tr>
    <td width="121"></td>
    <td width="334"><input type="submit" name="go2" id="go2" class="button_other" value="Refresh"></td>
    <td width="296" style="color:#F00"></td>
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
    <td width="415" style="padding:0"><textarea name="purpose<?php echo $i;?>" cols="45" rows="" onKeyPress="return NotCharSpecial(event)"><?php echo $p1[$i];?></textarea></td>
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
<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>

<input type="submit" name="save" id="save" class="button_add" value="Save" <?php echo $dis; ?>>
</form>
</body>
</html>