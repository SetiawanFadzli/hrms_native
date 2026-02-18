<?php
	// echo "Msauk ";
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	
	
	getSystem();

	$getdata=$_GET['data'];
//========================================================out permit====================================================
 if($_GET["action"]=="mark1"){
 
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter".$i];	
			if($_POST["chk1".$i] == "on"){
				// echo "update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'"."<br/>";
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
 
 //================================================late permit============================================================
 if($_GET["action"]=="mark2"){
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter".$i];	
			if($_POST["chk2".$i] == "on"){
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
 
 //=====================================================Leave Permit=======================================================
 if($_GET["action"]=="mark3"){
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter".$i];	
			if($_POST["chk3".$i] == "on"){				
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
 //=================================================Manual input==========================================================
 if($_GET["action"]=="mark4"){
	 for($i=1;$i<=1000;$i++){
			$empid=$_POST["empid".$i];	
			$datet=$_POST["datet".$i];	
			$time=$_POST["time".$i];	
			
			if($_POST["chk4".$i] == "on"){
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
 
 //=======================================================overtime=====================================================
 if($_GET["action"]=="mark5"){
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter".$i];	
			if($_POST["chk5".$i] == "on"){
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
 
 //======================================================shift change======================================================
 if($_GET["action"]=="mark6"){
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter".$i];	
			if($_POST["chk6".$i] == "on"){
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
 
 //====================================================reentry permit========================================================
 if($_GET["action"]=="mark7"){
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter".$i];	
			if($_POST["chk7".$i] == "on"){
				$hasil=@mysql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $noreff);	
				}else{
					$no++;
				}
			}
		}	 
 }
 //===========================================================================================================
  
 //====================================================Training========================================================
 if($_GET["action"]=="mark8"){
	 for($i=1;$i<=1000;$i++){
			$noreff=$_POST["noletter1".$i];	
			$empid=$_POST["empid".$i];
			$urut=$_POST["desc".$i];
				
			if($_POST["chk8".$i] == "on"){				
		//=====================================
				$qry="Select * from `hr_tra`.`tbtrarequesta` where norequest='$noreff'";
				$msql=@mysql_query($qry);
				$data=@mysql_fetch_array($msql);
				if (!empty($data)){
					$norequest=$data["norequest"];
					$topic=$data["topic"];
					$datet=$_POST["datet".$i];
					$mentorid=$data["mentorid"];
					$name=$data["name"];
					$typetra=$data["typetra"];
					$location=$data["location"];
					$names=$data["names"];
					$attendee=$data["attendee"];					
					//dipecah-pecah dulu dan dimasukkan kedalam tabel attendance training
					$empids=$attendee;
					$list="";
					$listbaru="";
					$s1="";$s2="";$s3="";$s4="";
					
					if(!empty($empids)){
						$ats=@explode(",", $empids);
						$lines=count($ats);
						$s1=$attendee;
						for($x=0; $x < $lines; $x++){
							
							$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$ats[$x]."'";
							$q=@mysql_query($w);
							$tt=@mysql_fetch_array($q);
							$title=explode(",",$tt["titleid"]);
							$pos=explode(",",$tt["positionid"]);						
							$nama=$tt['firstname']." " .$tt['midname']." ".$tt['lastname'];
							$titleid=$title[1];
							$positionid=$pos[1];
							
							if($x!=0) $list.=",";
							if($x!=0) $s2.=",";
							if($x!=0) $s3.=",";
							if($x!=0) $s4.=",";
							if (strtolower($ats[$x])== strtolower($empid))$list.="c";else $list.="u";$hasil=@mysql_query("update `tbnotiinboxa` set `status`='present' where noreff='$noreff' and `tglpengajuan`='$datet' and `empid`='$empid'");
							if(!empty($nama)) $s2.=$nama; else $s2.="";
							if(!empty($titleid)) $s3.=$titleid; else $s3.="";
							if(!empty($positionid)) $s4.=$positionid; else $s4.="";
						}
					}
					//echo "urutan--> ".$list." attendee -->".$attendee." emp -->".$empid."</br>";
					//echo "urutan--> ".$s2." attendee -->".$attendee." emp -->".$empid."</br>";
					//echo "urutan--> ".$s3." attendee -->".$attendee." emp -->".$empid."</br>";
					//echo "urutan--> ".$s4." attendee -->".$attendee." emp -->".$empid."</br>";exit;
					//=====================================================================================
					$timefr=$data["hour_start"].":00";
					$timetl=$data["hour_end"].":00";
					
					$query="select * from `hr_tra`.`tbtraattsa` where `norequest` = '$norequest' and `datet` = '$datet'";
					$mysql=@mysql_query($query);
					$r=@mysql_fetch_array($mysql);
						
					if(!$r){							
						$query="insert into `hr_tra`.`tbtraattsa` (`norequest`, `topic`, `mentorid`, `name`, `datet`, `timefr`, `timetl`, `typetra`, ";
						$query.="`location`, `chkarr`, `attendee`, `names`, `title_attendee`, `position_attendee`, `updated`, `username`) values ";
						$query.="('$norequest', '$topic', '$mentorid', '$name', '$datet', '$timefr', '$timetl', '$typetra', '$location', '$list', '$s1', ";
						$query.="'$s2', '$s3', '$s4', '$now', '$keico_username')";			
						$aktif=0;
						$sql=@mysql_query($query);
						insertcalendar();
					}else{
						// update kedalam kehadirannya 
						$attendees=$r["chkarr"];
						if($attendees!=$list){
							$hadirlama=@explode(",", $attendees);
							$hadirbaru=@explode(",", $list);
							$lines1=count($hadirlama);
							$lines2=count($hadirbaru);
							for($x=0; $x < $lines1; $x++){
								if($x!=0) $listbaru.=",";
								if ($x==$urut){	
									$listbaru.="c";
								}else{
									$listbaru.=$hadirlama[$x];
								}
							}
						}
						/*echo "urutan-->".$urut."</br>";
						echo "attendance lama-->".$attendees."</br>";
						echo "attendance baru-->".$list."</br>";
						echo "attendance hasil terbaru-->".$listbaru."</br>";exit;*/
						
							$query="update `hr_tra`.`tbtraattsa` set `topic`='$topic', `mentorid`='$mentorid', `name`='$name', `timefr`='$timefr', ";
							$query.="`timetl`='$timetl', `typetra`='$typetra', `location`='$location', `chkarr`='$listbaru', `attendee`='$s1', `names`='$s2', ";
							$query.="`title_attendee`='$s3', `position_attendee`='$s4', `updated`='$now', `username`='$keico_username' where ";
							$query.="`norequest`='$norequest' and `datet`='$datet'";	
							$aktif=1;
							$sql=@mysql_query($query);
							insertcalendar();
					}
				}//tutup query
			//=====================================	
			}
		}	 
 }
 //===========================================================================================================
function insertcalendar(){
	global $topic;global $location;global $timefr;global $timetl;global $datet;global $keico_username;global $now;global $empid;
	
	$qry1="Select `Id` from `hr_atts`.`jqcalendar` order by Id  desc";
	$msql1=@mysql_query($qry1);
	$dat=@mysql_fetch_array($msql1);
	if (!empty($dat)){
		$id=$dat['Id'];
		$id++;
	}
	
	$time1=$datet." ".$timefr;
	$time2=$datet." ".$timetl;
	$qry2="Select * from `jqcalendar` where `Subject`='$topic' and `StartTime`='$time1' and EndTime='$time2'";
	$msql2=@mysql_query($qry2);
	$dat1=@mysql_fetch_array($msql2);
	
	if (empty($dat1)){
		$qry1="insert into `hr_atts`.`jqcalendar` values ";
		$qry1.="('$id','$topic','$location','$topic','$time1','$time2','1','4','','$empid','$now')";
	}
	
	$msql1=@mysql_query($qry1);
	$dat=@mysql_fetch_array($msql1);
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<link rel="stylesheet" type="text/css" href="style/styles.css" />
<link href="style/tablecloth.css" rel="stylesheet" type="text/css" media="screen" />
<style>

body{
	margin:0;
	padding:0;
	background:#f1f1f1;
	font:80% Arial, Helvetica, sans-serif; 
	color:#555;
	line-height:150%;
	text-align:left;
	color:#F00;
}
a{
	text-decoration:none;
	color:#057fac;
}
a:hover{
	text-decoration:none;
	color:#999;
}
h1{
	font-size:80%;
	margin:0 20px;
	line-height:80px;
	color:#F00;	
}
h2{
	font-size:120%;
}
#container{
	margin:0 auto;
	width:680px;
	background:#fff;
	padding-bottom:20px;
}
#content{margin:0 20px;}
p.sig{	
	margin:0 auto;
	width:680px;
	padding:1em 0;
}
form{
	margin:1em 0;
	padding:.2em 20px;
	background:#eee;
}
td{
	font-size:11px;
}
</style>
</head>
<script type="text/javascript" src="style/tablecloth.js"></script>
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
alert("Checkbox at index "+i+" is checked!")
   
   	// untuk yang early out permit+===========================
	function checkall1(){
		var a=parseInt(document.getElementById("num1").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk1"+i).checked = true;
		}
	}
	function uncheckall1(){
		var a=parseInt(document.getElementById("num1").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk1"+i).checked = false;
		}
	}
	//========================================================
   
   	// untuk yang late permit=================================
	function checkall2(){
		var a=parseInt(document.getElementById("num2").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk2"+i).checked = true;
		}
	}
	function uncheckall2(){
		var a=parseInt(document.getElementById("num2").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk2"+i).checked = false;
		}
	}
   	//========================================================
	
   	// untuk yang leave permit================================ 
	function checkall3(){
		var a=parseInt(document.getElementById("num3").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk3"+i).checked = true;
		}
	}
	function uncheckall3(){
		var a=parseInt(document.getElementById("num3").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk3"+i).checked = false;
		}
	}
	//========================================================
	
   	// untuk yang leave permit================================ 
	function checkall4(){
		var a=parseInt(document.getElementById("num4").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk4"+i).checked = true;
		}
	}
	function uncheckall4(){
		var a=parseInt(document.getElementById("num4").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk4"+i).checked = false;
		}
	}
	//========================================================
	
	 // untuk yang leave permit================================ 
	function checkall5(){
		var a=parseInt(document.getElementById("num5").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk5"+i).checked = true;
		}
	}
	function uncheckall5(){
		var a=parseInt(document.getElementById("num5").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk5"+i).checked = false;
		}
	}
	//========================================================
	
	 // untuk yang leave permit================================ 
	function checkall8(){
		var a=parseInt(document.getElementById("num8").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk8"+i).checked = true;
		}
	}
	function uncheckall8(){
		var a=parseInt(document.getElementById("num8").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk8"+i).checked = false;
		}
	}
	//========================================================
	
	//========================================================
	function Mark(id){
		h=0;
		i=0;
		j=parseInt(document.getElementById("num"+id).value);
		
		for (i=1;i<=j;i++){
			if(document.getElementById("chk"+id+i).checked == true){
				h=1;
				break;
			}
		}
		
		if(h==0){
			alert ("No Records selected for approved..");
		}else{
			document.forms["frmInbox"].action='ntfmaininbox.php?action=mark'+id; 
			document.forms["frmInbox"].submit();
		}
	}
	//========================================================
	
	function tanyasave(){
			 
		alert('Require is empty..');	
		var id=document.getElementById("empid").value.replace(" ","");
		
		if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}
		}else{
			alert('Require is empty..');	
			return false;
		}
	}
	 function Popup(apri) {
		window.open(apri,"",'top=150, left=250, width=2000, height=600, scrollbars=yes');
    }
	
</script>

<body>
<div style="height:100%; overflow:auto"> 
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>Your Inbox</span></p>
<form name="frmInbox" action="ntfmaininbox.php?action=change" method="post">
<?php
	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$user = getMyCookies("keico_empid");
		$where.= " and empid = '$user' and flag='0'";
	}else{
		$user = "";
		$where.= "";
	}
	$user = getMyCookies("keico_empid");
?>

<?php if($user!="") {  ?>
        <?php 
            //untuk tampilin yang early out 
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'out permit'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'out permit'".$where);
            $i = '0';
            //$ada=@mysql_fetch_array($data); 
        ?>
        <?php if($total['ttl']!='0'){?>
             <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
                 <td height="30" style="color:#F00;border:1px solid #CCC"><strong>Early Out Permit</strong></td>
                 <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
                      <tr bgcolor="#CCCCCC" align="left">
                        <th width="50" scope="col">Action</th>                      
                        <th width="140" scope="col">Employee ID</th>
                        <th width="200" scope="col">Name</th>
                        <th width="200" scope="col">Request Date</th>
                        <th width="200" scope="col">Permit Hour</th>
                        <th width="200" scope="col">Status</th>
                        <th width="200" scope="col">Assign By</th>
                      </tr>
                      <?php while($r=@mysql_fetch_array($data)){
						$n1++;?>
                      	<th width="50" scope="col"><input type="checkbox" name="chk1<?php echo $n1;?>" id="chk1<?php echo $n1;?>"></th>
                        <td width="140" scope="col" style="color:#000"><input name="noletter<?php echo $n1;?>" type="hidden" id="noletter<?php echo $n1;?>" value="<?php echo $r['noreff'];?>"><?php echo  $r['empid']; ?></td>
                        <?php
							$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
							$q=@mysql_query($w);
							$tt=@mysql_fetch_array($q);
						?>
               			 <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                        <td width="200" scope="col" style="color:#000"><?php echo  date("d-M-y",strtotime($r['tglpengajuan'])); ?></td>
                        <td width="200" scope="col" style="color:#000"><?php echo  $r['lama']; ?></td>
                        <td width="200" scope="col" style="color:#000">Your request permit has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                        <td width="200" scope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
                      </tr>
                      <?php }?>
                </table>
            <input name="num1" id="num1" type="hidden" value="<?php echo $n1;?>">
            <a href="javascript:void();" onClick="checkall1();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall1();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('1')" >
            </div>
            <br />
            <br />
            <br />
            
<?php }?>
        
        <!--- untuk yang  late permit !--->
        <?php 
            //untuk tampilin yang late permit
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'late permit'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'late permit'".$where);
           // $i = '0';
        ?>
        <?php if($total['ttl']!='0'){
			$n2++;?>
            <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
            <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Late Permit</strong></td>	
            <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
               <tr bgcolor="#CCCCCC"  align="left">
                <th width="50" scope="col">Action</th>
                <th width="140" scope="col">Employee ID</th>
                <th width="200" scope="col">Name</th>
                <th width="200" scope="col">Request Date</th>
                <th width="200" scope="col">Late Permit Hour</th>
                <th width="200" scope="col">Status</th>
                <th width="200" scope="col">Assign By</th>
              </tr>
              <?php while($r=@mysql_fetch_array($data)){?>
              	<th width="50" scope="col" align="center"><input type="checkbox" name="chk2<?php echo $n2;?>" id="chk2<?php echo $n2;?>"></th>
                <td width="140" scope="col" style="color:#000"><input name="noletter<?php echo $n2;?>" type="hidden" id="noletter<?php echo $n2;?>" value="<?php echo $r['noreff'];?>"><?php echo  $r['empid']; ?> &nbsp;</td>
                <?php
					$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
					$q=@mysql_query($w);
					$tt=@mysql_fetch_array($q);
				?>
                <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  date("d-m-y",strtotime($r['tglpengajuan'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['lama']; ?> &nbsp;</td>
                <td width="200" scope="col" style="color:#000">Your request Late Permit has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
              </tr>
              <?php }?>
            </table>
            <input name="num2" id="num2" type="hidden" value="<?php echo $n2;?>">
            <a href="javascript:void();" onClick="checkall2();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall2();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('2')" >
            </div>
			<br />
            <br />
            <br />
         <?php }?>
        
        <!--- untuk yang  leave permit !--->
        <?php 
            //untuk tampilin yang leave permit
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'leave permit'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'leave permit'".$where);
            $i = '0';
        ?>
        <?php if($total['ttl']!='0'){
			$n3++;?>
             <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
             <td height="30" style="color:#F00;background: #F00;border:1px solid #CCC"><strong>Leave Permit</strong></td>
             <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
               <tr bgcolor="#CCCCCC"  align="left">
               	<th width="50" scope="col">Action</th>
                <th width="140" height="29" scope="col">Employee ID</th>
                <th width="200" scope="col">Name</th>
                <th width="200" scope="col">Request Date</th>
                <th width="200" scope="col">During (Days)</th>
                <th width="200" scope="col">Status</th>
                <th width="200" scope="col">Assign By</th>
              </tr>
               <?php while($r=@mysql_fetch_array($data)){?>
				<th width="50" scope="col" align="center"><input type="checkbox" name="chk3<?php echo $n3;?>" id="chk3<?php echo $n3;?>" align="middle"></th>
                <td width="140" scope="col" style="color:#000"><input name="noletter<?php echo $n3;?>" type="hidden" id="noletter<?php echo $n3;?>" value="<?php echo $r['noreff'];?>"><?php echo  $r['empid']; ?> &nbsp;</td>
                <?php
					$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
					$q=@mysql_query($w);
					$tt=@mysql_fetch_array($q);
				?>
                <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  date("d-m-y",strtotime($r['tglpengajuan'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['lama']; ?> &nbsp;</td>
                <td width="200" scope="col" style="color:#000">Your request Leave has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                <td width="200" sfcope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
              </tr>
              <?php }?>
            </table>
            <input name="num3" id="num3" type="hidden" value="<?php echo $n3;?>">
            <a href="javascript:void();" onClick="checkall3();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall3();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('3')" >
			</div>
            <br />
            <br />
            <br />
         <?php }?>
         
         <!--- untuk yang manual input !--->
         <?php 
            //untuk tampilin yang manual input
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'manual input'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'manual input'".$where);
            $i = '0';
            //$ada=@mysql_fetch_array($data);
        ?>
        <?php if($total['ttl']!='0'){?>
             <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
                 <td height="30" style="color:#F00;border:1px solid #CCC"><strong>Manual Input</strong></td>
                 <tr align="left" bgcolor="#FFFFFF">
                   <td width="200" scope="col" style="color:#000"><table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
                     <tr bgcolor="#CCCCCC" align="left">
                       <th width="50" scope="col">Action</th>
                       <th width="140" scope="col">Employee ID</th>
                       <th width="200" scope="col">Name</th>
                       <th width="200" scope="col">Request Date</th>
                       <th width="200" scope="col">Hour</th>
                       <th width="200" scope="col">Status</th>
                       <th width="200" scope="col">Assign By</th>
                     </tr>
                     <?php while($r=@mysql_fetch_array($data)){$n4++;?>
						<th width="50" scope="col" align="center"><input type="checkbox" name="chk4<?php echo $n4;?>" id="chk4<?php echo $n4;?>"></th>
                       	<td width="140" scope="col" style="color:#000"><input name="empid<?php echo $n4;?>" type="hidden" id="empid<?php echo $n4;?>" value="<?php echo $r['empid'];?>"><?php echo  $r['empid']; ?></td>
						   <?php
                                $w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
                                $q=@mysql_query($w);
                                $tt=@mysql_fetch_array($q);
                            ?>
                       <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                       <td width="200" scope="col" style="color:#000"><input name="datet<?php echo $n4;?>" type="hidden" id="datet<?php echo $n4;?>" value="<?php echo $r['tglpengajuan'];?>"><?php echo  date("d-M-y",strtotime($r['tglpengajuan'])); ?></td>
                       <td width="200" scope="col" style="color:#000"><input name="time<?php echo $n4;?>" type="hidden" id="time<?php echo $n4;?>" value="<?php echo $r['lama'];?>"><?php echo  $r['lama']; ?></td>
                       <td width="200" scope="col" style="color:#000">Your request Manual Input has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                       <td width="200" scope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
                     </tr>
                     <?php }?>
                   </table></td>
                 </tr>
            <input name="num4" id="num4" type="hidden" value="<?php echo $n4;?>">
            <a href="javascript:void();" onClick="checkall4();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall4();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('4')" >
			</div>
            <br />
            <br />
            <br />
        <?php }?>
        
        
        <!--- untuk yang overtime !--->
        <?php 
            //untuk tampilin yang late permit
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'overtime'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'overtime'".$where);
            $i = '0';
        ?>
        <?php if($total['ttl']!='0'){?>
            <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
            <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Overtime</strong></td>	
            <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
               <tr bgcolor="#CCCCCC"  align="left">
               	<th width="50" scope="col">Action</th>
                <th width="140" scope="col">Employee ID</th>
                <th width="200" scope="col">Name</th>
                <th width="200" scope="col">Request Date</th>
                <th width="200" scope="col">Overtime Hour</th>
                <th width="200" scope="col">Status</th>
                <th width="200" scope="col">Assign By</th>
              </tr>
              <?php while($r=@mysql_fetch_array($data)){$n5++;?>
				<th width="50" scope="col" align="center"><input type="checkbox" name="chk5<?php echo $n5;?>" id="chk5<?php echo $n5;?>"></th>
                <td width="140" scope="col" style="color:#000"><input name="noletter<?php echo $n5;?>" type="hidden" id="noletter<?php echo $n5;?>" value="<?php echo $r['noreff'];?>"><?php echo  $r['empid']; ?> &nbsp;</td>
                <?php
					$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
					$q=@mysql_query($w);
					$tt=@mysql_fetch_array($q);
				?>
                <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  date("d-m-y",strtotime($r['tglpengajuan'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['lama']; ?> &nbsp;</td>
                <td width="200" scope="col" style="color:#000">Your request Overtime has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
              </tr>
              <?php }?>
            </table>
            <input name="num5" id="num5" type="hidden" value="<?php echo $n5;?>">
            <a href="javascript:void();" onClick="checkall5();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall5();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('5')" >
            </div>
			<br />
            <br />
            <br />
         <?php }?>
         
         
         <!--- untuk personal shift change !--->
         <?php 
            //untuk tampilin yang late permit
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'shift change'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'shift change'".$where);
            $i = '0';
        ?>
        <?php if($total['ttl']!='0'){?>
            <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
            <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Personal Shift Change</strong></td>	
            <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
               <tr bgcolor="#CCCCCC"  align="left">
               	<th width="50" scope="col">Action</th>                      
                <th width="140" scope="col">Employee ID</th>
                <th width="200" scope="col">Name</th>
                <th width="200" scope="col">Request Date</th>
                <th width="200" scope="col">Shift Change Hour</th>
                <th width="200" scope="col">Status</th>
                <th width="200" scope="col">Assign By</th>
              </tr>
              <?php while($r=@mysql_fetch_array($data)){$n6++;?>
				<th width="50" scope="col" align="center"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></th>
                <td width="140" scope="col" style="color:#000"><?php echo  $r['empid']; ?> &nbsp;</td>
                <?php
					$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
					$q=@mysql_query($w);
					$tt=@mysql_fetch_array($q);
				?>
                <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  date("d-m-y",strtotime($r['tglpengajuan'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['lama']; ?> &nbsp;</td>
                <td width="200" scope="col" style="color:#000">Your request Shift Change has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
              </tr>
              <?php }?>
            </table>
            <input name="num" id="num" type="hidden" value="<?php echo $n6;?>">
            <a href="javascript:void();" onClick="checkall();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('6')" >
             </div>
			<br />
            <br />
            <br />
         <?php }?>
         
         <!--- untuk yang  reentry permit!--->
         <?php 
            //untuk tampilin yang late permit
			$cek=@mysql_query("select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'reentry permit'".$where);
			$total=@mysql_fetch_array($cek);
			
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'reentry permit'".$where);
            $i = '0';
        ?>
        <?php if($total['ttl']!='0'){?>
            <div style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
            <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Rentry Permit</strong></td>	
            <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
               <tr bgcolor="#CCCCCC"  align="left">
               <th width="50" scope="col">Action</th>                      
                <th width="140" scope="col">Employee ID</th>
                <th width="200" scope="col">Name</th>
                <th width="200" scope="col">Request Date</th>
                <th width="200" scope="col">Reentry  Permit Hour</th>
                <th width="200" scope="col">Status</th>
                <th width="200" scope="col">Assign By</th>
              </tr>
              <?php while($r=@mysql_fetch_array($data)){$n7++;?>
				<th width="50" scope="col" align="center"><input type="checkbox" name="chk7<?php echo $n7;?>" id="chk<?php echo $n7;?>"></th>
                <td width="140" scope="col" style="color:#000"><?php echo  $r['empid']; ?> &nbsp;</td>
                <?php
					$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
					$q=@mysql_query($w);
					$tt=@mysql_fetch_array($q);
				?>
                <td width="200" scope="col" style="color:#000"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  date("d-m-y",strtotime($r['tglpengajuan'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['lama']; ?> &nbsp;</td>
                <td width="200" scope="col" style="color:#000">Your request Reentry Permit has been <?php echo  $r['status']; ?> on date <?php echo  date("d-M-y",strtotime($r['tglapprove'])); ?></td>
                <td width="200" scope="col" style="color:#000"><?php echo  $r['userappprove']; ?></td>
              </tr>
              <?php }?>
            </table>
            <input name="num7" id="num7" type="hidden" value="<?php echo $n7;?>">
            <a href="javascript:void();" onClick="checkall7();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall7();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark1" type="button" value="Mark as Read" onClick="return Mark('7')" >
            </div>
			<br />
            <br />
            <br />
         <?php }?>
         
         
         <!--- untuk yang  training!--->
 		<?php 
            //untuk tampilin yang late permit
			$qry="select count(`tbnotiinboxa`.`empid`) as ttl from `tbnotiinboxa` where reason = 'training'".$where;
			$cek=@mysql_query($qry);
			$total=@mysql_fetch_array($cek);
			//echo "qry".$qry;
            $data=@mysql_query("select * from `tbnotiinboxa` where reason = 'training'".$where." order by `noreff`,`tglpengajuan` asc");
            $i = '0';
        ?>
        <?php if($total['ttl']!='0'){ $n8=0;?>
        	
            <div style="border:1px; font-size:9px solid #CCC; background:#999 width:850px; overflow:hidden" id="content">
            <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Training Information</strong></td>	
            <table width="100%" cellspacing="0" cellpadding="0" border="0" bordercolor="#CCCCCC">
               <tr bgcolor="#CCCCCC"  align="left">                 
                <th width="66" height="29" scope="col">Checklist</th>
                <th width="236" height="29" scope="col">Name</th>
                <th width="326" scope="col">Training/Course Desc</th>
                <th width="175" scope="col">Training Date</th>
                <th width="150" scope="col">Hour</th>
                <th width="143" scope="col">Your Status Now</th>
              </tr>
              <?php while($r=@mysql_fetch_array($data)){$n8++;
				
				$w="select * from `hr_emp`.`tbempinfa` where `empid`='".$r["empid"]."'";
				$q=@mysql_query($w);
				$tt=@mysql_fetch_array($q);
				
				//untuk nama training
				$qry1="select * from `hr_tra`.`tbtrarequesta` where `norequest`='".$r["noreff"]."'";
				$msql1=@mysql_query($qry1);
				$dat1=@mysql_fetch_array($msql1);
               ?>
				<th width="66" scope="col" align="center"><input type="checkbox" name="chk8<?php echo $n8;?>" id="chk8<?php echo $n8;?>"></th>
                <td width="236" scope="col" style="color:#000"><input name="noletter1<?php echo $n8;?>" type="hidden" id="noletter1<?php echo $n8;?>" value="<?php echo $r['noreff'];?>"><input name="empid<?php echo $n8;?>" id="empid" type="hidden" value="<?php echo  $r['empid']?>"><input name="desc<?php echo $n8;?>" id="desc" type="hidden" value="<?php echo  $r['desc']?>"><?php echo  $tt['firstname']." " .$tt['midname']." ".$tt['lastname']; ?></td>
                <td width="326" scope="col" style="color:#000"><?php echo  $dat1['topic']; ?></td>
                <td width="175" scope="col" style="color:#000"><input name="datet<?php echo $n8;?>" type="hidden" id="datet<?php echo $n8;?>" value="<?php echo $r['tglpengajuan'];?>"><?php echo  date("d-M-y",strtotime($r['tglpengajuan'])); ?></td>
                <td width="150" scope="col" style="color:#000"><?php echo  $r['lama']; ?> &nbsp;</td>
                <td width="143" scope="col" style="color:#000"><?php echo $r['status']; ?></td>
              </tr>
              <?php }?>
            </table>
<td width="271" scope="col" style="color:#000"><input name="num8" id="num8" type="hidden" value="<?php echo $n8;?>">
            <a href="javascript:void();" onClick="checkall8();">Check All</a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="javascript:void();" onClick="uncheckall8();">UnCheck All</a>
            &nbsp;&nbsp;&nbsp;<input name="mark2" type="button" value="present" style="font-size:11px" onClick="return Mark('8')" ></td>
            </div>
			<br />
            <br />
            <br />
         <?php }?>
<?php } 
	else { echo "You Have no Inbox"."<br />"."<br />"; 
}?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" name="btnclose" id="btnclose" onClick="window.close();" value="     close     " />
<br />
<br />
</form>
</body>
</html>