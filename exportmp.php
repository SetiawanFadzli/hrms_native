<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	require_once "php_writeexcel-0.3.0/class.writeexcel_workbook.inc.php";
    require_once "php_writeexcel-0.3.0/class.writeexcel_worksheet.inc.php";
	//require "function_file/function_CekAccess.php";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	getSystem();
	
	$fname = tempnam("/tmp", "manpower.xls"); //membuka sebuah file baru diletakkan dalam /tmp
	$workbook = &new writeexcel_workbook($fname); //workbook diberinama
	$worksheet = &$workbook->addworksheet(); //nambah worksheet
	
	$center  =& $workbook->addformat(array(
												   align => 'center',
												   border  =>1,
												   color   => 'black',
												   ));
			$centerbold  =& $workbook->addformat(array(
												   bold    => 1,
												   align => 'center',
												   border  =>1,
												   ));
			$left  =& $workbook->addformat(array(
												   align => 'left',
												   border  =>1,
												   color   => 'black',
												   ));
		   //=& $workbook->addformat(array('align' => 'center', 'bold' => 1));
			 $heading =& $workbook->addformat(array(
												bold    => 1,
												align  => 'center',
												color   => 'black',
												size    => 10,
												font    => 'Arial',
												border  =>1,
												fg_color => 'white',							
											));	
			$foo =& $workbook->addformat(array(
												bold    => 1,
												align  => 'center',
												color   => 'black',
												size    => 11,
												font    => 'Arial',
												border  =>0,
												fg_color => 'grey',							
											));	
			 
			 $headingcenter =& $workbook->addformat(array(
												border  =>0,
												bold    => 1,
												align  => 'center',
												border  =>1,
												color   => 'black',
												size    => 12,
												font    => 'Arial',					
											));	
			$headingcenter2 =& $workbook->addformat(array(
												border  =>0,
												
												align  => 'center',
												
												color   => 'black',
												size    => 7,
												font    => 'Arial',					
											));	
										
			$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
			$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
			$div=Cek_Access_ListDiv("`divisionname`",$keico_username);
			$criteria=getMyCookies("criteria");
			
			//echo "criteria ".$criteria."</br>";exit;
			if($criteria=="Division"){
				$jabatan="Division";
			$qry1="SELECT * from `hr_atts`.`tbtdivisiona` where branchfrid='$companyids' ";
			//echo "df".$qry1;

			$sql=@mysql_query($qry1);
			$n=0;
			$ROW=5;
			$no=0;
				while($res=@mysql_fetch_array($sql)){
				$n++;
				
				$no++;
				$kode[$n]=$res['divisionid'];
				$name[$n]=$res['divisionname'];
				$qry="SELECT count(divisionid) as totdiv from `hr_emp`.`tbempinfa` where divisionid='".$kode[$n].",".$name[$n]."'";
				
				$mysql=@mysql_query($qry);
				$myres=@mysql_fetch_array($mysql);
				
				$count[$n]=$myres['totdiv'];
							
					
					$worksheet->write($ROW+$no,0,$no,$center);
					$worksheet->write($ROW+$no,1,"'".$kode[$n],$center);
					$worksheet->write($ROW+$no,2,"$name[$n]",$left);
					$worksheet->write($ROW+$no,3,"",$left);
					$worksheet->write($ROW+$no,4,"",$left);
					$worksheet->merge_cells($ROW+$no,2,$ROW+$no,4);
					$worksheet->write($ROW+$no,5,"$count[$n]",$center);
			
				
				}
				
				
				
			}else if($criteria=="Department"){
				$jabatan="Department";
				$qry2="SELECT * from `hr_atts`.`tbtdepta` where companyid='$companyids'";
				//echo "dfds".$qry2;
				
				$sql2=@mysql_query($qry2);
				$n=0;
				$ROW=5;
				$no=0;
				while($res=@mysql_fetch_array($sql2)){
				$n++;
				
				$no++;
				$kode[$n]=$res['deptid'];
				$name[$n]=$res['deptname'];
				$qry="SELECT count(deptid) as totdep from `hr_emp`.`tbempinfa` where deptid='".$kode[$n].",".$name[$n]."'";
				
				$mysql=@mysql_query($qry);
				$myres=@mysql_fetch_array($mysql);
				
				$count[$n]=$myres['totdep'];
					
					
					$worksheet->write($ROW+$no,0,$no,$center);
					$worksheet->write($ROW+$no,1,"'".$kode[$n],$center);
					$worksheet->write($ROW+$no,2,"$name[$n]",$left);
					$worksheet->write($ROW+$no,3,"",$left);
					$worksheet->write($ROW+$no,4,"",$left);
					$worksheet->merge_cells($ROW+$no,2,$ROW+$no,4);
					$worksheet->write($ROW+$no,5,"$count[$n]",$center);
					//echo "qry ".$qry2."</br>";exit;
				
				}
			}else if($criteria=="Title"){
				$jabatan="Title";
				$qry3="SELECT * from `hr_atts`.`tbttitlea` where companyid='$companyids'";
				
				$sql3=@mysql_query($qry3);
				
				$ROW=5;
				$no=0;
				while($res=@mysql_fetch_array($sql3)){
				
				$no++;
				$kode[$n]=$res['titleid'];
				$name[$n]=$res['titlename'];
				$qry3="SELECT count(titleid) as totit, from `hr_emp`.`tbempinfa`, where titleid='".$kode[$n].",".$name[$n]."'";
				//echo "qry3 ".$qry3."</br>";
				$mysql3=@mysql_query($qry3);
				$myres3=@mysql_fetch_array($mysql3);
				
				$count[$n]=$myres3['totit'];
					
					
					$worksheet->write($ROW+$no,0,$no,$center);
					$worksheet->write($ROW+$no,1,"'".$kode[$n],$center);
					$worksheet->write($ROW+$no,2,"$name[$n]",$left);
					$worksheet->write($ROW+$no,3,"",$left);
					$worksheet->write($ROW+$no,4,"",$left);
					$worksheet->merge_cells($ROW+$no,2,$ROW+$no,4);
					
					$worksheet->write($ROW+$no,5,"$count[$n]",$center);
					//echo "qry ".$qry2."</br>";exit;
				
				}
			}else if($criteria=="Gender"){
				$jabatan="Gender";
				$query="select distinct(genderid) from `hr_emp`.`tbemppersinfa` where empid=''";
				$N=0;
				$sql5=@mysql_query($query);
				$ROW=5;
				$no=0;
				while($rese=@mysql_fetch_array($sql5)){
						$ROW=5;
						$N++;	
						$no++;
						$gender[$N]=$rese['genderid'];	
						//echo "gender ".$gender[$N]."</br>";
						$qry5="SELECT count(genderid) as toge from `hr_emp`.`tbemppersinfa` where genderid='$gender[$N]'";
						$mysql3=@mysql_query($qry5);
						$myres3=@mysql_fetch_array($mysql3);
						$count[$N]=$myres3['toge'];
						
						
						if($gender[$N] == "1,Male"){
							$kode="M";
						}else if($gender [$N] == "2,Female"){
							$kode="F";
						}
						
						$worksheet->write($ROW+$no,0,$no,$center);
						$worksheet->write($ROW+$no,1,$kode,$center);
						$worksheet->write($ROW+$no,2,$gender[$N],$left);
						$worksheet->write($ROW+$no,3,"",$left);
						$worksheet->write($ROW+$no,4,"",$left);
						$worksheet->merge_cells($ROW+$no,2,$ROW+$no,4);
						
						$worksheet->write($ROW+$no,5,$count[$N],$center);
						//echo "qry ".$qry2."</br>";exit;
						
						
				}
		
			}
			
