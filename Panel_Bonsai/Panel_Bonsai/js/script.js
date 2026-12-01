let n=document.getElementById('nombre'); 
 let p=document.getElementById('precio');
 let d=document.getElementById('detalle');
 
function ver(){
 document.getElementById('tx-nombre').textContent = n.value || "Nombre del producto";
 document.getElementById('tx-precio').textContent = "S/ "+(p.value || "0.00");
 document.getElementById('tx-detalle').textContent = d.value || "Aqui va la descripcion";
}
n.oninput=ver;
p.oninput=ver;
d.oninput=ver;

let archivo = document.getElementById("imagen");
let url = document.getElementById("imagen_url");
let img = document.getElementById("src-imagen");

// Archivo: lo lee como base64 y lo pone en la img, sin subirlo
archivo.onchange = function () {
    let f = archivo.files[0];
    if (!f) return;

    let lector = new FileReader();
    lector.onload = function (e) {
        img.src = e.target.result;
    };
    lector.readAsDataURL(f);
};

// Link: cada tecla actualiza el src
url.oninput = function () {
    img.src = url.value;
};
