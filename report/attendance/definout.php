<?php
function def_inout($uid,$tglawal,$tglahir,$record){
	global $shiftin;	global $shiftout;	global $shifttoleransi;	global $shiftearlyin;	global $shiftmaxout;	global $shiftfkin;
	global $shiftfkout;	global $shiftcutbreak;	global $shiftffwh;		global $intrawdata;	global $arrrawdata;	global $datenow;
	global $empid;	global $timein;	global $timeout;	global $tglin;	global $intr;	global $hourbreakout;	global $hourbreakin;
	global $arrfk;global $tglout;global $shiftid; global $arrrawdataemp;
	
	$timein='';
	$timeout='';
	$data_temp='';
	
	if ($shiftearlyin=='' || (strtolower($shiftid)=='nw')) $shiftearlyin="05:00";
	if ($shiftmaxout=='' || (strtolower($shiftid)=='nw')) $shiftmaxout="23:59";
	
	for ($intrd=1; $intrd <= count($arrrawdata); $intrd++){
		$a=date($arrrawdata[$intrd]['datet']);
		$b=$arrrawdata[$intrd]['empid'];	
		$flag=$arrrawdata[$intrd]["flag"];	
		$time=mktime(substr($arrrawdata[$intrd]['time'],0,2),substr($arrrawdata[$intrd]['time'],3,2),0,0,0,0);
		
		if ($a > $tglahir) { 
			if ($timein<>'' && $timeout=='') $timeout=$data_temp;
			elseif($timein=='' && $timeout<>'')$timein=$timeout; 
			break;
		}
		echo "In ".$timein." Out".$timeout." Temp".$data_temp."<br>";
		if (($a>=$tglawal) && ($a<=$tglahir) && ($flag==0) && ($b==$uid)) {		
			$lngv1=date1_diff($a." ".$arrrawdata[$intrd]['time'], $tglawal." ". $shiftearlyin);	
			$lngvalue= date1_diff($a." ".$arrrawdata[$intrd]['time'], $tglahir." ". $shiftmaxout);
			
			if ($lngvalue == ''){//jika sudah mencapai batasan max out gak ada out juga maka data in yang di temporary dipake out
				if ($timein <> '' && $timeout == '') $timeout=$data_temp;
			}
			
			if ($lngvalue <> '' or $lngv1 <> ''){				
				$datafk= $arrfk["fk". $arrrawdata[$intrd]['fk']];//baca function key	
				if ((strtolower($datafk) == 'in' || $datafk == '') && ($timein <> '' && $timeout <> '')){
					$jam1=strtotime($tglout." ".$timeout);
					$jam2=strtotime($a." ".$arrrawdata[$intrd][time]);
					
			    	$diff = intval($jam2) - intval($jam1);                 
  					$diffday = intval(floor($diff/86400));
					$modday = ($diff%86400);
				    $diffhour = intval(floor($modday/3600));
					$diffminute = intval(floor(($modday%3600)/60));
					$diffsecond = ($modday%60);
  					
					if ($diffday>=1) $diff_day=24 * ($diffday);						
					$strdiff=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
					if ($strdiff > '05:00') break;
				}

				//-----------------------------------
				if (($timein=='') && (strtolower($datafk)=='in' || $datafk=='')&& ($a>=$tglawal)){
					$tglin=$arrrawdata[$intrd]["datet"];							
					$timein=$arrrawdata[$intrd]["time"];	
					$arrrawdata[$intrd]["flag"]='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]["empid"]."^_^".$$arrrawdata[$intrd]["datet"]."^_^"."1";		
					
					$intr=$intrd;				
				}elseif(($timein<>'') && (strtolower($datafk)=='in' || $datafk=='') && ($a>=$tglawal or $a<=$tglahir)){					
					$tglout=$arrrawdata[$intrd]["datet"];	
					$data_temp=$arrrawdata[$intrd]["time"];	
					$timeout=$arrrawdata[$intrd]["time"];//ada					
					$arrrawdata[$intrd]["flag"]='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]["empid"]."^_^".$$arrrawdata[$intrd]["datet"]."^_^"."1";	
					$intr=$intrd;				
				}elseif ($timein <> '' && (strtolower($datafk) == 'out' || $datafk='') && ($a >= $tglawal or $a <= $tglahir) ){
					$tglout=$arrrawdata[$intrd]["datet"];	
					$timeout=$arrrawdata[$intrd]["time"];
					$arrrawdata[$intrd]["flag"]='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]["empid"]."^_^".$$arrrawdata[$intrd]["datet"]."^_^"."1";	
					$intr=$intrd;				
				}
				
				if((strtolower($datafk )== 'break out') && ($hourbreakout == '')&& ($a >= $tglawal or $a <= $tglahir)){
					$hourbreakout=$arrrawdata[$intrd][time];
					$arrrawdata[$intrd]["flag"]='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]["empid"]."^_^".$$arrrawdata[$intrd]["datet"]."^_^"."1";	
					$intr=$intrd;					
				}else if((strtolower($datafk) == 'break in') && ($hourbreakin == '')&& ($a >= $tglawal or $a <= $tglahir)){	
					$hourbreakin=$arrrawdata[$intrd][time];
					$arrrawdata[$intrd]["flag"]='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]["empid"]."^_^".$$arrrawdata[$intrd]["datet"]."^_^"."1";	
					$intr=$intrd;	
				}//endif	
			}//endif				
				//echo $timein."==>".$timeout."==>".$tglahir."<br>";
		}//endif tanggal	
	}//end for
}//end function