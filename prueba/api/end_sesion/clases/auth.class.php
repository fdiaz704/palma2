<?php
require_once 'conexion/conexion.php';
require_once 'respuestas.class.php';

//Heredamos  los metodos de la clase conexión
    //OJO no los metodos privados
class auth extends conexion{

    public function login($json){
        $_respuestas = new respuestas;
        $datos = json_decode($json,true);
        if(!isset($datos['UsrAPI']) || !isset($datos['APIkey']) || !isset($datos['IDlocker']) || !isset($datos['IDspace']) || !isset($datos['IDusrAPP']) || !isset($datos['trigger'])){
            return $_respuestas->error_400();
        }else{
            $UsrAPI=$datos['UsrAPI'];
            $psw =$datos['APIkey'];
            $IDlocker =$datos['IDlocker'];
            $IDspace =$datos['IDspace'];
            $IDusrAPP =$datos['IDusrAPP'];
            $trigger =$datos['trigger'];
            $datos= $this->obtenerDatosUsuario($UsrAPI);
            if($datos){
                //existe el usuario en la bbdd
                //Verificar si la contraseña coincide
                if($psw == $datos[0]['API_KEY']){
                        if($datos[0]['Estado'] == "Activo"){
                            $datos_ocupado= $this->obtenerDatosLocker($IDlocker, $IDspace);
                            if($trigger == 0){ //acción de introducir labicicleta
                                if($datos_ocupado){
                                    if($datos_ocupado =="Error"){
                                        //Eror, dirección solicitada no existente
                                        return $_respuestas->error_404("Locker Inexistente");
                                    }
                                    if(($datos_ocupado[0]["pla_status"]) == 0){ //Locker Libre o reservado, Se procede a ocupar el locker (Estado 2)
                                        //$entrada_registrada= $this->guardarEntrada($IDusrAPP, $trigger, $IDlocker, $IDspace);
                                        //$actualizar_tiempo = $this->ActualizarTiempo($IDlocker, $IDspace);
                                        //if(($entrada_registrada == 0)||($actualizar_tiempo == 0)){
                                        //    return $_respuestas->error_500("Error en el server al procesar la petición en la BBDD");
                                        //}
                                    }
                                    if(($datos_ocupado[0]["pla_status"]) == 1){ //Locker reservado o ocupado
                                        if(($datos_ocupado[0]['pla_usuario']) != "$IDusrAPP"){
                                            return $_respuestas->error_403("Otro usuario tiene la plaza reservada");
                                        }else{
                                            //$entrada_registrada= $this->guardarEntrada($IDusrAPP, $trigger, $IDlocker, $IDspace);
                                        }
                                    }
                                    if(($datos_ocupado[0]["pla_status"]) == 2){ //Locker reservado o ocupado
                                        return $_respuestas->error_400("Error, plaza ocupada");
                                    }
                                }else{
                                    return $_respuestas->error_500("...");     
                                }
                                $verificar = $this->dataLog($datos[0]['User'], 'Registro con apertura', $IDusrAPP, $IDlocker, $IDspace ); 
                                if($verificar){
                                    $Time = date("Y-m-d H:i:s");
                                    //Token almacenado
                                    $result = $_respuestas->response;
                                    $result["result"] = array(
                                        "IDlocker" => $IDlocker,
                                        "IDspace" => $IDspace,
                                        "IDusrAPP" => $IDusrAPP,
                                        "Time" => $Time,
                                        "action" => "Usuario registrado como ocupante del locker ID $IDlocker y el espacio n$IDspace. Puerta abierta"

                                    );
                                    $Apertura = $this->ejecutar_apertura($IDlocker, $IDspace);
                                    if($Apertura == 200){
                                        $entrada_registrada= $this->guardarEntrada($IDusrAPP, $trigger, $IDlocker, $IDspace);
                                        $actualizar_tiempo = $this->ActualizarTiempo($IDlocker, $IDspace);
                                        if(($entrada_registrada == 0)||($actualizar_tiempo == 0)){
                                            return $_respuestas->error_500("Error en el server al procesar la petición en la BBDD");
                                        }
                                        $pla_maintenance = $this->sum_maintenance($IDlocker, $IDspace);
                                        $trafic_API = $this->trafic_API($UsrAPI);
                                        if($pla_maintenance == 1){
                                            return $result;
                                        }else{
                                            return $_respuestas->error_500("Error en la comunicación com el servidor");
                                        }
                                    }else{

                                        //$Liberacion = $this->Error_apertura($IDlocker, $IDspace, $datos_ocupado[0]["pla_status"], $datos_ocupado[0]["pla_usuario"]);
                                        $verificar = $this->dataLog($datos[0]['User'], 'Error de primera apertura 1', $IDusrAPP, $IDlocker, $IDspace ); //crear token    
                                        return $_respuestas->error_500("Error en la apertura");
                                    }
                                }else{
                                    //Error al guardar el token
                                    return $_respuestas->error_500("Error interno, no se ha podido guardar el token");
                                }
                            }
                            if($trigger == 1){ //Apertura del locker sin modificar reserva
                                if((($datos_ocupado[0]['pla_usuario']) != "$IDusrAPP")||(($datos_ocupado[0]['pla_status']) != 2)){
                                    return $_respuestas->error_403("Otro usuario tiene la plaza reservada o el estado de la plaza no es OCUPADO");
                                }else{
                                    $verificar = $this->dataLog($datos[0]['User'], 'Apertura simple', $IDusrAPP, $IDlocker, $IDspace );
                                    if($verificar){
                                        $Time = date("Y-m-d H:i:s");
                                        $result = $_respuestas->response;
                                        $result["result"] = array(
                                            "IDlocker" => $IDlocker,
                                            "IDspace" => $IDspace,
                                            "IDusrAPP" => $IDusrAPP,
                                            "Time" => $Time,
                                            "action" => "Puerta del locker ID $IDlocker y espacio n$IDspace  abierta al usuario $IDusrAPP porque es el propietario del locker en este momento"
                                        );
                                        $Apertura = $this->ejecutar_apertura($IDlocker, $IDspace);
                                        if($Apertura == 200){
                                            $entrada_registrada= $this->guardarEntrada($IDusrAPP, $trigger, $IDlocker, $IDspace);
                                            $pla_maintenance = $this->sum_maintenance($IDlocker, $IDspace);
                                            $trafic_API = $this->trafic_API($UsrAPI);
                                            if($pla_maintenance == 1){
                                                return $result;
                                            }else{
                                                return $_respuestas->error_500("Error en la comunicación com el servidor");
                                            }
                                        }else{
                                            //$Liberacion = $this->Error_apertura($IDlocker, $IDspace, $datos_ocupado[0]["pla_status"], $datos_ocupado[0]["pla_usuario"]);
                                            $verificar = $this->dataLog($datos[0]['User'], 'Error en la apertura simple', $IDusrAPP, $IDlocker, $IDspace ); //crear token    
                                            return $_respuestas->error_500("Error en la apertura simple");     
                                        }
                                    }else{
                                        //Error al guardar el token
                                        return $_respuestas->error_500("Error interno, no se ha podido guardar el token");
                                    }
                                }

                            }
                            if($trigger == 2){//Finalización de estancia o Finalización reserva en el locker
                                if(($datos_ocupado[0]['pla_usuario']) != "$IDusrAPP"){
                                    return $_respuestas->error_400("Intentando finalizar sesión de otro usuario o de una plaza ya vacia");
                                    
                                }else{
                                    $Liberacion = $this->Liberacion_locker($IDlocker, $IDspace);
                                    if($Liberacion){
                                        $Time = date("Y-m-d H:i:s");
                                        $verificar = $this->dataLog($datos[0]['User'], 'Final de uso', $IDusrAPP, $IDlocker, $IDspace); 
                                        $result = $_respuestas->response;
                                        $result["result"] = array(
                                            "IDlocker" => $IDlocker,
                                            "IDspace" => $IDspace,
                                            "IDusrAPP" => $IDusrAPP,
                                            "Time" => $Time,
                                            "action" => "Usuario dado de baja en el locker ID $IDlocker y el espacio n$IDspace"
                                        );
                                        $trafic_API = $this->trafic_API($UsrAPI);
                                        return $result;
                                    }
                                }
                            }else{
                            }
                        }else{
                            return $_respuestas->error_403("Usuario dado de baja");
                        }
                    }else{
                        return $_respuestas->error_404("Pasword no valida"); //Contraseña no valida
                    }     
            }else{
                return $_respuestas->error_404("Usuario $UsrAPI inexistente"); //no existe el usuario en la BBDD
            }
        }
    }

