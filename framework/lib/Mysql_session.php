<?php
/**
	Mysql Session Class
	This class basically alters the session variable mechanism by making it store and retrive from database
*/
class Mysql_session
{
	private $table = 'vt_sessions';
	function Mysql_session()
    {
        $this->db = load_class('Database');
        
        session_set_save_handler(
            array($this, 'open'),
            array($this, 'close'),
            array($this, 'read'),
            array($this, 'write'),
            array($this, 'destroy'),
            array($this, 'gc')
        ) or die('Unable to set session handler.');
        
		//All session handlers have been set now we can start a new session
		session_start() or die('Unable to start session.');
    }
	
	function open($savePath, $sessName)
    {
        //Delete all sessions without a username , they are created on login page before the login
        $this->db->query("DELETE FROM {$this->table} WHERE username =''");
        
        return TRUE;
    }

    function close() {
        
        $this->gc(ini_get('session.gc_maxlifetime'));
        
        return TRUE;
    }
	
	//This method loads the $_SESSION variable with session data for a given session id
    function read($id) {
        
        $id = $this->db->mres($id);
        
        $result = $this->db->query("SELECT data FROM {$this->table} WHERE id = '$id'");
        
        if (mysqli_num_rows($result)) 
        {
            $r = mysqli_fetch_array($result);
            return $r[0];
        } 
        else 
        {
            return '';
        }
    }
	
	//This method writes the $_SESSION variable in a serialized format to the database
    function write($id, $data) 
    {
        $id = $this->db->mres($id);
        $data = $this->db->mres($data);
        
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $ip = $_SERVER['REMOTE_ADDR'];
        
        $username = session_get('username');
        $login_time = session_get('login_time') ? session_get('login_time') : 0;
        
        $result = $this->db->query("REPLACE INTO {$this->table} SET id = '$id' , data = '$data' , user_agent = '$user_agent' , ip='$ip' , username = '$username' , login_time=FROM_UNIXTIME($login_time)");
        
        if($this->db->affected_rows() > 0) 
        {
            return TRUE;
        }
        else 
        {
            return FALSE;
        }
    }
	
	//Used to remove the session or end it :)
    function destroy($id) 
    {
        
        $id = $this->db->mres($id);
        
        $this->db->query("DELETE FROM {$this->table} WHERE id = '$id'");
        
        if($this->db->affected_rows() > 0) 
        {
            return TRUE;
        } 
        else 
        {
            return FALSE;
        }
    }
	
    function gc($maxLifeTime)
    {
        $timeout = time() - $maxLifeTime;
        
        $this->db->query("DELETE FROM {$this->table} WHERE UNIX_TIMESTAMP(access)  < '$timeout'");
        
        return $this->db->affected_rows();
    }

}
//End of Mysql Session Class