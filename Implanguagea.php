<?php
	include "function_file/function_getsys.php";
	include "function_file/function_importexcell.php";
	getSystem();
	$keico_username=getMyCookies("keico_empid");
	
	if ($_POST["process1"]){
		if (!empty($_FILES['files']['tmp_name']) || $_FILES['files']['type']=="application/vnd.ms-excel"){
			$data = new Spreadsheet_Excel_Reader($_FILES['files']['tmp_name']);
			$baris = $data->rowcount($sheet_index=0);
			$yes = 0;
			$no=0;
			$n=0;
			$bg=1;
				echo "<a href='Implanguagea.php'>Click ME </a> if you want go to page ''Import Log Data Language'' again..<p>";
				echo " <div style='overflow:auto; height:250px; width:500px;' >";
				echo "<table border='0'>";
					echo "<tr style='background:#9CF'>";
						echo "<th style='color:#000; font-size14px; '  width='30'> No </th>";
						echo "<th style='color:#000; font-size:14px'  width='100'>User Id </th>  ";
						echo "<th style='color:#000; font-size:14px' scope='col' width='150'>Name </th> ";
						echo "<th style='color:#000; font-size:14px' scope='col' width='100'>Language </th>  ";
					echo "</tr>";
					echo "</div>";
					echo "</table>";
			for ($i=2; $i<=$baris; $i++){ //baca per baris
				$noletter=date("YmdHis").$i;
				
				for ($j=1;$j<=7;$j++){ //setelah ketemu baris baru baca kolom yang ditentukan dengan 4 kolom
					$value[$j]=$data->val($i, $j);
				}
			
				$empid=$value[1]; //untuk empidnya
				$languange=$value[3]; //untuk languangenya
				$skill=$value[4]; // untuk skill
				$passive=$value[5]; // untuk pasive
				$active=$value[6]; // untuk active
				$desc=$value[7]; // untuk desc
				$now=date('Y-m-d');
				
				
				if (strtolower($skill)=='pasive'){
					$skill='1,Pasive';
				}else if (strtolower($skill)=='active'){
					$skill='2,Active';
				}else if (strtolower($skill)=='both'){
					$skill='3,Both';
				}
				
				//echo "empid ".$empid."lang ".$lang."skill ".$skill."pass ".$passive."active ".$active."desc ".$desc."<br>";
				//exit;
				//cari IDnya dulu kedalam database langeage
				$select="select * from `hr_atts`.`tbtlanga` where descr like '%$languange%'";
				$sql=@mysql_query($select);
				$result=@mysql_fetch_array($sql);
				if ($result){
					$languange=$result['langid'].",".$result['descr'];
				}else{
					$languange=$value[3];
				}
				
				//proses penyimpanan	
				if(!empty($value[1])){
					$select="select * from `hr_emp`.`tbemplanguagea` where empid='$empid' and langid='$languange'";
					$sql=@mysql_query($select);
					$result=@mysql_fetch_array($sql);		
								
					if ($result){
						save_History('`hr_emp`.`tbemplanguageah`','`hr_emp`.`tbemplanguagea`','empid',$empid);
						$sqlquery1="UPDATE `hr_emp`.`tbemplanguagea` SET langid='$languange',authority='$skill',passiveval='$passive',activeval='$active',descr='$desc',weighting='$bobot', updated='$now',username='$keico_username' where empid='$empid' and langid='$languange'";
						$simpan=@mysql_query($sqlquery1);
					}else{
						$sqlquery1="insert into `hr_emp`.`tbemplanguagea` values ('$empid','$languange','$skill','$passive','$active','$desc','$bobot','$now','$keico_username')";
						$simpan=@mysql_query($sqlquery1);
					}
						
					echo "<table border='0'>";
						if($n==0){
							$n++;
							echo "<tr style='font-family:Verdana, Geneva, sans-serif; background-color:#FFF'>";
							}else{
							$n=0;
							echo " <tr style='font-family:Verdana, Geneva, sans-serif; background-color:#CFE9FC'>";	
						}
							echo "<td style='size:11; font-size:12px;' width='30'>". $bg++."</td> ";
							echo "<td style='size:11; font-size:12px;' width='100'>".$value[1]. "</br></td>  ";
							echo "<td style='size:11; font-size:12px;' width='140'>".$value[2]. "</br> </td> ";
							echo "<td style='size:11; font-size:12px;' width='100'>".$value[3]. "</br></td>  ";
							echo "</tr>";
							echo "</table>";
							$yes++;
					}else{
					$no++;
					}
				}
			$prc=1;
			} //end for

		echo "<script language='javascript'>alert('Import process success..');</script>";
		}
			if ($no>0){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";	
				for($c=1;$c<=$x;$c++){
					echo $c.". ".$noempid[$c]."--> ".$namaempid[$c]."</br>";
				}			
			}
	if ($prc==1){
		//echo "<a href='imtovertime.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again..";
		Log_User("-----", $hal, "-----");
	}else{
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Salary - Import MS. Excell to Data</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body id="content">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Import Log Data Language From MS. Excel 2003 or Less</span></p>
<form action="implanguagea.php" method="post" name="frmImp" enctype="multipart/form-data">
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden">
<table width="1000" border="0" cellspacing="2" cellpadding="2">
        <tr>
        	<td height="30" colspan="3" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Import  Information</strong></td>
        </tr>
        <tr>
        	<td height="5"></td>
        </tr>
        <tr>
            <td width="93" height="25" valign="top"><strong>File Import :</strong></td>
            <td width="509" height="25" valign="top"><input type="file" name="files" id="files"> 
            // example file &quot;Import Family.xls&quot;</td> 
            
            <td width="378" rowspan="2"></td>
        
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td><input type="submit" name="process1" id="process1" value="process"></td>
        </tr>
 </table>
</div>
<?php } ?>
</form>
</body>

</html>