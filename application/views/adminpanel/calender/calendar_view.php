<!DOCTYPE html>
<html>

<head>
    <title>Bookings | Kaunters</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .venue-tabs .nav-link {
            background: #f28b82;
            color: #000;
            border-radius: 20px;
            padding: 6px 18px;
            margin-right: 10px;
            font-weight: 500;
            border: none;
        }

        .venue-tabs .nav-link.active {
            background: #e74c3c;
            color: #fff;
        }

        .venue-card {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .info-icon {
            width: 55px;
            height: 55px;
            background: #e74c3c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            margin-right: 15px;
        }

        .lawn-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #555;
            font-weight: 500;
        }

        .lawn-tabs .nav-link.active {
            background: #e57373;
            color: #fff;
            border-radius: 4px;
        }

        .calendar-card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>

    <div class="container-fluid py-4">

        <!-- ================= VENUE TABS ================= -->
        <ul class="nav venue-tabs mb-4">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#venue-1">
                    Royal Palace
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#venue-2">
                    Grand Garden
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <!-- ================= VENUE 1 ================= -->
            <div class="tab-pane fade show active" id="venue-1">
                <div class="venue-card mb-4">

                    <h4 class="mb-4">Royal Palace</h4>

                    <div class="row text-center mb-4">
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">📍</div>
                            <div>Mumbai, India</div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">📞</div>
                            <div>9876543210</div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">✉</div>
                            <div>royal@example.com</div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">🌐</div>
                            <div>www.royalpalace.com</div>
                        </div>
                    </div>

                    <ul class="nav lawn-tabs">
                        <li class="nav-item">
                            <button class="nav-link lawn-selector active" data-lawn-id="1">
                                Lawn A
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link lawn-selector" data-lawn-id="2">
                                Lawn B
                            </button>
                        </li>
                    </ul>

                </div>
            </div>

            <!-- ================= VENUE 2 ================= -->
            <div class="tab-pane fade" id="venue-2">
                <div class="venue-card mb-4">

                    <h4 class="mb-4">Grand Garden</h4>

                    <div class="row text-center mb-4">
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">📍</div>
                            <div>Delhi, India</div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">📞</div>
                            <div>9123456780</div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">✉</div>
                            <div>garden@example.com</div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-center">
                            <div class="info-icon">🌐</div>
                            <div>www.grandgarden.com</div>
                        </div>
                    </div>

                    <ul class="nav lawn-tabs">
                        <li class="nav-item">
                            <button class="nav-link lawn-selector active" data-lawn-id="3">
                                Garden Lawn
                            </button>
                        </li>
                    </ul>

                </div>
            </div>

        </div>

        <!-- ================= CALENDAR ================= -->
        <div class="calendar-card">
            <div id="calendar"></div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            let calendarEl = document.getElementById('calendar');

            // STATIC EVENTS
            let allEvents = [{
                    title: "Amit Wedding (Confirmed)",
                    start: "2026-02-10T10:00:00",
                    end: "2026-02-10T15:00:00",
                    lawnId: 1
                },
                {
                    title: "Corporate Event",
                    start: "2026-02-15T12:00:00",
                    end: "2026-02-15T18:00:00",
                    lawnId: 2
                },
                {
                    title: "Reception Party",
                    start: "2026-02-20T09:00:00",
                    end: "2026-02-20T14:00:00",
                    lawnId: 3
                }
            ];

            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: []
            });

            calendar.render();

            function filterEvents(lawnId) {
                calendar.removeAllEvents();
                let filtered = allEvents.filter(e => e.lawnId == lawnId);
                calendar.addEventSource(filtered);
            }

            let firstLawn = document.querySelector('.lawn-selector.active');
            if (firstLawn) {
                filterEvents(firstLawn.dataset.lawnId);
            }

            document.querySelectorAll('.lawn-selector').forEach(btn => {
                btn.addEventListener('click', function() {

                    document.querySelectorAll('.lawn-selector')
                        .forEach(el => el.classList.remove('active'));

                    this.classList.add('active');
                    filterEvents(this.dataset.lawnId);
                });
            });

            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tabBtn => {
                tabBtn.addEventListener('shown.bs.tab', function() {

                    let target = document.querySelector(this.dataset.bsTarget);
                    let firstLawn = target.querySelector('.lawn-selector');

                    if (firstLawn) {
                        document.querySelectorAll('.lawn-selector')
                            .forEach(el => el.classList.remove('active'));

                        firstLawn.classList.add('active');
                        filterEvents(firstLawn.dataset.lawnId);
                    }
                });
            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>