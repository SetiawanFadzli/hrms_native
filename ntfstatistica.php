<?php
	require ("function_file/function_getdate.php");	
	include "function_file/function_leaveprocess.php";
	include "function_file/function_processa.php";
	
	leaveprocess("lahircutitahunan");//lakukan proses cuti otomatis ya.......by toto
	
	$y=substr($now,0,4)+0;
	$m=substr($now,5,2)+0;
	$d=substr($now,8,2)+0;
	$i=0;
	$msg=0;
	
//	$message.="<br /><span style='font-weight: bold;font-size:17px;color: #900;text-decoration:blink'>Notification</span><br /><div id='notification'>";
	
	//$message.="<span style='font-weight: bold;font-size:17px;color: #900;text-decoration:blink'>Notification</span><br /><div id='notification'>";
	
	$query="select * from `hr_atts`.`tbtannouncementa` where `datefr` <= '$now' and `datetl` >= '$now' order by `announcementno` desc";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		if(strtolower($announcement)!=strtolower($r['announcement'])){
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;".$r['announcement']." : <br />";
			$announcement=$r['announcement'];
		}
		$message.="<div style=\"text-align:left; padding-left:20px;\"><div style=\"float:left; width:20px;\">&loz;</div>";
		$message.="<div style=\"float:left; width:220px;\">".$r["subject"]." (<span style=\"color:#00F;\">Posted By <u>";
		$message.=$r["username"]."</u></span>)</div></div><div style=\"clear:both; height:10px;\"></div>";
		/*
		$length=26;
		$lenstr=strlen($r["subject"]);
		if($lenstr > $length){
			$line=intval($lenstr / $length) + 1;
			for($i=1;$i<=$line;$i++){
				$plus=($i<25)?0:1;
				if($i==1){
					
				}else{
					
				}
				$message.=substr($r["subject"], ($i - 1) * 25 + $plus, 25)."<br />";
			}
		}else{
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&loz;&nbsp;&nbsp; ".$r["subject"]."<br />";
		}
		*/
		$msg=1;
	}
	
	/*$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `empstsid`='1,contract' and `resign_aktif` <> 'c' order by `empid` asc");
	while($r=@mysql_fetch_array($mysql)){
		$dateExp=date("Y-m-d",mktime(0, 0, 0, substr($r['resigndate'], 5, 2), substr($r['resigndate'], 8, 2) - 14, substr($r['resigndate'], 0, 4)));
		if ($now>=$dateExp && $now<=$r['resigndate']){
			$msg=1;
			$i++;
		}//Pencarian data Contract Employee berdasarkan ID Employee
	}//Pencarian data Master Employee berdasarkan status karyawan
	
	if($i>0){
		$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;The employment contract in office will be expire : ";
		$message.="<a href='ntfempappointltra.php'>$i</a> &nbsp;&nbsp;&nbsp;&nbsp;";
		$message.="<span class='aview'><a href='ntfempappointltra.php'>View</a></span><div style=\"clear:both; height:10px;\"></div>";
	}*/
	
		
	
	$i=0;
	$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `empstsid`<>'3,not active' order by `empid` asc");
	while($r=@mysql_fetch_array($mysql)){
		$mysql2=@mysql_query("select * from `hr_emp`.`tbempappointltra` where `empid`='".$r['empid']."' and `empstsid`<>'3,not active' 		AND (flags='0' or flags='') order by `datetl` desc limit 1");
		$z=@mysql_fetch_array($mysql2);
		if($z){
			//ada peringatan -30 hari sebelum tanggal end
			$dateExp=date("Y-m-d", mktime(0, 0, 0, substr($z['datetl'], 5, 2), substr($z['datetl'], 8, 2) - 30, 
			substr($z['datetl'], 0, 4)));
			if (($now>=$dateExp && $now<=$z['datetl'])&&($z['flags']=='0')) {
			//if ($now>=$dateExp && $now<=$z['datetl']){
				$msg=1;
				$i++;
			}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
		}//Pencarian data Contract Employee berdasarkan ID Employee
	}//Pencarian data Master Employee berdasarkan status karyawan
	
	if($i>0){
		$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;The employment contract will be expire : ";
		$message.="<a href='ntfempappointltra2.php'>$i</a> &nbsp;&nbsp;&nbsp;&nbsp;";
		$message.="<span class='aview'><a href='ntfempappointltra2.php'>View</a></span><div style=\"clear:both; height:10px;\"></div>";
	}
	
	$query="select count(`tbempinfa`.`empid`) as ttl from `hr_emp`.`tbempinfa` inner join `hr_emp`.`tbemppersinfa` ";
	$query.="on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where MID(`tbemppersinfa`.`birthday`,6,5) = '";
	$query.=substr($now,5,5)."' order by `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, ";
	$query.="`tbempinfa`.`titleid`, `tbempinfa`.`empid` asc";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	if ($r['ttl']>0){
		$msg=1;	
		$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;The employment birthday : ";
		$message.="<a href='ntfempbirtha.php'>".$r['ttl']."</a> &nbsp;&nbsp;&nbsp;&nbsp;";
		$message.="<span class='aview'><a href='ntfempbirtha.php'>View</a></span><div style=\"clear:both; height:10px;\"></div>";
	}
	

	/*$now=date("Y-m-d");
	$mysql=@mysql_query("select * from tbempinfa order by 1 asc");
	while($r=@mysql_fetch_array($mysql)){		
		$y=substr($r['hiredate'],0,4)+0;
		$m=substr($r['hiredate'],5,2)+0;
		$d=substr($r['hiredate'],8,2)+0;
		$dtvld=date("Y-m-d",mktime(0,0,0,$m,$d,$y));
		$dt=date("Y-m-d",mktime(0,0,0,date("m"),date("d")-7,date("Y")));
		$i=0;		
		if ($dt<=$dtvld){
			$msg=1;
			$i++;
		}
	}//Pencarian data Master Employee berdasarkan status karyawan
	
	if($i>0){
		$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;New Employment : ";
		$message.="<a href='ntfnewempa.php'>$i</a> &nbsp;&nbsp;&nbsp;&nbsp;";
		$message.="<span class='aview'><a href='ntfnewempa.php'>View</a></span><div style=\"clear:both; height:10px;\"></div>";
	}*/
	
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
			$msg=1;
			if ($cekttlTHR==0){
				$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; THR Payment : <br />";
				$cekttlTHR=1;
			}
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; ".$range_date." more days for group ";
			$message.=$r['thrgrp']."<div style=\"clear:both; height:10px;\"></div>";
		}else if($range_date==0){
			$msg=1;
			if ($cekttlTHR==0){
				$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; THR Payment : <br />";
				$cekttlTHR=1;
			}
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; Now for group ";
			$message.=$r['thrgrp']."<div style=\"clear:both; height:10px;\"></div>";
		}
	}//Pemfilteran tanggal THR untuk Notifikasi
	
	if ($cekttlTHR==1){
		$message.="<br />";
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
			$msg=1;
			if ($cekttlBNS==0){
				$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; Bonus Payment : <br />";
				$cekttlBNS=1;
			}
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; ".$range_date." more days for group ";
			$message.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\"></div>";
		}else if($range_date==0){
			$msg=1;
			if ($cekttlBNS==0){
				$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&	nbsp; Bonus Payment : <br />";
				$cekttlBNS=1;
			}
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; Now for group ";
			$message.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\"></div>";
		}
	}//Pemfilteran tanggal Bonus untuk Notifikasi
	
	if ($cekttlBNS==1){
		$message.="<br />";
	}
	
	$cekRct=0;
	$mysql=@mysql_query("select * from `hr_rct`.`tbrctplana` where `close_date` > '$now' order by 1 asc");
	while($r=@mysql_fetch_array($mysql)){
		$cekRct=1;
		$msg=1;
		$titles=@explode("^", $r['title_req']);
		
		$message.="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Have been devoted to the job :<br />";
		
		for($i=0;$i<count($titles);$i++){
			$message.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&loz;&nbsp;&nbsp; ".$titles[$i]."<br />";
		}
		
		$message.="<div style=\"padding-left:20px;\">This job was closed until the date of <u>".date("d F Y", strtotime($r['close_date']))."</u></div>";
	}//Pemfilteran tanggal Bonus untuk Notifikasi
	
	if ($cekRct==1){
		$message.="<br />";
	}
	
	$message.="</div>";	
	
	//if ($msg==1){echo $message;}
	
	function expireDate($count, $maxDay){
		global $d;
		global $m;
		global $y;
		$maxDay=$maxDay+0;
		$d=$maxDay + $d;
		if ($d>$count){
			$d=$d-$count;
			$m++;
			if ($m>12){
				$m=1;
				$y++;
			}
		}
		if (strlen($d)==1){ $to_day="0".$d;}else{$to_day=$d;}
		if (strlen($m)==1){ $to_month="0".$m;}else{$to_month=$m;}
		$to_year=$y;
		$expDate=$to_year."-".$to_month."-".$to_day;
		return $expDate;
	}
	
	//load visi dan misi
	$query="SELECT * FROM `hr_atts`.`tbtvisimisia` ORDER BY `companyid` ASC LIMIT 1";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$visi=$r["visi"];
	$misi=$r["misi"];	
	
	$query="SELECT * FROM `hr_atts`.`tbtcomppolicya` ORDER BY `policyno` ASC";
	$mysql=@mysql_query($query);
	$num=@mysql_num_rows($mysql);
	
	$datepicker=$_POST['2012-02-01'];
	$datepicker2=$_POST['2012-02-20'];
	//ExecuteData("daily");
