<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include"function_file/function_processa.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//============================
	
	$process=0;
	if ($_POST['preview'] || $_GET['action']=='change'){
		$empid=	str_replace("*", "", $_POST['empid']);
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$titleid =  str_replace("*", "", $_POST['titleid']);
		$from_years = (strlen($_POST[from_years])==1)?"0".$_POST[from_years]:$_POST[from_years];
		$from_month = (strlen($_POST[from_month])==1)?"0".$_POST[from_month]:$_POST[from_month];
		if($_POST['preview']){
			$from_date = "01";
			$startdate=$from_years."-".$from_month."-".$from_date;	
			$countday=cal_days_in_month(CAL_GREGORIAN, $from_month+0, $from_years+0);	
			$to_years = (strlen($_POST[from_years])==1)?"0".$_POST[from_years]:$_POST[from_years];
			$to_month = (strlen($_POST[from_month])==1)?"0".$_POST[from_month]:$_POST[from_month];
			$to_date = intval($countday);	
			$enddate=$to_years."-".$to_month."-".$to_date;
			
			setMyCookies("criteria", "absent");
			//hapus dulu rptdaily_tsa sesuai yang login
			$sqlR="DELETE from `hr_rpt`.`rpt_dailytsa` where `username`='$keico_username'";
			$RqueryR=@mysql_query($sqlR);
		//==========================================================================================================================		
			@mysql_query("delete from `hr_rpt`.`rep_sum_daily` where `username`='$keico_username'");
			
			setMyCookies("month_graphics", substr($startdate,5,2));
			setMyCookies("year_graphics", substr($startdate,0,4));
			setMyCookies("company_graphics", $companyid);
			setMyCookies("empid_graphics", $empid);
			setMyCookies("division_graphics", $divisionid);
			setMyCookies("department_graphics", $deptid);
			setMyCookies("title_graphics", $titleid);
			
			//ExecuteData("graphic");
			header("location:graphics/graphabsenta.php?startdate=$startdate&enddate=$enddate&companyid=$companyid&divisionid=$divisionid&deptid=$deptid&empid=$empid&titleid=$titleid");
			exit;
		}
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	if(!empty($empid)){
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
	}
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}

	if(strtolower($keico_username)=="everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.`empid`='$empid'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	
	if ($to_years=='') $to_years = date("Y");
	if ($to_month=='') $to_month = date("m");
	if ($to_date=='') { 
		$to_date = (int)date("d");		
		$to=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
	} //endif
	
	$from=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
	
	if ($from_years==''){ $from_years=substr($from,0,4);}
	if ($from_month==''){ $from_month=substr($from,5,2);}
	if ($from_date=='') {
		$from_date =(int)date("d");		
		$from=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date,(int)$from_years));
	}//endif
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics -> Not Present</title>
<link href="style/style.css" media="screen" type="text/css" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	function Tanya(){
		var a=document.getElementById("companyid").value.replace(" ","");
		if(a ==""){
			alert('Please select Company First......');
			return false;
		}else {
			return showWait();
		}
		
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Not Present</span></p>
<form action="graphabsenta.php?action=change" method="post" name="frmGraph" id="frmATTS" runat="server">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filtering Report</strong></td>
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
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="companyid" id="companyid" onChange="frmGraph.submit()">
        <?php 
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=($companys == $companyid)?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			} 
		?>
        </select><?php } else {?>
        	<input type="text" id="companyid" name="companyid" value="<?php echo $companyid;?>" readonly>
        <?php } ?>
         <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="divisionid" id="divisionid" onChange="frmGraph.submit()">
        <option value="" >*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ono=array_search($divName,$ArrDiv);
				if($ono){
					$ya=($divs == $divisionid)?"selected":"";
					echo "<option value='$divs' $ya> $divs</option>";
				}
			} 
		?>
        </select><?php } else {?>
        	<input type="text" id="divisionid" name="divisionid" value="<?php echo $divisionid;?>" readonly>
        <?php } ?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="deptid" id="deptid" onChange="frmGraph.submit()">
        <option value="" >*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ketemu=array_search($deptName,$ArrDept);
				if($ketemu){
					$ya=($depts == $deptid)?"selected":"";
					echo "<option value='$depts' $ya> $depts</option>";
				}
			}
		?>
        </select><?php } else {?>
        	<input type="text" id="deptid" name="deptid" value="<?php echo $deptid;?>" readonly>
        <?php } ?>
        </td>
      </tr>      
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
			for($i=1;$i<=12;$i++){
				if (empty($date_month)){$date_month=date("m")+0;}
				if($i==$date_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
				echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
			for($i=1995;$i<=date("Y");$i++){
				if (empty($date_years)){$date_years=date("Y");}
				if($i==$date_years){$ya="selected";}else{$ya="";}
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
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS"><input type="submit" name="preview" id="preview" value="  View Graphics  " onClick="return Tanya();"/ />
        <input type="button" name="clear" id="clear" value="&nbsp;&nbsp;&nbsp;clear&nbsp;&nbsp;&nbsp;" onClick="frmATTS.action='graphabsenta.php';frmATTS.submit();">
        <input name="tag" type="hidden" id="tag" value="overtimereport"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  </div>
  <?php printListEmp("frmGraph");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>