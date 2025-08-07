<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="800"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }} {{ IdEvolucion }}
                <!-- - {{ Atencion.Paciente.sexoEscala }} -->
                <template v-if="action !='create'"> [{{ this.IdAtencion }}]</template>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" class="mb-n5">
                        <v-text-field
                            ref="barcodeInput"
                            v-model="codigoBarras"
                            label="Código de barras"
                            @keyup.enter="buscarPorCodigoBarras"
                            style="display: none;"
                        ></v-text-field>
                    </v-col>
                    <!-- IdTipoSolicitud -->
                    <v-col cols="12" sm="8" md="8">
                        <v-autocomplete dense outlined
                            :items="filteredTipoSolicitudes"
                            label="Tipo de Solicitud"
                            v-model="form.IdTipoSolicitud"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdTipoSolicitud')"
                            :error-messages="form.errors.get('IdTipoSolicitud')"
                            :clearable="action =='create'"
                            :readonly="action !='create'"
                            @change="cambiarSoli"
                        ></v-autocomplete>
                    </v-col>

                    <!-- CodigoMuestra -->
                    <v-col cols="12" sm="4" md="4">
                        <v-text-field dense outlined
                            label="Código de Muestra"
                            v-model="form.CodigoMuestra"
                            hide-details="auto"
                            :error="form.errors.has('CodigoMuestra')"
                            :error-messages="form.errors.get('CodigoMuestra')"
                            readonly
                        ></v-text-field>
                    </v-col>
                    <!-- Servicio solciitdado -->
                    
                    <v-col cols="12" sm="8" md="8" v-if="$canItem('ProcesarSolicitud', 'Consultar')">
                        <v-autocomplete dense outlined
                            :items="meta.solicitudCE"
                            label="Solicitud a Realizar"
                            v-model="form.IdProcedimiento"
                            hide-details="auto"
                            item-text="text"
                            item-value="value"
                            background-color="red lighten-5"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdProcedimiento')"
                            :error-messages="form.errors.get('IdProcedimiento')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- Correlativo -->
                    <v-col cols="12" sm="4" md="4" v-if="$canItem('ProcesarSolicitud', 'Consultar')">
                        <!-- <span>{{ baseCorrelativo }}</span> -->
                        <v-text-field dense outlined
                            label="Correlativo"
                            :prefix="baseCorrelativo"
                            v-model="numeroCorrelativo"
                            hide-details="auto"
                            background-color="red lighten-4"
                            @input="correlativoCompleto"
                            :error="form.errors.has('Correlativo')"
                            :error-messages="form.errors.get('Correlativo')"
                            :readonly="readonly || this.form.IdTipoSolicitud == null"
                            @keypress="onlyNumber($event)"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="12" md="12" v-if="$canItem('ProcesarSolicitud', 'Consultar') && this.form.IdTipoSolicitud == 1">
                        <v-autocomplete dense outlined
                            :items="meta.biopsiapieza"
                            label="Tipo Quirúrgica"
                            v-model="form.IdBiopsiaPieza"
                            hide-details="auto"
                            item-text="text"
                            item-value="value"
                            background-color="red lighten-5"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdBiopsiaPieza')"
                            :error-messages="form.errors.get('IdBiopsiaPieza')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <v-alert dense v-if="$canItem('ProcesarSolicitud', 'Consultar')" type="error" outlined class="mt-n2">
                            LOS CAMPOS SUPERIORES SON REQUERIDOS PARA ANATOMÍA PATOLÓGICA
                        </v-alert>
                    </v-col>
                    <!-- <template v-if="[1, 2, 3, 4, 5, 6].includes(this.form.IdTipoSolicitud)"> -->
                        <v-col cols="12" sm="8">
                            <v-select dense outlined
                                :items="meta.diagnosticosList"
                                label="Seleccione Diagnóstico"
                                v-model="form.IdDiagnostico"
                                hide-details="auto"
                                :error="form.errors.has('IdDiagnostico')"
                                :error-messages="form.errors.get('IdDiagnostico')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                    type="number"
                                    label="Cantidad Solicitada"
                                    min="1" max="10" step="1" 
                                    v-model="form.Cantidad"
                                    hide-details="auto"
                                    :error="form.errors.has('Cantidad')"
                                    :error-messages="form.errors.get('Cantidad')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                >
                                <template v-slot:append v-if="form.IdProcedimiento && procedimientosConCantidad[form.IdProcedimiento]">
                                    <span style="color: red">[{{ procedimientosConCantidad[form.IdProcedimiento] }}]</span>
                                </template>
                            </v-text-field>
                        </v-col>
                    <!-- </template> -->
