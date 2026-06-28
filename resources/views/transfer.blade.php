<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transfer Money</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }

        .card h1 {
            font-size: 24px;
            color: #1a202c;
            margin-bottom: 8px;
        }

        .card p.subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 24px;
        }

        .input-wrap .currency {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-weight: 600;
        }

        input[type="text"] {
            width: 100%;
            padding: 14px 16px 14px 36px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
        }

        button:hover {
            opacity: 0.92;
        }

        button:active {
            transform: scale(0.99);
        }

        .alert {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #276749;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .alert.error {
            background: #fff5f5;
            border-color: #feb2b2;
            color: #c53030;
        }

        input.is-invalid {
            border-color: #fc8181;
        }

        input.is-invalid:focus {
            border-color: #fc8181;
            box-shadow: 0 0 0 3px rgba(252, 129, 129, 0.15);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Transfer Money</h1>
        <p class="subtitle">Enter the amount you want to transfer.</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">{{ $errors->first('transfer') }}</div>
        @endif

        <form action="{{ route('transfer.send') }}" method="POST">
            @csrf
            <label for="transfer">Amount</label>
            <div class="input-wrap">
                <span class="currency">$</span>
                <input type="text" id="transfer" name="transfer" placeholder="0.00"
                       value="{{ old('transfer') }}"
                       class="@error('transfer') is-invalid @enderror">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>
</body>
</html>
