<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notes PWA</title>

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">

    <!-- Theme Color -->
    <meta name="theme-color" content="#4f46e5">

    <style>

        body{
            font-family: Arial;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .container{
            width: 90%;
            max-width: 900px;
            margin: auto;
            margin-top: 40px;
        }

        .card{
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        input, textarea{
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .btn{
            background: #4f46e5;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-danger{
            background: #dc2626;
        }

        /* Install Button */

        #installBtn{

            position: fixed;
            bottom: 20px;
            right: 20px;

            background: #4f46e5;
            color: white;

            padding: 14px 22px;

            border: none;
            border-radius: 10px;

            font-size: 16px;

            cursor: pointer;

            z-index: 9999;

            display: none;

            box-shadow: 0 4px 10px rgba(0,0,0,0.2);

        }

        #installBtn:hover{
            background: #4338ca;
        }

    </style>

</head>
<body>

<div class="container">

    @yield('content')

</div>

<!-- INSTALL BUTTON -->

<button id="installBtn">
    Install App
</button>

<!-- SERVICE WORKER -->

<script>

if ('serviceWorker' in navigator) {

    window.addEventListener('load', () => {

        navigator.serviceWorker.register('/service-worker.js')

        .then((registration) => {

            console.log('Service Worker Registered');

        })

        .catch((error) => {

            console.log('SW Error:', error);

        });

    });

}

</script>

<!-- INSTALL PROMPT -->

<script>

let deferredPrompt;

const installBtn = document.getElementById('installBtn');

window.addEventListener('beforeinstallprompt', (e) => {

    console.log('Install Prompt Available');

    e.preventDefault();

    deferredPrompt = e;

    installBtn.style.display = 'block';

});

installBtn.addEventListener('click', async () => {

    if (!deferredPrompt) {

        alert('Install prompt not ready yet.');

        return;

    }

    deferredPrompt.prompt();

    const result = await deferredPrompt.userChoice;

    console.log(result.outcome);

    if (result.outcome === 'accepted') {

        console.log('User installed the app');

        installBtn.style.display = 'none';

    }

    deferredPrompt = null;

});

</script>

</body>
</html>