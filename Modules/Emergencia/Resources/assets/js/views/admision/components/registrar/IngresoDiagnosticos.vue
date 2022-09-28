<template>
    <v-card outlined>
        <v-card-text>
            <v-row no-gutters>
                <!-- fuente_financiamiento -->
                <v-col cols="12">
                    <v-btn small text color="primary" @click="openBuscarDiagnostico()">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn>
                    <BuscarDiagnostico ref="buscarDiagnostico" @selected="handleBuscarDiagnostico" />
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.DiagnosticosIngreso"
                        search="search"
                        disable-pagination
                        disable-filtering
                        disable-sort
                        hide-default-footer
                    >
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-btn icon @click="removeItem(item, index)" title="Quitar">
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object }
    },

    data() {
        return {
            headers: [
                { value: 'CodigoCIE10', text: 'CIE' },
                { value: 'Descripcion', text: 'DESCRIPCION' },
                { value: 'actions', text: '', align: 'right' },
            ]
        }
    },

    mounted() {
        console.log(this.form)
    },

    methods: {

        removeItem(item, index) {
            this.form.DiagnosticosIngreso.splice(index, 1)
        },

        openBuscarDiagnostico() {
            this.$refs.buscarDiagnostico.openForm()
        },

        handleBuscarDiagnostico(diagnostico) {
            console.log('handleBuscarDiagnostico', diagnostico)

            const foundDiagnostico = this.form.DiagnosticosIngreso.find(d => d.IdDiagnostico==diagnostico.IdDiagnostico )
            if(foundDiagnostico){
                this.$toast('warning', 'El diagnostico ya fue agregado a la lista')
                return
            }

            this.form.DiagnosticosIngreso.push(diagnostico)
            this.$refs.buscarDiagnostico.closeForm()
        },
    }
}
</script>

<style>

</style>
