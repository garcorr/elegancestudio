document.addEventListener("DOMContentLoaded", function() {
    const reveal = () => {
        const reveals = document.querySelectorAll(".reveal");
        
        reveals.forEach((element) => {
            const windowHeight = window.innerHeight;
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;

            if (elementTop < windowHeight - elementVisible) {
                element.classList.add("active");
            }
        });
    };
    window.addEventListener("scroll", reveal);
    reveal();
});

function filterServices(category, e) {
    const btns = document.querySelectorAll('.filter-btn');
    btns.forEach(btn => btn.classList.remove('active'));
    
    if(e) {
        e.currentTarget.classList.add('active');
    }

    const rows = document.querySelectorAll('.service-row');
    rows.forEach(row => {
        if (category === 'all' || row.classList.contains(category)) {
            row.style.display = 'block';
            setTimeout(() => { row.style.opacity = '1'; }, 10);
        } else {
            row.style.opacity = '0';
            setTimeout(() => { row.style.display = 'none'; }, 300);
        }
    });
}

window.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const cat = params.get('cat');
    if (cat) {
        const btn = Array.from(document.querySelectorAll('.filter-btn'))
                         .find(b => b.getAttribute('onclick').includes(`'${cat}'`));
        if (btn) btn.click();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const alerta = document.getElementById('mensaje-exito');
    
    if (alerta) {
        setTimeout(() => {

            alerta.style.transition = "all 0.6s ease";
            alerta.style.opacity = "0";
            alerta.style.transform = "translateY(-10px)";
            alerta.style.maxHeight = "0";
            alerta.style.margin = "0";
            alerta.style.padding = "0";
            alerta.style.border = "none";

            setTimeout(() => {
                alerta.remove();
            }, 600);
        }, 3000);
    }
});


function confirmarCancelacion(id) {
    const btn = document.getElementById('btn-cancel-' + id);
    const form = document.getElementById('form-cancelar-' + id);

    // Si es la primera vez que hace clic
    if (!btn.classList.contains('confirmando')) {
        btn.classList.add('confirmando');
        btn.innerHTML = "<i class='fas fa-exclamation-triangle'></i> ¿Seguro?";
        btn.style.backgroundColor = "#e74c3c";
        btn.style.color = "white";
        
        // Si no hace clic otra vez en 3 segundos, vuelve a la normalidad
        setTimeout(() => {
            btn.classList.remove('confirmando');
            btn.innerHTML = "<i class='fas fa-times'></i> Cancelar";
            btn.style.backgroundColor = "transparent";
            btn.style.color = "#e74c3c";
        }, 3000);
    } else {
        
        form.submit();
    }
}

