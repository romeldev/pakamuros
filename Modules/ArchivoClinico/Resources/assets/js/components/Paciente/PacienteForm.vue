<template>
    <v-dialog v-model="dialog" scrollable width="950" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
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
                <v-row dense>
                    <!-- DATOS HISTORIA -->
                    <v-col cols="12" sm="8">
                        <v-card outlined>
                            <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                                DATOS HISTORIA
                            </v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- IdDocIdentidad -->
                                    <v-col cols="12" sm="6">
                                        <v-autocomplete dense outlined
                                            :items="meta.documentos"
                                            label="Tipo Documento"
                                            v-model="form.IdDocIdentidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdDocIdentidad')"
                                            :error-messages="form.errors.get('IdDocIdentidad')"
                                            :clearable="clearable"
                                            :readonly="readonly"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- NroDocumento -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="N° Documento"
                                            v-model="form.NroDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('NroDocumento')"
                                            :error-messages="form.errors.get('NroDocumento')"
                                            append-icon="mdi-magnify"
                                            @click:append="searchPaciente()"
                                            @keyup.enter="searchPaciente()"
                                            :loading="searching"
                                            :disabled="searching || readonly"
                                            @keypress="onlyNumber($event)"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdTipoNumeracion -->
                                    <!-- <v-col cols="12" sm="6" md="4">
                                        <v-select dense
                                            :items="meta.numeraciones"
                                            type="number"
                                            label="Tipo"
                                            v-model="form.IdTipoNumeracion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoNumeracion')"
                                            :error-messages="form.errors.get('IdTipoNumeracion')"
                                            disabled
                                        ></v-select>
                                    </v-col> -->
                                    <!-- NroHistoriaClinica -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            label="Número" outlined
                                            v-model="form.NroHistoriaClinica"
                                            hide-details="auto"
                                            :error="form.errors.has('NroHistoriaClinica')"
                                            :error-messages="form.errors.get('NroHistoriaClinica')"
                                            :disabled="!esHistoriaManual"
                                            @keypress="onlyNumber($event)"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- FechaCreacion -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            type="date" outlined
                                            label="Fecha creación"
                                            v-model="form.FechaCreacion"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaCreacion')"
                                            :error-messages="form.errors.get('FechaCreacion')"
                                            :disabled="!esHistoriaManual"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- nn -->
                                    <!-- <v-col cols="12" sm="6" md="4">
                                        <v-checkbox dense
                                            label="No Identificado"
                                            v-model="form.nn"
                                            hide-details="auto"
                                            :error="form.errors.has('nn')"
                                            :error-messages="form.errors.get('nn')"
                                        ></v-checkbox>
                                    </v-col> -->
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <v-col cols="12" sm="4">
                        <v-card max-width="120" class="mx-auto">
                            <img :src="`data:image/jpeg;base64,${form.Imagen}`" width="100%" v-if="form.Imagen" />
                            <!-- <img src="/img/avatar-vector.jpg" width="100%" v-else /> -->
                            <img src="/img/avatar3.png" width="100%" v-else />
                        </v-card>
                    </v-col>

                    <!-- Mensaje de error al eliminar -->
                    <v-col cols="12" class="mb-0 pb-0" v-if="deleteError">
                        <v-alert type="error" outlined dense dismissible @input="deleteError = null">
                        {{ deleteError }}
                        </v-alert>
                    </v-col>
                    <!-- DATOS PACIENTE -->
                    <v-col cols="12" class="mt-2">
                        <v-card outlined>
                            <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                                DATOS PACIENTE
                                <v-spacer></v-spacer>
                                <v-btn x-small class="info"
                                    v-if="form.IdDocIdentidad==1 && form.IdPaciente"
                                    @click="actulizaDatosReniec()"
                                    :loading="updatingReniec"
                                >Actualizar desde RENIEC</v-btn>
                            </v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <v-col cols="12" sm="6">
                                        <v-row>
                                            <!-- ApellidoPaterno -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Apellido Paterno"
                                                    v-model="form.ApellidoPaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoPaterno')"
                                                    :error-messages="form.errors.get('ApellidoPaterno')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- ApellidoMaterno -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Apellido Materno"
                                                    v-model="form.ApellidoMaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoMaterno')"
                                                    :error-messages="form.errors.get('ApellidoMaterno')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- PrimerNombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Primer Nombre"
                                                    v-model="form.PrimerNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('PrimerNombre')"
                                                    :error-messages="form.errors.get('PrimerNombre')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- SegundoNombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Segundo Nombre"
                                                    v-model="form.SegundoNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('SegundoNombre')"
                                                    :error-messages="form.errors.get('SegundoNombre')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- TercerNombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Tercer Nombre"
                                                    v-model="form.TercerNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('TercerNombre')"
                                                    :error-messages="form.errors.get('TercerNombre')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdTipoSexo -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.sexos"
                                                    label="Sexo" outlined
                                                    v-model="form.IdTipoSexo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoSexo')"
                                                    :error-messages="form.errors.get('IdTipoSexo')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-select>
                                            </v-col>

                                            <!-- FechaNacimiento -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="date" outlined
                                                    label="Fecha Nacimiento"
                                                    v-model="form.FechaNacimiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaNacimiento')"
                                                    :error-messages="form.errors.get('FechaNacimiento')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                    :max="today" 
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdEtnia -->
                                            <v-col cols="12">
                                                <v-autocomplete dense
                                                    :items="meta.etnias"
                                                    label="Etnia" outlined
                                                    v-model="form.IdEtnia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEtnia')"
                                                    :error-messages="form.errors.get('IdEtnia')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- IdIdioma -->
                                            <v-col cols="12" sm="6">
                                                <v-autocomplete dense
                                                    :items="meta.idiomas"
                                                    label="Idioma Materno"
                                                    v-model="form.IdIdioma"
                                                    hide-details="auto" outlined
                                                    :error="form.errors.has('IdIdioma')"
                                                    :error-messages="form.errors.get('IdIdioma')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- NroOrdenHijo -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    type="number" outlined
                                                    label="Número Hijo"
                                                    v-model="form.NroOrdenHijo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroOrdenHijo')"
                                                    :error-messages="form.errors.get('NroOrdenHijo')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                    @keypress="onlyNumber($event)"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- Edad -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    type="number" min="0"
                                                    label="Edad" outlined
                                                    v-model="form.Edad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Edad')"
                                                    :error-messages="form.errors.get('Edad')"
                                                    disabled @keypress="onlyNumber($event)"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdTipoEdad -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense outlined
                                                    :items="meta.edades"
                                                    label="Tipo Edad"
                                                    v-model="form.IdTipoEdad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoEdad')"
                                                    :error-messages="form.errors.get('IdTipoEdad')"
                                                    disabled
                                                ></v-select>
                                            </v-col>


                                            <!-- GrupoSanguineo -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Grupo sanguíneo"
                                                    v-model="form.GrupoSanguineo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('GrupoSanguineo')"
                                                    :error-messages="form.errors.get('GrupoSanguineo')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- FactorRh -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="Factor Rh"
                                                    v-model="form.FactorRh"
                                                    hide-details="auto" outlined
                                                    :error="form.errors.has('FactorRh')"
                                                    :error-messages="form.errors.get('FactorRh')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <v-row>
                                            <!-- IdEstadoCivil -->
                                            <v-col cols="12">
                                                <v-autocomplete dense outlined
                                                    :items="meta.civiles"
                                                    label="Estado Civil"
                                                    v-model="form.IdEstadoCivil"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstadoCivil')"
                                                    :error-messages="form.errors.get('IdEstadoCivil')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- IdGradoInstruccion -->
                                            <v-col cols="12">
                                                <v-autocomplete dense outlined
                                                    :items="meta.instrucciones"
                                                    label="Grado de Instrucción"
                                                    v-model="form.IdGradoInstruccion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdGradoInstruccion')"
                                                    :error-messages="form.errors.get('IdGradoInstruccion')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>

                                            <!-- Telefono -->
                                            <v-col cols="6">
                                                <v-checkbox class="custom-checkbox"
                                                    hide-details="auto"
                                                    v-model="form.TieneTelefono"
                                                    label="Tiene Teléfono"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="6">
                                                <v-text-field dense
                                                    type="tel" outlined
                                                    label="Teléfono"
                                                    v-model="form.Telefono"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Telefono')"
                                                    :error-messages="form.errors.get('Telefono')"
                                                    @keypress="onlyNumber($event)"
                                                    :clearable="clearable"
                                                    :readonly="readonly || !tieneTelefono"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- Email -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="Email" outlined
                                                    label="Correo"
                                                    v-model="form.Email"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Email')"
                                                    :error-messages="form.errors.get('Email')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdProcedencia -->
                                            <v-col cols="12">
                                                <v-select dense outlined
                                                    :items="meta.procedencias"
                                                    label="Procedencia"
                                                    v-model="form.IdProcedencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdProcedencia')"
                                                    :error-messages="form.errors.get('IdProcedencia')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoOcupacion -->
                                            <v-col cols="12">
                                                <v-autocomplete dense
                                                    :items="meta.ocupaciones"
                                                    label="Ocupación" outlined
                                                    v-model="form.IdTipoOcupacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoOcupacion')"
                                                    :error-messages="form.errors.get('IdTipoOcupacion')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- Religion -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    label="Religión" outlined
                                                    v-model="form.Religion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Religion')"
                                                    :error-messages="form.errors.get('Religion')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" v-if="this.form.IdTipoSexo == 2">
                                                <v-text-field dense readonly
                                                    label="¿Es Gestante?" outlined
                                                    v-model="form.CondicionMaterna"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CondicionMaterna')"
                                                    :error-messages="form.errors.get('CondicionMaterna')"
                                                >
                                                    <template v-slot:append>
                                                        <PacienteCondicionMaterna :IdPaciente="form.IdPaciente" :Name="form.ApellidosNombres"
                                                            :IdCondicionMaterna.sync="form.IdCondicionMaterna" v-if="action == 'edit'"
                                                            ref="PacienteCondicionMaterna" :readonly="readonly"
                                                            @updated="handleCondicionMaternaUpdated"
                                                        />
                                                    </template>
                                                </v-text-field>
                                            </v-col>
                                            <v-col cols="12" v-if="this.form.IdTipoSexo != 2">
                                                <v-textarea dense rows="1"
                                                    label="Observación" outlined
                                                    v-model="form.Observacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Observacion')"
                                                    :error-messages="form.errors.get('Observacion')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-textarea>
                                            </v-col>
                                            <!-- <v-col cols="auto">
                                                <PacienteCondicionMaterna :action="action" ref="PacienteCondicionMaterna" 
                                                :clearable="clearable" :readonly="readonly"/>
                                            </v-col> -->
                                        </v-row>
                                    </v-col>
                                            <!-- Observacion -->
                                            <v-col cols="12" v-if="this.form.IdTipoSexo == 2">
                                                <v-textarea dense rows="1"
                                                    label="Observación" outlined
                                                    v-model="form.Observacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Observacion')"
                                                    :error-messages="form.errors.get('Observacion')"
                                                    :clearable="clearable"
                                                    :readonly="readonly"
                                                ></v-textarea>
                                            </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS MADRE PADRE (TUTOR) -->
                    <v-col cols="12">
                        <PacienteTutor
                            ref="PacienteTutor"
                            :form="form"
                            :documentos="meta.documentos"
                            :readonly="readonly"
                            :clearable="clearable"
                        />
                    </v-col>
                    <!-- DATOS UBIGEO -->
                    <v-col cols="12">
                        <PacienteUbigeo
                            ref="PacienteUbigeo"
                            :paises="meta.paises"
                            :form="form"
                            :readonly="readonly"
                            :clearable="clearable"
                        />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-alert shaped color="orange lighten-1" dense class="text-caption mb-0 font-weight-bold" icon="mdi-eye">
                    Nota: Las consultas RENIEC están siendo auditadas por usuario.
                </v-alert>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import PacienteUbigeo from './PacienteUbigeo.vue'
