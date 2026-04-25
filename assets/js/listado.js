document.addEventListener("DOMContentLoaded", () => {
    // Buscamos todos los spans con la clase color-stock
    const badges = document.querySelectorAll(".color-stock");

    badges.forEach(item => {
        // Convertimos el texto a número puro
        const stock = parseInt(item.textContent.trim());

        // Quitamos clases por si acaso
        item.classList.remove('stock-rojo', 'stock-naranja', 'stock-verde');

        if (stock <= 10) {
            item.style.backgroundColor = "#ff0000"; // Rojo
            item.style.color = "#ffffff";
        } 
        else if (stock <= 50) {
            item.style.backgroundColor = "#ff8c00"; // Naranja
            item.style.color = "#ffffff";
        } 
        else {
            item.style.backgroundColor = "#28a745"; // Verde
            item.style.color = "#ffffff";
        }

        // Estilos extra por JS para asegurar que se vea como un botón/etiqueta
        item.style.padding = "2px 10px";
        item.style.borderRadius = "12px";
        item.style.fontWeight = "bold";
        item.style.display = "inline-block";
    });
});