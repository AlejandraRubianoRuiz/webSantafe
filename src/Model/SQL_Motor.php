<?php 
//****************************************
class DBLogin
{
	public function LoginDB()
	{
		$data= new stdClass();
		/*
		$data->server="mysql-cotiza.dobladorasantafe.com";
		$data->user="cortador16";
		$data->password="yv2ey4j5tg7dg";
		$data->database="cotiza";
		*/
		$data->server="localhost";
		$data->user="root";
		$data->password="";
		$data->database="cotiza";
		
		return $data;
	}
}
//****************************************
class DBConnection
{
	public static function con()
	{
		$conData= new DBLogin;
		$serverLogin = $conData->LoginDB();
		
		$db_server=$serverLogin->server;
		$db_user=$serverLogin->user;
		$db_password=$serverLogin->password;
		$db_database=$serverLogin->database;
		
		
		$con=mysqli_connect($db_server,$db_user,$db_password)or die ("<p><strong>Error en la conexion MySQL: ".mysqli_connect_error($con)."</strong></p>");
		mysqli_query($con,"SET NAMES 'utf8'");
		mysqli_multi_query($con,"SET time_zone = 'America/Bogota';SET time_zone = '-05:00';SET @@session.time_zone = '-05:00';");
		mysqli_select_db($con,$db_database)or die ("<p><strong>Error al seleccionar la base de datos: ".mysqli_error($con)."</strong></p>");
		return $con;
	}
}
//****************************************
class SQLMotor
{	
	public $Query;
	public $QueryType;
	
	private $Rows;
	private $NumRows;
	private $AffectedRows;
	private $InsertId;
	
	private $Error;

		

	function InitQuery($query,$type)
	{
		if($type=='COUNT'){$this->MysqlProcess($query,'SELECT_S');return $this->NumRows;}
		else if($type=='SELECT_M'){$this->MysqlProcess($query,$type);return $this->Rows;}
		else if($type=='SELECT_S'){$this->MysqlProcess($query,$type);return $this->Rows;}
		else if($type=='INSERT'){$this->MysqlProcess($query,$type);return $this->InsertId;}
		else if($type=='UPDATE'){$this->MysqlProcess($query,$type);return $this->AffectedRows;}
		else if($type=='ALTER'){$this->MysqlProcess($query,$type);}
		
	}
	function NumRows()
	{return $this->NumRows;}
	function AffectedRows()
	{return $this->AffectedRows;}
	function Error()
	{return $this->Error;}
	
	//EJECUTAR SQL***************************************************************
	private function MysqlProcess($query,$type)
	{
		$this->Rows=array();
		
		//print "<p>Query = ".$query."</p>";
		$con=DBConnection::con();
		
		if($type=='SELECT_S')
		{
			$res=mysqli_query($con,$query) or die
			("<p><strong>Hubo un problema buscando el registro de la consulta:</strong><br>".$query."<br><strong>MySQL respondio:<br> ".
			mysqli_error($con)."</strong></p>");
			
			$this->NumRows=mysqli_num_rows($res);
			$this->AffectedRows = mysqli_affected_rows($con);
			if($this->NumRows == 0)	{$this->Error = '<p><strong>La consulta no arrojo ningún resultado</strong></p>';}
			while ($rows=mysqli_fetch_array($res)){$this->Rows=$rows;}
		}
		else if($type=='SELECT_M')
		{
			$res=mysqli_query($con,$query) or die
			("<p><strong>Hubo un problema listando los registros de la consulta:</strong><br>".$query."<br><strong>MySQL respondio:<br> ".
			mysqli_error($con)."</strong></p>");
			
			$this->NumRows=mysqli_num_rows($res);
			$this->AffectedRows = mysqli_affected_rows($con);
			if($this->NumRows == 0)	{$this->Error = '<p><strong>La consulta no arrojo ningún resultado</strong></p>';}
			while ($rows=mysqli_fetch_array($res)){array_push($this->Rows,$rows);}
		}
		else if($type=='INSERT')
		{
			$res=mysqli_query($con,$query) or die
			("<p><strong>Hubo un problema insertando el registro con la consulta:</strong><br>".$query."<br><strong>MySQL respondio:<br> ".
			mysqli_error($con)."</strong></p>");
			$this->AffectedRows = mysqli_affected_rows($con);
			$this->InsertId=mysqli_insert_id($con);
			if($this->AffectedRows < 0)
			{$this->Error = '<p><strong>No se insertaron datos en la tabla</strong></p>';}
		}
		else if($type==('UPDATE'))
		{
			$res=mysqli_query($con,$query) or die
			("<p><strong>Hubo un problema actualizando el registro con la consulta:</strong><br>".$query."<br><strong>MySQL respondio:<br> ".
			mysqli_error($con)."</strong></p>");
			$this->AffectedRows = mysqli_affected_rows($con);
			if($this->AffectedRows < 1)	{$this->Error = '<p><strong>El registro no se actualizó porque no se encuentra el orígen o los datos son equivalentes con los del registro actual</strong></p>';}
		}
		else if($type==('ALTER')){
			$res=mysqli_query($con,$query) or die
			("<p><strong>Hubo un problema actualizando el registro con la consulta:</strong><br>".$query."<br><strong>MySQL respondio:<br> ".
			mysqli_error($con)."</strong></p>");
			$this->AffectedRows = mysqli_affected_rows($con);
			if($this->AffectedRows < 1)	{$this->Error = '<p><strong>El registro no se actualizó porque no se encuentra el orígen o los datos son equivalentes con los del registro actual</strong></p>';}
		}
		else 
		{
			die 
			("<p><strong>Error en el 'TIPO DE CONSULTA':</strong><br>".$type."</p>");
		}
		mysqli_close($con);
	}
	
	function CallNumRows(){return $this->NumRows();}
	function CallAffectedRows(){return $this->AffectedRows();}
	function CallError(){return $this->Error();}
}
