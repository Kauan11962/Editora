<?php
	abstract class Conexao
	{
		public function __construct(protected $db = null)
		{
			$parametros = "mysql:host=localhost;dbname=editora;charset=utf8mb4";
			try
			{
			$this->db = new PDO($parametros, "root", "");
			}
			catch(PDOException $e)
			{
				return "Tente mais tarde!!!";
			}
		}
		
	}
?>