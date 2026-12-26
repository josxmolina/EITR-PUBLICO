const eitrMenuButton = document.querySelector('.eitr-menu-toggle');
const eitrMenu = document.getElementById('menu-eitr');
const eitrSmallScreen = window.matchMedia('(max-width: 860px)');
const eitrSubmenus = [...eitrMenu.querySelectorAll('.menu-item-has-children')].map((item, index) => {
    const list = item.querySelector('.sub-menu');
    const link = item.querySelector('a');
    const button = document.createElement('button');
    list.id = `menu-eitr-sub-${index + 1}`;
    list.hidden = true;
    button.type = 'button';
    button.className = 'eitr-submenu-toggle';
    button.setAttribute('aria-label', `Submenú de ${link.textContent.trim()}`);
    button.setAttribute('aria-controls', list.id);
    button.setAttribute('aria-expanded', 'false');
    link.after(button);
    const setOpen = (open) => {
        list.hidden = !open;
        button.setAttribute('aria-expanded', String(open));
    };
    button.addEventListener('click', () => {
        const open = list.hidden;
        eitrSubmenus.forEach((submenu) => submenu.setOpen(false));
        setOpen(open);
    });
    return { item, button, list, setOpen };
});

function setEitrMenu(open) {
    eitrMenu.hidden = eitrSmallScreen.matches && !open;
    eitrMenuButton.setAttribute('aria-expanded', String(open));
    if (!open) eitrSubmenus.forEach((submenu) => submenu.setOpen(false));
}

eitrMenuButton.hidden = false;
setEitrMenu(false);
eitrSmallScreen.addEventListener('change', () => setEitrMenu(false));
eitrMenuButton.addEventListener('click', () => setEitrMenu(eitrMenu.hidden));
eitrMenu.parentElement.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const submenu = eitrSubmenus.find((entry) => !entry.list.hidden && entry.item.contains(event.target));
    if (submenu) {
        submenu.setOpen(false);
        submenu.button.focus();
    } else if (eitrMenuButton.getAttribute('aria-expanded') === 'true') {
        setEitrMenu(false);
        eitrMenuButton.focus();
    }
});
