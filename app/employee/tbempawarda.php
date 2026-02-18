<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	$noaward2 =  getMyCookies("noaw");
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	clear();
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$keico_username = getMyCookies("keico_username");
	//============================
	
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Memorandum";
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:$valuemenu");
		exit();
	}	
	
	
	
	if($_POST["save"]){		
		$empid=$_POST['empid'];	
		$empidpemberi=$_POST['empidpemberi'];	
		$datet=$_POST['datet'];
		$descr=$_POST['descr'];
		$noaward=$_POST['noaward'];
		$noaward2=$_POST['noaward2'];
		$name2=$_POST["name2"];
		$namaaward =  $_POST["namaaward"];
		if ($_POST["save"]) save();
		
		//fungsi clear
		$empid='';
		$time='00:00';
		$time2='00:00';
	}else{
		$noaward=$_POST['noaward'];
		$empid=$_POST["empid"];		
		$name2=$_POST["name2"];		
		$namaaward =  getMyCookies("award");
		$datet =  getMyCookies("datet");
		$descr = getMyCookies("descr1");
		$empid= getMyCookies("empidget");
		$empidpemberi = getMyCookies("namapemget");		
	}
	$noaward="";
	if($_GET['action']=="edit"){
		$noaward = $_GET['noaward'];
	}else{
		$noaward.=date("YmdHis");
	}
	if($_GET['action']=="edit"){
		$noaward = $_GET['noaward'];
		$namaaward =  getMyCookies("award");
		$datet =  getMyCookies("datet");
		$descr = getMyCookies("descr1");
		$empid= getMyCookies("empidget");
		$empidpemberi = getMyCookies("namapemget");
		$query="select * from `tbempaward` where `noaward`='$noaward'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$noaward = $r['noaward'];
		$nama2 = $r['namapemberi'];	
	}

	if($_POST['clear']){
		clear();
		clearMyCookies("noaw");
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind()'";
	}else if(strtolower($_GET["action"]) == "findemp2"){
		$findid=$_POST["tfind2"];
		$load="onLoad='showFind2()'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$page=1;
	}
	
	if($_GET["action"]=="selected2"){
		$empidpemberi=$_GET["empid2"];
		setMyCookies("empidawal", $empidpemberi);
		$empid=getMyCookies("empid");
		//$page=1;
	}else if($_GET["action"]=="selected"){
		$empid=$_GET["empid"];
		setMyCookies("empid", $empid);
		$empidpemberi=getMyCookies("empidawal");
		//$page=1;
	}

	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	
	$query2="select * from `tbempinfa` where `empid`='$empidpemberi'";
	$mysql2=sql_query($query2);
	$r2=sql_fetch_array($mysql2);
	$name2=$r2['firstname'];
	$name2.=(!empty($r2['midname']))?" ".$r2['midname']:"";
	$name2.=(!empty($r2['lastname']))?" ".$r2['lastname']:"";	
	
	function save() {
		global $msg; global $empid;global $noaward;global $namaaward;global $datet;global $updated;global $keico_username; global $descr;global $name2;		
		global $empidpemberi;global $noaward2;

		//echo $empid."=>".$datet."=>".$namaaward."=>".$empid2."=>".$nama2."=>".$descr."<br>";exit;
		$updated = date("Y-m-d");
		$query = "Select * from `tbempaward` where `noaward` = '$noaward2'";
		$mysql = sql_query($query);
		$row = sql_num_rows($mysql);
		if($row > 0){
			$query = "delete from `tbempaward` where `noaward` = '$noaward2'";
			$mysql = sql_query($query);						
			$query = "INSERT INTO `tbempaward`(`noaward`, `empid`, `tgl`, `namaaward`, `pemberiaward`, `namapemberi`, `descr`, `updated`, `username`)VALUES('$noaward2','$empid','$datet','$namaaward','$empidpemberi', '$name2', '$descr', '$updated','$keico_username')";
		}else{
			$query = "INSERT INTO `tbempaward`(`noaward`, `empid`, `tgl`, `namaaward`, `pemberiaward`, `namapemberi`, `descr`, `updated`, `username`)VALUES('$noaward','$empid','$datet','$namaaward','$empidpemberi', '$name2', '$descr', '$updated','$keico_username')";
		}
		//echo $query;exit;
			$hasil = sql_query($query);
			if ($hasil)  { 
			
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
					}else{
						Log_User("Update", $hal, $empid);
					}													
					echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbempaward.php';</script>";
					clear();
				}
			}else{
				if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
	}	
	
