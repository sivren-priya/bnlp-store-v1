<?php
/**
	@brief
	Method to generate top menu
*/
function generate_xml_menu($path)
{
	$ac = load_class('access');
	
	$file_name = md5( get_rbac_id().$path );
	$cache_dir = config_item('cache_dir');
	$cache_path = $cache_dir."/$file_name";
	
	if(file_exists($cache_path))
	{
		return file_get_contents($cache_path);
	}
	
	//First try direct .xml file
	$_path = $path.'.xml';
	
	if(file_exists($_path))
	{
		$xml = simplexml_load_file($_path) or die("Failed creating xml");
	}
	
	//Now try a .php file
	$_path = $path.'.php';
	
	if(file_exists($_path))
	{
		ob_start();
		include $_path;
		$xml = ob_get_clean();
		$xml = simplexml_load_string( $xml ) or die("Failed creating xml");
	}
	
	if(!is_object($xml))
	{
		echo "No file exists to create the menu. tried , $_path";
	}
	
	$menu = '';
	foreach($xml->li1 as $li1)
	{
		$a = $li1->attributes();
		$link = strval($a['link']);
		
		$li1_title = strlen($a['title']) ? $a['title'] : make_title( $link );
		if ($li1_title == 'Apply' || $li1_title == 'Online Application' ) {

		} else if( ! $ac->get_permission_from_link($link)  ) 
		{
			continue;
		}
		
		$li2_count = 0;
		$o ='';
		if(is_object($li1->ul2) and count($li1->ul2->li2))
		{
			$o .= "<ul class='navigation-2'>\n";
			
			foreach($li1->ul2->li2 as $li2)
			{
				$b = $li2->attributes();
				$title = strval($b['title']);
				$link = strval($b['link']);
				$addlink = strval($b['addlink']);
				$add_button = "";
				
				$title = strlen($title) ? $title : make_title($link);
				
				$raquo = count( $li2->ul3->li3 ) > 0 ? "<span>&raquo;</span>" : '';
				
				if(! $ac->get_permission_from_link($link) and strlen($link) )
				{
					continue;
				}
				
				if($addlink) $add_button = "<a href=\"".site_url($addlink)."\" class=\"menu_addbutton\">+</a>";
				$o .= "\t\t<li>$add_button<a href=\"".site_url($link)."\">$raquo" . translate( $title ) . "</a>";
				$li2_count++;
				
				if(is_object($li2->ul3) and count($li2->ul3->li3))
				{
					$o .= "<ul class='navigation-3'>\n";
					
					foreach($li2->ul3->li3 as $li3)
					{
						$e = $li3->attributes();
						$title = strval($e['title']);
						$link = strval($e['link']);
						$title = strlen($title) ? $title : make_title($link);
						
						if(! $ac->get_permission_from_link($link))
						{
							continue;
						}
						
						$o .= "\t\t<li><a href=\"".site_url($link)."\">" . translate($title) . "</a></li>";
					}
					
					$o .= "</ul>\n";
				}
				
				$o .= "</li>\n";
			}
			
			$o .= "</ul>\n";
		}
		
		$box_count = 0;
		if(is_object($li1->box) and count($li1->box->section))
		{
			$o .= "<div class='navigation-box'>";
			
			foreach($li1->box->section as $section)
			{
				$c = $section->attributes();
				
				$count = 0;
				$p = '';
				foreach($section->li2 as $li2)
				{
					$d = $li2->attributes();
					$title = strval($d['title']);
					$link = strval($d['link']);
					
					$title = strlen($title) ? $title : make_title($link);
					
					if(! $ac->get_permission_from_link($link) )
					{
						continue;
					}
					
					$p .= "<li><a href=\"".site_url($link)."\">".translate($title)."</a></li>";
					$box_count++;
					$count++;
				}
				
				if($count > 0)
				{
					$o .= "<h1>" . translate($c['title']) . "</h1>";
					$o .= "<ul>$p</ul>";
				}
			}
			
			$o .= "</div>";
		}
		
		if($li2_count or $box_count or ($a['link'] != '#' and strlen($a['link'])))
		{
			$menu .= "<li>\n\t<a href=\"". site_url($a['link']) ."\">" . translate($li1_title) . "</a>\n".$o."</li>";
		}
	}
	
	if(is_writable($cache_dir))
	{
		file_put_contents($cache_path , $menu);
	}
	
	return $menu;
}
