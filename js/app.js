const membresia = document.getElementById('membresia');
const mensualidad = document.getElementById('mensualidad');

if(membresia){

    membresia.addEventListener('change', () => {

        const precio =
        membresia.options[membresia.selectedIndex]
        .getAttribute('data-precio');

        mensualidad.value = precio;
    });

}