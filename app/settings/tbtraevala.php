<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralistevala.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Evaluation";
	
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
			$query="delete from `tbtraevala` where `tracode`='".$tracode."'";
			sql_query($query);
			$query="select * from `tbtraevala`";
			$q=sql_query($query);
			$num=sql_num_rows($q);
		
			$n=$num + 1;
			for($i=0;$i<$purn;$i++){
				$p1[$i]=$_POST["descr".$i];
				$p2[$i]=$_POST["low".$i];
				$p3[$i]=$_POST["height".$i];
				$p4[$i]=$_POST["addlevel".$i];
				$p5[$i]=intval($_POST["max".$i]);
				
				if(!empty($_POST["descr".$i])){
					$n++;
					$query="insert into `tbtraevala` (`noid`, `evaluation`, `low_level`, `height_level`, `additional_descr`, `max_value`,`tracode`,`username`,`updated`) ";
					$query.="values ('$n', '".$p1[$i]."', '".$p2[$i]."', '".$p3[$i]."', '".$p4[$i]."', '".$p5[$i]."','".$r['tracode']."','$username','$now')";
					sql_query($query);
				}
			}
			
			$msg="Has been save..";
		}
		
		if($_POST["go"]){
			$count=intval($_POST["count"]);
			$purn=$_POST['purn'];
			for($i=0;$i<$purn;$i++){
				$p1[$i]=$_POST["descr".$i];
				$p2[$i]=$_POST["low".$i];
				$p3[$i]=$_POST["height".$i];
				$p4[$i]=$_POST["addlevel".$i];
				$p5[$i]=$_POST["max".$i];
			}
		}
	}else{	
		$tracode=(empty($_POST["tracode"]))? getMyCookies("evalaidtra"): $_POST["tracode"];
		if ($tracode<>""){
			$query="select * from `tbtratraininga` where `tracode`='$tracode'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$traininglist=$r['trasubject'];
		}
		
		$n=0; 
		
		$query="select * from `tbtraevala` where `tracode`='$tracode' order by `noid` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$p1[$n]=$r['evaluation'];
			$p2[$n]=$r['low_level'];
			$p3[$n]=$r['height_level'];
			$p4[$n]=$r['additional_descr'];
			$p5[$n]=intval($r['max_value']);
			
			$n++;
		}	
		
		$count=$n;
	}
	
	$n=$count; 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Evaluation Table</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Evaluation Training</p>
<form name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtraevala.php&action=change" method="post">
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

<table width="833" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td height="28" align="center" style="padding:0"><strong>No</strong></td>
    <td align="center" style="padding:0"><strong>Description</strong></td>
    <td align="center" style="padding:0"><strong>Low Level</strong></td>
    <td align="center" style="padding:0"><strong>High Level</strong></td>
    <td align="center" style="padding:0"><strong>Additional Level Description</strong></td>
    <td align="center" style="padding:0"><strong>Max Value</strong></td>
  </tr>
  <?php								
		for($i=0;$i<$n;$i++){
  ?>
  <tr>
    <td width="16" valign="top" style="padding:0">
    <input name="no" type="text" id="no" style="background:#FFF; text-align:center" value="<?php echo $i + 1;?>" size="10" readonly>
    </td>
    <td width="196" valign="top" style="padding:0">
    <textarea name="descr<?php echo $i;?>" cols="30" rows="" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px"><?php echo $p1[$i];?></textarea>
    </td>
    <td width="93" valign="top" style="padding:0">
    <input type="text" name="low<?php echo $i;?>" id="low<?php echo $i;?>" onKeyPress="return StringNSpace(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; text-align:center" value="<?php echo $p2[$i];?>">
    </td>
    <td width="93" valign="top" style="padding:0">
    <input type="text" name="height<?php echo $i;?>" id="height<?php echo $i;?>" onKeyPress="return StringNSpace(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; text-align:center" value="<?php echo $p3[$i];?>">
    </td>
    <td width="193" valign="top" style="padding:0">
    <textarea name="addlevel<?php echo $i;?>" cols="30" rows="" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px"><?php echo $p4[$i];?></textarea>
    </td>
    <td width="89" valign="top" style="padding:0">
    <input name="max<?php echo $i;?>" type="text" id="max<?php echo $i;?>" size="15" maxlength="1" style="text-align:center" value="<?php echo $p5[$i];?>" onKeyPress="return NumberOnly(event)">
       
    </td>
  </tr>
  <?php
		}
  ?>
  <input name="purn" type="hidden" value="<?php echo $i;?>">
</table>
<br />
<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>

<input type="submit" name="save" id="save" class="button_add" value="Save" <?php echo $dis; ?>>
</form>
</body>
</html>