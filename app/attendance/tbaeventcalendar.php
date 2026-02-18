<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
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
	
	
	if ($_POST['preview']){
			$queryC="";
			for($cuti = 1; $cuti<=$_POST['id'];$cuti++){
				if($_POST['chk'.$cuti] <> ""){
					$queryC.= "`leaveid` = '".$_POST['chk'.$cuti]."'";
				}
				//echo "chk".$cuti."==> ".$_POST['chk'.$cuti]."<br> ";
			}
//			exit;
		$queryCuti = str_replace("'`", "' or `", $queryC);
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
		$from_month=$_POST['month'];
		$from_years=$_POST['years'];
		$where="";
		if($empid<>"*" || $empid<>"" and $companyid <> ""){
			if($empid=="*" || $empid==""){
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`deptid` ='".$deptid."'";	
				}
				if(!empty($titleid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`titleid` ='".$titleid."'";	
				}
			}else{
				if(!empty($empid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`empid` ='".$empid."'";	
				}						
			}
		}

		if(!empty($where))$where=" where ".$where;		
		if(!empty($where)){$ket=" and `tbaleavea`.`datet` BETWEEN '2014-08-01' and '2014-08-31'";}else{$ket=" where and `datet` BETWEEN 
		'2014-08-01' and '2014-08-31'";}
		
					
					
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
	//echo $query."<br>";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
	//echo ";kesini 2->".$name;
	if(strtolower($keico_username)=="everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `tbempinfa`.`empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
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
<p class="title_top_content">Event Calendar</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaeventcalendar.php" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report
          </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="134" height="27"><strong>Employee ID</strong></td>
        <td width="702">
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
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" style="display:none">&nbsp; 
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
          <?php 
		  	echo $companyids;
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$query="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$query="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($query);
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
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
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
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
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
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Title</strong></td>
        <td>
        <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `division`='$divisionid' and `companyid`='$companyid' ";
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
        <td height="27"><strong>Month</strong></td>
        <td><select class="textbox" name="month" id="month">
          <?php
			for($i=1;$i<=12;$i++){
				if (empty($from_month)){$from_month=date("m")+0;}
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
				echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		?>
        </select class="textbox">
          <select class="textbox" name="years" id="years">
            <?php
			for($i=1995;$i<=date("Y");$i++){
				if (empty($from_years)){$from_years=date("Y");}
				if($i==$from_years){$ya="selected";}else{$ya="";}
				echo "<option value=\"$i\" $ya> $i</option>";
			}
	  	?>
          </select class="textbox"></td>
      </tr>
      <tr>
        <td height="27"><a style="text-decoration:none;" id="show" href="javascript:void()" onClick="document.getElementById('Legend').style.display = 'inherit';document.getElementById('show').style.display = 'none';document.getElementById('hide').style.display = 'inherit'"><strong>++ Show Legend</strong></a><a style="display:none;text-decoration:none;" id="hide" href="javascript:void()" onClick="document.getElementById('Legend').style.display = 'none';document.getElementById('show').style.display = 'inherit';document.getElementById('hide').style.display = 'none'"><strong>-- Hide Legend</strong></a></td>
        <td>
        <div id="Legend" style="display:none;">
        	<table>
            	<tr>
               	  <td>
				<?php 
				$id=0;
                $sqlLeave="SELECT * FROM `tbtleavea` Order by leavename asc";
                $RqueryL=sql_query($sqlLeave);
                while($dataL=sql_fetch_array($RqueryL)){ 
					$id++;
					$leave[$id]=$dataL['leaveid'].",".$dataL['leavename'];
					?>
                        <input name="chk<?php echo $id?>" type="checkbox" id="chk<?php echo $id?>" value="<?php echo $leave[$id];?>" checked <?php echo $checked; ?>>
                        <?php echo $leave[$id];?>&nbsp;&nbsp;&nbsp;&nbsp;
				<?php
                } 
                ?>						
                  </td>
                </tr>
            </table>
            <input type="hidden" value="<?php echo $id;?>" name="id">
        </div>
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
        <input type="submit" name="preview" id="preview" class="button_add" value="Preview" onClick="return cekDate('datepicker', 'datepicker2');" />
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
<form name="frmsearch" action="<?php echo $uri; ?>?menu=tbaeventcalendar.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<?php
	$css = "style=\"font-weight:bold; color:#FFF; padding-left:2px;\"";
	if($_POST['preview']){
?>
<table width="130%" border="0" cellpadding="1" cellspacing="1" style="border:1px solid #42A0FF; background:#F8F8F8">
      <tr>
        <td width="98" bgcolor="#116B8D" height="37" <?php echo $css;?>>Employee ID</td>
        <td width="174" bgcolor="#116B8D" <?php echo $css;?> >Name</td>
        <td width="130" bgcolor="#116B8D" <?php echo $css;?> >Division</td>
        <td width="161" bgcolor="#116B8D" <?php echo $css;?> >Department</td>
		<?php
			$numDate = cal_days_in_month(CAL_GREGORIAN, $_POST['month'], $_POST['years']);
			for($nom=1;$nom<=$numDate;$nom++){
				$hari = date("D", mktime(0,0,0, $_POST['month'], $nom, $_POST['years']));
				
				$strSql = "SELECT * FROM `tbtholidaya` where `holidaydate` = '".$_POST['years']."-".$_POST['month']."-"
				.$nom."'";
				$QryCek = sql_query($strSql);
				$numCek = sql_num_rows($QryCek);
				if($QryCek <> 0){
					while($dataHol = sql_fetch_array($QryCek)){
						$descr = $dataHol['descr'];
					}	
						if(strtolower($hari)=="sat" and $numCek == "" || $numCek == " "){
							$bcolor = "bgcolor=\"#006400\"";
							$judul = "title=\"Saturday\"";
						}elseif(strtolower($hari)=="sun" and $numCek == "" || $numCek == " "){
							$bcolor = "bgcolor=\"#A80000\"";
							$judul = "title=\"Sunday\"";
						}elseif($numCek <> "" || $numCek <> " "){
							$bcolor = "bgcolor=\"#FF3300\"";
							$judul = "title=\"$descr\"";
						}else{
							$bcolor = "bgcolor=\"#0099FF\"";
							$judul = "title=\"\"";
						}					
				}
				echo "<td align=\"center\" width=\"40\" $bcolor style=\"font-weight:bold; color:#FFF;\" $judul>$nom</td>";
			}
		?>
      </tr>
		<?php
        if($_POST['preview']){
        $nom=0;
		$a=0;
        $sqlEmp2 = "SELECT distinct(`tbaleavea`.`empid`) FROM `tbempinfa` INNER JOIN `tbaleavea` ON 
					`tbaleavea`.`empid` = `tbempinfa`.`empid` ".$where.$ket."";
        $qryEmp2 = sql_query($sqlEmp2);
        while($dataEmp2 = sql_fetch_array($qryEmp2)){
			$sqlEmp = "SELECT * FROM `tbempinfa` where `empid` = '".$dataEmp2['empid']."'";
			$qryEmp = sql_query($sqlEmp);
			while($dataEmp = sql_fetch_array($qryEmp)){			
				$a++;
				$name=$dataEmp['firstname'];
				$name.=(!empty($dataEmp['midname']))?" ".$dataEmp['midname']:"";
				$name.=(!empty($dataEmp['lastname']))?" ".$dataEmp['lastname']:"";
				if($dataEmp['divisionid']<>"all branch"){
					$divi = explode(",", $dataEmp['divisionid']);
					$divisi = $divi[1];
				}else{
					$divisi = $dataEmp['divisionid'];
				}			
				if($dataEmp['deptid']<>"all branch"){
					$dept = explode(",", $dataEmp['deptid']);
					$depart = $dept[1];
				}else{
					$depart = $dataEmp['deptid'];
				}
				if($a % 2){
					$bg=" style=\"color:#000\"";
				}else{
					$bg="bgcolor=\"#CFE9FC\" style=\"color:#000\"";
				}
			?>        
			  <tr <?php echo $bg;?>>
				<td height="27"><?php echo $dataEmp['empid'];?></td>
				<td><?php echo $name;?></td>
				<td><?php echo $divisi;?></td>
				<td><?php echo $depart;?></td>
				<?php
					for($nom=1;$nom<=$numDate;$nom++){
						$sqlLeave = "SELECT * FROM `tbaleavea` WHERE empid = '".$dataEmp['empid']."' and `datet` = 
						'".$_POST['years']."-".$_POST['month']."-".$nom."' and (".$queryCuti.")";
						$qryLeave = sql_query($sqlLeave);
						if(sql_num_rows($qryLeave)<>""){
							while($dataLeave = sql_fetch_array($qryLeave)){
								$nCuti = explode(",",$dataLeave['leaveid']);
								$namaCuti = $nCuti ;
								//$startCuti = substr($dataLeave['datet'],8,2);
								if($dataLeave['during']<>1){
									$during = $dataLeave['during'] + $nom - 1;
								}
								$lv = explode(",",$dataLeave['leaveid']);
								if($dataLeave['during']<>1){
									for($jumHari=$nom;$jumHari<=$during;$jumHari++){
										//echo $jumHari."==>".$lv[0]."<br>";
										echo "<td align=\"center\" width=\"30\" style=\"color:#0033FF; font-weight:bold;\" 
										title=\"$namaCuti[1]\">$lv[0]</td>";	
										//echo $nom."==>".$lv[0]."<br>";						
									}
									echo "<td align=\"center\" width=\"35\">-</td>";
									$nom=$jumHari;									
								}else{
									//echo $jumHari."==>".$lv[0]."<br>";
									echo "<td align=\"center\" width=\"30\" style=\"color:#0033FF;font-weight:bold;\" 
									title=\"$namaCuti[1]\">$lv[0]</td>";
								}
								//echo $nom."==>".$lv[0]."<br>";
							}						
						}else{
							echo "<td align=\"center\" width=\"35\">-</td>";							
						}
					}
					?>            
			  </tr>
			<?php
				}
			}
        }
        ?>

</table>
<?php
	}
?>
    <p>&nbsp;</p>
</body>
