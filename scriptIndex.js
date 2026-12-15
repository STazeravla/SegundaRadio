function openNav() {
    document.getElementById("sidebar").style.width = "280px";
    document.getElementById("main-overlay").style.display = "block";
}

function closeNav() {
    document.getElementById("sidebar").style.width = "0";
    document.getElementById("main-overlay").style.display = "none";
}

// Desplegables del menú
var dropdown = document.getElementsByClassName("dropdown-btn");
for (var i = 0; i < dropdown.length; i++) {
    dropdown[i].addEventListener("click", function() {
        this.classList.toggle("active");
        var dropdownContent = this.nextElementSibling;
        dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
    });
}

function mostrarCategoria(idCategoria) {
    const secciones = document.querySelectorAll('.product-section');
    secciones.forEach(seccion => {
        if (idCategoria === 'todas') {
            seccion.style.display = 'block';
        } else {
            seccion.style.display = (seccion.id === idCategoria) ? 'block' : 'none';
        }
    });
    closeNav();
}

// Cargar catálogo dinámico
document.addEventListener('DOMContentLoaded', function() {
    fetch('./get_radios.php')
        .then(response => response.json())
        .then(data => {
            console.log(data); // Añadido console.log para depurar los datos cargados
            renderizarRadios(data);
        })
        .catch(error => console.error('Error cargando el JSON:', error));
});

