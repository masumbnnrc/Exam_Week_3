
@php
    $success = session('success');
    $data = $data ?? session('submitted');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg1:#e6f3ff; --bg2:#e6ffef; --card:#ffffff; --text:#0f172a; --muted:#64748b; }
        * { box-sizing: border-box; }
        body {
            margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--bg2) 0%, var(--bg1) 100%);
            display: grid; place-items: center; padding: 24px;
        }
        .container { width: 100%; max-width: 720px; }
        .card { background: var(--card); border-radius: 16px; box-shadow: 0 10px 30px rgba(2,6,23,0.08); padding: 28px; }
        h1 { margin: 0 0 8px; font-size: 28px; color: var(--text); }
        p.lead { margin: 0 0 20px; color: var(--muted); }
        .alert {
            padding: 12px 14px; border-radius: 10px; margin-bottom: 12px; font-size: 14px;
            background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;
        }
        .grid { display: grid; grid-template-columns: 150px 1fr; gap: 10px 14px; margin-top: 10px; }
        .key { font-weight: 600; color: var(--muted); }
        a.btn {
            display:inline-block; margin-top:16px; padding: 10px 14px; border-radius: 10px; text-decoration:none;
            background:#0ea5e9; color:#fff; font-weight:700;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Confirmation</h1>
            <p class="lead">Below is the data you submitted.</p>

            @if($success)
                <div class="alert">{{ $success }}</div>
            @endif

            @if($data)
                <div class="grid">
                    <div class="key">Name</div><div>{{ $data['name'] ?? '' }}</div>
                    <div class="key">Email</div><div>{{ $data['email'] ?? '' }}</div>
                    <div class="key">Subject</div><div>{{ $data['subject'] ?? '' }}</div>
                    <div class="key">Message</div><div>{{ $data['message'] ?? '' }}</div>
                </div>
            @else
                <p>No submitted data found in session. Please submit the form again.</p>
            @endif

            <a class="btn" href="{{ route('contact.create') }}">Back to Form</a>
        </div>
    </div>
</body>
</html>
