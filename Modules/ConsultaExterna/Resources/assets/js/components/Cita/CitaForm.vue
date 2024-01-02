<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <!-- Paciente -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <v-icon left>mdi-account-injury</v-icon>
                                <b class="mt-1">{{form.Paciente.ApellidosNombres || 'Paciente'}}</b>
                                <v-spacer></v-spacer>
                                <!-- <v-btn icon small @click="$refs.PacienteForm.openForm({action: 'create'})" class="mr-2">
                                    <v-icon>mdi-plus</v-icon>
                                </v-btn> -->
                                <v-btn icon small @click="$refs.BuscarPaciente.open()">
                                    <v-icon>mdi-magnify</v-icon>
                                </v-btn>
                            </v-card-subtitle>
                            <v-card-text v-if="form.IdPaciente">
                                <v-row no-gutters>
                                    <v-col cols="12">
                                        {{ infoPaciente }}
                                    </v-col>
                                    <!-- <v-col cols="12">
                                        <pre>{{form.Paciente.Filiacion }}</pre>
                                    </v-col> -->
                                </v-row>
                            </v-card-text>
                        </v-card>
                        <error-message class="ml-3" :message="form.errors.get('IdPaciente')" />
                    </v-col>

                    <!-- ATENCIÓN -->
                    <v-col cols="12" md="6">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>ATENCIÓN</b>
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    <v-col cols="12">
                                        <v-select outlined dense
                                            :items="_tiposServicios"
                                            label="Tipo de servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select outlined dense
                                            :items="_origenesAtencion"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                            @change="changeOrigenAtencion"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdMedico -->
                                    <v-col cols="12">
                                        <v-text-field outlined dense
                                            label="Médico"
                                            v-model="form.Medico"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedico')"
                                            :error-messages="form.errors.get('IdMedico')"
                                            readonly
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdServicio -->
                                    <v-col cols="12">
                                        <v-text-field outlined dense
                                            label="Servicio"
                                            v-model="form.Servicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicio')"
                                            :error-messages="form.errors.get('IdServicio')"
                                            readonly
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Fecha -->
                                    <v-col cols="12">
                                        <v-text-field outlined dense
                                            type="date"
                                            label="Fecha"
                                            v-model="form.Fecha"
                                            hide-details="auto"
                                            :error="form.errors.has('Fecha')"
                                            :error-messages="form.errors.get('Fecha')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- HoraInicial -->
                                    <v-col cols="6">
                                        <v-text-field outlined dense
                                            type="time"
                                            label="H.Inicio"
                                            v-model="form.HoraInicio"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraInicio')"
                                            :error-messages="form.errors.get('HoraInicio')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- HoraFin -->
                                    <v-col cols="6">
                                        <v-text-field outlined dense
                                            type="time"
                                            label="H.Fin"
                                            v-model="form.HoraFin"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraFin')"
                                            :error-messages="form.errors.get('HoraFin')"
                                        ></v-text-field>
                                    </v-col>


                                    <!-- Edad, TipoEdad-->
                                    <v-col cols="12">
                                        <v-row>
                                            <v-col cols="6">
                                                <v-text-field outlined dense
                                                    type="tel"
                                                    label="Edad"
                                                    v-model="form.Edad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Edad')"
                                                    :error-messages="form.errors.get('Edad')"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="6">
                                                <v-select outlined dense
                                                    :items="tiposEdad"
                                                    label="T.Edad"
                                                    v-model="form.IdTipoEdad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoEdad')"
                                                    :error-messages="form.errors.get('IdTipoEdad')"
                                                ></v-select>
                                            </v-col>
                                        </v-row>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <!-- FINANCIAMIENTO y REFERENCIA -->
                    <v-col cols="12" md="6">
                        <v-row>
                            <!-- FINANCIAMIENTO -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>FINANCIAMIENTO</b>
                                        <v-spacer></v-spacer>
                                        <ConsultaFiliacionSis ref="ConsultaFiliacion" @click:accept="handleConsultaFiliacion" show-open-btn/>
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdFuenteFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select outlined dense
                                                    :items="_fuentesFinanciamiento"
                                                    label="Fuente de financiamiento"
                                                    v-model="form.IdFuenteFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                                    @change="changeFuenteFinanciamiento"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select outlined dense
                                                    :items="_tiposFinanciamiento"
                                                    label="Tipo de financiamiento"
                                                    v-model="form.IdTipoFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoFinanciamiento')"
                                                    :error-messages="form.errors.get('IdTipoFinanciamiento')"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdSiaSis -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field outlined dense
                                                    label="ID SIS"
                                                    v-model="form.IdSiaSis"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdSiaSis')"
                                                    :error-messages="form.errors.get('IdSiaSis')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- CodigoPrestacional -->
                                            <!-- <v-col cols="12" sm="6">
                                                <v-select outlined dense
                                                    :items="CodigoPrestacional"
                                                    label="Cod.Prestacional"
                                                    v-model="form.CodigoPrestacional"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CodigoPrestacional')"
                                                    :error-messages="form.errors.get('CodigoPrestacional')"
                                                    disabled
                                                ></v-select>
                                            </v-col> -->
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- REFERENCIA -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>REFERENCIA</b>
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="6">
                                                <v-select outlined dense
                                                    :items="tiposReferencia"
                                                    label="Tipo referencia"
                                                    v-model="form.IdTipoReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoReferenciaOrigen')"
                                                    :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                                                    :disabled="!enableReferencia"
                                                ></v-select>
                                            </v-col>
                                            <!-- NroReferenciaOrigen -->
                                            <v-col cols="6">
                                                <v-text-field outlined dense
                                                    label="N° Referencia"
                                                    v-model="form.NroReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroReferenciaOrigen')"
                                                    :error-messages="form.errors.get('NroReferenciaOrigen')"
                                                    :disabled="!enableReferencia"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdEstablecimientoOrigen -->
                                            <v-col cols="12">
                                                <SelectEstablecimiento outlined dense
                                                    label="N° Referencia"
                                                    v-model="form.IdEstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                                                    :IdTipoReferencia="form.IdTipoReferenciaOrigen"
                                                    :disabled="!enableReferencia"
                                                />
                                            </v-col>

                                            <!-- FechaReferencia -->
                                            <v-col cols="12">
                                                <v-text-field outlined dense
                                                    type="date"
                                                    label="Fecha Referencia"
                                                    v-model="form.FechaReferencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaReferencia')"
                                                    :error-messages="form.errors.get('FechaReferencia')"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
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
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='edit'"
                >Modificar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>

        <BuscarPaciente ref="BuscarPaciente"
            @click:select="handleSelecPaciente"
            @click:new="handleNewPaciente"
        />
        <PacienteForm ref="PacienteForm"
            @submited="handleSubmitPaciente"
        />
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import SelectEstablecimiento from './SelectEstablecimiento.vue'
import BuscarPaciente from './BuscarPaciente.vue'
import PacienteForm from '@moduleEmer/components/Paciente/PacienteForm.vue'
export default {
    components: {
        SelectEstablecimiento,
        BuscarPaciente,
        PacienteForm,
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'CITA',
            apiResource: '/externa/citas',
            action: null,
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdCita: null,
                IdAtencion: null,
                IdTipoServicio: 1,
                IdOrigenAtencion: null,
                IdFuenteFinanciamiento: null,
                IdTipoFinanciamiento: null,

                IdTipoEdad: null,
                Edad: null,

                IdTipoReferenciaOrigen: null,
                IdEstablecimientoOrigen: null,
                NroReferenciaOrigen: null,

                Fecha: null,
                HoraInicio: null,
                HoraFin: null,
                IdPaciente: null,
                IdEstadoCita: 1, // separada
                IdMedico: null,
                // IdEspecialidad: null,
                IdServicio: null,
                IdProgramacion: null,
                IdProducto: null,
                // FechaSolicitud: null,
                // HoraSolicitud: null,
                EsCitaAdicional: false,
                FechaReferencia: null,

                IdSiaSis: null,

                //relaciones
                Medico: null,
                Servicio: null,


                Paciente: {
                    ApellidosNombres: null,
                    DocIdentidad: null,
                    NroDocumento: null,
                    NroHistoria: null,
                    Sexo: null,
                    FechaNacimiento: null,
                }
            }),

            filiacion: {},

            meta: {
                vias: [],
                dosis: [],
                farmacias: [],
                frecuencias: [],
            },
            metaLoaded: false,
            loadingMeta: false,

            tiposReferencia: [
                { text: 'MINSA', value: 1 },
                { text: 'OTROS', value: 2 },
            ],
        }
    },

    mounted() {
        // const citaTmp = {
        //     "Fecha": "2023-08-16",
        //     "HoraInicio": "14:00",
        //     "HoraFin": "14:15",
        //     "IdProgramacion": 24395,
        //     "IdMedico": 53,
        //     "IdServicio": 37,
        //     "IdEspecialidad": 1
        // }
        // this.open({action: 'create', item: citaTmp})

        // const citaTmp2 = {
        //     "IdCita": 156252,
        //     "Fecha": "2023-08-16",
        //     "HoraInicio": "16:00",
        //     "HoraFin": "16:15",
        //     "IdPaciente": 37044,
        //     "IdEstadoCita": 1,
        //     "IdAtencion": 537807,
        //     "IdMedico": 53,
        //     "IdEspecialidad": 1,
        //     "IdServicio": 37,
        //     "IdProgramacion": 24395,
        //     "IdProducto": 4584,
        //     "FechaSolicitud": "2023-07-21T05:00:00.000000Z",
        //     "HoraSolicitud": "07:45",
        //     "EsCitaAdicional": "0",
        //     "FechaReferencia": "",
        //     "IdCuenta": 537807,
        //     "TipoFinanciamiento": "SIS",
        //     "NroHistoria": "35075",
        //     "ApellidosNombres": "PASTOR ORDINOLA LEONEL GERONIMO"
        // }
        // this.open({action: 'edit', item: citaTmp2})

    },

    computed: {
        ...mapState({
            tiposServicios: state => state.repo.maestras.tiposServicios,
            origenesAtencion: state => state.repo.maestras.origenesAtencion,
            tiposEdad: state => state.repo.maestras.tiposEdad,
            fuentesFinanciamiento: state => state.repo.maestras.fuentesFinanciamiento,
            tiposFinanciamiento: state => state.repo.maestras.tiposFinanciamiento,
            medicos: state => state.repo.maestras.medicos,
            servicios: state => state.repo.maestras.servicios,
        }),

        _tiposServicios() {
            return this.tiposServicios.filter(x => [1,2,3,4].includes(x.IdTipoServicio))
        },

        _origenesAtencion() {
            return this.origenesAtencion.filter(x => x.IdTipoServicio == this.form.IdTipoServicio )
        },

        _fuentesFinanciamiento() {
            return this.fuentesFinanciamiento.filter(x => x.UtilizadoEn==3 && x.esActivo==1)
        },

        _tiposFinanciamiento() {
            const tarifas = this.fuentesFinanciamiento.find(x => x.IdFuenteFinanciamiento == this.form.IdFuenteFinanciamiento)?.tarifas || []
            let ids = tarifas.map(x => x.idTipoFinanciamiento)
            let idsUnicos = [...new Set(ids)];

            return this.tiposFinanciamiento.filter(x => idsUnicos.includes(x.IdTipoFinanciamiento) )
        },

        enableReferencia() {
            const destino = this.origenesAtencion.find(x => x.IdOrigenAtencion == this.form.IdOrigenAtencion) || {}
            return destino.Codigo == 'R' || destino.Codigo == 'C'
        },

        infoPaciente() {
            let parts = []
            if(this.form.IdPaciente) {
                const fechaNacimiento = this.form.Paciente.FechaNacimiento? this.$moment(this.form.Paciente.FechaNacimiento).format('DD/MM/YYYY') : null
                parts =  [
                    `${this.form.Paciente.DocIdentidad} ${this.form.Paciente.NroDocumento}`,
                    `Historia: ${this.form.Paciente.NroHistoria}`,
                    `Sexo: ${this.form.Paciente.Sexo}`,
                    `Nacimiento: ${fechaNacimiento}`,
                ]
            }

            return parts.join(' | ')
        }
    },

    methods: {

        handleNewPaciente() {
            this.$refs.BuscarPaciente.close()
            this.$refs.PacienteForm.openForm({action: 'create'})
        },

        handleSelecPaciente(data) {
            this.$refs.BuscarPaciente.close()

            const beforeIdPaciente = this.form.IdPaciente
            this.setPaciente(data)

            if(beforeIdPaciente!= data.IdPaciente){
                this.consultaFiliacionSis()
            }

        },

        handleSubmitPaciente(data) {
            console.log('handleSubmitPaciente', data)

            //si es se edito el paciente el financiamiento no cambia pero si es distinto debe consultar al sis y blanquear si no tiene
        },

        setPaciente(data) {
            this.form.IdPaciente = data.IdPaciente
            this.form.Paciente.ApellidosNombres = data.ApellidosNombres
            this.form.Paciente.DocIdentidad = data.DocIdentidad
            this.form.Paciente.NroDocumento = data.NroDocumento
            this.form.Paciente.NroHistoria = data.NroHistoriaClinica
            this.form.Paciente.Sexo = data.Sexo
            this.form.Paciente.FechaNacimiento = data.FechaNacimiento
            this.calcularEdad(data.FechaNacimiento)
        },

        changeOrigenAtencion() {
            if(this.enableReferencia==false){
                this.form.IdTipoReferenciaOrigen = null
                this.form.IdEstablecimientoOrigen = null
                this.form.NroReferenciaOrigen = null
            }
        },

        changeFuenteFinanciamiento() {
            this.form.IdTipoFinanciamiento = null
            this.form.IdSiaSis = null

            if(this._tiposFinanciamiento.length){
                this.form.IdTipoFinanciamiento = this._tiposFinanciamiento[0].IdTipoFinanciamiento
            }
        },

        async open({action, item}){
            this.dialog = true
            this.action = action
            // if(!this.loadedMeta) this.getMeta()

            if(action=='create') {
                this.form.Fecha = item.Fecha
                this.form.HoraInicio = item.HoraInicio
                this.form.HoraFin = item.HoraFin
                this.form.IdProgramacion = item.IdProgramacion
                this.form.IdMedico = item.IdMedico
                this.form.IdEspecialidad = item.IdEspecialidad
                this.form.IdServicio = item.IdServicio
                this.form.EsCitaAdicional = item.EsCitaAdicional || false

                //obtener el medico
                this.form.Medico = this.medicos.find(x => x.IdMedico == item.IdMedico)?.text || null
                this.form.Servicio = this.servicios.find(x => x.IdServicio == item.IdServicio)?.Nombre || null

            }else {
                item = await this.getCita(item.IdCita)
                // console.log('editar item', item)
                this.form.fill(item)
                this.form.Medico = this.medicos.find(x => x.IdMedico == item.IdMedico)?.text || null
                this.form.Servicio = this.servicios.find(x => x.IdServicio == item.IdServicio)?.Nombre || null
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
        },

        async getCita(id) {
            let item = null
            try {
                this.loading = true
                const {data} = await axios(`${this.apiResource}/${id}`)
                item = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al consultar la cita')
            } finally {
                this.loading = false
            }
            return item
        },

        async onSubmit() {
            if( this.action=='delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdCita}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Cita Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Cita Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Cita Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormCitas',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        handleConsultaFiliacion({filiacion}) {
            this.$refs.ConsultaFiliacion.closeForm()
            if(filiacion==null) return
            this.filiacion = filiacion
            this.form.IdSiaSis = filiacion.idSiasis
            this.form.IdFuenteFinanciamiento = 3
            this.form.IdTipoFinanciamiento = 2

            //TODO: averiguar el codigo de prestacion
            // this.form.CodigoPrestacion =  this.servicioSeleccionado.FuaCodigoPrestacion
        },

        async consultaFiliacionSis(){
            try {
                this.filiacion = {}
                this.form.IdSiaSis = null
                this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorIdPaciente'
                this.$refs.ConsultaFiliacion.form.IdPaciente = this.form.IdPaciente
                await this.$refs.ConsultaFiliacion.getData();
                this.$refs.ConsultaFiliacion.clickAccept();
            } catch (error) {
                this.$toast('error', 'Error al consultar la filiacion.')
            }
        },

        calcularEdad(fecha) {
            const fechaNacimiento = this.$moment(fecha)
            const fechaActual = this.$moment()

            let diff = fechaActual.diff(fechaNacimiento, 'years', true)
            if(diff >= 1) {
                this.form.IdTipoEdad = 1
                this.form.Edad = Math.floor(diff)
            }else {
                diff = fechaActual.diff(fechaNacimiento, 'months', true)
                if(diff >= 1) {
                    this.form.IdTipoEdad = 2
                    this.form.Edad = Math.floor(diff)
                }else {
                    diff = fechaActual.diff(fechaNacimiento, 'days', true)
                    if(diff >= 1) {
                        this.form.IdTipoEdad = 3
                        this.form.Edad = Math.floor(diff)
                    }else {
                        diff = fechaActual.diff(fechaNacimiento, 'hours', true)
                        this.form.IdTipoEdad = 4
                        this.form.Edad = Math.floor(diff)
                    }
                }
            }
        },

    }
}
</script>
