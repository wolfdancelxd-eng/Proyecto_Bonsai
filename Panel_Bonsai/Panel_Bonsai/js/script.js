let n = document.getElementById('nombre');
let p = document.getElementById('precio');
let d = document.getElementById('detalle');

function ver() {
    document.getElementById('tx-nombre').textContent = n.value || "Nombre del producto";
    document.getElementById('tx-precio').textContent = "S/ " + (p.value || "0.00");
    document.getElementById('tx-detalle').textContent = d.value || "Aqui va la descripcion";
}
n.oninput = ver;
p.oninput = ver;
d.oninput = ver;

let archivo = document.getElementById("imagen");
let url = document.getElementById("imagen_url");
let img = document.getElementById("src-imagen");

// Archivo: redimensiona la imagen en el navegador y guarda el Base64 ligero
archivo.onchange = function () {
    let f = archivo.files[0];
    if (!f) return;

    let lector = new FileReader();
    lector.onload = function (e) {
        let imagenTemp = new Image();
        imagenTemp.onload = function () {
            const MAX_ANCHO = 800;
            let ancho = imagenTemp.width;
            let alto = imagenTemp.height;

            if (ancho > MAX_ANCHO) {
                alto = Math.round((alto * MAX_ANCHO) / ancho);
                ancho = MAX_ANCHO;
            }

            let canvas = document.createElement("canvas");
            canvas.width = ancho;
            canvas.height = alto;

            let ctx = canvas.getContext("2d");
            ctx.drawImage(imagenTemp, 0, 0, ancho, alto);

            // Genera Base64 optimizado en JPEG al 80% de calidad
            let base64Comprimido = canvas.toDataURL("image/jpeg", 0.8);

            // Actualiza la vista previa y coloca el Base64 en imagen_url para enviarlo a TiDB Cloud
            img.src = base64Comprimido;
            url.value = base64Comprimido;
            archivo.value = ""; // Evita reenviar el archivo pesado original por POST
        };
        imagenTemp.src = e.target.result;
    };
    lector.readAsDataURL(f);
};

// Link: cada tecla actualiza el src
url.oninput = function () {
    img.src = url.value;
};
