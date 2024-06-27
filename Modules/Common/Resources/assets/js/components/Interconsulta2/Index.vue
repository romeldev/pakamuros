<template>
    <div>
        <v-alert v-if="showGestanteAlert" type="info" icon="mdi-information-outline" border="left" elevation="2" dense>
            <v-row align="center">
                <v-col class="grow">
                    El paciente declara ser gestante, ¿Desea registrar interconsulta a obstetricia?
                </v-col>
                <v-col class="shrink">
                    <v-btn @click="openForm" color="warning">REGISTRAR</v-btn>
                </v-col>
            </v-row>
        </v-alert>

        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :diagnosticos="diagnosticos" />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)" :readonly="readonly"
            :IdEvolucion="IdEvolucion" :IdAtencion="IdAtencion" :IdPaciente="IdPaciente" :IdServicio="IdServicio"
            :IdMedicoSolicitante="IdMedicoSolicitante" :IdEspecialidadSolicitante="IdEspecialidadSolicitante"
            :items="items" :loading="loading" />
    </div>
</template>

<script>

import ResourceForm from './InterconsultaForm.vue'
import ResourceList from './InterconsultaList.vue'
import { mapState } from 'vuex'

export default {
    props: {
        readonly: { type: Boolean, default: false },

        IdAtencion: { type: Number },
        IdPaciente: { type: Number },
        IdServicio: { type: Number },
        IdMedicoSolicitante: { type: Number },
        IdEspecialidadSolicitante: { type: Number },
        IdTipoServicio: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
        }),
        idEspecialidadMaterna() {
            return this.servicios.find(srv => srv.UsaModuloMaterno)?.IdEspecialidad
        },
        showGestanteAlert() {
            return this.pacienteEsGestante && this.idEspecialidadMaterna != this.IdEspecialidadSolicitante && !this.readonly
            // return this.pacienteEsGestante
        },
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        },
        async openForm() {
            if (!this.pacienteEsGestante) return;
            // if (this.idEspecialidadMaterna == this.IdEspecialidadSolicitante) return;
            // let { value } = await Swal.fire({
            //     title: "Sugerencia Interconsulta!",
            //     text: "El paciente declara ser gestante, ¿Desea registrar interconsulta a obstetricia?",
            //     icon: 'question',
            //     showDenyButton: true,
            //     confirmButtonText: "SI, REGISTRAR!",
            //     denyButtonText: "NO, IGNORAR!",
            // });
            // if (!value) return;
            let item = {
                IdEvolucion: this.IdEvolucion,
                IdAtencion: this.IdAtencion,
                IdPaciente: this.IdPaciente,
                IdServicio: this.IdServicio,
                IdMedicoSolicitante: this.IdMedicoSolicitante,
                IdEspecialidadSolicitante: this.IdEspecialidadSolicitante,
            }
            this.$refs.ResourceForm.openForm({ item, action: 'create' })
            this.$refs.ResourceForm.form.IdEspecialidadSolicitada = this.idEspecialidadMaterna;
            this.$refs.ResourceForm.form.IdMotivoInterconsulta = 1;
            if (this.diagnosticos.length == 0) return;
            this.$refs.ResourceForm.hanldeSelectDx(this.diagnosticos[0])
        },
    }
}
</script>
