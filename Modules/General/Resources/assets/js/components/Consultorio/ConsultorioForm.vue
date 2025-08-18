<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12" md="6">
                        <v-row>
                            <!-- GENERAL -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        GENERAL
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdServicio -->
                                            <v-col cols="12">
                                                <v-autocomplete dense outlined
                                                    :items="meta.servicios"
                                                    label="Servicio"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                    v-model="form.IdServicio"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdServicio')"
                                                    :error-messages="form.errors.get('IdServicio')"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- Codigo -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Código"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                    v-model="form.Codigo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Codigo')"
                                                    :error-messages="form.errors.get('Codigo')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- Nombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Nombre"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                    v-model="form.Nombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Nombre')"
                                                    :error-messages="form.errors.get('Nombre')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- UsaFua -->
                                            <v-col cols="6" sm="6">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Usa Fua"
                                                    v-model="form.GeneraFua"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraFua')"
                                                    :error-messages="form.errors.get('GeneraFua')"
                                                    @change="handleUsaFua()"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- Activo -->
                                            <v-col cols="6" sm="6">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Activo"
                                                    v-model="form.Activo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Activo')"
                                                    :error-messages="form.errors.get('Activo')"
                                                    :readonly="action !='edit'"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- EsPuntoCarga -->
                                            <v-col cols="6" sm="6">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Es punto de carga"
                                                    v-model="form.EsPuntoCarga"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsPuntoCarga')"
                                                    :error-messages="form.errors.get('EsPuntoCarga')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- Color -->
                                            <v-col cols="6" sm="6">
                                                <v-text-field dense outlined
                                                    type="color"
                                                    label="Color"
                                                    v-model="form.Color"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Color')"
                                                    :error-messages="form.errors.get('Color')"
                                                    :readonly="readonly"
                                                    :disabled="readonly"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- CodigoServicioRenaes -->
                                            <v-col cols="12" sm="6" md="6">
                                                <v-text-field dense outlined
                                                    label="Código (RENAES)"
                                                    v-model="form.CodigoRenaes"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CodigoRenaes')"
                                                    :error-messages="form.errors.get('CodigoRenaes')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- TiempoPromedioAtencion -->
                                            <v-col cols="12" sm="6" md="6">
                                                <v-text-field dense outlined
                                                    label="Tiempo promedio de atención"
                                                    v-model="form.TiempoPromedioAtencion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('TiempoPromedioAtencion')"
                                                    :error-messages="form.errors.get('TiempoPromedioAtencion')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- GeneraFuaEnBuzon -->
                                            <v-col cols="12" sm="6" md="6">
                                                <v-checkbox dense outlined
                                                    class="custom-checkbox"
                                                    label="FUA se genera en el buzón"
                                                    v-model="form.GeneraFuaEnBuzon"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraFuaEnBuzon')"
                                                    :error-messages="form.errors.get('GeneraFuaEnBuzon')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" sm="6" md="6">
                                                <v-checkbox dense outlined
                                                    class="custom-checkbox"
                                                    label="Ruptura de adscripción"
                                                    v-model="form.RupturaAdscripcion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('RupturaAdscripcion')"
                                                    :error-messages="form.errors.get('RupturaAdscripcion')"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- Tiempo toleancia viegncia receta -->
                                            <v-col cols="12" sm="12" md="12">
                                                <v-text-field dense outlined
                                                    type="Number"
                                                    label="Días Vigencia Receta"
                                                    v-model="form.VigenciaReceta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('VigenciaReceta')"
                                                    :error-messages="form.errors.get('VigenciaReceta')"
                                                    :readonly="readonly"
                                                    suffix="Días"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <!-- EMERGENCIA Y HOSPITALIZACIÓN -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        EMERGENCIA Y HOSPITALIZACIÓN
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- EsTriajeEmer -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Es triaje de emergencia"
                                                    v-model="form.EsTriajeEmer"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsTriajeEmer')"
                                                    :error-messages="form.errors.get('EsTriajeEmer')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- Activo -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Es tópico de emergencia"
                                                    v-model="form.EsTopicoEmer"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsTopicoEmer')"
                                                    :error-messages="form.errors.get('EsTopicoEmer')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- EsObservacionEmer -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Es observación de emergencia"
                                                    v-model="form.EsObservacionEmer"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsObservacionEmer')"
                                                    :error-messages="form.errors.get('EsObservacionEmer')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- genera receta dosis unitaria -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Genera Receta Dosis Unitaria"
                                                    v-model="form.GeneraRecetaDU"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraRecetaDU')"
                                                    :error-messages="form.errors.get('GeneraRecetaDU')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- FARMACIAS -->
                                            <v-col cols="12">
                                                <Farmacia
                                                    :farmacias="meta.farmacias"
                                                    :form="form"
                                                    :disabled="readonly"
                                                    :clearable="clearable"
                                                />
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>

                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <v-row>
                            <!-- SOLO ATIENDE A PERSONAS -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        SOLO ATIENDE A PERSONAS
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoSexo -->
                                            <v-col cols="6" sm="6" md="6">
                                                <v-select dense outlined
                                                    :items="meta.sexos"
                                                    label="Sexo"
                                                    v-model="form.IdTipoSexo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoSexo')"
                                                    :error-messages="form.errors.get('IdTipoSexo')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoSexo -->
                                            <v-col cols="6" sm="6" md="6">
                                                <v-select dense outlined
                                                    :items="meta.edades"
                                                    label="Tipo de edad"
                                                    v-model="form.IdTipoEdad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoEdad')"
                                                    :error-messages="form.errors.get('IdTipoEdad')"
                                                    @change="handleTipoEdad()"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-select>
                                            </v-col>
                                            <!-- EdadMinima -->
                                            <v-col cols="6" sm="6" md="6">
                                                <v-text-field dense outlined
                                                    label="Edad mínima"
                                                    v-model="form.EdadMinima"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EdadMinima')"
                                                    :error-messages="form.errors.get('EdadMinima')"
                                                    :disabled="!this.form.IdTipoEdad"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- EdadMaxima -->
                                            <v-col cols="6" sm="6" md="6">
                                                <v-text-field dense outlined
                                                    label="Edad máxima"
                                                    v-model="form.EdadMaxima"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EdadMaxima')"
                                                    :error-messages="form.errors.get('EdadMaxima')"
                                                    :disabled="!this.form.IdTipoEdad"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <!-- CONSULTORIO EXTERNO -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        CONSULTORIO EXTERNO
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- CostoCeroCe -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Costo cero (no se cobra a particulares)"
                                                    v-model="form.CostoCeroCe"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CostoCeroCe')"
                                                    :error-messages="form.errors.get('CostoCeroCe')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- RequiereTriaje -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Requiere triaje antes de la atención"
                                                    v-model="form.RequiereTriaje"
                                                    hide-details="auto"
                                                    :error="form.errors.has('RequiereTriaje')"
                                                    :error-messages="form.errors.get('RequiereTriaje')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- UsaModuloMaterno -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Usa módulo materno"
                                                    v-model="form.UsaModuloMaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('UsaModuloMaterno')"
                                                    :error-messages="form.errors.get('UsaModuloMaterno')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- UsaModuloNinoSano -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Usa módulo niño sano"
                                                    v-model="form.UsaModuloNinoSano"
                                                    hide-details="auto"
                                                    :error="form.errors.has('UsaModuloNinoSano')"
                                                    :error-messages="form.errors.get('UsaModuloNinoSano')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- GeneraFuaEnCita -->
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Genera FUA en la cita"
                                                    v-model="form.GeneraFuaEnCita"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraFuaEnCita')"
                                                    :error-messages="form.errors.get('GeneraFuaEnCita')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Registra Condición Materna"
                                                    v-model="form.RegistraCondicionMaterna"
                                                    hide-details="auto"
                                                    :error="form.errors.has('RegistraCondicionMaterna')"
                                                    :error-messages="form.errors.get('RegistraCondicionMaterna')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Usa Módulo Odontológico"
                                                    v-model="form.UsaModuloOdontologico"
                                                    hide-details="auto"
                                                    :error="form.errors.has('UsaModuloOdontologico')"
                                                    :error-messages="form.errors.get('UsaModuloOdontologico')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Sincroniza resultados laboratorio"
                                                    v-model="form.SincronizaLab"
                                                    hide-details="auto"
                                                    :error="form.errors.has('SincronizaLab')"
                                                    :error-messages="form.errors.get('SincronizaLab')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Genera Orden"
                                                    v-model="form.GeneraOrden"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraOrden')"
                                                    :error-messages="form.errors.get('GeneraOrden')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Usa His de Programas"
                                                    v-model="form.HisProgramas"
                                                    hide-details="auto"
                                                    :error="form.errors.has('HisProgramas')"
                                                    :error-messages="form.errors.get('HisProgramas')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Tópico Ambulatorio"
                                                    v-model="form.TopicoAmbulatorio"
                                                    hide-details="auto"
                                                    :error="form.errors.has('TopicoAmbulatorio')"
                                                    :error-messages="form.errors.get('TopicoAmbulatorio')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Genera Orden Terapia"
                                                    v-model="form.GeneraOrdenTerapia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraOrdenTerapia')"
                                                    :error-messages="form.errors.get('GeneraOrdenTerapia')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="¿Es Anatomía Patológica?"
                                                    v-model="form.EsAnatomiaPatologica"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsAnatomiaPatologica')"
                                                    :error-messages="form.errors.get('EsAnatomiaPatologica')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Genera Cita Refcon"
                                                    v-model="form.GeneraCitaRefcon"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GeneraCitaRefcon')"
                                                    :error-messages="form.errors.get('GeneraCitaRefcon')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="¿Es Terapia Física?"
                                                    v-model="form.EsTerapia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsTerapia')"
                                                    :error-messages="form.errors.get('EsTerapia')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" class="py-0">
                                                <v-checkbox dense
                                                    class="custom-checkbox"
                                                    label="Es Procedimiento"
                                                    v-model="form.EsProcedimiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('EsProcedimiento')"
                                                    :error-messages="form.errors.get('EsProcedimiento')"
                                                    :readonly="readonly"
                                                ></v-checkbox>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- CODIGO PRESTACIONAL -->
                            <v-col cols="12">
                                <CodigoPrestacional
                                    :serviciosSis="meta.serviciosSis"
                                    :form="form"
                                    :disabled="readonly"
                                    :clearable="clearable"
                                />
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CodigoPrestacional from './CodigoPrestacional.vue'
import Farmacia from './Farmacias.vue'
export default {
    components: {
        CodigoPrestacional,
        Farmacia,
    },

    data() {
        return {
            icon: 'mdi-store-cog-outline',
            title: 'CONSULTORIO',
            apiResource: '/common/consultorios',
            dialog: false,
            saving: false,
            loading: false,
            action: null,

            form: new Form({
                IdConsultorio: null,
                IdTipoServicio: null,
                IdServicio: null,
                Nombre: null,
                Codigo: null,
                GeneraFua: null,
                Activo: true,
                IdProducto: null,
                EsPuntoCarga: null,

                IdTipoSexo: null,
                IdTipoEdad: null,
                EdadMinima: null,
                EdadMaxima: null,

                GeneraFuaEnCita: null,
                CostoCeroCe: null,
                RequiereTriaje: null,
                UsaModuloNinoSano: null,
                UsaModuloMaterno: null,

                EsTriajeEmer: null,
                EsTopicoEmer: null,
                EsObservacionEmer: null,

                CodigoRenaes: null,
                TiempoPromedioAtencion: null,
                Color:null,
                RegistraCondicionMaterna: null,
                UsaModuloOdontologico: null,
                RupturaAdscripcion: null,

                SincronizaLab:null,

                GeneraOrdenTerapia: false,
                ServiciosSis: [],
                GeneraFuaEnBuzon: false,
                GeneraOrden: false,
                HisProgramas: false,
                TopicoAmbulatorio: false,
                Farmacias: [],
                GeneraRecetaDU: false,
                VigenciaReceta: 1,
                EsAnatomiaPatologica: null,
                GeneraCitaRefcon: false,
                EsTerapia: null,

                EsProcedimiento: false,
            }),

            meta: {
                servicios: [],
                edades: [],
                sexos: [],

                serviciosSis: [],
                farmacias: [],
            },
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
    },

    methods: {
        async open({action, item}) {
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));
                this.form.fill(itemTmp)
            }
        },

        handleUsaFua() {
            if(!this.form.UsaFua){
                this.form.GeneraFuaEnCita = false
            }
        },

        handleTipoEdad() {
            if(this.form.IdTipoEdad==null){
                this.form.EdadMinima = null
                this.form.EdadMaxima = null
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaConsultorioForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdConsultorio}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Consultorio registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Consultorio actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Consultorio eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
