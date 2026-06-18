<?php
/**
 * This class allow you to decode session data without using session functions at all
 * You don't even need to session_start() so it can be run from a console || a cron script || gtk app
 * 
 * @author fsockopen@yahoo.it
 * @example 
 * 		$parser = new Session_Parser($session_data);
 * 		$parser->parse();
 * 		print_r($parser->getSession());
 *
 */
class Session_Parser
{
    const TYPE_ARRAY 		= 'a';
    const TYPE_STRING 		= 's';
    const TYPE_INT 			= 'i';
    const TYPE_DOUBLE 		= 'd';
    const TYPE_BOOL 		= 'b';
    const TYPE_NULL 		= 'n';
    const TYPE_OBJECT 		= 'o';
    const TYPE_REFERENCE 	= 'r';

    /**
     * Index for references
     *
     * @var array
     */
    private $index;
    
    /**
     * References not found during parsing op
     *
     * @var array
     */
    private $references;
    
	/**
     * @var string
     */         
    private $serialized;
    
    /**
     * @var array
     */         
    private $session;
    
    /**
     * @var int
     */         
    private $ptr;
    
    /**
     * main class constructor
     *
     * @param string $data
     */
    public function __construct($data)
    {
        $this->serialized = $data;
        $this->ptr = 0;
        $this->session = array();
        $this->references = array();
    }
    
    /**
     * Start parsing
     * 
     * @return Session_Parser
     *
     */
    public function parse() {
    	while($this->ptr < strlen($this->serialized))
        {
        	$this->parseRootElement();
        }
        foreach($this->references as $refIndex => $index)
        {
        	if(isset($this->index[$index]))
	        	$this->index[$refIndex] = $this->index[$index];
        }
        return $this;
    }
    
    /**
     * Called to parse an array or an object
     *
     * @param mixed $parent
     * @param int|string $key
     * @param int $count
     */
    private function parseStructure($parent = null, $key, $count) {
    	$parent = (null !== $parent) ? $parent : $this->session; 
		$this->ptr++; // skip {
    	for($i=0; $i<$count; $i++)
    	{
    		if(is_array($parent) || $parent instanceof ArrayObject)
    			$this->_parse($parent[$key]);
    		elseif(is_object($parent))
	    		$this->_parse($parent->$key);
    	}
		$this->ptr++; // skip }
    }
    
    /**
     * Add an element to the collection
     *
     * @param mixed $parent
     * @param int|string $key
     * @param mixed $value
     * @return mixed
     */
    private function add($parent, $key, $value) {
    	if(is_array($parent) || $parent instanceof ArrayObject)
    		$parent[$key] = $value;
    	else
    		$parent->$key = $value;
    		
    	$this->index[] = $value;
    	return $parent;
    }
    
    /**
     * Add an element to the root collection
     *
     * @param int|string $key
     * @param mixed $value
     * @return void
     */
    private function addRoot($key, $value) {
    	$this->session[$key] = $value;
    	$this->index[] = $value;
    }
    
    /**
     * Recursive internal use
     *
     * @param mixed $parent
     */
    private function _parse($parent = null) {
    	$parent = (null !== $parent) ? $parent : $this->session;
    	$keyType = $this->getNext();
    	switch ($keyType){
    		case self::TYPE_INT:
    			$key = $this->getNext(';');
    			break;
    		case self::TYPE_STRING:
    			$len = $this->getNext();
    			$key = $this->getStringValue($len);
    			break;
    	}
    	$valueType = $this->getNext();
    	switch (strtolower($valueType))
    	{
        	case self::TYPE_OBJECT:
        		$len = $this->getNext();
        		$className = $this->getStringValue($len);
				$countMembers = $this->getNext();
				if(!class_exists($className))
					eval('class ' . $className . ' extends stdClass{};');
				$parent = $this->add($parent, $key, new $className);
				$this->parseStructure($parent, $key, $countMembers);
        		break;
        		
			case self::TYPE_ARRAY:
				$countMembers = $this->getNext();
				$a = array();
				$parent = $this->add($parent, $key, new ArrayObject());
				$this->parseStructure($parent, $key, $countMembers);
        		break;

        	case self::TYPE_INT:
        		$value = $this->getNext(';');
				if(null === $value) continue;
				$parent = $this->add($parent, $key, (int) $value);
        		break;
        	
        	case self::TYPE_DOUBLE:
				$value = $this->getNext(';');
				if(null === $value) continue;
				$parent = $this->add($parent, $key, (double) $value);
        		break;
        	
        	case self::TYPE_BOOL:
				$value = $this->getNext(';');
				if(null === $value) continue;
				$parent = $this->add($parent, $key, (bool) $value);
        		break;
        	
        	case self::TYPE_REFERENCE:
				$value = $this->getNext(';');
				if(null === $value) continue;
				if(isset($this->index[$value]))
				{
					if ( is_object($this->index[$value]) )
						$ref = $this->index[$value];
					else
						$ref = &$this->index[$value];
				}else $this->references[ count($this->index) ] = $ref = $value;
				$parent = $this->add($parent, $key, $ref);
        		break;
        	
        	case self::TYPE_STRING:
        		$len = $this->getNext();
				$value = $this->getStringValue($len);
				if(null === $value) continue;
				$parent = $this->add($parent, $key, (string) $value);
        		break;
        		
        	case self::TYPE_NULL:
        		$parent = $this->add($parent, $key, NULL);
        		break;
        		
        	default:
        		die('undefined type '.$valueType);
        		break;
    	}
    }
    