?>
  
<div id="controlFrm" class="transparent" style="width:300px; position:relative; text-align:center; margin-top:10px;">
  <?php
  	if (!empty($visi) && !empty($misi)){
  ?>
 
    <marquee behavior="scroll" loop="-1" width="100%" direction="up" height="75" scrolldelay="200" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()">
    <table width="100%" border="0">
    <tr>
        <td width="92" valign="top" style="padding:10px; padding-top:5px;" align="left"><strong>Vision : </strong><a href="javascript:Popup('ntfmain.php?data=visimisi')">
         <?php echo $visi; ?></a></td>
    </tr>
    <tr>
        <td width="106" valign="top" style="padding:10px; padding-top:5px;" align="left"><strong>Mision :</strong><a href="javascript:Popup('ntfmain.php?data=visimisi')"> 
		<?php echo $misi; ?></a></td>
    </tr>
  </table>
  </marquee>
  </div>
  <?php
	}
  ?>
  
  <?php
  	if ($msg == 1){
  ?>
  <div class="dragme" style="height:30px; text-align:center; line-height:30px; background:#F5F5F5; margin:2px; color:#000;">
  <strong>News</strong>
  </div>
  <div style="padding-top:0px; left:auto; max-height:225px; overflow:auto;" class="font">
  <table width="95%" border="0">
    <tr>
      <td><?php echo $message;?></td>
    </tr>
  </table>
  </div>
  <?php
	}
  ?>

  <?php
  echo $i;
  	if ($num>0){
  ?>
  <div class="dragme" style="height:30px; text-align:center; color:#000; line-height:30px; background:#F5F5F5; margin:2px; color:#000;">
  <strong>Policy</strong>
  </div>
  <div style="padding-top:0px; left:auto;" class="font">
    <marquee behavior="scroll" loop="-1" width="100%" direction="up" height="75" scrolldelay="200" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()">
    <table width="100%" border="0">
    <tr>
      <td width="92" style="padding:10px; padding-top:5px;">
      <?php	
	  	$i=0;
		//load policy
		while ($r=@mysql_fetch_array($mysql)){	
			$i++;
			if ($i<=3){	
				//echo "<a href=\"javascript:Popup('ntfmain.php?data=policy')\"> $r[policyname] : ".substr($r[content],0,40)."...<br /></a>";
				echo "<a href=\"javascript:Popup('ntfmain.php?data=policy')\"><span style=\"color:#000;\">$r[policyname] :</span> ".$r["content"]."...<br /><br /></a>";
			}
		}
      ?>
      </td>
    </tr>
  </table>
  </marquee>
  </div>
  <?php
	}
  ?>
</div>