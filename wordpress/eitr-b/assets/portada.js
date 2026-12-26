const eitrSlider = document.querySelector('.eitr-home-slider');
const eitrSlides = eitrSlider ? [...eitrSlider.querySelectorAll(':scope > .eitr-home-slide')] : [];

if (eitrSlides.length > 1) {
    let active = 0;
    const controls = document.createElement('div');
    controls.className = 'eitr-home-controls';
    const status = document.createElement('span');
    status.setAttribute('aria-live', 'polite');
    controls.append(status);

    function showSlide(index) {
        active = (index + eitrSlides.length) % eitrSlides.length;
        eitrSlides.forEach((slide, position) => {
            slide.hidden = position !== active;
            slide.classList.toggle('is-active', position === active);
        });
        const format = (number) => String(number).padStart(2, '0');
        status.textContent = `${format(active + 1)} / ${format(eitrSlides.length)}`;
    }

    for (const [label, symbol, direction] of [['Anterior', '←', -1], ['Siguiente', '→', 1]]) {
        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('aria-label', label);
        button.textContent = symbol;
        button.addEventListener('click', () => showSlide(active + direction));
        controls.append(button);
    }

    eitrSlider.append(controls);
    showSlide(0);
}
