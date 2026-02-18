<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	getSystem();
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$subdeptid=str_replace("*","",$_POST["subdeptid"]);
		$poolid=str_replace("*","",$_POST["poolid"]);
		$loantype=str_replace("*","",$_POST["loantype"]);
		$calc_type=str_replace("*","",$_POST["calc_type"]);	
		$datepicker=$_POST["datepicker"];	
		$datepicker2=$_POST["datepicker2"];	
		$page=1;
	}

	if ($_POST["view"] || $_GET['action']=='change'){
		$empid=str_replace("*","",$_POST["empid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$loantype=str_replace("*","",$_POST["loantype"]);
		$calc_type=str_replace("*","",$_POST["calc_type"]);
		$datepicker=$_POST["datepicker"];	
		$datepicker2=$_POST["datepicker2"];			
		
		if($_POST['view']){
		
			$SQL_PARAMETER_WHERE="";
			if(!empty($empid)){
				$SQL_PARAMETER_WHERE.="  `tbpayloanorda`.`empid`='$empid'";
				$SQL_PARAMETER_WHERE2.="  [tbpayloanorda].[empid]='$empid'";
			}
			
			if(!empty($deptid)){
			if(!empty($SQL_PARAMETER_WHERE)) 
				$SQL_PARAMETER_WHERE.=" and ";
				$SQL_PARAMETER_WHERE2.=" and";
				$SQL_PARAMETER_WHERE.="`tbempinfa`.`deptid`='$deptid'";
				$SQL_PARAMETER_WHERE2.="[tbempinfa].[deptid]='$deptid'";
			}
			
			if(!empty($titleid)){
				if(!empty($SQL_PARAMETER_WHERE)) 
				$SQL_PARAMETER_WHERE.=" and ";
				$SQL_PARAMETER_WHERE2.=" and";
				$SQL_PARAMETER_WHERE.="`tbempinfa`.`titleid`='$titleid'";
				$SQL_PARAMETER_WHERE2.="[tbempinfa].[titleid]='$titleid'";
			}
			if(!empty($companyid)){
					if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
					if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
					$SQL_PARAMETER_WHERE.="`tbempinfa`.`companyid`='$companyid'";
					$SQL_PARAMETER_WHERE2.="[tbempinfa].[companyid]='$companyid'";
			}
			if(!empty($divisionid)){
				if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
				if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
				$SQL_PARAMETER_WHERE.="`tbempinfa`.`divisionid`='$divisionid'";
				$SQL_PARAMETER_WHERE2.="[tbempinfa].[divisionid]='$divisionid'";
			}
			if(!empty($subdeptid)){
				if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
				if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
				$SQL_PARAMETER_WHERE.="`tbempinfa`.`subdeptid`='$subdeptid'";
				$SQL_PARAMETER_WHERE2.="[tbempinfa].[subdeptid]='$subdeptid'";
				
			}
			if(!empty($loantype)){
				if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
				if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
				$SQL_PARAMETER_WHERE.="`tbpayloanorda`.`loantype`='$loantype'";
				$SQL_PARAMETER_WHERE2.="[tbpayloanorda].[loantype]='$loantype'";
				
			}				
			if(!empty($datepicker) && !empty($datepicker2)){
				if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
				if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
				$SQL_PARAMETER_WHERE.="`tbpayloanorda`.`dtstartpay` BETWEEN '$datepicker' and '$datepicker2'";
				$SQL_PARAMETER_WHERE2.="[tbpayloanorda].[dtstartpay] BETWEEN '$datepicker' and '$datepicker2'";
				
			}				
			
			if(!empty($poolid)){
				if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
				if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
				$SQL_PARAMETER_WHERE.="`tbempinfa`.`poolid`='$poolid'";
				$SQL_PARAMETER_WHERE2.="[tbempinfa].[poolid]='$poolid'";
			}
			
			if(!empty($calc_type)){
				if(!empty($SQL_PARAMETER_WHERE))$SQL_PARAMETER_WHERE.=" and ";
				if(!empty($SQL_PARAMETER_WHERE2))$SQL_PARAMETER_WHERE2.=" and ";
				$SQL_PARAMETER_WHERE.="`tbpayloanorda`.`interest_type`='$calc_type'";
				$SQL_PARAMETER_WHERE2.="[tbpayloanorda].[interest_type]='$calc_type'";
			}	
			
			if (!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE=" WHERE ".$SQL_PARAMETER_WHERE;}
			if (!empty($SQL_PARAMETER_WHERE2)){$SQL_PARAMETER_WHERE2=" WHERE ".$SQL_PARAMETER_WHERE2;}
			
			$query="select `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, ";
			$query.="`tbempinfa`.`titleid`, `tbempinfa`.`firstname`,`tbempinfa`.`midname`, 
			`tbempinfa`.`lastname`,`tbempinfa`.`positionid`, `tbpayloanorda`.* from ";
			$query.="`tbpayloanorda` inner join `tbempinfa` on `tbpayloanorda`.`empid` = ";
			$query.="`tbempinfa`.`empid`".$SQL_PARAMETER_WHERE."";


			$query2="select [tbempinfa].[companyid], [tbempinfa].[divisionid], [tbempinfa].[deptid], ";
			$query2.="[tbempinfa].[titleid], [tbempinfa].[firstname],[tbempinfa].[midname], 
			[tbempinfa].[lastname],[tbempinfa].[positionid], [tbpayloanorda].* from ";
			$query2.="[tbpayloanorda] inner join [tbempinfa] on [tbpayloanorda].[empid] = ";
			$query2.="[tbempinfa].[empid]".$SQL_PARAMETER_WHERE2." order by [tbpayloanorda].[empid], [tbpayloanorda].[letternum], ";
			$query2.="[tbpayloanorda].[loantype] asc";
					
			setMyCookies("query_loan", $query);
			setMyCookies("query_loan2", $query2);
			setMyCookies("datepicker", $datepicker);
			setMyCookies("datepicker2", $datepicker2);
			
			
			header("location:".$uri."?menu=rptpaydetailloanarpt.php");
			
			exit;
		}
	}else if($_POST["clear"]){
		echo "ada";
		$empid="";$name="";$deptid="";$titleid="";$loantype="";$divisionid="";
		
		clearMyCookies("deptid_loan");
		clearMyCookies("titleid_loan");
		clearMyCookies("loantype_loan");
		clearMyCookies("query_loan");
		clearMyCookies("query_loan2");
	}
	if(strtolower($keico_username)=='everyone')$empid=getMyCookies("keico_empid");
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$companyid=$r['companyid'];
			$divisionid=$r['divisionid'];
			$deptid=$r['deptid'];
			$titleid=$r['titleid'];
	}
	
	if (empty($empid) || $empid=="*"){$empid="*"; $name="*";}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	//echo $companyids;exit;
	if (!empty($companyids)){$companyid=$companyids;}
	if (empty($datepicker)){$datepicker=date("Y-m-d", mktime(0,0,0, date('m'), date('d'), date('Y')));}
	if (empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0,0,0, date('m')+1, date('d'), date('Y')));}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Process Details Rekap Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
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
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
//		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
//		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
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
<p class="title_top_content">Outstanding Loan</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaydetailloana.php&action=change" runat="server" method="post">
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
          <td width="133" height="27"><strong>Employee ID</strong></td>
          <td width="723">
          <input name="empid" type="text" value="<?php echo $empid; ?>" size="25" readonly style="background:#FFF"/>
          <?php if(strtolower($keico_username) !='everyone'){?>
          <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" /><?php } ?>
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
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
				<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
				<?php 
					$comp= explode(",",$companyids);
					$i=0;
					
					if (!empty($companyids)){
						$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
					}else{
						$sqlquery="SELECT * FROM `tbtcompanya";
					}
					
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$compName=$data['companyname'];
						$companys=$data['companyid'].','.$data['companyname'];
						$find=array_search($compName,$ArrComp);
						if($find){
							$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
							echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
						}
					}
				?>
				</select>    
		<?php
			}
		?>
        </td>
      </tr> 
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="divisionid" id="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34"/>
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
						if($ketemu){
							$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
							echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
						}
					} 
				?>
				</select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]['deptid'];?>" readonly="readonly" size="34"/>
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
						$ono=array_search($deptName,$ArrDept);
						if($ono){
							$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
							echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
							
						}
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
					<input type="text" name="titleid" id="titleid" value="<?php echo $arremp[$empid]['positionid'];?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
				  <select name="titleid" id="titleid">
					<option value="">*</option>
					<?php 
						$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
						$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$titleName=$data['titlename'];
							$ada=array_search($titleName,$ArrTitle);
							if($ada){
								$titles=$data['titleid'].','.$data['titlename'];
								$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
								echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
							}
						} 
					?>
					</select>
			<?php
				}
			?>
          </td>
      </tr>
      
        <tr>
          <td height="27"><strong>Type</strong></td>
          <td>
          <select class="textbox" name="loantype" id="loantype">
          <option value=""> *</option>
          <?php 
			  $sqlquery="SELECT DISTINCT(`loantype`) as `loantype` FROM `tbpayloanlsta`";
			  $Rquery=sql_query($sqlquery);
			  while($data=sql_fetch_array($Rquery)){ 
				  $ya=($data['loantype'] == $loantype)?"selected":"";
				  echo "<option value='".$data['loantype']."'  $ya> ".$data['loantype']."</option>";
			  }
		  ?>
          </select>
          </td>
        </tr>
         <tr>
          <td height="27"><strong>Interest Calculation Method</strong></td>
          <td>
          <select class="textbox" name="calc_type" id="calc_type">
          <option value=""> *</option>
          <?php 
		 	 $arrCalc=array(1=>"Flat","Efektif","Anuitas");
			  for($j=1;$j<=count($arrCalc);$j++){
				  $ya=($arrCalc[$j] == $calc_type)?"selected":"";
				  echo "<option value='".$arrCalc[$j]."'  $ya> ".$arrCalc[$j]."</option>";
			  }
		  ?>
          </select>
          </td>
        </tr>
        <tr>
        <td height="27"><strong>Periode</strong></td>
          <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'"> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
            <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker2').focus();" onMouseOver="this.style.cursor='pointer'"></td>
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
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>