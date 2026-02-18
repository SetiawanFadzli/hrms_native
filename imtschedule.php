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
			for ($i=5; $i<=$baris; $i++){ //baca per baris
				$noletter=date("YmdHis").$i;

				for ($j=1;$j<=34;$j++){ //setelah ketemu baris baru baca kolom yang ditentukan dengan 4 kolom
					$value[$j]=$data->val($i, $j);
				}
				$id=$value[1]; //buat cocoking kedalam database title id gan...
				//$id=sprintf('%04d',$id);
					
				if(!empty($value[2])){
					
					$select="select * from `hr_tas`.`tbashfscha`";
					$sql=@mysql_query($select);
					if ($result=@mysql_fetch_array($sql)){
						$groupid=$result['groupid'];	
					}
					
					$groupid=$value[2];
					$datet=$value[3];
					for($k=4;$k<=34;$k++){
						if($value[$k]==''){
							$dy[$k]="/}";
						}else{
						$dy[$k]=$value[$k]."/}";
						}
					}
					
					$d_="d_";
					$a=@mysql_query("select * from `hr_tas`.`tbashfscha` where groupid='$groupid' and datet='$datet' ");
					$b=@mysql_fetch_array($a);
					if($b){
						$qry1="Update `hr_tas`.`tbashfscha` set";
						$m=0;
						for($x=4;$x<=34;$x++){
							$m++;
								if($m<=9){
									$d_="`d_"."0".$m."`='".$dy[$x]."',";
								}else{
									$d_="`d_".$m."`='".$dy[$x]."',";
								}
							$qry1.=$d_;	
						}
						
						$qry1.="`username`='$keico_username' where `groupid`='$groupid' and `datet`='$datet' ";
						$mq=@mysql_query($qry1);
						
						echo "<table border='0'>";
						$yes++;	
					}elseif(!$b){				
				
						$query="insert into `hr_tas`.`tbashfscha` (`groupid`, `datet`, `schtype`,";
						for($k=1;$k<=31;$k++){
							if($k<=9){
								$d_="`d_"."0".$k."`";
							}else{
								$d_="`d_".$k."`";
							}
							$query.=$d_.",";	
						}
						$query.=" `updateid`, `username`, `flagcopy`, ";
						$query.="`monthflag`, `shift1`, `shift2`, `shift3`, `countshift`) values ('$groupid', '$datet', '',";
						for($k=4;$k<=34;$k++){
							$query.="'".$dy[$k]."',";
						}
						$query.="'$now','$keico_username','0','','','','','' )";
						$simpan=@mysql_query($query);
				
						echo "<table border='0'>";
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
<form action="imtschedule.php" method="post" name="frmImp" enctype="multipart/form-data">
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden">
<table width="1000" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="93" height="25" valign="top"><strong>File Import :</strong></td>
    <td width="386" height="25" valign="top"><input type="file" name="files" id="files">  // example file attendance.xls </td>
   
    <td width="501" rowspan="18"></td>
    <td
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