<!-- ----------------------------------------------------------------------------- -->
                    <template v-if="[1, 2, 6].includes(this.form.IdTipoSolicitud)">
                        <!-- <v-col cols="12">
                            <Diagnosticos
                                :form="form.detalles"
                                formKey="Diagnosticos"
                                :readonly="readonly"
                            />
                            <div class="red--text text-caption ml-3"
                                v-if="form.errors.has('detalles.Diagnosticos')"
                                v-html="form.errors.get('detalles.Diagnosticos')"
                            ></div>
                        </v-col> -->
                        <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="2" label="Motivo de Estudio"
                                    v-model="form.detalles.MotivoEstudio" hide-details="auto"
                                    :error="form.errors.has('detalles.MotivoEstudio')" auto-grow
                                    :error-messages="form.errors.get('detalles.MotivoEstudio')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="2" label="Datos Clínicos"
                                    v-model="form.detalles.DatosClinicos" hide-details="auto"
                                    :error="form.errors.has('detalles.DatosClinicos')" auto-grow
                                    :error-messages="form.errors.get('detalles.DatosClinicos')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                                <v-textarea dense outlined rows="2" label="Datos de Muestra"
                                    v-model="form.detalles.DatosMuestra" hide-details="auto"
                                    :error="form.errors.has('detalles.DatosMuestra')" auto-grow
                                    :error-messages="form.errors.get('detalles.DatosMuestra')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                        </v-col>
                    </template>

<!-- ----------------------------------------------------------------------------- -->
                    <template v-if="[4, 5].includes(this.form.IdTipoSolicitud)">
                        <v-col cols="12">
                                <v-textarea dense outlined rows="2" label="Datos de Muestra"
                                    v-model="form.detalles.DatosMuestraCito" hide-details="auto"
                                    :error="form.errors.has('detalles.DatosMuestraCito')" auto-grow
                                    :error-messages="form.errors.get('detalles.DatosMuestraCito')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Tiempo de Enfermedad"
                                v-model="form.detalles.TiempoEnf"
                                hide-details="auto"
                                :error="form.errors.has('detalles.TiempoEnf')"
                                :error-messages="form.errors.get('detalles.TiempoEnf')"
                                :loading="loadingMeta"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="8">
                            <v-text-field dense outlined
                                label="Síntomas Principales"
                                v-model="form.detalles.SintPrincipal"
                                hide-details="auto"
                                :error="form.errors.has('detalles.SintPrincipal')"
                                :error-messages="form.errors.get('detalles.SintPrincipal')"
                                :loading="loadingMeta"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                                <v-textarea dense outlined rows="2" label="Relato de la Enfermedad"
                                    v-model="form.detalles.RelatoEnf" hide-details="auto"
                                    :error="form.errors.has('detalles.RelatoEnf')" auto-grow
                                    :error-messages="form.errors.get('detalles.RelatoEnf')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                        </v-col>
                        <!-- IdTipoExamen -->
                        <v-col cols="12" sm="6" md="6" class="mb-0">
                            <div class="alert alert-info text-center">
                                <h6 class="mb-0">DATOS IMAGENOLÓGICOS DE IMPORTANCIA</h6>
                            </div>
                        </v-col>
                        <v-col cols="12" sm="6" md="6" class="mb-0">
                            <v-autocomplete dense outlined
                                :items="meta.tipoExamenes"
                                label="Tipo de Examen"
                                item-text="text"
                                item-value="value"
                                v-model="form.IdTipoExamen"
                                hide-details="auto"
                                :error="form.errors.has('detalles.Examenes')"
                                :error-messages="form.errors.get('detalles.Examenes')"
                                :clearable="clearable"
                                :readonly="readonly"
                                @change="addItem">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" class="mt-n4">
                            <v-data-table
                                    :items="form.detalles.Examenes"
                                    :headers="headers"
                                    disable-sort
                                    disable-pagination
                                    hide-default-footer
                                    class="elevation-2 rounded"
                                >
                                <template v-slot:[`item.Comentario`]="{ item, index }">
                                    <template class="d-flex justify-center">
                                        <v-textarea class="mt-2 mb-n4" outlined rows="1" dense
                                            v-model="item.Comentario" auto-grow
                                            :readonly="readonly"
                                            :clearable="clearable"
                                            :error="form.errors.has(`detalles.Examenes.${index}.Comentario`)"
                                            :error-messages="form.errors.get(`detalles.Examenes.${index}.Comentario`)"
                                        ></v-textarea>
                                    </template>
                                </template>
                                <template v-slot:[`item.Acciones`]="{ item }" >
                                        <v-btn class="mt-n2" icon rounded small @click="removeDetalle(item)" :disabled="readonly">
                                            <v-icon small color="error">mdi-delete</v-icon>
                                        </v-btn>
                                </template>
                            </v-data-table>
                        </v-col>
                    </template>

