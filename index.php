<html>

<head>
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <title>

        Тестируем PHP

    </title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="https://e.mospolytech.ru/assets/logo-4d9aa449.png" type="image/x-icon">
</head>

<body>
    <header>
        <img class="compact-logo" src="https://e.mospolytech.ru/assets/logo-4d9aa449.png" alt="В начало"></img>
        <h1>Task 1?</h1>
    </header>
    <main><?php echo 'current date:',  date("Y-m-d H:i:s"); ?>
        <model-viewer id="skinModel" src="untitled.glb" ar ar-modes="webxr scene-viewer quick-look" camera-controls tone-mapping="neutral" poster="poster.webp" shadow-intensity="1"> </model-viewer>
        <div class="upload-container">

            <input type="file" id="textureInput" accept="image/*">
        </div>
    </main>

    <footer>
        <div class="tenor-gif-embed" data-postid="19109155" data-share-method="host" data-aspect-ratio="1.1985" data-width="10%"><a href="https://tenor.com/view/polish-cow-cow-dancing-dance-dancing-cow-gif-19109155">Polish Cow Cow GIF</a>from <a href="https://tenor.com/search/polish+cow-gifs">Polish Cow GIFs</a></div>
        <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
    </footer>

    <script>
        const modelViewer = document.getElementById('skinModel');
        const fileInput = document.getElementById('textureInput');

        fileInput.addEventListener('change', async (event) => {
            const file = event.target.files[0];
            if (!file) return;

            // Create object URL from uploaded file  
            const url = URL.createObjectURL(file);

            // Create texture from the uploaded file  
            const texture = await modelViewer.createTexture(url, file.type);

            // Apply to base color texture of first material  
            const material = modelViewer.model.materials[0];
            material.pbrMetallicRoughness.baseColorTexture.setTexture(texture);

            // Optional: Clean up object URL after texture loads  
            // URL.revokeObjectURL(url);  
        });
    </script>
</body>

</html>