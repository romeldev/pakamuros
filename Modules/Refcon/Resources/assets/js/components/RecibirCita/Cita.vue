<template>
    <v-row>
        <v-col cols="12" sm="12">
                <v-text-field dense outlined
                    :label="`N° de referencia  ${form.NroReferenciaOrigen? '(ID: '+form.IdReferenciaOrigen+')': ''}`"
                    v-model="form.NroReferenciaOrigen"
                    hide-details="auto"
                    :error="form.errors.has('IdReferenciaOrigen')"
                    :error-messages="form.errors.get('IdReferenciaOrigen')"
                >
                    <template #append>
                        <v-icon v-if="!form.IdReferenciaOrigen" @click="openBuscarReferencia()">mdi-magnify</v-icon>
                        <v-icon v-else @click="removeReferencia()" color="error">mdi-close</v-icon>
                    </template>
                </v-text-field>
        </v-col>
        <!-- PACIENTE -->
        <v-col cols="12" sm="12">
            <v-text-field dense outlined
                label="Paciente"
                v-model="form.Paciente.Nombre"
                hide-details="auto"
                :error="form.errors.has('Paciente.Nombre')"
                :error-messages="form.errors.get('Paciente.Nombre')"
                disabled
            ></v-text-field>
        </v-col>
        <!-- IdServicioIngreso -->
        <v-col cols="12" sm="6">
            <v-autocomplete dense outlined
                :items="servicios" clearable
                label="Consultorio"
                v-model="form.IdServicio"
                hide-details="auto"
                :error="form.errors.has('IdServicio')"
                :error-messages="form.errors.get('IdServicio')"
            ></v-autocomplete>
        </v-col>

        <v-col cols="12" sm="6">
            <v-text-field dense outlined
                type="date" clearable
                label="Fecha"
                v-model="form.Fecha"
                hide-details="auto"
                :error="form.errors.has('Fecha')"
                :error-messages="form.errors.get('Fecha')"
            ></v-text-field>
        </v-col>
        <!-- HoraInicio -->
        <v-col cols="6" sm="6">
            <v-text-field dense outlined
                type="time" clearable
                label="Hora Inicio"
                v-model="form.Hora"
                hide-details="auto"
                :error="form.errors.has('Hora')"
                :error-messages="form.errors.get('Hora')"
            ></v-text-field>
        </v-col>
        <v-col cols="6" sm="6">
            <v-select dense outlined
                :items="turnos"
                label="Turno"
                v-model="form.Turno"
                hide-details="auto"
                :error="form.errors.has('Turno')"
                :error-messages="form.errors.get('Turno')"
            ></v-select>
        </v-col>
        
        <ConsultaReferencia
            ref="ConsultaReferencia"
            can-select
            @click:select="handleConsultaReferencia"
        />
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
export default {
    props: {
        meta: { type: Object },
        form: { type: Object },
        formKey: { type: String },
        title: { type: String },
    },

    data() {
        return {
            searching: false,

            turnos:[
                {text:'Mañana', value:'M'},
                {text:'Tarde', value:'T'},
                {text:'Noche', value:'N'},
            ],
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),
    },

    methods: {

        handleConsultaReferencia(data){
            this.form.IdReferenciaOrigen = data.IdReferencia
            this.form.NroReferenciaOrigen = data.NumeroReferencia
        },

        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form?.Paciente?.IdTipoDocumento,
                NumeroDocumento: this.form?.Paciente?.NroDocumento,
                blockNumeroDocumento: false,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },
       
    }
}
</script>

<style>

</style>
