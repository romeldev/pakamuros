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
                    <!-- IdMedicoOrdenaOrigen -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosOrdenan"
                            :label="`Medico Ordena ${form.IdMedicoOrdenaOrigen||''}`"
                            v-model="form.IdMedicoOrdenaOrigen"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoOrdenaOrigen')"
                            :error-messages="form.errors.get('IdMedicoOrdenaOrigen')"
                            :loading="loadingMedicosOrdenan"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="servicios"
                            :label="`Servicio Recibe ${form.IdServicio||''}`"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                            @change="changeServicio()"
                            :loading="loadingServicios"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMedicoOrdena -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosReciben"
                            :label="`Medico Recibe ${form.IdMedicoOrdena||''}`"
                            v-model="form.IdMedicoOrdena"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoOrdena')"
                            :error-messages="form.errors.get('IdMedicoOrdena')"
                            :loading="loadingMedicosReciben"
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
                            append-icon="mdi-magnify"
                            @click:append="$refs.buscarDiagnostico.openForm()"
                            readonly
                        ></v-textarea>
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

        <BuscarDiagnostico ref="buscarDiagnostico" @selected="handleBuscarDiagnostico" />
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-swap-horizontal',
            // title: 'TRANSFERENCIA | ESTANCIA',
            title: 'DERIVAR A SERVICIO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdEstanciaHospitalaria: null,
                IdAtencion: null,
                IdMedicoOrdenaOrigen: null,
                IdServicio: null,
                IdMedicoOrdena: null,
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

            loadingServicios: false,
            loadingMedicosOrdenan: false,
            loadingMedicosReciben: false,
            loadingCamas: false,

            servicios: [],
            medicosOrdenan: [],
            medicosReciben: [],
            camas: [],
        }
    },

    mounted() {

    },

    methods: {
        handleBuscarDiagnostico(diagnostico) {
            this.form.IdDiagnostico = diagnostico.IdDiagnostico
            this.form.Diagnostico = diagnostico.Descripcion
            this.form.CodigoDiagnostico = diagnostico.CodigoCIE10
            this.$refs.buscarDiagnostico.closeForm()
        },

        changeServicio() {
            this.form.IdMedicoOrdena = null
            this.getMedicosReciben()
        },

        async openForm({action='create', item=null, index=null, config}){

            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            console.log('estancia', item)


            if(action!='create'){
                this.form.fill(item)
                this.form.FechaHoraRecepcion = this.$moment(item.FechaHoraOcupacion).format('YYYY-MM-DDTHH:mm')
            }else{
                this.form.FechaHoraRecepcion = this.$moment().format('YYYY-MM-DDTHH:mm')
            }

            this.IdTipoServicio = config.IdTipoServicio
            this.IdEspecialidad = config.IdEspecialidad
            this.form.IdAtencion = config.IdAtencion

            if(this.action=='receive') this.getCamasPorServicio(this.form.IdServicio)

            this.getMedicosOrdenan()
            await this.getServicios()

            if(action!='create') await this.getMedicosReciben()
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
                    this.$toast('success', 'Transferencia registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Transferencia actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Transferencia eliminada!')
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
                this.$toast('success', 'Transferencia recibida!')
                this.$emit('submited', {action: 'update', item: data.data, index: this.index })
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
                const params = {
                    service: 'getServiciosPorTipoServicio',
                    IdTipoServicio: this.IdTipoServicio
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.servicios = data.map(x => {
                    return {
                        ...x,
                        value: parseInt(x.IdServicio),
                        text: x.Nombre,
                    }
                })

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingServicios = false
            }
        },

        async getMedicosOrdenan() {
            const servicio = this.servicios.find(x => x.IdServicio == this.form.IdServicio)
            try {
                this.loadingMedicosOrdenan = true
                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad: this.IdEspecialidad
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.medicosOrdenan = data.map(x => {
                    const nombreMedico = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ")
                    return {
                        ...x,
                        value: x.IdMedico,
                        text: nombreMedico,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicosOrdenan = false
            }
        },

        async getMedicosReciben() {
            const servicio = this.servicios.find(x => x.IdServicio == this.form.IdServicio)
            try {
                this.loadingMedicosReciben = true
                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad: servicio.IdEspecialidad
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.medicosReciben = data.map(x => {
                    const nombreMedico = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ")
                    return {
                        ...x,
                        value: x.IdMedico,
                        text: nombreMedico,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicosReciben = false
            }
        },

        async getCamasPorServicio(IdServicio) {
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