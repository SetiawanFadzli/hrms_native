<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_importexcell.php";
	getSystem();
	
	$valuemenu="tbpayimpmedical.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Reimburse Import Excel";
	
	$sekarang=date("Y-m-d H i s");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	if($_POST["download1"]){
		$myfile="example/medical budget.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if($_POST["download2"]){
		$myfile="example/medical transaction.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if ($_POST["process"] || $_GET['action']=='change'){		
		$criteria=$_POST["criteria"];
		$year=$_POST['year'];
		$tipe_file=$_FILES['myfile']['type'];
		$lokasifile=$_FILES['myfile']['tmp_name'];
		$namafile=$_FILES['myfile']['name'];
		$fexst=file_exists ($lokasifile);
		$namafiles=str_replace(".txt","", strtolower($namafile));
		$namafiles=str_replace(".xls","", $namafiles);
		$nodeids=explode("_",$namafiles);
		if($_POST['process']){
		
			set_time_limit(3600);
			
			if (empty($criteria)){
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Criteria empty.</span>";
			}else if(!$fexst){
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File not exists or empty.</span>";	
			}else if(strtolower($criteria) == "1"){	
				
				
				if (!empty($_FILES['myfile']['tmp_name']) || $tipe_file=="application/vnd.ms-excel"){
					$data = new Spreadsheet_Excel_Reader($_FILES['myfile']['tmp_name']);
					$baris = $data->rowcount($sheet_index=0);
					$lt=0;
					$no=0;
					$yes=0;
					$Employee="";
					for ($i=2; $i<=$baris; $i++){
						$lt++;
						for($j=1;$j<=3;$j++){
							$value[$j]=$data->val($i, $j);
							if(!empty($value[1])){
								$noletter=date("Ymdhis")."".$lt;
								if($j==1)$empid=$value[$j];
								if($j==3){
									if(!empty($value[$j])){
										$value[$j]=encrypt($value[$j]);
									}
									$budget=$value[$j];
								}
								
							}
						}
						if(!empty($empid)){
							$query_cek="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
							$execute=@mysql_query($query_cek);
							$num_bar=@mysql_num_rows($execute);
							if($num_bar >0){
								@mysql_query("delete from `hr_pay`.`tbpaymedbudget` where `empid`='$empid' and 
								`year`='$year'");
								$QRY_Update="insert into `hr_pay`.`tbpaymedbudget` (`empid`,`year`,`value`,`descr`,`updated`,`username`)  
								values ('$empid','$year','$budget','','$sekarang','$keico_username')";
								$hasil=@mysql_query($QRY_Update);
								if($hasil){
									$yes++;
								}else {
									$no++;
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
			}else if(strtolower($criteria)==2){
				$nmmonth_ind=array(1=>"januari", "februari", "maret", "april", "mei", "juni", "juli", "agustus", 
							   "september", "oktober", "november", "desember");
			
				$nmmonth_eng=array(1=>"january", "february", "march", "april", "may", "june", "july", "august", 
							   "september", "october", "novemver", "december");
				$Arr_Reimburse=array(1=>"medical","glasses","frame");
				
				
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
								if($j==3)$nominal=$value[$j];
								if($j==4){
									$fnd=array_search(strtolower($value[$j]),$Arr_Reimburse);
									if($fnd){
										$Type=$Arr_Reimburse[$fnd];
									}else {
										if(!empty($value[$j])){
											$Type=strtolower($value[$j]);
										}else {
											$Type="";
										}
										
									}
								}
								if($j==5){
									// Pecah tanggal dan dijadikan kedalam bentuk default
									$treatdate=$value[$j];
									
									$fnd=@strstr($treatdate, " ");
									if($fnd) $treatdates=@explode(" ", $treatdate);
									
									$fnd=@strstr($treatdate, "/");
									if($fnd) $treatdates=@explode("/", $treatdate);
									
									$fnd=@strstr($treatdate, "-");
									if($fnd) $treatdates=@explode("-", $treatdate);
									
									$day=$treatdates[0];
									$month=strtolower($treatdates[1]);
									$year=$treatdates[2];
									if(strlen($year) == 2){
										if($year >= 60)	$year="19".$year; else $year="20".$year; 
									}
									
									$fnd=array_search($month, $nmmonth_ind);
									if(empty($fnd)) $fnd=array_search($month, $nmmonth_eng);								
									if(!empty($fnd)) $month=$fnd;
									
									$TGL_Rawat=@date("Y-m-d", mktime(0, 0, 0, $month, $day, $year));
									
								}
								if($j==6)$StrDesc=$value[$j];
								
							}
						}
						if(!empty($empid)){
							$query_cek="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
							$execute=@mysql_query($query_cek);
							$num_bar=@mysql_num_rows($execute);
							if($num_bar >0){
								@mysql_query("delete from `hr_pay`.`tbpayreimbursea` where `empid`='$empid' and 
								`date_treat`='$TGL_Rawat' and `stmnt`='$Type'");
								$QRY_Insert="insert into `hr_pay`.`tbpayreimbursea` (`no`,`empid`,`date_treat`,
								`ttl_amount`,`strdesc`,`approved`,`stmnt`,`desc1`,`amount1`,`updated`,`username`,`cover`)
								values ('$noletter','$empid','$TGL_Rawat','$nominal','$StrDesc','c','$Type','$Type',
								'$nominal','$sekarang','$keico_username','100')";
								$hasil=@mysql_query($QRY_Insert);
								if($hasil){
									$yes++;
								}else {
									$no++;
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
		}
	} // end action post=process
	
	
	if(empty($year))$year=date("Y");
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
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Import Data  From MS. Excel 2003 or Less</span></p>
<form action="tbpayimpmedical.php?action=change" method="post" name="frmRead" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Import  Information</strong></td>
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
            <select name="criteria" id="criteria" style="width:150px;" onChange="frmRead.submit();">
            <option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
            <?php
				$arr=array(1 => "Yearly Medical Budgeting","Medical Transaction Detail");
				$ARR=array(1=>"1","2");
				for ($i=1; $i <= count($arr); $i++){
					$ya=(strtolower($criteria) == strtolower($ARR[$i]))?"selected":"";
					echo "<option value=\"$ARR[$i]\" $ya> $arr[$i]</option>";
				}
			?>
            </select>
            <?php if ($criteria==1){ ?>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Year</strong>&nbsp;&nbsp;&nbsp;<select name="year" id="year">
                <?php
				$SK=date("Y")+1;
				for($x=2000;$x<=$SK;$x++){
					$ya=($x==$year)?"selected":"";
					echo"<option value=\"$x\" $ya>$x</option>";
				}
				
				?>
                
                </select>
				
			<?php }?>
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
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="process" id="process" value="   process   " onClick="return validData();" />&nbsp;&nbsp;&nbsp;&nbsp;
         <input type="submit" name="download1" id="download1" value="  Download Example Yearly Medical Budget  ">
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     <input type="submit" name="download2" id="download2" value="  Download Example Reimburse Transaction  "> 
       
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