<!-- ----------------------------------------------------------------------------- -->
                    <template v-if="[3].includes(this.form.IdTipoSolicitud)">
                        <v-col cols="12">
                            <v-card>
                                <v-card-subtitle class="d-flex py-2">
                                    <v-icon left :size="20">mdi-medical-cotton-swab</v-icon>
                                    HISTORIA GINECOLÓGICA
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="12" sm="6" md="6">
                                            <v-text-field dense outlined
                                                label="Fecha Última Regla"
                                                v-model="form.detalles.UltimaRegla"
                                                hide-details="auto"
                                                type="date"
                                                :error="form.errors.has('detalles.UltimaRegla')"
                                                :error-messages="form.errors.get('detalles.UltimaRegla')"
                                                :loading="loadingMeta"
                                                :readonly="readonly"
                                                :clearable="clearable"
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center">
                                            <span class="mr-2 ml-1">¿Está Embarazada?</span>
                                            <v-radio-group class="mt-n2" dense hide-details
                                                v-model="form.detalles.Embarazada" row :readonly="readonly"
                                                :error="form.errors.has('detalles.Embarazada')"
                                                :error-messages="form.errors.get('detalles.Embarazada')"
                                            >
                                                <v-radio class="custom-checkbox" label="SI" hide-details dense :value="1"></v-radio>
                                                <v-radio class="custom-checkbox" label="NO" hide-details dense :value="0"></v-radio>
                                            </v-radio-group>
                                        </v-col>
                                        <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center">
                                            <span class="mr-2 ml-1">¿Usa Anticonceptivos?</span>
                                            <v-radio-group class="mt-n2" dense hide-details
                                                v-model="form.detalles.UsaAnti" row :readonly="readonly"
                                                @change="onChangeUsaAnti"
                                                :error="form.errors.has('detalles.UsaAnti')"
                                                :error-messages="form.errors.get('detalles.UsaAnti')"
                                            >
                                                <v-radio class="custom-checkbox" label="SI" hide-details dense :value="1"></v-radio>
                                                <v-radio class="custom-checkbox" label="NO" hide-details dense :value="0"></v-radio>
                                            </v-radio-group>
                                        </v-col>
                                        <v-col cols="12" sm="12" md="12" v-if="form.detalles.UsaAnti == 1" class="mt-n2">
                                            <v-text-field dense outlined
                                                label="Nombre del Anticonceptivo"
                                                v-model="form.detalles.NombreAnti"
                                                hide-details="auto"
                                                :error="form.errors.has('detalles.NombreAnti')"
                                                :error-messages="form.errors.get('detalles.NombreAnti')"
                                                :loading="loadingMeta"
                                                :readonly="readonly"
                                                :clearable="clearable"
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="12">
                                                <v-textarea dense outlined rows="2" label="Síntomas Actuales"
                                                    v-model="form.detalles.Sintomas" hide-details="auto"
                                                    :error="form.errors.has('detalles.Sintomas')" auto-grow
                                                    :error-messages="form.errors.get('detalles.Sintomas')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-textarea>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <v-col cols="12">
                            <v-card>
                                <v-card-subtitle class="d-flex py-2">
                                    <v-icon left :size="20">mdi-microscope</v-icon>
                                    COLPOSCOPÍA
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center">
                                            <span class="mr-2 ml-1">¿Se realizó Colposcopía?</span>
                                            <v-radio-group class="mt-n2" dense hide-details
                                                v-model="form.detalles.Colposcopia" row :readonly="readonly"
                                                @change="limpiarColposcopia"
                                                :error="form.errors.has('detalles.Colposcopia')"
                                                :error-messages="form.errors.get('detalles.Colposcopia')"
                                            >
                                                <v-radio class="custom-checkbox" label="SI" hide-details dense :value="1"></v-radio>
                                                <v-radio class="custom-checkbox" label="NO" hide-details dense :value="0"></v-radio>
                                            </v-radio-group>
                                        </v-col>
                                        <template v-if="form.detalles.Colposcopia == 1">
                                            <v-col cols="12" sm="6" md="6">
                                                <v-text-field dense outlined
                                                    label="Fecha de Colposcopía"
                                                    v-model="form.detalles.FechaColposcopia"
                                                    hide-details="auto"
                                                    type="date"
                                                    :error="form.errors.has('detalles.FechaColposcopia')"
                                                    :error-messages="form.errors.get('detalles.FechaColposcopia')"
                                                    :loading="loadingMeta"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>

                                            <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center">
                                                <span class="mr-2 ml-1">Resultado</span>
                                                <v-radio-group class="mt-n2" dense hide-details
                                                    v-model="form.detalles.ResulColposcopia" row :readonly="readonly"
                                                    @change="limpiarHallazgos"
                                                    :error="form.errors.has('detalles.ResulColposcopia')"
                                                    :error-messages="form.errors.get('detalles.ResulColposcopia')"
                                                >
                                                    <v-radio class="custom-checkbox" label="Normal" hide-details dense :value="1"></v-radio>
                                                    <v-radio class="custom-checkbox" label="Anormal" hide-details dense :value="0"></v-radio>
                                                </v-radio-group>
                                            </v-col>
                                            <v-col cols="12" v-if="form.detalles.ResulColposcopia==0" class="mt-n2">
                                                    <v-textarea dense outlined rows="2" label="Hallazgos"
                                                        v-model="form.detalles.Hallazgos" hide-details="auto"
                                                        :error="form.errors.has('detalles.Hallazgos')" auto-grow
                                                        :error-messages="form.errors.get('detalles.Hallazgos')"
                                                        :readonly="readonly"
                                                        :clearable="clearable"
                                                    ></v-textarea>
                                            </v-col>
                                        </template>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                    </template>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <div style="width: 150px;" class="mr-1" v-if="this.Atencion.IdServicioIngreso != 324">
                    <v-select
                        v-model="form.Estado"
                        :items="estados"
                        label="Estado"
                        readonly
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        outlined  dense hide-details
                    ></v-select>
                </div>
                <!-- item-text="text" -->
                        <!-- item-value="value" -->
                <span><v-icon :color="iconColor">mdi-circle</v-icon></span>
                <div style="width: 280px;" class="ml-1" v-if="this.Atencion.IdServicioIngreso == 324">
                    <v-autocomplete dense outlined
                        :items="meta.medicos"
                        label="P. de la Salud Solicitante"
                        v-model="form.IdUsuario"
                        hide-details="auto"
                        :loading="loadingMeta"
                        :error="form.errors.has('IdUsuario')"
                        :error-messages="form.errors.get('IdUsuario')"
                        :clearable="action =='create'"
                        :readonly="action !='create'"
                    ></v-autocomplete>
                </div>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import Diagnosticos from './Diagnosticos.vue';

