function taskText(value) {
    const element = document.createElement('span');
    element.textContent = value ?? '';
    return element.innerHTML;
}