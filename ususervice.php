<!DOCTYPE html>
<html>
<head>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- jQuery library -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>

    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>

<h2>Crear usuario</h2>

<form id="userForm" method="post" class="m-5">
    <div class="form-row">
        <div class="col">
            <input type="text" class="form-control" id="email" placeholder="Correo Electrónico" name="email">
        </div>
        <div class="col">
            <input type="password" class="form-control" placeholder="Contraseña"  name="password" id="password">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="Nombre"  name="name" id="name">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="DNI"  name="dni" id="dni">
        </div>
    </div>
    <div class="form-row mt-3">
        <div class="col">
            <input type="text" class="form-control" placeholder="Dirección"  name="address" id="address">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="Código postal"  name="cp" id="cp">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="Ciudad"  name="ciudad" id="ciudad">
        </div>
    </div>
    <input type="hidden" id="formMode" value="0"> <!-- 0 for create, 1 for update -->
    <input type="submit" id="submitButton" class="btn btn-success mt-3" value="Crear">
</form>
<table id="usersTable" class="table table-striped m-2">
    <thead>
        <tr>
            <th>Email</th>
            <th>Contraseña</th>
            <th>Nombre</th>
            <th>DNI</th>
            <th>Dirección</th>
            <th>Código Postal</th>
            <th>Ciudad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        
    </tbody>
</table>

<script>
$(document).ready(function(){
    $.ajax({
        url: 'process.php',
        type: 'post',
        data: {action: 'read'},
        success: function(response){
            let resp = JSON.parse(response);
            let users = resp.users;

            // Limpiar la tabla
            $('#usersTable tbody').empty();

            // Llenar la tabla con los datos de los usuarios
            $.each(users, function(i, user){
                let rowHtml = '<tr>' +
                    '<td>' + user.ti_user + '</td>' +
                    '<td>' + user.ti_password + '</td>' +
                    '<td>' + user.ti_name + '</td>' +
                    '<td>' + user.ti_dni + '</td>' +
                    '<td>' + user.ti_address + '</td>' +
                    '<td>' + user.ti_cp + '</td>' +
                    '<td>' + user.ti_city + '</td>' +
                    '<td><button class="editButton">Editar</button> <button class="deleteButton">Borrar</button></td>' +
                    '</tr>';
                $('#usersTable tbody').append(rowHtml);
            });
        }
    });
});

$("#userForm").on('submit', function(e) {
    e.preventDefault();

    let formMode = $('#formMode').val();
    let action = formMode == '0' ? 'create' : 'update';
    let email = $('#email').val();
    let name = $('#name').val();
    let password = $('#password').val();
    let dni = $('#dni').val();
    let address = $('#address').val();
    let cp = $('#cp').val();
    let ciudad = $('#ciudad').val();

    $.ajax({
        url: 'process.php',
        type: 'post',
        data: {
            action: action,
            email: email,           
            name: name,
            password: password,
            dni: dni,
            address : address,
            cp: cp,
            ciudad: ciudad
        },
        success: function(response){
            let resp = JSON.parse(response);

            // If the user was successfully created, add a new row to the table
            if (resp.message == 'Usuario creado exitosamente.')
            {
                let rowHtml = '<tr>' +
                    '<td>' + email + '</td>' +
                    '<td>' + password + '</td>' +
                    '<td>' + name + '</td>' +
                    '<td>' + dni + '</td>' +
                    '<td>' + address + '</td>' +
                    '<td>' + cp + '</td>' +
                    '<td>' + ciudad + '</td>' +
                    '<td><button class="editButton">Editar</button> <button class="deleteButton">Borrar</button></td>' +
                    '</tr>';
                $('#usersTable tbody').append(rowHtml);
            }

            // Reset the form and change the form mode and submit button text back to 'Create'
            $('#userForm')[0].reset();
            $('#formMode').val('0');
            $('#submitButton').val('Crear');

            alert(resp.message);
        }
    });
});

$('#usersTable').on('click', '.editButton', function(){
    let row = $(this).closest('tr');
    let email = row.find('td:nth-child(1)').text();
    let password = row.find('td:nth-child(2)').text();
    let name = row.find('td:nth-child(3)').text();
    let dni = row.find('td:nth-child(4)').text();
    let address = row.find('td:nth-child(5)').text();
    let cp = row.find('td:nth-child(6)').text();
    let ciudad = row.find('td:nth-child(7)').text();

    // now fill the form with the data
    $('#formMode').val('1'); // switch to update mode
    $('#submitButton').val('Actualizar'); // change the submit button text
    $('#email').val(email);
    $('#password').val(password);
    $('#name').val(name);
    $('#dni').val(dni);
    $('#address').val(address);
    $('#cp').val(cp);
    $('#ciudad').val(ciudad);
});
</script>
</body>
</html>
