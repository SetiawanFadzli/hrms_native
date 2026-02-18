<?php 
	session_start(); 
	
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
	include "wdCalendar/wdCalendar/php/functions.php";
	include "function_file/function_crypt.php";
	require_once "Mail.php";

	getSystem();	
	date_default_timezone_set("Asia/Jakarta"); 
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	leaveprocess("lahircutitahunan");//lakukan proses cuti otomatis ya.......by toto
	
	$now=date('Y-m-d');
	$username=getMyCookies("keico_username");
	$keico_empid=getMyCookies("keico_empid");
	$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company
	//echo $comp_select;
	if (empty($comp_select)){
		$ArrComp=Cek_Access_Comp($username);
		$compname=$ArrComp[1];
		
		if (!empty($compname)){
			//karena dapatnya nama pt maka cek ke tabel tbtcompanya
			$query="SELECT * FROM `hr_atts`.`tbtcompanya` where `companyname`='$compname'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);		
			$comp_select=$r["companyid"].",".$r["companyname"];
		}
	}
	
	
	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>
<link rel="stylesheet" type="text/css" href="common/style/jquery.ad-gallery.css">
<script type="text/javascript" src="common/script/jquery.min.js"></script>
<script type="text/javascript" src="common/script/jquery.ad-gallery.js"></script>
<script type="text/javascript" language="Javascript" src="common/script/jquery.fusioncharts.js"></script>
<script language="Javascript" src="JS/FusionCharts.js"></script>

  <script type="text/javascript">
  $(function() {
    var galleries = $('.ad-gallery').adGallery();
    $('#switch-effect').change(
      function() {
        galleries[0].settings.effect = $(this).val();
        return false;
      }
    );
    $('#toggle-slideshow').click(
      function() {
        galleries[0].slideshow.toggle();
        return false;
      }
    );
    $('#toggle-description').click(
      function() {
        if(!galleries[0].settings.description_wrapper) {
          galleries[0].settings.description_wrapper = $('#descriptions');
        } else {
          galleries[0].settings.description_wrapper = false;
        }
        return false;
      }
    );
  });
  </script>

  <style type="text/css">
  * {
	margin: 0;
	padding: 0;
    font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", Verdana, Arial, sans-serif;
    color: #333;
    line-height: 140%;
  }
  
  select, input, textarea {
    font-size: 1em;
  }
  
  body {	  
    font-size: 15px;
    width: 100%;
    height: 100%;
	background: url('images/BckMain.jpg') no-repeat;
	background-size: 80%;
	background-position: center;
  }
  
  h2 {
    margin-top: 1.2em;
    margin-bottom: 0;
    padding: 0;
    border-bottom: 1px dotted #dedede;
  }
  
  h3 {
    margin-top: 1.2em;
    margin-bottom: 0;
    padding: 0;
  }
  
  .example {
    border: 1px solid #CCC;
    background: #f2f2f2;
    padding: 10px;
  }
  
  ul {
    list-style-image:url('images/list-style.gif');
  }
  
  pre {
    font-family: "Lucida Console", "Courier New", Verdana;
    border: 1px solid #CCC;
    background: #f2f2f2;
    padding: 10px;
  }
  
  code {
    font-family: "Lucida Console", "Courier New", Verdana;
    margin: 0;
    padding: 0;
  }

  #gallery {
    padding: 30px;
    background: #333;
  }
  
  #descriptions {
    position: relative;
    height: 500px;
    background: #EEE;
    margin-top: 10px;
    width: 640px;
    padding: 10px;
    overflow: hidden;
  }
    #descriptions .ad-image-description {
      position: absolute;
    }
      #descriptions .ad-image-description .ad-description-title {
        display: block;
      }
#ukuran{
	height:70px; 
	width:100px;
	-moz-transition:1s;
}
.informasi{
	font-size:24px;
}
  </style>

	
<script type="text/javascript">
  	var stile = "top=150, left=250,position:absolute,status=no, menubar=no, toolbar=no scrollbar=yes";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
</script>
</head>

<body>
<?php
// Set information user
if (strtolower($keico_username)<>"admin"){
	$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$keico_username'";
	$mys=@mysql_query($query);
	$r=@mysql_fetch_array($mys);
	$empid=($r['empid']==""?getMyCookies("keico_empid"):$r['empid']);
	//cari ke tbempinfa
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mys=@mysql_query($query);
	$r=@mysql_fetch_array($mys);
	
	$name=$r['firstname']." ".$r['midname']." ".$r['lastname'];
	list($companyid, $companyname)=explode(",",$r['companyid']);
	list($divisionid, $divisionname)=explode(",",$r['divisionid']);
	list($deptid, $deptname)=explode(",",$r['deptid']);
	list($titleid, $titlename)=explode(",",$r['titleid']);
}else{
	$name="System Administrator";
	$companyname="---";
	$divisionname="---";
	$deptname="---";
	$titlename="---";
}

$information="<br><div style='width: 100px; height: 125px; position: absolute; top: 30px; left: 475px;'><img src='function_file/function_setimage.php?action=employee&id={$empid}' width='100' height='125' longdesc='image/default.jpg' />
			   </div>
			   <div style='font-size:14px;'> 
               	<div style='width: 135px; float: left; padding-left: 20px;'>Username</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".ucwords(getMyCookies('keico_username'))."</div>
                <div style='clear:both'></div>
               </div>
               <div style='font-size:14px; margin-top: 6px; padding-left: 20px;'> 
               	<div style='width: 135px; float: left;'>Name</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".$name."</div>
                <div style='clear:both'></div>
               </div>
               <div style='font-size:14px; margin-top: 6px; padding-left: 20px;'> 
               	<div style='width: 135px; float: left;'>Company Name</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".$companyname."</div>
                <div style='clear:both'></div>
               </div>
               <div style='font-size:14px; margin-top: 6px; padding-left: 20px;'> 
               	<div style='width: 135px; float: left;'>Division</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".$divisionname."</div>
                <div style='clear:both'></div>
               </div>
               <div style='font-size:14px; margin-top: 6px; padding-left: 20px;'> 
               	<div style='width: 135px; float: left;'>Department</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".$deptname."</div>
                <div style='clear:both'></div>
               </div>
               <div style='font-size:14px; margin-top: 6px; padding-left: 20px;'> 
               	<div style='width: 135px; float: left;'>Title</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".$titlename."</div>
                <div style='clear:both'></div>
               </div>
               <div style='font-size:14px; margin-top: 6px; padding-left: 20px;'> 
               	<div style='width: 135px; float: left;'>Last Login</div><div style='width: 10px; float: left;'>:</div><div style='float: left;'>".getMyCookies("lastlogin")."</div>
                <div style='clear:both'></div>
               </div>";
			   
