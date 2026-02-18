<?php	
	function getCountDay($month,$year){
		$_bulan =$month;
		$_tahun= $year;
		$_31hari=array(1,3,5,7,8,10,12);
		while(list($in,$n)=each($_31hari)){
			if($_bulan==$n){
				$hari="31";
			}
		}
	
		$_30hari=array(4,6,9,11);
		while(list($in,$n)=each($_30hari)){
			if($_bulan==$n){
				$hari="30";
			}
		}
	
		if($_bulan=="2"){
			if($_tahun%4=="0"){
				$hari="29";
			}else{
				$hari="28";
			}
		} 
		
		return $hari;
	}
?>