<template>
    <v-edit-dialog
        :return-value.sync="solicitud.IdEspecialista"
        @save="save"
        @open="open"
        ref="editDialog"
    >
        {{ solicitud.Especialista || 'Asignar' }}
        <template v-slot:input>
            <v-autocomplete
                :items="items"
                item-value="IdMedico"
                item-text="Nombre"
                v-model="idEspecialista"
                placeholder="Seleccione especialista"
                single-line
                :loading="loading || saving"
                :disabled="saving"
                @change="onSubmit"
            ></v-autocomplete>
        </template>
    </v-edit-dialog>
</template>


<script>
export default {
    props: {
        solicitud: {
            type: Object,
            default: () => ({})
        },
        idEspecialidad: {
            type: Number,
            default: null
        }
    },
    data() {
        return {
            icon: 'mdi-account',
            title: 'Seleccionar Especialista',
            dialog: false,
            loading: false,
            selectedItem: null,
            saving: null,
            items: [],

            idEspecialista: null,
        }
    },

    methods: {
        async save() {
            await this.onSubmit(this.idEspecialista)
        },

        cancel() {
            console.log('cancel...')
        },

        async open() {
            this.items = []
            this.idEspecialista = null
            
            await this.getItems()

            if(this.solicitud.IdEspecialista) {
                this.idEspecialista = this.solicitud.IdEspecialista
            }
        },

        close() {
            console.warn('close...')
            this.items = []
            this.idEspecialista = null
        },

        onChange() {
            this.onSubmit(this.idEspecialista)
        },

        async getItems() {
            try {
                this.loading = true
                const params = {
                    IdEspecialidad: this.solicitud.IdEspecialidad
                }
                const { data } = await axios.get(`/common/interconsultas/buscar/especialistas`, { params })
                this.items = data.data
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit(IdMedico) {
            try {
                this.saving = true
                const params = { IdMedico }
                const { data } = await axios.put(`/common/interconsultas/${this.solicitud.IdInterconsulta}/especialista`, params)
                this.$refs.editDialog.cancel()
                this.$emit('submited', data.data)
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>