// Set visi & misi
$mysql=@mysql_query("SELECT * FROM `hr_atts`.`tbtvisimisia` where `companyid`='{$comp_select}'");
$r=@mysql_fetch_array($mysql);
$visi=str_replace("\n", "<br />", $r["visi"]);
$misi=str_replace("\n", "<br />", $r["misi"]);		
if(!empty($visi) && !empty($misi)):
	$visimisi="<div style='width: 95%; height: 100%; text-align: justify;'><br /><b>Visi :</b><br />" . $visi . "<br /><br /><b>Misi :</b><br />". $misi . "</div>";
endif;

// Set alert
	//Habis masa kontrak
$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username); //get nama company
$alert=0;
$i=0;
$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `empstsid`<>'3,not active' and ($company) order by `empid` asc");
while($r=@mysql_fetch_array($mysql)){
	$mysql2=@mysql_query("select * from `hr_emp`.`tbempappointltra` where `empid`='".$r['empid']."' and `empstsid`<>'3,not active' AND (flags='0' or flags='') order by `datetl` desc limit 1");
	$z=@mysql_fetch_array($mysql2);
	if($z){
		//ada peringatan -30 hari sebelum tanggal end
		$dateExp=date("Y-m-d", mktime(0, 0, 0, substr($z['datetl'], 5, 2), substr($z['datetl'], 8, 2) - 30, 
		substr($z['datetl'], 0, 4)));
		if (($now>=$dateExp && $now<=$z['datetl'])&&($z['flags']=='0')) {
			$alert=1;
			$i++;
			$query3="select * from `hr_noti`.`tbnotisenda` where `codeid`='EC'";
			$query3.=" and `empid` ='".$r['empid']."' AND `identic`='".$z['nocontract']."' limit 1";
			$mysql3=@mysql_query($query3);
			$sql3=@mysql_fetch_array($mysql3);
			if (!$sql3) {
				$query4="select * from `hr_noti`.`tbnotiseta` where `codeid`='EC' limit 1";
				$mysql4=@mysql_query($query4);
				$sql4=@mysql_fetch_array($mysql4);  
				$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";  
				$emailm.="Notice   : Employee contracts expire notification \r\n ";
				$emailm.="Name     : ".$r['firstname']." ".$r['lastname']." \r\n ";
				$emailm.="Emp id   : ".$r['empid']." \r\n ";
				$emailm.="Contract : ".$z['nocontract']." \r\n ";
				$emailm.="Exp Date : ".$z['datetl']." \r\n \r\n \r\n \r\n";  
				$emailm.="PT HASTINGS MITRATAMA \r\n ";
				$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
				$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
				$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";  
				$emailm.="DISCLAIMER \r\n ";
				$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
				$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
				$emailm.=" received this email in error please notify the system manager. \r\n ";  
				if ($sql4) {
					$query5="INSERT INTO `hr_noti`.`tbnotisenda` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
					$query5.=",`emailfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
					$query5.=" ('".$r['empid']."','".$r['firstname']." ".$r['lastname']."', '".$z['nocontract']."'";
					$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
					$query5.=",'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."'";
					$query5.=",'$now','$keico_username', '$now')";
					$mysql5=@mysql_query($query5);  
				}//if ($sql4) {...
			}//if (!$sql3) {...
			
			$query3="select * from `hr_noti`.`tbnotisendsmsa` where `codeid`='EC'";
			$query3.=" and `empid` ='".$r['empid']."' AND `identic`='".$z['nocontract']."' limit 1";
			$mysql3=@mysql_query($query3);
			$sql3=@mysql_fetch_array($mysql3);			
			if (!$sql3) {
				$query4="select * from `hr_noti`.`tbnotisetsmsa` where `codeid`='EC' limit 1";
				$mysql4=@mysql_query($query4);
				$sql4=@mysql_fetch_array($mysql4);  
				$emailm ="KEICO HRMS INF \r\n";  
				$emailm.="Notice   : Employee contracts expire \r\n";
				$emailm.="Name     : ".$r['firstname']." \r\n";
				$emailm.="Emp id   : ".$r['empid']." \r\n";
				$emailm.="Contract : ".$z['nocontract']." \r\n";
				$emailm.="Exp Date : ".$z['datetl']." \r\n \r\n";  
				if ($sql4) {
					$query5="INSERT INTO `hr_noti`.`tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`";
					$query5.=",`subject`,`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
					$query5.=" ('".$r['empid']."','".$r['firstname']." ".$r['lastname']."', '".$z['nocontract']."'";
					$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
					$query5.=",'".$sql4['smsfrom']."','".$emailm."','".$sql4['empids']."'";
					$query5.=",'$now','$keico_username', '$now')";
					$mysql5=@mysql_query($query5);  
				}//if ($sql4) {...
			}//if (!$sql3) {...  
		}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
	}//Pencarian data Contract Employee berdasarkan ID Employee
}//Pencarian data Master Employee berdasarkan status karyawan
		
