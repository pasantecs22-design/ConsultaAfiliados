const BASE_URL = (document.body && document.body.dataset && document.body.dataset.baseUrl) ? document.body.dataset.baseUrl : '/';
function apiUrl(path) {
    // normaliza y concatena sin duplicar barras
    const base = BASE_URL.endsWith('/') ? BASE_URL : BASE_URL + '/';
    return base + path.replace(/^\/+/, '');
}

const buttons = document.querySelectorAll(".card-buttons button");
const sections = document.querySelectorAll(".card-section");
const card = document.querySelector(".card");

const handleButtonClick = (e) => {
    const targetSection = e.target.getAttribute("data-section");
    const section = document.querySelector(targetSection);
    targetSection !== "#about"
        ? card.classList.add("is-active")
        : card.classList.remove("is-active");
    card.setAttribute("data-state", targetSection);
    sections.forEach((s) => s.classList.remove("is-active"));
    buttons.forEach((b) => b.classList.remove("is-active"));
    e.target.classList.add("is-active");
    section.classList.add("is-active");
};

buttons.forEach((btn) => {
    btn.addEventListener("click", handleButtonClick);
});
$(document).ready(function () {
    $('#consultar').click(function () {
        var searchmatafiliado = $('#searchmatafiliado').val().trim();
        if (!/^\d{3,20}$/.test(searchmatafiliado)) {
            Swal.fire({
                icon: "warning",
                title: "Dato inválido",
                text: "Ingresa un número válido (mínimo 3 dígitos)."
            });
            return;
        }
        $.ajax({
            url: apiUrl('controller/afiliadoController.php?op=consultafiliado'),
            type: 'POST',
            data: { searchmatafiliado: searchmatafiliado },
            dataType: 'json',
            success: function (response) {
                if (!response || response.status !== "ok") {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: response && response.message ? response.message : "No se encontró afiliación."
                    });
                    return;
                }

                var data = response.data;
                swal.fire({
                    icon: "success",
                    title: "Afiliación vigente",
                    showConfirmButton: false,
                    timer: 1500
                });

                $('#stepone').hide();
                $('#steptwo').show();

                $('#nomafiliado').text(data.nombre);
                $('#nombreafi').text(data.nombre);

                $('#nitafiliado').text("NIT: " + data.nit);

                $('#estadoafi').text(data.estado_afiliacion);
                $('#matfiliado').text(data.matricula);
                $('#tporganizacion').text(data.tipo_organizacion);
                $('#afiemail').text(data.correo);

                document.querySelector(".qrImage").innerHTML = '';

                // Aquí generamos el código QR basado en el NIT del afiliado
                var qrcodeContainer = document.createElement('div');
                new QRCode(qrcodeContainer, {
                    text: data.url,
                    width: 189,
                    height: 189,
                    colorDark: "#000",
                    colorLight: "#fff",
                    correctLevel: QRCode.CorrectLevel.H
                });

                // Añadir el contenedor del QR directamente donde quieras mostrarlo
                document.querySelector(".qrImage").appendChild(qrcodeContainer);

                // Esperar a que se genere el QR y luego mostrarlo en la imagen
                setTimeout(() => {
                    var qrImgElement = qrcodeContainer.querySelector('img');
                    if (qrImgElement) {
                        var imgSrc = qrImgElement.getAttribute('src');
                        $('#qrImage').attr('src', imgSrc).show(); // .show() en caso de que esté oculto
                    }
                    // Asegúrate de tener una etiqueta <img> con este ID en tu HTML
                    $('#qrImage').attr('src', imgSrc);
                }, 500);



            },
            error: function (jqXHR, textStatus, errorThrown) {
                var message = "No se encontró afiliación.";
                if (jqXHR && jqXHR.responseJSON && jqXHR.responseJSON.message) {
                    message = jqXHR.responseJSON.message;
                }
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: message
                });
            }
        });
    });

    document.getElementById('descargarImagen').addEventListener('click', function () {
        html2canvas(document.querySelector("#contenidoParaConvertir")).then(canvas => {
            // Crear un elemento de enlace para iniciar la descarga
            var enlace = document.createElement('a');
            enlace.download = 'contenido-capturado.png'; // Nombre del archivo para la imagen descargada
            enlace.href = canvas.toDataURL('image/png'); // Convertir el canvas a una URL de datos en formato PNG
            enlace.click(); // Hacer clic en el enlace para descargar la imagen
        }).catch(err => {
            console.error('Error al capturar la imagen:', err);
        });
    });


});





