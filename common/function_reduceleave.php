<?php
function leavereduce($data){
	global $QRY;
	global $TGL;
	$strleaveprocess="01-04";//perhitungan cuti setiap 1 januari setiap tahunnya
	$proses=explode("-",$strleaveprocess);
    $strday =sprintf("%02d", $proses[0]);
    $strmonth=$proses[1];
    $TGL=date("Y-m-d",mktime(0,0,0,$strmonth,$strday,date("Y")));
	//echo $TGL. "==>" .$strmonth."==>".$strday."<br>";
    //Perhitungan lahir cuti tahunan / annual leave birth calculation	
   if (((int)$strday <=(int)sprintf("%02d", date('d'))) and ($strmonth==date('m'))) {
	   
		$QRY="select *	from `hr_emp`.`tbempinfa` where `hiredate` < '$TGL' and `resigndate` > '$TGL'";		
		ReduceLeave();
	}//endif
	
	//perhitungan dapat cuti setiap bulan
	/*If ((int)$strdayprocess ==(int)sprintf("%02d", date('d'))) {		
		$strsql="select datediff('$datelastyear', hiredate) as selisih,empid,hiredate,leavecredits,leaveupdate,maxcredits
		from `hr_emp`.`tbempinfa`";
		calculationleave();
	}*/
	
}//end function

function ReduceLeave(){
	global $QRY;
	global $TGL;
	
	$Sekarang=date("Y-m-d");
	$mysql=sql_query($QRY);		
	while($r=sql_fetch_array($mysql)){	
		  $leavecredit=0;
		  $leaveadd=0;		 
          if (!empty($r["hiredate"])){		//kalau sudah dapat setahun baru dapat hak cuti			  		
				if ($r["leaveupdate"]< $TGL){
				  //Arr Leavecredits
				  $Arr_Limit1=array();
				  $Arr_Limit2=array();
				  $Arr_Value=array();
				  $QRY_Leave="select * from `hr_atts`.`tbtleavecredits` where `grade`='$r[positionid]' and ('$TGL' between `datefr` and `datetl`) order by `datefr` limit 1 ";
				  $Exec=sql_query($QRY_Leave);
				  while($DT_Leave=sql_fetch_array($Exec)){
					  for($x=1;$x<=10;$x++){
						  if(!empty($DT_Leave['value'.$x])){
							  $Arr_Limit1[$x]=$DT_Leave['limit_awal'.$x];
							  $Arr_Limit2[$x]=$DT_Leave['limit_akhir'.$x];
							  $Arr_Value[$x]=$DT_Leave['value'.$x];
						  }
						  
					  }
				  }
							  
				  $empid=$r["empid"];
				  $leaveadd = $r['leavecredits'];
				  $annualeave = $r["annualeave"]==''?$Arr_Value[1]:$r["annualeave"];
				  $Hangus=$leaveadd - $annualeave;
				  $maxcredits=$r["maxcredits"]==''?"60":$r["maxcredits"];
				  
				  if($leaveadd > $annualleave){
					  
					  $Query_Lalu="select * from `hr_emp`.`tbempleavetemp` where `empid`='$r[empid]' and `datet`='$TGL'";
					  $ONO_Lalu=sql_query($Query_Lalu);
					  $JML_Lalu=sql_num_rows($ONO_Lalu);
					  if($JML_Lalu < 1){
						  sql_query("insert into `hr_emp`.`tbempleavetemp` (`empid`,`leavecredits`,
						  `annualeave`,`datet`,`updated`,`username`) VALUES ('$r[empid]','$Hangus','$annualeave','$TGL',
						  '$Sekarang','')");
						  
					  }
					  $leavecredit = $annualeave;
					  if ($leavecredit > $maxcredits) {
						  $leavecredit = $maxcredits;
					  }
		  
					  $strsql="update `hr_emp`.`tbempinfa` set `hr_emp`.`tbempinfa`.`leavecredits`='$leavecredit',											
					  `hr_emp`.`tbempinfa`.`leaveupdate`='$TGL',`hr_emp`.`tbempinfa`.`annualleave`='$annualeave',
					  `hr_emp`.`tbempinfa`.`maxcredits`='$maxcredits' where `hr_emp`.`tbempinfa`.`empid`='$empid'";	
					  
					  sql_query($strsql);   
				  }  
				 
			  }//endif
		   }//endif
	}//end while
}

?>