function renderizarRadios(radios) {
    const contenedorDestacados = document.getElementById('grid-destacados');
    if (contenedorDestacados) contenedorDestacados.innerHTML = '';

    const secciones = document.querySelectorAll('.product-section .products-grid');
    secciones.forEach(sec => sec.innerHTML = '');

    radios.forEach(radio => {
        const imagenPrincipal = (radio.imagenes && radio.imagenes.length > 0) 
            ? radio.imagenes[0].replace(/\\/g, '/') // Corrección de barras invertidas
            : (radio.imagen || '');

        const tarjetaHTML = `
            <article class="product-card ${radio.destacado ? 'featured' : ''}">
                <div class="product-image">
                    <img src="${imagenPrincipal}" alt="${radio.titulo}">
                    ${radio.estado ? `<span class="status-tag nuevo">${radio.estado}</span>` : ''}
                </div>
                <div class="product-info">
                    <h3>${radio.titulo}</h3>
                    <p class="price">${radio.precio}</p>
                    <a href="http://segundaradio.com/detalle.html?id=${radio.id}" class="btn-detail">Ver Equipo</a>
                </div>
            </article>
        `;

        if (radio.destacado && contenedorDestacados) {
            contenedorDestacados.insertAdjacentHTML('beforeend', tarjetaHTML);
        }

        if (radio.categoria) {
            const seccionCategoria = document.querySelector(`#${radio.categoria.replace(/\s+/g, '').toLowerCase()} .products-grid`);
            if (seccionCategoria) {
                seccionCategoria.insertAdjacentHTML('beforeend', tarjetaHTML);
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const inputBuscador = document.getElementById('buscador');
    if (inputBuscador) {
        inputBuscador.addEventListener('input', function(e) {
            const busqueda = e.target.value.toLowerCase();
            const tarjetas = document.querySelectorAll('.product-card');

            tarjetas.forEach(tarjeta => {
                const titulo = tarjeta.querySelector('h3').innerText.toLowerCase();
                if (titulo.includes(busqueda)) {
                    tarjeta.style.display = 'block';
                } else {
                    tarjeta.style.display = 'none';
                }
            });
        });
    }
});

// Desplegables del menú
var dropdown = document.getElementsByClassName("dropdown-btn");
for (var i = 0; i < dropdown.length; i++) {
    dropdown[i].addEventListener("click", function() {
        this.classList.toggle("active");
        var dropdownContent = this.nextElementSibling;
        dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
    });
}

function mostrarCategoria(idCategoria) {
    const secciones = document.querySelectorAll('.product-section');
    secciones.forEach(seccion => {
        if (idCategoria === 'todas' || idCategoria === 'todos') {
            seccion.style.display = 'block';
        } else {
            seccion.style.display = (seccion.id === idCategoria) ? 'block' : 'none';
        }
    });
    closeNav();
}

// Cargar catálogo dinámico
document.addEventListener('DOMContentLoaded', function() {
    fetch('./get_radios.php')
        .then(response => response.json())
        .then(data => {
            console.log(data); // Añadido console.log para depurar los datos cargados
            renderizarRadios(data);
        })
        .catch(error => console.error('Error cargando el JSON:', error));
});

function renderizarRadios(radios) {
    const contenedorDestacados = document.getElementById('grid-destacados');
    if (contenedorDestacados) contenedorDestacados.innerHTML = '';

    const secciones = document.querySelectorAll('.product-section .products-grid');
    secciones.forEach(sec => sec.innerHTML = '');

    radios.forEach(radio => {
        const imagenPrincipal = (radio.imagenes && radio.imagenes.length > 0) 
            ? radio.imagenes[0].replace(/\\/g, '/') // Corrección de barras invertidas
            : (radio.imagen || '');

        const tarjetaHTML = `
            <article class="product-card ${radio.destacado ? 'featured' : ''}">
                <div class="product-image">
                    <img src="${imagenPrincipal}" alt="${radio.titulo}">
                    ${radio.estado ? `<span class="status-tag nuevo">${radio.estado}</span>` : ''}
                </div>
                <div class="product-info">
                    <h3>${radio.titulo}</h3>
                    <p class="price">${radio.precio}</p>
                    <a href="https://segundaradio.42web.io/detalle.html?id=${radio.id}" class="btn-detail">Ver Equipo</a>
                </div>
            </article>
        `;

        if (radio.destacado && contenedorDestacados) {
            contenedorDestacados.insertAdjacentHTML('beforeend', tarjetaHTML);
        }

        if (radio.categoria) {
            const seccionCategoria = document.querySelector(`#${radio.categoria.replace(/\s+/g, '').toLowerCase()} .products-grid`);
            if (seccionCategoria) {
                seccionCategoria.insertAdjacentHTML('beforeend', tarjetaHTML);
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const inputBuscador = document.getElementById('buscador');
    if (inputBuscador) {
        inputBuscador.addEventListener('input', function(e) {
            const busqueda = e.target.value.toLowerCase();
            const tarjetas = document.querySelectorAll('.product-card');

            tarjetas.forEach(tarjeta => {
                const titulo = tarjeta.querySelector('h3').innerText.toLowerCase();
                if (titulo.includes(busqueda)) {
                    tarjeta.style.display = 'block';
                } else {
                    tarjeta.style.display = 'none';
                }
            });
        });
    }
});

// Recorte inteligente y fondo transparente para unir el logo directamente al header
function autoCropLogo() {
    const logoImgs = document.querySelectorAll('.logo img, .footer-logo');
    if (!logoImgs.length) return;

    try {
        const cached = sessionStorage.getItem('sr_transparent_logo_v4');
        if (cached) {
            logoImgs.forEach(img => { img.src = cached; });
            return;
        }
    } catch(e) {}

    const img = new Image();
    img.src = 'Assets/Img/logo.webp';
    img.onload = function() {
        try {
            const canvas = document.createElement('canvas');
            canvas.width = img.naturalWidth;
            canvas.height = img.naturalHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0);

            const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const d = imgData.data;
            let minX = canvas.width, minY = canvas.height, maxX = 0, maxY = 0;

            // 1. Detectar el rectángulo del contenido del logo (excluyendo el lienzo blanco exterior)
            for (let y = 0; y < canvas.height; y++) {
                for (let x = 0; x < canvas.width; x++) {
                    const i = (y * canvas.width + x) * 4;
                    const r = d[i], g = d[i + 1], b = d[i + 2], a = d[i + 3];
                    if (a > 20 && (r < 245 || g < 245 || b < 245)) {
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                    }
                }
            }

            if (maxX > minX && maxY > minY) {
                const w = maxX - minX + 1;
                const h = maxY - minY + 1;

                const cropCanvas = document.createElement('canvas');
                cropCanvas.width = w;
                cropCanvas.height = h;
                const cropCtx = cropCanvas.getContext('2d');
                cropCtx.drawImage(canvas, minX, minY, w, h, 0, 0, w, h);

                const cropData = cropCtx.getImageData(0, 0, w, h);
                const cd = cropData.data;

                // 2. Muestrear el color de fondo azul en las 4 esquinas del corte
                const cornerIndices = [
                    0,
                    (w - 1) * 4,
                    ((h - 1) * w) * 4,
                    ((h - 1) * w + (w - 1)) * 4
                ];

                let bgR = 0, bgG = 0, bgB = 0;
                cornerIndices.forEach(idx => {
                    bgR += cd[idx];
                    bgG += cd[idx + 1];
                    bgB += cd[idx + 2];
                });
                bgR = Math.round(bgR / 4);
                bgG = Math.round(bgG / 4);
                bgB = Math.round(bgB / 4);

                // 3. Volver transparente el fondo azul para eliminar por completo cualquier efecto de botón/recuadro
                for (let i = 0; i < cd.length; i += 4) {
                    const r = cd[i], g = cd[i + 1], b = cd[i + 2];
                    const dist = Math.sqrt((r - bgR) ** 2 + (g - bgG) ** 2 + (b - bgB) ** 2);

                    if (dist < 24) {
                        cd[i + 3] = 0; // Transparente total
                    } else if (dist < 46) {
                        // Suavizado anti-aliasing en los contornos
                        const factor = (dist - 24) / 22;
                        cd[i + 3] = Math.round(cd[i + 3] * factor);
                    }
                }

                cropCtx.putImageData(cropData, 0, 0);

                const dataUrl = cropCanvas.toDataURL('image/png');
                try {
                    sessionStorage.setItem('sr_transparent_logo_v4', dataUrl);
                } catch(e) {}

                logoImgs.forEach(el => { el.src = dataUrl; });
            }
        } catch(err) {
            console.warn('AutoCrop logo warning:', err);
        }
    };
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', autoCropLogo);
} else {
    autoCropLogo();
}