<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbseckonipa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Configuration IP For Access";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbseclistkonipa.php");exit();}
	
	if($_POST["save"]){
		$names=$_POST["name"];
		$ips=$_POST["ip"];
		$statuses=$_POST["status"];
		$enabled=($_POST["enabled"] == "on")? 1: 0;
		$date=date("Y-m-d");
		
		$query="TRUNCATE TABLE `tbseckonipa`";
		sql_query($query);
		
		for($i=0; $i < count($names); $i++){
			$name=$names[$i];
			$ip=$ips[$i];
			$status=$statuses[$i];
			$query="INSERT INTO `tbseckonipa` (`ipaddr`, `name`, `status`, `updated`, `username`) 
					VALUES ('$ip', '$name', '$status', '$date', '$keico_username')";
			sql_query($query);
			
			$arr_ip[]=array("ip" => $ip, "name" => $name, "status" => $status);
		}
		
		if(count($names) == 0){
			$arr_ip[]=array("ip" => "", "name" => "", "status" => 1);
		}
		
		$file="setting/ipconf.dat";
		@unlink($file);
		$fo=@fopen($file, "w+");
		$fw=@fwrite($fo, $enabled . encrypt("ip config access for blocking ip unknown in line network."));
		@fclose($fo);
	}else{
		$query="select * from `tbseckonipa`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$name=$r['name'];
			$ip=$r['ipaddr'];
			$status=$r['status'];
			$arr_ip[]=array("ip" => $ip, "name" => $name, "status" => $status);
		}
		
		if(sql_num_rows($mysql) == 0){
			$arr_ip[]=array("ip" => "", "name" => "", "status" => 1);
		}
		
		$file="setting/ipconf.dat";
		$fo=@fopen($file, "r+");
		$fr=@fread($fo, filesize($file));
		@fclose($fo);
		
		$enabled=substr($fr, 0, 1);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin -> Configuration IP For Access</title>
<?php echo $grabber; ?>
<style>
	a, a:visited{
		line-height: 20px;
		text-decoration: none;
		color: #069;
		font-weight: bold;
	}	
	
	select{
		width: 100%;	
		margin: -1px 0 0;
		position: relative;
	}
</style>
<script>
	$(document).ready(function() {
        $("a.addcol").live("click", function(){
			var tr=$( "tr" ).hasClass( "trcol" );
			if(tr){
				var clone = $(".trcol").last().clone();
				clone.find(':text').val('');
				$("tr").last().before(clone);				
			} else {
				$('tr').eq(1).after("<tr bgcolor='#E7E7E7' class='trcol'><td height='27'><input type='text' name='name' id='name' style='width:100%'></td><td><input type='text' name='ip' id='ip' style='width:100%'></td><td align='center'><select name='status[]'><option value='0'>Disabled</option><option value='1' selected>Enabled</option></td><td align='center'><a href='#' class='remcol'><img src='image/delete.gif' height='22' width='22' title='Drop Coloumns' /></a></td></tr>");
			}
		});
		
        $("a.remcol").live("click", function(){
			 $(this).parent().parent().remove();
		});
    });
</script>
</head>

<body>
<p class="title_top_content">Configuration IP For Access</p>
<form name="frmSEC" method="post" action="<?php echo $uri; ?>?menu=tbseckonipa.php">
  <table width="550" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td colspan="4" valign="top"><div class="listheader"><div style="height: 6px;"></div><div style="float:left;"> &nbsp; &nbsp; 
  <input type="checkbox" name="enabled" id="enabled"<?php if($enabled == 1) echo " checked"; ?> /><label for="enabled" class="chk"> &nbsp;Enabled IP Access</label></div><div style="float:right;"><a href="#" class="addcol"><img src="image/add.png" height="22" width="22" title="Add Coloumns" /></a> &nbsp; </div><div style="clear: both;"></div></div></td>
    </tr>
    <tr class="fstcol">
      <td height="27" class="fieldlisth"><strong>Name</strong></td>
      <td class="fieldlisth"><strong>IP Address</strong></td>
      <td class="fieldlisth"><strong>Status</strong></td>
      <td class="fieldlisth"></td>
    </tr>
    <?php
		foreach($arr_ip as $key => $arr){
			$ip=$arr["ip"];
			$name=$arr["name"];
			$status=$arr["status"];
	?>
    <tr bgcolor="#E7E7E7" class="trcol">
      <td height="27"><input type="text" name="name[]" id="name" style="width:100%" value="<?php echo $name;?>"></td>
      <td><input type="text" name="ip[]" id="ip" style="width:100%" value="<?php echo $ip;?>"></td>
      <td align="center">
      	<select name="status[]">
		<?php 
			$arr_status=array("Disabled", "Enabled"); 
			for($i=0; $i <= 1; $i++){
				if($status == $i) $ya=" selected"; else $ya="";
				echo "<option value=\"$i\"{$ya}>".$arr_status[$i]."</option>";
			}
		?>
        </select>
      </td>
      <td align="center"><a href="#" class="remcol"><img src="image/delete.gif" height="22" width="22" title="Drop Coloumns" /></a></td>
    </tr>
    <?php
		}
	?>
    <tr bgcolor="#ccc">
      <td height="3" colspan="4"></td>
    </tr>
  </table>
  <br />
  <input name="num" type="hidden" value="<?php echo $num;?>">
 <div style="padding-top:10px;"><input name="save" type="submit" class="button_add" value="Save" onClick="return tanyasave()"><input name="reload" type="submit" class="button_other" value="Reload"></div>
</form>
</body>
</html>