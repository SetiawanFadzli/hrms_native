<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbempleavecredit.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Employee Import Excel Leavecredits";
	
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
		set_time_limit(3600);
		$Tahun=date("Y");
		
		if (empty($criteria)){
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
			$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Criteria empty.</span>";
		}else if(!$fexst){
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
			$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File not exists or empty.</span>";	
		}else if(strtolower($criteria) == "leavecredits"){	
			include "function_file/function_importexcell.php";
			$sekarang=date("Y-m-d H i s");
			if (!empty($_FILES['myfile']['tmp_name']) || $tipe_file=="application/vnd.ms-excel"){
				$data = new Spreadsheet_Excel_Reader($_FILES['myfile']['tmp_name']);
				$baris = $data->rowcount($sheet_index=0);
				$lt=0;
				$no=0;
				$yes=0;
				$Employee="";
				for ($i=2; $i<=$baris; $i++){
					$lt++;
					for($j=1;$j<=7;$j++){
						$value[$j]=$data->val($i, $j);
						if(!empty($value[1])){
							$noletter=date("Ymdhis")."".$lt;
							if($j==1)$empid=$value[$j];
							if($j==3)$leavetaken=$value[$j];
							if($j==5)$old_annual=$value[$j];
							if($j==6)$old_leavecredits=$value[$j];
							if($j==7)$hangus=$value[$j];
						}
					}
					if(!empty($empid)){
						$query_cek="select * from `tbempinfa` where `empid`='$empid'";
						$execute=sql_query($query_cek);
						$num_bar=sql_num_rows($execute);
						if($num_bar >0){
							$rows=sql_fetch_array($execute);
								$annual=$rows['annualleave'];
								
								if($annual > 0){
									$leavecredit=$annual - $leavetaken;
									$query_Update="update `tbempinfa` set `leavecredits`='$leavecredit' where empid='$empid'";
									//echo $empid." ".$leavecredit." annual ".$annual." diambil ".$leavetaken."</br>";
									$hasil=sql_query($query_Update);
									if($hasil){
										$yes++;
										if($old_annual > 0){
											$qry_cek="select * from `tbempleavetemp` where empid ='$empid' and `datet`='2013-01-01'";
											$oj=sql_query($qry_cek);
											$jum=sql_num_rows($oj);
											if($jum < 1){
												sql_query("insert into `tbempleavetemp` values('$empid','$old_leavecredits','$old_annual','2013-01-01','$sekarang','$keico_username')");
											}
											
										}
										if($hangus > 0){
											$qry_cek="select * from `tbempleavetemp` where empid ='$empid' and `datet`='2013-04-01'";
											$oj=sql_query($qry_cek);
											$jum=sql_num_rows($oj);
											if($jum < 1){
												sql_query("insert into `tbempleavetemp` values('$empid','$hangus','$annual','2013-04-01','$sekarang','$keico_username')");
											}
											
										}
									}else {
										$no++;
									}
								}
								
						}else {
							$no++;
							if(!empty($Employee))$Employee.=", ";
							$Employee.=$empid;
						}
					}
				}
				if(!empty($Employee))$pesan="Data Not Exists In Employee..: ".$Employee;
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process.......Success  : ".$yes."......Failed : ".$no.".....".$pesan."</b><br />";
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
<title>Attendance -> Import Data Excell</title>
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
<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg</br></br>";}?>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Import Data Leave Credits From MS. Excel 2003 or Less</div>
<form action="tbempleavecredit.php" method="post" name="frmRead" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Import  Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <table width="800" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td width="110" height="30"><strong>File Import</strong></td>
            <td width="676" valign="top">
            <input type="file" name="myfile" id="myfile" size="40" />
            </td>
          </tr>
          <tr>
            <td height="30"><strong>Import To</strong></td>
            <td>
            <select name="criteria" id="criteria" style="width:150px;">
            <option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
            <?php
				$arr=array(1 => "Leavecredits");
				for ($i=1; $i <= count($arr); $i++){
					$ya=(strtolower($criteria) == strtolower($arr[$i]))?"selected":"";
					echo "<option value=\"$arr[$i]\" $ya> $arr[$i]</option>";
				}
			?>
            </select>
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
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="process" id="process" value="Process" onClick="return validData();" class="button_add" /> 
       
     </td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>