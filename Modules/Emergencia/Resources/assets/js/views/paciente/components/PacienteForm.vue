<template>
    <v-dialog v-model="dialog" scrollable width="700">
        <v-card>
            <v-card-title>
                <v-icon>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <!-- DATOS HISTORIA -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS HISTORIA</v-card-subtitle>
                            <v-card-text>
                                formulario...
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS PACIENTE -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS PACIENTE</v-card-subtitle>
                            <v-card-text>
                                formulario...
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS MADRE TUTOR -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS MADRE</v-card-subtitle>
                            <v-card-text>
                                formulario...
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS UBIGEO -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS UBIGEO</v-card-subtitle>
                            <v-card-text>
                                formulario...
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-cube',
            title: 'Paciente',
            dialog: false,
            saving: false,
            form: new Form({
                // DATOS HISTORIA
                IdDocIdentidad: null,
                NroDocumento: null,
                NroHistoriaClinica: null,
                IdTipoNumeracion: null,

                // DATOS PACIENTE
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,
                TercerNombre: null,
                FechaNacimiento: null,
                IdTipoSexo: null,
                NroOrdenHijo: null,
                IdEtnia: null,
                IdIdioma: null,
                Observacion: null,
                IdEstadoCivil: null,
                IdGradoInstruccion: null,
                Telefono: null,
                IdProcedencia: null,
                IdTipoOcupacion: null,
                Email: null,
                NombrePadre: null,

                // DATOS MADRE TUTOR
                madreTipoDocumento: null,
                madreDocumento: null,
                madreApellidoPaterno: null,
                madreApellidoMaterno: null,
                madrePrimerNombre: null,
                madreSegundoNombre: null,

                // DATOS UBIGEO
                IdPaisDomicilio: null,
                IdDistritoDomicilio: null,
                IdCentroPobladoDomicilio: null,
                DireccionDomicilio: null,

                IdPaisProcedencia: null,
                IdDistritoProcedencia: null,
                IdCentroPobladoProcedencia: null,

                IdPaisNacimiento: null,
                IdDistritoNacimiento: null,
                IdCentroPobladoNacimiento: null,

                

                // NombreMadre: null,
                // FichaFamiliar: null,
                // GrupoSanguineo: null,
                // FactorRh: null,
                // UsoWebReniec: null,
                // Autogenerado: null,
                // Sector: null,
                // Sectorista: null,
            }),

            actions: 'create',
        }
    },

    mounted() {
        this.openForm({action: 'create', item: null, index: null})
    },

    methods: {
        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.getData()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                const {data} = await this.form.post('/emergencia/pacientes')
                this.form.fill(data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
