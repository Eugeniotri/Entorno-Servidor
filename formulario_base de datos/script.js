//nombre
const nombreInput = document.getElementById("nombre_completo");
const errorNombre = document.getElementById("error_nombre");
//email
const emailInput = document.getElementById("email");
const errorEmail = document.getElementById("error_email");
//telefono
const telefonoInput = document.getElementById("telefono");
const errorTelefono = document.getElementById("error_telefono");
//fecha
const fechaInput = document.getElementById("fecha_nacimiento");
const errorFecha = document.getElementById("error_fecha_nacimiento");
//genero como es un radio dentro
const errorGenero = document.getElementById("error_genero");
//pais
const paisInput = document.getElementById("pais");
const errorPais = document.getElementById("error_pais");
// checkbox
const terminosInput = document.getElementById("terminos");
const errorTerminos = document.getElementById("error_terminos");

document.getElementById("form_inscripciones").addEventListener("submit", (event) => {
    event.preventDefault();

    let hayErrores = false;
    //VALIDO NOMBRE
    let nombre = nombreInput.value.trim();
    errorNombre.textContent = "";

    if (nombre.length < 3) {
        errorNombre.textContent = "El nombre debe tener al menos 3 caracteres"
        nombreInput.classList.add("error");
        hayErrores = true;
    } else {
        nombreInput.classList.remove("error");
    }
    //VALIDO EMAIL
    let email = emailInput.value.trim();

    errorEmail.textContent = "";

    let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!regexEmail.test(email)) {
        errorEmail.textContent = "El email no es válido";
        emailInput.classList.add("error");
        hayErrores = true;
    } else {
        emailInput.classList.remove("error");
    }

    //VALIDO TELEFONO

    let telefono = telefonoInput.value.trim();

    errorTelefono.textContent = "";

    let regexTelefono = /^[0-9]+$/;

    if (telefono !== "" && !regexTelefono.test(telefono)) {
        errorTelefono.textContent = "El teléfono solo debe contener números";
        telefonoInput.classList.add("error");
        hayErrores = true;
    } else {
        telefonoInput.classList.remove("error");
    }

    //VALIDO FECHA
    let fecha = fechaInput.value;

    errorFecha.textContent = "";

    if (fecha === "") {
        errorFecha.textContent = "La fecha es obligatoria";
        fechaInput.classList.add("error");
        hayErrores = true;
    } else {
        fechaInput.classList.remove("error");
    }

    //VALIDO GENERO

    let generoSeleccionado = document.querySelector('input[name="genero"]:checked');

    errorGenero.textContent = "";

    if (!generoSeleccionado) {
        errorGenero.textContent = "Debes seleccionar un género";
        hayErrores = true;
    }

    //VALIDO PAIS
    let pais = paisInput.value;

    errorPais.textContent = "";

    if (pais === "") {
        errorPais.textContent = "Debes seleccionar un país";
        paisInput.classList.add("error");
        hayErrores = true;
    } else {
        paisInput.classList.remove("error");
    }

    //VALIDO CHECKBOX

    errorTerminos.textContent = "";
    if (!terminosInput.checked) {
        errorTerminos.textContent = "Debes aceptar los términos";
        hayErrores = true;
    }


    if (!hayErrores) {
        event.target.submit();
    }

    console.log("Formulario enviado ");
});