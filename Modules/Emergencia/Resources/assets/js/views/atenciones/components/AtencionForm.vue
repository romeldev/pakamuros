<template>
    <v-dialog v-model="dialog" scrollable width="700">
        <v-card :loading="loading">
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
                    <v-col cols="12" sm="6">

                        <v-card outlined>
                            <v-card-subtitle>
                                ATENCION
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    <v-col cols="12">
                                        <v-select dense clearable
                                            :items="meta.servicioTipos"
                                            item-value="IdTipoServicio"
                                            item-text="Descripcion"
                                            label="Tipo Servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select dense clearable
                                            :items="meta.origenes"
                                            item-value="IdOrigenAtencion"
                                            item-text="Descripcion"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                            @change="handleOrigen"
                                        ></v-select>
                                    </v-col>

                                    <!-- NombreServicioIngreso(IdServicioIngreso) -->
                                    <v-col cols="8">
                                        <v-text-field dense
                                            :label="`Servicio ${form.IdServicioIngreso||''}`"
                                            v-model="form.NombreServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioIngreso')"
                                            :error-messages="form.errors.get('IdServicioIngreso')"
                                            append-icon="mdi-magnify"
                                            @click:append="openBuscarServicio()"

                                            :prepend-inner-icon="form.CodigoServicioIngreso?'mdi-close': ''"
                                            @click:prepend-inner="removeServicio()"
                                            readonly
                                        ></v-text-field>
                                    </v-col>

                                    <!-- CodigoServicioIngreso -->
                                    <v-col cols="4">
                                        <v-text-field dense
                                            label="S.Codigo"
                                            v-model="form.CodigoServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('CodigoServicioIngreso')"
                                            :error-messages="form.errors.get('CodigoServicioIngreso')"
                                            readonly
                                        ></v-text-field>
                                    </v-col>

                                    <!-- FechaIngreso -->
                                    <v-col cols="8">
                                        <v-text-field dense
                                            type="date"
                                            label="Ingr.Fecha"
                                            v-model="form.FechaIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaIngreso')"
                                            :error-messages="form.errors.get('FechaIngreso')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- HoraIngreso -->
                                    <v-col cols="4">
                                        <v-text-field dense
                                            type="time"
                                            label="Ingr.Hora"
                                            v-model="form.HoraIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraIngreso')"
                                            :error-messages="form.errors.get('HoraIngreso')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- NombreMedicoIngreso (IdMedicoIngreso) -->
                                    <v-col cols="8">
                                        <v-text-field dense
                                            :label="`Medico ${form.IdMedicoIngreso||''}`"
                                            v-model="form.NombreMedicoIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedicoIngreso')"
                                            :error-messages="form.errors.get('IdMedicoIngreso')"
                                            append-icon="mdi-magnify"
                                            @click:append="openBuscarMedico()"
                                            readonly
                                            :prepend-inner-icon="form.IdMedicoIngreso?'mdi-close': ''"
                                            @click:prepend-inner="removeMedico()"
                                        >
                                        </v-text-field>
                                    </v-col>
                                    <!-- CodigoMedicoIngreso -->
                                    <v-col cols="4">
                                        <v-text-field dense
                                            label="M.Codigo"
                                            v-model="form.CodigoMedicoIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('CodigoMedicoIngreso')"
                                            :error-messages="form.errors.get('CodigoMedicoIngreso')"
                                            readonly
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Edad -->
                                    <v-col cols="4">
                                        <v-text-field dense
                                            label="Edad"
                                            v-model="form.Edad"
                                            hide-details="auto"
                                            :error="form.errors.has('Edad')"
                                            :error-messages="form.errors.get('Edad')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- IdTipoEdad -->
                                    <v-col cols="4">
                                        <v-select dense
                                            :items="edadTipos"
                                            item-value="IdTipoEdad"
                                            item-text="DescripcionLarga"
                                            label="Edad Tipo"
                                            v-model="form.IdTipoEdad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoEdad')"
                                            :error-messages="form.errors.get('IdTipoEdad')"
                                        ></v-select>
                                    </v-col>

                                    <!-- RecienNacido -->
                                    <v-col cols="4">
                                        <v-checkbox dense
                                            label="¿RN?"
                                            v-model="form.RecienNacido"
                                            hide-details="auto"
                                            :error="form.errors.has('RecienNacido')"
                                            :error-messages="form.errors.get('RecienNacido')"
                                        ></v-checkbox>
                                    </v-col>

                                    <!-- IdCamaIngreso -->
                                    <v-col cols="12">
                                        <v-text-field dense
                                            label="Cama"
                                            v-model="form.CodigoCamaIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCamaIngreso')"
                                            :error-messages="form.errors.get('IdCamaIngreso')"
                                            append-icon="mdi-magnify"
                                            @click:append="openBuscarCama()"
                                            readonly
                                            :prepend-inner-icon="form.IdCamaIngreso?'mdi-close': ''"
                                            @click:prepend-inner="removeCama()"
                                        >
                                        </v-text-field>
                                    </v-col>

                                    <!-- IdTipoGravedad -->
                                    <v-col cols="12">
                                        <v-select dense
                                            :items="meta.gravedades"
                                            item-value="IdTipoGravedad"
                                            item-text="Descripcion"
                                            label="Gravedad"
                                            v-model="form.IdTipoGravedad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoGravedad')"
                                            :error-messages="form.errors.get('IdTipoGravedad')"
                                        ></v-select>
                                    </v-col>

                                    <!-- NombreAcompaniante -->
                                    <v-col cols="12">
                                        <v-text-field dense
                                            label="Acompañante"
                                            v-model="form.NombreAcompaniante"
                                            hide-details="auto"
                                            :error="form.errors.has('NombreAcompaniante')"
                                            :error-messages="form.errors.get('NombreAcompaniante')"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <v-col cols="12" sm="6">

                        <v-row>
                            <!-- financiamiento -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle>
                                        FINANCIAMIENTO
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdFuenteFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.financiamientos"
                                                    item-value="IdFuenteFinanciamiento"
                                                    item-text="Descripcion"
                                                    label="Fte. Financiam/IAFA"
                                                    v-model="form.IdFuenteFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                                    @change="changeFuenteFinanciamiento()"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdFormaPago -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="financiamientoTipos"
                                                    item-value="idTipoFinanciamiento"
                                                    item-text="Descripcion"
                                                    label="Producto/Plan"
                                                    v-model="form.IdFormaPago"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFormaPago')"
                                                    :error-messages="form.errors.get('IdFormaPago')"
                                                ></v-select>
                                            </v-col>

                                            <!-- CodigoPrestacion -->
                                            <v-col cols="12">
                                                <v-autocomplete dense
                                                    :items="sisServicios"
                                                    item-value="dServicioCodigo"
                                                    item-text="text"
                                                    label="Cod.Prestacion (SIS)"
                                                    v-model="form.CodigoPrestacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CodigoPrestacion')"
                                                    :error-messages="form.errors.get('CodigoPrestacion')"
                                                ></v-autocomplete>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- referencia -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle>
                                        REFERENCIA
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.referenciaTipos"
                                                    item-value="IdTipoReferencia"
                                                    item-text="Descripcion"
                                                    label="Tipo Referencia"
                                                    v-model="form.IdTipoReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoReferenciaOrigen')"
                                                    :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                                                    :disabled="disabledForm"
                                                ></v-select>
                                            </v-col>

                                            <!-- NroReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="number"
                                                    label="N° Ref"
                                                    v-model="form.NroReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroReferenciaOrigen')"
                                                    :error-messages="form.errors.get('NroReferenciaOrigen')"
                                                    :disabled="disabledForm"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- CodigoEstablecimientoOrigen -->
                                            <v-col cols="4">
                                                <v-text-field dense
                                                    label="Estab.Ref"
                                                    v-model="form.CodigoEstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CodigoEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('CodigoEstablecimientoOrigen')"
                                                    append-icon="mdi-magnify"
                                                    @click:append="openBuscarEstablecimiento()"
                                                    readonly
                                                    :disabled="disabledForm"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- NombreEstablecimientoOrigen (IdEstablecimientoOrigen) -->
                                            <v-col cols="8">
                                                <v-text-field dense
                                                    :label="`Estab.Ref (${form.IdEstablecimientoOrigen})`"
                                                    v-model="form.NombreEstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                                                    readonly
                                                    :disabled="disabledForm"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                    <!-- <BuscarEstablecimiento ref="buscarEstablecimiento" @selected="handleBuscarEstablecimiento" /> -->
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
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
export default {
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCION',
            dialog: false,
            saving: false,
            loading: false,

            IdAtencion: null,
            form: new Form({
                // ATENCION
                IdAtencion: null,
                IdTipoServicio: 2,
                IdOrigenAtencion: null,
                IdServicioIngreso: null,
                FechaIngreso: this.$moment().format('YYYY-MM-DD'),
                HoraIngreso: this.$moment().format('HH:mm'),
                IdMedicoIngreso: null,
                Edad: null,
                IdTipoEdad: null,
                RecienNacido: null,
                IdCamaIngreso: null,
                IdTipoGravedad: null,
                NombreAcompaniante: null,

                // FINANCIAMIENTO
                IdFuenteFinanciamiento: null,
                IdFormaPago: null,
                CodigoPrestacion: null,
                IdSiaSis: null,
                CodigoEstablAdscripcion: null,

                // REFERENCIA
                IdTipoReferenciaOrigen: null,
                NroReferenciaOrigen: null,
                CodigoEstablecimientoOrigen: null,
                NombreEstablecimientoOrigen: null,
                IdEstablecimientoOrigen: null,
                NombreMedicoReferencia: null,
                CodigoMedicoReferencia: null,
                referenciaOservicio: null,
            }),

            actions: 'create',

            meta: {
                // servicioTipos: [],
                // origenTipos: [],
                // servicios: [],
                // edades: [],
                // financiamientos: [],
                // referenciaTipos: [],

                servicioTipos: [],  //OK
                origenes: [],       //OK
                financiamientos: [],//OK
                gravedades: [],
                referenciaTipos: [],
                causasEM: [],
                refServicios: [],
            },

            servicioMedicos: [],
            financiamientoTipos: [],

            index: null,
            action: null,
            searching: false,



        }
    },

    computed: {

    },

    mounted() {
        this.getMeta()
    },

    methods: {
        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            if(action!='create'){
                this.IdAtencion = item.IdAtencion
                this.getItem()
            }else{
                // this.form.FechaCreacion = this.$moment().format('YYYY-MM-DD')
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                const params = { service: 'getMetaAtencionForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        async getItem() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}`)
                const item = data.data
                // item.FechaCreacion = this.$moment(item.FechaCreacion).format('YYYY-MM-DD')
                this.form.fill(item)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/atenciones`: `/emergencia/atenciones/${this.IdPaciente}`
                const {data} = await this.form.submit(method, url)

                if( this.action== 'create'){
                    this.$toast('success', 'Atencion Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Atencion Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Atencion Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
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
