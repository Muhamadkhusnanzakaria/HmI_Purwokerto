<section class="agenda-calendar" id="kalender-agenda">
    <div class="agenda-calendar-container">

        {{-- Heading --}}
        <div class="agenda-calendar-heading" data-reveal>
            <span class="agenda-calendar-eyebrow">
                <span></span>
                JADWAL KEGIATAN
            </span>

            <h2>Kalender <span>Agenda</span></h2>

            <p>
                Lihat jadwal kegiatan organisasi dalam tampilan kalender
                dan temukan informasi agenda berdasarkan tanggal.
            </p>
        </div>

        <div class="agenda-calendar-layout">

            {{-- Calendar --}}
            <div class="agenda-calendar-panel">

                <div class="agenda-calendar-toolbar">
                    <div>
                        <span class="agenda-calendar-label">
                            KALENDER KEGIATAN
                        </span>

                        <h3 id="agenda-calendar-month">
                            Memuat kalender...
                        </h3>
                    </div>

                    <div class="agenda-calendar-navigation">
                        <button
                            type="button"
                            id="agenda-calendar-prev"
                            aria-label="Bulan sebelumnya">
                            &larr;
                        </button>

                        <button
                            type="button"
                            id="agenda-calendar-today">
                            Hari ini
                        </button>

                        <button
                            type="button"
                            id="agenda-calendar-next"
                            aria-label="Bulan berikutnya">
                            &rarr;
                        </button>
                    </div>
                </div>

                <div class="agenda-calendar-weekdays" aria-hidden="true">
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                    <span>Min</span>
                </div>





                <script type="application/json" id="agenda-calendar-data">
                    {
                        !!json_encode(
                            $calendarEvents - > map(function($event) {
                                return [
                                    'title' => $event - > title,
                                    'date' => $event - > starts_at ? $event - > starts_at - > format('Y-m-d') : null,
                                    'time' => $event - > starts_at ? $event - > starts_at - > format('H:i') : null,
                                    'location' => $event - > location,
                                    'description' => strip_tags($event - > description ?? ''),
                                    'url' => $event - > registration_url,
                                ];
                            }) - > values() - > all(),
                            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                        ) !!
                    }
                </script>

                <div
                    class="agenda-calendar-days"
                    id="agenda-calendar-days"
                    aria-label="Tanggal kalender">
                </div>

                <div
                    class="agenda-calendar-days"
                    id="agenda-calendar-days"
                    aria-label="Tanggal kalender">
                </div>

                <div class="agenda-calendar-legend">
                    <span class="agenda-calendar-legend-dot"></span>
                    <span>Tanggal dengan agenda yang dipublikasikan</span>
                </div>

            </div>

            {{-- Selected Date Details --}}
            <aside class="agenda-calendar-detail">

                <div class="agenda-calendar-detail-header">
                    <span class="agenda-calendar-label">
                        INFORMASI TANGGAL
                    </span>

                    <h3 id="agenda-selected-date">
                        Pilih tanggal
                    </h3>

                    <p id="agenda-selected-description">
                        Pilih tanggal pada kalender untuk melihat
                        agenda yang tersedia.
                    </p>
                </div>

                <div
                    class="agenda-calendar-event-list"
                    id="agenda-calendar-event-list">
                </div>

                <div
                    class="agenda-calendar-no-event"
                    id="agenda-calendar-no-event">
                    <span class="agenda-calendar-no-event-icon">
                        —
                    </span>

                    <h4>Belum ada agenda</h4>

                    <p>
                        Belum ada kegiatan contoh pada tanggal ini.
                    </p>
                </div>

            </aside>

        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dataElement = document.getElementById('agenda-calendar-data');
        const monthElement = document.getElementById('agenda-calendar-month');
        const daysElement = document.getElementById('agenda-calendar-days');
        const prevButton = document.getElementById('agenda-calendar-prev');
        const nextButton = document.getElementById('agenda-calendar-next');
        const todayButton = document.getElementById('agenda-calendar-today');
        const selectedDateElement = document.getElementById('agenda-selected-date');
        const selectedDescription = document.getElementById('agenda-selected-description');
        const eventList = document.getElementById('agenda-calendar-event-list');
        const noEventElement = document.getElementById('agenda-calendar-no-event');

        if (!dataElement || !monthElement || !daysElement) return;

        let events = [];

        try {
            events = JSON.parse(dataElement.textContent || '[]');
        } catch (error) {
            console.error('Data kalender tidak valid:', error);
        }

        const now = new Date();
        let displayedMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        let selectedDate = null;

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

        function getEventsForDate(dateString) {
            return events.filter(event => event.date === dateString);
        }

        function renderEvents(dateString) {
            const dayEvents = getEventsForDate(dateString);

            selectedDateElement.textContent = dateFormatter.format(
                new Date(dateString + 'T12:00:00')
            );

            selectedDescription.textContent = dayEvents.length ?
                dayEvents.length + ' agenda tersedia pada tanggal ini.' :
                'Belum ada agenda pada tanggal ini.';

            eventList.replaceChildren();
            noEventElement.hidden = dayEvents.length > 0;

            dayEvents.forEach(event => {
                const item = document.createElement('article');
                const title = document.createElement('h4');
                const details = document.createElement('p');

                title.textContent = event.title;
                details.textContent =
                    (event.time || 'Waktu belum ditentukan') +
                    (event.location ? ' · ' + event.location : '');

                item.append(title, details);

                if (event.url) {
                    const link = document.createElement('a');
                    link.href = event.url;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.textContent = 'Lihat informasi / pendaftaran';
                    item.appendChild(link);
                }

                eventList.appendChild(item);
            });
        }

        function renderCalendar() {
            monthElement.textContent = monthFormatter.format(displayedMonth);
            daysElement.replaceChildren();

            const year = displayedMonth.getFullYear();
            const month = displayedMonth.getMonth();
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);

            // Senin sebagai hari pertama dalam kalender.
            const offset = (firstDay.getDay() + 6) % 7;

            for (let i = 0; i < offset; i++) {
                const blank = document.createElement('span');
                blank.className = 'agenda-calendar-day-empty';
                blank.setAttribute('aria-hidden', 'true');
                daysElement.appendChild(blank);
            }

            for (let day = 1; day <= lastDay.getDate(); day++) {
                const date = new Date(year, month, day);
                const dateString = [
                    year,
                    String(month + 1).padStart(2, '0'),
                    String(day).padStart(2, '0')
                ].join('-');

                const dayEvents = getEventsForDate(dateString);
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'agenda-calendar-day';
                button.textContent = day;
                button.setAttribute('aria-label', dateFormatter.format(date));

                if (dayEvents.length) {
                    button.classList.add('has-event');
                    button.title = dayEvents.length + ' agenda';
                }

                if (
                    date.getFullYear() === now.getFullYear() &&
                    date.getMonth() === now.getMonth() &&
                    date.getDate() === now.getDate()
                ) {
                    button.classList.add('is-today');
                }

                if (selectedDate === dateString) {
                    button.classList.add('is-selected');
                    button.setAttribute('aria-pressed', 'true');
                } else {
                    button.setAttribute('aria-pressed', 'false');
                }

                button.addEventListener('click', function() {
                    selectedDate = dateString;
                    renderCalendar();
                    renderEvents(dateString);
                });

                daysElement.appendChild(button);
            }
        }

        prevButton?.addEventListener('click', function() {
            displayedMonth.setMonth(displayedMonth.getMonth() - 1);
            renderCalendar();
        });

        nextButton?.addEventListener('click', function() {
            displayedMonth.setMonth(displayedMonth.getMonth() + 1);
            renderCalendar();
        });

        todayButton?.addEventListener('click', function() {
            displayedMonth = new Date(now.getFullYear(), now.getMonth(), 1);
            selectedDate = [
                now.getFullYear(),
                String(now.getMonth() + 1).padStart(2, '0'),
                String(now.getDate()).padStart(2, '0')
            ].join('-');

            renderCalendar();
            renderEvents(selectedDate);
        });

        noEventElement.hidden = true;
        renderCalendar();

        const todayString = [
            now.getFullYear(),
            String(now.getMonth() + 1).padStart(2, '0'),
            String(now.getDate()).padStart(2, '0')
        ].join('-');

        renderEvents(todayString);
    });
</script>
