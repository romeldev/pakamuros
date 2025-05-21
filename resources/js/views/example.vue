<template>
    <div class="ma-5">

        <Concentimiento />


        <v-btn @click="onCapture" :loading="loading">capture</v-btn>


            <canvas
                ref="canvas"
                width="500"
                height="500"
                style="border:1px solid #ccc; margin-top: 20px; display: none;"
            ></canvas>


            hola
            <v-img :src="imageSrc" width="500"></v-img>

    </div>
</template>

<script>
import Concentimiento from '@moduleFhir/components/Renhice/Consentimiento.vue';
export default {
    components: {
        Concentimiento
    },
    data() {
        return {
            loading: false,
            imageSrc: null,
        }
    },
    methods: {
        async onCapture() {
            try {
                this.loading = true;
                const { data } = await axios.get('http://localhost:8080/api/capture');
                if(data.success) {
                    this.processImage(data.data);
                }else {
                    this.$toast('error', data.message);
                }
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.loading = false;
            }
        },


        processImage(imageB64) {
            const width = 500;
            const height = 500;
            const raw = atob(imageB64); // decode base64 a binary string

            const buffer = new Uint8Array(raw.length);
            for (let i = 0; i < raw.length; i++) {
                buffer[i] = raw.charCodeAt(i);
            }

             // Construye el ImageData para canvas
            const ctx = this.$refs.canvas.getContext("2d");
            const imageData = ctx.createImageData(width, height);

            for (let i = 0; i < buffer.length; i++) {
                // const val = buffer[i]; // no invertir
                const val = 255 - buffer[i]; // invertir si es necesario
                imageData.data[i * 4 + 0] = val; // R
                imageData.data[i * 4 + 1] = val; // G
                imageData.data[i * 4 + 2] = val; // B
                imageData.data[i * 4 + 3] = 255; // A
            }

            ctx.putImageData(imageData, 0, 0);


            // Convertir el canvas a base64
            const image = this.canvasToImage(this.$refs.canvas);

            this.imageSrc = image;
            

        },

        canvasToImage(canvas) {
            return canvas.toDataURL('image/png');
        }
    }
}
</script>