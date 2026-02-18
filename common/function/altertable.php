<?php
	if(strtolower($DBTYPE)=="mysql"){ 
		$dbhost="mysql"; 
		$dbhost2="sql"; 
	} else {
		$dbhost="sql"; 
		$dbhost2="mysql";
	}
	
	$dir="common/db/" . $dbhost;
	$dir2="common/db/" . $dbhost2;
	
	function alter_table_add_column($tableName, $columnName, $dataType, $dbName){		
		if(strtolower($GLOBALS["DBTYPE"])=="mysql"){
			$query="ALTER TABLE `$tableName` ADD COLUMN `$columnName` $dataType";
			$query2="ALTER TABLE [dbo].[$tableName] ADD [$columnName] $dataType";
		} else {
			$query="ALTER TABLE [dbo].[$tableName] ADD [$columnName] $dataType";
			$query2="ALTER TABLE `$tableName` ADD COLUMN `$columnName` $dataType";
		}
		
		sql_query($query);
		
		combine_script($query2);
	}
	
	function alter_table_change_column($tableName, $oldColumnName, $newColumnName, $dataType, $dbName){		
		if(strtolower($GLOBALS["DBTYPE"])=="mysql"){
			$query="ALTER TABLE `$tableName` CHANGE `$oldColumnName` `$newColumnName` $dataType";
			$query2="EXEC [dbo].sp_RENAME '[$tableName].[$oldColumnName]', '[$newColumnName]', 'COLUMN'\r\n";
			$query2.="ALTER TABLE [dbo].[$tableName] ALTER COLUMN [$newColumnName] $dataType";
		} else {
			$query="EXEC [dbo].sp_RENAME '[$tableName].[$oldColumnName]', '[$newColumnName]', 'COLUMN'\r\n";
			$query.="ALTER TABLE [dbo].[$tableName] ALTER COLUMN [$newColumnName] $dataType";
			$query2="ALTER TABLE `$tableName` CHANGE `$oldColumnName` `$newColumnName` $dataType";
		}
		
		sql_query($query);
		
		combine_script($query2);
	}
	
	function alter_table_change_type($tableName, $columnName, $dataType, $dbName){		
		if(strtolower($GLOBALS["DBTYPE"])=="mysql"){
			$query="ALTER TABLE `$tableName` MODIFY `$columnName` $dataType";
			$query2="ALTER TABLE [dbo].[$tableName] ALTER COLUMN [$columnName] $dataType";
		} else {
			$query="ALTER TABLE [dbo].[$tableName] ALTER COLUMN [$columnName] $dataType";
			$query2="ALTER TABLE `$tableName` MODIFY `$columnName` $dataType";
		}
		
		sql_query($query);
		
		combine_script($query2);
	}
	
	function alter_table_drop_column($tableName, $columnName, $dbName){		
		if(strtolower($GLOBALS["DBTYPE"])=="mysql"){
			$query="ALTER TABLE `$tableName` DROP `$columnName`";
			$query2="ALTER TABLE [dbo].[$tableName] DROP COLUMN [$columnName]";
		} else {
			$query="ALTER TABLE [dbo].[$tableName] DROP COLUMN [$columnName]";
			$query2="ALTER TABLE `$tableName` DROP `$columnName`";
		}
		
		sql_query($query);
		
		combine_script($query2);
	}
	
	function alter_table_execute(){
		$file=date("Ymd") . ".dat";
		$files=scandir($GLOBALS["dir2"]);		
		$fnd=array_search($file, $files);
		$filename=$GLOBALS["dir2"] . "/" . $file;
		
		$return=1;
		
		if($GLOBALS["SCRIPTSQL"] != ""):
			if($fnd){				
				$fo=@fopen($filename, "a+");
			} else {
				$fo=@fopen($filename, "w");
			}
			
			if($return == 1) $fw=@fwrite($fo, $GLOBALS["SCRIPTSQL"]);
			
			@fclose($fo);
		endif;
		
		run_modify_list();
	}
	
	function combine_script($str){
		$file=date("Ymd") . ".dat";
		$files=scandir($GLOBALS["dir2"]);		
		$filename=$GLOBALS["dir2"] . "/" . $file;
		
		$fo=@fopen($filename, "r");
		$fr=@fread($fo, filesize($filename));
		@fclose($fo);
		
		$values=@explode("\r\n", $fr);
		$fnd=array_search($str, $values);
		if($values[$fnd] != $str) $GLOBALS["SCRIPTSQL"].=$str . "\r\n";
	}
	
	function drop_table($tableName, $dbName){
		if(strtolower($GLOBALS["DBTYPE"])=="mysql"){
			$query="DROP TABLE `$tableName`";
			$query2="DROP TABLE [dbo].[$tableName]";
		} else {
			$query="DROP TABLE [dbo].[$tableName]";
			$query2="DROP TABLE `$tableName`";
		}
		
		sql_query($query);
		
		combine_script($query2);
	}
	
	function create_table($tableName, $dbName, $scriptField=array(), $primaryField=""){		
		$primarys=explode(",", $primaryField);
		foreach($primarys as $key => $value):
			$primarys[$key]=trim($value);
		endforeach;
	
		if(strtolower($GLOBALS["DBTYPE"])=="mysql"){
			$query="CREATE TABLE `$tableName` (";
			$query2="CREATE TABLE [dbo].[$tableName] (";			
			
			$fields="";
			$fields2="";
			foreach($scriptField as $key => $value):
				foreach($value as $key2 => $value2):			
					$fnd=array_search($value, $primarys);
					$primary=$primarys[$fnd];
					
					if(strtolower($key2) == "name"){
						$fieldname="`" . $value2 . "`";
						$fieldname2="[" . $value2 . "]";
					}		
					
					if(strtolower($key2) == "type"){
						$type="" . $value2 . "";
					}				
						
					if(strtolower($key2) == "null"){
						if($value2 == true)	$null="NULL"; else $null="NOT NULL";
					}
					
					if(strtolower($key2) == "auto"){
						$auto="";
						if($value2 == true){ 
							$auto="AUTO_INCREMENT";
							$auto2="IDENTITY(1, 1)";
						}
					}
					
					if($primary != "") $primary.=" PRIMARY KEY";
				endforeach;
				
				if($fields != "") $fields.=", ";
				if($fields2 != "") $fields2.=", ";
				
				$fields.=$fieldname . " " . $type . " " . $null . " " . $auto;
				$fields2.=$fieldname2 . " " . $type . " " . $null . " " . $auto2 . $primary;
			endforeach;
			
			$query.=$fields;
			$query2.=$fields2;
			
			if($primaryField != ""){
				$query.=", PRIMARY KEY(";
				
				$primary="";
				foreach($primarys as $key => $value):
					if($primary != "") $primary.=", ";
					$primary.="`" . $value . "`";
				endforeach;
				
				$query.=$primary . ")";
			}
			
			$query.=")";
			$query2.=")";	
		} else {
			$query="CREATE TABLE [dbo].[$tableName] (";
			$query2="CREATE TABLE `$tableName` (";			
			
			$fields="";
			$fields2="";
			foreach($scriptField as $key => $value):
				foreach($value as $key2 => $value2):			
					$fnd=array_search($value, $primarys);
					$primary=$primarys[$fnd];
					
					if(strtolower($key2) == "name"){
						$fieldname="[" . $value2 . "]";
						$fieldname2="`" . $value2 . "`";
					}		
					
					if(strtolower($key2) == "type"){
						$type="" . $value2 . "";
					}				
						
					if(strtolower($key2) == "null"){
						if($value2 == true)	$null="NULL"; else $null="NOT NULL";
					}
					
					if(strtolower($key2) == "auto increment"){
						$auto="";
						if($value2 == true){ 
							$auto="IDENTITY(1, 1)";
							$auto2="AUTO_INCREMENT";
						}
					}
					
					if($primary != "") $primary.=" PRIMARY KEY";
				endforeach;
				
				if($fields != "") $fields.=", ";
				if($fields2 != "") $fields2.=", ";
				
				$fields.=$fieldname . " " . $type . " " . $null . " " . $auto . $primary;
				$fields2.=$fieldname2 . " " . $type . " " . $null . " " . $auto2;
			endforeach;
			
			$query.=$fields;
			$query2.=$fields2;
			
			if($primaryField != ""){
				$query2.=" PRIMARY KEY(";
				
				$primary="";
				foreach($primarys as $key => $value):
					if($primary != "") $primary.=", ";
					$primary.="`" . $value . "`";
				endforeach;
				
				$query2.=$primary . ")";
			}
			
			$query.=")";	
			$query2.=")";
		}
		
		
		
		sql_query($query);
		
		combine_script($query2);
	}
	
	function loadDB(){
		$files=scandir($GLOBALS["dir"]);
		
		foreach($files as $key => $file):
			if(str_replace(".", "", $file) != ""){
				$filename=$GLOBALS["dir"] . "/" . $file;
				$fo=@fopen($filename, "r");
				$fr=@fread($fo, filesize($filename));
				@fclose($fo);
				
				$source="";
				$values=@explode("\n", $fr);
				foreach($values as $index => $value):
					if($value != ""):
						$success=sql_query($value);
						if(!$success) $source.=$value."\r\n";
					endif;
				endforeach;
				
				@unlink($filename);
				
				if($source != ""){
					$fo=@fopen($filename, "w");
					$fr=@fwrite($fo, $source);
					@fclose($fo);
				}
			}
		endforeach;
	}
	
	function run_modify_list(){
		$filename="common/bin/libraryaltertable.dat";
		$fo=@fopen($filename, "r");
		$library=@fread($fo, filesize($filename));
		@fclose($fo);
		
		$filename="common/function/listaltertable.php";
		$fo=@fopen($filename, "r");
		$fr=@fread($fo, filesize($filename));
		@fclose($fo);
		
		$str="";
		$update=0;
		$values=@explode("\r\n", $fr);
		
		foreach($values as $key => $value):
			if($key <= 32) {
				$str.=$value . "\r\n";	
			} else {
				if($value== "\talter_table_execute(); // Harus ada dan ditaruh paling bawah diantara script script lainnya") 
					break;
				 
				if($value != "\t/* AKHIR SCRIPT */" && 
				   $value != "\talter_table_execute(); // Harus ada dan ditaruh paling bawah diantara script script lainnya" &&
				   $value != "\t" && $value != ""){					
					if(stristr($value, "\t//") === FALSE){ 
						$update=1; 
						$var=explode(";", $value);
						$str.="\t// " . str_replace("\t" , "", $var[0]) . 
							  "; // Sudah diproses pada tanggal " . date("Y-m-d H:i:s") . "\r\n"; 
					} else {
						$str.=$value . "\r\n";	
					}
				}
			}
		endforeach;
		
		$str.="\t/* AKHIR SCRIPT */\r\n\r\n";
		$str.="\talter_table_execute(); // Harus ada dan ditaruh paling bawah diantara script script lainnya";
		$str.="\r\n\r\n\r\n\r\n" . $library;
		
		if($update == 1){
			@unlink($filename);
			@copy("common/bin/listtable.dat", $filename);
			
			$fo=@fopen($filename, "a+");
			$fw=@fwrite($fo, $str);
			@fclose($fo);
		}
	}
	
	loadDB();