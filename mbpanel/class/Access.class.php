<?php
require_once "DB.class.php";

class Access extends dbConexion {

	private static $Key = "it2628";

	function getUserLogin($user) {
		$this->getConexion();

		//include "functions/limpiaPost.php";

		$user = filtrado($_POST["user"]);
		//$pass = filtrado($_POST["pass"]);

		$sql  = "SELECT * FROM access ";
		$sql .= "WHERE user_access='$user' ";

		$result=$this->cnx->query($sql);
		return $result;

	}
 
    public static function encrypt ($input) {
        $output = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5(Access::$Key), $input, MCRYPT_MODE_CBC, md5(md5(Access::$Key))));
        return $output;
    }
 
    public static function decrypt ($input) {
        $output = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5(Access::$Key), base64_decode($input), MCRYPT_MODE_CBC, md5(md5(Access::$Key))), "\0");
        return $output;
    }
}


?>