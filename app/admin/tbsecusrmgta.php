<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();

	if($keico_username<>""){
		clearMyCookies("immediatefind");
	}
	
	$valuemenu="tbsecusrmgta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));	
	$hal="Admin Manage User";
	$username=getMyCookies("keico_username");
	
	if(isset($_POST['immediatefind'])){
		setMyCookies("username2",$_POST['username']);
		setMyCookies("fullname2",$_POST['fullname']);
		setMyCookies("password2",$_POST['password']);
		setMyCookies("password_str",$_POST['password_str']);
		setMyCookies("email",$_POST['email']);
		setMyCookies("immediatefind","ada");
		
	}
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if (getMyCookies("keico_username")=="everyone"){
		echo "<script language='javascript'>";
		echo "window.location='".$uri."?menu=tbsecguestedita.php';";
		echo "</script>";
		exit;
	}
	
	function Log_Change($change, $modul){
		global $keico_username;
		
		if(!is_dir("log")){
			$dircr=mkdir("log", 0700);
		}
		
		$dateact=date("Y-m-d");
		$timet=date("H:i:s");
		$nw=date("Ymd");
		
		$name_file="log/log_change".$nw.".txt";
		
		if(file_exists($name_file)){
			$fo=fopen($name_file,"r");
			$fr=fread($fo, filesize($name_file));
			fclose($fo);
			
			$fo=fopen($name_file,"w");
			$wrtline = $fr."\n".$keico_username.", ".$modul.", ".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}else{
			$fo=fopen($name_file,"w");
			$wrtline = $keico_username.", ".$modul.", ".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}		
	}
        
	//***** LOAD TO TEXTFIELD *************************************************************************
	$now=date("Y-m-d");
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		$page=1;		
	}else if(strtolower($_GET["action"]) == "selected"){	
		$empid=$_GET['empid'];
		$keico_username=getMyCookies("select_keico");
		$fullname=getMyCookies("fullname");
		$password=getMyCookies("password");
		$count_pass = strlen($password);
		$ftemail=getMyCookies("ftemail");
		$activestatus=getMyCookies("activestatus");
		$grpcompaccessa=getMyCookies("grpcompaccessa");
		$grpmenuaccessa=getMyCookies("grpmenuaccessa");
		$descr=getMyCookies("descr");
		$grpdenyviewa=getMyCookies("grpdenyviewa");
		
		$data['viewnotcomplete']=getMyCookies("viewnotcomplete");
		
		if ($data['viewnotcomplete']=="c") {
			$viewnotcomplete="checked";
		}else{
			$viewnotcomplete="u";
		}
		
		$data['viewallemployee']=getMyCookies("viewallemployee");
		
		if ($data['viewallemployee']=="c") {
			  $viewallemployee="checked";
		}else{
			  $viewallemployee="u";
		}
		
		$data['viewsalary']=getMyCookies("viewsalary");
		
		if ($data['viewsalary']=="c") {
			  $viewsalary="checked";
		}else{
			  $viewsalary="u";
		}
		
		if($keico_username!="admin"){
			$startdate_years=getMyCookies("startdate_years");
			$startdate_month=getMyCookies("startdate_month");
			$startdate_date=getMyCookies("startdate_date");
			
			$enddate_years=getMyCookies("enddate_years");
			$enddate_month=getMyCookies("enddate_month");
			$enddate_date=getMyCookies("enddate_date");
		}else{
			$datepicker=getMyCookies("datepicker");
			$datepicker2=getMyCookies("datepicker2");
		}
			  
	}else if(strtolower($_GET["action"]) == "selectuser"){
		$keico_username=$_GET["id"];
		$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$empid=$data['empid'];			
		
			$keico_username=$data['username'];
			setMyCookies("select_keico",$keico_username);
			
			$fullname=$data['fullname'];
			setMyCookies("fullname",$fullname);
			
			$password=decrypt($data['password']);
			setMyCookies("password",$password);
			$count_pass = strlen($password);
			
			$ftemail=$data['ftemail'];
			setMyCookies("ftemail",$ftemail);
			
			$activestatus=$data['activestatus'];
			setMyCookies("activestatus",$activestatus);
			
			$grpcompaccessa=$data['grpcompaccessa'];
			setMyCookies("grpcompaccessa",$grpcompaccessa);
			
			$grpmenuaccessa=$data['grpmenuaccessa'];
			setMyCookies("grpmenuaccessa",$grpmenuaccessa);
			
			$descr=$data['descr'];
			setMyCookies("descr",$descr);
			
			$grpdenyviewa=$data['grpdenyviewa'];
			setMyCookies("grpdenyviewa",$grpdenyviewa);
			
			if ($data['viewnotcomplete']=="c") {
			  $viewnotcomplete="checked";
			}else{
			  $viewnotcomplete="u";
			}
			setMyCookies("viewnotcomplete",$data['viewnotcomplete']);
			
			if ($data['viewallemployee']=="c") {
			  $viewallemployee="checked";
			}else{
			  $viewallemployee="u";
			}
			setMyCookies("viewallemployee",$data['viewallemployee']);
			
			if ($data['viewsalary']=="c") {
			  $viewsalary="checked";
			}else{
			  $viewsalary="u";
			}
			setMyCookies("viewsalary",$data['viewsalary']);
			
			if($keico_username!="admin"){
				$startdate_years=substr($data['datefr'], 0, 4);
				setMyCookies("startdate_years",$startdate_years);
				
				$startdate_month=substr($data['datefr'], 5, 2);
				setMyCookies("startdate_month",$startdate_month);
				
				$startdate_date=substr($data['datefr'], 8, 2);
				setMyCookies("startdate_date",$startdate_date);
			  
				$enddate_years=substr($data['datetl'], 0, 4);
				setMyCookies("enddate_years",$enddate_years);
				
				$enddate_month=substr($data['datetl'], 5, 2);
				setMyCookies("enddate_month",$enddate_month);
				
				$enddate_date=substr($data['datetl'], 8, 2);
				setMyCookies("enddate_date",$enddate_date);
			}else{
				$datepicker=$data['datefr'];
				setMyCookies("datepicker",$datepicker);
				
				$datepicker2=$data['datetl'];
				setMyCookies("datepicker2",$datepicker2);
			}
		}
	}else if($_POST["save"]){
		
	  	$keico_username=$_POST['username'];
	  	$fullname=$_POST['fullname'];
	  	$s="select * from `tbsecusernamea` where username='".$keico_username."'";
		$q=sql_query($s);
		$c=sql_num_rows($q);
		$val_ada = sql_fetch_array($q);
		$count = strlen(decrypt($val_ada['password']));
		$countnya="";
		
		for($b=1;$b<=$count;$b++){
			$countnya.= "*";
		}
		
		if($countnya == $_POST['password']){
			$password = decrypt($_POST['password2']);	
		}else{
			$password = $_POST['password'];
		}
		$password =$_POST['password'];
		$ftemail=$_POST['ftemail'];
	  	$activestatus=$_POST['activestatus'];
	  	$grpcompaccessa=$_POST['grpcompaccessa'];
	  	$grpmenuaccessa=$_POST['grpmenuaccessa'];
	  	$descr=$_POST['descr'];
		$grpdenyviewa=$_POST['grpdenyviewa'];
		$empid=$_POST['empid'];
		
	  	if(strtolower($keico_username)=="admin"){
		 	$viewnotcomplete=$_POST['viewnotcomplete'];
		  	$viewallemployee=$_POST['viewallemployee'];
		  	$viewsalary=$_POST['viewsalary'];
	  	}else{
		  	if ($_POST['viewnotcomplete']=="on"){
				$viewnotcomplete="c";
		  	}else{
				$viewnotcomplete="u";
		  	}
		
			if ($_POST['viewallemployee']=="on"){
			  	$viewallemployee="c";
			}else{
			  	$viewallemployee="u";
			}
		  
			if ($_POST['viewsalary']=="on"){
			  	$viewsalary="c";
			}else{
			  	$viewsalary="u";
			}
	  	}
	  
	  	if ($username != "admin"){  
			$startdate_years=$_POST['startdate_years'];
			$startdate_month=$_POST['startdate_month'];
			$startdate_date=$_POST['startdate_date'];
		  
			$enddate_years=$_POST['enddate_years'];
			$enddate_month=$_POST['enddate_month'];
			$enddate_date=$_POST['enddate_date'];
		  
			$datepicker=$startdate_years."-".$startdate_month."-".$startdate_date;
			$datepicker2=$enddate_years."-".$enddate_month."-".$enddate_date;
		}else{
			$datepicker=$_POST['datepicker'];
			$datepicker2=$_POST['datepicker2'];
		}
		
	  	save();
	}else if ($_POST['clear']){
		clear();
	}else if ($_POST['delete']){
		delete();
	}else{
		
	  	$id=$keico_username;	  
	  	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$id'";
		$Rquery=sql_query($sqlquery);
	  	
		while($data=sql_fetch_array($Rquery)){
			$keico_username=$data['username'];
			$fullname=$data['fullname'];
			$password=decrypt($data['password']);
			$count_pass = strlen($password);
			$ftemail=$data['ftemail'];
			$activestatus=$data['activestatus'];
			$grpcompaccessa=$data['grpcompaccessa'];
			$grpmenuaccessa=$data['grpmenuaccessa'];
			$descr=$data['descr'];
			$grpdenyviewa=$data['grpdenyviewa'];
			$empid=$data['empid'];
			
			if ($data['viewnotcomplete']=="c") {
			  $viewnotcomplete="checked";
			}else{
			  $viewnotcomplete="u";
			}
			
			if ($data['viewallemployee']=="c") {
			  $viewallemployee="checked";
			}else{
			  $viewallemployee="u";
			}
			
			if ($data['viewsalary']=="c") {
			  $viewsalary="checked";
			}else{
			  $viewsalary="u";
			}
		
			if($username!="admin"){
				$startdate_years=substr($data['datefr'], 0, 4);
				$startdate_month=substr($data['datefr'], 5, 2);
				$startdate_date=substr($data['datefr'], 8, 2);
				$enddate_years=substr($data['datetl'], 0, 4);
				$enddate_month=substr($data['datetl'], 5, 2);
				$enddate_date=substr($data['datetl'], 8, 2);
			}else{
				$datepicker=$data['datefr'];
				$datepicker2=$data['datetl'];
			}
	  	}
		
	  	$id=$_POST["username"];
	}
	
	function save() {
	  	global $keico_username; global $now; global $fullname; global $password; global $activestatus;
	  	global $grpcompaccessa; global $grpmenuaccessa; global $descr; global $datepicker; global $datepicker2;
	 	global $viewnotcomplete; global $viewallemployee; global $viewsalary; global $hal; global $msg;
		global $grpdenyviewa;global $empid; global $ftemail;
		
	  	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE username='$keico_username'";
	  	$Rquery=sql_query($sqlquery);
	  	$Rfetch=sql_fetch_array($Rquery);
		
	 	if ($Rfetch){ 
			$sqlquery="UPDATE `tbsecusernamea` SET `fullname` = '$fullname',`password` = ";
			$sqlquery.="'".encrypt($password)."',`activestatus` = '$activestatus',`grpcompaccessa` = ";
			$sqlquery.="'$grpcompaccessa',`grpmenuaccessa` = '$grpmenuaccessa', `ftemail`='$ftemail', `datefr` = '$datepicker', ";
			$sqlquery.="`datetl` = '$datepicker2', `descr` = '$descr', `viewnotcomplete` = '$viewnotcomplete', ";
			$sqlquery.="`viewallemployee` = '$viewallemployee', `viewsalary` = '$viewsalary', `grpdenyviewa` = ";
			$sqlquery.="'$grpdenyviewa', `updated` = '$now', `userupdated` = '$keico_username',`empid`='$empid' WHERE `username` = ";
			$sqlquery.="'$keico_username'";
			$hasil=sql_query($sqlquery);
			
			if ($hasil){
				Log_Change("Update User Management -> $grpmenuaccessa", $hal); 
				$msg="Save process success..";
			}else{
				$msg="Save process fail..";
			}
				//echo "<script>document.location.href='".$uri."?menu=tbsecusrmgta.php'<//script>";
	  	}else{
			if (strtolower($keico_username)!="admin"){
		  		$sqlquery="INSERT INTO `tbsecusernamea` (`username`, `fullname`, `password`, `ftemail`, ";
		  		$sqlquery.="`activestatus`, `grpcompaccessa`, `grpmenuaccessa`, `datefr`, `datetl`, `descr`, ";
		  		$sqlquery.="`viewnotcomplete`, `viewallemployee`, `viewsalary`, `updated`, `userupdated`, 
				`grpdenyviewa`,`empid`, `grpauthorized`, `grpauthorized2`) VALUES (";
		 		$sqlquery.="'$keico_username', '$fullname', '".encrypt($password)."', '$ftemail', '$activestatus', '$grpcompaccessa', ";
		  		$sqlquery.="'$grpmenuaccessa', '$datepicker', '$datepicker2', '$descr', '$viewnotcomplete', ";
		  		$sqlquery.="'$viewallemployee', '$viewsalary', '$now', '$keico_username', '$grpdenyviewa','$empid', ' ', ' ')";
				
				$hasil=sql_query($sqlquery);
		  		
				if ($hasil){
					Log_Change("Add User Management -> $grpmenuaccessa", $hal); 
					$msg="Save process success..";
				}else{
					$msg="Save process fail..";
				}	
			}else{
		  		$msg="You are not authorized to use this username..";	
			}
	  	}
	}
	
	function delete(){	
		global $keico_username;
		
	  	if (strtolower($keico_username)=="admin"){
			$sqlquery="DELETE FROM `tbsecusernamea` WHERE `tbsecusernamea`.`username` = '".$_POST["username"]."'";
			$hasil=sql_query($sqlquery);    
			
			if ($hasil){
				Log_Change("Delete User Management -> $grpmenuaccessa", $hal);
				
				clear(); 
				
				$msg="Delete process success..";
			}else{
				$msg="Delete process fail..";}	
	  	}else{
			$msg="Delete process fail..";	
	  	}
	}
	
	function clear(){
	  	global $keico_username; global $fullname; global $password; global $activestatus; global $grpcompaccessa; global $grpmenuaccessa;
	  	global $descr; global $datepicker; global $datepicker2; global $viewnotcomplete; global $viewallemployee; global $viewsalary;
		global $grpdenyviewa; global $empid;
		
	  	$keico_username=""; $fullname=""; $password=""; $activestatus=""; $descr="";$grpcompaccessa="";$grpmenuaccessa="";
	  	$viewnotcomplete="u"; $viewallemployee="u"; $viewsalary="u"; $grpdenyviewa=""; $empid="";
		
		clearMyCookies("select_keico");
		clearMyCookies("fullname");
		clearMyCookies("password");	
		clearMyCookies("ftemail");	
		clearMyCookies("activestatus");
		clearMyCookies("grpcompaccessa");
		clearMyCookies("grpmenuaccessa");	
		clearMyCookies("descr");
		clearMyCookies("grpdenyviewa");
		clearMyCookies("immediatefind");
			
	}
	
	if(strtolower($keico_username)=="admin"){
		$disable="readonly='readonly'  style='background:#FFF'";
		$access="disabled='disabled'";
		$visible=1;
	}else{
		$disable="";
		$visible=0;
	}
	
	if(empty($datepicker)){
		$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y")));
	}
	
	if(empty($datepicker2)){
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") + 10));
	}
	
	setMyCookies("adminselected", $keico_username);
	
	
	if(getMyCookies("immediatefind")<>""){
		$keico_username=getMyCookies("username2");
		$fullname=getMyCookies("fullname2");
		$count_pass=getMyCookies("password2");
		$password=getMyCookies("password_str");
		$ftemail=getMyCookies("email");
	}	
