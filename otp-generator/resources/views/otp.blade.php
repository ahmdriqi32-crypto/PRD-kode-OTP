<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OTP Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            font-size: 28px;
            letter-spacing: 2px;
            margin-bottom: 28px;
            color: #1f2937;
        }

        .field {
            margin-bottom: 20px;
            text-align: left;
        }

        .field label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #4b5563;
            margin-bottom: 8px;
        }

        select,
        button {
            width: 100%;
            padding: 12px 16px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            cursor: pointer;
        }

        button.btn-generate {
            background: #2563eb;
            color: #ffffff;
            border: none;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 24px;
            transition: background 0.2s;
        }

        button.btn-generate:hover {
            background: #1d4ed8;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .otp-label {
            font-size: 14px;
            font-weight: bold;
            color: #4b5563;
            margin-bottom: 10px;
        }

        .otp-box {
            border: 2px dashed #9ca3af;
            border-radius: 8px;
            padding: 24px;
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 10px;
            color: #111827;
            background: #f9fafb;
            margin-bottom: 20px;
            font-variant-numeric: tabular-nums;
        }

        .otp-box.empty {
            color: #9ca3af;
        }

        button.btn-copy {
            background: #10b981;
            color: #ffffff;
            border: none;
            font-weight: bold;
            letter-spacing: 1px;
            transition: background 0.2s;
        }

        button.btn-copy:hover {
            background: #059669;
        }

        .message {
            margin-top: 14px;
            font-size: 14px;
            color: #6b7280;
            min-height: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>OTP GENERATOR</h1>

        <div class="field">
            <label for="length">Panjang OTP</label>
            <select id="length">
                <option value="6" selected>6 Digit</option>
                <option value="4">4 Digit</option>
            </select>
        </div>

        <button id="btn-generate" class="btn-generate">GENERATE OTP</button>

        <div class="otp-label">Kode OTP</div>
        <div id="otp-box" class="otp-box empty">------</div>

        <button id="btn-copy" class="btn-copy" disabled>COPY</button>
        <div id="message" class="message"></div>
    </div>

    <script>
        (function () {
            const generateBtn = document.getElementById('btn-generate');
            const copyBtn = document.getElementById('btn-copy');
            const lengthSelect = document.getElementById('length');
            const otpBox = document.getElementById('otp-box');
            const message = document.getElementById('message');

            let currentOtp = null;

            generateBtn.addEventListener('click', async () => {
                message.textContent = '';
                generateBtn.disabled = true;
                generateBtn.textContent = 'MEMPROSES...';

                try {
                    const response = await fetch('/otp/generate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ length: lengthSelect.value })
                    });

                    if (!response.ok) {
                        throw new Error('Gagal generate OTP');
                    }

                    const data = await response.json();
                    currentOtp = data.otp;
                    otpBox.textContent = currentOtp;
                    otpBox.classList.remove('empty');
                    copyBtn.disabled = false;
                } catch (error) {
                    otpBox.textContent = '------';
                    otpBox.classList.add('empty');
                    copyBtn.disabled = true;
                    message.textContent = error.message;
                } finally {
                    generateBtn.disabled = false;
                    generateBtn.textContent = 'GENERATE OTP';
                }
            });

            copyBtn.addEventListener('click', async () => {
                if (!currentOtp) return;

                try {
                    await navigator.clipboard.writeText(currentOtp);
                    message.textContent = 'OTP disalin ke clipboard!';
                } catch (error) {
                    const textarea = document.createElement('textarea');
                    textarea.value = currentOtp;
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textarea);
                    message.textContent = 'OTP disalin ke clipboard!';
                }
            });
        })();
    </script>
</body>
</html>