    private function obtenerDatosUsuario($nombre_Usr){
        $query ="SELECT User, Pasword, Estado, id, API_KEY FROM API_usr WHERE User = '$nombre_Usr'";
        $datos = parent::obtenerDatos($query);
        if(isset($datos[0]["User"])){
            return $datos;
        }else{
            return 0;
        }
    }

    //Miramos que el locker no esté ocupado

    private function obtenerDatosLocker($codigolocker, $Plaza){
        $error = "Error";
        $query ="SELECT pla_status, pla_usuario FROM PLAZAS WHERE pla_apbid = '$codigolocker' AND pla_id = '$Plaza'";
        $datos_ocupado = parent::obtenerDatos($query);
        $vacio = empty($datos_ocupado);
        if($vacio){
            return $error;
        }
        if((($datos_ocupado[0]["pla_status"]) == 0) || ($datos_ocupado[0]["pla_status"]) == 1 || ($datos_ocupado[0]["pla_status"]) == 2 ){
            //Locker solicitado Libre
            return $datos_ocupado;
        }else{
            return $error;
        }

    }


    private function ejecutar_apertura($codigolocker, $Plaza){
        $query ="SELECT pla_url FROM PLAZAS WHERE pla_apbid = '$codigolocker' AND pla_id = '$Plaza'";
        $dato_url = parent::obtenerDatos($query); 

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $dato_url[0]["pla_url"]); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
        curl_setopt($ch, CURLOPT_HEADER, 0); 
        $data = curl_exec($ch);
        $response = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($response);  

    }

    private function ActualizarTiempo($codigolocker, $Plaza){
        $date = date("Y-m-d H:i:s");
        $query = "UPDATE PLAZAS SET pla_updatetime = '$date' WHERE pla_id = '$Plaza' AND pla_apbid = '$codigolocker'";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return 1;
        }else{
            return 0;
        }
    }

    private function dataLog($User, $accion, $usr_app, $IDlocker, $IDspace ){
        
        $date = date("Y-m-d H:i:s");
        $query = "INSERT INTO DATALOG (Usuario, Fecha, Accion, Usuario_app, id_locker, id_space )VALUES('$User', '$date', '$accion', '$usr_app', '$IDlocker', '$IDspace')";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return 1;

        }else{
            return 0;
        }
    }
    

    //Guardar la entrada cuando el locker que se solicita la puerta está totamente libre

    private function guardarEntrada($Usuario, $trigger, $codigolocker, $Plaza){

        $query = "UPDATE PLAZAS SET pla_status = 2, pla_usuario = '$Usuario' WHERE pla_id = '$Plaza' AND pla_apbid = '$codigolocker'";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return $verifica;
        }else{
            return 0;
        }
    
    }

    private function Liberacion_locker($codigolocker, $Plaza){
        $date = "0000-00-00 00:00:00";
        $query = "UPDATE PLAZAS SET pla_updatetime = '$date', pla_status = 0, pla_usuario = '' WHERE pla_id = '$Plaza' AND pla_apbid = '$codigolocker'";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return 1;
        }else{
            return 0;
        }
    }

    private function Error_apertura($codigolocker, $Plaza, $Status, $UsrenBBDD){
        $query = "UPDATE PLAZAS SET pla_status = '$Status', pla_usuario = '$UsrenBBDD' WHERE pla_id = '$Plaza' AND pla_apbid = '$codigolocker'";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return 1;
        }else{
            return 0;
        }
    }

    private function sum_maintenance($IDlocker, $IDspace){
        $query = "UPDATE PLAZAS SET pla_maintenance = pla_maintenance + 1 WHERE pla_id = '$IDspace' AND pla_apbid = '$IDlocker'";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return 1;
        }else{
            return 0;
        }
    }

    private function trafic_API($UsrAPI){
        $query = "UPDATE API_usr SET cont_peticiones = cont_peticiones + 1 WHERE User = '$UsrAPI'";
        $verifica = parent::nonQuery($query);
        if($verifica){
            return 1;
        }else{
            return 0;
        }
    }
}
?>