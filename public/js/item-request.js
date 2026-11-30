const rows = document.querySelector('[data-item-rows]');
const addButton = document.querySelector('[data-add-item]');
const template = document.querySelector('#item-row-template');

let index = rows ? rows.querySelectorAll('.item-row').length : 0;

if (rows && addButton && template) {
    addButton.addEventListener('click', () => {
        rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(index++)));
    });
}

document.addEventListener('click', (event) => {
    const removeButton = event.target.closest('[data-remove-item]');

    if (!removeButton) {
        return;
    }

    const row = removeButton.closest('.item-row');

    if (rows && rows.querySelectorAll('.item-row').length > 1) {
        row.remove();
    }
});
