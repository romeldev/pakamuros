<template>
    <v-dialog v-model="dialog" scrollable width="700">
        <v-card>
            <v-card-title>
                <v-icon>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <!-- DATOS HISTORIA -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS HISTORIA</v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- IdDocIdentidad -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-select dense
                                            :items="meta.documentos"
                                            item-value="IdDocIdentidad"
                                            item-text="Descripcion"
                                            label="Doc.Tipo"
                                            v-model="form.IdDocIdentidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdDocIdentidad')"
                                            :error-messages="form.errors.get('IdDocIdentidad')"
                                        ></v-select>
                                    </v-col>
                                    <!-- NroDocumento -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            type="number"
                                            label="Doc.Tipo"
                                            v-model="form.NroDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('NroDocumento')"
                                            :error-messages="form.errors.get('NroDocumento')"
                                        ></v-text-field>
                                    </v-col>
                                    

                                    <!-- IdTipoNumeracion -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-select dense
                                            :items="meta.numeraciones"
                                            item-value="IdTipoNumeracion"
                                            item-text="Descripcion"
                                            type="number"
                                            label="Tipo"
                                            v-model="form.IdTipoNumeracion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoNumeracion')"
                                            :error-messages="form.errors.get('IdTipoNumeracion')"
                                        ></v-select>
                                    </v-col>
                                    <!-- NroHistoriaClinica -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Numero"
                                            v-model="form.NroHistoriaClinica"
                                            hide-details="auto"
                                            :error="form.errors.has('NroHistoriaClinica')"
                                            :error-messages="form.errors.get('NroHistoriaClinica')"
                                            :disabled="!esHistoriaManual"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- FechaCreacion -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            type="date"
                                            label="Fecha creacion"
                                            v-model="form.FechaCreacion"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaCreacion')"
                                            :error-messages="form.errors.get('FechaCreacion')"
                                            :disabled="!esHistoriaManual"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- nn -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-checkbox dense
                                            label="No Identificado"
                                            v-model="form.nn"
                                            hide-details="auto"
                                            :error="form.errors.has('nn')"
                                            :error-messages="form.errors.get('nn')"
                                        ></v-checkbox>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS PACIENTE -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS PACIENTE</v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <v-col cols="12" sm="6">
                                        <v-row>
                                            <!-- ApellidoPaterno -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="Apellido Paterno"
                                                    v-model="form.ApellidoPaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoPaterno')"
                                                    :error-messages="form.errors.get('ApellidoPaterno')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- ApellidoMaterno -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="Apellido Materno"
                                                    v-model="form.ApellidoMaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoMaterno')"
                                                    :error-messages="form.errors.get('ApellidoMaterno')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- PrimerNombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="Primer Nombre"
                                                    v-model="form.PrimerNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('PrimerNombre')"
                                                    :error-messages="form.errors.get('PrimerNombre')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- SegundoNombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="Segundo Nombre"
                                                    v-model="form.SegundoNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('SegundoNombre')"
                                                    :error-messages="form.errors.get('SegundoNombre')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- TercerNombre -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="Tercer Nombre"
                                                    v-model="form.TercerNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('TercerNombre')"
                                                    :error-messages="form.errors.get('TercerNombre')"
                                                ></v-text-field>
                                            </v-col>
                                            
                                            <!-- IdTipoSexo -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.sexos"
                                                    item-value="IdTipoSexo"
                                                    item-text="Descripcion"
                                                    label="Sexo"
                                                    v-model="form.IdTipoSexo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoSexo')"
                                                    :error-messages="form.errors.get('IdTipoSexo')"
                                                ></v-select>
                                            </v-col>

                                            <!-- FechaNacimiento -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="date"
                                                    label="Fecha Nacimiento"
                                                    v-model="form.FechaNacimiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaNacimiento')"
                                                    :error-messages="form.errors.get('FechaNacimiento')"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdEtnia -->
                                            <v-col cols="12">
                                                <v-autocomplete dense
                                                    :items="meta.etnias"
                                                    item-value="codetni"
                                                    item-text="desetni"
                                                    label="Etnia"
                                                    v-model="form.IdEtnia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEtnia')"
                                                    :error-messages="form.errors.get('IdEtnia')"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- IdIdioma -->
                                            <v-col cols="12" sm="6">
                                                <v-autocomplete dense
                                                    :items="meta.idiomas"
                                                    item-value="IdIdioma"
                                                    item-text="Lengua"
                                                    label="Idioma M."
                                                    v-model="form.IdIdioma"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdIdioma')"
                                                    :error-messages="form.errors.get('IdIdioma')"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- NroOrdenHijo -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    type="number"
                                                    label="Numero Hijo"
                                                    v-model="form.NroOrdenHijo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroOrdenHijo')"
                                                    :error-messages="form.errors.get('NroOrdenHijo')"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- Edad -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    type="number" min="0"
                                                    label="Edad"
                                                    v-model="form.Edad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Edad')"
                                                    :error-messages="form.errors.get('Edad')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdTipoEdad -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.edades"
                                                    item-value="IdTipoEdad"
                                                    item-text="DescripcionLarga"
                                                    label="T.Edad"
                                                    v-model="form.IdTipoEdad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoEdad')"
                                                    :error-messages="form.errors.get('IdTipoEdad')"
                                                    disabled
                                                ></v-select>
                                            </v-col>

                                        </v-row>
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <v-row>
                                            <!-- IdEstadoCivil -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.civiles"
                                                    item-value="IdEstadoCivil"
                                                    item-text="Descripcion"
                                                    label="Estado Civil"
                                                    v-model="form.IdEstadoCivil"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstadoCivil')"
                                                    :error-messages="form.errors.get('IdEstadoCivil')"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdGradoInstruccion -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.instrucciones"
                                                    item-value="IdGradoInstruccion"
                                                    item-text="Descripcion"
                                                    label="Grado de Instruccion"
                                                    v-model="form.IdGradoInstruccion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdGradoInstruccion')"
                                                    :error-messages="form.errors.get('IdGradoInstruccion')"
                                                ></v-select>
                                            </v-col>

                                            <!-- Telefono -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="tel"
                                                    label="Telefono"
                                                    v-model="form.Telefono"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Telefono')"
                                                    :error-messages="form.errors.get('Telefono')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- Email -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="Email"
                                                    label="Correo"
                                                    v-model="form.Email"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Email')"
                                                    :error-messages="form.errors.get('Email')"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdProcedencia -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.procedencias"
                                                    item-value="IdProcedencia"
                                                    item-text="Descripcion"
                                                    label="Procedencia"
                                                    v-model="form.IdProcedencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdProcedencia')"
                                                    :error-messages="form.errors.get('IdProcedencia')"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoOcupacion -->
                                            <v-col cols="12">
                                                <v-autocomplete dense
                                                    :items="meta.ocupaciones"
                                                    item-value="IdTipoOcupacion"
                                                    item-text="descripcion"
                                                    label="Ocupacion"
                                                    v-model="form.IdTipoOcupacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoOcupacion')"
                                                    :error-messages="form.errors.get('IdTipoOcupacion')"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- NombrePadre -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    label="Nombre del padre"
                                                    v-model="form.NombrePadre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NombrePadre')"
                                                    :error-messages="form.errors.get('NombrePadre')"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS MADRE TUTOR -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>DATOS MADRE</v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- madreTipoDocumento -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-select dense
                                            :items="meta.documentos"
                                            item-value="IdDocIdentidad"
                                            item-text="Descripcion"
                                            label="Doc.Tipo"
                                            v-model="form.madreTipoDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('madreTipoDocumento')"
                                            :error-messages="form.errors.get('madreTipoDocumento')"
                                        ></v-select>
                                    </v-col>
                                    <!-- madreDocumento -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            type="number"
                                            label="Doc.Tipo"
                                            v-model="form.madreDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('madreDocumento')"
                                            :error-messages="form.errors.get('madreDocumento')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- madreApellidoPaterno -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Ap. Paterno"
                                            v-model="form.madreApellidoPaterno"
                                            hide-details="auto"
                                            :error="form.errors.has('madreApellidoPaterno')"
                                            :error-messages="form.errors.get('madreApellidoPaterno')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- madreApellidoMaterno -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Ap. Materno"
                                            v-model="form.madreApellidoMaterno"
                                            hide-details="auto"
                                            :error="form.errors.has('madreApellidoMaterno')"
                                            :error-messages="form.errors.get('madreApellidoMaterno')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- madrePrimerNombre -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Primer Nombre"
                                            v-model="form.madrePrimerNombre"
                                            hide-details="auto"
                                            :error="form.errors.has('madrePrimerNombre')"
                                            :error-messages="form.errors.get('madrePrimerNombre')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- madreSegundoNombre -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Segundo Nombre"
                                            v-model="form.madreSegundoNombre"
                                            hide-details="auto"
                                            :error="form.errors.has('madreSegundoNombre')"
                                            :error-messages="form.errors.get('madreSegundoNombre')"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS UBIGEO -->
                    <v-col cols="12">
                        <v-card outlined>
                            <!-- <v-card-subtitle>DATOS UBIGEO</v-card-subtitle> -->
                            <v-card-text>
                                <PacienteUbigeo :paises="meta.paises" :form="form" />
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import PacienteUbigeo from './PacienteUbigeo.vue'

