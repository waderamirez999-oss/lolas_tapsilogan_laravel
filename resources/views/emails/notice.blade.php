<!DOCTYPE html>
<html>
<body style="margin:0;background:#FFF1EC;font-family:Arial,Helvetica,sans-serif;color:#3E2A24;">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px;">
    <table width="520" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:14px;overflow:hidden;">
        <tr><td style="background:#B5321F;color:#ffffff;padding:18px 24px;font-size:20px;font-weight:bold;">Lola's Tapsilogan</td></tr>
        <tr><td style="padding:24px;">
            <h2 style="margin:0 0 12px;font-size:20px;">{{ $title }}</h2>
            @foreach($lines as $line)
                <p style="margin:6px 0;font-size:14px;line-height:1.5;">{{ $line }}</p>
            @endforeach
            @if($url && $button)
                <p style="margin:20px 0 0;"><a href="{{ $url }}" style="background:#B5321F;color:#ffffff;text-decoration:none;padding:10px 22px;border-radius:24px;font-size:14px;display:inline-block;">{{ $button }}</a></p>
            @endif
        </td></tr>
        <tr><td style="padding:14px 24px;background:#FDE8E0;font-size:12px;color:#7a6a64;">Poblacion, Tayug, Pangasinan · Open daily 6 AM – 10 PM</td></tr>
    </table>
</td></tr></table>
</body>
</html>
