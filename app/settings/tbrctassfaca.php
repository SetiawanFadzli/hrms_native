<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbrctassfaca.php";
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
		
		$query="delete from `tbrctassfaca`";
		sql_query($query);
		
		$o=0;
		
		for($i=1;$i<=$n;$i++){
			$descr[$i]=$_POST["descr".$i];
			if(!empty($descr[$i])){
				$o++;
			
				for($j=1;$j<=4;$j++){
					$level[$i][$j]=$_POST['level'.$i.$j];
				}
				
				$query="insert into `tbrctassfaca` (`number_id`, `descr`, `level1`, `level2`, `level3`, ";
				$query.="`level4`, `updated`, `username`) values ('$o', '".$descr[$i]."', ";
				$query.="'".$level[$i][1]."', '".$level[$i][2]."', '".$level[$i][3]."', '".$level[$i][4]."', ";
				$query.="'$now', '$keico_username')";
				
				
				sql_query($query);
			}
		}
	}else{
		$n=0;  
		$query="select * from `tbrctassfaca` order by `number_id`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){	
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
<?php echo $grabber; ?>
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
<p class="title_top_content">Assessment Factors</p>
<form name="frmAPR" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbrctassfaca.php">
<table width="646" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
	<td height="30" class="title_in_box1">Configuration Factors</td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
	<td height="27" scope="row" style="padding:0">
    <table width="409" border="0" cellspacing="2" cellpadding="2">
      <tr>
    	<td width="274" style="padding:0"><strong>Number of Questions 
    	  </strong>
    	  <input name="tItem" type="text" id="tItem" style="font-size:11px" onKeyPress="return NumberOnly(event)" value="<?php echo $n;?>" size="8">
    	<input type="submit" name="itemvalue" class="go" id="itemvalue" value="GO" style="font-size:11px"></td>
    	<td width="121">&nbsp;</td>
      </tr>
    </table>
    </td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
</table>
<br />
<table width="582" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
	<td height="30" class="title_in_box2"><strong><span id="result_box2" lang="en">Factors Information</span></strong></td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
	<td height="27" scope="row" style="padding:0">
    <table width="577" border="0" cellspacing="2" cellpadding="2">
	  <?php
    	for($i=1;$i<=$n;$i++){
      ?>
  	  <tr>
		<td height="30" colspan="2"><strong>Description&nbsp;&nbsp;&nbsp;<?php echo $i;?></strong></td>
  	  </tr>
  	  <tr>
        <td height="49" colspan="2" valign="top">
        <textarea name="descr<?php echo $i;?>" id="descr<?php echo $i;?>" cols="150" rows="1" onKeyPress="return NotCharSpecial(event)"><?php echo $descr[$i];?></textarea>
        </td>
  	  </tr>
  	  <tr>
        <td width="50" height="25"><strong>Rate</strong></td>
        <td width="577"><strong>Performance Level</strong></td>
  	  </tr>
	  <?php 
        for($j=1;$j<=4;$j++){
      ?>
  	  <tr>
        <td width="50" valign="top">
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
    <input type="submit" name="save2" class="button_add" id="save2" value="Save" style="font-size:11px;" <?php echo $dis;?>>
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