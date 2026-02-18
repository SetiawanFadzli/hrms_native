<?php
	date_default_timezone_set("Asia/Jakarta"); 
	// echo "Tes";
	if(!function_exists(lookup)){
		function lookup($field, $data, $key="", $value="", $default=-1, $mode=false, $script="", $param=""){
			if($mode == true):
				$data=str_replace("'", "\'", $data);
					
				if($GLOBALS[$field] != ""):
					$query="SELECT * FROM ({$data}) a WHERE {$key} = '{$GLOBALS[$field]}'";
					$sql=sql_query($query);
					$result=$r[$value];				
				
					$output="<input type=\"text\" name=\"{$field}\" id=\"{$field}\" value=\"{$GLOBALS[$field]}\" onkeyup=\"ajax_list(this, 'getCountriesByLetters', event, '{$data}', '{$key}', '{$value}', '{$param}')\" {$script} />\n
							&nbsp;<span style=\"font-size: 16px; color: #FF0000;\">-</span>&nbsp;\n
							<span name=\"span_{$field}\" id=\"span_{$field}\">{$result}</span>\n
							<input type=\"hidden\" name=\"hidden_{$field}\" id=\"hidden_{$field}\" value=\"{$GLOBALS[$field]}\" />\n";
				else:
					$output="<input type=\"text\" name=\"{$field}\" id=\"{$field}\" value=\"\" onkeyup=\"ajax_list(this, 'getCountriesByLetters', event, '{$data}', '{$key}', '{$value}', '{$param}')\" {$script} />\n
							&nbsp;<span style=\"font-size: 16px; color: #FF0000;\">-</span>&nbsp;\n
							<span name=\"span_{$field}\" id=\"span_{$field}\"></span>\n
							<input type=\"hidden\" name=\"hidden_{$field}\" id=\"hidden_{$field}\" value=\"\" />\n";
				endif;
			else:			
				$output="<select name=\"{$field}\" id=\"{$field}\" {$script}>\n";
				if(is_array($data)):
					$output.="<option value=\"\">==Select One==</option>\n";
					foreach($data as $arrkey => $result):
						$select=(strtolower($GLOBALS[$field]) == strtolower($arrkey . "," . $result))? " selected": "";
						$output.="<option value=\"{$arrkey},{$result}\"{$select}>{$result}&nbsp;&nbsp;</option>\n";
					endforeach;
				else:
					$sql=sql_query($data);
					$num=sql_num_rows($sql);
					
					if($num > 0){			
						$output.="<option value=\"\">==Select One==</option>\n";
							
						while($r=sql_fetch_array($sql)):
							if($GLOBALS[$field] != ""):
								if($value == "") 
									$select=(strtolower($GLOBALS[$field]) == strtolower($r[$key]))? " selected": "";
								else
									$select=(strtolower($GLOBALS[$field]) == strtolower($r[$key] . "," . $r[$value]))? " selected": "";
							else:
								$select=(strtolower($GLOBALS[$field]) == $default)? " selected": "";
							endif;
							
							if($value == "") 
								$output.="<option value=\"{$r[$key]}\"{$select}>{$r[$key]}&nbsp;&nbsp;</option>\n";
							else
								$output.="<option value=\"{$r[$key]},{$r[$value]}\"{$select}>{$r[$value]}&nbsp;&nbsp;</option>\n";
						endwhile;
					} else {
						$output.="<option value=\"\">==Empty List==</option>\n";
					}
				endif;
				
				$output.="</select>\n";
			endif;
			
			echo $output;
		}
	}
	
	function textbox($name, $size=0, $style="", $param="", $lock=0, $readonly=0){		
		if($size > 0) $size="size=\"{$size}\""; else $size="";
		if(!empty($style)) $styles="style=\"{$style}\""; else $styles="";
		if(!empty($param)) $scripts="{$param}"; else $scripts="";
		if($lock == 1) $enabled="enabled=\"enabled\""; else $enabled="";
		if($readonly == 1) $readonly="readonly=\"readonly\""; else $readonly="";
		
		$output="<input name=\"{$name}\" type=\"text\" value=\"{$GLOBALS[$name]}\" {$size} {$styles} {$scripts} {$disabled} {$readonly} />";
		
		echo $output;		
	}
	
	if(!function_exists(sql_connect)){
		function sql_connect($server, $user, $password){
			if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
				return mssql_connect($server, $user, $password);
			elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
				return mysql_connect($server, $user, $password);
			endif;	
		}
	}
	
	function sql_select_db($database, $link = ""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			if(!empty($link))
				return mssql_select_db($database, $link);
			else
				return mssql_select_db($database);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			if(!empty($link))
				return mysql_select_db($database, $link);
			else
				return mysql_select_db($database);
		endif;	
	}
	
	function sql_query($params, $params2=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			if(empty($params2)):					
				if(is_array($params)):
					$query=$params["query"];
					$link=$params["link"];		
					
					$sql=@mssql_query($query, $link);
				else:
					$query=$params;
					
					for($i=1; $i <= 10; $i++):
						$query=concat_query($query);
					endfor;
					
					$query=convert_mysql_to_sql($query);
					
					$sql=@mssql_query($query);
				endif;
			else:
				if(is_array($params2)):
					$query=$params2["query"];	
					$link=$params2["link"];
					
					$sql=@mssql_query($query, $link);
				else:
					$query=$params2;		
					
					$sql=@mssql_query($query);
				endif;
			endif;
				
			//if(!$sql) echo $query . "<br />";
			
			return $sql;
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			if(is_array($params)):
				$query=$params["query"];
				$link=$params["link"];
	
				return mysql_query($query, $link);
			else:
				$query=$params;
	
				return mysql_query($query);
			endif;
		endif;	
	}
	
	function sql_insert_id($str){
		if(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_insert_id($str);
		endif;
	}
	
	function sql_data_seek($result, $row){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_data_seek($result, $row);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_data_seek($result, $row);
		endif;
	}
	
	function sql_free_result($result){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_free_result($result);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_free_result($result);
		endif;
	}
	
	function sql_real_escape_string($str, $link=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
			if(!isset($str) or empty($str)) return '';
			if(is_numeric($str)) return $str;
	
			$non_displayables = array(
				'/%0[0-8bcef]/',         
				'/%1[0-9a-f]/',       
				'/[\x00-\x08]/',        
				'/\x0b/',               
				'/\x0c/',                  
				'/[\x0e-\x1f]/'           
			);
			
			foreach($non_displayables as $regex)
				$str=preg_replace($regex, '', $str);
			$str=str_replace("'", "''", $str);
			
			return $str;
		}elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"){
			if(!empty($link))
				return @mysql_escape_string($str, $link);
			else
				return @mysql_escape_string($str);
		}
	}
	
	function sql_fetch_array($result, $mode=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			if(!empty($mode))
				return mssql_fetch_array($result, $mode);
			else
				return mssql_fetch_array($result);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			if(!empty($mode))
				return @mysql_fetch_array($result, $mode);
			else
				return @mysql_fetch_array($result);
		endif;	
	}
	
	function sql_fetch_object($result, $mode=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			if(!empty($mode))
				return @mssql_fetch_object($result, $mode);
			else
				return @mssql_fetch_object($result);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			if(!empty($mode))
				return @mysql_fetch_object($result, $mode);
			else
				return @mysql_fetch_object($result);
		endif;	
	}
	
	function sql_num_rows($sql){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):		
			return @mssql_num_rows($sql);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_num_rows($sql);
		endif;	
	}
	
	function sql_num_fields($sql){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_num_fields($sql);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_num_fields($sql);
		endif;	
	}
	
	function sql_field_name($result, $offset=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_field_name($result, $offset);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_field_name($result, $offset);
		endif;	
	}
	
	function sql_field_type($result, $offset=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_field_type($result, $offset);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_field_type($result, $offset);
		endif;	
	}
	
	function sql_field_length($result, $offset=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_field_length($result, $offset);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_field_len($result, $offset);
		endif;	
	}
	
	function sql_field_seek($result, $offset=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_field_seek($result, $offset);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_field_seek($result, $offset);
		endif;		
	}
	
	function sql_fetch_field($result, $offset=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_fetch_field($result, $offset);
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return @mysql_fetch_field($result, $offset);
		endif;	
	}	
	
	function sql_errno($link=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return @mssql_get_last_message();	
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			if(!empty($link))
				return @mysql_errno($link);	
			else
				return @mysql_errno();	
		endif;
	}
	
	function sql_error($link=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
			$MSG=@mssql_get_last_message();	
			if(!stristr($MSG, "Changed database context to")) return $MSG;
		}elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"){
			if(!empty($link))
				return @mysql_error($link);	
			else
				return @mysql_error();	
		}
	}

	function sql_close($link=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			if(!empty($link))
				return @mssql_close($link);	
			else
				return @mssql_close();	
		elseif(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			if(!empty($link))
				return @mysql_close($link);	
			else
				return @mysql_close();	
		endif;
	}
	
	function mssql_escape_string($data) {
		if(is_numeric($data)) return $data;
		
		$unpacked = unpack('H*hex', $data);
		
		return '0x' . $unpacked['hex'];
	}
	
	function convert_mysql_to_sql($query){
		$query=str_replace($_SESSION["DB"], $_SESSION["DB2"], $query);
		$query=replace_query($query);
		
		/*for($g=1; $g<=10; $g++):
			$query=concat_query($query);
		endfor;*/
		
		$query=select_query($query);
		
		return $query;
	}
	
	function replace_query($str, $mode=0){
		$needle=array("` ", " `", "+`", "`;", "(`", "`)", "`,", "`.", ".`", "\n`", "\t`", ",`", "`=", "=`", "`");
		$replace=array("] ", " [", "+[", "];", "([", "])", "],", "].", ".[", "\n[", "\t[", ",[", "]=", "=[", "]");
		
		$str=str_replace($needle, $replace, $str);
		
		return $str;
	}
	
	function change_join_query($query){
		$str="";
		
		$find=stristr($query, " join ");
		if($find != ""):
			$find1=explode(" join ", strtolower($query));
			$query=$find1[0] . " join ";
			for($i=1; $i < count($find1); $i++):
				if(!empty($find1[$i])):
					$arr_char=array(" on ","\non ","\ton ");
					for($a=0;$a<=count($arr_char);$a++){
						$find=stristr($find1[$i], $arr_char[$a]);
						if($find != ""):
							$find2=explode($arr_char[$a], $find1[$i]);
							$find2[1]=str_replace("[dbo].", ".", $find2[1]);
							$str.=$find2[0] . $arr_char[$a] . $find2[1];
							break;
						endif;
					}
				endif;
				if($i > 1) $query.=" join ";
				$query.=$str;
			endfor;
			
			$str=$query;
		else:
			$str=$query;
		endif;
		
		return $str;
	}
	
	function change_concat_query($query){
		$str=stristr($query, "concat");	
		
		if(!empty($str)):				
			$split=explode("CONCAT", $query);	
			
			$str=$split[0];
			
			for($i=1; $i < count($split); $i++):
				if(!empty($split[$i])):
					$find=stristr($split[$i], ")",true);
					
					$needle=array("],", "', ', ", "',', ", "',',", "',',", ", '", "', [", "),");
					$replace=array("] +", "', ' + ", "',' + ", "',' + ", "',' + ", " + '", "' + [", ") +");
					$temp=str_replace($needle, $replace, $find);
					
					$split[$i]=str_replace($find, $temp, $split[$i]);
				endif;
				
				$str.=$split[$i];
			endfor;
			
			return $str;
		else:
			return $query;
		endif;
	}
	
	function split_query($query){
		$query=select_query($query);		
		$query=delete_query($query);
		$query=insert_query($query);
		$query=update_query($query);
		$query=other_query($query);
		
		return $query;
	}
	
	function delete_query($query){
		$DELETE=stristr($query, "DELETE FROM");
		if(!empty($DELETE)):
			$WHERE=stristr($DELETE, " WHERE ");
					
			$DELETE=str_replace($WHERE, "", $DELETE);
			
			$DELETE=replace_query($DELETE, 1);
			$WHERE=replace_query($WHERE);
		
			$query=$DELETE . $WHERE;
		endif;
		
		return $query;
	}
	
	function insert_query($query){
		$INSERT=stristr($query, "INSERT INTO");
		if(!empty($INSERT)):
			$VALUES=stristr($INSERT, "VALUES");
						
			$INSERT=str_replace($VALUES, "", $INSERT);
				
			$INSERT=replace_query($INSERT, 1);
			$VALUES=replace_query($VALUES);
				
			$query=$INSERT . $VALUES;
		endif;
		
		return $query;
	}
	
	function select_query($query){
		$SELECT=stristr($query, "SELECT ");
		$SELECT=str_replace(array("\t", "\n", "\r"), "", $SELECT);
		
		if(!empty($SELECT)):
			$FROM=stristr($SELECT, " FROM ");
			$WHERE=stristr($FROM, " WHERE ");
			if(!empty($WHERE)):
				$ORDER=stristr($WHERE, " ORDER BY ");
				$GROUP=stristr($WHERE, " GROUP BY ");
				$LIMIT=stristr($WHERE, " LIMIT ");
			else:
				$ORDER=stristr($FROM, " ORDER BY ");
				$GROUP=stristr($FROM, " GROUP BY ");
				$LIMIT=stristr($FROM, " LIMIT ");
			endif;			
			
			// Pecahkan string untuk mendapatkan nilai SELECT
			if(!empty($SELECT)):
				$fnd1=stristr($SELECT, " FROM ");
				$fnd2=stristr($SELECT, " WHERE ");
				$fnd3=stristr($SELECT, " ORDER BY ");
				$fnd4=stristr($SELECT, " GROUP BY ");
				$fnd5=stristr($SELECT, " LIMIT ");
					
				$SELECT=str_replace(array($fnd1, $fnd2, $fnd3, $fnd4, $fnd5), array("", "", "", "", ""), $SELECT);
				
				//$SELECT=replace_query($SELECT);		
				$SELECT=str_replace(array("concat", "Concat"), "CONCAT", $SELECT);
				$SELECT=change_concat_query($SELECT);
			endif;
			
			// Pecahkan string untuk mendapatkan nilai FROM
			if(!empty($FROM)):
				$fnd1=stristr($FROM, " WHERE ");
				$fnd2=stristr($FROM, " ORDER BY ");
				$fnd3=stristr($FROM, " GROUP BY ");
				$fnd4=stristr($FROM, " LIMIT ");
					
				$FROM=str_replace(array($fnd1, $fnd2, $fnd3, $fnd4), array("", "", "", ""), $FROM);
				
				//$FROM=replace_query($FROM, 1);
				//$FROM=change_join_query($FROM);	
				
				/*$SELECTDBSPLITS1=explode(".[dbo].", strtolower($FROM));
				$SELECTDBSPLITS2=explode(" ", $SELECTDBSPLITS1[0]);
				$SELECTDB=$SELECTDBSPLITS2[count($SELECTDBSPLITS2) - 1];
				
				$SELECTDB=str_replace(array("[", "]"), "", $SELECTDB);
				
				@mssql_query("USE " . $SELECTDB);*/
			endif;
			
			// Pecahkan string untuk mendapatkan nilai WHERE
			if(!empty($WHERE)):
				$fnd1=stristr($WHERE, " ORDER BY ");
				$fnd2=stristr($WHERE, " GROUP BY ");
				$fnd3=stristr($WHERE, " LIMIT ");
					
				$WHERE=str_replace(array($fnd1, $fnd2, $fnd3), array("", "", ""), $WHERE);
				
				//$WHERE=replace_query($WHERE);	
				$WHERE=change_concat_query($WHERE);
			endif;
			
			// Pecahkan string untuk mendapatkan nilai ORDER BY
			if(!empty($ORDER)):
				$fnd1=stristr($ORDER, " GROUP BY ");
				$fnd2=stristr($ORDER, " LIMIT ");
					
				$ORDER=str_replace(array($fnd1, $fnd2), array("", ""), $ORDER);
				
				//$ORDER=replace_query($ORDER);	
			endif;
			
			// Pecahkan string untuk mendapatkan nilai GROUP BY
			if(!empty($GROUP)):
				$fnd1=stristr($GROUP, " ORDER BY ");
				$fnd2=stristr($GROUP, " LIMIT ");
					
				$GROUP=str_replace(array($fnd1, $fnd2), array("", ""), $GROUP);
				
				//$GROUP=replace_query($GROUP);	
			endif;
			
			// Pecahkan string untuk mendapatkan nilai LIMIT
			if(!empty($LIMIT)):
				$fnd1=stristr($GROUP, " ORDER BY ");
				$fnd2=stristr($GROUP, " GROUP BY ");
					
				$LIMIT=str_replace(array($fnd1, $fnd2), array("", ""), $LIMIT);
			endif;
			
			if(!empty($LIMIT)):		
				// Mendapatkan nilai offset perhalaman
				$PARAMS=explode(",", substr($LIMIT, 7, strlen($LIMIT) - 7));
				
				if(count($PARAMS) > 1):
					$START=intval($PARAMS[0]) + 1;
					$END=intval($PARAMS[0]) + intval($PARAMS[1]);
				else:
					$START=1;
					$END=intval($PARAMS[0]);
				endif;
				
				// Membuat field offset pada table
				if(!empty($ORDER)):
					$SPLITS=explode(",", substr(ltrim($ORDER), 9));
					
					$OFFSET=", ROW_NUMBER() OVER (ORDER BY " . str_replace("DISTINCT", "", $SPLITS[0]) . ") AS ROWNUM";
					$ORDER="";
				else:
					$SELECT2=str_replace(array("select ", "Select ", "SELECT "), "", $SELECT);
					if(trim($SELECT2) == "*"):
						$mysql=@mssql_query("SELECT TOP 1 " . $SELECT2 . $FROM);
						$fieldname="[" . @mssql_field_name($mysql, 0) ."]";
					else:
						$PARAMS=explode(",", $SELECT2);
						$fieldname=$PARAMS[0];
					endif;
				
					$OFFSET=", ROW_NUMBER() OVER (ORDER BY ".str_replace("DISTINCT", "", $fieldname).") AS ROWNUM";
				endif;
				
				// Membuat pembatasan niai offset yang akan ditampilkan
				$WHERE2=" WHERE (ROWNUM BETWEEN '" . $START . "' AND '" . $END . "')";			
			endif;
			
			// MEenggabungkan semua parameter kambali
			if(!empty($LIMIT))
				$query="SELECT * FROM (" . $SELECT . $OFFSET . $FROM . $WHERE . $ORDER . $GROUP .") mytable " . $WHERE2;
			else
				$query=$SELECT . $OFFSET . $FROM . $WHERE . $ORDER . $GROUP;				
			
			// Meembesarkan syntax standard
			$needle=array("select ", " from ", " where ", " order by ", " group by ", 
										" substr ", " cast(", " cast ", " left(", " left ", " right(", 
										" right ", " distinct ", " distinct(", " convert ", " convert(");
			$replace=array("SELECT ", " FROM ", " WHERE ", " ORDER BY ", " GROUP BY ", 
										" SUBSTR ", " CAST(", " CAST ", " LEFT(", " LEFT ", " RIGHT(", 
										" RIGHT ", " DISTINCT ", " DISTINCT(", " CONVERT ", " CONVERT(");
			$query=str_replace($needle, $replace, $query);
		endif;
		
		return $query;
	}
	
	function update_query($query){
		$UPDATE=stristr($query, "UPDATE ");
		if(!empty($UPDATE)):
			$SET=stristr($UPDATE, "SET");
					
			$UPDATE=str_replace($SET, "", $UPDATE);
			
			$UPDATE=replace_query($UPDATE, 1);
			$SET=replace_query($SET);
		
			$query=$UPDATE . $SET;
		endif;
		
		return $query;
	}
	
	function other_query($query){
		$query=replace_query($query, 1);
		
		return $query;
	}
	
	function concat_query($str){
		$str=str_replace(array("\r\n", "\n\r", "\r", "\n"), "", $str);
		$len=strlen("CONCAT");
		$find=stristr($str, "CONCAT");
		$haystack=stristr($str, "CONCAT");
		$tempstr1=stristr($str, "CONCAT", true);
		$newstr=stristr($haystack, ") ", true);
		$tempstr2=stristr($haystack, ") ", false);
		/*$search=stristr($newstr, " AS ", true);
		if($newstr == "" || $search != ""){
			$newstr=stristr($haystack, ") ", true);
			$tempstr2=stristr($str, ") ", false);
		}*/
		
		if($find != ""){		
			$newstr.=")";
			$len2=strlen($newstr);
			$subnewstr=stristr(substr($newstr, $len), "CONCAT");
			
			if($subnewstr != ""){
				for($i=1; $i <= strlen($subnewstr); $i++){
					if(substr($subnewstr, $i - 1, 1) == "(")
						$num1++;
					elseif(substr($subnewstr, $i - 1, 1) == ")")
						$num2++;
					
					if($num1 != 0){
						if($num1 == $num2) break;	
					}
				}
				
				$newsubnewstr=str_replace(array("CONCAT", ", "), array("", " + "), $subnewstr);
				$temp=substr($subnewstr, $i + 1);
				$newstr=trim(str_replace($subnewstr, $newsubnewstr . $temp, substr($newstr, 0, strlen($newstr) - 1)));
				$newstr=trim(str_replace(array("CONCAT", ", "), array("", " + "), $newstr));
			} else {			
				$newstr=trim(str_replace(array("CONCAT", ", "), array("", " + "), substr($newstr, 0, strlen($newstr) - 1)));
			}
			
			return $tempstr1.$newstr.$tempstr2;
		}else{
			return $str;
		}
	}
	
	function convert_query($query, $mode=0){			
		$query=convert_mysql_to_sql($query);
		
		if($mode == 1)
			return $query;
		else
			echo $query;
	}
	
	function update_history_sum_daily($empid, $year, $date){
		if($empid != "*"):
			$WHERE="`empid` = '". $empid ."' AND ";
			$WHERE2="[empid] = '". $empid ."' AND ";
		endif;
		
		$tbl="dailytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}		
		
		if($num > 0){		
			$query="UPDATE `{$tbl}` SET `flags` = '1' WHERE {$WHERE}`datem` = '" . $date ."'";
			$return=sql_query($query);
			sql_free_result($return);
		}
		
		$tbl="monthlytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}		
		
		if($num > 0){	
			$query="UPDATE `{$tbl}` SET `flags` = '1' WHERE {$WHERE}`datem` = '" . $date ."'";
			$return=sql_query($query);
			sql_free_result($return);
		}
	}
	
	function delete_history_daily($empid, $year, $date){
		$tbl="dailytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}
				
		if($num > 0){	
			$query="DELETE FROM `{$tbl}` WHERE `empid` = '". $empid ."' AND `datem` = '" . $date ."'";
			$return=sql_query($query, $query2);
			sql_free_result($return);
		}
	}
	
	function delete_history_monthly($empid, $year, $date){
		$tbl="monthlytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}
		
		if($num > 0){			
			$query="DELETE FROM `{$tbl}` WHERE `empid` = '". $empid ."' AND `datem` = '" . $date ."'";
			$return=sql_query($query, $query2);
			sql_free_result($return);
		}
	}
	
	function rejectBySystem(){
		$last=date("Y-m-d");
		$first=date("Y-m-d", mktime(0, 0, 0, 0, date("d") - 14, date("Y")));	
		
		// overtime
		$sql="UPDATE `tbaovertimea` SET `approved`='u', `approved2`='u', `acc2`='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		//$return=sql_query($sql);
		//sql_free_result($return);
		
		// late
		$sql="UPDATE `tbalatepermita` SET `approved`='u', `notapproved`='u', `approved2`='u', `acc2`='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		//$return=sql_query($sql);
		//sql_free_result($return);
		
		// leave out
		$sql="UPDATE `tbaleavea` SET `approved`='u', approved2='u', acc2='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		//$return=sql_query($sql);
		//sql_free_result($return);
		
		// manual input
		$sql="UPDATE `tbarawdata` SET `approved`='u', approved2='u', `acc2`='Reject By System', 
			` date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL AND `nodeid` = '0000000'";
			 
		$return=sql_query($sql);
		sql_free_result($return);
		
		// early out
		$sql="UPDATE `tbaoutpermita` SET `approved`='u', approved2='u', `acc2`='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		//$return=sql_query($sql);
		//sql_free_result($return);
		
		// Applicant Request
		$sql="UPDATE `tbrctrequesta` SET `flags`='u', approved_by='Reject By System', 
			 date_acc='$last' WHERE `tgl_input` < '$first' AND `approved_by` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		$return=sql_query($sql);
		sql_free_result($return);
	}
	
	function compress_image($source, $quality){ 
		$info = getimagesize($source); 
		$split=explode(".", $source);
		$destination=str_replace("." . $split[count($split) - 1], "", $source);
		$destination.="_temp" . "." . $split[count($split) - 1]; 
		
		if ($info['mime'] == 'image/jpeg') 
			$image = @imagecreatefromjpeg($source); 
		elseif ($info['mime'] == 'image/gif') 
			$image = @imagecreatefromgif($source); 
		elseif ($info['mime'] == 'image/png') 
			$image = @imagecreatefrompng($source); 
					
		@imagejpeg($image, $destination, $quality); 
		@unlink($source);
		@rename($destination, $source);
	}
	
	function imgset($url, $style="", $param=""){
		if(!empty($style)) $styles="style=\"{$style}\""; else $styles="";
		if(!empty($param)) $scripts="{$param}"; else $scripts="";
		
		$output="<img src=\"{$url}\" align=\"top\" {$styles} {$scripts} />";
		
		echo $output;	
	}
	
	function spaceset($repeat){
		$output="";
		
		for($i=1; $i <= $repeat; $i++){
			$output.="&nbsp;";	
		}
		
		echo $output;
	}
	
	function convertTotime($int){
		list($ss, $ms)=explode(".", $int);
		
		$ms=intval($ms);
		
		if($ss >= 60){	
			$ii=floor($ss / 60);
			$ss=$ss % 60;
			if($ii >= 60){
				$hh=floor($ii / 60);
				$ii=$ii % 60;
			} else {
				$hh="00";
			}
			
			if(strlen($hh) == 1) $hh="0" . $hh;
			if(strlen($ii) == 1) $ii="0" . $ii;
		} else {
			$hh="00";
			$ii="00";
		}
		
		if(strlen($ss) == 1) $ss="0" . $ss;
	
		$time=$hh . ":";
		$time.=$ii . ":";
		$time.=$ss . ".";
		$time.=$ms;
		
		return $time;
	}
	
	function mysqlEx($query){
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		
		return $row;
	}
	
	function readMax($file="common/bin/maxdata.dat"){
		$data="";
		
		if(file_exists($file)){
			$fp=fopen($file, "r");
			$fr=fread($fp, filesize($file));
			fclose($fp);
			
			$datas=explode("-", decrypt($fr));
			$data=$datas[1];	
		}
		
		return $data;
	}
	
	function getFile($str){
		$file=$str;
		
		for($i=1; $i <= 5; $i++){
			if(!file_exists($file)):
				$file.="../" . $file;
			else:
				break;
			endif;
		}
		
		return $file;
	}
	
	function valSecurity(){		
		if($GLOBALS["arrmenuread"][$GLOBALS["fndmenu"]]!="c"){ header("location:" . $_SERVER["PHP_SELF"] . "?menu=tbemplistloga.php"); exit;}
		
		if(empty($GLOBALS["empid"])) $GLOBALS["empid"]=getMyCookies("empidcookies");		
				
		if(empty($GLOBALS["empid"])):
			echo "<script language='javascript'>
				  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
				  window.location='" . $_SERVER["PHP_SELF"] . "?menu=tbemplistloga.php';
				  </script>";
			exit;
		endif;
	}
	
	function feedURI($link){
		$DIRS=explode("/", $_SERVER["REQUEST_URI"]);
		if(count($DIRS) > 2) $parent=$DIRS[1] . "/"; else $parent="";
		
		$RESULT="http://" . $_SERVER['HTTP_HOST'] . "/" . $parent . $link;
		
		return $RESULT;
	}
	
	function MenuSelected(){
		$URI=$_SERVER['REQUEST_URI'];
		$params=substr(stristr($URI , "?"), 1, strlen($URI) - 1);
		$param=stristr($params, "&", true);
		$result=(empty($param))? $params: $param;
		$results=explode("=", $result);
		
		return strtolower($results[1]);
	}
	
	function setScript(){
		/*$output="
						
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI(
				 "common/style/jquery.min.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/jquery.jOrgChart.css"
				 ) . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/table.css") . "\" />	
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/style.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/style_text.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("POPUP/css/colorbox.css") . "\" />
				 
				 <script src=\"". feedURI("common/script/jquery-1.9.1.min.js") . "\" type=\"text/javascript\"></script>
				 <script src=\"". feedURI("common/script/jquery-migrate-1.1.1.min.js") . "\" type=\"text/javascript\"></script>
				 <script src=\"". feedURI("common/script/jquery-ui-1.8.16.custom.min.js") . "\" type=\"text/javascript\"></script>
				 <script src=\"". feedURI("common/script/jquery.fusioncharts.js") . "\" type=\"text/javascript\"></script> 
				 <script src=\"". feedURI("POPUP/js/jquery.colorbox.js")."\"></script>
				 <script src=\"". feedURI("common/script/ajax.js") . "\" type=\"text/javascript\"></script>
				 <script src=\"". feedURI("common/script/event_keypress.js") . "\" type=\"text/javascript\"></script>
				 <script src=\"". feedURI("common/script/script.js") . "\" type=\"text/javascript\"></script>
				 <script src=\"". feedURI("common/script/time_refresh_text.js") . "\" type=\"text/javascript\"></script>";*/
				 
		$output="
						
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI(
				 "common/style/jquery-ui.1.10.3.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/jquery.jOrgChart.css"
				 ) . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/jquery-ui-timepicker-addon.css") . "\" />	
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/table.css") . "\" />	
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/style.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/style_text.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("POPUP/css/colorbox.css") . "\" />
				 
				 
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-2.1.1.min.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-migrate-1.1.1.min.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-ui.1.10.3.min.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery.fusioncharts.js") . "\"></script> 
				 <script type=\"text/javascript\" src=\"". feedURI("POPUP/js/jquery.colorbox.js")."\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-ui-timepicker-addon.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-ui-sliderAccess.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-maskinput.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/ajax.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/event_keypress.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/script.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/time_refresh_text.js") . "\"></script>";

		return $output;
	}
	
	function encrypt($sData, $sKey='keico'){
		$sResult = '';
		for($i=0;$i<strlen($sData);$i++){
			$sChar    = substr($sData, $i, 1);
			$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
			$sChar    = chr(ord($sChar) + ord($sKeyChar));
			$sResult .= $sChar;
		}
		return encode_base64($sResult);
	}
	
	function decrypt($sData, $sKey='keico'){
		$sResult = '';
		$sData   = decode_base64($sData);
		for($i=0;$i<strlen($sData);$i++){
			$sChar    = substr($sData, $i, 1);
			$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
			$sChar    = chr(ord($sChar) - ord($sKeyChar));
			$sResult .= $sChar;
		}
		return $sResult;
	}
	
	function refresh_cookies(){
		include "function_file/function_cookies.php";
		
		$username=getMyCookies("keico_username");
		
		setMyCookies("keico_empid", getMyCookies("keico_empid"));
		setMyCookies("keico_username", $username);
		setMyCookies("keico_userid", getMyCookies("keico_userid"));
		setMyCookies("keico_name", getMyCookies("keico_name"));
		setMyCookies("keico_password", getMyCookies("keico_password"));
		setMyCookies("sesi_".getMyCookies("keico_username"), getMyCookies("sesi_".$username));
		setMyCookies("lastlogin", getMyCookies("lastlogin"));
		setMyCookies("companyselect_".$username, getMyCookies("companyselect_".$username));	
		setMyCookies("companyselect_everyone", getMyCookies("companyselect_everyone"));
		setMyCookies("companyselect_guest", getMyCookies("companyselect_guest"));
	}
	
	function getBrowser(){
		$u_agent = $_SERVER['HTTP_USER_AGENT'];
		$bname = 'Unknown';
		$platform = 'Unknown';
		$version= "";
	
		//First get the platform?
		if (preg_match('/linux/i', $u_agent)) {
			$platform = 'linux';
		}
		elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
			$platform = 'mac';
		}
		elseif (preg_match('/windows|win32/i', $u_agent)) {
			$platform = 'windows';
		}
	   
		// Next get the name of the useragent yes seperately and for good reason
		if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent))
		{
			$bname = 'Internet Explorer';
			$ub = "MSIE";
		}
		elseif(preg_match('/Firefox/i',$u_agent))
		{
			$bname = 'Mozilla Firefox';
			$ub = "Firefox";
		}
		elseif(preg_match('/Chrome/i',$u_agent))
		{
			$bname = 'Google Chrome';
			$ub = "Chrome";
		}
		elseif(preg_match('/Safari/i',$u_agent))
		{
			$bname = 'Apple Safari';
			$ub = "Safari";
		}
		elseif(preg_match('/Opera/i',$u_agent))
		{
			$bname = 'Opera';
			$ub = "Opera";
		}
		elseif(preg_match('/Netscape/i',$u_agent))
		{
			$bname = 'Netscape';
			$ub = "Netscape";
		}
	   
		// finally get the correct version number
		$known = array('Version', $ub, 'other');
		$pattern = '#(?<browser>' . join('|', $known) .
		')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
		if (!preg_match_all($pattern, $u_agent, $matches)) {
			// we have no matching number just continue
		}
	   
		// see how many we have
		$i = count($matches['browser']);
		if ($i != 1) {
			//we will have two since we are not using 'other' argument yet
			//see if version is before or after the name
			if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
				$version= $matches['version'][0];
			}
			else {
				$version= $matches['version'][1];
			}
		}
		else {
			$version= $matches['version'][0];
		}
	   
		// check if we have a number
		if ($version==null || $version=="") {$version="?";}
	   
		return array(
			'userAgent' => $u_agent,
			'name'      => $bname,
			'version'   => $version,
			'platform'  => $platform,
			'pattern'    => $pattern
		);
	} 
	
	function encode_base64($sData){
		$sBase64 = base64_encode($sData);
		return strtr($sBase64, '+/', '-_');
	}
	
	function decode_base64($sData){
		$sBase64 = strtr($sData, '-_', '+/');
		return base64_decode($sBase64);
	}
	
	rejectBySystem();