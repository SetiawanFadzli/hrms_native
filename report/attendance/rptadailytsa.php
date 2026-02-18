<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	if ($_POST['preview']){
		sql_query("REPAIR TABLE `tbarawdata`");
		$start=microtime(true);
		
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['name'];
		$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
		
		$posting=$_POST['posting'];
		$chkpresent=$_POST['chkpresent'];
		$chkabsent=$_POST['chkabsent'];
		$chknotworking=$_POST['chknotworking'];
		$chkleave=$_POST['chkleave'];
			
		if(($_POST['datepicker']=="")&&($_POST['datepicker2']=="")){
			$datepicker=getMyCookies("datepicker");
			$datepicker2=getMyCookies("datepicker2");
		}else{
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			setMyCookies("datepicker",$datepicker);
			setMyCookies("datepicker2",$datepicker2);
		}
		
		$startdate=$datepicker;
		$enddate=$datepicker2;
		
		if($_POST["rollback"] == "on" ){			
			$id=$empid;
			$dept=$deptid;
			$title=$titleid;
			$company=$companyid;
			$division=$divisionid;
			
			ExecuteData("daily");	
			// exit;
			$empid=$id;
			$deptid=$dept;
			$titleid=$title;
			$companyid=$company;
			$divisionid=$division;
		} else {
			insertData();
		}
			
		$end=microtime(true);
		$time=$end - $start;
		// exit;
		echo "<script>window.location='$uri?menu=rptadailytsarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&rollback=0';</script>";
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
	$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";
	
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
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
	function insertData(){
		global $keico_username; global $datepicker; global $datepicker2; global $empid;	
				
		$sqlR="DELETE from `rpt_dailytsa` WHERE `username`='$keico_username'";
		sql_query($sqlR);
		
	
		$histdaily=array();
		$histmonthly=array();
		
		$dt1=$datepicker; // Tanggal mulai proses
		$dt2=$datepicker2; // Tanggal akhir proses  
		
		list($a1, $b1, $c1)=explode("-", $dt1);
		list($a2, $b2, $c2)=explode("-", $dt2);
		
		$loop=$a2 - $a1 + 1; // Parameter pengulangan 
		$d_start=$c1; // Parameter hari awal proses
		$m_start=$b1; // Parameter bulan awal proses
		$d_end=$c2; // Parameter hari akhir proses
		$m_end=$b2; // Parameter bulan akhir proses
		
		$query="";
		for($i=1; $i <= $loop; $i++){
			$year=($i - 1) + $a1;
			
			if($i == $loop && $i == 1){
				$date1=$year . "-" . $m_start . "-" . $d_start;
				$date2=$year . "-" . $m_end . "-" . $d_end;
			} else {
				if($i == 1){
					// Penentuan tanggal penyaringan data awal
					$date1=$year . "-" . $m_start . "-" . $d_start;
					$date2=$year . "-12-31";
				} else if($i == $loop){
					// Penentuan tanggal penyaringan data akhir
					$date1=$year . "-01-01";
					$date2=$year . "-" . $m_end . "-" . $d_end;
				} else {
					$date1=$year . "-01-01";
					// Penentuan tanggal penyaringan data pertengahan
					$date2=$year . "-12-31";
				}
			}
			
			// Nama table yang ingin di view
			$tbl="dailytsa_" . $year;
			
			// Periksa keberadaan table pada database history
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
			
			sql_free_result($sql);	
			if($num > 0){
				// Memasukan script kedalam memory	
				if($query != "") $query.=" UNION ";
				
				$query.="SELECT '$keico_username' AS `username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`   
				,`timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour` 
				,`splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out` 
				,`day`, `temp5`, `descr` FROM `{$tbl}` WHERE `datem` BETWEEN '$date1' AND '$date2'";
				
				// Update flags history daily
				$script="UPDATE `{$tbl}` SET `flags` = '1' WHERE `datem` BETWEEN '$date1' AND '$date2'";
				$sql=sql_query($script);
				if(sql_error($return)) echo sql_error($return)."<br />";
			}
		}
				
		/*$query="SELECT '$keico_username' AS `username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, 
		  		`late`, `totalworking`, `projectid`, `normalhour`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, 
				`overtime`, `day`, `descr`, `temp5`, `splin`, 
				`splout`, `datem_out` FROM (" . $query . ") tbl_hist";*/
		
		$sql="INSERT INTO `rpt_dailytsa` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`   
				,`timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour` 
				,`splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out` 
				,`day`, `temp5`, `descr`) {$query}";
		
		$return=sql_query($sql);
			
		//if(sql_error($return)) echo sql_error($return)."<br />";
	}
?>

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
		wait.display="block";
		wait.top="75px";
		wait.background="#FFF";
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
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Daily Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptadailytsa.php" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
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
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input name="chkpresent" type="checkbox" id="chkpresent" checked>&nbsp; Present
                </td>
                <td>
                    <input name="chknotworking" type="checkbox" id="chknotworking" checked>&nbsp; Not working(Off)
                </td>
              </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input name="chkabsent" type="checkbox" id="chkabsent" checked>&nbsp; Absent
                </td>
                <td>
                    <input name="chkleave" type="checkbox" id="chkleave" checked>&nbsp; Leave
                </td>
              </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input type="checkbox" name="rollback" id="rollback" checked="checked"  />&nbsp; Rollback Process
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
        <td class="asADS">
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');" />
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
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptadailytsa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