if($i>0){
	$message.="<img src='images/warning.gif' width='16' height='16' />&nbsp;&nbsp;The employment contract will be expire : ";
	$message.="<a href='ntfempappointltra2.php'>$i</a> &nbsp;&nbsp;&nbsp;&nbsp;";
	$message.="<span class='aview'><a href='ntfempappointltra2.php'>View</a></span><div style='clear:both; height:10px;'></div>";
}
		
	//ulang tahun
$query="select count(`tbempinfa`.`empid`) as ttl from `hr_emp`.`tbempinfa` inner join `hr_emp`.`tbemppersinfa` ";
$query.="on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where MID(`tbemppersinfa`.`birthday`,6,5) = '";
$query.=substr($now,5,5)."' and ($company) order by `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, ";
$query.="`tbempinfa`.`titleid`, `tbempinfa`.`empid` asc";
$mysql=@mysql_query($query);
$r=@mysql_fetch_array($mysql);
if ($r['ttl']>0){
	$alert=1;	
	$message.="<img src='images/iconBirthday.png' width='16' height='16' />&nbsp;&nbsp;The employment birthday : ";
	$message.="<a href='ntfempbirtha.php'>".$r['ttl']."</a> &nbsp;&nbsp;&nbsp;&nbsp;";
	$message.="<span class='aview'><a href='ntfempbirtha.php'>View</a></span><div style='clear:both; height:10px'></div>";
	$mysql2=@mysql_query("select * from `hr_emp`.`tbemppersinfa` where MID(`tbemppersinfa`.`birthday`,6,5)='".substr($now,5,5)."'");
	while($sql2=@mysql_fetch_array($mysql2)){
		//untuk menyimpan dalam tabel notifikasi
		$query3="select * from `hr_noti`.`tbnotisenda` where `codeid`='EA'";
		$query3.=" and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['birthday']."' limit 1";
		$mysql3=@mysql_query($query3);
		$sql3=@mysql_fetch_array($mysql3);
		
		if (!$sql3) {
			$query4="select * from `hr_noti`.`tbnotiseta` where `codeid`='EA' limit 1";
			$mysql4=@mysql_query($query4);
			$sql4=@mysql_fetch_array($mysql4);
			$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
			$emailm.="Notice   : Birthday \r\n ";
			$emailm.="Name     : ".$sql2['firstname']." ".$sql2['lastname']." \r\n ";
			$emailm.="Emp id   : ".$sql2['empid']." \r\n ";
			$emailm.="Date of birth : ".$sql2['birthday']." \r\n \r\n \r\n \r\n";
			$emailm.="PT HASTINGS MITRATAMA \r\n ";
			$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
			$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
			$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
			$emailm.="DISCLAIMER \r\n ";
			$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
			$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
			$emailm.=" received this email in error please notify the system manager. \r\n ";
			if ($sql4) {
				$query5="INSERT INTO `hr_noti`.`tbnotisenda` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
				$query5.=",`emailfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
				$query5.=" ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', '".$sql2['birthday']."'";
				$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
				$query5.=",'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."'";
				$query5.=",'$now','$keico_username', '$now')";
				$mysql5=@mysql_query($query5);
			}//if ($sql4) {...
		}//if (!$sql3) {...

		//***************************************************
		//untuk menyimpan dalam tabel notifikasi SMS
		$query3="select * from `hr_noti`.`tbnotisendsmsa` where `codeid`='EA'";
		$query3.=" and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['birthday']."' limit 1";
		$mysql3=@mysql_query($query3);
		$sql3=@mysql_fetch_array($mysql3);		
		if (!$sql3) {
			$query4="select * from `hr_noti`.`tbnotisetsmsa` where `codeid`='EA' limit 1";
			$mysql4=@mysql_query($query4);
			$sql4=@mysql_fetch_array($mysql4);
			$emailm ="KEICO HRMS INF \r\n";
			$emailm.="Notice  : Birthday \r\n";
			$emailm.="Name    : ".$sql2['firstname']." \r\n";
			$emailm.="Emp id  : ".$sql2['empid']." \r\n";
			$emailm.="Date of birth : ".$sql2['birthday']." \r\n \r\n";
			$emailm.="PT HASTINGS MITRATAMA \r\n";
			$emailm.="PIK, Jakarta 14470 \r\n";
			if ($sql4) {
				$query5="INSERT INTO `hr_noti`.`tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
				$query5.=",`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
				$query5.=" ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', '".$sql2['birthday']."'";
				$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
				$query5.=",'".$sql4['smsfrom']."','".$emailm."','".$sql4['empids']."'";
				$query5.=",'$now','$keico_username', '$now')";
				$mysql5=@mysql_query($query5);
			}//if ($sql4) {...
		}//if (!$sql3) {...
	}//while($sql2=@mysql_fet...
}//if ($r['ttl']>0){....
		
	//new employee
