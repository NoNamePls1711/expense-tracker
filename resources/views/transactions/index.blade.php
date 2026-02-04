<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4 text-center">💰 บันทึกรายรับ – รายจ่าย</h2>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <h5>รายรับ</h5>
                    <h3>{{ number_format($income) }} บาท</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-danger shadow-sm">
                <div class="card-body">
                    <h5>รายจ่าย</h5>
                    <h3>{{ number_format($expense) }} บาท</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <h5>คงเหลือ</h5>
                    <h3>{{ number_format($balance) }} บาท</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">เพิ่มรายการ</h5>

            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="title" class="form-control" placeholder="ชื่อรายการ" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="amount" class="form-control" placeholder="จำนวนเงิน" required>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="income">รายรับ</option>
                            <option value="expense">รายจ่าย</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">บันทึก</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h5>รายการทั้งหมด</h5>

            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th>ชื่อ</th>
                    <th>จำนวน</th>
                    <th>ประเภท</th>
                    <th width="120">จัดการ</th>
                </tr>
                </thead>
                <tbody>
                @foreach($transactions as $t)
                    <tr>
                        <td>{{ $t->title }}</td>
                        <td>{{ number_format($t->amount) }}</td>
                        <td>
                            <span class="badge {{ $t->type == 'income' ? 'bg-success' : 'bg-danger' }}">
                                {{ $t->type == 'income' ? 'รายรับ' : 'รายจ่าย' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('transactions.edit',$t->id) }}" class="btn btn-sm btn-warning">แก้ไข</a>
                            <form method="POST" action="{{ route('transactions.destroy',$t->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('ลบรายการนี้?')">ลบ</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{-- Chart --}}
<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h5 class="mb-3 text-center">📊 สรุปรายรับ – รายจ่าย</h5>
        <canvas id="expenseChart" height="120"></canvas>
    </div>
</div>


</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('expenseChart'), {
    type: 'bar',
    data: {
        labels: ['รายรับ', 'รายจ่าย'],
        datasets: [{
            label: 'จำนวนเงิน (บาท)',
            data: [{{ $income }}, {{ $expense }}],
            backgroundColor: ['#198754', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>
