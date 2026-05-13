let toggleDropdownBoard = (board, name) => {
    board.classList.toggle('hide');
    localStorage.setItem(`hide-${name}`, `${board.classList.contains('hide')}`);
}
let configDropdownBoard = (name) => {
    let btnDropdown = document.getElementById(`dropdown-${name}`);
    let board = document.getElementById(`board-${name}`);

    if (btnDropdown && board) {
        btnDropdown.addEventListener("click", () => toggleDropdownBoard(board, name));

        // If the board was previously closed, close it on reload
        if (localStorage.getItem(`hide-${name}`) === "true") {
            board.classList.add('hide');
        }
    }
}
