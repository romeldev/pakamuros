<template>
    <div class="row">
        <div class="col-12">
            <v-text-field dense outlined v-model="parametro" label="Paciente" hide-details="auto" :error="error"
                :error-messages="errorMessages" append-icon="mdi-account-search-outline" clearable
                :prepend-inner-icon="form.BuscarPor === 'Codigo' ? 'mdi-pound' : 'mdi-format-text'"
                clear-icon="mdi-close-circle" @click:append="buscarInterfaz" @click:clear="clear"
                :placeholder="placeholderComputed" @click:prepend-inner="changeFilter" v-on:keyup.enter="buscarInterfaz"
                @change="form.isUpdated = true" :disabled="disabled">
            </v-text-field>
        </div>
        <c-modal-paciente ref="pacienteRef" :apiResource="apiPacienteResource" :metaService="metaPacienteService"
            @selected="handlePaciente($event)"></c-modal-paciente>
    </div>
</template>

<script>
import { mapActions } from "vuex";
export default {
    components: {},
    props: {
        error: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        dialogWidth: { type: String, default: "80rem" },
        apiResource: { type: String, default: "/common" },
        metaService: { type: String, default: "getAtencionesFullData" },
        apiPacienteResource: { type: String, default: "common" },
        metaPacienteService: { type: String, default: "getPacientes" },
    },
    data: () => ({
        // Interfaz
        dialog: false,
        parametro: null,
        // Otros
        loading: false,
        form: new Form({
            BuscarPor: "Codigo",
            parametro: null,
        }),
    }),
    computed: {
        placeholderComputed() {
            return this.form.BuscarPor == 'Codigo' ? 'N° HC' : 'Apellidos y Nombres';
        },
        isCodigo(){
            return this.form.BuscarPor === 'Codigo';
        }
    },
    watch: {
        parametro: function (val) {
            this.$emit('input:changed', val)
        },
    },
    mounted() {
        this.clear();
    },
    methods: {
        ...mapActions({
            fetchRootCommon: "FETCH_TO_COMMON",
        }),
        changeFilter() {
            this.form.BuscarPor = this.form.BuscarPor == 'Codigo' ? 'Descripcion' : 'Codigo';
            this.form.parametro = null
        },
        clear() {
            this.form.reset()
            this.form.clear()
            this.$emit('cleared')
        },
        handlePaciente(data) {
            this.$toast('success', data.ApellidosNombres)
            this.$emit('selected', data)
            if (this.isCodigo){
                this.parametro = data.NroHistoriaClinica
            }else{
                this.parametro = data.ApellidosNombres
            }
        },
        async buscarPaciente() {
            let params = {
                service: "getPaciente",
                params: {}
            };
            if (this.isCodigo) {
                params.params.hc = this.parametro;
            } else {
                params.params.fullName = this.parametro;
            }
            try {
                let { data } = await this.fetchRootCommon(params)
                this.handlePaciente(data)
            } catch (error) {
                console.log(error)
            }
        },
        async buscarInterfaz() {
            if (this.parametro == null || this.parametro.length < 1) {
                this.$refs.pacienteRef.openModal();
            } else {
                await this.buscarPaciente();
            }
        },
    },
};
</script>
