<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>ফাইল আপলোড</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;max-width:720px;margin:40px auto;padding:0 16px;}
        .card{border:1px solid #e5e7eb;border-radius:12px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
        .btn{display:inline-block;padding:10px 16px;border-radius:10px;border:1px solid #111827;background:#111827;color:#fff;text-decoration:none;font-weight:600;cursor:pointer}
        .btn:disabled{opacity:.6;cursor:not-allowed}
        .error{color:#b91c1c;margin-top:8px}
        label{display:block;margin-bottom:8px;font-weight:600}
        input[type=file]{display:block;margin-bottom:16px}
        .muted{color:#6b7280;font-size:14px}
    </style>
</head>
<body>
    <h1>ফাইল আপলোড ফর্ম</h1>

    <div class="card">
        <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="document">আপনার ফাইল নির্বাচন করুন</label>
            <input type="file" name="document" id="document" required>

            @error('document')
                <div class="error">{{ $message }}</div>
            @enderror

            <button class="btn" type="submit">আপলোড করুন</button>
            <p class="muted">সর্বোচ্চ 5MB। যেকোনো ফাইল টাইপ অনুমোদিত (ডেমোর জন্য)।</p>
        </form>
    </div>
</body>
</html>
