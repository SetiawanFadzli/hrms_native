<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$tarremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['empid']);
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$page=1;
	}else if($_GET['action']=="change"){
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];		
	}else{	
		$divisionid=getMyCookies("divisionidpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$from_month=getMyCookies("monthpay");
		$from_years=getMyCookies("yearpay");
		$datepicker=getMyCookies("datefrpay");
		$datepicker2=getMyCookies("datetlpay");
		
		$from_month=substr($datepicker2, 5, 2);
		$from_years=substr($datepicker2, 0, 4);
		
		clearCookies();
	}
	if(strtolower($keico_username)=="everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
	if ($_POST["view"]){
		$empid=str_replace("*", "", $_POST["empid"]);
		$companyid=str_replace("*", "", $_POST["companyid"]);
		$divisionid=str_replace("*", "", $_POST["divisionid"]);
		$deptid=str_replace("*", "", $_POST["deptid"]);
		$titleid=str_replace("*", "", $_POST["titleid"]);
		$from_month=sprintf("%02d", $_POST['from_month']);			
		$from_years=$_POST['from_years'];
		
		$datepicker=date("Y-m-d",mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		$datepicker2=date("Y-m-d",mktime(0, 0, 0, $from_month, $cut2, $from_years));
		
		$periode=$from_years . "-" . $from_month;
		
		setCookies("monthpay", $from_month);
		setCookies("yearpay", $from_years);	
		setCookies("divisionidpay", $divisionid);		
		setCookies("deptidpay", $deptid);
		setCookies("titleidpay", $titleid);
		setCookies("periodepay", $periode);
		
		$LVL=array();
		$query="SELECT * FROM `tbpayleveltrka`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			for($i = 1; $i <= 50; $i++){
				if($r["desc" . $i] != ""){
					$LVL[$r["leveltrk"]]["component"][$i]=strtolower($r["desc" . $i]);
					$LVL[$r["leveltrk"]]["allowance"][$i]=strtolower(substr($r["starr"], $i, 1));
				}
			}
		}
		
		$query="DELETE FROM `tbpaypph21` WHERE `periode`='$periode'";
		$mysql=sql_query($query);
		
		$templateQuery="INSERT INTO `tbpaypph21` (`periode`, `empid`, `name`, `titleid`, `npwp`, `gender`, `status_work`, 
						`status_tax`, `salary`, `bonus`, `thr`, `allowance`, `jamsostek`, `pph21`) VALUES ";
		
		$WHERE="";
		
		if(!empty($empid)) $WHERE.=" AND a.`empid`='$empid'";				
		if(!empty($companyid)) $WHERE.=" AND  a.`companyid`='$companyid'";		
		if(!empty($divisionid)) $WHERE.=" AND  a.`divisionid`='$divisionid'";		
		if(!empty($deptid)) $WHERE.=" AND  a.`deptid`='$deptid'";		
		if(!empty($titleid)) $WHERE.=" AND  a.`titleid`='$titleid'";
		
		$query="SELECT b.`empid`, b.`name`, b.`titleid`, b.`leveltrk`, a.`taxid`, c.`genderid`, a.`empstsid`, a.`maritalcid`";
		
		for($i=1; $i <= 35; $i++){
			$query.=", b.`desc" . $i . "`, b.`amount" . $i . "`";
		}
		
		$n=0;
		$query.=", b.`datetl`, b.`pph21paid` FROM `tbempinfa` a INNER JOIN `tbpayprocessa` b ON a.`empid`=b.`empid` LEFT JOIN 
				`tbemppersinfa` c ON a.`empid`=c.`empid` WHERE b.`processpay`='sly' AND b.`datefr`='$datepicker' AND b.`datetl`
				='$datepicker2'". $WHERE;
		
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql)){
			$id=$r["empid"];
			$fullname=mysql_escape_string($r["name"]);
			$npwp=$r["taxid"];
			
			list($a, $b)=explode(",", $r["titleid"]);
			$position=$b;
			
			list($a, $b)=explode(",", strtolower($r["genderid"]));
			if($b == "male") $gender="L"; else $gender="P";
			
			list($a, $b)=explode(",", strtolower($r["empstsid"]));
			if($b == "contract") $work="Kontrak";
			if($b == "permanent") $work="Tetap";
			if($b == "not active") $work="Tidak Aktif";
			
			$QUERY="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='".$r["empid"]."' ORDER BY `datet` DESC";
			$MYSQL=sql_query($QUERY);
			while($ROW=sql_fetch_array($MYSQL)){
				if($ROW["datet"] <= $r["datetl"]){
					$r["maritalcid"]=$ROW["maritalcid"];
					break;
				}
			}
			
			list($a, $b)=explode(",", $r["maritalcid"]);
			$marital=$b;
			
			$jht=0; $salary=0; $bonus=0; $thr=0; $pph=0; $allowance=0;
			
			$query="SELECT * FROM `tbpayprocessa` WHERE (`processpay`='bns' OR `processpay`='thr') AND `datefr`='$datepicker' 
					AND `datetl`='$datepicker2'";
			$exec=sql_query($query);
			while($row=sql_fetch_array($exec)){
				for($i=1; $i <= 35; $i++){
					if($com == "bonus") $bonus+=decrypt($r["amount" . $i]);
					if($com == "thr") $thr+=decrypt($r["amount" . $i]);
				}
			}
			
			for($i=1; $i <= 50; $i++){
				$com=strtolower($r["desc" . $i]);
				if($com == "salary" || $com == "gaji" || $com == "basic salary" ||
				   $com == "base salary" || $com == "upah" || $com == "fee" || $com == "upah pokok") 
				   	$salary=decrypt($r["amount" . $i]);
				   
				if($com == "bonus" || $com == "tunjangan cuti tahunan" || 
				   $com == "tunjangan cuti besar" || $com == "upah 13") 
					$bonus+=decrypt($r["amount" . $i]);
					
				if($com == "thr") 
					$thr+=decrypt($r["amount" . $i]);
					
				if($com == "jkk, jk") 
					$jht+=decrypt($r["amount" . $i]);
				
				if($com == "tunjangan tetap")
					$allowance+=decrypt($r["amount" . $i]);
				
				//if($com == "pph21") $pph=decrypt($r["amount" . $i]);
			}
			
			$salary=encrypt($salary);
			$bonus=encrypt($bonus);
			$thr=encrypt($thr);
			$jht=encrypt($jht);
			$allowance=encrypt($allowance);
			$pph=$r["pph21paid"];
			//$pph=encrypt($pph);
			
			$out="('$periode', '$id', '$fullname', '$position', '$npwp', '$gender', '$work', '$marital', '$salary', 
				  '$bonus', '$thr', '$allowance', '$jht', '$pph')";
			
			$INSERT=$templateQuery . $out;
			$mysql=sql_query($INSERT);
		}
		
		echo "<script>window.location='$uri?menu=rptpaypph21detailarpt.php&periode=$periode';</script>";
		exit;
	}
	
	if(empty($empid)){ $empid="*"; $name="*"; } 
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	
	function clearCookies(){
		clearMyCookies("monthpay");
		clearMyCookies("yearpay");	
		clearMyCookies("divisionidpay");		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("periodepay");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)) $companyid=$companyids;
	
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -&gt; PPH21 Report Detail</title>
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
<p class="title_top_content">PPH21 Detail Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaypph21detaila.php&action=change" runat="server" method="post">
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
				<input type="text" name="divisionid" id="divisionid" value="<?php echo $tarremp[$empid]['divisionid'];?>" readonly="readonly" size="34"/>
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
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" name="deptid" id="deptid" value="<?php echo $tarremp[$empid]['deptid'];?>" readonly="readonly=" size="34"/>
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
					<input type="text" name="titleid" id="titleid" value="<?php echo $tarremp[$empid]['positionid'];?>" readonly="readonly" size="34"/>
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
        <td height="27" scope="row"><strong>Month</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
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