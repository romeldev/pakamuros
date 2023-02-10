<template>
    <v-dialog v-model="dialog" width="500" scrollable persistent>
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdMedicoEnvia -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosEnvian"
                            :label="`Medico Ordena ${form.IdMedicoEnvia||''}`"
                            v-model="form.IdMedicoEnvia"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoEnvia')"
                            :error-messages="form.errors.get('IdMedicoEnvia')"
                            :loading="loadingMedicosEnvian"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="servicios"
                            item-value="IdServicio"
                            item-text="Nombre"
                            :label="`Servicio Recibe ${form.IdServicio||''}`"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                            @change="changeServicio()"
                            :loading="loadingServicios"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMedicoRecibe -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosReciben"
                            :label="`Medico Recibe ${form.IdMedicoRecibe||''}`"
                            v-model="form.IdMedicoRecibe"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoRecibe')"
                            :error-messages="form.errors.get('IdMedicoRecibe')"
                            :loading="loadingMedicosReciben"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>

                    <!-- FechaHoraRecepcion -->
                    <v-col cols="12">
                        <v-text-field dense
                            type="datetime-local"
                            label="Fecha Recepcion"
                            v-model="form.FechaHoraRecepcion"
                            hide-details="auto"
                            :error="form.errors.has('FechaHoraRecepcion')"
                            :error-messages="form.errors.get('FechaHoraRecepcion')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12">
                        <v-textarea dense rows="1"
                            label="Diagnostico"
                            :value="form.IdDiagnostico? `${form.CodigoDiagnostico} - ${form.Diagnostico}`: ''"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            :append-icon="readonly?'':'mdi-magnify'"
                            @click:append="showBuscardorDiagnostico=true"
                            readonly
                            v-if="showBuscardorDiagnostico==false"
                        ></v-textarea>
                        <BuscadorDiagnostico v-else showBtnClose
                            ref="BuscadorDiagnostico"
                            @selected="handleBuscarDiagnostico" 
                            @onClose="showBuscardorDiagnostico=false" 
                        />
                    </v-col>


                    <!-- IdCama -->
                    <v-col cols="12" v-if="action=='receive' && form.EsObservacionEmergencia">
                        <v-select dense
                            :items="camas"
                            :label="`Cama ${form.IdCama||''}`"
                            v-model="form.IdCama"
                            hide-details="auto"
                            :error="form.errors.has('IdCama')"
                            :error-messages="form.errors.get('IdCama')"
                            :loading="loadingCamas"
                        ></v-select>
                    </v-col>

                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Aceptar</v-btn>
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

                <v-btn color="warning"
                    @click="onReceive()"
                    v-if="action=='receive'"
                    :loading="saving"
                >CONFIRMAR</v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>

