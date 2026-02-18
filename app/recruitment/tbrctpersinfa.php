<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Applicant Form";
	$id_jobs=$_GET['id_emp']; //get id kode lamaran
	
	list($usec, $sec) = explode(" ",microtime());
	
	$usec = (string)$usec;
	$usec = substr ($usec, 3, 4);
	$empidnew=date("YmdHis").$usec;
	$empid=($_GET['id_emp']!="")?$_GET['id_emp']:$empidnew;		
	
	if (getMyCookies('keico_empid')<>''){$empid=getMyCookies('keico_empid');}
	
	if ($_POST['print']){	
		$empid=$_POST['empid'];
		setMyCookies("empidrct", $empid);
		setMyCookies("companyidrct", $companyids);
				
		header("location:recruitment_report.php?menu=rptrctpersinfarpt.php");
		exit;
	}
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$requestid=$_POST['requestid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];
		$firstTitle=$_POST['firstTitle'];
		$lastTitle=$_POST['lastTitle'];
		$datepicker=$_POST['datepicker'];	
		$hometown=$_POST['hometown'];
		$relid=$_POST['relid'];
		$genderid=$_POST['genderid'];
		$address1=$_POST['address1'];
		$city1=$_POST['city1'];
		$email=$_POST['email'];
		$province1=$_POST['province1'];
		$postcode1=$_POST['postcode1'];
		$address2=$_POST['address2'];
		$city2=$_POST['city2'];
		$province2=$_POST['province2'];
		$postcode2=$_POST['postcode2'];
		$maritalid=$_POST['maritalid'];
		$numofchild=intval($_POST['numofchild']);
		$burdofchild=intval($_POST['burdofchild']);
		$hometelp=$_POST['hometelp'];
		$homehp=$_POST['homehp'];
		$homehp2=$_POST['homehp2'];
		$homefax=$_POST['homefax'];
		$weight=floatval($_POST['weight']);
		$height=floatval($_POST['height']);
		$blood=$_POST['blood'];
		$nationality=$_POST['nationality'];
		$ethnic=$_POST['ethnic'];
		$citizenid=$_POST['citizenid'];
		$drvlicenseid=$_POST['drvlicenseid'];
		$blindcolor=$_POST['blindcolor'];
		$positionid=$_POST['positionid'];
		$titleid=$_POST['positionid'];
		$imagedir=$_POST['imagedir'];//poto
		$status1=$_POST['status1'];
		$status2=$_POST['status2'];
		$salary=$_POST['salary'];
		$id_jobs=$_POST['id_jobs'];
		$n = $_POST['n']; //upload file
		$uploaddir = 'applicant_data/';// setting nama folder tempat upload
		$npwp=$_POST['npwp'];
		$email2=$_POST['email2'];
		$nickname=$_POST['nickname'];
		$education_Q1=$_POST['education_Q1'];
		$education_Q2=$_POST['education_Q2'];
		$add_Q1=$_POST['add_Q1'];
		$add_Q2=$_POST['add_Q2'];
		$add_Q3=$_POST['add_Q3'];
		$add_Q4=$_POST['add_Q4'];
		$add_Q5=$_POST['add_Q5'];
		$add_Q6=$_POST['add_Q6'];
		$add_Q7=$_POST['add_Q7'];
		$add_Q8=$_POST['add_Q8'];
		$add_Q9=$_POST['add_Q9'];
		$add_Q10=$_POST['add_Q10'];
		$citizenHomeHp=$_POST['citizenHomeHp'];
		$citizenAddress=$_POST['citizenAddress'];
		$citizenFax=$_POST['citizenFax'];
		$allowance = $_POST['allowance'];
		$datepicker2=$_POST['datepicker2'];
		// $alternateEmail=$_POST['alternateEmail']; 
		
		
		if ($id_jobs<>""){
			$query="SELECT * FROM `tbrctjobsvacancya` where `requestid`='$id_jobs'";			
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$companyids=$r['company'];
			$company_dest=$companyids;
		}
		
		$query="select * from `tbrctpersinfa` where `birthday` = '$datepicker' and `citizenid`='$citizenid' and `requestid`='$id_jobs'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		if ($r){
			if ($r['empid']==$empid){		
				save();	
			}else{
				getID();
				save();
			}
		}else{
			save();
		}
	}else{
		if ($id_jobs<>""){ //get id vacancy (posisi yang dilamar)
			$query="SELECT * FROM `tbrctjobsvacancya` where `requestid`='$id_jobs'";
			$empid=$id_jobs;
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$positionid=$r['positionrequired'];
			$titleid=$r['positionrequired'];	
			$companyids=$r['company'];
			$company_dest=$companyids;
			
			$query="SELECT * FROM `tbrctpersinfa` where  and `empid`='$empid'";//cek deh takutnya sudah pernah masukkan lamaran ke job ini 	 		
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			
			if ($r){
				echo "<script language='javascript'>alert('You`ve applied for this job, please check job applicant in left menu');</script>";
				echo "<script language='javascript'>document.location.href='recruitment.php?menu=tbrctdetjobsvaca.php';</script>";
				$requestid=$r['requestid'];
				$firstname=$r['firstname'];
				$midname=$r['midname'];
				$lastname=$r['lastname'];
				$firstTitle=$r['firstTitle'];
				$lastTitle=$r['lastTitle'];
				$datepicker=$r['birthday'];		
				$hometown=$r['hometown'];
				$relid=$r['relid'];
				$genderid=$r['genderid'];
				$address1=$r['address1'];
				$city1=$r['city1'];
				$email=$r['email'];
				$province1=$r['province1'];
				$postcode1=$r['postcode1'];
				$address2=$r['address2'];
				$city2=$r['city2'];
				$province2=$r['province2'];
				$postcode2=$r['postcode2'];
				$maritalid=$r['maritalid'];
				$numofchild=intval($r['numofchild']);
				$burdofchild=intval($r['burdofchild']);
				$hometelp=$r['hometelp'];
				$homehp=$r['homehp'];
				$homehp2=$r['homeHp2'];
				$homefax=$r['homefax'];
				$weight=floatval($r['weight']);
				$height=floatval($r['height']);
				$blood=$r['blood'];
				$nationality=$r['nationality'];
				$ethnic=$r['ethnic'];
				$citizenid=$r['citizenid'];
				$drvlicenseid=$r['drvlicenseid'];
				$blindcolor=$r['blindcolor'];
				$positionid=$r['positionid'];
				$titleid=$r['positionid'];
				$imagedir=$r['imagedir'];
				$img=$r['imagedir'];
				$status1=$r['status1'];
				$status2=$r['status2'];
				$salary=$r['salary'];
				$npwp=$r['npwp'];
				$email2=$r['alternateEmail'];
				$nickname=$r['panggilan'];
				$education_Q1=$r['education_Q1'];
				$education_Q2=$r['education_Q2'];
				$add_Q1=$r['add_Q1'];
				$add_Q2=$r['add_Q2'];
				$add_Q3=$r['add_Q3'];
				$add_Q4=$r['add_Q4'];
				$add_Q5=$r['add_Q5'];
				$add_Q6=$r['add_Q6'];
				$add_Q7=$r['add_Q7'];
				$add_Q8=$r['add_Q8'];
				$add_Q9=$r['add_Q9'];
				$add_Q10=$r['add_Q10'];
				$citizenHomeHp=$r['citizenHomeHp'];
				$citizenAddress=$r['citizenAddress'];
				$citizenFax=$r['citizenFax'];
				$allowance=$r['allowance'];
				$datepicker2=$r['maritalDate'];
			}
		}else{
			$query="select * from `tbrctpersinfa` where `empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			if($r){
				$requestid=$r['requestid'];
				$firstname=$r['firstname'];
				$midname=$r['midname'];
				$lastname=$r['lastname'];
				$firstTitle=$r['firstTitle'];
				$lastTitle=$r['lastTitle'];
				$datepicker=$r['birthday'];		
				$hometown=$r['hometown'];
				$relid=$r['relid'];
				$genderid=$r['genderid'];
				$address1=$r['address1'];
				$city1=$r['city1'];
				$email=$r['email'];
				$province1=$r['province1'];
				$postcode1=$r['postcode1'];
				$address2=$r['address2'];
				$city2=$r['city2'];
				$province2=$r['province2'];
				$postcode2=$r['postcode2'];
				$maritalid=$r['maritalid'];
				$numofchild=intval($r['numofchild']);
				$burdofchild=intval($r['burdofchild']);
				$hometelp=$r['hometelp'];
				$homehp=$r['homehp'];
				$homehp2=$r['homeHp2'];
				$homefax=$r['homefax'];
				$weight=floatval($r['weight']);
				$height=floatval($r['height']);
				$blood=$r['blood'];
				$nationality=$r['nationality'];
				$ethnic=$r['ethnic'];
				$citizenid=$r['citizenid'];
				$drvlicenseid=$r['drvlicenseid'];
				$blindcolor=$r['blindcolor'];
				$positionid=$r['positionid'];
				$titleid=$r['positionid'];
				$imagedir=$r['imagedir'];
				$img=$r['imagedir'];
				$status1=$r['status1'];
				$status2=$r['status2'];
				$salary=$r['salary'];
				$npwp=$r['npwp'];
				$email2=$r['alternateEmail'];
				$nickname=$r['panggilan'];
				$education_Q1=$r['education_Q1'];
				$education_Q2=$r['education_Q2'];
				$add_Q1=$r['add_Q1'];
				$add_Q2=$r['add_Q2'];
				$add_Q3=$r['add_Q3'];
				$add_Q4=$r['add_Q4'];
				$add_Q5=$r['add_Q5'];
				$add_Q6=$r['add_Q6'];
				$add_Q7=$r['add_Q7'];
				$add_Q8=$r['add_Q8'];
				$add_Q9=$r['add_Q9'];
				$add_Q10=$r['add_Q10'];
				$citizenHomeHp=$r['citizenHomeHp'];
				$citizenAddress=$r['citizenAddress'];
				$citizenFax=$r['citizenFax'];
				$allowance=$r['allowance'];
				$datepicker2=$r['maritalDate'];
				
			}
			if(empty($id_jobs))$id_jobs=getMyCookies("idvacancy"); 
		}
	}

	if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["reqid"];	
	}elseif(strtolower($_GET['action']) == "change"){
		$empid=$_POST['empid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];
		$citizenid=$_POST['citizenid'];
		$positionid=$_POST['positionid'];
		$titleid=$_POST['positionid'];
		$salary=$_POST['salary'];
		$id_request=getMyCookies("idvacancy");
		
		$s="SELECT * FROM `tbrctjobsvacancya` where `requestid`='$id_request'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$dept_rq=$d['department'];	
	}
	
	if($_GET["action"]=="delete"){
		$form=strtolower($_GET["form"]);
		$empid = $_GET['empid'];		
		
		if($form=="certificate"){
			$a=$_GET["certificate"]; $b=$_GET["year"]; $c=$_GET["descr"]; 
			
			$query="delete from `tbrctcertificatea` where `empid`='$_GET[empid]' and `certificate`='$a' and `yearfr`='$b' and ";
			$query.="`descr`='$c'";
			
			sql_query($query);
		}else if($form=="education"){
			$a=$_GET["education"]; $b=$_GET["date1"]; $c=$_GET["date2"]; $d=$_GET["placee"]; $e=$_GET["school"];
			
			$query="delete from `tbrcteducationa` where `empid`='$_GET[empid]' and `eduid`='$a' and `datefr`='$b' and ";
			$query.="`datetl`='$c' and `placee`='$d' and `schooln`='$e'";
			
			sql_query($query);
		}else if($form=="experience"){
			$a=$_GET["company"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["lastposition"];
			
			$query="delete from `tbrctexprhista` where `empid`='$_GET[empid]' and `company`='$a' and `address`='$b' and ";
			$query.="`datefr`='$c' and `datetl`='$d' and `lastposition`='$e'";
			
			sql_query($query);
		}else if($form=="family"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			$query="delete from `tbrctfamilya` where `empid`='$_GET[empid]' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="emergency"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			$query="delete from `tbrctemergencya` where `empid`='$_GET[empid]' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="language"){
			$a=$_GET["lang"]; $b=$_GET["autorithy"]; $c=$_GET["passive"]; $d=$_GET["active"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctlanguagea` where `empid`='$_GET[empid]' and `langid`='$a' and `authority`='$b' and ";
			$query.="`passiveval`='$c' and `activeval`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="other"){
			$a=$_GET["about"]; $b=$_GET["date"]; $c=$_GET["descr"]; 
			
			$query="delete from `tbrctothera` where `empid`='$_GET[empid]' and `about`='$a' and `dateo`='$b' and ";
			$query.="`descr`='$c'";
			
			sql_query($query);
		}else if($form=="sick"){
			$a=$_GET["sick"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctsicksa` where `empid`='$_GET[empid]' and `sicks`='$a' and `address`='$b' and ";
			$query.="`startdate`='$c' and `enddate`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="skill"){
			$a=$_GET["skill"]; $b=$_GET["descr"]; 
			
			$query="delete from `tbrctskillsa` where `empid`='$_GET[empid]' and `skills`='$a' and `descr`='$b'";
			
			sql_query($query);
		}else if($form=="test"){
			$a=$_GET["test"]; $b=$_GET["date"]; $c=$_GET["iq"]; $d=$_GET["technical"]; $e=$_GET["personality"]; $f=$_GET["characteristic"];
			
			$query="delete from `tbrctrecrslta` where `empid`='$_GET[empid]' and `applayfor`='$a' and `daterecr`='$b' and ";
			$query.="`iqtest`='$c' and `technicaltest`='$d' and `personality`='$e' and `varcharacteristic`='$f'";
			sql_query($query);
		}else if($form=="training"){
			$a=$_GET["topic"]; $b=$_GET["provider"]; $c=$_GET["address"]; $d=$_GET["date1"]; $e=$_GET["date2"];
			
			$query="delete from `tbrcttraininga` where `empid`='$_GET[empid]' and `topic`='$a' and `provider`='$b' and ";
			$query.="`address`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			sql_query($query);
		}
	}
	
	$query="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$firstTitle=$r['firstTitle'];
		$lastTitle=$r['lastTitle'];
		$positions=$r['positionid'];
		$titles=$r['titleid'];
		$requestid=$r['requestid'];
		$firstname=$r['firstname'];
		$midname=$r['midname'];
		$lastname=$r['lastname'];		
		$datepicker=$r['birthday'];		
		$hometown=$r['hometown'];
		$relid=$r['relid'];
		$genderid=$r['genderid'];
		$address1=$r['address1'];
		$city1=$r['city1'];
		$email=$r['email'];
		$email2=$r['alternateEmail'];
		$province1=$r['province1'];
		$postcode1=$r['postcode1'];
		$address2=$r['address2'];
		$city2=$r['city2'];
		$province2=$r['province2'];
		$postcode2=$r['postcode2'];
		$maritalid=$r['maritalid'];
		$numofchild=intval($r['numofchild']);
		$burdofchild=intval($r['burdofchild']);
		$hometelp=$r['hometelp'];
		$homehp=$r['homehp'];
		$homehp2=$r['homeHp2'];
		$homefax=$r['homefax'];
		$weight=floatval($r['weight']);
		$height=floatval($r['height']);
		$blood=$r['blood'];
		$nationality=$r['nationality'];
		$ethnic=$r['ethnic'];
		$citizenid=$r['citizenid'];
		$drvlicenseid=$r['drvlicenseid'];
		$blindcolor=$r['blindcolor'];
		$positionid=$r['positionid'];
		$titleid=$r['positionid'];
		$imagedir=$r['imagedir'];
		$img=$r['imagedir'];
		$tes_img=$r['imagedir'];
		$status1=$r['status1'];
		$status2=$r['status2'];
		$salary=$r['salary'];
		$education_Q1=$r['education_Q1'];
		$education_Q2=$r['education_Q2'];
		$add_Q1=$r['add_Q1'];
		$add_Q2=$r['add_Q2'];
		$add_Q3=$r['add_Q3'];
		$add_Q4=$r['add_Q4'];
		$add_Q5=$r['add_Q5'];
		$add_Q6=$r['add_Q6'];
		$add_Q7=$r['add_Q7'];
		$add_Q8=$r['add_Q8'];
		$add_Q9=$r['add_Q9'];
		$add_Q10=$r['add_Q10'];
		$citizenHomeHp=$r['citizenHomeHp'];
		$citizenAddress=$r['citizenAddress'];
		$nickname=$r['panggilan'];
		$npwp=$r['npwp'];
		$citizenFax=$r['citizenFax'];
		$allowance=$r['allowance'];
		$datepicker2=$r['maritalDate'];
	}
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2;global $city1;
		global $province1;global $postcode1;global $city2;global $province2;global $postcode2;global $foto;global $maritalid;
		global $numofchild;global $burdofchild;global $hometelp;global $homehp;global $homefax;global $weight;global $height;
		global $blood;global $nationality;global $ethnic;global $citizenid;global $drvlicenseid;global $hobby;global $eduid;
		global $edudescription;global $guarantee;global $email;global $blindcolor;global $requestid;global $positionid;
		global $titleid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $num;
		global $status1;global $status2;global $salary; global $id_jobs;  global $company_dest; global $imagedir;
		global $n; global $uploaddir; global $uri;global $email2;global $nickname;global $npwp	; global $firstTitle; global $lastTitle;
		global $homehp2; global $education_Q1; global $education_Q2; global $add_Q1; global $add_Q2; global $add_Q3; global $add_Q4;
		global $add_Q5; global $add_Q6; global $add_Q7; global $add_Q8; global $add_Q9; global $add_Q10; global $citizenAddress;
		global $citizenHomeHp; global $citizenFax; global $allowance; global $datepicker2;
		
		
		
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
	  
		$destination="image/picture/applicant/";
		$file_content="";
		$filesave=", ";
	  
		if (!empty($file_name)){
			$tempImg=$_POST["logoImg"];
			$new=$destination . $empid . "." . filetype($tempImg);
			@rename($tempImg, $new);
			$upload=1;
			$temp=true;
		}else{
			$temp=true;	
		}

		if($temp):
			$file_content=$new;
			$filesave=", `imagedir`='$new', ";
			
			
			$query="select * from `tbrctpersinfa` where `birthday` = '$datepicker' and `citizenid`='$citizenid' and `empid`='$empid'";
			
			
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$num=sql_num_rows($mysql);
			if($num=="1"){ //jika empidnya masih sama, berarti bener di edit
				$query="UPDATE `tbrctpersinfa` SET `empid`='$empid',`firstname`='$firstname', `midname`='$midname', ";
				$query.="`lastname`='$lastname', `birthday`='$datepicker', `hometown`='$hometown', `relid`='$relid', ";
				$query.="`genderid`='$genderid', `address1`='$address1', `address2`='$address2', `city1`='$city1', ";
				$query.="`province1`='$province1', `postcode1`='$postcode1', `city2`='$city2', `province2`='$province2', ";
				$query.="`postcode2`='$postcode2', `email`='$email', `maritalid`='$maritalid', `numofchild`='$numofchild', ";
				$query.="`burdofchild`='$burdofchild', `hometelp`='$hometelp', `homehp`='$homehp', `homefax`='$homefax', ";
				$query.="`weight`='$weight', `height`='$height', `blood`='$blood', `nationality`='$nationality', ";
				$query.="`ethnic`='$ethnic'".$filesave."`citizenid`='$citizenid', `drvlicenseid`='$drvlicenseid', ";
				$query.="`blindcolor`='$blindcolor', `positionid`='$positionid', ";
				$query.="`titleid`='$titleid', `status1`='$status1', `status2`='$status2', ";
				$query.="`salary`='$salary', `flags`= '', `date_rc`='$date_rc',`npwp`='$npwp',`alternateEmail`='$email2',";
				$query.="`panggilan`='$nickname', `firstTitle`='$firstTitle', `lastTitle`='$lastTitle', `homeHp2`='$homehp2', ";
				$query.="`education_Q1`='$education_Q1', `education_Q2`='education_Q2', ";
				$query.="`add_Q1`='$add_Q1', `add_Q2`='$add_Q2', `add_Q3`='$add_Q3', `add_Q4`='$add_Q4', ";
				$query.="`add_Q5`='$add_Q5', `add_Q6`='$add_Q6', `add_Q7`='$add_Q7', `add_Q8`='$add_Q8', ";
				$query.="`add_Q9`='$add_Q9', `add_Q10`='$add_Q10', `citizenAddress`='$citizenAddress', `citizenHomeHp`='$citizenHomeHp', ";
				$query.="`citizenFax`='$citizenFax', `allowance`='$allowance', `maritalDate`='$datepicker2' WHERE `citizenid`='$citizenid'";
			}else{
			//echo "Ada";
				$date_rc=date("Y-m-d");
				$query="INSERT INTO `tbrctpersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`, ";
				$query.="`hometown`, `relid`, `genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, ";
				$query.="`city2`, `province2`, `postcode2`, `imagedir`, `maritalid`, `numofchild`, `burdofchild`, `email`, ";
				$query.="`hometelp`, `homehp`, `homefax`, `weight`, `height`, `blood`, `nationality`, `ethnic`, `citizenid`, ";
				$query.="`drvlicenseid`, `blindcolor`, `requestid`, `company_dest`, `positionid`, `titleid`, `status1`, `status2`, ";
				$query.="`salary`, `flags`, `date_rc`,`npwp`,`alternateEmail`,`panggilan`, `firstTitle`, `lastTitle`, `homeHp2`, `education_Q1`, `education_Q2`, ";
				$query.="`add_Q1`, `add_Q2`, `add_Q3`, `add_Q4`, `add_Q5`, `add_Q6`, `add_Q7`, `add_Q8`, `add_Q9`, `add_Q10`, `citizenAddress`, `citizenHomeHp`, `citizenFax`, `allowance`, `maritalDate`) VALUES ('$empid', ";
				$query.="'$firstname', '$midname', '$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', ";
				$query.="'$address2', '$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$file_content', ";
				$query.="'$maritalid', '$numofchild', '$burdofchild', '$email', '$hometelp', '$homehp', '$homefax', '$weight', ";
				$query.="'$height', '$blood', '$nationality', '$ethnic', '$citizenid', '$drvlicenseid', '$blindcolor', '$id_jobs', ";
				$query.="'$company_dest','$positionid', '$titleid', "; 
				$query.="'$status1', '$status2', '$salary', '', '$date_rc', '$npwp', '$email2', '$nickname', '$firstTitle', '$lastTitle', '$homehp2', '$education_Q1', '$education_Q2', ";
				$query.="'$add_Q1', '$add_Q2', '$add_Q3', '$add_Q4', '$add_Q5', '$add_Q6', '$add_Q7', '$add_Q8', '$add_Q9', '$add_Q10', '$citizenAddress', '$citizenHomeHp', '$citizenFax', '$allowance', '$datepicker2')"; 
			}
			
			
			
			
			$hasil=sql_query($query)or die(sql_error());
			
			if ($hasil){ 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
					}else{
						Log_User("Update", $hal, $keyid." => ".$empid);
					}					
					
					for ($i=0; $i<=$n-1; $i++){ //upload file-nya
						$upload=1;
						$fileNamer = $empid."_".$_FILES['userfile'.$i]['name'];   // membaca nama file yang diupload
					  	$fileSizer = $_FILES['userfile'.$i]['size'];	// membaca ukuran file yang diupload			  
					 	$tmpNamer  = $_FILES['userfile'.$i]['tmp_name'];  // nama file temporary yang akan disimpan di server					  
					  	$file_typer=$_FILES['userfile'.$i]['type'];	
					  	$tmpNamers=explode(".", $fileNamer);
						
					  	if(strtolower($tmpNamers[count($tmpNamers) - 1]) == "pdf") { // menggabungkan nama folder dan nama file
					  		$uploaddir="doc/applicant/";
							$file_typer="application/pdf";
						}else if(strtolower($tmpNamers[count($tmpNamers) - 1]) == "doc" || 
						   strtolower($tmpNamers[count($tmpNamers) - 1]) == "docx"){
							$uploaddir="doc/applicant/";
							$file_typer="application/doc";
						}else if(strtolower($file_typer) == "jpeg" || strtolower($file_typer) == "gif" || strtolower($file_typer) == "png" || strtolower($file_typer) == "jpg") {
						   	$uploaddir.="picture/";
						}else{
							$upload=0;
						}
						 
						 if($upload == 1){
					  		$uploadfile = $uploaddir . $fileNamer;	
							
							if ($fileSizer > 0){// proses upload file ke folder 'data'
							  	if (move_uploaded_file($tmpNamer, $uploadfile)){						  
								  	$query="INSERT into `tbrctupload_data` (`USER_CODE`,`FILE_NAME`,`FILE_SIZE`,`FILE_TYPE`)";
								  	$query.=" VALUES('$empid','$uploadfile','$fileSizer','$file_typer')";
								  	sql_query($query);
							  	}else{
								  	echo "File ".$fileName." Upload Failed<br>";
							  	}
						  	}
						}
					}
					
					if($upload == 1){ 
						@unlink("image/picture/applicant/" . $empid . "_temp." . filetype($tempImg));
						@unlink("image/picture/applicant/" . getMyCookies("keico_username") . "_temp." . filetype($tempImg));
					}
					echo "<script language='javascript'>alert('Save process success..'); </script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
		else:
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		endif;
	}

	function GetID(){
		global $r;
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2;global $city1;
		global $province1;global $postcode1;global $city2;global $province2;global $postcode2;global $foto;global $maritalid;
		global $numofchild;global $burdofchild;global $hometelp;global $homehp;global $homefax;global $weight;global $height;
		global $blood;global $nationality;global $ethnic;global $citizenid;global $drvlicenseid;global $hobby;global $eduid;
		global $edudescription;global $guarantee;global $email;global $blindcolor;global $requestid;global $positionid;
		global $titleid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $num;
		global $status1;global $status2;global $salary; global $id_jobs;  global $company_dest; global $imagedir;
		global $firstTitle; global $lastTitle; global $homehp2; global $education_Q1; global $education_Q2;
		global $add_Q1; global $add_Q2; global $add_Q3; global $add_Q4; global $add_Q5; global $add_Q6; global $add_Q7; global $add_Q8;
		global $add_Q9; global $add_Q10; global $citizenAddress; global $citizenHomeHp; global $nickname; global $npwp; global $citizenFax;
		global $allowance; global $datepicker2;
		
		echo "<script language='javascript'>alert('You`ve applied for this job, please check job applicant in left menu');</script>";		
		$requestid=$r['requestid'];
		$firstname=$r['firstname'];
		$midname=$r['midname'];
		$lastname=$r['lastname'];
		$firstTitle=$r['firstTitle'];
		$lastTitle=$r['lastTitle'];
		$datepicker=$r['birthday'];		
		$hometown=$r['hometown'];
		$relid=$r['relid'];
		$genderid=$r['genderid'];
		$address1=$r['address1'];
		$city1=$r['city1'];
		$email=$r['email'];
		$province1=$r['province1'];
		$postcode1=$r['postcode1'];
		$address2=$r['address2'];
		$city2=$r['city2'];
		$province2=$r['province2'];
		$postcode2=$r['postcode2'];
		$maritalid=$r['maritalid'];
		$numofchild=intval($r['numofchild']);
		$burdofchild=intval($r['burdofchild']);
		$hometelp=$r['hometelp'];
		$homehp=$r['homehp'];
		$homehp2=$r['homeHp2'];
		$homefax=$r['homefax'];
		$weight=floatval($r['weight']);
		$height=floatval($r['height']);
		$blood=$r['blood'];
		$nationality=$r['nationality'];
		$ethnic=$r['ethnic'];
		$citizenid=$r['citizenid'];
		$drvlicenseid=$r['drvlicenseid'];
		$blindcolor=$r['blindcolor'];
		$positionid=$r['positionid'];
		$titleid=$r['titleid'];
		$imagedir=$r['imagedir'];
		$img=$r['imagedir'];
		$status1=$r['status1'];
		$status2=$r['status2'];
		$salary=$r['salary'];
		$education_Q1=$r['education_Q1'];
		$education_Q2=$r['education_Q2'];
		$add_Q1=$r['add_Q1'];
		$add_Q2=$r['add_Q2'];
		$add_Q3=$r['add_Q3'];
		$add_Q4=$r['add_Q4'];
		$add_Q5=$r['add_Q5'];
		$add_Q6=$r['add_Q6'];
		$add_Q7=$r['add_Q7'];
		$add_Q8=$r['add_Q8'];
		$add_Q9=$r['add_Q9'];
		$add_Q10=$r['add_Q10'];
		$citizenHomeHp=$r['citizenHomeHp'];
		$citizenAddress=$r['citizenAddress'];
		$npwp=$r['npwp'];
		$citizenFax=$r['citizenFax'];
		$allowance=$r['allowance'];
		$datepicker2=$r['maritalDate'];
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtrctpersinfa` where `empid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}

	if($blindcolor=="c"){$ya1="checked";$ya2="";}else{$ya1="";$ya2="checked";}
  
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 20, date("d"), date("Y")));
?>
<html>
	<head>
		<title>Recruitment -&gt; Applicant Form</title>
		<?php echo $grabber; ?>
		<style type="text/css">
			img{border:0;}
			a:link, a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
		</style>
		<script language="javascript">
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				var container=document.getElementById("container").style;
				wait.visibility="visible";
				wait.top="75px";
				content.visibility="hidden";
				container.visibility="hidden";
			}	
	
			$(function(){
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			});
			
			$(function(){
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			});

	
			$(document).ready(function(){
				$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true,
					fixed: true
				});
			});
	
			function gotoLink(varParam, varPage){
				var linkPage='';
				var uri=document.URL.substr(0, document.URL.indexOf("?"));
			
				if(varPage == 'family'){linkPage='tbrctfamilya.php';}else if(varPage == 'education'){linkPage='tbrcteducationa.php';}else if(varPage == 'training'){linkPage='tbrcttraininga.php';}else if(varPage == 'certificate'){linkPage='tbrctcertificatea.php';}else if(varPage == 'language'){linkPage='tbrctlanguagea.php';}else if(varPage == 'skill'){linkPage='tbrctskilla.php';}else if(varPage == 'experience'){linkPage='tbrctexprhista.php';}else if(varPage == 'sick'){linkPage='tbrctsicka.php';}else if(varPage == 'test'){linkPage='tbrctrslta.php';}else if(varPage == 'other'){linkPage='tbrctothera.php';}else if(varPage == 'emergency'){linkPage='tbrctemergencya.php';}

			
				window.location=uri + "?menu=" + linkPage + "&" + varParam;
			}
	
			function deleteRCD(varParam, varPage){
				if(confirm("Are you sure want to delete this data ?!")){
					window.location='<?php echo $uri; ?>?menu=tbrctpersinfa.php&action=delete&form=' + varPage + "&" + varParam;
				}
			}
	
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
	
			function tanyadel(){
				var empid=document.getElementById("empid").value.replace(" ","");
		  
				if (empid!=""){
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
				var a = document.getElementById("empid").value.replace(" ","");
				var b = document.getElementById("firstname").value.replace(" ","");
				var c = document.getElementById("citizenid").value.replace(" ","");
				var d = document.getElementById("positionid").value.replace(" ","");
				var e = document.getElementById("hometown").value.replace(" ","");
				var f = document.getElementById("datepicker").value.replace(" ","");
				var g = document.getElementById("genderid").value.replace(" ","");
				var h = document.getElementById("nationality").value.replace(" ","");
				var i = document.getElementById("maritalid").value.replace(" ","");
				var j = document.getElementById("homehp").value.replace(" ","");
				var k = document.getElementById("address1").value.replace(" ","");
				var l = document.getElementById("city1").value.replace(" ","");
				var m = document.getElementById("province1").value.replace(" ","");
				var n = document.getElementById("postcode1").value.replace(" ","");
				
				if (a!="" && b!="" && c!="" && d!="" && e!="" && f!="" && g!="" && h!="" && i!="" && j!="" && k!="" && l!="" && m!="" && n!=""){
					if(confirm("Do yo want to save data ?")){
						return cekDate('datepicker');
					}else{
						return false;
					}
				}else{
					if(a==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(b==""){
						document.getElementById("firstname").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("firstname").setAttribute("style","1px solid #CCC");
					}
					
					if(c==""){
						document.getElementById("citizenid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("citizenid").setAttribute("style","1px solid #CCC");
					}
					
					if(d==""){
						document.getElementById("positionid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("positionid").setAttribute("style","1px solid #CCC");
					}
					
					if(e==""){
						document.getElementById("hometown").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("hometown").setAttribute("style","1px solid #CCC");
					}
					
					if(f==""){
						document.getElementById("datepicker").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker").setAttribute("style","1px solid #CCC");
					}
					
					if(g==""){
						document.getElementById("genderid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("genderid").setAttribute("style","1px solid #CCC");
					}
					
					if(h==""){
						document.getElementById("nationality").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("nationality").setAttribute("style","1px solid #CCC");
					}
					
					if(i==""){
						document.getElementById("maritalid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("maritalid").setAttribute("style","1px solid #CCC");
					}
					
					if(j==""){
						document.getElementById("homehp").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("homehp").setAttribute("style","1px solid #CCC");
					}
					
					if(k==""){
						document.getElementById("address1").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("address1").setAttribute("style","1px solid #CCC");
					}
					
					if(l==""){
						document.getElementById("city1").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("city1").setAttribute("style","1px solid #CCC");
					}
					
					if(m==""){
						document.getElementById("province1").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("province1").setAttribute("style","1px solid #CCC");
					}
					
					if(n==""){
						document.getElementById("postcode1").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("postcode1").setAttribute("style","1px solid #CCC");
					}
					alert('Required is empty..');
					return false;
				}
			}
	
			function showDefault(){
				document.getElementById("content").style.visibility="visible";	
				document.getElementById("srcREQ").style.visibility="visible";	
				var likeslide=$(function (){$("#content").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("content").style.visibility="hidden";	
				document.getElementById("srcREQ").style.visibility="visible";	
				var likeslide=$(function (){$("#content").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
			}
	
			function data_copy(){
				if(document.frmTable.copy[0].checked){
					document.frmTable.address2.value=document.frmTable.address1.value;
					document.frmTable.city2.value=document.frmTable.city1.value;
					document.frmTable.province2.value=document.frmTable.province1.value;
					document.frmTable.postcode2.value=document.frmTable.postcode1.value;
					document.frmTable.status2.value=document.frmTable.status1.value;
				}else{
					document.frmTable.address2.value="";
					document.frmTable.city2.value="";
					document.frmTable.province2.value="";
					document.frmTable.postcode2.value="";
					document.frmTable.status2.value="";
				}
			}
	
			function show(){
			   var n = document.frmTable.jumfile.value; //dwdwdw
			   var i;
			   var string = "";
			   
			   for (i=0; i<=n-1; i++){
				  string = string + "Choose File: <input name=\"userfile"+ i + "\" type=\"file\"><br>";
			   }
				
			   
			   document.getElementById('selectfile').innerHTML = string;
			   document.frmTable.n.value = n;
			}
	
			function showUpload(){
				$("div#uploadImg").css("display", "block");
			}
			
			function hideUpload(){
				$("div#uploadImg").css("display", "none");
			}
	
			$(document).ready(function(){
				$("img#imgUpload").click(function(){
					$("input#image").click();
				});
				
				$("input#image").change(function(){
					var formData=new FormData($('#frmTable')[0]);
					var inputs = $("input[type=file]");
					files = [];
					
					for (var i = 0; i < inputs.length; i++){
						files.push(inputs.eq(i).prop("files")[0]);
					}
					
					formData.append("image", files);
					
					$.ajax({
						url: "common/function/uploadImg.php?action=upload&id=applicant",
						type: "POST",
						data: formData,
						success: function(data){
							
							$("img#imgEmployee").attr("src", data);
							$("input#logoImg").val(data);
						},
						contentType: false,
						processData: false
					});
				});
			});	
		</script>
		<style type="text/css">
			#markUpload{
						position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
					}
					
			#imgUpload{
				position: absolute; left: 40px; top: 80px; cursor: pointer;
			}
		</style>	
	</head>
	<!--FORM============================================================================================================================-->
	<body id="content">
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Applicant Form</div>
		<form method="POST" name="frmTable" id="frmTable" action="<?php echo $uri; ?>?menu=tbrctpersinfa.php&action=change" enctype="multipart/form-data">
			<div id='container' style="margin-top:20px; margin-top:20px;">
				<table width="120" border="0" cellspacing="0" cellpadding="0"; style="position:absolute; float:left; margin-left:867px; border-radius: 0 0 15px 15px; border: 1px solid #CCC;  background: #F9F9F9;">
					<tr>
						<td align="center" ><strong>Picture</strong></td>
					</tr>
					<tr>
						<td style="padding:0" align="center" height="135">
							<?php
								if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp'] == "") || (getMyCookies("keico_username")=="admin")){
									$showUpload="showUpload()";
								}else{
									$showUpload="";
								}
							?>
							<img src="<?php echo $tes_img?>" alt="Images Applicant" title="Images Applicant" width="100" height="125" style="border:#CCC 1px solid"  onMouseover="<?php echo $showUpload;?>" id="imgEmployee" />
							<div id="uploadImg" style="display: none;" onMouseOut="hideUpload();">
								<div id="markUpload"></div>
								<img id="imgUpload" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" />
							</div>
						</td>
					</tr>
					<?php 
						$query="select * from `tbrctupload_data` where `USER_CODE`='$empid'";
						$mysql=sql_query($query);
						$rr=sql_num_rows($mysql);
					
						if ($rr){		
							$ii=0;
							while ($rr=sql_fetch_array($mysql)){
								$ii++;			
								$myfile1="Foto Karyawan/".$rr['FILE_NAME'];	
								echo "<tr><td> File Upload ".$ii. " : ";			
								if (strtolower($rr['FILE_TYPE'])=="application/msword"){	//word			
									?><b onClick="window.open('<?php echo $myfile1; ?>', '_new')"><a href="javascript:void(0)" ><img src="images/msword.jpg" width=20 height=20 alt="<?php echo $rr['FILE_NAME']; ?>" title="<?php echo $rr['FILE_NAME']; ?>"></a></b>
									<?php }	elseif(strtolower($rr['FILE_TYPE'])=="application/pdf"){//pdf
									?><b onClick="window.open('<?php echo $myfile1; ?>', '_new')"><a href="javascript:void(0)" ><img src="images/pdf.jpg" width=20 height=20 alt="<?php echo $rr['FILE_NAME']; ?>" title="<?php echo $rr['FILE_NAME']; ?>"></a></b>
									<?php }elseif(strtolower($rr['FILE_TYPE'])=="application/vnd.openxmlformats-officedocument.wordprocessingml.document"){//wordx
									?><b onClick="window.open('<?php echo $myfile1; ?>', '_new')"><a href="javascript:void(0)" ><img src="images/docx.jpg" width=20 height=20 alt="<?php echo $rr['FILE_NAME']; ?>" title="<?php echo $rr['FILE_NAME']; ?>"></a></b>
									<?php }else{
									?><b onClick="window.open('<?php echo $myfile1; ?>', '_new')"><a href="javascript:void(0)" ><img src="images/find.gif" width=20 height=20 alt="<?php echo $rr['FILE_NAME']; ?>" title="<?php echo $rr['FILE_NAME']; ?>"></a></b>
									<?php }
							}
						}
					?>
				</table>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						<tr>
							<td width="145" height="25"><strong>Recruit ID</strong></td>
							<td width="285">
								<input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="34" readonly/>
								<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
							<td width="149">
								<strong>Proposed Position</strong>
							</td>
							<td width="270">
								<?php
									if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
								?>
										<input name="positionid" type="text" id="positionid" value="<?php echo $positionid;?>" readonly>
								<?php
									}else{
								?>
										<select name="positionid" id="positionid">
											<option value=""></option>
											<?php
												$query=sql_query("select * from `tbtpositiona`");
												
												while($r=sql_fetch_array($query)){
													$pos=$r['positionid'].",".$r['descr'];
													$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
													echo "<option value=\"$pos\" $ya> $pos</option>";
												}
											?>
										</select>
								<?php
									}
								?>
								<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						<tr>
							<td width="145" height="25"><strong>First Name</strong></td>
							<td width="285" >
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies("keico_username") <> "admin"))?"readonly":"";	
								?>
								<input <?php echo $readonly;?> name="firstname" onKeyPress="return StringOnly(event)" type="text" id="firstname" value="<?php echo $firstname; ?>" size="34"/>
								<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
							<td width="145" height="25"><strong>Expected Allowance</strong></td>
							<td width="285" >
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies("keico_username") <> "admin"))?"readonly":"";	
								?>
								<input name="allowance"  type="text" id="allowance" value="<?php echo $allowance; ?>" size="34"/>
								<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
							<!--<td width="149"><strong>Proposed Title</strong></td>
							<td>
								<input name="titleid" type="hidden" id="titleid" value="<?php echo $titleid;?>" readonly>
								<?php
									if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"")){
								?>
										<input name="titleid" type="text" id="titleid" value="<?php echo $titleid;?>" readonly>
								<?php
									}else{
								?>
										<select name="titleid" id="titleid">
											<option value=""></option>
											<?php
												$compt=getMyCookies("companyselect_".getMyCookies('keico_username'));
												$query=sql_query("select * from `tbttitlea` where `companyid`='$compt' and `branchfrid`='$dept_rq'");
												
												while($r=sql_fetch_array($query)){
													$pos=$r['titleid'].",".$r['titlename'];
													$ya=(strtolower($pos) == strtolower($titleid))?"selected":"";
													echo "<option value=\"$pos\" $ya> $pos</option>";
												}
											?>
										</select>
								<?php
									}
								?>
							</td>-->
						</tr>
						<tr>
							<td height="25">
								<strong>Mid Name</strong>
							</td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
								?>
								<input <?php echo $readonly;?> name="midname" type="text" onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34"/>
							</td>
							<td>
								<strong>Expected Salary</strong>
							</td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
								?>
								<input <?php echo $readonly;?> name="salary" type="text" id="salary" value="<?php echo $salary; ?>" size="34"/>&nbsp;Rp
							</td>
						</tr>
						
						<tr>
							<td width="145" height="25"><strong>Last Name</strong></td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
								?>
								<input <?php echo $readonly;?> name="lastname" type="text" value="<?php echo $lastname; ?>" size="34"/>
							</td>
							
							<td></td>
							<td valign="top">
								<input class="textbox" type="hidden" name="MAX_FILE_SIZE2" value="100000000">
								<input type="file" name="image" id="image" style="display: none;" />
							</td>
							<input type="text" name="logoImg" id="logoImg" style="display: none;" />
						</tr>
						
						<tr>
							<td width="145" height="25"><strong>First Title</strong></td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
								?>
								<input <?php echo $readonly;?> name="firstTitle" type="text" value="<?php echo $firstTitle; ?>" size="34"/>
							</td>
							<td></td>
							<td valign="top">
								<input class="textbox" type="hidden" name="MAX_FILE_SIZE2" value="100000000">
								<input type="file" name="image" id="image" style="display: none;" />
							</td>
							<input type="text" name="logoImg" id="logoImg" style="display: none;" />
						</tr>
						
						<tr>
							<td width="145" height="25"><strong>Last Title</strong></td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
								?>
								<input <?php echo $readonly;?> name="lastTitle" type="text" value="<?php echo $lastTitle; ?>" size="34"/>
							</td>
							<td></td>
							<td valign="top">
								<input class="textbox" type="hidden" name="MAX_FILE_SIZE2" value="100000000">
								<input type="file" name="image" id="image" style="display: none;" />
							</td>
							<input type="text" name="logoImg" id="logoImg" style="display: none;" />
						</tr>
						
						<tr>
							
					
						<td><strong>Nickname</strong></td>
						<td width="283">
							<?php
								$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
							?>
							<input <?php echo $readonly;?> name="nickname" id="nickname" type="text" value="<?php echo $nickname; ?>" size="34"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
						</td>
							<?php
								if(($_GET['id_emp']==getMyCookies("keico_empid")) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
							?>
									<td><strong>Document Image</strong></td>
									<td>
										<select name="jumfile" onChange="show()">
											<option value="1"></option>	
											<option value="1">1</option>
											<option value="2">2</option>
											<option value="3">3</option>
											<option value="4">4</option>
											<option value="5">5</option>
											<option value="6">6</option>
											<option value="7">7</option>
											<option value="8">8</option>
											<option value="9">9</option>
											<option value="10">10</option>
										</select> 
										Max 2MB (*.jpg *.doc *.docx *.pdf)
									</td>
							<?php
								}
							?>
					<tr>
						<td height="25"><strong>Citizen ID / KTP</strong></td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
								?>
								<input <?php echo $readonly;?> name="citizenid" type="text" id="citizenid" value="<?php echo $citizenid; ?>" size="34"/>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
					</tr>
					<tr>
						<td height="25"><strong>Citizen Home Telp</strong></td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
								?>
								<input <?php echo $readonly;?> name="citizenHomeHp" type="text" id="citizenHomeHp" value="<?php echo $citizenHomeHp; ?>" size="34"/>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
					</tr>
					
					<tr>
						<td height="25"><strong>Citizen Home Fax</strong></td>
							<td>
								<?php
									$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (strtolower(getMyCookies('keico_username'))<>"admin"))?"readonly":"";
								?>
								<input <?php echo $readonly;?> name="citizenFax" type="text" id="citizenFax" value="<?php echo $citizenFax; ?>" size="34"/>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
					</tr>
							
							<tr>
								<td height="25" colspan="2">&nbsp;</td>
								<td colspan="2">
									<input type="hidden" name="MAX_FILE_SIZE" value="20000000" />
									<div id="selectfile"></div>
									<input type="hidden" name="n"/>
								</td>
							</tr>

						</tr>
						<tr>
							<td width="147" height="27" valign="top"><strong>Citizen Address</strong></td>
							<td height="27" colspan="5">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
								<textarea <?php echo $readonly;?> name="citizenAddress" id="citizenAddress" cols="25" rows="3" style="width:97%"><?php echo $citizenAddress; ?></textarea>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						
						<tr>
							<td height="15" colspan="4"></td>
						</tr>
						<tr>
							<Td colspan="4">
								<table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC;">
									<tr>
										<td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 1</td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
									<tr>
										<td width="146" height="27"><strong>Home Town/TTL</strong></td>
										<td width="283">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
											?>
											<input <?php echo $readonly;?> name="hometown" id="hometown" type="text" value="<?php echo $hometown; ?>" size="34"/>
											<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
										</td>
										<td width="151" height="27"><strong>Drive License</strong></td>
										<td width="269">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input name="drvlicenseid" type="text" id="drvlicenseid" value="<?php echo $drvlicenseid;?>" readonly>
											<?PHP
												}else{
											?>	
													<select name="drvlicenseid">
														<option value=""> -</option>
														<?php
															$arrdrive=array(1=>"A","B1","B2","C");
															
															for ($i=1;$i<=count($arrdrive);$i++){
																$ya=($arrdrive[$i]==$drvlicenseid)?"selected":"";
																echo "<option value='".$arrdrive[$i]."' $ya> ".$arrdrive[$i]."</option>";
															}
														?>
													</select>
											<?php
												}
											?>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Birthday</strong></td>
										<td width="283">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
													$readonly="readonly";
													$onFocus="";
													$id="";
												}else{
													$readonly="";
													$onFocus="this.select();";
													$id="datepicker";
												}
												
											?>
											<input <?php echo $readonly;?> type="text" name="datepicker" id="<?php echo $id;?>" value="<?php echo $datepicker;?>" onFocus="<?php echo $onFocus;?>" onKeyPress="return DateValue(event)">
											<img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'"><span style="vertical-align:top;color:#F00000">&nbsp;*</span>
										</td>
										<td height="27"><strong>Marital Status</strong></td>
										<td width="269">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input type="text" name="maritalid" id="maritalid" value="<?php echo $maritalid;?>" readonly />
											<?php
												}else{
											?>
													<select name="maritalid" id="maritalid">
														<option value=""></option>
														<?php
															$arrmarit=array(1=>"1,Single","2,Married","3,Fiance","4,Divorce");
															
															for ($i=1;$i<=count($arrmarit);$i++){
																$ya=($arrmarit[$i]==$maritalid)?"selected":"";
																echo "<option value='".$arrmarit[$i]."' $ya>".$arrmarit[$i]."</option>";
															}
														?>
													</select>
											<?php
												}
											?>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Gender</strong></td>
										<td width="283">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input type="text" name="genderid" id="genderid" value="<?php echo $genderid;?>" readonly />
											<?php
												}else{
											?>
													<select name="genderid" id="genderid">
														<option value=""></option>
														<?php
															$arrgen=array(1=>"1,Male","2,Female");
											
															for ($i=1;$i<=count($arrgen);$i++){
																$ya=($arrgen[$i]==$genderid)?"selected":"";
																echo "<option $ya>".$arrgen[$i]."</option>";
															}
														?>
													</select>
											<?php
												}
											?>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
											
											<td height="27"><strong>Marital Date</strong></td>
										<td width="283">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
													$readonly="readonly";
													$onFocus="";
													$id="";
												}else{
													$readonly="";
													$onFocus="this.select();";
													$id="datepicker2";
												}
												
											?>
											<input <?php echo $readonly;?> type="text" name="datepicker2" id="<?php echo $id;?>" value="<?php echo $datepicker2;?>" onFocus="<?php echo $onFocus;?>" onKeyPress="return DateValue(event)">
											<img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker2').focus();" onMouseOver="this.style.cursor='pointer'"><span style="vertical-align:top;color:#F00000">&nbsp;*</span>
										</td>
										
									</tr>
									<tr>
										<td height="27"><strong>Religion</strong></td>
										<td width="283">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input type="text" name="genderid" id="genderid" value="<?php echo $genderid;?>" readonly />
											<?php
												}else{
											?>
													<select name="relid" id="relid">
														<option value=""></option>
														<?php
															$arrrel=array(1=>"1,Islam","2,Kristen","3,Khatolik","4,Hindu","5,Budha");
														
															for ($i=1;$i<=count($arrrel);$i++){
																$ya=($arrrel[$i]==$relid)?"selected":"";
																echo "<option value='".$arrrel[$i]."' $ya>".$arrrel[$i]."</option>";
															}
														?>
													</select>
											<?php
												}
											?>
										</td>
										<td height="27"><strong>Num Of Child</strong></td>
										<td height="27">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="numofchild" type="text" value="<?php echo $numofchild; ?>" size="5" maxlength="2" style="text-align:right"/>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Weight</strong></td>
										<td width="283">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="weight" type="text" value="<?php echo $weight; ?>" size="5" style="text-align:right"/>
											kg 
										</td>
										<td height="27"><strong>Burd Of Child</strong></td>
										<td height="27">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="burdofchild" type="text" value="<?php echo $burdofchild; ?>" size="5" maxlength="2" style="text-align:right"/>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Height</strong></td>
										<td width="283">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="height" type="text" value="<?php echo $height; ?>" size="5" style="text-align:right"/>
											cm 
										</td>
										<td height="27"><strong>Color Blindness</strong></td>
										<td height="27">
											<?php
												if((($ya1<>"") && ($_GET['id_emp']<>getMyCookies('keico_empid'))) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
											?>
													<input type="radio" name="blindcolor" id="blindcolor" value="c" <?php echo $ya1;?>>
													&nbsp;&nbsp;&nbsp;Yes&nbsp;&nbsp;
											<?php
												}
												
												if((($ya2<>"") && ($_GET['id_emp']<>getMyCookies('keico_empid'))) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
											?>
													<input type="radio" name="blindcolor" id="blindcolor" value="u" <?php echo $ya2;?>>
													&nbsp;&nbsp;&nbsp;No
											<?php
												}
											?>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Blood</strong></td>
										<td width="283">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input type="text" name="blood" id="blood" value="<?php echo $blood;?>" readonly />
											<?php
												}else{
											?>
													<select name="blood" id="blood">
														<option value=""></option>
														<?php
															$arrblood=array(1=>"-","A","B","AB","O");
															
															for ($i=1;$i<=count($arrblood);$i++){
																$ya=($arrblood[$i]==$blood)?"selected":"";
															echo "<option value='".$arrblood[$i]."' $ya>".$arrblood[$i]."</option>";
															}
															?>
													</select>
											<?php
												}
											?>
											<span style="vertical-align :top;color:#F00000">&nbsp;</span>
										</td>
											
											<td height="27"><strong>Email</strong></td>
										<td width="269" height="27">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="email" type="text" id="email" onKeyPress="return EmailValue(event)" value="<?php echo $email; ?>" size="34" maxlength="50"/>
										</td>
										
									</tr>
									<tr>
										<td height="27"><strong>Nationality</strong></td>
										<td width="283">
											<span style="vertical-align:top;color:#F00000">
												<?php
													if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
												?>
														<input type="text" name="nationality" id="nationality" value="<?php echo $nationality;?>" readonly />
												<?php
													}else{
												?>
														<select name="nationality" id="nationality">
															<option value=""></option>
															<?php 
																$query="select * from `tbtnationa`";
																$mysql=sql_query($query);
															  
																while($r=sql_fetch_array($mysql)){
																	$comp=$r['nationid'].",".$r['descr'];
																	$ya=($comp==$nationality)?"selected":"";
																	echo "<option value='$comp' $ya> $comp</option>";  
																}
															?>
														</select>
												<?php
													}
												?>
											</span>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
										</td>
										
										<td height="27"><strong>Home HP 1</strong></td>
										<td height="27">
											<span style="vertical-align:top;color:#F00000">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="homehp" id="homehp" type="text" value="<?php echo $homehp; ?>" size="34" onKeyPress="return NumberOnly(event)"/>
										  &nbsp;*</span>
										</td>
										
										
									</tr>
									<tr>
										<td height="27"><strong>Ethnic</strong></td>
										<td width="283">
											<span style="vertical-align:top;color:#F00000">
												<?php
													if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
												?>
														<input type="text" name="ethnic" id="ethnic" value="<?php echo $ethnic;?>" readonly />
												<?php
													}else{
												?>
														<select name="ethnic" id="ethnic">
															<option value=""></option>
															<?php 
																$query="select * from `tbtethnica`";
																$mysql=sql_query($query);
															  
																while($r=sql_fetch_array($mysql)){
																	$comp=$r['ethnicid'].",".$r['descr'];
																	$ya=($comp==$ethnic)?"selected":"";
																	echo "<option value='$comp' $ya> $comp</option>";  
																}
															?>
														</select>
												<?php
													}
												?>
											</span>
										</td>
										<td height="27"><strong>Home HP 2</strong></td>
										<td height="27">
											<span style="vertical-align:top;color:#F00000">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="homehp2" id="homehp2" type="text" value="<?php echo $homehp2; ?>" size="34" onKeyPress="return NumberOnly(event)"/>
										  &nbsp;*</span>
										</td>
										
									</tr>
									<tr>
										<td><strong>NPWP</strong></td>
										<td width="283">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
											?>
											<input <?php echo $readonly;?> name="npwp" id="npwp" type="text" value="<?php echo $npwp; ?>" size="34"/>
											<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
										</td>
										<td height="27"><strong>Home Fax</strong></td>
										<td height="27">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> name="homefax" type="text" value="<?php echo $homefax; ?>" size="34"/>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Home Telp</strong></td>
										<td height="27">
											<span style="vertical-align:top;color:#F00000">
												<?php
													$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
												?>
												<input <?php echo $readonly;?> name="hometelp" type="text" value="<?php echo $hometelp; ?>" size="34" onKeyPress="return NumberOnly(event)"/>
											</span>
										</td>
										
										<td><strong>Alternate Email</strong></td>
										<td width="283">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";
											?>
											<input <?php echo $readonly;?> name="email2" id="email2" type="text" value="<?php echo $email2; ?>" size="34"/>
											<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
										</td>
									</tr>
									
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
						<Tr>
							<Td colspan="4">
								<table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC;">
									<tr>
										<td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 2</td>
									</tr>
									<tr>
										<td height="10" colspan="4"></td>
									</tr>
									<tr>
										<td width="147" height="27" valign="top"><strong>Permanent Address</strong></td>
										<td height="27" colspan="5">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<textarea <?php echo $readonly;?> name="address1" id="address1" cols="25" rows="3" style="width:97%"><?php echo $address1; ?></textarea>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
										</td>
									</tr>
									<tr>
										<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong></td>
										<td width="281">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> type="text" name="city1" id="city1" value="<?php echo $city1; ?>"/>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
										</td>
										<td width="152">Status</td>
										<td width="269" height="27">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input type="text" name="status1" id="status1" value="<?php echo $status1;?>" readonly />
											<?php
												}else{
											?>
													<select name="status1" id="status1">
														<option value=""></option>
														<?php
															$arrgen=array(1=>"1,Own","2,Parent","2,Contract","2,Board");
															
															for ($i=1;$i<=count($arrgen);$i++){
																$ya=($arrgen[$i]==$status1)?"selected":"";
																echo "<option $ya>".$arrgen[$i]."</option>";
															}
														?>
													</select>
											<?php
												}
											?>
										</td>
									</tr>
									<tr>
										<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
										<td width="281">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> type="text" name="province1" id="province1" value="<?php echo $province1; ?>"/>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
										</td>
										<td width="152">&nbsp;</td>
										<td height="27">&nbsp;</td>
									</tr>
									<tr>
										<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
										<td width="281">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> type="text" name="postcode1" id="postcode1" value="<?php echo $postcode1; ?>" onKeyPress="return NumberOnly(event)"/>
											<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
										</td>
										<td>&nbsp;</td>
										<td height="27">&nbsp;</td>
									</tr>
									<tr>
										<td height="25" colspan="4">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											<?php
												if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
											?>
													<input type="radio" name="copy" value="yes" onClick="data_copy()";> Same as above
													<input type="radio" name="copy" value="no" onClick="data_copy()";> Not Same
											<?php
												}
											?>
										</td>
									</tr>
									<tr>
										<td height="27" valign="top"><strong>Current Address</strong></td>
										<td height="27" colspan="3">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<textarea <?php echo $readonly;?> name="address2" id="address2" cols="25" rows="3" style="width:97%"><?php echo $address2; ?></textarea>
										</td>
									</tr>
									<tr>
										<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong></td>
										<td width="281">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> type="text" name="city2" value="<?php echo $city2; ?>"/>
										</td>
										<td width="152">Status</td>
										<td height="27">
											<?php
												if(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin")){
											?>
													<input type="text" name="status2" id="status2" value="<?php echo $status2;?>" readonly />
											<?php 
												}else{
											?>
													<select name="status2" id="status2">
														<option value=""></option>
														<?php
															$arrgen=array(1=>"1,Own","2,Parent","2,Contract","2,Board");
										
															for ($i=1;$i<=count($arrgen);$i++){
																$ya=($arrgen[$i]==$status2)?"selected":"";
																echo "<option $ya>".$arrgen[$i]."</option>";
															}
														?>
													</select>
											<?php
												}
											?>
										</td>
									</tr>
									<tr>
										<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
										<td width="281">
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> type="text" name="province2" value="<?php echo $province2; ?>"/>
										</td>
										<td width="152">&nbsp;</td>
										<td height="27">&nbsp;</td>
									</tr>
									<tr>
										<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
										<td>
											<?php
												$readonly=(($_GET['id_emp']<>getMyCookies('keico_empid')) && ($_GET['id_emp']<>"") && (getMyCookies('keico_username')<>"admin"))?"readonly":"";	
											?>
											<input <?php echo $readonly;?> type="text" name="postcode2" onKeyPress="return NumberOnly(event)" value="<?php echo $postcode2; ?>"/>
										</td>
										<td width="152">&nbsp;</td>
										<td height="27">&nbsp;</td>
									</tr>
									<tr>
										<td height="27" colspan="4"><span style="color:#F00000;font-weight:bold">* = Require</span></td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="100%" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="844" height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td><p><input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
							  
							  <input type="submit" name="reload" class="button_other" value="Reload">
							  <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbrctlistvacancy.php'">
							  <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							  <span style="color:#F00000;font-weight:bold"><br />
							  </p>
							  <p><span style="color:#F00000;font-weight:bold">PLEASE CLICK &quot;SAVE&quot; TO CONTINUE NEXT LOG DATA ENTRY</p>
							  <p>&nbsp;</p></td>
					  </tr>
					  <tr>
						<td height="5"></td>
					  </tr>
					</table>
				</div>
			</div>
			<input name="id_jobs" type="hidden" id="id_jobs" value="<?php echo $id_jobs; ?>">  
			<div style="clear:both; height:10px;"></div>
			<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctpersinfa.php">
				<div style="border:1px solid #CCC; width:850px; overflow:auto; display:none;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Emergency Information</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php
									if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
								?>
										<a class="iframe" href="<?php echo $uri; ?>?menu=tbrctemergencya.php&id=<?php echo $empid;?>" id="link_content1"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EMERGENCY</span></a><br /><br />
								<?php
									}
								?>
								<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
									<tbody>
										<tr>
											<td>
												<div id="listluar">
													<table  width="100%" border="0" cellpadding="1" cellspacing="0">
														<tbody>
															<tr>
																<td>
																	<div class="listheader">
																		<table width="100%" border="0" cellpadding="0" cellspacing="0">
																			<tbody>
																				<tr>
																					<td width="5" align="center"></td>
																					<td width="25" align="center"></td>
																					<td width="25" align="center"></td>
																					<td width="25" align="center"></td>
																				</tr>
																			</tbody>
																		</table>
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
													<table id="Emergency"  width="100%" border="0" cellpadding="1" cellspacing="0">
														<tbody>
															<Tr>
																<td class="fieldlisth" colspan="2">Action</td>
																<td class="fieldlisth">Name</td>
																<td class="fieldlisth">Status</td>
																<td class="fieldlisth">Address</td>
																<td class="fieldlisth">No. Telp</td>
															</tr>
															<?php
																$count=0;
																$query="Select * From `tbrctemergencya` where `empid` = '$empid' order by `name_family` asc"; 
																$mysql=sql_query($query);
															
																while($r=sql_fetch_array($mysql)){
																	$count++;
															?>
																	<tr>
																		<Td class="fieldlist" align="center">
																			<div style="text-align:center">
																				<a href='<?php echo $uri; ?>?menu=tbrctemergencya.php&id=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>' id="link_edit1<?php echo $count; ?>">
																					<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																				</a>
																			</div>
																		</td>
																		<td class="fieldlist" align="center">
																			<div style="text-align:center">
																				<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'emergency')" onMouseOver="this.cursor.style='pointer'">
																					<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																				</a>
																			</div>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['name_family'];?>"><?php echo $r['name_family'];?>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['status_family'];?>"><?php echo $r['status_family'];?>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['address'];?>"><?php echo $r['address'];?>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>"><?php echo $r['telpnum'];?>
																		</td>
																	</tr>
															<?php
																}
															?>
														</tbody>
													</table>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Family Information</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php
									if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
								?>
										<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctfamilya.php&id=<?php echo $empid;?>' id="link_content2"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD FAMILY</span></a><br />
								<?php
									}
								?>
								<br/>
								<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
									<tbody>
										<tr>
											<td>
												<div id="listluar">
													<table width="100%" border="0" cellpadding="1" cellspacing="0">
														<tbody>
															<tr>
																<td>
																	<div class="listheader">
																		<table width="100%" border="0" cellpadding="0" cellspacing="0">
																			<tbody>
																				<tr>
																					<td width="5" align="center"></td>
																					<td width="25" align="center"></td>
																					<td width="25" align="center"></td>
																					<td width="25" align="center"></td>
																				</tr>
																			</tbody>
																		</table>
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
													<table id="Family" width="100%" border="0" cellpadding="1" cellspacing="0">
														<tbody>
															<Tr>
																<td class="fieldlisth" colspan="2">Action</td>
																<td class="fieldlisth">Name</td>
																<td class="fieldlisth">Status</td>
																<td class="fieldlisth">Address</td>
																<td class="fieldlisth">No. Telp</td>
															</tr>
															<?php
																$count=0;
																$query="Select * From `tbrctfamilya` where `empid` = '$empid' order by `name_family` asc"; 
																$mysql=sql_query($query);
																
																while($r=sql_fetch_array($mysql)){
																	$count++;
															?>
																	<tr>
																		<Td class="fieldlist" align="center">
																			<div style="text-align:center">
																				<a href='<?php echo $uri; ?>?menu=tbrctfamilya.php&id=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>' id="link_edit2<?php echo $count;?>">
																					<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																				</a>
																			</div>
																		</td>
																		<td class="fieldlist" align="center">
																			<div style="text-align:center">
																				<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'">
																					<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																				</a>
																			</div>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t8" id="t15" <?php echo $property2;?> value="<?php echo $r['name_family'];?>"><?php echo $r['name_family'];?>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t8" id="t16" <?php echo $property2;?> value="<?php echo $r['status_family'];?>"><?php echo $r['status_family'];?>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t8" id="t17" <?php echo $property2;?> value="<?php echo $r['address'];?>"><?php echo $r['address'];?>
																		</td>
																		<td class="fieldvalue">
																			<input type="hidden" name="t8" id="t18" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>"><?php echo $r['telpnum'];?>
																		</td>
																	</tr>
															<?php
																}
															?>
														</tbody>
													</table>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Education Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrcteducationa.php&id=<?php echo $empid;?>' id="link_content3"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EDUCATION</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Education" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Education</td>
																	<td class="fieldlisth">Date</td>
																	<td class="fieldlisth">Place</td>
																	<td class="fieldlisth">Institute</td>
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrcteducationa` where `empid` = '$empid' order by `eduid` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																		$edu=@explode(",", $r['eduid']);
																		$eduid= $r['eduid'];
															  ?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrcteducationa.php&id=<?php echo $empid;?>&education=<?php echo $eduid;?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>' id="link_edit3<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $edu[0];?>"><?php echo $edu[0];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"><?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['placee'];?>"><?php echo $r['placee'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['schooln'];?>"><?php echo $r['schooln'];?>
																			</td>
																		</tr>
																<?php
																	}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td>Jelaskan alasan mengapa Anda memilih jurusan tersebut sebagai pilihan kuliah Anda?</td>
							</tr>
							<tr>
								<td><textarea cols="25" name="education_Q1"><?php echo $education_Q1;?></textarea></td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>Sebutkan karya ilmiah yang pernah Anda buat? (Skripsi/tugas akhir/tulisan ilmiah)</td>
							</tr>
							<tr>
								<td><textarea cols="25" name="education_Q2"><?php echo $education_Q2;?></textarea></td>
							</tr>
						</table>
					</div>
					<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Training Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrcttraininga.php&id=<?php echo $empid;?>' id="link_content4"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TRAINING</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Training" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Topic</td>
																	<td class="fieldlisth">Institution Name</td>
																	<td class="fieldlisth">Duration</td>
																	<td class="fieldlisth">Level</td>
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrcttraininga` where `empid` = '$empid' order by `topic` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrcttraininga.php&id=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>' id="link_edit4<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['topic'];?>">
																				<?php echo $r['topic'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['namaLembaga'];?>">
																				<?php echo $r['namaLembaga'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['durasi'];?>">
																				<?php echo $r['durasi'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['level'];?>">
																				<?php echo $r['level'];?>
																			</td>
																		</tr>
																<?php
																	}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Certificate Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctcertificatea.php&id=<?php echo $empid;?>' id="link_content5"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD CERTIFICATE</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Certificate" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Certificate</td>
																	<td class="fieldlisth">Year</td>
																	<td class="fieldlisth">Description</td>
																	
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrctcertificatea` where `empid` = '$empid' order by `certificate` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																		$certifkt=@explode(",", $r['certificate']);
																?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrctcertificatea.php&id=<?php echo $empid;?>&certificate=<?php echo $certifkt[0];?>&year=<?php echo $r['yearfr'];?>' id="link_edit5<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					 <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['certificate'];?>"><?php echo $r['certificate'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['yearfr'];?>"><?php echo $r['yearfr'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>"><?php echo $r['descr'];?>
																			</td>
																		</tr>
																<?php
																	}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					
					
					<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Organization Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctorganizationa.php&id=<?php echo $empid;?>' id="link_content5"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD ORGANIZATION</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Certificate" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Organization Name</td>
																	<td class="fieldlisth">Year</td>
																	<td class="fieldlisth">Position</td>
																	
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrctorganizna` where `empid` = '$empid' order by `organizationName` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																		//$certifkt=@explode(",", $r['certificate']);
																		$organizationName=$r['organizationName'];
																?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrctorganizationa.php&id=<?php echo $empid;?>&organizationName=<?php echo $organizationName;?>&year=<?php echo $r['yearfr'];?>' id="link_edit5<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					 <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&organizationName=<?php echo $r['organizationName'];?>&year=<?php echo $r['yearfr'];?>', 'organization')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['organizationName'];?>"><?php echo $r['organizationName'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['year'];?>"><?php echo $r['year'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['position'];?>"><?php echo $r['position'];?>
																			</td>
																		</tr>
																<?php
																	}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					
					
					<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Language Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctlanguagea.php&id=<?php echo $empid;?>' id="link_content6"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD LANGUAGE</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Language" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Language</td>
																	<td class="fieldlisth">Authority</td>
																	<td class="fieldlisth">Passive</td>
																	<td class="fieldlisth">Active</td>
																	<td class="fieldlisth">Description</td>
																</tr>
																<?php
																$count=0;
																$query="Select * From `tbrctlanguagea` where `empid` = '$empid' order by `langid` asc"; 
																$mysql=sql_query($query);
																while($r=sql_fetch_array($mysql)){
																	$count++;
																	$langs=@explode(",", $r['langid']);
																	$authoritys=@explode(",", $r['authority']);
																?>
																<tr>
																	<Td class="fieldlist" align="center">
																		<div style="text-align:center">
																			<a href='<?php echo $uri; ?>?menu=tbrctlanguagea.php&id=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>' id="link_edit6<?php echo $count;?>">
																				<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																			</a>
																		</div>
																	</td>
																	<td class="fieldlist" align="center">
																		<div style="text-align:center">
																			 <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'">
																				<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																			</a>
																		</div>
																	</td>
																	<td class="fieldvalue">
																		<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $langs[1];?>"><?php echo $langs[1];?>
																	</td>
																	<td class="fieldvalue">
																		<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $authoritys[1];?>"><?php echo $authoritys[1];?>
																	</td>
																	<td class="fieldvalue">
																		<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['passiveval'];?>"><?php echo $r['passiveval'];?>
																	</td>
																	<td class="fieldvalue">
																		<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['activeval'];?>"><?php echo $r['activeval'];?>
																	</td>
																	<td class="fieldvalue">
																		<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['descr'];?>"><?php echo $r['descr'];?>
																	</td>
																</tr>
																<?php
																}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Skills Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctskilla.php&id=<?php echo $empid;?>' id="link_content7"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD SKILLS</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Skill" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Skills</td>
																	<td class="fieldlisth">Description</td>
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrctskillsa` where `empid` = '$empid' order by `skills` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																		$skill=explode(",",$r['skills']);
																?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrctskilla.php&id=<?php echo $empid;?>&skill=<?php echo $skill[0];?>' id="link_edit7<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					   <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&skill=<?php echo $r['skills'];?>&descr=<?php echo $r['descr'];?>', 'skill')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t5" id="t5" <?php echo $property2;?> value="<?php echo $r['skills'];?>"><?php echo $r['skills'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t5" id="t6" <?php echo $property2;?> value="<?php echo $r['descr'];?>"><?php echo $r['descr'];?>
																			</td>
																		</tr>
																<?php
																	}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					<div style="clear:both; height:10px;"></div>
					<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Work Experience Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctexprhista.php&id=<?php echo $empid;?>' id="link_content8"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EXPERIENCE</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Experience" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">Company</td>
																	<td class="fieldlisth">Address</td>
																	<td class="fieldlisth">Date</td>
																	<td class="fieldlisth">Last Position</td>
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrctexprhista` where `empid` = '$empid' order by `company` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrctexprhista.php&id=<?php echo $empid;?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>' id="link_edit8<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['company'];?>"><?php echo $r['company'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['address'];?>"><?php echo $r['address'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"><?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['lastposition'];?>"><?php echo $r['lastposition'];?>
																			</td>
																		</tr>
																<?php
																	}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					<div style="clear:both; height:10px;"></div>
						<div style="border:1px solid #CCC; width:850px; overflow:auto; display:none;">
							<table width="850" border="0" cellspacing="2" cellpadding="2">
								<tr>
									<td height="30" class="title_in_box2">Health &amp; Physical Information</td>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
								<tr>
									<td>
										<?php
											if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
										?>
												<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctsicka.php&id=<?php echo $empid;?>' id="link_content9"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD HEALTH &amp; PHYSICAL</span></a><br />
										<?php
											}
										?>
										<br />
										<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
											<tbody>
												<tr>
													<td>
														<div id="listluar">
															<table width="100%" border="0" cellpadding="1" cellspacing="0">
																<tbody>
																	<tr>
																		<td>
																			<div class="listheader">
																				<table width="100%" border="0" cellpadding="0" cellspacing="0">
																					<tbody>
																						<tr>
																							<td width="5" align="center"></td>
																							<td width="25" align="center"></td>
																							<td width="25" align="center"></td>
																							<td width="25" align="center"></td>
																						</tr>
																					</tbody>
																				</table>
																			</div>
																		</td>
																	</tr>
																</tbody>
															</table>
															<table id="Sick" width="100%" border="0" cellpadding="1" cellspacing="0">
																<tbody>
																	<Tr>
																		<td class="fieldlisth" colspan="2">Action</td>
																		<td class="fieldlisth">Sicks</td>
																		<td class="fieldlisth">Address</td>
																		<td class="fieldlisth">Date</td>
																		<td class="fieldlisth">Description</td>
																	</tr>
																	<?php
																	$count=0;
																	$query="Select * From `tbrctsicksa` where `empid` = '$empid' order by `sicks` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																		$sick=explode(',',$r['sicks']);
																	?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrctsicka.php&id=<?php echo $empid;?>&sick=<?php echo $sick[0];?>' id="link_edit9<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&sick=<?php echo $r['sicks'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['startdate'];?>&date2=<?php echo $r['enddate'];?>&descr=<?php echo $r['descr'];?>', 'sick')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t6" id="t7" <?php echo $property2;?> value="<?php echo $r['sicks'];?>"><?php echo $r['sicks'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t6" id="t8" <?php echo $property2;?> value="<?php echo $r['address'];?>"><?php echo $r['address'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t6" id="t9" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['startdate']))." - ".date("d F Y", strtotime($r['enddate']));?>"><?php echo date("d F Y", strtotime($r['startdate']))." - ".date("d F Y", strtotime($r['enddate']));?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t6" id="t10" <?php echo $property2;?> value="<?php echo $r['descr'];?>"><?php echo $r['descr'];?>
																			</td>
																		</tr>
																	<?php
																	}
																	?>
																</tbody>
															</table>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</td>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
							</table>
						</div>
						<div style="clear:both; height:10px;"></div>
						<div style="border:1px solid #CCC; width:850px; overflow:auto; display:none;">
							<table width="850" border="0" cellspacing="2" cellpadding="2">
								<tr>
									<td height="30" class="title_in_box2">Test Result Information</td>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
								<tr>
									<td>
										<?php
											if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
										?>
												<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctrslta.php&id=<?php echo $empid;?>' id="link_content10"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TEST RESULT</span></a><br />
										<?php
											}
										?>
										<br />
										<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
											<tbody>
												<tr>
													<td>
														<div id="listluar">
															<table width="100%" border="0" cellpadding="1" cellspacing="0">
																<tbody>
																	<tr>
																		<td>
																			<div class="listheader">
																				<table width="100%" border="0" cellpadding="0" cellspacing="0">
																					<tbody>
																						<tr>
																							<td width="5" align="center"></td>
																							<td width="25" align="center"></td>
																							<td width="25" align="center"></td>
																							<td width="25" align="center"></td>
																						</tr>
																					</tbody>
																				</table>
																			</div>
																		</td>
																	</tr>
																</tbody>
															</table>
															<table id="testResult" width="100%" border="0" cellpadding="1" cellspacing="0">
																<tbody>
																	<Tr>
																		<td class="fieldlisth" colspan="2">Action</td>
																		<td class="fieldlisth">Test</td>
																		<td class="fieldlisth">Date</td>
																		<td class="fieldlisth">IQ</td>
																		<td class="fieldlisth">Technical</td>
																		<td class="fieldlisth">Personality</td>
																		<td class="fieldlisth">Character</td>
																	</tr>
																	<?php
																		$count=0;
																		$query="Select * From `tbrctrecrslta` where `empid` = '$empid' order by `applayfor` asc"; 
																		$mysql=sql_query($query);
																		
																		while($r=sql_fetch_array($mysql)){
																			$count++;
																	?>
																			<tr>
																				<Td class="fieldlist" align="center">
																					<div style="text-align:center">
																						 <a href='<?php echo $uri; ?>?menu=tbrctrslta.php&id=<?php echo $empid;?>&test=<?php echo $r['applayfor'];?>&date=<?php echo $r['daterecr'];?>&iq=<?php echo $r['iqtest'];?>&technical=<?php echo $r['technicaltest'];?>&personality=<?php echo $r['personality'];?>&characteristic=<?php echo $r['varcharacteristic'];?>' id="link_edit10<?php echo $count;?>">
																							<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																						</a>
																					</div>
																				</td>
																				<td class="fieldlist" align="center">
																					<div style="text-align:center">
																						 <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&test=<?php echo $r['applayfor'];?>&date=<?php echo $r['daterecr'];?>&iq=<?php echo $r['iqtest'];?>&technical=<?php echo $r['technicaltest'];?>&personality=<?php echo $r['personality'];?>&characteristic=<?php echo $r['varcharacteristic'];?>', 'test')" onMouseOver="this.cursor.style='pointer'">
																							<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																						</a>
																					</div>
																				</td>
																				<td class="fieldvalue">
																					<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['applayfor'];?>"><?php echo $r['applayfor'];?>
																				</td>
																				<td class="fieldvalue">
																					<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y ", strtotime($r['daterecr']));?>"><?php echo date("d F Y ", strtotime($r['daterecr']));?>
																				</td>
																				<td class="fieldvalue">
																					<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['iqtest'];?>"><?php echo $r['iqtest'];?>
																				</td>
																				<td class="fieldvalue">
																					<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['technicaltest'];?>"><?php echo $r['technicaltest'];?>
																				</td>
																				<td class="fieldvalue">
																					<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['personality'];?>"><?php echo $r['personality'];?>
																				</td>
																				<td class="fieldvalue">
																					<input type="hidden" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['characteristic'];?>"><?php echo $r['characteristic'];?>
																				</td>
																			</tr>
																	<?php
																	}
																	?>
																</tbody>
															</table>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</td>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
							</table>
						</div>
						<div style="clear:both; height:10px;"></div>
						<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Others Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<?php
										if(($_GET['id_emp']==getMyCookies('keico_empid')) || ($_GET['id_emp']=="") || (getMyCookies('keico_username')=="admin")){
									?>
											<a class="iframe" href='<?php echo $uri; ?>?menu=tbrctothera.php&id=<?php echo $empid;?>' id="link_content11"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD OTHERS</span></a><br />
									<?php
										}
									?>
									<br />
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																				<tbody>
																					<tr>
																						<td width="5" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																						<td width="25" align="center"></td>
																					</tr>
																				</tbody>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<table id="Others" width="100%" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<Tr>
																	<td class="fieldlisth" colspan="2">Action</td>
																	<td class="fieldlisth">About</td>
																	<td class="fieldlisth">Date</td>
																	<td class="fieldlisth">Description</td>
																</tr>
																<?php
																	$count=0;
																	$query="Select * From `tbrctothera` where `empid` = '$empid' order by `about` asc"; 
																	$mysql=sql_query($query);
																	
																	while($r=sql_fetch_array($mysql)){
																		$count++;
																?>
																		<tr>
																			<Td class="fieldlist" align="center">
																				<div style="text-align:center">
																					<a href='<?php echo $uri; ?>?menu=tbrctothera.php&id=<?php echo $empid;?>&date=<?php echo $r['dateo'];?>' id="link_edit11<?php echo $count;?>">
																						<img src="image/edit.gif" width="17" height="17" align="center" title="Edit Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldlist" align="center">
																				<div style="text-align:center">
																					 <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&about=<?php echo $r['about'];?>&date=<?php echo $r['dateo'];?>&descr=<?php echo $r['descr'];?>', 'other')" onMouseOver="this.cursor.style='pointer'">
																						<img src="image/delete.gif" width="19" height="19" align="center" title="Delete Records" >
																					</a>
																				</div>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['about'];?>"><?php echo $r['about'];?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['dateo']));?>"><?php echo date("d F Y", strtotime($r['dateo']));?>
																			</td>
																			<td class="fieldvalue">
																				<input type="hidden" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>"><?php echo $r['descr'];?>
																			</td>
																		</tr>
																<?php
																}
																?>
															</tbody>
														</table>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					
					<div style="clear:both; height:10px;"></div>
						<div style="border:1px solid #CCC; width:850px; overflow:auto">
						<table width="850" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" class="title_in_box2">Additional Information</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
							<tr>
								<td>
									<table>
										<tr>
											<td colspan="3">Lingkungan kerja mana yang Anda sukai : </td>
										</tr>
										<tr>
											<td><input type="radio" name="add_Q1" value="Kantor" <?php if($add_Q1=="Kantor"){ echo "checked='checked'";}?>/>&nbsp; Kantor</td>
											<td><input type="radio" name="add_Q1" value="Lapangan" <?php if($add_Q1=="Lapangan"){ echo "checked='checked'";}?>/>&nbsp; Lapangan</td>
											<td><input type="radio" name="add_Q1" value="Pabrik" <?php if($add_Q1=="Pabrik"){ echo "checked='checked'";}?>/>&nbsp; Pabrik</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Lingkungan kerja mana yang kurang Anda sukai : </td>
										</tr>
										<tr>
											<td><input type="radio" name="add_Q2" value="Kantor" <?php if($add_Q2=="Kantor"){ echo "checked='checked'";}?>/>&nbsp; Kantor</td>
											<td><input type="radio" name="add_Q2" value="Lapangan" <?php if($add_Q2=="Lapangan"){ echo "checked='checked'";}?>/>&nbsp; Lapangan</td>
											<td><input type="radio" name="add_Q2" value="Pabrik" <?php if($add_Q2=="Pabrik"){ echo "checked='checked'";}?>/>&nbsp; Pabrik</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Apakah Anda pernah mendapatkan panggilan dari instasi yang berwenang?</td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q3" cols="25"><?php echo $add_Q3;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Apakah Anda pernah terlibat kasus kejahatan? </td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q4" cols="25"><?php echo $add_Q4;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Apakah Anda pernah terlibat kasus kejahatan? </td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q5" cols="25"><?php echo $add_Q5;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Apakah Anda bersedia ditempatkan di luar kota? </td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q6" cols="25"><?php echo $add_Q6;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Sebutkan hal yang paling membahagiakan dalam hidup Anda! </td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q7" cols="25"><?php echo $add_Q7;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Sebutkan hal yang paling mengecewakan dalam hidup Anda!</td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q8" cols="25"><?php echo $add_Q8;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Sebutkan 3 hal yang menjadi kelebihan diri Anda!</td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q9" cols="25"><?php echo $add_Q9;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Sebutkan 3 hal yang menjadi kelemahan diri Anda!</td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q10" cols="25"><?php echo $add_Q10;?></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3" height="10"></td>
										</tr>
										<tr>
											<td colspan="3">Catatan lain yang perlu dikemukakan :</td>
										</tr>
										<tr>
											<td colspan="3">
												<textarea  name="add_Q11" cols="25"><?php echo $add_Q11;?></textarea>
											</td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
					
					<span class="asADS">
					<!--<input type="submit" name="print" class="button_other" value="Print Report" >-->
				</span> 
			</form>
		</form>
		<br /><br />
	</body>
	<!--END FORM============================================================================================================================-->
</html>