const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');
if (toggle && nav) {
  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(isOpen));
    toggle.textContent = isOpen ? '×' : '☰';
  });
}


document.querySelectorAll('.document-button').forEach((button) => {
  button.addEventListener('click', () => {
    const notice = document.querySelector('#document-notice');
    if (notice) notice.textContent = `«${button.dataset.document}»: файл документа пока не добавлен.`;
  });
});
