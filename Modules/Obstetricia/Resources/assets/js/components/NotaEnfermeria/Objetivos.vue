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
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Estado General y Sensorio:"
                                                            v-model="form.Gestante.EstadoGeneral" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Piel y Mucosas:"
                                                            v-model="form.Gestante.PielMucosas" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Mamas:"
                                                            v-model="form.Gestante.Mamas" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal"
                                                            icon="mdi-human-pregnant" class="mt-2">
                                                            ABDOMEN
                                                        </v-alert>
                                                    </v-col>

                                                    <!-- Abdomen -->

                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Abdomen:"
                                                            v-model="form.Gestante.Abdomen" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="6" md="4">
                                                        <v-text-field dense outlined label="A.U"
                                                            v-model="form.Gestante.AlturaUterina" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="4">
                                                        <v-autocomplete dense outlined :items="meta.gradosEncajamiento"
                                                            label="Grado de encajamiento"
                                                            v-model="form.Gestante.IdGradoEncajamiento"
                                                            hide-details="auto" :readonly="readonly"
                                                            @change="calculatePF" />
                                                    </v-col>
                                                    <v-col cols="12" sm="4">
                                                        <v-text-field label="Peso Fetal (Estimado)"
                                                            v-model="form.Gestante.PFText" readonly outlined dense />
                                                    </v-col>

                                                    <v-col cols="6" md="4">
                                                        <v-text-field dense outlined label="S.P.P:"
                                                            v-model="form.Gestante.SPP" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <v-col cols="6" md="4">
                                                        <v-text-field dense outlined label="F.C.F:"
                                                            v-model="form.Gestante.FCF" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <v-col cols="6" md="4">
                                                        <v-text-field dense outlined label="M.F:"
                                                            v-model="form.Gestante.MF" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <!-- Tono Uterino -->

                                                    <v-col cols="12" md="6">
                                                        <v-text-field dense outlined label="Tono Uterino:"
                                                            v-model="form.Gestante.TonoUterino" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <v-col cols="12" md="6">
                                                        <v-text-field dense outlined label="D.U:"
                                                            v-model="form.Gestante.DU" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>


                                                    <!-- Genitales Externos -->

                                                    <v-col cols="12">
                                                        <v-text-field dense outlined label="Genitales Externos:"
                                                            v-model="form.Gestante.GenitalesExternos"
                                                            hide-details="auto" suffix=""></v-text-field>
                                                    </v-col>
                                                    <!-- Vagina -->

                                                    <v-col cols="12">
                                                        <v-text-field dense outlined label="Vagina:"
                                                            v-model="form.Gestante.Vagina" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <!-- CERVIX:  -->
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal"
                                                            icon="mdi-gender-female" class="mt-2">
                                                            CERVIX
                                                        </v-alert>
                                                    </v-col>
                                                    <v-col cols="12">
                                                        <v-text-field dense outlined label="Cervix:"
                                                            v-model="form.Gestante.Cervix" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Tamaño:"
                                                            v-model="form.Gestante.Tamaño" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Posición:"
                                                            v-model="form.Gestante.Posicion" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Orificios:"
                                                            v-model="form.Gestante.Orificios" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Consistencia:"
                                                            v-model="form.Gestante.Consistencia" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <v-col cols="12" md="2">
                                                        <v-text-field dense outlined label="Dilatación:"
                                                            v-model="form.Gestante.Dilatacion" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field dense outlined label="Borramiento:"
                                                            v-model="form.Gestante.Borramiento" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field dense outlined label="Altura de P.:"
                                                            v-model="form.Gestante.AlturaP" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Membranas O.:"
                                                            v-model="form.Gestante.MembranasO" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Variedad P." outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Variedad P.:"
                                                            v-model="form.Gestante.VariedadP" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>


                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Pérdida de T. M.:"
                                                            v-model="form.Gestante.PerdidaTM" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Pérdidad de S. V.:"
                                                            v-model="form.Gestante.PerdidaSV" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>

                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Prolapso C. U.:"
                                                            v-model="form.Gestante.ProlapsoCU" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal" icon="mdi-water"
                                                            class="mt-2">
                                                            LIQUIDO AMNIOTICO
                                                        </v-alert>
                                                    </v-col>

                                                    <v-col cols="12" sm="4">
                                                        <v-autocomplete dense outlined :items="meta.liquido"
                                                            label="Liquido" v-model="form.Gestante.IdLiquido"
                                                            hide-details="auto" :readonly="readonly"></v-autocomplete>
                                                    </v-col>

                                                    <v-col cols="12" md="4">
                                                        <v-text-field dense outlined label="Color:"
                                                            v-model="form.Gestante.Color" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <!-- <v-col cols="12" md="4">
                                                        <v-select :items="['Con mal olor', 'Sin mal olor']" label="Olor"
                                                            outlined dense hide-details v-model="selectedTab" />
                                                    </v-col> -->
                                                    <v-col cols="12" sm="4">
                                                        <v-autocomplete dense outlined :items="meta.olor" label="Olor"
                                                            v-model="form.Gestante.IdOlor" hide-details="auto"
                                                            :readonly="readonly"></v-autocomplete>
                                                    </v-col>
                                                    <!-- Extremidades -->
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal" icon="mdi-arm-flex"
                                                            class="mt-2">
                                                            EXTREMIDADES
                                                        </v-alert>
                                                    </v-col>

                                                    <!-- <v-col cols="12" md="6">
                                                        <v-select :items="['Sin Edema', 'Con Edema']"
                                                            label="Extremidades" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col> -->
                                                    <v-col cols="12" md="6">
                                                        <v-autocomplete dense outlined :items="meta.extremidades"
                                                            label="Extremidades" v-model="form.Gestante.IdExtremidades"
                                                            hide-details="auto" :readonly="readonly"></v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" md="6"
                                                        v-if="form.Gestante.IdExtremidades === 'Con Edema'">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="form.Gestante.Edema"
                                                            :readonly="readonly" />
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Estado General y Sensorio:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Piel y Mucosas:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Mamas:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Útero:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Herida Operatoria:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Genitales Externos:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Extremidades -->

                                                    <v-col cols="12" md="6">
                                                        <v-select :items="['Sin Edema', 'Con Edema']"
                                                            label="Extremidades" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="extremidades === 'Con Edema'">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="descripcionEdema" />
                                                    </v-col>
                                                </v-row>

                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE NO GESTANTE'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Estado General y Sensorio:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Piel y Mucosas:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Mamas:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Genitales Externos:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Vagina:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Cervix:" outlined dense hide-details />
                                                    </v-col>
                                                    <!-- Extremidades -->

                                                    <v-col cols="12" md="6">
                                                        <v-select :items="['Sin Edema', 'Con Edema']"
                                                            label="Extremidades" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="extremidades === 'Con Edema'">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="descripcionEdema" />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Observaciones:" outlined dense
                                                            hide-details />
                                                    </v-col>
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
export default {
    props: {

        IdNota: { type: Number },
    },
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'APERTURA - NOTA DE OBSTETRICIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            tab: null, // Inicia en la primera pestaña
            selectedTab: null,
            extremidades: null,
            descripcionEdema: '',
            apiResource: `/obstetricia/notas-enfermeria`,
            f1: { spp: '', fcf: '' },
            f2: { spp: '', fcf: '' },
            f3: { spp: '', fcf: '' },

            form: new Form({
                IdNota: this.IdNota || '',
                condicionMaterna: '',
                IdObjetivo: null,
                Gestante: {
                    EstadoGeneral: '',
                    PielMucosas: '',
                    Mamas: '',
                    Abdomen: '',
                    AlturaUterina: '',
                    IdGradoEncajamiento: '',
                    PF: '',
                    SPP: '',
                    FCF: '',
                    MF: '',
                    TonoUterino: '',
                    DU: '',
                    GenitalesExternos: '',
                    Vagina: '',
                    Cervix: '',
                    Tamaño: '',
                    Posicion: '',
                    Orificios: '',
                    Consistencia: '',
                    Dilatacion: '',
                    Borramiento: '',
                    AlturaP: '',
                    MembranasO: '',
                    VariedadP: '',
                    PerdidaTM: '',
                    PerdidaSV: '',
                    ProlapsoCU: '',
                    IdLiquido: '',
                    Color: '',
                    IdOlor: '',
                    IdExtremidades: '',
                },






            }),
            meta: {

                gradosEncajamiento: [],
                liquido: [],
                olor: [],
                extremidades: [],
            },


        }
    },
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

        }
    },
    mounted() {
        this.getMeta();
        this.form.IdNota = this.IdNota || '';
    },
    methods: {
        // calculatePF() {
        //     const alturauterina = parseFloat(this.form.Gestante.AlturaUterina);
        //     const encajamientoId = parseInt(this.form.Gestante.IdGradoEncajamiento); // 1 o 2

        //     if (!isNaN(alturauterina) && !isNaN(encajamientoId)) {
        //         // Definir el valor de N según el encajamiento
        //         const N = encajamientoId === 1 ? 11 : 12;

        //         // Calcular PF base
        //         const PF = (alturauterina - N) * 155;

        //         // Mostrar el resultado como rango PF ± 100g
        //         this.form.Gestante.PF = `${(PF - 100).toFixed(0)}g - ${(PF + 100).toFixed(0)}g`;
        //     } else {
        //         this.form.Gestante.PF = null;
        //     }
        // },
        calculatePF() {
            const alturauterina = parseFloat(this.form.Gestante.AlturaUterina);
            const encajamientoId = parseInt(this.form.Gestante.IdGradoEncajamiento); // 1 o 2

            if (!isNaN(alturauterina) && !isNaN(encajamientoId)) {
                // Definir el valor de N según el encajamiento
                const N = encajamientoId === 1 ? 11 : 12;

                // Calcular PF base
                const PF = (alturauterina - N) * 155;

                // Guardar el valor numérico para la base de datos
                this.form.Gestante.PF = parseFloat(PF.toFixed(2));

                // Crear un campo visual solo para mostrar el rango
                this.form.Gestante.PFText = `${(PF - 100).toFixed(0)}g - ${(PF + 100).toFixed(0)}g`;
            } else {
                this.form.Gestante.PF = null;
                this.form.Gestante.PFText = '';
            }
        },

        // async onSave() {
        //     let data = this.form
        //     axios.post(`/obstetricia/saveobjetivos`, data)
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
                const response = await axios.post('/obstetricia/saveobjetivos', data);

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

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdSignoVital}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Signos Vitales Eliminados!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },


        //  async getMeta() {
        //     try {
        //         this.loadingMeta = true
        //         const params = {
        //             service: 'getMetaGradoEncajamientoForm',
        //         }
        //         const { data } = await this.form.get('/obstetricia/common', { params });
        //         this.meta = data
        //         //  this.filteredCondiciones = this.meta.CondicionLaboral
        //         this.loadedMeta = true
        //     } catch (error) {
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.loadingMeta = false
        //     }
        // }
        async getMeta() {
            try {
                this.loadingMeta = true;

                const [encajamientoRes, liquidoRes, olorRes, extremidadesRes] = await Promise.all([
                    this.form.get('/obstetricia/common', { params: { service: 'getMetaGradoEncajamientoForm' } }),
                    this.form.get('/obstetricia/common', { params: { service: 'getMetaLiquidoForm' } }),
                    this.form.get('/obstetricia/common', { params: { service: 'getMetaOlorForm' } }),
                    this.form.get('/obstetricia/common', { params: { service: 'getMetaExtremidadesForm' } }),


                ]);

                this.meta.gradosEncajamiento = encajamientoRes.data.gradosEncajamiento;
                this.meta.liquido = liquidoRes.data.liquido;
                this.meta.olor = olorRes.data.olor;
                this.meta.extremidades = extremidadesRes.data.extremidades;

                this.loadedMeta = true;
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.loadingMeta = false;
            }
        }



    }
}
</script>

<style></style>