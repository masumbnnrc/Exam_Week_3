<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>আপলোড সফল</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;max-width:720px;margin:40px auto;padding:0 16px;}
        .ok{background:#ecfdf5;border:1px solid #10b98133;color:#065f46;padding:16px;border-radius:12px;margin-bottom:16px}
        .warn{background:#fff7ed;border:1px solid #f59e0b33;color:#92400e;padding:16px;border-radius:12px;margin-bottom:16px}
        .card{border:1px solid #e5e7eb;border-radius:12px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
        .link{display:inline-block;margin-top:8px}
        code{background:#f3f4f6;padding:2px 6px;border-radius:6px}
    </style>
</head>
<body>
    <h1>আপলোড সফল 🎉</h1>

    @if($fileUploaded)
        <div class="ok">কুকি সেট হয়েছে: <code>file_uploaded=true</code></div>
    @else
        <div class="warn">কুকি পাওয়া যায়নি। আপনার ব্রাউজারে কুকি ব্লকড কিনা দেখুন।</div>
    @endif

    @if($filePath)
        <div class="card">
            <p><strong>অরিজিনাল নাম:</strong> {{ $originalName }}</p>
            <p><strong>স্টোরেজ পাথ:</strong> <code>storage/app/public/{{ $filePath }}</code></p>
            <p class="link">
                <a href="{{ asset('storage/'.$filePath) }}" target="_blank">ফাইল দেখুন / ডাউনলোড করুন</a>
            </p>
        </div>
    @else
        <p>সেশন ডাটা পাওয়া যায়নি। সরাসরি এই পেজে আসলে এমন হতে পারে।</p>
    @endif

    <p style="margin-top:16px;">
        <a href="{{ route('upload.form') }}">↩️ আবার আপলোড করুন</a>
    </p>
</body>
</html>
