<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprcorea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Affecting Factors";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		exit;
	}
	
  	if($_POST["itemvalue"]){
		$n=intval($_POST["tItem"]);
		
		for($i=1;$i<=$n;$i++){
			$descr[$i]=$_POST["descr".$i];
			
			for($j=1;$j<=4;$j++){
				$level[$i][$j]=$_POST['level'.$i.$j];
			}
		}
	}else if($_POST["save"] || $_POST["save2"]){
		$n=intval($_POST["n"]);
		
		$query="delete from `tbaprcorea`";
		@mysql_query($query);
		
		$o=0;
		
		for($i=1;$i<=$n;$i++){
			$descr[$i]=$_POST["descr".$i];
			if(!empty($descr[$i])){
				$o++;
			
				for($j=1;$j<=4;$j++){
					$level[$i][$j]=$_POST['level'.$i.$j];
				}
				
				$query="insert into `tbaprcorea` (`number_id`, `descr`, `level1`, `level2`, `level3`, ";
				$query.="`level4`, `updated`, `username`) values ('$o', '".$descr[$i]."', ";
				$query.="'".$level[$i][1]."', '".$level[$i][2]."', '".$level[$i][3]."', '".$level[$i][4]."', ";
				$query.="'$now', '$keico_username')";
				@mysql_query($query);
			}
		}
	}else{
		$n=0;  
		$query="select * from `tbaprcorea` order by `number_id`";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){	
			$n++;
			
			$descr[$n]=$r['descr'];
			
			for($i=1;$i<=4;$i++){
				$level[$n][$i]=$r['level'.$i];
			}
		}
	}
	
	if(empty($n))$n=1;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Core Performance Categories</title>
<link media="screen" href="style/style.css" type="text/css" rel="stylesheet" />
<script language="javascript" src="js/event_keypress.js"></script>
<style type="text/css">
input{
	font-size:9px;	
}

textarea{
	font-family:Tahoma, Geneva, sans-serif;
	font-size:10px;	
}
</style>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization" style="font-size:11px">Affecting Factors</span></p>
<form name="frmAPR" method="post" action="tbaprcorea.php">
<table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
  <tr>
	<td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en">Configuration Factors</span></strong></td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
	<td height="27" scope="row" style="padding:0">
    <table width="409" border="0" cellspacing="2" cellpadding="2">
      <tr>
    	<td width="116" style="padding:0">
    	<input type="text" name="tItem" id="tItem" style="font-size:11px" value="<?php echo $n;?>" onKeyPress="return NumberOnly(event)">
    	</td>
    	<td width="197">
    	<input type="submit" name="itemvalue" id="itemvalue" value="   GO   " style="font-size:11px">
    	</td>
      </tr>
      <tr>
        <td width="76" height="35" style="font-size:11px">&nbsp;</td>
        <td colspan="2" valign="bottom" style="padding:0">
        <span style="padding-top:10px">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	    <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
        <input type="submit" name="save" id="save" value="   Save   " style="font-size:11px;"<?php echo $dis;?>>
        </span>
        </td>
      </tr>
      <tr>
		<td colspan="3" style="font-size:11px; height:5px"></td>
  	  </tr>
    </table>
    </td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
</table>
<br />
<table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
  <tr>
	<td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box2" lang="en">Factors Information</span></strong></td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
	<td height="27" scope="row" style="padding:0">
    <table width="409" border="0" cellspacing="2" cellpadding="2">
	  <?php
    	for($i=1;$i<=$n;$i++){
      ?>
  	  <tr>
		<td height="30" colspan="2"><strong>Description&nbsp;&nbsp;&nbsp;<?php echo $i;?></strong></td>
  	  </tr>
  	  <tr>
        <td height="49" colspan="2" valign="top">
        <textarea name="descr<?php echo $i;?>" id="descr<?php echo $i;?>" cols="87" rows="1" onKeyPress="return NotCharSpecial(event)"><?php echo $descr[$i];?></textarea>
        </td>
  	  </tr>
  	  <tr>
        <td width="39" height="25"><strong>Rate</strong></td>
        <td width="356"><strong>Performance Level</strong></td>
  	  </tr>
	  <?php 
        for($j=1;$j<=4;$j++){
      ?>
  	  <tr>
        <td width="39" valign="top">
        <input name="item<?php echo $j;?>" type="text" id="item<?php echo $j;?>" size="3" style="background:#FFF; text-align:center" value="<?php echo $j;?>" readonly/>
        </td>
        <td>
        <textarea name="level<?php echo $i;?><?php echo $j;?>" cols="73" rows="1" id="level<?php echo $i;?><?php echo j;?>" onKeyPress="return NotCharSpecial(event)"><?php echo $level[$i][$j];?></textarea>
        </td>
	  </tr>
	  <?php
    	}
      ?>
	  <tr>
		<td colspan="2" valign="top">&nbsp;</td>
	  </tr>
	  <?php
    	}
      ?>
	</table>
    <input name="n" type="hidden" value="<?php echo $n;?>">
    <span style="padding-top:10px">
      <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	    <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
    <input type="submit" name="save2" id="save2" value="   Save   " style="font-size:11px;" <?php echo $dis;?>>
    </span>
    </td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
</table>
</form>
</body>
</html>