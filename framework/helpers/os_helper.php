<?php
/**
	Method to execute a command in the terminal
	Uses :
	
	1. system
	2. passthru
	3. exec
	4. shell_exec

*/
function terminal($command)
{
	//system
	if(function_exists('system'))
	{
		ob_start();
		system($command , $return_var);
		$output = ob_get_contents();
		ob_end_clean();
	}
	//passthru
	else if(function_exists('passthru'))
	{
		ob_start();
		passthru($command , $return_var);
		$output = ob_get_contents();
		ob_end_clean();
	}
	
	//exec
	else if(function_exists('exec'))
	{
		exec($command , $output , $return_var);
		$output = implode("\n" , $output);
	}
	
	//shell_exec
	else if(function_exists('shell_exec'))
	{
		$output = shell_exec($command) ;
	}
	
	else
	{
		$output = 'Command execution not possible on this system';
		$return_var = 1;
	}
	
	return array('output' => $output , 'status' => $return_var);
}

/**
	Function to remove directory
	* Depends on cleardir
*/
function rmdirr ($dir) 
{
    if (is_dir ($dir) && !is_link ($dir)) 
    {
        return cleardir ($dir) ? rmdir ($dir) : false;
    }
    
    return unlink ($dir);
}

/**
	Function to clear a directory recursively
	* Depends on rmdirr
*/
function cleardir ($dir) 
{
    if (!($dir = dir ($dir))) 
    {
        return false;
    }
    while (false !== $item = $dir->read()) 
    {
        if ($item != '.' && $item != '..' && !rmdirr ($dir->path . DIRECTORY_SEPARATOR . $item)) 
        {
            $dir->close();
            return false;
        }
    }
    $dir->close();
    return true;
}

/**
	Make a nested path , creating directories down the path
	Recursion !!
*/
function make_path($path)
{
	$dir = pathinfo($path , PATHINFO_DIRNAME);
	
	if( is_dir($dir) )
	{
		return true;
	}
	else
	{
		if( make_path($dir) )
		{
			if( mkdir($dir) )
			{
				chmod($dir , 0777);
				return true;
			}
		}
	}
	
	return false;
}
