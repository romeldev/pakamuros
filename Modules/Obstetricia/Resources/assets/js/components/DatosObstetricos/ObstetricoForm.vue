<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="DATOS OBSTETRICOS">
            <v-icon size="32" color="#f0f8ff">mdi-human-female</v-icon>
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
                        <!-- DATOS PACIENTE -->
                        <v-col cols="12" class="mt-2">
                            <v-card outlined>
                                <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark
                                    style="background-color: #144c6f">
                                    DATOS PACIENTE
                                    <v-spacer></v-spacer>
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="12" sm="6">
                                            <v-row>
                                                <!-- Fecha Ultima Menstruacion -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined label="Fecha Última Menstruación"
                                                        v-model="form.FechaUltimaMenstruacion" hide-details="auto"
                                                        type="date" :disabled="disabled" :readonly="readonly" clearable>
                                                        <template #append>
                                                            <CalcGestacional ref="calcGestacional"
                                                                @submit="saveCalcGestacional"
                                                                :disabled="disabled || readonly" />
                                                        </template>
                                                    </v-text-field>
                                                </v-col>
                                                <!-- Fecha Probable Parto -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined type="date"
                                                        v-model="form.FechaProbableParto" label="Fecha Probable Parto:"
                                                        hide-details="auto" clearable></v-text-field>
                                                </v-col>
                                                <!-- Edad Gestacional Semanas -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined v-model="form.EdadGestacionalSemanas"
                                                        label="Edad Gest. Semanas:" hide-details="auto" clearable
                                                        type="number" />
                                                </v-col>
                                                <!-- Edad Gestancional DIas -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined label="Edad Gest. Días:"
                                                        v-model="form.EdadGestacionalDias" hide-details="auto" clearable
                                                        type="number" />
                                                </v-col>
                                                <!-- Gesta -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined label="Gesta:" v-model="form.Gesta"
                                                        hide-details="auto" clearable />
                                                </v-col>

                                                <!-- Paridad -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined label="Paridad:" v-model="form.Paridad"
                                                        placeholder="000/000" hide-details="auto" clearable />
                                                </v-col>

                                                <!-- FechaNacimiento -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined label="Partos:"
                                                        v-model="form.NroPartos" placeholder="000/000"
                                                        hide-details="auto" clearable />
                                                </v-col>
                                                <!-- IdEtnia -->
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined label="Cesarea:"
                                                        v-model="form.NroCesareas" placeholder="000/000"
                                                        hide-details="auto" clearable />
                                                </v-col>
                                                <v-col cols="12" sm="6">
                                                    <v-text-field dense outlined type="date"
                                                        v-model="form.FechaUltimaParto" label="Fecha Última Parto:"
                                                        hide-details="auto" clearable></v-text-field>
                                                </v-col>
                                                <v-col cols="12" sm="6">
                                                    <v-textarea dense outlined rows="2" label="Datos Obstétricos:"
                                                        hide-details="auto"
                                                        v-model="form.AntecedentesObstetricosImportantes"
                                                        clearable></v-textarea>
                                                </v-col>
                                            </v-row>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-row>
                                                <v-col cols="12">
                                                    <v-select dense outlined :items="meta.condicionMaterna"
                                                        label="Condición Materna" v-model="form.IdCondicionMaterna"
                                                        hide-details="auto"
                                                        :error="form.errors.has('IdCondicionMaterna')"
                                                        :error-messages="form.errors.get('IdCondicionMaterna')"></v-select>
                                                </v-col>
                                                <v-col cols="12">
                                                    <InfoPaciente :pre-admision="ingreso" :loading="loading" />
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
                                        @click="addRegAntecedentes('obstetricos')">Guardar</v-btn>
                                </template>
                            </v-card-actions>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>
<script>

import CalcGestacional from '../../../../../../ConsultaExterna/Resources/assets/js/components/Consulta/CalcGestacional.vue'
import InfoPaciente from '../../../../../../Emergencia/Resources/assets/js/components/Ingreso/InfoPaciente.vue'

