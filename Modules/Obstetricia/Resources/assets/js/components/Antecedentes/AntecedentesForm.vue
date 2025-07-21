<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="ANTECEDENTES">
            <v-icon size="32" color="#f0f8ff">mdi-clipboard-text-outline</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" scrollable width="950" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card :loading="loading">
                <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row dense>

                        <v-col cols="12">
                            <!-- <PacienteUbigeo
                            ref="PacienteUbigeo"
                            :paises="meta.paises"
                            :form="form"
                            :readonly="readonly"
                            :clearable="clearable"
                        /> -->
                        </v-col>
                        <v-row>
                            <v-col cols="12" md="12">
                                <v-tabs v-model="tab" background-color="blue-grey darken-3" dark align-tabs="center">
                                    <v-tab>DATOS GENERALES</v-tab>
                                    <v-tab>DATOS FISIOLÓGICOS</v-tab>
                                    <v-tab>DATOS OBSTÉTRICOS</v-tab>
                                    <v-tab>DATOS PATOLÓGICOS</v-tab>
                                    <v-tab>DATOS FAMILIARES</v-tab>
                                    <v-tab>DATOS SOCIO ECONÓMICOS</v-tab>
                                </v-tabs>
                                <v-tabs-items v-model="tab">
                                    <v-tab-item>
                                        <!-- DATOS GENERALES -->
                                        <v-col cols="12" class="mt-2">
                                            <v-card outlined>
                                                <v-divider class="ma-0"></v-divider>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="12" sm="12">
                                                                    <span class="font-weight-bold">Datos Paciente</span>
                                                                </v-col>
                                                                <!-- LugarNac-->
                                                                <v-col cols="12" sm="4">
                                                                    <!-- <v-select dense outlined label="Lug. Nac"
                                                                        hide-details="auto"></v-select> -->
                                                                    <v-text-field dense outlined label="Lug. Nac"
                                                                        :value="atencion?.paciente?.DistritoNacimiento"
                                                                        readonly hide-details="auto" />
                                                                </v-col>
                                                                <!-- LugarProc -->
                                                                <v-col cols="12" sm="4">
                                                                    <v-text-field dense outlined label="Lug. Proc"
                                                                        :value="atencion?.paciente?.DistritoProcedencia"
                                                                        readonly hide-details="auto" />
                                                                </v-col>
                                                                <!-- Grad de Instruccion -->
                                                                <v-col cols="12" sm="4">
                                                                      <v-text-field dense outlined label="Grado de Instrucción"
                                                                        :value="atencion?.paciente?.GradoInstruccion"
                                                                        readonly hide-details="auto" />
                                                                </v-col>
                                                                <!-- Ocupacion -->
                                                                <v-col cols="12" sm="4">
                                                                    <v-autocomplete dense label="Ocupación" outlined :items="meta.ocupaciones"
                                                                        hide-details="auto" clearable
                                                                        v-model="form.IdTipoOcupacionPaciente"
                                                                        :readonly="readonly"></v-autocomplete>
                                                                </v-col>
                                                                <v-col cols="12" sm="12">
                                                                    <span class="font-weight-bold">Datos Pareja</span>
                                                                </v-col>
                                                                <v-col cols="12" sm="4">
                                                                    <v-text-field dense type="number" min="0"
                                                                        label="Edad" outlined v-model="form.EdadPareja"
                                                                        hide-details="auto"
                                                                        :error="form.errors.has('EdadPareja')"
                                                                        :error-messages="form.errors.get('EdadPareja')"></v-text-field>
                                                                </v-col>
                                                                <!-- Grad de Instruccion -->
                                                                <v-col cols="12" sm="4">
                                                                    <v-autocomplete dense outlined
                                                                        :items="meta.instrucciones"
                                                                        label="Grado de Instrucción"
                                                                        v-model="form.IdGradoInstruccionPareja"
                                                                        hide-details="auto"
                                                                        :error="form.errors.has('IdGradoInstruccionPareja')"
                                                                        :error-messages="form.errors.get('IdGradoInstruccionPareja')"
                                                                        clearable :readonly="readonly"></v-autocomplete>
                                                                </v-col>
                                                                <!-- Ocupacion -->
                                                                <v-col cols="12" sm="4">
                                                                    <v-autocomplete dense :items="meta.ocupaciones"
                                                                        label="Ocupación" outlined
                                                                        v-model="form.IdTipoOcupacionPareja"
                                                                        hide-details="auto"
                                                                        :error="form.errors.has('IdTipoOcupacionPareja')"
                                                                        :error-messages="form.errors.get('IdTipoOcupacionPareja')"
                                                                        clearable :readonly="readonly"></v-autocomplete>
                                                                </v-col>
                                                                <v-col cols="12" sm="12">
                                                                    <span class="font-weight-bold">Hábitos
                                                                        Nocivos</span>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2" label="Tabaco:"
                                                                        v-model="form.Tabaco" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2" label="Café:"
                                                                        v-model="form.Cafe" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2" label="Alcohol:"
                                                                        v-model="form.Alcohol" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="12" md="12">
                                                                    <v-textarea dense outlined rows="2" label="Drogas:"
                                                                        v-model="form.Drogas" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>
                                            <v-card-actions>
                                                <v-spacer></v-spacer>
                                                <template v-if="!readMode">
                                                    <v-btn class="flash" color="primary"
                                                        @click="addRegAntecedentes('generales')">Guardar</v-btn>
                                                </template>
                                            </v-card-actions>
                                        </v-col>


                                    </v-tab-item>
                                    <v-tab-item>
                                        <!-- DATOS FISIOLÓGICOS -->
                                        <v-col cols="12" class="mt-2">
                                            <v-card outlined>
                                                <v-divider class="ma-0"></v-divider>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Menarquía:" hide-details="auto"
                                                                        v-model="form.Menarquia" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Régimen Catamenial:" hide-details="auto"
                                                                        v-model="form.RegimenCatamenial"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Dismenorrea:" hide-details="auto"
                                                                        v-model="form.Dismenorrea"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Dispareunia:" hide-details="auto"
                                                                        v-model="form.Disparunia"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Colporragia:" hide-details="auto"
                                                                        v-model="form.Colporragia"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Primera Relación Sexual:"
                                                                        v-model="form.PRelacionSexual"
                                                                        hide-details="auto" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Parejas Sexuales:" hide-details="auto"
                                                                        v-model="form.ParejaSexual"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Última Relación Sexual:"
                                                                        v-model="form.URelacionSexual"
                                                                        hide-details="auto" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Métodos Anticonceptivos:"
                                                                        v-model="form.MetodosAnticonceptivos"
                                                                        hide-details="auto" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Vacuna Antitetánica:" hide-details="auto"
                                                                        v-model="form.VacunaAntitetanica"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Papanicolau Result.:" hide-details="auto"
                                                                        v-model="form.Papanicolau"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="N° Atención Pre Natal:"
                                                                        v-model="form.AtencionPreNatal"
                                                                        hide-details="auto" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="6" md="6">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Establecimientos donde realizó atenciones Pre Natales:"
                                                                        v-model="form.EstablecimientoAtencionAPN"
                                                                        hide-details="auto" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="6" md="6">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Manip. Empirica:" hide-details="auto"
                                                                        v-model="form.ManipEmpirica"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>
                                            <v-card-actions>
                                                <v-spacer></v-spacer>
                                                <template v-if="!readMode">
                                                    <v-btn class="flash" color="primary"
                                                        @click="addRegAntecedentes('fisiologicos')">Guardar</v-btn>
                                                </template>
                                            </v-card-actions>
                                        </v-col>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <!-- DATOS OBSTÉTRICOS -->
                                        <v-col cols="12" class="mt-2">
                                            <v-card outlined>
                                                <v-divider class="ma-0"></v-divider>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="12" sm="12" md="12">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Datos Obstétricos:" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>
                                        </v-col>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <!-- DATOS PATOLÓGICOS -->
                                        <v-col cols="12" class="mt-2">
                                            <v-card outlined>
                                                <v-divider class="ma-0"></v-divider>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Hipertesión:" hide-details="auto"
                                                                        v-model="form.Hipertension"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Diabetes:" hide-details="auto"
                                                                        v-model="form.Diabetes" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Tuberculosis:" hide-details="auto"
                                                                        v-model="form.Tuberculosis"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2" label="Convul.:"
                                                                        v-model="form.Convulsiones" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2" label="Várices:"
                                                                        v-model="form.Varices" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Trans. Sang.:" hide-details="auto"
                                                                        v-model="form.TransSangui"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Alergías:" hide-details="auto"
                                                                        v-model="form.Alergias" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Hepatitis:" hide-details="auto"
                                                                        v-model="form.Hepatitis" clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="4" md="4">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Hospitalizaciones:" hide-details="auto"
                                                                        v-model="form.Hoapitalizaciones"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="6" md="6">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Intervenciones QX:" hide-details="auto"
                                                                        v-model="form.IntervencionesQX"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                                <v-col cols="12" sm="6" md="6">
                                                                    <v-textarea dense outlined rows="2" label="Otros:"
                                                                        v-model="form.Otros" hide-details="auto"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                            </v-row>

                                                        </v-col>

                                                    </v-row>

                                                </v-card-text>

                                            </v-card>
                                            <v-card-actions>
                                                <v-spacer></v-spacer>
                                                <template v-if="!readMode">
                                                    <v-btn class="flash" color="primary"
                                                        @click="addRegAntecedentes('patologicos')">Guardar</v-btn>
                                                </template>
                                            </v-card-actions>
                                        </v-col>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <!-- DATOS FAMILIARES -->
                                        <v-col cols="12" class="mt-2">
                                            <v-card outlined>
                                                <v-divider class="ma-0"></v-divider>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="12" sm="12" md="12">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Datos Familiares:" hide-details="auto"
                                                                        v-model="form.DatosFamiliares"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>
                                            <v-card-actions>
                                                <v-spacer></v-spacer>
                                                <template v-if="!readMode">
                                                    <v-btn class="flash" color="primary"
                                                        @click="addRegAntecedentes('generales')">Guardar</v-btn>
                                                </template>
                                            </v-card-actions>
                                        </v-col>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <!-- DATOS ECONOMICOS -->
                                        <v-col cols="12" class="mt-2">
                                            <v-card outlined>
                                                <v-divider class="ma-0"></v-divider>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="12" sm="12" md="12">
                                                                    <v-textarea dense outlined rows="2"
                                                                        label="Datos Económicos:" hide-details="auto"
                                                                        v-model="form.DatosEconomicos"
                                                                        clearable></v-textarea>
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>
                                            <v-card-actions>
                                                <v-spacer></v-spacer>
                                                <template v-if="!readMode">
                                                    <v-btn class="flash" color="primary"
                                                        @click="addRegAntecedentes('generales')">Guardar</v-btn>
                                                </template>
                                            </v-card-actions>
                                        </v-col>
                                    </v-tab-item>
                                </v-tabs-items>

                            </v-col>
                        </v-row>
                    </v-row>
                </v-card-text>

                <!-- <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving">Crear</v-btn>
                    <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'"
                        :loading="saving">Actualizar</v-btn>
                    <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'"
                        :loading="saving">Eliminar</v-btn>
                </v-card-actions> -->
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
// import PacienteUbigeo from './PacienteUbigeo.vue'
// import PacienteTutor from './PacienteTutor.vue'
// import PacienteCondicionMaterna from './PacienteCondicionMaterna.vue'
import { mapState } from 'vuex'
export default {

    components: {
        // PacienteUbigeo,
        // PacienteTutor,
        // PacienteCondicionMaterna
    },

    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'ANTECEDENTES',
            dialog: false,
            saving: false,
            loading: false,
            tab: 0,
            readonly: false, // o true, según lo que necesites
            readMode: false, // o true si quieres que inicie en modo lectura
            today: new Date().toISOString().substr(0, 10), // Formato YYYY-MM-DD

            form: new Form({
                IdAtencion: null,
                Hipertension: null,
                Diabetes: null,
                Tuberculosis: null,
                Convulsiones: null,
                Varices: null,
                TransSangui: null,
                Alergias: null,
                Hepatitis: null,
                Hoapitalizaciones: null,
                IntervencionesQX: null,
                Otros: null,
                FechaRegistro: null,
                IdPatologico: null,

                Menarquia: null,
                RegimenCatamenial: null,
                Dismenorrea: null,
                Disparunia: null,
                Colporragia: null,
                PRelacionSexual: null,
                ParejaSexual: null,
                URelacionSexual: null,
                MetodosAnticonceptivos: null,
                VacunaAntitetanica: null,
                Papanicolau: null,
                AtencionPreNatal: null,
                EstablecimientoAtencionAPN: null,
                ManipEmpirica: null,
                IdFisiologico: null,

                IdGradoInstruccionPaciente: null,
                IdGradoInstruccionPareja: null,
                IdTipoOcupacionPaciente: null,
                IdTipoOcupacionPareja: null,
                EdadPareja: null,
                DatosFamiliares: null,
                DatosEconomicos: null,
                IdDatoGeneralPaciente: null,

                Tabaco: null,
                Cafe: null,
                Alcohol: null,
                Drogas: null,
                IdHabitoNocivo: null,





            }),

            meta: {
                instrucciones: [],

            },

            loadingMeta: false,
            loadedMeta: false,



            action: null,
            searching: false,


            updatingReniec: false,
        }
    },

    // watch: {
    //     'form.FechaNacimiento': {
    //         immediate: true,
    //         handler(value) {
    //             this.calEdad(value)
    //         }
    //     },
    //     'form.TieneTelefono':{
    //         handler(value){
    //             if (!value) {
    //                 this.form.Telefono = null
    //             }
    //         }
    //     }
    // },

    computed: {
        ...mapState({
            atencion: (state) => state.obstetricia.atencion,
        }),
    },

    mounted() {
        console.log('Atención actual:', this.atencion);

    },

    methods: {

        async addRegAntecedentes(tipo) {
            if (tipo == 'patologicos') {
                this.saveDatosPatologicos();
            }
            if (tipo == 'fisiologicos') {
                this.saveDatosFisiologicos();
            }
            if (tipo == 'generales') {
                this.saveDatosGenerales();
            }
        },
        async saveDatosPatologicos() {
            const data = {
                IdPatologico: this.form.IdPatologico ?? null,
                Hipertension: this.form.Hipertension,
                Diabetes: this.form.Diabetes,
                Tuberculosis: this.form.Tuberculosis,
                Convulsiones: this.form.Convulsiones,
                Varices: this.form.Varices,
                TransSangui: this.form.TransSangui,
                Alergias: this.form.Alergias,
                Hepatitis: this.form.Hepatitis,
                Hoapitalizaciones: this.form.Hoapitalizaciones,
                IntervencionesQX: this.form.IntervencionesQX,
                Otros: this.form.Otros,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.paciente.IdPaciente,
            };
            try {
                const response = await axios.post('/obstetricia/guardar-datosPatologicos', data);
                // Actualiza el formulario con el IdPatologico recibido
                this.form.IdPatologico = response.data.IdPatologico;
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Datos guardados correctamente.');
                // this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los datos');
                console.error(error);
            }
        },
        // async saveDatosGenerales() {
        //     const data = {
        //         IdDatoGeneralPaciente: this.form.IdDatoGeneralPaciente ?? null,
        //         IdGradoInstruccionPaciente: this.form.IdGradoInstruccionPaciente,
        //         IdGradoInstruccionPareja: this.form.IdGradoInstruccionPareja,
        //         IdTipoOcupacionPaciente: this.form.IdTipoOcupacionPaciente,
        //         IdTipoOcupacionPareja: this.form.IdTipoOcupacionPareja,
        //         EdadPareja: this.form.EdadPareja,
        //         DatosFamiliares: this.form.DatosFamiliares,
        //         DatosEconomicos: this.form.DatosEconomicos,
        //         IdPaciente: this.atencion.paciente.IdPaciente,
        //     };
        //     try {
        //         const response = await axios.post('/obstetricia/guardar-datosGenerales', data);
        //         // Actualiza el formulario con el IdPatologico recibido
        //         this.form.IdDatoGeneralPaciente = response.data.IdDatoGeneralPaciente;
        //         this.$emit('submited', {
        //             action: 'edit',
        //             item: {
        //                 ...this.form,
        //             }
        //         });
        //         this.$toast('success', 'Datos guardados correctamente.');
        //         // this.close();
        //     } catch (error) {
        //         this.$toast.error('Hubo un error al guardar los datos');
        //         console.error(error);
        //     }
        // },
        async saveDatosGenerales() {
            const data = {
                // Datos generales del paciente
                IdDatoGeneralPaciente: this.form.IdDatoGeneralPaciente ?? null,
                IdGradoInstruccionPaciente: this.form.IdGradoInstruccionPaciente,
                IdGradoInstruccionPareja: this.form.IdGradoInstruccionPareja,
                IdTipoOcupacionPaciente: this.form.IdTipoOcupacionPaciente,
                IdTipoOcupacionPareja: this.form.IdTipoOcupacionPareja,
                EdadPareja: this.form.EdadPareja,
                DatosFamiliares: this.form.DatosFamiliares,
                DatosEconomicos: this.form.DatosEconomicos,
                IdPaciente: this.atencion.paciente.IdPaciente,
                IdResponsable: this.user?.id, // si manejas el responsable

                // ➕ Datos de hábitos nocivos
                IdHabitoNocivo: this.form.IdHabitoNocivo ?? null,
                Tabaco: this.form.Tabaco,
                Cafe: this.form.Cafe,
                Alcohol: this.form.Alcohol,
                Drogas: this.form.Drogas,
                IdPaciente: this.atencion.paciente.IdPaciente,
                IdAtencion: this.atencion.IdAtencion,
            };

            try {
                const response = await axios.post('/obstetricia/guardar-datosGenerales', data);

                // Actualiza los IDs si fueron nuevos
                this.form.IdDatoGeneralPaciente = response.data.generales?.IdDatoGeneralPaciente ?? null;
                this.form.IdHabitoNocivo = response.data.habitosNocivos?.IdHabitoNocivo ?? null;

                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });

                this.$toast('success', 'Datos guardados correctamente.');
                // this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los datos');
                console.error(error);
            }
        },

        async saveDatosFisiologicos() {
            const data = {
                IdFisiologico: this.form.IdFisiologico ?? null,
                Menarquia: this.form.Menarquia,
                RegimenCatamenial: this.form.RegimenCatamenial,
                Dismenorrea: this.form.Dismenorrea,
                Disparunia: this.form.Disparunia,
                Colporragia: this.form.Colporragia,
                PRelacionSexual: this.form.PRelacionSexual,
                ParejaSexual: this.form.ParejaSexual,
                URelacionSexual: this.form.URelacionSexual,
                MetodosAnticonceptivos: this.form.MetodosAnticonceptivos,
                VacunaAntitetanica: this.form.VacunaAntitetanica,
                Papanicolau: this.form.Papanicolau,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.paciente.IdPaciente,
            };
            try {
                const response = await axios.post('/obstetricia/guardar-datosFisiologicos', data);
                // Actualiza el formulario con el IdPatologico recibido
                this.form.IdFisiologico = response.data.IdFisiologico;
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Datos guardados correctamente.');
                // this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los datos');
                console.error(error);
            }
        },


        // async open() {
        //     try {
        //         console.log('🔍 open() ejecutado');

        //         this.form.clear();
        //         this.form.reset();
        //         this.dialog = true;
        //         !this.loadedMeta && this.getMeta()

        //         const idAtencion = this.atencion?.IdAtencion;
        //         const idPaciente = this.atencion?.paciente?.IdPaciente;

        //         this.ingreso = this.atencion?.paciente || null;

        //         if (idAtencion) {
        //             const response = await axios.get(`/obstetricia/obtener-datos/${idAtencion}`);
        //             const datosPatologicos = response.data.patologicos;
        //             const datosFisiologicos = response.data.fisiologicos;

        //             if (datosPatologicos || datosFisiologicos) {
        //                 // Llenar con lo que esté disponible (puedes combinar si usas mismo formulario)
        //                 this.form.fill({
        //                     ...datosPatologicos,
        //                     ...datosFisiologicos
        //                 });
        //                 this.action = 'edit';
        //                 console.log('🟢 Formulario cargado para edición:', this.form.data());
        //             } else {
        //                 // No hay datos aún
        //                 this.form.IdAtencion = idAtencion;
        //                 this.form.IdPaciente = idPaciente;
        //                 this.action = 'create';
        //                 console.log('🟡 Formulario nuevo para crear:', this.form.data());
        //             }
        //         }
        //     } catch (e) {
        //         console.error('❌ Error al abrir formulario:', e);
        //     }
        // },
        async open() {
            try {
                console.log('🔍 open() ejecutado');
                // Limpia y reinicia el formulario
                this.form.clear();
                this.form.reset();
                this.dialog = true;
                // Cargar metadatos si no han sido cargados
                if (!this.loadedMeta) this.getMeta();
                const idAtencion = this.atencion?.IdAtencion;
                const idPaciente = this.atencion?.paciente?.IdPaciente;
                // Guarda referencia del paciente actual
                this.ingreso = this.atencion?.paciente || null;
                if (idAtencion) {
                    const response = await axios.get(`/obstetricia/obtener-datos/${idAtencion}/${idPaciente}`);
                    const datosPatologicos = response.data.patologicos || {};
                    const datosFisiologicos = response.data.fisiologicos || {};
                    const datosGenerales = response.data.generales || {};
                    const habitosNocivos = response.data.habitosNocivos || {};
                    // console.log('🧾 datosGenerales:', datosGenerales);
                    // Combinar todos los datos
                    const data = {
                        ...datosPatologicos,
                        ...datosFisiologicos,
                        ...datosGenerales,
                        ...habitosNocivos,
                    };
                    if (Object.keys(data).length > 0) {
                        // Llenar el formulario con datos existentes
                        this.form.fill(data);
                        this.action = 'edit';
                       // console.log('🟢 Formulario cargado para edición:', this.form.data());
                    } else {
                        // Si no hay datos, inicializa nuevos valores
                        this.form.IdAtencion = idAtencion;
                        this.form.IdPaciente = idPaciente;
                        this.action = 'create';
                        //console.log('🟡 Formulario nuevo para crear:', this.form.data());
                    }
                }
            } catch (e) {
                console.error('❌ Error al abrir formulario:', e);
            }
        },


        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaPacienteForm' }
                const { data } = await this.form.get('/emergencia/common', { params })
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },






        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },





    }
}
</script>

<style scoped>
.custom-checkbox>>>.v-label {
    margin: 0px !important;
}

.custom-checkbox {
    margin: 0px !important;
}
</style>
