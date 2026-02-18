<?php
	include("../../function_file/function_cookies.php");	
	include "../../common/function/function.php";	
	include "../../function_file/function_cookies.php";	
	
	$myFile = "../../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);

	$dataFor=intval($_POST["dataFor"]);
	$set=intval($_POST["set"]);
	// echo "20 =>".$descr."<br/>";
	if((($dataFor == 0) || ($dataFor == 3)) && $set == 2){			
		$datet = $_POST["datet"];
		$datet2 = $_POST["datet2"];
		$datet3 = $_POST["datet3"];
		$time = $_POST["time"];
		$time2 = $_POST["time2"];
		$descr = $_POST['descr'];
?>
<tr class="data-for">
    <td width="89" height="25"><strong>Date</strong></td>
    <td>
    	<input type="text" name="datet" id="datet" onFocus="this.select();" value="<?php echo $datet;?>" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
      <input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>">
    </td>
    <td></td>
    <td></td>
</tr>
<tr class="data-for">
    <td height="25"><strong>Time</strong></td>
    <td>
    	<input name="time" type="text" id="time" value="<?php echo $time;?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" > HH:MM 
    </td>
    <td></td>
    <td></td>
</tr>
<tr class="data-for">
    <td height="25"><strong>Descr</strong></td>
    <td>
		<textarea name="descr" col="20" rows="10"><?php echo $descr;?></textarea>
	
    <!--<select name="status" id="status" style="width: 135px;">
		<?php
		if($dataFor==0){
		?>
		<option value="0">IN</option>
		<?php
		}elseif($dataFor==3){
		?>
			<option value="10">BREAK OUT</option>
		<?php
		}
		?>
    </select>-->
    </td>
    <td></td>
    <td></td>
</tr>
<?php
	} else if((($dataFor == 1) ||($dataFor == 4)) && $set == 2) {	
		$datet = $_POST["datet"];
		$datet2 = $_POST["datet2"];
		$datet3 = $_POST["datet3"];
		$time = $_POST["time"];
		$time2 = $_POST["time2"];
?>
<tr class="data-for">
    <td width="89" height="25"><strong>Date</strong></td>
    <td>
    	<input type="text" name="datet2" id="datet2" value="<?php echo $datet2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet2').focus();" align="top">
    </td>
    <td></td>
    <td></td>
</tr>
<tr class="data-for">
    <td height="25"><strong>Time</strong></td>
    <td>
    	<input name="time2" type="text" id="time2" value="<?php echo $time2;?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" > HH:MM 
    </td>
    <td></td>
    <td></td>
</tr>
<tr class="data-for">
    <td height="25"><strong>Descr</strong></td>
    <td>
		<textarea name="descr" col="20" rows="10"><?php echo $descr;?></textarea>
    <!--<select name="status2" id="status2" style="width: 135px;">
		<?php
		if($dataFor==1){
		?>
			<option value="30">OUT</option>
		<?php
		}elseif($dataFor==4){
		?>
			<option value="20">BREAK IN</option>
		<?php
		}
		?>
        
    </select>-->
    </td>
    <td></td>
    <td></td>
</tr>
<?php
	} else if((($dataFor == 2) || ($dataFor == 5)) && $set == 2) {	
		$datet = $_POST["datet"];
		$datet2 = $_POST["datet2"];
		$datet3 = $_POST["datet3"];
		$time = $_POST["time"];
		$time2 = $_POST["time2"];
?>
<tr class="data-for">
    <td width="89" height="25"><strong>Date</strong></td>
    <td>
    	<input type="text" name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
      <input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>">
    </td>
    <td><strong>Date</strong></td>
    <td>
    	<input type="text" name="datet2" id="datet2" value="<?php echo $datet2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet2').focus();" align="top">
    </td>
</tr>
<tr class="data-for">
    <td height="25"><strong>Time</strong></td>
    <td>
    	<input name="time" type="text" id="time" value="<?php echo $time;?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" > HH:MM 
    </td>
    <td><strong>Time</strong></td>
    <td>
    	<input name="time2" type="text" id="time2" value="<?php echo $time2;?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" > HH:MM          
    </td>
</tr>
<tr class="data-for">
    <td height="25"><strong>Descr</strong></td>
    <td>
	<textarea name="descr" col="20" rows="10"><?php echo $descr;?></textarea>
    <!--<select name="status" id="status" style="width: 135px;">
		<?php
		if($dataFor==2){
		?>
			 <option value="0">IN</option>
		<?php
		}elseif($dataFor==5){
		?>
			<option value="10">BREAK OUT</option>
		<?php
		}
		?>
       
    </select>-->
    </td>
    <!--<td><strong>Status</strong></td>
    <td>
    <div style="float: left; padding-right: 15px;">
    <select name="status2" id="status2" style="width: 135px;">
		<?php
		if($dataFor==2){
		?>
			<option value="30">OUT</option>
		<?php
		}elseif($dataFor==5){
		?>
			<option value="20">BREAK IN</option>
		<?PHP
		}
		?>
        
    </select>
    </div>
    </td>-->
</tr>
<?php
	}
	
	if($set == 2){
?>
<script>
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
	});
