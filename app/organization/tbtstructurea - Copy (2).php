<?php
		
	include "function_file/function_getsys.php";

  	getSystem();
	// ECHO "MASUK";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if (!empty($companyids)) list($companyid, $companyname)= explode(",", $companyids);
	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0;  $ArrComp=array(); 
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} 
		}
	}
	
	if($_GET['action']=='change'){
		$companys=$_POST['company'];
	}
	
	$query_cek="select * from `tbtcompanya` order by companyid";
	
	$get=sql_query($query_cek);
	$total=sql_num_rows($get);
	if($total>0){
		$catch=sql_fetch_array($get);
		$companys=$catch['companyid'];
		$comp_id=$catch['companyid'];
	}
	
	$specialLine=false;
	$specialSubLine=false;
?>

<!DOCTYPE html>
<html>
	<head>
        <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
        <title>Organization Charts</title>
        <link rel="stylesheet" href="style/bootstrap.min.css"/>
        <link rel="stylesheet" href="style/jquery.jOrgChart.css"/>
        <link rel="stylesheet" href="style/custom.css"/>
        <link href="style/prettify.css" type="text/css" rel="stylesheet" />
        <link media="screen" rel="stylesheet" href="style/colorbox.css" />
        <link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
        <link href="style/print.css" rel="stylesheet" media="print" type="text/css">
        <script src="js/jquery.colorbox-min.js" type="text/javascript"></script>
        <script type="text/javascript" src="js/prettify.js"></script>
        <script type="text/javascript" src="js/jquery-1.8.16.min.js"></script>
        <script type="text/javascript" src="js/jquery-ui-1.7.1.min.js"></script>
        <script src="js/jquery.jOrgChart.js"></script>
        <script>
            jQuery(document).ready(function() {
                $("#org").jOrgChart({
                    chartElement : '#chart',
                    dragAndDrop  : true
                });
            });
            
            var stile = "top=70, left=250, width=800, height=800,scrollbars=1";
            
            function Popup(apri) {
                window.open(apri, "", stile);
            }
        </script>
		
  	</head>
	
  	<body onload="prettyPrint();">
		<div id="structure" style="color: #000;">
			<?php 
				
				$dirImage="function_file/function_setimage.php";
				
				if($total > 1){
					
					$selec="select * from `tbtcompanya` where `companyid`='$companyid' order by `companyid`";
					 
					$find=sql_query($selec);
					$p=0;
					while($ono=sql_fetch_array($find)){
						$ketemu=array_search($ono['companyname'], $ArrComp);
						if($ketemu){ 
							$p++; 
							$comp[$p]=$ono['companyid'];
							$comp_name[$p]=$ono['companyname'];
						}
					}
					  
					$jumlah=count($comp);
					 
					if($jumlah > 1){
						 echo "</br><label><strong>Company  : </strong></label>&nbsp;&nbsp;&nbsp; ";
						 echo "<select name=\"company\" id=\"company\" onChange=\"FrmChart.submit();\">";
						 echo "<option value=\"\">== Select One ==</option> ";
						 
						 for($m=1;$m<=$jumlah;$m++){
							$ya=($comp[$m]==$companys)?"selected":""; 
							echo "<option value=\"$comp[$m]\" $ya>$comp_name[$m]</option>";
						 }
						 
						echo "</select> "; 
					}else {
						$companys=$comp[1];
					}
				}
	   
				$query_com="select * from `tbtcompanya` where `companyid`='$companys'";
				$s=sql_query($query_com);
				
				while($f=sql_fetch_array($s)){
					$companyid=$f['companyid'].",".$f['companyname'];
					$comp_id=$f['companyid'];
					$companyname=$f['companyname'];
				}
		?>
    
		&nbsp; &nbsp; 
    
		<?php	
			$i=0;
			$query_pos="select * from `tbtpositiona` order by `grade` desc";
			
			$execute_pos=sql_query($query_pos);
		
			while($rowgrade=sql_fetch_array($execute_pos)){
				$i++;
				$grade[$i]=$rowgrade['positionid'].",".$rowgrade['descr'];
				$tingkatan[$i]=$rowgrade['grade'];
			}
		
			$datenow=date("Y-m-d");
		
			$query="select * from `tbempinfa` where `positionid`='".$grade[1]."' and `companyid`='$companyid' 
					 limit 1";
			// echo $query;
	// exit;
			$execute=sql_query($query);
			$wonten=sql_num_rows($execute);
			
			if($wonten > 0){
				$row=sql_fetch_array($execute);		  
			if($row){
				$name.=$row['firstname'];
				$name.=(!empty($row['midname']))?" ".$row['midname']:"";
				$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
				$email=$row['email'];
				$posisi=$row['positionid'];
				$empid_presdir=$row['empid'];
				list($idjabatan, $jabatan)=explode(",", $posisi);
				$empstsid=$row['empstsid'];
				
				if($empstsid=="3,Not Active"){ //JIKA KARYAWAN DENGAN POSISI PALING TINGGI NYA SUDAH RESIGN MAKA TIDAK DITAMPILKAN. KARENA JORG CHART HARUS ADA 1 DENGAN POSISI PALING TINGGI
					echo "<style>
								#chart > .jOrgChart > table > tbody > tr > td > .node{
									display:none;
								}
								
								#chart > .jOrgChart > table > tbody > tr > td > .line{
									display:none;
								}
							</style>";
				}
				
				$img="<img src='$dirImage?action=employee&id=".$row['empid']."' width='55' height='65' />";
			}else{
				$name=""; $img=""; $email=""; $hometelp=""; $homehp=""; $inttelp=""; $deptid="";
			}
			
			$link="employee.php?menu=tbempinfa.php&amp;action=edit2&amp;idemp=$empid_presdir";
			
			//=====================GRADE A======================================================
			echo "<ul id=\"org\" style=\"display:none\">";
				echo "<li style=\"display:none\">
						<table style=\"display:none\" width=\"100%\" border=\"1\" cellspacing=\"2\" cellpadding=\"2\">
							<tr>
								<td colspan=\"2\" height=\"5\"></td>
							</tr>
							<tr>
							  <td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
								  $jabatan
							  </td>
							</tr>
							<tr>
								<td height=\"15\" align=\"center\" valign=\"bottom\">$img</td>
							</tr>
							<tr>
								<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
									<a href=\"javascript:Popup('$link')\" id=\"president\">$name </a>
								</td>
							</tr>
						</table>
					<ul>";
			//=====================END GRADE A===================================================
						$companys=$companys . "," . $companyname;
						$query="select * from `tbempinfa` where `supervisor`='$empid_presdir' and `companyid`='$companys' 
								and `empstsid` <> '3,Not Active' order by `firstname` asc";
						$execute=sql_query($query);
						$numg=sql_num_rows($execute);
						$p=0;			
				
						while($row=sql_fetch_array($execute)){
							$p++;
							$name="";
							$name.=$row['firstname'];
							$name.=(!empty($row['midname']))?" ".$row['midname']:"";
							$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
							$posisi=$row['positionid'];
						
							list($idjabatan, $jabatan)=explode(",", $posisi);
						
							$empid_level2=$row['empid'];
				
							$img="<img src='$dirImage?action=employee&id=".$row['empid']."' width='55' height='65' />";
					
							if(($posisi=="DIR,Direktur Operasional") || ($posisi=="DIR2,Direktur Pemasaran, Keuangan & Umum")){
								$classLi="lvl2";
								$specialLine=true;
							}else{
								$classLi="lvl3";
							}
					
							$link="employee.php?menu=tbempinfa.php&amp;action=edit2&amp;idemp=$empid_level2";
					
							//==========================GRADE B==========================================================
							echo "<li class=\"{$classLi}\">
								<table width=\"100%\"  border=\"0\" cellspacing=\"2\" cellpadding=\"2\">
								  <tr>
									<td colspan=\"2\" height=\"5\"></td>
								  </tr>
								  <tr>
									<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
										$jabatan
									</td>
								  </tr>
								  <tr>
									<td height=\"15\" align=\"center\" valign=\"bottom\">$img</td>
								  </tr>
								  <tr>
									<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
										<a href=\"javascript:Popup('$link')\">$name </a>
									</td>
								  </tr>
								</table> 
								<input type=\"hidden\" id=\"level_num\" value=\"$numg\">";
							//=======================END GRADE B=========================================================
						
							$query="select * from `tbempinfa` where `supervisor`='$empid_level2'";
							$query.="and `companyid`='$companys' and `empstsid` <> '3,Not Active' ";;
							$exec=sql_query($query);
							$num1=sql_num_rows($exec);
							
							if($num1 == 0){
								echo "<div style=\"height: 26px; width: 100%; background: #FFF; position: relative;\"></div>";	
							}
						
							if($num1 > 0){
								echo "<ul>";
								$k=0;
							
								while($row=sql_fetch_array($exec)){
									$k++;
								
									$name="";
									$name.=$row['firstname'];
									$name.=(!empty($row['midname']))?" ".$row['midname']:"";
									$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
									$email=explode(",",$row['deptid']);
									$empid_level3=$row['empid'];
									$position=$row['positionid'];
									$pembanding=explode(",",$position);
									list($idjabatan, $jabatan)=explode(",", $position);
								
									$img="<img src='$dirImage?action=employee&id=".$row['empid']."' width='55' height='65' />";
									
									$link="employee.php?menu=tbempinfa.php&amp;action=edit2&amp;idemp=$empid_level3";
									
									if($classLi=="lvl2"){
										$classLi2="lvl4";
									} else {
										$classLi2="";
									}
									
									//=============================GRADE D=========================================================
									echo "<li class=\"{$classLi2}\">
										<table width=\"100%\" border=\"0\" cellspacing=\"2\" cellpadding=\"2\">
										  <tr>
											<td colspan=\"2\" height=\"5\"></td>
										  </tr>
										  <tr>
											<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
												$jabatan 
											</td>
										  </tr>
										  <tr>
											<td height=\"15\" align=\"center\" valign=\"bottom\">
												$img
											</td>
										  </tr>
										  <tr>
											<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
												<a href=\"javascript:Popup('$link')\" id=\"level2".$k."\">$name </a>
											</td>
										  </tr>
										</table> 
										<input type=\"hidden\" id=\"level_num1\" value=\"$num1\">";
								  //=============================END GRADE D=========================================================
										
										$query_level3="select * from `tbempinfa` where `supervisor`='$empid_level3'";
										$query_level3.="and `companyid`='$companys' and `empstsid` <> '3,Not Active'";;
										$exec_level3=sql_query($query_level3);
										$num_level3=sql_num_rows($exec_level3);
								
										if($num_level3 > 0){
											echo "<ul>";
											while ($row_level3=sql_fetch_array($exec_level3)){
												$t++;
												$name_level3="";
												$name_level3.=$row_level3['firstname'];
												$name_level3.=(!empty($row_level3['midname']))?" ".$row_level3['midname']:"";
												$name_level3.=(!empty($row_level3['lastname']))?" ".$row_level3['lastname']:"";
												$position_level3=$row_level3['positionid'];
												$empid_level4=$row_level3['empid'];
												list($idjabatan, $jabatan)=explode(",", $position_level3);
												
												$img_level3="<img src='$dirImage?action=employee&id=".$row_level3['empid']."' width='55' height='65' />";
												$link="employee.php?menu=tbempinfa.php&amp;action=edit2&amp;idemp=$empid_level4";
												
												echo "<li>	
														<table width=\"100%\" border=\"0\" cellspacing=\"2\" cellpadding=\"2\" >
														  <tr>
															<td colspan=\"2\" height=\"5\"></td>
														  </tr>
														  <tr>
															<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
																$jabatan
															</td>
														  </tr>
														  <tr>
															  <td height=\"15\" align=\"center\" valign=\"bottom\">$img_level3</td>
														  </tr>
														  <tr>
															  <td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
																 <a href=\"javascript:Popup('$link')\" >$name_level3 Tes</a>
															  </td>
														  </tr>
														</table>
														
														<input type=\"hidden\" id=\"level_num3\" value=\"$num_level3\">
														";
														
														
														$query_level4="select * from `tbempinfa` where `supervisor`='$empid_level4'";
														$query_level4.="and `companyid`='$companys' and `empstsid` <> '3,Not Active'";;
														$exec_level4=sql_query($query_level4);
														$num_level4=sql_num_rows($exec_level4);
														
														if($num_level4 > 0){
															echo "<ul>";
															
															while ($row_level4=sql_fetch_array($exec_level4)){
																$t++;
																$name_level4="";
																$name_level4.=$row_level4['firstname'];
																$name_level4.=(!empty($row_level4['midname']))?" ".$row_level4['midname']:"";
																$name_level4.=(!empty($row_level4['lastname']))?" ".$row_level4['lastname']:"";
																$position_level4=$row_level4['positionid'];
																$empid_level5=$row_level4['empid'];
																list($idjabatan, $jabatan)=explode(",", $position_level4);
																
																$img_level4="<img src='$dirImage?action=employee&id=".$row_level4['empid']."' width='55' height='65' />";
																$link="employee.php?menu=tbempinfa.php&amp;action=edit2&amp;idemp=$empid_level5";
																
																echo "<li>	
																	<table width=\"100%\" border=\"0\" cellspacing=\"2\" cellpadding=\"2\" >
																	  <tr>
																		<td colspan=\"2\" height=\"5\"></td>
																	  </tr>
																	  <tr>
																		<td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
																			$jabatan
																		</td>
																	  </tr>
																	  <tr>
																		  <td height=\"15\" align=\"center\" valign=\"bottom\">$img_level4</td>
																	  </tr>
																	  <tr>
																		  <td height=\"35\" align=\"center\" valign=\"top\" style=\"padding: 5px;\">
																			 <a href=\"javascript:Popup('$link')\" >$name_level4 </a>
																		  </td>
																	  </tr>
																	</table>
																	
																	<input type=\"hidden\" id=\"level_num4\" value=\"$num_level4\"></li>";
															}
															echo "</ul>";
														}
													   echo "</li>";
												}
												echo "</ul>";
											}
							 		echo "</li>";
								}		
								echo "</ul>";
							}
				
						echo "</li>";
					}
			
	 		echo "</ul>
		  	</li>
		</ul>";
	}
	?>     
   	</div> 
    
  	<div id="chart" class="orgChart"></div>
    
	<?php if($specialLine){ ?>
    
	<style>
		.jOrgChart .lvl3line{
			height:210px;
		}
		.jOrgChart .lvl2{
			margin-top:-180.5px;
			
		}
		.jOrgChart .lvl4{
			margin-top:-40.5px;
		}
	</style>
    
    <?php } ?>
</body>
</html>
