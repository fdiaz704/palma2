<?php 

class respuestas{

    public  $response = [
        'status' => "ok",
        "result" => array()
    ];

    public function error_400($valor = "Solicitud incorrecta: el cliente envió una solicitud no válida, como falta de cuerpo o parámetro de solicitud requeridoo"){
        $this->response['status'] = "error";
        $this->response['result'] = array(
            "error_id" => "400",
            "error_msg" => $valor
        );
        return $this->response;
    }

    public function error_401($valor = "No autorizado"){
        $this->response['status'] = "error";
        $this->response['result'] = array(
            "error_id" => "401",
            "error_msg" => $valor
        );
        return $this->response;
    }

    public function error_403($valor = "Prohibido"){
        $this->response['status'] = "error";
        $this->response['result'] = array(
            "error_id" => "403",
            "error_msg" => "cliente autenticado pero no tiene permiso para acceder al recurso solicitado"
        );
        return $this->response;
    }

    public function error_404($valor = "El recurso solicitado no existe"){
        $this->response['status'] = "No encontrado";
        $this->response['result'] = array(
            "error_id" => "404",
            "error_msg" => $valor
        );
        return $this->response;
    }

    public function error_405($valor = "Metodo no permitido"){
        $this->response['status'] = "error";
        $this->response['result'] = array(
            "error_id" => "405",
            "error_msg" => $valor
        );
        return $this->response;
    }

    public function error_200($valor = "Datos incorrectos"){
        $this->response['status'] = "error";
        $this->response['result'] = array(
            "error_id" => "200",
            "error_msg" => $valor
        );
        return $this->response;
    }


    public function error_500($valor = "Error interno del servidor"){
        $this->response['status'] = "error";
        $this->response['result'] = array(
            "error_id" => "500",
            "error_msg" => $valor
        );
        return $this->response;
    }

}

?>