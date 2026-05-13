let body = document.getElementsByTagName('body')[0];
let configOptionsModalsDropdown = [];
let hideModal = (ev, modal) => {
    if (!ev.target.classList.contains('miss-click-ignore')) {
        ev.stopImmediatePropagation();
        modal.classList.add('hidden');
        body.onclick = undefined;
    }
}

let hideAllModals = () => configOptionsModalsDropdown.filter(m => !m.classList.contains('hidden')).forEach((m) => m.classList.add('hidden'));
let showModal = (ev, modal) => {
    if (modal.classList.contains('hidden')) {
        ev.stopImmediatePropagation();
        hideAllModals();
        modal.classList.remove('hidden');
        body.onclick = (ev) => hideModal(ev, modal)
    }
}

let repositionModal = (btn, modal) => {
    let rect = btn.getBoundingClientRect(); // Get button dimensions
    let topPos = rect.bottom + window.scrollY; // put the modal after the selectedButton on axis y
    let leftPos = rect.left + window.scrollX + (rect.width / 2); // center the modal and the button on axis x

    modal.style.top = `${topPos}px`;
    modal.style.left = `${leftPos}px`;
}

document.getElementsByName('btn-option').forEach((btn) => {
    let modal = btn.nextElementSibling;

    //modal.left = btn.offsetLeft
    configOptionsModalsDropdown.push(modal);
    btn.onclick = (ev) => {
        repositionModal(btn, modal);
        showModal(ev, modal);
    }
})

body.onresize = hideAllModals

