<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Health Metrics Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js" defer></script>
    <style>
        :root {
            color-scheme: light dark;
            --background: #0b1120;
            --card: #111d39;
            --text: #f8fafc;
            --accent: #38bdf8;
            --muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 32px;
            background: var(--background);
            color: var(--text);
        }

        h1 {
            margin-top: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
        }

        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgb(15 23 42 / 0.4);
        }

        label {
            color: var(--muted);
            font-size: 0.875rem;
        }

        input, button, select {
            width: 100%;
            margin-top: 4px;
            margin-bottom: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #1e293b;
            background: #0f172a;
            color: var(--text);
        }

        button {
            border: 0;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 8px 12px;
            border-bottom: 1px solid #1e293b;
        }

        th {
            text-align: left;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.75rem;
        }

        .muted {
            color: var(--muted);
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
<h1>Health Metrics Dashboard</h1>

<form class="card" method="GET" action="{{ url('/dashboard') }}">
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
        <label>
            User ID
            <input type="number" name="user_id" min="1" value="{{ $userId }}">
        </label>
        <label>
            Start date
            <input type="date" name="start_date" value="{{ $start }}">
        </label>
        <label>
            End date
            <input type="date" name="end_date" value="{{ $end }}">
        </label>
    </div>
    <button type="submit">Filter</button>
</form>

<section class="grid" style="margin-top: 32px;">
    <article class="card">
        <h2>Heart Rate</h2>
        <canvas id="heartRateChart" height="200"></canvas>
    </article>
    <article class="card">
        <h2>Steps</h2>
        <canvas id="stepsChart" height="200"></canvas>
    </article>
    <article class="card">
        <h2>Active Calories</h2>
        <canvas id="caloriesChart" height="200"></canvas>
    </article>
</section>

<section class="card" style="margin-top: 24px;">
    <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
        <h2 style="margin: 0;">Workouts</h2>
        <span class="muted">{{ $metrics->count() }} sync batches</span>
    </div>
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Activity</th>
            <th>Calories</th>
            <th>Distance</th>
            <th>Duration</th>
        </tr>
        </thead>
        <tbody>
        @forelse($metrics as $metric)
            @php
                $captured = optional($metric->captured_at)?->format('M j, g:i a');
                $workouts = $metric->workouts ?: [];
            @endphp
            @forelse($workouts as $workout)
                <tr>
                    <td>{{ $captured }}</td>
                    <td>{{ $workout['activity'] ?? 'Unknown' }}</td>
                    <td>{{ $workout['calories'] ?? '—' }}</td>
                    <td>{{ $workout['distance'] ?? '—' }}</td>
                    <td>
                        @if(isset($workout['start'], $workout['end']))
                            {{ \Illuminate\Support\Carbon::parse($workout['start'])->shortAbsoluteDiffForHumans($workout['end']) }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td>{{ $captured }}</td>
                    <td colspan="4" class="muted">No workouts recorded.</td>
                </tr>
            @endforelse
        @empty
            <tr>
                <td colspan="5" class="muted">No metrics available for the selected filters.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const metrics = @json($metrics->reverse()->values());

        const labels = metrics.map(metric => new Date(metric.captured_at).toLocaleString());
        const heartData = metrics.map(metric => metric.heart_rate.summary?.avg ?? 0);
        const stepsData = metrics.map(metric => metric.steps.total ?? 0);
        const calorieData = metrics.map(metric => metric.calories.total ?? 0);

        const baseOptions = {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            interaction: { mode: 'index', intersect: false },
            scales: {
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: '#1e293b' }
                },
                y: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: '#1e293b' }
                }
            }
        };

        new Chart('heartRateChart', {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    data: heartData,
                    borderColor: '#f472b6',
                    backgroundColor: 'rgba(244, 114, 182, 0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: baseOptions
        });

        new Chart('stepsChart', {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    data: stepsData,
                    backgroundColor: '#34d399'
                }]
            },
            options: baseOptions
        });

        new Chart('caloriesChart', {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    data: calorieData,
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.2)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: baseOptions
        });
    });
</script>
</body>
</html>

