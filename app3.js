const cl = document.getElementById('cl');
const cb = document.getElementById('cb');

function popular_combo( array, combo)
{
    combo.innerHTML = '';
    array.forEach(o => {
        const option = document.createElement('option');
        option.value = o.id,
        option.innerText = o.valor
        combo.appendChild(option);
    });
}

function cargar_cl(){
    fetch('php/traer_lotificacion.php')
    .then (r => r.json())
    .then (j => {
        popular_combo(j, cl);
    });
}

cargar_cl();

cl.addEventListener('change', e => {
    const valor = cl.value;
    const FD = new FormData();
    FD.append('lotificacion', valor);

    fetch('php/traer_blocks.php', {
        method: 'POST',
        body: FD
    })
    .then(r => r.json())
    .then(j => {
        popular_combo(j, cb);
    });
});