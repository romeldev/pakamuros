<template>
    <v-row class="mt-1">
        <v-col cols="auto">
            <v-text-field v-model="valueCmp" :loading="loading" class="rm-inputline" label="N°Cuenta"
                background-color="primary lighten-5" v-mask="'############'" hide-details="auto" dense
                @keydown.enter="$emit('keydown:enter')" :error-messages="errorMessages" clearable>
            </v-text-field>
        </v-col>
        <v-col cols="auto">
            <v-text-field v-model="citas" :loading="loading" class="rm-inputline" label="Citas"
                background-color="success lighten-5" v-mask="'############'" dense hide-details readonly>
            </v-text-field>
        </v-col>
        <v-col cols="auto">
            <v-text-field v-model="disponible" :loading="loading" class="rm-inputline" label="Disponibles"
                :background-color="disponible == 0 ? 'error lighten-5' : 'warning lighten-5'" v-mask="'############'" dense
                hide-details readonly>
            </v-text-field>
        </v-col>
    </v-row>
</template>

<script>
export default {
    props: {
        value: { type: String / Number },
        loading: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        citas: { type: String / Number },
        disponible: { type: String / Number },
    },
    computed: {
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (val) {
                this.$emit("input", val);
            },
        },
    },

}
</script>

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>
