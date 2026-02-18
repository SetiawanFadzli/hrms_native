<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprquislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Questionnaire Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php"); exit;}
	
	if($action == "back"):
		$idquis=getMyCookies("idappraisal");
		$datefr=getMyCookies("dt1appraisal");
		$datetl=getMyCookies("dt2appraisal");
	else:
		// $idquis=getMyCookies("idquisatts");
		// $datefr=getMyCookies("datefratts");
		// $datetl=getMyCookies("datetlatts");
		$idquis=$_GET['idquisatts'];
		$datefr=$_GET['datefratts'];
		$datetl=$_GET['datetlatts'];
		
		
	endif;
	
	if(empty($idquis) || empty($datefr) || empty($datetl)){
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php';
</script>
";
	}
	
	$query="select * from `tbaprquisa` where `idquis`='$idquis' AND `datefr`='$datefr' AND `datetl`='$datetl'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$empid=$r['empid'];
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql);
	if($row){
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";			
	}
	$companyid=$r['companyid'];
	$divisionid=$r['divisionid'];
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	$positionid=$r['positionid'];
	$assessment=$r['assessment'];
	$dt1=$r['datefr'];
	$dt2=$r['datetl'];
	$startdate_month=substr($dt1, 5, 2);
	$startdate_years=substr($dt1, 0, 4);
	$enddate_month=substr($dt2, 5, 2);
	$enddate_years=substr($dt2, 0, 4);
	
	emptyCookies();
	
	if($_POST["btnnext"]){
		$idquis=$_POST["idquis"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$assesment=$_POST["assessment"];
		$startdate_month=$_POST["startdate_month"];
		$startdate_years=$_POST["startdate_years"];
		$enddate_month=$_POST["enddate_month"];
		$enddate_years=$_POST["enddate_years"];
		if($startdate_years."-".$startdate_month > $enddate_years."-".$enddate_month){
			$enddate_month=$startdate_month;
			$enddate_years=$startdate_years;
		}
		$daycount=cal_days_in_month(CAL_GREGORIAN, $enddate_month, $enddate_years);
		$dt1=$startdate_years."-".$startdate_month."-01";		
		$dt2=$enddate_years."-".$enddate_month."-".$daycount;
		
		setMyCookies("idappraisal", $idquis);
		setMyCookies("empappraisal", $empid);
		setMyCookies("nameappraisal", $name);
		setMyCookies("companyappraisal", $companyid);
		setMyCookies("divisionappraisal", $divisionid);
		setMyCookies("positionappraisal", $positionid);
		setMyCookies("deptappraisal", $deptid);
		setMyCookies("titleappraisal", $titleid);
		setMyCookies("assessmentappraisal", $assesment);
		setMyCookies("dt1appraisal", $dt1);
		setMyCookies("dt2appraisal", $dt2);
		
		/*$idquis=$_GET['idquisatts'];
		$datefr=$_GET['datefratts'];
		$datetl=$_GET['datetlatts'];*/
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquiseditstep2a.php&idquis=$idquis&action=edit&datefratts=".$_GET['datefratts']."&datetlatts=".$_GET['datetlatts']."';
</script>
";
	}else if($_POST["btncancel"]){
		emptyCookies();
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php';
</script>
";

		exit;
	}
	
	function emptyCookies(){
		clearMyCookies("idappraisal");
		clearMyCookies("empappraisal");
		clearMyCookies("nameappraisal");
		clearMyCookies("companyappraisal");
		clearMyCookies("divisionappraisal");
		clearMyCookies("positionappraisal");
		clearMyCookies("deptappraisal");
		clearMyCookies("titleappraisal");
		clearMyCookies("assessmentappraisal");
		clearMyCookies("dt1appraisal");
		clearMyCookies("dt2appraisal");		
	}
	
	if ($empid=="*" || empty($empid)){$empid="*"; $name="*";}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Questionnaire Editor -> Step 1</title>
<?php echo $grabber; ?>
</head>

<body>

<p class="title_top_content">( Edit Questionnaire -&gt; Step 1 / 3 )</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquiseditstep1a.php&idquis=<?php echo $idquis;?>&idquisatts=<?php echo $_GET['idquisatts'];?>&datefratts=<?php echo $_GET['datefratts'];?>&datetlatts=<?php echo $_GET['datetlatts'];?>" name="frmAprsl">
  <table width="900" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td><table width="900" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="25" colspan="2" valign="top"><strong>Questionnaire Request : </strong></td>
        </tr>
        <tr>
          <td width="104" height="25"><strong>ID Quest</strong></td>
          <td width="782"><strong>
            <input type="text" name="idquis" id="idquis" value="<?php echo $idquis;?>" readonly style="background:#FFF"/>
          </strong></td>
        </tr>
        <tr>
          <td width="104" height="25"><strong>Employee ID</strong></td>
          <td><strong>
            <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
          </strong></td>
        </tr>
    <tr>
      <td><strong>Name</strong></td>
      <td><strong>
        <input type="text" name="name" value="<?php echo $name; ?>" readonly size="32"/ style="background:#FFF">
      </strong></td>
    </tr>
    <tr>
      <td><strong>Company</strong></td>
      <td><strong>
        <input type="text" name="companyid" value="<?php echo $companyid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
    </tr>
    <tr>
      <td><strong>Division</strong></td>
      <td><strong>
        <input type="text" name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Department</strong></td>
      <td><strong>
        <input type="text" name="deptid" value="<?php echo $deptid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
    </tr>
    <tr>
      <td><strong>Title</strong></td>
      <td><strong>
        <input type="text" name="titleid" value="<?php echo $titleid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Position</strong></td>
      <td><strong>
        <input type="text" name="positionid" value="<?php echo $positionid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
      </tr>
        <tr>
          <td><strong>Assessment to </strong></td>
          <td><strong>
            <select class="textbox" name="assessment">
              <?php
	  	$processes=array(1 => "Immediate Supervisor","My Self","Sub Ordinates");
		for ($i=1;$i<=3;$i++){
			$ya=($assessment==$processes[$i])?"selected":"";
	  ?>
              <option value="<?php echo $processes[$i];?>" <?php echo $ya;?>><?php echo $processes[$i];?></option>
              <?php
		}
	  ?>
            </select class="textbox">
          </strong></td>
        </tr>
        <tr>
          <td><strong>Valid date </strong></td>
          <td bgcolor="#FFFFFF"><strong>
            <select class="textbox" name="startdate_month">
            <?php 
				for($i=1;$i<=12;$i++){
					$ya=($startdate_month+0==$i)?"selected":"";
					$ino=(strlen($i)==1)?"0".$i:$i;
					echo "<option value='$ino' $ya> ".date("F", mktime(0, 0, 0, $ino, 1, $stardate_years))."</option>";
				}
			?>
            </select class="textbox">
            <select class="textbox" name="startdate_years">
              <?php
						for ($i=2000;$i<=(date("Y")+2);$i++)
						{
							if ($i == $startdate_years) { print "<option value='$i' selected>$i</option>";}
							else {print "<option value='$i'>$i</option>";}
						}
					?>
            </select class="textbox">
            </strong>&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;<strong>
              <select class="textbox" name="enddate_month">
              <?php
				for($i=1;$i<=12;$i++){
					$ya=($enddate_month+0==$i)?"selected":"";
					$ino=(strlen($i)==1)?"0".$i:$i;
					echo "<option value='$ino' $ya> ".date("F", mktime(0, 0, 0, $ino, 1, $enddate_years))."</option>";
				}
			?>
              </select class="textbox">
              <select class="textbox" name="enddate_years">
                <?php
						for ($i=2000;$i<=(date("Y")+2);$i++)
						{
							if ($i == $enddate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
              </select class="textbox">
            </strong></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td bgcolor="#FFFFFF"><input type="submit" name="btnnext" class="button_add" id="btnnext" value="Next">
            <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel"></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
</body>
</html>