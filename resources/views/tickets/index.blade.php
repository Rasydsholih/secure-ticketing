<!DOCTYPE html>
<html>
<head>
    <title>Daftar Ticket</title>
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

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>
<body>

<div class="glass-container">

    <h1><i class="fa-solid fa-ticket"></i> Ticket Management</h1>

    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Ticket
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Title</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($tickets as $ticket)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><i class="fa-solid fa-file-lines"></i> {{ $ticket->title }}</td>
            <td>
                <span class="badge {{ $ticket->status }}">
                    {{ ucfirst($ticket->status) }}
                </span>
            </td>
            <td style="display:flex; gap:8px;">
                <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-primary">
                    <i class="fa-solid fa-eye"></i>
                </a>

                <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-primary">
                    <i class="fa-solid fa-pen"></i>
                </a>

                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>


</body>
</html>
