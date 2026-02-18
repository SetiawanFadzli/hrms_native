<?php
	include "function_file/function_getsys.php";
	include "function_file/function_importexcell.php";
	getSystem();
	$keico_username=getMyCookies("keico_empid");

	if ($_POST["process"]){
		if (!empty($_FILES['files']['tmp_name']) || $_FILES['files']['type']=="application/vnd.ms-excel"){
			$data = new Spreadsheet_Excel_Reader($_FILES['files']['tmp_name']);
			$baris = $data->rowcount($sheet_index=0);
			$yes = 0;
			$no=0;
			$n=0;
			$bg=1;
				echo "<a href='imtovertime.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again..<p>";
				echo " <div style='overflow:auto; height:250px; width:500px;' >";
				echo "<table border='0'>";
					echo "<tr style='background:#9CF'>";
						echo "<th style='color:#000; font-size14px; '  width='30'> No </th>";
						echo "<th style='color:#000; font-size:14px'  width='100'>Employee Id </th>  ";
						echo "<th style='color:#000; font-size:14px' scope='col' width='150'>Name </th> ";
						echo "<th style='color:#000; font-size:14px' scope='col' width='150'>Date </th> ";
						echo "<th style='color:#000; font-size:14px' scope='col' width='100'>Hour In </th>  ";
						echo "<th style='color:#000; font-size:14px' scope='col' width='100'>Hour Out </th>  ";	
						echo "<th style='color:#000; font-size:14px' scope='col' width='100'>Desc </th>  ";	
					echo "</tr>";
					echo "</div>";
					echo "</table>";
			for ($i=2; $i<=$baris; $i++){ //baca per baris
				$noletter=date("YmdHis").$i;

				for ($j=1;$j<=8;$j++){ //setelah ketemu baris baru baca kolom yang ditentukan dengan 7 kolom
					$value[$j]=$data->val($i, $j);
				}

				$id=$value[1]; //buat cocoking kedalam database title id gan...
				$id=sprintf('%04d',$id);
				$hour_in=$value[6];
				$hour_out=$value[7];
				$descr=$value[8];
					
				if(!empty($value[1])){
					
					$select="select * from `hr_emp`.`tbempinfa` where empid='$id'";
					$sql=@mysql_query($select);
					if ($result=@mysql_fetch_array($sql)){
						$empid=$result['empid'];
					}else{
						$empid=$id;
					}
					
					$typeot='S';
					$usethistime='c';
					$now=date('Y-m-d');
					$cutbreak='c';
					$manualot='0';
											
					$a=mysql_query("select * from `hr_tas`.`tbaovertimea` where empid='$empid' and startdate='$value[5]'");
					$b=mysql_fetch_array($a);
					if($b){
						$qry1="Update `hr_tas`.`tbaovertimea` set hour_in='$hour_in',hour_out='$hour_out' where empid='$empid' and startdate='$value[5]'";
						$mq=@mysql_query($qry1);
						
						echo "<table border='0'>";
						
						if($n==0){
							$n++;
							echo "<tr style='font-family:Verdana, Geneva, sans-serif; background-color:#FFF'>";
							}else{
							$n=0;
							echo " <tr style='font-family:Verdana, Geneva, sans-serif; background-color:#CFE9FC'>";	
							}
							echo "<td style='size:10; font-size:12px;' width='30'>". $bg++."</td> ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[1]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='150'>".$value[2]. "</br> </td> ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[5]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[6]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[7]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[8]. "</br></td>  ";
							
						echo "</tr>";
						echo "</table>";
					
						$yes++;	
					}elseif(!$b){				
				
						$query="insert into `hr_tas`.`tbaovertimea` (`noletter`, `empid`, `startdate`, `typeot`, `hour_in`, `hour_out`, ";
						$query.="`descr`, `usethistime`, `updated`, `username`, `cutbreak`,`approved`,`notapproved`) values ('$noletter', '$empid', '$value[5]', '$typeot', ";
						$query.="'$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username','$cutbreak','c','')";
						$simpan=@mysql_query($query);
				
						echo "<table border='0'>";
						if($n==0){
							$n++;
							echo "<tr style='font-family:Verdana, Geneva, sans-serif; background-color:#FFF'>";
							}else{
							$n=0;
							echo " <tr style='font-family:Verdana, Geneva, sans-serif; background-color:#CFE9FC'>";	
						}
							echo "<td style='size:10; font-size:12px;' width='30'>". $bg++."</td> ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[1]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='150'>".$value[2]. "</br> </td> ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[5]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[6]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[7]. "</br></td>  ";
							echo "<td style='size:10; font-size:12px;' width='100'>".$value[8]. "</br></td>  ";
							
						echo "</tr>";
						echo "</table>";
						$yes++;
						
				}else{
					$no++;
					}					
			}
			$prc=1;
		}
		echo "<script language='javascript'>alert('Import process success..');</script>";
					}
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";	
	}
	
		
	if ($prc==1){
		Log_User("-----", $hal, "-----");
	}else{
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Overtime - Import MS. Excell to Data</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body id="content">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Import Data Overtime From MS. Excel 2003 or Less</span></p>
<form action="imtovertime.php" method="post" name="frmImp" enctype="multipart/form-data">
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden">
<table width="1000" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="93" height="25" valign="top"><strong>File Import :</strong></td>
    <td width="386" height="25" valign="top"><input type="file" name="files" id="files">  // example file attendance.xls </td>
   
    <td width="501" rowspan="18"></td>
    <td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
    <td><input type="submit" name="process" id="process" value="process"></td>
    </tr>
  <tr>
    </tr>
  <tr>
  </tr>
    <tr>
		
        </td>
      </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
      </table>
</table>
</div>
<?php } ?>
</form>
</body>

</html>