$now=date("Y-m-d");		
$mysql=@mysql_query("select count(`tbempinfa`.`empid`) as ttl from `hr_emp`.`tbempinfa` where `hiredate`>='$now' and `hiredate`<='$now' and ($company)");
$r=@mysql_fetch_array($mysql);
if ($r['ttl']>0){
	$alert=1;	
	$message.="<img src='images/iconBirthday.png' width='16' height='16' />&nbsp;&nbsp;The New Employment : ";
	$message.="<a href='ntfnewempa.php'>".$r['ttl']."</a> &nbsp;&nbsp;&nbsp;&nbsp;";
	$message.="<span class='aview'><a href='ntfnewempa.php'>View</a></span><div style='clear:both; height:10px;'></div>";

	$mysql2=@mysql_query("select * from `hr_emp`.`tbempinfa` where `hiredate`='$now'");
	while($sql2=@mysql_fetch_array($mysql2)){
		//***************************************************
		//untuk menyimpan dalam tabel notifikasi EMAIL
		$query3="select * from `hr_noti`.`tbnotisenda` where `codeid`='NE'";
		$query3.=" and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['hiredate']."' limit 1";
		$mysql3=@mysql_query($query3);
		$sql3=@mysql_fetch_array($mysql3);		
		if (!$sql3) {
			$query4="select * from `hr_noti`.`tbnotiseta` where `codeid`='NE' limit 1";
			$mysql4=@mysql_query($query4);
			$sql4=@mysql_fetch_array($mysql4);
			$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
			$emailm.="Notice   : New Employee Welcome \r\n ";
			$emailm.="Name     : ".$sql2['firstname']." ".$sql2['lastname']." \r\n ";
			$emailm.="Emp id   : ".$sql2['empid']." \r\n ";
			$emailm.="Date of joining : ".$sql2['hiredate']." \r\n \r\n \r\n \r\n ";
			$emailm.="PT HASTINGS MITRATAMA \r\n ";
			$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
			$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
			$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
			$emailm.="DISCLAIMER \r\n ";
			$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
			$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
			$emailm.=" received this email in error please notify the system manager. \r\n ";
			if ($sql4) {
				$query5="INSERT INTO `hr_noti`.`tbnotisenda` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
				$query5.=",`emailfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
				$query5.=" ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', '".$sql2['hiredate']."'";
				$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
				$query5.=",'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."'";
				$query5.=",'$now','$keico_username', '$now')";
				$mysql5=@mysql_query($query5);
			}//if ($sql4) {...
		}//if (!$sql3) {...

		//***************************************************
		//untuk menyimpan dalam tabel notifikasi SMS
		$query3="select * from `hr_noti`.`tbnotisendsmsa` where `codeid`='NE'";
		$query3.=" and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['hiredate']."' limit 1";
		$mysql3=@mysql_query($query3);
		$sql3=@mysql_fetch_array($mysql3);
		
		if (!$sql3) {
			$query4="select * from `hr_noti`.`tbnotisetsmsa` where `codeid`='NE' limit 1";
			$mysql4=@mysql_query($query4);
			$sql4=@mysql_fetch_array($mysql4);
			$emailm ="KEICO HRMS INF \r\n";
			$emailm.="Notice  : New Employee \r\n";
			$emailm.="Name    : ".$sql2['firstname']." \r\n";
			$emailm.="Emp id  : ".$sql2['empid']." \r\n ";
			$emailm.="Joining : ".$sql2['hiredate']." \r\n \r\n";
			$emailm.="PT HASTINGS MITRATAMA \r\n ";
			$emailm.="Pantai Indah Kapuk, Jakarta 14470";
			if ($sql4) {
				$query5="INSERT INTO `hr_noti`.`tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
				$query5.=",`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
				$query5.=" ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', '".$sql2['hiredate']."'";
				$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
				$query5.=",'".$sql4['smsfrom']."','".$emailm."','".$sql4['empids']."'";
				$query5.=",'$now','$keico_username', '$now')";
				$mysql5=@mysql_query($query5);
			}//if ($sql4) {...
		}//if (!$sql3) {...
		//***************************************************

	}//while($sql2=@mysql_fet...
}
		
	// Employee Will Be Retire	
$before=date("Y-m-d",mktime(0,0,0,date("m"),date("d") - 14,date("Y")));  
$now=date("Y-m-d");
$query="select `tbempinfa`.*,`tbemppersinfa`.`birthday`  from `hr_emp`.`tbempinfa` inner join `hr_emp`.`tbemppersinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where ";
$query.="substring(`tbemppersinfa`.`birthday`,6,5) between '".substr($before,5,5)."' and '".substr($now,5,5)."' and `tbempinfa`.`empstsid` !='3,Not Active' and ($company)  ";
$mysql=@mysql_query($query);
$retire=0;
while($r=@mysql_fetch_array($mysql)){
	$lahir=$r['birthday'];
	$abs=abs(strtotime($now) - strtotime($lahir));
	$year=floor($abs / (60 * 60 * 24 * 365));	
	$positions=@explode(",", strtolower($r["positionid"]));
	$position=$positions[1];	
	$query_cek="select * from `hr_atts`.`tbtretiring` where level='$r[positionid]' and datefr <= '$before' and datetl >='$now' order by datetl desc limit 1";
	$ketemu=@mysql_query($query_cek);
	$ono=@mysql_fetch_array($ketemu);
	if($ono){
		$batasan=$ono['age'];
	}else {
		$query_cek="select * from `hr_atts`.`tbtretiring` where level='All Level' and datefr <= '$before' and datetl >='$now' order by datetl desc limit 1";
		$ketemu=@mysql_query($query_cek);
		$ono=@mysql_fetch_array($ketemu);
		if($ono) $batasan=$ono['age'];
	}
				
	if($year == $batasan){	
		$retire++;
		$name=$r['firstname'];
		if($r['midname']!="") $name.=" ".$r['midname'];
		if($r['lastname']!="") $name.=" ".$r['lastname'];		
		$query3="select * from `hr_noti`.`tbnotisenda` where `codeid`='ER'";
		$query3.=" and `empid` ='".$r['empid']."' AND `identic`='".$r['birthday']."' limit 1";
		$mysql3=@mysql_query($query3);
		$sql3=@mysql_fetch_array($mysql3);
		if (!$sql3) {
			$query4="select * from `hr_noti`.`tbnotiseta` where `codeid`='ER' limit 1";
			$mysql4=@mysql_query($query4);
			$sql4=@mysql_fetch_array($mysql4);
			$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
			$emailm.="Notice   : Employee Will Retire \r\n ";
			$emailm.="Name     : ".$name." \r\n ";
			$emailm.="Emp id   : ".$r['empid']." \r\n ";
			$emailm.="Date of birth : ".$r['birthday']." \r\n ";
			$emailm.="Retirement Age  : ".$year." \r\n \r\n \r\n \r\n";
			$emailm.="PT HASTINGS MITRATAMA \r\n ";
			$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
			$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
			$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
			$emailm.="DISCLAIMER \r\n ";
			$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
			$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
			$emailm.=" received this email in error please notify the system manager. \r\n ";
			if ($sql4) {
				$query5="INSERT INTO `hr_noti`.`tbnotisenda` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
				$query5.=",`emailfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
				$query5.=" ('".$r['empid']."','".$r['firstname']." ".$r['lastname']."', '".$r['birthday']."'";
				$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
				$query5.=",'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."'";
				$query5.=",'$now','$keico_username', '$now')";						
				$mysql5=@mysql_query($query5);
			}//if ($sql4) {...
		}//if (!$sql3) {...

		//***************************************************
		//untuk menyimpan dalam tabel notifikasi SMS
		$query3="select * from `hr_noti`.`tbnotisendsmsa` where `codeid`='ER'";
		$query3.=" and `empid` ='".$r['empid']."' AND `identic`='".$r['birthday']."' limit 1";
		$mysql3=@mysql_query($query3);
		$sql3=@mysql_fetch_array($mysql3);				
		if (!$sql3) {
			$query4="select * from `hr_noti`.`tbnotisetsmsa` where `codeid`='ER' limit 1";
			$mysql4=@mysql_query($query4);
			$sql4=@mysql_fetch_array($mysql4);
			$emailm ="KEICO HRMS INF \r\n";
			$emailm.="Notice   : Employee Will Retire \r\n ";
			$emailm.="Name     : ".$name." \r\n ";
			$emailm.="Emp id   : ".$r['empid']." \r\n ";
			$emailm.="Date of birth : ".$r['birthday']." \r\n ";
			$emailm.="Retirement Age  : ".$year." \r\n \r\n ";
			$emailm.="PT HASTINGS MITRATAMA \r\n";
			$emailm.="PIK, Jakarta 14470 \r\n";
			if ($sql4) {
				$query5="INSERT INTO `hr_noti`.`tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
				$query5.=",`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
				$query5.=" ('".$r['empid']."','".$r['firstname']." ".$r['lastname']."', '".$r['birthday']."'";
				$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
				$query5.=",'".$sql4['smsfrom']."','".$emailm."','".$sql4['empids']."'";
				$query5.=",'$now','$keico_username', '$now')";
				$mysql5=@mysql_query($query5);
			}//if ($sql4) {...
		}
	}
}
		
