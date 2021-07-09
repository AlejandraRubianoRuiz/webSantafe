<?php

class DBCreateQuery extends SQLMotor
{	
	
	function LoadFamilias($linea)
	{
		$query = 
		"SELECT ".$linea."_image_familia FROM ".$linea."_images GROUP BY ".$linea."_image_familia;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadImagesData($linea,$familia)
	{
		$query = 
		"SELECT * FROM ".$linea."_images WHERE ".$linea."_image_familia = '".$familia."';";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadImgById($linea,$id)
	{
		$query = 
		"SELECT * FROM ".$linea."_images WHERE ".$linea."_image_id = '".$id."' LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');
	}
	
	function LoadImgByFile($linea,$file)
	{
		$query = 
		"SELECT * FROM ".$linea."_images WHERE ".$linea."_image_file = '".$file."' LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');
	}
	
	function LoadLamMaterial()
	{
		$query = 
		"SELECT lam_guia_material FROM lam_guia GROUP BY lam_guia_material;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadMaterial($linea,$familia,$forma)
	{
		$query = 
		"SELECT ".$linea."_guia_material FROM ".$linea."_guia 
		WHERE ".$linea."_guia_familia = '".$familia."'
		AND ".$linea."_guia_forma = '".$forma."'
		GROUP BY ".$linea."_guia_material;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadLamEspecificacion($material)
	{
		$query = 
		"SELECT lam_guia_especificacion FROM lam_guia
		WHERE lam_guia_material = '".$material."'
		GROUP BY lam_guia_especificacion;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadEspecificacion($linea,$familia,$forma,$material)
	{
		$query = 
		"SELECT ".$linea."_guia_especificacion FROM ".$linea."_guia 
		WHERE ".$linea."_guia_familia = '".$familia."'
		AND ".$linea."_guia_forma = '".$forma."'
		AND ".$linea."_guia_material = '".$material."'
		GROUP BY ".$linea."_guia_especificacion;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadLamPresentacion($material,$especificacion)
	{
		$query = 
		"SELECT lam_guia_presentacion FROM lam_guia
		WHERE lam_guia_material = '".$material."'
		AND lam_guia_especificacion = '".$especificacion."'
		GROUP BY lam_guia_presentacion;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadPresentacion($linea,$familia,$forma,$material,$especificacion)
	{
		$query = 
		"SELECT ".$linea."_guia_presentacion FROM ".$linea."_guia 
		WHERE ".$linea."_guia_familia = '".$familia."'
		AND ".$linea."_guia_forma = '".$forma."'
		AND ".$linea."_guia_material = '".$material."'
		AND ".$linea."_guia_especificacion = '".$especificacion."'
		GROUP BY ".$linea."_guia_presentacion;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadLamEscala($material,$especificacion,$presentacion)
	{
		$query = 
		"SELECT lam_guia_escala FROM lam_guia
		WHERE lam_guia_material = '".$material."'
		AND lam_guia_especificacion = '".$especificacion."'
		AND lam_guia_presentacion = '".$presentacion."'
		GROUP BY lam_guia_escala;";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadId($linea,$familia,$forma,$material,$especificacion,$presentacion)
	{
		$query = 
		"SELECT ".$linea."_guia_id FROM ".$linea."_guia 
		WHERE ".$linea."_guia_familia = '".$familia."'
		AND ".$linea."_guia_forma = '".$forma."'
		AND ".$linea."_guia_material = '".$material."'
		AND ".$linea."_guia_especificacion = '".$especificacion."'
		AND ".$linea."_guia_presentacion = '".$presentacion."';";
		return $this->InitQuery($query,'SELECT_S');	
	}
	
	function LoadLamId($linea,$material,$especificacion,$presentacion,$escala)
	{
		$query = 
		"SELECT ".$linea."_guia_id FROM ".$linea."_guia 
		WHERE ".$linea."_guia_material = '".$material."'
		AND ".$linea."_guia_especificacion = '".$especificacion."'
		AND ".$linea."_guia_escala = '".$escala."'
		AND ".$linea."_guia_presentacion = '".$presentacion."' LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');	
	}
	
	function LoadNombreComercial($linea,$id)
	{
		$query = 
		"SELECT ".$linea."_nombre_com, ".$linea."_id FROM ".$linea."_".$id.";";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadLamEspesor($linea,$id)
	{
		$query = 
		"SELECT ".$linea."_espesor, ".$linea."_id FROM ".$linea."_".$id.";";
		return $this->InitQuery($query,'SELECT_M');	
	}
	
	function LoadVarsData($linea,$table_id,$id)
	{
		$query = 
		"SELECT * FROM ".$linea."_".$table_id."
		WHERE ".$linea."_id = '".$id."' LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');	
	}
	
	function LoadConstantes()
	{
		$query = 
		"SELECT * FROM constantes WHERE constantes_id = 1 LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');	
	}
	function LoadUtilities(){
		$query = 
		"SELECT * FROM utilidades WHERE utilidades_id = 1 LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');	
	}

	function LoadLabels($linea,$id)
	{
		$query = 
		"SELECT * FROM ".$linea."_guia WHERE ".$linea."_guia_id = '".$id."' LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');	
	}
	
	function InsertOrder($ordenes_stamp,$ordenes_nombre_cliente,$ordenes_tipo_id,$ordenes_documento_cliente,$ordenes_telefono,$ordenes_direccion,$ordenes_observaciones,$ordenes_fecha_entrega,$ordenes_lugar_entrega)
	{
		$query = 
		"INSERT INTO ordenes (
		ordenes_stamp,
		ordenes_nombre_cliente,
		ordenes_tipo_id,
		ordenes_documento_cliente,
		ordenes_telefono,
		ordenes_direccion,
		ordenes_observaciones,
		ordenes_fecha_entrega,
		ordenes_lugar_entrega
		) VALUES (
		'".$ordenes_stamp."',
		'".$ordenes_nombre_cliente."',
		'".$ordenes_tipo_id."',
		'".$ordenes_documento_cliente."',
		'".$ordenes_telefono."',
		'".$ordenes_direccion."',
		'".$ordenes_observaciones."',
		'".$ordenes_fecha_entrega."',
		'".$ordenes_lugar_entrega."'
		);";
		return $this->InitQuery($query,'INSERT');	
	}
	
	function UpdateOrder($ordenes_id,$ordenes_nombre_cliente,$ordenes_tipo_id,$ordenes_documento_cliente,$ordenes_telefono,$ordenes_direccion,$ordenes_observaciones,$ordenes_fecha_entrega,$ordenes_lugar_entrega)
	{
		$query = 
		"UPDATE ordenes SET 
		ordenes_nombre_cliente = '".$ordenes_nombre_cliente."',
		ordenes_nombre_cliente = '".$ordenes_tipo_id."',
		ordenes_nombre_cliente = '".$ordenes_documento_cliente."',
		ordenes_nombre_cliente = '".$ordenes_telefono."',
		ordenes_nombre_cliente = '".$ordenes_direccion."',
		ordenes_nombre_cliente = '".$ordenes_observaciones."',
		ordenes_nombre_cliente = '".$ordenes_fecha_entrega."',
		ordenes_nombre_cliente = '".$ordenes_lugar_entrega."'
		WHERE ordenes_id = '".$ordenes_id."';";
		return $this->InitQuery($query,'UPDATE');	
	}
	
	function InsertItemOrderLam($orden_lam_id_orden,$orden_lam_material,$orden_lam_especificacion,$orden_lam_presentacion,$orden_lam_observaciones,$orden_lam_escala,$orden_lam_espesor,$orden_lam_mm_int,$orden_lam_mm_com,$orden_lam_largo,$orden_lam_ancho,$orden_lam_distancias,$orden_lam_angulos,$orden_lam_diametros,$orden_lam_radios,$orden_lam_pesou,$orden_lam_pesot,$orden_lam_valor,$orden_lam_corte,$orden_lam_pestaniado,$orden_lam_doblez,$orden_lam_soldadura,$orden_lam_oxicorte,$orden_lam_rolado,$orden_lam_hole1,$orden_lam_hole2,$orden_lam_abombado,$orden_lam_otros,$orden_lam_cantidad,$orden_lam_utilidad,$orden_lam_table_id,$orden_lam_file_img,$orden_lam_corte_plasma,$orden_lam_soldadura_mig)
	{
		$query = 
		"INSERT INTO orden_lam (
		orden_lam_id_orden,
		orden_lam_material,
		orden_lam_especificacion,
		orden_lam_presentacion,
		orden_lam_observaciones,
		orden_lam_escala,
		orden_lam_espesor,
		orden_lam_mm_int,
		orden_lam_mm_com,
		orden_lam_largo,
		orden_lam_ancho,
		orden_lam_distancias,
		orden_lam_angulos,
		orden_lam_diametros,
		orden_lam_radios,
		orden_lam_pesou,
		orden_lam_pesot,
		orden_lam_valor,
		orden_lam_corte,
		orden_lam_pestaniado,
		orden_lam_doblez,
		orden_lam_soldadura,
		orden_lam_oxicorte,
		orden_lam_rolado,
		orden_lam_hole1,
		orden_lam_hole2,
		orden_lam_abombado,
		orden_lam_otros,
		orden_lam_cantidad,
		orden_lam_utilidad,
		orden_lam_table_id,
		orden_lam_file_img,
		orden_lam_corte_plasma,
		orden_lam_soldadura_mig
		) VALUES (
		'".$orden_lam_id_orden."',
		'".$orden_lam_material."',
		'".$orden_lam_especificacion."',
		'".$orden_lam_presentacion."',
		'".$orden_lam_observaciones."',
		'".$orden_lam_escala."',
		'".$orden_lam_espesor."',
		'".$orden_lam_mm_int."',
		'".$orden_lam_mm_com."',
		'".$orden_lam_largo."',
		'".$orden_lam_ancho."',
		'".$orden_lam_distancias."',
		'".$orden_lam_angulos."',
		'".$orden_lam_diametros."',
		'".$orden_lam_radios."',
		'".$orden_lam_pesou."',
		'".$orden_lam_pesot."',
		'".$orden_lam_valor."',
		'".$orden_lam_corte."',
		'".$orden_lam_pestaniado."',
		'".$orden_lam_doblez."',
		'".$orden_lam_soldadura."',
		'".$orden_lam_oxicorte."',
		'".$orden_lam_rolado."',
		'".$orden_lam_hole1."',
		'".$orden_lam_hole2."',
		'".$orden_lam_abombado."',
		'".$orden_lam_otros."',
		'".$orden_lam_cantidad."',
		'".$orden_lam_utilidad."',
		'".$orden_lam_table_id."',
		'".$orden_lam_file_img."',
		'".$orden_lam_corte_plasma."',
		'".$orden_lam_soldadura_mig."'
		);";
		return $this->InitQuery($query,'INSERT');	
	}
	
	function InsertItemOrderPerf($orden_perf_id_orden,$orden_perf_material,$orden_perf_especificacion,$orden_perf_presentacion,$orden_perf_observaciones,$orden_perf_nombre_com,$orden_perf_nombre_tec,$orden_perf_largo,$orden_perf_angulos,$orden_perf_diametros,$orden_perf_radios,$orden_perf_pesou,$orden_perf_pesot,$orden_perf_valor,$orden_perf_soldadura,$orden_perf_oxicorte,$orden_perf_rolado,$orden_perf_hole1,$orden_perf_hole2,$orden_perf_otros,$orden_perf_cantidad,$orden_perf_utilidad,$orden_perf_table_id,$orden_perf_file_img,$orden_perf_corte_plasma,$orden_perf_soldadura_mig)
	{
		$query = 
		"INSERT INTO orden_perf (
		orden_perf_id_orden,
		orden_perf_material,
		orden_perf_especificacion,
		orden_perf_presentacion,
		orden_perf_observaciones,
		orden_perf_nombre_com,
		orden_perf_nombre_tec,
		orden_perf_largo,
		orden_perf_angulos,
		orden_perf_diametros,
		orden_perf_radios,
		orden_perf_pesou,
		orden_perf_pesot,
		orden_perf_valor,
		orden_perf_soldadura,
		orden_perf_oxicorte,
		orden_perf_rolado,
		orden_perf_hole1,
		orden_perf_hole2,
		orden_perf_otros,
		orden_perf_cantidad,
		orden_perf_utilidad,
		orden_perf_table_id,
		orden_perf_file_img,
		orden_perf_corte_plasma,
		orden_perf_soldadura_mig
		) VALUES (
		'".$orden_perf_id_orden."',
		'".$orden_perf_material."',
		'".$orden_perf_especificacion."',
		'".$orden_perf_presentacion."',
		'".$orden_perf_observaciones."',
		'".$orden_perf_nombre_com."',
		'".$orden_perf_nombre_tec."',
		'".$orden_perf_largo."',
		'".$orden_perf_angulos."',
		'".$orden_perf_diametros."',
		'".$orden_perf_radios."',
		'".$orden_perf_pesou."',
		'".$orden_perf_pesot."',
		'".$orden_perf_valor."',
		'".$orden_perf_soldadura."',
		'".$orden_perf_oxicorte."',
		'".$orden_perf_rolado."',
		'".$orden_perf_hole1."',
		'".$orden_perf_hole2."',
		'".$orden_perf_otros."',
		'".$orden_perf_cantidad."',
		'".$orden_perf_utilidad."',
		'".$orden_perf_table_id."',
		'".$orden_perf_file_img."',
		'".$orden_perf_corte_plasma."',
		'".$orden_perf_soldadura_mig."'
		);";
		return $this->InitQuery($query,'INSERT');	
	}
	
	
	
	function InsertItemOrderTub($orden_tub_id_orden,$orden_tub_material,$orden_tub_especificacion,$orden_tub_presentacion,$orden_tub_observaciones,$orden_tub_nombre_com,$orden_tub_nombre_tec,$orden_tub_largo,$orden_tub_angulos,$orden_tub_diametros,$orden_tub_radios,$orden_tub_pesou,$orden_tub_pesot,$orden_tub_valor,$orden_tub_soldadura,$orden_tub_oxicorte,$orden_tub_rolado,$orden_tub_otros,$orden_tub_cantidad,$orden_tub_utilidad,$orden_tub_table_id,$orden_tub_file_img,$orden_tub_corte_plasma,$orden_tub_soldadura_mig)
	{
		$query = 
		"INSERT INTO orden_tub (
		orden_tub_id_orden,
		orden_tub_material,
		orden_tub_especificacion,
		orden_tub_presentacion,
		orden_tub_observaciones,
		orden_tub_nombre_com,
		orden_tub_nombre_tec,
		orden_tub_largo,
		orden_tub_angulos,
		orden_tub_diametros,
		orden_tub_radios,
		orden_tub_pesou,
		orden_tub_pesot,
		orden_tub_valor,
		orden_tub_soldadura,
		orden_tub_oxicorte,
		orden_tub_rolado,
		orden_tub_otros,
		orden_tub_cantidad,
		orden_tub_utilidad,
		orden_tub_table_id,
		orden_tub_file_img,
		orden_tub_corte_plasma,
		orden_tub_soldadura_mig
		) VALUES (
		'".$orden_tub_id_orden."',
		'".$orden_tub_material."',
		'".$orden_tub_especificacion."',
		'".$orden_tub_presentacion."',
		'".$orden_tub_observaciones."',
		'".$orden_tub_nombre_com."',
		'".$orden_tub_nombre_tec."',
		'".$orden_tub_largo."',
		'".$orden_tub_angulos."',
		'".$orden_tub_diametros."',
		'".$orden_tub_radios."',
		'".$orden_tub_pesou."',
		'".$orden_tub_pesot."',
		'".$orden_tub_valor."',
		'".$orden_tub_soldadura."',
		'".$orden_tub_oxicorte."',
		'".$orden_tub_rolado."',
		'".$orden_tub_otros."',
		'".$orden_tub_cantidad."',
		'".$orden_tub_utilidad."',
		'".$orden_tub_table_id."',
		'".$orden_tub_file_img."',
		'".$orden_tub_corte_plasma."',
		'".$orden_tub_soldadura_mig."'
		);";
		return $this->InitQuery($query,'INSERT');	
	}
	
	function LoadOrder($ordenes_id)
	{
		$query = 
		"SELECT * FROM ordenes WHERE ordenes_id = '".$ordenes_id."' LIMIT 1;";
		return $this->InitQuery($query,'SELECT_S');	
	}
	
	function LoadOrderProducto($linea,$orden_id)
	{
		$query = 
		"SELECT * FROM orden_".$linea." WHERE orden_".$linea."_id_orden = '".$orden_id."';";
		return $this->InitQuery($query,'SELECT_M');
	}
	//Ubicar Precios - lAMINAS 
	function LoadPriceId($linea,$id)
	{
		$query = 
		"SELECT " .$linea."_guia_precio_id FROM ".$linea."_guia
		WHERE ".$linea."_guia_id = ".$id." LIMIT 1";
		return $this->InitQuery($query,'SELECT_S');	
	}
	function LoadPrice($id)
	{
		$query = 
		"SELECT valor FROM precios
		WHERE id= ".$id." LIMIT 1";
		return $this->InitQuery($query,'SELECT_S');	
	}

	

}