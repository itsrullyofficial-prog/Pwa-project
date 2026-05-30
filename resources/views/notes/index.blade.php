<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#4f46e5">

    <link rel="manifest" href="/manifest.json">

    <link rel="apple-touch-icon"
          href="/icons/icon-192.png">

    <title>Cashoo Notes</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f3f4f6;
            margin:0;
            padding:0;
        }

        .container{
            width:80%;
            margin:auto;
            padding:40px 0;
        }

        h1{
            font-size:45px;
            margin-bottom:20px;
        }

        .top-buttons{
            display:flex;
            gap:10px;
            margin-bottom:20px;
        }

        .btn{
            border:none;
            padding:12px 20px;
            border-radius:10px;
            color:white;
            cursor:pointer;
            font-size:16px;
        }

        .btn-add{
            background:#4f46e5;
        }

        .btn-install{
            background:#059669;
            display:none;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            margin-bottom:25px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .card h2{
            margin:0 0 10px;
        }

        .actions{
            margin-top:15px;
        }

        .btn-edit{
            background:#4f46e5;
        }

        .btn-delete{
            background:#dc2626;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>Cashoo Notes</h1>

    <div class="top-buttons">

        <button class="btn btn-add">
            Add Note
        </button>

        <button id="installBtn"
                class="btn btn-install">

            Install App

        </button>

    </div>

    <div class="card">

        <h2>Pokemon</h2>

        <p>Game</p>

        <div class="actions">

            <button class="btn btn-edit">
                Edit
            </button>

            <button class="btn btn-delete">
                Delete
            </button>

        </div>

    </div>

    <div class="card">

        <h2>Final Exam Application</h2>

        <p>Manifesting PASAR UNTA KO</p>

        <div class="actions">

            <button class="btn btn-edit">
                Edit
            </button>

            <button class="btn btn-delete">
                Delete
            </button>

        </div>

    </div>

</div>

<script>

    let deferredPrompt;

    const installBtn =
        document.getElementById('installBtn');

    window.addEventListener(
        'beforeinstallprompt',
        (e) => {

            e.preventDefault();

            deferredPrompt = e;

            installBtn.style.display = 'block';

            console.log('Install Prompt Ready');

        }
    );

    installBtn.addEventListener(
        'click',
        async () => {

            if (!deferredPrompt) return;

            deferredPrompt.prompt();

            const {
                outcome
            } = await deferredPrompt.userChoice;

            console.log(outcome);

            deferredPrompt = null;

            installBtn.style.display = 'none';

        }
    );

</script>

</body>
</html>