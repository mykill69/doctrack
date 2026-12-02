@if ($rows->isEmpty())
    <div class="sta-empty"><i class="fas fa-building" aria-hidden="true"></i>No office/department data available for the selected period.</div>
@else
    <div class="table-responsive">
        <table class="table table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>Office / Department</th>
                    <th>Transactions</th>
                    <th>Total Turnaround</th>
                    <th>Average Turnaround</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td class="font-weight-bold">{{ $row['office'] }}</td>
                        <td class="tnum">{{ number_format($row['transactions']) }}</td>
                        <td class="tnum">{{ $row['total_display'] }}</td>
                        <td class="tnum font-weight-bold" style="color: var(--sta-brand);">{{ $row['avg_display'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
