<?php
	include "common/function/function.php";
  	include "function_file/function_getsys.php";
  	getSystem();

  	if($_POST['process']=="process"){
		$from_date=$_POST['from_date'];
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$to_date=$_POST['to_date'];
		$to_month=$_POST['to_month'];
		$to_years=$_POST['to_years'];
  	}else{
		$from_date=date("d")+0;
		$from_month=date("m")+0;
		$from_years=date("Y");
		$to_date=date("d")+0;
		$to_month=date("m")+0;
		$to_years=date("Y");
  	}
  
    $to_date=(!empty($_POST["to_date"]))?$_POST["to_date"]:date("d");
	$to_month=(!empty($_POST["to_month"]))?$_POST["to_month"]:date("m");
	$to_years=(!empty($_POST["to_years"]))?$_POST["to_years"]:date("Y");
	$dtvalid=date("Y-m-d", mktime(0, 0, 0, $to_month-1, $to_date+1, $to_years));
	$from_date=(!empty($_POST["from_date"]))?$_POST["from_date"]:substr($dtvalid, 8, 2);
	$from_month=(!empty($_POST["from_month"]))?$_POST["from_month"]:substr($dtvalid, 5, 2);
	$from_years=(!empty($_POST["from_years"]))?$_POST["from_years"]:substr($dtvalid, 0, 4);
  
  	$datefr=$from_years."-".$from_month."-".$from_date;
  	$datetl=$to_years."-".$to_month."-".$to_date;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training - List</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body>
<p><span class="organization">Training -&gt; List Training</span></p>
<form id="frmSchedule" name="frmSchedule" method="post" action="tblsttraquesta.php">
<table width="400" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="138" height="25">Date From</td>
    <td width="248"><select name="from_date" id="from_date">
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
    <td height="25">Date Until</td>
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
    <td height="35">&nbsp;</td>
    <td><input type="submit" name="process" id="process" value="process" /></td>
  </tr>
</table>
<br />
<table width="730" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td width="139" align="center" height="25"><strong>Date</strong></td>
    <td width="177" align="center"><strong>Assessment</strong></td>
    <td width="293" align="center"><strong>Training Title</strong></td>
    <td width="85" align="center"><strong>Select</strong></td>
  </tr>
  <?php
    $query="select * from `hr_tra`.`tbtraquesanswa` where `hr_tra`.`tbtraquesanswa`.`dateanswer` between '$datefr' and '$datetl' ";
	$query.="order by `hr_tra`.`tbtraquesanswa`.`assessment` asc";
    $mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
	  $query="select * from `hr_tra`.`tbtraplana` where `training_id`='".$r['assessment']."'";
	  $mysql2=@mysql_query($query);
	  $r2=@mysql_fetch_array($mysql2);
	  if($r2){$tra_title=$r2['training_title'];}else{$tra_title="------Null------";}
  ?>
  <tr>
    <td height="25"><?php echo $r['dateanswer'];?></td>
    <td><?php echo $r['assessment'];?></td>
    <td><?php echo $tra_title;?></td>
    <td align="center">
    <a href="rpttraevala.php?trainingid=<?php echo $r['assessment'];?>&tratitle=<?php echo $tra_title;?>">select</a>
    </td>
  </tr>
  <?php
	}
  ?>
</table>
</form>
</body>
</html>