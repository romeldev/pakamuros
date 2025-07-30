<template>
    <v-row>
        <!-- ANAMNESIS -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-text>
                    <v-col cols="12" md="12">
                        <v-select :items="['GESTANTE', 'PACIENTE PUERPERA Y/O POST OPERADA', 'PACIENTE NO GESTANTE']"
                            label="Condición Materna" outlined dense hide-details v-model="selectedTab" />
                    </v-col>
                    <v-row>
                        <v-col cols="12">
                            <v-row align="center">
                                <v-card-text class="pt-3 pa-0">
                                    <v-col cols="12" sm="12">
                                        <v-tabs v-model="tab" background-color="#E0E0E0" dark class="pa-0">
                                            <!-- Tab 1:  -->
                                            <v-tab :disabled="selectedTab !== 'GESTANTE'">
                                                <div class="d-flex align-center">
                                                    <span style="color: #B34358;">GESTANTE</span>
                                                </div>
                                            </v-tab>
                                            <v-tab :disabled="selectedTab !== 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <div class="d-flex align-center">
                                                    <span style="color: #B34358;">PACIENTE PUERPERA Y/O POST
                                                        OPERADA</span>
                                                </div>
                                            </v-tab>
                                            <v-tab :disabled="selectedTab !== 'PACIENTE NO GESTANTE'">
                                                <div class="d-flex align-center">
                                                    <span style="color: #B34358;">PACIENTE NO GESTANTE </span>
                                                </div>
                                            </v-tab>
                                        </v-tabs>
                                    </v-col>
                                    <!-- Contenido de las pestañas -->
                                    <v-tabs-items v-model="tab">
                                        <!-- Contenido Tab 1: Fecha de Anestesiologia -->
                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'GESTANTE'">
                                                <v-row dense>
                                                    <v-row>

                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined
                                                                label="Fecha Última Menstruación"
                                                                v-model="form.Gestante.FechaUltimaMenstruacion"
                                                                hide-details="auto" type="date" :disabled="disabled"
                                                                :readonly="readonly" clearable>
                                                                <template #append>
                                                                    <CalcGestacional ref="calcGestacional"
                                                                        @submit="saveCalcGestacional"
                                                                        :disabled="disabled || readonly" />
                                                                </template>
                                                            </v-text-field>
                                                        </v-col>

                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined type="date"
                                                                v-model="form.Gestante.FechaProbableParto" label="Fecha Probable Parto:"
                                                                hide-details="auto" clearable></v-text-field>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Gesta:"
                                                                v-model="form.Gestante.G" hide-details="auto"
                                                                type="number" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Paridad:"
                                                                v-model="form.Gestante.Paridad" placeholder="000/000"
                                                                hide-details="auto" type="number"  clearable/>
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined
                                                                v-model="form.Gestante.EdadGestacionalSemanas"
                                                                label="Edad Gest. Semanas:" hide-details="auto" clearable  type="number"/>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Edad Gest. Días:"
                                                                v-model="form.Gestante.EdadGestacionalDias"
                                                                hide-details="auto"  clearable  type="number"/>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="N° Partos:"
                                                                hide-details="auto" v-model="form.Gestante.NroPartos" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="N° Cesareas:"
                                                                v-model="form.Gestante.NroCesareas"
                                                                hide-details="auto"  clearable/>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined label="N° Atención Pre Natal:"
                                                                v-model="form.Gestante.NroAPN" hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined
                                                                v-model="form.Gestante.Establecimiento"
                                                                label="Establecimiento de salud:" hide-details="auto" clearable />
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Motivo de ingreso:"
                                                                v-model="form.Gestante.MotivoIngreso"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                v-model="form.Gestante.AntecedentesObstetricosImportantes"
                                                                label="Antecedentes obstetricos importantes:"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                v-model="form.Gestante.AlergiaMedicamentos"
                                                                label="Alergias a medicamentos:"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Antecedentes patológicos:"
                                                                v-model="form.Gestante.AntecedentesPatologicos"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                    </v-row>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <v-row dense>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="4">
                                                            <v-text-field dense outlined label="Fecha Último Parto:"
                                                                v-model="form.Puerpera.FechaUltimaParto"
                                                                hide-details="auto" type="date" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Gesta:"
                                                                v-model="form.Puerpera.G" hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Paridad:"
                                                                v-model="form.Puerpera.Paridad" placeholder="000/000"
                                                                hide-details="auto"  clearable/>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Cesarea:"
                                                                v-model="form.Puerpera.NroCesareas"
                                                                placeholder="000/000" hide-details="auto" clearable />
                                                        </v-col>

                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Menarquia:"
                                                                v-model="form.Puerpera.Menarquia" placeholder="000/000"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Régimen Catamenial:"
                                                                v-model="form.Puerpera.RC" hide-details="auto" clearable
                                                                 />
                                                        </v-col>


                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Dispareunia:"
                                                                v-model="form.Puerpera.Dispareunia"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Dismenorrea:"
                                                                v-model="form.Puerpera.Dismenorrea"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined
                                                                v-model="form.Puerpera.AlergiaMedicamentos"
                                                                label="Alergia a medicamentos:" hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined type="date"
                                                                v-model="form.Puerpera.PAP" label="Papanicolaou:"
                                                                hide-details="auto" clearable></v-text-field>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined label="Descripción Papanicolaou:"
                                                                v-model="form.Puerpera.DescripcionPAP"
                                                                hide-details="auto"  clearable/>
                                                        </v-col>
                                                    </v-row>

                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                v-model="form.Puerpera.EvolucionObstetrica"
                                                                label="Evolución obstetrica:"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Antecedentes obstetricos importamtes:"
                                                                v-model="form.Puerpera.AntecedentesObstetricosImportantes"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="12" md="12">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Antecedentes patológicos:"
                                                                v-model="form.Puerpera.AntecedentesPatologicos"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>

                                                    </v-row>
                                                </v-row>

                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE NO GESTANTE'">
                                                <v-row dense>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Fecha Última Menstruación:"
                                                                v-model="form.NoGestante.FechaUltimaMenstruacion"
                                                                hide-details="auto" type="date" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Gesta:"
                                                                v-model="form.NoGestante.G" hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Paridad:"
                                                                v-model="form.NoGestante.Paridad" placeholder="000/000"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Cesarea:"
                                                                v-model="form.NoGestante.NroCesareas"
                                                                placeholder="000/000" hide-details="auto"  clearable/>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Menarquia:"
                                                                v-model="form.NoGestante.Menarquia"
                                                                placeholder="000/000" hide-details="auto"  clearable/>
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Régimen Catamenial:"
                                                                v-model="form.NoGestante.RC" hide-details="auto" clearable />
                                                        </v-col>


                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="Dispareunia:"
                                                                v-model="form.NoGestante.Dispareunia"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="Dismenorrea:"
                                                                v-model="form.NoGestante.Dismenorrea"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="4">
                                                            <v-text-field dense outlined label="Alergia a medicamentos:"
                                                                v-model="form.NoGestante.AlergiaMedicamentos"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined type="date"
                                                                v-model="form.NoGestante.PAP" label="Papanicolaou:"
                                                                hide-details="auto" clearable></v-text-field>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined label="Descripción Papanicolaou:"
                                                                v-model="form.NoGestante.DescripcionPAP"
                                                                hide-details="auto" clearable />
                                                        </v-col>
                                                    </v-row>

                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Evolucón obstetrica:"
                                                                v-model="form.NoGestante.EvolucionObstetrica"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Antecedentes obstetricos importantes:"
                                                                v-model="form.NoGestante.AntecedentesObstetricosImportantes"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="12" md="12">
                                                            <v-textarea dense outlined rows="3"
                                                                label="Antecedentes patológicos:"
                                                                v-model="form.NoGestante.AntecedentesPatologicos"
                                                                hide-details="auto" clearable></v-textarea>
                                                        </v-col>

                                                    </v-row>

                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <div class="d-flex justify-end">
                                            <v-btn class="flash" color="primary" @click="onSave()">Guardar</v-btn>
                                        </div>
                                    </v-tabs-items>
                                </v-card-text>
                            </v-row>
                        </v-col>
                    </v-row>
                    <v-row>
                    </v-row>
                </v-card-text>

            </v-card>
        </v-col>
    </v-row>
