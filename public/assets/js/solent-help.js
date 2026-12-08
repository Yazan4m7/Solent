'use strict';

document.querySelectorAll('[data-solent-tutorials]').forEach((guide) => {
    const lessons = [...guide.querySelectorAll('details')];

    for (const lesson of lessons) {
        const player = lesson.querySelector('video');
        const play = lesson.querySelector('.solent-tutorials__play');
        if (!player || !play) continue;

        play.addEventListener('click', () => {
            if (lesson.open) player.play().catch(() => {});
        });

        player.addEventListener('playing', () => {
            if (document.activeElement === play) player.focus({preventScroll: true});
            play.hidden = true;
        });
        player.addEventListener('pause', () => { play.hidden = false; });
        player.addEventListener('ended', () => { play.hidden = false; });
        play.hidden = false;

        lesson.addEventListener('toggle', () => {
            if (!lesson.open) {
                player.pause();
                return;
            }
            for (const other of lessons) {
                if (other !== lesson && other.open) {
                    other.open = false;
                    other.querySelector('video')?.pause();
                }
            }
        });
    }
});
