<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- MotivoSolicitud -->
                    <v-col cols="12">
                        Servicio Solicitante: ...
                    </v-col>
                    <v-col cols="12">
                        Medico Solicitante: ...
                    </v-col>
                    <v-col cols="12">
                        Motivo: ...
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    @click="onSubmit(ESTADO_ACEPTADO)"
                    :loading="saving"
                >
                    Aceptar
                </v-btn>
                <v-btn text color="warning"
                    @click="onSubmit('ESTADO_RECHAZADO')"
                    :loading="saving"
                >
                    Rechazar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    props: {
        IdTipoServicio: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTA - ATENCION',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                Consulta: null,
                Diagnosticos: [],
            }),

            ESTADO_SOLICITADO: 1,
            ESTADO_ACEPTADO: 2,
            ESTADO_RECHAZADO: 3,
        }
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },
    },

    methods: {
        openForm({action, item, index}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            const itemTmp = JSON.parse(JSON.stringify(item))

            this.form.fill(itemTmp)

           
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        handleServicio() {
            this.form.IdMedico = null
            this.getMedicosPorServicio(this.form.IdMedico)
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/interconsultas`: `/emergencia/interconsultas/${this.form.IdInterconsulta}`
                const {data} = await this.form.submit(method, url)
               
                this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
               
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
