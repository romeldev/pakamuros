<template>

    <v-card outlined rounded
        width="700"
        class="mx-auto"
        :loading="loading"
    >
        <v-card-title>
            TRIAJE: #{{ form.triaje.IdTriaje }}
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-row>
                        <!-- Temp -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Temperatura"
                                v-model="form.sv.Temp"
                                hide-details="auto"
                                suffix="°C"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Peso -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Peso"
                                v-model="form.sv.Peso"
                                hide-details="auto"
                                suffix="Kg"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Talla -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Talla"
                                v-model="form.sv.Talla"
                                hide-details="auto"
                                suffix="cm"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Pulso -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Pulso"
                                v-model="form.sv.Pulso"
                                hide-details="auto"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Sato2 -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="SATO2"
                                v-model="form.sv.Sato2"
                                hide-details="auto"
                                suffix="%"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Fr -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="F.Respiratoria"
                                v-model="form.sv.Fr"
                                hide-details="auto"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Fc -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="F.Cardiaca"
                                v-model="form.sv.Fc"
                                hide-details="auto"
                                readonly
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense rows="2" outlined
                                background-color="amber lighten-4"
                                label="MOTIVO DE CONSULTA"
                                v-model="form.triaje.MotivoConsulta"
                                hide-details="auto"
                                readonly
                            ></v-textarea>
                        </v-col>

                        <v-col cols="12">
                            <v-data-table dense
                                :headers="headers"
                                :items="form.triaje.diagnosticos"
                                disable-filtering
                                disable-pagination
                                disable-sort
                                hide-default-footer
                                class="elevation-1"
                                outlined
                            >
                            </v-data-table>
                        </v-col>

                    </v-row>
                </v-col>

                <v-col cols="12">
                    <TriajeDiagnosticos
                        :form="form2"
                        :subclasificacionesDx="subclasificacionesDx"
                        :ordenesDx="ordenesDx"
                        title="DIAGNOSTICOS DE INGRESO"
                    />
                </v-col>
            </v-row>
        </v-card-text>

        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn @click="onSubmit()">Guardar</v-btn>
        </v-card-actions>
    </v-card>
        <!-- MotivoAtencion: {{ triaje.MotivoConsulta }} <br> -->
</template>

<script>
import { mapState } from 'vuex'
import TriajeDiagnosticos from './../../components/Ingreso/TriajeDiagnosticos.vue'

export default {
    components: {
        TriajeDiagnosticos,
    },

    data() {
        return {
            loading: false,
            form: new Form({
                IdIngreso: null,
                triaje: {},
                sv: {},
            }),

            form2: new Form({
                IdTriaje: null,
                // IdIngreso: null,
                // IdEmpleado: null,
                // TipoAtencion: null,
                // IdServicio: null,
                // IdCama: null,
                // IdTipoGravedad: null,
                // IdCausaExternaMorbilidad: null,
                // MotivoConsulta: null,
                diagnosticos: [],
            }),

            headers: [
                { value: 'CodigoDiagnostico', text: 'CODIGO' },
                { value: 'Diagnostico', text: 'DIAGNOSTICO' },
                { value: 'SubclasificacionDx', text: 'TIPO', align: 'center', width: 120 },
                { value: 'actions', text: '' },
            ],
        }
    },

    mounted() {
        // asignar los diagnosticos de ingreso al triaje
        this.form2.IdTriaje = this.atencion.Triaje?.IdTriaje
        this.form2.diagnosticos = this.diagnosticosIngreso.map(x => {
            return {
                IdDiagnostico: x.IdDiagnostico,
                CodigoDiagnostico: x.Codigo,
                Diagnostico: x.Diagnostico,
                IdSubclasificacionDx: x.IdSubClasificacionDx,
                IdOrdenDx: x.IdOrdenDx
            }
        })

        console.log(this.form2.data())


        // this.getData()
    },

    computed: {
        ...mapState({
            atencion: state => state.emergencia.atencion.atencion,
            diagnosticos: state => state.emergencia.atencion.diagnosticos,
            ordenesDx: state => state.repo.maestras.ordenesDx,
            subclasificacionesDx: state => state.repo.maestras.subclasificacionesDx.filter(x => x.IdClasificacionDx==2), // ingreso emer-hosp
            
        }),

        diagnosticosIngreso() {
            return this.diagnosticos.filter(diagnostico =>  diagnostico.IdClasificacionDx == 2)
        }
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const data =  await this.$store.dispatch('emergencia/atencion/getTriaje')
                this.form.fill(data)
                this.loading = false
            } catch (error) {
                this.$toast('error', 'No se pudo obtener informacion del triaje de ingreso')
            } finally {
                this.loading = false
            }
        },


        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = 'PUT'
                const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/triaje`
                const { data } = await this.form2.submit(method, url)

                console.log('sincronizar con la tienda de atencion')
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
