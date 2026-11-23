document.addEventListener('DOMContentLoaded', function () {
    const calendarDays = document.getElementById('agenda-calendar-days');

    if (!calendarDays) return;

    const monthTitle = document.getElementById('agenda-calendar-month');
    const previousButton = document.getElementById('agenda-calendar-prev');
    const nextButton = document.getElementById('agenda-calendar-next');
    const todayButton = document.getElementById('agenda-calendar-today');

    const selectedDateTitle = document.getElementById('agenda-selected-date');
    const selectedDescription = document.getElementById('agenda-selected-description');
    const eventList = document.getElementById('agenda-calendar-event-list');
    const noEvent = document.getElementById('agenda-calendar-no-event');

    const monthFormatter = new Intl.DateTimeFormat('id-ID', {
        month: 'long',
        year: 'numeric'
    });

    const dateFormatter = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    function dateKey(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function localDate(year, month, day) {
        return new Date(year, month, day, 12);
    }

    const today = new Date();
    today.setHours(12, 0, 0, 0);

    let displayedYear = today.getFullYear();
    let displayedMonth = today.getMonth();
    let selectedDate = new Date(today);

    /*
     * DATA DEMONSTRASI.
     * Ganti dengan agenda resmi setelah data tersedia.
     * Format tanggal: YYYY-MM-DD.
     */
    const demoEvents = {
        '2026-10-24': [
            {
                title: 'Forum Diskusi Intelektual',
                category: 'Diskusi & Kajian',
                description: 'Contoh agenda diskusi. Jadwal dan lokasi resmi belum ditentukan.'
            }
        ],
        '2026-10-28': [
            {
                title: 'Koordinasi Organisasi',
                category: 'Organisasi',
                description: 'Contoh agenda koordinasi. Jadwal dan lokasi resmi belum ditentukan.'
            }
        ],
        '2026-11-05': [
            {
                title: 'Pengembangan Kapasitas Kader',
                category: 'Perkaderan',
                description: 'Contoh agenda perkaderan. Jadwal dan lokasi resmi belum ditentukan.'
            }
        ]
    };

    function renderSelectedDate() {
        const key = dateKey(selectedDate);
        const events = demoEvents[key] || [];

        selectedDateTitle.textContent = dateFormatter.format(selectedDate);
        selectedDescription.textContent = events.length
            ? `${events.length} agenda contoh pada tanggal ini.`
            : 'Informasi kegiatan pada tanggal yang dipilih.';

        eventList.replaceChildren();

        events.forEach(function (event) {
            const article = document.createElement('article');
            article.className = 'agenda-calendar-event';

            const category = document.createElement('span');
            category.className = 'agenda-calendar-event-category';
            category.textContent = event.category;

            const title = document.createElement('h4');
            title.textContent = event.title;

            const description = document.createElement('p');
            description.textContent = event.description;

            article.append(category, title, description);
            eventList.appendChild(article);
        });

        noEvent.hidden = events.length > 0;
        eventList.hidden = events.length === 0;
    }

    function renderCalendar() {
        monthTitle.textContent = monthFormatter.format(
            localDate(displayedYear, displayedMonth, 1)
        );

        calendarDays.replaceChildren();

        const firstDay = localDate(displayedYear, displayedMonth, 1);

        // Senin = 0, Selasa = 1, ..., Minggu = 6
        const startOffset = (firstDay.getDay() + 6) % 7;

        const daysInMonth = localDate(
            displayedYear,
            displayedMonth + 1,
            0
        ).getDate();

        const previousMonthDays = localDate(
            displayedYear,
            displayedMonth,
            0
        ).getDate();

        const totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;

        for (let index = 0; index < totalCells; index++) {
            let date;
            let outsideMonth = false;

            if (index < startOffset) {
                date = localDate(
                    displayedYear,
                    displayedMonth - 1,
                    previousMonthDays - startOffset + index + 1
                );

                outsideMonth = true;
            } else if (index >= startOffset + daysInMonth) {
                date = localDate(
                    displayedYear,
                    displayedMonth + 1,
                    index - startOffset - daysInMonth + 1
                );

                outsideMonth = true;
            } else {
                date = localDate(
                    displayedYear,
                    displayedMonth,
                    index - startOffset + 1
                );
            }

            const key = dateKey(date);
            const hasEvents = Boolean(demoEvents[key]?.length);
            const isToday = key === dateKey(today);
            const isSelected = key === dateKey(selectedDate);

            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'agenda-calendar-day';
            button.textContent = date.getDate();

            button.setAttribute('aria-label', dateFormatter.format(date));

            if (outsideMonth) {
                button.classList.add('is-outside');
            }

            if (isToday) {
                button.classList.add('is-today');
                button.setAttribute('aria-current', 'date');
            }

            if (isSelected) {
                button.classList.add('is-selected');
                button.setAttribute('aria-pressed', 'true');
            } else {
                button.setAttribute('aria-pressed', 'false');
            }

            if (hasEvents) {
                const dot = document.createElement('span');
                dot.className = 'agenda-calendar-event-dot';
                dot.setAttribute('aria-hidden', 'true');

                button.appendChild(dot);
                button.setAttribute(
                    'aria-label',
                    `${dateFormatter.format(date)}, ada agenda contoh`
                );
            }

            button.addEventListener('click', function () {
                selectedDate = new Date(date);

                displayedYear = date.getFullYear();
                displayedMonth = date.getMonth();

                renderCalendar();
                renderSelectedDate();
            });

            calendarDays.appendChild(button);
        }
    }

    previousButton.addEventListener('click', function () {
        displayedMonth--;

        if (displayedMonth < 0) {
            displayedMonth = 11;
            displayedYear--;
        }

        renderCalendar();
    });

    nextButton.addEventListener('click', function () {
        displayedMonth++;

        if (displayedMonth > 11) {
            displayedMonth = 0;
            displayedYear++;
        }

        renderCalendar();
    });

    todayButton.addEventListener('click', function () {
        displayedYear = today.getFullYear();
        displayedMonth = today.getMonth();
        selectedDate = new Date(today);

        renderCalendar();
        renderSelectedDate();
    });

    renderCalendar();
    renderSelectedDate();
});
