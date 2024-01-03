<template>
    <v-card width="300" class="mx-auto mt-5" outlined>
        <v-card-text>
            <v-text-field dense outlined
                label="IdProgramacion"
                v-model="form.IdProgramacion"
                hide-details="auto"
                :error="form.errors.has('IdProgramacion')"
                :error-messages="form.errors.get('IdProgramacion')"
                append-icon="mdi-magnify"
                @click:append="onSearch()"
            ></v-text-field>

        </v-card-text>


        <AdmisionForm ref="AdmisionForm" />

        <PrintTicket ref="PrintTicket" />
    </v-card>
</template>

<script>

import AdmisionForm from '@moduleCE/components/Admision/AdmisionForm.vue'
import PrintTicket from '../../../Modules/ConsultaExterna/Resources/assets/js/components/Admision/PrintTicket.vue'

export default {
    components: {
        AdmisionForm,
        PrintTicket,
    },

    data() {
        return {
            form: new Form({
                IdProgramacion: '31653',
            })
        }
    },

    mounted() {
        this.$nextTick(() => {
            // this.onSearch()

            this.$refs.PrintTicket.open(646631)
        })
    },

    methods: {
        onSearch() {

            // this.$refs.AdmisionForm.open({action: 'delete', item: {
            //     IdAtencion: null, // adicional hoy
            // }})

            // this.$refs.AdmisionForm.open({action: 'create', item: {
            //     IdProgramacion: 35631,
            //     HoraInicio: '11:00',
            //     HoraFin: '11:15',
            // }})

            // this.$refs.AdmisionForm.open({action: 'create', item: {
            //     IdProgramacion: 35631,
            //     HoraInicio: '11:30',
            //     HoraFin: '11:45',
            // }})

            this.$refs.AdmisionForm.open({action: 'create', item: {
                IdProgramacion: 36688,
                HoraInicio: '12:00',
                HoraFin: '12:15',
                EsCitaAdicional: true,
            }})

            // this.$refs.AdmisionForm.open({action: 'edit', item: {
            //     IdAtencion: 640968,
            // }})

            // this.$refs.AdmisionForm.open({action: 'delete', item: {
            //     IdAtencion: 640968,
            // }})

            // this.$refs.AdmisionForm.open({action: 'delete', item: {
            //     IdAtencion: 634489, // ya atendido el 4 de dic
            // }})
        }
    }
}
</script>

<style>

</style>