if ($retire >0){
	$alert=1;	
	$message.="<img src='images/warning.gif' width='16' height='16' />&nbsp;&nbsp;Employee Who Will Be Retiring : ";
	$message.="<a href='ntfempretire.php'>".$retire."</a> &nbsp;&nbsp;&nbsp;&nbsp;";
	$message.="<span class='aview'><a href='ntfempretire.php'>View</a></span><div style='clear:both; height:10px;'></div>";
}
	
	//Mencari data notifikasi yang belum di email untuk dikirim
$mysql6=@mysql_query("SELECT * FROM `hr_noti`.`tbnotisenda` WHERE `sent` <= '0' AND `dateexecuted` <= '$now' AND `empids`<>''");
while($sql6=@mysql_fetch_array($mysql6)){
	$emailfrom=$sql6['emailfrom'];
	$mysql7=@mysql_query("select * from `hr_noti`.`tbnotihosta` where `emailfrom`='$emailfrom' limit 1");
	$sql7=@mysql_fetch_array($mysql7);
	if ($sql7) {
		//Kirim email
		$from = $emailfrom;
		$to = $sql6['empids'];
		$subject = "[KEICO HRMS] ".$sql6['subject'];
		$body = $sql6['messages'];
		$host = $sql7['host'];
		$port = $sql7['port'];
		$username = $emailfrom;  //<> give errors
		$password = decrypt($sql7['password']);
		$headers = array ('From' => $from,
				  'To' => $to,
				  'Subject' => $subject);
		$smtp = Mail::factory('smtp',
				  array ('host' => $host,
					'port' => $port,
					'auth' => true,
					'username' => $username,
					'password' => $password));
				
		$mail = $smtp->send($to, $headers, $body);
				
		if (PEAR::isError($mail)) {
			//echo("<p>" . $mail->getMessage() . "</p>");
		} else {
			//echo("<p>Message successfully sent! $subject </p>");
		
			$sqlquery="UPDATE `hr_noti`.`tbnotisenda` SET `sent`='".($sql6['sent']+1)."', `sendsts`='sent ".$now."' ";
			$sqlquery.=" WHERE `codeid`='".$sql6['codeid']."'";
			$sqlquery.=" and `empid` ='".$sql6['empid']."' AND `identic`='".$sql6['identic']."'";
			$mysql=@mysql_query($sqlquery);
		}//if (PEAR::isError($...
	}//if ($sql7 && $sql7[...
}//while($sql6=@mysql_fetch_array(...


	//Mencari data notifikasi yang belum di SMS untuk dikirim