    /**
     * Parse a single root element
     *
     */
    private function parseRootElement()
    {
        $key = $this->getNext('|');
        $type = $this->getNext(array(':', ';')); 
        switch (strtolower($type))
        {
        	case self::TYPE_OBJECT:
        		$len = $this->getNext();
        		$className = $this->getStringValue($len);
				$countMembers = $this->getNext();
				if(!class_exists($className))
					eval('class ' . $className . ' extends stdClass{};');
				$this->addRoot($key, new $className);
				$this->parseStructure(null, $key, $countMembers);
        		break;
        		
			case self::TYPE_ARRAY:
				$countMembers = $this->getNext();
				$this->addRoot($key, new ArrayObject());
				$this->parseStructure(null, $key, $countMembers);
        		break;
        		
        	case self::TYPE_INT:
        		$value = $this->getNext(';');
				if(null === $value) continue;
				$this->addRoot($key, (int) $value);
        		break;
        	
        	case self::TYPE_DOUBLE:
				$value = $this->getNext(';');
				if(null === $value) continue;
				$this->addRoot($key, (double) $value);
        		break;
        	
        	case self::TYPE_BOOL:
				$value = $this->getNext(';');
				if(null === $value) continue;
				$this->addRoot($key, (bool) $value);
        		break;
        		        	
        	case self::TYPE_REFERENCE:
				$value = $this->getNext(';');
				if(null === $value) continue;
				if(isset($this->index[$value]))
				{
					if ( is_object($this->index[$value]) )
						$ref = $this->index[$value];
					else
						$ref = &$this->index[$value];
				}else $this->references[ count($this->index) ] = $ref = $value;
				$this->addRoot($key, $ref);
        		break;
        	
        	case self::TYPE_STRING:
        		$len = $this->getNext();
				$value = $this->getStringValue($len);
				if(null === $value) continue;
				$this->addRoot($key, (string) $value);
        		break;
        		
        	case self::TYPE_NULL:
        		$this->addRoot($key, NULL);
        		break;
        		
        	default:
        		die('undefined type '.$type);
        		break;
        		
        }
    }
    
    /**
     * return the parsed structure
     *
     * @return ArrayObject
     */
    public function getSession() {
    	return $this->session;
    }
    
    /**
     * Get a string value
     *
     * @param int $len
     * @return string
     */
    private function getStringValue($len)
    {
   		$this->ptr++; // skip (")
   		$buffer = substr($this->serialized, $this->ptr, $len);
		$this->ptr += $len + 2; //skip (";)
   		return $buffer;
    }
    
    /**
     * get the next element
     *
     * @param string $delimiter
     * @return string
     */
    private function getNext($delimiter = ':')
    {
        if(!is_array($delimiter)) $delimiter = array($delimiter);
    	$buffer = '';
        while(true)
        {
            if(in_array($this->serialized[$this->ptr], $delimiter)){
	            $this->ptr++;
            	return $buffer;
            }
            $buffer .= $this->serialized[$this->ptr];
            $this->ptr++;
            if($this->ptr > strlen($this->serialized)) die('offset '.$this->ptr);
        }
    }
    
}