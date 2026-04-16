lucide.createIcons();

    const genreChips = document.querySelectorAll('#genreFilters .chip');
    let activeGenre = 'all';

    genreChips.forEach(chip => {
        chip.addEventListener('click', () => {
            genreChips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeGenre = chip.dataset.genre;
            filterStories();
        });
    });

    function filterStories() {
        const cards = document.querySelectorAll('#storiesGrid .story-card');
        let visible = 0;
        cards.forEach(card => {
            const match = activeGenre === 'all' || (card.dataset.genre || '').includes(activeGenre);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        document.getElementById('emptyState').style.display = visible === 0 ? 'block' : 'none';
        lucide.createIcons();
    }