<?php
	class listview{
		var $myquery;
		var $myquery2;
		var $mysort;
		var $mode=0;
		var $line=1;
		var $key;
		var $keyappr;
		var $valueappr;
		var $form;
		var $caption;
		var $limit=25;
		var $action;
		var $secondaction;
		var $hidden;
		var $header;
		var $button_add=false;
		var $button_edit=false;
		var $button_delete=false;
		var $button_approve=false;
		var $button_reject=false;
		var $button_publish=false;
		var $button_view=false;
		var $convert_excell=false;
		var $convert_word=false;
		var $convert_pdf=false;
		var $keyupload;
		var $modeupload;
		var $db;
		var $table;
		var $keyid;
		
		
		
		function __construct(){
			
		}
		// echo "masuk sini"; 
		
		function actionlist($add=false, $edit=false, $delete=false, $approve=false, $reject=false, $publish=false){
			$this->button_add=$add;//
			$this->button_edit=$edit;
			$this->button_delete=$delete;
			$this->button_approve=$approve;
			$this->button_reject=$reject;
			$this->button_publish=$publish;
		}
		
		function convertlist($pdf=false, $excell=false, $word=false){
			$this->convert_pdf=$pdf;
			$this->convert_excell=$excell;
			$this->convert_word=$word;
		}
		
		function formname($name){
			// echo "Masuk";
			$this->form=$name;
		}
		
		function captionlist($str){
			$this->caption=$str;
		}
		
		function query($sql, $sql2=""){
			$this->myquery=$sql;
			// echo "masuk";
			
			if(!empty($sql2))
				$this->myquery2=$sql2;
		}
		
		function headerlist($caption){
			$caption=str_replace(array("&amp;", "&"), array("__", "__"), $caption);
			
			$this->header=$caption;
		}
		
		function hiddenlist($str){
			$this->hidden=$str;	
		}
		
		function keylist($str){
			// echo "Masuk";
			$this->key=$str;
		}
		
		function keyupload($str,$db,$table,$keyid){
			$this->keyupload=$str;
			$this->modeupload=1;
			$this->db=$db;
			$this->table=$table;
			$this->keyid=$keyid;
		}
		
		function keyapproval($str, $value){
			$this->keyappr=$str;
			$this->valueappr=$value;
		}
		
		function modelist($mode=0,$line=1){
			// echo "masuk";
			$this->mode=$mode;
			$this->line=$line;
		}
		
		function modeview($modeview){
			$this->modeview=$modeview;
		}
		
		function newtab($newtab=0){
			$this->modeview=$newtab;
		}

		function limitlist($limit=25){
			if($_REQUEST["limits"]):
				$this->limit=$_REQUEST["limits"];
			else:
				if($limit==0) $limit=25;
				$this->limit=$limit;
			endif;
		}
		
		function sortlist($fields,$fields2=""){
			// echo "masuk";
			$this->mysort=$fields;
			if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
				if($fields2<>""){
					$this->mysort=$fields2;
				}
			}
		}
		
		function geturi(){	
			$myurls=explode("/", $_SERVER["REQUEST_URI"]);
			$URI=$myurls[count($myurls) - 1];			
			$parentpage=stristr($URI , "?", true);
			$find=stristr($URI , "?");
			if(!empty($find)){
				$params=substr($find, 1, strlen($URI) - 1);
				$param=explode("&", str_replace("&amp;", "&", $params));
				
				for($i=0; $i < count($param); $i++){
					$values=explode("=", $param[$i], 2);	
					$arrParam[strtolower($values[0])]=strtolower($values[1]);
				}
				
				$menu=$arrParam["menu"];
			}
			
			$uris=explode("?", $myurls[count($myurls) - 1]);
			$params=array("parentpage" => $parentpage, "childpage" => $menu);
			
			return $params;
		}

		
		function print_list(){
			$this->limitlist();
			$params=$this->geturi();
			$uri=$params["parentpage"];
			$menu=$params["childpage"];
			$action="";
			// echo "masuk";
			if(trim($this->mysort)) 
				$this->mysort=" ORDER BY " . $this->mysort;
			else 
				$this->mysort=" ORDER BY 1 DESC";
			
			$query=$this->myquery . $this->mysort;
			
			if(!empty($this->myquery2))
				$query2=$this->myquery2 . $this->mysort;
				
			
			$mysql=sql_query($query, $query2);			
			$numfields=sql_num_fields($mysql);
			// echo "174=>".$numfields."<br/>";
			$numrows=sql_num_rows($mysql);
			$rr=0;
			$captions=explode(",", $this->caption);	
			$page=intval($_REQUEST["page"]);
			$page=($page==0)?1:$page;
			$maxpage=ceil($numrows / $this->limit);	
			if($maxpage < 0) $maxpage=1;
			$maxlink=9;	
			$lstopt="";			
			$limitselect=$this->limit;
			// ECHO "184 =>".$limitselect."<br/>";
			$limits=(!empty($limitselect))?$limits="&limits=".$limitselect:"";
			
			// echo "187 =>".$limits."<br/>";
			$bg="#F9F9F9";
			$color="#F00";
			$border="#CCCCCC";
			$hiddens=explode(",", $this->hidden);
			
			$approval=explode(",", $this->valueappr);
			foreach($approval as $value):
				$approvals[]=strtolower(trim($value));
			endforeach;
			
			$numhidden=0;
			
			if(!empty($this->action)){
				$action="&action={$this->action}";
				$type_button="type=\"button\" onClick=\"{$this->form}.action='{$uri}?menu={$menu}{$action}'; {$this->form}.submit();\" ";
			}else{
				$type_button="type=\"submit\"";
			}		
			
			if(!empty($this->header))
				$header="&header=" . $this->header;
			
			if($_GET["download"] == "excel"):		
				// echo $query;
				// exit;
				$output=$this->processExport($captions, $mysql, $numfields, $numrows, $page);
			else:
				$output.="
						<table width=\"1000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"margin-top:20px;\">\n
						  <tr>\n
							<td>\n
							  <div id=\"listluar\">\n";
				
				if($this->mode != 2):			
					$header="<table width=\"100%\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\">\n
									<tr>\n
										<td width=\"5\" align=\"center\"></td>\n
										<td width=\"25\" align=\"center\"></td>\n
										<td width=\"25\" align=\"center\"></td>\n
										<td align=\"right\" style=\"color: #FFF; font-weight: bold;\">Find  &nbsp;";
										if($this->line != 1){
											$vfind=$_POST? $_POST["tfind"]: getMyCookies("tfindcookies");
											
											$header.="<input type=\"text\" name=\"tfind2\" class=\"text\" value=\"{$vfind}\" />\n 
											<input {$type_button} name=\"go2\" class=\"go\" value=\"Go\" />\n
										</td>\n
									</tr>\n
								</table>\n";
										}else{
										$vfind=$_POST? $_POST["tfind"]: getMyCookies("tfindcookies");
										if($this->secondaction == 1) $tfind="tfind2"; else $tfind="tfind";
										$header.="<input type=\"text\" name=\"{$tfind}\" class=\"text\" value=\"{$vfind}\" />\n 
											<input {$type_button} name=\"go\" class=\"go\" value=\"Go\" />\n
										</td>\n
									</tr>\n
								</table>\n";
										}
					
					$output.="
								<table width=\"100%\" border=\"0\"  cellpadding=\"1\" cellspacing=\"0\">\n
								  <tr>\n
									<td>\n 
									  <div class=\"listheader\">\n
										{$header}
									  </div>\n
									</td>\n
								  </tr>\n
								</table>\n";
				endif;
								
				$output.="
								<table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" border=\"0\">\n
								  <tr>\n";
								  
				if($this->button_edit && $this->mode == 0):
					if(($this->button_delete || $this->button_approve || $this->button_reject || $this->button_publish)):
						$rr=2;
					else:
						$rr=1;
					endif;
				else:
					if(($this->button_delete || $this->button_approve || $this->button_reject || $this->button_publish) && $this->mode == 0):
						$rr=1;
					endif;
				endif;
				
				if(($this->button_edit || $this->button_delete || $this->button_approve || $this->button_reject || $this->button_publish) && $this->mode == 0)
					$output.="<td class=\"fieldlisth\" colspan=\"{$rr}\" width=\"100\"><div style=\"width: 100px;\">ACTION</div></td>";
				
						if($this->modeupload == 1):
							$output.="<td class=\"fieldlisth\" colspan=\"{$rr}\" width=\"100\"><div style=\"width: 100px;\">DOCUMENT</div></td>";
							$rr=2;
						endif;	
								  
				for($i=0; $i < $numfields; $i++):
					if($hiddens[$i] != "1"):
						$fieldname=sql_field_name($mysql, $i);
						$captions[$i]=(trim($captions[$i])=="")?"&nbsp;":strtoupper($captions[$i]);
						$output.="
									<td class=\"fieldname\" onMouseOver=\"this.style.cursor='pointer'\" onClick=\"window.location='{$uri}?menu={$menu}&order={$fieldname}&limits={$this->limit}';\" nowrap>". $captions[$i] ."</td>\n";
					else:
						$numhidden++;
					endif;
				endfor;
				
				$output.="
								  </tr>\n";
								  
				$n=0;
				$position=($page * $this->limit) - $this->limit + 1;
				if($position < 0) $position=1;
					
				if($this->limit == -1) $show=1;
				
				while($row=sql_fetch_array($mysql)):			
					$inccolor+=1; 
					
					if (($inccolor >= $position) && ($inccolor < ($position + $this->limit)) || $show == 1):	
						$n++;		
						$link_param="";
						$link_param_upload="";	
						
						if(is_array($this->key)):
							foreach($this->key as $key => $value):
								$link_param.="&" . $key . "=" . $row[$value];
							endforeach;
						else:
							$link_param="&id=" . $row[$this->key];
						endif;
						
						if($this->keyupload<>""){
							if(!is_array($this->key)){
								$count_document[$row[$this->key]]=0;
								$link_param_upload=array();
								$s="select * from `".$this->db."`.`".$this->table."` where `".$this->keyid."`='".$row[$this->key]."'";
								$q=sql_query($s);
								
								while($d=sql_fetch_array($q)){
									$count_document[$row[$this->key]]++;
									$link_type_upload[$count_document[$row[$this->key]]]=$d[$this->keyupload];
									$link_name_upload[$count_document[$row[$this->key]]]=$d["FILE_NAME"];
								}
							}
						}
						
						if($this->secondaction == 1) $secondaction="selected2"; else $secondaction="selected";
							
						if($this->mode == 1)
							$script=" onClick=\"window.location='{$uri}?menu={$menu}&action={$secondaction}{$link_param}';\" onmouseover=\"this.style.cursor='pointer';\"";
						
						$output.="
									  <tr{$script}>\n";
						
						if(($this->button_delete || $this->button_approve || $this->button_reject || $this->button_publish) && $this->mode==0):
							if(!$this->button_edit) $width="100"; else $width="50";
							$output.="
										<td class=\"fieldlist\" width=\"{$width}\" />\n
										  <div style=\"text-align: center; width: {$width}px;\" />\n";
										  
							if(!empty($this->keyappr)):
								if(in_array(strtolower($row[$this->keyappr]), $approvals))
									$output.="
											<input type=\"checkbox\" name=\"chk{$n}\" id=\"chk{$n}\" disabled />\n";
								else
									$output.="
											<input type=\"checkbox\" name=\"chk{$n}\" id=\"chk{$n}\" />\n";
							else:
								$output.="
											<input type=\"checkbox\" name=\"chk{$n}\" id=\"chk{$n}\" />\n";						
							endif;				
											
							$output.="
										  </div>\n
										</td>\n";
						endif;
						
						if($this->button_edit && $this->mode==0):
							if($this->newtab==1){
								$newtab="_blank";
							}else{
								$newtab="";
							}
							if($this->modeview<>1):
								if(!$this->button_delete) $width="50"; else $width="50";
								$output.="
											<td class=\"fieldlist\" width=\"{$width}\">\n
											  <div style=\"text-align: center; width: {$width}px;\">\n
												<img src=\"image/edit.gif\" width=\"18\" height=\"18\" align=\"center\" onClick=\"window.location='{$uri}?menu={$menu}&action=edit{$link_param}';\" onMouseOver=\"this.style.cursor='pointer'\" />\n
											  </div>\n
											</td>\n";							
							else:
								$output.="

											<td class=\"fieldlist\" width=\"{$width}\">\n
											  <div style=\"text-align: center; width: {$width}px;\">\n
												<img src=\"image/edit.gif\" width=\"18\" height=\"18\" align=\"center\" onClick=\"window.location='{$uri}?menu={$menu}&action=edit{$link_param}';\" onMouseOver=\"this.style.cursor='pointer'\" />\n

											  
											";
							endif;
						endif;
						
						if($this->modeview==1):
							$output.="
										
										  
											<img src=\"image/view.gif\" width=\"18\" height=\"18\" align=\"center\" onClick=\"window.location='{$uri}?menu={$menu}&action=view{$link_param}';\" onMouseOver=\"this.style.cursor='pointer'\" />\n
											</div>\n
										</td>\n";
						endif;
						
						if($this->modeupload == 1):
							$output.="<td class=\"fieldlist\" width=\"{$width}\">\n<div style=\"text-align: center; width: {$width}px;\">";
									$arr_doc=array("docx","doc");
									for($a=1;$a<=$count_document[$row[$this->key]];$a++){
										$ex_link_param_upload=explode("/",strtolower($link_type_upload[$a]));
										$extention=$ex_link_param_upload[1];
										if(array_search($extention,$arr_doc)==1){
											$upload_image="docx.jpg";
										}elseif($extention=="pdf"){
											$upload_image="pdf.jpg";
										}else{
											$upload_image="document.ico";
										}
									$output.="
											<img src=\"image/{$upload_image}\" width=\"18\" height=\"18\" align=\"center\" onClick=\"window.location='{$link_name_upload[$a]}';\" onMouseOver=\"this.style.cursor='pointer'\" />\n
										  ";
									}									
							$output.="</div></td>\n";
						endif;	
								  
						for($i=0; $i < $numfields; $i++):						
							if($hiddens[$i] != "1"):
								$fieldname=sql_field_name($mysql, $i);
								$fieldtype=sql_field_type($mysql, $i);
								
								if(strstr($row[$fieldname], ",")){
									if(strstr($row[$fieldname], ", ")){
										$value=$row[$fieldname];
									} else {
										list($id, $value)=explode(",", $row[$fieldname]);
									}
								} else {
									$value=$row[$fieldname];
								}
								
								if($fieldtype == "date") $value=date("d M Y", strtotime($value));
								if(strlen($value) > 50) $value=substr($value, 0, 50) . "...";	
								if(preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $value)) $value=date("d M Y", strtotime($value));					
								if(trim($value) == "") $value="&nbsp;";
								$output.="<td class=\"fieldvalue\" nowrap><input type=\"hidden\" name=\"{$fieldname}{$n}\" id=\"{$fieldname}{$n}\" value=\"{$row[$fieldname]}\" />" . $value . "</td>\n";
							endif;
						endfor;
						$output.="</tr>\n";
					endif;
				endwhile;
				
				
				if(($this->button_delete || $this->button_approve || $this->button_reject || $this->button_publish) && $this->mode==0):					
					$checkbutton="<div style=\"margin-bottom: 8px; margin-left: 6px;\">
								  <table width=\"300\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\">\n
									<tr>\n
										<td align=\"left\" valign=\"bottom\" onClick=\"checkall();\" onmouseover=\"this.style.cursor='pointer';\">
											<img src=\"image/check.jpg\" width=\"14\" height=\"14\" align=\"absbottom\" title=\"Check All\" />\n
											<span style=\"color: #000;\">Check All</span>\n
										</td>\n
										<td width=\"5\" align=\"center\">&nbsp;</td>\n
										<td align=\"left\" valign=\"bottom\" onClick=\"uncheckall();\" onmouseover=\"this.style.cursor='pointer';\">\n
											<img src=\"image/uncheck.gif\" width=\"14\" height=\"14\" align=\"absbottom\" title=\"Uncheck All\" />\n
											<span style=\"color: #000;\">Uncheck All</span>\n
										</td>\n
										<td align=\"left\" valign=\"bottom\" onClick=\"window.location='{$uri}?menu={$menu}&download=excel&page={$page}{$limits}';\" onmouseover=\"this.style.cursor='pointer';\">\n
											<img src=\"image/excel.gif\" width=\"14\" height=\"14\" align=\"absbottom\" title=\"Uncheck All\" />\n
											<span style=\"color: #000;\">Export List</span>\n
										</td>\n
									</tr>\n
								  </table>\n
								 </div>\n";	
					
					$margintop="margin-top: 6px; ";	
				elseif($this->mode==0):				
					$checkbutton="<div style=\"margin-bottom: 8px; margin-left: 6px;\">
								  <table width=\"300\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\">\n
									<tr>\n
										<td align=\"left\" valign=\"bottom\" onClick=\"window.location='{$uri}?menu={$menu}&download=excel';\" onmouseover=\"this.style.cursor='pointer';\">\n
											<img src=\"image/excel.gif\" width=\"14\" height=\"14\" align=\"absbottom\" title=\"Uncheck All\" />\n
											<span style=\"color: #000;\">Export List</span>\n
										</td>\n
									</tr>\n
								  </table>\n
								 </div>\n";	
								 
					$margintop="margin-top: 16px; ";	
				else:
					$margintop="margin-top: 16px; ";	
				endif;
				$output.="
								  <tr>\n
								   <td colspan=\"". (($numfields + $rr) - $numhidden) ."\">\n
									 <div class=\"listbawah\">\n								   
									   <div style=\"float: left; {$margintop} margin-left: 10px; width: 54%;\">\n
									   {$checkbutton}";
									  
				if($this->button_add && $this->mode==0)
					$output.="
										 <input type=\"button\" name=\"add\" value=\"Add\" class=\"button_add\" onClick=\"window.location='{$uri}?menu={$menu}&action=add';\" />\n";
				
				if($this->button_delete)
					$output.="
										 <input type=\"button\" name=\"delete\" value=\"Delete\" class=\"button_delete\" onClick=\"cekSelected('delete');\" />\n";
				
				if($this->button_approve)
					$output.="
										 <input type=\"button\" name=\"approve\" value=\"Approve\" class=\"button_other\" onClick=\"cekSelected('approve');\" />\n";
				
				if($this->button_reject)
					$output.="
										 <input type=\"button\" name=\"reject\" value=\"Reject\" class=\"button_other\" onClick=\"cekSelected('reject');\" />\n";
				
				if($this->button_publish)
					$output.="
										 <input type=\"button\" name=\"publish\" value=\"Publish\" class=\"button_other\" onClick=\"cekSelected('publish');\" />\n";
								
				for($i=0; $i <= 10; $i++){
					if($i==0) $lstlimit=1; else $lstlimit=$i * 5;
					if($limitselect == $lstlimit) $ya=" selected"; else $ya="";
					$lstopt.="<option value=\"{$lstlimit}\"{$ya}>{$lstlimit}</option>\n";	
					if($i == 10){
						if($limitselect == -1) $ya=" selected"; else $ya="";
						$lstopt.="<option value=\"-1\"{$ya}>All</option>\n";	
					}	
				}
				
				if(!empty($this->action)){
					$action="&action={$this->action}";
					$type_select="onChange=\"{$this->form}.action='{$uri}?menu={$menu}{$action}'; {$this->form}.submit();\" ";
				}else{
					$type_select="onchange=\"window.location='{$uri}?menu={$menu}{$action}&page=1&limits=' + this.value ;\"";
				}
				
				$action=(!empty($_GET["action"]))?"&action=".$_GET["action"]:"";
				$output.="\n
										 </div>\n
										 <div style=\"float: left;  margin-top: 5px; margin-bottom: 5px; width: 44%;\">\n
										 <div style=\"color:#CCCCCC; line-height:20px; font-family: 'Times New Roman', Times, serif;\">\n
										   <span style='color:#000; font-weight:bold; font-size: 11px;'>\n
										   <div style=\"float:right; padding-top: 3px;\">\n
										   <select name=\"limits\" id=\"limits\" style=\"height: 20px; width: 55px; margin: 0;\" {$type_select}>\n".$lstopt."</select>\n
										   </div>\n
										   <div style='float:right; width:9px; text-align:center;'>:</div>\n
										   <div style='float:right; width:75px;'>Display</div>\n						   
										   <div style='float:right; width:75px;'>&nbsp;</div>\n
										   <div style='float:right;'>".$numrows."</div>\n		
										   <div style='float:right; width:9px; text-align:center;'>:</div>\n	
										   <div style='float:right; width:75px;'>Total Records</div>\n
										   <div style='clear:both'></div>\n
										   </span>\n
										 </div>\n";
						
				$output.=$this->print_paging($maxpage, $page, $maxlink, $uri, $menu, $this->limit);
				
				$output.="
									   </div>\n
									   <div style=\"clear: both;\"></div>
									 </div>\n
								   </td>\n
								  </tr>\n
								</table>\n";
				
				$output.="\n
								<input name=\"num\" id=\"num\" type=\"hidden\" value=\"{$n}\">\n
							  </div>\n
							</td>\n
						  </tr>\n
						</table>\n";
			endif;
					
			echo $output;
		}
		
		function print_paging($maxpage, $page, $maxlink, $parentpage, $childpage, $lnklimit){		
			$bg="#F9F9F9";
			$color="#F00";
			$border="#CCCCCC";
			
			$value.="<div style=\"float: right;\"><ul style='text-align:left; font-size: 11px; list-style-type:none; padding:0; margin:0; margin-top:10px; height:25px;'>";
			$style="float:left; border:1px solid $border; border-right:0; text-align:center; color: #CCCCCC;";			
			
			if($page > 1){
				if(!empty($this->action)){
					$action="&action={$this->action}";
					$type_a="href=\"javascript:{$this->form}.action='{$parentpage}?menu={$childpage}&page=".$prev."&limits=".$this->limit.$action."'; {$this->form}.submit();\" ";
				}else{
					$type_a="href='{$parentpage}?menu={$childpage}&page=".$prev."&limits=".$this->limit.$action."'";
				}
				$prev=$page - 1;
				$value.="<li style='padding:3px 8px; $style; background:$bg;'><a {$type_a}";
				$value.="style='display:inline-block; text-decoration:none; color:$color; font-weight:bold;'> << </a></li>";
			}else{
				$value.="<li style='padding:3px 8px; $style'><span> << </span></li>";
			}
			
			$thismax=intval($maxlink);
			$thisrange=intval($thismax / 2);
			
			if ($page > $thisrange){
				if($maxpage > $thismax){
					if ($maxpage - ($page + $thisrange) <= 0){
						$paging=$maxpage - $thismax;
					}else{
						$paging=$page - $thisrange;
						$maxpage=$paging + ($thismax - 1);
					}
				}else{
					$paging=1;
				}
			}else{
				$paging=1;
				$maxpage=($maxpage > $thismax)?$thismax:$maxpage;
			}
						
			for ($i=$paging; $i <= $maxpage;$i++){
			
				if($i != $page){
					if(!empty($this->action)){
						$action="&action={$this->action}";
						$type_a="href=\"javascript:{$this->form}.action='{$parentpage}?menu={$childpage}&page=".$i."&limits=".$this->limit.$action."'; {$this->form}.submit();\" ";
					}else{
						$type_a="href='{$parentpage}?menu={$childpage}&page=".$i."&limits=".$this->limit.$action."'";
					}
					$value.="<li style='padding:3px 8px; $style; background:$bg;'><a {$type_a} ";
					$value.="style='display: block; text-decoration:none; color:$color; font-weight:bold;'>&nbsp;$i&nbsp;</a></li>";
				}else{
					$value.="<li style='padding:3px 8px; $style'><span>&nbsp;$i&nbsp;</span></li>";
				}
			}
			
			if($page < $maxpage){
				$next=$page;
				$next=$page + 1;
				if(!empty($this->action)){
						$action="&action={$this->action}";
						$type_a="href=\"javascript:{$this->form}.action='{$parentpage}?menu={$childpage}&page=".$next."&limits=".$this->limit.$action."'; {$this->form}.submit();\" ";
					}else{
						$type_a="href='{$parentpage}?menu={$childpage}&page=".$next."&limits=".$this->limit.$action."'";
					}
				
				$value.="<li style='padding:3px 8px; $style; border-right:1px solid $border; background:$bg;'>";
				$value.="<a {$type_a} style='display: block; text-decoration:none; color:$color; ";
				$value.="font-weight:bold;'> >> </a></li>";
			}else{
				$value.="<li style='padding:3px 8px; $style; border-right:1px solid $border;'><span> >> </span></li>";
			}
			
			$value.="</ul></div>";
			
			return $value;
		}
		
		function processExport($caption, $mysql, $numfields, $numrows, $page){
			$mt=microtime(true);
			
			header("Content-Type: application/xls");
			header("Content-Disposition: attachment; filename={$mt}.xls");
			header("Pragma: no-cache");
			header("Expires: 0");
			
			$bl="border-left: 1px solid #666;";
			$br="border-right: 1px solid #666;";
			$bt="border-top: 1px solid #666;";
			$bb="border-bottom: 1px solid #666;";
			$bg="background: #CCC;"; 
		
			$output="<table><tr>";
			
			for($i=0; $i < $numfields; $i++):
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>" . strtoupper($caption[$i]) . "</b></td>";
			endfor;
			
			$output.="</tr>";
			
			$inccolor=0;
			$position=($page * $this->limit) - $this->limit + 1;
			
			if($this->limit=="-1"){
				$this->limit=$numrows;
			}
			
			if($position <= 0) $position=1;
			while($r=sql_fetch_array($mysql)):
				$inccolor+=1; 
				
				if (($inccolor >= $position) && ($inccolor < ($position + $this->limit))):	
					$output.="<tr>";
					
					for($j=0; $j < $numfields; $j++):
						$fieldname=sql_field_name($mysql, $j);
						$fieldtype=sql_field_type($mysql, $j);
						
						switch(strtolower($fieldtype)):
							case "tinyint, int, double, long, float":
								$style=" style=\"mso-number-format:\#\,\#\#0; $bl $br $bb\"";
								break;
							case "date":
								$style=" style=\"mso-number-format:d\-mmmm\-yyyy;  $bl $br $bb\"";
								break;
							default:
								$style=" style=\"mso-number-format:\@; $bl $br $bb\"";
								break;
						endswitch;
						
						if(preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $value)) $style="style=\" mso-number-format:\dd\ \mmmm\ \yyyy; $bl $br $bb\"";	
						
						$output.="<td{$style}>" . $r[$fieldname] . " </td>";
					endfor;
					
					$output.="</tr>";
				endif;
			endwhile;
			
			$output.="</table>";
			
			return $output;
		}
		
		function setactions($action,$secondaction=0){
			// echo "masuk";
			$this->action=$action;
			$this->secondaction=$secondaction;
		}
	}	