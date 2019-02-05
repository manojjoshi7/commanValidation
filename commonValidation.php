<?php
class commonValidation
{
  
  public  $_name;
  
  public  $_value;
  
  public $_file;
  
  private  $_errors = array();
  
  private $_patterns = array(
            'uri'           => '[A-Za-z0-9-\/_?&=]+',
            'url'           => '[A-Za-z0-9-:.\/_?&=#]+',
            'alpha'         => '[\p{L}]+',
            'words'         => '[\p{L}\s]+',
            'alphanum'      => '[\p{L}0-9]+',
            'int'           => '[0-9]+',
            'float'         => '[0-9\.,]+',
            'tel'           => '[0-9+\s()-]+',
            'text'          => '[\p{L}0-9\s-.,;:!"%&()?+\'°#\/@]+',
            'file'          => '[\p{L}\s0-9-_!%&()=\[\]#@,.;+]+\.[A-Za-z0-9]{2,4}',
            'folder'        => '[\p{L}\s0-9-_!%&()=\[\]#@,.;+]+',
            'address'       => '[\p{L}0-9\s.,()°-]+',
            'date_dmy'      => '[0-9]{1,2}\-[0-9]{1,2}\-[0-9]{4}',
            'date_ymd'      => '[0-9]{4}\-[0-9]{1,2}\-[0-9]{1,2}',
			'email'         => '[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}',
			'password'      => '[A-Za-z0-9-.;_!#@]{5,15}',
			'phone'        => '[0-9]{3}-[0-9]{3}-[0-9]{4}' 
			
        );
		
  
  public function __holdName($_name)
  {
            
            $this->_name = $_name;
            return $this;
        
  }
  
 
  public function __holdValue($_value)
  {
            $this->_value = $_value;
            return $this;
        
  }
   
   public function __file($_value)
   {
            
            $this->_file = $_value;
            return $this;
        
   }

    public function __matchPattern($_name)
    {
            
            if($_name == 'array')
			{
                
                if(!is_array($this->_value))
				{
					$this->_Errors[] = "Invalid {$this->_name} field format.";
                }
            
            }else
			{
            
                $regex = '/^('.$this->_patterns[$_name].')$/u';
                if($this->_value != '' && !preg_match($regex, $this->_value))
				{
					$this->_errors[] = "Field format {$this->_name} invalid.";
                }
                
            }
            return $this;
            
    }
    
    public function __customPattern($_pattern)
    {
            
            $_regex = '/^('.$_pattern.')$/u';
            if($this->_value != '' && !preg_match($_regex, $this->_value))
			{
				$this->_errors[] = "Field format {$this->_name} invalid.";
            }
            return $this;
            
    }
	
	public function __required()
	{
            
            if((isset($this->_file) && $this->_file['error'] == 4) || ($this->_value == '' || $this->_value == null))
			{
				$this->_errors[] = "Field Name {$this->_name} Is Required.";
            }            
            return $this;
            
    }

	 public function __min($_length)
	 {
            
            if(is_string($this->_value)){
                
                if(strlen($this->_value) < $_length)
				{
                    $this->_errors[] ="{$this ->_name} Field value lower than the minimum value {$_length}";
					
                }
           
            }else{
                
                if($this->_value < $_length)
				{
				$this->_errors[] = "{$this ->_name} Field value lower than the minimum value {$_length}";
                }
                
            }
            return $this;
            
      }
     	 
	public function __max($_length)
	{
		
		if(is_string($this->_value))
		{
                
                if(strlen($this->_value)>$_length)
				{
					$this->_errors[] = "{$this->_name} Field value higher than the maximum value {$_length}";
                }
           
        }else
		{
                
                if($this->_value >$_length)
				{
				$this->_errors[] = "{$this->_name} Field value higher than the maximum value {$_length}";
                }
                
        }
        return $this;
		
	}
   
	public function __confirmPassword($_value,$_previousFieldName)
	{
        
            if($this->_value != $_value)
			{
                $this->_errors[] = "{$this->_name} Not Match With {$_previousFieldName}";
            }
            return $this;
            
    }
	
	 public function __maxSize($_fileSize)
	 {
            
            if($this->_file['error'] != 4 && $this->_file['size'] > $_fileSize)
			{
                $this->errors[] = "The file {$this-> name} exceeds the maximum size of {number_format($_fileSize / 1048576, 2)}' MB";
            }
            return $this;
            
     }
	
