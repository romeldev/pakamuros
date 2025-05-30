<template>
<v-dialog
    v-model="dialog"
    persistent
    scrollable
    width="500"
>
    <v-card>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <span>{{ title }}</span>

            <v-spacer></v-spacer>

            <v-btn icon @click="onStart" :loading="loading">
                <v-icon>mdi-play</v-icon>
            </v-btn>
        </v-card-title>

        <v-card-text>
            <v-card v-if="!!_urlImage" class="mb-3">
                <v-img :src="_urlImage"></v-img>
            </v-card>

            <v-alert
                text
                prominent
                :type="resultType"
                :icon="resultType === 'error' ? 'mdi-alert' : 'mdi-check'"
                v-show="!!resultMessage"
                dense
                class="mb-0"
            >
                {{ resultMessage }}
            </v-alert>
        </v-card-text>

        <v-card-actions>
            <span v-if="loadingCapture">Capturando huella...</span>
            <span v-if="loadingImage">Obteniendo imagen...</span>
            <span v-if="loadingQuality">Verificando calidad...</span>

            <v-spacer></v-spacer>
            <v-btn class="primary" v-if="resultType==='success'" @click="onAccept">Aceptar</v-btn>
        </v-card-actions>
    </v-card>
</v-dialog>
</template>

<script>
export default {
    props: {
        qualityThreshold: {
            type: undefined,
            default: 40 // Default quality threshold
        }
    },

    data() {
        return {
            icon: 'mdi-fingerprint',
            title: 'Captura de Huella Digital',
            dialog: false,
            loading: false,

            loadingCapture: false,
            loadingImage: false,
            loadingQuality: false,

            finger: {
                raw: null,
                width: null,
                height: null,
                image: null,
                quality: null,
            },
            
            errorMessage: null,

            resultType: null, // error, success
            resultMessage: null,
        }
    },

    computed: {
        _urlImage() {
            return this.finger.image ? `data:image/png;base64,${this.finger.image}` : null;
        },

        _validateQuality() {
            return typeof this.qualityThreshold === 'number' && this.qualityThreshold > 0;
        }
    },

    mounted() {
        this.open();
    },

    methods: {

        onAccept() {
            const data = JSON.stringify(this.finger);
            this.dialog = false;
            this.clearProcess();
            this.$emit('accept', data);
        },

        open() {
            this.dialog = true;
            this.clearFinger();
            this.loading = false;
            this.resultType = null;
            this.resultMessage = null;
        },

        clearFinger() {
            this.finger = {
                raw: null,
                width: null,
                height: null,
                image: null,
                quality: null,
            };
        },

        clearProcess() {
            this.clearFinger();
            this.loading = false;
            this.resultType = null;
            this.resultMessage = null;
        },

        handleFail(message) {
            this.loading = false;
            this.resultType = 'error';
            this.resultMessage = message;
            this.$emit('fail', message);
        },

        handleSuccess(message) {
            this.loading = false;
            this.resultType = 'success';
            this.resultMessage = message;
            this.$emit('success', this.finger);
        },

        async onStart() {
            this.clearProcess();
            this.loading = true;

            // 1. captrue the fingerprint
            const captureResult = await this.onCapture();
            if (!captureResult.success) {
                this.handleFail(captureResult.message);
                return;
            }

            this.finger.raw = captureResult.raw;
            this.finger.width = 500;
            this.finger.height = 500;

            // 2. get image from data
            const imageResult = await this.getImage(this.finger.raw);
            if (!imageResult.success) {
                this.handleFail(imageResult.message);
                return;
            }

            // 3. evaluate quality (opcional)
            if(!this._validateQuality) {
                this.finger.image = imageResult.data;
                this.handleSuccess(`Huella capturada sin evaluación de calidad.`);
            }else {
                const qualityResult = await this.getQuality(imageResult.data);
                if (!qualityResult.success) {
                    this.handleFail(imageResult.message);
                    return;
                }

                // verificar el umbral de calidad
                if (qualityResult.score < this.qualityThreshold) {
                    this.handleFail(`La calidad de la huella es baja: ${qualityResult.score}`);
                    return;
                }

                this.finger.quality = qualityResult.score;
                this.finger.image = imageResult.data;

                this.handleSuccess(`Huella capturada con calidad: ${qualityResult.score}`);
            }
        },

        async onCapture() {
            try {
                this.loadingCapture = true;
                const { data } = await axios.get('http://localhost:8008/api/capture')
                return data;
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.loadingCapture = false;
            }
        },

        async getImage(raw, width = 500, height = 500) {
            try {
                this.loadingImage = true;
                const { data } = await axios.post('http://localhost:8001/api/image', {
                    width,
                    height,
                    raw,
                })
                return data;
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.loadingImage = false;
            }
        },

        async getQuality(image) {
            try {
                this.loadingQuality = true;
                const { data } = await axios.post('http://localhost:8001/api/quality', {
                    image
                })
                return data;
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.loadingQuality = false;
            }
        },


    }
}
</script>