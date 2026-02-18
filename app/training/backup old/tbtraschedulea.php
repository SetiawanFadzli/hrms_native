<?php
  	include "function_file/function_getsys.php";
  	getSystem();
	
	$valuemenu="tbtraschedulea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Schedule";
  
  	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

  if($_POST['process']=="process"){
    $from_date=$_POST['from_date'];
    $from_month=$_POST['from_month'];
    $from_years=$_POST['from_years'];
    $to_date=$_POST['to_date'];
    $to_month=$_POST['to_month'];
    $to_years=$_POST['to_years'];
	$schedule=strtolower($_POST['schedule']);
  }else{
    $from_date=date("d")+0;
    $from_month=date("m")+0;
    $from_years=date("Y");
    $to_date=date("d")+0;
    $to_month=date("m")+0;
    $to_years=date("Y");
	$schedule="all";
  }
  
    $to_date=(!empty($_POST["to_date"]))?$_POST["to_date"]:date("d");
	$to_month=(!empty($_POST["to_month"]))?$_POST["to_month"]:date("m");
	$to_years=(!empty($_POST["to_years"]))?$_POST["to_years"]:date("Y");
	$dtvalid=date("Y-m-d", mktime(0, 0, 0, $to_month-1, $to_date+1, $to_years));
	$from_date=(!empty($_POST["from_date"]))?$_POST["from_date"]:substr($dtvalid, 8, 2);
	$from_month=(!empty($_POST["from_month"]))?$_POST["from_month"]:substr($dtvalid, 5, 2);
	$from_years=(!empty($_POST["from_years"]))?$_POST["from_years"]:substr($dtvalid, 0, 4);
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Schedule List</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Schedule List</span></p>
<form id="frmSchedule" name="frmSchedule" method="post" action="tbtraschedulea.php">
<table width="400" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="110" height="25"><strong>Date From</strong></td>
    <td width="276"><select name="from_date" id="from_date">
      <?php
      for ($i=1;$i<=31;$i++)
      {
        if ($i==$from_date){$ya="selected";}else{$ya="";}
        $valday=(strlen($i)==1)?"0".$i:$i;
        print "<option value='$i' $ya> $valday</option>";
      }
    ?>
    </select>
      <select name="from_month" id="from_month">
        <?php
      for ($i=1;$i<=12;$i++){
        if ($from_month==$i){$ya="selected";}else{$ya="";}
        $monthname=date("F",mktime(0,0,0,$i+1,0,0));
        echo "<option value='$i' $ya> $monthname</option>";
      }
    ?>
      </select>
      <select name="from_years" id="from_years">
        <?php
      for ($i=date("Y");$i<=date("Y") + 5;$i++) {
        if ($i == $from_years) { $ya="selected";}else{$ya="";}
		print "<option value='$i'$ya> $i</option>";
      }
    ?>
    </select></td>
  </tr>
  <tr>
    <td height="25"><strong>Date Until</strong></td>
    <td><select name="to_date" id="to_date">
      <?php
      for ($i=1;$i<=31;$i++)
      {
        if ($i==$to_date){$ya="selected";}else{$ya="";}
        $valday=(strlen($i)==1)?"0".$i:$i;
        print "<option value='$i' $ya> $valday</option>";
      }
    ?>
    </select>
      <select name="to_month" id="to_month">
        <?php
      for ($i=1;$i<=12;$i++){
        if ($to_month==$i){$ya="selected";}else{$ya="";}
        $monthname=date("F",mktime(0,0,0,$i+1,0,0));
        echo "<option value='$i' $ya> $monthname</option>";
      }
    ?>
      </select>
      <select name="to_years" id="to_years">
        <?php
      for ($i=date("Y");$i<=date("Y") + 5;$i++) {
        if ($i == $to_years) { $ya="selected";}else{$ya="";}
		print "<option value='$i'$ya> $i</option>";
      }
    ?>
    </select></td>
  </tr>
  <tr>
    <td height="25"><strong>Schedule</strong></td>
    <td>
    <select name="schedule" id="schedule">
    <?php
	  $sch=array(1 => "All", "Actual", "Plan");
	  for ($i=1;$i<=3;$i++){
		$ya=(strtolower($sch[$i])==strtolower($schedule))?"selected":"";  
		echo "<option value='".$sch[$i]."' $ya> ".$sch[$i]."</option>";
	  }
	?>
    </select>
    </td>
  </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td><input type="submit" name="process" id="process" value="process" /></td>
  </tr>
</table>
<br />
<table width="800" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td width="139" align="center" height="25"><strong>Date</strong></td>
    <td width="276" align="center"><strong>Training Title</strong></td>
    <td width="194" align="center"><strong>Dept To</strong></td>
    <td width="74" align="center"><strong>Info</strong></td>
    <td width="85" align="center"><strong>Select</strong></td>
  </tr>
  <?php
    if ($schedule=="actual" || $schedule=="all"){
      $query="select * from `hr_tra`.`tbtraactuala` where `hr_tra`.`tbtraactuala`.`datefr` between '$datefr' and '$datetl' order by";
	  $query.=" `hr_tra`.`tbtraactuala`.`datefr` desc";
	  $mysql=@mysql_query($query);
	  while($r=@mysql_fetch_array($mysql)){
  ?>
  <tr>
    <td height="25"><?php echo $r['datefr'];?></td>
    <td><?php echo $r['training_title'];?></td>
    <td><?php echo $r['deptid'];?></td>
    <td align="center"><strong>Actual</strong></td>
    <td align="center"><a href="tbtraactuala.php?action=select&idtraining=<?php echo $r['training_id'];?>">select</a></td>
  </tr>
  <?php
	  }
	}
	
	if ($schedule=="plan" || $schedule=="all"){
      $query="select * from `hr_tra`.`tbtraplana` where `hr_tra`.`tbtraplana`.`datefr` between '$datefr' and '$datetl' order by";
	  $query.=" `hr_tra`.`tbtraplana`.`datefr` desc";
	  $mysql=@mysql_query($query);
	  while($r=@mysql_fetch_array($mysql)){
  ?>
  <tr>
    <td height="25"><?php echo $r['datefr'];?></td>
    <td><?php echo $r['training_title'];?></td>
    <td><?php echo $r['deptid'];?></td>
    <td align="center"><strong>Plan</strong></td>
    <td align="center"><a href="tbtraplana.php?action=select&idtraining=<?php echo $r['training_id'];?>">select</a></td>
  </tr>
  <?php
	  }
	}
  ?>
</table>
</form>
</body>
</html>