<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขรายการ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="mb-4">✏️ แก้ไขรายการ</h3>

            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">ชื่อรายการ</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ $transaction->title }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">จำนวนเงิน</label>
                    <input
                        type="number"
                        name="amount"
                        class="form-control"
                        value="{{ $transaction->amount }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">ประเภท</label>
                    <select name="type" class="form-select" required>
                        <option value="income" {{ $transaction->type == 'income' ? 'selected' : '' }}>
                            รายรับ
                        </option>
                        <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>
                            รายจ่าย
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success">
                        💾 บันทึกการแก้ไข
                    </button>

                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                        ↩️ กลับ
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