export default {
    components: {
        PacienteUbigeo,
    },

    data() {
        return {
            icon: 'mdi-cube',
            title: 'Paciente',
            dialog: false,
            saving: false,

            tabUbigeo: 0, 

            form: new Form({
                // DATOS HISTORIA
                IdDocIdentidad: null,
                NroDocumento: null,
                NroHistoriaClinica: null,
                IdTipoNumeracion: null,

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

                NombreDistritoDomicilio: null,
                NombreDistritoProcedencia: null,
                NombreDistritoNacimiento: null,

                

                // NombreMadre: null,
                // FichaFamiliar: null,
                // GrupoSanguineo: null,
                // FactorRh: null,
                // UsoWebReniec: null,
                // Autogenerado: null,
                // Sector: null,
                // Sectorista: null,
            }),

            actions: 'create',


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

            domicilioCentrosPoblados: [],
            procedenciaCentrosPoblados: [],
            nacimientoCentrosPoblados: [],

            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,

            showBuscadorDistritoDomicilio: false,
            showBuscadorDistritoProcedencia: false,
            showBuscadorDistritoNacimiento: false,
        }
    },

    computed: {
        esHistoriaManual() {
            return this.form.IdTipoNumeracion=='2'
        }
    },

    mounted() {
        this.openForm({action: 'create', item: null, index: null})
        this.getMeta()
    },

    methods: {
        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.getData()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                const params = { service: 'getMetaPacienteForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                const {data} = await this.form.post('/emergencia/pacientes')
                this.form.fill(data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