$mysql6=@mysql_query("SELECT * FROM `hr_noti`.`tbnotisendsmsa` WHERE `sent` <= '0' AND `dateexecuted` <= '$now' AND `empids`<>''");
while($sql6=@mysql_fetch_array($mysql6)){
	$smsfrom=$sql6['smsfrom'];
	$messages=$sql6['messages'];
	$empids=$sql6['empids'];
	$homehp = explode(",", $empids);
	$mysql7=@mysql_query("select * from `hr_smsd`.`phones` where `ID`='$smsfrom' limit 1");
	$sql7=@mysql_fetch_array($mysql7);
	if ($sql7) {
		$cnti=0;
		while($homehp[$cnti]!="") {
		//Kirim SMS ke DB SMS Gateway
			$sqlquery ="INSERT INTO `hr_smsd`.`outbox` (`UpdatedInDB`, `InsertIntoDB`, `SendingDateTime`, `Text`";
			$sqlquery.=", `DestinationNumber`, `Coding`, `UDH`, `Class`, `TextDecoded`, `ID`, `MultiPart`, `RelativeValidity`";
			$sqlquery.=", `SenderID`, `SendingTimeOut`, `DeliveryReport`, `CreatorID`) VALUES (CURRENT_TIMESTAMP";
			$sqlquery.=", '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, '$homehp[$cnti]', 'Default_No_Compression', NULL";
			$sqlquery.=", '-1', '$messages', NULL, 'false', '-1', '$smsfrom', '0000-00-00 00:00:00'";
			$sqlquery.=", 'default', '$keico_username')";
			$Rquery=@mysql_query($sqlquery);
			$cnti++;
				
			$sqlquery="UPDATE `hr_noti`.`tbnotisendsmsa` SET `sent`='".($sql6['sent']+1)."', `sendsts`='sent ".$now."' ";
			$sqlquery.=" WHERE `codeid`='".$sql6['codeid']."'";
			$sqlquery.=" and `empid` ='".$sql6['empid']."' AND `identic`='".$sql6['identic']."'";
			$mysql=@mysql_query($sqlquery);
		}
	}//if ($sql7 && $sql7[...
}//while($sql6=@mysql_fetch_array(...
		
	//inbox Messages employee
$now=date("Y-m-d");		
$mysql=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `hr_noti`.`tbnotiinboxa` where empid='$keico_empid' and `flag`='0'");
$r=@mysql_fetch_array($mysql);
if ($r['ttl']>0 || $r1['ttl']>0 ){
	$alert=1;	
	$message.="<img src='images/messages.gif' width='16' height='16' />&nbsp;&nbsp;You Have Inbox : ";
	$message.="<a href=javascript:Popup('ntfmaininbox.php')>".$r['ttl']."</a> &nbsp;&nbsp;&nbsp;&nbsp;";
	$message.="<span class='aview'><a href=javascript:Popup('ntfmaininbox.php')>View</a></span><div style='clear:both; height:10px;'></div>";
}else{
	$alert=0;
}		
		
	//informasi data yang tidak lengkap bagi semua karyawan
if (strtolower($username)=="everyone"){
	$sql="SELECT count(*) as total FROM `hr_emp`.`tbemppersinfa` WHERE `empid`='$keico_empid'";
	$dr=@mysql_query($sql);
	$rc=@mysql_fetch_array($dr);
	if ($rc['total']==0){
		$alert=1;	
		$message.="&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp;";				
		$message.="<span class='aview'><a href='tbemplistloga.php'>Please Complete your Data Personal</a></span><div style=\"clear:both; height:10px;\"></div>";		
	}			
}
			  
// Set data statistic
$statistic="<span id='myChart1Container'>Loading FusionCharts!</span>	
			<script type='text/javascript'>
				$('#myChart1Container').insertFusionCharts({
					swfPath: 'Charts/',
					id: 'chart1',
					width: '100%',
					height: '100%',		
					type: 'Pie3D',	
					data: 'graphics/statisticdash.php',
					dataFormat: 'URIData'
				});
				
				
			</script>";
