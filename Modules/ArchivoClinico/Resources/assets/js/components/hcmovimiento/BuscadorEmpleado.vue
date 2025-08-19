<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense outlined
            :loading="loading"
            :label="label"
            :items="empleados"
            v-model="empleadoId"
            hide-details="auto"
            @change="empleadoChange()"
            @keyup="buscarEmpleado($event)"
            prepend-inner-icon="mdi-account-search"
            :error="error"
            :readonly="readonly"
            :clearable="clearable"
            :error-messages="errorMessages"
        >
        </v-autocomplete>
    </v-card>
</template>

<script>

export default {

    props:{
        readonly: { type: Boolean },
        clearable: { type: Boolean },
        label: { type: String, default: '' },
        opcional: { type: String, default: '' },
        empleado: { type: Array, default: []},
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    data() {
        return {
            empleados: null,
            empleadoId: null,
            loading: false,
        }
    },

    mounted(){
        this.empleados = this.empleado;
        this.empleadoId = this.empleado.length > 0 ? this.empleado[0].value : null;
    },

    computed:{
        empledosUpdate(){
            return this.empleado
        }
    },

    watch: {
        empledosUpdate(newData) {
            this.empleados = newData;
            this.empleadoId = newData.length > 0 ? newData[0].value : null;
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
            this.$emit('selected', this.empleadoId, this.opcional)
            this.$emit('selectedByEmpleado', empleado, this.opcional)
            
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
        }

    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