import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'DERIVACION DE SERVICIO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdEstanciaHospitalaria: null,
                IdAtencion: null,
                IdMedicoEnvia: null,
                IdServicio: null,
                IdMedicoRecibe: null,
                IdDiagnostico: null,

                Diagnostico: null,
                CodigoDiagnostico: null,

                IdCama: null, //solo para opcion recibir
                EsObservacionEmergencia: false,

            }),

            metaLoaded: false,

            index: null,
            action: null,

            IdTipoServicio: null,
            IdEspecialidad: null,

            loadingMedicosEnvian: false,
            loadingMedicosReciben: false,
            loadingCamas: false,

            servicios: [],
            loadingServicios: false,
            loadedServicios: false,



            medicosEnvian: [],
            medicosReciben: [],
            camas: [],

            IdServicioEnvio: null,

            showBuscardorDiagnostico: false
        }
    },

    mounted() {
        console.log('medicos', this.medicos)
        console.log('medicosPorTipoServicio', this.medicosPorTipoServicio)
    },

    computed: {
        readonly() {
            return this.action == 'receive'
        },

        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios2: (state) => state.repo.maestras.servicios,
        }),

        medicosPorTipoServicio() {
            const IdServiciosPorTipo = this.servicios2.filter(servicio => servicio.IdTipoServicio==2).map(servicio => servicio.IdServicio)

            return this.medicos.filter(medico => {
                return medico.Servicios.some( IdServicio => IdServiciosPorTipo.includes(IdServicio))
            })
        },
    },

    methods: {
        handleBuscarDiagnostico({item}) {
            // console.log('handleBuscarDiagnostico', data)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Diagnostico = item.Descripcion
            this.form.CodigoDiagnostico = item.Codigo
            this.showBuscardorDiagnostico = false
        },

        changeServicio() {
            this.form.IdMedicoRecibe = null
            this.getMedicosReciben()
        },

        async openForm({action='create', item=null, index=null, config}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)
                this.form.FechaHoraRecepcion = this.$moment(item.FechaHoraOcupacion).format('YYYY-MM-DDTHH:mm')
            }else{
                this.showBuscardorDiagnostico =
                this.form.IdAtencion = config.IdAtencion
                this.form.FechaHoraRecepcion = this.$moment().format('YYYY-MM-DDTHH:mm')
            }

            this.IdServicioEnvio = config.IdServicioEnvio

            this.getMedicosEnvian()

            if(action!='create') this.getMedicosReciben()

            if(!this.loadedServicios) await this.getServicios()

            if(this.action=='receive') this.getCamasPorServicio(this.form.IdServicio)

        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaAtencionDiagnosticoForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                console.log(this.meta)
                this.metaLoaded = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/estancias`: `/emergencia/estancias/${this.form.IdEstanciaHospitalaria}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Derivacion registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Derivacion actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Derivacion eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onReceive() {
            try {
                this.saving = true
                this.form.clear()

                const method = 'PUT'
                const url = `/emergencia/estancias/${this.form.IdEstanciaHospitalaria}/receive`
                const {data} = await this.form.submit(method, url)
                // return
                this.$toast('success', 'Derivacion recibida!')
                this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getServicios() {
            try {
                this.loadingServicios = true
                this.servicios = await this.$store.dispatch('repo/main/servicios', {IdTipoServicio: 2})
                this.loadedServicios = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar los servicios')
            } finally {
                this.loadingServicios = false
            }
        },

        async getMedicosEnvian() {
            try {
                this.loadingMedicosEnvian = true
                const data = await this.$store.dispatch('repo/main/medicosPorServicio', {IdServicio: this.IdServicioEnvio})
                this.medicosEnvian = data.map(x => {
                    return {
                        value: x.IdMedico,
                        text: x.Empleado,
                    }
                })
            } catch (error) {
                this.$toast('error', "No se pudo cargar la lista medicos (envio)")
            } finally {
                this.loadingMedicosEnvian = false
            }
        },

        async getMedicosReciben() {
            try {
                this.loadingMedicosReciben = true
                const data = await this.$store.dispatch('repo/main/medicosPorServicio', {IdServicio: this.form.IdServicio})
                this.medicosReciben = data.map(x => {
                    return {
                        value: x.IdMedico,
                        text: x.Empleado,
                    }
                })
            } catch (error) {
                this.$toast('error', "No se pudo cargar la lista medicos (recibe)")
            } finally {
                this.loadingMedicosReciben = false
            }
        },

        async getCamasPorServicio(IdServicio) {
            const servicio = this.servicios.find(x => x.IdServicio == IdServicio)
            if(!servicio.EsObservacionEmergencia) return
            try {
                this.loadingCamas = true
                const params = {
                    service: 'getCamasPorServicio',
                    IdServicio: IdServicio
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.camas = data.map(x => {
                    const disabled = x.IdEstadoCama==3
                    const text = disabled? [x.Codigo+' -', x.ApellidoPaterno, x.ApellidoMaterno, x.PrimerNombre].join(' '): x.Codigo
                    return {
                        ...x,
                        value: x.IdCama,
                        text: text,
                        disabled: x.IdEstadoCama==3
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingCamas = false
            }
        },
    }
}
</script>

<style>

</style>
