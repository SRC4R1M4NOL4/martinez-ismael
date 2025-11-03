
document.addEventListener('DOMContentLoaded', function () {
  var formulario = document.getElementById('formulario-estudiantes');
  var botonLimpiar = document.getElementById('boton-limpiar');
  var lista = document.getElementById('lista-estudiantes');
  var botonBorrarTodo = document.getElementById('boton-borrar-todo');
  var contador = document.getElementById('contador-estudiantes');

  var nombre = document.getElementById('nombre');
  var apellido = document.getElementById('apellido');
  var email = document.getElementById('email');
  var edad = document.getElementById('edad');
  var carrera = document.getElementById('carrera');

  
  var estudiantes = [];


  function actualizarContador() {
    var n = estudiantes.length;
    contador.textContent = n + (n === 1 ? ' estudiante' : ' estudiantes');
  }

  function limpiarFormulario() {
    formulario.reset();
    nombre.focus();
  }

  function validar() {
    // validaciones simples con mensajes y enfoque
    if (!nombre.value.trim()) { alert('Ingrese el nombre'); nombre.focus(); return false; }
    if (!apellido.value.trim()) { alert('Ingrese el apellido'); apellido.focus(); return false; }
    if (!email.value.trim()) { alert('Ingrese el email'); email.focus(); return false; }
    // usar validación nativa del input email
    if (!email.checkValidity()) { alert('Email inválido'); email.focus(); return false; }
    if (!edad.value) { alert('Ingrese la edad'); edad.focus(); return false; }
    var e = Number(edad.value);
    if (isNaN(e) || e < 18 || e > 100) { alert('Edad debe ser entre 18 y 100'); edad.focus(); return false; }
    if (!carrera.value) { alert('Seleccione una carrera'); carrera.focus(); return false; }
    return true;
  }

  function dibujarTabla() {
    // limpiar tabla
    lista.innerHTML = '';

    if (estudiantes.length === 0) {
      var fila = document.createElement('tr');
      var celda = document.createElement('td');
      celda.colSpan = 7;
      celda.style.textAlign = 'center';
      celda.textContent = 'No hay resultados.';
      fila.appendChild(celda);
      lista.appendChild(fila);
      actualizarContador();
      return;
    }

    estudiantes.forEach(function (est, i) {
      var fila = document.createElement('tr');
      fila.innerHTML = '<td>' + (i+1) + '</td>' +
        '<td>' + est.nombre + '</td>' +
        '<td>' + est.apellido + '</td>' +
        '<td>' + est.email + '</td>' +
        '<td>' + (est.edad || 'N/A') + '</td>' +
        '<td>' + est.carrera + '</td>' +
        '<td><button class="boton-eliminar" data-id="' + est.id + '" type="button">Eliminar</button></td>';
      lista.appendChild(fila);
    });

    actualizarContador();
  }

  // agregar estudiante
  formulario.addEventListener('submit', function (ev) {
    ev.preventDefault();
    if (!validar()) return;

    var nuevo = {
      id: Date.now(),
      nombre: nombre.value.trim(),
      apellido: apellido.value.trim(),
      email: email.value.trim(),
      edad: Number(edad.value),
      carrera: carrera.value
    };

    estudiantes.push(nuevo);
    dibujarTabla();
    limpiarFormulario();
  });

  // limpiar con botón
  botonLimpiar.addEventListener('click', function (ev) {
    ev.preventDefault(); // evitar comportamiento por si acaso
    limpiarFormulario();
  });

  // borrar todo
  botonBorrarTodo.addEventListener('click', function () {
    if (!confirm('¿Borrar todos los estudiantes?')) return;
    estudiantes = [];
    dibujarTabla();
  });

  // eliminar individual 
  lista.addEventListener('click', function (ev) {
    if (ev.target && ev.target.classList.contains('boton-eliminar')) {
      var id = Number(ev.target.getAttribute('data-id'));
      estudiantes = estudiantes.filter(function (s) { return s.id !== id; });
      dibujarTabla();
    }
  });

  // la tabla
  dibujarTabla();
});
