
@php
    $success = session('success');
    $warning = session('warning');
    $errorsList = $errors->all();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg1:#e6f3ff; --bg2:#e6ffef; --card:#ffffff; --text:#0f172a; --muted:#64748b; }
        * { box-sizing: border-box; }
        body {
            margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            min-height: 100vh;
            background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
            display: grid; place-items: center; padding: 24px;
        }
        .container { width: 100%; max-width: 720px; }
        .card { background: var(--card); border-radius: 16px; box-shadow: 0 10px 30px rgba(2,6,23,0.08); padding: 28px; }
        h1 { margin: 0 0 8px; font-size: 28px; color: var(--text); }
        p.lead { margin: 0 0 20px; color: var(--muted); }
        .alert {
            padding: 12px 14px; border-radius: 10px; margin-bottom: 12px; font-size: 14px;
        }
        .alert.success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert.warning { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .alert.error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        label { display:block; font-weight:600; margin: 14px 0 6px; }
        input, textarea {
            width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;
            font-size: 16px; background: #f8fafc;
        }
        textarea { min-height: 140px; resize: vertical; }
        button {
            margin-top: 18px; width: 100%; padding: 12px 16px; border: none; border-radius: 12px; cursor: pointer;
            background: #0ea5e9; color: white; font-weight: 700; font-size: 16px;
            box-shadow: 0 6px 18px rgba(14,165,233,0.35);
        }
        button:hover { filter: brightness(0.95); }
        .footer { margin-top: 14px; text-align:center; color: var(--muted); font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Contact us</h1>
            <p class="lead">Fill the form and submit. On success, you'll be redirected to a confirmation page.</p>

            @if($success)
                <div class="alert success">{{ $success }}</div>
            @endif

            @if($warning)
                <div class="alert warning">{{ $warning }}</div>
            @endif

            @if($errorsList)
                <div class="alert error">
                    <strong>Please fix the following:</strong>
                    <ul style="margin:8px 0 0 18px;">
                        @foreach($errorsList as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" novalidate>
                @csrf
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your name">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">

                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Subject">

                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Type your message">{{ old('message') }}</textarea>

                <button type="submit">Send & Continue</button>
            </form>
            <div class="footer">
                This demo uses Session flash to show a success message and pass submitted data to the confirmation page.
            </div>
        </div>
    </div>
</body>
</html>