export default {
    props: {
        IdAtencion: { type: Number },
        Paciente: { type: Object },
        Atencion: {
            type: Object,
            default: () => ({
                Paciente: {}, // Asegúrate de que Paciente esté definido
            }),
        },
        IdEvolucion: { type: Number, default: null },
        evoluciones: { type: Array, default: () => [] },
        IdOrdenProcedimiento: { type: Number, default: null },
    },
    components: {
        Diagnosticos,
    },
    data() {
        return {
            icon: 'mdi-file-document-arrow-right',
            title: 'SOLICITUDES - ANATOMÍA PATOLÓGICA',
            apiResource: '/anatopatologia/solicitudes',
            dialog: false,
            saving: false,
            puntoCarga: null, // Almacena el punto de carga seleccionado
            loading: false,
            baseCorrelativo: '', // Almacena "25PQ", "24CG", etc.
            numeroCorrelativo: "", // Solo el número (ej: "1")
            codigoBarras: '', // Almacena el código escaneado
            form: new Form({
                IdSolicitud: null,
                IdAtencion: this.IdAtencion || null,
                IdServicioIngreso: this.Atencion.ServicioEsAP || null,
                IdUsuario: null,
                CodigoMuestra: null,
                Correlativo: null,
                IdTipoSolicitud: null,
                IdProcedimiento: null,
                IdBiopsiaPieza: null,
                Cantidad: null,
                IdDiagnostico: null,
                IdTipoExamen: null,
                Estado: 0,

                detalles: {
                    Examenes: [], // Aquí se guardarán los exámenes seleccionados
                    Diagnosticos: [],
                },
                IdEvolucion: this.IdEvolucion || null,
                IdOrdenProcedimiento: this.IdOrdenProcedimiento
            }),
            estados: [
                { text: "Solicitado", value: "0" },
                { text: "En Proceso", value: "1" },
                { text: "Finalizado", value: "2" },
            ],
            headers: [
                { text: "ID", value: "IdTipoExamen", width: '30px', align: 'center' },
                { text: "Examen", value: "Descripcion", width: '100px'},
                { text: "Comentario", value: "Comentario", width: '400px', align: 'center' },
                { text: "Acciones", value: "Acciones", width: '30px', align: 'center' }
            ],

            action: null,

            meta: {
                tipoSolicitudes: [],
                tipoExamenes: [],
                diagnosticosList: [],
                solicitudCE: [],
                biopsiapieza: [],
            },

            paciente: {},
            atencion: {},

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
        filteredTipoSolicitudes() {
            return this.meta.tipoSolicitudes.filter(item => {
                if (
                    (this.Atencion.Paciente?.IdTipoSexo == 1 ||  // Caso 1: Masculino
                    (this.Atencion.Paciente?.IdTipoSexo == 2 && this.Atencion.Paciente?.edadEscala < 14)) ||
                    (this.Paciente?.IdTipoSexo == 1 ||  // Caso 1: Masculino
                    (this.Paciente?.IdTipoSexo == 2 && this.Paciente?.edadEscala < 14)) // Caso 2: Femenino < 14 años
                ) {
                    return item.value !== 3; // Excluir el tipo 3
                }
                return true; // Devolver todos los demás
            });
        },
        iconColor() {
            const colores = {
                0: "primary", // Estado 0 → Azul
                1: "orange",  // Estado 1 → Naranja
                2: "green"    // Estado 2 → Verde
                };
            return colores[this.form.Estado] ?? "black"; // Default a primary si es un valor inesperado
        }
    },

    methods: {
        async buscarPorCodigoBarras() {
            if (!this.codigoBarras) return;

            console.log('Función buscarPorCodigoBarras ejecutada'); // Verifica que la función se esté llamando

            try {
                this.loading = true;
                const { data } = await axios.get(`${this.apiResource}/buscar`, {
                    params: { CodigoMuestra: this.codigoBarras }
                });

                console.log('Datos recibidos desde la API:', data); // Verifica los datos recibidos

                if (!data || !data.data) {
                    this.$toast('warning', 'No se encontró la solicitud');
                    return;
                }

                // Llamar a la función open para cargar los datos y abrir el formulario
                this.open({ action: 'show', item: data.data });

            } catch (error) {
                this.$toast('error', 'Error al buscar la solicitud');
                console.error('Error en buscarPorCodigoBarras:', error); // Muestra el error en la consola
            } finally {
                this.loading = false;
            }
        },
        async open({ action, item = null }) {
            console.log('Función open ejecutada', { action, item });
            // Limpiar el formulario y restablecerlo
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;

            // Forzar la carga de metadatos antes de continuar
            if (!this.loadedMeta) {
                try {
                    await this.getMeta();
                    console.log('meta cargados');
                } catch (error) {
                    this.$toast('error', 'No se pudieron cargar los metadatos.');
                    this.dialog = false; // Cierra el modal si no hay metadatos
                    return;
                }
            }
            console.log('Verificando item antes del if:', item);
            if (this.action !== 'create' && item) {
                const itemTmp = JSON.parse(JSON.stringify(item));
                console.log('Datos del item antes de llenar el formulario:', itemTmp);
                this.form.fill(itemTmp);
                console.log('Formulario después de cargar los datos en open:', this.form);
                // Procesar el correlativo si existe
                if (itemTmp.Correlativo) {
                    this.procesarCorrelativo(itemTmp.Correlativo);
                } else {
                    // Si no tiene correlativo, generamos el prefijo base
                    this.actualizarPrefijoSegunTipo();
                }
            } else {
                if (item) {
                    this.form.IdPuntoCarga = item.value; // Asignar el IdPuntoCarga
                    this.form.PuntoCarga = item.text; // Asignar la descripción del punto de carga
                }
                this.form.IdAtencion = this.IdAtencion || null;
                this.form.IdSolicitud = null;

                this.actualizarPrefijoSegunTipo();
            }
        },
        procesarCorrelativo(correlativoCompleto) {
            if (!correlativoCompleto || correlativoCompleto.length < 3) {
                this.baseCorrelativo = '';
                this.numeroCorrelativo = '';
                this.form.Correlativo = '';
                return;
            }

            // Extraer los primeros 2 dígitos (año)
            const año = correlativoCompleto.substring(0, 2);
            const resto = correlativoCompleto.substring(2);
            
            // Prefijos conocidos ordenados de más largo a más corto
            const prefijosConocidos = ['PQ', 'CG', 'C', 'E', 'B', 'RL'];
            
            let prefijoEncontrado = '';
            let numero = '';
            
            // Buscar coincidencia con los prefijos conocidos
            for (const prefijo of prefijosConocidos) {
                if (resto.startsWith(prefijo)) {
                    prefijoEncontrado = prefijo;
                    numero = resto.substring(prefijo.length);
                    break;
                }
            }
            
            // Si no encontramos prefijo conocido, asumimos que todo es número
            if (!prefijoEncontrado) {
                numero = resto;
            }
            
            // Actualizar las variables reactivas
            this.baseCorrelativo = año + prefijoEncontrado;
            this.numeroCorrelativo = numero;
            this.form.Correlativo = correlativoCompleto;
            
            console.log('Correlativo procesado:', {
                original: correlativoCompleto,
                año: año,
                prefijo: prefijoEncontrado,
                numero: numero,
                baseCorrelativo: this.baseCorrelativo,
                numeroCorrelativo: this.numeroCorrelativo
            });
        },
        actualizarPrefijoSegunTipo() {
            const prefijos = {
                1: 'PQ',
                2: 'CG',
                3: 'C',
                4: 'E',
                5: 'B',
                6: 'RL'
            };
            
            const año = String(new Date().getFullYear()).slice(-2);
            const prefijo = this.form.IdTipoSolicitud ? prefijos[this.form.IdTipoSolicitud] : '';
            
            this.baseCorrelativo = año + (prefijo || '');
            this.numeroCorrelativo = '';
            this.form.Correlativo = '';
        },
        close() {
            this.form.clear()
            this.form.reset()
            this.baseCorrelativo = '';
            this.numeroCorrelativo = '';
            this.dialog = false
            this.$emit('cerrado');
        },
        addItem() {
            if (!this.form.IdTipoExamen) return;

            // Buscar el examen en meta.tipoExamenes usando value
            const selectedExamen = this.meta.tipoExamenes.find(e => e.value === this.form.IdTipoExamen);
            if (!selectedExamen) return;

            // Evitar duplicados
            const exists = this.form.detalles.Examenes.some(e => e.IdTipoExamen === selectedExamen.value);
            if (!exists) {
                this.form.detalles.Examenes.push({
                    IdTipoExamen: selectedExamen.value,  // Usamos el ID correcto
                    Descripcion: selectedExamen.text,   // Usamos la descripción correcta
                    Comentario: "", // Inicializar el campo de comentario
                });
                this.$toast('success', 'Examen agregado')
            }
            else{
                this.$toast('warning', 'El Examen ya está agregado')
            }

            // Limpiar selección
            // 🔹 Limpiar el v-model correctamente
            this.$nextTick(() => {
                this.form.IdTipoExamen = null;
            });
        },

        removeDetalle(item) {
            this.form.detalles.Examenes = this.form.detalles.Examenes.filter(e => e.IdTipoExamen !== item.IdTipoExamen);
            this.$toast('warning', 'Examen eliminado')
        },
        correlativoCompleto() {
            // Concatena automáticamente: baseCorrelativo + número
            if (this.baseCorrelativo && this.numeroCorrelativo) {
                this.form.Correlativo = this.baseCorrelativo + this.numeroCorrelativo;
            } else {
                this.form.Correlativo = "";
            }
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;

            // Permitir números (0-9) y guion (-)
            if (
                (charCode < 48 || charCode > 57) && // no es número
                charCode !== 45 // no es guion (-)
            ) {
                event.preventDefault();
            }
        },
        cambiarSoli() {
            // Verifica si el campo detalles existe antes de modificarlo
            if (!this.form.hasOwnProperty('detalles')) {
                this.$set(this.form, 'detalles', {}); // Evita errores si 'detalles' no existe
            }

            // Limpia detalles según el tipo de solicitud
            if ([1, 2, 6].includes(this.form.IdTipoSolicitud)) {
                this.form.detalles = { Diagnosticos: [] };
            } else if ([4, 5].includes(this.form.IdTipoSolicitud)) {
                this.form.detalles = { Examenes: [] };
                // 🔹 Limpiar el v-model correctamente
                this.$nextTick(() => {
                    this.form.IdTipoExamen = null;
                }); // 🔹 Limpia el campo IdTipoExamen
            } else {
                this.form.detalles = {};
            }

            // Generar el código de muestra basado en el IdTipoSolicitud
            const prefijos = {
                1: 'PQ',
                2: 'CG',
                3: 'C',
                4: 'E',
                5: 'B',
                6: 'RL'
            };

            // Obtener el prefijo basado en el IdTipoSolicitud seleccionado
            const prefijo = prefijos[this.form.IdTipoSolicitud];

            if (prefijo) {
                // Capturar la fecha y hora actual del sistema
                const fechaHora = new Date();

                // Obtener los dos últimos dígitos del año
                const año = String(fechaHora.getFullYear()).slice(-2); // Año (YY)

                // 2. Actualizamos la variable baseCorrelativo (para el span)
                this.baseCorrelativo = prefijo ? `${año}${prefijo}` : '';

                // 3. Si hay un valor en el input, actualizamos form.Correlativo
                this.numeroCorrelativo = "";
                this.form.Correlativo = "";

                // Formatear mes, día, hora, minutos y segundos
                const mes = String(fechaHora.getMonth() + 1).padStart(2, '0'); // Mes (MM)
                const dia = String(fechaHora.getDate()).padStart(2, '0'); // Día (DD)
                const horas = String(fechaHora.getHours()).padStart(2, '0'); // Horas (HH)
                const minutos = String(fechaHora.getMinutes()).padStart(2, '0'); // Minutos (mm)
                const segundos = String(fechaHora.getSeconds()).padStart(2, '0'); // Segundos (ss)

                // Crear la cadena de fecha y hora formateada
                const fechaHoraFormateada = `${mes}${dia}${horas}${minutos}${segundos}`;

                // Generar el código de muestra con el nuevo formato
                this.form.CodigoMuestra = `${año}${prefijo}${fechaHoraFormateada}`;
                // this.form.CodigoMuestra = `${año}${prefijo}-${this.Atencion.IdCuenta}-${fechaHoraFormateada}`;
            } else {
                // Si no hay un prefijo válido, limpiar el campo
                this.form.CodigoMuestra = '';
            }
        },
        onChangeUsaAnti(value) {
            if (value == 0) {
                this.form.detalles.NombreAnti = null;
                this.$nextTick(() => {
                    this.form.detalles = { ...this.form.detalles };
                });
            }
        },

        limpiarColposcopia(value) {
            if (value == 0) {
                this.form.detalles.FechaColposcopia = null;
                this.form.detalles.ResulColposcopia = null;
                this.form.detalles.Hallazgos = null;

                this.$nextTick(() => {
                    this.form.detalles = { ...this.form.detalles };
                });
            }
        },

        limpiarHallazgos(value) {
            if (value == 1) {
                this.form.detalles.Hallazgos = null;

                this.$nextTick(() => {
                    this.form.detalles = { ...this.form.detalles };
                });
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTipoSolicitudForm',
                    IdAtencion: this.IdAtencion, // Incluir IdAtencion en los params
                }
                const {data} = await this.form.get('/anatopatologia/common', {params})
                // Guardar tanto las cantidades como los items normales
                this.procedimientosConCantidad = data.solicitudCE.reduce((acc, item) => {
                    acc[item.value] = item.cantidad;
                    return acc;
                }, {});
                // Convertir los valores a números
                this.meta = {
                    ...data,
                    solicitudCE: data.solicitudCE.map(item => ({
                        value: Number(item.value), // Convertir a número
                        text: item.text,
                        cantidad: item.cantidad // Mantener la cantidad por si acaso
                    })),
                };
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true;
                this.form.clear();

                if (this.form.IdProcedimiento && this.procedimientosConCantidad[this.form.IdProcedimiento]) {
                    const cantidadRequerida = this.procedimientosConCantidad[this.form.IdProcedimiento];
                    
                    if (parseInt(this.form.Cantidad) !== cantidadRequerida) {
                        this.$toast('error', `La cantidad debe ser exactamente ${cantidadRequerida} para este procedimiento`);
                        this.saving = false;
                        return;
                    }
                }
                // if ([1, 2, 6].includes(this.form.IdTipoSolicitud)) {
                //     const tiposValidos = ['Presuntivo', 'Definitivo', 'Repetido'];
                //     const diagnosticosInvalidos = this.form.detalles.Diagnosticos.some(d => !tiposValidos.includes(d.Tipo));
                //     if (diagnosticosInvalidos) {
                //         this.$toast('warning', 'El Tipo de diagnóstico debe ser agregado');
                //         return;
                //     }
                // }

                const method = this.action === 'edit' ? 'PUT' : (this.action === 'delete' ? 'DELETE' : 'POST');
                const url = method === 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdSolicitud}`;

                // Verifica que form.IdSolicitud esté definido antes de usarlo
                if (method !== 'POST' && !this.form.IdSolicitud) {
                    this.$toast('info', 'Solicitud eliminada!');
                }

                const { data } = await this.form.submit(method, url);

                if (this.action === 'create') {
                    this.$toast('success', 'Solicitud registrada!');
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex });
                } else if (this.action === 'edit') {
                    this.$toast('success', 'Solicitud actualizada!');
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex });
                } else if (this.action === 'delete') {
                    this.$toast('error', 'Solicitud eliminada!');
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex });
                }

                this.close();
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.saving = false;
            }
        },
        mounted() {
        // Si `IdAtencion` cambia en el futuro, puedes actualizar el formulario
        console.log('Componente montado');
            if (this.IdAtencion) {
                this.form.IdAtencion = this.IdAtencion;
            }
            this.$refs.barcodeInput.focus();
        },
    }
}
</script>
<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
