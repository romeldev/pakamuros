<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense outlined clearable
            :loading="loading"
            :label="label"
            :items="empleados"
            return-object
            placeholder="Apellidos y Nombres"
            v-model="empleadoId"
            hide-details="auto"
            class="input-prepend"
            @change="empleadoChange($event)"
            @keyup="buscarEmpleado($event)"
            prepend-inner-icon="mdi-account-search"
            :error="error"
            :error-messages="errorMessages"
            :disabled="disabled"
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
        empleado: { type: Array, default: [] },
        disabled: { type: Boolean, default: false },
    },

    data() {
        return {
            empleados: [],
            empleadoId: null,
            loading: false,
        }
    },

    watch: {
        empleado(newData) {
            this.empleados = newData;
            this.empleadoId =  this.empleados.length > 0 ? this.empleados[0].value : null
        }
    },

    methods: {

        async buscarEmpleado(event){
            const dato = event.target.value
            if (dato.length >= 3) {
                this.loading = true
                try {
                    this.loading = true
                    const {data} = await axios.post('/his/buscar/empleado',{
                        data : dato
                    });
                    this.empleados = data
                } catch (error) {
                    this.$toast("error", error.message);
                } finally {
                    this.loading = false
                }
            }

        },

        empleadoChange(event){
            //let empleado = null
            if (!this.empleadoId) {
                this.empleados = []
            } /*else{
                empleado = this.empleados.find(e => e.value == this.empleadoId)
            }*/
            this.$emit('selected',event)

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

            } catch (error) {
                    this.$toast("error", error.message);
            } finally {
                    this.loading = false
            }
        },

        clear(){
            this.empleados = []
            this.empleadoId = null
        }

    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
