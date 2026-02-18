<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	//echo $companyids;exit;
	$valuemenu="tbnotihostlista.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Email Host";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbnotihostlista.php");exit();}
	
	if ($_POST["save"] || $_GET['action']=='change'){			
		$emailfrom=$_POST['emailfrom'];
		$host=$_POST['host'];
		$port=$_POST['port'];
		$name=$_POST['name'];
		$password=$_POST['password'];
	}else{
		$emailfrom = getMyCookies("emailfrom");

		$sqlquery="SELECT * FROM `tbnotihosta` WHERE `emailfrom`='$emailfrom'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$password=decrypt($data['password']);
			$host = $data["host"];
			$port = $data["port"];
			$name = $data["name"];
		}
	}

	if ($_POST['save']){save();}
	
	function save() {
		global $keico_username;global $now;global $emailfrom;global $host;global $port;global $name;
		global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $password;global $num;global $authorized;	global $companyids;
		
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($emailfrom);
				if($num > 0) {
					deleteROW($emailfrom);
					insertROW();
				}else{
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $emailfrom;global $host;global $port; global $name;
		global $password;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query; global $companyids;
		$password2=encrypt($password);
		$select = "select * from `tbnotihosta`";
		$cekQuery = sql_query($select);
		$num = sql_num_rows($cekQuery);
		
		$query="INSERT INTO `tbnotihosta` (`emailfrom`, `host`, `port`, `name`, `company`, `password`, `updated`";
		$query.=" ,`username`) VALUES ('$emailfrom', '$host', '$port', '$name', '$companyids', '$password2', '$now', '$keico_username')";
		$mysql=sql_query($query);
		if($mysql){	
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('Save data success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbnotihostlista.php';</script>";
		}
	}
	
	function deleteROW($id){
		$query="delete from `tbnotihosta` where `emailfrom` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbnotihosta` where `emailfrom` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>

<html>
<head>
<title>Tabel -> Department</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">		
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("emailfrom").value;	
		var b=document.getElementById("host").value;		
		var c=document.getElementById("port").value;
		var c=document.getElementById("name").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">E-MAIL HOST</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbnotihosta.php&action=change">
  	<div style="border:1px solid #CCC; width:850px; overflow:auto">
        <table width="850" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="30" colspan="3" class="title_in_box1">EMAIL HOST INFORMATION</td>
          </tr>
          <tr>
            <td width="78" height="27"><strong>Email From</strong></td>
            <td width="337"><input name="emailfrom" type="text" id="emailfrom" value="<?php echo $emailfrom; ?>" size="40" /></td>
            <td width="418">          example &quot; hastings@domain.com&quot;</td>
          </tr>
          <tr>
            <td height="27"><strong>Host</strong></td>
            <td><input name="host" id="host" type="text" value="<?php echo $host;?>" size="40" /></td>
            <td>          example &quot; ssl://smtp.gmail.com&quot;</td>
          </tr>
           <tr>
            <td height="27"><strong>Port</strong></td>
            <td><span style="vertical-align:top;color:#F00000">
              <input name="port" id="port" type="text" value="<?php echo $port;?>" size="40" />
            </span></td>
            <td><span style="vertical-align:top;color:#F00000"> example &quot;465&quot;</span>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Name</strong></td>
            <td><input name="name" id="name" type="text" value="<?php echo $name;?>" size="40" /></td>
            <td><span style="color: #F00000"> example &quot;Hastings Mitratama&quot;</span></td>
          </tr>
          <tr>
            <td height="27"><strong>Password</strong></td>
            <td><input name="password" id="password" type="password" value="<?php echo $password;?>" size="40" /></td>
            <td>email password</td>
          </tr>
        </table>
	</div>
    <div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="853" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="843" height="30" class="title_in_box2"></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbnotihostlista.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
  </div>
</form>
</body>
</html>