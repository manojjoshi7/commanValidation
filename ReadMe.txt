/****
 @dev_name:Manoj Joshi
 
 @description
 
**********************************************************

****  This library use for common validation in php.
****  For use this library fist include like this
****  include('commonValidation.php');
****  now create object of this library

$_validationObject = new commonValidation();
 
 Example
 
1-Email validation 
 
  $_validationObject->__holdName($_name)->__holdValue($email)->__isEmail()->__required();
  in __holdName function pass field name
  in ____holdValue function pass filed value
         Or
  use __matchPattern function for regular expresion for check email 
  $_validationObject->__holdName($_name)->__holdValue($email)->__matchPattern('email')->__required();
 
2- Name validation 
   $validationobject->__holdName('username')->__holdValue($username)->__max(10)->__isAlpha()->__required();
   here __max function use for check number of characters if it is string
 
3- Age validation with age between 18 to 40
   $validationobject->__holdName('age')->__holdValue($age)->__isInt()->__min(18)->__max(40)->__required();
 
4- Password validation
   $validationobject->__holdName('Password')->__holdValue($password)->__matchPattern('password')->__required();

5- Confirm Password Validation
   $validationobject->__holdName('Confirm Password')->__confirmPassword($confirmpassword,'Password');    
   this validation use after password validation 
   In __confirmPassword function pass $confirPassword value and Password field name.
   
6- Phone Number Validation
   $validationobject->__holdName('Phone Number')->__holdValue($phone)->__matchPattern('phone')->__required();
   Here Phone Number Pattern Should Be  123-456-7890   
   
 7- Comment Validation if it is optional and minimum word is 300 and maximum word is 500
    $validationobject->__holdName('comment')->__holdValue($comment)->__min(300)->__max(500);

 8- For create customPattern use __customPattern($_pattern) function here pass custom regular expression for validation	
	
 9-	For prevent xss attack use __xss and __purify function
	like
    $validationobject->__holdName('comment')->__holdValue($comment)->__xss();	
	After xss filter get value by
	$validationobject->_value;
	
10- For integer validation use __isInt(),floot validation use __isFloat(), alphabetic validation use __isAlpha(),
    alphanumeric valiadtion use  __isAlphaNum(),for url,boolean and email use __isUrl(),__isBool(),__isEmail().
    You can also use   __matchPattern() or   __customPattern($_pattern) fuction insted of these
 
11- For File validation 
    $validationobject->__holdName('UploadFile')->__file($_FILES['myFile'])->__fileExt(['png','jpg','jpeg'])->__maxSize(3145728); 
    in __file() function pass upload file name with $_FILES[$name] , __fileExt() pass extension in array format like ['png','jpg','jpeg'] and pass file size in __maxSize() function.

12 - For Create Password Hash use __passwordHash($_password) methord.
13-  For varify Password use __matchPassword($_password,$_passwordHash).
//==============================
//=============================================//
 
 
@endDescription
****/