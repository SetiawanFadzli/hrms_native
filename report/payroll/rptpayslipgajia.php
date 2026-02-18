<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	getSystem();
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	// echo decrypt("pZ-em5qnmw==");
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
			
	//============================
	
	$empid=str_replace("*","",$_POST["empid"]);
	
	$load="onLoad='changePeriode()'";
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$companyid=$_POST['companyid'];
		$page=1;
	}else if($_POST['download']){
		$empid=str_replace("*", "", $_POST["empid"]);	
		$from_month=str_replace("*", "", $_POST["from_month"]);
		$from_years=str_replace("*", "", $_POST["from_years"]);
		$category=str_replace("*", "", $_POST["category"]);
		$deptid=str_replace("*", "", $_POST['deptid']);
		$titleid=str_replace("*", "", $_POST['titleid']);
		$companyid=str_replace("*", "", $_POST['companyid']);
		$process=str_replace("*", "", $_POST['process']);
		
		include "function_file/function_cutoff.php";
		include "function_file/function_crypt.php";
		include "export/salaryslip.php";
		
		exit;
	}else if($_GET['action']=="change" || $_POST['view']){
		$empid=$_POST["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$companyid=$_POST['companyid'];
		$process=$_POST['process'];
		
		if ($_POST['view']){			
			echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayslipgajiarpt.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp'</script>";
		}
	}else{		
		$deptid=getMyCookies('deptidpay');
		$titleid=getMyCookies('titleidpay');
		$date_slip=getMyCookies("date_payslip");
		$category=getMyCookies("categorypay");
		
		$from_month=substr($date_slip,5,2);
		$from_years=substr($date_slip,0,4);
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";	
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	
	if(strtolower($keico_username) == "everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyids=$r['companyid'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['titleid'];
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
		
	if(empty($from_month)) $from_month=date("m"); 
	if(empty($from_years)) $from_years=date("Y"); 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	if (empty($category)) $category="1,Monthly";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
	function validData(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a == ""){
			alert("Select category first..");
			return false;
		}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Salary Slip Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayslipgajia.php&action=change" method="post">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
        <?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
			$comp=explode(",", $companyids);
			
			if (!empty($companyids)){
				$query="SELECT * FROM `tbtcompanya` where `companyid`='$comp[0]'";
			}else{
				$query="SELECT * FROM `tbtcompanya`";
				echo "<option value=\"\" >*</option>";
			}
			
			$Rquery=sql_query($query);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'] . ',' . $data['companyname'];
				$find=array_search($compName, $ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))? " selected": "";
					echo "<option value='$companys'{$ya}>$compName</option>";
				}
			}
		?>
        </select>
        <?php
			}
		?>
        </select>
        </td>
      </tr>
		<?php
			if(getMyCookies("keico_username")<>"everyone"){
		?>
<td height="27" valign="middle"><strong>Department</strong></td>
        <td>
		<select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
        <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `companyid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titleName=$data['titlename'];
				$titles=$data['titleid'].','.$data['titlename'];
				$iso=array_search($titleName,$ArrTitle);
				if($iso){
					$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
					echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
				}
			} 
		?>
            </select>
        </td>
      </tr>
	  <?php
		}
	  ?>
      <tr>
        <td height="27" scope="row"><strong>Category</strong></td>
        <td><select name="category" id="category" onChange="changePeriode();">
          <option value="">==Select One==</option>
          <?php
		$arrcat=array(1 => "1,Monthly", "2,Daily");
		for ($i=1; $i <= count($arrcat); $i++){
			$categoryid=$arrcat[$i];
			$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
			$categoryid_e=explode(",",$categoryid);
			$categoryid_name=$categoryid_e[1];
			echo "<option value=\"$categoryid\" $ya>$categoryid_name</option>";	
		}
		?>
        </select>          <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
		?>
        </select class="textbox">
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Process</strong></td>
        <td>
        <select class="textbox" name="process">
        <?php
			$processes=array(1 => "Salary Slip","THR","Fee13");
			for ($i=1;$i<=3;$i++){
				$ya=($process==$i)?"selected":"";
                echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
			}
	  	?>
        </select class="textbox">
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return validData();" />
        <input type="submit" name="download" id="download" class="button_import" value="Download Excel" style="width: 145px;" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpayslipgajia.php';">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptpayslipgajia.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>