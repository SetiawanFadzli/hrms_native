<?php
	include "config.php";
	include "ewsearch.php";
	include "function_getdate.php";
	
	$t1=$_REQUEST["tgl1"]+0;
	$b1=$_REQUEST["bln1"]+0;
	$y1=$_REQUEST["thn1"]+0;
	$t2=$_REQUEST["tgl2"]+0;
	$b2=$_REQUEST["bln2"]+0;
	$y2=$_REQUEST["thn2"]+0;
	
	$cn=mysql_connect($host,$user,$pass);
	$rs=mysql_select_db($db2,$cn);
	if ($search!=""){$search2="where $search";}
	$n=-1;
	$mysql=mysql_query("select tbempinfa.* from tbempinfa $search2");
	while($r=mysql_fetch_array($mysql)){
		$n=$n + 1;$temp1[]=$r[0];$temp2[]=$r[1];$temp3[]=$r[2];$temp4[]=$r[3];$temp5[]=$r[7];$temp6[]=$r[8];$temp7[]=$r[10];$temp8[]=$r[12];
	}
	if ($temp1[0]==""){header("location:../../rptanormalhoura.php");exit();}
	
	mysql_close($cn);
	$cn=mysql_connect($host,$user,$pass);
	$rs=mysql_select_db($db6,$cn);
	$mysql=mysql_query("delete from tbempinfa");
	for ($i=0;$i<=$n;$i++){
		$mysql= mysql_query("insert into tbempinfa values(
				'$temp1[$i]',
				'$temp2[$i]',
				'$temp3[$i]',
				'$temp4[$i]',
				'$temp5[$i]',
				'$temp6[$i]',
				'$temp7[$i]',
				'$temp8[$i]')");
	}
	
	if (strlen($b1)==1){$b1="0".$b1;}
	if (strlen($b2)==1){$b2="0".$b2;}
	if (strlen($t1-1)==1){$t1="0".$t1;}
	if (strlen($t2)==1){$t2="0".$t2;}
	$tgl1=date($y1."-".$b1."-".$t1);
	$tgl2=date($y2."-".$b2."-".$t2);
	if ($tgl2<$tgl1){
		header("location:../../rptanormalhoura.php");
		exit();
	}
	
	$tgl3=cekDate($t1,$b1,$y1);
	if ($tgl2>$tgl3){
		$tgl2=$tgl3;
	}
	
	mysql_close($cn);
	$cn=mysql_connect($host,$user,$pass);
	$rs=mysql_select_db($db5,$cn);
	
	$n=-1;
	$mysql=mysql_query("select * from tbamonthlytsa where datem between '$tgl1' and '$tgl2' order by 1 asc");
	while($r=mysql_fetch_array($mysql)){
		$n=$n+1;
		$empid[$n]=$r[0];
		$autom[$n]=$r[1];
		$datem[$n]=$r[2];
		$shiftid[$n]=$r[3];
		$leaveid[$n]=$r[4];
		$timein[$n]=$r[5];
		$timeout[$n]=$r[6];
		$projectid[$n]=$r[7];
		$normalhour[$n]=$r[8];
		$overtime[$n]=$r[9];
		$remark[$n]=$r[10];
	}
	
	mysql_close($cn);
	$cn=mysql_connect($host,$user,$pass);
	$rs=mysql_select_db($db6,$cn);
	
	$mysql=mysql_query("delete from tbamonthlytsa");
	$mysql=mysql_query("delete from tbanormalhoura");
	for ($i=0;$i<=$n;$i++){
		$mysql= mysql_query("insert into tbamonthlytsa values(
				'$empid[$i]',
				'$autom[$i]',
				'$datem[$i]',
				'$shiftid[$i]',
				'$leaveid[$i]',
				'$timein[$i]',
				'$timeout[$i]',
				'$projectid[$i]',
				$normalhour[$i],
				$overtime[$i],
				'$remark[$i]')");
	}
	
	$s1=$t1;
	$s2=1;
	if (strlen($b1)==1){$b1="0".$b1;}
	$b2=$b1+1;
	if (strlen($b2)==1){$b2="0".$b2;}
	$jmlhari=getDate1($b1,$y1);
	for($i=1;$i<=31;$i++){
		if($s1<=$jmlhari){
			if (strlen($s1)==1){
				$dtover[$i]=date($y1."-".$b1."-0".$s1);
			}else{
				$dtover[$i]=date($y1."-".$b1."-".$s1);
			}
			$kettgl[$i]=$i;
			$s1++;
		}else{
			if (strlen($s2)==1){
				$dtover[$i]=date($y2."-".$b2."-0".$s2);
			}else{
				$dtover[$i]=date($y2."-".$b2."-".$s2);
			}
			$kettgl[$i]=$i;
			$s2++;
		}
	}

	$mysql=mysql_query("select tbempinfa.empid, tbamonthlytsa.datem,tbamonthlytsa.normalhour from tbempinfa inner join tbamonthlytsa on tbempinfa.empid=tbamonthlytsa.empid $search2 order by tbamonthlytsa.datem asc");
	while($r=mysql_fetch_array($mysql)){
		$mysql2=mysql_query("select * from tbanormalhoura where empid='$r[0]'");
		$r2=mysql_fetch_array($mysql2);
		if($r2[0]!=""){
			$srch=array_search($r[1],$dtover);
			if ($srch!=""){
				$mysql3=mysql_query("update tbanormalhoura set t".$kettgl[$srch]."=".$r[2]." where empid='".$r[0]."'");
			}
		}else{
			$srch=array_search($r[1],$dtover);
			if ($srch!=""){
				$mysql3=mysql_query("insert into tbanormalhoura(empid,t".$kettgl[$srch].") values ('".$r[0]."',".$r[2].")");
			}
		}
	}
	
	$mysql=mysql_query("select * from tbanormalhoura");
	while($r=mysql_fetch_array($mysql)){
		$ttl=$r[1]+$r[2]+$r[3]+$r[4]+$r[5]+$r[6]+$r[7]+$r[8]+$r[9]+$r[10]+
		     $r[11]+$r[12]+$r[13]+$r[14]+$r[15]+$r[16]+$r[17]+$r[18]+$r[19]+$r[20]+
			 $r[21]+$r[22]+$r[23]+$r[24]+$r[25]+$r[26]+$r[27]+$r[28]+$r[29]+$r[30]+
			 $r[31];
		$mysql2=mysql_query("update tbanormalhoura set total=$ttl where empid='$r[0]'");
	}
	
	function cekDate($n1,$n2,$n3){
		$n1=$n1+30;
		$jmlhari=getDate1($n2,$n3);
		
		if ($n1>$jmlhari){
			$n1=$n1-$jmlhari;
			$n2=$n2+1;
			if($n2>12){
				$n2=1;
				$n3=$n3+1;
			}
		}
		
		if(strlen($n2)==1){$n2="0".$n2;}
		if(strlen($n1)==1){$n1="0".$n1;}
		
		$tgl3=date($n3."-".$n2."-".$n1);
		return $tgl3;
	}
	
	header ("location:../rptanormalhourarpt.php?periode1=$tgl1&periode2=$tgl2");
?>