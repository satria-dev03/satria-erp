<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; background-color: #f9fafb; padding: 20px;">
    <div style="max-width: 500px; margin: 0 auto; background-color: #ffffff; padding: 24px; border-radius: 12px; border: 1px solid #e5e7eb;">
        <h2 style="color: #2563eb; margin-top: 0;">Selamat! Pendaftaran Berhasil</h2>
        
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        <p>Sekolah Anda telah berhasil terdaftar di platform <strong>Satria ERP</strong>. Berikut adalah data akses login akun Anda:</p>
        
        <div style="background-color: #f3f4f6; padding: 16px; border-radius: 8px; margin: 20px 0;">
            <p style="margin: 0 0 8px 0;"><strong>Email:</strong> {{ $user->email }}</p>
            <p style="margin: 0;"><strong>Password Default:</strong> {{ $password }}</p>
        </div>

        <p style="font-size: 14px; color: #6b7280;">Silakan gunakan informasi di atas untuk masuk ke portal sekolah dan lakukan penggantian password secara berkala.</p>
        
        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">
        <p style="margin: 0; font-size: 12px; color: #9ca3af;">Email ini dikirim secara otomatis oleh sistem Satria ERP.</p>
    </div>
</body>
</html>