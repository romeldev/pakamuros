<template>
    <v-dialog v-model="dialog" width="1000" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-chip
                    v-if="paciente.EsPediatricoEscala || paciente.EsAdultoEscala"
                    class="ma-2"
                    small
                    color="cyan"
                    text-color="white"
                    >
                    {{ paciente.EsPediatricoEscala ? 'Paciente Pediátrico' : 'Paciente Adulto' }}
                </v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="12" md="12"><!--v-if="isCreate" -->
                        <v-autocomplete  dense outlined
                            :items="meta.escalasList"
                            label="Tipo de Escala"
                            v-model="form.IdEscala"
                            hide-details="auto"
                            :error="form.errors.has('IdEscala')"
                            :error-messages="form.errors.get('IdEscala')"
                            :loading="form.busy"
                            :clearable="action =='create'"
                            :readonly="action !='create'"
                        ></v-autocomplete>
                                <!-- @change="onPuntoCargaChange" -->
                    </v-col>
                    <template v-if="paciente.EsAdultoEscala">
                        <v-col cols="12" class="mb-n4">
                            <v-card-subtitle class="text-center" hide-details="auto">
                                <strong>ESCALA DE J. H. DOWNTON</strong>
                            </v-card-subtitle>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table dense
                                    :items="form.DetallesCaidas"
                                    :headers="headersDownton"
                                    disable-sort
                                    disable-pagination
                                    hide-default-footer
                                    class="elevation-2 rounded"
                                >
                                <template v-slot:[`item.caidasPreviasDownton`]="{ item }" >
                                    <select
                                        v-model="item.caidasPreviasDownton"
                                        @change="updatePuntajeTotalDownton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="1">SI</option>
                                        <option value="0">NO</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.usoMedicamentosDownton`]="{ item }" >
                                    <select
                                        v-model="item.usoMedicamentosDownton"
                                        @change="updatePuntajeTotalDownton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="0">Ninguno</option>
                                        <option value="1">Tranquilizantes/Sedantes</option>
                                        <option value="2">Diuréticos</option>
                                        <option value="3">Hipotensores</option>
                                        <option value="4">Antiparkinsorianos</option>
                                        <option value="5">Antidepresivos</option>
                                        <option value="6">Otros Medicamentos</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.deficitSensorialDownton`]="{ item }" >
                                    <select
                                        v-model="item.deficitSensorialDownton"
                                        @change="updatePuntajeTotalDownton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="0">Ninguno</option>
                                        <option value="1">Alteraciones Visuales</option>
                                        <option value="2">Alteraciones Auditivas</option>
                                        <option value="3">Extremidades (ICTUS)</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.estadoMentalDownton`]="{ item }" >
                                    <select
                                        v-model="item.estadoMentalDownton"
                                        @change="updatePuntajeTotalDownton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="0">Orientado</option>
                                        <option value="1">Confuso</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.deambulacionDownton`]="{ item }" >
                                    <select
                                        v-model="item.deambulacionDownton"
                                        @change="updatePuntajeTotalDownton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="0">Normal</option>
                                        <option value="1">Segura Con Ayuda</option>
                                        <option value="2">Insegura Con Ayuda/Sin Ayuda</option>
                                        <option value="3">No Deambula</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.puntajeTotalDownton`]="{ item }" >
                                    <span>{{ item.puntajeTotalDownton }}</span>
                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12" class="mt-2">
                            <v-text-field
                                :clearable="clearable"
                                :readonly="readonly"
                                label="Comentario en Escala J. H. Downton"
                                hide-details
                                outlined dense
                                v-model="form.DetallesCaidas[0].comentarioDownton"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" class="mb-n4">
                            <v-card-subtitle class="text-center" hide-details="auto">
                                <strong>ESCALA DE NORTON</strong>
                            </v-card-subtitle>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table dense
                                    :items="form.DetallesCaidas"
                                    :headers="headersNorton"
                                    disable-sort
                                    disable-pagination
                                    hide-default-footer
                                    class="elevation-2 rounded"
                                >
                                <template v-slot:[`item.condicionFisicaNorton`]="{ item }" >
                                    <select
                                        v-model="item.condicionFisicaNorton"
                                        @change="updatePuntajeTotalNorton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Buena</option>
                                        <option value="3">Regular</option>
                                        <option value="2">Pobre</option>
                                        <option value="1">Muy Mala</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.estadoMentalNorton`]="{ item }" >
                                    <select
                                        v-model="item.estadoMentalNorton"
                                        @change="updatePuntajeTotalNorton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Orientado</option>
                                        <option value="3">Apático</option>
                                        <option value="2">Confuso</option>
                                        <option value="1">Inconsciente</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.actividadNorton`]="{ item }" >
                                    <select
                                        v-model="item.actividadNorton"
                                        @change="updatePuntajeTotalNorton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Deambula</option>
                                        <option value="3">Deambula Con Ayuda</option>
                                        <option value="2">Cama/Silla</option>
                                        <option value="1">Encamado</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.movilidadNorton`]="{ item }" >
                                    <select
                                        v-model="item.movilidadNorton"
                                        @change="updatePuntajeTotalNorton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Total</option>
                                        <option value="3">Disminuida</option>
                                        <option value="2">Muy Limitada</option>
                                        <option value="1">Inmóvil</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.incontinenciaNorton`]="{ item }" >
                                    <select
                                        v-model="item.incontinenciaNorton"
                                        @change="updatePuntajeTotalNorton(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Control</option>
                                        <option value="3">Incontinencia Ocasional</option>
                                        <option value="2">Urinaria</option>
                                        <option value="1">Urinaria - Fecal</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.puntajeTotalNorton`]="{ item }" >
                                    <span>{{ item.puntajeTotalNorton }}</span>
                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12" class="mt-2">
                            <v-text-field
                                :clearable="clearable"
                                :readonly="readonly"
                                label="Comentario en Escala Norton"
                                hide-details
                                outlined dense
                                v-model="form.DetallesCaidas[0].comentarioNorton"
                            ></v-text-field>
                        </v-col>
                    </template>
                    <template v-if="paciente.EsPediatricoEscala">
                        <v-col cols="12" class="mb-n4">
                            <v-card-subtitle class="text-center" hide-details="auto">
                                <strong>ESCALA DE HUMPTY DUMPTY</strong>
                            </v-card-subtitle>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table dense
                                    :items="form.DetallesCaidas"
                                    :headers="headersHumpty"
                                    disable-sort
                                    disable-pagination
                                    hide-default-footer
                                    class="elevation-2 rounded"
                                >
                                <template v-slot:[`item.edadHumpty`]="{ item }" >
                                    <span>{{ paciente.edadEscalaHumptyTexto }}</span>
                                </template>
                                <template v-slot:[`item.generoHumpty`]="{ item }" >
                                    <span>{{ paciente.sexoEscala }}</span>
                                </template>
                                <template v-slot:[`item.diagnosticoHumpty`]="{ item }" >
                                    <select
                                        v-model="item.diagnosticoHumpty"
                                        @change="updatePuntajeTotalHumpty(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Problemas Neurológicos</option>
                                        <option value="3">Alteraciones de Oxigenación</option>
                                        <option value="2">Transtorno Psíquico o de Conducta</option>
                                        <option value="1">Otro Diagnósticos</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.deterioroCognitivoHumpty`]="{ item }" >
                                    <select
                                        v-model="item.deterioroCognitivoHumpty"
                                        @change="updatePuntajeTotalHumpty(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="3">No conoce sus limitaciones</option>
                                        <option value="2">Se le olvida sus limitaciones</option>
                                        <option value="1">Orientado en sus propías capacidades</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.factoresAmbientalesHumpty`]="{ item }" >
                                    <select
                                        v-model="item.factoresAmbientalesHumpty"
                                        @change="updatePuntajeTotalHumpty(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="4">Caidas de bebé o niño pequeño</option>
                                        <option value="3">Usa dispositivos de ayuda</option>
                                        <option value="2">Paciente en cama</option>
                                        <option value="1">Paciente que deambula</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.cirugiaSedacionHumpty`]="{ item }" >
                                    <select
                                        v-model="item.cirugiaSedacionHumpty"
                                        @change="updatePuntajeTotalHumpty(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="3">Dentro de 24 horas</option>
                                        <option value="2">Dentro de 48 horas</option>
                                        <option value="1">Más de 48 horas/Ninguna</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.medicacionHumpty`]="{ item }" >
                                    <select
                                        v-model="item.medicacionHumpty"
                                        @change="updatePuntajeTotalHumpty(item)"
                                        :class="{
                                            'input-cell': true,
                                        }"
                                        :disabled="readonly"
                                    >
                                        <option :value="null">Seleccione</option>
                                        <option value="3">Uso de sedantes, hipnóticos, <br>
                                            barbitúricos, fenotiazinas, antidepresivos, <br>
                                            laxantes/diuréticos, narcóticos
                                        </option>
                                        <option value="2">Uno de los medicamentos antes mencionados</option>
                                        <option value="1">Ninguno</option>
                                    </select>
                                </template>
                                <template v-slot:[`item.puntajeTotalHumpty`]="{ item }" >
                                    <span>{{ item.puntajeTotalHumpty }}</span>
                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12" class="mt-2">
                            <v-text-field
                                :clearable="clearable"
                                :readonly="readonly"
                                label="Comentario en Escala Humpty Dumpty"
                                hide-details
                                outlined dense
                                v-model="form.DetallesCaidas[0].comentarioHumpty"
                            ></v-text-field>
                        </v-col>
                        <template v-if="Number(paciente.edadEscalaHumpty) < 15">
                            <v-col cols="12" class="mb-n4">
                                <v-card-subtitle class="text-center" hide-details="auto">
                                    <strong>ESCALA DE BRADEN Q (1 mes - 14 años)</strong>
                                </v-card-subtitle>
                            </v-col>
                            <v-col cols="12">
                                <v-data-table dense
                                        :items="form.DetallesCaidas"
                                        :headers="headersBraden"
                                        disable-sort
                                        disable-pagination
                                        hide-default-footer
                                        class="elevation-2 rounded"
                                    >
                                    <template v-slot:[`item.movilidadBraden`]="{ item }" >
                                        <select
                                            v-model="item.movilidadBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Sin Limitaciones</option>
                                            <option value="3">Ligeramente Limitado</option>
                                            <option value="2">Muy Limitado</option>
                                            <option value="1">Completamente Inmóvil</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.actividadBraden`]="{ item }" >
                                        <select
                                            v-model="item.actividadBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Camina Con Frecuencia</option>
                                            <option value="3">Camina Ocasionalmente</option>
                                            <option value="2">Sentado</option>
                                            <option value="1">Encamado</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.percepcionSensorialBraden`]="{ item }" >
                                        <select
                                            v-model="item.percepcionSensorialBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Sin Limitaciones</option>
                                            <option value="3">Ligeramente Limitada</option>
                                            <option value="2">Muy Limitada</option>
                                            <option value="1">Completamente Limitada</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.humedadBraden`]="{ item }" >
                                        <select
                                            v-model="item.humedadBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Casi Nunca</option>
                                            <option value="3">Ocasionalmente Húmedo</option>
                                            <option value="2">Frecuentemente Húmedo</option>
                                            <option value="1">Constantemente Húmedo</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.friccionCizaBraden`]="{ item }" >
                                        <select
                                            v-model="item.friccionCizaBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Sin Problemas</option>
                                            <option value="3">Problema Potencial</option>
                                            <option value="2">Problemática</option>
                                            <option value="1">Probablemente Importante</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.nutricionBraden`]="{ item }" >
                                        <select
                                            v-model="item.nutricionBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Excelente</option>
                                            <option value="3">Adecuada</option>
                                            <option value="2">Inadecuada</option>
                                            <option value="1">Muy Pobre</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.perfusionBraden`]="{ item }" >
                                        <select
                                            v-model="item.perfusionBraden"
                                            @change="updatePuntajeTotalBraden(item)"
                                            :class="{
                                                'input-cell': true,
                                            }"
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Seleccione</option>
                                            <option value="4">Excelente</option>
                                            <option value="3">Adecuada</option>
                                            <option value="2">Comprometida</option>
                                            <option value="1">Extremadamente Comprometida</option>
                                        </select>
                                    </template>
                                    <template v-slot:[`item.puntajeTotalBraden`]="{ item }" >
                                        <span>{{ item.puntajeTotalBraden }}</span>
                                    </template>
                                </v-data-table>
                            </v-col>
                            <v-col cols="12" class="mt-2">
                                <v-text-field
                                    :clearable="clearable"
                                :readonly="readonly"
                                    label="Comentario en Escala Braden Q"
                                    hide-details
                                    outlined dense
                                    v-model="form.DetallesCaidas[0].comentarioBraden"
                                ></v-text-field>
                            </v-col>
                        </template>
                        <template v-else>
                            <v-col cols="12" class="mt-2 mb-n3">
                                <v-card-subtitle class="text-center" hide-details="auto">
                                    <strong>ESCALA DE BRADEN Q - Pediátricos (1 mes - 14 años)</strong>
                                </v-card-subtitle>
                            </v-col>
                            <v-col cols="12">
                                <div class="alert alert-info text-center">
                                    Esta escala NO está disponible debido a la edad del paciente.
                                </div>
                            </v-col>
                        </template>
                    </template>
                </v-row>

            </v-card-text>
            <v-card-actions>
                <label><strong>Paciente:</strong> {{ paciente.ApellidosNombres }}</label>

                <v-spacer></v-spacer>
                <v-btn
                    color="primary"
                    @click="onSubmit()"
                    v-if="action == 'create'"
                    :loading="saving"
                    :disabled="loadingForm"
                    >Crear</v-btn
                >
                <v-btn
                    color="success"
                    @click="onSubmit()"
                    v-if="action == 'edit'"
                    :loading="saving"
                    :disabled="loadingForm"
                    >Actualizar</v-btn
                >
                <v-btn
                    color="error"
                    @click="onSubmit()"
                    v-if="action == 'delete'"
                    :loading="saving"
                    :disabled="loadingForm"
                    >Eliminar</v-btn
                >
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    components: {
    },
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
    },
    data() {
        return {
            icon: 'mdi-ruler',
            title: 'Escalas',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/escalas',

            action: null,
            loadingForm: false,
            form:  new Form({
                IdEscalaCaida: null,
                IdEscala: null,
                // FechaRegistro: null,
                DetallesCaidas: [
                    {
                        nombreDownton: null,
                        caidasPreviasDownton: null,
                        usoMedicamentosDownton: null,
                        deficitSensorialDownton: null,
                        estadoMentalDownton: null,
                        deambulacionDownton: null,
                        puntajeTotalDownton: null,
                        comentarioDownton: null,

                        nombreNorton: null,
                        condicionFisicaNorton: null,
                        estadoMentalNorton: null,
                        actividadNorton: null,
                        movilidadNorton: null,
                        incontinenciaNorton: null,
                        puntajeTotalNorton: null,
                        comentarioNorton: null,

                        nombreHumpty: null,
                        edadHumpty: null,
                        generoHumpty: null,
                        diagnosticoHumpty: null,
                        deterioroCognitivoHumpty: null,
                        factoresAmbientalesHumpty: null,
                        cirugiaSedacionHumpty: null,
                        medicacionHumpty: null,
                        puntajeTotalHumpty: null,
                        comentarioHumpty: null,

                        nombreBraden: null,
                        movilidadBraden: null,
                        actividadBraden: null,
                        percepcionSensorialBraden: null,
                        humedadBraden: null,
                        friccionCizaBraden: null,
                        nutricionBraden: null,
                        perfusionBraden: null,
                        puntajeTotalBraden: null,
                        comentarioBraden: null,
                    },
                ],
                IdAtencion: this.IdAtencion || null,
                IdUsuario: null,
            }),

            // PACIENTES ADULTOS
            headersDownton: [
                { text: "Caidas Previas", value: "caidasPreviasDownton", align: 'center' },
                { text: "Uso de Medicamentos", value: "usoMedicamentosDownton", align: 'center'},
                { text: "Déficit Sensorial", value: "deficitSensorialDownton", align: 'center' },
                { text: "Estado Mental", value: "estadoMentalDownton", align: 'center' },
                { text: "Deambulación", value: "deambulacionDownton", align: 'center' },
                { text: "Puntaje Total", value: "puntajeTotalDownton", align: 'center'}
            ],
            headersNorton: [
                { text: "Condición Física", value: "condicionFisicaNorton", align: 'center' },
                { text: "Estado Mental", value: "estadoMentalNorton", align: 'center'},
                { text: "Actividad", value: "actividadNorton", align: 'center' },
                { text: "Movilidad", value: "movilidadNorton", align: 'center' },
                { text: "Incontinencia", value: "incontinenciaNorton", align: 'center' },
                { text: "Puntaje Total", value: "puntajeTotalNorton", align: 'center'}
            ],

            // PACIENTES PEDIATRICOS
            headersHumpty: [
                { text: "Edad", value: "edadHumpty", align: 'center' },
                { text: "Género", value: "generoHumpty", align: 'center'},
                { text: "Diagnóstico", value: "diagnosticoHumpty", align: 'center' },
                { text: "Deterioro Cognitivo", value: "deterioroCognitivoHumpty", align: 'center'},
                { text: "Factores Ambientales", value: "factoresAmbientalesHumpty", align: 'center' },
                { text: "Cirugía o Sedación Anestésica", value: "cirugiaSedacionHumpty", align: 'center', width: '180px' },
                { text: "Medicación", value: "medicacionHumpty", align: 'center', width: '120px' },
                { text: "Puntaje Total", value: "puntajeTotalHumpty", align: 'center'}
            ],
            headersBraden: [
                { text: "Movilidad", value: "movilidadBraden", align: 'center' },
                { text: "Actividad", value: "actividadBraden", align: 'center' },
                { text: "Percepción Sensorial", value: "percepcionSensorialBraden", align: 'center' },
                { text: "Humedad", value: "humedadBraden", align: 'center'},
                { text: "Fricción y Cizallamiento", value: "friccionCizaBraden", align: 'center' },
                { text: "Nutrición", value: "nutricionBraden", align: 'center'},
                { text: "Perfusión", value: "perfusionBraden", align: 'center' },
                { text: "Puntaje Total", value: "puntajeTotalBraden", align: 'center'}
            ],

            meta:{
                escalasList: [],
            },
            // tab: 0,
            // info: false

        }
    },

    computed: {

        paciente(){
            return this.Atencion.Paciente
        },
        readonly() {
                return ['delete', 'show'].includes(this.action)
            },
        clearable() {
                return ['create', 'edit'].includes(this.action)
            },

    },

    methods: {
        async open({action = "create", item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                // const item = JSON.parse(JSON.stringify(item))
                this.form.fill(item)
            }
        },

        close(){
            this.clear();
            this.form.reset();
            this.action = null;
            this.item = null;
            this.dialog = false;
        },
        updatePuntajeTotalDownton(item) {
            const caidasPrevias = Number(item.caidasPreviasDownton) || 0;

            // Si el valor de usoMedicamentosDownton está entre 1 y 6, el valor es 1, sino es 0
            const usoMedicamentos = (item.usoMedicamentosDownton >= 1 && item.usoMedicamentosDownton <= 6) ? 1 : 0;

            // Si el valor de deficitSensorialDownton está entre 1 y 3, el valor es 1, sino es 0
            const deficitSensorial = (item.deficitSensorialDownton >= 1 && item.deficitSensorialDownton <= 3) ? 1 : 0;

            // Si el valor de deambulacionDownton está entre 1 y 3, el valor es 1, sino es 0
            const deambulacion = (item.deambulacionDownton >= 1 && item.deambulacionDownton <= 3) ? 1 : 0;

            const estadoMental = Number(item.estadoMentalDownton) || 0;

            // Realizar la suma
            item.puntajeTotalDownton =
                caidasPrevias + usoMedicamentos + deficitSensorial + estadoMental + deambulacion;
        },
        updatePuntajeTotalNorton(item) {
            const condicionFisica = Number(item.condicionFisicaNorton) || 0;
            const estadoMental = Number(item.estadoMentalNorton) || 0;
            const actividad = Number(item.actividadNorton) || 0;
            const movilidad = Number(item.movilidadNorton) || 0;
            const incontinencia = Number(item.incontinenciaNorton) || 0;

            // Sumar los valores y actualizar el puntaje
            item.puntajeTotalNorton =
                condicionFisica + estadoMental + actividad + movilidad + incontinencia;
        },

        updatePuntajeTotalHumpty(item) {
            let edad = Number(this.paciente.edadEscalaHumpty) || 0;
            let edadPuntaje = 0;
            if (edad < 3) {
                edadPuntaje = 4;
            } else if (edad >= 3 && edad < 7) {
                edadPuntaje = 3;
            } else if (edad >= 7 && edad < 13) {
                edadPuntaje = 2;
            } else if (edad >= 13) {
                edadPuntaje = 1;
            }

            const genero = this.paciente.sexoEscala;
            let generoHumpty = 0;
            if (genero === 'Hombre') {
                generoHumpty = 2;
            } else if (genero === 'Mujer') {
                generoHumpty = 1;
            }
            const diagnostico = Number(item.diagnosticoHumpty) || 0;
            const deterioroCognitivo = Number(item.deterioroCognitivoHumpty) || 0;
            const factoresAmbientales = Number(item.factoresAmbientalesHumpty) || 0;
            const cirugiaSedacion = Number(item.cirugiaSedacionHumpty) || 0;
            const medicacion = Number(item.medicacionHumpty) || 0;

            // Sumar los valores y actualizar el puntaje
            item.puntajeTotalHumpty =
                edadPuntaje + generoHumpty + diagnostico + deterioroCognitivo + factoresAmbientales + cirugiaSedacion + medicacion;
        },
        updatePuntajeTotalBraden(item) {
            const movilidadB = Number(item.movilidadBraden) || 0;
            const actividadB = Number(item.actividadBraden) || 0;
            const percepcionSensorial = Number(item.percepcionSensorialBraden) || 0;
            const humedad = Number(item.humedadBraden) || 0;
            const friccionCiza = Number(item.friccionCizaBraden) || 0;
            const nutricion = Number(item.nutricionBraden) || 0;
            const perfusion = Number(item.perfusionBraden) || 0;

            // Sumar los valores y actualizar el puntaje
            item.puntajeTotalBraden =
                movilidadB + actividadB + percepcionSensorial + humedad + friccionCiza + nutricion + perfusion;
        },

        evaluarEscalas(detalle) {
            // Evaluar Escala Downton
            if (
                detalle.caidasPreviasDownton !== null &&
                detalle.usoMedicamentosDownton !== null &&
                detalle.deficitSensorialDownton !== null &&
                detalle.estadoMentalDownton !== null &&
                detalle.deambulacionDownton !== null
            ) {
                detalle.nombreDownton = 'Escala J. H. Downton';
            } else {
                detalle.nombreDownton = null;
            }

            // Evaluar Escala Norton
            if (
                detalle.condicionFisicaNorton !== null &&
                detalle.estadoMentalNorton !== null &&
                detalle.actividadNorton !== null &&
                detalle.movilidadNorton !== null &&
                detalle.incontinenciaNorton !== null
            ) {
                detalle.nombreNorton = 'Escala Norton';
            } else {
                detalle.nombreNorton = null;
            }

            // Evaluar Escala Humpty
            if (
                detalle.diagnosticoHumpty !== null &&
                detalle.deterioroCognitivoHumpty !== null &&
                detalle.factoresAmbientalesHumpty !== null &&
                detalle.cirugiaSedacionHumpty !== null &&
                detalle.medicacionHumpty !== null
            ) {
                detalle.nombreHumpty = 'Escala Humpty Dumpty';
            } else {
                detalle.nombreHumpty = null;
            }

            // Evaluar Escala Braden
            if (
                detalle.movilidadBraden !== null &&
                detalle.actividadBraden !== null &&
                detalle.percepcionSensorialBraden !== null &&
                detalle.humedadBraden !== null &&
                detalle.friccionCizaBraden !== null &&
                detalle.nutricionBraden !== null &&
                detalle.perfusionBraden !== null
            ) {
                detalle.nombreBraden = 'Escala Braden Q';
            } else {
                detalle.nombreBraden = null;
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaEscalas',
                }
                const {data} = await this.form.get('/enfermeria/common', {params})
                this.meta = data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false;
            }
        },

        // async getData() {

        //     try {
        //         this.loading = true
        //         const params = {
        //             IdBalanceHidrico: this.balance.IdBalanceHidrico,
        //         }
        //         const {data} = await this.form.get('/enfermeria/bHDetalle', {params})
        //         this.detalleIngreso = data.Ingreso
        //         this.detalleEgreso  = data.Egreso

        //     } catch (error) {
        //         console.error(error.message)
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.info = true
        //         this.loading = false
        //     }
        // },

        async onSubmit() {
            try {
                this.saving = true;

                if (this.paciente.EsAdultoEscala) {
                   // Validación de campos (en tu caso los campos relacionados con Downton)
                    const invalidFields = this.form.DetallesCaidas.some(item => {
                        return (
                            item.caidasPreviasDownton === null ||
                            item.usoMedicamentosDownton === null ||
                            item.deficitSensorialDownton === null ||
                            item.estadoMentalDownton === null ||
                            item.deambulacionDownton === null ||

                            item.condicionFisicaNorton === null ||
                            item.estadoMentalNorton === null ||
                            item.actividadNorton === null ||
                            item.movilidadNorton === null ||
                            item.incontinenciaNorton === null
                        );
                    });

                    if (invalidFields) {
                        // Muestra un toast si algún campo es null
                        this.$toast('error', 'Los parámetros no deben estar vacios.');
                        return; // Detiene el proceso de submit
                    }
                }

                if (this.paciente.EsPediatricoEscala) {
                    if (this.paciente.edadEscalaHumpty>14) {
                        const invalidFields = this.form.DetallesCaidas.some(item => {
                            return (
                                item.diagnosticoHumpty === null ||
                                item.deterioroCognitivoHumpty === null ||
                                item.factoresAmbientalesHumpty === null ||
                                item.cirugiaSedacionHumpty === null ||
                                item.medicacionHumpty === null
                            );
                        });

                        if (invalidFields) {
                            // Muestra un toast si algún campo es null
                            this.$toast('error', 'Los parámetros no deben estar vacios.');
                            return; // Detiene el proceso de submit
                        }
                    }
                    else{
                        const invalidFields = this.form.DetallesCaidas.some(item => {
                            return (
                                item.diagnosticoHumpty === null ||
                                item.deterioroCognitivoHumpty === null ||
                                item.factoresAmbientalesHumpty === null ||
                                item.cirugiaSedacionHumpty === null ||
                                item.medicacionHumpty === null ||

                                item.movilidadBraden === null ||
                                item.actividadBraden === null ||
                                item.percepcionSensorialBraden === null ||
                                item.humedadBraden === null ||
                                item.friccionCizaBraden === null ||
                                item.nutricionBraden === null ||
                                item.perfusionBraden === null
                            );
                        });

                        if (invalidFields) {
                            // Muestra un toast si algún campo es null
                            this.$toast('error', 'Los parámetros no deben estar vacios.');
                            return; // Detiene el proceso de submit
                        }
                    }
                }

                this.form.clear();
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEscalaCaida}`
                const {data} = await this.form.submit(method, url)

                if (this.action == "create") {
                this.$toast("success", "Escala Registrado!");
                this.$emit("submited", {
                    action: this.action,
                    item: data.data,
                    index: this.index,
                });
                } else if (this.action == "edit") {

                this.$toast("success", "Escala Actualizado!");
                this.$emit("submited", {
                    action: this.action,
                    item: data.data,
                    index: this.index,
                });
                } else if (this.action == "delete") {
                this.$toast("info", "Escala Eliminado!");
                this.$emit("submited", {
                    action: this.action,
                    item: this.form.data(),
                    index: this.index,
                });
                }
                this.closeForm();
            } catch (error) {
                if (error.response && error.response.status != 422) {
                this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }
            },
        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

    },
    mounted() {
        // Si `IdAtencion` cambia en el futuro, puedes actualizar el formulario
        if (this.IdAtencion) {
            this.form.IdAtencion = this.IdAtencion;
        }
    },
    watch: {
        // Revisa cambios en los detalles
        'form.DetallesCaidas': {
            handler() {
                this.form.DetallesCaidas.forEach(detalle => {
                    this.evaluarEscalas(detalle); // Evalúa para cada detalle
                });
            },
            deep: true
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }
</style>
