<?php
	session_start();
	
	include "function_file/function_getsys.php";
	require_once "function_file/function_paging.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();		
	
	$now=date('Y-m-d');
	$QUERY="";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_POST["view"]){
		$idr=$_POST['id_job'];
		list($request,$title)=explode(",",$idr);
		if (strtolower($request)<>"--select--"){
			ProcessData($request);		
			exit;	
		}
	}elseif ($_GET['action']=="change"){
		$idr=$_POST['id_job'];		
		list($kode,$nama)=explode(",",$idr);
		
		if ((strtolower($kode))<>"--select--"){
			$query="select * from `tbrctjobsvacancya` where `requestid`='$kode'";
	
			$s=sql_query($query);
			$f=sql_fetch_array($s);
			$titleid=explode(",",$f['title']);
			$companyid=$f['company'];
			$divisionid=$f['division'];	
			$dept=$f['department'];	
			
	
			$sqlquery="SELECT * FROM `tbttitlea` WHERE `titleid`='$titleid[0]' and `companyid`='$companyid' and 
			`branchfrid`='$dept' and `division`='$divisionid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				$titlename=$data['titlename'];
			}
			
			$sqlquery="SELECT * FROM `tbttitlea_skill` WHERE `titleid`='$titleid[0]' ";
			$Rquery=sql_query($sqlquery);
			$row2=0;
			while($data=sql_fetch_array($Rquery)){
				if ($titleid<>''){
					$row2++;
					$skill[$row2]=$data['skill'];
					$skillpoint[$row2]=$data['point'];
				}
			}
	
			$sqlquery="SELECT * FROM `tbttitlea_healthy` WHERE `titleid`='$titleid[0]' ";
			$Rquery=sql_query($sqlquery);
			$row3=0;
			while($data=sql_fetch_array($Rquery)){
				if ($titleid<>''){
					$row3++;
					$health[$row3]=$data['Healthy'];
					$healthpoint[$row3]=$data['point'];
				}
			}
	
			$sqlquery="SELECT * FROM `tbttitlea_certific` WHERE `titleid`='$titleid[0]' ";
			$Rquery=sql_query($sqlquery);
			$row4=0;
			while($data=sql_fetch_array($Rquery)){
				if ($titleid<>''){
					$row4++;
					$certific[$row4]=$data['certific'];
					$certificpoint[$row4]=$data['point'];
				}
			}
	
			$sqlquery="SELECT * FROM `tbttitlea_educat` WHERE `titleid`='$titleid[0]' ";
			$Rquery=sql_query($sqlquery);
			$row5=0;
			while($data=sql_fetch_array($Rquery)){
				if ($titleid<>''){
					$row5++;
					$education[$row5]=$data['educat'];
					$educationpoint[$row5]=$data['point'];
				}
			}
	
			$sqlquery="SELECT * FROM `tbttitlea_lang` WHERE `titleid`='$titleid[0]' ";
			$Rquery=sql_query($sqlquery);
			$row6=0;
			while($data=sql_fetch_array($Rquery)){
				if ($titleid<>''){
					$row6++;
					$lang[$row6]=$data['language'];
					$langpoint[$row6]=$data['point'];
				}
			}
	
			$sqlquery="SELECT * FROM `tbttitlea_experien` WHERE `titleid`='$titleid[0]' ";
			$Rquery=sql_query($sqlquery);
			$row7=0;
			while($data=sql_fetch_array($Rquery)){
				if ($titleid<>''){
					$row7++;
					$experien[$row7]=$data['experien'];
					$experienpoint[$row7]=$data['point'];
				}
			}
		}
	}
	
	function ProcessData($request){		
		global $arrdata; 
		global $arrdataskill; 
		global $arrdatahealth; 
		global $arrdatacertific; 
		global $arrdataeducat; 
		global $arrdatalang;
		global $arrdataexperien; 
		global $arrdatanilai;
		
		//get titlename
		$query="select * from `tbrctjobsvacancya` where `requestid`='$request'";
		$s=sql_query($query);
		$f=sql_fetch_array($s);
		$titleid=explode(",",$f['title']);
		$_SESSION["titleid"]= $f['title'];	

		$row2=$_POST['row2'];$row3=$_POST['row3'];$row4=$_POST['row4'];$row5=$_POST['row5'];$row6=$_POST['row6'];$row7=$_POST['row7'];
		for ($i=1;$i<=$row2;$i++){
			$skillg[$i]=$_POST["skill".$i];
			$skillpointg[$i]=$_POST["skillpoint".$i];
			sql_query("update `tbttitlea_skill` set `point`='$skillpointg[$i]' WHERE `titleid`='$titleid[0]' and `titlename`='$titleid[1]' and `skill`='$skillg[$i]'");			
		}
		
		for ($i=1;$i<=$row3;$i++){
			$healthg[$i]=$_POST["health".$i];
			$healthpointg[$i]=$_POST["healthpoint".$i];
			sql_query("update `tbttitlea_healthy` set `point`='$healthpointg[$i]' WHERE `titleid`='$titleid[0]' and `titlename`='$titleid[1]' and `Healthy`='$healthg[$i]'");
		}
		
		for ($i=1;$i<=$row4;$i++){
			$certificg[$i]=$_POST["certific".$i];
			$certificpointg[$i]=$_POST["certificpoint".$i];
			sql_query("update `tbttitlea_certific` set `point`='$certificpointg[$i]' WHERE `titleid`='$titleid[0]' and `titlename`='$titleid[1]' and `certific`='$certificg[$i]'");
		}
		
		for ($i=1;$i<=$row5;$i++){
			$educatg[$i]=$_POST["education".$i];
			$educatpointg[$i]=$_POST["educationpoint".$i];
			sql_query("update `tbttitlea_educat` set `point`='$educatpointg[$i]' WHERE `titleid`='$titleid[0]' and `titlename`='$titleid[1]' and `educat`='$educatg[$i]'");
		}
		
		for ($i=1;$i<=$row6;$i++){
			$langg[$i]=$_POST["lang".$i];
			$langpointg[$i]=$_POST["langpoint".$i];
			sql_query("update `tbttitlea_lang` set `point`='$langpointg[$i]' WHERE `titleid`='$titleid[0]' and `titlename`='$titleid[1]' and `language`='$langg[$i]'");
		}
		
		for ($i=1;$i<=$row7;$i++){
			list($kode,$nama)=explode(",",$_POST["experien".$i]);
			
			$experieng[$i]=$nama;
			$experienpointg[$i]=$_POST["experienpoint".$i];
			sql_query("update `tbttitlea_experien` set `point`='$experienpointg[$i]' WHERE `titleid`='$titleid[0]' and `titlename`='$titleid[1]' and `experien`='$kode,$nama'");	
		}
		
		//cek ke tabel employee rct berdasarkan jenis pekerjaan yang dilamar
		$n=0;
		$query="SELECT * FROM `tbrctpersinfa` where `requestid`='$request' and (`flags`='0' or `flags` is null or `flags`='')";
		$mys=sql_query($query);
		while ($r=sql_fetch_array($mys)){
			$n++;
			
			$arrdatanilai[$n]=0;
			$empid=$r['empid'];
			$arrdata[$n]=$empid;
			//cek ke tabel skill
			$arrdataskill[$n].=$arrdata[$n]."^_^";
			for ($i=1;$i<=$row2;$i++){				
				$cek="select * from `tbrctskillsa` where `empid`='$empid' and `skills`='$skillg[$i]'";
				$ms=sql_query($cek);
				$rf=sql_fetch_array($ms);
				if ($rf){
					$arrdataskill[$n].=$skillg[$i]."=".$skillpointg[$i]."^_^";	
					$arrdatanilai[$n]+=$skillpointg[$i];	
				}else{
					$arrdataskill[$n].=$skillg[$i]."="."0^_^";
				}
			}			
			
			//cek health dan fisik
			$arrdatahealth[$n].=$arrdata[$n]."^_^";
			for ($i=1;$i<=$row3;$i++){
				$cek="select * from `tbrctsicksa` where `empid`='$empid' and `sicks`='$healthg[$i]'";
				$ms=sql_query($cek);
				$rf=sql_fetch_array($ms);
				if ($rf){
					$arrdatahealth[$n].=$healthg[$i]."=".$healthpointg[$i]."^_^";						
					$arrdatanilai[$n]+=$healthpointg[$i];		
				}else{
					$arrdatahealth[$n].=$healthg[$i]."="."0^_^";			
				}
			}
			//var_dump($arrdatanilai[1]);
			//cek certifikat
			$arrdatacertific[$n].=$arrdata[$n]."^_^";
			for ($i=1;$i<=$row4;$i++){
				$cek="select * from `tbrctcertificatea` where `empid`='$empid' and `certificate `='$certificg[$i]'";
				$ms=sql_query($cek);
				$rf=sql_fetch_array($ms);
				if ($rf){
					$arrdatacertific[$n].=$certificg[$i]."=".$certificpointg[$i]."^_^";							
					$arrdatanilai[$n]+=$certificpointg[$i];	
				}else{
					$arrdatacertific[$n].=$certificg[$i]."="."0^_^";		
				}
			}
			
			//cek education
			$arrdataeducat[$n].=$arrdata[$n]."^_^";
			for ($i=1;$i<=$row5;$i++){
				$cek="select * from `tbrcteducationa` where `empid`='$empid' and `eduid`='$educatg[$i]'";
				$ms=sql_query($cek);
				$rf=sql_fetch_array($ms);
				if ($rf){					
					$arrdataeducat[$n].=$educatg[$i]."=".$educatpointg[$i]."^_^";						
					$arrdatanilai[$n]+=$educatpointg[$i];	
				}else{
					$arrdataeducat[$n].=$educatg[$i]."="."0^_^";		
				}
			}
			
			//cek language
			$arrdatalang[$n].=$arrdata[$n]."^_^";
			for ($i=1;$i<=$row6;$i++){
				$cek="select * from `tbrctlanguagea` where `empid`='$empid' and `langid`='$langg[$i]'";
				$ms=sql_query($cek);
				$rf=sql_fetch_array($ms);
				if ($rf){
					$arrdatalang[$n].=$langg[$i]."=".$langpointg[$i]."^_^";							
					$arrdatanilai[$n]+=$langpointg[$i];	
				}else{
					$arrdatalang[$n].=$langg[$i]."="."0^_^";		
				}
			}


			//cek experience								
			$arrdataexperien[$n].=$arrdata[$n]."^_^";
			for ($i=1;$i<=$row7;$i++){
				$cek="select * from `tbrctexprhista` where `empid`='$empid'";				
				$ms=sql_query($cek);
				$rf=sql_fetch_array($ms);
				$descr=explode(";",$rf['descr']);
				if ($ms){
					for ($intg=0;$intg<=count($descr);$intg++){						
						if (strtolower($descr[$intg])==strtolower($experieng[$i])){
							$arrdataexperien[$n].=$experieng[$i]."=".$experienpointg[$i]."^_^";								
							$arrdatanilai[$n]+=$experienpointg[$i];								
							break;
						}
					}
				}else{
					$arrdataexperien[$n].=$experieng[$i]."="."0^_^";	
				}
			}//end for experience			
		}	//end while
		
		$_SESSION['arrdata'] = $arrdata;
		$_SESSION["arrdataskill"]= $arrdataskill;
		$_SESSION["arrdatahealth"]= $arrdatahealth;
		$_SESSION["arrdatacertific"]= $arrdatacertific;
		$_SESSION["arrdataeducat"]= $arrdataeducat;
		$_SESSION["arrdatalang"]= $arrdatalang;
		$_SESSION["arrdataexperien"]= $arrdataexperien;
		$_SESSION["arrdatanilai"]= $arrdatanilai;
		

		header("location:".$uri."?menu=rptrctgraderpt.php");
		
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Request Applicant Report</title>
<?php echo $grabber; ?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcREQ").style.display="none";	
		document.getElementById("srcEMP").style.display="none";	
	}
	
	function showDefault2(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcREQ").style.display="block";	
		document.getElementById("srcEMP").style.display="none";		
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcREQ").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id='content' <?php echo $load;?>>
<p class="title_top_content">Applicant Rank</p>
<form name="frmRCT" method="post" action="<?php echo $uri;?>?menu=rptrctgradappta.php&action=change">
  <div id='container'>
    <div style="border:1px solid #CCC; width:900px;">
    <table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td height="27"><Strong>Please Select Vacancy Name:</strong>
          <select name="id_job" id="id_job" onChange="frmRCT.submit();">
          <option>---Select---</option>
            <?php				
			$query="select * from `tbrctjobsvacancya` where (`end_date`>='$now') AND `company_rq`='$companyids'";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				list($kode,$nama)=explode(",",$r['title']);
				$comp=$r['requestid'].",".$nama;
				$comp_name=$r['division'];
				$ya=($comp==$idr)?"selected":"";
				$vacancy_name=$r['request_name'];
				echo "<option value='$comp' $ya>$vacancy_name</option>";  
			}
		?>
          </select></td>
        </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <div>
		<?php		  
		if ($row2>0){
		?>
			<table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC; margin-left:20px">
				<tr>
					<td colspan="3" height="30" class="title_in_box2">Skill and Knowledge</td>
				</tr>
				<tr bgcolor="#F9F9F9">
					<td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0; border-left:0;">
						<strong>No</strong>
					</td>
					<td width="75%" style="border:1px solid #CCCCCC; border-right:0;">
						<strong>Description</strong>
					</td>
					<td style="border:1px solid #CCCCCC; border-right:0;">
						<strong>Point</strong>
					</td>
				</tr>
				<?php
				$row2=(intval($row2)==0)?1:intval($row2);
				
				for ($i=1;$i<=$row2;$i++){
				?>
					<tr>
						<td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0; border-left:0; padding:5px">
							<?php echo $i;?>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							  <?php
								$skill_e=explode(",",$skill[$i]);
								$skill_name=$skill_e[1];
							  ?>
							<input name="skill<?php echo $i;?>" type="text" id="skill<?php echo $i;?>" value="<?php echo $skill_name;?>" readonly="readonly" size="80"/>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							<select name="skillpoint<?php echo $i;?>" id="skillpoint<?php echo $i;?>">               
								<?php 		
								$arrPos=array(1=>"0", "1", "2","3","4","5","6","7","8","9","10"); 
                        
								for($pt=1;$pt<=count($arrPos);$pt++){ 
									$pos=$arrPos[$pt];			
									$ya=($pos==$skillpoint[$i])?"selected":"";
									echo "<option value=\"$pos\" $ya> $pos</option>";
								} 
								?>
							</select>
						</td>
					</tr>
				<?php
				}
				?>
					<input type="hidden" name="row2" id="row2" value="<?php echo $row2;?>" />
				</table>
				<div class="separator" style="height:10px; height:10px"></div>
			<?php 
			}
	
			if ($row3>0){
			?>
				<table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC; margin-left:20px">
					<tr>
						<td colspan="3" height="30" class="title_in_box2">Health</td>
					</tr>
					<tr bgcolor="#F9F9F9">
						<td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0; border-left:0;"><strong>No</strong></td>
						<td width="75%" style="border:1px solid #CCCCCC; border-right:0;"><strong>Description</strong></td>
						<td style="border:1px solid #CCCCCC; border-right:0;"><strong>Point</strong></td>
					</tr>
					<?php
					$row3=(intval($row3)==0)?1:intval($row3);
					
					for ($i=1;$i<=$row3;$i++){
					?>
						<tr>
							<td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0; border-left:0; padding:5px">
								<?php echo $i;?>
							</td>
							<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
								<?php
								$health_e=explode(",",$health[$i]);
								$health_name=$health_e[1];
								?>
								<input name="health<?php echo $i;?>" type="text" id="health<?php echo $i;?>" value="<?php echo $health_name;?>" readonly="readonly" size="80"/> 
							</td>
							<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
								<select name="healthpoint<?php echo $i;?>" id="healthpoint<?php echo $i;?>">
								<?php 		
									$arrPos=array(1=>"0", "1", "2","3","4","5","6","7","8","9","10"); 
								
									for($pt=1;$pt<=count($arrPos);$pt++){ 
										$pos=$arrPos[$pt];			
										$ya=($pos==$healthpoint[$i])?"selected":"";
										echo "<option value=\"$pos\" $ya> $pos</option>";
									} 
								?>
								</select>
							</td>
						</tr>
					<?php
					}
					?>
					<input type="hidden" name="row3" id="row3" value="<?php echo $row3;?>" />
				</table>
				<div class="separator" style="height:10px; height:10px"></div>
				<?php 
			}
	  
			if ($row4>0){
			?>	
				<table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC; margin-left:20px">
					<tr>
						<td height="30" class="title_in_box2" colspan="3">Certificate</td>
					</tr>
					<tr>
						<td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0; border-left:0;">
							<strong>No</strong>
						</td>
						<td width="75%" style="border:1px solid #CCCCCC; border-right:0;">
							<strong>Description</strong>
						</td>
						<td style="border:1px solid #CCCCCC; border-right:0;">
							<strong>Point</strong>
						</td>
					</tr>
					<?php
					$row4=(intval($row4)==0)?1:intval($row4);
			
					for ($i=1;$i<=$row4;$i++){
					?>
					<tr>
						<td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0; border-left:0; padding:5px">
							<?php echo $i;?>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							<?php
								$certific_e=explode(",",$certific[$i]);
								$certific_name=$certific_e[1];
							?>
							<input name="certific<?php echo $i;?>" type="text" id="certific<?php echo $i;?>" value="<?php echo $certific_name;?>" readonly="readonly" size="80"/>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							<select name="certificpoint<?php echo $i;?>" id="certificpoint<?php echo $i;?>">
								<?php 		
								$arrPos=array(1=>"0", "1", "2","3","4","5","6","7","8","9","10"); 
								
								for($pt=1;$pt<=count($arrPos);$pt++){ 
									$pos=$arrPos[$pt];			
									$ya=($pos==$certificpoint[$i])?"selected":"";
									echo "<option value=\"$pos\" $ya> $pos</option>";
								} 
								?>
							</select>  
						</td>
					</tr>
				<?php
					}
				?>
					<input type="hidden" name="row4" id="row4" value="<?php echo $row4;?>" />
				</table>
				<div class="separator" style="height:10px; height:10px"></div>
				<?php 
			}		
			
			if ($row5>0){
			?>
				<table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC; margin-left:20px">
					<tr>
					  <td colspan="3" height="30" class="title_in_box2">Education</td>
					</tr>
					<tr bgcolor="#F9F9F9">
						<td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;">
							<strong>No</strong>
						</td>
						<td width="75%" style="border:1px solid #CCCCCC;">
							<strong>Description</strong>
						</td>
						<td style="border:1px solid #CCCCCC;">
							<strong>Point</strong>
						</td>
					</tr>
					<?php
					$row5=(intval($row5)==0)?1:intval($row5);
					
					for ($i=1;$i<=$row5;$i++){
					?>
						<tr>
							<td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px;">
								<?php echo $i;?>
							</td>
							<td style="border:1px solid #CCCCCC; border-top:0; padding:5px;">
								<input name="education<?php echo $i;?>" type="text" id="education<?php echo $i;?>" value="<?php echo $education[$i];?>" readonly="readonly" size="80"/>
							</td>
							<td style="border:1px solid #CCCCCC; border-top:0; padding:5px;">
								<select name="educationpoint<?php echo $i;?>" id="educationpoint<?php echo $i;?>">
									<?php 		
									$arrPos=array(1=>"0", "1", "2","3","4","5","6","7","8","9","10"); 
							
									for($pt=1;$pt<=count($arrPos);$pt++){ 
										$pos=$arrPos[$pt];			
										$ya=($pos==$educationpoint[$i])?"selected":"";
										echo "<option value=\"$pos\" $ya> $pos</option>";
									} 
									?>
								</select>  
							</td>
						</tr>
					<?php
					}
					?>
					<input type="hidden" name="row5" id="row5" value="<?php echo $row5;?>" />
				</table>
			<?php 
			}	
		
		if ($row6>0){
		?>
			<table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC; margin-left:20px">
				<tr>
					<td height="30" colspan="3" class="title_in_box2">Language</td>
				</tr>
				<tr>
					<td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0; border-left:0;">
						<strong>No</strong>
					</td>
					<td width="75%" style="border:1px solid #CCCCCC; border-right:0;">
						<strong>Description</strong>
					</td>
					<td style="border:1px solid #CCCCCC; border-right:0;">
						<strong>Point</strong>
					</td>
				</tr>
				<?php
				$row6=(intval($row6)==0)?1:intval($row6);
		  
				for ($i=1;$i<=$row6;$i++){
				?>
					<tr>
						<td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0; border-left:0; padding:5px">
							<?php echo $i;?>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							<?php
							$lang_e=explode(",",$lang[$i]);
							$lang_name=$lang_e[1];
							?>
							<input name="lang<?php echo $i;?>" type="text" id="lang<?php echo $i;?>" value="<?php echo $lang_name;?>" readonly="readonly" size="80"/>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">		
							<select name="langpoint<?php echo $i;?>" id="langpoint<?php echo $i;?>">
								<?php 		
									$arrPos=array(1=>"0", "1", "2","3","4","5","6","7","8","9","10"); 
									
									for($pt=1;$pt<=count($arrPos);$pt++){ 
										$pos=$arrPos[$pt];			
										$ya=($pos==$langpoint[$i])?"selected":"";
										echo "<option value=\"$pos\" $ya> $pos</option>";
									} 
								?>
							</select>  
						</td>
					</tr>
				<?php
				}
				?>
				<input type="hidden" name="row6" id="row6" value="<?php echo $row6;?>" />
			</table>
			<div class="separator" style="height:10px; height:10px"></div>
		<?php 
		}
		
		if ($row7>0){
		?>
			<table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC; margin-left:20px">
				<tr>
					<td colspan="3" height="30" class="title_in_box2">Experience</td>
				</tr>
				<tr>
					<td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0; border-left:0;">
						<strong>No</strong>
					</td>
					<td width="75%" style="border:1px solid #CCCCCC; border-right:0;">
						<strong>Description</strong>
					</td>
					<td style="border:1px solid #CCCCCC; border-right:0;">
						<strong>Point</strong>
					</td>
				</tr>
				<?php
				$row7=(intval($row7)==0)?1:intval($row7);
		  
				for ($i=1;$i<=$row7;$i++){
				?>
					<tr>
						<td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0; border-left:0; padding:5px">
							<?php echo $i;?>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							<?php
							$experien_e=explode(",",$experien[$i]);
							$experien_name=$experien_e[1];
							?>
							<input name="experien<?php echo $i;?>" type="text" id="experien<?php echo $i;?>" value="<?php echo $experien_name;?>" readonly="readonly" size="80"/>
						</td>
						<td style="border:1px solid #CCCCCC; border-top:0; border-right:0; padding:5px">
							<select name="experienpoint<?php echo $i;?>" id="experienpoint<?php echo $i;?>">
								<?php 		
									$arrPos=array(1=>"0", "1", "2","3","4","5","6","7","8","9","10"); 
									
									for($pt=1;$pt<=count($arrPos);$pt++){ 
										$pos=$arrPos[$pt];			
										$ya=($pos==$experienpoint[$i])?"selected":"";
										echo "<option value=\"$pos\" $ya> $pos</option>";
									} 
								?>
							</select> 
						</td>
					</tr>
					<?php
				}
					?>
              <input type="hidden" name="row7" id="row7" value="<?php echo $row7;?>" />
      </table>
	  <div class="separator" style="height:10px; height:10px"></div>
	  <?php }?>
    </div>
    </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:800px; overflow:hidden">
    <table width="800" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="Match Candidate" onClick="showWait();" /></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printList("frmRCT");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>