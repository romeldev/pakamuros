<template>
    <div>
        <v-card outlined>
            <div class="d-flex justify-space-between align-center px-2">

                <div class="v-label theme--light" :class="{ 'error--text': error }">{{ label }}</div>

                <v-btn icon @click="onCapture" :loading="loading" v-if="!_hasFingerprint"
                    title="Capturar huella dactilar">
                    <v-icon :color="error? 'error':  null">mdi-line-scan</v-icon>
                </v-btn>
                <v-btn icon @click="onClear" :loading="loading" v-else>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </div>

            <v-divider class="my-0" v-if="_hasFingerprint"></v-divider>

            <canvas ref="canvas" width="500" height="500" style="display: none;"></canvas>
            <v-card-text class="text-center" v-show="_hasFingerprint">
                <!-- <v-img :src="imageSrc" width="100" class="mx-auto"></v-img> -->
                <img v-if="_hasFingerprint" :src="imageSrc" :width="imageWidth" class="mx-auto" />
            </v-card-text>
        </v-card>
        <div class="v-text-field__details px-3 mt-1" v-if="!!errorMessages">
            <div class="v-messages theme--light error--text" role="alert">
                <div class="v-messages__wrapper">
                    <div class="v-messages__message">{{ errorMessages }}</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        label: {
            type: String,
            default: 'Huella dactilar'
        },

        error: {
            type: Boolean,
            default: false
        },

        errorMessages: {
            type: String,
            default: null
        },

        imageWidth: {
            type: undefined,
            default: 100
        },

        value: {
            type: String,
            default: null
        }
    },

    data() {
        return {
            loading: false,
            imageSrc: null,
        }
    },

    computed: {
        _hasFingerprint() {
            return !!this.imageSrc;
        }
    },

    methods: {
        async onCapture() {
            try {
                this.loading = true;
                this.resetCanvas();
                const { data } = await axios.get('http://localhost:8080/api/capture');
                if (data.success) {

                    // const imageRaw = data.data;
                    // this.renderCanvas(imageRaw);
                    // const imagePng = this.canvasToImage(this.$refs.canvas);

                    this.imageSrc = data.png;

                    // console.log({
                    //     'raw': imageRaw,
                    //     'png': imagePng
                    // });

                } else {
                    this.$toast('error', data.message);
                }
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.loading = false;
            }
        },

        onClear() {
            this.imageSrc = null;
            const ctx = this.$refs.canvas.getContext("2d");
            ctx.clearRect(0, 0, this.$refs.canvas.width, this.$refs.canvas.height);
        },

        resetCanvas() {
            const ctx = this.$refs.canvas.getContext("2d");
            ctx.clearRect(0, 0, this.$refs.canvas.width, this.$refs.canvas.height);
        },

        renderCanvas(imageRaw) {
            const width = 500;
            const height = 500;
            const raw = atob(imageRaw); // decode base64 raw to binary string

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
        },

        canvasToImage(canvas) {
            return canvas.toDataURL('image/png');
        }
    }
}
</script>