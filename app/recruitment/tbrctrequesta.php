<?php
  	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys//buat dapetin company
	//============================
	
	getSystem();	
	clearCOOKIES();//reset cookies title
	
	$valuemenu="tbrctlistrequesta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Log Employee Request For Job Applicant";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$username=getMyCookies("keico_username");
	$get_form=getMyCookies("form");
	$BROWS=1;
	
	if(strtolower($keico_username) == "everyone"){
		$userid=getMyCookies("keico_empid");
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '7' OR (a.`positionid`='SS,Senior Staff' 
				AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
				'$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		if(!$r) $BROWS = 0;
		
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '9' OR (a.`positionid`='SS,Senior Staff' 
				AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
				'$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		if($r) $APPROVED = 1;
		
		$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
		
		if($BROWS == 0) $empid=getMyCookies("keico_empid");
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if (strtolower($username)!="admin"){
		$str="select * from `tbsecusernamea` where `username`='$username'"; //cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys);
		$empid=$dtsec['empid'];	
		
		setAction();
	}
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$uri."?menu=tbrctlistrequesta.php");exit();}	
	
	if($_POST['save']){
		getPOST();
		save();
	}elseif($_GET['action'] =='change'){
		getPOST();
		setAction();
	}elseif(getMyCookies("requestidrct")!=""){
		getCookies_requestid();
	}

	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		setAction();
	}

	if($_GET['action']=="change"){
		if (strtolower($keico_username)=="admin"){
			$empid=str_replace("*","",$_POST["select_emp"]);
		}else{
			$empid=str_replace("*","",$_POST["empid"]);
		}
		
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$positionrequired=str_replace("*","",$_POST["positionrequired"]);
		
		setMyCookies("empidrec", $empid);
		setMyCookies("companyidrec", $companyid);
		setMyCookies("divisionidrec", $divisionid);
		setMyCookies("deptidrec", $deptid);
		setMyCookies("titleidrec", $titleid);
	}
	
	if ($_POST['viewtitle']){
		clearCOOKIES();
		setMyCookies("companyid", $_POST["company"]);
		setMyCookies("divisi", $_POST["division"]);
		setMyCookies("deptid", $_POST["dept"]);
		list($code,$nama)=explode(',',$_POST['title']);
		setMyCookies("titleidatts", $code);	
		
		echo "<script type=\"text/javascript\">";
  		
		if(!empty($_POST['title'])){			
			echo "var myWin=window.open('settings.php?menu=tbttitlea.php', '','height=800, width=900,stoolbar=yes,scrollbars=yes,resizable=yes,');";			
		}			
		echo "</script>";
	}elseif ($_POST['addtitle']){
		clearCOOKIES();
		echo "<script type=\"text/javascript\">";  					
		echo "var myWin=window.open('settings.php?menu=tbttitlea.php', '','height=800, width=900,stoolbar=yes,scrollbars=yes,resizable=yes,');";	
		echo "</script>";
	}
	
	function clearCOOKIES(){
		clearMyCookies("titleidatts");
		clearMyCookies("companyid");
		clearMyCookies("name");
		clearMyCookies("divisi");
		clearMyCookies("deptid");		
	}
	
	function setAction(){
		global $requestid;global $empid;global $name_rq;global $company_rq;global $division_rq;global $dept_rq;
		global $title_rq;global $position_rq; global $companyids; global $keico_username;
		
		if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");	
		
		$query="select * from `tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		
		$name_rq=$row['firstname'];
		$name_rq.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name_rq.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company_rq=$row['companyid'];
		$position_rq=$row['positionid'];
		
		if(strtolower($position_rq) == "001,director"){
			$division_rq="===All Branch===";
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "002,head division"){
			$division_rq=$row['divisionid'];
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "003,head department"){
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
			$title_rq="===All Branch===";
		}else{
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
			$title_rq=$row['titleid'];
		}
	}

	$datepicker=($datepicker==''?$updated:$datepicker);
	$datepicker2=($datepicker2==''?$updated:$datepicker2);

	function getCookies_requestid() {
		global $empid; global $name_rq; global $company_rq; global $position_rq; global $division_rq;
		global $dept_rq; global $title_rq; global $company; global $division; global $dept;
	  	global $title; global $updated; global $username; global $requestid;
	  	global $empstatus; global $numperson; global $rangesal1; global $rangesal2;
		global $datepicker; global $datepicker2; global $description; global $flags; global $positionrequired; global $descr_job; global $requestname;
		global $media; global $publish;global $findid;global $get;
		
		$requestid=getMyCookies("requestidrct");
		$query="select * from `tbrctrequesta` where `requestid`='$requestid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		if ($r){
			$empid=$r['empid'];
			$name_rq=$r['name_rq'];
			$company_rq=$r['company_rq'];
			$position_rq=$r['position_rq'];
			$division_rq=$r['division_rq'];
			$dept_rq=$r['dept_rq'];
			$title_rq=$r['title_rq'];
			$company=ltrim($r['company']);
			$division=ltrim($r['division']);
			$dept=ltrim($r['department']);
			$title=($r['title']);
			$descr_job=$r['descr_job'];
			$updated=$r['updated'];
			$username=$r['username'];
			$empstatus=$r['empstatus'];
			$numperson=$r['numperson'];
			$rangesal1=$r['rangesal1'];
			$rangesal2=$r['rangesal2'];
			$requestname=$r['request_name'];
			$media=$r['media'];
			$publish=$r['publish'];
			$flags=$r['flags'];
			$description=$r['description'];
			$positionrequired=$r['positionrequired'];
			
			$query="SELECT * FROM `tbrctjobsvacancya` where `requestid`='$requestid'"; //lalu cek ke tabel tbrctjobsvacancya
			$mys=sql_query($query);
			$dataf=sql_fetch_array($mys);
			
			$datepicker=$dataf['start_date'];
			$datepicker2=$dataf['end_date'];
			$date_app=$dataf['updated'];
			$get=1;
		} 
	}

	function getPOST(){		
		global $keico_username;global $now;global $msg;global $title; global $dept;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $division;global $company;
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;global $row7;
		global $skill;global $health; global $certific; global $education; global $lang; global $experien;
		global $environ; global $specializ; global $role; global $nation; global $ethnic; global $religion;
		global $agerange1; global $agerange2; global $highrange1; global $highrange2; global $weightrange1;
		global $weightrange2; global $duties; global $datepicker; global $datepicker2;
		global $empid; global $name_rq; global $company_rq; global $position_rq; global $division_rq;
		global $dept_rq; global $title_rq;global $requestid; 
		global $empstatus; global $numperson; global $rangesal1; global $rangesal2;
		global $optstatus; global $description; global $positionrequired; global $descr_job; global $requestname;
		global $media; global $publish; global $education; global $jobPlace; global $gender; global $gender_YearsMin;
		global $sectorExp; global $sectorExp_YearsMin;

		$requestid=(getMyCookies("requestidrct")!="")?getMyCookies("requestidrct"):date("YmdHis");
			
		if (strtolower($keico_username)=="admin"){
			$empid=$_POST['select_emp'];
		}else{
			$empid=$_POST["empid"];
		}
			
		$name_rq=$_POST["name_rq"];
		$company_rq=$_POST["company_rq"];
		$position_rq=$_POST["position_rq"];
		$division_rq=$_POST["division_rq"];
		$dept_rq=$_POST["dept_rq"];
		$title_rq=$_POST["title_rq"];
		$title=$_POST['titleid'];
		$dept=$_POST['deptid'];
		$company=$_POST['companyid'];
		$division=$_POST['divisionid'];
		$positionrequired=$_POST['positionrequired'];
		$empstatus=$_POST['empstatus'];
		$numperson=$_POST['numperson'];
		$rangesal1=$_POST['rangesal1'];
		$rangesal2=$_POST['rangesal2'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$optstatus=$_POST['optstatus'];
		$description=$_POST['description'];
		$descr_job=$_POST['descr_job'];
		$requestname=$_POST['requestname'];
		$media=$_POST['media'];
		$publish=$_POST['publish'];
		$education=$_POST['education'];
		$jobPlace=$_POST['jobPlace'];
		$gender=$_POST['Gender'];
		$gender_YearsMin=$_POST['gender_YearsMin'];
		$sectorExp=$_POST['sectorExp'];
		$sectorExp_YearsMin=$_POST['sectorExp_YearsMin'];
	}

	function save() {		
		global $keico_username;		global $now;			global $msg;			global $num;			global $fndmenu; 
		global $arrmenuupd; 		global $arrmenuwrt;		global $hal; 			global $query;			global $keyname;
		global $title;				global $dept; 			global $division;		global $company;		global $requestid;
		global $empid;				global $name_rq;		global $company_rq;		global $position_rq;	global $division_rq;
		global $dept_rq; 			global $title_rq; 		global $datepicker;		global $datepicker2;  	global $empstatus; 							
		global $numperson; 			global $rangesal1; 		global $rangesal2;		global $optstatus; 		global $description; 
		global $get_form; 			global $positionrequired;	global $companys;		global $divs;			global $depts;
		global $titles;				global $descr_job;		global $requestname; 	global $media; 			global $publish;
		global $BROWS;				global $APPROVED;		global $username;		global $education; 		global $jobPlace; 
		global $gender; 			global $gender_YearsMin;	global $sectorExp; 	global $sectorExp_YearsMin;

		if (getMyCookies("requestidrct")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		}
		$authorized=1;
			
		if ($get_form=="request"){
			if ($authorized==1){
				$query="select * from `tbrctrequesta` where `requestid` = '$requestid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
						
				if($r['flags']<>""){
					$fla=$r['flags'];
				}else{
					$fla="";
				}
				
				if($optstatus=="0"){
					$fla="";
				}
						
				if($r){
					$query="UPDATE `tbrctrequesta` SET `requestid` = '$requestid',`empid` = '$empid',`name_rq` = '$name_rq',";
					$query.="`company_rq` = '$company_rq',`position_rq` = '$position_rq',`division_rq` = '$division_rq',`dept_rq` = '$dept_rq',";
					$query.="`title_rq` = '$title_rq',`company` = '$company',`division` = '$division',`department` = '$dept',`title` = '$title',";
					$query.="`updated` = '$now',`username` = '$keico_username',`empstatus` = '$empstatus',`numperson` = '$numperson',`rangesal1` = '$rangesal1',";
					$query.="`rangesal2` = '$rangesal2',`positionrequired`='$positionrequired',`descr_job`='$descr_job', `date_acc` = '$now', ";
					$query.="`flags` = '$fla', `datefr`= '$_POST[datepicker]', `datetl` = '$_POST[datepicker2]',`request_name`='$requestname', ";
					$query.="`publish`='$publish',`media`='$media'{$UPD},`education`='$education', `jobPlace`='$jobPlace', `gender`='$gender', ";
					$query.="`gender_YearsMin`='$gender_YearsMin', `sectorExp`='$sectorExp', `sectorExp_YearsMin`='$sectorExp_YearsMin' ";
					$query.="WHERE `tbrctrequesta`.`requestid` = '$requestid'";
					sql_query($query);
					
					echo "<script language='javascript'>alert('Save process success..'); window.location='recruitment.php?menu=tbrctlistrequesta.php';</script>";
				}else{
					$query="INSERT INTO `tbrctrequesta` (`requestid`, `empid`, `name_rq`, `company_rq`, `position_rq`, `division_rq`, `dept_rq`, `title_rq`, 
							`company`, `division`, `department`, `title`, `updated`, `username`, `empstatus`, `numperson`, `rangesal1`, 
							`rangesal2`,`positionrequired`,`descr_job`, `date_acc`{$INS1}, `datefr`, `datetl`, `request_name`,`publish`,`media`, `education`, 
							`jobPlace`, `gender`, `gender_YearsMin`, `sectorExp`, `sectorExp_YearsMin`) VALUES ";
					$query.="('$requestid', '$empid', '$name_rq', '$company_rq', '$position_rq', '$division_rq', '$dept_rq', '$title_rq', '$company', '$division', 
							'$dept', '$title', '$now', '$keico_username', '$empstatus', '$numperson', '$rangesal1', '$rangesal2','$positionrequired','$descr_job', ";
					$query.="'$now', '$_POST[datepicker]', '$_POST[datepicker2]','$requestname','$publish','$media', '$education', '$jobPlace', '$gender', ";
					$query.="'$gender_YearsMin', '$sectorExp', '$sectorExp_YearsMin')";
					
					$hasil=sql_query($query);
					if ($hasil)echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbrctlistrequesta.php';</script>";
				}
			}else{
					$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}else{
			if ($authorized==1){
				if ($publish<>0){					
					$query="select * from `tbrctjobsvacancya` where `requestid` = '$requestid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					
					if ($r){
						$query="UPDATE `tbrctjobsvacancya` SET `requestid` = '$requestid',`empid` = '$empid',
						`name_rq` = '$name_rq',`company_rq` = '$company_rq',`position_rq` = '$position_rq',
						`division_rq` = '$division_rq',`dept_rq` = '$dept_rq',`title_rq` = '$title_rq',
						`company` = '$company',`division` = '$division',`department` = '$dept',`title` = '$title',
						`updated` = '$now',`username` = '$keico_username',`empstatus` = '$empstatus',
						`numperson` = '$numperson',`rangesal1` = '$rangesal1',`rangesal2` = '$rangesal2',
						`start_date`='$datepicker',`end_date`='$datepicker2',`positionrequired`='$positionrequired',`descr_job`='$descr_job',`request_name`='$requestname' WHERE 
						`tbrctjobsvacancya`.`requestid` = '$requestid'";
						
						sql_query($query);
					}else{
						$query="INSERT INTO `tbrctjobsvacancya` (`requestid`, `empid`, `name_rq`, `company_rq`, 
						`position_rq`, `division_rq`, `dept_rq`, `title_rq`, `company`, `division`, `department`, `title`, 
						`updated`,`username`, `empstatus`, `numperson`, `rangesal1`, `rangesal2`,`start_date`,`end_date`,`positionrequired`,`descr_job`,`request_name`) VALUES ";
						$query.="('$requestid', '$empid', '$name_rq', '$company_rq', '$position_rq', '$division_rq', '$dept_rq', 
						'$title_rq', '$company', '$division', '$dept', '$title', '$now', '$keico_username', '$empstatus',
						'$numperson', '$rangesal1', '$rangesal2','$datepicker','$datepicker2','$positionrequired','$descr_job','$requestname')";
						
						$hasil=sql_query($query);
					}
				}else{
					$query="delete from `tbrctjobsvacancya` where `requestid` = '$requestid'";
					$mysql=sql_query($query);
				}
				
				$query="update `tbrctrequesta` set`flags`='$optstatus',`description`='$description',
				`approved_by`='$keico_username' WHERE `tbrctrequesta`.`requestid` = '$requestid'";
				
				sql_query($query);
					
				echo "<script language='javascript'>alert('Save process success..'); 
				window.location='".$uri."?menu=tbrctlistjobsvacancya.php';</script>";
			}else{
				$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
	}
	
	function deleteROW($requestid,$empid){
		$query="DELETE FROM `tbrctrequesta` WHERE `tbrctrequesta`.`requestid` = '$requestid' AND `tbrctrequesta`.`empid` = '&empid'";
		
		sql_query($query);
	}
	
	function cekID($requestid,$empid){
		global $num;
		
		$Rquery="SELECT * FROM `tbrctrequesta` WHERE `tbrctrequesta`.`requestid` = '$requestid' AND `tbrctrequesta`.`empid` = '&empid'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}	
?>
<html>
	<head>
		<title>Recruitment -&gt; Employee Request</title>
		<?php echo $grabber; ?>
		<script src="ckeditor/ckeditor.js"></script>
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
				
				if($('#publishNo').val()!=""){
					$('#row_media').attr("style","display:none");	
				};
			});
			
			function tanyasave(){
				var a=document.getElementById("select_emp").value.replace(" ","");		
				var b=document.getElementById("datepicker").value.replace(" ","");
				var c=document.getElementById("datepicker2").value.replace(" ","");
				
				if(a!="" && b!="" && c!=""){
					if(confirm("Are you sure want to process records ?!")){
						return showWait();
					}else{
						return false;	
					}
				}else{
					if(a==""){
						document.getElementById("select_emp").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("select_emp").setAttribute("style","1px solid #CCC");
					}
					
					if(b==""){
						document.getElementById("datepicker").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker").setAttribute("style","1px solid #CCC");
					}
					
					if(c==""){
						document.getElementById("datepicker2").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker2").setAttribute("style","1px solid #CCC");
					}
					
					alert("Required is empty..");
					return false;
				}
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
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
			
			$(function(){
			   $('#addtitle1').colorbox({opacity:0.3});
			});
	
			function display_media(value){
				if(value==1){
					$('#row_media').removeAttr("style");
				}else if(value==2){
					$('#row_media').attr("style","display:none");	
				}
			}
		</script>
	</head>
	<!--FORM============================================================================================================================--->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content"><?php if ($get_form=="request"){?> NEW EMPLOYEE REQUEST <?php }else{?> NEW JOBS VACANCY <?php }?></p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctrequesta.php&action=change">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" class="title_in_box1">Request By</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="299" >
								<?php 
									if (strtolower($username)=="admin" && $get_form=='request'){
								?>	
										<select name="select_emp" id="select_emp" onChange="frmTable.submit();">
											<option value=""></option>
											<?php
												$sql="select * from `tbempinfa` where `companyid`='$companyids' order by firstname";
												$mysql=sql_query($sql);
											
												while ($rr=sql_fetch_array($mysql)){
													$empp=$rr['empid'];
													$nm=$rr['empid'].",".$rr['firstname']." ".$rr['midname']." ".$rr['lastname'];
													$ya=($rr['empid'] == $empid)?"selected":"";
													echo "<option value=\"$empp\" $ya> $nm</option>";
												}
											?>
										</select>
								<?php 
									}else{//login selain admin
								?>
										<input name="empid" readonly  type="text" id="empid" value="<?php echo $empid; ?>" size="22">
								<?php 
									}
										
									if (strtolower(getMyCookies("keico_username"))!="everyone" && $get_form=='request'){
										if($get<>"1"){
								?>
											<input type="button" name="searchemp" id="search" value="search" onClick="showFind();"> 
											<strong style="color:#F00000;">*</strong><?php 
										}
									}
								?>
							</td>
							<td width="163"><strong>Division</strong></td>
							<td width="226"><input name="division_rq" readonly  type="text" id="division_rq" size="34" value="<?php echo $division_rq;?>"></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Name</strong></td>
							<td width="299" ><input name="name_rq" readonly  type="text" id="name_rq" value="<?php echo $name_rq; ?>" size="34"></td>
							<td width="163"><strong>Department</strong></td>
							<td><input name="dept_rq"  readonly="readonly"  type="text" id="dept_rq" size="34" value="<?php echo $dept_rq;?>"></td>
						</tr>
						<tr>
							<td height="25"><strong>Company</strong></td>
							<td><input name="company_rq" readonly  type="text"  id="company_rq" size="34" value="<?php echo $company_rq;?>"></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Position</strong></td>
							<td><input name="position_rq" readonly  type="text"  id="position_rq" size="34" value="<?php echo $position_rq;?>"></td>
							<td>&nbsp;</td>
							<td valign="top">&nbsp;</td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box2">Placement of New Employees <?php if ($get_form=="vacancy")echo "(Request date  ".$updated." )";?></td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<Td height="27"><strong>Vacancy Name</strong></td>
							<td><input name="requestname" type="text" id="requestname" value="<?php echo $requestname;?>" size="40"/></td>
						</tr>
						<tr>
							<td height="27"><strong>Number of Persons</strong></td>
							<td><input name="numperson" type="text" id="numperson" value="<?php echo $numperson; ?>" size="5">&nbsp;person</td>
						</tr>
						<tr>
							<td height="27"><strong>Ranges of Salary</strong></td>
							<td><input name="rangesal1" type="text" id="rangesal1" value="<?php echo $rangesal1; ?>" size="22"> 
								to 
								<input name="rangesal2" type="text" id="rangesal2" value="<?php echo $rangesal2; ?>" size="22"> 
								IDR (Rupiah)<span style="vertical-align:top;color:#F00000"><span style="visibility:hidden"><strong>Request ID
								<input name="requestid" type="text" id="requestid" value="<?php echo $requestid; ?>" size="22" readonly>
								<style="visibility:hidden">auto increment</strong></span></span>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Employee Status</strong></td>
							<td>
								<select name="empstatus" id="empstatus">
									<option value=""></option>
										<?php 
											$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Honorer");
											
											for($i=1; $i <= count($arrStatus); $i++){
												$ya=(strtolower($empstatus)==strtolower($arrStatus[$i]))?"selected":"";
												echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";
											}
										?>
								</select> 
							</td>
						</tr>  
						<tr>
							<td width="148" height="27" valign="middle"><strong>Company</strong></td>
							<td width="682">
								<select name="companyid" id="companyid" onChange="frmTable.submit();">
									<?php 
										$comp= explode(",",$companyids);
										$i=0;
			
										if (!empty($companyids)){
											$sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$comp[$i]'";
										}else{
											$sqlquery="SELECT * FROM `tbtcompanya";
										}
										$Rquery=sql_query($sqlquery);
			
										while($data=sql_fetch_array($Rquery)){ 
											$compName=$data['companyname'];
											$companys=$data['companyid'].','.$data['companyname'];
											$find=array_search($compName,$ArrComp);
											$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
											echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
										}
									?>
								</select>
							</td>
						</tr> 
						<tr>
							<td height="27"><strong>Division</strong></td>
							<td>
								<select name="divisionid" id="divisionid" onChange="frmTable.submit();">
									<option value="">*</option>
									<?php 
										$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
										$Rquery=sql_query($sqlquery);
							
										while($data=sql_fetch_array($Rquery)){ 
											$divName=$data['divisionname'];
											$divs=$data['divisionid'].','.$data['divisionname'];
											$ketemu=array_search($divName,$ArrDiv);
											$ya=(strtolower($divs) == strtolower($division))?"selected":"";
											echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
										} 
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Department</strong></td>
							<td>
								<select name="deptid" id="deptid" onChange="frmTable.submit();">
									<option value="">*</option>
									<?php 
										$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$division' and `companyid`='$companyid' ";
										$Rquery=sql_query($sqlquery);
										
										while($data=sql_fetch_array($Rquery)){ 
											$deptName=$data['deptname'];
											$depts=$data['deptid'].','.$data['deptname'];
											$ono=array_search($deptName,$ArrDept);
											$ya=(strtolower($depts) == strtolower($dept))?"selected":"";
											echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
										} 
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Position</strong></td>
							<td>
								<select name="positionrequired" id="positionrequired">
									<option value=""></option>
									<?php
										$query=sql_query("select * from `tbtpositiona`");
										
										while($r=sql_fetch_array($query)){
											$pos=$r['positionid'].",".$r['descr'];
											$ya=(strtolower($pos) == strtolower($positionrequired))?"selected":"";
											echo "<option value=\"$pos\" $ya> $pos</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Education</strong></td>
							<td>
								<select name="education" id="education">
									<option value=""></option>
									<?php
										$query=sql_query("select * from `tbteducationa`");
										
										while($r=sql_fetch_array($query)){
											$pos=$r['eduid'].",".$r['descr'];
											$ya=(strtolower($pos) == strtolower($positionrequired))?"selected":"";
											echo "<option value=\"$pos\" $ya> $pos</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Job Place</strong></td>
							<td>
								<input type="text" name="jobPlace"/>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Gender</strong></td>
							<td>
								<select name="Gender" id="Gender">
									<option value=""></option>
									 <?php
										$arrgen=array(1=>"1,Male","2,Female");
										for ($i=1;$i<=count($arrgen);$i++){
											$ya=(strtolower($arrgen[$i])==strtolower($genderid))?"selected":"";
											$arrgen_e=explode(",",$arrgen[$i]);
											$arrgen_name=$arrgen_e[1];
											echo "<option value='".$arrgen[$i]."' $ya> ".$arrgen_name."</option>";
										}
									?>
								</select>
								
								&nbsp;&nbsp;&nbsp;
								<strong>Years Min</strong>
								<input type="text" name="gender_YearsMin" id="gender_YearsMin"/>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Sector Experience</strong></td>
							<td>
								<input type="text" name="sectorExp" id="sectorExp"/>
								
								&nbsp;&nbsp;&nbsp;
								<strong>Years Min</strong>
								<input type="text" name="sectorExp_YearsMin" id="sectorExp_YearsMin"/>
							</td>
							
						</tr>
						<tr>
							<?php 
								$ya1=(strtolower($flags) == "approved")?"checked":"";
								$ya2=(strtolower($flags) == "reject")?"checked":"";
								$ya3=(strtolower($flags) == "pending")?"checked":"";
								
								if($flags<>""){
									if($flags=="c"){
										$ya1="checked='checked'";
										$ya2="disabled='disable'";
									}else{
										$ya2="checked='checked'";
										$ya1="disabled='disable'";
									}
							?>
									<td height="27"><strong>Status</strong></td>
									<td>
										<input name="optstatus" type="radio" value="3" <?php echo $ya1;?>>&nbsp;Approved&nbsp;&nbsp;&nbsp;
										<input name="optstatus" type="radio" value="2" <?php echo $ya2;?>>&nbsp;Reject&nbsp;&nbsp;&nbsp;
										<input name="optstatus" type="radio" value="0">&nbsp;Pending&nbsp;&nbsp;&nbsp; 
									</td>
							<?php 
								} 
							?>
						</tr>
						<tr>
							<td height="27"><strong>Start Date</strong></td>
							<td>
								<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();">
								<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> <strong style="color:#F00000;">*</strong> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
								<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();">
								<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'> <strong style="color:#F00000;">*</strong>
							</td>
						</tr>
						<tr style="display:none;">
							<td height="27"><strong>Published</strong></td>
							<td><input  name="publish" type="radio" value="1" onClick="display_media(1)" <?php if($publish==1){ echo "checked='checked'";}?>>&nbsp;Yes&nbsp;&nbsp;<input id="publishNo" type="radio" name="publish" value="0" onClick="display_media(2)" <?php if($publish==0){ echo "checked='checked'";}?>/>&nbsp;No</td>
						</tr>
						<tr id="row_media">
							<td height="27"><strong>Media</strong></td>
							<td><input type="text" name="media" value="<?php echo $media;?>" size="40"/></td>
						</tr>
						<tr>
							<?php 
								if ($get_form=="vacancy"){
							?>		
									<td height="27">Description Apply Status</td>
									<td>
										<input type="text" maxlength="100" name="description" id="description"value="<?php echo $description; ?> " size="100">
									</td>
							<?php 
								} 
							?>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Description Job Vacancy</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<div>
									<textarea   name="descr_job" ><?php echo $descr_job;?></textarea>
									<script>
										CKEDITOR.replace('descr_job');
									</script>
								</div>        
							</td>
						</tr>
				  </table>
				</div>
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td width="912" height="5"></td>
					</tr>
				</table>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden"></div>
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
								<?php 
									$querya="SELECT * FROM `tbrctrequesta` where `requestid` = '" . $requestid . "'";
									$mysqla=sql_query($querya);
									$ra=sql_fetch_array($mysqla);
							
									if(($ra["flags"] == '')||($ra['publish']==0)){
								?>
										<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
								<?php 
										
									}
									
									if ($get_form=="request"){
								?>	
										<input type="submit" name="reload" class="button_other" value="Reload">
										<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbrctlistrequesta.php'">
								<?php 
									}
											
									if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}
								?>
									<span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>                     
							</td>
						</tr>
						<tr>
							<th height="5" class="asADS" scope="row"></th>
						</tr>
					</table>
				</div>
			</div>
		<?php printListEmp("frmTable");?>
		</form>
		<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
	</body>
	<!--END FORM============================================================================================================================--->
</html>