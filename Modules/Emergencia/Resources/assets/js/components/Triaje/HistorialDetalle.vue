<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>

                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6" md="8">
                        <h5>Atencion</h5>
                        <ul>
                            <li>
                                <b>Atencion:</b>
                                <span v-html="triaje.TipoAtencionText" />
                            </li>
                            <!-- atencion derivada a servicio -->
                            <li v-if="triaje.TipoAtencion==2"> 
                                <b>Servicio:</b>
                                <span v-html="triaje.Servicio" />
                            </li>
                            <li>
                                <b>Origen:</b>
                                <span v-html="triaje.OrigenAtencion" />
                            </li>
                            <li>
                                <b>Gravedad:</b>
                                <span v-html="triaje.TipoGravedad" />
                            </li>
                            <li>
                                <b>Doc:</b>
                                <span v-html="triaje.NroDocumento" />
                            </li>
                            <li>
                                <b>Paciente:</b>
                                <span v-html="triaje.ApellidosNombres" />
                            </li>
                            <li>
                                <b>Edad:</b>
                                <span v-html="triaje.EdadText" />
                            </li>
                            <li>
                                <b>Sexo:</b>
                                <span v-html="triaje.TipoSexo" />
                            </li>
                        </ul>
                    </v-col>
                    <v-col cols="12" sm="6" md="4">
                        <h5>Signos Vitales</h5>
                        <ul>
                            <li v-if="triaje.Temp">
                                <b>Temperatura:</b>
                                <span v-html="`${triaje.Temp} °C`" />
                            </li>
                            <li v-if="triaje.Peso">
                                <b>Peso:</b>
                                <span v-html="`${triaje.Peso} Kg`" />
                            </li>
                            <li v-if="triaje.Talla">
                                <b>Talla:</b>
                                <span v-html="`${triaje.Talla} cm`" />
                            </li>
                            <li v-if="triaje.Presion">
                                <b>Presion:</b>
                                <span v-html="triaje.Presion" />
                            </li>
                            <li v-if="triaje.Pulso">
                                <b>Pulso:</b>
                                <span v-html="triaje.Pulso" />
                            </li>
                            <li v-if="triaje.Sato2">
                                <b>Saturacion:</b>
                                <span v-html="`${triaje.Sato2}%`" />
                            </li>
                            <li v-if="triaje.Fr">
                                <b>F. Respiratoria:</b>
                                <span v-html="triaje.Fr" />
                            </li>
                            <li v-if="triaje.Fc">
                                <b>F. Cardiaca:</b>
                                <span v-html="triaje.Fc" />
                            </li>
                        </ul>
                    </v-col>

                    <br>
                    <v-col cols="12">
                        <h5>Diagnosticos</h5>
                        <ul >
                            <li
                                v-for="(item, key) in _diagnosticos"
                                :key="key"
                                v-html="`${item.Diagnostico} - ${item.Diagnostico} (${item.IdSubclasificacionDx})`"
                            ></li>
                        </ul>
                    </v-col>
                    <!-- Anamnesis -->
                    <v-col cols="12">
                        <h5>Anamnesis</h5>
                        <ul>
                            <li v-if="triaje.MotivoConsulta">
                                <b>Motivo de consulta:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.MotivoConsulta" />
                            </li>
                            <li v-if="triaje.TiempoEnfermedad">
                                <b>Tiempo de enfermedad:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.TiempoEnfermedad" />
                            </li>
                            <li v-if="triaje.Relato">
                                <b>Relato:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.Relato" />
                            </li>
                            <li v-if="triaje.Antecedentes">
                                <b>Antecedentes:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.Antecedentes" />
                            </li>
                        </ul>
                    </v-col>

                    <!-- Examen Fisico -->
                    <v-col cols="12" sm="6">
                        <h5>Examen Fisico</h5>
                        <ul>
                            <li v-if="triaje.EFGeneral">
                                <b>General:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFGeneral" />
                            </li>
                            <li v-if="triaje.EFRespiratorio">
                                <b>Repiratorio:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFRespiratorio" />
                            </li>
                            <li v-if="triaje.EFCardiovascular">
                                <b>Cardiovascular:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFCardiovascular" />
                            </li>
                            <li v-if="triaje.EFAbdomen">
                                <b>Abdomen:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFAbdomen" />
                            </li>
                            <li v-if="triaje.EFNeurologico">
                                <b>Neurologico:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFNeurologico" />
                            </li>
                            <li v-if="triaje.EFGenitorurinario">
                                <b>Genitorurinario:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFGenitorurinario" />
                            </li>
                            <li v-if="triaje.EFLocomotor">
                                <b>Locomotor:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFLocomotor" />
                            </li>
                            <li v-if="triaje.EFOtros">
                                <b>Otros:</b> <br>
                                <span style="white-space: pre-line" v-html="triaje.EFOtros" />
                            </li>
                        </ul>
                    </v-col>

                    <!-- Evolucion -->
                    <v-col cols="12" sm="6">
                        <h5>Evolucion</h5>
                        <p v-if="triaje.Evolucion">
                            <span style="white-space: pre-line" v-html="triaje.Evolucion" />
                        </p>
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
            icon: 'mdi-folder',
            title: 'HISTORIAL - DETALLE',
            dialog: false,

            triaje: {}
        }
    },

    mounted() {
        // this.openForm('create')
    },

    computed: {
        _diagnosticos() {
            return this.triaje.diagnosticos || []
        },

        _anamnesis() {
            let params = [
                { key: 'EFNeurologico', value: null, title: null },
                { key: 'EFGenitorurinario', value: null, title: null },
                { key: 'EFLocomotor', value: null, title: null },
                { key: 'EFOtros', value: null, title: null },
                { key: 'Evolucion', value: null, title: null },
            ]
        },
    },

    methods: {
        openForm(item){
            this.triaje = item
            this.dialog = true
        },

        closeForm(){
            this.triaje = {}
            this.dialog = false
        },
    }
}
</script>

<style scoped>
    ul {
        margin-bottom: 0;
    }
</style>
