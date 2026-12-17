const select = selector => document.querySelector(selector);
const form = select('#form');
const remove = select('#delete');

function openEntry(entry) {
    form.reset();
    const path = '/lancamentos' + (entry ? '/' + entry.id : '');
    form.action = remove.action = path;
    remove.hidden = !entry;
    select('#dialogTitle').textContent = entry ? 'Editar lançamento' : 'Novo lançamento';
    if (entry) {
        for (const key of ['description', 'kind', 'category_id', 'day']) {
            form.elements[key].value = entry[key];
        }
        form.elements.amount.value = (entry.cents / 100).toFixed(2).replace('.', ',');
    }
    select('#editor').showModal();
    form.elements.description.focus();
}

select('#new').onclick = () => openEntry();
document.querySelectorAll('.edit').forEach(button => {
    button.onclick = () => openEntry(JSON.parse(button.dataset.entry));
});
document.querySelectorAll('.close').forEach(button => {
    button.onclick = () => button.closest('dialog').close();
});
document.querySelectorAll('.danger').forEach(target => {
    target.onsubmit = () => confirm('Confirmar exclusão?');
});

const normalize = text => text.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');
select('#search').oninput = event => {
    const query = normalize(event.target.value.trim());
    document.querySelectorAll('.entry').forEach(row => {
        row.hidden = !normalize(row.dataset.search).includes(query);
    });
    select('#empty').hidden = !!select('.entry:not([hidden])');
};
