<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	getSystem();
	
	$empid=str_replace("*","",$_POST["empid"]);
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$datepicker=$_POST['datepicker'];			
		$datepicker2=$_POST['datepicker2'];
		$page=1;
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$datepicker=getMyCookies("datepickerpay");
		$datepicker2=getMyCookies("datepickerpay2");
	}
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if ($_GET['action']=="change"){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		
		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("datepickerpay", $datepicker);
		setMyCookies("datepickerpay2", $datepicker2);
	}
		
	if($_POST["view"]){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		
		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("datepickerpay", $datepicker);
		setMyCookies("datepickerpay2", $datepicker2);
		
		header("location:".$uri."?menu=rptpayrejectarpt.php");
	}else if($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$datepicker="";$datepicker2="";
		
		clearMyCookies("empidpay");
		clearMyCookies("deptidpay");
		clearMyCookies("titleicpay");
		clearMyCookies("datepickerpay");
		clearMyCookies("datepickerpay2");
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
	
	if(empty($empid)){$empid="*";$name="*";} 
	
  	// Pendefinisian tgl
	$dtinc=(date("d") > $cut1)?0:1;

	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl
	
		//echo "tes".$companyids;exit;
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reimburse -> Reimburse Rejection Report</title>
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
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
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
<p class="title_top_content">Reimbursement Rejection Report</p>
<form name="frmPayroll" method="post" action="<?php echo $uri; ?>?menu=rptpayrejecta.php&action=change" runat="server">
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
				<input type="text" id="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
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
					<input type="text" name="titleid" id="titleid" value="<?php echo $arremp[$empid]["positionid"];?>" readonly="readonly" size="34"/>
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
        <td height="27"><strong>Date</strong></td>
        <td>
        <input name="datepicker" type="text" id="datepicker" onFocus="this.select();" value="<?php echo $datepicker;?>"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> 
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="datepicker2" type="text" id="datepicker2" onFocus="this.select();" value="<?php echo $datepicker2;?>"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2')" />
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