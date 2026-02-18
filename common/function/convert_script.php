<?php
	function convert_sql($STRING){
		$STR = "";
		
		$NUM = strlen($STRING);
		
		$J = 0;
		
		for($I = 0; $I <= $NUM; $I++){
			if(substr($STRING, $I, 1) == "`"){
				$J++;
			
				if($J % 2 != 0) $STR .= "["; else $STR .= "]";
			} else {
				$STR .= substr($STRING, $I, 1);
			}
		}
		
		if(stristr($STR, "concat") != "") $STR = convert_concat($STR);
		if(stristr($STR, "limit") !="") $STR = convert_limit($STR);
		if(stristr($STR, "convert") !="") $STR = convert_convert($STR);
		
		return $STR;
	}
	
	function convert_concat($VARCHAR){
		$VARCHAR=str_replace(array("((", "))"), array("(", ")"), $VARCHAR);
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "concat") != "") {
				$TEMP = stristr($STR, "concat");
				$STR = substr(stristr($STR, "concat"), 6);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){		
			$J = 0;
			$K = 0;
			$CHAR = "";
			$num = strlen($STR);
			
			for($i = 0; $i <= $num; $i++){
				if(substr($STR, $i, 1) == "(") {
					$J++;
				} else if(substr($STR, $i, 1) == ")") {
					$K++;
				}
				
				if($J != 1 || $J != $K)	$CHAR .= substr($STR, $i, 1);
					
				if($J == $K) break;
			}
			
			$STRING = "";
			$ARR = explode(",", $CHAR);
			
			foreach($ARR as $INDEX => $VALUE){
				if($STRING != "") $STRING .= " + ";
				
				$STRING .= trim($VALUE);
			}		
			
			return convert_concat(str_replace($TEMP, $STRING . substr($STR, $i), $VARCHAR));
		} else {
			return $VARCHAR;
		}		
	}
	
	function convert_limit($VARCHAR){
		// GLOBAL $WHERE;
		
		$arrGroup=array("Group by","Order by","Having");
		$VARCHAR="select * from `tbempinfa` limit 3, 20 Group by `empid`";
		$VARCHAR=str_replace(array("((", "))"), array("(", ")"), $VARCHAR);
		$STR=$VARCHAR;
		$STR2=$STR;
		$FOUND=false;
		$FOUND2=false;
		
		if(stristr($STR, "limit") != "") {
			$TEMP = stristr($STR, "limit");
			$STR = substr(stristr($STR, "limit"), 5);
			$FOUND = true;
			$i--;
		} else {
			$i=1;	
		}
		
		for($i=0;$i<= count($arrGroup); $i++){
			if(stristr($TEMP,$arrGroup[$i])<>""){
				$num=strlen($TEMP);
				$num2=strlen(stristr($TEMP,$arrGroup[$i]));
				$CHAR2=stristr($TEMP,$arrGroup[$i]);
				$CHAR=substr($TEMP,0,$num - $num2);
				
				break;
			}
		}
		
		if(stristr($CHAR,",")<>""){
			$n=str_replace("limit ", "", strtolower($CHAR));
			$n=explode(",",$n);
			$n1=$n[0];
			$n2=intval(trim($n[1]));
			$nwhere="[number] BETWEEN '" .$n1 ."' AND '". ($n2 + $n1)."'"; 
			
			if($WHERE <> ""){
				$nwhere.=" , " .$nwhere;
			}else{
				$nwhere=" WHERE ".$nwhere;
			}
			$FOUND2=true;
			$FOUND=false;
		}
		
		if($FOUND2){ // model Limit a,b
			$num = strlen($STR2);
			$CHAR = "";
			
			for($i = 0; $i <= $num; $i++){
				$CHAR .= substr($STR2, $i, 1);
				
				if(strtoupper($CHAR) == "SELECT "){
					break;
				}
			}
			
			 echo strtoupper($CHAR) . "ROWNUMBER() AS [number] "  . str_replace($TEMP," ",substr($STR2,$i)) . $nwhere ." ". $CHAR2;
		}
		
		if($FOUND){	//model Limit a	
			$num = strlen($STR2);
			$CHAR = "";
			
			for($i = 0; $i <= $num; $i++){
				$CHAR .= substr($STR2, $i, 1);
				if(strtoupper($CHAR) == "SELECT "){
					break;
				}
			}
			
			echo strtoupper($CHAR) . "TOP " .$STR . str_replace($TEMP," ",substr($STR2,$i));
		}
	}
	
	function convert_convert($VARCHAR){
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "convert") != "") {
				$TEMP = stristr($STR, "convert");
				$STR = substr(stristr($STR, "convert"), 6);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){		
			$J = 0;
			$K = 0;
			$CHAR = "";
			$num = strlen($STR);
			
			for($i = 0; $i <= $num; $i++){
				if(substr($STR, $i, 1) == "(") {
					$J++;
				} else if(substr($STR, $i, 1) == ")") {
					$K++;
				}
				
				if($J != 1 || $J != $K)	$CHAR .= substr($STR, $i, 1);
					
				if($J == $K) break;
			}
			
			$STRING = "";
			$ARR = explode(",", $CHAR);
			
			foreach($ARR as $INDEX => $VALUE){
				if($STRING != "") $STRING .= " AS ";
				
				$VALUE = trim($VALUE);

				if($INDEX > 0){
					$VALUE = strtoupper($VALUE);

					if($VALUE == "DECIMAL") $VALUE = "FLOAT";
				}

				$STRING .= trim($VALUE);
			}		
			
			return convert_convert(str_replace($TEMP, "CAST" . $STRING . substr($STR, $i), $VARCHAR));
		} else {
			return $VARCHAR;
		}		
	}