import { mapState } from 'vuex'
export default {

    components: {
        CalcGestacional,
        InfoPaciente

    },

    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'DATOS OBSTETRICOS',
            dialog: false,
            saving: false,
            loading: false,
            tab: 0,
            readonly: false, // o true, según lo que necesites
            readMode: false, // o true si quieres que inicie en modo lectura
            today: new Date().toISOString().substr(0, 10), // Formato YYYY-MM-DD
            disabled: false,

            form: new Form({
                IdDatoObstetrico: null,
                IdPaciente: null,
                IdAtencion: null,
                IdResponsable: null,
                IdCondicionMaterna: null,
                FechaUltimaMenstruacion: null,
                EdadGestacionalSemanas: null,
                EdadGestacionalDias: null,
                FechaProbableParto: null,
                NroPartos: null,
                NroCesareas: null,
                Gesta: null,
                Paridad: null,
                FechaUltimaParto: null,
                AntecedentesObstetricosImportantes: null,
                FechaRegistro: null,
            }),

            meta: {
                condicionMaterna: [],
            },
            ingreso: {},

            loadingMeta: false,
            loadedMeta: false,
            action: null,
            searching: false,
            updatingReniec: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.obstetricia.atencion,
        }),
    },

    mounted() {
        //console.log('Atención actual:', this.atencion);

    },

    methods: {
        saveCalcGestacional(values) {
            this.form.EdadGestacionalSemanas = values.edadGestacionalSemanas
            this.form.EdadGestacionalDias = values.edadGestacionalDias
            this.form.FechaProbableParto = values.fechaProbableParto
            this.form.FechaUltimaMenstruacion = values.fum
        },

        async addRegAntecedentes(tipo) {
            if (tipo == 'obstetricos') {
                this.saveDatosObstetricos();
            }

        },
        async saveDatosObstetricos() {
            // Validación obligatoria de la condición materna
            if (!this.form.IdCondicionMaterna) {
                this.$toast('error', 'Debe seleccionar una condición materna antes de guardar.')
                return;
            }
            const data = {
                IdDatoObstetrico: this.form.IdDatoObstetrico ?? null,
                IdCondicionMaterna: this.form.IdCondicionMaterna,
                FechaUltimaMenstruacion: this.form.FechaUltimaMenstruacion,
                EdadGestacionalSemanas: this.form.EdadGestacionalSemanas,
                EdadGestacionalDias: this.form.EdadGestacionalDias,
                FechaProbableParto: this.form.FechaProbableParto,
                NroPartos: this.form.NroPartos,
                NroCesareas: this.form.NroCesareas,
                Gesta: this.form.Gesta,
                Paridad: this.form.Paridad,
                FechaUltimaParto: this.form.FechaUltimaParto,
                AntecedentesObstetricosImportantes: this.form.AntecedentesObstetricosImportantes,
                IdAtencion: this.atencion.IdAtencion,
                IdPaciente: this.atencion.paciente.IdPaciente,
            };
            try {
                const response = await axios.post('/obstetricia/guardar-datosObstetricos', data);
                // Actualiza el formulario con el IdPatologico recibido
                this.form.IdDatoObstetrico = response.data.IdDatoObstetrico;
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

        async open() {
            try {
                //console.log('open() --- ejecutado');
                this.form.clear();
                this.form.reset();
                this.dialog = true;
                const idAtencion = this.atencion?.IdAtencion;
                const idPaciente = this.atencion?.paciente?.IdPaciente;
                this.ingreso = this.atencion?.paciente || null;
                // console.log('idAtencion',idAtencion)
                if (!this.loadedMeta) this.getMeta();
                this.form.IdCondicionMaterna = this.atencion.paciente.IdCondicionMaterna
                if (idAtencion) {
                    // Consulta si ya existen antecedentes
                    const { data } = await axios.get(`/obstetricia/obtener-datosObstetricos/${idAtencion}`);
                   // console.log("data------------",data)
                    //console.log('IdCondicionMaterna',data.condicion_materna.IdCondicionMaterna)
                    if (data) {
                        if (data?.FechaUltimaMenstruacion) {
                            data.FechaUltimaMenstruacion = this.$moment(data.FechaUltimaMenstruacion).format('YYYY-MM-DD');
                        }
                        if (data?.FechaProbableParto) {
                            data.FechaProbableParto = this.$moment(data.FechaProbableParto).format('YYYY-MM-DD');
                        }
                        if (data?.FechaUltimaParto) {
                            data.FechaUltimaParto = this.$moment(data.FechaUltimaParto).format('YYYY-MM-DD');
                        }
                        // Ya existen → llenar formulario
                        this.form.IdCondicionMaterna = data.condicion_materna.IdCondicionMaterna
                        this.form.fill(data);
                        //console.log('action sss','edit')
                    } else {
                        // No existen → se prepara nuevo
                        this.form.IdAtencion = idAtencion;
                        this.form.IdPaciente = idPaciente;
                        //console.log('action sss','create')
                    }
                }
            } catch (e) {
                console.error('❌ Error al abrir formulario:', e);
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaCondicionMaternaForm' }
                const { data } = await this.form.get('/obstetricia/common', { params })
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
