<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");	
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$yearfr=$_POST["from_years"];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];	
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
	}else{	
		$divisionid=getMyCookies("dividpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$monthfr=getMyCookies("monthfr");
		$yearfr=getMyCookies("yearfr");
	}
	
	$yearfr=(empty($yearfr))? date("Y"): $yearfr;
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$from_years=(empty($yearfr))?date("Y"):$yearfr;
	
	if ($_POST["view"]){
		$empid=str_replace("*","",$_POST["empid"]);	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$yearfr=$_POST["yearfr"];
	
		$datefr=$yearfr."-01-15";
		$datetl=$yearfr."-12-15";
		
		if($empid != ""){
			$where="AND (b.`empid`='$empid')";
		}	
		
		if($divisionid != ""){
			$where="AND (b.`divisionid`='$divisionid')";
		}	
		
		if($deptid != ""){
			$where="AND (b.`deptid`='$deptid')";
		}	
		
		if($titleid != ""){
			$where="AND (b.`titleid`='$titleid')";
		}
		
		$s="SELECT a.* FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (b.`companyid`=
			'$companyid') and (a.`datetl` between '$datefr' and '$datetl') AND a.`processpay`='sly'" . $where;
		$q=sql_query($s);
		$num=sql_num_rows($q);
		if($num > 0){			
			setMyCookies("empidpay", $empid);
			setMyCookies("dividpay", $divisionid);
			setMyCookies("deptidpay", $deptid);
			setMyCookies("titleidpay", $titleid);	
			setMyCookies("companyidpay", $companyid);
			setMyCookies("empid",$empid);
			setMyCookies("monthfr", $monthfr);	
			setMyCookies("yearfr",$yearfr);
			
			header("location: ".$uri."?menu=rptpayspt1721A1a.php");
		} else {
			echo "<h3 style=\"margin: 20px;\">No Data Result.</h3>";
			exit;
		}
	}else if($_POST["clear"]){		
		$empid="";$name="";$deptid="";$titleid="";$from_years=date("Y");
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("monthfr");
		clearMyCookies("yearfr");
	}else if($_POST['download']){
		//header("location:common/bin/spt1721a1.xlsx");
	}
	
	if (empty($empid)){$empid="*";$name="*";}
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Monthly Rekap Slip Gaji</title>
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
<p class="title_top_content">SPT 1721 A1</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaysptA1a.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr >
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
        <tr >
          <td height="27"><strong>Name</strong></td>
          <td>
          <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
		<tr>
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyid;
			$comp= explode(",",$companyid);
			$i=0;
			
			if (!empty($companyid)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $compName</option>";
				}
			}
		?>
        </select>
        </td>
       </tr>
	   <tr >
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
					echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>	
		
        <tr >
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
          <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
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
        </tr>
        <tr >
          <td height="27"><strong>Position</strong></td>
          <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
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
		<tr>
			<td height="27"><strong>Year</strong></td>
			<td>
				<!--<select name="monthfr">
                <?php
					$arr=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
					for($i=1; $i <= 12; $i++){
						$ya=($i == $monthfr)? " selected": "";
						
						echo "<option value=\"$i\"{$ya}>".$arr[$i]."</option>";	
					}
				?>
                </select>-->
				<select name="yearfr">
                <?php
					for($i=2008; $i <= (date("Y") + 1); $i++){
						$ya=($i == $yearfr)? " selected": "";
						
						echo "<option value=\"$i\"{$ya}>$i</option>";	
					}
				?>
                </select>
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
              <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
              <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
    </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>