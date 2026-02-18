<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_setsearch.php";
	include "function_file/function_paging.php";
	getSystem();
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if (!empty($companyids)){$companyid=$companyids;}
	//============================	
	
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
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$yearfr=getMyCookies("yearfr");
	}
	
	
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
		$yearfr=$_POST["from_years"];
		$periode=$_POST['periode'];
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("yearfr", $yearfr);
		
		$Rquery="select * from ".$nmdb.$innerjoin;
		$sql=sql_query($Rquery);
		
		while($r=sql_fetch_array($sql)){
			$query="select * from `tbsecusernamea` where `username`='$username'";
			$sql1=sql_query($query);
			$dr=sql_fetch_array($sql1);
		
			if($dr){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}	
		
			$query="SELECT * FROM `tbsecdenyviewa` INNER JOIN `tbsecusernamea` ON 
			`tbsecdenyviewa`.`grpdenyviewa` ";
			$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[empid]' 
			AND `tbsecusernamea`.`username` = ";
			$query.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
			$sql1=sql_query($query);
			
			$data=sql_fetch_array($sql1);
			$num1=sql_num_rows($sql1);
			if(strtolower($vslry) == "c"){ 
			  if($num1 > 0){ 
				  if(($data['empid']==$r['empid']) && strtolower($username)<>"admin"){
					  $vslry="c"; 	
				  }else{
					  $vslry="u"; 
				  }
			  }else{
				  $vslry="c"; 
			  }
			}
			if ($vslry=='c' || strtolower($username)=="everyone"){
				
				$name=$r['firstname'];
				if (!empty($r['midname'])){$name.=" ".$r['midname'];}
				if (!empty($r['lastname'])){$name.=" ".$r['lastname'];}
				
				$amount=array();
				for($i=1; $i<=14; $i++){
					$amount[$i]=0;
				}
				
				
				
			}		
		}
		
		setMyCookies("companyidpay", $companyid);
		setMyCookies("empid",$empid);
		setMyCookies("periode",$periode);
		header("location:".$uri."?menu=rptspt.php&&empid=".$empid);
	}else if($_POST["clear"]){		
		$empid="";$name="";$deptid="";$titleid="";$from_years=date("Y");
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("yearfr");
	}else if($_POST['Download']){
		header("location:common/bin/spt1721.xlsx");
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
<p class="title_top_content">SPT Periode</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayspta.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr style="display:none">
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
        <tr style="display:none">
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
        </td></tr>
		
		<tr style="display:none">
        <td height="27"><strong>Position</strong></td>
        <td>
        <select name="positionid" id="positionid">
        <option value="">*</option>
        <?php 
			$TITLES=array(1=>"001,Director", "002,General Manager", "002,Manager Representatif", 
							 "003,Manager", "004,Head Department", "005,Supervisor", "006,Staff");
			for ($i=1;$i<=count($TITLES);$i++){
				if(empty($positionid)) $titleid="004,Staff";
				$ya=(strtolower($positionid)==strtolower($TITLES[$i]))?"selected":"";
				$TITLES_e=explode(",",$TITLES[$i]);
				$TITLES_NAME=$TITLES_e[1];
				echo "<option value='".$TITLES[$i]."' $ya> ".$TITLES_NAME."</option>";
			}
		?>
        </select>
        </td>
      </tr>
	  
	   <tr style="display:none">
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
		
        <tr style="display:none">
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
        <tr style="display:none;">
          <td height="27"><strong>Title</strong></td>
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
			<td height="27"><strong>Periode</strong></td>
			<td>
				<select name="periode">
					<?php
						for($a=1;$a<=12;$a++){
							?>
							<option value="<?php echo $a;?>"><?php echo $a;?></option>
							<?php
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
		  <input type="submit" name="Download" id="Download" class="button_other" value="Download Format Excel">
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