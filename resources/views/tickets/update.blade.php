<!DOCTYPE html>
<html>
<head>
    <title>Edit Ticket</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea, #764ba2, #ff6a88);
        background-size: 300% 300%;
        animation: gradientMove 10s ease infinite;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .glass-container {
        width: 100%;
        max-width: 1000px;
        padding: 35px;
        border-radius: 25px;

        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);

        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);

        color: white;
        transition: 0.3s;
    }

    .glass-container:hover {
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
    }

    h1 {
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    a {
        text-decoration: none;
        color: white;
    }

    .btn {
        padding: 8px 18px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: linear-gradient(45deg, #00c6ff, #0072ff);
    }

    .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0,114,255,0.5);
    }

    .btn-danger {
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
    }

    .btn-danger:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(255,75,43,0.5);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table th, table td {
        padding: 14px;
        text-align: left;
    }

    table th {
        background: rgba(255,255,255,0.2);
        border-radius: 8px;
    }

    table tr {
        border-bottom: 1px solid rgba(255,255,255,0.2);
        transition: 0.3s;
    }

    table tr:hover {
        background: rgba(255,255,255,0.1);
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .open {
        background: #00ffcc;
        color: #003333;
    }

    .process {
        background: #ffc107;
        color: #333;
    }

    .closed {
        background: #ff4b5c;
        color: white;
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.3);
        background: rgba(255,255,255,0.2);
        color: white;
        margin-top: 5px;
        margin-bottom: 15px;
        outline: none;
    }

    label {
        font-weight: 500;
    }

    .form-card {
        margin-top: 20px;
        padding: 30px;
        border-radius: 20px;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 14px;
        opacity: 0.9;
    }

    input:focus, textarea:focus, select:focus {
        border: 1px solid #00c6ff;
        box-shadow: 0 0 10px rgba(0,198,255,0.6);
    }

    textarea {
        resize: none;
        height: 100px;
    }

    .error-message {
        color: #ff4b5c;
        font-size: 13px;
        margin-top: 5px;
    }

    .action-buttons {
        margin-top: 20px;
        display: flex;
        gap: 15px;
    }

    .current-status {
        margin-bottom: 15px;
    }


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
<div class="glass-container">

    <h1>
        <i class="fa-solid fa-pen-to-square"></i>
        Edit Ticket
    </h1>

    {{-- Badge status saat ini --}}
    <div class="current-status">
        <span class="badge {{ $ticket->status }}">
            Status Saat Ini: {{ ucfirst($ticket->status) }}
        </span>
    </div>

    <div class="form-card">
        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>
                    <i class="fa-solid fa-heading"></i> Title
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $ticket->title) }}"
                       placeholder="Edit judul ticket">

                @error('title')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <i class="fa-solid fa-align-left"></i> Description
                </label>
                <textarea name="description"
                          placeholder="Edit deskripsi ticket">{{ old('description', $ticket->description) }}</textarea>

                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <i class="fa-solid fa-signal"></i> Status
                </label>
                <select name="status">
                    <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="process" {{ $ticket->status == 'process' ? 'selected' : '' }}>Process</option>
                    <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>

                @error('status')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Update
                </button>

                <a href="{{ route('tickets.index') }}" class="btn btn-danger">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

        </form>
    </div>

</div>

</body>
</html>
