<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbarawdata.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Raw Data Import";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_POST["process"]){		
		$criteria=$_POST["criteria"];
		$tipe_file=$_FILES['myfile']['type'];
		$lokasifile=$_FILES['myfile']['tmp_name'];
		$namafile=$_FILES['myfile']['name'];
		$fexst=file_exists ($lokasifile);
		$namafiles=str_replace(".txt","", strtolower($namafile));
		$namafiles=str_replace(".xls","", $namafiles);
		$nodeids=explode("_",$namafiles);
		if (empty($criteria)){
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
			$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Criteria empty.</span>";
		}else if(!$fexst){
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
			$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File not exists or empty.</span>";	
		}else if(strtolower($criteria) == "raw data"){
			if (!empty($lokasifile) || $fexst){
				$nodeid=(strlen($nodeids[1])<7)?substr("0000000",0,7 - strlen($nodeids[1])).$nodeids[1]:$nodeids[1];
				$fh=fopen($lokasifile, 'r');
				$n=0;
				while (!feof($fh)) {
					$lines = explode("\t", fgets($fh));
					if (empty($lines[0])){
						$n--;
						break;
					}else{
						$col0[$n]=$lines[0];
						$col1[$n]=$lines[1];
						$col2[$n]=$lines[2];
						$col3[$n]=$lines[4];
						$col4[$n]=$lines[5];
						$col5[$n]=($lines[6]=="40")?0:$lines[6];
						$datetime=explode(" ",$lines[8]);
						$col6[$n]=(empty($datetime[0]))?"":$datetime[0];
						$col7[$n]=(empty($datetime[1]))?"00:00":substr($datetime[1],0,5);
					}
					$n++;
				}
				fclose($fh);
				
				$errdata="";
				
				for ($i=0;$i<=$n;$i++){
					if ($col1[$i]!="-1"){
						$query="select * from `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.`userid`='".$col1[$i]."'";
						$mysql=@mysql_query($query);
						$r=@mysql_fetch_array($mysql);
						if ($r){
							$empid=$r['empid'];
						}else{
							$empid=$col1[$i];
						}
						
						if (isDate($col6[$i])==FALSE && !isTime($col7[$i])==FALSE){
							$errdata.=$col0[$i].", ".$col1[$i].", ".$col2[$n].", ".$col3[$i].", ".$col4[$i].", ".$col5[$i].", ".$col6[$i];
							$errdata.=" ".", ".$col7[$i]."=> Datetime Error \n";
						}else{
							$query="select * from `hr_tas`.`tbarawdata` where `hr_tas`.`tbarawdata`.empid='$empid' and ";
							$query.="`hr_tas`.`tbarawdata`.datet='".$col6[$i]."' and `hr_tas`.`tbarawdata`.time='".$col7[$i]."' and ";
							$query.="`hr_tas`.`tbarawdata`.fk='".$col5[$i]."' and `hr_tas`.`tbarawdata`.trans='0' and ";
							$query.="`hr_tas`.`tbarawdata`.nodeid='$nodeid' and `hr_tas`.`tbarawdata`.event='E104' and ";
							$query.="`hr_tas`.`tbarawdata`.mode='".$col4[$i]."' and `hr_tas`.`tbarawdata`.proc='0'";
							$mysql=@mysql_query($query);
							$r=@mysql_fetch_array($mysql);
							if (!$r){	
								if ($fndmenu>0){
									if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
								}else{
									$authorized=0;
								}
								
								if ($authorized==1){
									$query="insert into `hr_tas`.`tbarawdata` values ('$empid', '".$col6[$i]."', '".$col7[$i]."', ";
									$query.="'".$col5[$i]."', '0', '$nodeid', 'E104', '".$col4[$i]."', '0', '".$now."', '".$keico_username."')";
									@mysql_query($query);
									Log_User("Add", $hal, $empid." | ".$nodeid." | ".$col4[$i]);
								}else{
									$msg="You don't have access to write data..";
								}
							}
						} // end if col7[i] or col6[i] => empty				
					} // end if col1[i]<>-1
				} // end for i
				
				if (!empty($errdata)){
					$filetext="C:/log_".$namafile;
					$fh=fopen($filetext, 'w');
					if($fh==false){
						die("Unabled to create file");
					}else{
						fwrite($fh, $errdata);
					}
					
					fclose($fh);
				} // end if errdata<>empty
				
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
			}else if(empty($nodeids[1])){
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;No. Machine not valid or format file invalid.</span>";	
			}else if(strtolower(substr($nodeids[1],strlen($nodeids[1])-3,3))!="txt"){
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Format file invalid.</span>";			
			}else{
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File Not Exists or File is Empty.</span>";
			}// end if lokasifile<>empty or file exists
		}else if(strtolower($criteria) == "shift schedule"){			
			include "function_file/function_importexcell.php";
			
			if ($tipe_file=="application/vnd.ms-excel"){
				$data = new Spreadsheet_Excel_Reader($_FILES['files']['tmp_name']);
				$baris = $data->rowcount($sheet_index=0);
				
				for ($i=2; $i<=$baris; $i++){
					// Pendifinisian variable dari baris data yang diimport
					$grpid=$data->val($i, 1);$schtype=$data->val($i, 2);$datet=$data->val($i, 3);
					$d_01=$data->val($i, 4);$d_02=$data->val($i, 5);$d_03=$data->val($i, 6);$d_04=$data->val($i, 7);
					$d_05=$data->val($i, 8);$d_06=$data->val($i, 9);$d_07=$data->val($i, 10);$d_08=$data->val($i, 11);
					$d_09=$data->val($i, 12);$d_10=$data->val($i, 13);$d_11=$data->val($i, 14);$d_12=$data->val($i, 15);
					$d_13=$data->val($i, 16);$d_14=$data->val($i, 17);$d_15=$data->val($i, 18);$d_16=$data->val($i, 19);
					$d_17=$data->val($i, 20);$d_18=$data->val($i, 21);$d_19=$data->val($i, 22);$d_20=$data->val($i, 23);
					$d_21=$data->val($i, 24);$d_22=$data->val($i, 25);$d_23=$data->val($i, 26);$d_24=$data->val($i, 27);
					$d_25=$data->val($i, 28);$d_26=$data->val($i, 29);$d_27=$data->val($i, 30);$d_28=$data->val($i, 31);
					$d_29=$data->val($i, 32);$d_30=$data->val($i, 33);$d_31=$data->val($i, 34);
					
					$d1=explode("/", $d_01);$d2=explode("/", $d_02);$d3=explode("/", $d_03);$d4=explode("/", $d_04);
					$d5=explode("/", $d_05);$d6=explode("/", $d_06);$d7=explode("/", $d_07);$d8=explode("/", $d_08);
					$d9=explode("/", $d_09);$d10=explode("/", $d_10);$d11=explode("/", $d_11);$d12=explode("/", $d_12);
					$d13=explode("/", $d_13);$d14=explode("/", $d_14);$d15=explode("/", $d_15);$d16=explode("/", $d_16);
					$d17=explode("/", $d_17);$d18=explode("/", $d_18);$d19=explode("/", $d_19);$d20=explode("/", $d_20);
					$d21=explode("/", $d_21);$d22=explode("/", $d_22);$d23=explode("/", $d_23);$d24=explode("/", $d_24);
					$d25=explode("/", $d_25);$d26=explode("/", $d_26);$d27=explode("/", $d_27);$d28=explode("/", $d_28);
					$d29=explode("/", $d_29);$d30=explode("/", $d_30);$d31=explode("/", $d_31);
					
					if(empty($d1[0])) $d_01="-/";else $d_01=$d1[0]."/";
					if(empty($d1[1])) $d_01.="-/";else $d_01.=$d1[1]."/";
					if(empty($d1[2])) $d_01.="-";else $d_01.=$d1[2];					
					if(empty($d2[0])) $d_02="-/";else $d_02=$d2[0]."/";
					if(empty($d2[1])) $d_02.="-/";else $d_02.=$d2[1]."/";
					if(empty($d2[2])) $d_02.="-";else $d_02.=$d2[2];					
					if(empty($d3[0])) $d_03="-/";else $d_03=$d3[0]."/";
					if(empty($d3[1])) $d_03.="-/";else $d_03.=$d3[1]."/";
					if(empty($d3[2])) $d_03.="-";else $d_03.=$d3[2];					
					if(empty($d4[0])) $d_04="-/";else $d_04=$d4[0]."/";
					if(empty($d4[1])) $d_04.="-/";else $d_04.=$d4[1]."/";
					if(empty($d4[2])) $d_04.="-";else $d_04.=$d4[2];					
					if(empty($d5[0])) $d_05="-/";else $d_05=$d5[0]."/";
					if(empty($d5[1])) $d_05.="-/";else $d_05.=$d5[1]."/";
					if(empty($d5[2])) $d_05.="-";else $d_05.=$d5[2];					
					if(empty($d6[0])) $d_06="-/";else $d_06=$d6[0]."/";
					if(empty($d6[1])) $d_06.="-/";else $d_06.=$d6[1]."/";
					if(empty($d6[2])) $d_06.="-";else $d_06.=$d6[2];					
					if(empty($d7[0])) $d_07="-/";else $d_07=$d7[0]."/";
					if(empty($d7[1])) $d_07.="-/";else $d_07.=$d7[1]."/";
					if(empty($d7[2])) $d_07.="-";else $d_07.=$d7[2];					
					if(empty($d8[0])) $d_08="-/";else $d_08=$d8[0]."/";
					if(empty($d8[1])) $d_08.="-/";else $d_08.=$d8[1]."/";
					if(empty($d8[2])) $d_08.="-";else $d_08.=$d8[2];					
					if(empty($d9[0])) $d_09="-/";else $d_09=$d9[0]."/";
					if(empty($d9[1])) $d_09.="-/";else $d_09.=$d9[1]."/";
					if(empty($d9[2])) $d_09.="-";else $d_09.=$d9[2];					
					if(empty($d10[0])) $d_10="-/";else $d_10=$d10[0]."/";
					if(empty($d10[1])) $d_10.="-/";else $d_10.=$d10[1]."/";
					if(empty($d10[2])) $d_10.="-";else $d_10.=$d10[2];					
					if(empty($d11[0])) $d_11="-/";else $d_11=$d11[0]."/";
					if(empty($d11[1])) $d_11.="-/";else $d_11.=$d11[1]."/";
					if(empty($d11[2])) $d_11.="-";else $d_11.=$d11[2];					
					if(empty($d12[0])) $d_12="-/";else $d_12=$d12[0]."/";
					if(empty($d12[1])) $d_12.="-/";else $d_12.=$d12[1]."/";
					if(empty($d12[2])) $d_12.="-";else $d_12.=$d12[2];					
					if(empty($d13[0])) $d_13="-/";else $d_13=$d13[0]."/";
					if(empty($d13[1])) $d_13.="-/";else $d_13.=$d13[1]."/";
					if(empty($d13[2])) $d_13.="-";else $d_13.=$d13[2];					
					if(empty($d14[0])) $d_14="-/";else $d_14=$d14[0]."/";
					if(empty($d14[1])) $d_14.="-/";else $d_14.=$d14[1]."/";
					if(empty($d14[2])) $d_14.="-";else $d_14.=$d14[2];					
					if(empty($d15[0])) $d_15="-/";else $d_15=$d15[0]."/";
					if(empty($d15[1])) $d_15.="-/";else $d_15.=$d15[1]."/";
					if(empty($d15[2])) $d_15.="-";else $d_15.=$d15[2];					
					if(empty($d16[0])) $d_16="-/";else $d_16=$d16[0]."/";
					if(empty($d16[1])) $d_16.="-/";else $d_16.=$d16[1]."/";
					if(empty($d16[2])) $d_16.="-";else $d_16.=$d16[2];					
					if(empty($d17[0])) $d_17="-/";else $d_17=$d17[0]."/";
					if(empty($d17[1])) $d_17.="-/";else $d_17.=$d17[1]."/";
					if(empty($d17[2])) $d_17.="-";else $d_17.=$d17[2];					
					if(empty($d18[0])) $d_18="-/";else $d_18=$d18[0]."/";
					if(empty($d18[1])) $d_18.="-/";else $d_18.=$d18[1]."/";
					if(empty($d18[2])) $d_18.="-";else $d_18.=$d18[2];					
					if(empty($d19[0])) $d_19="-/";else $d_19=$d19[0]."/";
					if(empty($d19[1])) $d_19.="-/";else $d_19.=$d19[1]."/";
					if(empty($d19[2])) $d_19.="-";else $d_19.=$d19[2];					
					if(empty($d20[0])) $d_20="-/";else $d_20=$d20[0]."/";
					if(empty($d20[1])) $d_20.="-/";else $d_20.=$d20[1]."/";
					if(empty($d20[2])) $d_20.="-";else $d_20.=$d20[2];					
					if(empty($d21[0])) $d_21="-/";else $d_21=$d21[0]."/";
					if(empty($d21[1])) $d_21.="-/";else $d_21.=$d21[1]."/";
					if(empty($d21[2])) $d_21.="-";else $d_21.=$d21[2];					
					if(empty($d22[0])) $d_22="-/";else $d_22=$d22[0]."/";
					if(empty($d22[1])) $d_22.="-/";else $d_22.=$d22[1]."/";
					if(empty($d22[2])) $d_22.="-";else $d_22.=$d22[2];					
					if(empty($d23[0])) $d_23="-/";else $d_23=$d23[0]."/";
					if(empty($d23[1])) $d_23.="-/";else $d_23.=$d23[1]."/";
					if(empty($d23[2])) $d_23.="-";else $d_23.=$d23[2];					
					if(empty($d24[0])) $d_24="-/";else $d_24=$d24[0]."/";
					if(empty($d24[1])) $d_24.="-/";else $d_24.=$d24[1]."/";
					if(empty($d24[2])) $d_24.="-";else $d_24.=$d24[2];					
					if(empty($d25[0])) $d_25="-/";else $d_25=$d25[0]."/";
					if(empty($d25[1])) $d_25.="-/";else $d_25.=$d25[1]."/";
					if(empty($d25[2])) $d_25.="-";else $d_25.=$d25[2];					
					if(empty($d26[0])) $d_26="-/";else $d_26=$d26[0]."/";
					if(empty($d26[1])) $d_26.="-/";else $d_26.=$d26[1]."/";
					if(empty($d26[2])) $d_26.="-";else $d_26.=$d26[2];					
					if(empty($d27[0])) $d_27="-/";else $d_27=$d27[0]."/";
					if(empty($d27[1])) $d_27.="-/";else $d_27.=$d27[1]."/";
					if(empty($d27[2])) $d_27.="-";else $d_27.=$d27[2];					
					if(empty($d28[0])) $d_28="-/";else $d_28=$d28[0]."/";
					if(empty($d28[1])) $d_28.="-/";else $d_28.=$d28[1]."/";
					if(empty($d28[2])) $d_28.="-";else $d_28.=$d28[2];					
					if(empty($d29[0])) $d_29="-/";else $d_29=$d29[0]."/";
					if(empty($d29[1])) $d_29.="-/";else $d_29.=$d29[1]."/";
					if(empty($d29[2])) $d_29.="-";else $d_29=$d29[2];				
					if(empty($d30[0])) $d_30="-/";else $d_30=$d30[0]."/";
					if(empty($d30[1])) $d_30.="-/";else $d_30.=$d30[1]."/";
					if(empty($d30[2])) $d_30.="-";else $d_30.=$d30[2];					
					if(empty($d31[0])) $d_31="-/";else $d_31=$d31[0]."/";
					if(empty($d31[1])) $d_31.="-/";else $d_31.=$d31[1]."/";
					if(empty($d31[2])) $d_31.="-";else $d_31.=$d31[2];
					// Akhir pendefinisian variable
					
					$datet=substr($datet, 0, 7);
					
					$query="DELETE FROM `hr_atts`.`tbashfscha` WHERE `grpid`='".$value[1]."'";
					@mysql_query($query);					
					
					$query="INSERT INTO `hr_atts`.`tbashfscha` VALUES (`grpid`, `schtype`, `datet`, `d_01`, `d_02`, `d_03`, `d_04`, ";
					$query.="`d_05`, `d_06`, `d_07`, `d_08`, `d_09`, `d_10`, `d_11`, `d_12`, `d_13`, `d_14`, `d15`, `d_16`, `d_17`, ";
					$query.="`d_18`, `d_19`, `d_20`, `d_21`, `d_22`, `d_23`, `d_24`, `d_25`, `d_26`, `d_27`, `d_28`, `d_29`, `d_30`, ";
					$query.="`d_31`) VALUES ('$grpid', '$schtype', '$datet', '$d_01', '$d_02', '$d_03', '$d_04', '$d_05', '$d_06', ";
					$query.="'$d_07', '$d_08', '$d_09', '$d_10', '$d_11', '$d_12', '$d_13', '$d_14', '$d15', '$d_16', '$d_17', ";
					$query.="'$d_18', '$d_19', '$d_20', '$d_21', '$d_22', '$d_23', '$d_24', '$d_25', '$d_26', '$d_27', '$d_28', ";
					$query.="'$d_29', '$d_30', '$d_31')";					
					@mysql_query($query);
				}
				
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
			}else{
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File Type not support.</span>";
			}
		}
	} // end action post=process
	
	function isDate($str){	
		$stamp = strtotime($str);
		if (!is_numeric($stamp)){return FALSE;}
		  
		$month = date( 'm', $stamp );
		$day   = date( 'd', $stamp );
		$year  = date( 'Y', $stamp );
		 
		if (checkdate($month, $day, $year)){
			return TRUE;
		}else{
			return FALSE;
		} 
	}
	
	function isTime($str){
		$dates=date("Y-m-d")." ".$str;
		if (strtotime($dates) !== FALSE && strtotime($dates) <> -1){
			return TRUE;
		}else{
			return FALSE;
		} 
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Read File</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
<script language="javascript">
function validData(){
	var a=document.getElementById("criteria").value.replace(" ", "");
	
	if (a == ""){
		alert ('Criteria is empty..');
		return false;
	}
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization"> Import Data</span></p>
<form action="" method="post" name="frmRead" enctype="multipart/form-data">
  <table width="800" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="149" height="25" valign="top"><strong>File Import</strong></td>
    <td width="307" valign="top"><input type="file" name="myfile" id="myfile" /></td>
    <td width="324" colspan="2" rowspan="10" valign="top" style="border:1px solid #F00;padding:8px 8px 8px 8px;">
    <strong>Require File Import : </strong><br  />
    &nbsp;&nbsp;&nbsp;[Name_File_Log] &amp; &quot;_&quot; &amp; [Name_Machine] & ".txt&quot;<br /><br />
    <strong>&nbsp;&nbsp;&nbsp;Example : </strong><br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"GLOG_001.TXT"<br /><br /><br />  
    <strong>Require Format In File : </strong><br  />
    &nbsp;&nbsp;&nbsp;Records&nbsp;&nbsp;&nbsp;EmpID&nbsp;&nbsp;&nbsp;Result&nbsp;&nbsp;&nbsp;Method&nbsp;&nbsp;&nbsp;Mode&nbsp;&nbsp;&nbsp;FKey&nbsp;&nbsp;&nbsp;Sensor&nbsp;&nbsp;&nbsp;DateTime<br /><br />
    <strong>&nbsp;&nbsp;&nbsp;Example : </strong><br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;109-230&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;2009-11-09 07:49:00<br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2&nbsp;&nbsp;&nbsp;109-230&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;30&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;2009-11-09 17:12:00<br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3&nbsp;&nbsp;&nbsp;109-231&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;2009-11-09 07:56:00<br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;109-231&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;30&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;2009-11-09 23:12:00<br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;5&nbsp;&nbsp;&nbsp;109-232&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;2009-11-09 07:14:00<br />  
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;6&nbsp;&nbsp;&nbsp;109-232&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;4&nbsp;&nbsp;&nbsp;1&nbsp;&nbsp;&nbsp;30&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;2009-11-09 17:36:00<br /><br />
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;With Delimeter Tab
    </td>    
  </tr>
  <tr>
    <td height="35"><strong>Import To</strong></td>
    <td>
    <select name="criteria" id="criteria">
    <option value=""> ==Select One== </option>
    <?php
		$arr=array(1 => "Raw Data", "Shift Schedule");
		for ($i=1; $i <= count($arr); $i++){
			$ya=(strtolower($criteria) == strtolower($arr[$i]))?"selected":"";
			echo "<option value=\"$arr[$i]\" $ya> $arr[$i]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
		}
	?>
    </select>
    </td>
  </tr>
  <tr>
    <td height="25">&nbsp;</td>
    <td><input type="submit" name="process" id="process" value="process" onClick="return validData();" /></td>
  </tr>
  <tr>
    <td height="75" colspan="2" valign="top">
	<?php
		if (!empty($msg)){
			echo $msg;
		} 
	?>
    </td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  </table>
</form>
</body>
</html>