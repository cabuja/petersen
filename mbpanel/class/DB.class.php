<?php
session_start();
	abstract class dbConexion {
		protected $manejador="mysql";
		
		private static $servidor="localhost";
		private static $usuario="petersen";
		private static $pass="ap26281812";
		protected $db_name="petersen_mbpanelpetersen2628";
		
		protected $cnx;

		protected function getConexion() {

			try {

				$this->cnx=new PDO($this->manejador.":host=".self::$servidor.";dbname=".$this->db_name,self::$usuario,self::$pass,array(PDO::ATTR_PERSISTENT => true));
				return $this->cnx;
			}
			catch (PDOException $ex){
				echo "Conexion Error: " . $ex->getMessage();
			}
		}
	}
?>