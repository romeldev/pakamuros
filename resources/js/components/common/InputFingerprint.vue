<template>
    <div>
        <v-text-field
            v-bind="$attrs"
            :append-icon="appendIcon"
            @click:append="onCapture"
            :readonly="true"
            class="input-fingerprint"
            sigle-line
        >
            <template #append>
                <v-btn icon @click="onCapture" :loading="loading" v-if="!_hasValue">
                    <v-icon>mdi-line-scan</v-icon>
                </v-btn>
                <v-btn icon @click="onRemove" :loading="loading" v-else>
                    <v-icon>mdi-delete-outline</v-icon>
                </v-btn>
            </template>
        </v-text-field>

        <div class="d-flex justify-center mt-3" v-if="_hasValue">
            <v-card class="d-inline-block">
                <v-img
                    :src="value"
                    :width="imageWidth"
                ></v-img>
            </v-card>
        </div>
    </div>
</template>

<script>
export default {
    inheritAttrs: false,
    props: {
        imageWidth: {
            type: undefined,
            default: 100
        },

        value: {
            type: String,
            default: null
        },

        appendIcon: {
            type: String,
            default: 'mdi-line-scan'
        },

    },

    data() {
        return {
            loading: false,
            imageSrc: null,
        }
    },

    computed: {
        _hasValue() {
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
                    this.$emit('capture', this._modelValue);
                } else {
                    this.$toast('error', data.message);
                }
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.loading = false;
            }
        },

        onRemove() {
            this._modelValue = null;
            this.$emit('remove');
        },
    }
}
</script>

<style scoped>

.input-fingerprint >>> .v-input__append-inner {
    display: flex;
    margin: auto !important;
    align-items: center;
}
</style>