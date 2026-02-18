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
	
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	$FROM="`hr_emp`.`tbempinfa`";	
	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	$ORDER=" ORDER BY firstname";

  	$query="select *, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) ";
	$query.="As `fullname` from ".$FROM." where ".$WHERE.$ORDER;

	$sql = @mysql_query ($query);

	//echo $query;exit;
	$fname = tempnam("/tmp", "EMPLOYEE.xls"); //membuka sebuah file baru diletakkan dalam /tmp
	$workbook = &new writeexcel_workbook($fname); //workbook diberinama
	$worksheet = &$workbook->addworksheet('EMPLOYEE'); //nambah worksheet
	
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
			$right  =& $workbook->addformat(array(
												   align => 'right',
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
												fg_color => 'yellow',							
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
			
		//====================================untuk SUMMARY SALARY================================================================
		//====================================untuk SUMMARY SALARY================================================================
			$n=0;
			$ROW=0;
			$no=0;
			while($r=@mysql_fetch_array($sql)){ //looping per salary
				$n++;
				$no++;			
				//=========================salary===================
				$worksheet->write($no,0,$no,$center);
				$worksheet->write($no,1,$r['empid'],$left);
				$worksheet->write($no,2,$r['fullname'],$left);
				$worksheet->write($no,3,$r['userid'],$left);
				$worksheet->write($no,4,$r['divisionid'],$left);
				$worksheet->write($no,5,$r['deptid'],$left);
				$worksheet->write($no,6,$r['positionid'],$left);
				$worksheet->write($no,7,$r['titleid'],$left);
				$worksheet->write($no,8,date('d-M-y',strtotime($r['hiredate'])),$left);
				$worksheet->write($no,9,date('d-M-y',strtotime($r['resigndate'])),$left);
				$worksheet->write($no,10,$r['empstsid'],$left);
				$worksheet->write($no,11,$r['taxid'],$left);
				$worksheet->write($no,12,$r['taxmethodid'],$left);
				$worksheet->write($no,13,$r['typepayment'],$left);
				$worksheet->write($no,14,$r['shiftid'],$left);
				$worksheet->write($no,15,$r['groupid'],$left);
				$worksheet->write($no,16,$r['accname'],$left);
				$worksheet->write($no,17,$r['bankid'],$left);
				$worksheet->write($no,18,$r['accnumber'],$left);
				$worksheet->write($no,19,$r['email'],$left);
				$worksheet->write($no,20,$r['anualleave'],$left);
				$worksheet->write($no,21,$r['leavecredits'],$left);
				$worksheet->write($no,22,$r['maxcredits'],$left);
				$worksheet->write($no,23,$r['jamsostek'],$left);
				$worksheet->write($no,24,$r['otid'],$left);
				$worksheet->write($no,25,$r['empcatid'],$left);
				$worksheet->write($no,26,$r['paygrpid'],$left);
				$worksheet->write($no,27,$r['maritalcid'],$left);
				$worksheet->write($no,28,$r['lunchid'],$left);
				$worksheet->write($no,29,$r['transid'],$left);
				$worksheet->write($no,30,$r['paymedicalid'],$left);
				$worksheet->write($no,31,$r['payhostpitalid'],$left);
				
			}
			$no=0;
			$worksheet->write($no,0,"No",$heading);
			$worksheet->write($no,1,'NIK',$heading);
			$worksheet->write($no,2,'NAME',$heading);
			$worksheet->write($no,3,'USER ID',$heading);
			$worksheet->write($no,4,'DIVISI',$heading);
			$worksheet->write($no,5,'DEPARTMENT',$heading);
			$worksheet->write($no,6,'POSISI',$heading);
			$worksheet->write($no,7,"TITLE",$heading);
			$worksheet->write($no,8,'TANGGAL JOIN',$heading);
			$worksheet->write($no,9,'TANGGAL RESIGN',$heading);
			$worksheet->write($no,10,'STATUS',$heading);
			$worksheet->write($no,11,'NPWP',$heading);
			$worksheet->write($no,12,'METODE PAJAK',$heading);
			$worksheet->write($no,13,'PEMBAYARAN',$heading);
			$worksheet->write($no,14,'SHIFT',$heading);
			$worksheet->write($no,15,'GROUP',$heading);
			$worksheet->write($no,16,'NAMA AKUN',$heading);
			$worksheet->write($no,17,'NAMA BANK',$heading);
			$worksheet->write($no,18,'NO AKUN',$heading);
			$worksheet->write($no,19,'EMAIL',$heading);
			$worksheet->write($no,20,'CUTI TAHUN',$heading);
			$worksheet->write($no,21,'SISA CUTI',$heading);
			$worksheet->write($no,22,'MAKSIMAL CUTI',$heading);
			$worksheet->write($no,23,'JAMSOSTEK',$heading);
			$worksheet->write($no,24,'TYPE OVERTIME',$heading);
			$worksheet->write($no,25,'STATUS GAJI',$heading);
			$worksheet->write($no,26,'KOMPONEN GAJI',$heading);
			$worksheet->write($no,27,'STATUS PAJAK',$heading);
			$worksheet->write($no,28,'MEAL',$heading);
			$worksheet->write($no,29,'TRANSPORT',$heading);
			$worksheet->write($no,30,'MEDIKAL',$heading);
			$worksheet->write($no,31,'HOSPITAL',$heading);
			$worksheet->set_Column(0,0,4); //nik
			$worksheet->set_Column(1,1,18); //nik
			$worksheet->set_Column(2,2,25); //nik
			$worksheet->set_Column(3,3,10); //nik
			$worksheet->set_Column(4,6,25); //nik
			$worksheet->set_Column(6,31,20); //nik
		$workbook->close();
		 
		header("Content-Type: application/x-msexcel; name=\"employee.xls\"");
		header("Content-Disposition: inline; filename=\"employee.xls\"");
	
		$fh=fopen($fname, "rb"); //membuka file namafile.xls , membacanya dan siap untuk mengolah dalam bentuk biner
		fpassthru($fh); //menuangkan data yang ada di buffer
		unlink($fname);
		//echo "<script language='javascript'>window.location='graphmanpowera.php'</script>"; 			
?>