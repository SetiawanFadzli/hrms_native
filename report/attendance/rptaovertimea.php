<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();	
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	
	if ($_GET['select']=='selectempid') {
		$empid = $_GET['empid'];
		$firstname=$_GET['firstname'];
		$midname=$_GET['midname'];
		$lastname=$_GET['lastname'];
		$name=$firstname;
		$name.=(!empty($midname))?" ".$midname:"";
		$name.=(!empty($lastname))?" ".$lastname:"";
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$deptid = $_POST['deptid'];
		$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$page=1;
	}else if ($_GET['action']=='selectuser'){	
		$empid = $_GET['empid'];	
		$midname=$_GET['midname'];
		$firstname=$_GET['firstname'];
		$lastname=$_GET['lastname'];
		
		$name=$firstname;
		$name.=(!empty($midname))?" ".$midname:"";
		$name.=(!empty($lastname))?" ".$lastname:"";
	}else if ($_POST['preview'] || $_GET['action']=='change'){
		$empid=$_GET["empid"];	
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$deptid = $_POST['deptid'];
		$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	

		if($_POST['preview']){
			$empid = str_replace("*", "", $_POST['empid']);
			$firstname = $_POST['firstname'];
			$deptid =  str_replace("*", "", $_POST['deptid']);
			$titleid =  str_replace("*", "", $_POST['titleid']);	
			$companyid =  str_replace("*", "", $_POST['companyid']);
			$divisionid =  str_replace("*", "", $_POST['divisionid']);	
				
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			
			if($_POST["rollback"] == "on" ){			
				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				
				ExecuteData("daily");
				
				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
			}
			
			$query="DELETE FROM `rptaovertimea` where `username`='$keico_username'";
			sql_query($query);
			
			$SELECT="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`companyid`, b.`deptid`, 
					b.`titleid` FROM `tbamonthlytsa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid`";
			
			$WHERE="WHERE (a.`overtime`<>'' AND a.`overtime`<>'0') AND a.`datem` BETWEEN '$datepicker' 
					AND '$datepicker2' AND a.`username`='$keico_username'";
			
			if(!empty($empid)) $WHERE.=" AND b.`empid`='$empid'";
			if(!empty($companyid)) $WHERE.=" AND b.`companyid`='$companyid'";
			if(!empty($divisionid)) $WHERE.=" AND b.`divisionid`='$divisionid'";
			if(!empty($deptid)) $WHERE.=" AND b.`deptid`='$deptid'";
			if(!empty($titleid)) $WHERE.=" AND b.`titleid`='$titleid'";			
			
			$QUERY=$SELECT." ".$WHERE;		
			// echo $QUERY."<br/>";
			// exit;
			$mysql=sql_query($QUERY);
			while($row=sql_fetch_array($mysql)){
				//echo "ada";exit;
				$empid=$row["empid"];
				$name=$row["firstname"];
				$name.=(!empty($row["midname"]))?" ".$row["midname"]:"";
				$name.=(!empty($row["lastname"]))?" ".$row["lastname"]:"";
				$companys=@explode(",", $row["companyid"]);
				$depts=@explode(",", $row["deptid"]);
				$titles=@explode(",", $row["titleid"]);
				$shiftid=$row["shiftid"];
				$company=$companys[1];
				$dept=$depts[1];
				$title=$titles[1];
				$date=$row["datem"];
				$overtimes=@explode(".", $row["overtime"]);
				
				$s="SELECT * FROM `rpt_dailytsa` WHERE `username`='$keico_username' AND `empid`='$empid' AND 
					`datem`='$date'";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				
				$ov1=$d['hour_ot1'];
				$ov2=$d['hour_ot2'];
				$ov3=$d['hour_ot3'];
				$ov4=$d['hour_ot4'];
				
				if(!empty($overtimes[0])){
					$overtime1=(strlen($overtimes[0])==1)?"0".$overtimes[0]:$overtimes[0];
				}else{
					$overtime1="00";
				}
				
				if(!empty($overtimes[1])){
					$overtimes[1]=$overtimes[1] * (0.1) * 60;
					$overtime2=(strlen($overtimes[1])==1)?$overtimes[1]."0":$overtimes[1];
				}else{
					$overtime2="00";
				}
				
				$overtime=$overtime1.":".$overtime2;
				
				$INSERT="INSERT INTO `rptaovertimea` (`empid`, `name`, `companyid`, `deptid`, `titleid`, `datet`, 
						`shiftid`, `overtime`, `username`, `OV1`, `OV2`, `OV3`, `OV4`) VALUES ('$empid', '$name', 
						'$company', '$dept', '$title', '$date', '$shiftid', '$overtime', '$keico_username', '$ov1', 
						'$ov2', '$ov3', '$ov4')";					
				// echo "145 =>".$INSERT."<br/>";
				// exit;
				sql_query($INSERT);
			}
			
			setcookie("datefrot", encrypt(date("d F Y", strtotime($datepicker))), time()+ 86400 * 100, "/");
			setcookie("datetlot", encrypt(date("d F Y", strtotime($datepicker2))), time()+ 86400 * 100, "/");
			
			header("location:".$uri."?menu=rptaovertimearpt.php");
		}
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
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
	
	if(empty($empid) || $empid=="*"){$empid="*";$name="*";} 
	
	// Pendefinisian tgl
	$dtinc=(date("d") > "21")?0:1;

	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Attendance -> Overtime Details Report</title>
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
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Overtime Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptaovertimea.php&action=change" name="frmTAS">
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
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
			<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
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
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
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
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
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
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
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
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="titleid" id="titleid" value="<?php echo $titleid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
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
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input type="checkbox" name="rollback" id="rollback"  />&nbsp; Rollback Process
                </td>
                <td>
                    
                </td>
              </tr>
            </table>        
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
        <td class="asADS"><input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptaovertimea.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>
