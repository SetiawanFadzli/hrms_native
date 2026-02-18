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
 
	$fname = tempnam("/tmp", "manpowerdetail.xls"); //membuka sebuah file baru diletakkan dalam /tmp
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
												border  =>1,
												bold    => 1,
												align  => 'center',
												border  =>1,
												color   => 'black',
												size    => 12,
												font    => 'Arial',					
											));	
			$headingcenter2 =& $workbook->addformat(array(
												border  =>1,
												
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
		
			// devinisi dulu apa yang dipilih
			if (strtolower($criteria)=='division'){
				$table='`tbtdivisiona`';			 	
				$field='divisionid';
				$nama='divisionname';
				$tah='division';
			}else if(strtolower($criteria)=='department'){
				$table='`tbtdepta`';			 	
				$field='deptid';
				$nama='deptname';
				$tah='department';	
			}else if(strtolower($criteria)=='title'){
				$table='`tbttitlea`';			 	
				$field='titleid';	
				$nama='titlename';
				$tah='title';
			}else if(strtolower($criteria)=='gender'){
				$tah='gender';//buat nama header nya
				// ambil data jumlah gender gan..	
				$qryg="SELECT distinct(genderid) as genderid  FROM `hr_emp`.`tbemppersinfa` order by genderid asc ";
				
				$sqlg=@mysql_query($qryg);
				 //kita kosongin dlu yachh
				
				$N=0;
				$baris=5;
				while($reg=@mysql_fetch_array($sqlg)){
					
					$N++;	
					
					$JUDUL[$N]=$reg['genderid'];
					$judulexcel="";
					if($JUDUL[$N] != NULL){
					//// cari karyaawan berdasakan gender nya brew..
						$select="Select * from `hr_emp`.`tbemppersinfa` where genderid='$JUDUL[$N]' order by genderid asc";
						//echo 'qryg'.$select.'';
						$query=@mysql_query($select);
						$no=0;
						while($reult=@mysql_fetch_array($query)){
							$baris++;
							$no++;
							$empid=$reult['empid'];
							//echo "empid ".$empid."</br>";
							$name=$reult['firstname'];
							$name.=(!empty($reult['midname']))?" ".$reult['midname']:"";
							$name.=(!empty($reult['lastname']))?" ".$reult['lastname']:"";
							$divi=$reg['genderid'];
							$explode=explode(",",$divi);
							$divi=$explode[1];
						/// cari total karywan per JK
						$qrycn="select count(genderid) as totalg from `hr_emp`.`tbemppersinfa` where genderid='$JUDUL[$N]'  ";
						$mysql=@mysql_query($qrycn);
						$fetch=@mysql_fetch_array($mysql);
						$count[$N]=$fetch['totalg'];
							//echo "cunt".$count[1]."</br>";
							if ($judulexcel==""){
								$judulexcel=$JUDUL[$N];
						
								judul(); // buat judul
								$baris++;
								
									;
								isi();
							
							}else{
								
								if ($judulexcel==$JUDUL[$N]){	
									
									isi(); //buat detail
		
										
								}
						}
					}
										
					}
					
				}// end looping
				
			}//end if
			
			$N=0;
			//select data yang akan dipilh
			$qry="Select * from `hr_atts`.".$table." order by ".$field." asc";
			$sql=@mysql_query($qry);
		
			//mulai proses looping untuk data yang dipilih misal department ato divisi ato apalah....
			$baris=5; //start penulisan dimulai dari baris ke 6
			while($res=@mysql_fetch_array($sql)){
				$N++; // jumlah data
				$jadi= $res[$field].",".$res[$nama];
				
				$JUDUL[$N]=$jadi; //total gabungan nama dan id
				
				//hitung jumlah karyawan perdepartment
				$qryc="Select count(".$field.") as totdiv from `hr_emp`.`tbempinfa` where ".$field."='$JUDUL[$N]' ";

				$sqlc=@mysql_query($qryc);
				$resc=@mysql_fetch_array($sqlc);
				$count[$N]=$resc['totdiv'];
				
				//munculin datanya buat dilooping 
				$cari="Select * from `hr_emp`.`tbempinfa` where ".$field."='$JUDUL[$N]'";
				$dapet=@mysql_query($cari);

				$judulexcel=""; //kita kosongin dlu yachh
				$no=0;
				while($hasil=@mysql_fetch_array($dapet)){ // start looping employye
					$baris++;
					$no++;
					$empid=$hasil['empid'];
					$name=$hasil['firstname'];
					$name.=(!empty($hasil['midname']))?" ".$hasil['midname']:"";
					$name.=(!empty($hasil['lastname']))?" ".$hasil['lastname']:"";
					
					$divi=$hasil[$field];
					//mulai proses penulisan kedalam excell
					
					//kalo judul pertamanya kosong maka diisi dlu judulnya
					if ($judulexcel==""){
					
						$judulexcel=$JUDUL[$N];
						
						judul(); // buat judul
						$baris++;
						
							;
						isi();
					}else{
						
						if ($judulexcel==$JUDUL[$N]){
						
							isi(); //buat detail
							
						}
					}
				}// end while looping employye
			}// end while
//////////////////////////////////// write excel ///////////////////////////////////////////////////////////////
		
		$worksheet->write(0,0,"	DETAIL MAN POWER ".date('Y'),$headingcenter);
		$worksheet->write(3,0,"(PT.MANE INDONESIA )",$headingcenter2);
		$worksheet->merge_cells(0,0,2,8);	
		$worksheet->merge_cells(3,0,4,8);
		
		
		$worksheet->write(5,0,"No",$center);
		$worksheet->write(5,1,"Empid",$center);
		$worksheet->write(5,2,"",$center);
		$worksheet->merge_cells(5,1,5,2);
		$worksheet->write(5,3,"Name",$center);
		$worksheet->write(5,4,"",$center);
		$worksheet->write(5,5,"",$center);
		$worksheet->merge_cells(5,3,5,5);
		$worksheet->write(5,6,$tah,$center);
		$worksheet->write(5,7,"",$center);
		$worksheet->write(5,8,"",$center);
		$worksheet->merge_cells(5,6,5,8);
		
		
		$workbook->close();
						 
		header("Content-Type: application/x-msexcel; name=\"manpowerdetail.xls\"");
		header("Content-Disposition: inline; filename=\"manpowerdetail.xls\"");
		$fh=fopen($fname, "rb"); //membuka file namafile.xls , membacanya dan siap untuk mengolah dalam bentuk biner
		fpassthru($fh); //menuangkan data yang ada di buffer
		unlink($fname); 
		
	
		function isi(){
			global $worksheet; global $baris; global $tambah; global $empid; global $name; global $divi; global $center; global $no; global $left;
			global $nomer; global $JUDUL; global $N; global $judulexcel;
		
			$worksheet->write($baris,0,$no,$center);
			$worksheet->write($baris,1,$empid,$center);
			$worksheet->write($baris,2,"",$center);
			$worksheet->write($baris,3,$name,$left);
			$worksheet->write($baris,4,"",$left);
			$worksheet->write($baris,5,"",$left);
			$worksheet->write($baris,6,$divi,$left);
			$worksheet->write($baris,7,"",$left);
			$worksheet->write($baris,8,"",$left);
			$worksheet->merge_cells($baris,1,$baris,2);
			$worksheet->merge_cells($baris,3,$baris,5);
			$worksheet->merge_cells($baris,6,$baris,8);
		}
		
		
		function judul(){
		global $worksheet; global $ro; global $heading; global $divisionid; global $N; global $count; global $baris; global $JUDUL;
			$worksheet->write($baris,0,$JUDUL[$N] ." = ".$count[$N]." User",$heading);
			$worksheet->write($baris,1,"",$heading);
			$worksheet->write($baris,2,"",$heading);
			$worksheet->write($baris,3,"",$heading);
			$worksheet->write($baris,4,"",$heading);
			$worksheet->write($baris,5,"",$heading);
			$worksheet->write($baris,6,"",$heading);
			$worksheet->write($baris,7,"",$heading);
			$worksheet->write($baris,8,"",$heading);
			$worksheet->merge_cells($baris,0,$baris,8);
		}
		if($workbook->close()){
			echo "<script language='javascript'>window.location='graphmanpowera.php'</script>"; 
		}
?>