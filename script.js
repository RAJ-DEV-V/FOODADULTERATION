document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const courseFilter = document.getElementById('courseFilter');
    const yearFilter = document.getElementById('yearFilter');
    const sortSelect = document.getElementById('sortSelect');
    const resetFilters = document.getElementById('resetFilters');
    const profilesContainer = document.getElementById('profilesContainer');
    const resultsCount = document.getElementById('resultsCount');
    const submissionForm = document.getElementById('userSubmissionForm');
    const linkedInInput = document.getElementById('linkedin_url');
    const copyButtons = document.querySelectorAll('.copy-btn');
    const profileCards = Array.from(document.querySelectorAll('.profile-card-wrap'));

    const linkedInPattern = /^https?:\/\/([a-z]{2,3}\.)?linkedin\.com\/(in|pub|company)\/[A-Za-z0-9\-_%]+\/?$/i;

    const updateResultsCount = () => {
        const visibleCards = profileCards.filter((card) => card.style.display !== 'none').length;
        if (resultsCount) {
            resultsCount.textContent = `${visibleCards} result${visibleCards === 1 ? '' : 's'}`;
        }
    };

    const applyFilters = () => {
        const searchTerm = (searchInput?.value || '').trim().toLowerCase();
        const selectedCourse = courseFilter?.value || '';
        const selectedYear = yearFilter?.value || '';

        profileCards.forEach((card) => {
            const matchesSearch = card.dataset.search.includes(searchTerm);
            const matchesCourse = selectedCourse === '' || card.dataset.course === selectedCourse;
            const matchesYear = selectedYear === '' || card.dataset.year === selectedYear;

            card.style.display = matchesSearch && matchesCourse && matchesYear ? '' : 'none';
        });

        updateResultsCount();
    };

    const sortCards = () => {
        if (!profilesContainer || !sortSelect) {
            return;
        }

        const sortedCards = [...profileCards].sort((firstCard, secondCard) => {
            if (sortSelect.value === 'alphabetical') {
                return firstCard.dataset.name.localeCompare(secondCard.dataset.name);
            }

            return new Date(secondCard.dataset.created) - new Date(firstCard.dataset.created);
        });

        sortedCards.forEach((card) => profilesContainer.appendChild(card));
        applyFilters();
    };

    [searchInput, courseFilter, yearFilter].forEach((element) => {
        element?.addEventListener('input', applyFilters);
        element?.addEventListener('change', applyFilters);
    });

    sortSelect?.addEventListener('change', sortCards);

    resetFilters?.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (courseFilter) courseFilter.value = '';
        if (yearFilter) yearFilter.value = '';
        if (sortSelect) sortSelect.value = 'newest';
        sortCards();
    });

    if (submissionForm && linkedInInput) {
        submissionForm.addEventListener('submit', (event) => {
            const isValid = linkedInPattern.test(linkedInInput.value.trim());
            linkedInInput.classList.toggle('is-invalid', !isValid);

            if (!isValid) {
                event.preventDefault();
            }

            if (!submissionForm.checkValidity() || !isValid) {
                event.preventDefault();
                event.stopPropagation();
            }

            submissionForm.classList.add('was-validated');
        });
    }

    copyButtons.forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.link || '');
                const toastElement = document.getElementById('copyToast');
                if (toastElement && window.bootstrap) {
                    const toast = bootstrap.Toast.getOrCreateInstance(toastElement);
                    toast.show();
                }
            } catch (error) {
                window.alert('Unable to copy the profile link on this browser.');
            }
        });
    });

    sortCards();
});
