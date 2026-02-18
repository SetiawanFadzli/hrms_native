<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";	
	include "function_file/function_setsearch.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	global $arrkodeleave; global $arrnamaleave;
	global $component;global $db; global $annualleave;global $maxcredit;global $leavecredit;
	global $nama; global $div; global $dept; global	$titleid;global $position;
	if ($_POST['preview']){	
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['name'];
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$titleid =  str_replace("*", "", $_POST['titleid']);	
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		
		$chkpresent=$_POST['chkpresent'];
		$chkabsent=$_POST['chkabsent'];
		$chknotworking=$_POST['chknotworking'];
		$chkleave=$_POST['chkleave'];
			
		$datepicker =$_POST['datepicker'];
		$datepicker2 =$_POST['datepicker2'];
		
		$startdate=$datepicker;
		$enddate=$datepicker2;
		
		
	//===========================================================================================================================		
		readleavetable(); //baca dulu status leave
		createTable();//create tabel
		
		$WHERE="";
		
		if(!empty($empid)) $WHERE=" `empid` = '$empid'";
		
		if(!empty($companyid)){
			if(!empty($WHERE)) $WHERE.=" AND ";
			$WHERE.=" `companyid` = '$companyid'";				
		}
		
		if(!empty($divisionid)){
			if(!empty($WHERE)) $WHERE.=" AND ";
			$WHERE.=" `divisionid` = '$divisionid'";				
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)) $WHERE.=" AND ";
			$WHERE.=" `deptid` = '$deptid'";				
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)) $WHERE.=" AND ";
			$WHERE.=" `titleid` = '$titleid'";				
		}
		
		if(!empty($WHERE)) $WHERE1.=" WHERE ".$WHERE;
	
		//simpan dimemory untuk usernya		
		$intcnt=0;
		$sqlR="SELECT * FROM `tbempinfa` ".$WHERE1;
		$RqueryR=sql_query($sqlR);
		while($data=sql_fetch_array($RqueryR)){ 						
			$annualleave=$data["annualleave"];
			$maxcredit=$data["maxcredits"];
			$leavecredit=$data["leavecredits"];
			$nama=$data["firstname"]." ".$data["midname"]." ".$data["lastname"];
			$div=$data["divisionid"];
			$dept=$data["deptid"];
			$titleid=$data["titleid"];
			$position=$data["positionid"];
			
			cekleave($data["empid"],$startdate,$enddate);
		}//end while
		
		setcookie("datefrleave", encrypt(date("d F Y", strtotime($datepicker))), time()+60*60*24*100, "/");
		setcookie("datetlleave", encrypt(date("d F Y", strtotime($datepicker2))), time()+60*60*24*100, "/");

		header("location:".$uri."?menu=rptamonthlyleaverpt.php");
		
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
	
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


	// Pendefinisian tgl
	$dtinc=(date("d") > $cut1)?0:1;
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl\
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
	
	//baca status leave
	$arrkodeleave=array();
	$arrnamaleave=array();
	$i=0;
	function readleavetable(){
		global $keico_username;
		global $arrkodeleave; 
		global $arrnamaleave;
		global $component;
		
		$str="SELECT * FROM `tbtleavea` order by leaveid ASC";
		$dr=sql_query($str);
		while($data=sql_fetch_array($dr)){
			$i++;
			$arrkodeleave[$i]=$data["leaveid"];	
			$arrnamaleave[$i]=$data["leavename"];	
			$component.=$data["leavename"]."^_^";
		}		
	}
	
	//baca tabel leave
	function cekleave($empid,$tglawal,$tglakhir){
		global $tbl;
		global $keico_username;
		global $arrkodeleave; 
		global $arrnamaleave;
		global $component;
		global $annualleave;global $maxcredit;global $leavecredit;
		global $nama; global $div; global $dept; global	$titleid;global $position;
	
		$str="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND (`datet` BETWEEN '$tglawal' 
			  AND '$tglakhir') AND `approved`='c'";		
		$dr=sql_query($str);		
		$drt=sql_fetch_array($dr);
		if ($drt){
			$str="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND (`datet` BETWEEN '$tglawal' 
				  AND '$tglakhir') AND `approved`='c'";	
			// echo $str."<br/><br/>";
			$dr=sql_query($str);			
			// echo "Component ->".$component."<br/>";
			while($data=sql_fetch_array($dr)){	
				if(!empty($component)){
					$components=@explode("^_^", $component);
					$count=count($components);
				}else{
					$count=0;	
				}
				
				//simpan ke tabelnya				
				$str1="SELECT * FROM `{$tbl}` WHERE `emp_id`='$empid' and `username`='$keico_username'";
				$dck1=sql_query($str1);
				$adadata=sql_fetch_array($dck1);
				if ($adadata){
					$query="update `" . $tbl . "` set ";
					for($i=1; $i < $count; $i++){			
						$a=explode(",",$data['leaveid']);
						if (strtolower($arrkodeleave[$i])==strtolower($a[0])){
							$jumlahlama=$adadata[$arrnamaleave[$i]];
							$query.="`$arrnamaleave[$i]`=$jumlahlama + $data[during]," ;
						}	
					}
					
					$query=substr($query,0,strlen($query) - 1) ." WHERE `emp_id`='$empid' AND `username`='$keico_username'";
					
				}else{
					$query="INSERT INTO `" . $tbl . "` (`username`, `emp_id`, `name`, `department`, `title`, `position`, 
							`annual_leave`, `max_credit`, `leave_credit`";

					for($i=1; $i < $count; $i++){			
						$thisFields=$arrnamaleave[$i];			
						$query.=", `$thisFields`";
					}
					$query.=") VALUES ('$keico_username', '$data[empid]', '$nama', '$dept', '$titleid', '$position', 
							'$annualleave', '$maxcredit', '$leavecredit',";
					
					for($i=1; $i < $count; $i++){							
						$a=explode(",", $data['leaveid']);
						if (strtolower($arrkodeleave[$i]) == strtolower($a[0])){
							echo $arrkodeleave[$i] ."==". $a[0]."<br/>";
							$query.="'$data[during]', ";
						}else{
							$query.="'', ";
						}
					}
					
					$query=substr($query, 0, strlen($query) - 2);
					$query.=")";
				}
				
				// echo $query."<br/>";
				
				
				sql_query($query);
			}
			// exit;
		}else{
			$query="INSERT INTO `".$db."` (`username`, `emp_id`, `name`, `department`, `title`, `position`, 
					`annual_leave`, `max_credit`, `leave_credit`) VALUES ('$keico_username', '$empid', 
					'$nama', '$dept', '$titleid', '$position', '$annualleave', '$maxcredit', '$leavecredit')";
			sql_query($query);
		}
	}
	
	function createTable(){
		global $arrkodeleave; global $arrnamaleave; global $keico_username; global $tbl; global $component;
		
		$tbl="rpt_leavetsa_".$keico_username;
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}
		
		if($num > 0){
			$query="DROP TABLE `{$tbl}`";
			sql_query($query);
		}
		
		$query="CREATE TABLE `{$tbl}` (`username` CHAR(255) NOT NULL, `Emp_id` CHAR(255) NOT NULL, 
			   `Name` CHAR(255) NOT NULL, `Department` CHAR(255) NOT NULL, `Title` CHAR(255) NOT NULL, 
			   `Position` CHAR(255) NOT NULL,`Annual_leave` CHAR(5) NOT NULL, `Max_credit` CHAR(5) NOT NULL, 
			   `leave_credit` CHAR(5) NOT NULL";
		
		if(!empty($component)){
			$components=@explode("^_^", $component);
			$count=count($components);
		}else{
			$count=0;	
		}
		
		for($i=1; $i < $count; $i++){			
			$thisFields=$arrnamaleave[$i];			
			$query.=", `$thisFields` CHAR(255) NOT NULL";
		}
		
		$query.=")";
		
		sql_query($query);
	}
	
?>
<html>
<head>
<title>Attendance -> Monthly Leave Report</title>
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
<p class="title_top_content">Monthly Leave Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptamonthlyleavetsa.php" name="frmTAS">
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
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
        <td></td>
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
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptmonthlyleavetsa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>
