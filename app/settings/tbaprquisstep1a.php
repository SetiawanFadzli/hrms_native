<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprquislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Questionnaire Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php"); exit;}
	
	list($usec, $sec) = explode(" ",microtime());
	$usec = (string)$usec;
	$usec = substr ($usec, 3, 4);
	$idquis=date("YmdHis").$usec;

	$startdate_month=date("m");
	$startdate_years=date("Y");
	$enddate_month=date("m", mktime(0, 0, 0, $startdate_month, 1, $startdate_years + 1));
	$enddate_years=date("Y", mktime(0, 0, 0, $startdate_month, 1, $startdate_years + 1));
		
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
		$page=1;
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		if($row){
			$name=$row['firstname'];
			$name.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";	
			$companyid=$row['companyid'];
			$divisionid=$row['divisionid'];
			$positionid=$row['positionid'];
			$deptid=$row['deptid'];
			$titleid=$row['titleid'];
			$positionid=$row['positionid'];
			
			if(!empty($companyid)){
				$companys=explode(",", $companyid);
				$companyid=$companys[1];
			}
			
			if(!empty($divisionid)){
				$divisions=explode(",", $divisionid);
				$divisionid=$divisions[1];
			}
			
			if(!empty($deptid)){
				$depts=explode(",", $deptid);
				$deptid=$depts[1];
			}
			
			if(!empty($titleid)){
				$titles=explode(",", $titleid);
				$titleid=$titles[1];
			}
			
			if(!empty($positionid)){
				$positions=explode(",", $positionid);
				$positionid=$positions[1];
			}
			
			if(strtolower($positionid)=="director"){
				$divisionid="==All Branch==";
				$deptid="==All Branch===";
				$titleid="==All Branch==";
			}else if(strtolower($positionid)=="head division"){
				$deptid="==All Branch==";
				$titleid="==All Branch==";
			}else if(strtolower($positionid)=="head department"){
				$titleid="==All Branch==";
			}
		}
	}else if (strtolower($_GET["action"])=="back"){
		$idquis=getMyCookies("idappraisal");
		$empid=getMyCookies("empappraisal");
		$name=getMyCookies("nameappraisal");
		$companyid=getMyCookies("companyappraisal");
		$divisionid=getMyCookies("divisionappraisal");
		$positionid=getMyCookies("positionappraisal");
		$deptid=getMyCookies("deptappraisal");
		$titleid=getMyCookies("titleappraisal");
		$assesment=getMyCookies("assessmentappraisal");
		$dt1=getMyCookies("dt1appraisal");
		$dt2=getMyCookies("dt2appraisal");
		
		$startdate_month=substr(getMyCookies("dt1appraisal"), 5, 2);
		$startdate_years=substr(getMyCookies("dt1appraisal"), 0, 4);
		$enddate_month=substr(getMyCookies("dt2appraisal"), 5, 2);
		$enddate_years=substr(getMyCookies("dt2appraisal"), 0, 4);
		
		emptyCookies();
	}else{
		if(getMyCookies("keico_username")=="everyone"){
			$empid=getMyCookies("keico_empid");
			$query="select * from `tbempinfa` where `empid`='$empid'";
			$mysql=sql_query($query);
			$row=sql_fetch_array($mysql);
			
			if($row){
				$name=$row['firstname'];
				$name.=(!empty($row['midname']))?" ".$row['midname']:"";
				$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";	
				$companyid=$row['companyid'];
				$divisionid=$row['divisionid'];
				$positionid=$row['positionid'];
				$deptid=$row['deptid'];
				$titleid=$row['titleid'];
				$positionid=$row['positionid'];
				
				if(!empty($companyid)){
					$companys=explode(",", $companyid);
					$companyid=$companys[1];
				}
				
				if(!empty($divisionid)){
					$divisions=explode(",", $divisionid);
					$divisionid=$divisions[1];
				}
				
				if(!empty($deptid)){
					$depts=explode(",", $deptid);
					$deptid=$depts[1];
				}
				
				if(!empty($titleid)){
					$titles=explode(",", $titleid);
					$titleid=$titles[1];
				}
				
				if(!empty($positionid)){
					$positions=explode(",", $positionid);
					$positionid=$positions[1];
				}
				
				if(strtolower($positionid)=="director"){
					$divisionid="==All Branch==";
					$deptid="==All Branch===";
					$titleid="==All Branch==";
				}else if(strtolower($positionid)=="head division"){
					$deptid="==All Branch==";
					$titleid="==All Branch==";
				}else if(strtolower($positionid)=="head department"){
					$titleid="==All Branch==";
				}
			}
		}
	}
	
	if ($_POST["btncancel"]){		
		emptyCookies();
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php';
</script>
";

exit;
	}
	
	if ($_POST["btnnext"]){
		$idquis=$_POST["idquis"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$positionid=$_POST["positionid"];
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
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquisstep2a.php';
</script>
";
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
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Questionnaire Editor -> Step 1</title>
<?php echo $grabber; ?>
<script language="javascript">
	function cekEmp(){
		var Emp=document.getElementById("empid").value.replace(" ", "");
		if(Emp!=""){
			return true;
		}else{
			alert("No Employee seleted..");	
			return false;
		}
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id="content" <?php echo $load; ?>>
<p class="title_top_content">
Add Questionnaire &nbsp;(Step 1 / 3)</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquisstep1a.php" name="frmAprsl">
<div id="container">
  <table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
    <tr>
    <td height="30" class="title_in_box2"><strong>Questionnaire Request : </strong></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
    <td height="27" scope="row" style="padding:0"><table width="500" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="125" height="25"><strong>Questionnaire ID</strong></td>
        <td width="361"><strong>
          <input name="idquis" type="text" id="idquis" style="background:#FFF" value="<?php echo $idquis;?>" size="32" readonly/>
          </strong></td>
        </tr>
      <tr>
        <td width="125" height="25"><strong>Employee ID</strong></td>
        <td>
        <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="32" readonly/>
		<?php 
			if(getMyCookies("keico_username")<>"everyone"){
		?>
				<input type="button" name="searchemp" id="search" value="search" onClick="showFind();"/>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td><strong>Name</strong></td>
        <td>
        <input type="text" name="name" value="<?php echo $name; ?>" readonly size="32" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td><strong>Position</strong></td>
        <td>
        <input type="text" name="positionid" value="<?php echo $positionid; ?>" readonly size="37" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td><strong>Company</strong></td>
        <td>
        <input type="text" name="companyid" value="<?php echo $companyid; ?>" readonly size="37" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td><strong>Division</strong></td>
        <td>
        <input type="text" name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td><strong>Department</strong></td>
        <td>
        <input type="text" name="deptid" value="<?php echo $deptid; ?>" readonly size="37" style="background:#FFF"/>
        </td>
        </tr>
      <tr>
        <td><strong>Title</strong></td>
        <td>
        <input type="text" name="titleid" value="<?php echo $titleid; ?>" readonly size="37" style="background:#FFF"/>
        </td>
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
            <option <?php if ($startdate_month==1) { print "selected ";}?>value=01>January</option>
            <option <?php if ($startdate_month==2) { print "selected ";}?>value=02>February</option>
            <option <?php if ($startdate_month==3) { print "selected ";}?>value=03>March</option>
            <option <?php if ($startdate_month==4) { print "selected ";}?>value=04>April</option>
            <option <?php if ($startdate_month==5) { print "selected ";}?>value=05>May</option>
            <option <?php if ($startdate_month==6) { print "selected ";}?>value=06>June</option>
            <option <?php if ($startdate_month==7) { print "selected ";}?>value=07>July</option>
            <option <?php if ($startdate_month==8) { print "selected ";}?>value=08>August</option>
            <option <?php if ($startdate_month==9) { print "selected ";}?>value=09>September</option>
            <option <?php if ($startdate_month==10) { print "selected ";}?>value=10>October</option>
            <option <?php if ($startdate_month==11) { print "selected ";}?>value=11>November</option>
            <option <?php if ($startdate_month==12) { print "selected ";}?>value=12>December</option>
          </select class="textbox">
          <select class="textbox" name="startdate_years">
            <?php
						for ($i=2000;$i<=(date("Y")+2);$i++)
						{
							if ($i == $startdate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
          </select class="textbox">
          </strong>&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;<strong>
            <select class="textbox" name="enddate_month">
              <option <?php if ($enddate_month==1) { print "selected ";}?>value=01>January</option>
              <option <?php if ($enddate_month==2) { print "selected ";}?>value=02>February</option>
              <option <?php if ($enddate_month==3) { print "selected ";}?>value=03>March</option>
              <option <?php if ($enddate_month==4) { print "selected ";}?>value=04>April</option>
              <option <?php if ($enddate_month==5) { print "selected ";}?>value=05>May</option>
              <option <?php if ($enddate_month==6) { print "selected ";}?>value=06>June</option>
              <option <?php if ($enddate_month==7) { print "selected ";}?>value=07>July</option>
              <option <?php if ($enddate_month==8) { print "selected ";}?>value=08>August</option>
              <option <?php if ($enddate_month==9) { print "selected ";}?>value=09>September</option>
              <option <?php if ($enddate_month==10) { print "selected ";}?>value=10>October</option>
              <option <?php if ($enddate_month==11) { print "selected ";}?>value=11>November</option>
              <option <?php if ($enddate_month==12) { print "selected ";}?>value=12>December</option>
            </select class="textbox">
            <select class="textbox" name="enddate_years">
              <?php
						for ($i=2000;$i<=2028;$i++)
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
        <td bgcolor="#FFFFFF"><input type="submit" name="btnnext" class="button_add" id="btnnext" value="Next" onClick="return cekEmp();">
          <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel">
          <input type="submit" name="btnclear" id="btnclear" class="button_other" value="Clear"></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
</table>
</div>
<?php printListEmp("frmAprsl");?>
</form>
</body>
</html>