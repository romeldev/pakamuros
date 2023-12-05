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
    </v-card>
</template>

<script>

import AdmisionForm from '@moduleCE/components/Admision/AdmisionForm.vue'

export default {
    components: {
        AdmisionForm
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
            this.onSearch()
        })
    },

    methods: {
        onSearch() {
            // const item = {
            //     IdProgramacion: this.form.IdProgramacion,
            //     HoraInicio: '08:00',
            //     HoraFin: '08:15',
            // }
            // this.$refs.AdmisionForm.open({action: 'create', item })
            const item = {
                IdAtencion: 589917,
            }
            
            this.$refs.AdmisionForm.open({action: 'edit', item })
        }
    }
}
</script>

<style>

</style>