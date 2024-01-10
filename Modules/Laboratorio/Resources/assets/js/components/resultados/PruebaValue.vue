<template>
    <v-text-field v-if="valueCmp.TipoCampo == 'number'" type="number" title="PRUEBA" :disabled="disabled"
        v-model="valueCmp.Resultado" :rules="[(value) => !!value || 'requerido.',]">
    </v-text-field>
    <v-text-field v-else-if="valueCmp.TipoCampo == 'string'" type="number" title="PRUEBA" :disabled="disabled"
        v-model="valueCmp.Resultado" :rules="[(value) => !!value || 'requerido.',]">
    </v-text-field>
    <textarea v-else-if="valueCmp.TipoCampo == 'text'" class="form-control" rows="6" :disabled="disabled"
        v-model="valueCmp.Resultado" placeholder="Ingrese resultado" required>
    </textarea>
    <select v-else-if="valueCmp.TipoCampo == 'combo'" class="custom-select" :disabled="disabled"
        v-model="valueCmp.Resultado">
        <option selected value="">
            Seleccione resultado...
        </option>
        <option v-for="(value, i) in value.DatosCombo" :key="i">
            {{ value }}
        </option>
    </select>
</template>

<script>
export default {
    props: {
        value: { type: Object, required: true },
        disabled: { require: true },
        title: { type: String },
        rules: { type: Array },
    },
    computed: {
        valueCmp: {
            get() {
                return this.value;
            },
            set(value) {
                this.$emit('input', value);
            },
        },
    }
}
</script>

<style></style>
