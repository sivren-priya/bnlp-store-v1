<?php
//$report_array = array('bmk'=>'bookmarks', 'rpt'=>'reports');
$report_array = array('bmk'=>'bookmarks');
?>
<div class="header_top">
<div class="header">
	
	
	<h1 id="logo">
		<?php 
		//Does an application logo exist , this was uploaded from settings > general page
		if( get_option('application_logo') )
		{
			$path = "files/images/" . get_option('application_logo');
			
			if(file_exists($path))
			{
				echo "<img src=\"$path\"/>";
			}
			else
			{
				//Echo the text
				echo non_empty( get_option('application_title') , config_item('application_title') , 'Application');
			}
		}
		else
		{
			//Echo the text
			echo non_empty( get_option('application_title') , config_item('application_title') , 'Application');
		}
		?>
	</h1>

</div>

<div id="menu" class="">
	
	<!-- Bookmark navigation -->
	<?php 
	$count = 0;
	foreach($report_array as $k=>$v) 
	{ 
		$file_name = md5( get_rbac_id() . '_' . $v );
		$dir = 'tmp/cache/';
		$cache_path = $dir.$file_name;
		
		if(file_exists($cache_path))
		{
			echo file_get_contents($cache_path);
		}
		else
		{
			$uid = get_userid();
			
			/*
				query to select bookmarks
				only those bookmarks which are public or belong to user
				or are received by current user due to sharing rules
			*/
			$shared_dbrds = array();
			
			//For user
			$u_code = 'U:'.session_get('uid');
			$s = $this->db->get_rows("SELECT dashboard_id FROM vt_dashboard_perms WHERE (receiver_code = '$u_code')");
			foreach($s as $r)
			{
				$shared_dbrds[] = $r['dashboard_id'];
			}
			
			$r_codes = array();
			foreach(session_get('role_ids') as $rid)
			{
				$r_codes[] = 'R:'.$rid;
			}
			
			//Now for roles of user
			$r_code = "'" . implode("','" , $r_codes) . "'";
			
			$s = $this->db->get_rows("SELECT dashboard_id FROM vt_dashboard_perms WHERE (receiver_code = '$u_code' OR receiver_code IN ($r_code))");
			foreach($s as $r)
			{
				$shared_dbrds[] = $r['dashboard_id'];
			}
			
			if(count($shared_dbrds))
			{
				$shared_dbrds = "OR dbrd.id IN (".implode(',' , $shared_dbrds).")";
			}
			else
			{
				$shared_dbrds = '';
			}
			
			//now select the dashlets from the database finally
			
			$query = "SELECT d.*, dbrd.name as category 
			FROM vt_dashlets as d, vt_dashboards as dbrd
			WHERE 
				d.dashboard_id = dbrd.id AND d.mode = '$k' 
				AND ( dbrd.is_public = 1 OR dbrd.owner_id = '$uid' $shared_dbrds )
				AND is_enabled = 1
			ORDER BY dashboard_id";
			
			$result = $this->db->query($query);
			
			if(mysqli_num_rows($result))
			{
				$o = "";
				$$v = array();
				
				$category_id = -1;
				while($r = mysqli_fetch_array($result))
				{
					//category changed and menu still open
					if($r['dashboard_id'] != $category_id and $open === true)
					{
						$o .= "</ul></li>";
						$open = false;
					}
					
					//new category begins
					if($r['dashboard_id'] != $category_id)
					{
						$category_id = $r['dashboard_id'];
						$o .= "<li><a href=\"#\"><span>&raquo;</span>{$r['category']}</a>";
						$o .= "<ul class='navigation-3'>";
						
						$open = true;
					}
					
					$o .= "<li><a href=\"".site_url($r['class'].'/'.$r['method'].'?'.$r['params'])."\">".htmlentities($r['name'])."</a></li>\n";
					$count++;
				}
				
				//menu wasnt closed in loop, because of single category
				if($open === true)
				{
					$o .= "</ul></li>";
					$open = false;
				}
			}
		}
	}
	
	//If there are entries in bookmark menu , then only echo it
	if($count)
	{
		$o = "<ul class='navigation-1'>
				<li>
					<a href=\"#\">".translate(ucfirst($v)). "</a>
					<ul class='navigation-2'>\n
					$o
					</ul>\n
				</li>\n
			</ul>";

		
		if(is_writable($dir))
		{
			file_put_contents($cache_path , $o);
		}
		
		echo $o;
	}
	?>
	
	<!-- Bookmark navigation complete -->
	
	<ul class='navigation-1'>
		<!-- Disabled for Nathan's loan app redesign -->
		<li>
			<a href="<?php echo site_url('page/index'); ?>"><?php echo translate('Dashboard'); ?></a>
		</li>
		
		<?php 	
			//Generate application menu
			echo generate_xml_menu(APPPATH.'res/menu'); 
		?>
	</ul>
	
	<?php 
		
		//ADmin menus
		// for nathan's loan app redesigned nav
		//if( is_admin() or is_root() ) 
		if( is_root() ) 
		{ 
			echo "<ul class='navigation-1'>";
			
			//APP version of admin menu
			if( file_exists(APPPATH.'res/admin_menu.xml') or file_exists(APPPATH.'res/admin_menu.php') )
			{
				echo generate_xml_menu( APPPATH.'res/admin_menu' );
			}
			
			//BASE version of admin menu
			else
			{
				echo generate_xml_menu(BASEPATH.'res/admin_menu');
			}
			
			echo "</ul>";
		} 
	
		//Root or developer menu
		if(is_root()) 
		{ 
			echo "<ul class='navigation-1'>";
			
			echo generate_xml_menu(BASEPATH.'res/developer_menu');
			
			echo "</ul>";
		} 
	?>
</div>
</div>