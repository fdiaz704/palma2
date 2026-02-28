<?php
    include 'dbConfig.php';
    
    $action = $_POST['action'];
    
    switch ($action) {
        case 'create':
            $email = $_POST['email'];      
            $password = $_POST['password'];
            $name = $_POST['name'];
            $dni = $_POST['dni'];
            $address = $_POST['address'];
            $cp = $_POST['cp'];
            $ciudad = $_POST['ciudad'];

            $sql = "INSERT INTO TITULARES (ti_user, ti_password, ti_name, ti_dni, ti_address, ti_cp, ti_city) VALUES ('$email','$password' ,'$name' ,'$dni' ,'$address','$cp','$ciudad' )";
    
            if ($conn->query($sql) === TRUE) {
                $response = ['message' => 'Usuario creado exitosamente.'];
            } else {
                $response = ['message' => 'Error: ' . $conn->error];
            }
    
            break;
            case 'read':
                $sql = "SELECT ti_user, ti_password, ti_name, ti_dni, ti_address, ti_cp, ti_city FROM TITULARES";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    // convertir el resultado en un arreglo
                    $users = array();
                    while($row = $result->fetch_assoc()) {
                        $users[] = $row;
                    }
                    $response = ['users' => $users];
                } else {
                    $response = ['message' => 'No se encontraron usuarios.'];
                }
            
                break;
            
                case 'update':
                    $email = $_POST['email']; // Este es el correo electrónico original para identificar la fila
                    $new_email = $_POST['email']; // Nuevos valores para actualizar
                    $password = $_POST['password'];
                    $name = $_POST['name'];
                    $dni = $_POST['dni'];
                    $address = $_POST['address'];
                    $cp = $_POST['cp'];
                    $ciudad = $_POST['ciudad'];
                
                    $sql = "UPDATE TITULARES SET ti_user='$email', ti_password='$password', ti_name='$name', ti_dni='$dni', ti_address='$address', ti_cp='$cp', ti_city='$ciudad' WHERE ti_user='$email'";
                
                    if ($conn->query($sql) === TRUE) {
                        $response = ['message' => 'Usuario actualizado exitosamente.'];
                    } else {
                        $response = ['message' => 'Error: ' . $conn->error];
                    }
                
                    break;
                
                case 'delete':
                    $email = $_POST['email']; // Este es el correo electrónico para identificar la fila
                
                    $sql = "DELETE FROM TITULARES WHERE ti_user='$email'";
                
                    if ($conn->query($sql) === TRUE) {
                        $response = ['message' => 'Usuario eliminado exitosamente.'];
                    } else {
                        $response = ['message' => 'Error: ' . $conn->error];
                    }
                
                    break;
                
    
        default:
            $response = ['message' => 'Acción no válida.'];
    }
    
    echo json_encode($response);
    
    $conn->close();
?>
