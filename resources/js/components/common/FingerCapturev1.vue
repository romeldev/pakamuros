<template>
    <div>
        <v-card outlined>
            <div class="d-flex justify-space-between align-center px-2">

                <div
                    class="v-label theme--light"
                    :class="{ 'error--text': error }"
                    style="height: 40px;"
                >{{ label }}</div>

                <span v-if="!readonly">
                    <v-btn icon @click="onCapture" :loading="loading" v-if="!_hasFingerprint"
                        title="Capturar huella dactilar">
                        <v-icon :color="error? 'error':  null">mdi-line-scan</v-icon>
                    </v-btn>
                    <v-btn icon @click="onClear" :loading="loading" v-else>
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </span>

            </div>

            <v-divider class="my-0" v-if="_hasFingerprint"></v-divider>
            <v-card-text class="text-center" v-show="_hasFingerprint">
                <!-- <v-img :src="imageSrc" width="100" class="mx-auto"></v-img> -->
                <img v-if="_hasFingerprint" :src="_modelValue" :width="imageWidth" class="mx-auto" />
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
        },

        readonly: {
            type: Boolean,
            default: false
        },

        outlined: {
            type: Boolean,
            default: false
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
            return !!this.value;
        },

        _modelValue: {
            get() {
                return this.value;
            },
            set(value) {
                this.$emit('input', value);
            }
        }
    },

    methods: {
        async onCapture() {
            try {
                this.loading = true;
                this._modelValue = null;
                const { data } = await axios.get('http://localhost:8080/api/capture');
                if (data.success) {
                    this._modelValue = data.png;
                    this.$emit('capture', data);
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
            this._modelValue = null;
        },
    }
}
</script>