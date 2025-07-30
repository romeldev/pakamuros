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
                                                            clearable></v-text-field>
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Piel y Mucosas:"
                                                            v-model="form.Gestante.PielMucosas" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Mamas:"
                                                            v-model="form.Gestante.Mamas" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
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
                                                            suffix="" clearable @input="calculatePF"></v-text-field>
                                                    </v-col>
                                                    <v-col cols="6" md="4">
                                                        <v-text-field dense outlined label="Altura Uterina"
                                                            v-model="form.Gestante.AlturaUterina" @input="calculatePF"
                                                            hide-details="auto" type="number" clearable suffix="cm" />
                                                    </v-col>
                                                    <v-col cols="12" sm="4">
                                                        <v-autocomplete dense outlined :items="meta.gradosEncajamiento"
                                                            label="Grado de encajamiento"
                                                            v-model="form.Gestante.IdGradoEncajamiento"
                                                            hide-details="auto" :readonly="readonly"
                                                            :disabled="disableEncajamiento" @change="calculatePF"
                                                            clearable />
                                                    </v-col>
                                                    <v-col cols="12" sm="4">
                                                        <v-text-field label="Peso Fetal (Estimado)"
                                                            v-model="form.Gestante.PFText" readonly outlined dense />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Movimientos Fetales:"
                                                            v-model="form.Gestante.MF" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
                                                    </v-col>
                                                    <!-- Selección de cantidad de fetos -->
                                                    <v-col cols="12" md="12">
                                                        <v-select label="Cantidad de Fetos"
                                                            :items="[1, 2, 3, 4, 5, 6, 7]" v-model="cantidadFetos" dense
                                                            outlined hide-details="auto"></v-select>
                                                    </v-col>
                                                    <v-col cols="12">
                                                        <table width="100%" border="1">
                                                            <thead>
                                                                <tr class="text-center">
                                                                    <th>Feto</th>
                                                                    <th>SPP</th>
                                                                    <th>FCF</th>
                                                                    <th>Acciones</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>

                                                                <tr v-for="(feto, index) in form.Gestante.Fetos"
                                                                    :key="index">
                                                                    <td class="text-center">F{{ index + 1 }}</td>
                                                                    <td>
                                                                        <v-text-field dense outlined hide-details
                                                                            v-model="feto.Spp" />
                                                                    </td>
                                                                    <td>
                                                                        <v-text-field dense outlined hide-details
                                                                            v-model="feto.Fcf" />
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <v-btn icon x-small color="red"
                                                                            @click="eliminarFeto(index)">
                                                                            <v-icon>mdi-delete</v-icon>
                                                                        </v-btn>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </v-col>
                                                    <!-- Tono Uterino -->

                                                    <v-col cols="12" md="6">
                                                        <v-text-field dense outlined label="Tono Uterino:"
                                                            v-model="form.Gestante.TonoUterino" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col>

                                                    <v-col cols="12" md="6">
                                                        <v-text-field dense outlined label="Dinámica Uterina:"
                                                            v-model="form.Gestante.DU" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
                                                    </v-col>


                                                    <!-- Genitales Externos -->

                                                    <v-col cols="12">
                                                        <v-text-field dense outlined label="Genitales Externos:"
                                                            v-model="form.Gestante.GenitalesExternos"
                                                            hide-details="auto" suffix="" clearable></v-text-field>
                                                    </v-col>
                                                    <!-- Vagina -->

                                                    <v-col cols="12">
                                                        <v-text-field dense outlined label="Vagina:"
                                                            v-model="form.Gestante.Vagina" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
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
                                                            v-model="form.Gestante.Cervix" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Tamaño:"
                                                            v-model="form.Gestante.Tamaño" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <!-- <v-text-field dense outlined label="Posición:"
                                                            :items="meta.posiciones" v-model="form.Gestante.Posicion"
                                                            hide-details="auto" suffix="" clearable></v-text-field> -->
                                                        <v-select dense outlined :items="meta.posiciones"
                                                            label="Posición" v-model="form.Gestante.IdPosicion"
                                                            hide-details="auto" :error="form.errors.has('IdPosicion')"
                                                            :error-messages="form.errors.get('IdPosicion')"></v-select>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-select dense outlined :items="meta.orificios"
                                                            label="Orificios" v-model="form.Gestante.IdOrificios"
                                                            hide-details="auto" :error="form.errors.has('IdOrificios')"
                                                            :error-messages="form.errors.get('IdOrificios')"></v-select>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-select dense outlined :items="meta.consistencias"
                                                            label="Consistencia" v-model="form.Gestante.IdConsistencia"
                                                            hide-details="auto"
                                                            :error="form.errors.has('IdConsistencia')"
                                                            :error-messages="form.errors.get('IdConsistencia')"></v-select>
                                                    </v-col>

                                                    <!-- <v-col cols="12" md="2">
                                                        <v-text-field dense outlined label="Dilatación:"
                                                            v-model="form.Gestante.Dilatacion" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col> -->
                                                    <v-col cols="12" md="2">
                                                        <v-select dense outlined label="Dilatación:"
                                                            v-model="form.Gestante.Dilatacion"
                                                            :items="['1', '2', '3', '4', '5', '6', '7', '8', '9', '10']"
                                                            hide-details="auto" suffix="cm" clearable></v-select>
                                                    </v-col>

                                                    <v-col cols="12" md="2">
                                                        <v-text-field dense outlined label="Borramiento:"
                                                            v-model="form.Gestante.Borramiento" hide-details="auto"
                                                            suffix="%" clearable></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field dense outlined label="Altura de P.:"
                                                            v-model="form.Gestante.AlturaP" hide-details="auto"
                                                            suffix=""></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-select dense outlined :items="meta.membranas"
                                                            label="Membranas Ovulares"
                                                            v-model="form.Gestante.IdMembrana" hide-details="auto"
                                                            :error="form.errors.has('IdMembrana')"
                                                            :error-messages="form.errors.get('IdMembrana')"></v-select>
                                                    </v-col>
                                                    <!-- <v-col cols="12" md="3">
                                                        <v-text-field label="Variedad P." outlined dense hide-details />
                                                    </v-col> -->
                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Variedad de Presentación.:"
                                                            v-model="form.Gestante.VariedadP" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col>


                                                    <v-col cols="12" md="3">
                                                        <!-- <v-text-field dense outlined label="Pérdida de Tapón Mucoso.:"
                                                            v-model="form.Gestante.PerdidaTM" hide-details="auto"
                                                             :items="['Si', 'No']"
                                                            suffix="" clearable></v-text-field> -->
                                                        <v-select dense outlined label="Pérdida de Tapón Mucoso.:"
                                                            v-model="form.Gestante.PerdidaTM" hide-details="auto"
                                                            :items="['Si', 'No']"></v-select>
                                                    </v-col>

                                                    <v-col cols="12" md="3">
                                                        <!-- <v-text-field dense outlined
                                                            label="Pérdida de Sangrado Vaginal:"
                                                            v-model="form.Gestante.PerdidaSV" hide-details="auto"
                                                            :items="['Si', 'No']" suffix="" clearable></v-text-field> -->
                                                        <v-select dense outlined label="Pérdida de Sangrado Vaginal:"
                                                            v-model="form.Gestante.PerdidaSV" hide-details="auto"
                                                            :items="['Si', 'No']"></v-select>
                                                    </v-col>

                                                    <v-col cols="12" md="3">
                                                        <v-text-field dense outlined label="Prolapso Cordón Umbilical.:"
                                                            v-model="form.Gestante.ProlapsoCU" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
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
                                                            hide-details="auto" :readonly="readonly"
                                                            clearable></v-autocomplete>
                                                    </v-col>

                                                    <v-col cols="12" md="4">
                                                        <v-text-field dense outlined label="Color:"
                                                            v-model="form.Gestante.Color" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
                                                    </v-col>
                                                    <!-- <v-col cols="12" md="4">
                                                        <v-select :items="['Con mal olor', 'Sin mal olor']" label="Olor"
                                                            outlined dense hide-details v-model="selectedTab" />
                                                    </v-col> -->
                                                    <v-col cols="12" sm="4">
                                                        <v-autocomplete dense outlined :items="meta.olor" label="Olor"
                                                            v-model="form.Gestante.IdOlor" hide-details="auto"
                                                            :readonly="readonly" clearable></v-autocomplete>
                                                    </v-col>
                                                    <!-- Extremidades -->
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal" icon="mdi-arm-flex"
                                                            class="mt-2">
                                                            EXTREMIDADES
                                                        </v-alert>
                                                    </v-col>
                                                    <v-col cols="12" md="6">
                                                        <v-autocomplete dense outlined :items="meta.extremidades"
                                                            label="Extremidades" v-model="form.Gestante.IdExtremidades"
                                                            hide-details="auto" :readonly="readonly"
                                                            clearable></v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="form.Gestante.IdExtremidades === 2">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="form.Gestante.Edema"
                                                            :readonly="readonly" clearable />
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->

                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Estado General y Sensorio:"
                                                            v-model="form.Puerpera.EstadoGeneral" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Piel y Mucosas:"
                                                            v-model="form.Puerpera.PielMucosas" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Mamas:"
                                                            v-model="form.Puerpera.Mamas" hide-details="auto" suffix=""
                                                            clearable></v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen:" v-model="form.Puerpera.Abdomen"
                                                            outlined dense hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Útero:" v-model="form.Puerpera.Utero"
                                                            outlined dense hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Herida Operatoria:"
                                                            v-model="form.Puerpera.HeridaOperatoria" outlined dense
                                                            hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Genitales Externos:"
                                                            v-model="form.Puerpera.GenitalesExternos" outlined dense
                                                            hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="6">
                                                        <v-autocomplete dense outlined :items="meta.extremidades"
                                                            label="Extremidades" v-model="form.Puerpera.IdExtremidades"
                                                            hide-details="auto" :readonly="readonly"
                                                            clearable></v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="form.Puerpera.IdExtremidades === 2">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="form.Puerpera.Edema"
                                                            :readonly="readonly" clearable />
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE NO GESTANTE'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field dense outlined label="Estado General y Sensorio:"
                                                            v-model="form.NoGestante.EstadoGeneral" hide-details="auto"
                                                            suffix="" clearable></v-text-field>
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Piel y Mucosas:"
                                                            v-model="form.NoGestante.PielMucosas" outlined dense
                                                            hide-details clearable />
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Mamas:" v-model="form.NoGestante.Mamas"
                                                            outlined dense hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen:" v-model="form.NoGestante.Abdomen"
                                                            outlined dense hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Genitales Externos:"
                                                            v-model="form.NoGestante.GenitalesExternos" outlined dense
                                                            hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Vagina:" v-model="form.NoGestante.Vagina"
                                                            outlined dense hide-details clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Cervix:" v-model="form.NoGestante.Cervix"
                                                            outlined dense hide-details clearable />
                                                    </v-col>
                                                    <!-- Extremidades -->

                                                    <v-col cols="12" md="6">
                                                        <v-autocomplete dense outlined :items="meta.extremidades"
                                                            label="Extremidades"
                                                            v-model="form.NoGestante.IdExtremidades" hide-details="auto"
                                                            :readonly="readonly" clearable></v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="form.NoGestante.IdExtremidades === 2">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="form.NoGestante.Edema"
                                                            :readonly="readonly" clearable />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Observaciones:"
                                                            v-model="form.NoGestante.Observaciones" outlined dense
                                                            hide-details clearable />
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
        objetivosData: {
            type: Object,
            default: () => ({})
        }
    },
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'APERTURA - NOTA DE OBSTETRICIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            readonly: false,
            tab: null, // Inicia en la primera pestaña
            selectedTab: null,
            extremidades: null,
            descripcionEdema: '',
            cantidadFetos: 1, // valor por defecto
            disableEncajamiento: false,
            apiResource: `/obstetricia/notas-enfermeria`,
            form: new Form({
                IdNota: this.IdNota || '',
                condicionMaterna: '',
                // IdObjetivo: null,
                Gestante: {
                    Fetos: [
                        { Spp: null, Fcf: null }, // Feto 1
                        // { Spp: null, Fcf: null }, // Feto 2 (solo se usa si cantidadFetos === 2)
                    ],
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
                    Edema: '',
                    IdPosicion: '',
                    IdOrificios: '',
                    IdConsistencia: '',
                    IdMembrana: '',
                    PFText: '',
                },

                Puerpera: {

                    EstadoGeneral: '',
                    PielMucosas: '',
                    Mamas: '',
                    Abdomen: '',
                    Utero: '',
                    HeridaOperatoria: '',
                    GenitalesExternos: '',
                    IdExtremidades: '',
                    Edema: '',
                },
                NoGestante: {
                    EstadoGeneral: '',
                    PielMucosas: '',
                    Mamas: '',
                    Abdomen: '',
                    GenitalesExternos: '',
                    Vagina: '',
                    Cervix: '',
                    IdExtremidades: '',
                    Edema: '',
                    Observaciones: '',
                }
            }),
            meta: {

                gradosEncajamiento: [],
                liquido: [],
                olor: [],
                extremidades: [],
                posiciones: [],
                orificios: [],
                consistencias: [],
                membranas: [],
            },


        }
    },

    watch: {
        // Cambia la pestaña visible según la selección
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
        // Sincroniza la cantidad de fetos con el número seleccionado
        cantidadFetos(newVal) {
            this.form.Gestante.Fetos = Array.from({ length: newVal }, (_, index) => {
                return this.form.Gestante.Fetos?.[index] || {
                    Spp: '',
                    Fcf: ''
                };
            });
        },
        // Carga los datos de objetivos según la condición materna
        objetivosData: {
            immediate: true,
            handler(newVal) {
                if (!newVal) return;

                const tipo = Number(newVal.CondicionMaterna);
                this.form.condicionMaterna = tipo;

                // 👇 Esto actualiza el select visualmente
                this.selectedTab = ['GESTANTE', 'PACIENTE PUERPERA Y/O POST OPERADA', 'PACIENTE NO GESTANTE'][tipo];

                if (tipo === 0 && newVal) {
                    this.form.Gestante = { ...this.form.Gestante, ...newVal };
                    this.calculatePF();
                } else if (tipo === 1 && newVal) {
                    this.form.Puerpera = { ...this.form.Puerpera, ...newVal };
                } else if (tipo === 2 && newVal) {
                    this.form.NoGestante = { ...this.form.NoGestante, ...newVal };
                }
            }
        },
        IdNota: {
            immediate: true,
            handler(newVal) {
                console.log('🛰️ IdNota cambió en hijo:', newVal);
                this.form.IdNota = newVal || '';
            }
        }
    },


    mounted() {
        //  this.getMeta();
        console.log('meta', this.getMeta());
        console.log('🚀 IdNota recibida del padre:', this.IdNota);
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

        //         // Guardar el valor numérico para la base de datos
        //         this.form.Gestante.PF = parseFloat(PF.toFixed(2));

        //         // Crear un campo visual solo para mostrar el rango
        //         this.form.Gestante.PFText = `${(PF - 100).toFixed(0)}g - ${(PF + 100).toFixed(0)}g`;
        //     } else {
        //         this.form.Gestante.PF = null;
        //         this.form.Gestante.PFText = '';
        //     }
        // },
        // calculatePF() {
        //     const alturauterina = parseFloat(this.form.Gestante.AlturaUterina);
        //     const encajamientoId = parseInt(this.form.Gestante.IdGradoEncajamiento);

        //     // Si no hay altura uterina válida, reinicia y deshabilita el encajamiento
        //     if (isNaN(alturauterina)) {
        //         this.form.Gestante.PF = null;
        //         this.form.Gestante.PFText = '';
        //         this.disableEncajamiento = true;
        //         return;
        //     }

        //     // Si altura < 28, no calcular y deshabilitar encajamiento
        //     if (alturauterina < 28) {
        //         this.disableEncajamiento = true;
        //         this.form.Gestante.PF = null;
        //       //   this.form.Gestante.IdGradoEncajamiento = null;
        //         this.form.Gestante.PFText = '';
        //         return;
        //     }

        //     // Si está entre 28 y 40, calcular y habilitar encajamiento
        //     if (alturauterina >= 28 && alturauterina <= 40 && !isNaN(encajamientoId)) {
        //         const N = encajamientoId === 1 ? 11 : 12;
        //         const PF = (alturauterina - N) * 155;

        //         this.form.Gestante.PF = parseFloat(PF.toFixed(2));
        //         this.form.Gestante.PFText = `${(PF - 100).toFixed(0)}g - ${(PF + 100).toFixed(0)}g`;
        //         this.disableEncajamiento = false;
        //     } else {
        //         // Si está fuera del rango pero no menor a 28, no calcular PF
        //         this.form.Gestante.PF = null;
        //         this.form.Gestante.PFText = '';
        //         this.disableEncajamiento = true;
        //     }
        // },
        calculatePF() {
            const alturauterina = parseFloat(this.form.Gestante.AlturaUterina);
            // Si es menor a 28, se desactiva el encajamiento y se limpia
            if (!isNaN(alturauterina) && alturauterina < 28) {
                this.disableEncajamiento = true;
                this.form.Gestante.IdGradoEncajamiento = null;
                this.form.Gestante.PF = null;
                this.form.Gestante.PFText = '';
                return;
            }
            // Activar el encajamiento si la altura es válida
            if (!isNaN(alturauterina)) {
                this.disableEncajamiento = false;
            }
            const encajamientoId = parseInt(this.form.Gestante.IdGradoEncajamiento);
            if (!isNaN(encajamientoId)) {
                const N = encajamientoId === 1 ? 11 : 12;
                const PF = (alturauterina - N) * 155;
                this.form.Gestante.PF = parseFloat(PF.toFixed(2));
                this.form.Gestante.PFText = `${(PF - 100).toFixed(0)}g - ${(PF + 100).toFixed(0)}g`;
            } else {
                this.form.Gestante.PF = null;
                this.form.Gestante.PFText = '';
            }
        },




        async onSave() {
            let data = this.form;
            console.log('Datos que se enviarán al backend:', data);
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
                // this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los datos.');
                console.error(error);
            }
        },
        eliminarFeto(index) {
            this.form.Gestante.Fetos.splice(index, 1);
        },




        close() {
            this.form.clear()
            // this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },


        // async getMeta() {
        //     try {
        //         this.loadingMeta = true;


        //         const [encajamientoRes, liquidoRes, olorRes, extremidadesRes] = await Promise.all([
        //             this.form.get('/obstetricia/common', { params: { service: 'getMetaGradoEncajamientoForm' } }),
        //             this.form.get('/obstetricia/common', { params: { service: 'getMetaLiquidoForm' } }),
        //             this.form.get('/obstetricia/common', { params: { service: 'getMetaOlorForm' } }),
        //             this.form.get('/obstetricia/common', { params: { service: 'getMetaExtremidadesForm' } }),


        //         ]);

        //         this.meta.gradosEncajamiento = encajamientoRes.data.gradosEncajamiento;
        //         this.meta.liquido = liquidoRes.data.liquido;
        //         this.meta.olor = olorRes.data.olor;
        //         this.meta.extremidades = extremidadesRes.data.extremidades;

        //         this.loadedMeta = true;
        //     } catch (error) {
        //         this.$toast('error', error.message);
        //     } finally {
        //         this.loadingMeta = false;
        //     }
        // }
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaObstetricosForm' }
                const { data } = await this.form.get('/obstetricia/common', { params })
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style></style>