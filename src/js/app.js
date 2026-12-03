// Validacion de los formularios: que los campos obligatorios no esten vacios
// solo se aplica a los formularios que tienen data-validar
var formularios = document.querySelectorAll("form[data-validar]");

formularios.forEach(function (form) {
  form.addEventListener("submit", function (e) {
    var correcto = true;
    // Cogemos todos los campos con required
    var campos = form.querySelectorAll("[required]");

    campos.forEach(function (campo) {
      if (campo.value.trim() == "") {
        // Si esta vacio se marca en rojo
        campo.classList.add("is-invalid");
        correcto = false;
      } else {
        campo.classList.remove("is-invalid");
      }
    });

    // En el registro las dos contraseñas tienen que ser iguales
    var pass1 = form.querySelector("#password");
    var pass2 = form.querySelector("#password2");
    if (pass1 && pass2 && pass1.value != pass2.value) {
      pass2.classList.add("is-invalid");
      correcto = false;
    }

    // Si algo esta mal no se envia el formulario
    if (!correcto) {
      e.preventDefault();
      alert("Revisa los campos marcados en rojo");
    }
  });
});

// Confirmacion antes de borrar una tarea
// el texto del aviso esta en el data-confirmar del formulario
var formsBorrar = document.querySelectorAll("form[data-confirmar]");

formsBorrar.forEach(function (form) {
  form.addEventListener("submit", function (e) {
    // Si pulsa cancelar no se borra nada
    if (!confirm(form.dataset.confirmar)) {
      e.preventDefault();
    }
  });
});
