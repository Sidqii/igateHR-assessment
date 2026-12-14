export function setupEmployeeComboboxes() {
    document.querySelectorAll('[data-employee-combobox]').forEach((combobox) => {
        const searchInput = combobox.querySelector('[data-employee-search]');
        const valueInput = combobox.querySelector('[data-employee-value]');
        const dropdown = combobox.querySelector('[data-employee-dropdown]');
        const optionsList = combobox.querySelector('[data-employee-options]');
        const emptyMessage = combobox.querySelector('[data-employee-empty]');
        const options = Array.from(combobox.querySelectorAll('[role="option"]'));

        if (!searchInput || !valueInput || !dropdown || !optionsList || !emptyMessage) return;

        let activeOptionIndex = -1;
        let selectedOption = options.find((option) => option.dataset.value === valueInput.value) || null;

        if (!selectedOption) valueInput.value = '';
        searchInput.setCustomValidity(selectedOption ? '' : 'Pilih karyawan dari daftar.');

        const updateSelectedOption = () => {
            options.forEach((option) => {
                option.setAttribute('aria-selected', option === selectedOption ? 'true' : 'false');
            });
        };

        const setActiveOption = (index) => {
            const visibleOptions = options.filter((option) => !option.hidden);
            if (visibleOptions.length === 0) {
                activeOptionIndex = -1;
                searchInput.removeAttribute('aria-activedescendant');
                return;
            }

            activeOptionIndex = (index + visibleOptions.length) % visibleOptions.length;
            const activeOption = visibleOptions[activeOptionIndex];
            options.forEach((option) => {
                option.classList.toggle('is-active', option === activeOption);
            });
            searchInput.setAttribute('aria-activedescendant', activeOption.id);
            activeOption.scrollIntoView({ block: 'nearest' });
        };

        const filterOptions = (query = '') => {
            const normalizedQuery = query.trim().toLowerCase();
            let visibleOptionCount = 0;

            options.forEach((option) => {
                const matches = option.dataset.search.toLowerCase().includes(normalizedQuery);
                option.hidden = !matches;
                option.classList.remove('is-active');
                if (matches) visibleOptionCount += 1;
            });

            optionsList.hidden = visibleOptionCount === 0;
            emptyMessage.hidden = visibleOptionCount > 0;
            activeOptionIndex = -1;
            searchInput.removeAttribute('aria-activedescendant');
        };

        const openDropdown = () => {
            dropdown.hidden = false;
            searchInput.setAttribute('aria-expanded', 'true');
            const selectedLabel = selectedOption ? selectedOption.textContent.trim() : '';
            const query = searchInput.value.trim() === selectedLabel ? '' : searchInput.value;
            filterOptions(query);
        };

        const closeDropdown = () => {
            dropdown.hidden = true;
            searchInput.setAttribute('aria-expanded', 'false');
            activeOptionIndex = -1;
            options.forEach((option) => option.classList.remove('is-active'));
            searchInput.removeAttribute('aria-activedescendant');
        };

        const chooseOption = (option) => {
            selectedOption = option;
            valueInput.value = option.dataset.value;
            searchInput.value = option.textContent.trim();
            searchInput.setCustomValidity('');
            updateSelectedOption();
            closeDropdown();
        };

        searchInput.addEventListener('focus', () => {
            openDropdown();
            if (selectedOption && searchInput.value === selectedOption.textContent.trim()) {
                searchInput.select();
            }
        });

        searchInput.addEventListener('click', openDropdown);

        searchInput.addEventListener('input', () => {
            const matchesSelectedOption = selectedOption
                && searchInput.value.trim() === selectedOption.textContent.trim();

            if (!matchesSelectedOption) {
                valueInput.value = '';
                searchInput.setCustomValidity('Pilih karyawan dari daftar.');
            } else {
                valueInput.value = selectedOption.dataset.value;
                searchInput.setCustomValidity('');
            }

            dropdown.hidden = false;
            searchInput.setAttribute('aria-expanded', 'true');
            filterOptions(searchInput.value);
        });

        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                if (dropdown.hidden) openDropdown();
                setActiveOption(activeOptionIndex + 1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                if (dropdown.hidden) openDropdown();
                const visibleOptionCount = options.filter((option) => !option.hidden).length;
                setActiveOption(activeOptionIndex < 0 ? visibleOptionCount - 1 : activeOptionIndex - 1);
            } else if (event.key === 'Enter' && !dropdown.hidden) {
                const visibleOptions = options.filter((option) => !option.hidden);
                if (activeOptionIndex >= 0 && visibleOptions[activeOptionIndex]) {
                    event.preventDefault();
                    chooseOption(visibleOptions[activeOptionIndex]);
                }
            } else if (event.key === 'Escape' && !dropdown.hidden) {
                event.preventDefault();
                if (!valueInput.value && selectedOption) {
                    valueInput.value = selectedOption.dataset.value;
                    searchInput.value = selectedOption.textContent.trim();
                    searchInput.setCustomValidity('');
                }
                closeDropdown();
            }
        });

        options.forEach((option) => {
            option.addEventListener('mousedown', (event) => event.preventDefault());
            option.addEventListener('mousemove', () => {
                const visibleOptions = options.filter((item) => !item.hidden);
                setActiveOption(visibleOptions.indexOf(option));
            });
            option.addEventListener('click', () => chooseOption(option));
        });

        document.addEventListener('click', (event) => {
            if (!combobox.contains(event.target)) closeDropdown();
        });

        updateSelectedOption();
    });
}
