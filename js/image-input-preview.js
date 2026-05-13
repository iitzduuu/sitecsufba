const reader = new FileReader();
const toggleVisibility = (e) => e.classList.toggle('hidden');
const configPreview = (name) => {
    let previewContainer = document.getElementById(`${name}-preview`);
    let previewContainerChildren = Array.from(previewContainer.children);
    let previewElement = previewContainerChildren[previewContainerChildren.length - 1]

    reader.onload = (ev) => {
        previewElement.src = ev.target.result;
        previewContainerChildren.forEach(toggleVisibility);
    }

    let input = document.getElementById(name);
    input.onchange = (ev) => {
        reader.readAsDataURL(ev.target.files[0])
    }

    previewContainer.onclick = () => input.click()
}
