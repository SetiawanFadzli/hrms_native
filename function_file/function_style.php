<?php
	class styleCSS{
		public $colordefault;
		public $colorfocus;
		public $bgdefault;
		public $bgfocus;
		public $border;
		public $bordertop;
		public $borderbottom;
		public $borderleft;
		public $borderright;
		public $bordersize;
		public $bordercolor;
		public $bordertype;
		public $readonly;
		
		function __construct($a, $b, $c, $d, $e, $f, $g, $h, $i, $j, $k, $l){
			$this->colordefault=$colordefault;
			$this->colorfocus=$colorfocus;
			$this->bgdefault=$bgfocus;
			$this->border=$border;
			$this->readonly=$readonly;
		}
		
		function ColorDefault($colordefault){
			$this->colordefault=$colordefault;
		}
		
		function ColorFocus($colorfocus){
			$this->colorfocus=$colorfocus;
		}
		
		function BGDefault($bgdefault){
			$this->bgdefault=$bgdefault;
		}
		
		function BGFocus($bgfocus){
			$this->bgfocus=$bgfocus;
		}
		
		function Border(){
			$this->border=$border;
		}
		
		function Readonly($readonly){
			$this->readonly=$readonly;
		}
		
		function styleTxt(){
			$a=$this->$colordefault;
			$b=$this->$colorfocus;
			$c=$this->$bgdefault;
			$d=$this->$bgfocus;
			$e=$this->$border;
			$f=$this->$readonly;
		}
	}
?>