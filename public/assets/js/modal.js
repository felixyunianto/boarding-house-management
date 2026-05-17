function openModal(id) {

    const modal =
        document.getElementById(id);

    if (!modal) return;

    modal.classList.add('show');

    document.body.style.overflow = 'hidden';

}

function closeModal(id) {

    const modal =
        document.getElementById(id);

    if (!modal) return;

    modal.classList.remove('show');

    document.body.style.overflow = '';

}