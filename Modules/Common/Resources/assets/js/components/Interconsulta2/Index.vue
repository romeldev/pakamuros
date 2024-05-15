<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :diagnosticos="diagnosticos"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readonly="false"
            :IdEvolucion="IdEvolucion"
            :IdAtencion="IdAtencion"
            :IdPaciente="IdPaciente"
            :IdServicio="IdServicio"
            :IdMedicoSolicitante="IdMedicoSolicitante"
            :IdEspecialidadSolicitante="IdEspecialidadSolicitante"
            :items="items"
            :loading="loading"
        />
    </div>
</template>

<script>

import ResourceForm from './InterconsultaForm.vue'
import ResourceList from './InterconsultaList.vue'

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

    created() {
        this.showGestanteAlert()
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        },
        async showGestanteAlert(){
            if (!this.pacienteEsGestante) return;
            let { value } = await Swal.fire({
                title: "Sugerencia Interconsulta!",
                text: "El paciente declara ser gestante, ¿Desea registrar interconsulta a obstetricia?",
                icon: 'question',
                showDenyButton: true,
                confirmButtonText: "SI, REGISTRAR!",
                denyButtonText: "NO, IGNORAR!",
            });
            if (!value) return;
            let item = {
                IdEvolucion: this.IdEvolucion,
                IdAtencion: this.IdAtencion,
                IdPaciente: this.IdPaciente,
                IdServicio: this.IdServicio,
                IdMedicoSolicitante: this.IdMedicoSolicitante,
                IdEspecialidadSolicitante: this.IdEspecialidadSolicitante,
            }
            this.$refs.ResourceForm.openForm({item, action: 'create'})
            this.$refs.ResourceForm.form.IdEspecialidadSolicitada = 31;
            this.$refs.ResourceForm.form.IdMotivoInterconsulta = 1;

        },
    }
}
</script>
