<?php
	$host=$_GET["host"];
	$pass=$_GET["pass"];
	$user=$_GET["userDB"];
	$conn=@mysql_connect($host,$user,$pass);
	if ($conn){
		@mysql_close($conn);
		$nameDB=array("hr_atts","hr_emp","hr_pay","hr_rct","hr_sec","hr_tas");
		$count=count($nameDB);
		$list="<select name='nameDB'>";
		$ya="selected";
		for ($i=0;$i<$count;$i++){
			$conn=@mysql_connect($host,$user,$pass);
			$rs=@mysql_select_db($nameDB[$i],$conn);
			if ($rs){
				$list.=	"<option value='".$nameDB[$i]."' $ya>".$nameDB[$i]."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
				$ya="";
			}
		}
		$list.="</select>";
		echo $list;
	}else{
		$list="<select name='nameDB' style='width:125'></select>";
		echo $list;
	}
?>