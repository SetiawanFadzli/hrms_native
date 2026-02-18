<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_history.php";
	include "function_file/function_paging.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbempquit.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Quit Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbempquit.php"); exit;}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$empid=$_POST["empid"];
		$category=$_POST["category"];
		$reason=$_POST["reason"];
		$datepicker=$_POST["datepicker"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$category=$_POST["category"];
		$reason=$_POST["reason"];
		$datepicker=$_POST["datepicker"];
		$page=1;
	}
	
	if(empty($empid)){
		if ($_GET['action']=="selectid"){
			$empid=$_GET['empid'];
			setMyCookies("empidcookies", $_GET['empid']);
		}else {	$empid=getMyCookies("empidcookies");}
	}
	
	
	if(!empty($empid)){
	
		$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$old_userid=$r['userid'];
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$company_id=$r['companyid'];
			$companys=@explode(",", $r['companyid']);
			$positions=@explode(",", $r['positionid']);
			$positionid=$positions[1];
			$divisions=@explode(",", $r['divisionid']);
			$departments=@explode(",", $r['deptid']);
			$titles=@explode(",", $r['titleid']);
			$company=$companys[1];
			$position=$positions[1];
			$sales_spv=$r['supervisor'];
			$division=$divisions[1];
			$department=$departments[1];
			$title=$titles[1];
			$place=$r['placeofjob'];
			$jobdesc=$r['jobdesc'];
			
			//echo $positionid."-".$position;
		}
	}
	
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$category=$_POST['category'];
		$datepicker=$_POST["datepicker"];
		$reason=$_POST['reason'];
		save();		
	}
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
	
	
   
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $name;global $nocontract;global $projectid;
		global $datepicker;global $datepicker2;global $datepicker3;global $descr;global $empstsid;global $payment;global $titleid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $prjctallwnce;global $link;global $empstatus;
		global $companyid;global $category;global $persallwnce;global $siteallwnce;global $mealallwnce;global $category2;
		global $division;global $spd;global $bkk;global $ket;global $aset; global $datepicker1;global $datepicker4;
		global $transallwnce;global $otherallwnce;global $lamaran;global $keluar;global $noletter;global $noletter2;global $position;
		global $mdclplan;global $facilities;global $nocontract2;global $company2;global $dt1;global $dt2;global $company_id;
		global $dt3;global $empcatid;global $old_userid;global $new_empid;global $area; global $checkcontract;global $nocontractend;global $nocontractend2;global $reason;
		global $subtitute;global $place;global $title;
		if($arrmenuwrt[$fndmenu]=='c'){
			$akses=1;
		}else {
			$akses=0;
		}
		if($akses==1){
			$query_cek="select * from `tbempquit` where empid='$empid' ";
			$query_exec=sql_query($query_cek);
			$ada=sql_fetch_array($query_exec);
			if(!$ada){
				$query_insert="insert into `tbempquit` (`empid`,`datet`,`category`,`reason`,`updated`,`username`) Values 
				('$empid','$datepicker','$category','$reason','$now','$keico_username')";
			}else {
				$msg="Data Already Exists.........";
				echo "<script language=\"javascript\">alert('Data Already Exists........')</script>";
			}
			//convert_query($query_insert);exit;
			$hasil=sql_query($query_insert);
			if($hasil){
				Log_User("add", $hal, $empid);	
				$query_update="update `tbempinfa` set `resigndate`='$datepicker', `resign_aktif`='', `empstsid`='3,Not Active' where `empid`='$empid' ";
				
				sql_query($query_update);
				
				checking_history($empid);
				sql_query("update `tbempinfa` set `resigndate`='$datepicker', `resign_aktif`='', `empstsid`='3,Not Active' where `empid`='$empid' AND `updated`='".date("Y-m-d")."'");
				
				$msg="Save Process Success.........";
				echo "<script language=\"javascript\">alert('Save Process Success.........');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempquit.php'</script>";
			}else {
				$msg="Save Process Failed.........";
				echo "<script language=\"javascript\">alert('Save Process Failed.........');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempresign.php&empid=$empid'</script>";
			}
		}else {
			$msg="You Dont Have Right To Insert Data.........";
			echo "<script language=\"javascript\">alert('You Dont Have Right To Insert Data........')</script>";
		}		
	}
  
  	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($empid)){$name="";}
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	
?>
<html>
<head>
<title>Employee -> Resign / Retired</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker1" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker1" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		
		
	}
	
	
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("category").value;
		
		
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" ) {
			alert ("Require data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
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
</script>
</head>

<body id="content" <?php echo $load;?>>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee --> Quit From Jobs</div>
<form name="frmTable" action="<?php echo $_SERVER["PHP_SELF"];?>?menu=tbempresign.php" method="POST">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123"><strong>Emp ID</strong></td>
        <td width="270"><input type="text" name="empid" id="empid" value="<?php echo "0049"; ?>" <?php echo $property;?>/> &nbsp;&nbsp;<?php if(strtolower($keico_username) !='everyone' && empty($empid)){ ?><input type="button" name="searchemp" id="search" value="search" onClick="showFind()"><?php }?></td>
        <td width="161"><strong>Title</strong></td>
        <td><input name="title" type="text" value="<?php echo $title; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Full Name</strong></td>
        <td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
        <td width="161"><strong>Immediate Supervisor</strong></td>
        <td><input name="sales_spv" type="text" value="<?php echo $sales_spv; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Company</strong></td>
        <td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/>
        <input type="hidden" name="empstatus" value="<?php echo $empstatus;?>"></td>
        <td scope="row"><strong>Place Of Job</strong></td>
        <td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Position</strong></td>
        <td width="270"><input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
        <td><strong>Job Description</strong></td>
        <td width="270" rowspan="2" valign="top"><textarea name="jobdesc" cols="28" rows="2" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
      </tr>
      <tr>
        <td scope="row"><strong>Division</strong></td>
        <td><input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="22"><strong>Department</strong></td>
        <td width="270"><input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
     
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Quit Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
       <tr>
        <td valign="middle"><strong>Date Quit</strong></td>
        <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" ><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
      </td>
      </tr>
      <tr>
         <td><strong>Category</strong></td>
         <td>
         <select name="category" id="category" >
         <?php 
		 $arrCategory=array(1=>"Contract Expire","Resign","Retire");
		  for ($k=1;$k<=count($arrCategory);$k++){
			  $cat=$arrCategory[$k];
			  $ya=($cat==$category)?"selected":"";
		  echo "<option value='$cat' $ya> $cat</option>";	
		  }
		 ?>
         </select></td>
        
      </tr>
      <tr>
        <td valign="top"><strong>Reason</strong></td>
        <td>
       <textarea name="reason" id="reason" cols="25" rows="2"><?php echo $reason;?></textarea>
        </td>
      </tr>
    <!--  <tr>
         <td valign="middle"><strong>CE Number</strong></td>
         <td><label>
          <input type="checkbox" name="checkcontract" id="checkcontract" <?php if(strtolower($checkcontract) == 'on')echo "checked"; ?> onChange="frmTable.submit();" <?php  if(!empty($nocontractend2)){echo "disabled";}else { echo "";}?> >
        Yes  </label>
          </td>
      </tr>
      <tr style="visibility:visible">
      
        <td valign="middle"></td>
        <td><input type="text" name="nocontractend" id="nocontractend" value="<?php echo $nocontractend; ?>" onKeyPress="return NotCharSpecial(event)" readonly="readonly"><input type="hidden" name="nocontractend2" id="nocontractend2" value="<?php echo $nocontractend2; ?>"></td>
      </tr>
      
      <tr>
      <td height="27"><strong>Description</strong></td>
    
      <td><textarea name="descr" cols="35" rows="3" id="descr"><?php $descr;?></textarea></td>
      </tr>!-->
      
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS"><?php if (($arrmenuwrt[$fndmenu]=='c' || $arrmenuupd[$fndmenu] =='c' ) && strtolower($keico_username) != 'everyone'){?>
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()"><?php }?>
      <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempquit.php&empid=$empid'" class="button_delete">
      <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  </div>
  <?php printListEmp("frmTable");?>
</form>

</body>
</html>