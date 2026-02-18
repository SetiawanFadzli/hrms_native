<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
	//buat dapetin company
	// $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$yuid=getMyCookies("keico_empid");
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	if($_POST["view"] || $_GET['action']=='change'){
		$empid=str_replace("*", "", $_POST["empid"]);
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$jenis = $_POST['jenis'];
		$status = $_POST['status'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];
		
		/*setMyCookies("empidemp", $empid);
		setMyCookies("companyidemp", $companyid);
		setMyCookies("divisionidemp", $divisionid);
		setMyCookies("deptidemp", $deptid);
		setMyCookies("titleidemp", $titleid);
		setMyCookies("positionidemp", $positionid);*/
		
		if(!empty($empid)){
			if(!empty($WHERE)){
				$WHERE=" and `tbempinfa`.`empid` = '$empid'";
			}else{
				$WHERE="`tbempinfa`.`empid` = '$empid'";
			}
			
		}
		if(!empty($companyids)){
			$companyid = $companyids;
		}		
		
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" and `companyid` = '$companyid'";
			}else{
				$WHERE.=" `companyid` = '$companyid'";
			}
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" and `deptid` = '$deptid'";
			}else{
				$WHERE.=" `deptid` = '$deptid'";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and `titleid` = '$titleid'";
			}else{
				$WHERE.=" `titleid` = '$titleid'";
			}
		}
		
		if(!empty($positionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `positionid` = '$positionid'";
			}else{
				$WHERE.=" `positionid` = '$positionid'";
			}
		}

		if($status == "approved"){
			$statusnya = "c";
		}elseif($status == "pending"){
			$statusnya = "";
		}elseif($status == "reject"){
			$statusnya = "u";
		}
		if(!empty($status)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempresret`.`approved` = '$statusnya'";
			}else{
				$WHERE.=" `tbempresret`.`approved` = '$statusnya'";
			}
		}	
		if(!empty($jenis)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempresret`.`type` = '$jenis'";
			}else{
				$WHERE.=" `tbempresret`.`type` = '$jenis'";
			}
		}		
		if(!empty($datet) && !empty($datet2) && $use == "on"){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempresret`.`date` BETWEEN  '".$datet."' AND '".$datet2."'";
			}else{
				$WHERE.=" `tbempresret`.`date` BETWEEN '".$datet."' AND '".$datet2."'";
			}
		}			

		if($_POST['view']){
			setMyCookies("queryemp", $WHERE);
		
			header("location:".$uri."?menu=rptempresretrpt.php");
			exit;
		}			
		
	}/*else{
		$empid=getMyCookies("empidemp");
		$companyid=getMyCookies("companyidemp");
		$divisionid=getMyCookies("divisionidemp");
		$deptid=getMyCookies("deptidemp");
		$titleid=getMyCookies("titleidemp");
		$positionid=getMyCookies("positionidemp");
		ClearMyCookies("empidemp");
	}*/
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$empid=$_POST["empid"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$status = $_POST['status'];
		$jenis = $_POST['jenis'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];
				
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$status = $_POST['status'];
		$jenis = $_POST['jenis'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];
				
		$page=1;
	}
	
	clearMyCookies("queryemp");
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	
	if(empty($datet2)):
		$dt1=date("Y-m");
		$datet2=$dt1 . "-" . date("t", strtotime($dt1));
	endif;
	
	if(empty($datet)):		
		$datet=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, 1, date("Y")));
	endif;		
?>
<html>
<head>
<title>Employee -> Education Report</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet21" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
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
<p class="title_top_content">Resign / Retired Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptempresret.php&action=change" runat="server" name="frmEMP">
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
        <td width="154" height="27"><strong>Employee ID</strong></td>
        <td width="682">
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
				<select name="companyid" id="companyid" onChange="frmEMP.submit();">
				  <?php 
					echo $companyids;
					$comp= explode(",",$companyids);
					$i=0;
					
					if (!empty($companyids)){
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
        <td height="27"><strong>Division </strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="divisionid" id="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34" />
		<?php
			}else{
		?>
				<select name="divisionid" id="divisionid" onChange="frmEMP.submit();">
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
				<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>	
				<select name="deptid" id="deptid" onChange="frmEMP.submit();">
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
        <td height="27"><strong>Type</strong></td>
        <td><select name="jenis" id="jenis" onChange="frmTAS.submit();">
          <option value="">*</option>
          <?php 
			$arrJenis=array(1=> "Resign", "Retired");
			for($i=1; $i <= count($arrJenis); $i++){
				$ya=(strtolower($jenis)==strtolower($arrJenis[$i]))?"selected":"";
				echo "<option value=\"".$arrJenis[$i]."\" $ya> ".$arrJenis[$i]."</option>";
			}                
		?>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Status</strong></td>
        <td><select name="status" id="status" onChange="frmTAS.submit();">
          <option value="">*</option>
          <?php 
			$arrStatus=array(1=> "approved", "reject", "pending");
			for($i=1; $i <= count($arrStatus); $i++){
				$ya=(strtolower($status)==strtolower($arrStatus[$i]))?"selected":"";
				echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";
			}                
		?>
          </select></td>
      </tr>
      <tr>
        <td height="25"><strong>Date</strong></td>
        <td><input type="text" name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
          <!--<input id="datet" name="datet" type="text" class="slimpicker" value="<?php echo $datet;?>" />-->
          <input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>"> 
          To 
          <input type="text" name="datet21" id="datet21" value="<?php echo $datet2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
         <!-- <input id="datet2" name="datet2" type="text" class="slimpicker" value="<?php echo $datet2;?>" />-->
          <input type="hidden" name="datet2" id="datet4" value="<?php echo $datet3;?>"> <input type="checkbox" name="use" id="use"><strong>Use date</strong></td>
      </tr>
      <tr>
        <td height="37" colspan="2"></td>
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptempresret.php';frmEMP.submit();"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>