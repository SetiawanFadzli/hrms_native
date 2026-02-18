<?php
	session_start();
	$msg="";
	$message="";
	$host=$_POST["hostname"];
	$user=$_POST["username"];
	$pass=$_POST["password"];
	$dbname=$_POST["nameDB"];
	if($_POST["btnProcess"]){
		if ($host==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Host Name can't be empty.<br />";}
		if ($user==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;User Name can't be empty.<br />";}
		if ($dbname==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Database Name can't be empty.<br />";}
		if ($msg==""){
			$conn=sql_connect($host,$user,$pass);
			if (!$conn){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Unable to connect to server.<br />";}
			$rs=sql_select_db($dbname,$conn);
			if (!$rs){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Unable to connect to database.<br />";}
			if ($msg!=""){$msg.="<br />Check your HOST Name, User Name, Password, and Database Name !!";}
		}
		if ($msg==""){
			backup_tables($host,$user,$pass,$dbname);	
		}else{			
			$message="<br /><span style='color:#FF0000'>There was an error in the Backup database, namely :<br />$msg</span>";
			$_SESSION["message"]=$message;	
			$_SESSION["host"]=$host;	
			$_SESSION["userDB"]=$user;	
			$_SESSION["passDB"]=$pass;	
			$_SESSION["nameDB"]=$dbname;	
			header("location:../mtnbackupa.php");
		}
	}
	
	/* backup the db OR just a table */
	function backup_tables($hostname,$username,$psw,$name,$tables = '*')
	{
		$link = sql_connect($hostname,$username,$psw);
		sql_select_db($name,$link);
				  
			//get all of the tables
			if($tables == '*')
			{
				$tables = array();
				$result = sql_query('SHOW TABLES');
				while($row = sql_fetch_row($result))
				{
					$tables[] = $row[0];
				}
			}else{
				$tables = is_array($tables) ? $tables : explode(',',$tables);
			}
				  
			//cycle through
			foreach($tables as $table)
			{
				$result = sql_query('SELECT * FROM '.$table);
				$num_fields = sql_num_fields($result);
					
				$return.= 'DROP TABLE '.$table.';';
				$row2 = sql_fetch_row(sql_query('SHOW CREATE TABLE '.$table));
				$return.= "\n\n".$row2[1].";\n\n";
					
				for ($i = 0; $i < $num_fields; $i++) 
				{
					while($row = sql_fetch_row($result))
					{
						$return.= 'INSERT INTO '.$table.' VALUES(';
						for($j=0; $j<$num_fields; $j++) 
						{
							$row[$j] = addslashes($row[$j]);
							$row[$j] = ereg_replace("\n","\\n",$row[$j]);
							if (isset($row[$j])) { $return.= '"'.$row[$j].'"' ; } else { $return.= '""'; }
							if ($j<($num_fields-1)) { $return.= ','; }
						}
						$return.= ");\n";
					}
				}
				$return.="\n\n\n";
			}
			
		$filename='db-backup-'.$name.'-'.date("Ymd").'.sql';
		$fw=fopen($filename,'w');
		$fh=fwrite($fw, $return);
		fclose($fw);
				  
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-type: application/download");
		$handle = fopen($filename,'r');
		$content = fread($handle, strlen($return));
		fclose($handle);
		echo $content;
		unlink($filename);
	}
?>