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
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$tarremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	$empid=str_replace("*", "", $_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected" || (strtolower($_GET["action"]) == "change" && !$_POST["view"])){
		CLR();
		
		$empid=$_GET["empid"];	
		$divisionid=str_replace("*","",$_POST["divisionid"]);	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);	
		$from_years=$_POST['from_years'];
		
		SLR();
		
		$page=1;
	}elseif ($_POST["view"]){
		$empid=str_replace("*","",$_POST["empid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$from_years=$_POST['from_years'];
		
		SLR();
		
		header("location:".$uri."?menu=rptpaypph21yearlyrpta.php?empid=$empid&company=$companyid&division=$divisionid&dept=$deptid&title=$titleid&year=$from_years");
	}else if($_POST["clear"]){
		$empid=""; $name=""; $deptid=""; $titleid=""; $from_years=""; CLR();
	} else {	
		$deptid=getMyCookies("empidpay");
		$divisionid=getMyCookies("divisionidpay");
		$titleid=getMyCookies("titleidpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		
		$from_years=substr($datepicker2, 0, 4);
	}
	
	if(strtolower($keico_username)=="everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
	function SLR(){
		global $empid; global $name; global $deptid; global $titleid; global $from_years;
		
		setMyCookies("empidpay", $empid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("from_yearspay", $from_years);
	}
	
	function CLR(){
		clearMyCookies("empidpay");
		clearMyCookies("divisionidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
	}
	
	$from_years=empty($from_years)? date("Y"): $from_years;
	if(empty($empid)){
		$empid="*";
		$name="*";
	}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -&gt; PPH21 Yearly Report</title>
<?php echo $grabber;?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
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

<body id="content" <?php echo $load;?>>
<p class="title_top_content">PPH21 Yealry Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaypph21yearlya.php&action=change" runat="server" method="post">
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
      <td height="27" scope="row"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
				  <?php 
					$comp= explode(",",$companyid);
					
					if (!empty($companyid)){
						$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[0]'";
					}else{
						$sqlquery="SELECT * FROM `tbtcompanya`";
						echo "<option value=\"\" >*</option>";
					}
					
					
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$compName=$data['companyname'];
						$companys=$data['companyid'].','.$data['companyname'];
						$find=array_search($compName,$ArrComp);
						$ya=(strtolower($comp[0]) == strtolower($companyid))?"selected":"";
						echo "<option value='$companys' $ya> $compName</option>";
					}
				?>
				</select>
				<?php
				}
				?>
				</td></tr>
	  <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="divisionid" id="divisionid" value="<?php echo $tarremp[$empid]["divisionid"];?>" readonly="readonly" size="34"/>
        <?php
			}else{
		?>
		<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
			} 
		?>
        </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" value="<?php echo $tarremp[$empid]["deptid"];?>" name="deptid" id="deptid" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
			   <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
					$Rquery=sql_query($sqlquery);
					
					while($data=sql_fetch_array($Rquery)){ 
						$deptName=$data['deptname'];
						$depts=$data['deptid'].','.$data['deptname'];
						$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
						echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
					} 
				?>
				</select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" value="<?php echo $tarremp[$empid]['positionid'];?>" readonly="readonly" name="titleid" id="titleid" size="34"/>
			<?php
				}else{
			?>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid'  and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titleName=$data['titlename'];
				$titles=$data['titleid'].','.$data['titlename'];
				$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
				echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
			} 
		?>
            </select>
			<?php
			}
			?>
          </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Year</strong></td>
        <td><select class="textbox" name="from_years">
          <?php
	  	for($i=1995;$i <= date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return showWait();" />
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
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div><br /><br /><br /><br /><br />
</body>
</html>