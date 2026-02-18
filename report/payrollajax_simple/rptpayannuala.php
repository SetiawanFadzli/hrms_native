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
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$yearfr=getMyCookies("yearfr");
	}
	
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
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
	
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("yearfr", $yearfr);
		$nmdb="`hr_pay`.`tbpayprocessa`"; //nama database 
		$nmdb2="`tbpayprocessa`";
		// lakukan module pencarian
		$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".`empid`=`tbempinfa`.`empid` where ".$nmdb2.".`empid`=`tbempinfa`.`empid`";
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.`empid`='$empid'";}
		if($deptid<>""){
		
			if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" and `tbempinfa`.`deptid`='$deptid'";
		}
		if($titleid<>""){
		
			if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" and `tbempinfa`.`titleid`='$titleid'";
		}
		if(!empty($companyid)){
			if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" `tbempinfa`.`companyid`='$companyid'";
		}
		
		$SQL_PARAMETER_WHERE=" and left(".$nmdb2.".`datetl`, 4) like '".$yearfr."%'".$SQL_PARAMETER_WHERE;
		// akhir module pencarian
		
		$selectinproc="`tbpayprocessa`.`netto`, `tbpayprocessa`.`datetl`, `tbpayprocessa`.`processpay`";
		$selectinproc.=", `tbpayprocessa`.`empid`, `tbpayprocessa`.`name`";
		
		$selectinemp="`tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, ";
		$selectinemp.="`tbempinfa`.`titleid`";
		
		sql_query("delete from `hr_rpt`.`rptannuala` where username='".$username."'");
					
		//$SQL_PARAMETER_WHERE="";
//		if(!empty($empid)){$SQL_PARAMETER_WHERE.=" `empid`='$empid'";}
//		if(!empty($deptid)){if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" `deptid`='$deptid'";}
//		if(!empty($titleid)){if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" `titleid`='$titleid'";}
		
		//if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE=" where".$SQL_PARAMETER_WHERE;}
		
		$Rquery="select * from ".$nmdb.$innerjoin;
		//echo $Rquery;
		$sql=sql_query($Rquery);
		//convert_query($Rquery);
		
		
		
		
		while($r=sql_fetch_array($sql)){
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			$sql1=sql_query($query);
			$dr=sql_fetch_array($sql1);
			if($dr){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}		
		
			$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON 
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
				
				$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%' and ";
				$query.="`tbpayprocessa`.`processpay`='sly' and `tbpayprocessa`.`empid`='".$r['empid']."'order by ";
				$query.="`tbpayprocessa`.`datetl` asc";
				
				$sql2=sql_query($query);
				while($r2=sql_fetch_array($sql2)){
					$month=substr($r2['datetl'],5,2)+0;
					$amount[$month]+=floatval(decrypt($r2['netto']));
				} // end while r2
				
				$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%' and ";
				$query.="`tbpayprocessa`.`processpay`='thr' and `tbpayprocessa`.`empid`='".$r['empid']."' order by ";
				$query.="`tbpayprocessa`.`datetl` asc";
				
				$sql2=sql_query($query);
				while($r2=sql_fetch_array($sql2)){
					$amount[13]+=floatval(decrypt($r2['netto']));
				} // end while r2
			
				$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%' and ";
				$query.="`tbpayprocessa`.`processpay`='bns' and `tbpayprocessa`.`empid`='".$r['empid']."' order by ";
				$query.="`tbpayprocessa`.`datetl` asc";
				$sql2=sql_query($query);
				while($r2=sql_fetch_array($sql2)){			
					$amount[14]+=floatval(decrypt($r2['netto']));
				} // end while r2
				
				$query="insert into `hr_rpt`.`rptannuala` (`empid`, `name`, `companyid`, `divisionid`, `deptid`, `titleid`, `january`, `february`, `march`, `april`, `may`, ";
				$query.="`june`, `july`, `august`, `september`, `october`, `november`, `december`, `13`, `14`, `updated`, `username`";
				$query.=") values ('".$r['empid']."', '".$name."', '".$r['companyid']."', '".$r['divisionid']."', '".$r['deptid']."', '".$r['titleid']."'";
				for ($i=1;$i<=14;$i++){
					$query.=", '".encrypt($amount[$i])."'";
				}
				$query.=", '$now', '$keico_username')";
				
				sql_query($query);
				
			}		
		}
		
		setMyCookies("companyidpay", $companyid);
		header("location:".$uri."?menu=rptannualarpt.php&&empid=".$empid);
	}else if($_POST["clear"]){		
		$empid="";$name="";$deptid="";$titleid="";$from_years=date("Y");
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("yearfr");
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
<p class="title_top_content">Annuall Salary</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayannuala.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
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
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF">
        <?php
			}
		?>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Name</strong></td>
          <td>
          <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyid;
			$comp= explode(",",$companyid);
			$i=0;
			
			if (!empty($companyid)){
				$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			}
		?>
        </select>
        </td>
        <tr>
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
          <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where `companyid`='$companyid'";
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
        <tr>
          <td height="27"><strong>Title</strong></td>
          <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbttitlea` where `branchfrid`='$deptid'  and `companyid`='$companyid' ";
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
          <select class="textbox" name="from_years">
          <?php
			  for($i=1995;$i<=date("Y");$i++){
				  if($i==$from_years){$ya="selected";}else{$ya="";}
				  echo "<option value=\"$i\" $ya>$i</option>";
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
          <td height="30" class="title_in_box2">Control And Information Form</td>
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