@extends('layouts.app')

@section('content')
<div class="page-header">
    <h4>Scan Attendance</h4>
    <p>Point the camera at the student's QR code to mark attendance</p>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Camera</div>
            <div class="card-body p-3">
                <div id="reader" style="width:100%;"></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Scan Result</div>
            <div class="card-body p-4">
                <div id="status" class="text-muted" style="font-size:0.9rem;">
                    Waiting for scan...
                </div>
                <div id="result" class="mt-3" style="font-size:1rem; font-weight:600;"></div>
                <div id="scan-time" class="text-muted mt-1" style="font-size:0.8rem;"></div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Instructions</div>
            <div class="card-body p-4">
                <ol class="mb-0" style="font-size:0.875rem; color:#555; padding-left:1.2rem; line-height:2;">
                    <li>Allow camera access when prompted</li>
                    <li>Hold the student's QR code in front of the camera</li>
                    <li>Wait for the confirmation message</li>
                    <li>Each student can only be marked once per day</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let lastScanned = '';
    let scanning = true;

    const html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        async (decodedText) => {
            if (!scanning || decodedText === lastScanned) return;

            scanning = false;
            lastScanned = decodedText;

            const statusDiv = document.getElementById('status');
            const resultDiv = document.getElementById('result');
            const timeDiv = document.getElementById('scan-time');

            statusDiv.innerHTML = 'Processing...';
            statusDiv.style.color = '#f0a500';
            resultDiv.innerHTML = '';

            try {
                const response = await fetch('{{ route("attendance.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ student_id: decodedText })
                });

                const data = await response.json();
                const now = new Date().toLocaleTimeString();

                if (data.success) {
                    statusDiv.innerHTML = 'Marked Present';
                    statusDiv.style.color = '#198754';
                    resultDiv.innerHTML = data.message;
                    resultDiv.style.color = '#198754';
                } else {
                    statusDiv.innerHTML = 'Notice';
                    statusDiv.style.color = '#dc3545';
                    resultDiv.innerHTML = data.message;
                    resultDiv.style.color = '#dc3545';
                }

                timeDiv.innerHTML = 'Scanned at ' + now;

            } catch (e) {
                statusDiv.innerHTML = 'Error';
                statusDiv.style.color = '#dc3545';
                resultDiv.innerHTML = 'Something went wrong. Please try again.';
                resultDiv.style.color = '#dc3545';
            }

            setTimeout(() => {
                scanning = true;
                lastScanned = '';
                statusDiv.innerHTML = 'Waiting for scan...';
                statusDiv.style.color = '#6c757d';
                resultDiv.innerHTML = '';
                timeDiv.innerHTML = '';
            }, 3000);
        }
    ).catch(() => {
        document.getElementById('status').innerHTML = 'Camera not accessible. Please allow camera permission.';
        document.getElementById('status').style.color = '#dc3545';
    });
</script>
@endsection