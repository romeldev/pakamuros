<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense outlined clearable
            :loading="loading"
            :label="label"
            :items="empleados"
            placeholder="Apellidos y Nombres"
            v-model="empleadoId"
            hide-details="auto"
            class="input-prepend"
            @change="empleadoChange()"
            @keyup="buscarEmpleado($event)"
            prepend-inner-icon="mdi-account-search"
            :error="error"
            :error-messages="errorMessages"
        >
        </v-autocomplete>
    </v-card>
</template>

<script>

export default {

    props:{
        label: { type: String, default: '' },
        error: { type: Boolean },
        errorMessages: { type: String },
        value: { type: [Number, String], default: null }
    },
     watch: {
        // Observar cambios en la prop value
        value(newVal) {
            this.empleadoId = newVal;
            if (newVal) {
                this.findById(newVal);
            }
        }
    },
    mounted() {
        // Si hay un valor inicial, buscar el empleado
        if (this.value) {
            this.findById(this.value);
        }
    },
    data() {
        return {
            empleados: null,
            empleadoId: this.value,
            loading: false,
        }
    },

    methods: {

        async buscarEmpleado(event){
            const dato = event.target.value
            if (dato.length >= 3) {
                this.loading = true
                try {
                    this.loading = true
                    const {data} = await axios.get('/buscar/empleado?data='+dato);
                    this.empleados = data
                } catch (error) {
                    this.$toast("error", error.message);
                } finally {
                    this.loading = false
                }
            }

        },

        empleadoChange(){
            let empleado = null
            if (!this.empleadoId) {
                this.empleados = []
            } else{
                empleado = this.empleados.find(e => e.value == this.empleadoId)
            }
            this.$emit('selected',this.empleadoId)

        },

        async findById(IdEmpleado){
            try {
                    this.loading = true
                    const params = {
                        data: IdEmpleado,
                        type: 'ID'
                    };
                    const {data} = await axios.get('/buscar/empleado',{params})
                    this.empleados = data
                    this.empleadoId = data[0].value
                    if (data && data.length > 0) {
                        this.empleadoId = data[0].value;
                    }
            } catch (error) {
                    this.$toast("error", error.message);
            } finally {
                    this.loading = false
            }
        }

    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
