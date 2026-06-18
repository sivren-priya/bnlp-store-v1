<?php
/**
	contact history shows all calls and emails of a contact
	It extends the Form Utility Class composite_viewer
*/
class composite_viewer extends Controller
{
	function __construct()
	{
		parent::Controller();
		
		$this->class_name = get_class($this);
	}
	
	function view($pkv)
	{
		$p = $this->primary_module;
		
		$s = $this->secondary_module;
		
		$pc = $this->load->controller($p);
		$a = $pc->unit_table($pkv);
		
		/*
			Load other modules according to rules
		*/
		$sc = array();
		$rules = array();
		$so = array();
		foreach($s as $m => $f)
		{
			$params = array();
			$sc[] =$t =  $this->load->controller($m);
				
			$f2 = $t->get_field_from_alias($f);
			
			$c = "$f2='$pkv'";
			//Push the filter clause in the global where array of the object
			$t->dmlobject['where'][] = $c;
			$params['key'] = $pkv;
			$params['controller'] = $this->class_name;
			$params['section'] = $m;
			$so[$m] = $t->mini_view($params);
		}
		ob_start();
		echo "<h3>".GetSessionMessage()."</h3>";
		echo "<table class=\"multi_set\"><tr>";
		echo "<td style=\"width:35%;\">$a</td>";
		echo "<td>";
		
		echo "<table>";
		foreach($so as $m => $o)
		{
			echo "<tr><td><h1>$m Entries <a href=\"$m/add?pull_field={$s[$m]}&pull_value=$pkv\" class=\"button\">Create New</a></h1>";
			echo "<div id=\"mini-$m\" class=\"mini_box\">$o</div>"."</td></tr>";
		}
		echo "</table>";
		
		echo "</td>";
		echo "</tr></table>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$title = 'Contact History';
		
		$data = array('title' => $title , 'content' => $content);
		$this->load->view('basic' , $data);
		
	}
	
	function update_section()
	{
		$params = $_GET;
		
		$s = $this->secondary_module;
		
		$pkv = $params['key'];
		$section =$params['section'];
		
		/*
			Load other modules according to rules
		*/
		
		$f = $s[$section];
		$t = $this->load->controller($section);
		$f2 = $t->get_field_from_alias($f);
		
		$c = "$f2='$pkv'";
		//Push the filter clause in the global where array of the object
		$t->dmlobject['where'][] = $c;
		echo $t->mini_view($params);
	}
}