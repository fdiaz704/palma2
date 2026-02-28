// Función para cargar los usuarios desde la base de datos
function loadUsers() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'users.php', true);
    xhr.onload = function() {
      if (xhr.status === 200) {
        var users = JSON.parse(xhr.responseText);
        var tableBody = document.querySelector('#userTable tbody');
        tableBody.innerHTML = '';
  
        users.forEach(function(user) {
          var row = document.createElement('tr');
          row.innerHTML = '<td>' + user.us_user + '</td>' +
                          '<td>' + user.us_ti_email + '</td>' +
                          '<td>' + user.us_name + '</td>' +
                          '<td>' +
                            '<button onclick="editUser(' + user.id + ')">Editar</button> ' +
                            '<button onclick="deleteUser(' + user.id + ')">Eliminar</button>' +
                          '</td>';
          tableBody.appendChild(row);
        });
      }
    };
    xhr.send();
  }
  
  // Función para agregar un usuario
  function addUser(event) {
    event.preventDefault();
    var username = document.querySelector('#username').value;
    var email = document.querySelector('#email').value;
    var name = document.querySelector('#name').value;
    var password = document.querySelector('#password').value;
    var dni = document.querySelector('#dni').value;
  
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'users.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        loadUsers();
        document.querySelector('#userForm').reset();
      }
    };
    xhr.send('us_user=' + encodeURIComponent(username) +
             '&us_ti_email=' + encodeURIComponent(email) +
             '&us_name=' + encodeURIComponent(name) +
             '&us_password=' + encodeURIComponent(password) +
             '&us_dni=' + encodeURIComponent(dni));
  }
  
  // Función para editar un usuario
  function editUser(id) {
    // Implementa la lógica para editar un usuario
    // Puedes utilizar una ventana emergente o una interfaz en la misma página
  
  }
  
  // Función para eliminar un usuario
  function deleteUser(id) {
    var xhr = new XMLHttpRequest();
    xhr.open('DELETE', 'users.php?id=' + id, true);
    xhr.onload = function() {
      if (xhr.status === 200) {
        loadUsers();
      }
    };
    xhr.send();
  }
  
  // Carga los usuarios al cargar la página
  window.onload = function() {
    loadUsers();
    document.querySelector('#userForm').addEventListener('submit', addUser);
  };
  