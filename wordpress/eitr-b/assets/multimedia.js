const eitrMain = document.getElementById('contenido');

for (const archive of eitrMain.querySelectorAll('.eitr-media-archive')) {
    const filter = archive.querySelector('select');
    filter.closest('.eitr-media-filter').hidden = false;
    filter.addEventListener('change', () => {
        for (const item of archive.querySelectorAll('[data-media-group]')) {
            item.hidden = filter.value !== '' && item.dataset.mediaGroup !== filter.value;
        }
    });
}

const eitrMediaDialog = document.createElement('dialog');
eitrMediaDialog.className = 'eitr-media-dialog';
eitrMediaDialog.setAttribute('aria-labelledby', 'eitr-media-title');
eitrMediaDialog.innerHTML = `
    <div class="eitr-media-top">
        <h2 id="eitr-media-title"></h2>
        <button type="button" class="eitr-media-close" aria-label="Cerrar visor">×</button>
    </div>
    <div class="eitr-media-stage"></div>
    <div class="eitr-photo-controls" hidden>
        <button type="button" data-step="-1">← Anterior</button>
        <span aria-live="polite"></span>
        <button type="button" data-step="1">Siguiente →</button>
    </div>`;
document.body.append(eitrMediaDialog);

const eitrMediaTitle = eitrMediaDialog.querySelector('h2');
const eitrMediaStage = eitrMediaDialog.querySelector('.eitr-media-stage');
const eitrMediaClose = eitrMediaDialog.querySelector('.eitr-media-close');
const eitrPhotoControls = eitrMediaDialog.querySelector('.eitr-photo-controls');
let eitrMediaTrigger;
let eitrPhotos = [];
let eitrPhotoIndex = 0;

function openEitrMedia(trigger) {
    eitrMediaTrigger = trigger;
    eitrMediaDialog.showModal();
    eitrMediaClose.focus();
}

function renderEitrPhoto(index) {
    eitrPhotoIndex = (index + eitrPhotos.length) % eitrPhotos.length;
    const link = eitrPhotos[eitrPhotoIndex];
    const image = document.createElement('img');
    image.src = link.href;
    image.alt = link.querySelector('img').alt;
    eitrMediaTitle.textContent = link.closest('figure').querySelector('figcaption')?.textContent || image.alt;
    eitrMediaStage.replaceChildren(image);
    eitrPhotoControls.querySelector('span').textContent = `${eitrPhotoIndex + 1} de ${eitrPhotos.length}`;
}

function renderEitrVideo(link) {
    const title = link.dataset.title;
    const provider = link.dataset.video;
    eitrMediaTitle.textContent = title;
    eitrPhotoControls.hidden = true;

    const direct = document.createElement('a');
    direct.href = link.href;
    direct.target = '_blank';
    direct.rel = 'noopener noreferrer';
    direct.textContent = provider === 'youtube' ? 'Abrir en YouTube' : 'Abrir en otra pestaña';

    const loadPlayer = () => {
        if (provider === 'youtube') {
            const frame = document.createElement('iframe');
            frame.title = title;
            frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(link.dataset.embed)}`;
            frame.referrerPolicy = 'strict-origin-when-cross-origin';
            frame.allowFullscreen = true;
            eitrMediaStage.replaceChildren(frame, direct);
        } else {
            const video = document.createElement('video');
            video.controls = true;
            video.playsInline = true;
            video.setAttribute('aria-label', title);
            video.src = link.href;
            eitrMediaStage.replaceChildren(video, direct);
            if (eitrMediaDialog.open) video.play().catch(() => {});
        }
    };

    if (provider === 'local') {
        loadPlayer();
    } else {
        const host = provider === 'youtube' ? 'YouTube' : 'eitr.es';
        const note = document.createElement('p');
        note.textContent = `Este vídeo está alojado en ${host}. Al cargarlo se conectará con ese servicio.`;
        const confirm = document.createElement('button');
        confirm.type = 'button';
        confirm.textContent = `Cargar desde ${host}`;
        confirm.addEventListener('click', () => {
            loadPlayer();
            direct.focus();
        });
        eitrMediaStage.replaceChildren(note, confirm, direct);
    }
}

const eitrAlbum = eitrMain.querySelector('.eitr-album');
if (eitrAlbum) {
    const photos = [...eitrAlbum.querySelectorAll('.eitr-album-photo')];
    const destinations = new Map([
        ['canterbury', 'Canterbury'], ['cork', 'Cork'], ['londres', 'Londres'], ['bristol', 'Bristol'], ['kent', 'Kent'],
    ]);
    const label = document.createElement('label');
    label.className = 'eitr-album-filter';
    label.textContent = 'Filtrar fotos por destino ';
    const filter = document.createElement('select');
    filter.append(new Option('Todos los destinos', ''));
    for (const [slug, city] of destinations) {
        if (photos.some((photo) => photo.classList.contains(`eitr-photo-${slug}`))) filter.append(new Option(city, slug));
    }
    label.append(filter);
    eitrAlbum.before(label);
    filter.addEventListener('change', () => {
        for (const photo of photos) photo.hidden = filter.value !== '' && !photo.classList.contains(`eitr-photo-${filter.value}`);
    });
}

eitrMain.addEventListener('click', (event) => {
    const trigger = event.target.closest('a[data-video], .eitr-album-photo a');
    if (!trigger || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || !eitrMediaDialog.showModal) return;
    event.preventDefault();
    if (trigger.dataset.video) {
        renderEitrVideo(trigger);
    } else {
        eitrPhotos = [...eitrAlbum.querySelectorAll('.eitr-album-photo:not([hidden]) a')];
        eitrPhotoControls.hidden = eitrPhotos.length < 2;
        renderEitrPhoto(eitrPhotos.indexOf(trigger));
    }
    openEitrMedia(trigger);
    eitrMediaStage.querySelector('video')?.play().catch(() => {});
});

eitrMediaDialog.addEventListener('click', (event) => {
    if (event.target === eitrMediaClose || event.target === eitrMediaDialog) eitrMediaDialog.close();
    const step = event.target.closest('[data-step]');
    if (step) renderEitrPhoto(eitrPhotoIndex + Number(step.dataset.step));
});
eitrMediaDialog.addEventListener('keydown', (event) => {
    if (eitrPhotoControls.hidden || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
    event.preventDefault();
    renderEitrPhoto(eitrPhotoIndex + (event.key === 'ArrowRight' ? 1 : -1));
});
eitrMediaDialog.addEventListener('close', () => {
    if (eitrMediaDialog.open) return;
    eitrMediaStage.replaceChildren();
    eitrMediaTrigger?.focus();
});
