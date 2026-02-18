<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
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
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
	}else{	
		$divisionid=getMyCookies("divisionidpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$from_month=getMyCookies("monthpay");
		$from_years=getMyCookies("yearspay");
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if($_POST["view"] || $_POST["download"]){
		$empid=str_replace("*","",($_POST['empid']));
		$divisionid=str_replace("*","",($_POST['divisionid']));
		$deptid=str_replace("*","",($_POST['deptid']));
		$titleid=str_replace("*","",($_POST['titleid']));	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];	
		
		setMyCookies("empidpay", $empid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("monthpay", $from_month);
		setMyCookies("yearspay", $from_years);
				
		if($_POST["view"]) header("location:".$uri."?menu=rptpayjamsostekarpt.php");				
		if($_POST["download"]) header("location:".$uri."?menu=rptpayjamsostekarpt.php&download=yes");
		//if($_POST["download2"]) header("location:".$uri."?menu=rptpayjamsostekarpt_excell.php");
		
		exit;
	}else if($_POST["clear"]){
		$empid="*"; $name="*"; $divisionid=""; $deptid=""; $titleid=""; $from_month=date("m"); $from_years=date("Y");
		
		clearMyCookies("empidpay");
		clearMyCookies("divisionidpay");
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("date_astekpay");
		clearMyCookies("monthpay");
		clearMyCookies("yearspay");
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	if($from_month==0){$from_month=date("m")+0;}
	if($from_years==0){$from_years=date("Y");}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Jamsostek</title>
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
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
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
<p class="title_top_content">Jamsostek Report</p>
<form name="frmPayroll" runat="server" method="post" action="<?php echo $uri; ?>?menu=rptpayjamsosteka.php&action=change">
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
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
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
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
		  <?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		  ?>
				<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
			<?php
			}else{
			?>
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
          <select class="textbox" name="from_month">
          <?php
			for($i=1;$i<=12;$i++){
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
                echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		  ?>
          </select class="textbox">
          <select class="textbox" name="from_years">
          <?php
			for($i=1995;$i<=date("Y");$i++){
				if($i==$from_years){$ya="selected";}else{$ya="";}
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
          <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
          <input type="submit" name="download" id="download" value="Download Excel"  class="button_delete" />
          <!--<input type="submit" name="download2" id="download2" value="Download Detail Excels"  class="button_delete" />-->
          <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpayjamsosteka.php';" />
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