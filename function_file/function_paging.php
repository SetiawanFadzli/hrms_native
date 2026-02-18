<?php
	/*
	=================================================================================================================================
	Created By Secret107; GwPunya Corporation; Author By Rahim Pulungan, Arfiansyah Pulungan
	Copyright © GwPunya, 2011 All Right Reserved
	About Author : The Real Green Hacker
	Description  : Paging Page Class
	License      : Free
	Type         : PHP 5 Source Code
	=================================================================================================================================
	*/
	
	class PagingPage107{
		public $BGLink;
		public $CLRLink;
		public $BRDRLink;
		public $CountPage;
		public $MaxPage;
		public $MaxLink;
		public $Page;
		public $MyLink;
		
		function __construct($CountPage, $MaxPage, $Page){
			$this->CountPage=$CountPage;
			$this->MaxPage=$MaxPage;
			$this->Page=$Page;
		}
		
		function BGPageLink($BGLink){
			$this->BGLink=$BGLink;
		}
		
		function CLRPageLink($CLRLink){
			$this->CLRLink=$CLRLink;
		}
		
		function BRDRPageLink($BRDRLink){
			$this->BRDRLink=$BRDRLink;
		}
		
		function countPage($CountPage){
			$this->CountPage=$CountPage;
		}
		
		function maxPage($MaxPage){
			$this->MaxPage=$MaxPage;
		}
		
		function PageSelect($Page){
			$this->Page=$Page;
		}
		
		function MaxPageLink($MaxLink){
			$this->MaxLink=$MaxLink;
		}
		
		function setLink($MyLink){
			$this->MyLink=$MyLink;
		}
		
		function PrintLinkPage(){
			$page=intval($this->Page);
			$page=($page==0)?1:$page;
			$maxpage=intval($this->MaxPage);
			$maxpage=($maxpage==0)?1:$maxpage;
			$MaxLink=intval($this->MaxLink);
			$maxlink=($maxlink==0)?9:$maxlink;
			$mylink=$this->MyLink;
			$mylink=(!empty($mylink))?$mylink="&action=".$mylink:"";
			$limitselect=intval($_REQUEST["limits"]);
			if(empty($limitselect)) $limitselect=15;
			$limits=(!empty($limitselect))?$limits="&limits=".$limitselect:"";
			$count=intval($this->CountPage);
			$bg=$this->BGLink;
			$border=$this->BRDRLink;
			$color=$this->CLRLink;
			
			if(empty($bg)) $bg="#F9F9F9";
			if(empty($color)) $color="#F00";
			if(empty($border)) $border="#CCCCCC";
			if($page > $maxpage) $page=$maxpage;
			
			$lstopt="";
			
			for($i=0; $i <= 10; $i++){
				if($i==0) $lstlimit=1; else $lstlimit=$i * 5;
				if($limitselect == $lstlimit) $ya=" selected"; else $ya="";
				$lstopt.="<option value=\"{$lstlimit}\"{$ya}>{$lstlimit}</option>";	
			}
			
			$value="<div style=\"color:#CCCCCC; line-height:20px; font-family: 'Times New Roman', Times, serif;\"><span style='color:#000; font-weight:bold; font-size: 11px;'>";
			$value.="<div style='float:left; width:85px; line-height: 25px; padding-top: 5px;'>List Count</div><div style='float:left; line-height: 25px; width:9px; text-align:center; padding-top: 5px;'>:</div>";
			$value.="<div style='float:left; padding-top: 3px;'><select name=\"limits\" id=\"limits\" style=\"height: 23px; line-height: 23px; width: 55px;\" onchange=\"window.location='{$_SERVER[PHP_SELF]}?menu={$GLOBALS["menu"]}&page={$prev}{$mylink}&limits='+this.value\">".$lstopt."</select></div>";
			$value.="<div style='clear:both'></div>";
			$value.="<div style='float:left; width:85px; line-height: 25px;'>Page</div><div style='float:left; width:9px; text-align:center; line-height: 25px;'>:</div>";
			$value.="<div style='float:left; line-height: 25px;'>".$page." Of ".$maxpage."</div>";
			$value.="<div style='clear:both'></div>";
			$value.="<div style='float:left; width:85px;'>Total Records</div><div style='float:left; width:9px; text-align:center;'>:</div>";
			$value.="<div style='float:left;'>".$count."</div>";
			$value.="<div style='clear:both'></div></span>";
			
			if(!function_exists(setPage)){
				function setPage($maxpage, $page, $maxlink, $bg, $color, $border, $mylink, $lnklimit){
			
					$action=(!empty($_GET["action"]))?"&action=".$_GET["action"]:"";
					
					$value.="<ul style='text-align:left; font-size: 11px; list-style-type:none; padding:0; margin:0; margin-top:5px; height:25px;'>";
					$style="float:left; border:1px solid $border; border-right:0; text-align:center";
					
					if($page > 1){
						$prev=$page - 1;
						$value.="<li style='padding:0 8px 0 8px; $style; background:$bg;'><a href='$_SERVER[PHP_SELF]?menu={$GLOBALS["menu"]}&page=".$prev.$mylink.$lnklimit.$action."' ";
						$value.="style='display:block;text-decoration:none; color:$color; font-weight:bold;'><< Prev </a></li>";
					}else{
						$value.="<li style='padding:0 8px 0 8px; $style'><span> << Prev </span></li>";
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
							$value.="<li style='padding:0 8px 0 8px; $style; background:$bg;'><a href='$_SERVER[PHP_SELF]?menu={$GLOBALS["menu"]}&page=".$i.$mylink.$lnklimit.$action."' ";
							$value.="style='display:block;text-decoration:none; color:$color; font-weight:bold;'>&nbsp;$i&nbsp;</a></li>";
						}else{
							$value.="<li style='padding:0 8px 0 8px; $style'><span>&nbsp;$i&nbsp;</span></li>";
						}
					}
					
					if($page < $maxpage){
						$next=$page + 1;
						$value.="<li style='padding:0 8px 0 8px; $style; border-right:1px solid $border; background:$bg;'>";
						$value.="<a href='$_SERVER[PHP_SELF]?menu={$GLOBALS["menu"]}&page=".$next.$mylink.$lnklimit.$action."' style='display:block;text-decoration:none; color:$color; ";
						$value.="font-weight:bold;'> Next >></a></li>";
					}else{
						$value.="<li style='padding:0 8px 0 8px; $style; border-right:1px solid $border;'><span> Next >></span></li>";
					}
					
					$value.="</ul>";
					
					return $value;
				}
			}
			
			$value.=setPage($maxpage, $page, $maxlink, $bg, $color, $border, $mylink, $limits);
			$value.="</div>";
			
			print $value;
		}		
		
		function __destruct(){
			foreach ($this as $key => $value) {
				unset($this->$key);
			} 
		}
	}