//////////////////////////////////// write excel ///////////////////////////////////////////////////////////////
		$exp=explode(",",$companyids);
		$companya=$exp[1];
		$worksheet->write(0,0,"	MAN POWER ".date('Y'),$headingcenter);
		$worksheet->write(3,0,"(".$companya.")",$headingcenter2);
		$worksheet->merge_cells(0,0,2,5);	
		$worksheet->merge_cells(3,0,4,5);
		$worksheet->write(5,0,"No",$heading);
		
		$worksheet->write(5,1,"Code",$heading);
		
		$worksheet->write(5,2,$jabatan,$heading);
		$worksheet->write(5,3,"",$heading);
		$worksheet->write(5,4,"",$heading);
		$worksheet->merge_cells(5,2,5,4);
		
		$worksheet->write(5,5,"Count",$heading);
		
		$workbook->close();
				 
		header("Content-Type: application/x-msexcel; name=\"manpower.xls\"");
		header("Content-Disposition: inline; filename=\"manpower.xls\"");
	
		$fh=fopen($fname, "rb"); //membuka file namafile.xls , membacanya dan siap untuk mengolah dalam bentuk biner
		fpassthru($fh); //menuangkan data yang ada di buffer
		unlink($fname);
		//echo "<script language='javascript'>window.location='graphmanpowera.php'</script>"; 
	
		
		
			
?>