import PacienteTutor from './PacienteTutor.vue'
import PacienteCondicionMaterna from './PacienteCondicionMaterna.vue'

export default {
    props:{
        ce: { type: Boolean, default: false }
    },
    components: {
        PacienteUbigeo,
        PacienteTutor,
        PacienteCondicionMaterna
    },

    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'PACIENTE',
            dialog: false,
            saving: false,
            loading: false,
            deleteError: null,
            today: new Date().toISOString().substr(0, 10), // Formato YYYY-MM-DD

            form: new Form({
                IdPaciente: null,

                // DATOS HISTORIA
                IdDocIdentidad: 1, // DNI
                NroDocumento: null,
                NroHistoriaClinica: null,
                IdTipoNumeracion: 1, // Automatica

                // DATOS PACIENTE
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,
                TercerNombre: null,
                FechaNacimiento: null,
                IdTipoSexo: null,
                NroOrdenHijo: null,
                IdEtnia: 80,
                IdIdioma: 101,
                Observacion: null,
                IdEstadoCivil: null,
                IdGradoInstruccion: null,
                Telefono: null,
                IdProcedencia: null,
                IdTipoOcupacion: null,
                Email: null,
                NombrePadre: null,

                // DATOS MADRE TUTOR
                madreTipoDocumento: null,
                madreDocumento: null,
                madreApellidoPaterno: null,
                madreApellidoMaterno: null,
                madrePrimerNombre: null,
                madreSegundoNombre: null,

                // DATOS PADRE (new)
                padreTipoDocumento: null,
                padreDocumento: null,
                padreApellidoPaterno: null,
                padreApellidoMaterno: null,
                padrePrimerNombre: null,
                padreSegundoNombre: null,

                // DATOS UBIGEO
                IdPaisDomicilio: 166,
                IdDistritoDomicilio: null,
                IdCentroPobladoDomicilio: null,
                DireccionDomicilio: null,

                IdPaisProcedencia: 166,
                IdDistritoProcedencia: null,
                IdCentroPobladoProcedencia: null,

                IdPaisNacimiento: 166,
                IdDistritoNacimiento: null,
                IdCentroPobladoNacimiento: null,

                DistritoDomicilio: null,
                DistritoProcedencia: null,
                DistritoNacimiento: null,

                CentroPobladoDomicilio: null,
                CentroPobladoProcedencia: null,
                CentroPobladoNacimiento: null,

                FechaCreacion: null,
                Edad: null,
                IdTipoEdad: null,
                // NombreMadre: null,
                // FichaFamiliar: null,
                GrupoSanguineo: null,
                FactorRh: null,
                Religion: null,
                IdCondicionMaterna: null,
                CondicionMaterna: null,
                ApellidosNombres: null,
                // UsoWebReniec: null,
                // Autogenerado: null,
                // Sector: null,
                // Sectorista: null,

                Imagen: null,
                Firma: null,
                TieneTelefono: true,
                EsConsultaExterna: false,
            }),

            meta: {
                documentos: [],
                sexos: [],
                etnias: [],
                idiomas: [],
                edades: [],
                civiles: [],
                instrucciones: [],
                procedencias: [],
                ocupaciones: [],
                numeraciones: [],
                paises: [],
            },

            loadingMeta: false,
            loadedMeta: false,

            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,

            showBuscadorDistritoDomicilio: false,
            showBuscadorDistritoProcedencia: false,
            showBuscadorDistritoNacimiento: false,

            IdPacinete: null,

            action: null,
            searching: false,


            updatingReniec: false,
        }
    },

    watch: {
        'form.FechaNacimiento': {
            immediate: true,
            handler(value) {
                this.calEdad(value)
            }
        },
        'form.TieneTelefono':{
            handler(value){
                if (!value) {
                    this.form.Telefono = null
                }
            }
        }
    },

    computed: {
        esHistoriaManual() {
            return this.form.IdTipoNumeracion=='2'
        },

        isNew() {
            return this.action==='create'
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
        tieneTelefono(){
            return this.form.TieneTelefono === true
        }
    },

    mounted() {
        // this.getMeta()
    },

    methods: {

        async actulizaDatosReniec() {
            try {
                this.updatingReniec = true

                const params = {
                    IdTipoDocumento: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }

                const {data} = await this.form.post('/common/search/consultaReniec', {params})

                const persona = data.data

                if(!persona) {
                    this.$toast('warning', 'No se encontraron resultados')
                    return
                }

                this.form.ApellidoPaterno = persona.ApellidoPaterno
                this.form.ApellidoMaterno = persona.ApellidoMaterno
                this.form.PrimerNombre = persona.PrimerNombre
                this.form.SegundoNombre = persona.SegundoNombre
                this.form.TercerNombre = persona.TercerNombre
                this.form.IdTipoSexo = persona.IdTipoSexo
                this.form.FechaNacimiento = persona.FechaNacimiento
                this.form.DireccionDomicilio = persona.DireccionDomicilio
                this.form.IdPaisDomicilio = persona.IdPaisDomicilio
                this.form.PaisDomicilio = persona.PaisDomicilio
                this.form.IdDistritoDomicilio = persona.IdDistritoDomicilio
                this.form.DistritoDomicilio = persona.DistritoDomicilio
                this.form.IdDistritoNacimiento = persona.IdDistritoNacimiento
                this.form.DistritoNacimiento = persona.DistritoNacimiento
                this.form.Imagen = persona.Imagen
                this.form.Firma = persona.Firma
                this.form.IdEstadoCivil = persona.IdEstadoCivil
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al consultar los datos RENIC')
            } finally {
                this.updatingReniec = false
            }
        },


        async searchPaciente() {
            try {
                this.searching = true
                const params = {
                    IdDocIdentidad: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }

                const {data} = await this.form.get('/emergencia/pacientes/buscar/reniec-local', {params})

                if(data.source == 'NINGUNO'){
                    this.form.reset()
                    this.$toast('warning', data.message)
                    return
                }
                if(data.source=='LOCAL') {
                    this.form.reset()
                    this.$toast('warning', 'Ya existe un paciente con el mismo tipo y numero de documento')
                    return
                }

                if(!data.success) {
                    this.form.reset()
                    if(data.message.includes('Error: 5114')){
                        this.$toast('warning', 'No se encontraron resultados')
                        return
                    }
                    this.$toast('warning', data.message)
                    return
                }

                const persona = data.data

                this.form.ApellidoPaterno = persona.ApellidoPaterno
                this.form.ApellidoMaterno = persona.ApellidoMaterno
                this.form.PrimerNombre = persona.PrimerNombre
                this.form.SegundoNombre = persona.SegundoNombre
                this.form.TercerNombre = persona.TercerNombre
                this.form.IdTipoSexo = persona.IdTipoSexo
                this.form.FechaNacimiento = persona.FechaNacimiento? this.$moment(persona.FechaNacimiento).format('YYYY-MM-DD'): null
                this.form.DireccionDomicilio = persona.DireccionDomicilio
                this.form.IdPaisDomicilio = persona.IdPaisDomicilio
                this.form.PaisDomicilio = persona.PaisDomicilio

                this.form.IdDistritoDomicilio = persona.IdDistritoDomicilio
                this.form.DistritoDomicilio = persona.DistritoDomicilio

                this.form.IdDistritoNacimiento = persona.IdDistritoNacimiento
                this.form.DistritoNacimiento = persona.DistritoNacimiento

                this.form.Imagen = persona.Imagen
                this.form.Firma = persona.Firma
                this.form.IdEstadoCivil = persona.IdEstadoCivil
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.searching = false
            }
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
        calEdad(fechaHora) {
            this.form.Edad = null
            this.form.IdTipoEdad = null
            if(!fechaHora) return

            const years = this.$moment().diff(fechaHora, 'years',false);
            const months = this.$moment().diff(fechaHora, 'months',false);
            const days = this.$moment().diff(fechaHora, 'days',false);
            const hours = this.$moment().diff(fechaHora, 'hours',false);

            if(years > 0) {
                this.form.Edad = years
                this.form.IdTipoEdad = 1
            }else if( months > 0){
                this.form.Edad = months
                this.form.IdTipoEdad = 2
            }else if( days > 0) {
                this.form.Edad = days
                this.form.IdTipoEdad = 3
            }else {
                this.form.Edad = hours
                this.form.IdTipoEdad = 4
            }
        },

        async open({action='create', item=null, payload=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.deleteError = null;

            !this.loadedMeta && this.getMeta()

            if(action!='create'){
                this.IdPaciente = item.IdPaciente
                await this.getItem()
            }else{
                this.form.FechaCreacion = this.$moment().format('YYYY-MM-DD')

                if(payload) {
                    this.form.IdDocIdentidad = payload.IdDocIdentidad
                    this.form.NroDocumento = payload.NroDocumento
                    this.form.ApellidoPaterno = payload.ApellidoPaterno
                    this.form.ApellidoMaterno = payload.ApellidoMaterno
                    this.form.PrimerNombre = payload.Nombres
                    this.form.IdTipoSexo = payload.IdTipoSexo
                    this.form.IdTipoEdad = payload.IdTipoEdad
                    this.form.Edad = payload.Edad
                    if(this.form.IdDocIdentidad==1){ // si es dni buscar automaticamente en local y reniec
                        this.searchPaciente()
                    }
                }
            }

            this.$nextTick(() => {
                this.$refs.PacienteTutor.tab = 'tab-madre'
                this.$refs.PacienteUbigeo.tab = 'tab-domicilio'
                this.$refs.PacienteUbigeo.procedenciaIgualQueDomicilio = false
                this.$refs.PacienteUbigeo.nacimientoIgualQueDomicilio = false
            })
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.deleteError = null;
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaPacienteForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getItem() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/pacientes/${this.IdPaciente}`)
                const item = data.data
                item.FechaCreacion = this.$moment(item.FechaCreacion).format('YYYY-MM-DD')
                item.FechaNacimiento = this.$moment(item.FechaNacimiento).format('YYYY-MM-DD')
                this.form.fill(item)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al obtener los datos del paciente')
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                this.deleteError = null;

                this.form.EsConsultaExterna = this.ce
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/pacientes`: `/emergencia/pacientes/${this.IdPaciente}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Paciente Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Paciente Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Paciente Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                if (error.response) {
                    // Manejo de errores 422 (validación) - Manteniendo tu lógica original
                    if (error.response.status == 422) {
                        if (this.form.errors.has('autogenerado')) {
                            this.$toast('error', this.form.errors.get('autogenerado'));
                        }
                    } 
                    // Manejo específico para eliminación (400)
                    else if (error.response.status === 400 && this.action === 'delete') {
                        this.deleteError = error.response.data.error || 'No se puede eliminar el Paciente';
                    }
                    // Otros errores de respuesta HTTP
                    else {
                        this.$toast("error", error.message);
                    }
                } 
                // Errores sin response (network, etc.)
                else {
                    this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }
        },
        handleCondicionMaternaUpdated(data) {
            // Actualizar el formulario padre
            this.getItem();
            
            // Si necesitas resetear algo específico en el hijo:
            if (this.$refs.PacienteCondicionMaterna) {
                this.$refs.PacienteCondicionMaterna.form.reset();
            }
        },

        addMessageRequired(){
            if(!this.form.Religion) this.form.errors.set('Religion', 'El campo Religion es obligatorio');
            if(!this.form.IdEstadoCivil) this.form.errors.set('IdEstadoCivil', 'El campo Estado civil es obligatorio');
            if(!this.form.IdGradoInstruccion) this.form.errors.set('IdGradoInstruccion', 'El campo Grado instruccion es obligatorio');
            if(!this.form.IdTipoOcupacion) this.form.errors.set('IdTipoOcupacion', 'El campo Ocupación es obligatorio');
            if(this.form.TieneTelefono && !this.form.Telefono) this.form.errors.set('Telefono', 'El campo teléfono es obligatorio cuando tiene teléfono está seleccionado');
            
        }
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin: 0px !important;
    }

    .custom-checkbox{
        margin: 0px !important;
    }

</style>