?>
<table cellpadding="0" cellspacing="0" border="0" width="100%" height="100%">
<tr>
<td align="center">
<!--<table>
<tr>
<td valign="top">&nbsp;</td>
<div class="column" id="column1">
		<div class="dragbox" id="item1" >
			<h2 style="color:#F00">My Information</h2>
			<div class="dragbox-content" >                	          		
                User Name: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo strtoupper($keico_username);?></strong><br />
                
                Name:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp<strong><?php echo $name;?></strong><br />
                Company Name:&nbsp;&nbsp<strong><?php echo $companyid1[1];?></strong><br />
                Division:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo $divisionid[1];?></strong><br />
                Department:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo $deptid[1];?></strong><br />
                Title:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo $titleid[1];?></strong><br />
                Last Login:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo getMyCookies("lastlogin");?></strong>
			</div>
		</div>
        <?php 
			if (strtolower($keico_username)<>"admin"){
				$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$keico_username'";
				$mys=@mysql_query($query);
				$r=@mysql_fetch_array($mys);
				$empid=($r['empid']==""?getMyCookies("keico_empid"):$r['empid']);
				
				$a=@mysql_query("SELECT * FROM `hr_emp`.`tbempinfa` where empid='$empid'");
				
				/*if ($a1=@mysql_fetch_array($a)){
					$comp=$a1['companyid'];
					$a=@mysql_query("SELECT * FROM `hr_atts`.`tbtvisimisia` where companyid='$comp'");
				}*/
			/*}else{
				$a=@mysql_query("SELECT * FROM `hr_atts`.`tbtvisimisia` ORDER BY `companyid` asc");*/
			}
			
		 //while ($r=@mysql_fetch_array($a)){
		?>
        
		<div class="dragbox" id="item2" >        	
			<h2 style="color:#F00">Vision and Mission - 
			<?php 
			
			?></h2>
			<div class="dragbox-content" >
            	<?php				  
		
				  $sqlquery="SELECT * FROM `hr_sec`.`tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
				  $Rquery=@mysql_query($sqlquery);
				  while($data=@mysql_fetch_array($Rquery)){
					$grpmenuaccessa=$data['grpmenuaccessa'];
					$grpcompaccessa=$data['grpcompaccessa'];
					$viewnotcomplete= $data['viewnotcomplete'];
					$viewallemployee= $data['viewallemployee'];
				  }
				
				  $icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
				  $sqlquery="SELECT * FROM `hr_sec`.`tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
				
				  $Rquery=@mysql_query($sqlquery);
				  $ArrCompany=array();
				  while($data=@mysql_fetch_array($Rquery)){
						if ($data['active']=='c'){
							if ($data['sectionstatus']=="company") {
								$icompany++; 
								$ArrCompany[$icompany]=$data['sectionname'];
							} 
						}
				  }
				  					
				  if (!empty($visi) && !empty($misi)){?>
					<marquee behavior="scroll" loop="-1" width="100%" direction="up" height="75" scrolldelay="50" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()">
				   <strong>Vision : </strong><a href="javascript:Popup('ntfmain.php?data=visimisi')">
					 <?php echo $visi; ?></a><br />
				   <strong>Mision :</strong><a href="javascript:Popup('ntfmain.php?data=visimisi')"> 
					<?php echo $misi; ?></a>                   
				  </marquee>
				 <?php } 
			 //}?>				
			</div>
		</div>
        
        <div class="dragbox" id="item2" >
			<h2 style="color:#F00">Today Task</h2>
			<div class="dragbox-content" >
            	<?php
					$now1=date("m/d/Y H:i");
					$phpTime = js2PhpTime($now1);
					
					$st = mktime(0, 0, 0, date("m", $phpTime), 1, date("Y", $phpTime));
      				$et = mktime(0, 0, -1, date("m", $phpTime)+1, 1, date("Y", $phpTime));
	  
					$sql = "select * from `hr_atts`.`jqcalendar` where `starttime` between '"
      				.php2MySqlTime($st)."' and '". php2MySqlTime($et)."' and `username`='".(strtolower($username)=="everyone"?$keico_empid:$username)."' order by `starttime`";
					//echo $sql;
	  				$mys=@mysql_query($sql);					
					$r=@mysql_fetch_array($mys);
					if ($r){
						$mys=@mysql_query($sql);					
						while($r=@mysql_fetch_array($mys)){
							//$tgl=date("l, j-F-Y g:i a",strtotime($r['StartTime']));
							$tgl=date("l, j-F-Y",strtotime($r['StartTime']));
							echo "<div style=\"text-align:left; \"><div style=\"float:left; width:20px;\"><input type='image' name='imageField' id='imageField' src='images/iconTask.png' /></div>
							<div style=\"float:left; width:425px;\">".$tgl."	-->".$r["Subject"]."</div></div><div style=\"clear:both; height:10px;\"></div>";			
						}
					}else{
						echo "<div style=\"text-align:left; padding-left:20px;\"><div style=\"float:left; width:20px;\"><input type='image' name='imageField' id='imageField' src='images/iconTask.png' /></div>
							<div style=\"float:left; width:425px;\">No Task Today..</div></div><div style=\"clear:both; height:10px;\"></div>";			
					}
					
				?>
            	<a href="javascript:Popup('wdcalendar/wdCalendar/index.php')"><input type='image' name='imageField' id='imageField' src='images/iconCalendar.png' style="text-align:left; padding-left:200px"/>My Calendar</a>
            </div>
        </div>
	</div>
  	<div class="column" id="column2" >
		<div class="dragbox" id="item4" >
			<h2 style="color:#F00">Statistics</h2>
			<div class="dragbox-content" >
				<?php
					$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company
					if (empty($comp_select)) {						
						$qry="SELECT * FROM `hr_emp`.`tbempinfa` where `empid`='$keico_empid'";
						$x=@mysql_query($qry);
						$fetch=@mysql_fetch_array($x);
						  if ($fetch){
							  $comp_select=$fetch['companyid'];					  
						  }
					}
			
					
					
					if (empty($comp_select)){
						$ArrComp=Cek_Access_Comp(getMyCookies('keico_username'));
						$comp_select=$ArrComp[1];		
					}
					$xx=explode(",",$comp_select);
					$id_comp=$xx[0];
					$name_comp=$xx[1];
					
					//karena dapatnya nama pt maka cek ke tabel tbtcompanya
					$query="SELECT * FROM `hr_atts`.`tbtcompanya` where `companyid`='$id_comp' and `companyname`='$name_comp'";
					$mysql=@mysql_query($query);
					$r=@mysql_fetch_array($mysql);		
					$companyid=$r["companyid"];
					$companyname=strtoupper($r["companyname"]);	
				?>
                <span id="myChart1Container">Loading FusionCharts!</span>	
			  <script type="text/javascript">
				$('#myChart1Container').insertFusionCharts({
					swfPath: "Charts/",
					id: "chart1",
					width: "450",
					height: "300",		
					type: "Pie3D",	
					//type: "Line2D",
					//type: "Column3D",
					//type: "Area2D",
					//type: "Column3D",
					//type:"Bar2D",
					//type:"Doughnut2D",
					data: "graphics/statisticdash.php",
					dataFormat: "URIData"
				});
				
				
				</script>
		  </div>
		</div>
		
        
        <?php 
		$company=Cek_Access_ListComp("`tbtannouncementa`.`company`",$username); //get nama company
		if (empty($company)) { $company="`tbtannouncementa`.`company`='".$comp."'";}
		//announcement   
		$announcement=0;     
        $query="select * from `hr_atts`.`tbtannouncementa` where `datefr` <= '$now' and `datetl` >= '$now' and ($company) order by `announcementno` desc";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			if(strtolower($announcement)!=strtolower($r['announcement'])){
				$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp;".$r['announcement']." : <br />";
				$announcement=$r['announcement'];
			}
			$messageann.="<div style=\"text-align:left; padding-left:20px;\"><div style=\"float:left; width:20px;\">&loz;</div>";
			$messageann.="<div style=\"float:left; width:425px;\">".$r["subject"]." (<span style=\"color:#00F;\">Posted By <u>";
			$messageann.=$r["username"]."</u></span>)</div></div><div style=\"clear:both; height:10px;\"></div>";			
			$announcement=1;
		}
		
		//company policy
		$company=Cek_Access_ListComp("`tbtcomppolicya`.`company`",$username); //get nama company
		
		if (empty($company)) { $company="`tbtcomppolicya`.`company`='".$comp."'";}
		$policy=0;     
        $query="select * from `hr_atts`.`tbtcomppolicya` where `datefr` <= '$now' and `datetl` >= '$now' and ($company) order by `policyno`";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){			
			if(strtolower($policy)!=strtolower($r['policyname'])){
				$messageann.="<h2 style='color:#F00'>Company Policy </h2>&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp;".$r['policyno']." : <br />";
				$announcement=1;
			}
			$messageann.="<div style=\"text-align:left; padding-left:20px;\"><div style=\"float:left; width:20px;\">&loz;</div>";
			$messageann.="<div style=\"float:left; width:425px;\">".$r["content"]." (<span style=\"color:#00F;\">Posted By <u>";
			$messageann.=$r["username"]."</u></span>)</div></div><div style=\"clear:both; height:10px;\"></div>";			
			$policy=1;
		}
		
		if ($policy==1){
			$messageann.="<br />";
		}
		
		$cekttlTHR=0;	
		$mysql=@mysql_query("select * from `hr_pay`.`tbpaythra` order by 1 asc");
		while($r=@mysql_fetch_array($mysql)){
			$date_periode=$r['datepay'];
			$date_now=date("Y-m-d");
			
			$dtl=substr($date_periode,8,2);
			$mtl=substr($date_periode,5,2);
			$ytl=substr($date_periode,0,4);
			
			$dfr=substr($date_now,8,2);
			$mfr=substr($date_now,5,2);
			$yfr=substr($date_now,0,4);
			
			$datefr=mktime(0,0,0, $mfr, $dfr, $yfr);
			$datetl=mktime(0,0,0, $mtl, $dtl, $ytl);
			
			$range_date=floor(($datetl - $datefr) / 86400);
			if ($range_date > 0 && $range_date <= 14){
				$announcement=1;
				if ($cekttlTHR==0){
					$message.="&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp; THR Payment : <br />";
					$cekttlTHR=1;
				}
				$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp; ".$range_date." more days for group ";
				$messageann.=$r['thrgrp']."<div style=\"clear:both; height:10px;\"></div>";
			}else if($range_date==0){
				$announcement=1;
				if ($cekttlTHR==0){
					$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; THR Payment : <br />";
					$cekttlTHR=1;
				}
				$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp; Now for group ";
				$messageann.=$r['thrgrp']."<div style=\"clear:both; height:10px;\"></div>";
			}
		}//Pemfilteran tanggal THR untuk Notifikasi
		
		if ($cekttlTHR==1){
			$messageann.="<br />";
		}
		
		$cekttlBNS=0;
		
		$mysql=@mysql_query("select * from `hr_pay`.`tbpaybonusa` order by 1 asc");
		while($r=@mysql_fetch_array($mysql)){
			$date_periode=$r['datepay'];
			$date_now=date("Y-m-d");
			
			$dtl=substr($date_periode,8,2);
			$mtl=substr($date_periode,5,2);
			$ytl=substr($date_periode,0,4);
			
			$dfr=substr($date_now,8,2);
			$mfr=substr($date_now,5,2);
			$yfr=substr($date_now,0,4);
			
			$datefr=mktime(0,0,0, $mfr, $dfr, $yfr);
			$datetl=mktime(0,0,0, $mtl, $dtl, $ytl);
			
			$range_date=floor(($datetl - $datefr) / 86400);
			if ($range_date > 0 && $range_date <= 14){
				$announcement=1;
				if ($cekttlBNS==0){
					$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp; Bonus Payment : <br />";
					$cekttlBNS=1;
				}
				$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp; ".$range_date." more days for group ";
				$messageann.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\"></div>";
			}else if($range_date==0){
				$announcement=1;
				if ($cekttlBNS==0){
					$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; Bonus Payment : <br />";
					$cekttlBNS=1;
				}
				$messageann.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif' />&nbsp;&nbsp; Now for group ";
				$messageann.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\"></div>";
			}
		}//Pemfilteran tanggal Bonus untuk Notifikasi
		
		if ($cekttlBNS==1){
			$messageann.="<br />";
		}
		
		if ($announcement==1){
			echo "<div class='dragbox' id='item5' >
			<h2 style='color:#F00'>Announcment</h2>
			<div class='dragbox-content' >
            $messageann
            
			</div>
		</div>";
		}
		?>
        
	</div>
