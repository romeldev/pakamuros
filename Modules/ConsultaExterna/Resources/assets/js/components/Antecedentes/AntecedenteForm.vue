<template>
    <v-dialog v-model="dialog" scrollable width="700" persistent>
        <v-card>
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
                <v-row>
                    <!-- Fecha -->
                    <v-col cols="12">
                        <!-- <v-autocomplete dense outlined label="Categoría" :items="meta.tipos" hide-details="auto"
                            :loading="loadingMeta" clearable readonly></v-autocomplete> -->
                        <v-autocomplete v-model="form.IdTipoAntecedente" dense outlined label="Categoría"
                            :items="meta.tipos" hide-details="auto" :loading="loadingMeta" clearable
                            :readonly="readonly" />
                    </v-col>
                    <template v-if="form.IdTipoAntecedente === 1">
                        <!-- <v-col cols="6">
                            <v-text-field dense outlined type="date" label="Fecha" v-model="form.FechaPatologica"
                                hide-details="auto"></v-text-field>
                        </v-col> -->
                        <v-col cols="12">
                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                v-html="form.errors.get('Diagnosticos')"></div>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined label="Medicación Actual" hide-details="auto"
                                v-model="form.MedicacionActualPatologica">
                            </v-text-field>
                        </v-col>
                        <!-- <v-col cols="12">
                            <v-file-input dense outlined label="Adjuntar Documento" hide-details="auto"
                                accept=".pdf,.jpg,.jpeg,.png" prepend-icon="mdi-paperclip"
                                v-model="form.DocumentoPatologica"></v-file-input>
                        </v-col> -->
                        <v-col cols="12">
                            <v-file-input v-model="form.file" label="ARCHIVO" outlined dense show-size
                                accept="application/pdf" @change="handleFileUpload($event)" hide-details="auto"
                                :error-messages="form.errors.get('file')">
                            </v-file-input>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 2">
                        <v-col cols="12">
                            <v-autocomplete dense outlined label="Tipo Familiar" :items="meta.parentesco"
                                v-model="form.IdTipoFamiliar" hide-details="auto" :loading="loadingMeta"
                                clearable></v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                v-html="form.errors.get('Diagnosticos')"></div>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 3">
                        <!-- <v-col cols="6">
                            <v-text-field dense outlined type="date" label="Fecha" v-model="form.FechaQuirurgica"
                                hide-details="auto"></v-text-field>
                        </v-col> -->
                        <v-col cols="12">
                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                v-html="form.errors.get('Diagnosticos')"></div>
                        </v-col>
                        <v-col cols="12">
                            <Procedimientos :form="form" formKey="Procedimientos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Procedimientos')"
                                v-html="form.errors.get('Procedimientos')"></div>
                        </v-col>
                        <v-col cols="12">
                            <v-file-input dense outlined label="Adjuntar Documento" hide-details="auto"
                                accept=".pdf,.jpg,.jpeg,.png" prepend-icon="mdi-paperclip"
                                v-model="form.DocumentoQuirurgico"></v-file-input>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 4">
                        <!-- <v-col cols="6">
                            <v-text-field dense outlined type="date" label="Fecha" v-model="form.FechaGinecologica"
                                hide-details="auto"></v-text-field>
                        </v-col> -->
                        <v-col cols="12">
                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                v-html="form.errors.get('Diagnosticos')"></div>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined label="Medicación Actual" hide-details="auto"
                                v-model="form.MedicacionActualGinecologica">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-file-input dense outlined label="Adjuntar Documento" hide-details="auto"
                                accept=".pdf,.jpg,.jpeg,.png" prepend-icon="mdi-paperclip"
                                v-model="form.DocumentoGinecologico"></v-file-input>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 5">
                        <v-col cols="6">
                            <v-text-field dense outlined type="date" label="FUR" hide-details="auto"
                                v-model="form.FUR"></v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Gestaciones" hide-details="auto" type="number"
                                v-model="form.Gestaciones"></v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Partos a término" hide-details="auto" type="number"
                                v-model="form.Parto">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Preterminos" hide-details="auto" type="number"
                                v-model="form.Preterminos">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Abortos" hide-details="auto" type="number"
                                v-model="form.Abortos">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Hijos Vivos" hide-details="auto" type="number"
                                v-model="form.HijosVivos">
                            </v-text-field>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 6">
                        <v-col cols="12">
                            <v-autocomplete dense outlined label="Tipos Alergias" :items="meta.alergia"
                                v-model="form.IdTipoAlergia" hide-details="auto" :loading="loadingMeta"
                                clearable></v-autocomplete>
                        </v-col>
                        <!-- <v-col cols="12">
                            <v-text-field dense outlined type="date" label="Fecha" v-model="form.FechaAlergia"
                                hide-details="auto"></v-text-field>
                        </v-col> -->
                        <v-col cols="12">
                            <v-text-field dense outlined label="Descripción" hide-details="auto"
                                v-model="form.DescripcionAlergia">
                            </v-text-field>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 7">
                        <!-- <v-col cols="6">
                            <v-text-field dense outlined type="date" label="Fecha" v-model="form.FechaNeuro"
                                hide-details="auto"></v-text-field>
                        </v-col> -->
                        <v-col cols="12">
                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                v-html="form.errors.get('Diagnosticos')"></div>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined label="Medicación Actual" hide-details="auto"
                                v-model="form.MedicacionActualNeuro">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-file-input dense outlined label="Adjuntar Documento" hide-details="auto"
                                accept=".pdf,.jpg,.jpeg,.png" prepend-icon="mdi-paperclip"
                                v-model="form.DocumentoNeuro"></v-file-input>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 8">
                        <v-col cols="12">
                            <v-autocomplete dense outlined label="Tipo Social" :items="meta.social" hide-details="auto"
                                :loading="loadingMeta" clearable></v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined label="Descripción" hide-details="auto"
                                v-model="form.DescripcionSocial">
                            </v-text-field>
                        </v-col>
                    </template>
                    <template v-if="form.IdTipoAntecedente === 9">
                        <v-col cols="12">
                            <v-text-field dense outlined label="Menarquia" hide-details="auto" v-model="form.Menarquia">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="RegimenCatamenial" hide-details="auto"
                                v-model="form.RegimenCatamenial">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Dismenorrea" hide-details="auto"
                                v-model="form.Dismenorrea">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Dispareunia" hide-details="auto"
                                v-model="form.Dispareunia">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="Colporragia" hide-details="auto"
                                v-model="form.Colporragia">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="PrimerRelacionSexual" hide-details="auto"
                                v-model="form.PrimerRelacionSexual">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="ParejasSexuales" hide-details="auto"
                                v-model="form.ParejasSexuales">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="UltimaRelacionSexual" hide-details="auto"
                                v-model="form.UltimaRelacionSexual">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="MetodosAnticonceptivos" hide-details="auto"
                                v-model="form.MetodosAnticonceptivos">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="VacunaAntitetanica" hide-details="auto"
                                v-model="form.VacunaAntitetanica">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="ResultadoPapanicolau" hide-details="auto"
                                v-model="form.ResultadoPapanicolau">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="NAtencionPreNatal" hide-details="auto"
                                v-model="form.NAtencionPreNatal">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field dense outlined label="EstablecimientoAtencionPreNatal" hide-details="auto"
                                v-model="form.EstablecimientoAtencionPreNatal">
                            </v-text-field>
                        </v-col>
                    </template>
                    <v-col cols="12">
                        <v-text-field dense outlined label="Médico" :value="form.Medico" hide-details="auto" readonly>
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn v-if="form.IdTipoAntecedente === 1" color="primary"
                    @click="addRegSanitario('patologia')">Registrar</v-btn>
                <v-btn v-if="form.IdTipoAntecedente === 2" color="primary"
                    @click="addRegSanitario('familiar')">Registrar</v-btn>
                <v-btn v-if="form.IdTipoAntecedente === 3" color="primary"
                    @click="addRegSanitario('quirurgico')">Registrar</v-btn>
                <v-btn v-if="form.IdTipoAntecedente === 6" color="primary"
                    @click="addRegSanitario('alergia')">Registrar</v-btn>
                <v-btn v-if="form.IdTipoAntecedente === 4" color="primary"
                    @click="addRegSanitario('ginecologica')">Registrar</v-btn>
                <v-btn v-if="form.IdTipoAntecedente === 5" color="primary"
                    @click="addRegSanitario('obstetrico')">Registrar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import Diagnosticos from './Diagnosticos.vue'