</script>
<?php	
	}
	
	$dataSet=$_POST["dataSet"];
	$empid = getMyCookies("id");
	
	if($dataSet == 0 && $set == 1){	
		if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
		
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
?>
<tr class="data-set">
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="310" colspan="2" >
        <?php
            if(strtolower($keico_username) != "everyone"){
        ?>
        <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
        <?php 
            $query="select * from `tbarawdata` where `empid`='$empid' and `datet` = '$datet' and `time` = '$time'";
            $mysql=sql_query($query);
            $r=sql_fetch_array($mysql);	
            if($r["approved"] == '' || $r["approved"] == ' '){
				if(strtolower(getMyCookies("keico_username"))<>"everyone"){
					// ECHO $keico_username;
						
        ?>    
            <input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
        <?php
				}
            }
        ?>
        <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <?php
            }else{
        ?>
        <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
        <?php
            }
        ?>
    </td>
</tr>
<tr class="data-set">
    <td width="136" height="25"><strong>Full Name</strong></td>
    <td width="310" colspan="3"><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
</tr>
<?php
	}
	
	if($dataSet == 1 && $set == 3){	
?>
<style>
	td{
		line-height: 28px;
	}
	
	tr.data:hover td{
		background: #E5E5E5;
	}
	
	td.title{
		color: #FFF;
	}
	
	td.isi{
		padding: 0 10px;
		overflow: hidden;
	}
	
	a, a:visited{
		text-decoration: none;
		font-weight: bold;
		font-size: 12px;
		color: #900;
	}
	
	a:hover{
		text-decoration: underline;	
	}
	
	.chk{
		cursor: pointer;	
		padding: 0 15px 0 0;
		height: 28px;
		line-height: 28px;
	}
</style>
<table cellpadding="0" cellspacing="0" style="margin-top: 15px;">
  <tr>
	<td height="28">
    	<div onClick="checkAll();" class="chk">
            <img height="14" align="absmiddle" width="14" title="Check All" src="image/check.jpg"></img>
            <span style="color: #000;">
                Check All
            </span>
        </div>
    </td>
	<td height="28">
		<div onClick="uncheckAll();" class="chk">
            <img height="14" align="absmiddle" width="14" title="Uncheck All" src="image/uncheck.gif"></img>
            <span style="color: #000;">
                Uncheck All
            </span>
        </div>
    </td>
  </tr>
</table>
<table cellpadding="0" cellspacing="0" style="margin-top: 5px;">
	<tr>
    	<td height="28" width="1" bgcolor="#116B8D"></td>
    	<td width="50" align="center" bgcolor="#116B8D"></td>
    	<td height="28" width="1" bgcolor="#CCC"></td>
    	<td width="100" align="center" bgcolor="#116B8D" class="title"><strong>ID</strong></td>
    	<td height="28" width="1" bgcolor="#CCC"></td>
    	<td width="200" align="center" bgcolor="#116B8D" class="title"><strong>FULL NAME</strong></td>
    	<td height="28" width="1" bgcolor="#CCC"></td>
    	<td width="175" align="center" bgcolor="#116B8D" class="title"><strong>DIVISION</strong></td>
    	<td height="28" width="1" bgcolor="#CCC"></td>
    	<td width="175" align="center" bgcolor="#116B8D" class="title"><strong>DEPARTMENT</strong></td>
    	<td height="28" width="1" bgcolor="#CCC"></td>
    	<td width="150" align="center" bgcolor="#116B8D" class="title"><strong>POSITION</strong></td>
    	<td width="1" bgcolor="#116B8D"></td>
    </tr>
	<?php
		$n=0;
		$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
		$query="SELECT *, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', 
				`tbempinfa`.`lastname`)) AS `fullname` FROM `tbempinfa` WHERE `empstsid` <> '3,Not Active' AND 
				`companyid`='$companyid' ORDER BY RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', 
				`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) ASC";
		$query2="SELECT *, RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname]) + ' ' + 
				[tbempinfa].[lastname])  AS [fullname] FROM [tbempinfa] WHERE [empstsid] <> '3,Not Active' 
				AND [companyid]='$companyid' ORDER BY RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + 
				[tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname]) ASC";
		$mysql=sql_query($query, $query2);
		$num=sql_num_rows($mysql);
		while($r=sql_fetch_array($mysql)){
			$name=$r['fullname'];
			
			$n++;
			
			if($n % 2 == 0) $bg="#F0F0F0"; else  $bg="#FFF";
			
			list($a, $b)=explode(",", $r["divisionid"]);
			$division=$b;
			
			list($a, $b)=explode(",", $r["deptid"]);
			$department=$b;
			
			list($a, $b)=explode(",", $r["positionid"]);
			$position=$b;
    ?>
	<tr class="data" bgcolor="<?php echo $bg; ?>">
    	<td width="1" bgcolor="#116B8D"></td>
    	<td align="center">
        	<input type="checkbox" name="chk<?php echo $n; ?>" id="chk<?php echo $n; ?>" />
        </td>
    	<td width="1"></td>
    	<td class="isi">
        	<input type="hidden" name="empid<?php echo ($n - 1); ?>" value="<?php echo $r["empid"]; ?>" /><?php echo $r["empid"]; ?>
        </td>
    	<td width="1"></td>
    	<td class="isi"><?php echo $name; ?></td>
    	<td width="1"></td>
    	<td class="isi"><?php echo $division; ?></td>
    	<td width="1"></td>
    	<td class="isi"><?php echo $department; ?></td>
    	<td width="1"></td>
    	<td class="isi"><?php echo $position; ?></td>
    	<td width="1" bgcolor="#116B8D"></td>
    </tr>
	<?php
        }
	?>
    <tr>
    	<td height="2" colspan="13" bgcolor="#116B8D"><input type="hidden" name="count" id="num" value="<?php echo $num; ?>" /></td>
    </tr>
</table>
<br />
<a href="#">Back To Top</a>
<br /><br />
<script>	
	function checkAll(){
		j=parseInt($("#num").val());
		
		for (i=1; i <= j; i++){
			$("#chk" + i).prop("checked", true);
		}
	}
	
	function uncheckAll(){
		j=parseInt($("#num").val());
		
		for (i=1;i<=j;i++){
			$("#chk" + i).prop("checked", false);
		}
	}
</script>
<?php
    }
?>
