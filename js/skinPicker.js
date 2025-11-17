 const modelViewer = document.getElementById('skinModel');
        const fileInput = document.getElementById('textureInput');

        fileInput.addEventListener('change', async (event) => {
            const file = event.target.files[0];
            if (!file) return;


            const url = URL.createObjectURL(file);


            const texture = await modelViewer.createTexture(url, file.type);


            const material = modelViewer.model.materials[0];
            material.pbrMetallicRoughness.baseColorTexture.setTexture(texture);


        });