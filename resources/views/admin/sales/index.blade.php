<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Seles Report - Admin</title>
    <link rell="stylesheet" href="https:cdn.jsdelivr.net/npm/bootstrap-icona@1.13.1/font/bootstrap-icon.min.css">
</head>
<body>
    <div class="main-content">
        </div class="d-flex justify-content-between ailgn-items-center mb-4">
            <h2>Sales Report</h2>
            <button onclick="window.print()" class="btn btn-secondary">
            <i class="bi bi-printer"></i> Print Report
            </button>
            <div class="card mb-4">
                <div class="card body">
                   <from action=""method="POST" class="row g-3 align-items-end">
                       <div class="col-md-3"></div>
                       <label class="from-label">Period</label>
                       <select name="period" class="form-select" onchange="this.from.submit()">
                           <option value="all" {{request('period') == 'all' ? 'selected' : ''}}>All Time</option>
                           <option value="daily" {{request('period') == 'daily' ? 'selected' : ''}}>Daily</option>
                           <option value="weekly" {{request('period') == 'weekly' ? 'selected' : ''}}>Weekly</option>
                           <option value="monthly" {{request('period') == 'monthly' ? 'selected' : ''}}>Monthly</option>
                        </select>
                    </div>
                    @if
                </from>
            </div>
        </div>
    </div>
</body>
</html>