</template>

<script>
import CalcGestacional from '../../../../../../ConsultaExterna/Resources/assets/js/components/Consulta/CalcGestacional.vue'
export default {
    components: {
        CalcGestacional,
    },
    props: {
        IdNota: { type: Number },
        anamnesisData: {
            type: Object,
            default: () => ({})
        }
    },


    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            //  title: 'APERTURA - NOTA DE OBSTETRICIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            disabled: false,
            readonly: false,
            //  tabdos: null,
            // tabtres: null,
            tab: null, // Inicia en la primera pestaña
            selectedTab: null,
            apiResource: `/obstetricia/notas-enfermeria`,
            form: {
                condicionMaterna: '',

                //IdNota: '',
                IdNota: this.IdNota || '',
                Gestante: {
                    FechaUltimaMenstruacion: '',
                    EdadGestacionalSemanas: '',
                    EdadGestacionalDias: '',
                    FechaProbableParto: '',
                    NroPartos: '',
                    NroCesareas: '',
                    NroAPN: '',
                    Establecimiento: '',
                    MotivoIngreso: '',
                    AntecedentesObstetricosImportantes: '',
                    AlergiaMedicamentos: '',
                    AntecedentesPatologicos: '',
                    G: '',
                    Paridad: '',
                },
                Puerpera: {
                    FUP: '',
                    G: '',
                    Paridad: '',
                    Cesarea: '',
                    Menarquia: '',
                    RC: '',
                    Dispareunia: '',
                    Dismenorrea: '',
                    NroCesareas: '',
                    DescripcionPAP: '',
                    FechaUltimaParto: '',
                    AlergiaMedicamentos: '',
                    PAP: '',
                    EvolucionObstetrica: '',
                    AntecedentesObstetricosImportantes: '',
                    AntecedentesPatologicos: '',
                },
                NoGestante: {
                    FechaUltimaMenstruacion: '',
                    G: '',
                    Paridad: '',
                    Cesarea: '',
                    NroCesareas: '',
                    DescripcionPAP: '',
                    Menarquia: '',
                    RC: '',
                    Dispareunia: '',
                    Dismenorrea: '',
                    AlergiaMedicamentos: '',
                    PAP: '',
                    EvolucionObstetrica: '',
                    AntecedentesObstetricosImportantes: '',
                    AntecedentesPatologicos: '',
                }

            }



        }
    },
    methods: {
        saveCalcGestacional(values) {
            this.form.Gestante.EdadGestacionalSemanas = values.edadGestacionalSemanas
            this.form.Gestante.EdadGestacionalDias = values.edadGestacionalDias
            this.form.Gestante.FechaProbableParto = values.fechaProbableParto
            this.form.Gestante.FechaUltimaMenstruacion = values.fum
        },

        // async onSave() {


        //     let data = this.form
        //     axios.post(`/obstetricia/saveanamnesis`, data)
        //         .then(response => {
        //             console.log('responseresponseresponse===>', response);

        //             this.close()
        //         })
        //         .catch(error => {
        //             console.error('Error al eliminar detalle:', error);
        //         });

        // },
        async onSave() {
            let data = this.form;
            console.log('📦 Data que se enviará al backend:', data);
            try {
                const response = await axios.post('/obstetricia/saveanamnesis', data);

                // Suponiendo que el backend retorna response.data.idnota
                const idnota = response.data.idnota;

                // Emitir al padre con el nuevo ID
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                        IdNota: idnota // importante: actualizar el ID
                    }
                });

                this.$toast('success', 'Datos guardados correctamente.');
                this.close();

            } catch (error) {
                this.$toast.error('Hubo un error al guardar los datos.');
                console.error(error);
            }
        },


        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

    },
    mounted() {
        this.form.IdNota = this.IdNota || '';
    },

    // watch: {
    //     selectedTab(newVal) {
    //         if (newVal === 'GESTANTE') {
    //             this.tab = 0;
    //         } else if (newVal === 'PACIENTE PUERPERA Y/O POST OPERADA') {
    //             this.tab = 1;
    //         } else if (newVal === 'PACIENTE NO GESTANTE') {
    //             this.tab = 2;
    //         }
    //         this.form.condicionMaterna = this.tab;

    //     }
    // }
    watch: {
        selectedTab(newVal) {
            if (newVal === 'GESTANTE') {
                this.tab = 0;
            } else if (newVal === 'PACIENTE PUERPERA Y/O POST OPERADA') {
                this.tab = 1;
            } else if (newVal === 'PACIENTE NO GESTANTE') {
                this.tab = 2;
            }
            this.form.condicionMaterna = this.tab;
        },

        anamnesisData: {
            immediate: true,
            handler(newVal) {
                if (!newVal) return;

                const tipo = newVal.CondicionMaterna;
                this.form.condicionMaterna = tipo;

                if (tipo === '0') {
                    this.form.Gestante = { ...this.form.Gestante, ...newVal };
                } else if (tipo === '1') {
                    this.form.Puerpera = { ...this.form.Puerpera, ...newVal };
                } else if (tipo === '2') {
                    this.form.NoGestante = { ...this.form.NoGestante, ...newVal };
                }
            }
        }
    }

}
</script>

<style></style>