import Procedimientos from './Procedimientos.vue'

import { mapState } from 'vuex'

export default {
    components: {
        Diagnosticos,
        Procedimientos
    },
    props: {
        readonly: {
            type: Boolean,
            default: false
        }
    },
    data() {
        return {
            icon: 'mdi-timeline',
            title: 'NUEVO ANTECEDENTE',
            dialog: false,
            saving: false,
            archivo: null,
            IdTipoAntecedente: null,
            loadingMeta: false,
            form: new Form({
                IdEvolucion: null,
                IdAtencion: null,
                IdPaciente: null,
                IdServicio: null,
                SecuenciaEstancia: null,
                IdMedico: null,
                Medico: null,
                Fecha: null,
                file: null,
                fileName: null,
                idFuenteFinanciamiento: null,
                FechaQuirurgica: null,
                // FechaFamiliar: null,


                IdPacienteAntecedente: null,
                IdTipoAntecedente: null,
                FechaCreacion: null,
                IdEmpleado: null,

                FechaPatologica: null,
                IdDiagnostico: null,
                MedicacionActualPatologica: null,
                DocumentoPatologica: null,

                IdTipoFamiliar: null,

                DescripcionAlergia: null,
                //  FechaAlergia: null,
                IdTipoAlergia: null,

                FechaGinecologica: null,
                MedicacionActualGinecologica: null,

                FUR: null,
                Gestaciones: null,
                Parto: null,
                Preterminos: null,
                Abortos: null,
                HijosVivos: null,
                Resultado: null,

                Diagnosticos: [],
                Procedimientos: [],
                Detalles: [],
            }),
            meta: {
                tipos: [],
                parentesco: [],
                alergia: [],
                social: [],
            },
        }
    },
    mounted() {
        this.getMeta();
        console.log('atencion', this.atencion);
    },
    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            // paciente: (state) => state.cqx.atencion.data.Paciente || {},
        }),

    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },

        open(data) {
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.form.IdAtencion = data.IdAtencion
            this.form.IdServicio = data.IdServicio
            this.form.SecuenciaEstancia = data.SecuenciaEstancia
            this.form.Fecha = data.Fecha

            //asignar medico automatico
            if (this.$user().IdMedico) {
                this.form.IdMedico = this.$user().IdMedico
                this.form.Medico = this.$user().ApellidosNombres
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                const { data } = await this.form.post(`/externa/detalles-patologicos`)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
        handleFileUpload(event) {
            this.form.file = event;
            this.form.fileName = null;
            if (event) {
                this.form.fileName = event.name;
            }
        },
        async addRegSanitario(tipo) {
            if (tipo == 'patologia') {
                this.savePatologia();
            }
            if (tipo == 'familiar') {
                this.saveFamiliar();
            }
            if (tipo == 'quirurgico') {
                this.saveQuirurgico();
            }
            if (tipo == 'alergia') {
                this.saveAlergia();
            }
            if (tipo == 'ginecologica') {
                this.saveGinecologica();
            }
            if (tipo == 'obstetrico') {
                this.saveObstetrico();
            }
        },
        // async savePatologia() {
        //     const data = {
        //       //  IdPacienteAntecedente: this.form.IdPacienteAntecedente,
        //         IdTipoAntecedente: this.form.IdTipoAntecedente,
        //         FechaPatologica: this.form.FechaPatologica,
        //         IdAtencion: this.atencion.IdAtencion,
        //         IdPaciente: this.atencion.IdPaciente,
        //         IdEmpleado: this.form.IdEmpleado,
        //         MedicacionActualPatologica: this.form.MedicacionActualPatologica,
        //          Diagnosticos: this.form.Diagnosticos 

        //     };
        //     try {
        //         const response = await axios.post('/externa/detalles-patologicos', data);
        //         this.$emit('submited', {
        //             action: 'edit',
        //             item: {
        //                 ...this.form,
        //             }
        //         });
        //         this.$toast('success', 'Datos guardado correctamente.!')
        //         this.$emit('submited', { action: this.action, item: data.data, index: this.index })
        //         this.close()
        //         //  console.log('response', response);
        //     } catch (error) {
        //         this.$toast.error('Hubo un error al guardar las fechas');
        //         console.error(error);
        //     }
        // },
        // async savePatologia() {
        //     const diagnosticoIds = this.form.Diagnosticos.map(d =>
        //         typeof d === 'object' ? d.IdDiagnostico : d
        //     );

        //     const data = {
        //         IdTipoAntecedente: this.form.IdTipoAntecedente,
        //         FechaPatologica: this.form.FechaPatologica,
        //         IdAtencion: this.atencion.IdAtencion,
        //         IdPaciente: this.atencion.IdPaciente,
        //         MedicacionActualPatologica: this.form.MedicacionActualPatologica,
        //         Diagnosticos: diagnosticoIds
        //     };

        //     try {
        //         const response = await axios.post('/externa/detalles-patologicos', data);

        //         this.$toast('success', 'Datos guardados correctamente.!');
        //         this.$emit('submited', {
        //             action: 'edit',
        //             item: { ...this.form },
        //         });

        //         this.close();
        //     } catch (error) {
        //         this.$toast.error('Hubo un error al guardar los datos.');
        //         console.error(error);
        //     }
        // },
        async savePatologia() {
            const data = {
                IdTipoAntecedente: this.form.IdTipoAntecedente,
                // FechaPatologica: this.form.FechaPatologica,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.IdPaciente,
                IdEmpleado: this.form.IdEmpleado,
                MedicacionActualPatologica: this.form.MedicacionActualPatologica,
                Diagnosticos: this.form.Diagnosticos,
                FechaPatologica: this.form.FechaPatologica,
            };

            try {
                const response = await axios.post('/externa/detalles-patologicos', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });
                this.$toast('success', 'Datos guardado correctamente.!');
                this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },
        async saveFamiliar() {
            const data = {
                IdTipoAntecedente: this.form.IdTipoAntecedente,
                //  FechaPatologica: this.form.FechaPatologica,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.IdPaciente,
                IdEmpleado: this.form.IdEmpleado,
                Diagnosticos: this.form.Diagnosticos,
                IdTipoFamiliar: this.form.IdTipoFamiliar,
                //  FechaFamiliar: this.form.FechaFamiliar,
            };

            try {
                const response = await axios.post('/externa/detalles-familiares', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });
                this.$toast('success', 'Datos guardado correctamente.!');
                this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },
        async saveQuirurgico() {
            const data = {
                IdTipoAntecedente: this.form.IdTipoAntecedente,
                //  FechaPatologica: this.form.FechaPatologica,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.IdPaciente,
                IdEmpleado: this.form.IdEmpleado,
                Diagnosticos: this.form.Diagnosticos,
                Procedimientos: this.form.Procedimientos,
                FechaQuirurgica: this.form.FechaQuirurgica,
            };

            try {
                const response = await axios.post('/externa/detalles-quirurgicos', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });
                this.$toast('success', 'Datos guardado correctamente.!');
                this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },
        async saveAlergia() {
            const data = {
                IdTipoAntecedente: this.form.IdTipoAntecedente,
                //  FechaPatologica: this.form.FechaPatologica,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.IdPaciente,
                IdEmpleado: this.form.IdEmpleado,
                IdTipoAlergia: this.form.IdTipoAlergia,
                DescripcionAlergia: this.form.DescripcionAlergia,
                // FechaAlergia: this.form.FechaAlergia
            };

            try {
                const response = await axios.post('/externa/detalles-alergia', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });
                this.$toast('success', 'Datos guardado correctamente.!');
                this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },
        async saveGinecologica() {
            const data = {
                IdTipoAntecedente: this.form.IdTipoAntecedente,
                // FechaPatologica: this.form.FechaPatologica,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.IdPaciente,
                IdEmpleado: this.form.IdEmpleado,
                MedicacionActualGinecologica: this.form.MedicacionActualGinecologica,
                Diagnosticos: this.form.Diagnosticos,
                FechaGinecologica: this.form.FechaGinecologica,
            };

            try {
                const response = await axios.post('/externa/detalles-ginecologica', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });
                this.$toast('success', 'Datos guardado correctamente.!');
                this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },
        async saveObstetrico() {
            const data = {
                IdTipoAntecedente: this.form.IdTipoAntecedente,
                // FechaPatologica: this.form.FechaPatologica,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.IdPaciente,
                IdEmpleado: this.form.IdEmpleado,
                FUR: this.form.FUR,
                Gestaciones: this.form.Gestaciones,
                Parto: this.form.Parto,
                Preterminos: this.form.Preterminos,
                Abortos: this.form.Abortos,
                HijosVivos: this.form.HijosVivos,
            };

            try {
                const response = await axios.post('/externa/detalles-obstetrico', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: { ...this.form }
                });
                this.$toast('success', 'Datos guardado correctamente.!');
                this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = { service: "getMetaTipoAntecedenteList" };
                const { data } = await this.form.get("/externa/common", { params });
                this.meta = data;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },

    }
}
</script>

<style></style>