// window.location='tbalistmanualinputsa.php';
	if(empty($time)) $time="00:00";
  	if(empty($datet)){$datet=date("Y-m-d");}
	
	if(empty($time2)) $time2="00:00";
  	if(empty($datet2)){$datet2=date("Y-m-d");}
	function clear(){
		clearMyCookies("empidawal");
		clearMyCookies("empid2");
		clearMyCookies("empidget");
		clearMyCookies("namapemget");
		$namaaward = "";
		$descr = "";
	}
	if($_POST['cancel']){
		clear();
		clearMyCookies("noaw");
	}
?>
<html>
<head>
<title>Employee -> Award</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet2" ).datepicker({ 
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
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function tanyasave(){
		var id=document.getElementById("empid").value.replace(" ","");
		var namaaward=document.getElementById("namaaward").value.replace(" ","");
		var id2=document.getElementById("empid2").value.replace(" ","");
		
		
		if(id!="" && namaaward!="" && id2!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}else{
				return false;	
			}
		}else{
			alert('Required is empty..');	
			return false;
		}
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault2(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
	}	
	
	buttonClicked=false;	

function cekValue(){
	var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
	var hour1=document.getElementById("time").value;
	var hour2= document.getElementById("time2").value;
	HH1="";MM1="";HH2="";MM2="";
	
	if(hour1.replace(" ","") == "") hour1="00:00";
	if(hour2.replace(" ","") == "") hour2="00:00";
	
	var search1=hour1.search(":");
	var search2=hour2.search(":");
	
	if(search1 != -1){
		var times1=hour1.split(":");
		HH1=times1[0];
		MM1=times1[1];
		
		if(HH1.length==0) HH1="00";
		if(HH1.length==1) HH1="0"+HH1;
		if(MM1.length==0) MM1="00";
		if(MM1.length==1) MM1="0"+MM1;
		
		if(parseFloat(HH1) > 23) HH1="23";
		if(parseFloat(HH1) < 1) HH1="00";
		if(parseFloat(MM1) > 59) MM1="59";
		if(parseFloat(MM1) < 1) MM1="00";
	}else{
		HH1="00";
		if(parseFloat(hour1) > 59){MM1="59";}
		else if(parseFloat(hour1) < 1) {MM1="00";}
		else{MM1=parseFloat(hour1);}
		
		var minute1=parseFloat(MM1)+'';
		if(minute1.length == 1) MM1="0"+parseInt(MM1);
	}
	
	if(search2 != -1){
		var times2=hour2.split(":");
		HH2=times2[0];
		MM2=times2[1];
		
		if(HH2.length==0) HH2="00";
		if(HH2.length==1) HH2="0"+HH2;
		if(MM2.length==0) MM2="00";
		if(MM2.length==1) MM2="0"+MM2;
		
		if(parseInt(HH2) > 23) HH2="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM2) > 59) MM2="59";
		if(parseInt(MM2) < 1) MM2="00";
	}else{
		HH2="00";
		if(parseFloat(hour2) > 59){MM2="59";}
		else if(parseFloat(hour2) < 1) {MM2="00";}
		else{MM2=parseFloat(hour2);}
		
		var minute2=parseFloat(MM2) + '';
		if(minute2.length == 1) MM2="0" + parseInt(MM2);
	}
	
	document.getElementById("time").value=HH1+":"+MM1;
	document.getElementById("time2").value=HH2+":"+MM2;
}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Award Employee</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbempawarda.php" name="frmTAS">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Award Information</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td height="25"><strong>Award Number</strong></td>
        <td><input name="noaward" type="text" id="noaward" size="34" readonly value="<?php echo $noaward;?>" style="background:#FFF">
          <input name="noaward2" type="hidden" id="noaward2" size="34" readonly value="<?php echo $noaward2;?>" style="background:#FFF"></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td width="162" height="25"><strong>Employee ID</strong>
    <span style="color:#F00000">*</span></td>
    <td colspan="3" >
	<?php
        if(strtolower($keico_username) != "everyone"){
    ?>
    <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
		<?php 
			$query="select * from `tbarawdata` where `empid`='$empid' and `datet` = '$datet' and `time` = '$time'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);	
			if($r["approved"] == '' || $r["approved"] == ' '){
		?>    
			<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
		<?php
            }
        ?>
    <?php
        }else{
    ?>
    <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
    <?php
        }
    ?>
    </td>
        </tr>
      <tr>
        <td height="25"><strong>Full Name</strong></td>
        <td colspan="3"><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
        </tr>
      <tr>
        <td height="25"><strong>Award Presenter</strong>
          <span style="color:#F00000">*</span></td>
        <td colspan="3" ><input name="empidpemberi" type="text" id="empid2" style="background:#FFF" value="<?php echo $empidpemberi; ?>" size="22" readonly/>
          <input type="button" name="search" id="search2" value="search" onClick="showFind2();"></td>
      </tr>
      <tr>
        <td height="25"><strong>Award Presenter Name</strong></td>
        <td colspan="3"><input name="name2" type="text" id="name2" size="34" readonly value="<?php echo $name2;?>" style="background:#FFF"></td>
      </tr>
      <tr>
        <td height="25" valign="top" style="padding-top: 8px;"><strong>Name Of The Award</strong>
          <span style="color:#F00000">*</span></td>
        <td><textarea name="namaaward" cols="34" id="namaaward" style="background:#FFF"><?php echo $namaaward;?></textarea></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td width="162" height="25"><strong>Date</strong></td>
        <td width="409">
        <input type="text" name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
        <!--<input id="datet" name="datet" type="text" class="slimpicker" value="<?php echo $datet;?>" />-->
          <input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>"></td>
        <td width="1">&nbsp;</td>
        <td width="252">&nbsp;</td>
      </tr>
      <tr>
        <td height="25" valign="top" style="padding-top: 8px;"><strong>Description</strong></td>
        <td><label for="isi"></label>
          <textarea name="descr" id="descr" cols="45" rows="5"><?php echo $descr;?></textarea></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
<!--
      <tr>
        <td height="25">&nbsp;</td>
        <td colspan="3">&nbsp;&nbsp;<span style="padding-top:5px;padding-bottom:5px;vertical-align:top">
          <?php
	echo $msgs;
?>
        </span></td>
        </tr>
-->
      <tr>
        <td height="11"></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden;">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
	<tr>
	  <td height="30" class="title_in_box2"></td>
	</tr>
	<tr>
	  <td height="5"></td>
	</tr>
	<tr>
	  <td>
      <?php 
	$query="select * from `tbempaward` where `noaward`='".getMyCookies("noaw")."'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);	
		if($r["approved"] != 'c'){
?>
  <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
  <?php } ?>
	  <input type="submit" name="clear" value="Clear" class="button_other">
	  <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbempaward.php'" class="button_delete">
	  <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
	  <span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	  <br /><br />
	  &nbsp;&nbsp;&nbsp;* = Required</span>
	  </td>
	</tr>
	<tr>
	  <td height="5"></td>
	</tr>
  </table>
  </div>
</div>
<?php printListEmp("frmTAS");?>
<?php printListEmp("frmTAS", 1);?>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
</body>
</html>
