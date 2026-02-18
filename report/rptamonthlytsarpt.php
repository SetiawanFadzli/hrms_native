<?php	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_sec", $koneksi);

	if ($_POST["preview"]){
		global $pubempid;
		global $pubstartdate;
		global $pubenddate;
		
		require ('fpdf16/fpdf.php');
		
		$empid = $_POST['empid'];
   		$firstname = $_POST['name'];
	    $deptid = $_POST['deptid'];
		$titleid = $_POST['titleid'];
		
		//filter user

		if ($empid=="*" && $deptid=="*") {			
			$sqlR="SELECT * FROM `hr_emp`.`tbempinfa`"; }
		else if ($empid !="*"){
			$sqlR="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `tbempinfa`.`empid`='$empid'"; }
		else if ($deptid !="*" && $empid=="*"){
			$sqlR="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `tbempinfa`.`deptid`='$deptid' ORDER BY `tbempinfa`.`empid`"; }			
		
		$from =$_POST['datepicker'];	
		$to =$_POST['datepicker2'];
		
		$y=substr($from,0,4);
		$m=substr($from,5,2);
		$d=substr($from,8,2);
		
		$y2=substr($to,0,4);
		$m2=substr($to,5,2);
		$d2=substr($to,8,2);
		
		
		$tgl = date('d-M-Y');
		$pdf = new FPDF('P','mm','A4');
		$pdf -> SetMargins(10,10,30);	
		$pdf->Open();
		$pdf->addPage();
		$pdf->setAutoPageBreak(false);	
		
		
		//$i = 1;
		$no = 1;
		$max = 31;
		$row = 6;
		$empid="";
		$empidx="";
		
		//set date update
		$pdf->setFont('Arial','',6);
		$pdf->text(185,10,'Date: '.$tgl); 	
		
		//set awal
		$pdf->setFont('Arial','',8);				
		$yi = 62;
		$ya = 62;
		$pdf->setFont('Arial','',9);
		$pdf->setFillColor(222,222,222);
		$pdf->setXY(10,$ya);
		$pdf->CELL(6,4,'NO',1,0,'C',1);
		$pdf->CELL(10,4,'DATE',1,0,'C',1);
		$pdf->CELL(15,4,'DAY',1,0,'C',1);
		$pdf->CELL(15,4,'IN',1,0,'C',1);
		$pdf->CELL(15,4,'OUT',1,0,'C',1);
		$pdf->CELL(20,4,'SHIFT',1,0,'C',1);
		$pdf->CELL(20,4,'LEAVE',1,0,'C',1);
		$pdf->CELL(20,4,'PROJECT',1,0,'C',1);
		$pdf->CELL(20,4,'NORMAL',1,0,'C',1);
		$pdf->CELL(20,4,'OVERTIME',1,0,'C',1);
		$pdf->CELL(35,4,'REMARKS',1,0,'C',1);
		$ya = $yi + $row;
		$pdf->text(10,42,'Name'); 
		$pdf->text(10,48,'Position'); 
		$pdf->text(10,54,'From'); 
		$pdf->text(10,60,'To'); 
		//--------------------------------------------------------------------
		$d = $d + 1;			
		$date = mktime(0,0,0,$m,$d,$y); //Gets Unix timestamp START DATE
		$date1 = mktime(0,0,0,$m2,$d2,$y2); //Gets Unix timestamp END DATE	
		
		$difference = $date1-$date; //Calcuates Difference
		$daysago = floor($difference /60/60/24); //Calculates Days Old	
		
		//simpan temporary
		$startdate=$date;		
		
		//echo "$sqlR";
		
		$RqueryR=@mysql_query($sqlR);
		while($data2=@mysql_fetch_array($RqueryR)){ 	
			$nh=0;
			$ot=0;
			$in=0;
			$out=0;
			$pubempid=$data2['empid'];
			$pubstartdate=$from;
			$pubenddate=$to;
			if ($empidx != $data2['empid'] && $no>2) {
				//ganti halaman
				//$i = 1;
				$nh=0;
				$ot=0;
				$in=0;
				$out=0;
				$jumlahharikerja=0;
				$date=$startdate;
				$no = 1;
				$max = 31;
				$row = 6;
						
				$pdf->addPage();
				//set date update
				$pdf->setFont('Arial','',6);
				$pdf->text(185,10,'Date: '.$tgl); 	
				$pdf->setFont('Arial','',8);							
				$yi = 62;
				$ya = 62;
				$pdf->setFont('Arial','',9);
				$pdf->setFillColor(222,222,222);
				$pdf->setXY(10,$ya);
				$pdf->CELL(6,4,'NO',1,0,'C',1);
				$pdf->CELL(10,4,'DATE',1,0,'C',1);
				$pdf->CELL(15,4,'DAY',1,0,'C',1);
				$pdf->CELL(15,4,'IN',1,0,'C',1);
				$pdf->CELL(15,4,'OUT',1,0,'C',1);
				$pdf->CELL(20,4,'SHIFT',1,0,'C',1);
				$pdf->CELL(20,4,'LEAVE',1,0,'C',1);
				$pdf->CELL(20,4,'PROJECT',1,0,'C',1);
				$pdf->CELL(20,4,'NORMAL',1,0,'C',1);
				$pdf->CELL(20,4,'OVERTIME',1,0,'C',1);
				$pdf->CELL(35,4,'REMARKS',1,0,'C',1);
				$ya = $yi + $row;
				$pdf->text(10,42,'Name'); 
				$pdf->text(10,48,'Position'); 
				$pdf->text(10,54,'From'); 
				$pdf->text(10,60,'To'); }
				//----------------------------------------------------------------------	
			$date = $date - 86400;
			for ($p=0;$p <= $daysago+1;$p++){			
			//while ($p <= daysago+1) {					
					if ($p != 0) { $date = $date + 86400; }
					//else { $date = $date - 86400; }
					$today = date('Y-m-d',$date);				
					$yy = date('Y',$date);
					$mm = date('m',$date);
					$dd = date('d',$date); 
					$hari=date('D',$date);					
						$empid="";
						$shiftid="";
						$leaveid="";
						$timein="";
						$timeout="";
						$projectid="";
						$normalhour="";
						$overtime="";
						$remark="";		
						
					//cari nM didatabse
					$sql = @mysql_query("SELECT * FROM `hr_tas`.`tbamonthlytsa` where empid='$data2[empid]' and datem='$today'");						
					while($data=@mysql_fetch_array($sql)){
						$empid=$data['empid'];
						$shiftid=$data['shiftid'];
						$leaveid=$data['leaveid'];
						$timein=$data['timein'];
						$timeout=$data['timeout'];
						$projectid=$data['projectid'];
						$normalhour=$data['normalhour'];
						$overtime=$data['overtime'];
						$remark=$data['remark'];						
						//cek jumlah hari kerja
						if ($timein !='' || $timeout!='') {
							$jumlahharikerja++;
						}						
					}	
					
						//total working
						$nh=$nh + (int)$normalhour;
						$ot=$ot + $overtime;//$ot + (int)$overtime;
							
				
						$pdf->setXY(10,$ya);
						$pdf->setFont('arial','',9);
						$pdf->setFillColor(255,255,255);
						//cari nama
						$Rquery = @mysql_query("SELECT * FROM `hr_emp`.`tbempinfa` where empid='$data2[empid]'");		
						while($data1=@mysql_fetch_array($Rquery)){
							if ($no==1){
							//load nama pt
							$name=$data1['firstname'];
							$name.=(!empty($data1['midname']))?" ".$data1['midname']:"";
							$name.=(!empty($data1['lastname']))?" ".$data1['lastname']:"";
							
							loadPT($data1['companyid']);	
							$pdf->setFont('Arial','',8); 
							$pdf->text(30,42,': '. $name); 
							$pdf->text(30,48,': '.$data1['titleid']); 	
							$namauser=$data1[firstname];
							}		
						}
						
						if ($no==1){	
							//set nama PT							
							
							$pdf->setFont('Arial','B',10);
							$pdf->text(10,20,$companyname); //HEADER LAPORAN						
							$pdf->text(10,26,$address1); 	
							$pdf->text(10,32,$city); 
							
							$pdf->text(80,38,'MONTHLY TIME SHEET'); 							
							//======================================================
							$pdf->setFont('Arial','',8);
							$pdf->text(30,54,': '.$from); 	
							$pdf->text(30,60,': '.$to); }			
						//isi data
						$pdf->setFont('Arial','',8);
						$pdf->setXY(10,$ya-2);
						$pdf->cell(6,4,$no,1,0,'C',1);
						$pdf->cell(10,4,$dd,1,0,'C',1);
						$pdf->cell(15,4,$hari,1,0,'C',1);						
						$pdf->CELL(15,4,$timein,1,0,'C',1);
						$pdf->CELL(15,4,$timeout,1,0,'C',1);
						$pdf->CELL(20,4,$shiftid,1,0,'C',1);
						$pdf->CELL(20,4,$leaveid,1,0,'C',1);
						$pdf->CELL(20,4,$projectid,1,0,'C',1);
						$pdf->CELL(20,4,$normalhour,1,0,'C',1);
						$pdf->CELL(20,4,$overtime,1,0,'C',1);
						$pdf->CELL(35,4,$remark,1,0,'C',1);
						//============================================================
						$empidx=$data2['empid'];						
						$ya = ($ya-2)+$row;
						$no++;	
				
			}	
			//total
			$pdf->setXY(10,$ya-2);
			$pdf->CELL(196,4,'TOTAL',1,0,'L',1);	
			
			//in
			//$pdf->setXY(41,$ya-2);
			//$pdf->CELL(15,4,$in,1,0,'C',1);
			//out
			//$pdf->setXY(56,$ya-2);
			//$pdf->CELL(15,4,$out,1,0,'C',1);
			//normal hour
			$pdf->setXY(131,$ya-2);
			$pdf->CELL(20,4,$nh,1,0,'C',1);
			//overtime
			$pdf->setXY(151,$ya-2);
		    $pdf->CELL(20,4,$ot,1,0,'C',1);
			
			$totalwh=$nh+$ot;
			$pdf->setXY(171,$ya-2);
			$pdf->CELL(35,4,'Total Working Hour = '.$totalwh,1,0,'L',1);		
			
			//dept			
			$pdf->setXY(10,$ya + 2);
			$pdf->CELL(196,12,'Dept Head / PM / Managers Paraph',1,0,'L',1);				
			$pdf->setXY(171,$ya+2);
			$pdf->CELL(35,4,'Total Reguler Hour = '.$nh,1,0,'L',1);
			$pdf->setXY(171,$ya+6);
			$pdf->CELL(35,4,'Total Overtime Hour = '.$ot,1,0,'L',1);
			$pdf->setXY(171,$ya+10);
			$pdf->CELL(35,4,'Total Working Days = '.intval($jumlahharikerja),1,0,'L',1); 
			
			
			//sumarize project
			$pdf->setFont('Arial','',4);
			$pdf->text(10,$ya+16,'Description Summarize : NH(Normal Hour), OT(Overtime)'); 	
			$pdf->setXY(10,$ya + 14);			
			//$pdf->CELL(196,12,'Sumarized project',1,0,'L',1);			
			//load project name
			$sqlquery="SELECT * FROM `hr_atts`.`tbtprocntrcta` where `statusid`<>'2,Not Active' ORDER BY 'projectid' asc";
			$Rquery=@mysql_query($sqlquery);			
			$ya=$ya+17;				
			$xx=10;
			while($data=@mysql_fetch_array($Rquery)){ 
				$pdf->setFillColor(222,222,222);
				$pdf->setXY($xx,$ya); //xx=width   ya=height
				$pdf->CELL(10,4,$data[projectid],1,0,'C',1);//	project name
				
				//cek kedatabse saja lah untuk mendapatkan NH dan OT				
				$sql = "SELECT sum(normalhour) as nh,sum(overtime) as ot FROM `hr_tas`.`tbamonthlytsa` where empid='$pubempid' and datem>='$pubstartdate' and datem<='$pubenddate' and projectid='$data[projectid]'";	
				$Squery=@mysql_query($sql);					
				while($datap=@mysql_fetch_array($Squery)){
					$normalhour=$datap['nh'];
					$ot=$datap['ot'];}
					
				//buat headernya Normal dan OT
				$pdf->SetFillColor(255,255,255);
				$pdf->setXY($xx,$ya+4);
				$pdf->CELL(5,4,'NH',1,0,'C',1);//	Normal
				$pdf->setXY($xx+5,$ya+4);
				$pdf->CELL(5,4,'OT',1,0,'C',1);//	OT
				//isi datanya	normal dan OT			
				$pdf->SetFillColor(255,255,255);
				$pdf->setXY($xx,$ya+8);
				$pdf->CELL(5,4,$normalhour,1,0,'C',1);//	normal hour
				$pdf->setXY($xx+5,$ya+8);
				$pdf->CELL(5,4,$ot,1,0,'C',1);//	Overtime 
				$xx=$xx+10; 				
			}
			
			$pdf->setFont('Arial','',6);
			$pdf->text(10,$ya+24,'Prepared by,'); 			//prepare
			$pdf->text(10,$ya+40,$namauser); 			//prepare
			$pdf->text(10,$ya+44,'Date :'.$tgl); //date
			
			$pdf->text(170,$ya+24,'Approved by,'); 			//approved
			$pdf->text(170,$ya+44,'Date :'); //date
			
			
		}
		
		#output file PDF
    	$pdf->Output(); 
	}

function LoadPT($data){
global $companyname;
global $address1;
global $city;
	$namapt= substr($data,0,3);
	$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya` WHERE companyid='$namapt'";	
	$Rquery=@mysql_query($sqlquery);
	while($data=@mysql_fetch_array($Rquery)){		
		$companyname=$data['companyname'];
		$address1=$data['address1'];		
		$city=$data['city'];
	}
	
	
}



?>