?>
<html>
<head>
<title>Admin -> User Management</title>
<?php echo $grabber; ?>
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
		if(document.getElementById(varID).value >= document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if(parseInt(varEvent) == 1){
			BG.style.background="#F5F5F5";
		}else{
			BG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location = varLink;	
	}
	
	function tanyadel(){
	  var frm=document.forms["frmAdmin"];
	  var username=frm.username.value.replace(" ","");
	  var activestatus=frm.activestatus.value.replace(" ","");
	  var password=frm.password.value.replace(" ","");
	
	  if(username!="" || activestatus!="" || password!=""){
		if(confirm("Do yo want delete data ?")){
		  return true;
		}else{
		  return false;
		}
	  }else{
		return false;
	  }
	}
		
	function tanyasave(){
	  var frm=document.forms["frmAdmin"];
	  var username=frm.username.value.replace(" ","");
	  var activestatus=frm.activestatus.value.replace(" ","");
	  var password=frm.password.value.replace(" ","");
	  
	  if(username!="" || activestatus!="" || password!=""){
		if(confirm("Do yo want to save data ?")){
		  return cekDate('datepicker', 'datepicker2');
		}else{
		  return false;
		}
	  }else{
		return false;
	  }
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
		
		var username=$('#username').val();
		var fullname=$('#fullname').val();
		var password=$('#password').val().length;
		var password_str=$('#password').val();
		var email=$('#email').val();
		
		$.ajax({
			type:"POST",
			url:"admin.php?menu=tbsecusrmgta.php",
			data:"username="+username+"&fullname="+fullname+"&password="+password+"&password_str="+password_str+"&email="+email+"&immediatefind=1"
		});
	}
</script>	
</head>

<body id="content" <?php echo $load; ?>>
<p class="title_top_content">Management User</p>
<form method="POST" name="frmAdmin" id="frmAdmin" action="<?php echo $uri; ?>?menu=tbsecusrmgta.php">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">User Information</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="149" height="27"><strong>User Name</strong></td>
        <td width="687">
		<?php
			if(strtolower($username)=="admin"){
				if(strtolower($keico_username) == "admin"){
					echo "<input type='text' name='username' value='$keico_username' $disable size='34' id='username' />";
				}else{
					echo "<input type='text' name='username' value='$keico_username' size='34' id='username' />";
				}
			}else{
				echo "<input type='text' name='username' value='$keico_username' readonly='readonly' style='background:#FFF' size='34' id='username' />";
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Full Name</strong></td>
        <td><input name="fullname" type="text" value="<?php echo $fullname; ?>" size="34" id="fullname" /></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Password</strong></td>
        <td><input id="password" name="password" type="password" onKeyPress="return NotSpace(event)" value="<?php echo $password; ?>" size="34"/ autocomplete="off" >
          <input name="password2" type="hidden" onKeyPress="return NotSpace(event)" value="<?php echo encrypt($password); ?>" size="34"/ autocomplete="off" ></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Email</strong></td>
        <td><input id="email" name="ftemail" type="text" value="<?php echo $ftemail; ?>" size="34" /></td>
      </tr>
      <?php
	  		if(strtolower($username)=="admin"){
	  ?>
      <tr>
        <td height="27" scope="row"><strong>Employee ID</strong></td>
        <td><span style="<?php echo $padding.';'.$border3;?>">
        
          <input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" readonly style="background:#FFF" <?php echo $access;?>/>
          <input type="button" name="search" id="search" value="..." onClick="showFind();" <?php echo $access;?>>
        </span></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Active User</strong></td>
        <td>
		<?php
			if(strtolower($username)=="admin" && strtolower($keico_username)!="admin"){
		?>
        <select name="activestatus" id="activestatus">
        <option value=""></option>
        <?php 
	  	$status=array(1 => "active", "not active");
	  	for ($i=1;$i<=2;$i++){
	    	$ya=($activestatus==$status[$i])?"selected":"";
		?>
        <option value="<?php echo $status[$i]; ?>" <?php echo $ya; ?>> <?php echo $status[$i]; ?></option>
        <?php 
			}
		?>
        </select>
        <?php
			}else{
		?>
        <input name="activestatus" type="text" style="background:#FFF" value="<?php echo $activestatus;?>" size="34" readonly>
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Menu Access Security</strong></td>
        <td>
		<?php
			if(strtolower($username)=="admin" && strtolower($keico_username)!="admin"){
		?>
        <select name="grpmenuaccessa" id="grpmenuaccessa">
        <option value=""></option>
        <?php 
		$sqlquery="SELECT DISTINCT(`grpmenuaccessa`) FROM `tbsecmenuaccessa`";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 
			$ya=($data['grpmenuaccessa'] == $grpmenuaccessa)?"selected":""; 
		?>
        <option value="<?php echo $data['grpmenuaccessa']; ?>" <?php echo $ya;?>> <?php echo $data['grpmenuaccessa']; ?> </option>
        <?php 
	  		}
		?>
        </select>
        <?php
			}else{
		?>
        <input name="grpmenuaccessa" type="text" style="background:#FFF" value="<?php echo $grpmenuaccessa;?>" size="34" readonly>
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:8px;"><strong>Employee Access Security</strong></td>
        <td valign="top" style="padding-top:3px;">
		<?php
			if(strtolower($username)=="admin" && strtolower($keico_username)!="admin"){
		?>
        <select name="grpcompaccessa" id="grpcompaccessa">
        <option value=""></option>
        <?php 
		  	$sqlquery="SELECT DISTINCT (`grpcompaccessa`) FROM `tbseccompaccessa`";
		  	$Rquery=sql_query($sqlquery);
		  	while($data=sql_fetch_array($Rquery)){ 
	    	$ya=($data['grpcompaccessa'] == $grpcompaccessa)?"selected":""; 
		?>
        <option value="<?php echo $data['grpcompaccessa']; ?>" <?php echo $ya;?>> <?php echo $data['grpcompaccessa']; ?> </option>
        <?php 
			} 
		?>
        </select>
        &nbsp;&nbsp;&nbsp;
        <input type="checkbox" name="viewallemployee" id="viewallemployee" <?php echo $viewallemployee?> >
		Vew all employee
        <input type="checkbox" name="viewnotcomplete" id="viewnotcomplete" <?php echo $viewnotcomplete?> >
  		View incomplete employee
        <input type="checkbox" name="viewsalary" id="viewsalary" <?php echo $viewsalary?> >
        View salary employee
        <br /><br />
        <strong style="visibility:hidden">Deny View Salary Group</strong>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <select name="grpdenyviewa" id="grpdenyviewa" style="visibility:hidden">
        <?php 
		  	$sqlquery="SELECT DISTINCT(`grpdenyviewa`) FROM `tbsecdenyviewa`";
		  	$Rquery=sql_query($sqlquery);
			
			$num=sql_num_rows($Rquery);
			
			if($num==0){
				echo "<option value=\"\"> ==Group Empty== </option>";
			}else{
				echo "<option value=\"\"> ==Select One== </option>";
			}
			
		  	while($data=sql_fetch_array($Rquery)){ 			
	    	$ya=($data['grpdenyviewa'] == $grpdenyviewa)?"selected":""; 
		?>
        <option value="<?php echo $data['grpdenyviewa']; ?>" <?php echo $ya;?>> <?php echo $data['grpdenyviewa']; ?> </option>
        <?php 
			} 
		?>
        </select>
        <br /><br /> 
        <?php
			}else{
		?>
		<input name="grpcompaccessa" type="text" style="background:#FFF" value="<?php echo $grpcompaccessa;?>" size="34" readonly>
        &nbsp;&nbsp;&nbsp;
  		<input type="checkbox" name="viewallemployees" id="viewallemployees" <?php echo $viewallemployee?> disabled>
  		<input name="viewallemployee" type="hidden" value="<?php echo $viewallemployee?>">
        View all employee
  		<input type="checkbox" name="viewnotcompletes" id="viewnotcompletes" <?php echo $viewnotcomplete?> disabled>
  		<input name="viewnotcomplete" type="hidden" value="<?php echo $viewnotcomplete?>">
        View incomplete employee
        <input type="checkbox" name="viewsalarys" id="viewsalarys" <?php echo $viewsalary?> disabled>
        <input name="viewsalary" type="hidden" value="<?php echo $viewsalary?>">
        View salary employee
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td>
        <input name="datepicker" type="text" id="datepicker" onFocus="this.select();" onKeyPress="return DateValue(event)" value="<?php echo $datepicker;?>" size="34"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> 
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="datepicker2" type="text" id="datepicker2" onFocus="this.select();" onKeyPress="return DateValue(event)" value="<?php echo $datepicker2;?>" size="34"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
        </td>
      </tr>
      <tr>
        <td height="27" scope="row" valign="top" style="padding-top:5px;"><strong>Description</strong></td>
        <td style="padding-top:3px;">
        <textarea style="margin-top:10px" name="descr" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
        </td>
      </tr>
  	  <?php
			}else{
  	  ?>
      <tr>
        <td height="27" scope="row"><strong>Active User</strong></td>
        <td>
        <input name="activestatus" type="text" id="activestatus" style="background:#FFF" value="<?php echo $activestatus;?>" size="34" readonly='readonly'>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Access Menu</strong></td>
        <td>
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" style="background:#FFF" value="<?php echo $grpmenuaccessa;?>" size="34" readonly='readonly'>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:8px;" scope="row"><strong>Access Employee</strong></td>
        <td valign="top" style="padding-top:5px;">
        <input name="grpcompaccessa" type="text" id="grpcompaccessa" style="background:#FFF" value="<?php echo $grpcompaccessa;?>" size="34" readonly='readonly'>
        <input type="checkbox" name="viewallemployee2" id="viewallemployee2" <?php echo $viewallemployee;?> disabled>
        View all employee
        <input type="checkbox" name="viewnotcomplete2" id="viewnotcomplete2" <?php echo $viewnotcomplete;?> disabled>
        View incomplete employee
        <input type="checkbox" name="viewsalary2" id="viewsalary2" <?php echo $viewsalary;?> disabled>
        View salary employee
        <input type="checkbox" name="viewallemployee" id="viewallemployee" <?php echo $viewallemployee;?> style="visibility:hidden">
        <input type="checkbox" name="viewnotcomplete" id="viewnotcomplete" <?php echo $viewnotcomplete;?> style="visibility:hidden">
        <input type="checkbox" name="viewsalary" id="viewsalary" <?php echo $viewsalary;?> style="visibility:hidden">
        <br /><br />
        <strong>Deny View Salary Group</strong>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php
			$grpdenyviewa2=(empty($grpdenyviewa))?"None":$grpdenyviewa2;
		?>
        <input type="text" name="grpdenyviewa2" id="grpdenyviewa2" value="<?php echo $grpdenyviewa2;?>" style="background:#FFF" readonly>
        <input type="hidden" name="grpdenyviewa" id="grpdenyviewa" value="<?php echo $grpdenyviewa;?>">
        <br /><br />
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Starting Date</strong></td>
        <td>
		<?php
			if (strlen($startdate_date)==1){$startdate_date="0".$startdate_date;}
			if (strlen($startdate_month)==1){$startdate_month="0".$startdate_month;}
		?>
        <input name="startdate_years" type="text" id="startdate_years" value="<?php echo $startdate_years;?>" size="5" readonly style="background:#FFF">
        <input name="startdate_month" type="text" id="startdate_month" value="<?php echo $startdate_month;?>" size="3" readonly style="text-align:center; background:#FFF">
        <input name="startdate_date" type="text" id="startdate_date" value="<?php echo $startdate_date;?>" size="3" readonly style="text-align:center; background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>End Date</strong></td>
        <td>
		<?php
			if (strlen($enddate_date)==1){$enddate_date="0".$enddate_date;}
			if (strlen($enddate_month)==1){$enddate_month="0".$enddate_month;}
		?>
        <input name="enddate_years" type="text" id="enddate_years" value="<?php echo $enddate_years;?>" size="5" readonly style="background:#FFF">
        <input name="enddate_month" type="text" id="enddate_month" value="<?php echo $enddate_month;?>" size="3" readonly style="text-align:center; background:#FFF">
        <input name="enddate_date" type="text" id="enddate_date" value="<?php echo $enddate_date;?>" size="3" readonly style="text-align:center; background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" scope="row" valign="top" style="padding-top:5px;"><strong>Description</strong></td>
        <td style="padding-top:3px;">
        <textarea style="margin-top:10px" name="descr" cols="25" rows="3"><?php echo $descr; ?></textarea>
        </td>
      </tr>
      <?php 
	  		}
	  ?>
      <tr>
        <td height="5" colspan="4"></td>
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
        <td class="asADS"><input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();"/>
          <?php
		if ($visible!=1 && strtolower($username)=='admin'){
	?>
          <input type="submit" name="delete" id="delete" class="button_delete" value="Delete" onClick="return tanyadel();">
          <?php
		}
	?>
          <?php
		if (strtolower($username)=='admin'){
	?>
          <input type="submit" name="clear" class="button_other" value="Clear">
          <?php
		}
	?>
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
      </td>
      </tr>
      <tr>

        <td height="5"></td>
      </tr>
    </table>
  </div>
<?php 
	if(strtolower($username) == "admin"){
?>
<br /><br />
<table width="765" border="1" id="tbempducationa">
<tr>
<td bgcolor="#F3F3F3" colspan="6" height="25"><strong>List User</strong></td></tr>
<tr bgcolor="#F3F3F3">
<td width="96" height="25"><b>User name</b></td>
<td width="236"><b>Active status</b></td>
<td width="125"><b>Access menu</b></td>
<td width="123"><b>Access employee</b></td>
</tr>
<?php
		$Rlimit=$_REQUEST["limits"];
		if(empty($Rlimit)) $Rlimit=15;
	
		$page = @$_GET['page'];
		
		if (empty($page)){
			$position = 1;
			$page = 1;
		}else{
			$position = ($page * $Rlimit)-$Rlimit+1;
		}
	
		$n=0;
		
		if(strtolower($username) != "admin") $WHERE = " where `username` = '".$keico_username."'";
		
		$sqlquery="SELECT * FROM `tbsecusernamea`".$WHERE;
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$inccolor+=1; $modcolor=$inccolor%2;
		
			if (($inccolor>=$position) && ($inccolor<($position+$Rlimit))){	
				$n++;
			
				$link=$uri."?menu=tbsecusrmgta.php&action=selectuser&id=".$data['username'];
				echo "
<tr id=\"list".$n."\" onMouseOver=\"changeBG('list".$n."', 1); this.style.cursor='pointer';\" onMouseOut=\"changeBG('list".$n."', 0);\" onClick=\"gotoLink('$link');\">";
				echo"<td height='25'>".$data['username']."<br></td>";
				echo"<td>".$data['activestatus']."<br></td>";
				echo"<td>".$data['grpmenuaccessa']."<br></td>";
				echo"<td>".$data['grpcompaccessa']."<br></td>";
				echo"<tr>";
			}
		}
?>
</table>
<?php
		$Rcount=sql_num_rows($Rquery);
		$Rpages = ceil($Rcount/$Rlimit);
		
		$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
		$PagingPage->PrintLinkPage();
	}
?>
</div>
<?php printListEmp("frmAdmin");?>
</form>
</body>
