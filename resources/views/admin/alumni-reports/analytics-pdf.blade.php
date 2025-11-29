<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Alumni Analytics Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #0d6efd;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background: #0d6efd;
            color: white;
            padding: 8px 15px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .metrics-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .metric-box {
            display: table-cell;
            width: 16.66%;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .metric-value {
            font-size: 24px;
            font-weight: bold;
            color: #0d6efd;
        }
        .metric-label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f5f5f5;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Alumni Data Analytics Report</h1>
        <p>Generated on {{ date('F d, Y \a\t h:i A') }}</p>
    </div>

    <!-- Key Metrics -->
    <div class="section">
        <div class="section-title">Key Performance Metrics</div>
        <div class="metrics-grid">
            <div class="metric-box">
                <div class="metric-value">{{ number_format($totalAlumni) }}</div>
                <div class="metric-label">Total Alumni</div>
            </div>
            <div class="metric-box">
                <div class="metric-value">{{ number_format($totalProfiles) }}</div>
                <div class="metric-label">Complete Profiles</div>
            </div>
            <div class="metric-box">
                <div class="metric-value">{{ number_format($employedCount) }}</div>
                <div class="metric-label">Employed</div>
            </div>
            <div class="metric-box">
                <div class="metric-value">{{ number_format($unemployedCount) }}</div>
                <div class="metric-label">Unemployed</div>
            </div>
            <div class="metric-box">
                <div class="metric-value">{{ $employmentRate }}%</div>
                <div class="metric-label">Employment Rate</div>
            </div>
            <div class="metric-box">
                <div class="metric-value">{{ $courseRelatedRate }}%</div>
                <div class="metric-label">Course Related</div>
            </div>
        </div>
    </div>

    <!-- Employment Status Distribution -->
    <div class="section">
        <div class="section-title">Employment Status Distribution</div>
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @php $totalStatus = $employmentStatusData->sum('count'); @endphp
                @foreach($employmentStatusData as $status)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $status->employment_status)) }}</td>
                        <td>{{ $status->count }}</td>
                        <td>{{ $totalStatus > 0 ? round(($status->count / $totalStatus) * 100, 1) : 0 }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Industry Distribution -->
    <div class="section">
        <div class="section-title">Top Industries</div>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Industry</th>
                    <th>Alumni Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach($industryData as $index => $industry)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $industry->industry_type)) }}</td>
                        <td>{{ $industry->count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="page-break"></div>

    <!-- Course Effectiveness -->
    <div class="section">
        <div class="section-title">Course Effectiveness Analysis</div>
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Total Alumni</th>
                    <th>Employed</th>
                    <th>Employment Rate</th>
                    <th>Relevance Rate</th>
                    <th>Score</th>
                    <th>Rating</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courseEffectiveness as $course)
                    <tr>
                        <td>{{ $course['course'] }}</td>
                        <td>{{ $course['total_alumni'] }}</td>
                        <td>{{ $course['employed'] }}</td>
                        <td>{{ $course['employment_rate'] }}%</td>
                        <td>{{ $course['relevance_rate'] }}%</td>
                        <td><strong>{{ $course['effectiveness_score'] }}</strong></td>
                        <td>
                            <span class="badge badge-{{ $course['rating']['color'] }}">
                                {{ $course['rating']['label'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Summary & Recommendations -->
    <div class="section">
        <div class="section-title">Summary & Key Insights</div>
        <ul>
            <li><strong>Employment Rate:</strong> {{ $employmentRate }}% of alumni with complete profiles are currently employed.</li>
            <li><strong>Course Relevance:</strong> {{ $courseRelatedRate }}% of employed alumni are working in jobs related to their course.</li>
            <li><strong>Total Profiles:</strong> {{ $totalProfiles }} alumni have completed their career profiles.</li>
            @if(count($courseEffectiveness) > 0)
                <li><strong>Top Performing Course:</strong> {{ $courseEffectiveness[0]['course'] }} with an effectiveness score of {{ $courseEffectiveness[0]['effectiveness_score'] }}.</li>
            @endif
        </ul>
    </div>

    <div class="footer">
        <p>This report was automatically generated by the Alumni Portal System.</p>
        <p>For questions or concerns, please contact the system administrator.</p>
    </div>
</body>
</html>