	public function __fileExt($_extension)
	{
             
			if($this->_file['error'] != 4 && !in_array(pathinfo($this->_file['name'], PATHINFO_EXTENSION),$_extension) && !in_array(strtoupper(pathinfo($this->_file['name'], PATHINFO_EXTENSION)),$_extension))
			{
				 $_getExtension=implode(',',$_extension);
                $this->_errors[] = "{$this->_name} it's not a {$_getExtension}";
				
            }
            return $this;
            
        }
	
	
	public function __purify()
	{
            $this->_value= htmlspecialchars($this->_value, ENT_QUOTES, 'UTF-8');
			return $this;
    }
	
    public function __xss()
	{
		
		$this->_value=filter_var($this->_value, FILTER_SANITIZE_STRING);
		return $this;
	}
	
	public function __isSuccess()
	{
            if(empty($this->_errors)) return true;
    }
	
	 public function __getErrors()
	 {
            if(!$this->__isSuccess()) return $this->_errors;
     }
	
	 public function __displayErrors()
	 {
            
            $html = '<ul>';
                foreach($this->__getErrors() as $_error){
                    $html .= '<li>'.$_error.'</li>';
                }
            $html .= '</ul>';
            
            return $html;
            
    }
	
	 public function __result()
	 {
            
            if(!$this->__isSuccess())
			{
               
                foreach($this->__getErrors() as $_error)
				{
                    echo "$_error\n";
                }
                exit;
                
            }else
			{
                return true;
            }
        
     }
	 
	
	public  function __isInt()
	{
            if(!filter_var($this->_value, FILTER_VALIDATE_INT) && !empty($this->_value))
            {
			   $this->_errors[] = "Field {$this->_name} Should Be Integer.";	
			}  
            return $this;			
    }
	
	public function __isFloat()
	{
		
		    if(!filter_var($this->_value, FILTER_VALIDATE_FLOAT) && !empty($this->_value))
            {
			   $this->_errors[] = "Field {$this->_name} Should Be Float.";	
			}  
            return $this;
		
	}
	
	public  function __isAlpha()
	{
            if(!filter_var($this->_value, FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => "/^[a-zA-Z]+$/"))) && !empty($this->_value))
			{
			   $this->_errors[] = "Field {$this->_name} Should Be Alphabetic.";		
		    }
			return $this;
    }
	
	public  function __isAlphaNum()
	{
            if(!filter_var($this->_value, FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => "/^[a-zA-Z0-9]+$/"))) && !empty($this->_value))
            {
				$this->_errors[] = "Field {$this->_name} Should Be Alpha Numeric.";		
			}
            return $this;			
    }
	
	public function __isUrl()
	{
            if(!filter_var($this->_value, FILTER_VALIDATE_URL) && !empty($this->_value))
			{
			  $this->_errors[] = "Field {$this->_name} Should Be Url";			
			}
            return $this;			
    }
	
	 public  function __isBool()
	 {
            if(!filter_var($this->_value, FILTER_VALIDATE_BOOLEAN) && !empty($this->_value))
			{
			  $this->_errors[] = "Field {$this->_name} Should Be Boolean";				
			}
            return $this;			
     }
	 
	 public function __isEmail()
	 {
		 
            if(!filter_var($this->_value, FILTER_VALIDATE_EMAIL) && !empty($this->_value))
			{
				
			  $this->_errors[] = "Invalid {$this->_name} Format";					
			}
            return $this;			
     }
	 
	 public function __passwordHash($_password)
	 {
		/**
        * This code will benchmark your server to determine how high of a cost you can
        * afford. You want to set the highest cost that you can without slowing down
        * you server too much. 8-10 is a good baseline, and more is good if your servers
        * are fast enough. The code below aims for ≤ 50 milliseconds stretching time,
        * which is a good baseline for systems handling interactive logins.
       */ 
	       $timeTarget = 0.05; // 50 milliseconds 
           $cost=8;	
		   $salt='$P27r06o9!nasda57b2M22';
		  
		 
		 do 
		 {
            $cost++;
            $start = microtime(true);
            $_getHash=password_hash($_password, PASSWORD_BCRYPT,  [$cost,$salt]);
            $end = microtime(true);
         } while (($end - $start) < $timeTarget);
		 return $_getHash;
	 }
	
	 public function __matchPassword($_password,$_passwordHash)
	 {
         return password_verify($_password , $_passwordHash)?true:false;		 
		 
	 }
}

?>