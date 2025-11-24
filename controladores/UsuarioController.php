<?php
require_once __DIR__ . "/../modelos/UsuarioModel.php";

class UsuarioController {

    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }

    public function registrarUsuario($datos) {

        try {
            // ENCRIPTAR CONTRASEÑA
            $passEncriptada = password_hash($datos['password'], PASSWORD_DEFAULT);
    
            $resultado = $this->usuarioModel->registrar(
                $datos['nombre'],
                $datos['correo'],
                $passEncriptada,
                $datos['rol']
            );
    
            if ($resultado) {
                return [
                    "estado" => "ok",
                    "mensaje" => "Registro exitoso. ¡Ya puedes iniciar sesión!"
                ];
            } else {
                return [
                    "estado" => "error",
                    "mensaje" => "No se pudo registrar el usuario."
                ];
            }
    
        } catch (mysqli_sql_exception $e) {
    
            if ($e->getCode() === 1062) {
                return [
                    "estado" => "error",
                    "mensaje" => "El correo ya está registrado."
                ];
            }
    
            return [
                "estado" => "error",
                "mensaje" => "Error inesperado: " . $e->getMessage()
            ];
        }
    }
    
    public function login($correo, $password) {
        $usuario = $this->usuarioModel->buscarPorCorreo($correo);
    
        if ($usuario && password_verify($password, $usuario["contraseña"])) {
            return $usuario;
        }
    
        return false;
    }
    

}
?>
