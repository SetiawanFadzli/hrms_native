<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbtlisttitlea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlisttitlea.php");exit();}
		
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); 
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";

	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname'];
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				$ArrDept[$idept]=$data['sectionname'];
			}
		}
	}	
			 
	if($_POST["save"] || $_GET['action'] =='change'){
		getPOST();		
	}else{
		$titleid = getMyCookies("titleidatts");
		$kode_div=explode(",",getMyCookies("divisi"));
		$div=$kode_div[0];
		$companyid=getMyCookies("companyid");
		$query="select * from `tbtdivisiona` where `divisionid`='$div' and `branchfrid`='$companyid'";
		$s=sql_query($query);
		while($f=sql_fetch_array($s)){
			$divisionid =$f['divisionid'].",".$f['divisionname'];
		}		
		$kode_dept=explode(",",getMyCookies("deptid"));
		$deptid=$kode_dept[0];
		$qr="select * from `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' and `deptid`='$deptid'";
		
		
		$q=sql_query($qr);
		while($r=sql_fetch_array($q)){
			$branchfrid=$r['deptid'].",".$r['deptname'];
		}

		$sqlquery="SELECT * FROM `tbttitlea` WHERE `titleid`='$titleid' and `companyid`='$companyid' and 
		`branchfrid`='$branchfrid' and `division`='$divisionid'";
		
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$titlename=$data['titlename'];
			$positionid=$data['positionid'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_duties` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row1=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row1++;
				$duties[$row1]=$data['duties'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_skill` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row2=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row2++;
				$skill[$row2]=$data['skill'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_healthy` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row3=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row3++;
				$health[$row3]=$data['Healthy'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_certific` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row4=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row4++;
				$certific[$row4]=$data['certific'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_educat` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row5=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row5++;
				$education[$row5]=$data['educat'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_lang` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row6=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row6++;
				$lang[$row6]=$data['language'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_experien` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row7=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$row7++;
				$experien[$row7]=$data['experien'];
			}
		}

		$sqlquery="SELECT * FROM `tbttitlea_attr` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				$environ=$data['wrkenvi']; 
				$specializ=$data['specializ'];
				$role=$data['role'];
				$nation=$data['nationality'];
				$ethnic=$data['ethnic'];
				$religion=$data['religion'];
				$agerange1=$data['agerange1'];
				$agerange2=$data['agerange2'];
				$highrange1=$data['highrange1'];
				$highrange2=$data['highrange2'];
				$weightrange1=$data['weightrange1'];
				$weightrange2=$data['weightrange2'];
				$gender=$data['gender'];
			}
		}
	}
	
  	if($_POST["addrow1"] || $_POST["addrow2"] || $_POST["addrow3"] || $_POST["addrow4"] || $_POST["addrow5"] || $_POST["addrow6"] || $_POST["addrow7"]){
   		if($_POST["addrow1"]){ getPOST(); $row1++;}
  		if($_POST["addrow2"]){ getPOST(); $row2++;}
  		if($_POST["addrow3"]){ getPOST(); $row3++;}
		if($_POST["addrow4"]){ getPOST(); $row4++;}
		if($_POST["addrow5"]){ getPOST(); $row5++;}
		if($_POST["addrow6"]){ getPOST(); $row6++;}
		if($_POST["addrow7"]){ getPOST(); $row7++;}
	}elseif($_POST["delrow1"] || $_POST["delrow2"] || $_POST["delrow3"] || $_POST["delrow4"] || $_POST["delrow5"] || $_POST["delrow6"] || $_POST["delrow7"]){
   		if($_POST["delrow1"]){ getPOST(); $row1--;}
  		if($_POST["delrow2"]){ getPOST(); $row2--;}
  		if($_POST["delrow3"]){ getPOST(); $row3--;}
		if($_POST["delrow4"]){ getPOST(); $row4--;}
		if($_POST["delrow5"]){ getPOST(); $row5--;}
		if($_POST["delrow6"]){ getPOST(); $row6--;}
		if($_POST["delrow7"]){ getPOST(); $row7--;}
  	}else if($_POST['save']){save();}

function getPOST(){
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $branchfrid; global $positionid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $divisionid;global $companyid;
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;global $row7;
		
		global $skill;global $health; global $certific; global $education; global $lang; global $experien;
		global $environ; global $specializ; global $role; global $nation; global $ethnic; global $religion;
		global $agerange1; global $agerange2; global $highrange1; global $highrange2; global $weightrange1;
		global $weightrange2; global $duties; global $gender;

		$titleid=$_POST['titleid'];
		$titlename=$_POST['titlename'];
		$branchfrid=$_POST['branchfrid'];
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$positionid=$_POST['positionid'];
	
		$row1=$_POST["row1"];
		$row2=$_POST["row2"];
		$row3=$_POST["row3"];
		$row4=$_POST["row4"];
		$row5=$_POST["row5"];
		$row6=$_POST["row6"];
		$row7=$_POST["row7"];
	
		for ($i=1;$i<=$row1;$i++){
	  		$duties[$i]=$_POST["duties".$i];
		}
	
		for ($i=1;$i<=$row2;$i++){
	 		 $skill[$i]=$_POST["skill".$i];
		}
	
		for ($i=1;$i<=$row3;$i++){
	  		$health[$i]=$_POST["health".$i];
		}
	
		for ($i=1;$i<=$row4;$i++){
	  		$certific[$i]=$_POST["certific".$i];
		}
	
		for ($i=1;$i<=$row5;$i++){
	  		$education[$i]=$_POST["education".$i];
		}
		for ($i=1;$i<=$row6;$i++){
	  		$lang[$i]=$_POST["lang".$i];
		}
	
		for ($i=1;$i<=$row7;$i++){
	  		$experien[$i]=$_POST["experien".$i];
		}

		$environ=$_POST['environ'];
		$specializ=$_POST['specializ'];
		$role=$_POST['role'];
		$nation=$_POST['nation'];
		$ethnic=$_POST['ethnic'];
		$religion=$_POST['religion'];
		$agerange1=$_POST['agerange1'];
		$agerange2=$_POST['agerange2'];
		$highrange1=$_POST['highrange1'];
		$highrange2=$_POST['highrange2'];
		$weightrange1=$_POST['weightrange1'];
		$weightrange2=$_POST['weightrange2'];
		$gender=$_POST['gender'];	
		//var_dump($skill);
 	} //end function getPOST(){

	
	function save() {
		global $keico_username; global $now;global $msg;global $titleid;global $titlename;global $branchfrid; global $positionid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $divisionid;global $companyid; global $hasil;
		
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;global $row7;
		
		global $skill;global $health; global $certific; global $education; global $lang; global $experien;
		global $environ; global $specializ; global $role; global $nation; global $ethnic; global $religion;
		global $agerange1; global $agerange2; global $highrange1; global $highrange2; global $weightrange1;
		global $weightrange2; global $duties; global $gender; global $uri;

	
		if (getMyCookies("titleidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("titleidatts");
				$kode_div=explode(",",getMyCookies("divisi"));
				$div=$kode_div[0];
				$comp=getMyCookies("companyid");
				$query="select * from `tbtdivisiona` where `divisionid`='$div' and `branchfrid`='$comp'";
				$s=sql_query($query);
				while($f=sql_fetch_array($s)){
					$div_id =$f['divisionid'].",".$f['divisionname'];
				}
				$kode_dept=explode(",",getMyCookies("deptid"));
				$deptid=$kode_dept[0];
				$qr="select * from `tbtdepta` where `branchfrid`='$div_id' and `companyid`='$comp' and 
				`deptid`='$deptid'";
				$q=sql_query($qr);
				while($r=sql_fetch_array($q)){
					$dept_id=$r['deptid'].",".$r['deptname'];
				}
				$sqlquery="SELECT * FROM `tbttitlea` WHERE `titleid`='$titleid' and `companyid`='$comp' and 
				`branchfrid`='$dept_id' and `division`='$div_id'";
				
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$keyname=$data['titlename'];
				}
				
				if(strtolower($keyid) != strtolower($titleid) && strtolower($dept_id) != strtolower($branchfrid) && strtolower($div_id) != strtolower($divisionid) && strtolower($comp) != strtolower($companyid)) {
					cekID($titleid ,$branchfrid,$divisionid,$companyid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Title ID has used by another title in list..');</script>";
						$msg="Save process fail.. Title ID has used by another title in list..";
					}else{
						deleteROW($keyid,$dept_id,$div_id,$comp);
						insertROW();
					}
				}else{					
					deleteROW($keyid,$dept_id,$div_id,$comp);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($titleid,$branchfrid,$divisionid,$companyid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Title ID has used by another title in list..');</script>";
					$msg="Save process fail.. Title ID has used by another title in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
	  	//$hasil=sql_query($query);
	  	if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $titleid);
				}else{
					Log_User("Update", $hal, getMyCookies("titleidatts")." => ".$titleid);
					
					$query="select * from `tbempinfa` where `titleid` = '$keyid,$keyname' and `companyid`='$companyid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbempinfa` set `titleid` = '".$titleid.",".$titlename."' ";
						$query.="where `titleid` = '$keyid,$keyname' and `companyid`='$companyid' and `divisionid`='$divisionid'
						and `deptid`='$branchfrid'";
						//echo $query;
						sql_query($query);
					}
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlisttitlea.php';</script>";
			}
	 	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}// End function save() {
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $branchfrid; global $positionid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query; global $divisionid; global $companyid; global $hasil;
		
		global $row1;global $row2; global $row3;global $row4;global $row5;global $row6;global $row7;
		
		global $skill;global $health; global $certific; global $education; global $lang; global $experien;
		global $environ; global $specializ; global $role; global $nation; global $ethnic; global $religion;
		global $agerange1; global $agerange2; global $highrange1; global $highrange2; global $weightrange1;
		global $weightrange2; global $duties; global $gender;

		$query="INSERT INTO `tbttitlea` (`titleid`, `titlename`, `branchfrid`, `updated`, `username`,`companyid`,`division`,`positionid`) VALUES ";
		$query.="('$titleid', '$titlename', '$branchfrid', '$now', '$keico_username','$companyid','$divisionid','$positionid')";
		$hasil=sql_query($query);
		
		
	  	if ($hasil)  { 

 		for ($i=1;$i<=$row1;$i++){
			if (!empty($duties[$i])){
				$query="INSERT INTO `tbttitlea_duties` (`titleid`, `titlename`, `duties`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$duties[$i]."', '$now', '$keico_username')";			
	  			sql_query($query);
			}
  		}
	

 		for ($i=1;$i<=$row2;$i++){
			if (!empty($skill[$i])){
				$query="INSERT INTO `tbttitlea_skill` (`titleid`, `titlename`, `skill`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$skill[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row3;$i++){
			if (!empty($health[$i])){
				$query="INSERT INTO `tbttitlea_healthy` (`titleid`, `titlename`, `Healthy`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$health[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row4;$i++){
			if (!empty($certific[$i])){
				$query="INSERT INTO `tbttitlea_certific` (`titleid`, `titlename`, `certific`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$certific[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row5;$i++){
			if (!empty($education[$i])){
				$query="INSERT INTO `tbttitlea_educat` (`titleid`, `titlename`, `educat`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$education[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row6;$i++){
			if (!empty($lang[$i])){
				$query="INSERT INTO `tbttitlea_lang` (`titleid`, `titlename`, `language`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$lang[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row7;$i++){
			if (!empty($experien[$i])){
				$query="INSERT INTO `tbttitlea_experien` (`titleid`, `titlename`, `experien`, `updated`, `username`) VALUES ";
				$query.="('$titleid', '$titlename', '".$experien[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

		$query="INSERT INTO `tbttitlea_attr` (`titleid`, `titlename`, `updated`, `username`, `wrkenvi`, `specializ`, `role`, `gender`, `agerange1`, `agerange2`, `highrange1`, `highrange2`, `weightrange1`, `weightrange2`, `nationality`, `ethnic`, `religion`) VALUES ";
		$query.="('$titleid', '$titlename', '$now', '$keico_username', '$environ', '$specializ', '$role', '$gender', '$agerange1', '$agerange2', '$highrange1', '$highrange2', '$weightrange1', '$weightrange2', '$nation', '$ethnic', '$religion')";
	  	sql_query($query);

		} //End if ($hasil)  { 
	} //End function insertROW()


	function deleteROW($id,$dept,$divisi,$company){
		$query="delete from `tbttitlea` where `titleid` = '$id' and `companyid`='$company' and `branchfrid`='$dept' and `division`='$divisi'";
		sql_query($query);
		
		$query="delete from `tbttitlea_duties` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_skill` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_healthy` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_certific` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_educat` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_lang` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_experien` where `titleid` = '$id'";
		sql_query($query);

		$query="delete from `tbttitlea_attr` where `titleid` = '$id'";
		sql_query($query);

	} //End function deleteROW($id,$dept,$divisi,$company){
	
	function cekID($id,$dept,$divisi,$company){
		global $num;
		
		$Rquery="select * from `tbttitlea` where `titleid` = '$id'  and `companyid`='$company' and `branchfrid`='$dept' and `division`='$divisi'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
?>
<html>
<head>
<title>Tabel -> Title</title>
<?php echo $grabber; ?>	
<script type = "text/javascript" language="javascript">		
	function tanyasave(){		
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
		
	function validData(){
		var a=document.getElementById("titleid").value;	
		var b=document.getElementById("titlename").value;		
		var c=document.getElementById("branchfrid").value;
		var d=document.getElementById("companyid").value;
		var e=document.getElementById("divisionid").value;
		var f=document.getElementById("positionid").value;
		var g=document.getElementById("specializ").value;
		var h=document.getElementById("environ").value;
		var i=document.getElementById("role").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" ){
			alert ("Required data is empty...");
			return false;
		}
	}
</script>
</head>
<body>

<p class="title_top_content">Title</p>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbttitlea.php&action=change">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Title Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Company</strong></td>
        <td width="786"><span style="vertical-align:top;color:#F00000">
          <select name="companyid" id="companyid">
           
            <?php
		  if(!empty($companyids)){
			  $comp=explode(",",$companyids);
 			  $query="select * from `tbtcompanya` where `companyname`='$comp[1]'";
 		  }else {
			  $query="select * from `tbtcompanya`"; 
		  }
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$compName=$r['companyname'];
			$comp=$r['companyid'].",".$r['companyname'];
			$find=array_search($compName,$ArrComp);
			//if($find){
				$ya=($comp==$companyid)?"selected":"";
				//$ya="";
				echo "<option value='$comp' $ya>$compName</option>";  
			//}
		  }
		?>
          </select>
        &nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td><span style="vertical-align:top;color:#F00000">            
        <select name="positionid" id="positionid" onChange="frmTable.submit();">
            <option value=""></option>
            <?php 	
//***************************************************************************************
				$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
				$Rquery=sql_query($sqlquery);
				$n=0;
				while($data=sql_fetch_array($Rquery)){
					$n++;
					$arrPos[$n]=$data['positionid'].",".$data['descr'];
				}
//***************************************************************************************

				for($i=1;$i<=count($arrPos);$i++){ 
					$pos=$arrPos[$i];
					$pos_e=explode(",",$pos);
					$pos_name=$pos_e[1];
					$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
					echo "<option value=\"$pos\" $ya> $pos_name</option>";
				} 
								 
			?>
            </select>
&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
       <tr>
        <td height="27"><strong>Division</strong></td>
        <td><span style="vertical-align:top;color:#F00000">
        <?php
			$positions=@explode(",", $positionid);
			$posid=$positions[0];

		?>

          <select name="divisionid" id="divisionid" onChange="frmTable.submit();">
            <?php 				

				$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$posid' LIMIT 1";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$levelpos=$data['grade'];
				}

				if($levelpos>5){
					echo "<option value=\"\"> All Branch</option>";
				}else{
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
					$Rquery=sql_query($sqlquery);

					while($data=sql_fetch_array($Rquery)){ 
						$divName=$data['divisionname'];
						$div=$data['divisionid'].','.$data['divisionname'];
						$ketemu=array_search($divName,$ArrDiv);
						//if($ketemu){
							$ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
							echo "<option value=\"$div\" $ya>$divName</option>";
						//}
					}
				}
			?>
            </select>
         &nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
        <tr>
          <td height="27"><strong>Department</strong></td>
          <td><select name="branchfrid" id="branchfrid" onChange="frmTable.submit();">
            <?php 
				if($levelpos<=5	&&  trim($posid) != ""){
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$dept=$data['deptid'].','.$data['deptname'];
						$deptName=$data['deptname'];
						$ono=array_search($deptName,$ArrDept);
						//if($ono){
							$ya=(strtolower($dept)== strtolower($branchfrid))?"selected":"";
							echo "<option value=\"$dept\" $ya>$deptName</option>";
						//}
					} 
				}else if(trim($posid)==""){
					echo "<option value=\"\"></option>";
				}else{
					echo "<option value=\"\"> All Branch</option>";
				}
			?>
            </select>
          <span style="vertical-align:top;color:#F00000"> &nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
        <td height="27"><strong>Title ID</strong></td>
        <td><span style="vertical-align:top;color:#F00000">
        
	    <input name="titleid" id="titleid" type="text" value="<?php echo $titleid;?>" size="8">

        &nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Title Name</strong></td>
        <td><span style="vertical-align:top;color:#F00000">
          <input name="titlename" id="titlename" type="text" value="<?php echo $titlename;?>" size="55">
        &nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="15" colspan="2"></td>
      </tr>
    </table>
  <div style="overflow:auto; padding: 0 5px;">
    <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC; border-collapse: collapse;">
      <tr>
        <td width="100%" height="30" class="title_in_box2">Duties and Responsibility</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
            </tr>
          <?php
		  $row1=(intval($row1)==0)?1:intval($row1);
		  for ($i=1;$i<=$row1;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td><input name="duties<?php echo $i;?>" type="text" id="duties<?php echo $i;?>" value="<?php echo $duties[$i];?>" style="width:100%" /></td>
            </tr>
          <?php
		  }
		?>
          </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow1" type="submit" class="button_add" value="Add Row" />
            <input name="delrow1" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row1" id="row1" value="<?php echo $row1;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
    <table width="100%" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC; border-collapse: collapse;">
      <tr>
        <td width="100%" height="30" class="title_in_box2">Skill and Knowledge</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
          </tr>
          <?php
		  $row2=(intval($row2)==0)?1:intval($row2);
		  for ($i=1;$i<=$row2;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td>
            <select name="skill<?php echo $i;?>" id="skill<?php echo $i;?>">
            <option value="<?php echo $skill[$i];?>" selected></option>
            <?php 
		  $query="select * from `tbtskilla`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['skillid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$skill[$i])?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow2" type="submit" class="button_add" value="Add Row" />
            <input name="delrow2" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row2" id="row2" value="<?php echo $row2;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
    <table width="100%" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCCCCC; border-collapse: collapse;">
      <tr>
        <td width="100%" height="30" class="title_in_box2">Health</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
          </tr>
          <?php
		  $row3=(intval($row3)==0)?1:intval($row3);
		  for ($i=1;$i<=$row3;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td>
            <select name="health<?php echo $i;?>" id="health<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbthealtha`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['healthid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$health[$i])?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow3" type="submit" class="button_add" value="Add Row" />
            <input name="delrow3" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row3" id="row3" value="<?php echo $row3;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
    <table width=""100%"" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCCCCC; border-collapse: collapse;">
      <tr>
        <td width="848" height="30" class="title_in_box2">Certification</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
          </tr>
          <?php
		  $row4=(intval($row4)==0)?1:intval($row4);
		  for ($i=1;$i<=$row4;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td>
            <select name="certific<?php echo $i;?>" id="certific<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtcertifica`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['certificid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$certific[$i])?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow4" type="submit" class="button_add" value="Add Row" />
            <input name="delrow4" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row4" id="row4" value="<?php echo $row4;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
    <table width="100%" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCCCCC; border-collapse: collapse;">
      <tr>
        <td width="100%" height="30" bgcolor="#F3F3F3" class="title_in_box2">Education</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
          </tr>
          <?php
		  $row5=(intval($row5)==0)?1:intval($row5);
		  for ($i=1;$i<=$row5;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td>
            <select name="education<?php echo $i;?>" id="education<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbteducationa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['eduid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$education[$i])?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow5" type="submit" class="button_add" value="Add Row" />
            <input name="delrow5" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row5" id="row5" value="<?php echo $row5;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
    <table width="100%" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCCCCC; border-collapse: collapse;">
      <tr>
        <td width="100%" height="30" class="title_in_box2">Language</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
          </tr>
          <?php
		  $row6=(intval($row6)==0)?1:intval($row6);
		  for ($i=1;$i<=$row6;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td>
            <select name="lang<?php echo $i;?>" id="lang<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtlanga`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['langid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$lang[$i])?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow6" type="submit" class="button_add" value="Add Row" />
            <input name="delrow6" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row6" id="row6" value="<?php echo $row6;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
    <table width="100%" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCCCCC; border-collapse: collapse;">
      <tr>
        <td width="100%" height="30" class="title_in_box2">Experience</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="1" bordercolor="#CCCCCC" cellspacing="2" cellpadding="2" style="border-collapse: collapse; border-color: #CCC;">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center"><strong>No</strong></td>
            <td width="95%"><strong>Description</strong></td>
          </tr>
          <?php
		  $row7=(intval($row7)==0)?1:intval($row7);
		  for ($i=1;$i<=$row7;$i++){
		?>
          <tr>
            <td height="27"><?php echo $i;?></td>
            <td>
            <select name="experien<?php echo $i;?>" id="experien<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtexperiena`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['experienid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$experien[$i])?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow7" type="submit" class="button_add" value="Add Row" />
            <input name="delrow7" type="submit" class="button_other" value="Delete Row" />
            <input type="hidden" name="row7" id="row7" value="<?php echo $row7;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <br />
      <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border: 1px solid #CCC; border-collapse: collapse;">
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="125" height="27"><strong>Work Environment</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="environ" id="environ">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtenvirona`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['environid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$environ)?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Specialization</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="specializ" id="specializ">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtspecializa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['specializid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$specializ)?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Task</strong></td>
          <td><select name="role" id="role">
            <option value=""></option>
            <?php 
		  $query="select * from `tbtrolea`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['roleid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$role)?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
          </select>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Gender</strong></td>
          <td><select name="gender" id="gender">
            <option value=""></option>
            <?php
				  	$arrgen=array(1=>"1,Male","2,Female");
					for ($i=1;$i<=count($arrgen);$i++){
						$ya=(strtolower($arrgen[$i])==strtolower($gender))?"selected":"";
						$arrgen_e=explode(",",$arrgen[$i]);
						$arrgenname=$arrgen_e[1];
						echo "<option value='".$arrgen[$i]."' $ya> ".$arrgenname."</option>";
					}
				  ?>
          </select><span style="vertical-align:top;color:#F00000"> &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Age Ranges</strong></td>
          <td><input name="agerange1" id="agerange1" type="text" value="<?php echo $agerange1;?>" size="8" onKeyPress="return NumberOnly(event)"/> 
            to 
            <input name="agerange2" id="agerange2" type="text" value="<?php echo $agerange2;?>" size="8" onKeyPress="return NumberOnly(event)"/> 
          year(s)</td>
        </tr>
        <tr>
          <td height="27"><strong>Height Ranges</strong></td>
          <td><input name="highrange1" id="highrange1" type="text" value="<?php echo $highrange1;?>" size="8" onKeyPress="return NumberOnly(event)"/>
to
  <input name="highrange2" id="highrange2" type="text" value="<?php echo $highrange2;?>" size="8" onKeyPress="return NumberOnly(event)"/> 
  cm(s)</td>
        </tr>
        <tr>
          <td height="27"><strong>Weight Ranges</strong></td>
          <td><input name="weightrange1" id="weightrange1" type="text" value="<?php echo $weightrange1;?>" size="8" onKeyPress="return NumberOnly(event)"/>
to
  <input name="weightrange2" id="weightrange2" type="text" value="<?php echo $weightrange2;?>" size="8" onKeyPress="return NumberOnly(event)"/>
  Kg(s)</td>
        </tr>
        <tr>
          <td height="27"><strong>Nationality</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="nation" id="nation">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtnationa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['nationid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$nation)?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Ethnic</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="ethnic" id="ethnic">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtethnica`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['ethnicid'].",".$r['descr'];
			$comp_name=$r['descr'];
			$ya=($comp==$ethnic)?"selected":"";
		    echo "<option value='$comp' $ya>$comp_name</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Religion</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="religion" id="religion">
              <option value=""></option>
              <?php
				  	$arrrel=array(1=>"1,Islam","2,Kristen","3,Khatolik","4,Hindu","5,Budha");
					for ($i=1;$i<=count($arrrel);$i++){
						$ya=(strtolower($arrrel[$i])==strtolower($religion))?"selected":"";
						$arrrel_e=explode(",",$arrrel[$i]);
						$arrrel_name=$arrrel_e[1];
						echo "<option value='".$arrrel[$i]."' $ya> ".$arrrel_name."</option>";
					}
				  ?>
            </select>
          &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
      </table>
      <br />
  </div>
  </div>
  <div style="width:100%; overflow:hidden"></div>
<div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" class="title_in_box2"></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
		
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add" >
            <input type="submit" name="reload" value="Reload" class="button_other">
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlisttitlea.php'" class="button_delete">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>