</tr>
</table>-->
<div id="container" style="margin: 35px 0;">
    <div id="gallery" class="ad-gallery">
      <div class="ad-image-wrapper">
      </div>
      <!--<div class="ad-controls">
      
      </div>-->
      <div class="ad-nav">
        <div class="ad-thumbs">
          <ul class="ad-thumb-list">
            <li>
              <a href="images/thumbs/awal.jpg" class="ukuran_besar">
                <img src="images/thumbs/awal.jpg" class="image0" id="ukuran" alt=""> 
              </a>
            </li>
            <li>
              <a href="images/thumbs/visi.jpg" class="ukuran_besar">
                <img src="images/thumbs/visi.jpg" title="" alt="<?php echo $visimisi; ?>" class="image15" id="ukuran">
              </a>
            </li>
            <li>
              <a href="images/thumbs/informasi.jpg" class="ukuran_besar">
                <img src="images/thumbs/informasi.jpg" title="My Information : " alt="<?php echo $information; ?>" class="informasi" id="ukuran">
              </a>
            </li>
            <li>
              <a href="images/thumbs/alert.jpg" class="ukuran_besar">
                <img src="images/thumbs/alert.jpg" title="Alert : " alt="<?php echo "<br /><div style='width: 100%; padding-left: 20px;'>".$message."</div>"; ?>" class="image13" id="ukuran">
              </a>
            </li>
            <li>
              <a href="images/thumbs/statistik.jpg" class="ukuran_besar">
                <img src="images/thumbs/statistik.jpg" title="" alt="<?php echo $statistic; ?>" class="image13" id="ukuran">
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</td>
</tr>
</table>
</body>
</html>